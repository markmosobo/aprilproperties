<template>
  <main class="login-page">
    <div class="login-overlay"></div>

    <div class="login-wrapper container-fluid">
      <div class="row min-vh-100 g-0 align-items-center justify-content-center">

        <!-- LEFT BRANDING PANEL -->
        <div class="col-lg-7 d-none d-lg-flex branding-panel">
          <div class="branding-content">

            <div class="brand-logo mb-5">
              <img src="@/assets/img/april-logo.jpeg" alt="April Properties Logo">
              <span>APRIL PROPERTIES LTD.</span>
            </div>

            <div class="brand-message">
              <span class="brand-tag">
                PROPERTY MANAGEMENT SYSTEM
              </span>

              <h1>
                Manage Properties.<br>
                <span>Build Better Futures.</span>
              </h1>

              <p>
                A smarter way to manage properties, tenants,
                rental collections and your entire property portfolio.
              </p>
            </div>

            <div class="brand-features">
              <div class="feature-item">
                <i class="fa fa-building"></i>
                <span>Property Management</span>
              </div>

              <div class="feature-item">
                <i class="fa fa-users"></i>
                <span>Tenant Management</span>
              </div>

              <div class="feature-item">
                <i class="fa fa-chart-line"></i>
                <span>Financial Insights</span>
              </div>
            </div>

            <div class="brand-footer">
              <span>APRIL PROPERTIES LTD.</span>
              <span>Management made simpler.</span>
            </div>

          </div>
        </div>

        <!-- RIGHT LOGIN PANEL -->
        <div class="col-lg-5 col-md-8 col-sm-10 col-12 login-panel">

          <div class="login-card">

            <!-- MOBILE BRANDING -->
            <div class="mobile-brand d-lg-none">
              <img src="@/assets/img/apex-logo.png" alt="April Properties Logo">
              <h5>APRIL PROPERTIES LTD.</h5>
              <p>Property Management System</p>
            </div>

            <div class="login-heading">
              <div class="login-icon">
                <i class="fa fa-lock"></i>
              </div>

              <h2>Welcome Back</h2>

              <p>
                Sign in to access your management dashboard.
              </p>
            </div>

            <form @submit.prevent="login_user" novalidate>

              <!-- EMAIL -->
              <div class="form-group mb-4">
                <label for="yourUsername">
                  Email Address
                </label>

                <div class="custom-input"
                     :class="{ 'input-error': errors.email }">

                  <i class="fa fa-envelope input-icon"></i>

                  <input
                    type="email"
                    name="email"
                    id="yourUsername"
                    class="form-control"
                    placeholder="Enter your email address"
                    v-model.trim="form.email"
                    autocomplete="username"
                    required
                  >
                </div>

                <small v-if="errors.email" class="error-message">
                  {{ errors.email }}
                </small>
              </div>

              <!-- PASSWORD -->
              <div class="form-group mb-3">
                <div class="d-flex justify-content-between">
                  <label for="yourPassword">
                    Password
                  </label>
                </div>

                <div class="custom-input"
                     :class="{ 'input-error': errors.password }">

                  <i class="fa fa-key input-icon"></i>

                  <input
                    :type="isPasswordVisible ? 'text' : 'password'"
                    name="password"
                    id="yourPassword"
                    class="form-control"
                    placeholder="Enter your password"
                    v-model="form.password"
                    autocomplete="current-password"
                    required
                  >

                  <button
                    type="button"
                    class="password-toggle"
                    @click="togglePasswordVisibility"
                    :aria-label="isPasswordVisible ? 'Hide password' : 'Show password'"
                  >
                    <i :class="isPasswordVisible ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                  </button>

                </div>

                <small v-if="errors.password" class="error-message">
                  {{ errors.password }}
                </small>
              </div>

              <!-- REMEMBER ME -->
              <div class="login-options mb-4">
                <div class="form-check">
                  <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember"
                    value="true"
                    id="rememberMe"
                  >
                  <label class="form-check-label" for="rememberMe">
                    Remember me
                  </label>
                </div>

                <router-link
                  to="/resetpassword"
                  class="forgot-link"
                >
                  Forgot password?
                </router-link>
              </div>

              <!-- LOGIN BUTTON -->
              <button
                type="submit"
                class="login-button"
                :disabled="loading"
              >
                <span v-if="loading">
                  <i class="fa fa-spinner fa-spin me-2"></i>
                  Authenticating...
                </span>

                <span v-else>
                  Sign In
                  <i class="fa fa-arrow-right ms-2"></i>
                </span>
              </button>

              <!-- REGISTER -->
              <div class="register-section">
                <p>
                  Don't have an account?
                  <router-link to="/register">
                    Create Account
                  </router-link>
                </p>
              </div>

            </form>

            <div class="security-note">
              <i class="fa fa-shield-alt"></i>
              Secure access to your property management portal.
            </div>

          </div>

          <div class="copyright-text">
            © {{ new Date().getFullYear() }} April Properties Ltd.
            All rights reserved.
          </div>

        </div>

      </div>
    </div>
  </main>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2';

