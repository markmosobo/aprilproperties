
<template>
  <TheMaster>
    <section class="section dashboard payments-page">

      <!-- Page heading -->
      <div class="pagetitle">
        <h1>Payment Methods</h1>
        <p class="text-muted mb-0">
          Manage the payment channels used by April Properties.
        </p>
      </div>

      <!-- Summary cards -->
      <div class="row mt-4 g-3">

        <div class="col-12 col-md-4">
          <div class="card summary-card">
            <div class="card-body">
              <div class="summary-icon">
                <i class="bi bi-wallet2"></i>
              </div>
              <div>
                <div class="summary-label">Total Payment Methods</div>
                <div class="summary-value">{{ payments.length }}</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-4">
          <div class="card summary-card">
            <div class="card-body">
              <div class="summary-icon">
                <i class="bi bi-bank"></i>
              </div>
              <div>
                <div class="summary-label">Bank Transfers</div>
                <div class="summary-value">{{ bankCount }}</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-4">
          <div class="card summary-card">
            <div class="card-body">
              <div class="summary-icon">
                <i class="bi bi-phone"></i>
              </div>
              <div>
                <div class="summary-label">M-PESA Methods</div>
                <div class="summary-value">{{ mpesaCount }}</div>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Main payment methods card -->
      <div class="card payment-card mt-3">
        <div class="card-body">

          <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
              <h5 class="section-heading mb-1">Registered Payment Methods</h5>
              <p class="text-muted small mb-0">
                Bank accounts, M-PESA paybills and till numbers.
              </p>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">

              <button
                v-if="addTenantPermission"
                type="button"
                class="btn btn-success add-button"
                @click="openAddModal"
              >
                <i class="bi bi-plus-lg me-1"></i>
                Add Payment Method
              </button>

              <div class="dropdown">
                <button
                  class="btn btn-light border dropdown-toggle"
                  type="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                >
                  <i class="bi bi-grid me-1"></i>
                  Quick Links
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <router-link to="/managedproperties" class="dropdown-item">
                      <i class="bi bi-buildings me-2"></i>
                      Properties
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/pmslandlords" class="dropdown-item">
                      <i class="bi bi-person-badge me-2"></i>
                      Landlords
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/pmstenants" class="dropdown-item">
                      <i class="bi bi-people me-2"></i>
                      Tenants
                    </router-link>
                  </li>
                </ul>
              </div>

            </div>
          </div>

          <!-- Search and page size -->
          <div class="row align-items-center mb-3 g-3">

            <div class="col-12 col-md-6">
              <div class="search-box">
                <i class="bi bi-search"></i>
                <input
                  v-model.trim="search"
                  type="text"
                  class="form-control"
                  placeholder="Search account name, bank, paybill or account number..."
                />
              </div>
            </div>

            <div class="col-12 col-md-6 d-flex justify-content-md-end align-items-center gap-2">
              <label class="small text-muted">Show</label>
              <select v-model.number="perPage" class="form-select page-size">
                <option :value="10">10</option>
                <option :value="25">25</option>
                <option :value="50">50</option>
              </select>
              <span class="small text-muted">entries</span>
            </div>

          </div>

          <!-- Loading -->
          <div v-if="initializing" class="loading-state">
            <div class="spinner-border text-success" role="status"></div>
            <p class="text-muted mt-3 mb-0">Loading payment methods...</p>
          </div>

          <!-- Error -->
          <div v-else-if="loadError" class="alert alert-danger">
            <i class="bi bi-exclamation-triangle me-2"></i>
            {{ loadError }}
            <button
              type="button"
              class="btn btn-sm btn-outline-danger ms-2"
              @click="loadLists"
            >
              Retry
            </button>
          </div>

          <!-- Table -->
          <div v-else class="table-responsive">

            <table class="table payment-table align-middle">

              <thead>
                <tr>
                  <th>Account Name</th>
                  <th>Transfer Type</th>
                  <th>Bank / Payment Number</th>
                  <th>Account Number</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>

              <tbody v-if="paginatedPayments.length">

                <tr
                  v-for="payment in paginatedPayments"
                  :key="payment.id"
                >

                  <td>
                    <div class="account-name">
                      {{ payment.account_name || 'N/A' }}
                    </div>
                    <small class="text-muted">
                      Payment ID: #{{ payment.id }}
                    </small>
                  </td>

                  <td>
                    <span
                      class="transfer-badge"
                      :class="transferClass(payment.transfer_type)"
                    >
                      {{ payment.transfer_type || 'N/A' }}
                    </span>
                  </td>

                  <td>
                    <template v-if="payment.transfer_type === 'Bank Transfer'">
                      <div>{{ payment.bank_name || 'N/A' }}</div>
                    </template>

                    <template v-else-if="payment.transfer_type === 'Mpesa Till Number'">
                      <div>{{ payment.till_number || 'N/A' }}</div>
                    </template>

                    <template v-else-if="payment.transfer_type === 'Mpesa Paybill'">
                      <div>{{ payment.paybill_number || payment.paybill || 'N/A' }}</div>
                    </template>

                    <template v-else>
                      {{ payment.bank_name || payment.paybill_number || payment.paybill || payment.till_number || 'N/A' }}
                    </template>
                  </td>

                  <td>
                    {{ payment.account_number || 'N/A' }}
                  </td>

                  <td class="text-end">
                    <div class="dropdown">
                      <button
                        type="button"
                        class="btn btn-sm action-button dropdown-toggle"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                      >
                        Actions
                      </button>

                      <ul class="dropdown-menu dropdown-menu-end">

                        <li>
                          <button
                            type="button"
                            class="dropdown-item"
                            @click="viewPayment(payment)"
                          >
                            <i class="bi bi-eye me-2"></i>
                            View Details
                          </button>
                        </li>

                        <li v-if="editTenantPermission">
                          <button
                            type="button"
                            class="dropdown-item"
                            @click="editPayment(payment)"
                          >
                            <i class="bi bi-pencil-square me-2"></i>
                            Edit
                          </button>
                        </li>

                        <li v-if="deleteTenantPermission && Number(payment.id) !== 1">
                          <hr class="dropdown-divider" />
                          <button
                            type="button"
                            class="dropdown-item text-danger"
                            @click="deletePayment(payment.id)"
                          >
                            <i class="bi bi-trash me-2"></i>
                            Delete
                          </button>
                        </li>

                      </ul>
                    </div>
                  </td>

                </tr>

              </tbody>

              <tbody v-else>
                <tr>
                  <td colspan="5" class="text-center py-5">
                    <i class="bi bi-wallet2 empty-icon"></i>
                    <h6 class="mt-3">No payment methods found</h6>
                    <p class="text-muted small mb-0">
                      {{ search ? 'Try another search term.' : 'No payment methods have been registered yet.' }}
                    </p>
                  </td>
                </tr>
              </tbody>

            </table>
          </div>

          <!-- Pagination -->
          <div
            v-if="!initializing && filteredPayments.length"
            class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3"
          >

            <small class="text-muted">
              Showing {{ paginationStart }} to {{ paginationEnd }}
              of {{ filteredPayments.length }} entries
            </small>

            <div class="d-flex align-items-center gap-2">
              <button
                type="button"
                class="btn btn-sm btn-light border"
                :disabled="currentPage === 1"
                @click="currentPage--"
              >
                Previous
              </button>

              <span class="small fw-semibold">
                {{ currentPage }} / {{ totalPages }}
              </span>

              <button
                type="button"
                class="btn btn-sm btn-light border"
                :disabled="currentPage >= totalPages"
                @click="currentPage++"
              >
                Next
              </button>
            </div>

          </div>

        </div>
      </div>

      <!-- View Payment Modal -->
      <div
        class="modal fade"
        id="viewPaymentModal"
        tabindex="-1"
        aria-labelledby="viewPaymentModalLabel"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">

            <div class="modal-header">
              <div>
                <h5 class="modal-title" id="viewPaymentModalLabel">
                  Payment Method Details
                </h5>
                <small class="text-muted">
                  Registered payment information
                </small>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

              <div class="detail-row">
                <span>Account Name</span>
                <strong>{{ selectedPayment.account_name || 'N/A' }}</strong>
              </div>

              <div class="detail-row">
                <span>Transfer Type</span>
                <strong>{{ selectedPayment.transfer_type || 'N/A' }}</strong>
              </div>

              <div
                v-if="selectedPayment.transfer_type === 'Bank Transfer'"
                class="detail-row"
              >
                <span>Bank Name</span>
                <strong>{{ selectedPayment.bank_name || 'N/A' }}</strong>
              </div>

              <div
                v-if="selectedPayment.transfer_type === 'Mpesa Till Number'"
                class="detail-row"
              >
                <span>Till Number</span>
                <strong>{{ selectedPayment.till_number || 'N/A' }}</strong>
              </div>

              <div
                v-if="selectedPayment.transfer_type === 'Mpesa Paybill'"
                class="detail-row"
              >
                <span>Paybill Number</span>
                <strong>{{ selectedPayment.paybill_number || selectedPayment.paybill || 'N/A' }}</strong>
              </div>

              <div
                v-if="selectedPayment.account_number"
                class="detail-row"
              >
                <span>Account Number</span>
                <strong>{{ selectedPayment.account_number }}</strong>
              </div>

            </div>

            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-light"
                data-bs-dismiss="modal"
              >
                Close
              </button>
            </div>

          </div>
        </div>
      </div>

      <!-- Add Payment Modal -->
      <div
        class="modal fade"
        id="addPaymentModal"
        tabindex="-1"
        aria-labelledby="addPaymentModalLabel"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">

            <div class="modal-header">
              <div>
                <h5 class="modal-title" id="addPaymentModalLabel">
                  Add Payment Method
                </h5>
                <small class="text-muted">
                  Enter the new payment channel details.
                </small>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label">Account Name <span class="text-danger">*</span></label>
                <input
                  v-model.trim="form.account_name"
                  type="text"
                  class="form-control"
                  placeholder="Enter account name"
                />
                <div v-if="errors.account_name" class="text-danger small mt-1">
                  {{ errors.account_name }}
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Transfer Type <span class="text-danger">*</span></label>
                <select
                  v-model="form.transfer_type"
                  class="form-select"
                >
                  <option value="">Select transfer type</option>
                  <option value="Bank Transfer">Bank Transfer</option>
                  <option value="Mpesa Till Number">M-PESA Till Number</option>
                  <option value="Mpesa Paybill">M-PESA Paybill</option>
                </select>
                <div v-if="errors.transfer_type" class="text-danger small mt-1">
                  {{ errors.transfer_type }}
                </div>
              </div>

              <div v-if="form.transfer_type === 'Bank Transfer'" class="mb-3">
                <label class="form-label">Bank Name <span class="text-danger">*</span></label>
                <input
                  v-model.trim="form.bank_name"
                  type="text"
                  class="form-control"
                  placeholder="Enter bank name"
                />
                <div v-if="errors.bank_name" class="text-danger small mt-1">
                  {{ errors.bank_name }}
                </div>
              </div>

              <div v-if="form.transfer_type === 'Mpesa Till Number'" class="mb-3">
                <label class="form-label">Till Number <span class="text-danger">*</span></label>
                <input
                  v-model.trim="form.till_number"
                  type="text"
                  class="form-control"
                  placeholder="Enter till number"
                />
                <div v-if="errors.till_number" class="text-danger small mt-1">
                  {{ errors.till_number }}
                </div>
              </div>

              <div v-if="form.transfer_type === 'Mpesa Paybill'" class="mb-3">
                <label class="form-label">Paybill Number <span class="text-danger">*</span></label>
                <input
                  v-model.trim="form.paybill_number"
                  type="text"
                  class="form-control"
                  placeholder="Enter paybill number"
                />
                <div v-if="errors.paybill_number" class="text-danger small mt-1">
                  {{ errors.paybill_number }}
                </div>
              </div>

              <div
                v-if="form.transfer_type === 'Mpesa Paybill' || form.transfer_type === 'Bank Transfer'"
                class="mb-3"
              >
                <label class="form-label">Account Number</label>
                <input
                  v-model.trim="form.account_number"
                  type="text"
                  class="form-control"
                  placeholder="Enter account number"
                />
                <div v-if="errors.account_number" class="text-danger small mt-1">
                  {{ errors.account_number }}
                </div>
              </div>

            </div>

            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-light"
                data-bs-dismiss="modal"
                :disabled="saving"
              >
                Cancel
              </button>

              <button
                type="button"
                class="btn btn-success save-button"
                @click="createPayment"
                :disabled="saving"
              >
                <span v-if="saving" class="spinner-border spinner-border-sm me-2"></span>
                {{ saving ? 'Saving...' : 'Save Payment Method' }}
              </button>
            </div>

          </div>
        </div>
      </div>

      <!-- Edit Payment Modal -->
      <div
        class="modal fade"
        id="EditPaymentModal"
        tabindex="-1"
        aria-labelledby="EditPaymentModalLabel"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">

            <div class="modal-header">
              <div>
                <h5 class="modal-title" id="EditPaymentModalLabel">
                  Edit Payment Method
                </h5>
                <small class="text-muted">
                  Update the registered payment details.
                </small>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

              <div class="mb-3">
                <label class="form-label">Account Name <span class="text-danger">*</span></label>
                <input
                  v-model.trim="form.account_name"
                  type="text"
                  class="form-control"
                  placeholder="Enter account name"
                />
                <div v-if="errors.account_name" class="text-danger small mt-1">
                  {{ errors.account_name }}
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Transfer Type <span class="text-danger">*</span></label>
                <select v-model="form.transfer_type" class="form-select">
                  <option value="">Select transfer type</option>
                  <option value="Bank Transfer">Bank Transfer</option>
                  <option value="Mpesa Till Number">M-PESA Till Number</option>
                  <option value="Mpesa Paybill">M-PESA Paybill</option>
                </select>
                <div v-if="errors.transfer_type" class="text-danger small mt-1">
                  {{ errors.transfer_type }}
                </div>
              </div>

              <div v-if="form.transfer_type === 'Bank Transfer'" class="mb-3">
                <label class="form-label">Bank Name <span class="text-danger">*</span></label>
                <input
                  v-model.trim="form.bank_name"
                  type="text"
                  class="form-control"
                  placeholder="Enter bank name"
                />
                <div v-if="errors.bank_name" class="text-danger small mt-1">
                  {{ errors.bank_name }}
                </div>
              </div>

              <div v-if="form.transfer_type === 'Mpesa Till Number'" class="mb-3">
                <label class="form-label">Till Number <span class="text-danger">*</span></label>
                <input
                  v-model.trim="form.till_number"
                  type="text"
                  class="form-control"
                  placeholder="Enter till number"
                />
                <div v-if="errors.till_number" class="text-danger small mt-1">
                  {{ errors.till_number }}
                </div>
              </div>

              <div v-if="form.transfer_type === 'Mpesa Paybill'" class="mb-3">
                <label class="form-label">Paybill Number <span class="text-danger">*</span></label>
                <input
                  v-model.trim="form.paybill_number"
                  type="text"
                  class="form-control"
                  placeholder="Enter paybill number"
                />
                <div v-if="errors.paybill_number" class="text-danger small mt-1">
                  {{ errors.paybill_number }}
                </div>
              </div>

              <div
                v-if="form.transfer_type === 'Mpesa Paybill' || form.transfer_type === 'Bank Transfer'"
                class="mb-3"
              >
                <label class="form-label">Account Number</label>
                <input
                  v-model.trim="form.account_number"
                  type="text"
                  class="form-control"
                  placeholder="Enter account number"
                />
                <div v-if="errors.account_number" class="text-danger small mt-1">
                  {{ errors.account_number }}
                </div>
              </div>

            </div>

            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-light"
                data-bs-dismiss="modal"
                :disabled="saving"
              >
                Cancel
              </button>

              <button
                type="button"
                class="btn btn-success save-button"
                @click="confirmEditPayment"
                :disabled="saving"
              >
                <span v-if="saving" class="spinner-border spinner-border-sm me-2"></span>
                {{ saving ? 'Updating...' : 'Save Changes' }}
              </button>
            </div>

          </div>
        </div>
      </div>

    </section>
  </TheMaster>
