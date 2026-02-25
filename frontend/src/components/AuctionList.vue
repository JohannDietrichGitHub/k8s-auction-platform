<script setup lang="ts">
import { ref, onMounted } from 'vue'
import axios from 'axios'
import BidModal from './BidModal.vue'

interface Article {
  _id: string
  title: string
  description: string
  image_url?: string
  starting_price: number
  current_price: number
  seller_id: string
  status: string
  bids_count: number
  ends_at: string
  created_at: string
}

const articles = ref<Article[]>([])
const loading = ref(false)
const error = ref('')
const apiUrl = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'
const selectedArticleId = ref<string | null>(null)
const isBidModalOpen = ref(false)

const fetchArticles = async () => {
  loading.value = true
  error.value = ''
  try {
    const response = await axios.get(`${apiUrl}/articles`)
    articles.value = response.data.data || []
  } catch (err) {
    error.value = 'Erreur lors du chargement des articles'
    console.error(err)
  } finally {
    loading.value = false
  }
}

const formatPrice = (price: number) => {
  return new Intl.NumberFormat('fr-FR', {
    style: 'currency',
    currency: 'EUR'
  }).format(price)
}

const formatDate = (date: string) => {
  return new Date(date).toLocaleDateString('fr-FR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const getTimeRemaining = (endsAt: string) => {
  const now = new Date()
  const end = new Date(endsAt)
  const diff = end.getTime() - now.getTime()

  if (diff <= 0) return 'Terminée'

  const days = Math.floor(diff / (1000 * 60 * 60 * 24))
  const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))
  const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))

  if (days > 0) return `${days}j ${hours}h`
  if (hours > 0) return `${hours}h ${minutes}m`
  return `${minutes}m`
}

const getStatusColor = (status: string) => {
  switch (status) {
    case 'active':
      return 'bg-green-100 text-green-800'
    case 'ended':
      return 'bg-gray-100 text-gray-800'
    case 'sold':
      return 'bg-blue-100 text-blue-800'
    default:
      return 'bg-gray-100 text-gray-800'
  }
}

const openBidModal = (articleId: string) => {
  selectedArticleId.value = articleId
  isBidModalOpen.value = true
}

const closeBidModal = () => {
  isBidModalOpen.value = false
  selectedArticleId.value = null
}

const handleBidPlaced = () => {
  fetchArticles()
}

onMounted(() => {
  fetchArticles()
})
</script>

<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-12 px-4">
    <div class="max-w-7xl mx-auto">
      <!-- Header -->
      <div class="mb-12">
        <h1 class="text-4xl font-bold text-slate-900 mb-2">Enchères en Direct</h1>
        <p class="text-lg text-slate-600">Découvrez nos articles et placez vos enchères</p>
      </div>

      <!-- Error Message -->
      <div v-if="error" class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
        {{ error }}
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="flex justify-center items-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
      </div>

      <!-- Articles Grid -->
      <div v-else-if="articles.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="article in articles"
          :key="article._id"
          class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow overflow-hidden"
        >
          <!-- Image -->
          <div class="relative h-48 bg-gradient-to-br from-slate-200 to-slate-300 overflow-hidden">
            <img
              v-if="article.image_url"
              :src="article.image_url"
              :alt="article.title"
              class="w-full h-full object-cover"
            />
            <div v-else class="w-full h-full flex items-center justify-center">
              <svg
                class="w-16 h-16 text-slate-400"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                />
              </svg>
            </div>

            <!-- Status Badge -->
            <div class="absolute top-3 right-3">
              <span :class="['px-3 py-1 rounded-full text-sm font-semibold', getStatusColor(article.status)]">
                {{ article.status === 'active' ? 'En cours' : article.status }}
              </span>
            </div>

            <!-- Time Remaining -->
            <div class="absolute bottom-3 left-3 bg-black bg-opacity-70 text-white px-3 py-1 rounded-full text-sm font-semibold">
              {{ getTimeRemaining(article.ends_at) }}
            </div>
          </div>

          <!-- Content -->
          <div class="p-4">
            <!-- Title -->
            <h3 class="text-lg font-bold text-slate-900 mb-2 line-clamp-2">{{ article.title }}</h3>

            <!-- Description -->
            <p class="text-sm text-slate-600 mb-4 line-clamp-2">{{ article.description }}</p>

            <!-- Prices -->
            <div class="mb-4 space-y-2">
              <div class="flex justify-between items-center">
                <span class="text-sm text-slate-500">Prix de départ</span>
                <span class="text-sm font-semibold text-slate-700">{{ formatPrice(article.starting_price) }}</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-sm text-slate-500">Prix actuel</span>
                <span class="text-lg font-bold text-blue-600">{{ formatPrice(article.current_price) }}</span>
              </div>
            </div>

            <!-- Bids Info -->
            <div class="mb-4 p-3 bg-slate-50 rounded-lg">
              <div class="flex justify-between items-center">
                <span class="text-sm text-slate-600">Enchères</span>
                <span class="font-bold text-slate-900">{{ article.bids_count }}</span>
              </div>
            </div>

            <!-- Action Button -->
            <button
              @click="openBidModal(article._id)"
              :disabled="article.status !== 'active'"
              class="w-full bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white font-semibold py-2 px-4 rounded-lg transition-colors disabled:cursor-not-allowed"
            >
              {{ article.status === 'active' ? 'Placer une enchère' : 'Enchère terminée' }}
            </button>
          </div>

          <!-- Footer -->
          <div class="px-4 py-3 bg-slate-50 border-t border-slate-200">
            <p class="text-xs text-slate-500">
              Créé le {{ formatDate(article.created_at) }}
            </p>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <svg
          class="mx-auto h-12 w-12 text-slate-400"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"
          />
        </svg>
        <h3 class="mt-2 text-lg font-medium text-slate-900">Aucun article</h3>
        <p class="mt-1 text-slate-500">Il n'y a pas d'articles en enchère pour le moment.</p>
      </div>

      <!-- Bid Modal -->
      <BidModal
        v-if="selectedArticleId"
        :article-id="selectedArticleId"
        :current-price="articles.find(a => a._id === selectedArticleId)?.current_price || 0"
        :is-open="isBidModalOpen"
        @close="closeBidModal"
        @bid-placed="handleBidPlaced"
      />
    </div>
  </div>
</template>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
