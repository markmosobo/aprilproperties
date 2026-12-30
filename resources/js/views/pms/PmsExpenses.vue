
<template>
  <TheMaster>
    <section class="section dashboard expense-page">

      <!-- Page heading -->
      <div class="expense-heading">
        <div>
          <div class="page-eyebrow">FINANCE &amp; ACCOUNTING</div>
          <h2>Expense Management</h2>
          <p>Monitor, record and review property expenditure.</p>
        </div>

        <button
          v-if="addExpensePermission"
          class="btn btn-add-expense"
          @click="addExpense"
        >
          <i class="bi bi-plus-lg me-2"></i>
          Record Expense
        </button>
      </div>

      <!-- Filters -->
      <div class="expense-filter-panel">
        <div class="filter-heading">
          <div>
            <h6>Expense Overview</h6>
            <small>Filter transactions by reporting month or property.</small>
          </div>
          <button class="btn btn-light btn-sm" @click="resetFilters">
            <i class="bi bi-arrow-counterclockwise me-1"></i>
            Reset filters
          </button>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-lg-4 col-md-6">
            <label class="form-label">Rent Month</label>
            <select v-model="selectedMonth" class="form-select">
              <option value="">All reporting months</option>
              <option
                v-for="month in availableMonths"
                :key="month"
                :value="month"
              >
                {{ month }}
              </option>
            </select>
          </div>

          <div class="col-lg-4 col-md-6">
            <label class="form-label">Property</label>
            <select v-model="selectedProperty" class="form-select">
              <option value="">All properties</option>
              <option
                v-for="property in properties"
                :key="property.id"
                :value="String(property.id)"
              >
                {{ property.name }}
              </option>
            </select>
          </div>

          <div class="col-lg-4 col-md-12">
            <label class="form-label">Search expenses</label>
            <div class="search-field">
              <i class="bi bi-search"></i>
              <input
                type="text"
                v-model="searchQuery"
                class="form-control"
                placeholder="Search reference, recipient or remarks..."
              />
            </div>
          </div>
        </div>
      </div>

      <!-- Summary cards -->
      <div class="row g-3 expense-summary">

        <div class="col-xl-4 col-md-6">
          <div class="summary-card">
            <div class="summary-icon green">
              <i class="bi bi-wallet2"></i>
            </div>
            <div>
              <span>Total Expenditure</span>
              <h3>KES {{ formatNumber(totalExpenses) }}</h3>
              <small>Based on current filters</small>
            </div>
          </div>
        </div>

        <div class="col-xl-4 col-md-6">
          <div class="summary-card">
            <div class="summary-icon blue">
              <i class="bi bi-receipt"></i>
            </div>
            <div>
              <span>Transactions</span>
              <h3>{{ filteredExpenses.length }}</h3>
              <small>Recorded expense entries</small>
            </div>
          </div>
        </div>

        <div class="col-xl-4 col-md-6">
          <div class="summary-card">
            <div class="summary-icon orange">
              <i class="bi bi-calendar3"></i>
            </div>
            <div>
              <span>Reporting Period</span>
              <h3 class="period-value">
                {{ selectedMonth || 'All Months' }}
              </h3>
              <small>Expense allocation period</small>
            </div>
          </div>
        </div>

      </div>

      <!-- Transaction table -->
      <div class="expense-table-card">

        <div class="table-card-heading">
          <div>
            <h5>Expense Transactions</h5>
            <p>Detailed record of expenditure across managed properties.</p>
          </div>

          <span class="record-count">
            {{ filteredExpenses.length }} records
          </span>
        </div>

        <div v-if="initializing" class="loading-state">
          <div class="spinner-border text-success"></div>
          <p>Loading expense records...</p>
        </div>

        <div v-else-if="loadError" class="empty-state">
          <i class="bi bi-exclamation-circle"></i>
          <h6>Unable to load expenses</h6>
          <p>{{ loadError }}</p>
          <button class="btn btn-outline-success btn-sm" @click="loadLists">
            Try again
          </button>
        </div>

        <div v-else class="table-responsive">
          <table class="table expense-table align-middle">
            <thead>
              <tr>
                <th>REFERENCE</th>
                <th>PROPERTY</th>
                <th>RENT MONTH</th>
                <th>EXPENSE TYPE</th>
                <th>AMOUNT</th>
                <th>PAID TO</th>
                <th>CHECKED BY</th>
                <th>DATE RECORDED</th>
                <th class="text-end">ACTION</th>
              </tr>
            </thead>

            <tbody>
              <tr
                v-for="expense in paginatedExpenses"
                :key="expense.id"
              >
                <td>
                  <span class="reference-number">
                    {{ expense.ref_no || 'N/A' }}
                  </span>
                </td>

                <td>
                  <div class="property-name">
                    {{ getPropertyName(expense) }}
                  </div>
                  <small v-if="expense.unit" class="text-muted">
                    Unit {{ expense.unit.unit_number }}
                  </small>
                </td>

                <td>
                  <span class="month-label">
                    {{ expense.rent_month || 'Not specified' }}
                  </span>
                </td>

                <td>{{ expense.payment_type || 'N/A' }}</td>

                <td class="amount-cell">
                  KES {{ formatNumber(expense.amount_paid) }}
                </td>

                <td>{{ expense.paid_to || 'N/A' }}</td>

                <td>
                  {{ expense.user
                    ? expense.user.first_name + ' ' + expense.user.last_name
                    : 'N/A'
                  }}
                </td>

                <td>{{ format_date(expense.created_at) }}</td>

                <td class="text-end">
                  <div class="dropdown">
                    <button
                      class="btn btn-action dropdown-toggle"
                      type="button"
                      data-bs-toggle="dropdown"
                      aria-expanded="false"
                    >
                      Actions
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                      <li>
                        <button
                          class="dropdown-item"
                          @click="viewExpense(expense)"
                        >
                          <i class="bi bi-eye me-2"></i> View details
                        </button>
                      </li>

                      <li v-if="editExpensePermission">
                        <button
                          class="dropdown-item"
                          @click="editExpense(expense)"
                        >
                          <i class="bi bi-pencil me-2"></i> Edit expense
                        </button>
                      </li>

                      <li>
                        <button
                          class="dropdown-item"
                          @click="generateInvoice(expense.id)"
                        >
                          <i class="bi bi-file-earmark-pdf me-2"></i>
                          Download expense PDF
                        </button>
                      </li>

                      <li v-if="deleteExpensePermission">
                        <hr class="dropdown-divider">
                        <button
                          class="dropdown-item text-danger"
                          @click="deleteExpense(expense.id)"
                        >
                          <i class="bi bi-trash me-2"></i> Delete expense
                        </button>
                      </li>
                    </ul>
                  </div>
                </td>
              </tr>

              <tr v-if="filteredExpenses.length === 0">
                <td colspan="9">
                  <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h6>No expenses found</h6>
                    <p>There are no transactions matching your current filters.</p>
                    <button
                      class="btn btn-outline-success btn-sm"
                      @click="resetFilters"
                    >
                      Clear filters
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div
          v-if="!initializing && filteredExpenses.length > 0"
          class="table-pagination"
        >
          <span>
            Showing {{ paginationStart }}–{{ paginationEnd }}
            of {{ filteredExpenses.length }} transactions
          </span>

          <div class="pagination-controls">
            <button
              class="btn btn-sm btn-light"
              :disabled="currentPage === 1"
              @click="currentPage--"
            >
              <i class="bi bi-chevron-left"></i>
            </button>

            <span>{{ currentPage }} / {{ totalPages }}</span>

            <button
              class="btn btn-sm btn-light"
              :disabled="currentPage >= totalPages"
              @click="currentPage++"
            >
              <i class="bi bi-chevron-right"></i>
            </button>
          </div>
        </div>

        <div class="table-total">
          <span>Total expenditure for current selection</span>
          <strong>KES {{ formatNumber(totalExpenses) }}</strong>
        </div>

      </div>

      <!-- View Expense Modal -->
      <div
        class="modal fade"
        id="viewExpenseModal"
        tabindex="-1"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content modern-modal">

            <div class="modal-header">
              <div>
                <span class="modal-eyebrow">TRANSACTION DETAILS</span>
                <h5 class="modal-title">Expense Record</h5>
              </div>
              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
              ></button>
            </div>

            <div class="modal-body" v-if="selectedExpense">
              <div class="expense-detail-reference">
                {{ selectedExpense.ref_no }}
              </div>

              <div class="detail-amount">
                KES {{ formatNumber(selectedExpense.amount_paid) }}
              </div>

              <div class="detail-grid">
                <div class="detail-item">
                  <span>Property</span>
                  <strong>{{ getPropertyName(selectedExpense) }}</strong>
                </div>

                <div class="detail-item">
                  <span>Rent Month</span>
                  <strong>{{ selectedExpense.rent_month || 'N/A' }}</strong>
                </div>

                <div class="detail-item">
                  <span>Expense Type</span>
                  <strong>{{ selectedExpense.payment_type || 'N/A' }}</strong>
                </div>

                <div class="detail-item">
                  <span>Paid To</span>
                  <strong>{{ selectedExpense.paid_to || 'N/A' }}</strong>
                </div>

                <div class="detail-item">
                  <span>Unit</span>
                  <strong>
                    {{ selectedExpense.unit
                      ? selectedExpense.unit.unit_number
                      : 'Property level'
                    }}
                  </strong>
                </div>

                <div class="detail-item">
                  <span>Checked By</span>
                  <strong>
                    {{ selectedExpense.user
                      ? selectedExpense.user.first_name + ' ' + selectedExpense.user.last_name
                      : 'N/A'
                    }}
                  </strong>
                </div>

                <div class="detail-item">
                  <span>Date Recorded</span>
                  <strong>{{ format_date(selectedExpense.created_at) }}</strong>
                </div>
              </div>
            </div>

            <div class="modal-footer">
              <button
                class="btn btn-light"
                data-bs-dismiss="modal"
              >
                Close
              </button>
              <button
                class="btn btn-add-expense"
                @click="generateInvoice(selectedExpense.id)"
              >
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Download PDF
              </button>
            </div>

          </div>
        </div>
      </div>

      <!-- Add Expense Modal -->
      <div
        class="modal fade"
        id="AddExpenseModal"
        tabindex="-1"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content modern-modal">

            <div class="modal-header">
              <div>
                <span class="modal-eyebrow">FINANCIAL RECORDS</span>
                <h5 class="modal-title">Record New Expense</h5>
                <p class="modal-description">
                  Enter the details of the expenditure below.
                </p>
              </div>

              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
              ></button>
            </div>

            <div class="modal-body">
              <form @submit.prevent="submit">

                <div class="form-section-title">
                  <i class="bi bi-building me-2"></i>
                  Property &amp; Reporting Period
                </div>

                <div class="row g-3">

                  <div class="col-md-6">
                    <label class="form-label">Property <span>*</span></label>

                    <input
                      type="text"
                      v-model="searchQueryProperty"
                      class="form-control mb-2"
                      placeholder="Search for a property..."
                    />

                    <select
                      v-model="data.pms_property_id"
                      class="form-select"
                      :class="{ 'is-invalid': errors.pms_property_id }"
                      @change="onAddPropertyChange"
                    >
                      <option value="">Select property</option>
                      <option
                        v-for="property in filteredPropertiesForForm"
                        :key="property.id"
                        :value="property.id"
                      >
                        {{ property.name }}
                      </option>
                    </select>

                    <div class="invalid-feedback">
                      {{ errors.pms_property_id }}
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Unit (Optional)</label>

                    <select
                      v-model="data.pms_unit_id"
                      class="form-select"
                      :disabled="!data.pms_property_id"
                    >
                      <option value="">Property-level expense</option>
                      <option
                        v-for="unit in addPropertyUnits"
                        :key="unit.id"
                        :value="unit.id"
                      >
                        {{ unit.unit_number }}
                      </option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Rent Month <span>*</span></label>

                    <select
                      id="rentMonth"
                      v-model="data.rentMonth"
                      class="form-select"
                      :class="{ 'is-invalid': errors.rentMonth }"
                    >
                      <option value="">Select reporting month</option>
                      <option
                        v-for="month in months"
                        :key="month"
                        :value="month"
                      >
                        {{ month }}
                      </option>
                    </select>

                    <div class="invalid-feedback">
                      {{ errors.rentMonth }}
                    </div>
                    <small class="form-hint">
                      The rent month this expense should be allocated to.
                    </small>
                  </div>

                </div>

                <div class="form-section-title mt-4">
                  <i class="bi bi-cash-stack me-2"></i>
                  Expense Information
                </div>

                <div class="row g-3">

                  <div class="col-md-6">
                    <label class="form-label">Amount Paid (KES) <span>*</span></label>
                    <input
                      type="number"
                      min="0.01"
                      step="0.01"
                      v-model="data.amount_paid"
                      class="form-control"
                      :class="{ 'is-invalid': errors.amount_paid }"
                      placeholder="e.g. 5000"
                    />
                    <div class="invalid-feedback">
                      {{ errors.amount_paid }}
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Paid To <span>*</span></label>
                    <input
                      type="text"
                      v-model="data.paid_to"
                      class="form-control"
                      :class="{ 'is-invalid': errors.paid_to }"
                      placeholder="Recipient or supplier name"
                    />
                    <div class="invalid-feedback">
                      {{ errors.paid_to }}
                    </div>
                  </div>

                  <div class="col-12">
                    <label class="form-label">Expense Description <span>*</span></label>
                    <textarea
                      v-model="data.payment_type"
                      class="form-control"
                      :class="{ 'is-invalid': errors.payment_type }"
                      rows="3"
                      placeholder="Describe the expenditure, e.g. plumbing repairs, cleaning or maintenance..."
                    ></textarea>
                    <div class="invalid-feedback">
                      {{ errors.payment_type }}
                    </div>
                  </div>

                </div>

                <div class="expense-note mt-4">
                  <i class="bi bi-info-circle me-2"></i>
                  The transaction date will be recorded automatically when
                  this expense is saved.
                </div>

              </form>
            </div>

            <div class="modal-footer">
              <button
                class="btn btn-light"
                data-bs-dismiss="modal"
                :disabled="saving"
              >
                Cancel
              </button>

              <button
                class="btn btn-add-expense"
                @click="submit"
                :disabled="saving"
              >
                <span
                  v-if="saving"
                  class="spinner-border spinner-border-sm me-2"
                ></span>
                {{ saving ? 'Saving...' : 'Save Expense' }}
              </button>
            </div>

          </div>
        </div>
      </div>

      <!-- Edit Expense Modal -->
      <div
        class="modal fade"
        id="EditExpenseModal"
        tabindex="-1"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content modern-modal">

            <div class="modal-header">
              <div>
                <span class="modal-eyebrow">TRANSACTION MANAGEMENT</span>
                <h5 class="modal-title">Edit Expense</h5>
                <p class="modal-description">
                  Reference: {{ ref_no }}
                </p>
              </div>

              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
              ></button>
            </div>

            <div class="modal-body">
              <form @submit.prevent="confirmEditExpense">

                <div class="row g-3">

                  <div class="col-md-6">
                    <label class="form-label">Property</label>
                    <select
                      v-model="form.pms_property_id"
                      class="form-select"
                      @change="getUnits"
                    >
                      <option value="">Select property</option>
                      <option
                        v-for="property in properties"
                        :key="property.id"
                        :value="property.id"
                      >
                        {{ property.name }}
                      </option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Unit (Optional)</label>
                    <select
                      v-model="form.pms_unit_id"
                      class="form-select"
                      :disabled="!form.pms_property_id"
                    >
                      <option value="">Property-level expense</option>
                      <option
                        v-for="unit in propunits"
                        :key="unit.id"
                        :value="unit.id"
                      >
                        {{ unit.unit_number }}
                      </option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Rent Month</label>
                    <select
                      v-model="form.rent_month"
                      class="form-select"
                    >
                      <option value="">Select reporting month</option>
                      <option
                        v-for="month in months"
                        :key="month"
                        :value="month"
                      >
                        {{ month }}
                      </option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Amount Paid (KES)</label>
                    <input
                      type="number"
                      min="0.01"
                      step="0.01"
                      v-model="form.amount_paid"
                      class="form-control"
                    />
                  </div>

                  <div class="col-12">
                    <label class="form-label">Paid To</label>
                    <input
                      type="text"
                      v-model="form.paid_to"
                      class="form-control"
                    />
                  </div>

                  <div class="col-12">
                    <label class="form-label">Expense Description</label>
                    <textarea
                      v-model="form.payment_type"
                      class="form-control"
                      rows="3"
                    ></textarea>
                  </div>

                </div>
              </form>
            </div>

            <div class="modal-footer">
              <button
                class="btn btn-light"
                data-bs-dismiss="modal"
                :disabled="loading"
              >
                Cancel
              </button>

              <button
                class="btn btn-add-expense"
                @click="confirmEditExpense"
                :disabled="loading"
              >
                <span
                  v-if="loading"
                  class="spinner-border spinner-border-sm me-2"
                ></span>
                {{ loading ? 'Updating...' : 'Update Expense' }}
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
import moment from "moment";
import jsPDF from "jspdf";

const toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000
});

window.toast = toast;

export default {
  name: "PmsExpenses",

  components: {
    TheMaster
  },

  data() {
    return {
      expenses: [],
      properties: [],
      units: [],
      propunits: [],

      user: {},
      currentUser: {},
      current_user: "",
      current_user_id: null,
      userId: null,
      permissions: [],

      months: [],
      selectedMonth: "",
      selectedProperty: "",
      searchQuery: "",

      searchQueryProperty: "",

      selectedExpense: {},
      pmsexpense: {},
      ref_no: "",

      currentPage: 1,
      perPage: 10,

      form: {
        pms_property_id: "",
        pms_unit_id: "",
        paid_to: "",
        amount_paid: "",
        payment_type: "",
        rent_month: ""
      },

      data: {
        pms_property_id: "",
        pms_unit_id: "",
        paid_to: "",
        amount_paid: "",
        payment_type: "",
        rentMonth: "",
        checked_by: ""
      },

      errors: {},

      loading: false,
      saving: false,
      initializing: true,
      loadError: "",

      addExpensePermission: false,
      editExpensePermission: false,
      deleteExpensePermission: false
    };
  },

  computed: {
    availableMonths() {
      const months = this.expenses
        .map(expense => expense.rent_month)
        .filter(Boolean);

      return [...new Set([...months, ...this.months])]
        .sort((a, b) => {
          return moment(a, "MMMM YYYY").valueOf() -
            moment(b, "MMMM YYYY").valueOf();
        });
    },

    filteredExpenses() {
      const query = this.searchQuery.toLowerCase().trim();

      return this.expenses.filter(expense => {
        const matchesMonth =
          !this.selectedMonth ||
          expense.rent_month === this.selectedMonth;

        const matchesProperty =
          !this.selectedProperty ||
          String(expense.pms_property_id) === this.selectedProperty;

        const searchableText = [
          expense.ref_no,
          expense.payment_type,
          expense.paid_to,
          expense.rent_month,
          this.getPropertyName(expense),
          expense.user
            ? expense.user.first_name + " " + expense.user.last_name
            : ""
        ].join(" ").toLowerCase();

        const matchesSearch =
          !query || searchableText.includes(query);

        return matchesMonth && matchesProperty && matchesSearch;
      });
    },

    totalExpenses() {
      return this.filteredExpenses.reduce((total, expense) => {
        return total + Number(expense.amount_paid || 0);
      }, 0);
    },

    totalPages() {
      return Math.max(
        1,
        Math.ceil(this.filteredExpenses.length / this.perPage)
      );
    },

    paginatedExpenses() {
      const start = (this.currentPage - 1) * this.perPage;

      return this.filteredExpenses.slice(
        start,
        start + this.perPage
      );
    },

    paginationStart() {
      return this.filteredExpenses.length
        ? (this.currentPage - 1) * this.perPage + 1
        : 0;
    },

    paginationEnd() {
      return Math.min(
        this.currentPage * this.perPage,
        this.filteredExpenses.length
      );
    },

    filteredPropertiesForForm() {
      const query = this.searchQueryProperty.toLowerCase().trim();

      if (!query) {
        return this.properties;
      }

      return this.properties.filter(property => {
        return String(property.name || "")
          .toLowerCase()
          .includes(query);
      });
    },

    addPropertyUnits() {
      return this.units.filter(unit => {
        return String(unit.pms_property_id) ===
          String(this.data.pms_property_id);
      });
    }
  },

  watch: {
    selectedMonth() {
      this.currentPage = 1;
    },

    selectedProperty() {
      this.currentPage = 1;
    },

    searchQuery() {
      this.currentPage = 1;
    },

    filteredExpenses() {
      if (this.currentPage > this.totalPages) {
        this.currentPage = this.totalPages;
      }
    }
  },

  methods: {
    modalInstance(id) {
      const element = document.getElementById(id);

      if (!element) return null;

      return bootstrap.Modal.getOrCreateInstance(element);
    },

    viewExpense(expense) {
      this.selectedExpense = expense;
      this.modalInstance("viewExpenseModal")?.show();
    },

    addExpense() {
      this.resetAddForm();
      this.modalInstance("AddExpenseModal")?.show();
    },

    resetAddForm() {
      this.data = {
        pms_property_id: "",
        pms_unit_id: "",
        paid_to: "",
        amount_paid: "",
        payment_type: "",
        rentMonth: this.currentMonthLabel(),
        checked_by: this.current_user_id
      };

      this.searchQueryProperty = "";
      this.errors = {};
    },

    currentMonthLabel() {
      return moment().format("MMMM YYYY");
    },

    resetFilters() {
      this.selectedMonth = "";
      this.selectedProperty = "";
      this.searchQuery = "";
      this.currentPage = 1;
    },

    validateForm() {
      this.errors = {};

      if (!this.data.pms_property_id) {
        this.errors.pms_property_id = "Please select a property.";
      }

      if (!this.data.rentMonth) {
        this.errors.rentMonth = "Please select a rent month.";
      }

      if (
        !this.data.amount_paid ||
        Number(this.data.amount_paid) <= 0
      ) {
        this.errors.amount_paid = "Enter a valid amount.";
      }

      if (!String(this.data.paid_to || "").trim()) {
        this.errors.paid_to = "Enter the recipient's name.";
      }

      if (!String(this.data.payment_type || "").trim()) {
        this.errors.payment_type = "Please describe the expense.";
      }

      return Object.keys(this.errors).length === 0;
    },

    async submit() {
      if (this.saving || !this.validateForm()) return;

      this.saving = true;

      try {
        this.data.checked_by = this.current_user_id;

        const response = await axios.post(
          "/api/pmsexpenses",
          this.data
        );

        toast.fire(
          "Expense recorded",
          response.data.message || "Expense added successfully.",
          "success"
        );

        this.modalInstance("AddExpenseModal")?.hide();

        await this.loadLists();

      } catch (error) {
        console.error("Error recording expense:", error);

        if (error.response?.status === 422) {
          const validationErrors = error.response.data.errors || {};

          this.errors = {
            pms_property_id: validationErrors.pms_property_id?.[0] || "",
            rentMonth: validationErrors.rentMonth?.[0] || "",
            amount_paid: validationErrors.amount_paid?.[0] || "",
            paid_to: validationErrors.paid_to?.[0] || "",
            payment_type: validationErrors.payment_type?.[0] || ""
          };

          Swal.fire(
            "Check your entries",
            error.response.data.message || "Some fields need attention.",
            "warning"
          );
        } else {
          Swal.fire(
            "Unable to save",
            error.response?.data?.message || "An error occurred while saving the expense.",
            "error"
          );
        }

      } finally {
        this.saving = false;
      }
    },

    editExpense(expense) {
      this.selectedExpense = expense;
      this.ref_no = expense.ref_no;

      this.form = {
        pms_property_id: expense.pms_property_id || "",
        pms_unit_id: expense.pms_unit_id || "",
        paid_to: expense.paid_to || "",
        amount_paid: expense.amount_paid || "",
        payment_type: expense.payment_type || "",
        rent_month: expense.rent_month || ""
      };

      this.getUnits();

      this.modalInstance("EditExpenseModal")?.show();
    },

    async confirmEditExpense() {
      if (!this.selectedExpense?.id || this.loading) return;

      if (
        !this.form.pms_property_id ||
        !this.form.rent_month ||
        !this.form.paid_to.trim() ||
        !this.form.payment_type.trim() ||
        Number(this.form.amount_paid) <= 0
      ) {
        Swal.fire(
          "Incomplete information",
          "Please complete all required expense fields.",
          "warning"
        );
        return;
      }

      this.loading = true;

      try {
        const payload = {
          pms_property_id: this.form.pms_property_id,
          pms_unit_id: this.form.pms_unit_id || null,
          paid_to: this.form.paid_to,
          amount_paid: this.form.amount_paid,
          payment_type: this.form.payment_type,
          rent_month: this.form.rent_month
        };

        const response = await axios.put(
          "/api/pmsexpense/" + this.selectedExpense.id,
          payload
        );

        toast.fire(
          "Updated",
          response.data.message || "Expense updated successfully.",
          "success"
        );

        await axios.post("/api/activity", {
          description: `${this.current_user} updated expense ID ${this.selectedExpense.id}`,
          user_id: this.current_user_id
        });

        this.modalInstance("EditExpenseModal")?.hide();

        await this.loadLists();

      } catch (error) {
        console.error("Error updating expense:", error);

        Swal.fire(
          "Update failed",
          error.response?.data?.message || "Unable to update this expense.",
          "error"
        );

      } finally {
        this.loading = false;
      }
    },

    getUnits() {
      this.propunits = this.units.filter(unit => {
        return String(unit.pms_property_id) ===
          String(this.form.pms_property_id);
      });

      const unitExists = this.propunits.some(unit => {
        return String(unit.id) === String(this.form.pms_unit_id);
      });

      if (!unitExists) {
        this.form.pms_unit_id = "";
      }
    },

    onAddPropertyChange() {
      this.data.pms_unit_id = "";
    },

    getPropertyName(expense) {
      if (expense.property?.name) {
        return expense.property.name;
      }

      const property = this.properties.find(item => {
        return String(item.id) === String(expense.pms_property_id);
      });

      return property?.name || "Property";
    },

    format_date(value) {
      if (!value) return "N/A";

      return moment(value).format("DD MMM YYYY");
    },

    formatNumber(value) {
      return Number(value || 0).toLocaleString("en-KE", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    },

    navigateTo(location) {
      this.$router.push(location);
    },

    async generateInvoice(id) {
      try {
        const response = await axios.get("/api/pmsexpense/" + id);

        this.pmsexpense = response.data.pmsexpense;

        const expense = this.pmsexpense;
        const pdf = new jsPDF();

        const pageWidth = pdf.internal.pageSize.getWidth();

        pdf.setFont("helvetica", "bold");
        pdf.setFontSize(19);
        pdf.text("APRIL PROPERTIES", 15, 20);

        pdf.setFont("helvetica", "normal");
        pdf.setFontSize(9);
        pdf.text("EXPENSE MANAGEMENT", 15, 27);

        pdf.setDrawColor(30, 90, 60);
        pdf.setLineWidth(0.7);
        pdf.line(15, 33, pageWidth - 15, 33);

        pdf.setFont("helvetica", "bold");
        pdf.setFontSize(18);
        pdf.text("EXPENSE RECORD", 15, 48);

        pdf.setFont("helvetica", "normal");
        pdf.setFontSize(10);

        pdf.text("Reference Number:", 15, 63);
        pdf.text(String(expense.ref_no || "N/A"), 65, 63);

        pdf.text("Date Recorded:", 15, 72);
        pdf.text(
          expense.created_at
            ? moment(expense.created_at).format("DD MMM YYYY")
            : "N/A",
          65,
          72
        );

        pdf.text("Rent Month:", 15, 81);
        pdf.text(String(expense.rent_month || "N/A"), 65, 81);

        pdf.text("Property:", 15, 90);
        pdf.text(
          String(expense.property?.name || this.getPropertyName(expense)),
          65,
          90
        );

        pdf.text("Unit:", 15, 99);
        pdf.text(
          String(expense.unit?.unit_number || "Property level"),
          65,
          99
        );

        pdf.text("Paid To:", 15, 108);
        pdf.text(String(expense.paid_to || "N/A"), 65, 108);

        pdf.text("Checked By:", 15, 117);
        pdf.text(
          String(
            expense.user
              ? expense.user.first_name + " " + expense.user.last_name
              : "N/A"
          ),
          65,
          117
        );

        pdf.setDrawColor(210, 210, 210);
        pdf.line(15, 128, pageWidth - 15, 128);

        pdf.setFont("helvetica", "bold");
        pdf.text("EXPENSE DESCRIPTION", 15, 140);
        pdf.text("AMOUNT (KES)", pageWidth - 15, 140, {
          align: "right"
        });

        pdf.setFont("helvetica", "normal");

        const descriptionLines = pdf.splitTextToSize(
          String(expense.payment_type || "N/A"),
          105
        );

        pdf.text(descriptionLines, 15, 151);

        pdf.text(
          this.formatNumber(expense.amount_paid),
          pageWidth - 15,
          151,
          { align: "right" }
        );

        const totalY = Math.max(
          170,
          151 + descriptionLines.length * 6 + 10
        );

        pdf.setDrawColor(30, 90, 60);
        pdf.line(15, totalY, pageWidth - 15, totalY);

        pdf.setFont("helvetica", "bold");
        pdf.setFontSize(12);

        pdf.text(
          "TOTAL EXPENDITURE",
          15,
          totalY + 12
        );

        pdf.text(
          "KES " + this.formatNumber(expense.amount_paid),
          pageWidth - 15,
          totalY + 12,
          { align: "right" }
        );

        pdf.setFont("helvetica", "normal");
        pdf.setFontSize(9);

        pdf.text(
          "Generated by April Properties Management System",
          pageWidth / 2,
          280,
          { align: "center" }
        );

        pdf.save(
          "Expense-" + (expense.ref_no || expense.id) + ".pdf"
        );

      } catch (error) {
        console.error("PDF generation failed:", error);

        Swal.fire(
          "PDF unavailable",
          "Unable to retrieve the expense record.",
          "error"
        );
      }
    },

    deleteExpense(id) {
      Swal.fire({
        title: "Delete expense?",
        text: "This expense record will be permanently deleted.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#b42318",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Yes, delete expense",
        cancelButtonText: "Cancel"
      }).then(async result => {
        if (!result.isConfirmed) return;

        try {
          await axios.delete("/api/pmsexpense/" + id);

          await axios.post("/api/activity", {
            description: `${this.current_user} deleted expense ID ${id}`,
            user_id: this.current_user_id
          });

          toast.fire(
            "Deleted",
            "Expense has been deleted.",
            "success"
          );

          await this.loadLists();

        } catch (error) {
          console.error("Expense deletion failed:", error);

          Swal.fire(
            "Deletion failed",
            error.response?.data?.message || "Unable to delete expense.",
            "error"
          );
        }
      });
    },

    getUserPermissions(id) {
      axios.get("api/userpermissions/" + id)
        .then(response => {
          this.permissions = response.data.permissions || [];

          const hasPermission = permissionId => {
            return this.permissions.some(permission => {
              return Number(permission.permission_id) === permissionId &&
                Number(permission.status) === 1;
            });
          };

          this.addExpensePermission = hasPermission(13);
          this.editExpensePermission = hasPermission(14);
          this.deleteExpensePermission = hasPermission(15);
        })
        .catch(error => {
          console.error("Error fetching permissions:", error);
        });
    },

    generateMonthsArray() {
      const months = [];

      const start = moment().subtract(24, "months").startOf("month");

      for (let i = 0; i <= 36; i++) {
        months.push(start.clone().add(i, "months").format("MMMM YYYY"));
      }

      return months;
    },

    async loadLists() {
      this.initializing = true;
      this.loadError = "";

      try {
        const response = await axios.get("/api/lists/expenses");

        this.expenses = response.data.pmsexpenses || [];
        this.units = response.data.units || [];
        this.properties = response.data.pmsproperties || [];

        this.currentPage = 1;

      } catch (error) {
        console.error("Error fetching expenses:", error);

        this.loadError =
          error.response?.data?.message ||
          "There was a problem retrieving expense records.";

      } finally {
        this.initializing = false;
      }
    }
  },

  mounted() {
    this.months = this.generateMonthsArray();

    this.currentUser = JSON.parse(
      localStorage.getItem("user") || "{}"
    );

    this.user = this.currentUser;

    this.userId = this.currentUser.id;
    this.current_user_id = this.currentUser.id;
    this.current_user =
      `${this.currentUser.first_name || ""} ${this.currentUser.last_name || ""}`.trim();

    this.data.checked_by = this.current_user_id;
    this.data.rentMonth = this.currentMonthLabel();

    if (this.userId) {
      this.getUserPermissions(this.userId);
    }

    this.loadLists();
  }
};
</script>

<style scoped>
.expense-page {
  padding-bottom: 30px;
  color: #24352d;
}

.expense-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  margin-bottom: 25px;
}

