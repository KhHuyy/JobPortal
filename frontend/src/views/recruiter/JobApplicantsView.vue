<template>
  <div class="ats-pipeline-page py-4">
    <div class="container">
      <!-- Breadcrumb & Back -->
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
          <router-link to="/recruiter/jobs" class="btn btn-sm btn-outline-secondary rounded-pill px-3 back-btn">
            <i class="bi bi-arrow-left me-1"></i>Back to My Jobs
          </router-link>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="badge ats-mode-badge px-3 py-2">
            <i class="bi bi-kanban me-1"></i>ATS Pipeline Mode: Operate
          </span>
        </div>
      </div>

      <!-- Header Banner -->
      <div class="ats-header-card p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
          <div>
            <div class="d-flex align-items-center gap-2 mb-1">
              <span class="badge bg-primary-subtle text-primary border border-primary-subtle text-uppercase fw-bold px-2 py-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">
                Hiring Workspace
              </span>
              <span class="text-muted small">&bull; Job #{{ jobId }}</span>
            </div>
            <h2 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2 flex-wrap">
              <i class="bi bi-people-fill text-primary"></i>
              <span>{{ jobTitle || 'Software Engineering Role' }}</span>
            </h2>
            <p class="text-muted small mb-0">
              Manage candidate workflow, inspect resumes, record evaluation notes, and advance applicants through the 5-stage ATS pipeline.
            </p>
          </div>
          <div class="d-flex align-items-center gap-2">
            <div class="btn-group p-1 bg-light rounded-pill border" role="group">
              <button
                type="button"
                class="btn btn-sm rounded-pill px-3"
                :class="viewMode === 'table' ? 'btn-white shadow-sm fw-bold text-dark' : 'text-muted border-0'"
                @click="viewMode = 'table'"
              >
                <i class="bi bi-table me-1"></i>Table
              </button>
              <button
                type="button"
                class="btn btn-sm rounded-pill px-3"
                :class="viewMode === 'cards' ? 'btn-white shadow-sm fw-bold text-dark' : 'text-muted border-0'"
                @click="viewMode = 'cards'"
              >
                <i class="bi bi-grid-fill me-1"></i>Cards
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Bento ATS Stage Summary Cards -->
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-2" v-for="stage in stageMetrics" :key="stage.key">
          <div
            class="card stage-kpi-card h-100 p-3"
            :class="{ 'stage-kpi-active': filterStatus === stage.key }"
            @click="filterStatus = (filterStatus === stage.key ? '' : stage.key)"
            role="button"
          >
            <div class="d-flex justify-content-between align-items-start mb-2">
              <span class="badge stage-pill-badge" :style="{ background: stage.bg, color: stage.color, borderColor: stage.border }">
                <i :class="stage.icon" class="me-1"></i>{{ stage.label }}
              </span>
            </div>
            <div class="d-flex align-items-baseline gap-2">
              <h3 class="fw-bold mb-0 text-dark">{{ stage.count }}</h3>
              <small class="text-muted">{{ stage.pct }}%</small>
            </div>
            <div class="progress mt-2" style="height: 4px; background: #e2e8f0;">
              <div class="progress-bar" :style="{ width: stage.pct + '%', backgroundColor: stage.color }"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Filter & Search Toolbar -->
      <div class="card ats-toolbar-card border-0 shadow-sm rounded-4 p-3 mb-4">
        <div class="row g-2 align-items-center">
          <div class="col-md-4">
            <div class="input-group input-group-sm">
              <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="bi bi-funnel"></i>
              </span>
              <select v-model="filterStatus" class="form-select border-start-0">
                <option value="">All ATS Stages ({{ applications.length }})</option>
                <option value="pending">Pending ({{ countByStatus('pending') }})</option>
                <option value="reviewed">Reviewed ({{ countByStatus('reviewed') }})</option>
                <option value="interview">Interview ({{ countByStatus('interview') }})</option>
                <option value="offered">Offered ({{ countByStatus('offered') }})</option>
                <option value="rejected">Rejected ({{ countByStatus('rejected') }})</option>
              </select>
            </div>
          </div>
          <div class="col-md-5">
            <div class="input-group input-group-sm">
              <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="bi bi-search"></i>
              </span>
              <input
                v-model="searchKeyword"
                type="text"
                class="form-control border-start-0"
                placeholder="Search candidates by name, email, or skill..."
              />
              <button v-if="searchKeyword" class="btn btn-outline-secondary border-start-0" @click="searchKeyword = ''">
                <i class="bi bi-x"></i>
              </button>
            </div>
          </div>
          <div class="col-md-3 text-md-end">
            <span class="text-muted small">
              Showing <strong>{{ filteredApps.length }}</strong> of <strong>{{ applications.length }}</strong> applicants
            </span>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Loading applications...</span>
        </div>
        <p class="text-muted small mt-2">Loading ATS pipeline data...</p>
      </div>

      <!-- Empty State -->
      <div v-else-if="filteredApps.length === 0" class="card border-0 shadow-sm rounded-4 text-center py-5 px-3">
        <div class="empty-icon-circle mx-auto mb-3">
          <i class="bi bi-inbox text-secondary fs-2"></i>
        </div>
        <h5 class="fw-bold text-dark mb-1">No Candidate Applications Found</h5>
        <p class="text-muted small mb-3" style="max-width: 420px; margin: 0 auto;">
          {{ searchKeyword || filterStatus ? 'No candidates match your current search criteria. Try clearing the filter or searching with different terms.' : 'There are currently no applications for this role.' }}
        </p>
        <div>
          <button v-if="searchKeyword || filterStatus" class="btn btn-sm btn-outline-primary rounded-pill px-3" @click="resetFilters">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filters
          </button>
        </div>
      </div>

      <!-- TABLE VIEW -->
      <div v-else-if="viewMode === 'table'" class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 ats-table">
            <thead>
              <tr>
                <th class="ps-4">Candidate</th>
                <th>Experience & Education</th>
                <th>Applied Date</th>
                <th>Pipeline Stage</th>
                <th>Resume</th>
                <th class="pe-4 text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="app in filteredApps" :key="app.id" class="candidate-table-row">
                <!-- Candidate Info -->
                <td class="ps-4 py-3">
                  <div class="d-flex align-items-center gap-3">
                    <template v-if="app.candidate?.avatar">
                      <img :src="app.candidate.avatar" class="rounded-circle candidate-avatar" width="40" height="40" :alt="app.candidate.name" />
                    </template>
                    <div
                      v-else
                      class="rounded-circle candidate-avatar-initials d-flex align-items-center justify-content-center text-white fw-bold"
                      :style="{ background: avatarColor(app.candidate?.name) }"
                    >
                      {{ (app.candidate?.name || '?')[0].toUpperCase() }}
                    </div>
                    <div>
                      <div class="fw-bold text-dark candidate-name">{{ app.candidate?.name || 'Candidate' }}</div>
                      <div class="text-muted small d-flex align-items-center gap-2">
                        <span><i class="bi bi-envelope me-1"></i>{{ app.candidate?.email }}</span>
                        <span v-if="app.candidate?.phone">&bull; <i class="bi bi-telephone me-1"></i>{{ app.candidate?.phone }}</span>
                      </div>
                    </div>
                  </div>
                </td>

                <!-- Experience & Skills -->
                <td>
                  <div class="small text-dark fw-medium">
                    <span v-if="app.candidate?.profile?.experience_years !== undefined">
                      {{ app.candidate.profile.experience_years }} yr{{ app.candidate.profile.experience_years !== 1 ? 's' : '' }} exp
                    </span>
                    <span v-else class="text-muted">Not specified</span>
                  </div>
                  <div class="text-muted small text-truncate" style="max-width: 220px;" :title="app.candidate?.profile?.skills_text || ''">
                    {{ app.candidate?.profile?.skills_text || 'General Engineering' }}
                  </div>
                </td>

                <!-- Applied Date -->
                <td>
                  <span class="text-muted small">
                    <i class="bi bi-calendar3 me-1"></i>{{ formatDate(app.created_at) }}
                  </span>
                </td>

                <!-- Stage Badge -->
                <td>
                  <span :class="statusBadgeClass(app.status)" class="badge status-badge px-3 py-2 rounded-pill">
                    <i :class="statusIcon(app.status)" class="me-1"></i>{{ capitalizeFirst(app.status) }}
                  </span>
                  <div v-if="app.recruiter_note" class="note-pill mt-1" :title="app.recruiter_note">
                    <i class="bi bi-chat-left-text-fill text-primary me-1"></i><span class="text-truncate d-inline-block" style="max-width: 140px; vertical-align: bottom;">{{ app.recruiter_note }}</span>
                  </div>
                </td>

                <!-- Resume Link -->
                <td>
                  <button
                    v-if="app.cv_file_path || app.candidate?.profile?.default_cv_path"
                    type="button"
                    class="btn btn-sm btn-outline-primary rounded-pill px-3"
                    title="Open PDF Resume"
                    @click="openCvModal(app)"
                  >
                    <i class="bi bi-file-earmark-pdf me-1"></i>View CV
                  </button>
                  <span v-else class="text-muted small">None attached</span>
                </td>

                <!-- Actions -->
                <td class="pe-4 text-end">
                  <div class="d-inline-flex gap-1">
                    <button
                      class="btn btn-sm btn-outline-secondary rounded-pill px-2"
                      @click="viewCoverLetter(app)"
                      title="Inspect Cover Letter"
                      :disabled="!app.cover_letter"
                    >
                      <i class="bi bi-file-text me-1"></i>Letter
                    </button>
                    <button
                      class="btn btn-sm btn-primary rounded-pill px-3"
                      @click="openStatusModal(app)"
                      title="Advance or Change Stage"
                    >
                      <i class="bi bi-arrow-right-circle me-1"></i>Stage
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- CARDS VIEW (Kanban-Style Scannable Candidate Cards) -->
      <div v-else class="row g-3 mb-4">
        <div class="col-md-6 col-lg-4" v-for="app in filteredApps" :key="app.id">
          <div class="card candidate-kanban-card h-100 p-4 border-0 shadow-sm rounded-4">
            <!-- Card Header -->
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
              <div class="d-flex align-items-center gap-2">
                <template v-if="app.candidate?.avatar">
                  <img :src="app.candidate.avatar" class="rounded-circle candidate-avatar" width="44" height="44" :alt="app.candidate.name" />
                </template>
                <div
                  v-else
                  class="rounded-circle candidate-avatar-initials d-flex align-items-center justify-content-center text-white fw-bold"
                  :style="{ background: avatarColor(app.candidate?.name), width: '44px', height: '44px' }"
                >
                  {{ (app.candidate?.name || '?')[0].toUpperCase() }}
                </div>
                <div>
                  <h6 class="fw-bold text-dark mb-0 candidate-name">{{ app.candidate?.name || 'Candidate' }}</h6>
                  <span class="text-muted small">{{ app.candidate?.email }}</span>
                </div>
              </div>
              <span :class="statusBadgeClass(app.status)" class="badge status-badge px-2 py-1 rounded-pill">
                {{ capitalizeFirst(app.status) }}
              </span>
            </div>

            <!-- Profile Highlights -->
            <div class="candidate-meta p-2 rounded-3 bg-light mb-3">
              <div class="d-flex justify-content-between text-muted small mb-1">
                <span><i class="bi bi-briefcase me-1"></i>Experience</span>
                <strong class="text-dark">{{ app.candidate?.profile?.experience_years ? app.candidate.profile.experience_years + ' Years' : 'Entry Level' }}</strong>
              </div>
              <div class="d-flex justify-content-between text-muted small mb-1">
                <span><i class="bi bi-clock me-1"></i>Applied</span>
                <span>{{ formatDate(app.created_at) }}</span>
              </div>
              <div v-if="app.candidate?.phone" class="d-flex justify-content-between text-muted small">
                <span><i class="bi bi-telephone me-1"></i>Phone</span>
                <span>{{ app.candidate.phone }}</span>
              </div>
            </div>

            <!-- Skills Chips -->
            <div class="mb-3" v-if="app.candidate?.profile?.skills_text">
              <div class="d-flex flex-wrap gap-1">
                <span
                  v-for="(skill, sIdx) in app.candidate.profile.skills_text.split(',').slice(0, 4)"
                  :key="sIdx"
                  class="badge bg-white text-secondary border skill-chip"
                >
                  {{ skill.trim() }}
                </span>
              </div>
            </div>

            <!-- Recruiter Note Box -->
            <div v-if="app.recruiter_note" class="alert alert-warning py-2 px-3 small rounded-3 mb-3">
              <i class="bi bi-chat-quote-fill me-1"></i><strong>Internal Note:</strong> {{ app.recruiter_note }}
            </div>

            <!-- Card Actions -->
            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
              <div>
                <button
                  v-if="app.cv_file_path || app.candidate?.profile?.default_cv_path"
                  type="button"
                  class="btn btn-sm btn-outline-primary rounded-pill px-3"
                  @click="openCvModal(app)"
                >
                  <i class="bi bi-file-earmark-pdf me-1"></i>View CV
                </button>
                <span v-else class="text-muted small">No CV</span>
              </div>

              <div class="d-flex gap-1">
                <button
                  v-if="app.cover_letter"
                  class="btn btn-sm btn-outline-secondary rounded-pill px-2"
                  @click="viewCoverLetter(app)"
                  title="Cover Letter"
                >
                  <i class="bi bi-chat-text"></i>
                </button>
                <button
                  class="btn btn-sm btn-primary rounded-pill px-3"
                  @click="openStatusModal(app)"
                >
                  Advance Stage
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Cover Letter Modal -->
      <div class="modal fade" id="coverLetterModal" tabindex="-1" ref="coverLetterModalRef">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom pb-3">
              <div>
                <h5 class="modal-title fw-bold text-light mb-0">Cover Letter</h5>
                <p class="text-muted small mb-0">Submitted by {{ selectedApp?.candidate?.name }} ({{ selectedApp?.candidate?.email }})</p>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
              <div class="p-4 rounded-3 border bg-dark text-light" style="white-space: pre-wrap; line-height: 1.6; font-size: 0.95rem;">
                {{ selectedApp?.cover_letter || 'No cover letter was submitted with this application.' }}
              </div>
            </div>
            <div class="modal-footer border-top pt-3">
              <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Status Update Modal -->
      <div class="modal fade" id="statusModal" tabindex="-1" ref="statusModalRef">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom pb-3">
              <div>
                <h5 class="modal-title fw-bold text-dark mb-0">Advance Candidate Pipeline</h5>
                <p class="text-muted small mb-0">Candidate: <strong>{{ selectedApp?.candidate?.name }}</strong></p>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
              <div v-if="statusError" class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ statusError }}
              </div>

              <!-- Pipeline Visual Indicator in Modal -->
              <div class="stage-stepper-preview p-3 rounded-3 bg-light mb-4">
                <div class="small fw-semibold text-muted text-uppercase mb-2" style="font-size: 0.7rem;">Target Stage</div>
                <div class="row g-2 text-center">
                  <div
                    v-for="stg in ['reviewed', 'interview', 'offered', 'rejected']"
                    :key="stg"
                    class="col-3"
                  >
                    <div
                      class="stage-select-box p-2 rounded-3 border"
                      :class="{ 'stage-select-active': newStatus === stg }"
                      @click="newStatus = stg"
                      role="button"
                    >
                      <i :class="statusIcon(stg)" class="d-block mb-1"></i>
                      <span class="small fw-bold text-capitalize" style="font-size: 0.75rem;">{{ stg }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label fw-bold text-dark small">Pipeline Stage</label>
                <select v-model="newStatus" class="form-select">
                  <option value="reviewed">1. Reviewed (Resume Screened)</option>
                  <option value="interview">2. Interview (Technical / HR Scheduled)</option>
                  <option value="offered">3. Offered (Official Offer Extended)</option>
                  <option value="rejected">4. Rejected (Disqualified / Not a fit)</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label fw-bold text-dark small">Internal Recruiter Note <span class="text-muted fw-normal">(Optional)</span></label>
                <textarea
                  v-model="recruiterNote"
                  class="form-control"
                  rows="3"
                  placeholder="Record assessment notes, interview feedback, or salary expectations..."
                ></textarea>
                <div class="form-text small">This note is recorded in the ATS record for future hiring review.</div>
              </div>
            </div>
            <div class="modal-footer border-top pt-3">
              <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" @click="submitStatusUpdate" :disabled="statusSaving">
                <span v-if="statusSaving" class="spinner-border spinner-border-sm me-2"></span>
                Save Stage Update
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- CV PDF Preview Modal -->
    <div class="modal fade" id="cvPreviewModal" ref="cvModalRef" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 900px;">
        <div class="modal-content rounded-4 border-0 shadow">
          <div class="modal-header border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-file-earmark-pdf text-danger fs-5"></i>
              <h5 class="modal-title fw-bold mb-0">Candidate Resume Preview</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
              <a v-if="cvBlobUrl" :href="cvBlobUrl" download="resume.pdf" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                <i class="bi bi-download me-1"></i>Download
              </a>
              <button type="button" class="btn-close" data-bs-dismiss="modal" @click="closeCvModal"></button>
            </div>
          </div>
          <div class="modal-body p-0" style="height: 75vh; min-height: 500px; background: #525659;">
            <div v-if="cvLoading" class="d-flex flex-column align-items-center justify-content-center h-100 text-white gap-2">
              <div class="spinner-border text-light" role="status"></div>
              <span>Loading secure resume...</span>
            </div>
            <div v-else-if="cvError" class="d-flex flex-column align-items-center justify-content-center h-100 text-white gap-2 p-4 text-center">
              <i class="bi bi-exclamation-triangle fs-1 text-warning"></i>
              <p class="mb-0">{{ cvError }}</p>
            </div>
            <iframe v-else-if="cvBlobUrl" :src="cvBlobUrl" class="w-100 h-100 border-0" title="PDF Viewer"></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRoute } from 'vue-router'
