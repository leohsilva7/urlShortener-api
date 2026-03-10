<template>
  <h1>Encurtador de URL</h1>
  <form action="" @submit.prevent="onSubmit">
    <div class="div-url">
      <label for="url-id">Url: </label>
      <input type="text" name="url" id="url-id" required v-model="formData.url" />

      <button type="submit" :disabled="loading">{{ loading ? 'Processando' : 'Encurtar URL!' }}</button>
    </div>
  </form>
  <p v-if="message">{{ message }}</p>
  <a v-if="result" :href="result.data.short_url" target="_blank">{{ result.data.short_url }}</a>
</template>
<script setup>
import { useShortener } from '@/composables/useShortener.js';
import { reactive, ref } from 'vue';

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
<style scoped>
h1{
  color: white;
}
.div-url{

}
</style>
