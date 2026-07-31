// https://nuxt.com/docs/api/configuration/nuxt-config
import tailwindcss from '@tailwindcss/vite'
export default defineNuxtConfig({
  compatibilityDate: '2025-07-15',
  SSR: true,
  devtools: { enabled: false },
  runtimeConfig: {
    // Used by Nuxt SSR inside the frontend Docker container.
    apiBase: process.env.NUXT_API_BASE || 'http://backend',
    public: {
      // Used by requests and image URLs in the browser.
      apiBase: process.env.NUXT_PUBLIC_API_BASE || 'http://localhost:8000',
    }
  },
  modules: ['nuxt-auth-sanctum', 'vue3-carousel-nuxt'],
  sanctum: {
    // Auth requests use Nuxt's same-origin proxy. This works in the browser
    // and during SSR, where localhost would otherwise point at Nuxt itself.
    baseUrl: '/api/sanctum',
    serverProxy: {
      enabled: true,
      route: '/api/sanctum',
      baseUrl: 'http://backend/api',
    },
    endpoints: {
      csrf: '/sanctum/csrf-cookie',
      login: '/login',
      logout: '/logout',
      user: '/user',
    },
    redirect: {
      onLogin: '/profile',
      onLogout: '/login'
    }
  },
  vite: {
    plugins: [tailwindcss() as any],
  },
  css: ['./app/assets/css/main.css'],
})