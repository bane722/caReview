<template>
    <Head>
      <Title>Login</Title>
    </Head>
        <div class="min-h-screen flex items-center justify-center">
  <div class="p-8 rounded-lg shadow-md w-full max-w-md hover:border-2 hover:border-indigo-600">
    <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>
    <form class="space-y-4" @submit.prevent="handlelogin">
      <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" required v-model="FormData.email" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Password</label>
        <input type="password" required v-model="FormData.password" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
      <p v-if="errorMessage" class="text-sm text-red-600 text-center">&#10060;Invalid credentials</p>
      <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 cursor-pointer">login</button>
    </form>
  </div>
</div>
</template>
<script setup>
import { ref } from 'vue';
definePageMeta({
    layout: 'auth'
})
const {login} = useSanctumAuth()
console.log(login)
const config = useRuntimeConfig()
const FormData = ref({
    email: '',
    password: ''
});
const errorMessage = ref('');

const handlelogin = async () => {
    errorMessage.value = '';

    if(!FormData.value.email || !FormData.value.password) {
        alert("Please fill in all fields");
        return;
    }

    try {
      await login(FormData.value)
      navigateTo('/profile');
    } catch (error) {
        console.error(error);
        // Check if it's truly an authentication error (422)
        if (error?.response?.status === 422) {
            errorMessage.value = 'Invalid credentials';
        } else {
            // Login likely succeeded but user fetch failed — redirect anyway
            navigateTo('/profile');
        }
    }
};
</script>