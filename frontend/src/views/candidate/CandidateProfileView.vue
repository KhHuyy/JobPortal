<template>
  <div class="container py-4">
    <!-- Welcome Header Strip -->
    <div class="welcome-header-card p-4 mb-4">
      <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
          <div class="header-avatar-circle">{{ userInitials }}</div>
          <div>
            <div class="d-flex align-items-center gap-2 mb-1">
              <h3 class="fw-bold mb-0">Welcome back, {{ authStore.user?.name || 'Candidate' }}</h3>
              <span class="badge" style="background:#dcfce7;color:#15803d;border:1px solid #bbf7d0;font-size:0.7rem;font-weight:700;">Candidate</span>
            </div>
            <p class="mb-0 small" style="color:#6b7280;">
              Manage your personal credentials, resume documents, and profile visibility for employers.
            </p>
          </div>
        </div>
        <div class="d-flex gap-2">
          <router-link to="/candidate/applications" class="btn btn-primary btn-sm fw-semibold px-3">
            <i class="bi bi-file-earmark-text me-1"></i>My Applications
          </router-link>
        </div>
      </div>
    </div>

    <div class="row g-4">
      <!-- Profile Form -->
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
            <h4 class="fw-bold mb-0"><i class="bi bi-person-circle text-primary me-2"></i>My Profile</h4>
            <p class="text-muted small mt-1">Keep your profile complete to attract the best opportunities.</p>
          </div>
          <div class="card-body p-4">

            <div v-if="successMsg" class="alert alert-success alert-dismissible fade show">
              <i class="bi bi-check-circle-fill me-2"></i>{{ successMsg }}
              <button type="button" class="btn-close" @click="successMsg = ''"></button>
            </div>
            <div v-if="errorMsg" class="alert alert-danger alert-dismissible fade show">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ errorMsg }}
              <button type="button" class="btn-close" @click="errorMsg = ''"></button>
            </div>

            <div v-if="loading" class="text-center py-5">
              <div class="spinner-border text-primary"></div>
              <p class="mt-2 text-muted">Loading your profile...</p>
            </div>

            <form v-else @submit.prevent="saveProfile" enctype="multipart/form-data">
              <h6 class="text-uppercase text-muted fw-semibold mb-3 small">Personal Information</h6>

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Full Name</label>
                  <input v-model="form.name" type="text" class="form-control" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label">Phone Number</label>
                  <input v-model="form.phone" type="tel" class="form-control" placeholder="+1 234 567 8900" />
                </div>
                <div class="col-md-6">
                  <label class="form-label">Date of Birth</label>
                  <input v-model="form.dob" type="date" class="form-control" />
                </div>
                <div class="col-md-6">
                  <label class="form-label">Gender</label>
                  <select v-model="form.gender" class="form-select">
                    <option value="">Select gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other / Prefer not to say</option>
                  </select>
                </div>
                <div class="col-12">
                  <label class="form-label">Address</label>
                  <input v-model="form.address" type="text" class="form-control" placeholder="City, Country" />
                </div>
              </div>

              <hr class="my-4" />
              <h6 class="text-uppercase text-muted fw-semibold mb-3 small">Professional Details</h6>

              <div class="row g-3">
                <div class="col-md-4">
                  <label class="form-label">Years of Experience</label>
                  <input v-model.number="form.experience_years" type="number" class="form-control" min="0" max="50" />
                </div>
                <div class="col-md-8">
                  <label class="form-label">Education</label>
                  <input v-model="form.education" type="text" class="form-control" placeholder="e.g. B.Sc. Computer Science, MIT" />
                </div>
                <div class="col-12">
                  <label class="form-label">Skills <span class="text-muted small">(comma separated)</span></label>
                  <input v-model="form.skills_text" type="text" class="form-control" placeholder="e.g. JavaScript, React, Node.js, SQL" />
                </div>
                <div class="col-12">
                  <label class="form-label">Professional Summary / Bio</label>
                  <textarea v-model="form.bio" class="form-control" rows="4" placeholder="Tell employers about yourself, your experience, and goals..."></textarea>
                </div>
              </div>

              <hr class="my-4" />
              <h6 class="text-uppercase text-muted fw-semibold mb-3 small">Documents & Avatar</h6>

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Profile Photo <span class="text-muted small">(jpg/png/webp, max 2MB)</span></label>
                  <input @change="onAvatarChange" type="file" class="form-control" accept="image/jpeg,image/png,image/webp" ref="avatarInput" />
                  <div v-if="avatarPreview" class="mt-2">
                    <img :src="avatarPreview" class="rounded-circle" width="80" height="80" style="object-fit:cover" />
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Default CV / Resume <span class="text-muted small">(PDF, max 5MB)</span></label>
                  <input @change="onCvChange" type="file" class="form-control" accept="application/pdf" ref="cvInput" />
                  <div v-if="profile?.default_cv_path" class="mt-2">
                    <button type="button" @click="openCvModal" class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-file-earmark-pdf me-1"></i>View Current CV
                    </button>
                  </div>
                </div>
              </div>

              <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary px-4" :disabled="saving">
                  <span v-if="saving" class="spinner-border spinner-border-sm me-2"></span>
                  <i v-else class="bi bi-save me-2"></i>
                  {{ saving ? 'Saving...' : 'Save Profile' }}
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- Danger Zone: Delete Account -->
        <div class="card border-danger-subtle bg-danger-subtle bg-opacity-10 shadow-sm rounded-4 mt-4">
          <div class="card-body p-4">
            <h6 class="fw-bold text-danger mb-2">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>Danger Zone
            </h6>
            <p class="text-muted small mb-3">
              Once you delete your account, your candidate profile, submitted applications, and saved jobs will be permanently deleted. This action cannot be reversed.
            </p>
            <button
              type="button"
              class="btn btn-outline-danger btn-sm fw-semibold"
              @click="confirmDeleteAccount"
              :disabled="deletingAccount"
            >
              <span v-if="deletingAccount" class="spinner-border spinner-border-sm me-1"></span>
              <i v-else class="bi bi-trash3 me-1"></i>
              {{ deletingAccount ? 'Deleting...' : 'Delete My Account' }}
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        <!-- Profile Completion -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
          <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-graph-up text-primary me-2"></i>Profile Strength</h6>
            <div class="progress mb-2" style="height:10px">
              <div
                class="progress-bar"
                :class="completeness >= 80 ? 'bg-success' : completeness >= 40 ? 'bg-warning' : 'bg-danger'"
                :style="{ width: completeness + '%' }"
              ></div>
            </div>
            <p class="text-muted small mb-0">
              <strong>{{ completeness }}%</strong> complete
              <span v-if="completeness < 100" class="ms-1">— keep going!</span>
              <span v-else class="ms-1 text-success">— great job!</span>
            </p>

            <ul class="list-unstyled mt-3 small">
              <li v-for="item in completenessItems" :key="item.label">
                <i :class="item.done ? 'bi bi-check-circle-fill text-success' : 'bi bi-circle text-muted'" class="me-2"></i>
                <span :class="{ 'text-muted': !item.done }">{{ item.label }}</span>
              </li>
            </ul>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-lightning-charge text-warning me-2"></i>Quick Links</h6>
            <div class="d-grid gap-2">
              <router-link to="/candidate/applications" class="btn btn-outline-primary btn-sm text-start">
                <i class="bi bi-file-earmark-text me-2"></i>My Applications
              </router-link>
              <router-link to="/candidate/saved-jobs" class="btn btn-outline-primary btn-sm text-start">
                <i class="bi bi-bookmark-heart me-2"></i>Saved Jobs
              </router-link>
              <router-link to="/jobs" class="btn btn-outline-secondary btn-sm text-start">
                <i class="bi bi-search me-2"></i>Browse Jobs
              </router-link>
            </div>
          </div>
        </div>
      </div>

      <!-- Default CV PDF Preview Modal -->
      <div class="modal fade" id="defaultCvModal" ref="cvModalRef" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 900px;">
          <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-pdf text-danger fs-5"></i>
                <h5 class="modal-title fw-bold mb-0">Default Resume Preview</h5>
              </div>
              <div class="d-flex align-items-center gap-2">
                <a v-if="cvBlobUrl" :href="cvBlobUrl" download="profile-resume.pdf" class="btn btn-sm btn-outline-primary rounded-pill px-3">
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
import { useRouter } from 'vue-router'
import { Modal } from 'bootstrap'
import api from '@/services/api'
import { useAuthStore } from '@/stores/authStore'

