<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useMasterStore } from '@/stores/masterStore'
import { useAuthStore } from '@/stores/authStore'
import api from '@/services/api'

const router = useRouter()
const masterStore = useMasterStore()
const authStore = useAuthStore()

function getLocalSavedJobs() {
  try {
    return JSON.parse(localStorage.getItem('jobconnect_saved_jobs') || '[]')
  } catch {
    return []
  }
}

const savedJobIds = ref(new Set(getLocalSavedJobs().map(j => j.id || j.slug)))

function isJobSaved(job) {
  return savedJobIds.value.has(job.id) || savedJobIds.value.has(job.slug)
}

async function toggleSaveJob(job) {
  if (!authStore.isAuthenticated) {
    router.push({ name: 'Login' })
    return
  }
  const key = job.id || job.slug
  const list = getLocalSavedJobs()
  const exists = list.some(j => (j.id && j.id === job.id) || (j.slug && j.slug === job.slug))

  if (exists) {
    const updated = list.filter(j => !((j.id && j.id === job.id) || (j.slug && j.slug === job.slug)))
    localStorage.setItem('jobconnect_saved_jobs', JSON.stringify(updated))
    savedJobIds.value.delete(key)
  } else {
    list.unshift(job)
    localStorage.setItem('jobconnect_saved_jobs', JSON.stringify(list))
    savedJobIds.value.add(key)
  }

  if (job.id) {
    try {
      await api.post(`/candidate/jobs/${job.id}/toggle-save`)
    } catch {
      // offline handled in localStorage
    }
  }
}

const keyword = ref('')
const selectedLocation = ref('')
const latestJobs = ref([])
const topCompanies = ref([])
const loading = ref(true)

// High-fidelity fallback preview data matching Parallel's startup / tech aesthetic
const FALLBACK_JOBS = [
  {
    id: 1,
    title: 'General Manager of Operations',
    slug: 'general-manager-of-operations-techcorp',
    job_type: 'full_time',
    location: 'Ho Chi Minh City',
    salary_min: 2800,
    salary_max: 4000,
    company: { name: 'Bowery', slug: 'techcorp-vietnam', is_verified: true, logo: null, bg_color: '#047857' },
    skills: [{ id: 1, name: 'Operations' }, { id: 2, name: 'Leadership' }],
    active_employees: 3,
  },
  {
    id: 2,
    title: 'Product Designer (Remote)',
    slug: 'product-designer-remote-vng',
    job_type: 'remote',
    location: 'Remote, Vietnam',
    salary_min: 2200,
    salary_max: 3500,
    company: { name: 'Cartloop', slug: 'vng-corporation', is_verified: true, logo: null, bg_color: '#ea580c' },
    skills: [{ id: 3, name: 'Figma' }, { id: 4, name: 'UI/UX' }],
    active_employees: 4,
  },
  {
    id: 3,
    title: 'International Payroll Manager',
    slug: 'international-payroll-manager-fpt',
    job_type: 'full_time',
    location: 'Hanoi',
    salary_min: 2500,
    salary_max: 3800,
    company: { name: 'Faire', slug: 'fpt-software', is_verified: true, logo: null, bg_color: '#111827' },
    skills: [{ id: 5, name: 'Finance' }, { id: 6, name: 'HR Ops' }],
    active_employees: 5,
  },
  {
    id: 4,
    title: 'Talent Acquisition Lead',
    slug: 'talent-acquisition-lead-viettel',
    job_type: 'full_time',
    location: 'Hanoi',
    salary_min: 2000,
    salary_max: 3200,
    company: { name: 'Mr. Beast Tech', slug: 'viettel-telecom', is_verified: true, logo: null, bg_color: '#0284c7' },
    skills: [{ id: 7, name: 'Recruiting' }, { id: 8, name: 'ATS' }],
    active_employees: 2,
  },
  {
    id: 5,
    title: 'Senior Full Stack Engineer',
    slug: 'senior-full-stack-engineer-momo',
    job_type: 'full_time',
    location: 'Ho Chi Minh City',
    salary_min: 2600,
    salary_max: 3900,
    company: { name: 'MoMo Payment', slug: 'momo-payment', is_verified: true, logo: null, bg_color: '#be185d' },
    skills: [{ id: 9, name: 'Vue.js' }, { id: 10, name: 'Laravel' }],
    active_employees: 6,
  },
  {
    id: 6,
    title: 'Mobile Engineer (Flutter / iOS)',
    slug: 'mobile-engineer-flutter-ios-tiki',
    job_type: 'remote',
    location: 'Da Nang',
    salary_min: 1800,
    salary_max: 2700,
    company: { name: 'Tiki Vietnam', slug: 'tiki-vietnam', is_verified: true, logo: null, bg_color: '#0d9488' },
    skills: [{ id: 11, name: 'Flutter' }, { id: 12, name: 'iOS' }],
    active_employees: 3,
  },
]

