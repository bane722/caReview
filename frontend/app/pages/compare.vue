<template>
  <div>
    <Head>
      <Title>{{ leftCar?.make }} {{ leftCar?.model }} vs {{ rightCar?.make }} {{ rightCar?.model }}</Title>
    </Head>
  </div>
<main class="flex flex-col items-center justify-center px-4 py-6">
  <div class="mb-8 flex w-full max-w-5xl flex-col items-center gap-4 md:flex-row md:justify-center">
    <div class="flex flex-1 flex-col items-center rounded-xl">
      <img
        v-if="leftCar"
        :src="`${config.public.apiBase}/images/${leftCar.make?.replaceAll(' ', '-')}-${leftCar.model?.replaceAll(' ', '-')}-${leftCar.year}-v1.jpg`"
        :alt="`${leftCar.make} ${leftCar.model}`"
        class="h-28 w-full max-w-[220px] rounded-xl object-cover"
      />
      <p class="mt-2 text-sm font-semibold text-gray-700">{{ leftCar?.make }} {{ leftCar?.model }}</p>
    </div>

    <div class="text-2xl font-bold text-gray-500">VS</div>

    <div class="flex flex-1 flex-col items-center rounded-xl">
      <img
        v-if="rightCar"
        :src="`${config.public.apiBase}/images/${rightCar.make?.replaceAll(' ', '-')}-${rightCar.model?.replaceAll(' ', '-')}-${rightCar.year}-v1.jpg`"
        :alt="`${rightCar.make} ${rightCar.model}`"
        class="h-28 w-full max-w-[220px] rounded-xl object-cover"
      />
      <p class="mt-2 text-sm font-semibold text-gray-700">{{ rightCar?.make }} {{ rightCar?.model }}</p>
    </div>
  </div>

  <div class="compare-table-wrapper mx-60 mb-10">
    <table class="compare-table">
      <!-- head -->
      <thead>
        <tr>
          <th class="col-label">Category</th>
          <th class="col-car">{{ leftCar?.make }} {{ leftCar?.model }} <span class="year-badge">{{ leftCar?.year }}</span></th>
          <th class="col-car">{{ rightCar?.make }} {{ rightCar?.model }} <span class="year-badge">{{ rightCar?.year }}</span></th>
        </tr>
      </thead>
      <tbody>
        <tr class="data-row">
          <th class="row-label">Comfort</th>
          <td :class="['score-cell', scoreClass(leftCar?.comfort, rightCar?.comfort)]">{{ leftCar?.comfort }}</td>
          <td :class="['score-cell', scoreClass(rightCar?.comfort, leftCar?.comfort)]">{{ rightCar?.comfort }}</td>
        </tr>
        <tr class="data-row">
          <th class="row-label">Interior Design</th>
          <td :class="['score-cell', scoreClass(leftCar?.interior_design, rightCar?.interior_design)]">{{ leftCar?.interior_design }}</td>
          <td :class="['score-cell', scoreClass(rightCar?.interior_design, leftCar?.interior_design)]">{{ rightCar?.interior_design }}</td>
        </tr>
        <tr class="data-row">
          <th class="row-label">Performance</th>
          <td :class="['score-cell', scoreClass(leftCar?.performance, rightCar?.performance)]">{{ leftCar?.performance }}</td>
          <td :class="['score-cell', scoreClass(rightCar?.performance, leftCar?.performance)]">{{ rightCar?.performance }}</td>
        </tr>
        <tr class="data-row">
          <th class="row-label">Value for Money</th>
          <td :class="['score-cell', scoreClass(leftCar?.value_for_money, rightCar?.value_for_money)]">{{ leftCar?.value_for_money }}</td>
          <td :class="['score-cell', scoreClass(rightCar?.value_for_money, leftCar?.value_for_money)]">{{ rightCar?.value_for_money }}</td>
        </tr>
        <tr class="data-row">
          <th class="row-label">Exterior Styling</th>
          <td :class="['score-cell', scoreClass(leftCar?.exterior_styling, rightCar?.exterior_styling)]">{{ leftCar?.exterior_styling }}</td>
          <td :class="['score-cell', scoreClass(rightCar?.exterior_styling, leftCar?.exterior_styling)]">{{ rightCar?.exterior_styling }}</td>
        </tr>
        <tr class="data-row">
          <th class="row-label">Reliability</th>
          <td :class="['score-cell', scoreClass(leftCar?.reliability, rightCar?.reliability)]">{{ leftCar?.reliability }}</td>
          <td :class="['score-cell', scoreClass(rightCar?.reliability, leftCar?.reliability)]">{{ rightCar?.reliability }}</td>
        </tr>
        <tr class="data-row global-row">
          <th class="row-label global-label">⭐ Global Rating</th>
          <td :class="['score-cell', 'global-score', scoreClass(leftCar?.global, rightCar?.global)]">{{ leftCar?.global }}</td>
          <td :class="['score-cell', 'global-score', scoreClass(rightCar?.global, leftCar?.global)]">{{ rightCar?.global }}</td>
        </tr>
      </tbody>
    </table>
  </div>
  <div class="relative grid grid-cols-1 md:grid-cols-2 gap-12 max-w-6xl w-full ml-20">
      
      <div class="hidden md:block absolute left-1/2 top-0 bottom-0 w-px bg-gray-600 -translate-x-1/2"></div>

      <div 
        v-for="column in columns" 
        :key="column.id" 
        class="flex flex-col gap-6"
      >
        <div 
          v-for="review in column.reviews" 
          :key="review.id" 
          class="bg-white rounded-2xl p-8 shadow-sm flex flex-col gap-6"
        >
          <div class="flex justify-between items-center">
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
              <span class="text-sm font-medium text-gray-800">
                @{{ review.user?.name }}
              </span>
            </div>
            
            <div class="flex gap-1">
              <img
                v-if="review.rating"
                :src="`${config.public.apiBase}/stars/${Math.min(5, Math.max(1, Number(review.rating) || 1))}.png`"
                :alt="`${review.rating} stars`"
                class="h-5 w-auto object-contain"
              />
            </div>
          </div>

          <p class="text-sm text-gray-700 leading-relaxed">
            {{ review.comment }}
          </p>
        </div>

      </div>
    </div>

