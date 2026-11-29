<template>
  <footer class="site-footer mt-auto pt-5">
    <div class="container pt-4">
      <div class="row g-4 pb-4">
        <!-- Brand Info -->
        <div class="col-lg-4 mb-2 mb-lg-0">
          <router-link to="/" class="d-inline-flex align-items-center gap-2 text-white text-decoration-none mb-3">
            <span class="fs-4 fw-900 text-white tracking-tight">jobconnect</span>
          </router-link>
          <p class="small text-secondary pe-lg-4 mb-3" style="line-height: 1.6;">
            The best place to discover &amp; apply to the coolest engineering and tech startup jobs, without the black box.
          </p>
          <div class="d-flex align-items-center gap-2">
            <span class="badge badge-lime-sm">
              <i class="bi bi-shield-check me-1"></i>Verified Workspaces
            </span>
            <span class="badge badge-black-sm">
              <i class="bi bi-lightning-charge me-1"></i>Real-Time ATS
            </span>
          </div>
        </div>

        <!-- For Candidates -->
        <div class="col-6 col-md-3 col-lg-2">
          <h6 class="text-white fw-bold mb-3 small text-uppercase" style="letter-spacing:0.06em;">Find Work</h6>
          <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
            <li><router-link to="/jobs" class="footer-link">Explore Jobs</router-link></li>
            <li><router-link to="/jobs?job_type=remote" class="footer-link">Remote Roles</router-link></li>
            <li><router-link to="/companies" class="footer-link">Top Companies</router-link></li>
            <li><router-link to="/register" class="footer-link">Join Free</router-link></li>
          </ul>
        </div>

        <!-- For Employers -->
        <div class="col-6 col-md-3 col-lg-2">
          <h6 class="text-white fw-bold mb-3 small text-uppercase" style="letter-spacing:0.06em;">For Companies</h6>
          <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
            <li><router-link to="/register" class="footer-link">Post a Job</router-link></li>
            <li><router-link to="/login" class="footer-link">Recruiter ATS</router-link></li>
            <li><router-link to="/login" class="footer-link">Hiring Solutions</router-link></li>
            <li><router-link to="/jobs" class="footer-link">Browse Talent</router-link></li>
          </ul>
        </div>

        <!-- Contact & Project info -->
        <div class="col-md-6 col-lg-4">
          <h6 class="text-white fw-bold mb-3 small text-uppercase" style="letter-spacing:0.06em;">Company &amp; Project</h6>
          <ul class="list-unstyled small text-secondary d-flex flex-column gap-2 mb-3">
            <li class="d-flex align-items-center gap-2">
              <i class="bi bi-envelope text-lime"></i> <span>support@jobconnect.app</span>
            </li>
            <li class="d-flex align-items-center gap-2">
              <i class="bi bi-geo-alt text-lime"></i> <span>Can Tho University, Vietnam</span>
            </li>
            <li class="d-flex align-items-center gap-2">
              <i class="bi bi-terminal text-lime"></i> <span>CT466 Specialized IT Capstone Project</span>
            </li>
          </ul>
          <div class="d-flex gap-2">
            <a href="https://github.com/KhHuyy/JobPortal" target="_blank" class="footer-icon-btn" title="GitHub">
              <i class="bi bi-github"></i>
            </a>
            <a href="#" class="footer-icon-btn" title="Twitter / X">
              <i class="bi bi-twitter-x"></i>
            </a>
            <a href="#" class="footer-icon-btn" title="LinkedIn">
              <i class="bi bi-linkedin"></i>
            </a>
          </div>
        </div>
      </div>

      <hr class="footer-divider my-4" />

      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-secondary mb-4">
        <div>
          &copy; {{ new Date().getFullYear() }} JobConnect Inc. All rights reserved.
        </div>
        <div class="d-flex gap-3">
          <router-link to="/" class="footer-link">Privacy Policy</router-link>
          <router-link to="/" class="footer-link">Terms of Service</router-link>
          <router-link to="/" class="footer-link">Security</router-link>
        </div>
      </div>

      <!-- Giant Parallel-Style Wordmark -->
      <div class="giant-wordmark-wrap text-center overflow-hidden user-select-none">
        <span class="giant-wordmark">jobconnect</span>
      </div>
    </div>
  </footer>
</template>

<style scoped>
.site-footer {
  background: #000000;
  color: #ffffff;
  border-top: 1px solid #1a1a1a;
}

.text-secondary {
  color: #888888 !important;
}

.text-lime {
  color: #E2FB46 !important;
}

.badge-lime-sm {
  background-color: #E2FB46;
  color: #000000;
  font-weight: 700;
  font-size: 0.72rem;
  border: 1px solid #000000;
  border-radius: 4px;
}

.badge-black-sm {
  background-color: #1a1a1a;
  color: #ffffff;
  font-weight: 700;
  font-size: 0.72rem;
  border: 1px solid #333333;
  border-radius: 4px;
}

.footer-link {
  color: #888888;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.15s ease;
}
.footer-link:hover {
  color: #ffffff;
}

.footer-icon-btn {
  width: 34px;
  height: 34px;
  border-radius: 8px;
  background-color: #1a1a1a;
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  transition: all 0.15s ease;
  border: 1px solid #333333;
}
.footer-icon-btn:hover {
  background-color: #E2FB46;
  color: #000000;
  border-color: #E2FB46;
}

.footer-divider {
  border-color: #1a1a1a;
  opacity: 1;
}

/* Giant wordmark at the bottom of footer */
.giant-wordmark-wrap {
  margin-top: 1rem;
  line-height: 0.82;
  padding-bottom: 0;
}
.giant-wordmark {
  font-size: clamp(3.8rem, 15vw, 12rem);
  font-weight: 900;
  letter-spacing: -0.05em;
  color: #ffffff;
  display: block;
  text-transform: lowercase;
  opacity: 0.95;
}
</style>
