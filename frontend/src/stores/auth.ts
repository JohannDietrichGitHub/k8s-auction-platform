import { ref } from 'vue'
import { getProfile, postLogout } from '@/services/api'

// État réactif global
const isLoggedIn = ref(false)
const user = ref<any>(null)
const isLoading = ref(true)

export function useAuth() {
  const checkAuth = async () => {
    isLoading.value = true
    try {
      const res = await getProfile()
      user.value = res.user
      isLoggedIn.value = true
    } catch {
      user.value = null
      isLoggedIn.value = false
    } finally {
      isLoading.value = false
    }
  }

  const setLoggedIn = (userData: any) => {
    user.value = userData
    isLoggedIn.value = true
  }

  const logout = async () => {
    try {
      await postLogout()
    } catch (err) {
      console.error('Logout failed', err)
    }
    user.value = null
    isLoggedIn.value = false
  }

  return {
    isLoggedIn,
    user,
    isLoading,
    checkAuth,
    setLoggedIn,
    logout,
  }
}