.page-eyebrow,
.modal-eyebrow {
  color: #268153;
  font-size: 10px;
  font-weight: 800;
  letter-spacing: 1.5px;
  margin-bottom: 7px;
}

.expense-heading h2 {
  font-size: 25px;
  font-weight: 750;
  color: #183b2b;
  margin-bottom: 5px;
}

.expense-heading p {
  color: #819087;
  font-size: 13px;
  margin: 0;
}

.btn-add-expense {
  background: #176b45;
  color: #fff;
  border: 1px solid #176b45;
  border-radius: 8px;
  padding: 10px 17px;
  font-size: 13px;
  font-weight: 650;
  transition: 0.2s;
}

.btn-add-expense:hover {
  background: #105437;
  color: #fff;
  border-color: #105437;
}

.expense-filter-panel,
.expense-table-card {
  background: #fff;
  border: 1px solid #e9efeb;
  border-radius: 12px;
  box-shadow: 0 3px 14px rgba(26, 65, 44, 0.035);
}

.expense-filter-panel {
  padding: 20px;
  margin-bottom: 18px;
}

.filter-heading,
.table-card-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 15px;
}

.filter-heading h6,
.table-card-heading h5 {
  color: #203d2e;
  font-weight: 750;
  margin: 0 0 5px;
}

