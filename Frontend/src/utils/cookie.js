export function useGetCookie() {
  function getCookie(name) {
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    if (parts.length === 2) return decodeURIComponent(parts.pop().split(';').shift());
    return null;
  }
  async function createCookie() {
    await fetch('http://localhost:8000/sanctum/csrf-cookie', {
      method: 'GET',
      headers: { Accept: 'application/json' },
      credentials: 'include',
    });
  }
  return { createCookie, getCookie };
}
