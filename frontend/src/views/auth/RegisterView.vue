<template>
  <div class="auth-split">
    <!-- Left Panel: Pitch Black Neo-Editorial with Parallel Stickers -->
    <div class="auth-left">
      <!-- Floating stickers -->
      <div class="sticker-coin sticker-top-right">↗</div>
      <div class="sticker-badge sticker-mid-left">W</div>
      <div class="sticker-coin sticker-bot-right">F</div>

      <router-link to="/" class="auth-brand">
        <span class="brand-text">jobconnect</span>
      </router-link>

      <div class="auth-left-body">
        <div class="auth-pill-tag">
          <span class="pill-dot"></span> Join 12,000+ top engineers &amp; startups
        </div>
        <h2 class="auth-headline">Land a job<br>the easy way.</h2>
        <p class="auth-subline">Skip the black box ATS filters. Apply directly to human hiring teams and get verified feedback.</p>

        <ul class="auth-features">
          <li>
            <i class="bi bi-arrow-up-right-circle-fill"></i>
            <span><strong>Apply to humans:</strong> 72% skip the line straight to hiring leads.</span>
          </li>
          <li>
            <i class="bi bi-lightning-charge-fill"></i>
            <span><strong>Instantly stand out:</strong> Showcase verified GitHub, projects &amp; ethos.</span>
          </li>
          <li>
            <i class="bi bi-check-all"></i>
            <span><strong>Real time feedback:</strong> Never get ghosted on your submissions.</span>
          </li>
        </ul>
      </div>

      <div class="auth-left-footer">
        <span>© {{ new Date().getFullYear() }} jobconnect &mdash; All rights reserved.</span>
      </div>
    </div>

    <!-- Right Panel: Pure White Form in Parallel Neo-Brutalist Style -->
    <div class="auth-right">
      <div class="auth-form-wrap">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div>
            <h1 class="auth-form-title">Create your account</h1>
            <p class="auth-form-sub mb-0">
              Already have one?
              <router-link to="/login" class="auth-link">Sign in &rarr;</router-link>
            </p>
          </div>
        </div>

        <!-- Offline / Mixed Content / Backend Notice -->
        <div v-if="errorMsg" class="auth-error-box">
          <div class="d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-triangle-fill text-warning fs-5"></i>
            <div class="flex-grow-1">
              <div class="fw-bold text-dark small mb-1">{{ errorMsg }}</div>
              <div v-if="isNetworkError" class="demo-prompt mt-2 pt-2 border-top">
                <p class="small text-muted mb-2">
                  Trang Vercel (HTTPS) không kết nối được Backend local (HTTP). Bạn có thể thử nghiệm ngay các tính năng bằng chế độ Demo:
                </p>
                <div class="d-flex gap-2 flex-wrap">
                  <button type="button" class="btn btn-sm btn-lime py-1 px-3" @click="handleQuickDemo('candidate')">
                    <i class="bi bi-person-fill me-1"></i> Demo Ứng viên
                  </button>
                  <button type="button" class="btn btn-sm btn-white-card py-1 px-3" @click="handleQuickDemo('recruiter')">
                    <i class="bi bi-building me-1"></i> Demo Nhà tuyển dụng
                  </button>
                </div>
              </div>
            </div>
            <button type="button" class="auth-error-close" @click="errorMsg = ''">&times;</button>
          </div>
        </div>

        <form @submit.prevent="handleRegister" novalidate>
          <!-- Role toggle (Neo-brutalist pills) -->
          <div class="field-group mb-3">
            <label class="field-label">I want to join as</label>
            <div class="role-segmented">
              <button
                type="button"
                class="role-btn"
                :class="{ 'role-btn-active': form.role === 'candidate' }"
                @click="form.role = 'candidate'"
              >
                <i class="bi bi-person-badge me-2"></i> Job Seeker / Candidate
              </button>
              <button
                type="button"
                class="role-btn"
                :class="{ 'role-btn-active': form.role === 'recruiter' }"
                @click="form.role = 'recruiter'"
              >
                <i class="bi bi-building me-2"></i> Employer / Recruiter
              </button>
            </div>
          </div>

          <div class="field-group">
            <label class="field-label" for="name">Full name</label>
            <input
              id="name"
              v-model="form.name"
              type="text"
              class="field-input"
              placeholder="e.g. Huỳnh Khánh Huy"
              required
              autocomplete="name"
            />
          </div>

          <div class="field-group">
            <label class="field-label" for="email">Email address</label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              class="field-input"
              placeholder="you@company.com"
              required
              autocomplete="email"
            />
          </div>

          <div class="field-group">
            <label class="field-label" for="password">Password</label>
            <div class="field-password">
              <input
                id="password"
                v-model="form.password"
                :type="showPwd ? 'text' : 'password'"
                class="field-input"
                placeholder="At least 8 characters"
                required
                minlength="8"
                autocomplete="new-password"
              />
              <button type="button" class="field-eye" @click="showPwd = !showPwd">
                <i :class="showPwd ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
              </button>
            </div>
          </div>

          <div class="field-group">
            <label class="field-label" for="confirm">Confirm password</label>
            <input
              id="confirm"
              v-model="form.password_confirmation"
              :type="showPwd ? 'text' : 'password'"
              class="field-input"
              :class="{ 'field-input-mismatch': form.password_confirmation && form.password !== form.password_confirmation }"
              placeholder="Confirm your password"
              required
              autocomplete="new-password"
            />
            <span v-if="form.password_confirmation && form.password !== form.password_confirmation" class="field-error-text">
              Passwords do not match.
            </span>
          </div>

          <button
            type="submit"
            class="btn btn-lime w-100 py-3 mt-3 auth-submit-btn"
            :disabled="loading || (form.password_confirmation && form.password !== form.password_confirmation)"
          >
            <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
            {{ loading ? 'Creating your account…' : 'Create account &rarr;' }}
          </button>
        </form>

        <!-- Quick Demo Mode Box -->
        <div class="quick-demo-card mt-4">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="badge-demo">PRO / VERIFIED DEMO</span>
            <span class="small text-muted">No server needed</span>
          </div>
          <p class="small text-muted mb-2">
            Đang duyệt thử trên Vercel? Bấm 1 chạm để đăng nhập ngay mà không cần khởi động backend:
          </p>
          <div class="d-grid gap-2 d-sm-flex">
            <button type="button" class="btn btn-sm btn-white-card flex-fill" @click="handleQuickDemo('candidate')">
              <i class="bi bi-person me-1"></i> Trải nghiệm Ứng viên
            </button>
            <button type="button" class="btn btn-sm btn-white-card flex-fill" @click="handleQuickDemo('recruiter')">
              <i class="bi bi-briefcase me-1"></i> Trải nghiệm Tuyển dụng
            </button>
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'