.filter-heading small,
.table-card-heading p {
  color: #87948c;
  font-size: 12px;
  margin: 0;
}

.form-label {
  color: #53645a;
  font-size: 12px;
  font-weight: 650;
  margin-bottom: 7px;
}

.form-label span {
  color: #c43c3c;
}

.form-control,
.form-select {
  border: 1px solid #dfe7e2;
  border-radius: 7px;
  font-size: 13px;
  min-height: 41px;
  color: #34473c;
  box-shadow: none !important;
}

.form-control:focus,
.form-select:focus {
  border-color: #41976b;
}

.search-field {
  position: relative;
}

.search-field i {
  position: absolute;
  left: 13px;
  top: 12px;
  color: #8c9b92;
  z-index: 1;
}

.search-field input {
  padding-left: 37px;
}

.expense-summary {
  margin-bottom: 20px;
}

.summary-card {
  background: #fff;
  border: 1px solid #e9efeb;
  border-radius: 11px;
  padding: 19px;
  min-height: 112px;
  display: flex;
  align-items: center;
  gap: 15px;
  box-shadow: 0 3px 14px rgba(26, 65, 44, 0.035);
}

.summary-icon {
  width: 44px;
  height: 44px;
  min-width: 44px;
  border-radius: 10px;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 19px;
}

