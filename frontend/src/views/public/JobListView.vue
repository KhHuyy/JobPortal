<script setup>
import { ref, onMounted, computed, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useMasterStore } from '@/stores/masterStore'
import { useAuthStore } from '@/stores/authStore'
import api from '@/services/api'

const route = useRoute()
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
    } catch {}
  }
}

const jobs = ref([])
const pagination = ref({})
const loading = ref(true)

// Filter state
const filters = ref({
  keyword: route.query.keyword || '',
  category_id: route.query.category_id || '',
  location: route.query.location || '',
  job_type: route.query.job_type || '',
  salary_min: route.query.salary_min || '',
  skill_id: route.query.skill_id || '',
  page: route.query.page || 1,
})

const FALLBACK_DIRECTORY_JOBS = [
  {
    id: 1,
    category_id: 1,
    title: 'Senior Frontend Engineer (Vue 3 / TypeScript)',
    slug: 'senior-frontend-engineer-techcorp',
    job_type: 'full_time',
    location: 'Ho Chi Minh City',
    salary_min: 2500,
    salary_max: 3800,
    experience_level: 'Senior',
    created_at: new Date(Date.now() - 86400000).toISOString(),
    company: { name: 'TechCorp Vietnam', slug: 'techcorp-vietnam', is_verified: true, logo: null },
    skills: [{ id: 1, name: 'JavaScript' }, { id: 2, name: 'TypeScript' }, { id: 4, name: 'Vue.js' }, { id: 39, name: 'REST API' }],
  },
  {
    id: 2,
    category_id: 1,
    title: 'Staff Backend Architect (Go / Cloud Native)',
    slug: 'staff-backend-architect-vng',
    job_type: 'remote',
    location: 'Remote',
    salary_min: 3200,
    salary_max: 4500,
    experience_level: 'Lead / Principal',
    created_at: new Date(Date.now() - 172800000).toISOString(),
    company: { name: 'VNG Corporation', slug: 'vng-corporation', is_verified: true, logo: null },
    skills: [{ id: 8, name: 'Go' }, { id: 12, name: 'Kubernetes' }, { id: 11, name: 'Docker' }, { id: 19, name: 'Redis' }],
  },
  {
    id: 3,
    category_id: 4,
    title: 'Senior DevOps & Platform Operations Engineer',
    slug: 'senior-devops-platform-engineer-fpt',
    job_type: 'full_time',
    location: 'Hanoi',
    salary_min: 2200,
    salary_max: 3400,
    experience_level: 'Senior',
    created_at: new Date(Date.now() - 259200000).toISOString(),
    company: { name: 'FPT Software', slug: 'fpt-software', is_verified: true, logo: null },
    skills: [{ id: 11, name: 'Docker' }, { id: 12, name: 'Kubernetes' }, { id: 13, name: 'AWS' }, { id: 21, name: 'CI/CD' }, { id: 40, name: 'Terraform' }],
  },
  {
    id: 4,
    category_id: 3,
    title: 'Lead Product UI/UX Designer',
    slug: 'lead-product-ui-ux-designer-faire',
    job_type: 'full_time',
    location: 'Ho Chi Minh City',
    salary_min: 2200,
    salary_max: 3300,
    experience_level: 'Lead',
    created_at: new Date(Date.now() - 345600000).toISOString(),
    company: { name: 'TechCorp Vietnam', slug: 'techcorp-vietnam', is_verified: true, logo: null },
    skills: [{ id: 28, name: 'Figma' }, { id: 22, name: 'Agile' }, { id: 23, name: 'Scrum' }],
  },
  {
    id: 5,
    category_id: 1,
    title: 'Lead Frontend Developer (Vue 3 / React)',
    slug: 'lead-frontend-developer-webflow',
    job_type: 'remote',
    location: 'Remote',
    salary_min: 2800,
    salary_max: 4200,
    experience_level: 'Lead',
    created_at: new Date(Date.now() - 432000000).toISOString(),
    company: { name: 'Webflow Global', slug: 'techcorp-vietnam', is_verified: true, logo: null },
    skills: [{ id: 1, name: 'JavaScript' }, { id: 3, name: 'React' }, { id: 4, name: 'Vue.js' }, { id: 2, name: 'TypeScript' }],
  },
  {
    id: 6,
    category_id: 4,
    title: 'Cloud Infrastructure & SRE Operations Lead',
    slug: 'cloud-infrastructure-sre-operations-lead-breef',
    job_type: 'full_time',
    location: 'Hanoi',
    salary_min: 2700,
    salary_max: 4000,
    experience_level: 'Senior',
    created_at: new Date(Date.now() - 518400000).toISOString(),
    company: { name: 'Viettel Telecom', slug: 'viettel-telecom', is_verified: true, logo: null },
    skills: [{ id: 13, name: 'AWS' }, { id: 14, name: 'Azure' }, { id: 12, name: 'Kubernetes' }, { id: 21, name: 'CI/CD' }],
  },
  {
    id: 7,
    category_id: 1,
    title: 'Senior Full Stack Engineer (Vue 3 / Laravel)',
    slug: 'senior-full-stack-engineer-momo',
    job_type: 'full_time',
    location: 'Ho Chi Minh City',
    salary_min: 2500,
    salary_max: 3800,
    experience_level: 'Senior',
    created_at: new Date(Date.now() - 604800000).toISOString(),
    company: { name: 'MoMo Payment', slug: 'momo-payment', is_verified: true, logo: null },
    skills: [{ id: 4, name: 'Vue.js' }, { id: 9, name: 'PHP' }, { id: 10, name: 'Laravel' }, { id: 17, name: 'MySQL' }],
  },
  {
    id: 8,
    category_id: 6,
    title: 'Mobile Engineer (Flutter / iOS / Android)',
    slug: 'mobile-engineer-flutter-ios-tiki',
    job_type: 'full_time',
    location: 'Da Nang',
    salary_min: 1600,
    salary_max: 2400,
    experience_level: 'Middle',
    created_at: new Date(Date.now() - 691200000).toISOString(),
    company: { name: 'Tiki Vietnam', slug: 'tiki-vietnam', is_verified: true, logo: null },
    skills: [{ id: 26, name: 'Flutter' }, { id: 24, name: 'iOS' }, { id: 25, name: 'Android' }],
  },
  {
    id: 9,
    category_id: 1,
    title: 'Principal .NET & C# Software Architect',
    slug: 'principal-dotnet-csharp-architect-axon',
    job_type: 'full_time',
    location: 'Da Nang',
    salary_min: 2800,
    salary_max: 4200,
    experience_level: 'Lead / Principal',
    created_at: new Date(Date.now() - 72000000).toISOString(),
    company: { name: 'Axon Active', slug: 'techcorp-vietnam', is_verified: true, logo: null },
    skills: [{ id: 35, name: 'C#' }, { id: 34, name: '.NET' }, { id: 29, name: 'SQL' }, { id: 14, name: 'Azure' }, { id: 39, name: 'REST API' }],
  },
  {
    id: 10,
    category_id: 2,
    title: 'Senior AI & Machine Learning Scientist',
    slug: 'senior-ai-machine-learning-mekong',
    job_type: 'full_time',
    location: 'Can Tho',
    salary_min: 2600,
    salary_max: 3900,
    experience_level: 'Senior',
    created_at: new Date(Date.now() - 110000000).toISOString(),
    company: { name: 'Mekong AI Labs', slug: 'vng-corporation', is_verified: true, logo: null },
    skills: [{ id: 6, name: 'Python' }, { id: 30, name: 'Machine Learning' }, { id: 32, name: 'PyTorch' }, { id: 31, name: 'TensorFlow' }],
  },
  {
    id: 11,
    category_id: 1,
    title: 'Senior Java & Spring Boot Microservices Architect',
    slug: 'senior-java-spring-boot-cantho',
    job_type: 'full_time',
    location: 'Can Tho',
    salary_min: 2200,
    salary_max: 3500,
    experience_level: 'Senior',
    created_at: new Date(Date.now() - 150000000).toISOString(),
    company: { name: 'Can Tho Software Park', slug: 'fpt-software', is_verified: true, logo: null },
    skills: [{ id: 7, name: 'Java' }, { id: 33, name: 'Spring Boot' }, { id: 17, name: 'MySQL' }, { id: 19, name: 'Redis' }],
  },
  {
    id: 12,
    category_id: 1,
    title: 'Embedded C++ & Telemetry Systems Engineer',
    slug: 'embedded-cpp-telemetry-vinfast',
    job_type: 'full_time',
    location: 'Hai Phong',
    salary_min: 2300,
    salary_max: 3600,
    experience_level: 'Senior',
    created_at: new Date(Date.now() - 190000000).toISOString(),
    company: { name: 'VinFast Software Labs', slug: 'viettel-telecom', is_verified: true, logo: null },
    skills: [{ id: 36, name: 'C++' }, { id: 20, name: 'Git' }, { id: 21, name: 'CI/CD' }],
  },
  {
    id: 13,
    category_id: 5,
    title: 'Senior QA Automation & Test Lead',
    slug: 'senior-qa-automation-vinfast',
    job_type: 'full_time',
    location: 'Hai Phong',
    salary_min: 1900,
    salary_max: 2900,
    experience_level: 'Senior',
    created_at: new Date(Date.now() - 220000000).toISOString(),
    company: { name: 'VinFast Software Labs', slug: 'viettel-telecom', is_verified: true, logo: null },
    skills: [{ id: 6, name: 'Python' }, { id: 21, name: 'CI/CD' }, { id: 11, name: 'Docker' }, { id: 22, name: 'Agile' }],
  },
  {
    id: 14,
    category_id: 1,
    title: 'Full Stack Node.js & React Developer',
    slug: 'fullstack-nodejs-react-nhatrang',
    job_type: 'full_time',
    location: 'Nha Trang',
    salary_min: 1800,
    salary_max: 2700,
    experience_level: 'Middle',
    created_at: new Date(Date.now() - 260000000).toISOString(),
    company: { name: 'Khanh Hoa TechHub', slug: 'techcorp-vietnam', is_verified: true, logo: null },
    skills: [{ id: 1, name: 'JavaScript' }, { id: 3, name: 'React' }, { id: 5, name: 'Node.js' }, { id: 18, name: 'MongoDB' }],
  },
  {
    id: 15,
    category_id: 6,
    title: 'Mobile Engineer (React Native / iOS / Android)',
    slug: 'mobile-engineer-react-native-nhatrang',
    job_type: 'remote',
    location: 'Nha Trang',
    salary_min: 2000,
    salary_max: 3100,
    experience_level: 'Middle',
    created_at: new Date(Date.now() - 290000000).toISOString(),
    company: { name: 'Khanh Hoa TechHub', slug: 'techcorp-vietnam', is_verified: true, logo: null },
    skills: [{ id: 27, name: 'React Native' }, { id: 24, name: 'iOS' }, { id: 25, name: 'Android' }, { id: 38, name: 'GraphQL' }],
  },
  {
    id: 16,
    category_id: 1,
    title: 'Senior PHP & Laravel Backend Specialist',
    slug: 'senior-php-laravel-hue',
    job_type: 'full_time',
    location: 'Hue',
    salary_min: 1700,
    salary_max: 2600,
    experience_level: 'Middle',
    created_at: new Date(Date.now() - 320000000).toISOString(),
    company: { name: 'Hue Digital Innovation', slug: 'fpt-software', is_verified: true, logo: null },
    skills: [{ id: 9, name: 'PHP' }, { id: 10, name: 'Laravel' }, { id: 17, name: 'MySQL' }, { id: 19, name: 'Redis' }],
  },
  {
    id: 17,
    category_id: 7,
    title: 'Cybersecurity & Cloud Security Analyst',
    slug: 'cybersecurity-cloud-analyst-hue',
    job_type: 'full_time',
    location: 'Hue',
    salary_min: 2100,
    salary_max: 3300,
    experience_level: 'Senior',
    created_at: new Date(Date.now() - 350000000).toISOString(),
    company: { name: 'Hue Digital Innovation', slug: 'fpt-software', is_verified: true, logo: null },
    skills: [{ id: 13, name: 'AWS' }, { id: 14, name: 'Azure' }, { id: 20, name: 'Git' }],
  },
  {
    id: 18,
    category_id: 1,
    title: 'Industrial SCADA & C# .NET Automation Engineer',
    slug: 'scada-dotnet-vungtau',
    job_type: 'full_time',
    location: 'Vung Tau',
    salary_min: 2200,
    salary_max: 3400,
    experience_level: 'Senior',
    created_at: new Date(Date.now() - 380000000).toISOString(),
    company: { name: 'PetroDigital Automation', slug: 'vng-corporation', is_verified: true, logo: null },
    skills: [{ id: 35, name: 'C#' }, { id: 34, name: '.NET' }, { id: 29, name: 'SQL' }, { id: 11, name: 'Docker' }],
  },
  {
    id: 19,
    category_id: 2,
    title: 'Database Administrator & PostgreSQL Data Engineer',
    slug: 'postgresql-data-engineer-vungtau',
    job_type: 'full_time',
    location: 'Vung Tau',
    salary_min: 2400,
    salary_max: 3600,
    experience_level: 'Senior',
    created_at: new Date(Date.now() - 410000000).toISOString(),
    company: { name: 'PetroDigital Automation', slug: 'vng-corporation', is_verified: true, logo: null },
    skills: [{ id: 16, name: 'PostgreSQL' }, { id: 29, name: 'SQL' }, { id: 15, name: 'GCP' }, { id: 6, name: 'Python' }],
  },
  {
    id: 20,
    category_id: 1,
    title: 'Smart Factory ERP & Java Spring Boot Developer',
    slug: 'smart-factory-erp-bienhoa',
    job_type: 'full_time',
    location: 'Bien Hoa',
    salary_min: 1900,
    salary_max: 3000,
    experience_level: 'Middle',
    created_at: new Date(Date.now() - 440000000).toISOString(),
    company: { name: 'Dong Nai Smart Tech', slug: 'techcorp-vietnam', is_verified: true, logo: null },
    skills: [{ id: 7, name: 'Java' }, { id: 33, name: 'Spring Boot' }, { id: 35, name: 'C#' }, { id: 29, name: 'SQL' }],
  },
  {
    id: 21,
    category_id: 1,
    title: 'High-Performance Systems Engineer (Rust / Go)',
    slug: 'high-perf-rust-go-vng',
    job_type: 'full_time',
    location: 'Ho Chi Minh City',
    salary_min: 3000,
    salary_max: 4800,
    experience_level: 'Lead / Principal',
    created_at: new Date(Date.now() - 470000000).toISOString(),
    company: { name: 'VNG Corporation', slug: 'vng-corporation', is_verified: true, logo: null },
    skills: [{ id: 37, name: 'Rust' }, { id: 8, name: 'Go' }, { id: 11, name: 'Docker' }, { id: 20, name: 'Git' }],
  },
  {
    id: 22,
    category_id: 8,
    title: 'Fintech Solutions & Core Banking Lead',
    slug: 'fintech-core-banking-momo',
    job_type: 'full_time',
    location: 'Ho Chi Minh City',
    salary_min: 2900,
    salary_max: 4500,
    experience_level: 'Senior',
    created_at: new Date(Date.now() - 500000000).toISOString(),
    company: { name: 'MoMo Payment', slug: 'momo-payment', is_verified: true, logo: null },
    skills: [{ id: 7, name: 'Java' }, { id: 33, name: 'Spring Boot' }, { id: 39, name: 'REST API' }, { id: 29, name: 'SQL' }, { id: 16, name: 'PostgreSQL' }],
  },
  {
    id: 23,
    category_id: 10,
    title: 'Senior IT Talent Acquisition Lead',
    slug: 'senior-it-talent-acquisition-navigos',
    job_type: 'full_time',
    location: 'Ho Chi Minh City',
    salary_min: 1600,
    salary_max: 2800,
    experience_level: 'Senior (5+ Years)',
    created_at: new Date(Date.now() - 100000000).toISOString(),
    company: { name: 'Navigos Search Vietnam', slug: 'navigos-search-vietnam', is_verified: true, logo: null },
    skills: [{ id: 41, name: 'Talent Acquisition' }, { id: 42, name: 'HR Management' }, { id: 22, name: 'Agile' }],
  },
  {
    id: 24,
    category_id: 10,
    title: 'HR Operations & People Experience Lead',
    slug: 'hr-operations-people-lead-techcorp',
    job_type: 'full_time',
    location: 'Ho Chi Minh City',
    salary_min: 1800,
    salary_max: 3000,
    experience_level: 'Middle / Senior',
    created_at: new Date(Date.now() - 150000000).toISOString(),
    company: { name: 'TechCorp Vietnam', slug: 'techcorp-vietnam', is_verified: true, logo: null },
    skills: [{ id: 42, name: 'HR Management' }, { id: 44, name: 'People Operations' }],
  },
  {
    id: 25,
    category_id: 10,
    title: 'Technical Project Manager & Agile Delivery Lead',
    slug: 'technical-project-manager-techcorp',
    job_type: 'full_time',
    location: 'Ho Chi Minh City',
    salary_min: 2000,
    salary_max: 3500,
    experience_level: 'Senior (5+ Years)',
    created_at: new Date(Date.now() - 180000000).toISOString(),
    company: { name: 'TechCorp Solutions', slug: 'techcorp-solutions', is_verified: true, logo: null },
    skills: [{ id: 22, name: 'Agile' }, { id: 23, name: 'Scrum' }],
  },
  {
    id: 26,
    category_id: 10,
    title: 'Executive Tech Recruiter & Headhunter',
    slug: 'executive-tech-recruiter-navigos',
    job_type: 'full_time',
    location: 'Hanoi',
    salary_min: 1800,
    salary_max: 3200,
    experience_level: 'Senior',
    created_at: new Date(Date.now() - 210000000).toISOString(),
    company: { name: 'Navigos Search Vietnam', slug: 'navigos-search-vietnam', is_verified: true, logo: null },
    skills: [{ id: 41, name: 'Talent Acquisition' }, { id: 43, name: 'Executive Search' }],
  },
  {
    id: 27,
    category_id: 9,
    title: 'Growth Marketing & Digital Acquisition Lead',
    slug: 'growth-marketing-manager-momo',
    job_type: 'full_time',
    location: 'Ho Chi Minh City',
    salary_min: 1600,
    salary_max: 3000,
    experience_level: 'Middle / Senior',
    created_at: new Date(Date.now() - 250000000).toISOString(),
    company: { name: 'MoMo Payment', slug: 'momo-payment', is_verified: true, logo: null },
    skills: [{ id: 29, name: 'SQL' }],
  },
  {
    id: 28,
    category_id: 5,
    title: 'QA & Test Automation Intern',
    slug: 'qa-test-automation-intern-katalon',
    job_type: 'internship',
    location: 'Ho Chi Minh City',
    salary_min: 350,
    salary_max: 650,
    experience_level: 'Entry Level',
    created_at: new Date(Date.now() - 43200000).toISOString(),
    company: { name: 'Katalon Vietnam', slug: 'katalon-vietnam', is_verified: true, logo: null },
    skills: [{ id: 1, name: 'JavaScript' }, { id: 7, name: 'Java' }, { id: 20, name: 'Git' }, { id: 21, name: 'CI/CD' }],
  },
  {
    id: 29,
    category_id: 5,
    title: 'Part-Time QA Automation & API Tester',
    slug: 'part-time-qa-automation-api-tester-katalon',
    job_type: 'part_time',
    location: 'Ho Chi Minh City',
    salary_min: 550,
    salary_max: 950,
    experience_level: '1-2 Years',
    created_at: new Date(Date.now() - 64800000).toISOString(),
    company: { name: 'Katalon Vietnam', slug: 'katalon-vietnam', is_verified: true, logo: null },
    skills: [{ id: 1, name: 'JavaScript' }, { id: 39, name: 'REST API' }, { id: 20, name: 'Git' }],
  },
  {
    id: 30,
    category_id: 1,
    title: 'Frontend Developer Intern (Vue.js / TypeScript)',
    slug: 'frontend-developer-intern-base-vn',
    job_type: 'internship',
    location: 'Hanoi',
    salary_min: 300,
    salary_max: 600,
    experience_level: 'Entry Level',
    created_at: new Date(Date.now() - 72000000).toISOString(),
    company: { name: 'Base.vn', slug: 'base-vn', is_verified: true, logo: null },
    skills: [{ id: 4, name: 'Vue.js' }, { id: 2, name: 'TypeScript' }, { id: 1, name: 'JavaScript' }, { id: 20, name: 'Git' }],
  },
  {
    id: 31,
    category_id: 1,
    title: 'Part-Time Backend Developer (PHP / Laravel)',
    slug: 'part-time-backend-developer-php-base-vn',
    job_type: 'part_time',
    location: 'Hanoi',
    salary_min: 600,
    salary_max: 1100,
    experience_level: '1-3 Years',
    created_at: new Date(Date.now() - 90000000).toISOString(),
    company: { name: 'Base.vn', slug: 'base-vn', is_verified: true, logo: null },
    skills: [{ id: 9, name: 'PHP' }, { id: 10, name: 'Laravel' }, { id: 17, name: 'MySQL' }, { id: 39, name: 'REST API' }],
  },
]