export default {
  name: 'Login',

  data() {
    return {
      form: {
        email: '',
        password: ''
      },

      errors: {
        email: '',
        password: ''
      },

      isPasswordVisible: false,
      loading: false
    };
  },

  methods: {

    togglePasswordVisibility() {
      this.isPasswordVisible = !this.isPasswordVisible;
    },

    async login_user() {

      // Prevent duplicate submissions
      if (this.loading) return;

      // Clear previous errors
      this.errors = {
        email: '',
        password: ''
      };

      // Validate credentials
      if (!this.form.email) {
        this.errors.email = 'Email is required.';
        return;
      }

      if (!this.form.password) {
        this.errors.password = 'Password is required.';
        return;
      }

      this.loading = true;

      try {

        const response = await axios.post('api/login', this.form);

        if (response.data.status === "error") {

          Swal.fire({
            title: 'Oops!',
            text: 'Unable to login. Please check your credentials.',
            icon: 'warning',
            confirmButtonColor: '#14532d'
          });

          return;
        }

        // Store authenticated user
        localStorage.setItem(
          'user',
          JSON.stringify(response.data.user)
        );

        const loggedInUser = response.data.user;

        const currentUser =
          loggedInUser.first_name + ' ' + loggedInUser.last_name;

        const currentUserId = loggedInUser.id;

        // Register login activity
        axios.post('/api/activity', {
          description: `${currentUser} logged in`,
          user_id: currentUserId
        }).then(response => {
          console.log('Login activity recorded:', response.data);
        }).catch(error => {
          console.error('Activity recording failed:', error);
        });

        // Navigate to dashboard
        this.$router.push('/dashboard');

      } catch (error) {

        console.error('Login error:', error);

        Swal.fire({
          title: 'Login Failed',
          text: 'An error occurred during login. Please try again.',
          icon: 'error',
          confirmButtonColor: '#14532d'
        });

      } finally {

        this.loading = false;

      }
    }
  }
};
</script>

<style scoped>

/* =====================================
   MAIN PAGE
===================================== */

.login-page {
  min-height: 100vh;
  width: 100%;
  position: relative;
  background: url('@/assets/img/april.png') no-repeat center center;
  background-size: cover;
  overflow: hidden;
}

.login-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    120deg,
    rgba(4, 35, 21, 0.94),
    rgba(8, 47, 30, 0.83),
    rgba(255, 255, 255, 0.80)
  );
}

.login-wrapper {
  position: relative;
  z-index: 2;
}

/* =====================================
   BRANDING PANEL
===================================== */

.branding-panel {
  min-height: 100vh;
  align-items: center;
  justify-content: center;
  padding: 65px;
  color: #fff;
}

.branding-content {
  width: 100%;
  max-width: 650px;
}

.brand-logo {
  display: flex;
  align-items: center;
  gap: 15px;
}

.brand-logo img {
  width: 65px;
  height: 65px;
  object-fit: contain;
  background: white;
  border-radius: 12px;
  padding: 5px;
}

.brand-logo span {
  font-size: 19px;
  font-weight: 800;
  letter-spacing: 1px;
}

.brand-tag {
  display: inline-block;
  padding: 9px 16px;
  background: rgba(255,255,255,0.12);
  border: 1px solid rgba(255,255,255,0.25);
  border-radius: 30px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 2px;
  margin-bottom: 25px;
}

.brand-message h1 {
  font-size: clamp(38px, 4vw, 58px);
  line-height: 1.2;
  font-weight: 800;
  margin-bottom: 25px;
}

.brand-message h1 span {
  color: #c5e5b5;
}

.brand-message p {
  color: rgba(255,255,255,0.78);
  font-size: 16px;
  line-height: 1.9;
  max-width: 480px;
}

.brand-features {
  display: flex;
  flex-wrap: wrap;
  gap: 22px;
  margin-top: 45px;
}

.feature-item {
  display: flex;
  align-items: center;
  gap: 9px;
  font-size: 12px;
  color: rgba(255,255,255,0.9);
}

.feature-item i {
  color: #c5e5b5;
  font-size: 17px;
}

.brand-footer {
  display: flex;
  justify-content: space-between;
  margin-top: 90px;
  padding-top: 20px;
  border-top: 1px solid rgba(255,255,255,0.2);
  font-size: 11px;
  color: rgba(255,255,255,0.65);
  letter-spacing: 1px;
}

/* =====================================
   LOGIN PANEL
===================================== */

.login-panel {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  padding: 35px;
}

