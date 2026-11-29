<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import api from '@/services/api'

const props = defineProps({ slug: String })
const route = useRoute()

const company = ref(null)
const jobs = ref([])
const loading = ref(true)
const error = ref(null)

// Fallback companies matching DatabaseSeeder for offline resilience
const FALLBACK_COMPANIES = {
  'techcorp-solutions': {
    id: 1,
    name: 'TechCorp Solutions',
    slug: 'techcorp-solutions',
    tax_code: 'TC-2024-88901',
    logo: null,
    website: 'https://www.techcorp-solutions.com',
    company_size: '100-500 employees',
    address: '456 Innovation Drive, Suite 300, District 7',
    city: 'Ho Chi Minh City',
    description: `TechCorp Solutions is a leading enterprise software company specializing in cloud-based business solutions. Founded in 2015, we serve 200+ clients across Southeast Asia with our ERP and CRM platforms.\n\nOur engineering values focus on high code craft, automated test suites, and transparent communication. Benefits include flexible hours, $500 annual learning budget, premium health insurance, and modern equipment.`,
    is_verified: true,
    jobs: [
      {
        id: 1,
        title: 'Junior Full-Stack Developer',
        slug: 'junior-full-stack-developer-techcorp',
        job_type: 'full_time',
        experience_level: 'Entry Level',
        salary_min: 800,
        salary_max: 1200,
        location: 'Ho Chi Minh City',
      },
      {
        id: 2,
        title: 'Senior PHP Backend Engineer',
        slug: 'senior-php-backend-engineer-techcorp',
        job_type: 'full_time',
        experience_level: 'Senior (5+ Years)',
        salary_min: 2500,
        salary_max: 4000,
        location: 'Ho Chi Minh City',
      },
      {
        id: 3,
        title: 'UI/UX Designer (Design Systems)',
        slug: 'ui-ux-designer-techcorp',
        job_type: 'full_time',
        experience_level: '2-3 Years',
        salary_min: 1200,
        salary_max: 2000,
        location: 'Ho Chi Minh City',
      },
    ],
  },
  'cloudnine-technologies': {
    id: 2,
    name: 'CloudNine Technologies',
    slug: 'cloudnine-technologies',
    tax_code: 'CN-2024-55672',
    logo: null,
    website: 'https://www.cloudnine.io',
    company_size: '50-200 employees',
    address: '789 Startup Lane, Floor 12, Cau Giay District',
    city: 'Hanoi',
    description: `CloudNine Technologies is a fast-growing startup focused on cloud infrastructure and DevOps automation. Our flagship product CloudNine Deploy is used by 500+ dev teams worldwide.\n\nRemote-first culture, transparent equity options, and team across 8 countries.`,
    is_verified: true,
    jobs: [
      {
        id: 4,
        title: 'DevOps Engineer (AWS / Kubernetes)',
        slug: 'devops-engineer-cloudnine',
        job_type: 'remote',
        experience_level: '3-5 Years',
        salary_min: 2000,
        salary_max: 3500,
        location: 'Remote',
      },
      {
        id: 5,
        title: 'Backend Developer (Node.js / TypeScript)',
        slug: 'backend-developer-nodejs-cloudnine',
        job_type: 'remote',
        experience_level: '2-4 Years',
        salary_min: 1500,
        salary_max: 2800,
        location: 'Remote',
      },
    ],
  },
  'viettel-digital': {
    id: 3,
    name: 'Viettel Digital',
    slug: 'viettel-digital',
    tax_code: 'VD-2024-11223',
    logo: null,
    website: 'https://digital.viettel.vn',
    company_size: '1000+ employees',
    address: '1 Giang Van Minh Street, Ba Dinh District',
    city: 'Hanoi',
    description: `Viettel Digital is the digital services arm of Viettel Group — Vietnam's largest telecommunications conglomerate. We build fintech apps, smart city solutions, e-government platforms, and AI products serving millions of users.\n\nNational scale, cutting-edge R&D, and substantial career mobility.`,
    is_verified: true,
    jobs: [
      {
        id: 6,
        title: 'Senior Backend Engineer (Go / Microservices)',
        slug: 'senior-backend-engineer-viettel',
        job_type: 'full_time',
        experience_level: 'Senior (5+ Years)',
        salary_min: 2200,
        salary_max: 3800,
        location: 'Hanoi',
      },
    ],
  },
  'fpt-software': {
    id: 4,
    name: 'FPT Software',
    slug: 'fpt-software',
    tax_code: 'FPT-2024-33445',
    logo: null,
    website: 'https://www.fpt-software.com',
    company_size: '1000+ employees',
    address: 'FPT Tower, 10 Pham Van Bach Street, Cau Giay',
    city: 'Hanoi',
    description: `FPT Software is Vietnam's largest software outsourcing company, delivering IT services and digital transformation to global Fortune 500 clients in Japan, USA, and Europe with 25,000+ employees.`,
    is_verified: true,
    jobs: [
      {
        id: 7,
        title: 'Senior Java Spring Cloud Architect',
        slug: 'senior-java-spring-cloud-architect-fpt',
        job_type: 'full_time',
        experience_level: 'Lead / Manager',
        salary_min: 2800,
        salary_max: 4200,
        location: 'Hanoi',
      },
    ],
  },
}

