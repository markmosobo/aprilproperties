<template>
  <main class="reset-page">
    <div class="reset-overlay"></div>

    <div class="reset-wrapper container-fluid">
      <div class="row min-vh-100 g-0 align-items-center justify-content-center">

        <!-- LEFT BRANDING PANEL -->
        <div class="col-lg-7 d-none d-lg-flex branding-panel">
          <div class="branding-content">

            <div class="brand-logo mb-5">
              <img src="@/assets/img/apex-logo.png" alt="April Properties Logo">
              <span>APRIL PROPERTIES LTD.</span>
            </div>

            <div class="brand-message">

              <span class="brand-tag">
                PROPERTY MANAGEMENT SYSTEM
              </span>

              <h1>
                Your Account.<br>
                <span>Your Security Matters.</span>
              </h1>

              <p>
                We understand that access to your account is important.
                Recover your account securely and get back to managing
                your property portfolio.
              </p>

            </div>

            <div class="brand-features">

              <div class="feature-item">
                <i class="fa fa-lock"></i>
                <span>Secure Account Recovery</span>
              </div>

              <div class="feature-item">
                <i class="fa fa-shield-alt"></i>
                <span>Account Protection</span>
              </div>

              <div class="feature-item">
                <i class="fa fa-building"></i>
                <span>Property Management</span>
              </div>

            </div>

            <div class="brand-footer">
              <span>APRIL PROPERTIES LTD.</span>
              <span>Management made simpler.</span>
            </div>

          </div>
        </div>

        <!-- RIGHT RESET PANEL -->
        <div class="col-lg-5 col-md-8 col-sm-10 col-12 reset-panel">

          <div class="reset-card">

            <!-- MOBILE BRANDING -->
            <div class="mobile-brand d-lg-none">

              <img src="@/assets/img/apex-logo.png" alt="April Properties Logo">

              <h5>APRIL PROPERTIES LTD.</h5>

              <p>Property Management System</p>

            </div>

            <!-- HEADER -->
            <div class="reset-heading">

              <div class="reset-icon">
                <i class="fa fa-key"></i>
              </div>

              <h2>Reset Password</h2>

              <p>
                Forgot your password? No worries.
                Enter your registered email address below.
              </p>

            </div>

            <form @submit.prevent="resetPassword" novalidate>

              <!-- EMAIL -->
              <div class="form-group mb-4">

                <label for="yourUsername">
                  Registered Email Address
                </label>

                <div
                  class="custom-input"
                  :class="{ 'input-error': errors.email }"
                >

                  <i class="fa fa-envelope input-icon"></i>

                  <input
                    type="email"
                    name="email"
                    id="yourUsername"
                    class="form-control"
                    placeholder="Enter your registered email"
                    v-model.trim="form.email"
                    autocomplete="email"
                    required
                  >

                </div>

                <small v-if="errors.email" class="error-message">
                  {{ errors.email }}
                </small>

              </div>

              <!-- INFORMATION NOTICE -->
              <div class="recovery-notice mb-4">

                <i class="fa fa-info-circle"></i>

                <span>
                  If your account is registered, you will receive
                  password recovery instructions through your email.
                </span>

              </div>

              <!-- SUBMIT -->
              <button
                type="submit"
                class="reset-button"
                :disabled="loading"
              >

                <span v-if="loading">
                  <i class="fa fa-spinner fa-spin me-2"></i>
                  Sending...
                </span>

                <span v-else>
                  Send Reset Link
                  <i class="fa fa-arrow-right ms-2"></i>
                </span>

              </button>

              <!-- NAVIGATION -->
              <div class="navigation-section">

                <p>
                  Remembered your password?

                  <router-link to="/login">
                    Back to Login
                  </router-link>
                </p>

                <p>
                  Don't have an account?

                  <router-link to="/register">
                    Create Account
                  </router-link>
                </p>

              </div>

            </form>

            <!-- SECURITY -->
            <div class="security-note">

              <i class="fa fa-shield-alt"></i>

              Your account security is our priority.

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

const toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 3000
});