</main>    
</template>

<script setup>
// definePageMeta({
//   middleware :'compare'
// })
import { computed, ref } from 'vue'

const route = useRoute()
const config = useRuntimeConfig()
const apiBase = useApiBase()

const make1 = route.query.make1?.toString() || ''
const model1 = route.query.model1?.toString() || ''
const year1 = route.query.year1?.toString() || ''
const make2 = route.query.make2?.toString() || ''
const model2 = route.query.model2?.toString() || ''
const year2 = route.query.year2?.toString() || ''

if (!make1 || !model1 || !year1 || !make2 || !model2 || !year2) {
  navigateTo('/')
}

const { data: car1 } = await useFetch(
  () => `${apiBase}/api/cars/filter?make=${encodeURIComponent(make1)}&model=${encodeURIComponent(model1)}&year=${encodeURIComponent(year1)}`
)
const { data: car2 } = await useFetch(
  () => `${apiBase}/api/cars/filter?make=${encodeURIComponent(make2)}&model=${encodeURIComponent(model2)}&year=${encodeURIComponent(year2)}`
)

const { data: leftColumnData } = await useFetch(
  () => `${apiBase}/api/divider?make=${encodeURIComponent(make1)}&model=${encodeURIComponent(model1)}&year=${encodeURIComponent(year1)}`
)
const { data: rightColumnData } = await useFetch(
  () => `${apiBase}/api/divider?make=${encodeURIComponent(make2)}&model=${encodeURIComponent(model2)}&year=${encodeURIComponent(year2)}`
)