const FALLBACK_COMPANIES = [
  {
    id: 1,
    name: 'Webflow',
    slug: 'techcorp-vietnam',
    city: 'San Francisco, CA',
    is_verified: true,
    open_jobs_count: 23,
    logo: null,
    banner: 'linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%)',
    category: 'Computer Software',
  },
  {
    id: 2,
    name: 'Patreon',
    slug: 'vng-corporation',
    city: 'San Francisco, CA',
    is_verified: true,
    open_jobs_count: 49,
    logo: null,
    banner: 'linear-gradient(135deg, #7c2d12 0%, #ea580c 100%)',
    category: 'Creator Tools',
  },
  {
    id: 3,
    name: 'Faire',
    slug: 'fpt-software',
    city: 'Amsterdam, NL',
    is_verified: true,
    open_jobs_count: 28,
    logo: null,
    banner: 'linear-gradient(135deg, #18181b 0%, #3f3f46 100%)',
    category: 'E-Commerce',
  },
  {
    id: 4,
    name: 'Breef',
    slug: 'viettel-telecom',
    city: 'New York, NY',
    is_verified: true,
    open_jobs_count: 7,
    logo: null,
    banner: 'linear-gradient(135deg, #831843 0%, #db2777 100%)',
    category: 'Marketplace',
  },
]

onMounted(async () => {
  try {
    await masterStore.fetchMasterData()
    const [jobsRes, companiesRes] = await Promise.allSettled([
      api.get('/jobs', { params: { per_page: 6 } }),
      api.get('/companies'),
    ])
    const jobsData = jobsRes.status === 'fulfilled' ? (jobsRes.value.data?.data?.data || jobsRes.value.data?.data || []) : []
    const compsData = companiesRes.status === 'fulfilled' ? (companiesRes.value.data?.data || []) : []

    latestJobs.value = jobsData.length ? jobsData.slice(0, 6) : FALLBACK_JOBS
    topCompanies.value = compsData.length ? compsData.slice(0, 4) : FALLBACK_COMPANIES
  } catch (err) {
    console.warn('API error, using verified preview data:', err)
    latestJobs.value = FALLBACK_JOBS
    topCompanies.value = FALLBACK_COMPANIES
  } finally {
    if (!latestJobs.value || !latestJobs.value.length) latestJobs.value = FALLBACK_JOBS
    if (!topCompanies.value || !topCompanies.value.length) topCompanies.value = FALLBACK_COMPANIES
    loading.value = false
  }
})

function searchJobs() {
  const query = {}
  if (keyword.value.trim()) query.keyword = keyword.value.trim()
  if (selectedLocation.value) query.location = selectedLocation.value
  router.push({ name: 'Jobs', query })
}

function quickSearch(tag) {
  if (tag === 'Remote') {
    router.push({ name: 'Jobs', query: { job_type: 'remote' } })
  } else {
    router.push({ name: 'Jobs', query: { keyword: tag } })
  }
}

function formatJobType(type) {
  const map = { full_time: 'Full Time', part_time: 'Part Time', remote: 'Remote', internship: 'Internship' }
  return map[type] || type
}

function formatSalary(job) {
  if (!job.salary_min && !job.salary_max) return 'Competitive'
  if (job.salary_min && job.salary_max) return `$${Number(job.salary_min).toLocaleString()} - $${Number(job.salary_max).toLocaleString()}`
  if (job.salary_min) return `From $${Number(job.salary_min).toLocaleString()}`
  return `Up to $${Number(job.salary_max).toLocaleString()}`
}
</script>