</template>

<script>
import TheMaster from "@/components/dashboard/TheMaster.vue";
import axios from "axios";
import Swal from "sweetalert2";

const toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true
});

export default {
  name: "PaymentMethods",

  components: {
    TheMaster
  },

  data() {
    return {
      payments: [],

      initializing: true,
      saving: false,
      loadError: "",

      search: "",
      currentPage: 1,
      perPage: 10,

      user: {},
      current_user: "",
      current_user_id: null,

      permissions: [],
      addTenantPermission: false,
      editTenantPermission: false,
      deleteTenantPermission: false,

      selectedPayment: {},

      form: {
        transfer_type: "",
        account_name: "",
        bank_name: "",
        account_number: "",
        paybill_number: "",
        till_number: ""
      },

      errors: {
        transfer_type: "",
        account_name: "",
        bank_name: "",
        account_number: "",
        paybill_number: "",
        till_number: ""
      }
    };
  },

  computed: {
    bankCount() {
      return this.payments.filter(
        payment => payment.transfer_type === "Bank Transfer"
      ).length;
    },

    mpesaCount() {
      return this.payments.filter(
        payment =>
          payment.transfer_type === "Mpesa Till Number" ||
          payment.transfer_type === "Mpesa Paybill"
      ).length;
    },

    filteredPayments() {
      const term = this.search.toLowerCase();

      if (!term) return this.payments;

      return this.payments.filter(payment => {
        return [
          payment.account_name,
          payment.account_number,
          payment.transfer_type,
          payment.bank_name,
          payment.paybill,
          payment.paybill_number,
          payment.till_number
        ].some(value =>
          String(value || "").toLowerCase().includes(term)
        );
      });
    },

    totalPages() {
      return Math.max(
        1,
        Math.ceil(this.filteredPayments.length / this.perPage)
      );
    },

    paginatedPayments() {
      const start = (this.currentPage - 1) * this.perPage;

      return this.filteredPayments.slice(
        start,
        start + this.perPage
      );
    },

    paginationStart() {
      return this.filteredPayments.length
        ? (this.currentPage - 1) * this.perPage + 1
        : 0;
    },

    paginationEnd() {
      return Math.min(
        this.currentPage * this.perPage,
        this.filteredPayments.length
      );
    }
  },

  watch: {
    search() {
      this.currentPage = 1;
    },

    perPage() {
      this.currentPage = 1;
    },

    totalPages(newValue) {
      if (this.currentPage > newValue) {
        this.currentPage = newValue;
      }
    }
  },

  async mounted() {
    this.initializeUser();

    await this.getUserPermissions();

    await this.loadLists();
  },

  methods: {

    initializeUser() {
      try {
        this.user = JSON.parse(localStorage.getItem("user")) || {};

        this.current_user_id = this.user.id || null;

        this.current_user = [
          this.user.first_name,
          this.user.last_name
        ].filter(Boolean).join(" ");

      } catch (error) {
        console.error("Unable to initialize user:", error);
        this.user = {};
      }
    },

    async getUserPermissions() {
      if (!this.current_user_id) return;

      try {
        const response = await axios.get(
          `/api/userpermissions/${this.current_user_id}`
        );

        this.permissions = response.data.permissions || [];

        this.addTenantPermission = this.permissions.some(permission =>
          Number(permission.permission_id) === 6 &&
          Number(permission.status) === 1
        );

        this.editTenantPermission = this.permissions.some(permission =>
          Number(permission.permission_id) === 7 &&
          Number(permission.status) === 1
        );

        this.deleteTenantPermission = this.permissions.some(permission =>
          Number(permission.permission_id) === 8 &&
          Number(permission.status) === 1
        );

      } catch (error) {
        console.error("Error fetching permissions:", error);

        this.addTenantPermission = false;
        this.editTenantPermission = false;
        this.deleteTenantPermission = false;
      }
    },

    async loadLists() {
      this.initializing = true;
      this.loadError = "";

      try {
        const response = await axios.get("/api/lists/payments");

        this.payments = response.data?.lists?.payments || [];

        // Log page visit without interrupting the payment list.
        if (this.current_user_id) {
          try {
            await axios.post("/api/activity", {
              description: `${this.current_user} visited payments page`,
              user_id: this.current_user_id
            });
          } catch (activityError) {
            console.error("Payment page activity logging failed:", activityError);
          }
        }

      } catch (error) {
        console.error("Error fetching payment methods:", error);

        this.loadError =
          error.response?.data?.message ||
          "Unable to load payment methods. Please try again.";

      } finally {
        this.initializing = false;
      }
    },

    resetForm() {
      this.form = {
        transfer_type: "",
        account_name: "",
        bank_name: "",
        account_number: "",
        paybill_number: "",
        till_number: ""
      };

      this.errors = {
        transfer_type: "",
        account_name: "",
        bank_name: "",
        account_number: "",
        paybill_number: "",
        till_number: ""
      };
    },

    clearErrors() {
      Object.keys(this.errors).forEach(key => {
        this.errors[key] = "";
      });
    },

    getModal(id) {
      const element = document.getElementById(id);

      if (!element || !window.bootstrap?.Modal) {
        return null;
      }

      return window.bootstrap.Modal.getOrCreateInstance(element);
    },

    showModal(id) {
      const modal = this.getModal(id);

      if (modal) {
        modal.show();
      } else {
        console.error(`Unable to open modal: ${id}`);
      }
    },

    hideModal(id) {
      const modal = this.getModal(id);

      if (modal) {
        modal.hide();
      }
    },

    openAddModal() {
      this.resetForm();
      this.showModal("addPaymentModal");
    },

    viewPayment(payment) {
      this.selectedPayment = { ...payment };
      this.showModal("viewPaymentModal");
    },

    editPayment(payment) {
      this.selectedPayment = { ...payment };

      this.resetForm();

      this.form = {
        transfer_type: payment.transfer_type || "",
        account_name: payment.account_name || "",
        bank_name: payment.bank_name || "",
        account_number: payment.account_number || "",
        paybill_number: payment.paybill_number || payment.paybill || "",
        till_number: payment.till_number || ""
      };

      this.showModal("EditPaymentModal");
    },

    validatePaymentForm() {
      this.clearErrors();

      let valid = true;

      if (!this.form.account_name.trim()) {
        this.errors.account_name = "Account name is required.";
        valid = false;
      }

      if (!this.form.transfer_type) {
        this.errors.transfer_type = "Transfer type is required.";
        valid = false;
      }

      if (
        this.form.transfer_type === "Bank Transfer" &&
        !this.form.bank_name.trim()
      ) {
        this.errors.bank_name = "Bank name is required.";
        valid = false;
      }

      if (
        this.form.transfer_type === "Mpesa Till Number" &&
        !this.form.till_number.trim()
      ) {
        this.errors.till_number = "Till number is required.";
        valid = false;
      }

      if (
        this.form.transfer_type === "Mpesa Paybill" &&
        !this.form.paybill_number.trim()
      ) {
        this.errors.paybill_number = "Paybill number is required.";
        valid = false;
      }

      return valid;
    },

    async logActivity(description) {
      if (!this.current_user_id) return;

      try {
        await axios.post("/api/activity", {
          description,
          user_id: this.current_user_id
        });
      } catch (error) {
        console.error("Activity logging failed:", error);
      }
    },

    async createPayment() {
      if (this.saving || !this.validatePaymentForm()) {
        return;
      }

      this.saving = true;

      try {
        const payload = {
          account_name: this.form.account_name,
          transfer_type: this.form.transfer_type,
          bank_name: this.form.bank_name,
          account_number: this.form.account_number,
          paybill_number: this.form.paybill_number,
          till_number: this.form.till_number
        };

        const response = await axios.post("/api/payment", payload);

        const paymentId = response.data?.payment?.id;

        await this.logActivity(
          `${this.current_user} added payment method ID ${paymentId || ""}`
        );

        this.hideModal("addPaymentModal");

        this.resetForm();

        await this.loadLists();

        toast.fire("Success!", "Payment method created successfully.", "success");

      } catch (error) {
        console.error("Payment creation failed:", error);

        Swal.fire(
          "Error!",
          error.response?.data?.message || "Unable to create payment method.",
          "error"
        );

      } finally {
        this.saving = false;
      }
    },

    async confirmEditPayment() {
      if (!this.selectedPayment?.id || this.saving) {
        return;
      }

      if (!this.validatePaymentForm()) {
        return;
      }

      const confirmation = await Swal.fire({
        title: "Update Payment Method?",
        text: "Are you sure you want to save these changes?",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#176b45",
        confirmButtonText: "Yes, update",
        cancelButtonText: "Cancel"
      });

      if (!confirmation.isConfirmed) return;

      this.saving = true;

      try {
        const payload = {
          account_name: this.form.account_name,
          transfer_type: this.form.transfer_type,
          bank_name: this.form.bank_name,
          account_number: this.form.account_number,
          paybill: this.form.paybill_number,
          till_number: this.form.till_number
        };

        await axios.put(
          `/api/payment/${this.selectedPayment.id}`,
          payload
        );

        await this.logActivity(
          `${this.current_user} updated payment method ID ${this.selectedPayment.id}`
        );

        this.hideModal("EditPaymentModal");

        await this.loadLists();

        toast.fire("Success!", "Payment method updated successfully.", "success");

      } catch (error) {
        console.error("Payment update failed:", error);

        Swal.fire(
          "Update Failed",
          error.response?.data?.message || "Unable to update payment method.",
          "error"
        );

      } finally {
        this.saving = false;
      }
    },

    async deletePayment(id) {
      const confirmation = await Swal.fire({
        title: "Delete Payment Method?",
        text: "This action cannot be undone.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#b02a37",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Yes, delete it",
        cancelButtonText: "Cancel"
      });

      if (!confirmation.isConfirmed) return;

      try {
        await axios.delete(`/api/payment/${id}`);

        await this.logActivity(
          `${this.current_user} deleted payment method ID ${id}`
        );

        await this.loadLists();

        toast.fire("Deleted!", "Payment method deleted successfully.", "success");

      } catch (error) {
        console.error("Payment deletion failed:", error);

        Swal.fire(
          "Delete Failed",
          error.response?.data?.message || "Unable to delete payment method.",
          "error"
        );
      }
    },

    transferClass(type) {
      if (type === "Bank Transfer") return "bank-badge";

      if (type === "Mpesa Paybill") return "paybill-badge";

      if (type === "Mpesa Till Number") return "till-badge";

      return "other-badge";
    }

  }
};
</script>