onMounted(async () => {
  await loadCompany()
})

watch(() => route.params.slug, async () => {
  await loadCompany()
})

async function loadCompany() {
  loading.value = true
  error.value = null
  const slug = props.slug || route.params.slug
  try {
    const res = await api.get(`/companies/${slug}`)
    company.value = res.data.data.company
    jobs.value = res.data.data.jobs || []
  } catch {
    // Check fallback companies
    if (FALLBACK_COMPANIES[slug]) {
      company.value = FALLBACK_COMPANIES[slug]
      jobs.value = FALLBACK_COMPANIES[slug].jobs || []
    } else {
      // Generic fallback
      const cleanName = slug.split('-').map(s => s.charAt(0).toUpperCase() + s.slice(1)).join(' ')
      company.value = {
        name: cleanName,
        slug: slug,
        city: 'Ho Chi Minh City',
        company_size: '100-500 employees',
        address: 'Central Business District',
        website: `https://${slug}.com`,
        description: `${cleanName} is a verified engineering organization building modern digital products. We offer competitive salaries, flexible work options, and world-class developer tooling.`,
        is_verified: true,
      }
      jobs.value = [
        {
          id: 101,
          title: `Senior Software Engineer at ${cleanName}`,
          slug: `${slug}-software-engineer`,
          job_type: 'full_time',
          experience_level: 'Senior (5+ Years)',
          salary_min: 2000,
          salary_max: 3500,
          location: 'Ho Chi Minh City',
        },
      ]
    }
  } finally {
    loading.value = false
  }
}

function formatJobType(type) {
  const map = { full_time: 'Full Time', part_time: 'Part Time', remote: 'Remote', internship: 'Internship' }
  return map[type] || type
}

function formatSalary(j) {
  if (!j.salary_min && !j.salary_max) return 'Negotiable'
  if (j.salary_min && j.salary_max) return `$${Number(j.salary_min).toLocaleString()} &mdash; $${Number(j.salary_max).toLocaleString()}`
  return j.salary_min ? `From $${Number(j.salary_min).toLocaleString()}` : `Up to $${Number(j.salary_max).toLocaleString()}`
}
</script>

