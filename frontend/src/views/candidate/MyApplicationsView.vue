<template>
  <div class="my-applications-page py-4">
    <div class="container">
      <!-- Welcome Header Strip -->
      <div class="welcome-header-card p-4 mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
          <div class="d-flex align-items-center gap-3">
            <div class="header-avatar-circle">{{ userInitials }}</div>
            <div>
              <div class="d-flex align-items-center gap-2 mb-1">
                <h3 class="fw-bold mb-0 text-dark">Welcome back, {{ authStore.user?.name || 'Candidate' }}</h3>
                <span class="badge" style="background:#dcfce7;color:#15803d;border:1px solid #bbf7d0;font-size:0.7rem;font-weight:700;">Candidate</span>
              </div>
              <p class="mb-0 small text-muted">
                Track your active job applications, interview timelines, and direct recruiter feedback across all positions.
              </p>
            </div>
          </div>
          <div>
            <router-link to="/jobs" class="btn btn-primary btn-sm fw-semibold px-3 rounded-pill">
              <i class="bi bi-search me-1"></i>Find More Jobs
            </router-link>
          </div>
        </div>
      </div>

      <!-- Filters & Stats Bar -->
      <div class="card border-0 shadow-sm rounded-4 mb-4 p-3 bg-white">
        <div class="row g-2 align-items-center">
          <div class="col-md-4">
            <div class="input-group input-group-sm">
              <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-funnel"></i></span>
              <select v-model="filterStatus" class="form-select border-start-0">
                <option value="">All Application Stages ({{ applications.length }})</option>
                <option value="pending">Pending Review ({{ countByStatus('pending') }})</option>
                <option value="reviewed">Under Review ({{ countByStatus('reviewed') }})</option>
                <option value="interview">Interview Scheduled ({{ countByStatus('interview') }})</option>
                <option value="offered">Offer Received ({{ countByStatus('offered') }})</option>
                <option value="rejected">Not Selected ({{ countByStatus('rejected') }})</option>
              </select>
            </div>
          </div>
          <div class="col-md-5">
            <div class="input-group input-group-sm">
              <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
              <input v-model="searchKeyword" type="text" class="form-control border-start-0" placeholder="Search by job title or company..." />
              <button v-if="searchKeyword" class="btn btn-outline-secondary border-start-0" @click="searchKeyword = ''">
                <i class="bi bi-x"></i>
              </button>
            </div>
          </div>
          <div class="col-md-3 text-md-end">
            <span class="badge bg-light text-secondary border rounded-pill px-3 py-2 small">
              {{ filteredApplications.length }} application(s) found
            </span>
          </div>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-primary"></div>
        <p class="mt-2 text-muted small">Loading applications...</p>
      </div>

      <!-- Empty state -->
      <div v-else-if="filteredApplications.length === 0" class="card border-0 shadow-sm rounded-4 text-center py-5 px-3">
        <div class="empty-icon-circle mx-auto mb-3">
          <i class="bi bi-inbox text-secondary fs-2"></i>
        </div>
        <h5 class="fw-bold text-dark mb-1">No Applications Found</h5>
        <p class="text-muted small mb-3">You haven't submitted any applications matching this filter.</p>
        <div>
          <router-link to="/jobs" class="btn btn-primary rounded-pill px-4">Browse Active Jobs</router-link>
        </div>
      </div>

      <!-- Applications List with High-Craft ATS Progression Cards -->
      <div v-else class="d-flex flex-column gap-3 mb-4">
        <div
          v-for="app in filteredApplications"
          :key="app.id"
          class="card application-item-card border-0 shadow-sm rounded-4 p-4"
        >
          <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3 pb-3 border-bottom">
            <!-- Job & Company Meta -->
            <div class="d-flex align-items-start gap-3">
              <img
                v-if="app.job?.company?.logo"
                :src="app.job.company.logo"
                width="48" height="48"
                class="rounded-3 company-logo-thumb"
                :alt="app.job.company.name"
                @error="app.job.company.logo = null"
              />
              <div
                v-else
                class="avatar-initials-md"
                :style="{ background: avatarColor(app.job?.company?.name) }"
              >
                {{ (app.job?.company?.name || 'C')[0].toUpperCase() }}
              </div>

              <div>
                <h5 class="fw-bold text-dark mb-1">
                  <router-link :to="{ name: 'JobDetail', params: { slug: app.job?.slug } }" class="text-dark text-decoration-none hover-primary">
                    {{ app.job?.title || 'Technical Role' }}
                  </router-link>
                </h5>
                <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                  <strong class="text-dark">{{ app.job?.company?.name }}</strong>
                  <span>&bull;</span>
                  <span><i class="bi bi-geo-alt me-1"></i>{{ app.job?.location || 'Remote' }}</span>
                  <span>&bull;</span>
                  <span class="badge bg-light text-secondary border">{{ formatJobType(app.job?.job_type) }}</span>
                  <span>&bull;</span>
                  <span>Applied on {{ formatDate(app.created_at) }}</span>
                </div>
              </div>
            </div>

            <!-- Current Stage Badge & Actions -->
            <div class="d-flex align-items-center gap-2 align-self-start align-self-lg-center">
              <span :class="statusBadgeClass(app.status)" class="badge status-pill px-3 py-2 rounded-pill">
                <i :class="statusIcon(app.status)" class="me-1"></i>{{ capitalizeFirst(app.status) }}
              </span>
              <button class="btn btn-sm btn-outline-primary rounded-pill px-3" @click="viewDetail(app)">
                <i class="bi bi-eye me-1"></i>Details
              </button>
            </div>
          </div>

          <!-- 4-Stage ATS Visual Timeline Stepper -->
          <div class="pt-3">
            <div class="stepper-track d-flex justify-content-between position-relative">
              <div
                v-for="(st, idx) in pipelineSteps"
                :key="st.key"
                class="stepper-step text-center flex-fill position-relative"
                :class="getStepClass(app.status, st.key)"
              >
                <div class="stepper-dot mx-auto mb-1 d-flex align-items-center justify-content-center">
                  <i :class="st.icon"></i>
                </div>
                <div class="stepper-label small fw-semibold">{{ st.label }}</div>
                <div class="stepper-sub small text-muted d-none d-md-block">{{ st.desc }}</div>
              </div>
            </div>
          </div>

          <!-- Recruiter Note Callout if Present -->
          <div v-if="app.recruiter_note" class="alert alert-info border-info-subtle bg-info-subtle text-dark py-2 px-3 rounded-3 mt-3 mb-0 small">
            <i class="bi bi-chat-left-quote-fill text-primary me-2"></i>
            <strong>Message from Recruiter:</strong> {{ app.recruiter_note }}
          </div>
        </div>
      </div>

      <!-- Detail Modal -->
      <div class="modal fade" id="appDetailModal" tabindex="-1" ref="modalRef">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom pb-3">
              <div>
                <h5 class="modal-title fw-bold text-dark mb-0">Application Progress Details</h5>
                <p class="text-muted small mb-0">{{ selectedApp?.job?.title }} &bull; {{ selectedApp?.job?.company?.name }}</p>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" v-if="selectedApp">
              <div class="row g-3">
                <div class="col-md-6">
                  <p class="text-muted small mb-1">Target Position</p>
                  <p class="fw-semibold text-dark mb-0">{{ selectedApp.job?.title }}</p>
                </div>
                <div class="col-md-6">
                  <p class="text-muted small mb-1">Employer</p>
                  <p class="fw-semibold text-dark mb-0">{{ selectedApp.job?.company?.name }}</p>
                </div>
                <div class="col-md-6">
                  <p class="text-muted small mb-1">Application Date</p>
                  <p class="fw-semibold text-dark mb-0">{{ formatDate(selectedApp.created_at) }}</p>
                </div>
                <div class="col-md-6">
                  <p class="text-muted small mb-1">Current Status</p>
                  <span :class="statusBadgeClass(selectedApp.status)" class="badge status-pill px-3 py-2 rounded-pill">
                    <i :class="statusIcon(selectedApp.status)" class="me-1"></i>{{ capitalizeFirst(selectedApp.status) }}
                  </span>
                </div>
                <div class="col-12" v-if="selectedApp.cover_letter">
                  <p class="text-muted small mb-1">Submitted Cover Letter</p>
                  <div class="bg-light p-3 rounded-3 border small" style="white-space: pre-wrap; line-height: 1.6;">{{ selectedApp.cover_letter }}</div>
                </div>
                <div class="col-12" v-if="selectedApp.recruiter_note">
                  <p class="text-muted small mb-1">Recruiter Evaluation Note</p>
                  <div class="alert alert-info border-info-subtle bg-info-subtle text-dark p-3 rounded-3 mb-0 small" style="white-space: pre-wrap;">{{ selectedApp.recruiter_note }}</div>
                </div>
                <div class="col-12" v-if="selectedApp.cv_file_path">
                  <button type="button" @click="openCvModal(selectedApp)" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Inspect Attached CV
                  </button>
                </div>
              </div>
            </div>
            <div class="modal-footer border-top pt-3">
              <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Attached CV PDF Preview Modal -->
      <div class="modal fade" id="candidateCvModal" ref="cvModalRef" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 900px;">
          <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-pdf text-danger fs-5"></i>
                <h5 class="modal-title fw-bold mb-0">Attached Application Resume</h5>
              </div>
              <div class="d-flex align-items-center gap-2">
                <a v-if="cvBlobUrl" :href="cvBlobUrl" download="my-application-cv.pdf" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                  <i class="bi bi-download me-1"></i>Download
                </a>
                <button type="button" class="btn-close" data-bs-dismiss="modal" @click="closeCvModal"></button>
              </div>
            </div>
            <div class="modal-body p-0" style="height: 75vh; min-height: 500px; background: #525659;">
              <div v-if="cvLoading" class="d-flex flex-column align-items-center justify-content-center h-100 text-white gap-2">
                <div class="spinner-border text-light" role="status"></div>
                <span>Retrieving secure resume...</span>
              </div>
              <div v-else-if="cvError" class="d-flex flex-column align-items-center justify-content-center h-100 text-white gap-2 p-4 text-center">
                <i class="bi bi-exclamation-triangle fs-1 text-warning"></i>
                <p class="mb-0">{{ cvError }}</p>
              </div>
              <iframe v-else-if="cvBlobUrl" :src="cvBlobUrl" class="w-100 h-100 border-0" title="CV Preview"></iframe>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Modal } from 'bootstrap'
