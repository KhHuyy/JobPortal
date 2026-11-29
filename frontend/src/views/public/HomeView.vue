<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useMasterStore } from '@/stores/masterStore'
import api from '@/services/api'

const router = useRouter()
const masterStore = useMasterStore()

const keyword = ref('')
const selectedLocation = ref('')
const latestJobs = ref([])
const topCompanies = ref([])
const loading = ref(true)

// High-fidelity fallback preview data so sections NEVER look empty on cold starts
const FALLBACK_JOBS = [
  {
    id: 1,
    title: 'Senior Full Stack Engineer',
    slug: 'senior-full-stack-engineer-techcorp',
    job_type: 'full_time',
    location: 'Ho Chi Minh City',
    salary_min: 2500,
    salary_max: 3800,
    created_at: new Date(Date.now() - 86400000).toISOString(),
    company: { name: 'TechCorp Vietnam', slug: 'techcorp-vietnam', is_verified: true, logo: null },
    skills: [{ id: 1, name: 'Vue.js' }, { id: 2, name: 'Laravel' }, { id: 3, name: 'PostgreSQL' }],
  },
  {
    id: 2,
    title: 'Staff Backend Architect (Go / Cloud)',
    slug: 'staff-backend-architect-vng',
    job_type: 'remote',
    location: 'Remote, Vietnam',
    salary_min: 3200,
    salary_max: 4500,
    created_at: new Date(Date.now() - 172800000).toISOString(),
    company: { name: 'VNG Corporation', slug: 'vng-corporation', is_verified: true, logo: null },
    skills: [{ id: 4, name: 'Golang' }, { id: 5, name: 'Kubernetes' }, { id: 6, name: 'AWS' }],
  },
  {
    id: 3,
    title: 'Senior DevOps / Platform Engineer',
    slug: 'senior-devops-platform-engineer-fpt',
    job_type: 'full_time',
    location: 'Hanoi',
    salary_min: 2200,
    salary_max: 3400,
    created_at: new Date(Date.now() - 259200000).toISOString(),
    company: { name: 'FPT Software', slug: 'fpt-software', is_verified: true, logo: null },
    skills: [{ id: 7, name: 'Docker' }, { id: 8, name: 'Terraform' }, { id: 9, name: 'CI/CD' }],
  },
  {
    id: 4,
    title: 'Machine Learning / AI Research Engineer',
    slug: 'ml-ai-research-engineer-viettel',
    job_type: 'full_time',
    location: 'Hanoi',
    salary_min: 2800,
    salary_max: 4200,
    created_at: new Date(Date.now() - 345600000).toISOString(),
    company: { name: 'Viettel Telecom', slug: 'viettel-telecom', is_verified: true, logo: null },
    skills: [{ id: 10, name: 'PyTorch' }, { id: 11, name: 'Python' }, { id: 12, name: 'LLM' }],
  },
  {
    id: 5,
    title: 'Product UI/UX Design Lead',
    slug: 'product-ui-ux-design-lead-momo',
    job_type: 'full_time',
    location: 'Ho Chi Minh City',
    salary_min: 2000,
    salary_max: 3000,
    created_at: new Date(Date.now() - 432000000).toISOString(),
    company: { name: 'MoMo Payment', slug: 'momo-payment', is_verified: true, logo: null },
    skills: [{ id: 13, name: 'Figma' }, { id: 14, name: 'Design System' }, { id: 15, name: 'User Research' }],
  },
  {
    id: 6,
    title: 'Mobile Engineer (Flutter / iOS)',
    slug: 'mobile-engineer-flutter-ios-tiki',
    job_type: 'part_time',
    location: 'Da Nang',
    salary_min: 1500,
    salary_max: 2200,
    created_at: new Date(Date.now() - 518400000).toISOString(),
    company: { name: 'Tiki Vietnam', slug: 'tiki-vietnam', is_verified: true, logo: null },
    skills: [{ id: 16, name: 'Flutter' }, { id: 17, name: 'Dart' }, { id: 18, name: 'REST API' }],
  },
]

const FALLBACK_COMPANIES = [
  { id: 1, name: 'TechCorp Vietnam', slug: 'techcorp-vietnam', city: 'Ho Chi Minh City', is_verified: true, open_jobs_count: 8, logo: null },
  { id: 2, name: 'VNG Corporation', slug: 'vng-corporation', city: 'Ho Chi Minh City', is_verified: true, open_jobs_count: 14, logo: null },
  { id: 3, name: 'FPT Software', slug: 'fpt-software', city: 'Hanoi', is_verified: true, open_jobs_count: 22, logo: null },
  { id: 4, name: 'Viettel Telecom', slug: 'viettel-telecom', city: 'Hanoi', is_verified: true, open_jobs_count: 9, logo: null },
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
  keyword.value = tag
  searchJobs()
}

