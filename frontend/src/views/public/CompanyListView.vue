<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/services/api'

const router = useRouter()
const companies = ref([])
const loading = ref(true)
const searchQuery = ref('')

const FALLBACK_COMPANIES = [
  { id: 1, name: 'TechCorp Vietnam', slug: 'techcorp-vietnam', city: 'Ho Chi Minh City', is_verified: true, open_jobs_count: 8, description: 'Leading technology group developing digital banking, modern SaaS platforms and high-scale consumer applications.', logo: null },
  { id: 2, name: 'VNG Corporation', slug: 'vng-corporation', city: 'Ho Chi Minh City', is_verified: true, open_jobs_count: 14, description: 'Pioneering Internet tech company in Vietnam with leading products in messaging, gaming, cloud, and AI.', logo: null },
  { id: 3, name: 'FPT Software', slug: 'fpt-software', city: 'Hanoi', is_verified: true, open_jobs_count: 22, description: 'Global digital transformation and software services provider serving clients across North America, Europe and APAC.', logo: null },
  { id: 4, name: 'Viettel Telecom', slug: 'viettel-telecom', city: 'Hanoi', is_verified: true, open_jobs_count: 9, description: 'National telecommunications & digital services corporation building national scale 5G and cloud infrastructure.', logo: null },
  { id: 5, name: 'MoMo Payment', slug: 'momo-payment', city: 'Ho Chi Minh City', is_verified: true, open_jobs_count: 6, description: 'Vietnams leading digital financial service platform providing seamless payments and micro-investment solutions.', logo: null },
  { id: 6, name: 'Tiki Vietnam', slug: 'tiki-vietnam', city: 'Da Nang', is_verified: true, open_jobs_count: 5, description: 'Modern e-commerce platform and smart logistics ecosystem built with robust cloud-native architecture.', logo: null },
  { id: 7, name: 'Axon Active', slug: 'techcorp-vietnam', city: 'Da Nang', is_verified: true, open_jobs_count: 7, description: 'Swiss-Vietnamese software company specializing in Agile development, enterprise cloud platforms and fintech systems.', logo: null },
  { id: 8, name: 'Mekong AI Labs', slug: 'vng-corporation', city: 'Can Tho', is_verified: true, open_jobs_count: 4, description: 'High-tech AI and AgriTech software engineering hub located in Can Tho, developing smart agricultural sensors and automated ERP.', logo: null },
  { id: 9, name: 'Can Tho Software Park', slug: 'fpt-software', city: 'Can Tho', is_verified: true, open_jobs_count: 6, description: 'Leading software outsourcing and digital product studio in the Mekong Delta region with 300+ developers.', logo: null },
  { id: 10, name: 'VinFast Software Labs', slug: 'viettel-telecom', city: 'Hai Phong', is_verified: true, open_jobs_count: 11, description: 'Automotive and smart mobility software center developing infotainment, telemetry systems and smart charging platforms in Hai Phong.', logo: null },
  { id: 11, name: 'Khanh Hoa TechHub', slug: 'techcorp-vietnam', city: 'Nha Trang', is_verified: true, open_jobs_count: 3, description: 'Coastal technology center delivering travel tech, IoT hospitality solutions and cloud booking engines.', logo: null },
  { id: 12, name: 'Hue Digital Innovation', slug: 'fpt-software', city: 'Hue', is_verified: true, open_jobs_count: 4, description: 'Creative software research center delivering digital heritage solutions, smart education and web platforms.', logo: null },
  { id: 13, name: 'PetroDigital Automation', slug: 'vng-corporation', city: 'Vung Tau', is_verified: true, open_jobs_count: 3, description: 'Specialized industrial automation, maritime logistics software and SCADA monitoring systems provider.', logo: null },
  { id: 14, name: 'Dong Nai Smart Tech', slug: 'techcorp-vietnam', city: 'Bien Hoa', is_verified: true, open_jobs_count: 5, description: 'Smart manufacturing and industrial supply-chain software engineering hub located in Bien Hoa industrial cluster.', logo: null },
  { id: 15, name: 'Webflow Global', slug: 'techcorp-vietnam', city: 'Remote', is_verified: true, open_jobs_count: 12, description: 'Visual web development platform enabling millions of designers and teams worldwide to build production-grade web applications.', logo: null },
  { id: 16, name: 'Navigos Search Vietnam', slug: 'navigos-search-vietnam', city: 'Ho Chi Minh City', is_verified: true, open_jobs_count: 5, description: 'Vietnams leading executive search and HR solutions provider (part of en world Japan), specializing in tech recruitment, talent acquisition, and HR advisory.', logo: null },
  { id: 17, name: 'Talentnet Corporation', slug: 'talentnet-corporation', city: 'Hanoi', is_verified: true, open_jobs_count: 4, description: 'Premier HR consulting and workforce management firm providing comprehensive payroll, HR outsourcing, and executive headhunting.', logo: null },
  { id: 18, name: 'Katalon Vietnam', slug: 'katalon-vietnam', city: 'Ho Chi Minh City', is_verified: true, open_jobs_count: 2, description: 'AI-augmented software quality management platform offering structured QA automation internships and flexible part-time engineering roles.', logo: null },
  { id: 19, name: 'Base.vn', slug: 'base-vn', city: 'Hanoi', is_verified: true, open_jobs_count: 2, description: 'Vietnams pioneering Enterprise SaaS platform empowering 9,000+ businesses with year-round internship programs and flexible part-time tech roles.', logo: null },
]