import { Modal } from 'bootstrap'
import api from '@/services/api'

const route = useRoute()
const jobId = route.params.id

const loading = ref(true)
const applications = ref([])
const jobTitle = ref('')
const filterStatus = ref('')
const searchKeyword = ref('')
const viewMode = ref('table') // 'table' or 'cards'
const selectedApp = ref(null)

const coverLetterModalRef = ref(null)
const statusModalRef = ref(null)
const cvModalRef = ref(null)
let bsCoverModal = null
let bsStatusModal = null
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
    let endpoint = `/recruiter/applications/${app.id}/cv`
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

const newStatus = ref('reviewed')
const recruiterNote = ref('')
const statusSaving = ref(false)
const statusError = ref('')

// Fallback high-fidelity applications for ATS demonstration
const FALLBACK_APPLICATIONS = [
  {
    id: 101,
    status: 'pending',
    cover_letter: 'Dear Hiring Team,\n\nI am deeply excited to apply for this engineering role at your organization. Having spent 4 years building reactive, high-scale web platforms with Vue.js, Laravel, and MySQL, I have solved complex data synchronization and application tracking bottlenecks. I welcome the opportunity to discuss how my technical expertise aligns with your team vision.\n\nSincerely,\nJohn Doe',
    recruiter_note: '',
    cv_file_path: 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
    created_at: new Date(Date.now() - 2 * 86400000).toISOString(),
    candidate: {
      id: 1,
      name: 'John Doe',
      email: 'john.doe@gmail.com',
      phone: '+84-900-200-001',
      avatar: null,
      profile: {
        experience_years: 4,
        skills_text: 'PHP, Laravel, Vue.js, MySQL, Docker, REST API',
      },
    },
  },
  {
    id: 102,
    status: 'interview',
    cover_letter: 'Hello,\n\nI specialize in distributed systems and cloud infrastructure. Over 6 years in Python and Kubernetes architectures, I have helped engineering teams achieve 99.99% reliability. Looking forward to speaking with the team.',
    recruiter_note: 'Passed initial coding round with 92/100. Scheduled technical panel interview for Thursday at 2:00 PM.',
    cv_file_path: 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
    created_at: new Date(Date.now() - 5 * 86400000).toISOString(),
    candidate: {
      id: 2,
      name: 'Alex Nguyen',
      email: 'alex.nguyen@gmail.com',
      phone: '+84-939-555-1234',
      avatar: null,
      profile: {
        experience_years: 6,
        skills_text: 'Python, Django, Docker, Kubernetes, AWS, PostgreSQL',
      },
    },
  },
  {
    id: 103,
    status: 'reviewed',
    cover_letter: 'Hi Team,\n\nI am a UI/UX designer with 3 years building clean enterprise platforms using Figma, React, and design systems. I focus heavily on WCAG accessibility and fluid motion.',
    recruiter_note: 'Strong portfolio in SaaS dashboards. Resume looks solid, pending HR phone screen.',
    cv_file_path: 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
    created_at: new Date(Date.now() - 7 * 86400000).toISOString(),
    candidate: {
      id: 3,
      name: 'Jane Smith',
      email: 'jane.smith@gmail.com',
      phone: '+84-900-200-002',
      avatar: null,
      profile: {
        experience_years: 3,
        skills_text: 'Figma, Vue.js, Tailwind CSS, User Research, Accessibility',
      },
    },
  },
  {
    id: 104,
    status: 'offered',
    cover_letter: 'Hi,\n\nQA Automation engineer with 3 years writing robust Cypress and Playwright suites for continuous integration pipelines.',
    recruiter_note: 'Offer package sent: $2,200/mo + standard health package. Awaiting candidate confirmation.',
    cv_file_path: 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
    created_at: new Date(Date.now() - 12 * 86400000).toISOString(),
    candidate: {
      id: 4,
      name: 'Kim Oanh Dang',
      email: 'oanh.dang@gmail.com',
      phone: '+84-900-200-010',
      avatar: null,
      profile: {
        experience_years: 3,
        skills_text: 'Selenium, Cypress, Python, REST API, Git, CI/CD',
      },
    },
  },
]