.summary-icon.green {
  background: #e7f4ec;
  color: #26784e;
}

.summary-icon.blue {
  background: #eaf1fb;
  color: #4776b8;
}

.summary-icon.orange {
  background: #fff2e5;
  color: #c17b34;
}

.summary-card span {
  color: #829087;
  font-size: 12px;
  display: block;
  margin-bottom: 5px;
}

.summary-card h3 {
  font-size: 21px;
  color: #203c2e;
  font-weight: 750;
  margin: 0 0 3px;
}

.summary-card small {
  color: #9aa69f;
  font-size: 10px;
}

.summary-card .period-value {
  font-size: 17px;
}

.expense-table-card {
  overflow: hidden;
}

.table-card-heading {
  padding: 20px;
  border-bottom: 1px solid #edf1ee;
}

.table-card-heading h5 {
  font-size: 15px;
}

.record-count {
  color: #347c54;
  background: #edf6f0;
  border-radius: 20px;
  font-size: 11px;
  padding: 6px 11px;
  font-weight: 700;
}

.expense-table {
  margin: 0;
  min-width: 1100px;
}

.expense-table thead th {
  background: #f8faf8;
  color: #7c8c81;
  font-size: 10px;
  font-weight: 750;
  letter-spacing: 0.5px;
  padding: 15px 13px;
  border-bottom: 1px solid #e9efeb;
  white-space: nowrap;
}

