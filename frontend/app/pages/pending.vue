<template>
  <Head>
    <Title>Pending Reviews - Admin Dashboard</Title>
  </Head>

  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
      <div>
        <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Pending Reviews</h1>
        <p class="text-sm text-gray-500 mt-1">Review and moderate user submitted car reviews before publication.</p>
      </div>
      <div class="flex items-center gap-2 bg-amber-50 text-amber-700 px-4 py-2 rounded-full text-xs font-semibold border border-amber-200">
        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
        {{ pendingReviews.length }} Pending Confirmation
      </div>
    </div>

    <!-- Toast Notification -->
    <Transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0 -translate-y-2"
    >
      <div
        v-if="toast.message"
        :class="[
          'p-4 rounded-xl shadow-md text-sm font-medium flex items-center justify-between',
          toast.type === 'success' ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white'
        ]"
      >
        <span>{{ toast.message }}</span>
        <button @click="toast.message = ''" class="ml-4 hover:opacity-80">✕</button>
      </div>
    </Transition>

    <!-- Loading State -->
    <div v-if="isLoading" class="flex flex-col items-center justify-center py-20 bg-white rounded-2xl shadow-sm border border-gray-100">
      <svg class="h-10 w-10 animate-spin text-blue-600" viewBox="0 0 24 24" fill="none">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
      </svg>
      <span class="mt-3 text-sm text-gray-500">Loading pending reviews...</span>
    </div>

    <!-- Empty State -->
    <div
      v-else-if="pendingReviews.length === 0"
      class="flex flex-col items-center justify-center py-20 bg-white rounded-2xl shadow-sm border border-gray-100 text-center"
    >
      <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
      </div>
      <h3 class="text-lg font-bold text-gray-900">All done and sealed!</h3>
      <p class="text-sm text-gray-500 mt-1 max-w-sm">There are no pending reviews waiting for confirmation right now.</p>
    </div>

    <!-- Reviews List -->
    <div v-else class="space-y-4">
      <div
        v-for="review in pendingReviews"
        :key="review.id"
        class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 transition duration-200 hover:shadow-md"
      >
        <div class="flex flex-col lg:flex-row gap-6 justify-between items-start">
          
          <!-- Review Content Info -->
          <div class="flex-1 space-y-3">
            <!-- User & Car Details Header -->
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-3">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-100 border border-gray-200 flex items-center justify-center shrink-0">
                  <img
                    v-if="review.user?.profile_picture"
                    :src="`${config.public.apiBase}/${review.user.profile_picture.startsWith('/') ? review.user.profile_picture.slice(1) : review.user.profile_picture}`"
                    :alt="review.user?.name || 'User avatar'"
                    class="h-full w-full object-cover"
                  />
                  <svg
                    v-else
                    class="h-6 w-6 text-gray-400"
                    fill="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                  </svg>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900">@{{ review.user?.name || 'Unknown User' }}</h4>
                  <p class="text-xs text-gray-400">{{ review.user?.email }}</p>
                </div>
              </div>

              <!-- Target Car -->
              <div class="bg-blue-50 text-blue-700 px-3.5 py-1.5 rounded-xl text-xs font-semibold border border-blue-100 flex items-center gap-1.5">
                <span>🚗</span>
                <span>{{ review.car?.make }} {{ review.car?.model }} ({{ review.car?.year }})</span>
              </div>
            </div>

            <!-- Rating & Status Badge -->
            <div class="flex items-center gap-3">
              <img
                :src="`${config.public.apiBase}/stars/${review.rating}.png`"
                :alt="`${review.rating} stars`"
                class="h-5 w-auto object-contain"
              />
              <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded border border-amber-300">
                Pending Confirmation
              </span>
            </div>

            <!-- Comment Text -->
            <p class="text-gray-700 text-sm leading-relaxed italic bg-gray-50 p-4 rounded-xl border border-gray-100">
              &ldquo;{{ review.comment }}&rdquo;
            </p>

            <!-- Timestamp -->
            <p class="text-xs text-gray-400">
              Submitted: {{ new Date(review.created_at).toLocaleString() }}
            </p>
          </div>

          <!-- Actions -->
          <div class="flex lg:flex-col gap-3 w-full lg:w-auto shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-gray-100">
            <button
              @click="confirmReview(review.id)"
              :disabled="processingId === review.id"
              class="flex-1 lg:flex-initial flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white font-medium text-sm px-5 py-2.5 rounded-xl shadow-sm transition-all duration-200 cursor-pointer disabled:opacity-50"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              Confirm
            </button>

            <button
              @click="refuseReview(review.id)"
              :disabled="processingId === review.id"
              class="flex-1 lg:flex-initial flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 active:scale-95 text-white font-medium text-sm px-5 py-2.5 rounded-xl shadow-sm transition-all duration-200 cursor-pointer disabled:opacity-50"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              Refuse
            </button>
          </div>

        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  middleware: 'auth-admin',
  layout: 'dash'
})

import { ref, onMounted } from 'vue'

const config = useRuntimeConfig()
const apiBase = useApiBase()

const pendingReviews = ref([])
const isLoading = ref(true)
const processingId = ref(null)
const toast = ref({ message: '', type: 'success' })

function showToast(message, type = 'success') {
  toast.value = { message, type }
  setTimeout(() => {
    if (toast.value.message === message) {
      toast.value.message = ''
    }
  }, 4000)
}

async function fetchPendingReviews() {
  isLoading.value = true
  try {
    const { data } = await useSanctumFetch(`${apiBase}/api/admin/pending-reviews`)
    pendingReviews.value = data.value || []
  } catch (err) {
    console.error('Failed to load pending reviews:', err)
    showToast('Failed to fetch pending reviews', 'error')
  } finally {
    isLoading.value = false
  }
}

async function confirmReview(id) {
  processingId.value = id
  try {
    await useSanctumFetch(`${apiBase}/api/admin/reviews/${id}/confirm`, {
      method: 'PATCH'
    })
    pendingReviews.value = pendingReviews.value.filter(r => r.id !== id)
    showToast('Review confirmed! It is now publicly visible.', 'success')
  } catch (err) {
    console.error('Failed to confirm review:', err)
    showToast('Failed to confirm review', 'error')
  } finally {
    processingId.value = null
  }
}

async function refuseReview(id) {
  processingId.value = id
  try {
    await useSanctumFetch(`${apiBase}/api/admin/reviews/${id}/refuse`, {
      method: 'PATCH'
    })
    pendingReviews.value = pendingReviews.value.filter(r => r.id !== id)
    showToast('Review refused and hidden from public views.', 'success')
  } catch (err) {
    console.error('Failed to refuse review:', err)
    showToast('Failed to refuse review', 'error')
  } finally {
    processingId.value = null
  }
}

onMounted(() => {
  fetchPendingReviews()
})
</script>