<template>
    <Head>
      <Title>caReview</Title>
    </Head>
  <main class="flex flex-col items-center justify-center min-h-screen">
    <herosection/>
    <div id="overview" class="flex flex-row items-center justify-center gap-3 mb-6 rounded-3xl bg-white/90  p-8 shadow-sm transition hover:shadow-md max-w-5xl  w-full">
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

      <button type="button" class="btn btn-outline btn-info ml-2" @click="viewDetails" :disabled="!canSubmit">View details</button>
      <button v-if="isAuthenticated" type="button" class="btn btn-outline btn-info ml-2" @click="review" :disabled="!canSubmit">share your review</button>
    </div>
    <div v-if="missing" id="error-message" class="mb-4">
      <div role="alert" class="alert alert-error alert-soft">
        <span>fill in all fields !</span>
      </div>
    </div>
<div v-if="carouselItems.length" class="w-full">
      <Carousel :items-to-show="1" :wrap-around="true" class="w-full mx-auto overflow-visible">
        <Slide v-for="item in carouselItems" :key="item" class="px-3 pointer-events-none">
          <img :src="item" class="h-[400px] w-full rounded-sm object-cover mx-5 " />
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
<!-- Featured comparisons -->
<section class="w-full max-w-5xl mb-2 mt-6 ">
  <h2 class="text-2xl font-bold text-slate-900 tracking-tight bg-clip-text mb-4">Famous and highly choosen comparisons</h2>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <article
      v-for="(c, idx) in featuredComparisons"
      :key="idx"
      class="cursor-pointer rounded-2xl overflow-hidden bg-white p-3 shadow-sm hover:shadow-md transition"
      @click="goToCompare(c)"
    >
      <div class="h-40 w-full overflow-hidden rounded-lg bg-slate-100 mb-3">
        <img
          v-if="c.image"
          :src="c.image"
          :alt="`${c.make1} ${c.model1} vs ${c.make2} ${c.model2}`"
          class="h-full w-full object-cover"
        />
      </div>
      <div class="flex flex-col">
        <div class="text-sm text-slate-500">Popular</div>
        <div class="text-lg font-semibold text-slate-800">{{ c.make1 }} {{ c.model1 }} vs {{ c.make2 }} {{ c.model2 }}</div>
        <div class="text-sm text-slate-600 mt-2">Most chosen by our users for head-to-head comparison.</div>
      </div>
    </article>
  </div>
</section>

<definition/>
<myfooter/>

</main>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
const carouselItems = [
  new URL('../assets/car1.jpg', import.meta.url).href,
  new URL('../assets/car2.jpg', import.meta.url).href,
  new URL('../assets/car3.jpg', import.meta.url).href,
  new URL('../assets/car4.jpg', import.meta.url).href,
];
const config = useRuntimeConfig();
const apiBase = useApiBase();
const { isAuthenticated } = useSanctumAuth();
const { data: carsData, error } = await useFetch(`${apiBase}/api/cars`);
// removed duplicate useFetch (moved above)
// Featured comparisons derived from `cars` table: pick top 6 cars by `global` rating and pair them
const featuredComparisons = computed(() => {
  const cars = (carsData?.value || []).slice();
  if (!cars.length) return [];

  // Sort by numeric global rating (desc). Fallback to id for stability.
  cars.sort((a, b) => {
    const na = Number(a.global || 0);
    const nb = Number(b.global || 0);
    if (isNaN(na) || isNaN(nb)) return (b.id || 0) - (a.id || 0);
    return nb - na;
  });

  const top6 = cars.slice(0, 6);
  const pairs = [];
  for (let i = 0; i < top6.length; i += 2) {
    const left = top6[i];
    const right = top6[i + 1];
    if (!left || !right) break;
    const leftBase = `${left.make.replaceAll(' ', '-')}-${left.model.replaceAll(' ', '-')}-${left.year}`;
    const rightBase = `${right.make.replaceAll(' ', '-')}-${right.model.replaceAll(' ', '-')}-${right.year}`;
    pairs.push({
      make1: left.make,
      model1: left.model,
      year1: String(left.year),
      make2: right.make,
      model2: right.model,
      year2: String(right.year),
      image1: `${config.public.apiBase}/images/${leftBase}-v1.jpg`,
      image2: `${config.public.apiBase}/images/${rightBase}-v1.jpg`,
      // choose left image by default for the card
      image: `${config.public.apiBase}/images/${leftBase}-v1.jpg`
    });
  }
  return pairs;
});

const goToCompare = (c) => {
  return navigateTo({
    path: '/compare',
    query: {
      make1: c.make1,
      model1: c.model1,
      year1: c.year1,
      make2: c.make2,
      model2: c.model2,
      year2: c.year2,
    }
  });
};
const missing = ref(false);
const selectedMake = ref('');
const selectedModel = ref('');
const selectedYear = ref('');


const makes = computed(() => {
  const cars = carsData.value || [];
  return [...new Set(cars.map((car) => car.make))].sort();
});

const models = computed(() => {
  if (!selectedMake.value) return [];
  const cars = carsData.value || [];
  return [...new Set(cars.filter((car) => car.make === selectedMake.value).map((car) => car.model))].sort();
});

const years = computed(() => {
  if (!selectedMake.value || !selectedModel.value) return [];
  const cars = carsData.value || [];
  return [...new Set(cars.filter((car) => car.make === selectedMake.value && car.model === selectedModel.value).map((car) => car.year))].sort((a, b) => a - b);
});

watch(selectedMake, () => {
  selectedModel.value = '';
  selectedYear.value = '';
});

watch(selectedModel, () => {
  selectedYear.value = '';
});

const canSubmit = computed(() => selectedMake.value && selectedModel.value && selectedYear.value);

const viewDetails = () => {
  if (!canSubmit.value) {
    missing.value = true;
    return;
  }
  missing.value = false;
  return navigateTo({
    path: '/overview',
    query: {
      make: selectedMake.value,
      model: selectedModel.value,
      year: selectedYear.value,
    },
  });
};

const review = () => {
  if (!canSubmit.value) {
    missing.value = true;
    return;
  }
  missing.value = false;
  return navigateTo({
    path: '/addreviews',
    query: {
      make: selectedMake.value,
      model: selectedModel.value,
      year: selectedYear.value,
    },
  });
};
</script>