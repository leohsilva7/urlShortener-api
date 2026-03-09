<template>
  <form action="" @submit.prevent="onSubmit">
    <div class="div-email">
      <label for="email-id">Email: </label>
      <input type="email" name="" id="email-id" required v-model="formData.email" />
    </div>
    <div class="div-password">
      <label for="password-id">Senha: </label>
      <input type="password" name="" id="password-id" v-model="formData.password" />
    </div>
    <button type="submit">{{ loading ? 'Processando' : 'Logar' }}</button>
    <p v-if="message">{{ message }}</p>
  </form>
</template>
<script setup>
import { useLogin } from '@/composables/useLogin.js';
import { reactive } from 'vue';
import router from '@/router/index.js';
const { message, login, loading } = useLogin();
const formData = reactive({
  email: '',
  password: '',
});
async function onSubmit() {
  try {
    await login(formData);
    formData.email = '';
    formData.password = '';
    await router.push({ name: 'dashboard' });
  } catch (error) {
    console.error('Tentativa de Login Falhou!', error);
  }
}
</script>