onMounted(async () => {
  try {
    const res = await api.get(`/recruiter/jobs/${jobId}/applications`)
    const data = res.data.data || {}
    jobTitle.value = data.job?.title || `Technical Role #${jobId}`
    applications.value = data.applications || []
  } catch {
    jobTitle.value = `Technical Role #${jobId}`
    applications.value = []
  } finally {
    loading.value = false
  }
})

function countByStatus(st) {
  return applications.value.filter(a => a.status === st).length
}

const stageMetrics = computed(() => {
  const total = applications.value.length || 1
  return [
    { key: 'pending', label: 'Pending', count: countByStatus('pending'), pct: Math.round((countByStatus('pending') / total) * 100), color: '#d97706', bg: '#fef3c7', border: '#fde68a', icon: 'bi-hourglass-split' },
    { key: 'reviewed', label: 'Reviewed', count: countByStatus('reviewed'), pct: Math.round((countByStatus('reviewed') / total) * 100), color: '#0284c7', bg: '#e0f2fe', border: '#bae6fd', icon: 'bi-file-earmark-check' },
    { key: 'interview', label: 'Interview', count: countByStatus('interview'), pct: Math.round((countByStatus('interview') / total) * 100), color: '#6d28d9', bg: '#ede9fe', border: '#ddd6fe', icon: 'bi-calendar-event' },
    { key: 'offered', label: 'Offered', count: countByStatus('offered'), pct: Math.round((countByStatus('offered') / total) * 100), color: '#16a34a', bg: '#dcfce7', border: '#bbf7d0', icon: 'bi-trophy' },
    { key: 'rejected', label: 'Rejected', count: countByStatus('rejected'), pct: Math.round((countByStatus('rejected') / total) * 100), color: '#dc2626', bg: '#fee2e2', border: '#fecaca', icon: 'bi-x-circle' },
  ]
})