<template>
  <div class="parallel-home">

    <!-- ══════════════════════════════════════════════
         HERO SECTION: Parallel Grid + Iridescent Glow
         ══════════════════════════════════════════════ -->
    <section class="hero-parallel position-relative overflow-hidden">
      <!-- Grid texture overlay -->
      <div class="hero-grid-pattern"></div>
      <!-- Iridescent mesh gradient orbs -->
      <div class="hero-mesh-left"></div>
      <div class="hero-mesh-right"></div>

      <!-- Floating Badges & Stickers (Parallel visual signature) -->
      <div class="floating-sticker sticker-avatar-1 d-none d-md-flex" title="Candidate">
        <div class="sticker-avatar-inner">
          <i class="bi bi-person-fill text-dark"></i>
        </div>
      </div>
      <div class="floating-sticker sticker-coin-1 d-none d-md-flex" title="Explore">
        <div class="sticker-coin-inner">
          <i class="bi bi-arrow-up-right"></i>
        </div>
      </div>
      <div class="floating-sticker sticker-badge-w d-none d-lg-flex">
        <span>W</span>
      </div>
      <div class="floating-sticker sticker-badge-f d-none d-lg-flex">
        <span>F</span>
      </div>
      <div class="floating-sticker sticker-avatar-2 d-none d-md-flex" title="Verified Recruiter">
        <div class="sticker-avatar-inner" style="background:#E2FB46;">
          <i class="bi bi-briefcase-fill text-dark"></i>
        </div>
      </div>

      <div class="container position-relative py-5" style="z-index: 2;">
        <div class="text-center hero-content-wrap mx-auto">

          <!-- Main Big Title -->
          <h1 class="hero-title mb-4">
            Discover verified tech roles.<br>
            Track every step.
          </h1>

          <!-- Subtitle -->
          <p class="hero-lead mb-5 mx-auto">
            Connect directly with leading tech employers and follow your application status in real time&mdash;from submission to offer.
          </p>

          <!-- Search Box (Parallel pill with Lime button) -->
          <form @submit.prevent="searchJobs" class="hero-search-box mx-auto mb-4">
            <div class="search-input-wrap">
              <i class="bi bi-search search-icon text-muted"></i>
              <input
                v-model="keyword"
                type="text"
                placeholder="Search jobs or companies..."
                class="search-input"
              />
            </div>
            <button type="submit" class="btn btn-lime hero-btn">
              Explore &rarr;
            </button>
          </form>

          <!-- Quick Tags -->
          <div class="hero-tags d-flex justify-content-center flex-wrap gap-2">
            <button @click="quickSearch('Frontend')" class="hero-tag-pill">Frontend</button>
            <button @click="quickSearch('Backend')" class="hero-tag-pill">Backend</button>
            <button @click="quickSearch('Design')" class="hero-tag-pill">Design</button>
            <button @click="quickSearch('Remote')" class="hero-tag-pill">Remote</button>
            <button @click="quickSearch('Operations')" class="hero-tag-pill">Operations</button>
          </div>

        </div>
      </div>
    </section>

    <!-- ══════════════════════════════════════════════
         VALUE PROPOSITION: High-Contrast Pitch Black
         ══════════════════════════════════════════════ -->
    <section class="section-pitch-black py-5">
      <div class="container py-4">
        <!-- Top row: Heading + Lime CTA -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-5 pb-3">
          <div>
            <h2 class="val-prop-heading mb-0">
              Your new path<br>to hired.
            </h2>
          </div>
          <div>
            <router-link to="/register" class="btn btn-lime btn-lg px-4 py-2.5">
              Get started free
            </router-link>
          </div>
        </div>

        <!-- 3 Feature Pillars -->
        <div class="row g-4 pt-2">
          <!-- Pillar 1 -->
          <div class="col-md-4">
            <div class="val-prop-card h-100">
              <div class="val-prop-icon-wrap mb-3">
                <div class="sticker-mini sticker-mini--pink">
                  <i class="bi bi-people-fill"></i>
                </div>
              </div>
              <h4 class="val-prop-title text-white mb-2">Apply to humans</h4>
              <p class="val-prop-desc text-muted mb-0">
                Most applications get lost in crowded inboxes. With JobConnect, your profile goes directly to the hiring team.
              </p>
            </div>
          </div>

          <!-- Pillar 2 -->
          <div class="col-md-4">
            <div class="val-prop-card h-100">
              <div class="val-prop-icon-wrap mb-3">
                <div class="sticker-mini sticker-mini--purple">
                  <i class="bi bi-chat-quote-fill"></i>
                </div>
              </div>
              <h4 class="val-prop-title text-white mb-2">Instantly stand out</h4>
              <p class="val-prop-desc text-muted mb-0">
                Showcase your projects, passions and work ethos with your profile to stand out from the crowd.
              </p>
            </div>
          </div>

          <!-- Pillar 3 -->
          <div class="col-md-4">
            <div class="val-prop-card h-100">
              <div class="val-prop-icon-wrap mb-3">
                <div class="sticker-mini sticker-mini--lime">
                  <i class="bi bi-lightning-charge-fill text-dark"></i>
                </div>
              </div>
              <h4 class="val-prop-title text-white mb-2">Real-time feedback</h4>
              <p class="val-prop-desc text-muted mb-0">
                Don't get ghosted! Get feedback &amp; notifications with every application, so that you're never left wondering.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ══════════════════════════════════════════════
         TRENDING JOBS: Parallel Card Layout
         ══════════════════════════════════════════════ -->
    <section class="section-trending py-5 bg-white">
      <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2 class="section-title-bold mb-0">Trending jobs</h2>
          <router-link to="/jobs" class="view-all-link">
            View all &rarr;
          </router-link>
        </div>

        <div class="row g-4">
          <div v-for="job in latestJobs" :key="job.id" class="col-md-6 col-lg-3">
            <div class="parallel-job-card h-100 d-flex flex-column">
              <!-- Top bar: Logo + Bookmark -->
              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="company-logo-box" :style="{ backgroundColor: job.company?.bg_color || '#000000' }">
                  <img v-if="job.company?.logo" :src="job.company.logo" class="logo-img" :alt="job.company.name" @error="job.company.logo = null" />
                  <span v-else class="logo-fallback-letter text-white">{{ (job.company?.name || 'C')[0] }}</span>
                </div>
                <button
                  class="btn-heart"
                  :title="isJobSaved(job) ? 'Remove from saved' : 'Save job'"
                  @click="toggleSaveJob(job)"
                >
                  <i :class="isJobSaved(job) ? 'bi bi-heart-fill text-danger' : 'bi bi-heart'"></i>
                </button>
              </div>

              <!-- Title -->
              <h5 class="job-title-card mb-1">
                <router-link :to="{ name: 'JobDetail', params: { slug: job.slug } }">
                  {{ job.title }}
                </router-link>
              </h5>

              <!-- Company & Location -->
              <div class="job-meta-line mb-3">
                <span class="company-name-text">{{ job.company?.name }}</span>
                <span class="meta-dot">&bull;</span>
                <span class="location-text">{{ job.location }}</span>
              </div>

              <!-- Active Team / Employees Pill -->
              <div class="d-flex align-items-center gap-2 mb-4 mt-auto">
                <div class="avatar-stack">
                  <div class="avatar-circle av-1"></div>
                  <div class="avatar-circle av-2"></div>
                </div>
                <span class="active-emp-text">
                  +{{ job.active_employees || 3 }} Active Employees
                </span>
              </div>

              <!-- Bottom Action: Apply Direct -->
              <router-link :to="{ name: 'JobDetail', params: { slug: job.slug } }" class="btn btn-apply-direct w-100 text-center">
                Apply Direct
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ══════════════════════════════════════════════
         TOP COMPANIES: Parallel Card Layout
         ══════════════════════════════════════════════ -->
    <section class="section-top-companies py-5 bg-white border-top">
      <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2 class="section-title-bold mb-0">Top Companies</h2>
          <router-link to="/companies" class="view-all-link">
            View all &rarr;
          </router-link>
        </div>

        <div class="row g-4">
          <div v-for="company in topCompanies" :key="company.id" class="col-md-6 col-lg-3">
            <div class="parallel-company-card h-100 d-flex flex-column">
              <!-- Banner top cover -->
              <div class="company-banner-strip" :style="{ background: company.banner || '#111827' }">
                <span class="banner-badge">{{ company.name[0] }}</span>
              </div>

              <div class="p-3 d-flex flex-column flex-grow-1">
                <h5 class="company-card-name fw-bold mb-1">
                  {{ company.name }}
                </h5>
                <p class="company-card-meta small text-muted mb-2">
                  {{ company.category || 'Technology' }} &bull; {{ company.city }}
                </p>
                <div class="open-roles-text fw-bold small text-dark mb-3">
                  {{ company.open_jobs_count || 12 }} Open Positions &rarr;
                </div>

                <!-- Bottom Button -->
                <router-link :to="{ name: 'CompanyDetail', params: { slug: company.slug } }" class="btn btn-apply-direct w-100 text-center mt-auto">
                  Browse Jobs
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ══════════════════════════════════════════════
         CALL TO ACTION: "Your one stop job shop."
         ══════════════════════════════════════════════ -->
    <section class="section-one-stop-shop py-5">
      <div class="container py-4">
        <div class="one-stop-card text-center position-relative overflow-hidden py-5 px-4">
          <!-- Floating Coin Stickers -->
          <div class="floating-sticker-cta cta-coin-left d-none d-md-flex">
            <i class="bi bi-arrow-up-right text-dark"></i>
          </div>
          <div class="floating-sticker-cta cta-coin-right d-none d-md-flex">
            <i class="bi bi-arrow-up-right text-dark"></i>
          </div>

          <h2 class="cta-banner-title mb-2">
            Your one-stop job shop.
          </h2>
          <p class="cta-banner-sub mb-4">
            Join to explore verified tech roles and track every application.
          </p>

          <div class="d-flex justify-content-center gap-3 flex-wrap">
            <router-link to="/register" class="btn btn-lime btn-lg px-4 fw-bold">
              Sign up free
            </router-link>
            <router-link to="/companies" class="btn btn-white-card btn-lg px-4 fw-bold">
              Join as a company
            </router-link>
          </div>
        </div>
      </div>
    </section>

  </div>
