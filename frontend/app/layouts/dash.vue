<template>
  <div class="min-h-screen bg-gray-100 flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-md">
      <div class="p-6 font-bold text-xl text-blue-600">
        Admin Dashboard
      </div>
      <nav class="mt-6 space-y-2">
        <NuxtLink to="/dashboard" class="block px-4 py-2 rounded text-blue-500 hover:bg-blue-700 hover:text-white font-bold">
          Dashboard
        </NuxtLink>
        <NuxtLink to="/pending" class="block px-4 py-2 rounded text-blue-500 hover:bg-blue-700 hover:text-white font-bold">
          Pending Reviews
        </NuxtLink>
        <NuxtLink to="/" class="block px-4 py-2 rounded text-blue-500 hover:bg-blue-700 hover:text-white font-bold">
          Home
        </NuxtLink>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6">
      <slot />
    </main>
  </div>
</template>
<style scoped>
  .router-link-active.router-link-exact-active{
    background-color:rgb(20, 71, 230);
    color:white;
  }
</style>