const locationOptions = computed(() => {
  return Array.from(new Set(masterStore.cities))
})

const hasActiveFilters = computed(() => {
  return !!(filters.value.keyword || filters.value.category_id || filters.value.location || filters.value.job_type || filters.value.salary_min || filters.value.skill_id)
})

function filterFallbackJobs() {
  let list = [...FALLBACK_DIRECTORY_JOBS]

  // 1. Keyword search
  if (filters.value.keyword) {
    const q = filters.value.keyword.toLowerCase().trim()
    list = list.filter(j => {
      if (j.title.toLowerCase().includes(q)) return true
      if (j.company?.name?.toLowerCase().includes(q)) return true
      if (j.location?.toLowerCase().includes(q)) return true
      if (j.job_type?.toLowerCase().includes(q)) return true
      if (j.skills?.some(s => s.name.toLowerCase().includes(q))) return true

      // Tech tags synonyms
      if ((q === 'frontend' || q === 'fe') && (j.title.toLowerCase().includes('frontend') || j.skills?.some(s => ['frontend', 'vue.js', 'react', 'javascript', 'typescript'].includes(s.name.toLowerCase())))) return true
      if ((q === 'backend' || q === 'be') && (j.title.toLowerCase().includes('backend') || j.skills?.some(s => ['backend', 'golang', 'go', 'laravel', 'php', 'c#', '.net', 'java', 'spring boot'].includes(s.name.toLowerCase())))) return true
      if ((q === 'design' || q === 'designer' || q === 'ui/ux') && (j.title.toLowerCase().includes('design') || j.skills?.some(s => ['design', 'figma', 'ui/ux'].includes(s.name.toLowerCase())))) return true
      if (q === 'remote' && (j.job_type === 'remote' || j.location.toLowerCase().includes('remote'))) return true
      if ((q === 'operations' || q === 'ops' || q === 'devops') && (j.title.toLowerCase().includes('operations') || j.title.toLowerCase().includes('devops') || j.skills?.some(s => ['operations', 'docker', 'ci/cd', 'aws', 'kubernetes', 'terraform'].includes(s.name.toLowerCase())))) return true

      return false
    })
  }

  // 2. Category filter
  if (filters.value.category_id) {
    list = list.filter(j => String(j.category_id) === String(filters.value.category_id))
  }

  // 3. Employment Type filter
  if (filters.value.job_type) {
    list = list.filter(j => j.job_type === filters.value.job_type)
  }

  // 4. Location filter
  if (filters.value.location) {
    const loc = filters.value.location.toLowerCase().trim()
    list = list.filter(j => {
      if (loc === 'remote') {
        return j.job_type === 'remote' || j.location.toLowerCase().includes('remote')
      }
      return j.location.toLowerCase().includes(loc)
    })
  }

  // 5. Tech Skill filter (by skill_id)
  if (filters.value.skill_id) {
    const selectedSkill = masterStore.skills.find(s => String(s.id) === String(filters.value.skill_id))
    const skillName = selectedSkill ? selectedSkill.name.toLowerCase() : ''
    list = list.filter(j => {
      // Direct ID match
      if (j.skills?.some(s => String(s.id) === String(filters.value.skill_id))) return true
      // Name match
      if (skillName && j.skills?.some(s => s.name.toLowerCase() === skillName || s.name.toLowerCase().includes(skillName) || skillName.includes(s.name.toLowerCase()))) return true
      // Synonyms and tech family associations
      if (skillName === 'c#' || skillName === '.net') {
        return j.skills?.some(s => ['c#', '.net'].includes(s.name.toLowerCase())) || j.title.toLowerCase().includes('c#') || j.title.toLowerCase().includes('.net')
      }
      if (skillName === 'javascript') {
        return j.skills?.some(s => ['javascript', 'typescript', 'vue.js', 'react', 'node.js'].includes(s.name.toLowerCase()))
      }
      if (skillName === 'python' || skillName === 'machine learning') {
        return j.skills?.some(s => ['python', 'machine learning', 'pytorch', 'tensorflow'].includes(s.name.toLowerCase()))
      }
      if (skillName === 'java' || skillName === 'spring boot') {
        return j.skills?.some(s => ['java', 'spring boot'].includes(s.name.toLowerCase()))
      }
      return false
    })
  }

  // 6. Minimum Salary filter
  if (filters.value.salary_min) {
    list = list.filter(j => (j.salary_max || j.salary_min || 0) >= Number(filters.value.salary_min))
  }

  return list
}

