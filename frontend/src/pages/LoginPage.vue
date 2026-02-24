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
        Pas encore de compte ? <span class="text-indigo-600 font-medium cursor-pointer hover:underline">Créer un compte</span>
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import axios from 'axios'

// Typage de l'utilisateur
interface User {
  name: string
  [key: string]: any
}

// Typage de l'événement émis
const emit = defineEmits<{
  (e: 'login-success', payload: { access_token: string; user: User }): void
}>()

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
    const res = await axios.post('http://localhost/api/users/login', {
      email: email.value,
      password: password.value,
    })

    // Sauvegarder le token dans le localStorage
    localStorage.setItem('access_token', res.data.access_token)
    localStorage.setItem('user', JSON.stringify(res.data.user))

    // On émet l'événement avec le token et l'user
    emit('login-success', {
      access_token: res.data.access_token,
      user: res.data.user,
    })

    // On vide les champs et erreurs
    email.value = ''
    password.value = ''
    errorMessage.value = ''
  } catch (err: any) {
    errorMessage.value = err.response?.data?.message || 'Erreur de connexion'
  } finally {
    isLoading.value = false
  }
}
</script>