const router = useRouter()
const authStore = useAuthStore()

const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  role: 'candidate',
})
const loading = ref(false)
const errorMsg = ref('')
const isNetworkError = ref(false)
const showPwd = ref(false)

async function handleRegister() {
  if (form.value.password !== form.value.password_confirmation) {
    errorMsg.value = 'Passwords do not match.'
    return
  }
  loading.value = true
  errorMsg.value = ''
  isNetworkError.value = false
  try {
    await authStore.register(form.value)
    const role = authStore.role
    if (role === 'recruiter') {
      router.push({ name: 'RecruiterDashboard' })
    } else {
      router.push({ name: 'CandidateProfile' })
    }
  } catch (err) {
    const errors = err.response?.data?.errors
    if (errors) {
      errorMsg.value = Object.values(errors).flat().join(' ')
    } else if (err.response?.data?.message) {
      errorMsg.value = err.response.data.message
    } else if (!err.response || err.code === 'ERR_NETWORK') {
      isNetworkError.value = true
      errorMsg.value = 'Không thể kết nối đến máy chủ Backend (Port 8000). Vui lòng kiểm tra backend hoặc thử chế độ Demo dưới đây.'
    } else {
      errorMsg.value = 'Đăng ký thất bại. Vui lòng thử lại.'
    }
  } finally {
    loading.value = false
  }
}