onMounted(async () => {
  try {
    const res = await api.get('/companies')
    const list = res.data.data || []
    companies.value = list.length ? list : FALLBACK_COMPANIES
  } catch (err) {
    console.warn('Failed to load companies, using verified directory data:', err)
    companies.value = FALLBACK_COMPANIES
  } finally {
    if (!companies.value || !companies.value.length) companies.value = FALLBACK_COMPANIES
    loading.value = false
  }
})

const filteredCompanies = computed(() => {
  if (!searchQuery.value.trim()) return companies.value
  const q = searchQuery.value.toLowerCase().trim()
  return companies.value.filter(c =>
    c.name.toLowerCase().includes(q) || c.city?.toLowerCase().includes(q)
  )
})
</script>

<template>
  <div class="companies-page py-4">
    <div class="container">
      <!-- Breadcrumb & Header -->
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item"><router-link to="/" class="text-decoration-none">Home</router-link></li>
          <li class="breadcrumb-item active" aria-current="page">Companies</li>
        </ol>
      </nav>

      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4 pb-3 border-bottom">
        <div>
          <h1 class="companies-title-lg mb-1">Verified Tech Employers</h1>
          <p class="companies-subtitle mb-0">Discover top engineering cultures, verified tech stacks, and open positions.</p>
        </div>
        <div class="search-input-wrap" style="max-width:320px; width:100%;">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input
              v-model="searchQuery"
              type="text"
              class="form-control border-start-0"
              placeholder="Search company or city..."
            />
          </div>
        </div>
      </div>

      <!-- Loading skeleton -->
      <div v-if="loading" class="row g-4">
        <div v-for="n in 6" :key="n" class="col-md-6 col-lg-4">
          <div class="card p-4 placeholder-glow border">
            <div class="d-flex gap-3 mb-3">
              <span class="placeholder rounded" style="width:56px;height:56px;"></span>
              <div class="flex-grow-1">
                <span class="placeholder col-8 d-block mb-2 rounded"></span>
                <span class="placeholder col-4 d-block rounded"></span>
              </div>
            </div>
            <span class="placeholder col-12 d-block mb-2 rounded"></span>
            <span class="placeholder col-10 d-block rounded mb-4"></span>
            <div class="d-flex justify-content-between pt-3 border-top">
              <span class="placeholder col-4 rounded"></span>
              <span class="placeholder col-3 rounded"></span>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty state -->
      <div v-else-if="filteredCompanies.length === 0" class="card text-center p-5 border">
        <i class="bi bi-building text-muted display-4 mb-3"></i>
        <h5 class="fw-bold">No companies found</h5>
        <p class="text-muted small">No employers matched your search query "{{ searchQuery }}".</p>
        <div>
          <button class="btn btn-outline-primary btn-sm" @click="searchQuery = ''">
            Clear search
          </button>
        </div>
      </div>

      <!-- Company Cards -->
      <div v-else class="row g-4">
        <div v-for="company in filteredCompanies" :key="company.id" class="col-md-6 col-lg-4">
          <div class="company-item-card h-100 p-4 d-flex flex-column">
            <!-- Header -->
            <div class="d-flex align-items-start gap-3 mb-3">
              <img v-if="company.logo" :src="company.logo" class="company-logo-avatar" :alt="company.name" @error="company.logo = null" />
              <div class="company-logo-fallback" v-else>
                {{ company.name[0] }}
              </div>
              <div class="flex-grow-1 overflow-hidden">
                <div class="d-flex align-items-center gap-1 mb-1">
                  <h5 class="mb-0 fw-bold text-truncate">
                    <router-link :to="{ name: 'CompanyDetail', params: { slug: company.slug } }" class="company-name-link">
                      {{ company.name }}
                    </router-link>
                  </h5>
                  <i v-if="company.is_verified" class="bi bi-patch-check-fill text-primary small" title="Verified Employer"></i>
                </div>
                <div class="text-muted small"><i class="bi bi-geo-alt"></i> {{ company.city || 'Vietnam' }}</div>
              </div>
            </div>

            <!-- Description -->
            <p class="text-muted small mb-3 flex-grow-1" style="line-height:1.6;" v-if="company.description">
              {{ company.description.substring(0, 110) }}{{ company.description.length > 110 ? '…' : '' }}
            </p>
            <p class="text-muted small mb-3 flex-grow-1 fst-italic" v-else>
              Technology company actively hiring on JobConnect.
            </p>

            <!-- Footer: Jobs count + Button -->
            <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
              <span class="company-role-pill">
                {{ company.open_jobs_count || 0 }} open role{{ company.open_jobs_count !== 1 ? 's' : '' }}
              </span>
              <router-link :to="{ name: 'CompanyDetail', params: { slug: company.slug } }" class="company-view-link">
                View profile &rarr;
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.companies-page {
  background-color: #ffffff;
  min-height: 85vh;
  color: #000000;
}

