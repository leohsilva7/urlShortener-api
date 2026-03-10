<template>
  <form action="" @submit.prevent="onSubmit">
    <div class="div-name">
      <label for="name-id">Nome: </label>
      <input type="text" name="name-id" id="name-id" v-model="formData.name" required />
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
    <button type="submit" :disabled="loading">
      {{ loading ? 'Processando' : 'Criar Conta!' }}
    </button>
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
<style scoped>
* {
  font-family: 'Inter Semi Bold', serif;
}
form {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  gap: 10px;
  color: white;
  width: 100%;
  height: 100vh;
}
div > label {
  font-size: 20px;
}
div > input {
  width: 400px;
  height: 25px;
  border-radius: 5px;
  border: none;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
  outline: none;
  transition: transform;
}
div > input:focus{
  transform: scale(1.01);
  border: 2px solid blue;
}
.div-name,
.div-email,
.div-password {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
}
button {
  width: 300px;
  height: 30px;
  background-color: #313131;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  color: white;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
  font-size: 18px;
  transition: transform;
}
button:hover {
  transform: scale(1.02);
  box-shadow: 0 0 2px rgba(0, 0, 0, 0.2);
}
p{
  font-size: 18px;
}
p > a{
  color: white;
}
</style>
