
<template>
  <TheMaster>
    <section class="section dashboard company-contact-page">
      <div class="pagetitle">
        <h1>Company Contact Information</h1>
        <p class="text-muted mb-0">
          Manage the official contact details displayed for April Properties Ltd.
        </p>
      </div>

      <div class="row mt-4">
        <div class="col-12 col-xl-9">
          <div class="card contact-card">
            <div class="card-body">
              <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                <div class="d-flex align-items-center gap-3">
                  <div class="contact-icon">
                    <i class="bi bi-building"></i>
                  </div>

                  <div>
                    <h5 class="card-title mb-0">Official Contact Details</h5>
                    <small class="text-muted">
                      April Properties Ltd. company information
                    </small>
                  </div>
                </div>

                <span
                  v-if="!loading && contactId"
                  class="status-label"
                >
                  <i class="bi bi-check-circle-fill me-1"></i>
                  Company Profile
                </span>
              </div>

              <div v-if="loading" class="loading-state">
                <div class="spinner-border text-success" role="status"></div>
                <p class="text-muted mt-3 mb-0">
                  Loading company contact information...
                </p>
              </div>

              <div v-else-if="loadError" class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ loadError }}
                <button
                  type="button"
                  class="btn btn-sm btn-outline-danger ms-3"
                  @click="loadContact"
                >
                  Retry
                </button>
              </div>

              <div v-else-if="!contactId" class="alert alert-warning">
                <i class="bi bi-exclamation-circle me-2"></i>
                The official company contact record could not be found.
                Please contact the system administrator.
              </div>

              <form v-else @submit.prevent="saveContact">
                <div class="row">
                  <div class="col-md-6 mb-4">
                    <label for="companyPhone" class="form-label">
                      Primary Phone Number
                    </label>

                    <div class="input-group">
                      <span class="input-group-text">
                        <i class="bi bi-telephone"></i>
                      </span>

                      <input
                        id="companyPhone"
                        v-model.trim="form.phone"
                        type="text"
                        class="form-control"
                        placeholder="e.g. 07XXXXXXXX"
                        :readonly="!canEdit"
                        required
                      />
                    </div>
                  </div>

                  <div class="col-md-6 mb-4">
                    <label for="companyPhone2" class="form-label">
                      Secondary Phone Number
                      <span class="text-muted fw-normal">(Optional)</span>
                    </label>

                    <div class="input-group">
                      <span class="input-group-text">
                        <i class="bi bi-telephone-plus"></i>
                      </span>

                      <input
                        id="companyPhone2"
                        v-model.trim="form.phone_2"
                        type="text"
                        class="form-control"
                        placeholder="Alternative phone number"
                        :readonly="!canEdit"
                      />
                    </div>
                  </div>

                  <div class="col-md-6 mb-4">
                    <label for="companyEmail" class="form-label">
                      Official Email Address
                    </label>

                    <div class="input-group">
                      <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                      </span>

                      <input
                        id="companyEmail"
                        v-model.trim="form.email"
                        type="email"
                        class="form-control"
                        placeholder="company@example.com"
                        :readonly="!canEdit"
                        required
                      />
                    </div>
                  </div>

                  <div class="col-12 mb-4">
                    <label for="companyAddress" class="form-label">
                      Physical / Postal Address
                    </label>

                    <div class="input-group">
                      <span class="input-group-text align-items-start pt-2">
                        <i class="bi bi-geo-alt"></i>
                      </span>

                      <textarea
                        id="companyAddress"
                        v-model.trim="form.address"
                        class="form-control"
                        rows="3"
                        placeholder="Enter the official company address"
                        :readonly="!canEdit"
                        required
                      ></textarea>
                    </div>
                  </div>
                </div>

                <div
                  v-if="!canEdit"
                  class="alert alert-info mb-0"
                >
                  <i class="bi bi-lock me-2"></i>
                  You have view-only access to this information.
                </div>

                <div
                  v-else
                  class="d-flex justify-content-end align-items-center flex-wrap gap-2 border-top pt-4"
                >
                  <button
                    type="button"
                    class="btn btn-light"
                    :disabled="saving"
                    @click="resetForm"
                  >
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Reset
                  </button>

                  <button
                    type="submit"
                    class="btn btn-success save-button"
                    :disabled="saving || !hasChanges"
                  >
                    <span
                      v-if="saving"
                      class="spinner-border spinner-border-sm me-2"
                    ></span>

                    <i
                      v-else
                      class="bi bi-check-circle me-1"
                    ></i>

                    {{ saving ? 'Saving Changes...' : 'Save Changes' }}
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <div class="col-12 col-xl-3">
          <div class="card information-card">
            <div class="card-body">
              <div class="information-icon">
                <i class="bi bi-info-circle"></i>
              </div>

              <h6 class="fw-bold mt-3">About this section</h6>

              <p class="text-muted small mb-3">
                These are the official company contact details. Changes made
                here update the existing company record.
              </p>

              <hr />

              <div class="small text-muted">
                <div class="mb-2">
                  <i class="bi bi-shield-check me-2 text-success"></i>
                  Existing company record
                </div>

                <div class="mb-2">
                  <i class="bi bi-pencil-square me-2 text-success"></i>
                  Updates only
                </div>

                <div>
                  <i class="bi bi-person-lock me-2 text-success"></i>
                  Permission-controlled editing
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </TheMaster>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2';
import TheMaster from "@/components/dashboard/TheMaster.vue";

