<template>
  <div>
    <h2>Inscription</h2>
    <input v-model="username" placeholder="Utilisateur" />
    <input v-model="email" placeholder="Email" />
    <input v-model="password" type="password" placeholder="Mot de passe" />
    <input v-model="confirm_password" type="password" placeholder="Confirmation Mot de passe" />
    <button @click="register">S'inscrire</button>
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
const username = ref('');
const email = ref('');
const password = ref('');
const confirm_password = ref('');
const errorMessage = ref('');

// Fonction de connexion
async function register() {
  try {
    const res = await axios.post('http://localhost/api/users/register', {
      name: username.value,
      email: email.value,
      password: password.value,
      password_confirmation: confirm_password.value
    });

    // On émet l'événement avec le token et l'user
    emit('login-success', {
      access_token: res.data.access_token,
      user: res.data.user
    });

    // On vide les champs et erreurs
    username.value = '';
    email.value = '';
    password.value = '';
    confirm_password.value = '';
    errorMessage.value = '';

  } catch (err: any) {
    errorMessage.value = err.response?.data?.message || 'Erreur de connexion';
  }
}
</script>