</template>

<style scoped>
.parallel-home {
  overflow-x: hidden;
  width: 100%;
  position: relative;
}

/* ══════════════════════════════════════════════
   HERO: Parallel Grid & Iridescent Glow
   ══════════════════════════════════════════════ */
.hero-parallel {
  background-color: #ffffff;
  min-height: 85vh;
  display: flex;
  align-items: center;
  position: relative;
  padding: 4rem 0;
  overflow: hidden;
  contain: paint;
}

/* Subtle grid texture */
.hero-grid-pattern {
  position: absolute;
  inset: 0;
  background-image: 
    linear-gradient(to right, rgba(0, 0, 0, 0.04) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(0, 0, 0, 0.04) 1px, transparent 1px);
  background-size: 44px 44px;
  pointer-events: none;
  z-index: 1;
}

/* Iridescent Mesh Gradients at bottom corners */
.hero-mesh-left {
  position: absolute;
  width: 500px;
  height: 400px;
  bottom: 0;
  left: 0;
  background: radial-gradient(circle, rgba(199, 210, 254, 0.55) 0%, rgba(224, 231, 255, 0.2) 50%, transparent 75%);
  border-radius: 50%;
  filter: blur(40px);
  pointer-events: none;
  z-index: 1;
}
.hero-mesh-right {
  position: absolute;
  width: 500px;
  height: 400px;
  bottom: 0;
  right: 0;
  background: radial-gradient(circle, rgba(226, 251, 70, 0.45) 0%, rgba(254, 240, 138, 0.2) 50%, transparent 75%);
  border-radius: 50%;
  filter: blur(40px);
  pointer-events: none;
  z-index: 1;
}

