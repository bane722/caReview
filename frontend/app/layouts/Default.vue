<template>
  <div data-theme="light" class="min-h-screen mb-2 flex flex-col">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md p-3">
      <div class="container mx-auto flex justify-between items-center">
        <!-- Logo on the left -->
        <div class="flex items-center">
          <NuxtLink to="/" class="no-active-style text-2xl font-bold flex flex-row items-center">
            <img src="~assets/careview.png" alt="Logo" class="h-13 w-20" />
            <span class="text-blue-500 font-bold">caReview</span>
          </NuxtLink>
        </div>

        <!-- Page Links in the middle -->
        <div class="hidden md:flex space-x-6">
          <NuxtLink
            to="/"
            class="text-gray-800 font-medium text-base hover:text-blue-600 transition-colors"
          >
            Home
          </NuxtLink>
          <NuxtLink
            to="/reviews"
            class="text-gray-800 font-medium text-base hover:text-blue-600 transition-colors"
          >
            Reviews
          </NuxtLink>
          <NuxtLink
            to="/myreviews"
            class="text-gray-800 font-medium text-base hover:text-blue-600 transition-colors"
          >
            My Reviews
          </NuxtLink>
          <NuxtLink
            to="/about"
            class="text-gray-800 font-medium text-base hover:text-blue-600 transition-colors"
          >
            About
          </NuxtLink>
        </div>

        <!-- Right Side: Auth Links or Profile Avatar Dropdown -->
        <div class="flex items-center">
          <NuxtLink
            to="/register"
            v-if="!isAuthenticated"
            class="text-blue-600 font-medium text-base hover:text-blue-800 transition-colors mr-4"
          >
            Register
          </NuxtLink>
          <span v-if="!isAuthenticated" class="text-gray-400">|</span>
          <NuxtLink
            to="/login"
            v-if="!isAuthenticated"
            class="text-blue-600 font-medium text-base hover:text-blue-800 transition-colors mx-4 border-1 border-blue-600 rounded-lg px-3 py-1 hover:bg-blue-50 transition-all"
          >
            Log in
          </NuxtLink>

          <!-- Authenticated User Profile Circle & Dropdown Popup -->
          <div v-if="isAuthenticated" class="relative group py-1">
            <!-- Navbar Circle Avatar Button -->
            <button
              type="button"
              class="w-10 h-10 rounded-full border-2 border-blue-500 hover:border-blue-600 overflow-hidden 
              shadow-sm flex items-center justify-center bg-gray-100 cursor-pointer focus:outline-none transition-all"
              aria-label="User menu"
            >
              <img
                v-if="userAvatarUrl"
                :src="userAvatarUrl"
                alt="Profile Picture"
                class="w-full h-full object-cover"
              />
              <svg
                v-else
                class="w-6 h-6 text-gray-500"
                fill="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"
                />
              </svg>
            </button>

            <!-- Pop-up Dropdown (Appears on Hover) -->
            <div
              class="absolute right-0 top-full pt-2 hidden group-hover:block z-50 w-72"
            >
              <div
                class="bg-white rounded-2xl shadow-xl p-5 border border-gray-100 flex flex-col items-center text-center transform transition-all duration-200"
              >
                <!-- Avatar Circle with Pen Icon Overlay inside Popup -->
                <div class="relative w-20 h-20 mb-3">
                  <div
                    class="w-20 h-20 rounded-full border-2 border-blue-500 overflow-hidden bg-gray-100 shadow-inner flex items-center justify-center"
                  >
                    <img
                      v-if="userAvatarUrl"
                      :src="userAvatarUrl"
                      alt="Profile Picture"
                      class="w-full h-full object-cover"
                    />
                    <svg
                      v-else
                      class="w-12 h-12 text-gray-400"
                      fill="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"
                      />
                    </svg>
                  </div>

                  <!-- Pen Icon Button to upload photo -->
                  <button
                    @click="triggerFileUpload"
                    type="button"
                    title="Upload profile picture"
                    class="absolute bottom-0 right-0 p-2 bg-blue-600 hover:bg-blue-700 text-white rounded-full shadow-md transition-transform hover:scale-110 cursor-pointer focus:outline-none"
                  >
                    <svg
                      class="w-4 h-4"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
                      />
                    </svg>
                  </button>

                  <input
                    type="file"
                    ref="fileInputRef"
                    class="hidden"
                    accept="image/*"
                    @change="handleFileUpload"
                  />
                </div>

                <!-- User Details -->
                <h3 class="font-bold text-gray-800 text-lg leading-tight w-full truncate">
                  {{ user?.name || 'User' }}
                </h3>
                <p class="text-sm text-gray-500 mb-4 w-full truncate">
                  {{ user?.email || '' }}
                </p>

                <p v-if="uploadStatus" class="text-xs text-blue-600 mb-2">
                  {{ uploadStatus }}
                </p>

                <!-- Actions: Profile & Log Out -->
                <div class="w-full space-y-2">
                  <NuxtLink
                    to="/profile"
                    class="no-active-style w-full py-2 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors text-center block"
                  >
                    Profile
                  </NuxtLink>

                  <button
                    @click="handlelogout"
                    class="w-full py-2 px-4 bg-gray-100 hover:bg-red-50 text-gray-700 hover:text-red-600 text-sm font-semibold rounded-lg transition-colors cursor-pointer text-center block"
                  >
                    Log Out
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Page Content -->
    <main class="grow container mx-auto p-4">
      <slot />
    </main>

    <!-- Floating Admin Dashboard Button -->
    <div v-if="user && user.email === admin" class="fab">
      <NuxtLink to="/dashboard" class="btn btn-lg btn-circle btn-primary">D</NuxtLink>
    </div>
  </div>
