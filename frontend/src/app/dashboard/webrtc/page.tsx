'use client'

import { useState, useEffect } from 'react'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { useWebRTCStore } from '@/lib/webrtc'
import { formatDuration } from '@/lib/utils'
import { Phone, PhoneOff, Mic, MicOff, Pause, Play } from 'lucide-react'

export default function WebRTCPage() {
  const {
    isRegistered,
    callState,
    sipAccount,
    register,
    unregister,
    makeCall,
    answerCall,
    hangupCall,
    toggleMute,
    toggleHold,
    isMuted,
    isOnHold,
  } = useWebRTCStore()

  const [registrationForm, setRegistrationForm] = useState({
    username: '1001',
    password: '',
    domain: 'localhost',
  })
  
  const [dialNumber, setDialNumber] = useState('')

  const handleRegister = async (e: React.FormEvent) => {
    e.preventDefault()
    try {
      await register(
        registrationForm.username,
        registrationForm.password,
        registrationForm.domain
      )
    } catch (error) {
      console.error('Registration failed:', error)
    }
  }

  const handleMakeCall = () => {
    if (dialNumber.trim()) {
      makeCall(dialNumber.trim())
      setDialNumber('')
    }
  }

  const handleKeypadClick = (digit: string) => {
    setDialNumber(prev => prev + digit)
  }

  const keypadButtons = [
    ['1', '2', '3'],
    ['4', '5', '6'],
    ['7', '8', '9'],
    ['*', '0', '#'],
  ]

  return (
    <div className="space-y-6">
      <div>
        <h2 className="text-3xl font-bold text-gray-900">WebRTC Client</h2>
        <p className="text-gray-600 mt-2">
          Make and receive calls directly from your browser
        </p>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {/* Registration */}
        <Card>
          <CardHeader>
            <CardTitle>SIP Registration</CardTitle>
          </CardHeader>
          <CardContent>
            {!isRegistered ? (
              <form onSubmit={handleRegister} className="space-y-4">
                <div>
                  <label className="text-sm font-medium">Username</label>
                  <Input
                    value={registrationForm.username}
                    onChange={(e) => setRegistrationForm(prev => ({
                      ...prev,
                      username: e.target.value
                    }))}
                    placeholder="SIP username"
                    required
                  />
                </div>
                <div>
                  <label className="text-sm font-medium">Password</label>
                  <Input
                    type="password"
                    value={registrationForm.password}
                    onChange={(e) => setRegistrationForm(prev => ({
                      ...prev,
                      password: e.target.value
                    }))}
                    placeholder="SIP password"
                    required
                  />
                </div>
                <div>
                  <label className="text-sm font-medium">Domain</label>
                  <Input
                    value={registrationForm.domain}
                    onChange={(e) => setRegistrationForm(prev => ({
                      ...prev,
                      domain: e.target.value
                    }))}
                    placeholder="SIP domain"
                    required
                  />
                </div>
                <Button type="submit" className="w-full">
                  Register
                </Button>
              </form>
            ) : (
              <div className="space-y-4">
                <div className="p-4 bg-green-50 rounded-lg">
                  <div className="flex items-center justify-between">
                    <div>
                      <div className="font-medium text-green-800">
                        Registered as {sipAccount?.username}@{sipAccount?.domain}
                      </div>
                      <div className="text-sm text-green-600">
                        Ready to make and receive calls
                      </div>
                    </div>
                    <div className="h-3 w-3 bg-green-500 rounded-full"></div>
                  </div>
                </div>
                <Button onClick={unregister} variant="outline" className="w-full">
                  Unregister
                </Button>
              </div>
            )}
          </CardContent>
        </Card>

        {/* Call Status */}
        <Card>
          <CardHeader>
            <CardTitle>Call Status</CardTitle>
          </CardHeader>
          <CardContent>
            {callState.status === 'idle' ? (
              <div className="text-center py-8">
                <Phone className="h-12 w-12 text-gray-400 mx-auto mb-4" />
                <p className="text-gray-500">No active calls</p>
              </div>
            ) : (
              <div className="space-y-4">
                <div className="text-center">
                  <div className="text-2xl font-bold">
                    {callState.remoteNumber}
                  </div>
                  <div className="text-gray-600">
                    {callState.direction === 'inbound' ? 'Incoming call' : 'Outgoing call'}
                  </div>
                  <div className="text-lg font-mono mt-2">
                    {callState.status === 'active' && formatDuration(callState.duration)}
                  </div>
                </div>

                <div className="flex justify-center space-x-4">
                  {callState.status === 'ringing' && callState.direction === 'inbound' && (
                    <Button onClick={answerCall} className="bg-green-600 hover:bg-green-700">
                      <Phone className="h-4 w-4 mr-2" />
                      Answer
                    </Button>
                  )}
                  
                  {callState.status === 'active' && (
                    <>
                      <Button
                        onClick={toggleMute}
                        variant={isMuted ? 'destructive' : 'outline'}
                      >
                        {isMuted ? <MicOff className="h-4 w-4" /> : <Mic className="h-4 w-4" />}
                      </Button>
                      <Button
                        onClick={toggleHold}
                        variant={isOnHold ? 'destructive' : 'outline'}
                      >
                        {isOnHold ? <Play className="h-4 w-4" /> : <Pause className="h-4 w-4" />}
                      </Button>
                    </>
                  )}
                  
                  <Button
                    onClick={hangupCall}
                    className="bg-red-600 hover:bg-red-700"
                  >
                    <PhoneOff className="h-4 w-4 mr-2" />
                    Hang Up
                  </Button>
                </div>
              </div>
            )}
          </CardContent>
        </Card>
      </div>

      {/* Dialer */}
      {isRegistered && callState.status === 'idle' && (
        <Card>
          <CardHeader>
            <CardTitle>Dialer</CardTitle>
          </CardHeader>
          <CardContent>
            <div className="max-w-md mx-auto">
              <div className="mb-4">
                <Input
                  value={dialNumber}
                  onChange={(e) => setDialNumber(e.target.value)}
                  placeholder="Enter phone number"
                  className="text-center text-lg"
                />
              </div>
              
              {/* Keypad */}
              <div className="grid grid-cols-3 gap-2 mb-4">
                {keypadButtons.flat().map((digit) => (
                  <Button
                    key={digit}
                    onClick={() => handleKeypadClick(digit)}
                    variant="outline"
                    className="h-12 text-lg"
                  >
                    {digit}
                  </Button>
                ))}
              </div>
              
              <div className="flex space-x-2">
                <Button
                  onClick={handleMakeCall}
                  disabled={!dialNumber.trim()}
                  className="flex-1 bg-green-600 hover:bg-green-700"
                >
                  <Phone className="h-4 w-4 mr-2" />
                  Call
                </Button>
                <Button
                  onClick={() => setDialNumber('')}
                  variant="outline"
                  disabled={!dialNumber}
                >
                  Clear
                </Button>
              </div>
            </div>
          </CardContent>
        </Card>
      )}
    </div>
  )
}