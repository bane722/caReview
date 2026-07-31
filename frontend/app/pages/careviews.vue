<template>
  <div class="max-w-xl mx-auto my-8 p-6 bg-indigo-100 rounded-3xl shadow-sm">
    <div class="text-center">
      <p class="badge badge-neutral mb-2 ">{{ car.make }} {{ car.model }} {{ car.year }}</p>
    </div>
    <!-- 1. Car Image -->
      <div class="overflow-hidden rounded-xl mb-6">
        <img
          :src="`${config.public.apiBase}/images/${car.make.replaceAll(' ', '-')}-${car.model.replaceAll(' ', '-')}-${car.year}-v2.jpg`"
          alt="Car Review"
          class="w-full h-auto object-cover hover:scale-105 transition-transform duration-300"
        />
      </div>

    <!-- 2. Ratings Header -->
    <div class="flex justify-around items-center mb-8 px-4 text-xl font-semibold">
      <!-- Community/Users Rating -->
      <div class="flex items-center gap-2">
        <!-- SVG Icon representing the community/users group -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-gray-700">
          <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94-3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
        </svg>
        <span class="text-blue-600">:{{ community.average_rating }}</span>
      </div>

      <!-- caReview Rating -->
      <div class="flex items-center gap-1">
        <span class="text-gray-800">caReview</span>
        <span class="text-green-600">:{{ car.global }}</span>
      </div>
    </div>

    <!-- 3. Dynamic User Reviews (v-for) -->
    <div class="space-y-4">
      <div 
        v-for="review in reviews" 
        :key="review.id" 
        class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100"
      >
        <!-- Header: Username & Star Rating -->
        <div class="flex justify-between items-center mb-2">
          <div class="flex items-center gap-2">
            <div class="w-7 h-7 rounded-full overflow-hidden bg-gray-100 border border-gray-200 flex items-center justify-center shrink-0 shadow-xs">
              <img
                v-if="review.user?.profile_picture"
                :src="`${config.public.apiBase}/${review.user.profile_picture.startsWith('/') ? review.user.profile_picture.slice(1) : review.user.profile_picture}`"
                :alt="review.user?.name || 'User avatar'"
                class="h-full w-full object-cover"
              />
              <svg
                v-else
                class="h-4 w-4 text-gray-400"
                fill="currentColor"
                viewBox="0 0 24 24"
              >
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
              </svg>
            </div>
            <span class="text-sm font-semibold text-gray-700">@{{ review.user?.name }}</span>
          </div>
          
          <!-- Rating Stars using PNGs -->
          <div class="flex gap-0.5">
            <img
              :src="`${config.public.apiBase}/stars/${review.rating}.png`" 
              alt="Star" 
              class="h-5 w-auto object-contain self-center sm:self-auto hover:scale-105 transition-transform duration-300"
            />
          </div>
        </div>

        <!-- Review Body Text -->
        <p class="text-xs text-gray-500 leading-relaxed">
          {{ review.comment }}
        </p>
      </div>
    </div>
    <div class="mt-6 flex justify-center">
      <button
        v-if="displayed < allreviews.length && displayed < 10 "
        class="btn btn-outline btn-success"
        @click="load"
      >
        More
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

function shuffle(array) {
  return [...array].sort(() => Math.random() - 0.5)
}

const allreviews = ref([])
const reviews = ref([])
const displayed = ref(3)
const route = useRoute()
const config = useRuntimeConfig()
const car_id = route.query.car_id
const apiBase = useApiBase()
console.log(car_id)
  const car = await $fetch(`${apiBase}/api/cars/${car_id}`)
  const community = await $fetch(`${apiBase}/api/average-rating?car_id=${car_id}`)
onMounted(async () => {
  const data = await $fetch(`${apiBase}/api/filter?car_id=${car_id}`)
  allreviews.value = shuffle(data || [])
  reviews.value = allreviews.value.slice(0, displayed.value)
})

const load = () => {
  displayed.value += 4
  reviews.value = allreviews.value.slice(0, displayed.value)
}

</script>

<style scoped>

</style>