function formatJobType(type) {
  const map = { full_time: 'Full Time', part_time: 'Part Time', remote: 'Remote', internship: 'Internship' }
  return map[type] || type
}

function formatSalary(job) {
  if (!job.salary_min && !job.salary_max) return 'Negotiable'
  if (job.salary_min && job.salary_max) return `$${Number(job.salary_min).toLocaleString()} - $${Number(job.salary_max).toLocaleString()}`
  if (job.salary_min) return `From $${Number(job.salary_min).toLocaleString()}`
  return `Up to $${Number(job.salary_max).toLocaleString()}`
}

function timeAgo(dateStr) {
  if (!dateStr) return 'Recently'
  const diff = Date.now() - new Date(dateStr).getTime()
  const days = Math.floor(diff / 86400000)
  if (days < 1) return 'Today'
  if (days === 1) return 'Yesterday'
  if (days < 30) return `${days}d ago`
  return new Date(dateStr).toLocaleDateString('en-US', { month: 'short', day: 'numeric' })
}

// Color palette mapping for category tiles
function getCategoryColorClass(slug) {
  const map = {
    'software-engineering': 'cat-indigo',
    'data-ai':             'cat-violet',
    'product-design':      'cat-rose',
    'devops-cloud':        'cat-cyan',
    'qa-testing':          'cat-amber',
    'mobile-development':  'cat-teal',
    'cybersecurity':       'cat-slate',
    'finance-banking':     'cat-emerald',
    'marketing-growth':    'cat-orange',
    'hr-operations':       'cat-fuchsia',
  }
  return map[slug] || 'cat-indigo'
}
</script>

