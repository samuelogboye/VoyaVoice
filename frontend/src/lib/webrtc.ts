import { create } from 'zustand'
import JsSIP from 'jssip'

export interface CallState {
  id: string | null
  status: 'idle' | 'connecting' | 'ringing' | 'active' | 'hold' | 'ended'
  direction: 'inbound' | 'outbound' | null
  remoteNumber: string | null
  duration: number
  startTime: Date | null
}

interface WebRTCState {
  isRegistered: boolean
  callState: CallState
  userAgent: JsSIP.UA | null
  currentSession: JsSIP.RTCSession | null
  sipAccount: {
    username: string
    password: string
    domain: string
  } | null
  register: (username: string, password: string, domain: string) => Promise<void>
  unregister: () => void
  makeCall: (number: string) => void
  answerCall: () => void
  hangupCall: () => void
  toggleMute: () => void
  toggleHold: () => void
  isMuted: boolean
  isOnHold: boolean
}

export const useWebRTCStore = create<WebRTCState>((set, get) => ({
  isRegistered: false,
  callState: {
    id: null,
    status: 'idle',
    direction: null,
    remoteNumber: null,
    duration: 0,
    startTime: null,
  },
  userAgent: null,
  currentSession: null,
  sipAccount: null,
  isMuted: false,
  isOnHold: false,

  register: async (username: string, password: string, domain: string) => {
    const { userAgent } = get()
    
    // Disconnect existing connection
    if (userAgent) {
      userAgent.stop()
    }

    const socket = new JsSIP.WebSocketInterface('ws://localhost:8088/ws')
    const configuration = {
      sockets: [socket],
      uri: `sip:${username}@${domain}`,
      password: password,
      register: true,
      session_timers: false,
    }

    const ua = new JsSIP.UA(configuration)

    ua.on('registered', () => {
      console.log('WebRTC: Registered successfully')
      set({ isRegistered: true, sipAccount: { username, password, domain } })
    })

    ua.on('unregistered', () => {
      console.log('WebRTC: Unregistered')
      set({ isRegistered: false })
    })

    ua.on('registrationFailed', (e: any) => {
      console.error('WebRTC: Registration failed', e)
      set({ isRegistered: false })
    })

    ua.on('newRTCSession', (e: any) => {
      const session = e.session
      
      if (session.direction === 'incoming') {
        set({
          currentSession: session,
          callState: {
            id: session.id,
            status: 'ringing',
            direction: 'inbound',
            remoteNumber: session.remote_identity.uri.user,
            duration: 0,
            startTime: null,
          }
        })
      }

      session.on('accepted', () => {
        console.log('WebRTC: Call accepted')
        set(state => ({
          callState: {
            ...state.callState,
            status: 'active',
            startTime: new Date(),
          }
        }))
      })

      session.on('ended', () => {
        console.log('WebRTC: Call ended')
        set({
          currentSession: null,
          callState: {
            id: null,
            status: 'idle',
            direction: null,
            remoteNumber: null,
            duration: 0,
            startTime: null,
          },
          isMuted: false,
          isOnHold: false,
        })
      })

      session.on('failed', () => {
        console.log('WebRTC: Call failed')
        set({
          currentSession: null,
          callState: {
            id: null,
            status: 'idle',
            direction: null,
            remoteNumber: null,
            duration: 0,
            startTime: null,
          }
        })
      })
    })

    set({ userAgent: ua })
    ua.start()
  },

  unregister: () => {
    const { userAgent } = get()
    if (userAgent) {
      userAgent.stop()
      set({ 
        userAgent: null, 
        isRegistered: false, 
        sipAccount: null,
        currentSession: null,
        callState: {
          id: null,
          status: 'idle',
          direction: null,
          remoteNumber: null,
          duration: 0,
          startTime: null,
        }
      })
    }
  },

  makeCall: (number: string) => {
    const { userAgent, sipAccount } = get()
    
    if (!userAgent || !sipAccount) {
      console.error('WebRTC: Not registered')
      return
    }

    const eventHandlers = {
      progress: () => {
        console.log('WebRTC: Call in progress')
        set(state => ({
          callState: { ...state.callState, status: 'connecting' }
        }))
      },
      accepted: () => {
        console.log('WebRTC: Call accepted')
        set(state => ({
          callState: {
            ...state.callState,
            status: 'active',
            startTime: new Date(),
          }
        }))
      },
      ended: () => {
        console.log('WebRTC: Call ended')
        set({
          currentSession: null,
          callState: {
            id: null,
            status: 'idle',
            direction: null,
            remoteNumber: null,
            duration: 0,
            startTime: null,
          }
        })
      },
    }

    const options = {
      eventHandlers,
      mediaConstraints: { audio: true, video: false }
    }

    const session = userAgent.call(`sip:${number}@${sipAccount.domain}`, options)
    
    set({
      currentSession: session,
      callState: {
        id: session.id,
        status: 'connecting',
        direction: 'outbound',
        remoteNumber: number,
        duration: 0,
        startTime: null,
      }
    })
  },

  answerCall: () => {
    const { currentSession } = get()
    if (currentSession) {
      const options = {
        mediaConstraints: { audio: true, video: false }
      }
      currentSession.answer(options)
    }
  },

  hangupCall: () => {
    const { currentSession } = get()
    if (currentSession) {
      currentSession.terminate()
    }
  },

  toggleMute: () => {
    const { currentSession, isMuted } = get()
    if (currentSession) {
      if (isMuted) {
        currentSession.unmute()
      } else {
        currentSession.mute()
      }
      set({ isMuted: !isMuted })
    }
  },

  toggleHold: () => {
    const { currentSession, isOnHold } = get()
    if (currentSession) {
      if (isOnHold) {
        currentSession.unhold()
      } else {
        currentSession.hold()
      }
      set({ isOnHold: !isOnHold })
    }
  },
}))

// Duration timer
setInterval(() => {
  const state = useWebRTCStore.getState()
  if (state.callState.status === 'active' && state.callState.startTime) {
    const duration = Math.floor((Date.now() - state.callState.startTime.getTime()) / 1000)
    useWebRTCStore.setState(prevState => ({
      callState: { ...prevState.callState, duration }
    }))
  }
}, 1000)