<style scoped>
.payments-page .pagetitle h1 {
  font-size: 25px;
  font-weight: 700;
  color: #263b32;
}

.summary-card,
.payment-card {
  border: 0;
  border-radius: 12px;
  box-shadow: 0 2px 18px rgba(0, 0, 0, 0.055);
}

.summary-card .card-body {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 20px;
}

.summary-icon {
  width: 46px;
  height: 46px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 11px;
  background: #e9f3ed;
  color: #176b45;
  font-size: 21px;
}

.summary-label {
  color: #748078;
  font-size: 12px;
  margin-bottom: 5px;
}

.summary-value {
  color: #263b32;
  font-size: 23px;
  font-weight: 700;
}

.payment-card .card-body {
  padding: 25px;
}

.section-heading {
  color: #263b32;
  font-size: 17px;
  font-weight: 700;
}

.add-button,
.save-button {
  background: #176b45;
  border-color: #176b45;
  font-size: 13px;
  font-weight: 600;
  padding: 9px 16px;
}

.add-button:hover,
.save-button:hover {
  background: #125638;
  border-color: #125638;
}

.search-box {
  position: relative;
}

.search-box > i {
  position: absolute;
  left: 13px;
  top: 50%;
  transform: translateY(-50%);
  color: #829087;
}

