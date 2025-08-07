<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SipAccount;
use App\Services\AsteriskService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SipAccountController extends Controller
{
    protected $asteriskService;

    public function __construct(AsteriskService $asteriskService)
    {
        $this->asteriskService = $asteriskService;
    }

    public function index(Request $request)
    {
        $query = SipAccount::with(['user', 'organization'])
            ->where('organization_id', $request->user()->organization_id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhere('display_name', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $sipAccounts = $query->paginate($request->get('per_page', 15));

        return response()->json($sipAccounts);
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50',
            'display_name' => 'required|string|max:100',
            'user_id' => 'nullable|exists:users,id',
            'call_limit' => 'integer|min:1|max:10',
            'codec_preferences' => 'array',
        ]);

        // Check if username already exists for this organization
        $exists = SipAccount::where('organization_id', $request->user()->organization_id)
            ->where('username', $request->username)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'SIP account with this username already exists.',
            ], 422);
        }

        // Check organization SIP account limit
        $organization = $request->user()->organization;
        $currentCount = $organization->sipAccounts()->count();
        
        if ($currentCount >= $organization->getMaxSipAccounts()) {
            return response()->json([
                'message' => 'SIP account limit reached for your subscription plan.',
            ], 422);
        }

        $sipAccount = SipAccount::create([
            'organization_id' => $request->user()->organization_id,
            'user_id' => $request->user_id,
            'username' => $request->username,
            'password' => Str::random(12), // Generate secure password
            'display_name' => $request->display_name,
            'call_limit' => $request->get('call_limit', 1),
            'codec_preferences' => $request->get('codec_preferences', ['ulaw', 'alaw']),
        ]);

        // Create SIP account in Asterisk
        try {
            $this->asteriskService->createSipAccount($sipAccount);
        } catch (\Exception $e) {
            $sipAccount->delete();
            return response()->json([
                'message' => 'Failed to create SIP account in PBX system.',
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json($sipAccount->load(['user', 'organization']), 201);
    }

    public function show(Request $request, SipAccount $sipAccount)
    {
        if ($sipAccount->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'SIP account not found.'], 404);
        }

        $sipAccount->load(['user', 'organization']);

        // Get registration status from Asterisk
        try {
            $registrationStatus = $this->asteriskService->getSipAccountStatus($sipAccount);
            $sipAccount->registration_status = $registrationStatus;
        } catch (\Exception $e) {
            $sipAccount->registration_status = 'unknown';
        }

        return response()->json($sipAccount);
    }

    public function update(Request $request, SipAccount $sipAccount)
    {
        if ($sipAccount->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'SIP account not found.'], 404);
        }

        $request->validate([
            'display_name' => 'sometimes|string|max:100',
            'user_id' => 'nullable|exists:users,id',
            'call_limit' => 'sometimes|integer|min:1|max:10',
            'codec_preferences' => 'sometimes|array',
            'is_active' => 'sometimes|boolean',
        ]);

        $sipAccount->update($request->only([
            'display_name', 'user_id', 'call_limit', 'codec_preferences', 'is_active'
        ]));

        // Update SIP account in Asterisk
        try {
            $this->asteriskService->updateSipAccount($sipAccount);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update SIP account in PBX system.',
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json($sipAccount->load(['user', 'organization']));
    }

    public function destroy(Request $request, SipAccount $sipAccount)
    {
        if ($sipAccount->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'SIP account not found.'], 404);
        }

        // Remove SIP account from Asterisk
        try {
            $this->asteriskService->deleteSipAccount($sipAccount);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete SIP account from PBX system.',
                'error' => $e->getMessage(),
            ], 500);
        }

        $sipAccount->delete();

        return response()->json(['message' => 'SIP account deleted successfully.']);
    }

    public function resetPassword(Request $request, SipAccount $sipAccount)
    {
        if ($sipAccount->organization_id !== $request->user()->organization_id) {
            return response()->json(['message' => 'SIP account not found.'], 404);
        }

        $newPassword = Str::random(12);
        $sipAccount->update(['password' => $newPassword]);

        // Update password in Asterisk
        try {
            $this->asteriskService->updateSipAccountPassword($sipAccount);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update password in PBX system.',
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'message' => 'Password reset successfully.',
            'password' => $newPassword,
        ]);
    }
}