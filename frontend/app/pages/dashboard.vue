<template>
  <div>
    <Head>
      <Title>admin Dashboard</Title>
    </Head>
  </div>
  <div class="dashboard-root">
    <!-- Page Header -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Dashboard Overview</h1>
        <p class="page-subtitle">Welcome back, Marouane — here's what's happening today.</p>
      </div>
      <div class="header-badge">
        <span class="badge-dot"></span>
        Live Data
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
      <!-- Users Card -->
      <div class="stat-card stat-card--blue">
        <div class="stat-card__icon">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
          </svg>
        </div>
        <div class="stat-card__content">
          <p class="stat-card__label">Total Users</p>
          <p class="stat-card__value">{{ stats.users }}</p>
        </div>
        <div class="stat-card__glow"></div>
      </div>

      <!-- Reviews Card -->
      <div class="stat-card stat-card--violet">
        <div class="stat-card__icon">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
            <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 14H5.17L4 17.17V4h15v12z"/>
            <path d="M12 15l1.57-3.43L17 10l-3.43-1.57L12 5l-1.57 3.43L7 10l3.43 1.57z"/>
          </svg>
        </div>
        <div class="stat-card__content">
          <p class="stat-card__label">Total Reviews</p>
          <p class="stat-card__value">{{ stats.reviews }}</p>
        </div>
        <div class="stat-card__glow"></div>
      </div>

      <!-- Active Users Card -->
      <div class="stat-card stat-card--emerald">
        <div class="stat-card__icon">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
            <path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z"/>
          </svg>
        </div>
        <div class="stat-card__content">
          <p class="stat-card__label">Active Users</p>
          <p class="stat-card__value">{{ stats.active_users_percentage }}<span class="stat-card__unit">%</span></p>
        </div>
        <div class="stat-card__glow"></div>
      </div>
    </div>

    <!-- Charts Row -->
    <div class="charts-grid">
      <!-- Ratings Bar Chart -->
      <div class="chart-card">
        <div class="chart-card__header">
          <div class="chart-card__title-wrap">
            <div class="chart-card__icon-sm chart-card__icon-sm--violet">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M5 9.2h3V19H5zM10.6 5h2.8v14h-2.8zm5.6 8H19v6h-2.8z"/>
              </svg>
            </div>
            <h2 class="chart-card__title">Ratings Distribution</h2>
          </div>
          <span class="chart-card__badge">Bar Chart</span>
        </div>
        <ClientOnly>
          <div class="chart-container">
            <Bar :data="ratingsChartData" :options="barChartOptions" />
          </div>
        </ClientOnly>
      </div>

      <!-- Brands Pie Chart -->
      <div class="chart-card">
        <div class="chart-card__header">
          <div class="chart-card__title-wrap">
            <div class="chart-card__icon-sm chart-card__icon-sm--blue">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M11 2v20c-5.07-.5-9-4.79-9-10s3.93-9.5 9-10zm2.03 0v8.99H22c-.47-4.74-4.24-8.52-8.97-8.99zm0 11.01V22c4.74-.47 8.5-4.25 8.97-8.99h-8.97z"/>
              </svg>
            </div>
            <h2 class="chart-card__title">Reviews per Brand</h2>
          </div>
          <span class="chart-card__badge">Pie Chart</span>
        </div>
        <ClientOnly>
          <div class="chart-container chart-container--pie">
            <Pie :data="brandsChartData" :options="pieChartOptions" />
          </div>
        </ClientOnly>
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
import { Bar, Pie } from 'vue-chartjs'
import { Chart as ChartJS, registerables } from 'chart.js'

ChartJS.register(...registerables)

const barChartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { display: false },
    title: { display: false }
  },
  scales: {
    x: {
      grid: { color: 'rgba(99,102,241,0.07)' },
      ticks: { color: '#6b7280', font: { family: 'Inter, sans-serif', size: 13 } }
    },
    y: {
      grid: { color: 'rgba(99,102,241,0.07)' },
      ticks: { color: '#6b7280', font: { family: 'Inter, sans-serif', size: 13 } }
    }
  }
}

const pieChartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      display: true,
      position: 'bottom',
      labels: { color: '#374151', font: { family: 'Inter, sans-serif', size: 13 }, padding: 18 }
    },
    title: { display: false }
  }
}

const stats = ref({
  users: 0,
  reviews: 0,
  active_users_percentage: 0
})
const ratingsChartData = ref({ labels: [], datasets: [] })
const brandsChartData = ref({ labels: [], datasets: [] })
const config = useRuntimeConfig()

onMounted(async () => {
  const apiBase = useApiBase()
  const res = await $fetch(`${apiBase}/api/admin/dashboard`, {
    credentials: 'include'
  })
  stats.value = res

  // Ratings bar chart
  ratingsChartData.value = {
    labels: res.ratings.map(r => `★ ${r.rating}`),
    datasets: [
      {
        label: 'Number of Reviews',
        data: res.ratings.map(r => r.count),
        backgroundColor: [
          'rgba(99,102,241,0.85)',
          'rgba(139,92,246,0.85)',
          'rgba(59,130,246,0.85)',
          'rgba(16,185,129,0.85)',
          'rgba(245,158,11,0.85)'
        ],
        borderRadius: 8,
        borderSkipped: false
      }
    ]
  }

  // Brands pie chart
  brandsChartData.value = {
    labels: res.brands.map(b => b.make),
    datasets: [
      {
        label: 'Reviews per Brand',
        data: res.brands.map(b => b.reviews_count),
        backgroundColor: [
          'rgba(99,102,241,0.85)',
          'rgba(59,130,246,0.85)',
          'rgba(245,158,11,0.85)',
          'rgba(16,185,129,0.85)',
          'rgba(239,68,68,0.85)',
          'rgba(139,92,246,0.85)',
          'rgba(20,184,166,0.85)'
        ],
        borderWidth: 2,
        borderColor: '#fff'
      }
    ]
  }
})
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
/* ── Root ── */
.dashboard-root {
  font-family: 'Inter', sans-serif;
  padding: 2rem 2.5rem;
  display: flex;
  flex-direction: column;
  gap: 2rem;
  min-height: 100%;
  background: #f8fafc;
}

