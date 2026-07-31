<script setup>
import { computed, ref, watch } from 'vue';
const {user} = useSanctumAuth()
const route = useRoute()
const config = useRuntimeConfig()
const apiBase = useApiBase()
const reviewsPerPage = 5
const reviewPage = ref(0)
const reviews = computed(() => {
  const start = reviewPage.value * reviewsPerPage
  return (allreviews.value || []).slice(start, start + reviewsPerPage)
})
const hasNewerReviews = computed(() => reviewPage.value > 0)
const hasOlderReviews = computed(() => {
  return (reviewPage.value + 1) * reviewsPerPage < (allreviews.value || []).length
})

const showNewerReviews = () => {
  if (hasNewerReviews.value) reviewPage.value -= 1
}

const showOlderReviews = () => {
  if (hasOlderReviews.value) reviewPage.value += 1
}
const make = route.query.make?.toString() || ''
const model = route.query.model?.toString() || ''
const year = route.query.year?.toString() || ''

if (!make || !model || !year) {
  navigateTo('/')
}

// Fetch one car based on query params
const { data: car, error } = await useFetch(
  () => (make && model && year) ? `${apiBase}/api/cars/filter?make=${encodeURIComponent(make)}&model=${encodeURIComponent(model)}&year=${encodeURIComponent(year)}` : null
)

const { data: community } = await useFetch(() => {
  if (!car.value?.id) return null

  return `${apiBase}/api/average-rating?car_id=${car.value.id}`
})

const { data: reviewsData } = await useSanctumFetch(() => {
  if (!car.value?.id) return null

  return `${apiBase}/api/filter?car_id=${car.value.id}`
})

const allreviews = computed(() => reviewsData.value || [])

watch(reviewsData, () => {
  reviewPage.value = 0
}, { deep: true })

const selectedMake = ref('')
const selectedModel = ref('')
const selectedYear = ref('')
const missing = ref(false)
const carouselItems = computed(() => {
  if (!car.value?.make || !car.value?.model || !car.value?.year) return []

  const baseName = `${car.value.make.replaceAll(' ', '-')}-${car.value.model.replaceAll(' ', '-')}-${car.value.year}`
  return [
    `${config.public.apiBase}/images/${baseName}-v1.jpg`,
    `${config.public.apiBase}/images/${baseName}-v2.jpg`,
    `${config.public.apiBase}/images/${baseName}-v3.jpg`
  ]
})

const { data: carsData } = await useFetch(`${apiBase}/api/cars`)

const makes = computed(() => {
  const cars = carsData.value || []
  return [...new Set(cars.map((car) => car.make))].sort()
})
const criteriaList = computed(() => [
  { title: 'comfort', note: car.value?.comfort },
  { title: 'interior design', note: car.value?.interior_design },
  { title: 'performance', note: car.value?.performance },
  { title: 'value for money', note: car.value?.value_for_money },
  { title: 'exterior styling', note: car.value?.exterior_styling },
  { title: 'reliability', note: car.value?.reliability },
])

const models = computed(() => {
  if (!selectedMake.value) return []
  const cars = carsData.value || []
  return [...new Set(cars.filter((car) => car.make === selectedMake.value).map((car) => car.model))].sort()
})

const years = computed(() => {
  if (!selectedMake.value || !selectedModel.value) return []
  const cars = carsData.value || []
  return [...new Set(cars.filter((car) => car.make === selectedMake.value && car.model === selectedModel.value).map((car) => car.year))].sort((a, b) => a - b)
})

watch(selectedMake, () => {
  selectedModel.value = ''
  selectedYear.value = ''
})

watch(selectedModel, () => {
  selectedYear.value = ''
})

const canCompare = computed(() => selectedMake.value && selectedModel.value && selectedYear.value)

// const seeReviews = async () => {
//   return navigateTo({
//     path: '/careviews',
//     query: {
//       car_id: car.value?.id,
//     },
//   })
// }

const compare = async () => {
  if (!canCompare.value) {
    missing.value = true
    return
  }

  missing.value = false
  return navigateTo({
    path: '/compare',
    query: {
      make1: route.query.make,
      model1: route.query.model,
      year1: route.query.year,
      make2: selectedMake.value,
      model2: selectedModel.value,
      year2: selectedYear.value,
    },
  })
}
</script>

