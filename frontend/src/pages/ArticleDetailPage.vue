<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import { getArticle, getArticleBids, placeBid, CATEGORIES, CONDITIONS, type Article, type Bid } from '@/services/api'
import { useAuth } from '../stores/auth'

const isLoggedIn = useAuth().isLoggedIn


const route = useRoute()
const article = ref<Article | null>(null)
const bids = ref<Bid[]>([])
const loading = ref(false)
const error = ref('')

const bidderName = ref('')
const bidAmount = ref(0)
const bidLoading = ref(false)
const bidError = ref('')
const bidSuccess = ref(false)

const formatPrice = (price: number) =>
  new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(price)

const formatDate = (date: string) =>
  new Date(date).toLocaleDateString('fr-FR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })

const timeRemaining = computed(() => {
  if (!article.value) return ''
  const now = new Date()
  const end = new Date(article.value.ends_at)
  const diff = end.getTime() - now.getTime()
  if (diff <= 0) return 'Enchère terminée'
  const days = Math.floor(diff / (1000 * 60 * 60 * 24))
  const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))
  const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))
  if (days > 0) return `${days}j ${hours}h ${minutes}m`
  if (hours > 0) return `${hours}h ${minutes}m`
  return `${minutes} minutes`
})

const isActive = computed(() => article.value?.status === 'active')

const fetchData = async () => {
  loading.value = true
  error.value = ''
  try {
    const id = route.params.id as string
    const [articleData, bidsData] = await Promise.all([getArticle(id), getArticleBids(id)])
    article.value = articleData
    bids.value = bidsData
    bidAmount.value = Math.ceil(articleData.current_price + 1)
  } catch {
    error.value = 'Impossible de charger cet article.'
  } finally {
    loading.value = false
  }
}

const submitBid = async () => {
  if (!article.value) return
  if (!bidderName.value.trim()) {
    bidError.value = 'Veuillez entrer votre nom.'
    return
  }
  if (bidAmount.value <= article.value.current_price) {
    bidError.value = `Le montant doit être supérieur à ${formatPrice(article.value.current_price)}`
    return
  }

  bidLoading.value = true
  bidError.value = ''
  bidSuccess.value = false

  try {
    const articleId = article.value._id || article.value.id
    await placeBid(articleId!, { bidder_name: bidderName.value, amount: bidAmount.value })
    bidSuccess.value = true
    bidderName.value = ''
    await fetchData()
    setTimeout(() => (bidSuccess.value = false), 3000)
  } catch (err: any) {
    bidError.value = err.response?.data?.error || "Erreur lors du placement de l'enchère."
  } finally {
    bidLoading.value = false
  }
}

onMounted(fetchData)
</script>

