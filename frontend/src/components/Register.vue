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

function isValidUsername(): boolean {
    return username.value.length >= 4
}

function isValidPassword(): boolean {
    const pwd = password.value

    const minLength = pwd.length >= 8
    const hasUppercase = /[A-Z]/.test(pwd)
    const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>_\-\\[\]\/+=]/.test(pwd)

    return minLength && hasUppercase && hasSpecialChar
}


// Fonction de connexion
async function register() {
    errorMessage.value = ''

    if(!isValidUsername()){
        errorMessage.value = "Le nom d'utilisateur doit posséder au moins 4 caractères"
        return
    }

    if(!isValidPassword()){
        errorMessage.value = "Le mot de passe doit contenir au minimum 8 caractères, une majuscule et un caractère spécial."
        return
    }

    if(password.value !== confirm_password.value){
        errorMessage.value = 'Les mots de passe ne correspondent pas.'
        return
    }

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
    errorMessage.value =
      err.response?.data?.message || "Erreur lors de l'inscription."
  }
}
</script>