<template>
  <form action="" @submit.prevent="onSubmit">
    <div class="div-name">
      <label for="name-id">Nome: </label>
      <input type="text" name="name" id="name-id" v-model="formData.name" required />
    </div>
    <div class="div-email">
      <label for="email-id">Email: </label>
      <input type="email" name="email" id="email-id" v-model="formData.email" required />
    </div>
    <div class="div-password">
      <label for="password-id">Senha: </label>
      <input
        type="password"
        name="password"
        id="password-id"
        v-model="formData.password"
        required
      />
    </div>
    <button type="submit">{{ loading ? 'Processando' : 'Criar Conta!' }}</button>
    <p v-if="message">{{ message }}</p>
    <p>
      Já tem uma conta?
      <a href="#" @click.prevent="$router.push({ name: 'login' })">Clique aqui!</a>
    </p>
  </form>
</template>
<script setup>
import { useRegister } from '@/composables/useRegister.js';
import { reactive } from 'vue';
import router from '@/router/index.js';

const { message, loading, register } = useRegister();
const formData = reactive({
  name: '',
  email: '',
  password: '',
});
async function onSubmit() {
  try {
    await register(formData);
    formData.name = '';
    formData.email = '';
    formData.password = '';
    await router.push({ name: 'login' });
  } catch (error) {
    console.error('Tentativa de registro falhou. ', error);
  }
}
</script>
<style scoped></style>