<template>
    <Head>
      <Title>{{ car?.make ?? 'caReview' }} {{ car?.model ?? '' }} {{ car?.year ?? '' }}</Title>
    </Head>
  <div v-if="error" class="mx-auto mt-10 max-w-lg rounded-2xl border border-red-200 bg-red-50 p-5 text-center text-red-700 shadow-sm">
    Error: {{ error.message }}
  </div>

  <div v-else-if="car">
    <main class="mx-auto flex min-h-screen w-full max-w-5xl flex-col items-center bg-linear-to-br from-slate-50 via-blue-50 to-indigo-100 ml-25 py-10 shadow-xl shadow-blue-900/10 md:px-10">

      <div class="mb-6 flex flex-wrap justify-center gap-2 text-sm text-slate-700">
        <span class="rounded-full bg-blue-50 px-4 py-2 shadow-sm ring-1 ring-blue-100"><strong class="text-blue-700">Make:</strong> {{ car.make }}</span>
        <span class="rounded-full bg-blue-50 px-4 py-2 shadow-sm ring-1 ring-blue-100"><strong class="text-blue-700">Model:</strong> {{ car.model }}</span>
        <span class="rounded-full bg-blue-50 px-4 py-2 shadow-sm ring-1 ring-blue-100"><strong class="text-blue-700">Year:</strong> {{ car.year }}</span>
      </div>
    <div v-if="carouselItems.length" class="w-full mx-auto overflow-visible">
      <Carousel :items-to-show="1" :wrap-around="true"  class="w-full ">
        <Slide v-for="item in carouselItems" :key="item" class="px-2 pointer-events-none">
          <img :src="item" class="h-80 w-full rounded-lg object-contain" />
        </Slide>
        
        <template #addons>
          <Navigation />
          <Pagination />
        </template>
      </Carousel>
    </div>
    <div v-else class="w-full max-w-2xl rounded-lg border border-slate-200 bg-white/80 p-4 text-center text-slate-600">
      No car images available yet.
    </div>
           <div class="flex justify-around items-center gap-6 my-8 px-4 text-xl font-semibold">
      <div class="flex flex-col items-center gap-1">
        <div class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-gray-700">
            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94-3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
          </svg>
          <span v-if="community.average_rating !== 'nothing yet'" class="text-blue-600"> : {{ community.average_rating }}</span>
          <span v-else class="text-blue-600"> <NuxtLink :to="`/addreviews?make=${car.make}&model=${car.model}&year=${car.year}`" class="hover:underline">be the first to review</NuxtLink> </span>
        </div>
        <span class="text-xs font-medium text-slate-500">Community Rating</span>
      </div>
      <div class="flex items-center gap-1">
        <span class="text-gray-800">caReview</span>
        <span class="text-green-600"> : {{ car.global }}</span>
      </div>
    </div>
      <h3 class="self-start mt-8 mb-3 text-xl font-bold capitalize tracking-wide text-slate-800">Overview</h3>
      <h2 class="mb-7 w-full rounded-2xl border border-slate-100 bg-slate-50 p-5 text-lg font-normal leading-relaxed text-slate-700 shadow-inner">{{ car.overview }}</h2>  
      <ul class="flex flex-wrap justify-center gap-3 mb-6 rounded-3xl border border-slate-200 bg-white/90 p-5 shadow-sm transition hover:shadow-md w-full">
        <li v-for="criteria in criteriaList" :key="criteria.title" class="flex flex-col items-center gap-2 rounded-lg bg-blue-50 px-4 py-3 shadow-sm ring-1 ring-blue-100">
          <span class="text-sm font-semibold text-blue-700 capitalize">{{ criteria.title }}</span>
          <span class="text-lg font-bold text-blue-900">{{ criteria.note }}</span>
        </li>

      </ul>
      <div id="compare" class="flex flex-row w-full items-center justify-center gap-3 mb-5 rounded-3xl border border-slate-200 bg-white/90 p-5 shadow-sm transition hover:shadow-md w-full">
        <select class="select select-bordered w-full max-w-xs cursor-pointer" v-model="selectedMake">
          <option disabled value="">Select make</option>
          <option v-for="make in makes" :key="make" :value="make">{{ make }}</option>
        </select>

        <select class="select select-bordered w-full max-w-xs cursor-pointer" v-model="selectedModel" :disabled="!selectedMake">
          <option disabled value="">Select model</option>
          <option v-for="model in models" :key="model" :value="model">{{ model }}</option>
        </select>

        <select class="select select-bordered w-full max-w-xs cursor-pointer" v-model="selectedYear" :disabled="!selectedModel">
          <option disabled value="">Select year</option>
          <option v-for="year in years" :key="year" :value="year">{{ year }}</option>
        </select>

        <button type="button" class="btn btn-outline btn-info ml-2" @click="compare" :disabled="!canCompare">compare with :</button>
      </div>

      <div v-if="missing" id="error-message" class="mb-4">
        <div role="alert" class="alert alert-error alert-soft">
          <span>please fill in all fields !</span>
        </div>
      </div>
      <!-- Reviews Heading -->
      <div class="self-start mt-10 mb-6 flex items-center gap-3">
        <span class="inline-block w-1 h-8 rounded-full bg-gradient-to-b from-blue-500 to-indigo-600"></span>
        <h3 id="target" class="text-2xl font-extrabold tracking-tight bg-gradient-to-r from-blue-600 to-indigo-500 bg-clip-text text-transparent">
          Reviews :
        </h3>
      </div>

      <div v-if="reviews.length" class="w-[800px] mx-40 space-y-4 ">
        <div
          v-for="review in reviews"
          :key="review.id"
          class="relative bg-white/80 backdrop-blur-sm p-6 rounded-2xl shadow-md border-l-4 border-blue-500 border border-gray-100 mb-4 transition-all duration-300 hover:shadow-xl hover:-translate-y-0.5 group"
        >
          <!-- Subtle background glow on hover -->
          <div class="absolute inset-0 rounded-2xl bg-gradient-to-br from-blue-50/60 to-indigo-50/40 opacity-0 group-hover:opacity-50 transition-opacity duration-300 pointer-events-none"></div>

          <!-- Header: Username & Star Rating -->
          <div class="flex justify-between items-center mb-3 relative z-10">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-full overflow-hidden bg-slate-100 border border-gray-200 flex items-center justify-center shrink-0 shadow-xs">
                <img
                  v-if="review.user?.profile_picture"
                  :src="`${config.public.apiBase}/${review.user.profile_picture.startsWith('/') ? review.user.profile_picture.slice(1) : review.user.profile_picture}`"
                  :alt="review.user?.name || 'User avatar'"
                  class="h-full w-full object-cover"
                />
                <svg
                  v-else
                  class="h-5 w-5 text-slate-400"
                  fill="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                </svg>
              </div>
              <span class="text-sm font-semibold text-gray-800 tracking-wide">@{{ review.user?.name }}</span>
            </div>

            <!-- Rating Stars using PNGs -->
            <div class="flex gap-2 items-center">
              <img
                :src="`${config.public.apiBase}/stars/${review.rating}.png`"
                alt="Star rating"
                class="h-6 w-auto object-contain hover:scale-105 transition-transform duration-300 drop-shadow-sm"
              />
              <span
                v-if="review.status === 'pending'"
                class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded border border-amber-300 shadow-xs"
              >
                Pending
              </span>
            </div>
          </div>

          <!-- Divider -->
          <div class="border-t border-gray-100 mb-3 relative z-10"></div>

          <!-- Review Body Text -->
          <p class="text-sm text-gray-700 leading-relaxed relative z-10 italic">
            &ldquo;{{ review.comment }}&rdquo;
          </p>
        </div>
      </div>

      <div v-else class="w-[800px] mx-40 text-xl  p-6 text-center text-slate-800 font-bold">
        No reviews on this car so far !
      </div>

      <!-- Pagination -->
      <div class="mt-8 flex justify-between items-center w-[800px] mx-40">
        <button
          v-if="hasNewerReviews"
          class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-sm font-semibold shadow-md hover:shadow-lg hover:from-blue-600 hover:to-indigo-700 cursor-pointer active:scale-95 transition-all duration-200"
          @click="showNewerReviews"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
          Newer
        </button>
        <span v-else class="invisible w-24"></span>

        <button
          v-if="hasOlderReviews"
          class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-indigo-200 text-indigo-600 text-sm font-semibold shadow-sm hover:bg-indigo-50 hover:shadow-md cursor-pointer active:scale-95 transition-all duration-200"
          @click="showOlderReviews"
        >
          Older
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        </button>
        <span v-else class="invisible w-24"></span>
      </div>
      <div class="flex-col gap-4">
        <!-- <button class="btn btn-soft btn-success" @click="seeReviews">see reviews </button> -->
        <NuxtLink :to="`/addreviews?make=${car.make}&model=${car.model}&year=${car.year}`" class="btn btn-primary ml-4 mt-6">drop your review </NuxtLink>
      </div>
    </main>
  </div>
  <div v-else>
    Loading car data...
  </div>
</template>