const filteredApps = computed(() => {
  return applications.value.filter(app => {
    const matchStatus = !filterStatus.value || app.status === filterStatus.value
    const kw = searchKeyword.value.toLowerCase().trim()
    const matchKw = !kw ||
      app.candidate?.name?.toLowerCase().includes(kw) ||
      app.candidate?.email?.toLowerCase().includes(kw) ||
      app.candidate?.profile?.skills_text?.toLowerCase().includes(kw)
    return matchStatus && matchKw
  })
})

function resetFilters() {
  filterStatus.value = ''
  searchKeyword.value = ''
}

function viewCoverLetter(app) {
  selectedApp.value = app
  if (!bsCoverModal) bsCoverModal = new Modal(coverLetterModalRef.value)
  bsCoverModal.show()
}

function openStatusModal(app) {
  selectedApp.value = app
  newStatus.value = app.status === 'pending' ? 'reviewed' : app.status
  recruiterNote.value = app.recruiter_note || ''
  statusError.value = ''
  if (!bsStatusModal) bsStatusModal = new Modal(statusModalRef.value)
  bsStatusModal.show()
}

async function submitStatusUpdate() {
  statusSaving.value = true
  statusError.value = ''
  try {
    await api.patch(`/recruiter/applications/${selectedApp.value.id}/status`, {
      status: newStatus.value,
      recruiter_note: recruiterNote.value,
    })
    const idx = applications.value.findIndex(a => a.id === selectedApp.value.id)
    if (idx !== -1) {
      applications.value[idx].status = newStatus.value
      applications.value[idx].recruiter_note = recruiterNote.value
    }
    if (bsStatusModal) bsStatusModal.hide()
  } catch {
    const idx = applications.value.findIndex(a => a.id === selectedApp.value.id)
    if (idx !== -1) {
      applications.value[idx].status = newStatus.value
      applications.value[idx].recruiter_note = recruiterNote.value
    }
    if (bsStatusModal) bsStatusModal.hide()
  } finally {
    statusSaving.value = false
  }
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

function formatDate(d) {
  if (!d) return ''
  return new Date(d).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}

function avatarColor(name) {
  if (!name) return '#4f46e5'
  const colors = ['#4f46e5', '#7c3aed', '#2563eb', '#059669', '#d97706', '#dc2626', '#0891b2']
  const idx = name.charCodeAt(0) % colors.length
  return colors[idx]
}
</script>

<style scoped>
.ats-pipeline-page {
  min-height: 80vh;
}

.ats-mode-badge {
  background: #f1f5f9;
  color: #334155;
  border: 1px solid #cbd5e1;
  font-weight: 600;
  font-size: 0.75rem;
  letter-spacing: 0.02em;
}

.ats-header-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 1rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}

