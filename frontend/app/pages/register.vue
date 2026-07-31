<template>
    <Head>
      <Title>Register</Title>
    </Head>
    <div class="min-h-screen flex items-center justify-center">
  <div class="p-8 rounded-lg shadow-md w-full max-w-md hover:border-2 hover:border-indigo-600">
    <h2 class="text-2xl font-bold mb-6 text-center">Sign Up</h2>
    <form class="space-y-4" @submit.prevent="handleregister">
      <div>
        <label class="block text-sm font-medium mb-1">Name</label>
        <input type="text" required  v-model="FormData.name" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" required v-model="FormData.email" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Password</label>
        <input type="password" required v-model="FormData.password" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Confirm Password</label>
        <input type="password" required v-model="FormData.password_confirmation" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
      <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 cursor-pointer">Sign Up</button>
    </form>
  </div>
</div>
  </template>
<script setup>
import { ref } from 'vue';
definePageMeta({
  layout: 'auth'
})
const config = useRuntimeConfig()
const client= useSanctumClient()
const FormData = ref({
    name: '',
    email: '',
    password: '',
    password_confirmation: ''
  });
const handleregister = async () => {
    if(FormData.value.password !== FormData.value.password_confirmation) {
        alert("Passwords do not match");
        return;
    }
    if(!FormData.value.name || !FormData.value.email || !FormData.value.password || !FormData.value.password_confirmation) {
        alert("Please fill in all fields");
        return;
    }
    try {
        const apiBase = useApiBase()
        await $fetch(`${apiBase}/sanctum/csrf-cookie`, {
            credentials: 'include'
        });
        const response = await $fetch(`${apiBase}/api/register`, {
            method: 'POST',
            body: FormData.value,
            credentials: 'include',
            headers: {
                'X-XSRF-TOKEN': useCookie('XSRF-TOKEN').value || ''
            }
        });
        console.log(response);
        // Handle successful registration (e.g., redirect to login page)
        navigateTo('/login');
    } catch (error) {
        console.error(error);
        // Handle registration error (e.g., show error message)
    }
};


</script>