async function fetchJobs() {
  loading.value = true
  try {
    const params = {}
    Object.entries(filters.value).forEach(([key, val]) => {
      if (val) params[key] = val
    })
    const res = await api.get('/jobs', { params })
    const data = res.data.data
    const list = data.data || data || []
    if (list.length) {
      jobs.value = list
      pagination.value = {
        currentPage: data.current_page || 1,
        lastPage: data.last_page || 1,
        total: data.total || list.length,
      }
    } else {
      const fallbackMatches = filterFallbackJobs()
      jobs.value = fallbackMatches
      pagination.value = { currentPage: 1, lastPage: 1, total: fallbackMatches.length }
    }
  } catch (err) {
    console.warn('API get jobs error, filtering fallback jobs:', err)
    const fallbackMatches = filterFallbackJobs()
    jobs.value = fallbackMatches
    pagination.value = { currentPage: 1, lastPage: 1, total: fallbackMatches.length }
  } finally {
    loading.value = false
  }
}

function getCategoryName(id) {
  const c = masterStore.categories.find(item => String(item.id) === String(id))
  return c ? c.name : 'Category'
}

function getSkillName(id) {
  const s = masterStore.skills.find(item => String(item.id) === String(id))
  return s ? s.name : 'Skill'
}

function applyFilters() {
  filters.value.page = 1
  updateQueryAndFetch()
}

