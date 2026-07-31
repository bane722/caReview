<template>
  <Head>
    <title>Add Review</title>
  </Head>
  <div class="flex items-center justify-center gap-10 mt-10">

    <!-- Form -->
    <div class="w-162.5 shadow-sm rounded-3xl hover:border-2 hover:border-blue-500 bg-gray-75 p-7">

      <h1 class="text-4xl text-center font-medium mb-10">
        Add Review
      </h1>

      <!-- Rating -->
      <div class="mb-8">
        <label class="block mb-3 text-xl">
          Rating:
        </label>

        <select
          v-model="formdata.rating"
          class="w-full rounded-xl bg-gray-200 px-5 py-3 outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option disabled value="">Choose rating</option>
          <option
            v-for="n in 5"
            :key="n"
            :value="n"
          >
            {{ n }}
          </option>
        </select>
      </div>

      <!-- Review -->
      <div class="mb-8">
        <label class="block mb-3 text-xl">
          Review (comment):
        </label>

        <textarea
          v-model="formdata.comment"
          rows="8"
          class="w-full rounded-xl bg-gray-200 p-4 resize-none outline-none focus:ring-2 focus:ring-blue-500"
        ></textarea>
      </div>

      <!-- Buttons -->
      <div class="flex justify-end gap-4">
  <button
    @click="cancelReview"
    class="bg-gray-300 hover:bg-gray-400 px-6 py-2 rounded cursor-pointer"
  >
    Cancel
  </button>

  <div class="relative group inline-block">
    <button
      :disabled="alreadyReviewed"
      @click="addReview"
      :class="alreadyReviewed 
        ? 'bg-gray-400 cursor-not-allowed text-white px-8 py-2 rounded' 
        : 'bg-blue-500 hover:bg-blue-600 text-white px-8 py-2 rounded cursor-pointer'"
    >
      Add
    </button>

    <!-- Tooltip -->
    <span
      v-if="alreadyReviewed"
      class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 bg-black text-white text-xs rounded px-2 py-1 opacity-0 group-hover:opacity-100 transition-opacity"
    >
      Already reviewed
    </span>
  </div>
</div>
    <div v-if="missing" id="error-message" class="mt-2">
    <div role="alert" class="alert alert-error">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>Error! missing fields.</span>
    </div>
    </div>
    </div>

    <!-- Success Notification -->
    <Transition
      enter-active-class="transition duration-300"
      enter-from-class="opacity-0 translate-x-5"
      enter-to-class="opacity-100 translate-x-0"
      leave-active-class="transition duration-300"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="showSuccess"
        class="bg-amber-600 text-white px-8 py-5 rounded-2xl text-xl shadow-lg font-medium text-center"
      >
        Review submitted! Pending admin confirmation.
      </div>
    </Transition>

  </div>
</template>

<script setup>
definePageMeta({
  middleware : 'auth'

})
import { computed, ref } from "vue";
const route = useRoute();
const config =useRuntimeConfig();
const apiBase = useApiBase();

const make = route.query.make?.toString() || ''
const model = route.query.model?.toString() || ''
const year = route.query.year?.toString() || ''

if (!make || !model || !year) {
  navigateTo('/')
}

const formdata=ref({
    car_id :'',
    rating :'',
    comment :''
})
const missing = ref(false);
const showSuccess = ref(false);
const cancelReview=()=>{
    return navigateTo("/")
}
const review = (make && model && year) ? await $fetch(
  `${apiBase}/api/cars/filter?make=${encodeURIComponent(make)}&model=${encodeURIComponent(model)}&year=${encodeURIComponent(year)}`
) : null

if (!review?.id) {
  navigateTo('/')
}

const { data: items } = await useSanctumFetch(`${apiBase}/api/select?car_id=${review.id}`)
const alreadyReviewed = computed(() => (items.value?.length ?? 0) > 0)
async function addReview() {
  try{
    if(!formdata.value.rating || !formdata.value.comment){
        missing.value = true;
        throw new Error("missing fields");
    }
    console.log(review.id);
    formdata.value.car_id=review.id;

    await useSanctumFetch(`${apiBase}/api/reviews`,{
    method:'POST',
    body:formdata.value
  })
    showSuccess.value = true;
    setTimeout(() => {
    showSuccess.value = false;
    navigateTo({
      path:'/overview',
      query:{
        make:make,
        model:model,
        year:year
      },
      hash: '#target',
    });
    }, 1700);

  }catch(error){
    console.log(error)
  }

}
</script>
