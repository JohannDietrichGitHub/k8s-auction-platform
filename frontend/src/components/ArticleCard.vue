<script setup lang="ts">
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import { CATEGORIES, CONDITIONS, type Article } from '@/services/api'

const props = defineProps<{ article: Article }>()

const formatPrice = (price: number) =>
  new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(price)

const timeRemaining = computed(() => {
  const now = new Date()
  const end = new Date(props.article.ends_at)
  const diff = end.getTime() - now.getTime()
  if (diff <= 0) return 'Terminée'
  const days = Math.floor(diff / (1000 * 60 * 60 * 24))
  const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))
  const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))
  if (days > 0) return `${days}j ${hours}h`
  if (hours > 0) return `${hours}h ${minutes}m`
  return `${minutes}m`
})

const isUrgent = computed(() => {
  const diff = new Date(props.article.ends_at).getTime() - Date.now()
  return diff > 0 && diff < 1000 * 60 * 60 * 24
})

const categoryColors: Record<string, string> = {
  electronique: 'bg-blue-100 text-blue-700',
  mode: 'bg-pink-100 text-pink-700',
  maison: 'bg-amber-100 text-amber-700',
  sport: 'bg-green-100 text-green-700',
  art: 'bg-purple-100 text-purple-700',
  vehicules: 'bg-red-100 text-red-700',
  livres: 'bg-orange-100 text-orange-700',
  jeux: 'bg-cyan-100 text-cyan-700',
  musique: 'bg-indigo-100 text-indigo-700',
  autre: 'bg-gray-100 text-gray-700',
}
</script>

<template>
  <RouterLink
    :to="{ name: 'article-detail', params: { id: article._id || article.id } }"
    class="block bg-white rounded-xl border border-gray-200 hover:border-indigo-300 hover:shadow-lg transition-all duration-200 overflow-hidden group"
  >
    <!-- Header with category and time -->
    <div class="p-4 pb-0">
      <div class="flex items-center justify-between mb-3">
        <span :class="['text-xs font-semibold px-2.5 py-1 rounded-full', categoryColors[article.category] || 'bg-gray-100 text-gray-700']">
          {{ CATEGORIES[article.category] || article.category }}
        </span>
        <span :class="['text-xs font-semibold px-2.5 py-1 rounded-full', isUrgent ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600']">
          {{ timeRemaining }}
        </span>
      </div>

      <!-- Title -->
      <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-2 group-hover:text-indigo-600 transition-colors">
        {{ article.title }}
      </h3>

      <!-- Description -->
      <p class="text-sm text-gray-500 line-clamp-2 mb-3">{{ article.description }}</p>
    </div>

    <!-- Meta -->
    <div class="px-4 pb-3">
      <div class="flex items-center gap-2 text-xs text-gray-500 mb-3">
        <span class="bg-gray-100 px-2 py-0.5 rounded">{{ CONDITIONS[article.condition] || article.condition }}</span>
        <span>·</span>
        <span>par {{ article.seller_name }}</span>
      </div>
    </div>

    <!-- Price section -->
    <div class="bg-gray-50 border-t border-gray-100 px-4 py-3">
      <div class="flex items-end justify-between">
        <div>
          <p class="text-xs text-gray-500">Prix actuel</p>
          <p class="text-xl font-bold text-indigo-600">{{ formatPrice(article.current_price) }}</p>
        </div>
        <div class="text-right">
          <p class="text-xs text-gray-500">{{ article.bids_count }} enchère{{ article.bids_count > 1 ? 's' : '' }}</p>
          <p class="text-xs text-gray-400">Début : {{ formatPrice(article.starting_price) }}</p>
        </div>
      </div>
    </div>
  </RouterLink>
</template>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