</template>

<style scoped>
.router-link-active.router-link-exact-active:not(.no-active-style) {
  color: #3b82f6;
  text-decoration: underline;
  text-decoration-color: #3b82f6;
  text-underline-offset: 8px;
  text-decoration-thickness: 4px;
}
.router-link-active.router-link-exact-active.no-active-style {
  font-weight: normal;
}
</style>

<script setup>
import { ref, computed } from 'vue';

const admin = "elmoujayaramarouane05@gmail.com";
const { user, isAuthenticated, logout, fetchUser } = useSanctumAuth();

const fileInputRef = ref(null);
const uploadStatus = ref('');
const timestamp = ref(Date.now());

const apiBase = useApiBase();

const userAvatarUrl = computed(() => {
  if (!user.value) return null;
  let pic = user.value.profile_picture_url || user.value.profile_picture;
  if (!pic) return null;
  if (!pic.startsWith('http://') && !pic.startsWith('https://')) {
    if (!pic.startsWith('/')) pic = '/' + pic;
    pic = `${apiBase}${pic}`;
  }
  const cleanUrl = pic.split('?')[0];
  return `${cleanUrl}?t=${timestamp.value}`;
});

const triggerFileUpload = () => {
  fileInputRef.value?.click();
};

const getCsrfToken = () => {
  // Read the XSRF-TOKEN cookie directly from document.cookie (client-side only)
  // The cookie value is URL-encoded by the browser; Laravel expects it decoded.
  if (import.meta.client) {
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
  }
  return decodeURIComponent(useCookie('XSRF-TOKEN').value || '');
};

const handleFileUpload = async (event) => {
  if (!import.meta.client) return; // File uploads are browser-only
  const file = event.target.files?.[0];
  if (!file) return;

  const formData = new FormData();
  formData.append('image', file);

  try {
    uploadStatus.value = 'Uploading...';

    // Refresh the CSRF cookie before the upload
    await $fetch(`${apiBase}/sanctum/csrf-cookie`, {
      credentials: 'include',
    });

    // Read the token AFTER the CSRF cookie has been set
    const csrfToken = getCsrfToken();

    const response = await $fetch(`${apiBase}/api/profile/upload`, {
      method: 'POST',
      body: formData,
      credentials: 'include',
      headers: {
        'X-XSRF-TOKEN': csrfToken,
      },
    });

    uploadStatus.value = 'Updated!';
    timestamp.value = Date.now();

    if (typeof fetchUser === 'function') {
      await fetchUser();
    } else if (user.value && response?.user) {
      user.value.profile_picture = response.user.profile_picture;
      user.value.profile_picture_url = response.user.profile_picture_url;
    }

    setTimeout(() => {
      uploadStatus.value = '';
    }, 2000);
  } catch (error) {
    console.error('Failed to upload profile picture:', error);
    uploadStatus.value = 'Upload failed!';
    setTimeout(() => {
      uploadStatus.value = '';
    }, 3000);
  } finally {
    if (event.target) {
      event.target.value = '';
    }
  }
};

const handlelogout = async () => {
  try {
    await $fetch(`${apiBase}/sanctum/csrf-cookie`, {
      credentials: 'include',
    });

    await $fetch(`${apiBase}/api/logout`, {
      method: 'POST',
      credentials: 'include',
      headers: {
        'X-XSRF-TOKEN': decodeURIComponent(useCookie('XSRF-TOKEN').value || ''),
      },
    });

    await logout();
    navigateTo('/login');
  } catch (error) {
    console.error(error);
  }
};
</script>