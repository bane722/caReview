<template>
  <Head>
    <Title>Reviews</Title>
  </Head>

  <div class="min-h-screen flex bg-white py-8 mx-35">
    <div class="mx-auto flex max-w-5xl flex-col items-stretch gap-5">
      <div
        v-if="isLoading"
        class="flex min-h-64 flex-col items-center justify-center gap-3 text-gray-500 ml-50"
        role="status"
        aria-live="polite"
      >
        <svg class="h-10 w-10 animate-spin text-blue-600" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
        </svg>
        <span>Loading reviews...</span>
      </div>

      <div
        v-else-if="allreviews.length === 0"
        class="flex w-full max-w-xl flex-col items-center justify-center rounded-2xl border border-dashed border-gray-300 bg-gray-50 px-8 py-12 text-center shadow-sm mx-auto"
      >
        <div class="mb-3 rounded-full bg-blue-100 p-3 text-blue-600">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 4H7a2 2 0 01-2-2V6a2 2 0 012-2h5.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V18a2 2 0 01-2 2z" />
          </svg>
        </div>
        <h1 class="text-xl font-semibold text-gray-800">No reviews found</h1>
        <p class="mt-2 text-sm text-gray-500">Be the first to share your thoughts on a car!</p>
      </div>

      <template v-else>
        <div
          v-for="review in paginatedReviews"
          :key="review.id"
          class="w-full overflow-hidden rounded-2xl bg-gray-100 shadow-sm hover:border-2 hover:border-black"
        >
          <div class="flex flex-col lg:flex-row">
            <div class="flex flex-1 flex-col p-5 md:p-6">
              <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center justify-center gap-2 sm:justify-start">
                  <div class="h-8 w-8 shrink-0 overflow-hidden rounded-full border border-gray-200 bg-gray-100 flex items-center justify-center shadow-xs">
                    <img
                      v-if="review.user?.profile_picture"
                      :src="`${config.public.apiBase}/${review.user.profile_picture.startsWith('/') ? review.user.profile_picture.slice(1) : review.user.profile_picture}`"
                      :alt="review.user?.name || 'User avatar'"
                      class="h-full w-full object-cover"
                    />
                    <svg
                      v-else
                      class="h-5 w-5 text-gray-400"
                      fill="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                    </svg>
                  </div>
                  <p class="text-center text-blue-600 italic font-semibold sm:text-left">
                    @{{ review.user?.name }}
                  </p>
                </div>

                <div class="flex items-center gap-2 self-center sm:self-auto">
                  <img
                    :src="`${config.public.apiBase}/stars/${review.rating}.png`"
                    :alt="`${review.rating} stars`"
                    class="h-5 w-auto object-contain hover:scale-105 transition-transform duration-300"
                  />
                  <span
                    v-if="review.status === 'pending'"
                    class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded border border-amber-300 shadow-xs"
                  >
                    Pending
                  </span>
                </div>
              </div>

              <p class="mt-7 text-center text-gray-700 leading-relaxed sm:text-left">
                {{ review.comment }}
              </p>
            </div>

            <NuxtLink
              :to="`/overview?make=${review.car?.make}&model=${review.car?.model}&year=${review.car?.year}`"
              class="w-full shrink-0 lg:w-72"
            >
              <img
                :src="`${config.public.apiBase}/images/${review.car?.make?.replaceAll(' ', '-')}-${review.car?.model?.replaceAll(' ', '-')}-${review.car?.year}-v1.jpg`"
                alt="Car"
                class="h-48 w-full object-cover transition duration-300 hover:scale-105 cursor-pointer lg:h-full"
              >
            </NuxtLink>
          </div>
        </div>
      </template>

      <div v-if="!isLoading && totalPages > 1" class="mt-6 flex flex-wrap justify-center gap-2">
        <button
          v-for="page in totalPages"
          :key="page"
          class="rounded-full px-4 py-2 text-sm font-medium transition cursor-pointer"
          :class="currentPage === page ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'"
          @click="goToPage(page)"
        >
          {{ page }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'

const config = useRuntimeConfig()
const apiBase = useApiBase()
const currentPage = ref(1)
const pageSize = 6

const { data: rawReviews, pending: isLoading } = await useSanctumFetch(`${apiBase}/api/reviews`)

function sortNewestFirst(items) {
  return [...items].sort((a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0))
}

const allreviews = computed(() => sortNewestFirst(rawReviews.value || []))

const totalPages = computed(() => Math.max(1, Math.ceil(allreviews.value.length / pageSize)))

const paginatedReviews = computed(() => {
  const start = (currentPage.value - 1) * pageSize
  return allreviews.value.slice(start, start + pageSize)
})

function goToPage(page) {
  currentPage.value = page
  if (typeof window !== 'undefined') {
    window.scrollTo({ top: 0, behavior: 'smooth' })
  }
}
</script>