import { useAuthStore } from '@/stores/authStore'
import api from '@/services/api'

const authStore = useAuthStore()
const loading = ref(true)
const applications = ref([])
const filterStatus = ref('')
const searchKeyword = ref('')
const selectedApp = ref(null)
const modalRef = ref(null)
const cvModalRef = ref(null)
let bsModal = null
let bsCvModal = null

const cvBlobUrl = ref(null)
const cvLoading = ref(false)
const cvError = ref('')

async function openCvModal(app) {
  cvLoading.value = true
  cvError.value = ''
  if (cvBlobUrl.value) {
    URL.revokeObjectURL(cvBlobUrl.value)
    cvBlobUrl.value = null
  }

  if (!bsCvModal && cvModalRef.value) {
    bsCvModal = new Modal(cvModalRef.value)
    cvModalRef.value.addEventListener('hidden.bs.modal', closeCvModal)
  }
  bsCvModal?.show()

  try {
    let endpoint = `/candidate/applications/${app.id}/cv`
    if (app.cv_file_path && app.cv_file_path.includes('/api/')) {
      endpoint = app.cv_file_path.substring(app.cv_file_path.indexOf('/api/') + 4)
    }
    const res = await api.get(endpoint, { responseType: 'blob' })
    const blob = new Blob([res.data], { type: 'application/pdf' })
    cvBlobUrl.value = URL.createObjectURL(blob)
  } catch (err) {
    cvError.value = err.response?.status === 404
      ? 'The requested CV file could not be found on storage.'
      : 'Failed to securely load the CV document. Please verify your permissions.'
  } finally {
    cvLoading.value = false
  }
}