function handleQuickDemo(role) {
  authStore.setDemoUser(role)
  if (role === 'recruiter') {
    router.push({ name: 'RecruiterDashboard' })
  } else {
    router.push({ name: 'CandidateProfile' })
  }
}
</script>

<style scoped>
/* ── Layout ───────────────────────────────────────────── */
.auth-split {
  display: flex;
  min-height: 100vh;
  background: #ffffff;
}

/* ── Left Panel: Pitch Black Neo-Editorial ─────────────── */
.auth-left {
  width: 44%;
  background: #000000;
  color: #ffffff;
  display: flex;
  flex-direction: column;
  padding: 3rem;
  position: relative;
  overflow: hidden;
  border-right: 1.5px solid #000000;
}

/* Floating stickers */
.sticker-coin {
  position: absolute;
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: #E2FB46;
  color: #000000;
  border: 1.5px solid #000000;
  box-shadow: 2px 2px 0px #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  font-size: 1.1rem;
  z-index: 2;
  user-select: none;
}
.sticker-top-right {
  top: 2rem;
  right: 2rem;
  transform: rotate(12deg);
}
.sticker-bot-right {
  bottom: 3.5rem;
  right: 2.5rem;
  transform: rotate(-8deg);
  background: #ffffff;
  box-shadow: 2px 2px 0px #E2FB46;
}
.sticker-badge {
  position: absolute;
  top: 35%;
  left: 2rem;
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: #ffffff;
  color: #000000;
  border: 1.5px solid #000000;
  box-shadow: 2px 2px 0px #E2FB46;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  font-size: 0.95rem;
  font-style: italic;
  z-index: 2;
}

.auth-brand {
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  position: relative;
  z-index: 3;
}
.brand-text {
  font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
  font-weight: 800;
  font-size: 1.6rem;
  color: #ffffff;
  letter-spacing: -0.05em;
  text-transform: lowercase;
}

.auth-left-body {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  position: relative;
  z-index: 3;
  padding: 3rem 0;
}

.auth-pill-tag {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: #E2FB46;
  padding: 0.35rem 0.85rem;
  border-radius: 999px;
  font-size: 0.78rem;
  font-weight: 700;
  width: fit-content;
  margin-bottom: 1.5rem;
}
.pill-dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #E2FB46;
  box-shadow: 0 0 6px #E2FB46;
}

.auth-headline {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: clamp(2.2rem, 3.5vw, 3.2rem);
  font-weight: 800;
  line-height: 1.05;
  letter-spacing: -0.04em;
  margin-bottom: 1.25rem;
  color: #ffffff;
}

.auth-subline {
  font-size: 1rem;
  line-height: 1.6;
  color: #a1a1aa;
  max-width: 440px;
  margin-bottom: 2rem;
}

.auth-features {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 1.1rem;
}
.auth-features li {
  display: flex;
  align-items: flex-start;
  gap: 0.75rem;
  font-size: 0.92rem;
  color: #e4e4e7;
  line-height: 1.5;
}
.auth-features i {
  color: #E2FB46;
  font-size: 1.15rem;
  flex-shrink: 0;
  margin-top: 1px;
}

.auth-left-footer {
  font-size: 0.82rem;
  color: #71717a;
  position: relative;
  z-index: 3;
}

/* ── Right Panel: Crisp White ─────────────────────────── */
.auth-right {
  flex: 1;
  background: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 3rem 2rem;
  overflow-y: auto;
}

.auth-form-wrap {
  width: 100%;
  max-width: 460px;
}

