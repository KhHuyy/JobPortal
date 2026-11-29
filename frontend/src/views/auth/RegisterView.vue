<template>
  <div class="auth-split">
    <!-- Left Panel: Brand + Feature list -->
    <div class="auth-left">
      <router-link to="/" class="auth-brand">
        <i class="bi bi-briefcase-fill me-2"></i>JobConnect
      </router-link>

      <div class="auth-left-body">
        <h2 class="auth-headline">Start hiring or<br>land your next role.</h2>
        <p class="auth-subline">Free for candidates. Straightforward for teams.</p>

        <ul class="auth-features">
          <li>
            <i class="bi bi-check-circle-fill"></i>
            <span>Structured Candidate Pipeline</span>
          </li>
          <li>
            <i class="bi bi-check-circle-fill"></i>
            <span>Verified Employer Workspaces</span>
          </li>
          <li>
            <i class="bi bi-check-circle-fill"></i>
            <span>Instant PDF Resume Review</span>
          </li>
        </ul>
      </div>

      <p class="auth-left-footer">
        © {{ new Date().getFullYear() }} JobConnect
      </p>
    </div>

    <!-- Right Panel: Form -->
    <div class="auth-right">
      <div class="auth-form-wrap">
        <h1 class="auth-form-title">Create your account</h1>
        <p class="auth-form-sub">
          Already have one?
          <router-link to="/login" class="auth-link">Sign in</router-link>
        </p>

        <div v-if="errorMsg" class="auth-error">
          <i class="bi bi-exclamation-circle me-2"></i>{{ errorMsg }}
          <button type="button" class="auth-error-close" @click="errorMsg = ''">&times;</button>
        </div>

        <form @submit.prevent="handleRegister" novalidate>
          <!-- Role toggle -->
          <div class="field-group">
            <label class="field-label">I am a&hellip;</label>
            <div class="role-toggle">
              <input type="radio" id="roleCandidate" value="candidate" v-model="form.role" class="role-radio" />
              <label for="roleCandidate" class="role-option">
                <i class="bi bi-person-badge"></i> Job Seeker
              </label>
              <input type="radio" id="roleRecruiter" value="recruiter" v-model="form.role" class="role-radio" />
              <label for="roleRecruiter" class="role-option">
                <i class="bi bi-building"></i> Employer
              </label>
            </div>
          </div>

          <div class="field-group">
            <label class="field-label" for="name">Full name</label>
            <input
              id="name"
              v-model="form.name"
              type="text"
              class="field-input"
              placeholder="Your full name"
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
              placeholder="you@example.com"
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
                placeholder="Minimum 8 characters"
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
              :class="{ 'field-input--error': form.password_confirmation && form.password !== form.password_confirmation }"
              placeholder="Re-enter password"
              required
              autocomplete="new-password"
            />
            <span v-if="form.password_confirmation && form.password !== form.password_confirmation" class="field-error-msg">
              Passwords do not match.
            </span>
          </div>

          <button
            type="submit"
            class="auth-submit"
            :disabled="loading || (form.password_confirmation && form.password !== form.password_confirmation)"
          >
            <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
            {{ loading ? 'Creating account…' : 'Create account' }}
          </button>
        </form>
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
const showPwd = ref(false)

async function handleRegister() {
  if (form.value.password !== form.value.password_confirmation) {
    errorMsg.value = 'Passwords do not match.'
    return
  }
  loading.value = true
  errorMsg.value = ''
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
      errorMsg.value = 'Không thể kết nối đến máy chủ Backend (Port 8000). Vui lòng kiểm tra lệnh: php artisan serve'
    } else {
      errorMsg.value = 'Đăng ký thất bại. Vui lòng thử lại.'
    }
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
/* ── Layout ───────────────────────────────────────────── */
.auth-split {
  display: flex;
  min-height: 100vh;
}