.search-box input {
  padding-left: 38px;
  height: 40px;
  font-size: 13px;
  border-color: #dfe7e2;
  border-radius: 7px;
}

.page-size {
  width: 75px;
  font-size: 13px;
}

.payment-table {
  margin-bottom: 0;
}

.payment-table thead th {
  background: #f7faf8;
  color: #53645a;
  font-size: 12px;
  font-weight: 700;
  padding: 14px 12px;
  border-bottom: 1px solid #e8eee9;
  white-space: nowrap;
}

.payment-table tbody td {
  color: #46564c;
  font-size: 13px;
  padding: 15px 12px;
  border-bottom: 1px solid #edf1ee;
}

.payment-table tbody tr:hover {
  background: #fafcfb;
}

.account-name {
  color: #263b32;
  font-weight: 600;
}

.transfer-badge {
  display: inline-block;
  padding: 6px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
  white-space: nowrap;
}

.bank-badge {
  color: #245a88;
  background: #eaf2fa;
}

.paybill-badge {
  color: #176b45;
  background: #e9f3ed;
}

.till-badge {
  color: #87601a;
  background: #fff5df;
}

.other-badge {
  color: #626d66;
  background: #f0f2f1;
}

.action-button {
  background: #f7faf8;
  border: 1px solid #dfe7e2;
  color: #34483e;
  font-size: 12px;
}

