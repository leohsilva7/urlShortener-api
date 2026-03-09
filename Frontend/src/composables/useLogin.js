import { onUnmounted, ref } from 'vue';
import { useGetCookie } from '@/utils/cookie.js';

export function useLogin() {
  const message = ref('');
  const loading = ref(false);
  const { createCookie, getCookie } = useGetCookie();
  let active = true;
  async function login(userData) {
    try {
      loading.value = true;
      message.value = '';
      await createCookie();
      const csrfToken = getCookie('XSRF-TOKEN');
      const response = await fetch('http://localhost:8000/api/login', {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          'X-XSRF-TOKEN': csrfToken,
        },
        credentials: 'include',
        body: JSON.stringify(userData),
      });
      const data = await response.json();
      if (!response.ok) throw new Error(data.message || 'Erro ao Logar!');
      message.value = 'Login Realizado com Sucesso!';
      return data;
    } catch (error) {
      message.value = error.message || 'Erro de Conexão!';
      throw error;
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
    login,
  };
}