function clearFilters() {
  filters.value = { keyword: '', category_id: '', location: '', job_type: '', salary_min: '', skill_id: '', page: 1 }
  updateQueryAndFetch()
}

function removeFilter(key) {
  filters.value[key] = ''
  applyFilters()
}

function goToPage(page) {
  filters.value.page = page
  updateQueryAndFetch()
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

function updateQueryAndFetch() {
  const query = {}
  Object.entries(filters.value).forEach(([key, val]) => {
    if (val) query[key] = val
  })
  router.replace({ query })
  fetchJobs()
}

function formatJobType(type) {
  const map = { full_time: 'Full Time', part_time: 'Part Time', remote: 'Remote', internship: 'Internship' }
  return map[type] || type
}

function formatSalary(job) {
  if (!job.salary_min && !job.salary_max) return 'Negotiable'
  if (job.salary_min && job.salary_max) return `$${Number(job.salary_min).toLocaleString()} – $${Number(job.salary_max).toLocaleString()}`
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

onMounted(async () => {
  await masterStore.fetchMasterData()
  fetchJobs()
})

// Listen to route query updates
watch(() => route.query, (newQuery) => {
  filters.value.keyword = newQuery.keyword || ''
  filters.value.category_id = newQuery.category_id || ''
  filters.value.location = newQuery.location || ''
  filters.value.job_type = newQuery.job_type || ''
  filters.value.salary_min = newQuery.salary_min || ''
  filters.value.skill_id = newQuery.skill_id || ''
  filters.value.page = newQuery.page || 1
  fetchJobs()
})
</script>

<template>
  <div class="jobs-page py-4">
    <div class="container">

      <!-- Breadcrumbs & Editorial Header -->
      <div class="mb-4">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-2 small">
            <li class="breadcrumb-item"><router-link to="/" class="text-decoration-none">Home</router-link></li>
            <li class="breadcrumb-item active" aria-current="page">Jobs Directory</li>
          </ol>
        </nav>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 pb-3 border-bottom">
          <div>
            <h1 class="jobs-title-lg mb-1">Find your next engineering role</h1>
            <p class="jobs-subtitle mb-0">Direct access to verified tech teams — transparent compensation and direct contact.</p>
          </div>
          <div class="jobs-count-pill" v-if="!loading">
            <span class="count-num">{{ pagination.total || jobs.length }}</span> roles available
          </div>
        </div>

        <!-- Active filter chips row -->
        <div v-if="hasActiveFilters" class="d-flex align-items-center flex-wrap gap-2 mt-3 pt-1">
          <span class="text-muted small fw-semibold">Active filters:</span>
          <span v-if="filters.keyword" class="filter-chip">
            Keyword: {{ filters.keyword }}
            <i class="bi bi-x ms-1 cursor-pointer" @click="removeFilter('keyword')"></i>
          </span>
          <span v-if="filters.category_id" class="filter-chip">
            Category: {{ getCategoryName(filters.category_id) }}
            <i class="bi bi-x ms-1 cursor-pointer" @click="removeFilter('category_id')"></i>
          </span>
          <span v-if="filters.location" class="filter-chip">
            Location: {{ filters.location }}
            <i class="bi bi-x ms-1 cursor-pointer" @click="removeFilter('location')"></i>
          </span>
          <span v-if="filters.job_type" class="filter-chip">
            Type: {{ formatJobType(filters.job_type) }}
            <i class="bi bi-x ms-1 cursor-pointer" @click="removeFilter('job_type')"></i>
          </span>
          <span v-if="filters.skill_id" class="filter-chip">
            Skill: {{ getSkillName(filters.skill_id) }}
            <i class="bi bi-x ms-1 cursor-pointer" @click="removeFilter('skill_id')"></i>
          </span>
          <button class="btn btn-sm btn-link text-danger text-decoration-none p-0 ms-2" @click="clearFilters">
            Clear all
          </button>
        </div>
      </div>

      <div class="row g-4">
        <!-- Sidebar Filters -->
        <aside class="col-lg-3">
          <div class="card filter-sidebar-card p-3 shadow-none">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
              <span class="fw-bold fs-6 text-light d-flex align-items-center gap-2">
                <i class="bi bi-sliders2 text-primary"></i> Filter Openings
              </span>
              <button v-if="hasActiveFilters" class="btn btn-sm btn-link text-muted p-0 text-decoration-none small" @click="clearFilters">
                Reset
              </button>
            </div>

            <!-- Keyword Search -->
            <div class="filter-group mb-3">
              <label class="filter-label">Keyword</label>
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input
                  v-model="filters.keyword"
                  type="text"
                  class="form-control border-start-0"
                  placeholder="Title or skill..."
                  @keyup.enter="applyFilters"
                />
              </div>
            </div>

            <!-- Category -->
            <div class="filter-group mb-3">
              <label class="filter-label">Tech Category</label>
              <select v-model="filters.category_id" class="form-select form-select-sm" @change="applyFilters">
                <option value="">All Categories</option>
                <option v-for="c in masterStore.categories" :key="c.id" :value="c.id">{{ c.name }}</option>
              </select>
            </div>

            <!-- Location -->
            <div class="filter-group mb-3">
              <label class="filter-label">Location</label>
              <select v-model="filters.location" class="form-select form-select-sm" @change="applyFilters">
                <option value="">All Locations</option>
                <option v-for="city in locationOptions" :key="city" :value="city">{{ city }}</option>
              </select>
            </div>

            <!-- Job Type -->
            <div class="filter-group mb-3">
              <label class="filter-label">Employment Type</label>
              <div class="d-flex flex-column gap-1.5">
                <label
                  class="type-check-label d-flex align-items-center justify-content-between px-2.5 py-1.5 rounded-2"
                  :class="{ active: filters.job_type === '' }"
                >
                  <span class="small">All Types</span>
                  <span class="type-radio-custom">
                    <span v-if="filters.job_type === ''" class="type-radio-dot"></span>
                  </span>
                  <input type="radio" value="" v-model="filters.job_type" @change="applyFilters" class="visually-hidden" />
                </label>

                <label
                  class="type-check-label d-flex align-items-center justify-content-between px-2.5 py-1.5 rounded-2"
                  :class="{ active: filters.job_type === 'full_time' }"
                >
                  <span class="small">Full Time</span>
                  <span class="type-radio-custom">
                    <span v-if="filters.job_type === 'full_time'" class="type-radio-dot"></span>
                  </span>
                  <input type="radio" value="full_time" v-model="filters.job_type" @change="applyFilters" class="visually-hidden" />
                </label>

                <label
                  class="type-check-label d-flex align-items-center justify-content-between px-2.5 py-1.5 rounded-2"
                  :class="{ active: filters.job_type === 'remote' }"
                >
                  <span class="small">Remote</span>
                  <span class="type-radio-custom">
                    <span v-if="filters.job_type === 'remote'" class="type-radio-dot"></span>
                  </span>
                  <input type="radio" value="remote" v-model="filters.job_type" @change="applyFilters" class="visually-hidden" />
                </label>

                <label
                  class="type-check-label d-flex align-items-center justify-content-between px-2.5 py-1.5 rounded-2"
                  :class="{ active: filters.job_type === 'part_time' }"
                >
                  <span class="small">Part Time</span>
                  <span class="type-radio-custom">
                    <span v-if="filters.job_type === 'part_time'" class="type-radio-dot"></span>
                  </span>
                  <input type="radio" value="part_time" v-model="filters.job_type" @change="applyFilters" class="visually-hidden" />
                </label>

                <label
                  class="type-check-label d-flex align-items-center justify-content-between px-2.5 py-1.5 rounded-2"
                  :class="{ active: filters.job_type === 'internship' }"
                >
                  <span class="small">Internship</span>
                  <span class="type-radio-custom">
                    <span v-if="filters.job_type === 'internship'" class="type-radio-dot"></span>
                  </span>
                  <input type="radio" value="internship" v-model="filters.job_type" @change="applyFilters" class="visually-hidden" />
                </label>
              </div>
            </div>

            <!-- Skill Filter -->
            <div class="filter-group mb-3">
              <label class="filter-label">Tech Skill</label>
              <select v-model="filters.skill_id" class="form-select form-select-sm" @change="applyFilters">
                <option value="">Any Skill</option>
                <option v-for="s in masterStore.skills" :key="s.id" :value="s.id">{{ s.name }}</option>
              </select>
            </div>

            <!-- Min Salary -->
            <div class="filter-group mb-4">
              <label class="filter-label">Minimum Salary (USD)</label>
              <div class="input-group input-group-sm">
                <span class="input-group-text filter-addon">$</span>
                <input
                  v-model="filters.salary_min"
                  type="number"
                  class="form-control"
                  placeholder="e.g. 1000"
                  @keyup.enter="applyFilters"
                />
              </div>
            </div>

            <div class="d-grid gap-2">
              <button class="btn btn-primary btn-sm fw-semibold" @click="applyFilters">
                Apply Filters
              </button>
              <button v-if="hasActiveFilters" class="btn btn-light btn-sm border" @click="clearFilters">
                Reset All
              </button>
            </div>
          </div>
        </aside>

        <!-- Main Job Listings -->
        <main class="col-lg-9">
          <!-- Loading state -->
          <div v-if="loading" class="d-flex flex-column gap-3">
            <div v-for="n in 5" :key="n" class="card p-4 placeholder-glow border">
              <div class="d-flex gap-3 align-items-start">
                <span class="placeholder rounded" style="width:48px;height:48px;flex-shrink:0;"></span>
                <div class="flex-grow-1">
                  <span class="placeholder col-6 d-block mb-2 rounded"></span>
                  <span class="placeholder col-4 d-block mb-3 rounded"></span>
                  <div class="d-flex gap-2">
                    <span class="placeholder col-2 rounded-pill"></span>
                    <span class="placeholder col-2 rounded-pill"></span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Empty state -->
          <div v-else-if="jobs.length === 0" class="card empty-state-card text-center p-5">
            <div class="empty-icon-wrap mx-auto mb-3">
              <i class="bi bi-search text-muted fs-3"></i>
            </div>
            <h5 class="fw-bold mb-1">No matching opportunities found</h5>
            <p class="text-muted small mb-3">Try adjusting your filters, location, or search keywords to see more jobs.</p>
            <div>
              <button class="btn btn-outline-primary btn-sm px-3" @click="clearFilters">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Clear all filters
              </button>
            </div>
          </div>

          <!-- Job Cards List -->
          <div v-else class="d-flex flex-column gap-3">
            <div v-for="job in jobs" :key="job.id" class="job-item-card">
              <!-- Left accent bar -->
              <div class="job-item-accent" :class="'accent-' + (job.job_type || 'full_time')"></div>

              <div class="job-item-inner p-3 p-md-4">
                <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3">
                  <!-- Left: Logo + Details -->
                  <div class="d-flex align-items-start gap-3 flex-grow-1 overflow-hidden">
                    <img v-if="job.company?.logo" :src="job.company.logo" class="company-item-logo" :alt="job.company.name" @error="job.company.logo = null" />
                    <div class="company-item-fallback" v-else>
                      {{ (job.company?.name || 'C')[0].toUpperCase() }}
                    </div>

                    <div class="flex-grow-1 overflow-hidden">
                      <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <router-link :to="{ name: 'JobDetail', params: { slug: job.slug } }" class="job-item-title text-decoration-none">
                          {{ job.title }}
                        </router-link>
                        <span class="job-type-pill-sm" :class="'type-' + (job.job_type || 'full_time')">
                          {{ formatJobType(job.job_type) }}
                        </span>
                      </div>

                      <div class="d-flex align-items-center gap-2 small text-muted mb-2 flex-wrap">
                        <router-link :to="{ name: 'CompanyDetail', params: { slug: job.company?.slug } }" class="company-link text-decoration-none">
                          {{ job.company?.name }}
                        </router-link>
                        <span>&bull;</span>
                        <span><i class="bi bi-geo-alt"></i> {{ job.location }}</span>
                        <span v-if="job.experience_level">&bull;</span>
                        <span v-if="job.experience_level">{{ job.experience_level }}</span>
                      </div>

                      <!-- Skills tags -->
                      <div class="d-flex flex-wrap gap-1" v-if="job.skills?.length">
                        <span v-for="skill in job.skills.slice(0, 5)" :key="skill.id" class="skill-pill-sm">
                          {{ skill.name }}
                        </span>
                        <span v-if="job.skills.length > 5" class="text-muted small ps-1" style="font-size:0.7rem;">
                          +{{ job.skills.length - 5 }}
                        </span>
                      </div>
                    </div>
                  </div>

                  <!-- Right: Compensation + Action -->
                  <div class="text-md-end text-nowrap d-flex flex-row flex-md-column justify-content-between align-items-center align-items-md-end w-100 w-md-auto pt-2 pt-md-0 border-top border-md-0">
                    <div>
                      <div class="salary-label">Salary</div>
                      <div class="salary-amount">{{ formatSalary(job) }}</div>
                    </div>
                    <div class="text-muted small mt-md-1" style="font-size:0.75rem;">
                      {{ timeAgo(job.created_at) }}
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-md-2">
                      <button
                        class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-1"
                        :class="{ 'btn-warning border-warning text-dark': isJobSaved(job) }"
                        :title="isJobSaved(job) ? 'Saved' : 'Save Job'"
                        @click="toggleSaveJob(job)"
                      >
                        <i :class="isJobSaved(job) ? 'bi bi-bookmark-fill' : 'bi bi-bookmark'"></i>
                      </button>
                      <router-link :to="{ name: 'JobDetail', params: { slug: job.slug } }" class="job-view-btn">
                        View <i class="bi bi-arrow-right ms-1"></i>
                      </router-link>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Pagination -->
            <nav v-if="pagination.lastPage > 1" class="mt-4">
              <ul class="pagination justify-content-center">
                <li class="page-item" :class="{ disabled: pagination.currentPage <= 1 }">
                  <button class="page-link" @click="goToPage(pagination.currentPage - 1)">
                    <i class="bi bi-chevron-left"></i>
                  </button>
                </li>
                <li v-for="p in pagination.lastPage" :key="p" class="page-item" :class="{ active: p === pagination.currentPage }">
                  <button class="page-link" @click="goToPage(p)">{{ p }}</button>
                </li>
                <li class="page-item" :class="{ disabled: pagination.currentPage >= pagination.lastPage }">
                  <button class="page-link" @click="goToPage(pagination.currentPage + 1)">
                    <i class="bi bi-chevron-right"></i>
                  </button>
                </li>
              </ul>
            </nav>
          </div>
        </main>
      </div>

    </div>
  </div>
</template>

<style scoped>
.jobs-page {
  background-color: #ffffff;
  min-height: 80vh;
}

/* ── Editorial Header ─────────────────── */
.jobs-eyebrow {
  font-size: 0.75rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: #000000;
  margin-bottom: 0.35rem;
}
.jobs-title-lg {
  font-size: clamp(1.8rem, 3.2vw, 2.5rem);
  font-weight: 900;
  letter-spacing: -0.04em;
  color: #000000;
}
.jobs-subtitle {
  color: #555555;
  font-size: 1rem;
}
.jobs-count-pill {
  font-size: 0.85rem;
  font-weight: 700;
  color: #000000;
  background: #ffffff;
  border: 1.5px solid #000000;
  box-shadow: 2px 2px 0px #000000;
  padding: 0.4rem 0.9rem;
  border-radius: 8px;
  white-space: nowrap;
}
.count-num {
  font-weight: 900;
  color: #000000;
}

.filter-chip {
  display: inline-flex;
  align-items: center;
  font-size: 0.8rem;
  font-weight: 700;
  color: #000000;
  background-color: #E2FB46;
  border: 1.5px solid #000000;
  border-radius: 6px;
  padding: 0.25rem 0.65rem;
  box-shadow: 1px 1px 0px #000000;
}
.cursor-pointer { cursor: pointer; }

/* ── Filter Sidebar ───────────────────── */
.filter-sidebar-card {
  background-color: #ffffff;
  border: 1.5px solid #000000;
  border-radius: 12px;
  position: sticky;
  top: 80px;
  box-shadow: 3px 3px 0px #000000;
}
.filter-label {
  display: block;
  font-size: 0.75rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: #000000;
  margin-bottom: 0.35rem;
}
.filter-addon {
  background-color: #f3f4f6;
  border: 1.5px solid #000000;
  color: #000000;
  font-weight: 700;
}

.type-check-label {
  cursor: pointer;
  color: #18181b;
  background-color: #ffffff;
  transition: all 0.15s ease;
  border: 1.5px solid #e4e4e7;
  font-weight: 600;
  user-select: none;
}
.type-check-label:hover {
  background-color: #f4f4f5;
  border-color: #000000;
  color: #000000;
}
.type-check-label.active {
  background-color: #E2FB46;
  color: #000000;
  font-weight: 800;
  border: 1.5px solid #000000;
  box-shadow: 2px 2px 0px #000000;
}

.type-radio-custom {
  width: 16px;
  height: 16px;
  border-radius: 50%;
  border: 1.5px solid #71717a;
  background: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: all 0.15s ease;
}
.type-check-label:hover .type-radio-custom {
  border-color: #000000;
}
.type-check-label.active .type-radio-custom {
  background: #000000;
  border-color: #000000;
}
.type-radio-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: #E2FB46;
}

/* ── Job Items ────────────────────────── */
.job-item-card {
  background: #ffffff;
  border: 1.5px solid #000000;
  border-radius: 12px;
  position: relative;
  overflow: hidden;
  transition: all 0.18s ease;
  display: flex;
  box-shadow: 3px 3px 0px #000000;
}
.job-item-card:hover {
  transform: translate(-2px, -2px);
  box-shadow: 5px 5px 0px #000000;
}

/* Left accent bar */
.job-item-accent {
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 4px;
  background: #000000;
}
.accent-full_time  { background: #000000; }
.accent-remote     { background: #E2FB46; border-right: 1px solid #000000; }
.accent-internship { background: #f59e0b; }
.accent-part_time  { background: #8b5cf6; }

.job-item-inner {
  flex: 1;
  padding-left: 1.4rem !important;
}

.company-item-logo {
  width: 48px;
  height: 48px;
  object-fit: contain;
  border-radius: 8px;
  border: 1.5px solid #000000;
  background: #ffffff;
  flex-shrink: 0;
}
.company-item-fallback {
  width: 48px;
  height: 48px;
  border-radius: 8px;
  background: #000000;
  color: #E2FB46;
  font-weight: 900;
  font-size: 1.35rem;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  border: 1.5px solid #000000;
}

.job-item-title {
  font-size: 1.1rem;
  font-weight: 800;
  color: #000000;
  letter-spacing: -0.02em;
}
.job-item-title:hover {
  color: #555555;
}

.company-link {
  color: #555555;
  font-weight: 600;
}
.company-link:hover { color: #000000; }

.job-type-pill-sm {
  font-size: 0.72rem;
  font-weight: 700;
  padding: 0.2rem 0.55rem;
  border-radius: 6px;
  white-space: nowrap;
  border: 1px solid #000000;
}
.job-type-pill-sm.type-full_time { background: #000000; color: #ffffff; }
.job-type-pill-sm.type-remote    { background: #E2FB46; color: #000000; }
.job-type-pill-sm.type-internship{ background: #fffbeb; color: #b45309; }
.job-type-pill-sm.type-part_time { background: #f5f3ff; color: #6d28d9; }

.skill-pill-sm {
  font-size: 0.725rem;
  font-weight: 600;
  color: #000000;
  background-color: #f3f4f6;
  border: 1px solid #000000;
  border-radius: 5px;
  padding: 0.18rem 0.5rem;
}

.salary-label {
  font-size: 0.68rem;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: #888888;
  font-weight: 700;
}
.salary-amount {
  font-weight: 900;
  color: #000000;
  font-size: 0.95rem;
}

.job-view-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.3rem;
  font-size: 0.85rem;
  font-weight: 800;
  color: #000000;
  background: #ffffff;
  border: 1.5px solid #000000;
  border-radius: 6px;
  padding: 0.4rem 0.9rem;
  text-decoration: none;
  box-shadow: 2px 2px 0px #000000;
  transition: all 0.15s ease;
}
.job-view-btn:hover {
  background: #E2FB46;
  color: #000000;
  transform: translate(-1px, -1px);
  box-shadow: 3px 3px 0px #000000;
}

/* ── Empty State ──────────────────────── */
.empty-state-card {
  background: #ffffff;
  border: 1.5px solid #000000;
  border-radius: 12px;
  box-shadow: 3px 3px 0px #000000;
}
.empty-icon-wrap {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background-color: #f3f4f6;
  border: 1.5px solid #000000;
  display: flex;
  align-items: center;
  justify-content: center;
}
</style>