.expense-table tbody td {
  color: #526158;
  font-size: 12px;
  padding: 15px 13px;
  border-bottom: 1px solid #f0f3f1;
  white-space: nowrap;
}

.expense-table tbody tr:hover {
  background: #fbfdfb;
}

.reference-number {
  color: #27734b;
  font-size: 11px;
  font-weight: 700;
}

.property-name {
  color: #344c3d;
  font-weight: 650;
}

.month-label {
  display: inline-block;
  padding: 5px 9px;
  border-radius: 5px;
  background: #f0f5f1;
  color: #35724d;
  font-size: 11px;
  font-weight: 650;
}

.amount-cell {
  color: #244b34 !important;
  font-weight: 750;
}

.btn-action {
  color: #3d634c;
  background: #f1f6f2;
  border: 1px solid #e4ece6;
  font-size: 11px;
  border-radius: 6px;
  padding: 6px 10px;
}

.dropdown-menu {
  border: 1px solid #e9efeb;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
  border-radius: 8px;
  padding: 6px;
}

.dropdown-item {
  font-size: 12px;
  padding: 9px 11px;
  border-radius: 5px;
}

.dropdown-item:hover {
  background: #f0f6f1;
}

.table-pagination {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 20px;
  border-top: 1px solid #edf1ee;
  color: #87948c;
  font-size: 11px;
}