.login-card {
  width: 100%;
  max-width: 450px;
  background: rgba(255,255,255,0.97);
  padding: 42px 38px;
  border-radius: 20px;
  box-shadow: 0 25px 70px rgba(0,0,0,0.18);
  animation: slideUp 0.7s ease;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(25px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* =====================================
   LOGIN HEADER
===================================== */

.login-heading {
  text-align: center;
  margin-bottom: 35px;
}

.login-icon {
  width: 60px;
  height: 60px;
  margin: 0 auto 18px;
  border-radius: 18px;
  display: flex;
  justify-content: center;
  align-items: center;
  background: #eaf3ed;
  color: #14532d;
  font-size: 23px;
}

.login-heading h2 {
  font-size: 27px;
  font-weight: 800;
  color: #173c29;
  margin-bottom: 8px;
}

.login-heading p {
  color: #7a8580;
  font-size: 13px;
  margin: 0;
}

/* =====================================
   INPUTS
===================================== */

.form-group label {
  display: block;
  font-size: 13px;
  font-weight: 700;
  color: #34483c;
  margin-bottom: 9px;
}

.custom-input {
  position: relative;
  display: flex;
  align-items: center;
  border: 1px solid #e1e8e3;
  border-radius: 10px;
  background: #f8faf9;
  transition: all 0.25s ease;
}

.custom-input:focus-within {
  border-color: #247449;
  background: #fff;
  box-shadow: 0 0 0 4px rgba(36,116,73,0.10);
}

.custom-input.input-error {
  border-color: #dc3545;
}

.custom-input .form-control {
  border: none;
  outline: none;
  box-shadow: none;
  background: transparent;
  height: 51px;
  font-size: 13px;
  padding-left: 43px;
  padding-right: 12px;
}

.input-icon {
  position: absolute;
  left: 15px;
  color: #8b9a90;
  font-size: 14px;
  z-index: 2;
}

.password-toggle {
  border: none;
  background: transparent;
  color: #829087;
  padding: 12px 15px;
  cursor: pointer;
  transition: color 0.2s;
}

.password-toggle:hover {
  color: #14532d;
}

.error-message {
  display: block;
  margin-top: 6px;
  font-size: 11px;
  color: #dc3545;
}

/* =====================================
   LOGIN OPTIONS
===================================== */

.login-options {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.form-check-label {
  font-size: 12px;
  color: #68766e;
  cursor: pointer;
}

.form-check-input:checked {
  background-color: #14532d;
  border-color: #14532d;
}

.forgot-link {
  font-size: 12px;
  color: #d18a28;
  text-decoration: none;
  font-weight: 600;
}

.forgot-link:hover {
  color: #14532d;
}

/* =====================================
   LOGIN BUTTON
===================================== */

.login-button {
  width: 100%;
  height: 53px;
  border: none;
  border-radius: 10px;
  background: linear-gradient(135deg, #14532d, #247449);
  color: #fff;
  font-size: 14px;
  font-weight: 700;
  letter-spacing: 0.4px;
  box-shadow: 0 8px 20px rgba(20,83,45,0.20);
  transition: all 0.25s ease;
}

.login-button:hover:not(:disabled) {
  background: linear-gradient(135deg, #0c3b20, #176039);
  transform: translateY(-2px);
  box-shadow: 0 12px 25px rgba(20,83,45,0.28);
}

.login-button:disabled {
  opacity: 0.75;
  cursor: not-allowed;
}

/* =====================================
   REGISTER AND SECURITY
===================================== */

.register-section {
  text-align: center;
  margin-top: 27px;
}

.register-section p {
  color: #7a8580;
  font-size: 12px;
  margin: 0;
}

.register-section a {
  color: #14532d;
  font-weight: 700;
  text-decoration: none;
  margin-left: 4px;
}

.register-section a:hover {
  color: #d18a28;
}

.security-note {
  text-align: center;
  border-top: 1px solid #edf0ed;
  padding-top: 20px;
  margin-top: 25px;
  color: #98a29b;
  font-size: 11px;
}

.security-note i {
  color: #247449;
  margin-right: 5px;
}

/* =====================================
   MOBILE BRANDING
===================================== */

.mobile-brand {
  text-align: center;
  margin-bottom: 30px;
}

.mobile-brand img {
  width: 65px;
  height: 65px;
  object-fit: contain;
  margin-bottom: 10px;
}

.mobile-brand h5 {
  color: #14532d;
  font-weight: 800;
  font-size: 15px;
}

.mobile-brand p {
  font-size: 11px;
  color: #89948d;
}

.copyright-text {
  color: rgba(255,255,255,0.8);
  font-size: 11px;
  margin-top: 20px;
  text-align: center;
}

/* =====================================
   RESPONSIVE DESIGN
===================================== */

@media (max-width: 991px) {

  .login-overlay {
    background: linear-gradient(
      135deg,
      rgba(4,35,21,0.88),
      rgba(8,47,30,0.75)
    );
  }

  .login-panel {
    min-height: 100vh;
    padding: 25px 18px;
  }

  .login-card {
    max-width: 460px;
  }

}

@media (max-width: 480px) {

  .login-card {
    padding: 32px 22px;
    border-radius: 15px;
  }

  .login-heading h2 {
    font-size: 23px;
  }

  .login-options {
    gap: 10px;
  }

  .forgot-link {
    font-size: 11px;
  }

}

@media (prefers-reduced-motion: reduce) {
  .login-card {
    animation: none;
  }

  .custom-input,
  .login-button {
    transition: none;
  }
}

</style>
