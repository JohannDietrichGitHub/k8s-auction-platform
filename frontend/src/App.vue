

<template>

  <div id="app">
    <!-- Si l'utilisateur est connecté, on montre le contenu principal -->
    <div v-if="isAuthenticated">
      <h1>Bienvenue, {{ user?.name }}</h1>
      <button @click="logout">Se déconnecter</button>
    </div>

    <!-- Sinon, on montre le composant login -->
    <Login v-else @login-success="onLoginSuccess"/>
  </div>

  <main>
    <h1>Mon App Collector</h1>
    <MongoTest />
  </main>

</template>


<script setup lang="ts">
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Login from '@/components/Login.vue';
import MongoTest from '@/components/MongoTest.vue';

// Typage de l'utilisateur
interface User {
  name: string;
  [key: string]: any;
}

// Réactifs
const isAuthenticated = ref(false);
const user = ref<User | null>(null);

// Vérifie si le JWT est valide en appelant /profile
async function checkAuth() {
  const token = localStorage.getItem('jwt_token');
  if (!token) {
    isAuthenticated.value = false;
    return;
  }

  try {
    const res = await axios.get('http://localhost/api/users/profile', {
      headers: { Authorization: `Bearer ${token}` }
    });

    user.value = res.data.user;
    isAuthenticated.value = true;

    if (res.data.access_token) {
      localStorage.setItem('jwt_token', res.data.access_token);
    }

  } catch (err) {
    console.log('Token invalide ou expiré', err);
    isAuthenticated.value = false;
    localStorage.removeItem('jwt_token');
  }
}

// appelé quand Login.vue réussit la connexion
function onLoginSuccess(payload: { access_token: string; user: User }) {
  localStorage.setItem('jwt_token', payload.access_token);
  user.value = payload.user;
  isAuthenticated.value = true;
}

// déconnexion
function logout() {
  localStorage.removeItem('jwt_token');
  isAuthenticated.value = false;
  user.value = null;
}

onMounted(() => {
  checkAuth();
});
</script>