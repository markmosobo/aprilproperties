<template>
  <main class="register-page">
    <div class="register-overlay"></div>

    <div class="register-wrapper container-fluid">
      <div class="row min-vh-100 g-0 align-items-center justify-content-center">

        <!-- LEFT BRANDING PANEL -->
        <div class="col-lg-6 d-none d-lg-flex branding-panel">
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
                Start Your Journey.<br>
                <span>Manage With Confidence.</span>
              </h1>

              <p>
                Join the April Properties management platform.
                Access smarter property administration,
                streamlined tenant management and better
                financial visibility.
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

        <!-- RIGHT REGISTRATION PANEL -->
        <div class="col-lg-6 col-md-9 col-sm-11 col-12 register-panel">

          <div class="register-card">

            <!-- MOBILE BRANDING -->
            <div class="mobile-brand d-lg-none">
              <img src="/images/apex-logo.png" alt="April Properties Logo">
              <h5>APRIL PROPERTIES LTD.</h5>
              <p>Property Management System</p>
            </div>

            <!-- HEADER -->
            <div class="register-heading">

              <div class="register-icon">
                <i class="fa fa-user-plus"></i>
              </div>

              <h2>Create Account</h2>

              <p>
                Enter your details to create your account.
              </p>

            </div>

            <form @submit.prevent="create_user" novalidate>

              <!-- PERSONAL DETAILS -->
              <div class="form-section-title">
                <i class="fa fa-user me-2"></i>
                Personal Information
              </div>

              <div class="row g-3 mb-3">

                <!-- FIRST NAME -->
                <div class="col-md-6">

                  <label for="first_name">
                    First Name
                  </label>

                  <div class="custom-input"
                       :class="{ 'input-error': errors.first_name }">

                    <i class="fa fa-user input-icon"></i>

                    <input
                      type="text"
                      id="first_name"
                      name="first_name"
                      class="form-control"
                      placeholder="First Name"
                      v-model.trim="form.first_name"
                      autocomplete="given-name"
                    >

                  </div>

                  <small v-if="errors.first_name" class="error-message">
                    {{ errors.first_name }}
                  </small>

                </div>

                <!-- LAST NAME -->
                <div class="col-md-6">

                  <label for="last_name">
                    Last Name
                  </label>

                  <div class="custom-input"
                       :class="{ 'input-error': errors.last_name }">

                    <i class="fa fa-user input-icon"></i>

                    <input
                      type="text"
                      id="last_name"
                      name="last_name"
                      class="form-control"
                      placeholder="Last Name"
                      v-model.trim="form.last_name"
                      autocomplete="family-name"
                    >

                  </div>

                  <small v-if="errors.last_name" class="error-message">
                    {{ errors.last_name }}
                  </small>

                </div>

              </div>

              <!-- CONTACT DETAILS -->
              <div class="form-section-title mt-3">
                <i class="fa fa-address-card me-2"></i>
                Contact Information
              </div>

              <div class="row g-3 mb-3">

                <!-- PHONE -->
                <div class="col-md-6">

                  <label for="phone_number">
                    Phone Number
                  </label>

                  <div class="custom-input"
                       :class="{ 'input-error': errors.phone_number }">

                    <i class="fa fa-phone input-icon"></i>

                    <input
                      type="tel"
                      id="phone_number"
                      name="phone_number"
                      class="form-control"
                      placeholder="Phone Number"
                      v-model.trim="form.phone_number"
                      autocomplete="tel"
                    >

                  </div>

                  <small v-if="errors.phone_number" class="error-message">
                    {{ errors.phone_number }}
                  </small>

                </div>

                <!-- EMAIL -->
                <div class="col-md-6">

                  <label for="email">
                    Email Address
                  </label>

                  <div class="custom-input"
                       :class="{ 'input-error': errors.email }">

                    <i class="fa fa-envelope input-icon"></i>

                    <input
                      type="email"
                      id="email"
                      name="email"
                      class="form-control"
                      placeholder="Email Address"
                      v-model.trim="form.email"
                      autocomplete="email"
                    >

                  </div>

                  <small v-if="errors.email" class="error-message">
                    {{ errors.email }}
                  </small>

                </div>

              </div>

              <!-- SECURITY DETAILS -->
              <div class="form-section-title mt-3">
                <i class="fa fa-shield-alt me-2"></i>
                Account Security
              </div>

              <div class="row g-3 mb-3">

                <!-- PASSWORD -->
                <div class="col-md-6">

                  <label for="password">
                    Password
                  </label>

                  <div class="custom-input"
                       :class="{ 'input-error': errors.password }">

                    <i class="fa fa-key input-icon"></i>

                    <input
                      :type="isPasswordVisible ? 'text' : 'password'"
                      id="password"
                      name="password"
                      class="form-control"
                      placeholder="Password"
                      v-model="form.password"
                      autocomplete="new-password"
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

                <!-- CONFIRM PASSWORD -->
                <div class="col-md-6">

                  <label for="confirm_password">
                    Confirm Password
                  </label>

                  <div class="custom-input"
                       :class="{ 'input-error': errors.confirm_password }">

                    <i class="fa fa-lock input-icon"></i>

                    <input
                      :type="isConfirmPasswordVisible ? 'text' : 'password'"
                      id="confirm_password"
                      name="confirm_password"
                      class="form-control"
                      placeholder="Confirm Password"
                      v-model="form.confirm_password"
                      autocomplete="new-password"
                    >

                    <button
                      type="button"
                      class="password-toggle"
                      @click="toggleConfirmPasswordVisibility"
                      :aria-label="isConfirmPasswordVisible ? 'Hide password' : 'Show password'"
                    >
                      <i :class="isConfirmPasswordVisible ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                    </button>

                  </div>

                  <small v-if="errors.confirm_password" class="error-message">
                    {{ errors.confirm_password }}
                  </small>

                </div>

              </div>

              <!-- PASSWORD MATCH INDICATOR -->
              <div
                v-if="form.confirm_password && !errors.confirm_password"
                class="password-match"
              >
                <i class="fa fa-check-circle"></i>
                Passwords match
              </div>

              <!-- TERMS -->
              <div class="terms-section mt-4">

                <div class="form-check">

                  <input
                    class="form-check-input"
                    type="checkbox"
                    id="acceptTerms"
                    v-model="acceptTerms"
                  >

                  <label class="form-check-label" for="acceptTerms">
                    I agree and accept the terms and conditions.
                  </label>

                </div>

                <small v-if="errors.terms" class="error-message">
                  {{ errors.terms }}
                </small>

              </div>

              <!-- ACCOUNT ACTIVATION NOTICE -->
              <div class="activation-notice mt-3">
                <i class="fa fa-info-circle"></i>

                <span>
                  Your account will require administrator activation
                  before you can access the system.
                </span>
              </div>

              <!-- SUBMIT -->
              <button
                type="submit"
                class="register-button mt-4"
                :disabled="loading"
              >

                <span v-if="loading">
                  <i class="fa fa-spinner fa-spin me-2"></i>
                  Creating Account...
                </span>

                <span v-else>
                  Create Account
                  <i class="fa fa-arrow-right ms-2"></i>
                </span>

              </button>

              <!-- LOGIN LINK -->
              <div class="login-section">

                <p>
                  Already have an account?

                  <router-link to="/login">
                    Sign In
                  </router-link>
                </p>

              </div>

            </form>

            <div class="security-note">
              <i class="fa fa-shield-alt"></i>
              Your information is handled securely.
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

  name: 'Register',

  data() {
    return {

      form: {
        first_name: '',
        last_name: '',
        phone_number: '',
        email: '',
        password: '',
        confirm_password: ''
      },

      errors: {
        first_name: '',
        last_name: '',
        phone_number: '',
        email: '',
        password: '',
        confirm_password: '',
        terms: ''
      },

      acceptTerms: false,

      isPasswordVisible: false,
      isConfirmPasswordVisible: false,

      loading: false

    };
  },

  methods: {

    togglePasswordVisibility() {
      this.isPasswordVisible = !this.isPasswordVisible;
    },

    toggleConfirmPasswordVisibility() {
      this.isConfirmPasswordVisible = !this.isConfirmPasswordVisible;
    },

    validateForm() {

      let isValid = true;

      this.errors = {
        first_name: '',
        last_name: '',
        phone_number: '',
        email: '',
        password: '',
        confirm_password: '',
        terms: ''
      };

      if (!this.form.first_name) {
        this.errors.first_name = 'Please enter your first name.';
        isValid = false;
      }

      if (!this.form.last_name) {
        this.errors.last_name = 'Please enter your last name.';
        isValid = false;
      }

      if (!this.form.phone_number) {
        this.errors.phone_number = 'Please enter your phone number.';
        isValid = false;
      }

      if (!this.form.email) {
        this.errors.email = 'Please enter your email address.';
        isValid = false;
      } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email)) {
        this.errors.email = 'Please enter a valid email address.';
        isValid = false;
      }

      if (!this.form.password) {
        this.errors.password = 'Please enter a password.';
        isValid = false;
      }

      if (!this.form.confirm_password) {
        this.errors.confirm_password = 'Please confirm your password.';
        isValid = false;
      } else if (this.form.password !== this.form.confirm_password) {
        this.errors.confirm_password = 'Passwords do not match.';
        isValid = false;
      }

      if (!this.acceptTerms) {
        this.errors.terms = 'You must accept the terms and conditions.';
        isValid = false;
      }

      return isValid;
    },

    async create_user() {

      if (this.loading) return;

      if (!this.validateForm()) {
        return;
      }

      this.loading = true;

      try {

        const response = await axios.post('api/register', this.form);

        console.log(response);

        if (response.data.status === 'error') {

          Swal.fire({
            title: 'Oops!',
            text: response.data.message || 'Unable to create your account.',
            icon: 'warning',
            confirmButtonColor: '#14532d'
          });

          return;
        }

        // Reset registration form after successful registration
        this.form = {
          first_name: '',
          last_name: '',
          phone_number: '',
          email: '',
          password: '',
          confirm_password: ''
        };

        this.acceptTerms = false;

        this.isPasswordVisible = false;
        this.isConfirmPasswordVisible = false;

        // Registration success notification
        await toast.fire({
          title: 'Hurry!',
          text: 'You have been registered successfully. Contact admin for activation.',
          icon: 'success'
        });

        // Redirect to login
        this.$router.push('/login');

      } catch (error) {

        console.error('Registration error:', error);

        const message =
          error.response?.data?.message ||
          'An error occurred while creating your account. Please try again.';

        Swal.fire({
          title: 'Registration Failed',
          text: message,
          icon: 'warning',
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

.register-page {
  min-height: 100vh;
  width: 100%;
  position: relative;
  background: url('@/assets/img/april.png') no-repeat center center;
  background-size: cover;
  overflow-x: hidden;
}

.register-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    120deg,
    rgba(4, 35, 21, 0.94),
    rgba(8, 47, 30, 0.83),
    rgba(255, 255, 255, 0.80)
  );
}

.register-wrapper {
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
  padding: 60px;
  color: white;
}

.branding-content {
  width: 100%;
  max-width: 600px;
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
  font-size: clamp(37px, 4vw, 55px);
  line-height: 1.2;
  font-weight: 800;
  margin-bottom: 25px;
}

.brand-message h1 span {
  color: #c5e5b5;
}

.brand-message p {
  color: rgba(255,255,255,0.78);
  font-size: 15px;
  line-height: 1.9;
  max-width: 470px;
}

.brand-features {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  margin-top: 40px;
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
  margin-top: 75px;
  padding-top: 20px;
  border-top: 1px solid rgba(255,255,255,0.2);
  font-size: 11px;
  color: rgba(255,255,255,0.65);
  letter-spacing: 1px;
}

/* =====================================
   REGISTRATION PANEL
===================================== */

.register-panel {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  padding: 35px;
}

.register-card {
  width: 100%;
  max-width: 570px;
  background: rgba(255,255,255,0.97);
  padding: 34px 35px;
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
   HEADER
===================================== */

.register-heading {
  text-align: center;
  margin-bottom: 28px;
}

.register-icon {
  width: 55px;
  height: 55px;
  margin: 0 auto 14px;
  border-radius: 17px;
  display: flex;
  justify-content: center;
  align-items: center;
  background: #eaf3ed;
  color: #14532d;
  font-size: 22px;
}

.register-heading h2 {
  font-size: 25px;
  font-weight: 800;
  color: #173c29;
  margin-bottom: 7px;
}

.register-heading p {
  color: #7a8580;
  font-size: 12px;
  margin: 0;
}

/* =====================================
   SECTION TITLES
===================================== */

.form-section-title {
  color: #14532d;
  font-size: 12px;
  font-weight: 800;
  letter-spacing: 0.3px;
  padding-bottom: 9px;
  margin-bottom: 12px;
  border-bottom: 1px solid #edf1ee;
}

/* =====================================
   INPUTS
===================================== */

.register-card label {
  display: block;
  font-size: 12px;
  font-weight: 700;
  color: #34483c;
  margin-bottom: 8px;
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
  height: 45px;
  font-size: 12px;
  padding-left: 39px;
  padding-right: 8px;
  min-width: 0;
}

.input-icon {
  position: absolute;
  left: 13px;
  color: #8b9a90;
  font-size: 13px;
  z-index: 2;
}

.password-toggle {
  border: none;
  background: transparent;
  color: #829087;
  padding: 10px 12px;
  cursor: pointer;
  transition: color 0.2s;
}

.password-toggle:hover {
  color: #14532d;
}

.error-message {
  display: block;
  margin-top: 5px;
  font-size: 10px;
  color: #dc3545;
}

/* =====================================
   PASSWORD MATCH
===================================== */

.password-match {
  color: #198754;
  font-size: 11px;
  margin-top: 5px;
}

.password-match i {
  margin-right: 5px;
}

/* =====================================
   TERMS
===================================== */

.terms-section .form-check {
  display: flex;
  align-items: flex-start;
  gap: 8px;
}

.terms-section .form-check-input {
  margin-top: 3px;
  cursor: pointer;
}

.terms-section .form-check-input:checked {
  background-color: #14532d;
  border-color: #14532d;
}

.terms-section .form-check-label {
  font-size: 11px;
  color: #68766e;
  cursor: pointer;
}

/* =====================================
   ACTIVATION NOTICE
===================================== */

.activation-notice {
  display: flex;
  gap: 10px;
  align-items: flex-start;
  padding: 12px;
  border-radius: 9px;
  background: #f0f6f1;
  color: #486b54;
  font-size: 11px;
  line-height: 1.6;
}

.activation-notice i {
  margin-top: 2px;
  color: #247449;
}

/* =====================================
   REGISTER BUTTON
===================================== */

.register-button {
  width: 100%;
  height: 50px;
  border: none;
  border-radius: 10px;
  background: linear-gradient(135deg, #14532d, #247449);
  color: #fff;
  font-size: 13px;
  font-weight: 700;
  letter-spacing: 0.4px;
  box-shadow: 0 8px 20px rgba(20,83,45,0.20);
  transition: all 0.25s ease;
}

.register-button:hover:not(:disabled) {
  background: linear-gradient(135deg, #0c3b20, #176039);
  transform: translateY(-2px);
  box-shadow: 0 12px 25px rgba(20,83,45,0.28);
}

.register-button:disabled {
  opacity: 0.75;
  cursor: not-allowed;
}

/* =====================================
   LOGIN LINK
===================================== */

.login-section {
  text-align: center;
  margin-top: 22px;
}

.login-section p {
  color: #7a8580;
  font-size: 12px;
  margin: 0;
}

.login-section a {
  color: #14532d;
  font-weight: 700;
  text-decoration: none;
  margin-left: 4px;
}

.login-section a:hover {
  color: #d18a28;
}

/* =====================================
   SECURITY AND FOOTER
===================================== */

.security-note {
  text-align: center;
  border-top: 1px solid #edf0ed;
  padding-top: 17px;
  margin-top: 22px;
  color: #98a29b;
  font-size: 10px;
}

.security-note i {
  color: #247449;
  margin-right: 5px;
}

.copyright-text {
  color: rgba(255,255,255,0.8);
  font-size: 11px;
  margin-top: 18px;
  text-align: center;
}

/* =====================================
   MOBILE BRANDING
===================================== */

.mobile-brand {
  text-align: center;
  margin-bottom: 25px;
}

.mobile-brand img {
  width: 60px;
  height: 60px;
  object-fit: contain;
  margin-bottom: 8px;
}

.mobile-brand h5 {
  color: #14532d;
  font-weight: 800;
  font-size: 14px;
}

.mobile-brand p {
  font-size: 11px;
  color: #89948d;
}

/* =====================================
   RESPONSIVENESS
===================================== */

@media (max-width: 991px) {

  .register-overlay {
    background: linear-gradient(
      135deg,
      rgba(4,35,21,0.88),
      rgba(8,47,30,0.75)
    );
  }

  .register-panel {
    min-height: 100vh;
    padding: 25px 18px;
  }

  .register-card {
    max-width: 570px;
  }

}

@media (max-width: 575px) {

  .register-card {
    padding: 28px 20px;
    border-radius: 15px;
  }

  .register-heading h2 {
    font-size: 23px;
  }

  .form-section-title {
    margin-top: 12px;
  }

}

@media (prefers-reduced-motion: reduce) {

  .register-card {
    animation: none;
  }

  .custom-input,
  .register-button {
    transition: none;
  }

}

</style>
