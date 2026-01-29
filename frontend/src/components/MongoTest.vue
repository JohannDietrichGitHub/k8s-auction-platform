<template>
  <div
    style="
      padding: 20px;
      border: 1px solid #ccc;
      margin-top: 20px;
      border-radius: 8px;
      background-color: #f9f9f9;
    "
  >
    <h3>📚 Gestion des Collections (Micro-service)</h3>

    <p v-if="currentPod" style="font-size: 0.8em; color: #666">
      Répondu par le Pod : <code style="background: #eee; padding: 2px 5px">{{ currentPod }}</code>
    </p>

    <button
      @click="writeData"
      style="
        padding: 10px 20px;
        background: #42b983;
        color: white;
        border: none;
        cursor: pointer;
        border-radius: 4px;
        font-weight: bold;
      "
    >
      ➕ Créer une collection de test
    </button>

    <div v-if="items.length" style="margin-top: 20px">
      <ul style="list-style: none; padding: 0">
        <li
          v-for="item in items"
          :key="item._id"
          style="
            padding: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
          "
        >
          <span>
            <strong>{{ item.name }}</strong>
            <small style="color: #888; margin-left: 10px">(N° {{ item.random_number }})</small>
          </span>
          <span style="font-style: italic; font-size: 0.9em; color: #aaa">{{ item.status }}</span>
        </li>
      </ul>
    </div>
    <p v-else style="margin-top: 20px; color: #999">
      Aucune collection trouvée. Cliquez sur le bouton pour en créer une !
    </p>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import axios from 'axios'

interface CollectionItem {
  _id: string
  name: string
  random_number: number
  status: string
  description?: string
}

interface ApiResponse {
  service: string
  pod: string
  data: CollectionItem[]
}

const items = ref<CollectionItem[]>([])
const currentPod = ref<string>('')
let timer: number | undefined

const fetchData = async () => {
  try {
    const response = await axios.get<ApiResponse>('/api/collections')

    items.value = response.data.data
    currentPod.value = response.data.pod
  } catch (error) {
    console.error('Erreur API Collections :', error)
  }
}

const writeData = async () => {
  try {
    await axios.get('/api/collections/test-write')
    await fetchData()
  } catch (error) {
    console.error('Erreur Write Collection :', error)
  }
}

onMounted(() => {
  fetchData()
  timer = window.setInterval(fetchData, 2000)
})

onUnmounted(() => {
  if (timer) clearInterval(timer)
})
</script>