const leftReviews = computed(() => (leftColumnData.value || []).slice(0, 4))
const rightReviews = computed(() => (rightColumnData.value || []).slice(0, 4))
const leftCar = computed(() => leftReviews.value?.[0]?.car || car1.value)
const rightCar = computed(() => rightReviews.value?.[0]?.car || car2.value)

// Package the data into an array of columns to easily loop over them in the template
const columns = computed(() => [
  {
    id: 'left',
    reviews: leftReviews.value || []
  },
  {
    id: 'right',
    reviews: rightReviews.value || []
  }
])

// Returns a CSS class based on whether this score wins, ties, or loses
function scoreClass(a, b) {
  const na = Number(a)
  const nb = Number(b)
  if (isNaN(na) || isNaN(nb)) return ''
  if (na > nb) return 'score-win'
  if (na < nb) return 'score-lose'
  return 'score-tie'
}
</script>

<style scoped>
/* ── Container ───────────────────────────────────────────── */
.compare-table-wrapper {;
  width: fit-content;
  max-width: 860px;
  border-radius: 18px;
  overflow: hidden;
  box-shadow:
    0 4px 6px -1px rgba(0,0,0,.08),
    0 10px 40px -4px rgba(0,0,0,.14);
  border: 1px solid rgba(255,255,255,.12);
}

/* ── Table base ──────────────────────────────────────────── */
.compare-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.94rem;
  background: #fff;
}

/* ── Header ──────────────────────────────────────────────── */
.compare-table thead tr {
  background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
  color: #f8fafc;
}

.compare-table thead th {
  padding: 18px 32px;
  font-weight: 500;
  letter-spacing: 0.02em;
  text-align: center;
  white-space: nowrap;
}

.col-label {
  text-align: left !important;
  color: #94a3b8;
  font-size: 0.78rem;
  text-transform: uppercase;
  letter-spacing: 0.08em;
}

.col-car {
  font-size: 1rem;
  color: #f1f5f9;
}

.year-badge {
  display: inline-block;
  margin-left: 6px;
  padding: 2px 8px;
  border-radius: 999px;
  background: rgba(99,102,241,.35);
  color: #c7d2fe;
  font-size: 0.72rem;
  font-weight: 600;
  vertical-align: middle;
}

/* ── Body rows ───────────────────────────────────────────── */
.data-row {
  transition: background 0.18s ease;
  border-bottom: 1px solid #f1f5f9;
}

.data-row:nth-child(even) {
  background: #f8fafc;
}

.data-row:nth-child(odd) {
  background: #ffffff;
}

.data-row:hover {
  background: #eff6ff !important;
}

.row-label {
  padding: 14px 24px;
  font-weight: 600;
  color: #475569;
  text-align: left;
  white-space: nowrap;
  font-size: 0.88rem;
  text-transform: capitalize;
}

/* ── Score cells ─────────────────────────────────────────── */
.score-cell {
  padding: 14px 32px;
  text-align: center;
  font-weight: 700;
  font-size: 1rem;
  transition: color 0.18s ease;
}

/* Winner */
.score-win {
  color: #16a34a;
  position: relative;
}
.score-win::after {
  content: '▲';
  font-size: 0.6rem;
  margin-left: 4px;
  vertical-align: middle;
  opacity: 0.7;
}

/* Loser */
.score-lose {
  color: #dc2626;
}

/* Tie */
.score-tie {
  color: #64748b;
}

/* ── Global rating row ───────────────────────────────────── */
.global-row {
  background: linear-gradient(90deg, #fefce8 0%, #fff 50%, #fefce8 100%) !important;
  border-top: 2px solid #fde047;
  border-bottom: none;
}

.global-row:hover {
  background: #fef9c3 !important;
}

.global-label {
  color: #854d0e;
  font-size: 0.95rem;
}

.global-score {
  font-size: 1.15rem;
  letter-spacing: -0.01em;
}

.global-score.score-win  { color: #15803d; }
.global-score.score-lose { color: #b91c1c; }
.global-score.score-tie  { color: #92400e; }
</style>