.pagination-controls {
  display: flex;
  align-items: center;
  gap: 12px;
}

.pagination-controls span {
  color: #52675a;
  font-weight: 650;
}

.table-total {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  background: #f7faf8;
  border-top: 1px solid #e9efeb;
  padding: 17px 20px;
  color: #53665a;
  font-size: 12px;
}

.table-total strong {
  color: #176b45;
  font-size: 16px;
}

.loading-state,
.empty-state {
  text-align: center;
  padding: 45px 20px;
  color: #87948c;
}

.loading-state p {
  margin-top: 12px;
  font-size: 12px;
}

.empty-state i {
  font-size: 30px;
  color: #9aafa1;
}

.empty-state h6 {
  margin-top: 12px;
  color: #405548;
  font-weight: 700;
}

.empty-state p {
  font-size: 12px;
}

.modern-modal {
  border: none;
  border-radius: 12px;
  overflow: hidden;
}

.modern-modal .modal-header {
  padding: 21px 24px;
  border-bottom: 1px solid #edf1ee;
}

.modern-modal .modal-title {
  color: #203e2e;
  font-weight: 750;
  font-size: 18px;
}

.modal-description {
  font-size: 12px;
  color: #87948c;
  margin: 5px 0 0;
}

.modern-modal .modal-body {
  padding: 24px;
}

