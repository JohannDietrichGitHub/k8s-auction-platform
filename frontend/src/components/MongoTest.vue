<template>
  <div style="padding: 20px; border: 1px solid #ccc; margin-top: 20px">
    <h3>Data MongoDB (Auto-update 2s)</h3>
    <button
      @click="writeData"
      style="padding: 10px; background: #42b983; color: white; border: none; cursor: pointer"
    >
      Ajouter une entrée manuelle
    </button>

    <ul v-if="items.length">
      <li v-for="item in items" :key="item.id">
        <strong>{{ item.name }}</strong> - Numéro: {{ item.random_number }}
      </li>
    </ul>
    <p v-else>Aucune donnée trouvée ou connexion en cours...</p>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import axios from 'axios'

interface MongoItem {
  id: string
  name: string
  random_number: number
  status: string
}

const items = ref<MongoItem[]>([])
let timer: number | undefined

const fetchData = async () => {
  try {
    const response = await axios.get<MongoItem[]>('/api/db-read')
    items.value = response.data
  } catch (error) {
    console.error('Erreur API :', error)
  }
}

const writeData = async () => {
  try {
    await axios.get('/api/db-write')
    await fetchData()
  } catch (error) {
    console.error('Erreur Write :', error)
  }
}

onMounted(() => {
  fetchData() // Premier chargement
  // Update automatique toutes les 2000ms (2 secondes)
  timer = window.setInterval(fetchData, 2000)
})

// TRÈS IMPORTANT : On coupe le timer si on quitte la page pour éviter les fuites de mémoire
onUnmounted(() => {
  if (timer) clearInterval(timer)
})
</script>
