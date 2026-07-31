<template>
    <Head>
      <Title>myReviews</Title>
    </Head>
  <div class="flex flex-col items-center p-10 ">
    <div
      v-if="pending"
      class="flex w-full max-w-xl flex-col items-center justify-center py-12 text-center"
      role="status"
      aria-live="polite"
    >
      <svg
        class="h-10 w-10 animate-spin text-blue-600"
        xmlns="http://www.w3.org/2000/svg"
        fill="none"
        viewBox="0 0 24 24"
        aria-hidden="true"
      >
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
      </svg>
      <p class="mt-3 text-sm font-medium text-gray-600">Loading reviews...</p>
    </div>

    <div
      v-else-if="Array.isArray(comments) && comments.length"
      class="w-full max-w-xl"
    >
      <div
        v-for="comment in paginatedReviews"
        :key="comment.id"
        class="bg-linear-to-b from-slate-200 to-white rounded-xl hover:border-gray-300 hover:border-2 w-full p-4 shadow-lg mb-5 relative"
      >
        <div class="flex justify-between items-center mb-2">
          <span class="text-gray-800 font-medium">@<span class="italic">{{ comment.user?.name }}</span> on <span class="text-green-600">{{ comment.car?.make }}-{{ comment.car?.model }}</span></span>
          <div class="flex items-center gap-2">
            <img
              :src="`${config.public.apiBase}/stars/${comment.rating}.png`"
              alt="rating stars"
              class="h-5 w-auto object-contain self-center sm:self-auto hover:scale-105 transition-transform duration-300"
            />
            <span
              v-if="comment.status === 'pending'"
              class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded border border-amber-300 shadow-xs"
            >
              Pending
            </span>

            <!-- Three-dot menu -->
            <div class="relative">
              <button
                class="p-1 rounded-full hover:bg-gray-200 transition cursor-pointer text-gray-500"
                @click.stop="toggleMenu(comment.id)"
                aria-label="Options"
              >
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                  <circle cx="12" cy="5" r="2" />
                  <circle cx="12" cy="12" r="2" />
                  <circle cx="12" cy="19" r="2" />
                </svg>
              </button>

              <!-- Dropdown -->
              <div
                v-if="openMenuId === comment.id"
                class="absolute right-0 mt-1 w-36 bg-white border border-gray-200 rounded-lg shadow-lg z-10 overflow-hidden"
              >
                <button
                  class="flex items-center gap-2 w-full px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 transition cursor-pointer"
                  @click="openModal(comment); closeMenu()"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                  </svg>
                  Edit
                </button>
                <button
                  class="flex items-center gap-2 w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition cursor-pointer"
                  @click="openM(comment.id); closeMenu()"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                  </svg>
                  Delete
                </button>
              </div>
            </div>
          </div>
        </div>

        <p class="text-gray-900 mb-2">
          {{ comment.comment }}
        </p>

        <!-- Delete confirmation modal -->
        <div
          v-if="Modal && pendingDeleteId === comment.id"
          class="fixed inset-0 backdrop-blur-sm bg-opacity-50 flex items-center justify-center z-50"
        >
          <div class="bg-white rounded-lg shadow-lg w-96 p-6">
            <h2 class="text-lg font-semibold text-red-600 mb-4">
              Warning
            </h2>
            <p class="text-gray-700 mb-6">
              Are you sure you want to delete this comment?
            </p>
            <div class="flex justify-end space-x-3">
              <button
                @click="noModal"
                class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 transition"
              >
                No
              </button>
              <button
                @click="deleteComment(comment.id)"
                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition"
              >
                Yes
              </button>
            </div>
          </div>
        </div>

        <!-- Edit modal -->
        <div
          v-if="showModal && selectedReview?.id === comment.id"
          class="fixed inset-0 backdrop-blur-sm bg-opacity-50 flex items-center justify-center z-50 p-8"
        >
          <div class="bg-white rounded-lg shadow-lg w-96 p-6">
            <h2 class="text-xl font-semibold mb-4">Edit Review</h2>

            <label class="block text-sm font-medium text-gray-700 mb-1">
              Rating:
            </label>
            <select
              v-model="formdata.rating"
              class="w-full bg-gray-170 rounded px-3 py-2 mb-4 focus:ring focus:ring-blue-300"
            >
              <option disabled value="">Choose rating</option>
              <option v-for="n in 5" :key="n" :value="n">{{ n }}</option>
            </select>

            <label for="comment" class="block text-sm font-medium text-gray-700 mb-1">
              Comment:
            </label>
            <textarea
              id="comment"
              v-model="formdata.comment"
              rows="4"
              class="w-full bg-gray-170 rounded px-3 py-2 mb-4 focus:ring focus:ring-blue-300"
            ></textarea>

            <div class="flex justify-end gap-2">
              <button
                @click="closeModal"
                class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 cursor-pointer"
              >
                Cancel
              </button>
              <button
                @click="saveReview(comment)"
                class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 cursor-pointer"
              >
                Save
              </button>
            </div>
          </div>
        </div>
      </div>

      <div v-if="totalPages > 1" class="mt-6 flex flex-wrap justify-center gap-2">
        <button
          class="rounded-full bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-300 cursor-pointer"
          :disabled="currentPage === 1"
          :class="currentPage === 1 ? 'cursor-not-allowed opacity-50' : 'cursor-pointer'"
          @click="goToPage(currentPage - 1)"
        >
          Previous
        </button>

        <button
          v-for="page in totalPages"
          :key="page"
          class="rounded-full px-4 py-2 text-sm font-medium transition cursor-pointer"
          :class="currentPage === page ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'"
          @click="goToPage(page)"
        >
          {{ page }}
        </button>

        <button
          class="rounded-full bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-300 cursor-pointer"
          :disabled="currentPage === totalPages"
          :class="currentPage === totalPages ? 'cursor-not-allowed opacity-50' : 'cursor-pointer'"
          @click="goToPage(currentPage + 1)"
        >
          Next
        </button>
      </div>
    </div>

    <div
      v-else-if="Array.isArray(comments) && comments.length === 0"
      class="flex w-full max-w-xl flex-col items-center justify-center rounded-2xl border border-dashed border-gray-300 bg-gray-50 px-8 py-12 text-center shadow-sm ml-30"
    >
      <div class="mb-3 rounded-full bg-blue-100 p-3 text-blue-600">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 4H7a2 2 0 01-2-2V6a2 2 0 012-2h5.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V18a2 2 0 01-2 2z" />
        </svg>
      </div>
      <h1 class="text-xl font-semibold text-gray-800">Empty here</h1>
      <p class="mt-2 text-sm text-gray-500">You have not written any reviews yet.</p>
    </div>
  </div>
