<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const isLoggedIn = ref(false)
const user = ref<any>(null)

const checkAuth = async () => {
  const token = localStorage.getItem('access_token')
  if (!token) {
    isLoggedIn.value = false
    return
  }

  try {
    const res = await axios.get('http://localhost/api/users/profile', {
      headers: { Authorization: `Bearer ${token}` }
    })
    user.value = res.data.user
    isLoggedIn.value = true
  } catch (err) {
    // Token invalide, on le supprime
    localStorage.removeItem('access_token')
    localStorage.removeItem('user')
    isLoggedIn.value = false
  }
}

const logout = () => {
  localStorage.removeItem('access_token')
  localStorage.removeItem('user')
  isLoggedIn.value = false
  user.value = null
  router.push('/')
}

onMounted(checkAuth)
</script>

<template>
  <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <RouterLink to="/" class="flex items-center gap-2">
          <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
            </svg>
          </div>
          <span class="text-xl font-bold text-gray-900">Collector Shop</span>
        </RouterLink>

        <div class="flex items-center gap-4">
          <RouterLink
            to="/"
            class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors"
          >
            Enchères
          </RouterLink>
          <RouterLink
            to="/sell"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors"
          >
            Vendre un article
          </RouterLink>

          <!-- Si pas connecté -->
          <template v-if="!isLoggedIn">
            <RouterLink
              to="/login"
              class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors"
            >
              Connexion
            </RouterLink>
            <RouterLink
              to="/register"
              class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors"
            >
              Inscription
            </RouterLink>
          </template>

          <!-- Si connecté -->
          <template v-else>
            <div class="flex items-center gap-3">
              <span class="text-sm text-gray-600">{{ user?.name }}</span>
              <button
                @click="logout"
                class="text-gray-600 hover:text-red-600 px-3 py-2 rounded-md text-sm font-medium transition-colors"
              >
                Déconnexion
              </button>
            </div>
          </template>
        </div>
      </div>
    </div>
  </nav>
</template>
