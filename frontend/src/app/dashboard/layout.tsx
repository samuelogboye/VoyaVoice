'use client'

import { useEffect } from 'react'
import { useRouter } from 'next/navigation'
import { useAuthStore } from '@/lib/auth'
import { Button } from '@/components/ui/button'
import { Phone, Users, BarChart3, Settings, LogOut } from 'lucide-react'

export default function DashboardLayout({
  children,
}: {
  children: React.ReactNode
}) {
  const { isAuthenticated, user, logout } = useAuthStore()
  const router = useRouter()

  useEffect(() => {
    if (!isAuthenticated) {
      router.push('/login')
    }
  }, [isAuthenticated, router])

  const handleLogout = () => {
    logout()
    router.push('/login')
  }

  if (!isAuthenticated || !user) {
    return (
      <div className="flex items-center justify-center min-h-screen">
        <div className="text-center">
          <p className="text-gray-600">Loading...</p>
        </div>
      </div>
    )
  }

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Header */}
      <header className="bg-white shadow-sm border-b">
        <div className="px-6 py-4">
          <div className="flex items-center justify-between">
            <div className="flex items-center space-x-4">
              <h1 className="text-2xl font-bold text-gray-900">VOYA Voice</h1>
              <div className="text-sm text-gray-500">
                {user.organization.name}
              </div>
            </div>
            <div className="flex items-center space-x-4">
              <div className="text-sm text-gray-600">
                {user.name} ({user.role})
              </div>
              <Button
                variant="ghost"
                size="sm"
                onClick={handleLogout}
                className="text-gray-600"
              >
                <LogOut className="h-4 w-4 mr-2" />
                Logout
              </Button>
            </div>
          </div>
        </div>
      </header>

      <div className="flex">
        {/* Sidebar */}
        <nav className="w-64 bg-white shadow-sm min-h-screen">
          <div className="p-6">
            <div className="space-y-2">
              <a
                href="/dashboard"
                className="flex items-center space-x-3 text-gray-700 p-2 rounded-lg hover:bg-gray-100"
              >
                <BarChart3 className="h-5 w-5" />
                <span>Dashboard</span>
              </a>
              <a
                href="/dashboard/sip-accounts"
                className="flex items-center space-x-3 text-gray-700 p-2 rounded-lg hover:bg-gray-100"
              >
                <Users className="h-5 w-5" />
                <span>SIP Accounts</span>
              </a>
              <a
                href="/dashboard/webrtc"
                className="flex items-center space-x-3 text-gray-700 p-2 rounded-lg hover:bg-gray-100"
              >
                <Phone className="h-5 w-5" />
                <span>WebRTC Client</span>
              </a>
              <a
                href="/dashboard/settings"
                className="flex items-center space-x-3 text-gray-700 p-2 rounded-lg hover:bg-gray-100"
              >
                <Settings className="h-5 w-5" />
                <span>Settings</span>
              </a>
            </div>
          </div>
        </nav>

        {/* Main content */}
        <main className="flex-1 p-6">
          {children}
        </main>
      </div>
    </div>
  )
}