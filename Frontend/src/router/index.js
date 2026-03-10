import { createRouter, createWebHistory } from 'vue-router';
import {useGetCookie} from '@/utils/cookie.js';

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'root',
      redirect: { name: 'register' },
    },
    {
      path: '/register',
      name: 'register',
      component: () => import('../views/RegisterView.vue'),
    },
    {
      path: '/login',
      name: 'login',
      component: () => import('../views/LoginView.vue'),
      meta: {title: 'Login'}
    },
    {
      path: '/create/short-url',
      name: 'createShortUrl',
      component: () => import('../views/ShortUrlView.vue'),
      meta: {title: 'Criar URL Encurtada', requiresAuth: true},
    },
  ],
});
router.beforeEach((to, from) => {
const cookie = useGetCookie().getCookie('XSRF-TOKEN');
if (to.meta.requiresAuth && cookie === null){
  return {name: 'register'};
}
});
router.afterEach((to) => {
  document.title = to.meta.title;
});
export default router;