function closeCvModal() {
  if (cvBlobUrl.value) {
    URL.revokeObjectURL(cvBlobUrl.value)
    cvBlobUrl.value = null
  }
}

onUnmounted(() => {
  closeCvModal()
})

const pipelineSteps = [
  { key: 'pending', label: '1. Applied', desc: 'Application received', icon: 'bi-send-check' },
  { key: 'reviewed', label: '2. Reviewing', desc: 'Resume screened', icon: 'bi-file-earmark-person' },
  { key: 'interview', label: '3. Interview', desc: 'Technical conversation', icon: 'bi-calendar-event' },
  { key: 'offered', label: '4. Decision', desc: 'Offer or final stage', icon: 'bi-trophy' },
]

const userInitials = computed(() => {
  const name = authStore.user?.name || 'Candidate'
  const parts = name.trim().split(' ')
  if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase()
  return name.slice(0, 2).toUpperCase()
})

function countByStatus(st) {
  return applications.value.filter(a => a.status === st).length
}

onMounted(async () => {
  try {
    const res = await api.get('/candidate/applications')
    applications.value = res.data.data || []
  } catch {
    applications.value = []
  } finally {
    loading.value = false
  }
})

const filteredApplications = computed(() => {
  return applications.value.filter(app => {
    const matchStatus = !filterStatus.value || app.status === filterStatus.value
    const kw = searchKeyword.value.toLowerCase().trim()
    const matchKw = !kw ||
      app.job?.title?.toLowerCase().includes(kw) ||
      app.job?.company?.name?.toLowerCase().includes(kw)
    return matchStatus && matchKw
  })
})

function viewDetail(app) {
  selectedApp.value = app
  if (!bsModal) bsModal = new Modal(modalRef.value)
  bsModal.show()
}

function getStepClass(currentStatus, stepKey) {
  const order = ['pending', 'reviewed', 'interview', 'offered']
  const currentIdx = order.indexOf(currentStatus)

  if (currentStatus === 'rejected') {
    if (stepKey === 'pending') return 'step-completed'
    return 'step-rejected'
  }

  const stepIdx = order.indexOf(stepKey)
  if (stepIdx < currentIdx) return 'step-completed'
  if (stepIdx === currentIdx) return 'step-active'
  return 'step-pending'
}