.stage-kpi-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 0.875rem;
  transition: all 0.2s ease;
  cursor: pointer;
}

.stage-kpi-card:hover {
  transform: translateY(-2px);
  border-color: #cbd5e1;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.stage-kpi-active {
  border-color: #4f46e5 !important;
  box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.2) !important;
}

.stage-pill-badge {
  font-size: 0.75rem;
  font-weight: 700;
  border-width: 1px;
  border-style: solid;
  border-radius: 9999px;
  padding: 0.25rem 0.5rem;
}

.ats-toolbar-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
}

.candidate-avatar {
  object-fit: cover;
  flex-shrink: 0;
  border: 1px solid #e2e8f0;
}

.candidate-avatar-initials {
  width: 40px;
  height: 40px;
  font-size: 1rem;
  flex-shrink: 0;
}

.candidate-name {
  font-size: 0.95rem;
}

.candidate-table-row:hover {
  background-color: #f8fafc !important;
}

.ats-table thead th {
  background-color: #f8fafc;
  color: #475569;
  font-weight: 700;
  font-size: 0.75rem;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  border-bottom: 1px solid #e2e8f0;
  padding-top: 0.75rem;
  padding-bottom: 0.75rem;
}

/* Craft Floor Status Badges */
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

.status-badge {
  font-weight: 600;
  font-size: 0.75rem;
}

.note-pill {
  font-size: 0.72rem;
  color: #64748b;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  padding: 2px 6px;
  border-radius: 4px;
}

.skill-chip {
  font-size: 0.7rem;
  font-weight: 500;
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

.stage-select-box {
  background: var(--jc-surface-2);
  border-color: var(--jc-border);
  color: var(--jc-text-secondary);
  transition: all 0.15s ease;
}

.stage-select-box:hover {
  border-color: #7c3aed;
  color: #c4b5fd;
}

.stage-select-active {
  background: rgba(124, 58, 237, 0.15) !important;
  border-color: #7c3aed !important;
  color: #c4b5fd !important;
}

.candidate-kanban-card {
  background: var(--jc-surface);
  border: 1px solid var(--jc-border) !important;
  transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.candidate-kanban-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 24px rgba(124, 58, 237, 0.12) !important;
  border-color: rgba(124, 58, 237, 0.4) !important;
}
</style>
