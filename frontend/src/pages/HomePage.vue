<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { getArticles, CATEGORIES, type Article } from '@/services/api'
import ArticleCard from '@/components/ArticleCard.vue'

const articles = ref<Article[]>([])
const loading = ref(false)
const error = ref('')
const selectedCategory = ref('')
const searchQuery = ref('')

const fetchArticles = async () => {
  loading.value = true
  error.value = ''
  try {
    const params = selectedCategory.value ? { category: selectedCategory.value } : undefined
    articles.value = await getArticles(params)
  } catch (err) {
    console.error('Error fetching articles:', err)
    error.value = 'Impossible de charger les articles.'
  } finally {
    loading.value = false
  }
}

const filteredArticles = computed(() => {
  if (!searchQuery.value) return articles.value
  const q = searchQuery.value.toLowerCase()
  return articles.value.filter(
    (a) => a.title.toLowerCase().includes(q) || a.description.toLowerCase().includes(q),
  )
})

const getArticleId = (article: Article) => article._id || article.id || ''

const activeCount = computed(() => articles.value.filter((a) => a.status === 'active').length)

onMounted(fetchArticles)
</script>

<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Hero -->
    <div class="mb-10">
      <h1 class="text-3xl font-bold text-gray-900 mb-2">Enchères en cours</h1>
      <p class="text-gray-500">{{ activeCount }} article{{ activeCount > 1 ? 's' : '' }} disponible{{ activeCount > 1 ? 's' : '' }}</p>
    </div>

    <!-- Filters -->
    <div class="flex flex-col sm:flex-row gap-3 mb-8">
      <div class="relative flex-1">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Rechercher un article..."
          class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
        />
      </div>
      <div class="flex gap-2 flex-wrap">
        <button
          @click="selectedCategory = ''; fetchArticles()"
          :class="['px-4 py-2.5 rounded-lg text-sm font-medium transition-colors', !selectedCategory ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']"
        >
          Tout
        </button>
        <button
          v-for="(label, key) in CATEGORIES"
          :key="key"
          @click="selectedCategory = key; fetchArticles()"
          :class="['px-4 py-2.5 rounded-lg text-sm font-medium transition-colors', selectedCategory === key ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']"
        >
          {{ label }}
        </button>
      </div>
    </div>

    <!-- Error -->
    <div v-if="error" class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
      {{ error }}
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex justify-center py-20">
      <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-600"></div>
    </div>

    <!-- Articles Grid -->
    <div v-else-if="filteredArticles.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <ArticleCard v-for="article in filteredArticles" :key="getArticleId(article)" :article="article" />
    </div>

    <!-- Empty State -->
    <div v-else class="text-center py-20">
      <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
      </svg>
      <h3 class="text-lg font-medium text-gray-900 mb-1">Aucun article trouvé</h3>
      <p class="text-gray-500 text-sm">Essayez de modifier vos filtres de recherche.</p>
    </div>
  </div>
</template>
