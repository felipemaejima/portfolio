import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import client from '../api/client'

/**
 * Holds the Sanctum bearer token and the authenticated admin. The token is kept
 * in localStorage so the session survives reloads (the XSS trade-off of storage
 * over memory is accepted for this single-admin panel).
 */
export const useAuthStore = defineStore('auth', () => {
    const token = ref(localStorage.getItem('token') || null)
    const user = ref(null)

    const isAuthenticated = computed(() => !!token.value)
    const isAdmin = computed(() => user.value?.role === 'admin')

    function setToken(value) {
        token.value = value
        if (value) {
            localStorage.setItem('token', value)
        } else {
            localStorage.removeItem('token')
        }
    }

    async function login(email, password) {
        const { data } = await client.post('/login', { email, password })
        setToken(data.token)
        user.value = data.data
        return user.value
    }

    async function fetchMe() {
        if (!token.value) return null
        try {
            const { data } = await client.get('/me')
            user.value = data.data
        } catch {
            setToken(null)
            user.value = null
        }
        return user.value
    }

    async function logout() {
        try {
            await client.post('/logout')
        } catch {
            // ignore — clear locally regardless
        }
        setToken(null)
        user.value = null
    }

    return { token, user, isAuthenticated, isAdmin, setToken, login, fetchMe, logout }
})