/* ── Page Header ── */
.page-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.page-title {
  font-size: 1.75rem;
  font-weight: 800;
  color: #0f172a;
  margin: 0 0 0.25rem;
  letter-spacing: -0.02em;
}

.page-subtitle {
  font-size: 0.9rem;
  color: #64748b;
  margin: 0;
}

.header-badge {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  background: #ecfdf5;
  color: #059669;
  font-size: 0.8rem;
  font-weight: 600;
  padding: 0.4rem 0.9rem;
  border-radius: 99px;
  border: 1px solid #a7f3d0;
  letter-spacing: 0.02em;
}

.badge-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #10b981;
  box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% { box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25); }
  50%       { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0.1); }
}

/* ── Stats Grid ── */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1.5rem;
}

/* ── Stat Card ── */
.stat-card {
  position: relative;
  border-radius: 1.25rem;
  padding: 1.6rem 1.75rem;
  display: flex;
  align-items: center;
  gap: 1.25rem;
  overflow: hidden;
  transition: transform 0.22s ease, box-shadow 0.22s ease;
  cursor: default;
}
.stat-card:hover { transform: translateY(-4px); }

.stat-card--blue   { background: linear-gradient(135deg, #1d4ed8, #3b82f6); box-shadow: 0 8px 30px rgba(59,130,246,.35); }
.stat-card--blue:hover   { box-shadow: 0 14px 40px rgba(59,130,246,.45); }
.stat-card--violet { background: linear-gradient(135deg, #5b21b6, #8b5cf6); box-shadow: 0 8px 30px rgba(139,92,246,.35); }
.stat-card--violet:hover { box-shadow: 0 14px 40px rgba(139,92,246,.45); }
.stat-card--emerald{ background: linear-gradient(135deg, #065f46, #10b981); box-shadow: 0 8px 30px rgba(16,185,129,.35); }
.stat-card--emerald:hover{ box-shadow: 0 14px 40px rgba(16,185,129,.45); }

.stat-card__icon {
  flex-shrink: 0;
  width: 52px; height: 52px;
  border-radius: 14px;
  background: rgba(255,255,255,.18);
  display: flex; align-items: center; justify-content: center;
  color: #fff;
}
.stat-card__icon svg { width: 26px; height: 26px; }

.stat-card__content { flex: 1; z-index: 1; }

.stat-card__label {
  font-size: 0.75rem;
  font-weight: 600;
  color: rgba(255,255,255,.75);
  text-transform: uppercase;
  letter-spacing: 0.08em;
  margin: 0 0 0.3rem;
}

.stat-card__value {
  font-size: 2.4rem;
  font-weight: 800;
  color: #fff;
  margin: 0;
  line-height: 1;
  letter-spacing: -0.03em;
}
.stat-card__unit { font-size: 1.4rem; font-weight: 600; margin-left: 2px; opacity: .8; }

.stat-card__glow {
  position: absolute; right: -20px; bottom: -20px;
  width: 110px; height: 110px;
  border-radius: 50%;
  background: rgba(255,255,255,.08);
  pointer-events: none;
}

/* ── Charts Grid ── */
.charts-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
}

/* ── Chart Card ── */
.chart-card {
  background: #fff;
  border-radius: 1.25rem;
  padding: 1.75rem;
  box-shadow: 0 2px 20px rgba(15,23,42,.07);
  border: 1px solid rgba(226,232,240,.8);
  transition: box-shadow 0.22s ease;
}
.chart-card:hover { box-shadow: 0 6px 30px rgba(15,23,42,.11); }

.chart-card__header {
  display: flex; align-items: center; justify-content: space-between;
  margin-bottom: 1.5rem;
}
.chart-card__title-wrap { display: flex; align-items: center; gap: 0.75rem; }

.chart-card__icon-sm {
  width: 36px; height: 36px;
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
}
.chart-card__icon-sm svg { width: 20px; height: 20px; color: #fff; }
.chart-card__icon-sm--violet { background: linear-gradient(135deg, #5b21b6, #8b5cf6); }
.chart-card__icon-sm--blue   { background: linear-gradient(135deg, #1d4ed8, #3b82f6); }

.chart-card__title {
  font-size: 1rem;
  font-weight: 700;
  color: #0f172a;
  margin: 0;
}

.chart-card__badge {
  font-size: 0.72rem;
  font-weight: 600;
  color: #6366f1;
  background: rgba(99,102,241,.1);
  border: 1px solid rgba(99,102,241,.2);
  padding: 0.25rem 0.65rem;
  border-radius: 99px;
  letter-spacing: 0.03em;
}

.chart-container       { height: 260px; }
.chart-container--pie  { height: 280px; }

/* ── Responsive ── */
@media (max-width: 900px) {
  .stats-grid  { grid-template-columns: 1fr; }
  .charts-grid { grid-template-columns: 1fr; }
  .dashboard-root { padding: 1.25rem; }
}
</style>
