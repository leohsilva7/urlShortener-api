<template>
  <form action="" @submit.prevent="onSubmit">
    <div class="div-url">
      <label for="url-id">Url: </label>
      <input type="text" name="url" id="url-id" required v-model="formData.url" />

      <button type="submit">{{ loading ? 'Processando' : 'Encurtar URL!' }}</button>
    </div>
  </form>
  <p v-if="message">{{ message }}</p>
  <a v-if="result" :href="result.data.short_url" target="_blank">{{ result.data.short_url }}</a>
</template>
<script setup>
import { useShortener } from '@/composables/useShortener.js';
import { reactive, ref } from 'vue';
import router from '@/router/index.js';

const { message, loading, createShortUrl } = useShortener();
const result = ref(null);
const formData = reactive({
  url: '',
});
const onSubmit = async function () {
  try {
    result.value = await createShortUrl(formData);
    formData.url = '';
  } catch (error) {
    console.error('Tentativa de Encurtar URL Falhou!', error);
  }
};
</script>