<template>
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Back -->
    <RouterLink to="/" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-indigo-600 mb-6 transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
      Retour aux enchères
    </RouterLink>

    <!-- Loading -->
    <div v-if="loading" class="flex justify-center py-20">
      <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-600"></div>
    </div>

    <!-- Error -->
    <div v-else-if="error" class="text-center py-20">
      <p class="text-red-500 mb-4">{{ error }}</p>
      <RouterLink to="/" class="text-indigo-600 hover:underline">Retour</RouterLink>
    </div>

    <!-- Content -->
    <div v-else-if="article" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Left: Article details -->
      <div class="lg:col-span-2 space-y-6">
        <!-- Title & meta -->
        <div>
          <div class="flex items-center gap-2 mb-3">
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-indigo-100 text-indigo-700">
              {{ CATEGORIES[article.category] || article.category }}
            </span>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-gray-100 text-gray-600">
              {{ CONDITIONS[article.condition] || article.condition }}
            </span>
            <span v-if="isActive" class="text-xs font-semibold px-2.5 py-1 rounded-full bg-green-100 text-green-700">
              En cours
            </span>
            <span v-else class="text-xs font-semibold px-2.5 py-1 rounded-full bg-red-100 text-red-700">
              Terminée
            </span>
          </div>
          <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ article.title }}</h1>
          <p class="text-sm text-gray-500">
            Mis en vente par <span class="font-medium text-gray-700">{{ article.seller_name }}</span>
            · {{ formatDate(article.created_at) }}
          </p>
        </div>

        <!-- Description -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
          <h2 class="text-lg font-semibold text-gray-900 mb-3">Description</h2>
          <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ article.description }}</p>
        </div>

        <!-- Bids history -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
          <h2 class="text-lg font-semibold text-gray-900 mb-4">
            Historique des enchères ({{ bids.length }})
          </h2>
          <div v-if="bids.length === 0" class="text-center py-6 text-gray-400 text-sm">
            Aucune enchère pour le moment. Soyez le premier !
          </div>
          <div v-else class="space-y-3">
            <div
              v-for="(bid, index) in bids"
              :key="bid._id"
              :class="['flex items-center justify-between p-3 rounded-lg', index === 0 ? 'bg-indigo-50 border border-indigo-100' : 'bg-gray-50']"
            >
              <div class="flex items-center gap-3">
                <div :class="['w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold', index === 0 ? 'bg-indigo-600 text-white' : 'bg-gray-300 text-gray-600']">
                  {{ bid.bidder_name.charAt(0).toUpperCase() }}
                </div>
                <div>
                  <p class="text-sm font-medium text-gray-900">{{ bid.bidder_name }}</p>
                  <p class="text-xs text-gray-500">{{ formatDate(bid.created_at) }}</p>
                </div>
              </div>
              <span :class="['font-bold', index === 0 ? 'text-indigo-600' : 'text-gray-700']">
                {{ formatPrice(bid.amount) }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: Bid panel -->
      <div class="lg:col-span-1">
        <div class="bg-white border border-gray-200 rounded-xl p-6 sticky top-24 space-y-5">
          <!-- Current price -->
          <div class="text-center pb-5 border-b border-gray-100">
            <p class="text-sm text-gray-500 mb-1">Prix actuel</p>
            <p class="text-3xl font-bold text-indigo-600">{{ formatPrice(article.current_price) }}</p>
            <p class="text-xs text-gray-400 mt-1">Prix de départ : {{ formatPrice(article.starting_price) }}</p>
          </div>

          <!-- Stats -->
          <div class="grid grid-cols-2 gap-4 pb-5 border-b border-gray-100">
            <div class="text-center">
              <p class="text-2xl font-bold text-gray-900">{{ article.bids_count }}</p>
              <p class="text-xs text-gray-500">enchère{{ article.bids_count > 1 ? 's' : '' }}</p>
            </div>
            <div class="text-center">
              <p class="text-2xl font-bold text-gray-900">{{ timeRemaining }}</p>
              <p class="text-xs text-gray-500">restant</p>
            </div>
          </div>

          <!-- Bid form -->
          <div v-if="isActive">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Placer une enchère</h3>

            <div v-if="bidSuccess" class="mb-3 p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
              Enchère placée avec succès !
            </div>
            <div v-if="bidError" class="mb-3 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
              {{ bidError }}
            </div>

            <form @submit.prevent="submitBid" class="space-y-3">
              <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Votre nom</label>
                <input
                  v-model="bidderName"
                  type="text"
                  placeholder="ex: Jean D."
                  :disabled="bidLoading"
                  class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:bg-gray-100"
                />
              </div>
              <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Montant (€)</label>
                <input
                  v-model.number="bidAmount"
                  type="number"
                  :min="article.current_price + 1"
                  step="1"
                  :disabled="bidLoading"
                  class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:bg-gray-100"
                />
                <p class="text-xs text-gray-400 mt-1">Min. {{ formatPrice(article.current_price + 1) }}</p>
              </div>
              <button
                type="submit"
                :disabled="bidLoading || !isLoggedIn"
                class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition-colors"
              >
                <span v-if="bidLoading">Placement en cours...</span>
                <span v-else-if="!isLoggedIn">Connectez-vous pour enchérir</span>
                <span v-else>Enchérir {{ formatPrice(bidAmount) }}</span>
              </button>
              
              <RouterLink
                v-if="!isLoggedIn"
                to="/login"
                class="block text-center text-sm text-indigo-600 hover:underline mt-2"
              >
                Se connecter
              </RouterLink>
            </form>
          </div>

          <div v-else class="text-center py-4">
            <p class="text-sm text-gray-500">Cette enchère est terminée.</p>
          </div>

          <!-- End date -->
          <p class="text-xs text-gray-400 text-center">
            Fin : {{ formatDate(article.ends_at) }}
          </p>
        </div>
      </div>
    </div>
  </div>
</template>