.auth-form-title {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 1.85rem;
  font-weight: 800;
  letter-spacing: -0.03em;
  color: #000000;
  margin-bottom: 0.35rem;
}
.auth-form-sub {
  font-size: 0.92rem;
  color: #71717a;
}
.auth-link {
  color: #000000;
  font-weight: 700;
  text-decoration: underline;
  text-underline-offset: 3px;
}
.auth-link:hover {
  background: #E2FB46;
}

/* Role Segmented Controller */
.role-segmented {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 0.5rem;
}
.role-btn {
  background: #ffffff;
  border: 1.5px solid #000000;
  padding: 0.65rem 0.75rem;
  border-radius: 8px;
  font-weight: 700;
  font-size: 0.85rem;
  cursor: pointer;
  transition: all 0.15s ease;
  color: #71717a;
  display: flex;
  align-items: center;
  justify-content: center;
}
.role-btn:hover {
  background: #f4f4f5;
  color: #000000;
}
.role-btn-active {
  background: #E2FB46 !important;
  color: #000000 !important;
  box-shadow: 2px 2px 0px #000000;
}

/* Form Fields */
.field-group {
  margin-bottom: 1.15rem;
}
.field-label {
  display: block;
  font-size: 0.84rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 0.4rem;
  letter-spacing: -0.01em;
}
.field-input {
  width: 100%;
  height: 46px;
  background: #ffffff;
  border: 1.5px solid #000000;
  border-radius: 8px;
  padding: 0 0.95rem;
  font-size: 0.92rem;
  color: #000000;
  font-family: inherit;
  transition: all 0.15s ease;
}
.field-input:focus {
  outline: none;
  box-shadow: 3px 3px 0px #000000;
  border-color: #000000;
}
.field-input-mismatch {
  border-color: #dc2626 !important;
}
.field-error-text {
  font-size: 0.78rem;
  font-weight: 600;
  color: #dc2626;
  margin-top: 0.25rem;
  display: block;
}

.field-password {
  position: relative;
}
.field-password .field-input {
  padding-right: 2.75rem;
}
.field-eye {
  position: absolute;
  right: 0.75rem;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  color: #71717a;
  cursor: pointer;
  padding: 0.25rem;
  font-size: 1rem;
}
.field-eye:hover { color: #000000; }

.auth-submit-btn {
  font-weight: 800;
  font-size: 1rem;
  border: 1.5px solid #000000 !important;
  box-shadow: 3px 3px 0px #000000 !important;
  border-radius: 8px !important;
}
.auth-submit-btn:hover:not(:disabled) {
  transform: translate(-1px, -1px);
  box-shadow: 4px 4px 0px #000000 !important;
}
.auth-submit-btn:active:not(:disabled) {
  transform: translate(2px, 2px);
  box-shadow: 1px 1px 0px #000000 !important;
}

/* Error Box */
.auth-error-box {
  background: #fffbeb;
  border: 1.5px solid #000000;
  box-shadow: 2px 2px 0px #000000;
  border-radius: 8px;
  padding: 0.85rem 1rem;
  margin-bottom: 1.25rem;
}
.auth-error-close {
  background: none;
  border: none;
  font-size: 1.2rem;
  line-height: 1;
  cursor: pointer;
  color: #71717a;
}
.auth-error-close:hover { color: #000000; }

/* Quick Demo Card */
.quick-demo-card {
  background: #fafafa;
  border: 1.5px dashed #000000;
  border-radius: 8px;
  padding: 1rem;
}
.badge-demo {
  background: #000000;
  color: #E2FB46;
  font-size: 0.68rem;
  font-weight: 800;
  padding: 0.2rem 0.5rem;
  border-radius: 4px;
  letter-spacing: 0.05em;
}

/* Responsive */
@media (max-width: 900px) {
  .auth-split {
    flex-direction: column;
  }
  .auth-left {
    width: 100%;
    padding: 2.5rem 1.5rem;
    min-height: auto;
  }
  .auth-right {
    padding: 2.5rem 1.5rem;
  }
  .sticker-top-right, .sticker-bot-right, .sticker-badge {
    display: none;
  }
}
</style>