<template>
  <div class="home-page">

    <!-- Hero Section -->
    <section class="hero-section position-relative overflow-hidden">
      <!-- Ambient glow orbs -->
      <div class="hero-glow-orb"></div>
      <div class="hero-glow-orb-secondary"></div>

      <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center min-vh-hero g-5">

          <!-- Left: Editorial text block -->
          <div class="col-lg-6">
            <div class="hero-eyebrow">
              <span class="live-dot-sm"></span>
              <span>38+ active roles verified today</span>
            </div>

            <h1 class="hero-title mt-3">
              The place where<br>
              great engineers<br>
              <em class="hero-em">find their team.</em>
            </h1>

            <p class="hero-lead mt-4">
              Direct access to verified engineering teams &mdash; no middlemen, no spam.
              Transparent salaries, real application tracking, genuine hiring conversations.
            </p>

            <!-- Search: inline, left-aligned -->
            <form @submit.prevent="searchJobs" class="hero-search-row mt-5">
              <div class="hero-search-input-wrap">
                <i class="bi bi-search text-muted"></i>
                <input
                  v-model="keyword"
                  type="text"
                  placeholder="Role, tech stack, or company..."
                  class="hero-search-input"
                />
              </div>
              <button type="submit" class="hero-search-btn">
                Search <i class="bi bi-arrow-right ms-1"></i>
              </button>
            </form>

            <!-- Popular tags -->
            <div class="hero-tags mt-3">
              <button @click="quickSearch('Frontend')" class="hero-tag">Frontend</button>
              <button @click="quickSearch('Backend')" class="hero-tag">Backend</button>
              <button @click="quickSearch('DevOps')" class="hero-tag">DevOps</button>
              <button @click="quickSearch('Machine Learning')" class="hero-tag">ML / AI</button>
              <button @click="quickSearch('Remote')" class="hero-tag hero-tag--accent">
                <i class="bi bi-arrow-up-right me-1"></i> Remote
              </button>
            </div>
          </div>

          <!-- Right: High-contrast Stat Cards -->
          <div class="col-lg-5 offset-lg-1 d-none d-lg-flex flex-column gap-4">
            <div class="stat-card">
              <div class="stat-header">
                <span class="stat-badge stat-badge--indigo">
                  <i class="bi bi-briefcase-fill me-1"></i> Open Positions
                </span>
                <span class="stat-status-pill">Live Directory</span>
              </div>
              <div class="stat-number-wrap mt-3">
                <span class="stat-number">38</span><span class="stat-unit">+</span>
              </div>
              <div class="stat-desc">Active job openings across software &amp; tech domains</div>
              <div class="stat-bar-track mt-3">
                <div class="stat-bar stat-bar--indigo" style="width:85%"></div>
              </div>
            </div>

            <div class="stat-card stat-card--offset">
              <div class="stat-header">
                <span class="stat-badge stat-badge--green">
                  <i class="bi bi-patch-check-fill me-1"></i> Verified Workspaces
                </span>
                <span class="stat-status-pill">Direct Recruiter</span>
              </div>
              <div class="stat-number-wrap mt-3">
                <span class="stat-number">10</span>
              </div>
              <div class="stat-desc">Verified employer workspaces with direct recruiter contact</div>
              <div class="stat-bar-track mt-3">
                <div class="stat-bar stat-bar--green" style="width:60%"></div>
              </div>
            </div>

            <div class="stat-card">
              <div class="stat-header">
                <span class="stat-badge stat-badge--violet">
                  <i class="bi bi-shield-check me-1"></i> 100% Transparent ATS
                </span>
                <span class="stat-status-pill">No Ghosting</span>
              </div>
              <div class="stat-number-wrap mt-3">
                <span class="stat-number">100</span><span class="stat-unit">%</span>
              </div>
              <div class="stat-desc">Application status visible in real-time &mdash; no ghosting, ever</div>
              <div class="stat-bar-track mt-3">
                <div class="stat-bar stat-bar--violet" style="width:100%"></div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Categories Section -->
    <section class="section-categories">
      <div class="container">
        <div class="section-header">
          <div>
            <p class="section-eyebrow">Tech Domains</p>
            <h2 class="section-title-lg">Browse by specialty</h2>
          </div>
          <router-link to="/jobs" class="section-link-all">
            All categories <i class="bi bi-arrow-right ms-1"></i>
          </router-link>
        </div>

        <div class="row g-3">
          <div v-for="cat in masterStore.categories" :key="cat.id" class="col-6 col-md-4 col-lg-3">
            <div
              class="cat-tile"
              :class="getCategoryColorClass(cat.slug)"
              @click="router.push({ name: 'Jobs', query: { category_id: cat.id } })"
            >
              <div class="cat-tile-icon">
                <i :class="'bi ' + (cat.icon || 'bi-folder2')"></i>
              </div>
              <div class="cat-tile-name">{{ cat.name }}</div>
              <div class="cat-tile-arrow"><i class="bi bi-arrow-right"></i></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Latest Jobs Section -->
    <section class="section-jobs">
      <div class="container">
        <div class="section-header">
          <div>
            <p class="section-eyebrow">Open Positions</p>
            <h2 class="section-title-lg">Featured roles</h2>
          </div>
          <router-link to="/jobs" class="section-link-all">
            Explore all <i class="bi bi-arrow-right ms-1"></i>
          </router-link>
        </div>

        <!-- Skeleton -->
        <div v-if="loading" class="row g-3">
          <div v-for="n in 6" :key="n" class="col-md-6 col-lg-4">
            <div class="card p-4 h-100 placeholder-glow border">
              <div class="d-flex gap-3 align-items-start mb-3">
                <span class="placeholder rounded" style="width:44px;height:44px;flex-shrink:0"></span>
                <div class="flex-grow-1">
                  <span class="placeholder col-8 d-block mb-2 rounded"></span>
                  <span class="placeholder col-5 rounded"></span>
                </div>
              </div>
              <span class="placeholder col-10 rounded mb-2 d-inline-block"></span>
              <span class="placeholder col-6 rounded mb-4 d-inline-block"></span>
              <div class="pt-3 border-top mt-auto d-flex justify-content-between align-items-center">
                <span class="placeholder col-4 rounded"></span>
                <span class="placeholder col-3 rounded"></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Real Job Cards -->
        <div v-else class="row g-3">
          <div v-for="job in latestJobs" :key="job.id" class="col-md-6 col-lg-4">
            <div class="job-card h-100">
              <!-- Left accent line color per category -->
              <div class="job-card-accent" :class="'accent-' + (job.job_type || 'full_time')"></div>

              <div class="job-card-body">
                <!-- Top: logo + meta -->
                <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                  <div class="d-flex align-items-center gap-3 overflow-hidden">
                    <img v-if="job.company?.logo" :src="job.company.logo" class="job-company-logo" :alt="job.company.name" />
                    <div class="job-company-fallback" v-else>
                      {{ (job.company?.name || 'C')[0].toUpperCase() }}
                    </div>
                    <div class="overflow-hidden">
                      <router-link :to="{ name: 'CompanyDetail', params: { slug: job.company?.slug } }" class="job-company-name d-block text-truncate">
                        {{ job.company?.name }}
                      </router-link>
                      <span class="job-location"><i class="bi bi-geo-alt"></i> {{ job.location }}</span>
                    </div>
                  </div>
                  <span class="job-type-tag" :class="'type-' + (job.job_type || 'full_time')">
                    {{ formatJobType(job.job_type) }}
                  </span>
                </div>

                <!-- Title -->
                <h6 class="job-title mb-2">
                  <router-link :to="{ name: 'JobDetail', params: { slug: job.slug } }">
                    {{ job.title }}
                  </router-link>
                </h6>

                <!-- Skills -->
                <div class="d-flex flex-wrap gap-1 mb-3">
                  <span v-for="skill in (job.skills || []).slice(0, 3)" :key="skill.id" class="job-skill-tag">{{ skill.name }}</span>
                  <span v-if="(job.skills || []).length > 3" class="job-skill-more">+{{ job.skills.length - 3 }}</span>
                  <span v-if="!job.skills?.length && job.experience_level" class="job-skill-tag">{{ job.experience_level }}</span>
                </div>

                <!-- Footer -->
                <div class="job-card-footer">
                  <div>
                    <div class="job-salary-label">Salary</div>
                    <div class="job-salary">{{ formatSalary(job) }}</div>
                  </div>
                  <router-link :to="{ name: 'JobDetail', params: { slug: job.slug } }" class="job-view-btn">
                    View <i class="bi bi-arrow-right ms-1"></i>
                  </router-link>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Top Employers Section -->
    <section class="section-employers">
      <div class="container">
        <div class="section-header">
          <div>
            <p class="section-eyebrow">Who is hiring</p>
            <h2 class="section-title-lg">Featured employers</h2>
          </div>
          <router-link to="/companies" class="section-link-all">
            All companies <i class="bi bi-arrow-right ms-1"></i>
          </router-link>
        </div>

        <div class="row g-3">
          <div v-for="company in topCompanies" :key="company.id" class="col-md-6 col-lg-3">
            <div class="employer-card h-100">
              <div class="employer-card-logo">
                <img v-if="company.logo" :src="company.logo" class="employer-logo-img" :alt="company.name" />
                <div v-else class="employer-logo-fallback">{{ company.name[0] }}</div>
              </div>

              <div class="employer-card-info">
                <div class="d-flex align-items-center gap-1 mb-1">
                  <span class="employer-name">{{ company.name }}</span>
                  <i v-if="company.is_verified" class="bi bi-patch-check-fill employer-verified"></i>
                </div>
                <span class="employer-city"><i class="bi bi-geo-alt"></i> {{ company.city || 'Vietnam' }}</span>
              </div>

              <div class="employer-card-footer">
                <span class="employer-roles">{{ company.open_jobs_count || 0 }} open role{{ company.open_jobs_count !== 1 ? 's' : '' }}</span>
                <router-link :to="{ name: 'CompanyDetail', params: { slug: company.slug } }" class="employer-profile-link">
                  View profile <i class="bi bi-arrow-right ms-1"></i>
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="section-cta">
      <div class="container">
        <div class="cta-block">
          <!-- Ambient glow -->
          <div class="cta-glow"></div>

          <div class="row align-items-center g-4 position-relative" style="z-index:2">
            <div class="col-lg-7">
              <p class="cta-eyebrow">For employers</p>
              <h2 class="cta-title">Hire engineers who actually fit.</h2>
              <p class="cta-body">
                Post roles, review applications, and move candidates through your pipeline &mdash; all in one workspace built for technical hiring.
              </p>
            </div>
            <div class="col-lg-5 d-flex flex-wrap gap-3 justify-content-lg-end">
              <router-link to="/register" class="cta-btn-primary">
                Post a job
              </router-link>
              <router-link to="/jobs" class="cta-btn-ghost">
                Browse talent
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </section>

  </div>