export default {
  name: 'CompanyContactInformation',
  components: {
    TheMaster
  },
  data() {
    return {
      loading: false,
      saving: false,
      loadError: '',

      // The official April Properties contact record.
      contactId: null,

      current_user: null,
      current_user_id: null,
      canEdit: false,

      form: {
        phone: '',
        phone_2: '',
        email: '',
        address: ''
      },

      originalForm: {
        phone: '',
        phone_2: '',
        email: '',
        address: ''
      }
    };
  },

  computed: {
    hasChanges() {
      return (
        this.form.phone !== this.originalForm.phone ||
        this.form.phone_2 !== this.originalForm.phone_2 ||
        this.form.email !== this.originalForm.email ||
        this.form.address !== this.originalForm.address
      );
    }
  },

  async mounted() {
    this.initializeUser();
    await this.loadPermissions();
    await this.loadContact();
  },

  methods: {
    initializeUser() {
      try {
        const storedUser = localStorage.getItem('user');

        if (storedUser) {
          this.current_user = JSON.parse(storedUser);
          this.current_user_id = this.current_user?.id || null;
        }
      } catch (error) {
        console.error('Unable to read logged-in user:', error);
      }
    },

    async loadPermissions() {
      if (!this.current_user_id) {
        this.canEdit = false;
        return;
      }

      try {
        const response = await axios.get(
          `/api/userpermissions/${this.current_user_id}`
        );

        const data = response.data;

        // Support the permission response structures used by the application.
        const permissions =
          data.permissions ||
          data.userpermissions ||
          data.lists?.permissions ||
          data.lists?.userpermissions ||
          [];

        this.canEdit = Array.isArray(permissions) &&
          permissions.some(permission => {
            const permissionId =
              typeof permission === 'object'
                ? Number(permission.permission_id ?? permission.id)
                : Number(permission);

            return permissionId === 7;
          });

      } catch (error) {
        console.error('Unable to load user permissions:', error);
        this.canEdit = false;
      }
    },

async loadContact() {
  this.loading = true;
  this.loadError = '';

  try {
    const response = await axios.get('/api/lists/contacts');

    const contacts = response.data?.lists?.contacts || [];

    // The existing April Properties company contact record is ID 1.
    const companyContact = contacts.find(
      contact => Number(contact.id) === 1
    );

    if (!companyContact) {
      this.contactId = null;
      this.loadError = 'The April Properties Ltd. company contact record could not be found.';
      return;
    }

    this.contactId = companyContact.id;

    this.form = {
      phone: companyContact.phone || '',
      phone_2: companyContact.phone_2 || '',
      email: companyContact.email || '',
      address: companyContact.address || ''
    };

    this.originalForm = { ...this.form };

  } catch (error) {
    console.error('Unable to load company contact information:', error);

    this.loadError =
      error.response?.data?.message ||
      'Unable to load company contact information. Please try again.';
  } finally {
    this.loading = false;
  }
},

    resetForm() {
      this.form = { ...this.originalForm };
    },

    async saveContact() {
      if (!this.canEdit || !this.contactId || this.saving) {
        return;
      }

      if (!this.form.phone || !this.form.email || !this.form.address) {
        Swal.fire(
          'Missing Information',
          'Please provide the primary phone number, email address and company address.',
          'warning'
        );
        return;
      }

      const confirmation = await Swal.fire({
        title: 'Save Changes?',
        text: 'Are you sure you want to update the company contact information?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Save Changes',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#176b45'
      });

      if (!confirmation.isConfirmed) {
        return;
      }

      this.saving = true;

      try {
        const payload = {
          phone: this.form.phone,
          phone_2: this.form.phone_2,
          email: this.form.email,
          address: this.form.address
        };

        await axios.put(
          `/api/contact/${this.contactId}`,
          payload
        );

        this.originalForm = { ...this.form };

        // Record the update in the existing activity log.
        if (this.current_user_id) {
          try {
            await axios.post('/api/activity', {
              description: 'Updated company contact information',
              user_id: this.current_user_id
            });
          } catch (activityError) {
            console.error('Activity logging failed:', activityError);
          }
        }

        await Swal.fire({
          title: 'Updated Successfully',
          text: 'Company contact information has been updated.',
          icon: 'success',
          confirmButtonColor: '#176b45'
        });

      } catch (error) {
        console.error('Company contact update failed:', error);

        Swal.fire({
          title: 'Update Failed',
          text:
            error.response?.data?.message ||
            'Unable to update company contact information. Please try again.',
          icon: 'error',
          confirmButtonColor: '#176b45'
        });

      } finally {
        this.saving = false;
      }
    }
  }
};
</script>

