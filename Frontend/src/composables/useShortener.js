import { onUnmounted, ref } from 'vue';
import { useGetCookie } from '@/utils/cookie.js';

export function useShortener() {
  const message = ref('');
  const loading = ref(false);
  const { createCookie, getCookie } = useGetCookie();
  let active = true;
  async function createShortUrl(urlInput) {
    try {
      loading.value = true;
      message.value = '';
      const csrfToken = getCookie('XSRF-TOKEN');
      const response = await fetch('http://localhost:8000/api/short', {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          'X-XSRF-TOKEN': csrfToken,
        },
        credentials: 'include',
        body: JSON.stringify(urlInput),
      });
      const data = await response.json();
      if (!response.ok) throw new Error(data.message || 'Erro ao Encurtar URL!');
      message.value = `URL Encurtada com Sucesso!`;
      return data;
    } catch (error) {
      message.value = error.message || 'Erro de Conexão';
      throw new error();
    } finally {
      loading.value = false;
    }
  }
  onUnmounted(() => {
    active = false;
  });
  return {
    message,
    loading,
    createShortUrl,
  };
}