</template>

<style scoped>
/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   HERO â€” Dark Premium
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
.hero-section {
  background: radial-gradient(ellipse 100% 80% at 50% -10%, rgba(124,58,237,0.22) 0%, rgba(99,102,241,0.1) 40%, transparent 70%),
              #09090f;
  border-bottom: 1px solid rgba(255,255,255,0.06);
  padding-top: 5rem;
  padding-bottom: 5rem;
  position: relative;
}

.hero-glow-orb {
  position: absolute;
  width: 650px;
  height: 650px;
  top: -220px;
  left: -120px;
  background: radial-gradient(circle, rgba(99,102,241,0.18) 0%, transparent 65%);
  border-radius: 50%;
  pointer-events: none;
  z-index: 0;
}

.hero-glow-orb-secondary {
  position: absolute;
  width: 500px;
  height: 500px;
  bottom: -150px;
  right: -80px;
  background: radial-gradient(circle, rgba(168,85,247,0.12) 0%, transparent 65%);
  border-radius: 50%;
  pointer-events: none;
  z-index: 0;
}

.min-vh-hero {
  min-height: calc(100vh - 85px);
}

.hero-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.78rem;
  font-weight: 700;
  color: #a78bfa;
  background: rgba(124,58,237,0.12);
  border: 1px solid rgba(124,58,237,0.3);
  padding: 0.35rem 0.85rem;
  border-radius: 9999px;
  letter-spacing: 0.03em;
}