function statusBadgeClass(status) {
  const map = {
    pending: 'badge-status-pending',
    reviewed: 'badge-status-reviewed',
    interview: 'badge-status-interview',
    offered: 'badge-status-offered',
    rejected: 'badge-status-rejected',
  }
  return map[status] || 'badge-status-default'
}

function statusIcon(status) {
  const map = {
    pending: 'bi-hourglass-split',
    reviewed: 'bi-file-earmark-check',
    interview: 'bi-calendar-event',
    offered: 'bi-trophy',
    rejected: 'bi-x-circle',
  }
  return map[status] || 'bi-circle'
}

function capitalizeFirst(str) {
  return str ? str.charAt(0).toUpperCase() + str.slice(1) : ''
}

function formatJobType(t) {
  const map = { full_time: 'Full-time', part_time: 'Part-time', remote: 'Remote', internship: 'Internship' }
  return map[t] || (t ? t.replace('_', '-') : 'Full-time')
}

function formatDate(d) {
  if (!d) return ''
  return new Date(d).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}

function avatarColor(name) {
  if (!name) return '#4f46e5'
  const colors = ['#4f46e5', '#0284c7', '#059669', '#d97706', '#dc2626', '#7c3aed', '#db2777', '#0d9488']
  let hash = 0
  for (let i = 0; i < name.length; i++) hash = name.charCodeAt(i) + ((hash << 5) - hash)
  return colors[Math.abs(hash) % colors.length]
}
</script>

<style scoped>
.my-applications-page {
  min-height: 80vh;
}

.welcome-header-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 1rem;
}

.header-avatar-circle {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: #eff6ff;
  color: #2563eb;
  font-weight: 700;
  font-size: 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid #bfdbfe;
  flex-shrink: 0;
}

.company-logo-thumb {
  object-fit: cover;
  border: 1px solid #e2e8f0;
  flex-shrink: 0;
}

.avatar-initials-md {
  width: 48px;
  height: 48px;
  border-radius: 0.75rem;
  color: #ffffff;
  font-weight: 700;
  font-size: 1.1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.application-item-card {
  background: #ffffff;
  border: 1px solid #e2e8f0 !important;
  transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.application-item-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05) !important;
}

.hover-primary:hover {
  color: #4f46e5 !important;
}

/* Stepper Track */
.stepper-track {
  gap: 8px;
}

.stepper-step {
  position: relative;
}

.stepper-step:not(:last-child)::after {
  content: '';
  position: absolute;
  top: 16px;
  left: 60%;
  width: 80%;
  height: 2px;
  background-color: #e2e8f0;
  z-index: 1;
}

.stepper-dot {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  font-size: 0.85rem;
  position: relative;
  z-index: 2;
  transition: all 0.2s ease;
}

/* Stepper States */
.step-pending .stepper-dot {
  background-color: #f1f5f9;
  color: #94a3b8;
  border: 2px solid #e2e8f0;
}
.step-pending .stepper-label {
  color: #94a3b8;
}

.step-active .stepper-dot {
  background-color: #4f46e5;
  color: #ffffff;
  border: 2px solid #4f46e5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
}
.step-active .stepper-label {
  color: #4f46e5;
  font-weight: 700;
}

.step-completed .stepper-dot {
  background-color: #dcfce7;
  color: #16a34a;
  border: 2px solid #86efac;
}
.step-completed:not(:last-child)::after {
  background-color: #86efac;
}
.step-completed .stepper-label {
  color: #15803d;
}

.step-rejected .stepper-dot {
  background-color: #fee2e2;
  color: #dc2626;
  border: 2px solid #fca5a5;
}
.step-rejected .stepper-label {
  color: #dc2626;
}

/* Badges */
.badge-status-pending {
  background-color: #fef3c7;
  color: #92400e;
  border: 1px solid #fde68a;
}
.badge-status-reviewed {
  background-color: #e0f2fe;
  color: #0369a1;
  border: 1px solid #bae6fd;
}
.badge-status-interview {
  background-color: #ede9fe;
  color: #5b21b6;
  border: 1px solid #ddd6fe;
}
.badge-status-offered {
  background-color: #dcfce7;
  color: #15803d;
  border: 1px solid #bbf7d0;
}
.badge-status-rejected {
  background-color: #fee2e2;
  color: #991b1b;
  border: 1px solid #fecaca;
}
.badge-status-default {
  background-color: #f1f5f9;
  color: #475569;
  border: 1px solid #cbd5e1;
}

.status-pill {
  font-weight: 600;
  font-size: 0.75rem;
}

.empty-icon-circle {
  width: 64px;
  height: 64px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.05);
  display: flex;
  align-items: center;
  justify-content: center;
}
</style>