const router = useRouter()
const authStore = useAuthStore()
const loading = ref(true)
const saving = ref(false)
const successMsg = ref('')
const errorMsg = ref('')
const profile = ref(null)
const avatarPreview = ref(null)
const avatarFile = ref(null)
const cvFile = ref(null)

const cvModalRef = ref(null)
let bsCvModal = null
const cvBlobUrl = ref(null)
const cvLoading = ref(false)
const cvError = ref('')

async function openCvModal() {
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
    const res = await api.get('/candidate/profile/cv', { responseType: 'blob' })
    const blob = new Blob([res.data], { type: 'application/pdf' })
    cvBlobUrl.value = URL.createObjectURL(blob)
  } catch (err) {
    cvError.value = err.response?.status === 404
      ? 'No default CV has been uploaded to your profile yet.'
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

function showSuccess(msg) {
  successMsg.value = msg
  setTimeout(() => { successMsg.value = '' }, 4000)
}
function showError(msg) {
  errorMsg.value = msg
  setTimeout(() => { errorMsg.value = '' }, 5000)
}

const form = ref({
  name: authStore.user?.name || '',
  phone: authStore.user?.phone || '',
  dob: '',
  gender: '',
  address: '',
  bio: '',
  education: '',
  experience_years: 0,
  skills_text: '',
})

onMounted(async () => {
  // Load cached profile from localStorage if present
  const userKey = authStore.user?.email ? `jobconnect_profile_${authStore.user.email}` : 'jobconnect_candidate_profile'
  const cached = localStorage.getItem(userKey) || localStorage.getItem('jobconnect_candidate_profile')
  if (cached) {
    try {
      const parsed = JSON.parse(cached)
      if (parsed.form) form.value = { ...form.value, ...parsed.form }
      if (parsed.profile) profile.value = parsed.profile
      if (parsed.avatarPreview) avatarPreview.value = parsed.avatarPreview
    } catch {}
  }

  // Ensure default candidate info from authStore
  if (!form.value.name && authStore.user?.name) {
    form.value.name = authStore.user.name
  }
  if (!form.value.phone && authStore.user?.phone) {
    form.value.phone = authStore.user.phone
  }
  if (!profile.value) {
    profile.value = { user: authStore.user || {} }
  }

  try {
    const res = await api.get('/candidate/profile')
    // API returns { user: {...}, profile: {...} }
    const data = res.data.data || {}
    const u = data.user || {}
    const p = data.profile || {}
    profile.value = { ...p, user: u }

    form.value.name = u.name || authStore.user?.name || form.value.name || ''
    form.value.phone = u.phone || authStore.user?.phone || form.value.phone || ''
    form.value.dob = p.dob || form.value.dob || ''
    form.value.gender = p.gender || form.value.gender || ''
    form.value.address = p.address || form.value.address || ''
    form.value.bio = p.bio || form.value.bio || ''
    form.value.education = p.education || form.value.education || ''
    form.value.experience_years = p.experience_years ?? form.value.experience_years ?? 0
    form.value.skills_text = p.skills_text || form.value.skills_text || ''
    // Avatar already a full URL from API
    if (u.avatar) avatarPreview.value = u.avatar

    // Save synced profile to cache
    localStorage.setItem(userKey, JSON.stringify({
      form: form.value,
      profile: profile.value,
      avatarPreview: avatarPreview.value,
    }))
  } catch {
    // Graceful offline fallback — keep cached values
    if (!profile.value) {
      profile.value = { user: authStore.user || {} }
    }
  } finally {
    loading.value = false
  }
})

function onAvatarChange(e) {
  const file = e.target.files[0]
  if (!file) return
  if (file.size > 2 * 1024 * 1024) { showError('Avatar must be under 2MB.'); return }
  avatarFile.value = file
  avatarPreview.value = URL.createObjectURL(file)
}

function onCvChange(e) {
  const file = e.target.files[0]
  if (!file) return
  if (file.size > 5 * 1024 * 1024) { showError('CV must be under 5MB.'); return }
  cvFile.value = file
}

async function saveProfile() {
  saving.value = true
  successMsg.value = ''
  errorMsg.value = ''
  const userKey = authStore.user?.email ? `jobconnect_profile_${authStore.user.email}` : 'jobconnect_candidate_profile'
  try {
    const fd = new FormData()
    Object.entries(form.value).forEach(([k, v]) => { if (v !== '' && v !== null && v !== undefined) fd.append(k, v) })
    if (avatarFile.value) fd.append('avatar', avatarFile.value)
    if (cvFile.value) fd.append('default_cv', cvFile.value)

    let updUser = null
    let updProfile = null

    try {
      const res = await api.post('/candidate/profile', fd, {
        headers: { 'Content-Type': 'multipart/form-data' },
      })
      const updData = res.data.data || {}
      updUser = updData.user || {}
      updProfile = updData.profile || {}
      profile.value = { ...updProfile, user: updUser }
      if (updUser.avatar) avatarPreview.value = updUser.avatar
    } catch (apiErr) {
      if (!apiErr.response || apiErr.code === 'ERR_NETWORK') {
        // Offline / fallback save
        profile.value = { ...form.value, user: { ...authStore.user, name: form.value.name, phone: form.value.phone } }
      } else {
        throw apiErr
      }
    }

    // Save to local cache so profile is permanently retained
    localStorage.setItem(userKey, JSON.stringify({
      form: form.value,
      profile: profile.value,
      avatarPreview: avatarPreview.value,
    }))

    // Update authStore user name
    if (authStore.user) {
      authStore.user.name = form.value.name
      if (form.value.phone) authStore.user.phone = form.value.phone
      localStorage.setItem('user', JSON.stringify(authStore.user))
    }

    showSuccess('Profile saved successfully!')
    avatarFile.value = null
    cvFile.value = null
  } catch (err) {
    const errors = err.response?.data?.errors
    errorMsg.value = errors ? Object.values(errors).flat().join(' ') : (err.response?.data?.message || 'Failed to save profile.')
  } finally {
    saving.value = false
  }
}

const completenessItems = computed(() => [
  { label: 'Full name', done: !!form.value.name },
  { label: 'Phone number', done: !!form.value.phone },
  { label: 'Date of birth', done: !!form.value.dob },
  { label: 'Bio / Summary', done: !!form.value.bio },
  { label: 'Education', done: !!form.value.education },
  { label: 'Skills listed', done: !!form.value.skills_text },
  { label: 'CV uploaded', done: !!profile.value?.default_cv_path },
])

const completeness = computed(() => {
  const done = completenessItems.value.filter(i => i.done).length
  return Math.round((done / completenessItems.value.length) * 100)
})

const userInitials = computed(() => {
  const name = authStore.user?.name || form.value?.name || 'Candidate'
  const parts = name.trim().split(' ')
  if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase()
  return name.slice(0, 2).toUpperCase()
})

const deletingAccount = ref(false)

async function confirmDeleteAccount() {
  const confirmed = confirm(
    'Are you sure you want to permanently delete your account?\nAll your profile information, job applications, and saved jobs will be lost forever.'
  )
  if (!confirmed) return

  const doubleConfirm = prompt('To confirm permanent deletion, please type "DELETE":')
  if (doubleConfirm !== 'DELETE') {
    alert('Account deletion cancelled.')
    return
  }

  deletingAccount.value = true
  try {
    await api.delete('/auth/account')
    await authStore.logout()
    router.push('/')
  } catch (err) {
    alert(err.response?.data?.message || 'Failed to delete account. Please try again.')
  } finally {
    deletingAccount.value = false
  }
}
</script>

<style scoped>
.welcome-header-card {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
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
</style>