/* ── Left Panel ───────────────────────────────────────── */
.auth-left {
  width: 45%;
  background: linear-gradient(150deg, #09090f 0%, #0d0d1a 40%, #150d2e 80%, #1a0a3a 100%);
  color: #f1f5f9;
  display: flex;
  flex-direction: column;
  padding: 2.5rem 3rem;
  position: relative;
  overflow: hidden;
}
.auth-left::before {
  content: '';
  position: absolute;
  top: -120px; left: -80px;
  width: 420px; height: 420px;
  background: radial-gradient(circle, rgba(124,58,237,0.22) 0%, transparent 65%);
  border-radius: 50%;
  pointer-events: none;
}

.auth-brand {
  font-size: 1.1rem;
  font-weight: 700;
  color: #f1f5f9;
  text-decoration: none;
  letter-spacing: -0.01em;
  display: inline-flex;
  align-items: center;
  position: relative; z-index: 1;
}
.auth-brand:hover { color: #a78bfa; }

.auth-left-body {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 2rem 0;
  position: relative; z-index: 1;
}

.auth-headline {
  font-size: 1.9rem;
  font-weight: 800;
  line-height: 1.2;
  letter-spacing: -0.03em;
  margin-bottom: 0.75rem;
  background: linear-gradient(135deg, #f4f4f8 0%, #c4b5fd 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.auth-subline {
  color: #8b8b9e;
  font-size: 0.95rem;
  margin-bottom: 2rem;
}

.auth-features {
  list-style: none;
  padding: 0; margin: 0;
  display: flex; flex-direction: column; gap: 0.85rem;
}
.auth-features li {
  display: flex; align-items: center; gap: 0.65rem;
  font-size: 0.925rem; color: #c4c4cf;
}
.auth-features .bi-check-circle-fill {
  color: #a78bfa; font-size: 0.95rem; flex-shrink: 0;
}

.auth-left-footer {
  font-size: 0.75rem; color: #55555f; margin: 0;
  position: relative; z-index: 1;
}

/* ── Right Panel ──────────────────────────────────────── */
.auth-right {
  width: 55%;
  background-color: #0d0d18;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 3rem 2rem;
  border-left: 1px solid rgba(255,255,255,0.05);
}

.auth-form-wrap {
  width: 100%;
  max-width: 400px;
}

.auth-form-title {
  font-size: 1.5rem;
  font-weight: 800;
  color: #f4f4f8;
  letter-spacing: -0.025em;
  margin-bottom: 0.4rem;
}

.auth-form-sub {
  font-size: 0.9rem;
  color: #8b8b9e;
  margin-bottom: 1.75rem;
}

.auth-link {
  color: #a78bfa; font-weight: 600; text-decoration: none;
}
.auth-link:hover { text-decoration: underline; color: #c4b5fd; }

/* Error banner */
.auth-error {
  display: flex; align-items: center;
  background: rgba(251,113,133,0.1);
  border: 1px solid rgba(251,113,133,0.25);
  color: #fb7185;
  border-radius: 8px;
  padding: 0.65rem 0.875rem;
  font-size: 0.875rem;
  margin-bottom: 1.25rem;
}
.auth-error-close {
  background: none; border: none;
  margin-left: auto; color: #fb7185;
  font-size: 1.1rem; cursor: pointer;
  line-height: 1; padding: 0 0 0 0.5rem;
}

/* Role toggle */
.role-toggle { display: flex; gap: 0.5rem; }
.role-radio { display: none; }
.role-option {
  flex: 1; display: flex; align-items: center;
  justify-content: center; gap: 0.4rem;
  padding: 9px 12px;
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 8px;
  font-size: 0.875rem; font-weight: 500;
  color: #8b8b9e;
  cursor: pointer; transition: all 0.18s;
  user-select: none;
  background: rgba(255,255,255,0.03);
}
.role-option:hover { border-color: rgba(124,58,237,0.5); color: #a78bfa; background: rgba(124,58,237,0.08); }
.role-radio:checked + .role-option {
  border-color: #7c3aed;
  background-color: rgba(124,58,237,0.15);
  color: #c4b5fd;
  font-weight: 700;
  box-shadow: 0 0 0 1px rgba(124,58,237,0.3);
}

/* Fields */
.field-group { margin-bottom: 1.1rem; }
.field-label {
  display: block; font-size: 0.85rem;
  font-weight: 600; color: #c4c4cf; margin-bottom: 0.4rem;
}
.field-input {
  width: 100%; padding: 10px 12px;
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 8px; font-size: 0.925rem;
  color: #f4f4f8;
  background: rgba(255,255,255,0.05);
  outline: none; transition: all 0.18s; box-sizing: border-box;
}
.field-input:focus {
  border-color: #7c3aed;
  box-shadow: 0 0 0 3px rgba(124,58,237,0.18);
  background: rgba(255,255,255,0.07);
}
.field-input::placeholder { color: #55555f; }
.field-input--error { border-color: rgba(251,113,133,0.5) !important; }

.field-password { position: relative; }
.field-password .field-input { padding-right: 2.75rem; }
.field-eye {
  position: absolute; right: 0.75rem; top: 50%;
  transform: translateY(-50%);
  background: none; border: none;
  color: #55555f; cursor: pointer;
  padding: 0; font-size: 0.95rem; line-height: 1;
}
.field-eye:hover { color: #a78bfa; }

.field-error-msg {
  display: block; font-size: 0.8rem;
  color: #fb7185; margin-top: 0.3rem;
}

/* Submit */
.auth-submit {
  width: 100%; padding: 12px;
  background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%);
  color: #ffffff;
  border: 1px solid rgba(124,58,237,0.6);
  border-radius: 8px; font-size: 0.925rem;
  font-weight: 700; cursor: pointer; margin-top: 0.5rem;
  box-shadow: 0 4px 18px rgba(124,58,237,0.45), inset 0 1px 0 rgba(255,255,255,0.1);
  transition: all 0.18s; display: flex;
  align-items: center; justify-content: center;
}
.auth-submit:hover:not(:disabled) {
  background: linear-gradient(135deg, #5b21b6 0%, #6366f1 100%);
  box-shadow: 0 6px 24px rgba(124,58,237,0.6);
  transform: translateY(-1px);
}
.auth-submit:disabled { opacity: 0.5; cursor: not-allowed; }

/* ── Responsive ───────────────────────────────────────── */
@media (max-width: 768px) {
  .auth-split { flex-direction: column; }
  .auth-left  { width: 100%; padding: 2rem 1.5rem; min-height: auto; }
  .auth-right { width: 100%; padding: 2rem 1.5rem; }
  .auth-left-body { padding: 1.5rem 0; }
  .auth-headline { font-size: 1.5rem; }
}
</style>
