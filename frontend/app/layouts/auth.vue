<template>
<div data-theme="light" class="min-h-screen mb-2 flex flex-col">
<div class="navbar bg-base-100 shadow-sm">
  <div class="flex-1">
    <NuxtLink to="/" class="btn btn-ghost text-2xl text-indigo-600 font-semibold">caReview</NuxtLink>
  </div>
  <div class="flex-none">
    <ul class="menu menu-horizontal px-1">
      <li><NuxtLink to="/register" class="text-indigo-500 font-semibold">Register</NuxtLink></li>
      <li><NuxtLink to="/login" class="text-indigo-500 font-semibold">Login</NuxtLink></li>
    </ul>
  </div>
  </div>
<main class="container mx-auto p-4">
      <slot />
</main>
</div>
</template>
<style scoped>
.router-link-active.router-link-exact-active{
  background-color:rgb(193, 193, 207);
}
</style>