<style scoped>
.company-contact-page .pagetitle {
  padding-bottom: 5px;
}

.company-contact-page .pagetitle h1 {
  font-size: 25px;
  font-weight: 700;
  color: #263b32;
}

.contact-card,
.information-card {
  border: 0;
  border-radius: 12px;
  box-shadow: 0 2px 18px rgba(0, 0, 0, 0.055);
}

.contact-card .card-body {
  padding: 26px;
}

.contact-icon,
.information-icon {
  width: 46px;
  height: 46px;
  border-radius: 11px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #e9f3ed;
  color: #176b45;
  font-size: 21px;
}

.status-label {
  display: inline-flex;
  align-items: center;
  padding: 7px 12px;
  border-radius: 20px;
  background: #e9f3ed;
  color: #176b45;
  font-size: 12px;
  font-weight: 600;
}

.form-label {
  color: #34483e;
  font-size: 13px;
  font-weight: 600;
  margin-bottom: 8px;
}

.form-control,
.input-group-text {
  min-height: 43px;
  border-color: #dfe7e2;
  font-size: 13px;
}

.input-group-text {
  background: #f7faf8;
  color: #547361;
}

textarea.form-control {
  min-height: 95px;
}

.form-control:focus {
  border-color: #6b9c7e;
  box-shadow: 0 0 0 0.15rem rgba(23, 107, 69, 0.10);
}

.form-control[readonly] {
  background: #f8faf9;
  color: #58675f;
  cursor: default;
}

.save-button {
  background: #176b45;
  border-color: #176b45;
  padding: 9px 20px;
  font-size: 13px;
  font-weight: 600;
}

.save-button:hover,
.save-button:focus {
  background: #125638;
  border-color: #125638;
}

.save-button:disabled {
  background: #7b9b89;
  border-color: #7b9b89;
}

.information-card .card-body {
  padding: 22px;
}

.information-icon {
  width: 40px;
  height: 40px;
  font-size: 18px;
}

.information-card p {
  line-height: 1.7;
}

.loading-state {
  min-height: 230px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

@media (max-width: 767px) {
  .contact-card .card-body {
    padding: 18px;
  }

  .company-contact-page .pagetitle h1 {
    font-size: 21px;
  }
}
</style>
