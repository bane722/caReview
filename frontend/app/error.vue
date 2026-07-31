<template>
  <div
    class="relative h-screen w-screen bg-cover bg-center flex flex-col items-center justify-center text-white"
    :style="{ backgroundImage: `url(${backgroundImage})` }"
  >
    <div class="bg-black/40 absolute inset-0"></div>

    <div class="relative z-10 text-center">
      <h1 class="text-5xl font-bold mb-2 my-auto">404</h1>
      <p class="text-xl mb-6">Page not found :(</p>
      <NuxtLink
        to="/"
        class="text-lg font-medium hover:underline hover:text-blue-300 transition"
      >
        ← Back to home
      </NuxtLink>
    </div>
  </div>
</template>

<script setup>
import car404 from '~/assets/404.jpg'
const backgroundImage = car404
</script>