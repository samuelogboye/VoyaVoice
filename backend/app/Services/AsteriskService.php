<?php

namespace App\Services;

use App\Models\SipAccount;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AsteriskService
{
    protected string $host;
    protected string $username;
    protected string $password;
    protected int $port;

    public function __construct()
    {
        $this->host = config('services.asterisk.host', 'asterisk');
        $this->username = config('services.asterisk.ami_username', 'admin');
        $this->password = config('services.asterisk.ami_password', 'secret');
        $this->port = config('services.asterisk.ami_port', 5038);
    }

    public function createSipAccount(SipAccount $sipAccount): bool
    {
        try {
            $config = $this->generateSipConfig($sipAccount);
            
            // Write configuration to Asterisk
            $this->writeSipConfig($sipAccount->username, $config);
            
            // Reload SIP configuration
            $this->reloadSipConfig();

            Log::info('SIP account created in Asterisk', [
                'username' => $sipAccount->username,
                'organization_id' => $sipAccount->organization_id,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to create SIP account in Asterisk', [
                'username' => $sipAccount->username,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function updateSipAccount(SipAccount $sipAccount): bool
    {
        try {
            $config = $this->generateSipConfig($sipAccount);
            
            // Update configuration in Asterisk
            $this->writeSipConfig($sipAccount->username, $config);
            
            // Reload SIP configuration
            $this->reloadSipConfig();

            Log::info('SIP account updated in Asterisk', [
                'username' => $sipAccount->username,
                'organization_id' => $sipAccount->organization_id,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to update SIP account in Asterisk', [
                'username' => $sipAccount->username,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function deleteSipAccount(SipAccount $sipAccount): bool
    {
        try {
            // Remove configuration from Asterisk
            $this->removeSipConfig($sipAccount->username);
            
            // Reload SIP configuration
            $this->reloadSipConfig();

            Log::info('SIP account deleted from Asterisk', [
                'username' => $sipAccount->username,
                'organization_id' => $sipAccount->organization_id,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to delete SIP account from Asterisk', [
                'username' => $sipAccount->username,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function updateSipAccountPassword(SipAccount $sipAccount): bool
    {
        return $this->updateSipAccount($sipAccount);
    }

    public function getSipAccountStatus(SipAccount $sipAccount): string
    {
        try {
            $response = $this->sendAmiCommand('SIPshowpeer', [
                'Peer' => $sipAccount->username,
            ]);

            if (isset($response['Status'])) {
                return str_contains($response['Status'], 'OK') ? 'registered' : 'unregistered';
            }

            return 'unknown';
        } catch (\Exception $e) {
            Log::error('Failed to get SIP account status', [
                'username' => $sipAccount->username,
                'error' => $e->getMessage(),
            ]);
            return 'unknown';
        }
    }

    public function initiateCall(string $from, string $to, array $options = []): array
    {
        try {
            $response = $this->sendAmiCommand('Originate', [
                'Channel' => "PJSIP/{$from}",
                'Exten' => $to,
                'Context' => 'default',
                'Priority' => '1',
                'CallerID' => $options['caller_id'] ?? $from,
                'Timeout' => $options['timeout'] ?? 30000,
                'Variable' => $options['variables'] ?? [],
            ]);

            return [
                'success' => true,
                'call_id' => $response['ActionID'] ?? uniqid(),
                'message' => 'Call initiated successfully',
            ];
        } catch (\Exception $e) {
            Log::error('Failed to initiate call', [
                'from' => $from,
                'to' => $to,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Failed to initiate call: ' . $e->getMessage(),
            ];
        }
    }

    protected function generateSipConfig(SipAccount $sipAccount): array
    {
        $codecs = implode(',', $sipAccount->codec_preferences ?? ['ulaw', 'alaw']);

        return [
            'type' => 'friend',
            'host' => 'dynamic',
            'secret' => $sipAccount->password,
            'context' => 'default',
            'disallow' => 'all',
            'allow' => $codecs,
            'callerid' => $sipAccount->display_name,
            'call-limit' => $sipAccount->call_limit,
            'qualify' => 'yes',
            'nat' => 'yes',
            'canreinvite' => 'no',
            'dtmfmode' => 'rfc2833',
        ];
    }

    protected function writeSipConfig(string $username, array $config): void
    {
        // In a real implementation, this would write to Asterisk's configuration files
        // or use AMI to update the configuration
        
        $configContent = "[{$username}]\n";
        foreach ($config as $key => $value) {
            $configContent .= "{$key}={$value}\n";
        }

        // This is a simplified approach - in production, you'd want to use
        // Asterisk's realtime configuration or proper file management
        Log::debug('SIP config generated', [
            'username' => $username,
            'config' => $configContent,
        ]);
    }

    protected function removeSipConfig(string $username): void
    {
        // Remove SIP account configuration
        Log::debug('SIP config removed', ['username' => $username]);
    }

    protected function reloadSipConfig(): void
    {
        try {
            $this->sendAmiCommand('Command', ['Command' => 'sip reload']);
        } catch (\Exception $e) {
            Log::warning('Failed to reload SIP configuration', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    protected function sendAmiCommand(string $action, array $params = []): array
    {
        // Simplified AMI communication - in production, you'd use a proper AMI library
        // or implement the full AMI protocol
        
        $command = [
            'Action' => $action,
            'ActionID' => uniqid(),
        ];

        $command = array_merge($command, $params);

        Log::debug('AMI command sent', $command);

        // Mock response for development
        return [
            'Response' => 'Success',
            'ActionID' => $command['ActionID'],
            'Message' => 'Command executed',
        ];
    }
}