.action-button:hover {
  background: #e9f3ed;
  color: #176b45;
}

.dropdown-item {
  font-size: 13px;
  padding: 9px 14px;
}

.loading-state {
  min-height: 250px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.empty-icon {
  font-size: 35px;
  color: #aab8af;
}

.detail-row {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 15px;
  padding: 13px 0;
  border-bottom: 1px solid #edf1ee;
  font-size: 13px;
}

.detail-row:last-child {
  border-bottom: 0;
}

.detail-row span {
  color: #78857d;
}

.detail-row strong {
  color: #263b32;
  text-align: right;
  overflow-wrap: anywhere;
}

.modal-content {
  border: 0;
  border-radius: 12px;
  overflow: hidden;
}

.modal-header {
  padding: 20px 22px;
  border-bottom: 1px solid #edf1ee;
}

.modal-title {
  color: #263b32;
  font-size: 17px;
  font-weight: 700;
}

.modal-body {
  padding: 22px;
}

.modal-footer {
  padding: 15px 22px;
  border-top: 1px solid #edf1ee;
}

.form-label {
  color: #34483e;
  font-size: 13px;
  font-weight: 600;
}

.form-control,
.form-select {
  min-height: 42px;
  border-color: #dfe7e2;
  font-size: 13px;
}

.form-control:focus,
.form-select:focus {
  border-color: #6b9c7e;
  box-shadow: 0 0 0 0.15rem rgba(23, 107, 69, 0.10);
}

@media (max-width: 767px) {
  .payment-card .card-body {
    padding: 17px;
  }

  .payments-page .pagetitle h1 {
    font-size: 21px;
  }

  .summary-card .card-body {
    padding: 15px;
  }
}
</style>