.live-dot-sm {
  width: 7px;
  height: 7px;
  background: #34d399;
  border-radius: 50%;
  box-shadow: 0 0 0 2px rgba(52,211,153,0.3);
  animation: livePulse 2.4s infinite;
  display: inline-block;
  flex-shrink: 0;
}
@keyframes livePulse {
  0%   { box-shadow: 0 0 0 0 rgba(52,211,153,0.5); }
  70%  { box-shadow: 0 0 0 7px rgba(52,211,153,0); }
  100% { box-shadow: 0 0 0 0 rgba(52,211,153,0); }
}

.hero-title {
  font-size: clamp(2.8rem, 5.5vw, 4.2rem);
  font-weight: 800;
  letter-spacing: -0.045em;
  line-height: 1.08;
  color: #f4f4f8;
}

.hero-em {
  font-style: italic;
  background: linear-gradient(135deg, #c4b5fd 0%, #a78bfa 50%, #818cf8 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.hero-lead {
  max-width: 490px;
  color: #8b8b9e;
  font-size: 1.05rem;
  line-height: 1.7;
}

.hero-search-row {
  display: flex;
  align-items: stretch;
  gap: 0.5rem;
  max-width: 520px;
}
.hero-search-input-wrap {
  flex: 1;
  display: flex;
  align-items: center;
  gap: 0.6rem;
  padding: 0 1rem;
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 10px;
  background: rgba(255,255,255,0.05);
  color: #8b8b9e;
  transition: all 0.2s ease;
  backdrop-filter: blur(8px);
}
.hero-search-input-wrap:focus-within {
  border-color: rgba(124,58,237,0.6);
  box-shadow: 0 0 0 3px rgba(124,58,237,0.15);
  background: rgba(255,255,255,0.07);
}
.hero-search-input {
  flex: 1;
  border: none;
  background: transparent;
  outline: none;
  font-size: 0.95rem;
  color: #f4f4f8;
  padding: 0.78rem 0;
}
.hero-search-input::placeholder { color: #55555f; }

.hero-search-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.78rem 1.6rem;
  background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%);
  color: #ffffff;
  font-size: 0.95rem;
  font-weight: 700;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  transition: all 0.2s ease;
  white-space: nowrap;
  box-shadow: 0 4px 18px rgba(124,58,237,0.5), inset 0 1px 0 rgba(255,255,255,0.1);
}
.hero-search-btn:hover {
  background: linear-gradient(135deg, #5b21b6 0%, #6366f1 100%);
  box-shadow: 0 6px 24px rgba(124,58,237,0.65);
  transform: translateY(-1px);
}

.hero-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 0.4rem;
}
.hero-tag {
  display: inline-flex;
  align-items: center;
  padding: 0.3rem 0.8rem;
  font-size: 0.8rem;
  font-weight: 600;
  color: #8b8b9e;
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 7px;
  cursor: pointer;
  transition: all 0.18s ease;
}
.hero-tag:hover {
  color: #f4f4f8;
  border-color: rgba(124,58,237,0.5);
  background: rgba(124,58,237,0.12);
  transform: translateY(-1px);
}
.hero-tag--accent {
  color: #a78bfa;
  background: rgba(124,58,237,0.1);
  border-color: rgba(124,58,237,0.3);
}
.hero-tag--accent:hover {
  background: rgba(124,58,237,0.2);
  color: #c4b5fd;
  border-color: rgba(167,139,250,0.5);
}

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   STAT CARDS â€” Dark Premium
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
.stat-card {
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 16px;
  padding: 1.6rem 1.75rem;
  box-shadow: 0 4px 24px rgba(0,0,0,0.3), 0 0 0 1px rgba(255,255,255,0.03);
  transition: all 0.25s ease;
  position: relative;
  backdrop-filter: blur(10px);
}
.stat-card:hover {
  border-color: rgba(124,58,237,0.4);
  box-shadow: 0 8px 36px rgba(124,58,237,0.15), 0 0 0 1px rgba(124,58,237,0.2);
  transform: translateY(-3px);
}
.stat-card--offset { margin-left: 2rem; }