</template>
<script setup>

import { ref, onMounted, onUnmounted, computed, watch } from 'vue'
definePageMeta({
  middleware: 'auth'
})

// Three-dot menu state
const openMenuId = ref(null)
const toggleMenu = (id) => {
  openMenuId.value = openMenuId.value === id ? null : id
}
const closeMenu = () => {
  openMenuId.value = null
}

// Close dropdown when clicking outside
const handleClickOutside = () => {
  openMenuId.value = null
}
onMounted(() => document.addEventListener('click', handleClickOutside))
onUnmounted(() => document.removeEventListener('click', handleClickOutside))

// Delete modal state
const Modal = ref(false)
const pendingDeleteId = ref(null)
const openM = (id) => {
  pendingDeleteId.value = id
  Modal.value = true
}
const noModal = () => {
  Modal.value = false
  pendingDeleteId.value = null
}

// Edit modal state
const showModal = ref(false)
const selectedReview = ref(null)
const openModal = (review) => {
  selectedReview.value = review
  formdata.value.rating = review.rating
  formdata.value.comment = review.comment
  showModal.value = true
}
const closeModal = () => {
  showModal.value = false
  selectedReview.value = null
}
const formdata = ref({
    rating:'',
    comment :''
})
const config = useRuntimeConfig()
const apiBase = useApiBase()
const { data : comments, pending } = await useSanctumFetch(`${apiBase}/api/myreviews`,{credentials:'include',server:false,})

const currentPage = ref(1)
const pageSize = 7

const sortedReviews = computed(() => {
  if (!Array.isArray(comments.value)) return []

  return [...comments.value].sort((a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0))
})

const totalPages = computed(() => Math.max(1, Math.ceil(sortedReviews.value.length / pageSize)))

const paginatedReviews = computed(() => {
  const start = (currentPage.value - 1) * pageSize
  return sortedReviews.value.slice(start, start + pageSize)
})

watch(totalPages, (total) => {
  if (currentPage.value > total) {
    currentPage.value = total
  }
})

const goToPage = (page) => {
  const nextPage = Math.min(Math.max(1, page), totalPages.value)
  currentPage.value = nextPage

  if (typeof window !== 'undefined') {
    window.scrollTo({ top: 0, behavior: 'smooth' })
  }
}

const deleteComment = async (id) =>{
    await useSanctumFetch(`${apiBase}/api/reviews/${id}`,{
    method:'DELETE',
  })
   if (comments.value && Array.isArray(comments.value)) {
  comments.value = comments.value.filter(c => c.id !== id)
  noModal()
}
}
const saveReview = async (comment) =>{
  if (!formdata.value.rating || !formdata.value.comment) {
    alert('Please fill in both fields')
    return
}

  await useSanctumFetch(`${apiBase}/api/reviews/${comment.id}`, {
    method: 'PATCH',
    body: formdata.value
})

  comment.rating = formdata.value.rating
  comment.comment = formdata.value.comment
  closeModal()
}
</script>