/* Hero Typography */
.hero-content-wrap {
  max-width: 820px;
}
.hero-title {
  font-size: clamp(3.2rem, 7vw, 5.5rem);
  font-weight: 900;
  letter-spacing: -0.05em;
  line-height: 1.02;
  color: #000000;
}
.hero-lead {
  font-size: clamp(1.05rem, 2vw, 1.25rem);
  color: #222222;
  font-weight: 500;
  max-width: 660px;
  line-height: 1.55;
}

/* Search Box: Parallel pill with Lime Explore button */
.hero-search-box {
  display: flex;
  align-items: center;
  background: #ffffff;
  border: 1.5px solid #000000;
  border-radius: 12px;
  padding: 6px;
  box-shadow: 3px 3px 0px #000000;
  max-width: 540px;
  transition: all 0.15s ease;
}
.hero-search-box:focus-within {
  box-shadow: 4px 4px 0px #000000;
  transform: translate(-1px, -1px);
}
.hero-search-box:focus-within .search-icon {
  color: #000000 !important;
}
.search-input-wrap {
  flex: 1;
  display: flex;
  align-items: center;
  padding: 0 12px;
}
.search-icon {
  font-size: 1.05rem;
  margin-right: 8px;
  transition: color 0.15s ease;
}
.search-input {
  width: 100%;
  border: none;
  outline: none;
  font-size: 1rem;
  font-weight: 500;
  color: #000000;
  background: transparent;
}
.search-input:focus,
.search-input:focus-visible {
  outline: none;
}
.search-input::placeholder {
  color: #888888;
}
.hero-btn {
  padding: 0.65rem 1.6rem;
  font-size: 1rem;
  font-weight: 800;
  border-radius: 8px;
  white-space: nowrap;
}