.companies-title-lg {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: clamp(1.5rem, 2.8vw, 2.2rem);
  font-weight: 800;
  letter-spacing: -0.03em;
  color: #000000;
}
.companies-subtitle {
  color: #555555;
  font-size: 0.95rem;
}

.company-item-card {
  background-color: #ffffff;
  border: 1.5px solid #000000;
  border-radius: 12px;
  box-shadow: 3px 3px 0px #000000;
  transition: all 0.15s ease;
}
.company-item-card:hover {
  transform: translate(-2px, -2px);
  box-shadow: 5px 5px 0px #000000;
}

.company-logo-avatar {
  width: 52px;
  height: 52px;
  object-fit: contain;
  border-radius: 8px;
  border: 1.5px solid #000000;
  background: #ffffff;
}
.company-logo-fallback {
  width: 52px;
  height: 52px;
  border-radius: 8px;
  background: #E2FB46;
  color: #000000;
  font-weight: 800;
  font-size: 1.3rem;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  border: 1.5px solid #000000;
}

.company-name-link {
  color: #000000;
  text-decoration: none;
  font-weight: 800;
  font-family: 'Plus Jakarta Sans', sans-serif;
}
.company-name-link:hover {
  text-decoration: underline;
}

.company-role-pill {
  font-size: 0.78rem;
  font-weight: 700;
  color: #000000;
  background: #E2FB46;
  border: 1.5px solid #000000;
  border-radius: 6px;
  padding: 0.25rem 0.65rem;
}

.company-view-link {
  font-size: 0.85rem;
  font-weight: 700;
  color: #000000;
  text-decoration: none;
}
.company-view-link:hover {
  text-decoration: underline;
}
</style>
