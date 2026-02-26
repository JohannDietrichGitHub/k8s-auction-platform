<template>
  <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12">
    <div class="w-full max-w-md bg-white border border-gray-200 rounded-xl p-6 sm:p-8">
      <!-- Header -->
      <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Connexion</h1>
        <p class="text-sm text-gray-500">Connectez-vous à votre compte pour accéder aux enchères.</p>
      </div>

      <!-- Error Message -->
      <div v-if="errorMessage" class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
        {{ errorMessage }}
      </div>

      <form @submit.prevent="login" class="space-y-4">
        <!-- Email -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Adresse email *</label>
          <input
            v-model="email"
            type="email"
            placeholder="ex: vous@exemple.com"
            :disabled="isLoading"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:bg-gray-100"
          />
        </div>

        <!-- Password -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe *</label>
          <input
            v-model="password"
            type="password"
            placeholder="Votre mot de passe"
            :disabled="isLoading"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:bg-gray-100"
          />
        </div>

        <!-- Submit Button -->
        <button
          type="submit"
          :disabled="isLoading"
          class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:bg-indigo-400 text-white font-semibold py-3 px-4 rounded-lg text-sm transition-colors mt-6"
        >
          <span v-if="isLoading">Connexion en cours...</span>
          <span v-else>Se connecter</span>
        </button>
      </form>

      <!-- Footer -->
      <p class="text-center text-xs text-gray-500 mt-6">
        Pas encore de compte ? <RouterLink to="/register" class="text-indigo-600 font-medium hover:underline">Créer un compte</RouterLink>
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter, useRoute, RouterLink } from 'vue-router'
import { postLogin, getProfile } from '../services/api'
import { useAuth } from '../stores/auth'

const router = useRouter()
const route = useRoute()
const { setLoggedIn } = useAuth()

// Variables réactives
const email = ref('')
const password = ref('')
const errorMessage = ref('')
const isLoading = ref(false)

// Fonction de connexion
async function login() {
  errorMessage.value = ''
  
  if (!email.value.trim() || !password.value.trim()) {
    errorMessage.value = 'Veuillez remplir tous les champs.'
    return
  }

  isLoading.value = true

  try {
    await postLogin(email.value, password.value)
    
    // Récupérer les infos utilisateur et mettre à jour le store
    const profileRes = await getProfile()
    setLoggedIn(profileRes.user)

    // Vider les champs et rediriger
    email.value = ''
    password.value = ''
    errorMessage.value = ''
    
    // Rediriger vers la page demandée ou l'accueil
    const redirect = route.query.redirect as string || '/'
    router.push(redirect)
  } catch (err: any) {
    errorMessage.value = err.response?.data?.message || 'Erreur de connexion'
  } finally {
    isLoading.value = false
  }
}
</script>