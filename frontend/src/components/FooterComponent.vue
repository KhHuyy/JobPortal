<template>
  <footer class="site-footer mt-auto border-top">
    <div class="container py-5">
      <div class="row g-4">
        <!-- Brand Info -->
        <div class="col-lg-4 mb-2 mb-lg-0">
          <router-link to="/" class="d-inline-flex align-items-center gap-2 text-white text-decoration-none mb-3">
            <div class="footer-brand-box rounded-3 d-flex align-items-center justify-content-center shadow-sm">
              <i class="bi bi-briefcase-fill text-white"></i>
            </div>
            <span class="fs-5 fw-bold text-white">JobConnect</span>
          </router-link>
          <p class="small footer-desc pe-lg-4 mb-3" style="line-height: 1.6;">
            A modern, transparent engineering recruitment platform and Applicant Tracking System (ATS). Connecting top tech talent directly with verified engineering teams.
          </p>
          <div class="d-flex align-items-center gap-2">
            <span class="badge verified-badge px-2.5 py-1 small">
              <i class="bi bi-shield-check me-1"></i>Verified &amp; Safe
            </span>
            <span class="badge ats-badge px-2.5 py-1 small">
              <i class="bi bi-lightning-charge me-1"></i>Real-Time ATS
            </span>
          </div>
        </div>

        <!-- For Candidates -->
        <div class="col-6 col-md-3 col-lg-2">
          <h6 class="text-white fw-bold mb-3 small text-uppercase" style="letter-spacing:0.06em;">Job Seekers</h6>
          <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
            <li><router-link to="/jobs" class="footer-link">Browse All Jobs</router-link></li>
            <li><router-link to="/jobs?job_type=remote" class="footer-link">Remote Positions</router-link></li>
            <li><router-link to="/companies" class="footer-link">Top Tech Companies</router-link></li>
            <li><router-link to="/register" class="footer-link">Create Account</router-link></li>
          </ul>
        </div>

        <!-- For Employers -->
        <div class="col-6 col-md-3 col-lg-2">
          <h6 class="text-white fw-bold mb-3 small text-uppercase" style="letter-spacing:0.06em;">Employers</h6>
          <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
            <li><router-link to="/register" class="footer-link">Post a Job</router-link></li>
            <li><router-link to="/login" class="footer-link">Recruiter Workspace</router-link></li>
            <li><router-link to="/login" class="footer-link">ATS Dashboard</router-link></li>
            <li><router-link to="/jobs" class="footer-link">Hiring Solutions</router-link></li>
          </ul>
        </div>

        <!-- Contact & Project info -->
        <div class="col-md-6 col-lg-4">
          <h6 class="text-white fw-bold mb-3 small text-uppercase" style="letter-spacing:0.06em;">Project &amp; Support</h6>
          <ul class="list-unstyled small footer-contact d-flex flex-column gap-2 mb-3">
            <li class="d-flex align-items-center gap-2">
              <i class="bi bi-envelope text-indigo-bright"></i> <span>support@jobconnect.app</span>
            </li>
            <li class="d-flex align-items-center gap-2">
              <i class="bi bi-geo-alt text-indigo-bright"></i> <span>Can Tho University, Vietnam</span>
            </li>
            <li class="d-flex align-items-center gap-2">
              <i class="bi bi-terminal text-indigo-bright"></i> <span>CT466 Specialized IT Project</span>
            </li>
          </ul>
          <div class="small footer-subtext">
            Built with modern <strong class="text-white">Vue 3</strong> + <strong class="text-white">Laravel 11 Sanctum</strong>.
          </div>
        </div>
      </div>

      <hr class="footer-divider my-4" />

      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small footer-subtext">
        <div>
          &copy; {{ new Date().getFullYear() }} JobConnect. All rights reserved.
        </div>
        <div class="d-flex gap-3">
          <router-link to="/" class="footer-link">Privacy Policy</router-link>
          <router-link to="/" class="footer-link">Terms of Service</router-link>
          <router-link to="/" class="footer-link">Security</router-link>
        </div>
      </div>
    </div>
  </footer>
</template>

<style scoped>
.site-footer {
  background: linear-gradient(180deg, #09090f 0%, #06060b 100%);
  color: #8b8b9e;
  border-top: 1px solid rgba(255, 255, 255, 0.06) !important;
}

.footer-brand-box {
  width: 34px;
  height: 34px;
  background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%);
  font-size: 1.05rem;
  box-shadow: 0 2px 10px rgba(124, 58, 237, 0.4);
}

.footer-desc {
  color: #8b8b9e;
}

.footer-link {
  color: #8b8b9e;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.18s ease;
}
.footer-link:hover {
  color: #f4f4f8;
  transform: translateX(2px);
}

.footer-contact {
  color: #8b8b9e;
}

.text-indigo-bright {
  color: #a78bfa;
}

.footer-subtext {
  color: #55555f;
}

.footer-divider {
  border-color: rgba(255, 255, 255, 0.06);
  opacity: 1;
}

.verified-badge {
  background: rgba(52, 211, 153, 0.12);
  color: #34d399;
  border: 1px solid rgba(52, 211, 153, 0.3);
  font-weight: 600;
}

.ats-badge {
  background: rgba(124, 58, 237, 0.14);
  color: #a78bfa;
  border: 1px solid rgba(124, 58, 237, 0.35);
  font-weight: 600;
}
</style>
