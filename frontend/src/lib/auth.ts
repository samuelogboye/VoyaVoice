import { create } from 'zustand'
import { persist } from 'zustand/middleware'

export interface User {
  id: number
  name: string
  email: string
  role: 'super_admin' | 'admin' | 'agent' | 'user'
  organization: {
    id: number
    name: string
    domain: string
  }
}

interface AuthState {
  user: User | null
  token: string | null
  isAuthenticated: boolean
  login: (token: string, user: User) => void
  logout: () => void
  updateUser: (user: User) => void
}

export const useAuthStore = create<AuthState>()(
  persist(
    (set) => ({
      user: null,
      token: null,
      isAuthenticated: false,
      login: (token: string, user: User) =>
        set({ user, token, isAuthenticated: true }),
      logout: () =>
        set({ user: null, token: null, isAuthenticated: false }),
      updateUser: (user: User) => set({ user }),
    }),
    {
      name: 'auth-storage',
      partialize: (state) => ({
        user: state.user,
        token: state.token,
        isAuthenticated: state.isAuthenticated,
      }),
    }
  )
)

export class ApiClient {
  private baseURL: string
  private token: string | null

  constructor() {
    this.baseURL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000'
    this.token = null
  }

  setToken(token: string | null) {
    this.token = token
  }

  private async request<T>(
    endpoint: string,
    options: RequestInit = {}
  ): Promise<T> {
    const url = `${this.baseURL}/api${endpoint}`
    
    const headers: HeadersInit = {
      'Content-Type': 'application/json',
      ...options.headers,
    }

    if (this.token) {
      headers.Authorization = `Bearer ${this.token}`
    }

    const response = await fetch(url, {
      ...options,
      headers,
    })

    if (!response.ok) {
      const error = await response.json().catch(() => ({ message: 'An error occurred' }))
      throw new Error(error.message || `HTTP ${response.status}`)
    }

    return response.json()
  }

  async login(email: string, password: string) {
    return this.request<{
      user: User
      token: string
      expires_in: number
    }>('/auth/login', {
      method: 'POST',
      body: JSON.stringify({ email, password }),
    })
  }

  async me() {
    return this.request<{ user: User }>('/auth/me')
  }

  async logout() {
    return this.request('/auth/logout', { method: 'POST' })
  }

  async getSipAccounts(params?: { search?: string; status?: string; page?: number }) {
    const searchParams = new URLSearchParams()
    if (params?.search) searchParams.set('search', params.search)
    if (params?.status) searchParams.set('status', params.status)
    if (params?.page) searchParams.set('page', params.page.toString())
    
    const query = searchParams.toString()
    return this.request(`/sip-accounts${query ? `?${query}` : ''}`)
  }

  async createSipAccount(data: {
    username: string
    display_name: string
    user_id?: number
    call_limit?: number
    codec_preferences?: string[]
  }) {
    return this.request('/sip-accounts', {
      method: 'POST',
      body: JSON.stringify(data),
    })
  }

  async updateSipAccount(id: number, data: {
    display_name?: string
    user_id?: number
    call_limit?: number
    codec_preferences?: string[]
    is_active?: boolean
  }) {
    return this.request(`/sip-accounts/${id}`, {
      method: 'PUT',
      body: JSON.stringify(data),
    })
  }

  async deleteSipAccount(id: number) {
    return this.request(`/sip-accounts/${id}`, { method: 'DELETE' })
  }

  async resetSipAccountPassword(id: number) {
    return this.request(`/sip-accounts/${id}/reset-password`, { method: 'POST' })
  }
}

export const apiClient = new ApiClient()

// Update token when auth state changes
useAuthStore.subscribe((state) => {
  apiClient.setToken(state.token)
})