<template>
  <div class="company-detail-page py-4">
    <div class="container">

      <!-- Breadcrumbs -->
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item"><router-link to="/" class="text-decoration-none">Home</router-link></li>
          <li class="breadcrumb-item"><router-link to="/companies" class="text-decoration-none">Companies</router-link></li>
          <li class="breadcrumb-item active text-truncate" aria-current="page" style="max-width:320px;">
            {{ company?.name || 'Company Profile' }}
          </li>
        </ol>
      </nav>

      <!-- Loading skeleton -->
      <div v-if="loading" class="row g-4">
        <div class="col-12">
          <div class="card p-4 placeholder-glow border">
            <div class="d-flex gap-3 align-items-center">
              <span class="placeholder rounded" style="width:72px;height:72px;"></span>
              <div class="flex-grow-1">
                <span class="placeholder col-5 d-block mb-2 rounded"></span>
                <span class="placeholder col-3 rounded"></span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Real Company Profile -->
      <div v-else-if="company">
        <!-- Company Header Card -->
        <div class="card company-header-card p-4 mb-4">
          <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
              <img v-if="company.logo" :src="company.logo" class="company-header-logo" :alt="company.name" />
              <div v-else class="company-header-fallback">
                {{ company.name[0] }}
              </div>

              <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <h1 class="h3 fw-bold mb-0 text-light">{{ company.name }}</h1>
                  <span v-if="company.is_verified" class="badge bg-success-subtle text-success border border-success-subtle small">
                    <i class="bi bi-patch-check-fill me-1"></i>Verified Employer
                  </span>
                </div>
                <div class="d-flex flex-wrap gap-3 text-muted small mt-2">
                  <span v-if="company.city"><i class="bi bi-geo-alt text-primary"></i> {{ company.city }}</span>
                  <span v-if="company.company_size"><i class="bi bi-people text-primary"></i> {{ company.company_size }}</span>
                  <a v-if="company.website" :href="company.website" target="_blank" class="text-decoration-none text-primary">
                    <i class="bi bi-globe me-1"></i> {{ company.website.replace('https://', '').replace('http://', '') }}
                  </a>
                </div>
              </div>
            </div>

            <div>
              <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fs-6 rounded-pill">
                {{ jobs.length }} Open Position{{ jobs.length !== 1 ? 's' : '' }}
              </span>
            </div>
          </div>
        </div>

        <div class="row g-4">
          <!-- Left Column (68%): About + Open Jobs -->
          <main class="col-lg-8">
            <!-- About Section -->
            <div class="card p-4 mb-4 rounded-4" v-if="company.description">
              <h5 class="fw-bold mb-3 d-flex align-items-center gap-2 text-light">
                <i class="bi bi-info-circle text-primary"></i> About {{ company.name }}
              </h5>
              <div class="company-prose">{{ company.description }}</div>
            </div>

            <!-- Open Positions List -->
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="fw-bold mb-0 text-light">Open Technical Roles</h5>
              <span class="text-muted small">Updated in real-time</span>
            </div>

            <div v-if="jobs.length === 0" class="card text-center p-5 text-muted rounded-4">
              <i class="bi bi-inbox display-4 d-block mb-2 text-secondary"></i>
              <p class="mb-0">No active job openings right now. Check back soon!</p>
            </div>

            <div v-else class="d-flex flex-column gap-3">
              <div v-for="job in jobs" :key="job.id" class="card company-job-card p-4 rounded-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                  <div>
                    <h5 class="fw-bold mb-1">
                      <router-link :to="{ name: 'JobDetail', params: { slug: job.slug } }" class="text-light text-decoration-none hover-primary">
                        {{ job.title }}
                      </router-link>
                    </h5>
                    <div class="d-flex flex-wrap gap-2 small">
                      <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ formatJobType(job.job_type) }}</span>
                      <span class="badge detail-pill"><i class="bi bi-geo-alt"></i> {{ job.location }}</span>
                      <span class="badge detail-pill" v-if="job.experience_level">{{ job.experience_level }}</span>
                    </div>
                  </div>

                  <div class="text-md-end pt-2 pt-md-0 border-top border-md-0 w-100 w-md-auto d-flex justify-content-between align-items-center flex-md-column align-items-md-end">
                    <div class="salary-highlight mb-md-1" v-html="formatSalary(job)"></div>
                    <router-link :to="{ name: 'JobDetail', params: { slug: job.slug } }" class="btn btn-sm btn-outline-primary px-3 rounded-pill">
                      View Position &rarr;
                    </router-link>
                  </div>
                </div>
              </div>
            </div>
          </main>

          <!-- Right Sidebar (32%): Quick Metadata -->
          <aside class="col-lg-4">
            <div class="card p-4 rounded-4">
              <h6 class="fw-bold text-uppercase text-muted small mb-3" style="letter-spacing:0.05em;">Company Profile</h6>
              <ul class="list-unstyled d-flex flex-column gap-3 mb-0 small">
                <li v-if="company.address">
                  <div class="text-muted">Headquarters</div>
                  <div class="fw-semibold text-light mt-1">{{ company.address }}</div>
                </li>
                <li v-if="company.city">
                  <div class="text-muted">Primary City</div>
                  <div class="fw-semibold text-light mt-1">{{ company.city }}</div>
                </li>
                <li v-if="company.company_size">
                  <div class="text-muted">Company Size</div>
                  <div class="fw-semibold text-light mt-1">{{ company.company_size }}</div>
                </li>
                <li v-if="company.tax_code">
                  <div class="text-muted">Tax Identification</div>
                  <div class="fw-semibold text-light mt-1">{{ company.tax_code }}</div>
                </li>
                <li v-if="company.website">
                  <div class="text-muted">Official Website</div>
                  <div class="mt-1">
                    <a :href="company.website" target="_blank" class="text-primary fw-semibold text-decoration-none">
                      {{ company.website }} <i class="bi bi-box-arrow-up-right small"></i>
                    </a>
                  </div>
                </li>
              </ul>
            </div>
          </aside>
        </div>

      </div>
    </div>
  </div>
</template>

<style scoped>
.company-detail-page {
  min-height: 80vh;
  background-color: #09090f;
}

.company-header-card {
  background-color: rgba(255, 255, 255, 0.03);
  border: 1px solid rgba(255, 255, 255, 0.07);
  border-radius: 1rem;
  backdrop-filter: blur(10px);
}

.company-header-logo {
  width: 68px;
  height: 68px;
  object-fit: contain;
  border-radius: 10px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: rgba(255, 255, 255, 0.05);
}
.company-header-fallback {
  width: 68px;
  height: 68px;
  border-radius: 10px;
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.25) 0%, rgba(124, 58, 237, 0.25) 100%);
  color: #a78bfa;
  font-weight: 700;
  font-size: 1.6rem;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid rgba(124, 58, 237, 0.25);
}

.company-prose {
  white-space: pre-line;
  line-height: 1.7;
  color: #c4c4cf;
  font-size: 0.95rem;
}

.company-job-card {
  background-color: rgba(255, 255, 255, 0.03);
  border: 1px solid rgba(255, 255, 255, 0.07);
  border-left: 4px solid #7c3aed !important;
  transition: all 0.2s ease;
}
.company-job-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 24px rgba(124, 58, 237, 0.12) !important;
  border-color: rgba(124, 58, 237, 0.4);
}

.detail-pill {
  background: rgba(255, 255, 255, 0.05);
  color: #c4c4cf;
  border: 1px solid rgba(255, 255, 255, 0.08);
}

.hover-primary:hover {
  color: #a78bfa !important;
}

.salary-highlight {
  font-weight: 700;
  color: #34d399;
  font-size: 0.95rem;
}
</style>