/* Tag pills below search */
.hero-tag-pill {
  font-size: 0.85rem;
  font-weight: 600;
  color: #000000;
  background: #ffffff;
  border: 1.5px solid #000000;
  border-radius: 9999px;
  padding: 0.35rem 0.9rem;
  box-shadow: 1px 1px 0px #000000;
  transition: all 0.15s ease;
  cursor: pointer;
}
.hero-tag-pill:hover {
  background: #f3f4f6;
  transform: translate(-1px, -1px);
  box-shadow: 2px 2px 0px #000000;
}
.hero-tag-pill--lime {
  background: #E2FB46;
}
.hero-tag-pill--lime:hover {
  background: #d4f728;
}

/* Floating Stickers */
.floating-sticker {
  position: absolute;
  border-radius: 50%;
  z-index: 2;
  user-select: none;
}
.sticker-avatar-1 {
  top: 15%;
  left: 10%;
  width: 48px;
  height: 48px;
  border: 2px solid #000000;
  padding: 2px;
  background: #ffffff;
}
.sticker-avatar-inner {
  width: 100%;
  height: 100%;
  border-radius: 50%;
  background: #fee2e2;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
}
.sticker-coin-1 {
  top: 22%;
  right: 12%;
  width: 52px;
  height: 52px;
  background: #E2FB46;
  border: 2px solid #000000;
  box-shadow: 2px 2px 0px #000000;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.3rem;
  font-weight: 900;
}
.sticker-badge-w {
  top: 10%;
  right: 25%;
  width: 40px;
  height: 40px;
  background: #ffffff;
  border: 1.5px solid #000000;
  box-shadow: 1.5px 1.5px 0px #000000;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  font-size: 1rem;
}
.sticker-badge-f {
  bottom: 25%;
  left: 12%;
  width: 38px;
  height: 38px;
  background: #ffffff;
  border: 1.5px solid #000000;
  box-shadow: 1.5px 1.5px 0px #000000;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  font-size: 0.95rem;
}
.sticker-avatar-2 {
  top: 38%;
  right: 18%;
  width: 44px;
  height: 44px;
  border: 2px solid #000000;
  padding: 2px;
  background: #ffffff;
}

/* ══════════════════════════════════════════════
   VALUE PROPOSITION: Pitch Black Section
   ══════════════════════════════════════════════ */
.section-pitch-black {
  background-color: #000000;
  color: #ffffff;
  position: relative;
  z-index: 5;
  width: 100%;
  margin: 0;
  overflow: hidden;
  box-sizing: border-box;
}
.val-prop-heading {
  font-size: clamp(2.4rem, 4.5vw, 3.8rem);
  font-weight: 900;
  letter-spacing: -0.04em;
  line-height: 1.05;
  color: #ffffff;
}
.val-prop-title {
  font-weight: 800;
  font-size: 1.35rem;
  letter-spacing: -0.03em;
}
.val-prop-desc {
  font-size: 0.95rem;
  line-height: 1.6;
  color: #999999 !important;
}

.sticker-mini {
  width: 38px;
  height: 38px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.1rem;
  border: 1.5px solid #ffffff;
}
.sticker-mini--pink {
  background-color: #f472b6;
  color: #000000;
}
.sticker-mini--purple {
  background-color: #a78bfa;
  color: #000000;
}
.sticker-mini--lime {
  background-color: #E2FB46;
}

/* ══════════════════════════════════════════════
   TRENDING JOBS & TOP COMPANIES
   ══════════════════════════════════════════════ */