.modern-modal .modal-footer {
  padding: 15px 24px;
  border-top: 1px solid #edf1ee;
}

.form-section-title {
  color: #31744d;
  font-size: 12px;
  font-weight: 750;
  padding-bottom: 11px;
  margin-bottom: 15px;
  border-bottom: 1px solid #edf1ee;
}

.form-hint {
  display: block;
  color: #89968e;
  font-size: 10px;
  margin-top: 6px;
}

.expense-note {
  padding: 12px;
  background: #f0f7f2;
  color: #4d765d;
  border-radius: 7px;
  font-size: 11px;
}

.expense-detail-reference {
  font-size: 12px;
  color: #31744d;
  font-weight: 750;
}

.detail-amount {
  color: #1b5938;
  font-size: 27px;
  font-weight: 800;
  margin: 10px 0 22px;
}

.detail-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px 15px;
}

.detail-item span {
  display: block;
  color: #87948c;
  font-size: 10px;
  margin-bottom: 5px;
}

.detail-item strong {
  display: block;
  color: #344b3b;
  font-size: 12px;
  font-weight: 650;
}

@media (max-width: 767px) {
  .expense-heading {
    align-items: flex-start;
    flex-direction: column;
  }

  .expense-heading h2 {
    font-size: 21px;
  }

  .btn-add-expense {
    width: 100%;
  }

  .filter-heading,
  .table-card-heading {
    align-items: flex-start;
  }

  .summary-card {
    min-height: 95px;
  }

  .detail-grid {
    grid-template-columns: 1fr;
  }

  .table-pagination,
  .table-total {
    align-items: flex-start;
    flex-direction: column;
  }
}
</style>