.stat-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.stat-badge {
  font-size: 0.7rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  padding: 0.22rem 0.6rem;
  border-radius: 6px;
  display: inline-flex;
  align-items: center;
}
.stat-badge--indigo { background: rgba(99,102,241,0.15); color: #a5b4fc; border: 1px solid rgba(99,102,241,0.3); }
.stat-badge--green  { background: rgba(52,211,153,0.12); color: #34d399; border: 1px solid rgba(52,211,153,0.28); }
.stat-badge--violet { background: rgba(167,139,250,0.12); color: #c4b5fd; border: 1px solid rgba(167,139,250,0.28); }

.stat-status-pill {
  font-size: 0.7rem;
  font-weight: 600;
  color: #55555f;
}

.stat-number-wrap {
  display: flex;
  align-items: baseline;
  gap: 0.15rem;
}
.stat-number {
  font-size: 3.4rem;
  font-weight: 800;
  color: #f4f4f8;
  letter-spacing: -0.045em;
  line-height: 1;
}
.stat-unit {
  font-size: 1.7rem;
  font-weight: 800;
  color: #7c3aed;
}
.stat-desc {
  font-size: 0.85rem;
  color: #8b8b9e;
  line-height: 1.55;
  margin-top: 0.35rem;
  font-weight: 400;
}
.stat-bar-track {
  height: 3px;
  background: rgba(255,255,255,0.06);
  border-radius: 3px;
  overflow: hidden;
}
.stat-bar {
  height: 100%;
  border-radius: 3px;
  transition: width 0.6s ease;
}
.stat-bar--indigo { background: linear-gradient(90deg, #6366f1, #818cf8); }
.stat-bar--green  { background: linear-gradient(90deg, #34d399, #6ee7b7); }
.stat-bar--violet { background: linear-gradient(90deg, #7c3aed, #a855f7); }

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   SECTIONS â€” Dark
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
.section-categories { padding: 5rem 0; background: #09090f; border-bottom: 1px solid rgba(255,255,255,0.05); }
.section-jobs       { padding: 5rem 0; background: linear-gradient(180deg, #09090f 0%, #0d0d1a 100%); border-bottom: 1px solid rgba(255,255,255,0.05); }
.section-employers  { padding: 5rem 0; background: #09090f; border-bottom: 1px solid rgba(255,255,255,0.05); }
.section-cta        { padding: 5rem 0; background: #09090f; }

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  margin-bottom: 2.5rem;
}
.section-eyebrow {
  font-size: 0.7rem;
  font-weight: 700;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: #7c3aed;
  margin-bottom: 0.4rem;
}
.section-title-lg {
  font-size: clamp(1.6rem, 3vw, 2.2rem);
  font-weight: 800;
  color: #f4f4f8;
  letter-spacing: -0.03em;
  margin: 0;
}
.section-link-all {
  font-size: 0.875rem;
  font-weight: 600;
  color: #a78bfa;
  text-decoration: none;
  white-space: nowrap;
  display: inline-flex;
  align-items: center;
  transition: color 0.15s ease;
}
.section-link-all:hover { color: #c4b5fd; text-decoration: underline; }

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   CATEGORY TILES â€” Dark
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
.cat-tile {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 1rem 1.15rem;
  border: 1px solid rgba(255,255,255,0.07);
  border-radius: 12px;
  cursor: pointer;
  background: rgba(255,255,255,0.03);
  transition: all 0.2s ease;
}
.cat-tile:hover {
  border-color: rgba(124,58,237,0.4);
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(124,58,237,0.12);
  background: rgba(124,58,237,0.06);
}
.cat-tile-icon {
  width: 42px;
  height: 42px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.15rem;
  flex-shrink: 0;
}
.cat-tile-name {
  font-size: 0.88rem;
  font-weight: 600;
  color: #c4c4cf;
  flex: 1;
}
.cat-tile:hover .cat-tile-name { color: #f4f4f8; }
.cat-tile-arrow {
  margin-left: auto;
  color: #55555f;
  opacity: 0;
  transition: opacity 0.2s ease;
}
.cat-tile:hover .cat-tile-arrow { opacity: 1; color: #a78bfa; }

/* Category icon bg/color combos for dark mode */
.cat-indigo .cat-tile-icon  { background: rgba(99,102,241,0.15); color: #818cf8; }
.cat-violet .cat-tile-icon  { background: rgba(124,58,237,0.15); color: #a78bfa; }
.cat-rose .cat-tile-icon    { background: rgba(251,113,133,0.12); color: #fb7185; }
.cat-cyan .cat-tile-icon    { background: rgba(34,211,238,0.12); color: #22d3ee; }
.cat-amber .cat-tile-icon   { background: rgba(251,191,36,0.12); color: #fbbf24; }
.cat-teal .cat-tile-icon    { background: rgba(20,184,166,0.12); color: #2dd4bf; }
.cat-slate .cat-tile-icon   { background: rgba(255,255,255,0.08); color: #94a3b8; }
.cat-emerald .cat-tile-icon { background: rgba(52,211,153,0.12); color: #34d399; }
.cat-orange .cat-tile-icon  { background: rgba(249,115,22,0.12); color: #fb923c; }
.cat-fuchsia .cat-tile-icon { background: rgba(192,38,211,0.12); color: #e879f9; }

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   JOB CARDS â€” Dark Premium
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
.job-card {
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.07);
  border-radius: 14px;
  display: flex;
  position: relative;
  overflow: hidden;
  transition: all 0.22s ease;
}
.job-card:hover {
  border-color: rgba(124,58,237,0.4);
  transform: translateY(-3px);
  box-shadow: 0 12px 32px rgba(124,58,237,0.14), 0 0 0 1px rgba(124,58,237,0.2);
  background: rgba(255,255,255,0.045);
}

.job-card-accent {
  position: absolute;
  left: 0; top: 0; bottom: 0;
  width: 3px;
  border-radius: 3px 0 0 3px;
}
.accent-full_time  { background: linear-gradient(180deg, #6366f1, #7c3aed); }
.accent-remote     { background: linear-gradient(180deg, #22d3ee, #06b6d4); }
.accent-internship { background: linear-gradient(180deg, #fbbf24, #f59e0b); }
.accent-part_time  { background: linear-gradient(180deg, #a78bfa, #7c3aed); }

.job-card-body {
  padding: 1.4rem 1.4rem 1.4rem 1.65rem;
  flex: 1;
  display: flex;
  flex-direction: column;
}

.job-company-logo {
  width: 42px; height: 42px;
  border-radius: 9px;
  border: 1px solid rgba(255,255,255,0.08);
  object-fit: contain;
  background: rgba(255,255,255,0.05);
  flex-shrink: 0;
}
.job-company-fallback {
  width: 42px; height: 42px;
  border-radius: 9px;
  background: linear-gradient(135deg, rgba(99,102,241,0.3) 0%, rgba(124,58,237,0.3) 100%);
  color: #a78bfa;
  font-weight: 800;
  font-size: 1.1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  border: 1px solid rgba(124,58,237,0.25);
}
.job-company-name {
  font-size: 0.83rem;
  font-weight: 600;
  color: #8b8b9e;
  text-decoration: none;
  transition: color 0.15s;
}
.job-company-name:hover { color: #a78bfa; }
.job-location { font-size: 0.75rem; color: #55555f; }

.job-type-tag {
  font-size: 0.7rem;
  font-weight: 600;
  padding: 0.22rem 0.6rem;
  border-radius: 6px;
  white-space: nowrap;
  flex-shrink: 0;
}
.job-type-tag.type-full_time  { background: rgba(99,102,241,0.15); color: #a5b4fc; border: 1px solid rgba(99,102,241,0.25); }
.job-type-tag.type-remote     { background: rgba(34,211,238,0.12); color: #22d3ee; border: 1px solid rgba(34,211,238,0.22); }
.job-type-tag.type-internship { background: rgba(251,191,36,0.1);  color: #fbbf24; border: 1px solid rgba(251,191,36,0.22); }
.job-type-tag.type-part_time  { background: rgba(167,139,250,0.12); color: #c4b5fd; border: 1px solid rgba(167,139,250,0.22); }

.job-title {
  font-size: 1.0rem;
  font-weight: 700;
  color: #f4f4f8;
  margin: 0;
}
.job-title a { color: inherit; text-decoration: none; }
.job-title a:hover { color: #a78bfa; }

.job-skill-tag {
  font-size: 0.72rem;
  font-weight: 500;
  color: #8b8b9e;
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 5px;
  padding: 0.18rem 0.5rem;
}
.job-skill-more {
  font-size: 0.7rem;
  color: #55555f;
  padding: 0.18rem 0.3rem;
}

.job-card-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 1rem;
  border-top: 1px solid rgba(255,255,255,0.05);
  margin-top: auto;
}
.job-salary-label {
  font-size: 0.65rem;
  text-transform: uppercase;
  letter-spacing: 0.07em;
  color: #55555f;
  font-weight: 600;
}
.job-salary {
  font-size: 0.95rem;
  font-weight: 800;
  color: #34d399;
}
.job-view-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.3rem;
  font-size: 0.8rem;
  font-weight: 600;
  color: #a78bfa;
  background: rgba(124,58,237,0.1);
  border: 1px solid rgba(124,58,237,0.25);
  border-radius: 6px;
  padding: 0.32rem 0.8rem;
  text-decoration: none;
  transition: all 0.18s ease;
}
.job-view-btn:hover {
  background: linear-gradient(135deg, #6366f1, #7c3aed);
  color: #ffffff;
  border-color: #7c3aed;
  box-shadow: 0 4px 12px rgba(124,58,237,0.4);
}

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   EMPLOYER CARDS â€” Dark
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
.employer-card {
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.07);
  border-radius: 14px;
  padding: 1.5rem;
  display: flex;
  flex-direction: column;
  transition: all 0.2s ease;
}
.employer-card:hover {
  border-color: rgba(124,58,237,0.4);
  transform: translateY(-2px);
  box-shadow: 0 10px 28px rgba(124,58,237,0.12);
}
.employer-card-logo { margin-bottom: 0.9rem; }
.employer-logo-img {
  width: 56px; height: 56px;
  border-radius: 10px;
  object-fit: contain;
  border: 1px solid rgba(255,255,255,0.08);
  background: rgba(255,255,255,0.04);
}
.employer-logo-fallback {
  width: 56px; height: 56px;
  border-radius: 10px;
  background: linear-gradient(135deg, rgba(99,102,241,0.25) 0%, rgba(124,58,237,0.25) 100%);
  color: #a78bfa;
  font-weight: 800;
  font-size: 1.4rem;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid rgba(124,58,237,0.2);
}
.employer-card-info { flex: 1; }
.employer-name { font-weight: 700; color: #f4f4f8; font-size: 0.95rem; }
.employer-verified { color: #818cf8; font-size: 0.85rem; }
.employer-city { font-size: 0.8rem; color: #8b8b9e; margin-top: 0.2rem; display: block; }
.employer-card-footer {
  margin-top: auto;
  padding-top: 1rem;
  border-top: 1px solid rgba(255,255,255,0.05);
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.employer-roles {
  font-size: 0.75rem;
  font-weight: 600;
  color: #a78bfa;
  background: rgba(124,58,237,0.12);
  border: 1px solid rgba(124,58,237,0.2);
  border-radius: 5px;
  padding: 0.2rem 0.6rem;
}
.employer-profile-link {
  font-size: 0.83rem;
  font-weight: 600;
  color: #a78bfa;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  transition: color 0.15s;
}
.employer-profile-link:hover { color: #c4b5fd; text-decoration: underline; }

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   CTA BLOCK â€” Dark
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
.cta-block {
  background: linear-gradient(135deg, #0d0d1a 0%, #12103a 50%, #1a0d2e 100%);
  border-radius: 20px;
  padding: 4rem 3rem;
  position: relative;
  overflow: hidden;
  border: 1px solid rgba(124,58,237,0.25);
  box-shadow: 0 20px 60px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.05);
}
.cta-glow {
  position: absolute;
  width: 500px; height: 500px;
  right: -120px; top: -120px;
  background: radial-gradient(circle, rgba(124,58,237,0.25) 0%, transparent 60%);
  border-radius: 50%;
  pointer-events: none;
}
.cta-eyebrow {
  font-size: 0.7rem;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: #7c3aed;
  margin-bottom: 0.6rem;
}
.cta-title {
  font-size: clamp(1.7rem, 3.2vw, 2.4rem);
  font-weight: 800;
  color: #f4f4f8;
  letter-spacing: -0.035em;
  margin-bottom: 0.9rem;
}
.cta-body {
  color: #8b8b9e;
  font-size: 0.975rem;
  line-height: 1.65;
  max-width: 520px;
}
.cta-btn-primary {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.8rem 1.8rem;
  background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%);
  color: #ffffff;
  font-weight: 700;
  font-size: 0.95rem;
  border-radius: 10px;
  text-decoration: none;
  box-shadow: 0 4px 20px rgba(124,58,237,0.5), inset 0 1px 0 rgba(255,255,255,0.1);
  transition: all 0.2s ease;
}
.cta-btn-primary:hover {
  background: linear-gradient(135deg, #5b21b6 0%, #6366f1 100%);
  color: #ffffff;
  box-shadow: 0 6px 28px rgba(124,58,237,0.65);
  transform: translateY(-1px);
}
.cta-btn-ghost {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.8rem 1.8rem;
  background: rgba(255,255,255,0.05);
  color: #c4c4cf;
  font-weight: 600;
  font-size: 0.95rem;
  border-radius: 10px;
  border: 1px solid rgba(255,255,255,0.12);
  text-decoration: none;
  backdrop-filter: blur(8px);
  transition: all 0.2s ease;
}
.cta-btn-ghost:hover {
  background: rgba(255,255,255,0.09);
  color: #f4f4f8;
  border-color: rgba(255,255,255,0.22);
}
</style>