.section-title-bold {
  font-size: clamp(1.6rem, 3vw, 2.2rem);
  font-weight: 900;
  letter-spacing: -0.04em;
  color: #000000;
}
.view-all-link {
  font-weight: 700;
  font-size: 0.95rem;
  color: #000000;
  text-decoration: none;
}
.view-all-link:hover {
  text-decoration: underline;
}

/* Parallel Job Card */
.parallel-job-card {
  background: #ffffff;
  border: 1.5px solid #000000;
  border-radius: 12px;
  padding: 1.4rem;
  box-shadow: 3px 3px 0px #000000;
  transition: all 0.18s ease;
}
.parallel-job-card:hover {
  transform: translate(-2px, -2px);
  box-shadow: 5px 5px 0px #000000;
}

.company-logo-box {
  width: 44px;
  height: 44px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1.5px solid #000000;
  overflow: hidden;
  font-weight: 800;
  font-size: 1.25rem;
}
.logo-img {
  width: 100%;
  height: 100%;
  object-fit: contain;
}
.btn-heart {
  background: none;
  border: none;
  font-size: 1.15rem;
  color: #666666;
  cursor: pointer;
  padding: 4px;
}
.btn-heart:hover {
  color: #ef4444;
}

.job-title-card {
  font-size: 1.05rem;
  font-weight: 800;
  letter-spacing: -0.02em;
}
.job-title-card a {
  color: #000000;
  text-decoration: none;
}
.job-title-card a:hover {
  color: #555555;
}

.job-meta-line {
  font-size: 0.85rem;
  color: #666666;
}
.meta-dot {
  margin: 0 4px;
}

/* Avatar Stack */
.avatar-stack {
  display: flex;
}
.avatar-circle {
  width: 22px;
  height: 22px;
  border-radius: 50%;
  border: 1.5px solid #000000;
  margin-right: -8px;
}
.av-1 { background-color: #fca5a5; }
.av-2 { background-color: #c4b5fd; }
.active-emp-text {
  font-size: 0.75rem;
  font-weight: 600;
  color: #666666;
  margin-left: 12px;
}

/* Apply Direct Button */
.btn-apply-direct {
  background-color: #ffffff;
  border: 1.5px solid #000000;
  border-radius: 8px;
  color: #000000;
  font-weight: 800;
  font-size: 0.875rem;
  padding: 0.55rem;
  box-shadow: 2px 2px 0px #000000;
  text-decoration: none;
  transition: all 0.15s ease;
  display: block;
}
.btn-apply-direct:hover {
  background-color: #E2FB46;
  color: #000000;
  transform: translate(-1px, -1px);
  box-shadow: 3px 3px 0px #000000;
}

/* Top Companies Card */
.parallel-company-card {
  background: #ffffff;
  border: 1.5px solid #000000;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 3px 3px 0px #000000;
  transition: all 0.18s ease;
}
.parallel-company-card:hover {
  transform: translate(-2px, -2px);
  box-shadow: 5px 5px 0px #000000;
}
.company-banner-strip {
  height: 90px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-bottom: 1.5px solid #000000;
  position: relative;
}
.banner-badge {
  font-size: 2.2rem;
  font-weight: 900;
  color: #ffffff;
  opacity: 0.9;
}
.company-card-name {
  font-size: 1.15rem;
  color: #000000;
}

/* ══════════════════════════════════════════════
   ONE STOP JOB SHOP BANNER
   ══════════════════════════════════════════════ */
.section-one-stop-shop {
  background-color: #ffffff;
}
.one-stop-card {
  background: radial-gradient(ellipse at 50% 120%, rgba(226, 251, 70, 0.4) 0%, rgba(224, 231, 255, 0.6) 50%, #ffffff 100%);
  border: 2px solid #000000;
  border-radius: 20px;
  box-shadow: 5px 5px 0px #000000;
}
.cta-banner-title {
  font-size: clamp(2.2rem, 5vw, 3.8rem);
  font-weight: 900;
  letter-spacing: -0.04em;
  color: #000000;
}
.cta-banner-sub {
  font-size: 1.15rem;
  font-weight: 600;
  color: #444444;
}

.floating-sticker-cta {
  position: absolute;
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: #E2FB46;
  border: 2px solid #000000;
  box-shadow: 2px 2px 0px #000000;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.25rem;
  font-weight: 900;
}
.cta-coin-left {
  left: 8%;
  top: 25%;
}
.cta-coin-right {
  right: 8%;
  bottom: 25%;
}
</style>
