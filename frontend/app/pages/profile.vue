<template>
  <Head>
    <Title> Profile - Car Review</Title>
  </Head>
  <div class="min-h-screen bg-slate-50 py-10 px-4">
    <div class="mx-auto max-w-5xl">
      <div class="rounded-[2rem] border border-slate-200 bg-white/95 shadow-xl shadow-slate-200/50 overflow-hidden">
        <div class="h-36 bg-gradient-to-r from-sky-600 via-indigo-600 to-blue-600"></div>

        <div class="relative -mt-20 px-6 pb-8 pt-4 sm:px-10">
          <div class="flex flex-col gap-8 rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8 md:flex-row md:items-end md:justify-between">
            <div class="flex flex-col gap-6 md:flex-row md:items-center md:gap-8">
              <div class="relative">
                <div class="flex h-28 w-28 items-center justify-center overflow-hidden rounded-full border-4 border-white bg-slate-100 shadow-2xl">
                  <img
                    v-if="userAvatarUrl"
                    :src="userAvatarUrl"
                    alt="User Profile Picture"
                    class="h-full w-full object-cover"
                  />
                  <svg
                    v-else
                    class="h-16 w-16 text-slate-400"
                    fill="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"
                    />
                  </svg>
                </div>

                <button
                  @click="triggerFileUpload"
                  type="button"
                  title="Upload profile picture"
                  class="absolute bottom-0 right-0 inline-flex h-11 w-11 items-center justify-center rounded-full bg-blue-600 text-white shadow-lg shadow-blue-500/20 transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                >
                  <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="M15.232 5.232l3.536 3.536" />
                    <path d="M16.5 4.5a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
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

              <div class="min-w-0">
                <h1 class="text-3xl font-semibold tracking-tight text-slate-900">{{ user?.name || 'User Profile' }}</h1>
                <p class="mt-2 text-sm font-medium leading-6 text-slate-500">{{ user?.email }}</p>
                <p v-if="uploadStatus" class="mt-4 inline-flex rounded-full bg-blue-50 px-3 py-1 text-sm font-semibold text-blue-700">{{ uploadStatus }}</p>
              </div>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
              <NuxtLink
                to="/myreviews"
                class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/10 transition hover:bg-blue-700"
              >
                My Reviews
              </NuxtLink>
              <NuxtLink
                to="/reviews"
                class="inline-flex items-center justify-center rounded-2xl bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-200"
              >
                browse Reviews
              </NuxtLink>
            </div>
          </div>

          <div class="mt-8 grid gap-4 md:grid-cols-3">
            <div class="rounded-[1.5rem] border border-slate-200 bg-slate-50 p-5 shadow-sm">
              <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-blue-600">
                  <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5" />
                    <path d="M14.5 2.5a2.121 2.121 0 013 3L6.5 18.036H3v-3.572L14.5 2.5z" />
                  </svg>
                </div>
                <div>
                  <p class="text-sm font-medium text-slate-500">Total Reviews Written</p>
                  <p class="mt-1 text-3xl font-extrabold text-slate-900">{{ reviewsCount }}</p>
                </div>
              </div>
            </div>

            <div class="rounded-[1.5rem] border border-slate-200 bg-slate-50 p-5 shadow-sm">
              <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600">
                  <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 12l2 2 4-4" />
                    <path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div>
                  <p class="text-sm font-medium text-slate-500">Account Status</p>
                  <p class="mt-1 text-lg font-semibold text-slate-900">Active</p>
                </div>
              </div>
            </div>

            <div class="rounded-[1.5rem] border border-slate-200 bg-slate-50 p-5 shadow-sm">
              <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-100 text-violet-600">
                  <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    <path d="M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                </div>
                <div>
                  <p class="text-sm font-medium text-slate-500">Average Rating</p>
                  <p v-if="averageRating !== null" class="mt-1 text-lg font-semibold text-slate-900">{{ averageRating.toFixed(1) }} / 5</p>
                  <p v-else class="mt-1 text-lg font-semibold text-slate-900">No ratings yet</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';

const { user, isAuthenticated, fetchUser } = useSanctumAuth();
const apiBase = useApiBase();
const reviewsCount = ref(0);
const averageRating = ref(null);
const fileInputRef = ref(null);
const uploadStatus = ref('');
const timestamp = ref(Date.now());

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

const loadProfileData = async () => {
  try {
    const data = await $fetch(`${apiBase}/api/profile`, {
      credentials: 'include',
    });
    if (data?.reviews_count !== undefined) {
      reviewsCount.value = data.reviews_count;
    }
    if (data?.average_rating !== undefined && data.average_rating !== null) {
      averageRating.value = data.average_rating;
    }
  } catch (err) {
    console.error('Failed to load profile data:', err);
  }
};

const triggerFileUpload = () => {
  fileInputRef.value?.click();
};

const getCsrfToken = () => {
  if (import.meta.client) {
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
  }
  return decodeURIComponent(useCookie('XSRF-TOKEN').value || '');
};

const handleFileUpload = async (event) => {
  if (!import.meta.client) return;
  const file = event.target.files?.[0];
  if (!file) return;

  const formData = new FormData();
  formData.append('image', file);

  try {
    uploadStatus.value = 'Uploading...';

    await $fetch(`${apiBase}/sanctum/csrf-cookie`, {
      credentials: 'include',
    });

    const csrfToken = getCsrfToken();

    const response = await $fetch(`${apiBase}/api/profile/upload`, {
      method: 'POST',
      body: formData,
      credentials: 'include',
      headers: {
        'X-XSRF-TOKEN': csrfToken,
      },
    });

    uploadStatus.value = 'Profile picture updated successfully!';
    timestamp.value = Date.now();

    if (typeof fetchUser === 'function') {
      await fetchUser();
    } else if (user.value && response?.user) {
      user.value.profile_picture = response.user.profile_picture;
      user.value.profile_picture_url = response.user.profile_picture_url;
    }

    setTimeout(() => {
      uploadStatus.value = '';
    }, 3000);
  } catch (error) {
    console.error('Failed to upload profile picture:', error);
    uploadStatus.value = 'Failed to upload picture.';
    setTimeout(() => {
      uploadStatus.value = '';
    }, 3000);
  } finally {
    if (event.target) {
      event.target.value = '';
    }
  }
};

onMounted(() => {
  if (!isAuthenticated.value) {
    navigateTo('/login');
  } else {
    loadProfileData();
  }
});
</script>
