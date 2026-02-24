<script setup lang="ts">
import { ref } from 'vue'
import axios from 'axios'

interface Props {
  articleId: string
  currentPrice: number
  isOpen: boolean
}

interface Emits {
  (e: 'close'): void
  (e: 'bid-placed'): void
}

const props = defineProps<Props>()
const emit = defineEmits<Emits>()

const bidAmount = ref<number>(props.currentPrice + 1)
const bidderId = ref('')
const loading = ref(false)
const error = ref('')
const success = ref(false)
const apiUrl = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'

const placeBid = async () => {
  if (!bidderId.value.trim()) {
    error.value = 'Veuillez entrer votre ID'
    return
  }

  if (bidAmount.value <= props.currentPrice) {
    error.value = `L'enchère doit être supérieure à ${props.currentPrice}€`
    return
  }

  loading.value = true
  error.value = ''
  success.value = false

  try {
    await axios.post(`${apiUrl}/articles/${props.articleId}/bid`, {
      bidder_id: bidderId.value,
      amount: bidAmount.value
    })

    success.value = true
    setTimeout(() => {
      emit('bid-placed')
      emit('close')
    }, 1500)
  } catch (err: any) {
    error.value = err.response?.data?.error || 'Erreur lors du placement de l\'enchère'
  } finally {
    loading.value = false
  }
}

const handleClose = () => {
  if (!loading.value) {
    bidAmount.value = props.currentPrice + 1
    bidderId.value = ''
    error.value = ''
    success.value = false
    emit('close')
  }
}
</script>

<template>
  <div v-if="isOpen" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
      <!-- Header -->
      <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
        <h2 class="text-xl font-bold text-slate-900">Placer une enchère</h2>
        <button
          @click="handleClose"
          :disabled="loading"
          class="text-slate-400 hover:text-slate-600 disabled:opacity-50"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Body -->
      <div class="px-6 py-4">
        <!-- Success Message -->
        <div v-if="success" class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
          ✓ Enchère placée avec succès!
        </div>

        <!-- Error Message -->
        <div v-if="error" class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
          {{ error }}
        </div>

        <!-- Form -->
        <form v-if="!success" @submit.prevent="placeBid" class="space-y-4">
          <!-- Bidder ID -->
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Votre ID</label>
            <input
              v-model="bidderId"
              type="text"
              placeholder="Entrez votre identifiant"
              :disabled="loading"
              class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-slate-100"
            />
          </div>

          <!-- Bid Amount -->
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Montant de l'enchère</label>
            <div class="relative">
              <span class="absolute left-4 top-2.5 text-slate-500">€</span>
              <input
                v-model.number="bidAmount"
                type="number"
                :min="currentPrice + 1"
                step="1"
                :disabled="loading"
                class="w-full pl-8 pr-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-slate-100"
              />
            </div>
            <p class="mt-1 text-xs text-slate-500">Minimum: {{ currentPrice + 1 }}€</p>
          </div>

          <!-- Submit Button -->
          <button
            type="submit"
            :disabled="loading"
            class="w-full bg-blue-600 hover:bg-blue-700 disabled:bg-blue-400 text-white font-semibold py-2 px-4 rounded-lg transition-colors disabled:cursor-not-allowed"
          >
            <span v-if="loading" class="flex items-center justify-center">
              <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                ></path>
              </svg>
              Placement en cours...
            </span>
            <span v-else>Placer l'enchère</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</template>
