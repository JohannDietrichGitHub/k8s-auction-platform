<script setup lang="ts">
import { ref } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import { createArticle, CATEGORIES, type CreateArticlePayload } from '@/services/api'

const router = useRouter()
const loading = ref(false)
const error = ref('')

const form = ref<CreateArticlePayload>({
  title: '',
  description: '',
  category: 'electronique',
  condition: 'bon',
  starting_price: 10,
  seller_name: '',
  ends_at: '',
})

const conditions = [
  { value: 'neuf', label: 'Neuf' },
  { value: 'comme_neuf', label: 'Comme neuf' },
  { value: 'bon', label: 'Bon état' },
  { value: 'correct', label: 'Correct' },
  { value: 'pour_pieces', label: 'Pour pièces' },
]

const getMinDate = () => {
  const d = new Date()
  d.setDate(d.getDate() + 1)
  return d.toISOString().slice(0, 16)
}

const submit = async () => {
  error.value = ''
  if (!form.value.title || !form.value.description || !form.value.seller_name || !form.value.ends_at) {
    error.value = 'Veuillez remplir tous les champs obligatoires.'
    return
  }

  loading.value = true
  try {
    const article = await createArticle(form.value)
    const articleId = article._id || article.id
    router.push({ name: 'article-detail', params: { id: articleId } })
  } catch (err: any) {
    if (err.response?.data?.errors) {
      const messages = Object.values(err.response.data.errors).flat()
      error.value = (messages as string[]).join(', ')
    } else {
      error.value = err.response?.data?.message || 'Erreur lors de la création.'
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Back -->
    <RouterLink to="/" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-indigo-600 mb-6 transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
      Retour aux enchères
    </RouterLink>

    <div class="bg-white border border-gray-200 rounded-xl p-6 sm:p-8">
      <h1 class="text-2xl font-bold text-gray-900 mb-1">Mettre un article en enchère</h1>
      <p class="text-sm text-gray-500 mb-8">Remplissez les informations de votre article pour le proposer aux enchères.</p>

      <!-- Error -->
      <div v-if="error" class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
        {{ error }}
      </div>

      <form @submit.prevent="submit" class="space-y-6">
        <!-- Title -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Titre de l'article *</label>
          <input
            v-model="form.title"
            type="text"
            placeholder="ex: MacBook Pro M3 14 pouces"
            :disabled="loading"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:bg-gray-100"
          />
        </div>

        <!-- Description -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
          <textarea
            v-model="form.description"
            rows="4"
            placeholder="Décrivez votre article en détail : état, accessoires inclus, raison de la vente..."
            :disabled="loading"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:bg-gray-100 resize-none"
          />
        </div>

        <!-- Category + Condition -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie *</label>
            <select
              v-model="form.category"
              :disabled="loading"
              class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:bg-gray-100 bg-white"
            >
              <option v-for="(label, key) in CATEGORIES" :key="key" :value="key">{{ label }}</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">État *</label>
            <select
              v-model="form.condition"
              :disabled="loading"
              class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:bg-gray-100 bg-white"
            >
              <option v-for="c in conditions" :key="c.value" :value="c.value">{{ c.label }}</option>
            </select>
          </div>
        </div>

        <!-- Price + End date -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Prix de départ (€) *</label>
            <input
              v-model.number="form.starting_price"
              type="number"
              min="1"
              step="1"
              :disabled="loading"
              class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:bg-gray-100"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date de fin *</label>
            <input
              v-model="form.ends_at"
              type="datetime-local"
              :min="getMinDate()"
              :disabled="loading"
              class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:bg-gray-100"
            />
          </div>
        </div>

        <!-- Seller name -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Votre nom *</label>
          <input
            v-model="form.seller_name"
            type="text"
            placeholder="ex: Pierre D."
            :disabled="loading"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:bg-gray-100"
          />
        </div>

        <!-- Submit -->
        <button
          type="submit"
          :disabled="loading"
          class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:bg-indigo-400 text-white font-semibold py-3 px-4 rounded-lg text-sm transition-colors"
        >
          <span v-if="loading">Création en cours...</span>
          <span v-else>Mettre en enchère</span>
        </button>
      </form>
    </div>
  </div>
</template>