export default {

  name: 'ResetPassword',

  data() {
    return {

      form: {
        email: ''
      },

      errors: {
        email: ''
      },

      loading: false

    };
  },

  methods: {

    async resetPassword() {

      // Prevent duplicate submissions
      if (this.loading) return;

      // Clear previous errors
      this.errors = {
        email: ''
      };

      // Validate email
      if (!this.form.email) {

        this.errors.email = 'Email is required.';

        return;

      }

      // Validate email format
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (!emailPattern.test(this.form.email)) {

        this.errors.email = 'Please enter a valid email address.';

        return;

      }

      this.loading = true;

      try {

        // Send password reset request
        const response = await axios.put(
          'api/resetpassword',
          this.form
        );

        // Preserve existing API success condition
        if (response.data.status === 200) {

          this.form.email = '';

          await toast.fire({
            title: 'Success',
            text: 'Password reset successful! Check your email.',
            icon: 'success'
          });

        } else {

          Swal.fire({
            title: 'Oops!',
            text: 'Password reset failed. Please try again later.',
            icon: 'error',
            confirmButtonColor: '#14532d'
          });

        }

      } catch (error) {

        console.error('Password reset error:', error);

        Swal.fire({
          title: 'Error',
          text:
            error.response?.data?.message ||
            'An error occurred while processing your request. Please try again.',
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

.reset-page {
  min-height: 100vh;
  width: 100%;
  position: relative;
  background: url('@/assets/img/april.png') no-repeat center center;
  background-size: cover;
  overflow: hidden;
}

.reset-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    120deg,
    rgba(4, 35, 21, 0.94),
    rgba(8, 47, 30, 0.83),
    rgba(255, 255, 255, 0.80)
  );
}

.reset-wrapper {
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
   RESET PANEL
===================================== */

.reset-panel {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  padding: 35px;
}

.reset-card {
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
   RESET HEADER
===================================== */

.reset-heading {
  text-align: center;
  margin-bottom: 35px;
}

.reset-icon {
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

.reset-heading h2 {
  font-size: 27px;
  font-weight: 800;
  color: #173c29;
  margin-bottom: 8px;
}

.reset-heading p {
  color: #7a8580;
  font-size: 13px;
  line-height: 1.7;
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

.error-message {
  display: block;
  margin-top: 6px;
  font-size: 11px;
  color: #dc3545;
}

/* =====================================
   RECOVERY NOTICE
===================================== */

.recovery-notice {
  display: flex;
  gap: 10px;
  align-items: flex-start;
  padding: 13px;
  border-radius: 9px;
  background: #f0f6f1;
  color: #486b54;
  font-size: 11px;
  line-height: 1.7;
}

.recovery-notice i {
  margin-top: 2px;
  color: #247449;
}

/* =====================================
   RESET BUTTON
===================================== */

.reset-button {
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

.reset-button:hover:not(:disabled) {
  background: linear-gradient(135deg, #0c3b20, #176039);
  transform: translateY(-2px);
  box-shadow: 0 12px 25px rgba(20,83,45,0.28);
}

.reset-button:disabled {
  opacity: 0.75;
  cursor: not-allowed;
}

/* =====================================
   NAVIGATION
===================================== */

.navigation-section {
  text-align: center;
  margin-top: 27px;
}

.navigation-section p {
  color: #7a8580;
  font-size: 12px;
  margin-bottom: 10px;
}

.navigation-section a {
  color: #14532d;
  font-weight: 700;
  text-decoration: none;
  margin-left: 4px;
}

.navigation-section a:hover {
  color: #d18a28;
}

/* =====================================
   SECURITY
===================================== */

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

/* =====================================
   COPYRIGHT
===================================== */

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

  .reset-overlay {
    background: linear-gradient(
      135deg,
      rgba(4,35,21,0.88),
      rgba(8,47,30,0.75)
    );
  }

  .reset-panel {
    min-height: 100vh;
    padding: 25px 18px;
  }

  .reset-card {
    max-width: 460px;
  }

}

@media (max-width: 480px) {

  .reset-card {
    padding: 32px 22px;
    border-radius: 15px;
  }

  .reset-heading h2 {
    font-size: 23px;
  }

}

@media (prefers-reduced-motion: reduce) {

  .reset-card {
    animation: none;
  }

  .custom-input,
  .reset-button {
    transition: none;
  }

}

</style>
