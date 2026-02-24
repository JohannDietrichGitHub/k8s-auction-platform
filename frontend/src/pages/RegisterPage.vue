<template>
  <div>
    <h2>Connexion</h2>
    <input v-model="email" placeholder="Email" />
    <input v-model="password" type="password" placeholder="Mot de passe" />
    <button
     class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors"
     @click="login">Se connecter</button>
    <p v-if="errorMessage">{{ errorMessage }}</p>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import axios from 'axios';

// Typage de l'utilisateur
interface User {
  name: string;
  [key: string]: any;
}

// Typage de l'événement émis
const emit = defineEmits<{
  (e: 'login-success', payload: { access_token: string; user: User }): void
}>();

// Variables réactives
const email = ref('');
const password = ref('');
const errorMessage = ref('');

// Fonction de connexion
async function login() {
  try {
    const res = await axios.post('http://localhost/api/users/login', {
      email: email.value,
      password: password.value
    });

    // On émet l'événement avec le token et l'user
    emit('login-success', {
      access_token: res.data.access_token,
      user: res.data.user
    });

    // On vide les champs et erreurs
    email.value = '';
    password.value = '';
    errorMessage.value = '';

  } catch (err: any) {
    errorMessage.value = err.response?.data?.message || 'Erreur de connexion';
  }
}
</script>