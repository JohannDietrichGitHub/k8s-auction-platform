<template>
  <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12">
    <div class="w-full max-w-md bg-white border border-gray-200 rounded-xl p-6 sm:p-8">
      <!-- Header -->
      <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Créer un compte</h1>
        <p class="text-sm text-gray-500">Inscrivez-vous pour commencer à enchérir.</p>
      </div>

      <!-- Error Message -->
      <div v-if="errorMessage" class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
        {{ errorMessage }}
      </div>

      <form @submit.prevent="register" class="space-y-4">
        <!-- Name -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Nom d'utilisateur *</label>
          <input
            v-model="name"
            type="text"
            placeholder="ex: Jean Dupont"
            :disabled="isLoading"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:bg-gray-100"
          />
        </div>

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
            placeholder="Au moins 8 caractères avec majuscule et caractère spécial"
            :disabled="isLoading"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:bg-gray-100"
          />
        </div>

        <!-- Password Confirmation -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer le mot de passe *</label>
          <input
            v-model="passwordConfirmation"
            type="password"
            placeholder="Confirmer votre mot de passe"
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
          <span v-if="isLoading">Création en cours...</span>
          <span v-else>Créer un compte</span>
        </button>
      </form>

      <!-- Footer -->
      <p class="text-center text-xs text-gray-500 mt-6">
        Déjà inscrit ? <RouterLink to="/login" class="text-indigo-600 font-medium hover:underline">Se connecter</RouterLink>
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import { postRegister, getProfile } from '../services/api'
import { useAuth } from '../stores/auth'

const router = useRouter()
const { setLoggedIn } = useAuth()

// Variables réactives
const name = ref('')
const email = ref('')
const password = ref('')
const passwordConfirmation = ref('')
const errorMessage = ref('')
const isLoading = ref(false)

// Fonction d'inscription
async function register() {
  errorMessage.value = ''
  
  if (!name.value.trim() || !email.value.trim() || !password.value.trim() || !passwordConfirmation.value.trim()) {
    errorMessage.value = 'Veuillez remplir tous les champs.'
    return
  }

  if (password.value !== passwordConfirmation.value) {
    errorMessage.value = 'Les mots de passe ne correspondent pas.'
    return
  }

  isLoading.value = true

  try {
    await postRegister(name.value, email.value, password.value, passwordConfirmation.value)

    // Récupérer les infos utilisateur et mettre à jour le store
    const profileRes = await getProfile()
    setLoggedIn(profileRes.user)

    // Vider les champs et rediriger
    name.value = ''
    email.value = ''
    password.value = ''
    passwordConfirmation.value = ''
    errorMessage.value = ''
    
    // Rediriger vers la page d'accueil
    router.push('/')
  } catch (err: any) {
    errorMessage.value = err.response?.data?.message || 'Erreur lors de l\'inscription'
  } finally {
    isLoading.value = false
  }
}
</script>