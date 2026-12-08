<template>
  <TheMaster>
    <section class="section dashboard">
      <div class="row">
        <div class="col-12">
          <div class="card top-selling overflow-auto">
            <div class="card-body pb-0">

              <!-- HEADER -->
              <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                  <h5 class="card-title">
                    Tenant Tenancy History
                    <span>| Rental records</span>
                  </h5>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                  <button
                    type="button"
                    class="btn btn-sm btn-success rounded-pill"
                    @click="downloadTenancyPdf()"
                  >
                    <i class="ri-file-pdf-line"></i>
                    Download Full History
                  </button>

                  <router-link
                    to="/pmstenants"
                    class="btn btn-sm btn-outline-secondary rounded-pill"
                  >
                    <i class="ri-arrow-left-line"></i>
                    Back to Tenants
                  </router-link>
                </div>
              </div>

              <!-- LOADING -->
              <div v-if="loading" class="text-center my-5">
                <div class="spinner-border text-success"></div>
                <p class="text-muted mt-2">Loading tenancy records...</p>
              </div>

              <div v-else>

                <!-- TENANT PROFILE -->
                <div v-if="tenant" class="card border mb-4">
                  <div class="card-body">
                    <div class="d-flex justify-content-between flex-wrap align-items-start">
                      <div>
                        <h4 class="mb-1">{{ fullName }}</h4>

                        <p class="text-muted mb-1">
                          <i class="ri-id-card-line"></i>
                          ID Number: {{ tenant.id_number || 'Not provided' }}
                        </p>

                        <p class="text-muted mb-1">
                          <i class="ri-phone-line"></i>
                          {{ tenant.phone_number || 'Not provided' }}
                        </p>

                        <p class="text-muted mb-0">
                          <i class="ri-mail-line"></i>
                          {{ tenant.email_address || 'Not provided' }}
                        </p>
                      </div>

                      <div class="mt-2">
                        <span class="badge bg-success">
                          Tenant ID: {{ tenant.id }}
                        </span>
                      </div>
                    </div>

                    <hr />

                    <!-- SUMMARY -->
                    <div class="row text-center">
                      <div class="col-4">
                        <h3 class="mb-0">{{ tenancies.length }}</h3>
                        <small class="text-muted">Total Tenancies</small>
                      </div>

                      <div class="col-4">
                        <h3 class="text-success mb-0">{{ activeTenancies }}</h3>
                        <small class="text-muted">Active</small>
                      </div>

                      <div class="col-4">
                        <h3 class="text-warning mb-0">{{ previousTenancies }}</h3>
                        <small class="text-muted">Previous</small>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- TENANCY HISTORY -->
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                  <h5 class="mb-2">
                    <i class="ri-history-line"></i>
                    Tenancy Records
                  </h5>

                  <input
                    v-model="searchQuery"
                    type="text"
                    class="form-control form-control-sm"
                    placeholder="Search property, unit or status..."
                    style="max-width: 260px;"
                  />
                </div>

                <!-- EMPTY STATE -->
                <div
                  v-if="filteredTenancies.length === 0"
                  class="text-center py-5"
                >
                  <i class="ri-home-4-line text-muted" style="font-size: 45px;"></i>
                  <h6 class="mt-3">No tenancy records found</h6>
                  <p class="text-muted">
                    This tenant does not have any matching tenancy records.
                  </p>
                </div>

                <!-- TENANCY TABLE -->
                <div v-else class="table-responsive">
                  <table class="table table-borderless align-middle">
                    <thead>
                      <tr>
                        <th>Tenancy</th>
                        <th>Property</th>
                        <th>Unit</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Monthly Rent</th>
                        <th>Deposit</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>

                    <tbody>
                      <tr
                        v-for="tenancy in filteredTenancies"
                        :key="tenancy.id"
                      >
                        <td>
                          <strong>#{{ tenancy.id }}</strong>
                        </td>

                        <td>
                          {{ tenancy.property?.name || 'N/A' }}
                        </td>

                        <td>
                          {{ tenancy.unit?.unit_number || 'N/A' }}
                        </td>

                        <td>{{ formatDate(tenancy.start_date) }}</td>

                        <td>
                          {{ tenancy.end_date ? formatDate(tenancy.end_date) : 'Present' }}
                        </td>

                        <td>
                          KSh {{ formatMoney(tenancy.monthly_rent) }}
                        </td>

                        <td>
                          KSh {{ formatMoney(tenancy.deposit) }}
                        </td>

                        <td>
                          <span
                            v-if="Number(tenancy.status) === 1"
                            class="badge bg-success"
                          >
                            Active
                          </span>

                          <span
                            v-else-if="Number(tenancy.status) === 0"
                            class="badge bg-warning text-dark"
                          >
                            Vacated
                          </span>

                          <span v-else class="badge bg-secondary">
                            Closed
                          </span>
                        </td>

                        <td>
                          <div class="d-flex gap-1 flex-wrap">
                            <button
                              type="button"
                              class="btn btn-sm btn-outline-primary rounded-pill"
                              @click="viewTenancy(tenancy)"
                              title="View tenancy details"
                            >
                              <i class="ri-eye-line"></i>
                              View
                            </button>

                            <button
                              v-if="Number(tenancy.status) === 1"
                              type="button"
                              class="btn btn-sm btn-outline-danger rounded-pill"
                              @click="vacateTenancy(tenancy)"
                              title="Vacate this tenancy"
                            >
                              <i class="ri-logout-box-line"></i>
                              Vacate
                            </button>
                          <button
                            type="button"
                            class="btn btn-sm btn-outline-secondary rounded-pill"
                            @click="downloadTenancyPdf(tenancy)"
                            title="Download tenancy PDF"
                          >
                            <i class="ri-file-pdf-line"></i>
                          </button>

                            <button
                              type="button"
                              class="btn btn-sm btn-outline-success rounded-pill"
                              @click="viewInvoices(tenancy)"
                              title="View tenancy invoices"
                            >
                              <i class="ri-file-list-3-line"></i>
                              Invoices
                            </button>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- VIEW TENANCY MODAL -->
    <div
      class="modal fade"
      id="viewTenancyModal"
      tabindex="-1"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-lg">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title">Tenancy Details</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
            ></button>
          </div>

          <div class="modal-body" v-if="selectedTenancy">
            <div class="row g-3">

              <div class="col-md-6">
                <strong>Tenancy Reference:</strong>
                <p>#{{ selectedTenancy.id }}</p>
              </div>

              <div class="col-md-6">
                <strong>Tenant:</strong>
                <p>{{ fullName }}</p>
              </div>

              <div class="col-md-6">
                <strong>Property:</strong>
                <p>{{ selectedTenancy.property?.name || 'N/A' }}</p>
              </div>

              <div class="col-md-6">
                <strong>Unit:</strong>
                <p>{{ selectedTenancy.unit?.unit_number || 'N/A' }}</p>
              </div>

              <div class="col-md-6">
                <strong>Start Date:</strong>
                <p>{{ formatDate(selectedTenancy.start_date) }}</p>
              </div>

              <div class="col-md-6">
                <strong>End Date:</strong>
                <p>
                  {{
                    selectedTenancy.end_date
                      ? formatDate(selectedTenancy.end_date)
                      : 'Ongoing'
                  }}
                </p>
              </div>

              <div class="col-md-6">
                <strong>Monthly Rent:</strong>
                <p>KSh {{ formatMoney(selectedTenancy.monthly_rent) }}</p>
              </div>

              <div class="col-md-6">
                <strong>Deposit:</strong>
                <p>KSh {{ formatMoney(selectedTenancy.deposit) }}</p>
              </div>

              <div class="col-md-6">
                <strong>Status:</strong>
                <p>
                  <span
                    v-if="Number(selectedTenancy.status) === 1"
                    class="badge bg-success"
                  >
                    Active
                  </span>

                  <span
                    v-else-if="Number(selectedTenancy.status) === 0"
                    class="badge bg-warning text-dark"
                  >
                    Vacated
                  </span>

                  <span v-else class="badge bg-secondary">
                    Closed
                  </span>
                </p>
              </div>

              <div class="col-md-6">
                <strong>Created On:</strong>
                <p>{{ formatDate(selectedTenancy.created_at) }}</p>
              </div>

            </div>
          </div>

          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
            >
              Close
            </button>
          </div>

        </div>
      </div>
    </div>

    <!-- TENANCY INVOICES MODAL -->
    <div
      class="modal fade"
      id="tenancyInvoicesModal"
      tabindex="-1"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

          <div class="modal-header">
            <div>
              <h5 class="modal-title">Tenancy Invoices</h5>
              <small class="text-muted" v-if="invoiceTenancy">
                Tenancy #{{ invoiceTenancy.id }}
                |
                {{ invoiceTenancy.property?.name || 'N/A' }}
                |
                Unit {{ invoiceTenancy.unit?.unit_number || 'N/A' }}
              </small>
            </div>

            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
            ></button>
          </div>

          <div class="modal-body">

            <div v-if="invoicesLoading" class="text-center py-5">
              <div class="spinner-border text-success"></div>
              <p class="text-muted mt-2">Loading invoices...</p>
            </div>

            <div
              v-else-if="invoices.length === 0"
              class="text-center py-5"
            >
              <i class="ri-file-list-3-line text-muted" style="font-size: 45px;"></i>
              <h6 class="mt-3">No linked invoices found</h6>
              <p class="text-muted mb-0">
                No statements are currently linked to this tenancy.
              </p>
              <small class="text-muted">
                Some older statements may not yet have a tenancy reference.
              </small>
            </div>

            <div v-else class="table-responsive">
              <table class="table table-striped table-hover align-middle">
                <thead>
                  <tr>
                    <th>Reference</th>
                    <th>Date</th>
                    <th>Rent Month</th>
                    <th>Details</th>
                    <th>Total</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Status</th>
                  </tr>
                </thead>

                <tbody>
                  <tr
                    v-for="invoice in invoices"
                    :key="invoice.id"
                  >
                    <td>
                      <strong>
                        {{ invoice.ref_no || `#${invoice.id}` }}
                      </strong>
                    </td>

                    <td>{{ formatDate(invoice.created_at) }}</td>

                    <td>{{ invoice.rent_month || 'N/A' }}</td>

                    <td>{{ invoice.details || 'N/A' }}</td>

                    <td>KSh {{ formatMoney(invoice.total) }}</td>

                    <td class="text-success">
                      KSh {{ formatMoney(invoice.paid) }}
                    </td>

                    <td
                      :class="Number(invoice.balance || 0) > 0
                        ? 'text-danger'
                        : 'text-success'"
                    >
                      KSh {{ formatMoney(invoice.balance) }}
                    </td>

                    <td>
                      <span
                        v-if="Number(invoice.balance || 0) <= 0"
                        class="badge bg-success"
                      >
                        Paid
                      </span>

                      <span
                        v-else-if="Number(invoice.paid || 0) > 0"
                        class="badge bg-warning text-dark"
                      >
                        Partially Paid
                      </span>

                      <span v-else class="badge bg-danger">
                        Unpaid
                      </span>
                    </td>
                  </tr>
                </tbody>

                <tfoot>
                  <tr class="fw-bold">
                    <td colspan="4" class="text-end">Totals</td>
                    <td>KSh {{ formatMoney(invoiceTotals.total) }}</td>
                    <td class="text-success">
                      KSh {{ formatMoney(invoiceTotals.paid) }}
                    </td>
                    <td class="text-danger">
                      KSh {{ formatMoney(invoiceTotals.balance) }}
                    </td>
                    <td></td>
                  </tr>
                </tfoot>
              </table>
            </div>

          </div>

          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
            >
              Close
            </button>
          </div>

        </div>
      </div>
    </div>

  </TheMaster>
</template>

<script>
import TheMaster from "@/components/dashboard/TheMaster.vue";
import axios from "axios";
import moment from "moment";
import Swal from "sweetalert2";

export default {
  components: {
    TheMaster
  },

  data() {
    return {
      tenant: null,
      tenancies: [],
      selectedTenancy: null,
      invoiceTenancy: null,
      invoices: [],
      loading: true,
      invoicesLoading: false,
      searchQuery: ""
    };
  },

  computed: {
    fullName() {
      if (!this.tenant) return "";

      return [
        this.tenant.first_name,
        this.tenant.middle_name,
        this.tenant.last_name
      ].filter(Boolean).join(" ");
    },

    activeTenancies() {
      return this.tenancies.filter(
        tenancy => Number(tenancy.status) === 1
      ).length;
    },

    previousTenancies() {
      return this.tenancies.filter(
        tenancy => Number(tenancy.status) !== 1
      ).length;
    },

    filteredTenancies() {
      const query = this.searchQuery.toLowerCase().trim();

      if (!query) return this.tenancies;

      return this.tenancies.filter(tenancy => {
        const status = Number(tenancy.status) === 1
          ? "active"
          : Number(tenancy.status) === 0
            ? "vacated"
            : "closed";

        const fields = [
          tenancy.id,
          tenancy.property?.name,
          tenancy.unit?.unit_number,
          tenancy.start_date,
          tenancy.end_date,
          tenancy.monthly_rent,
          tenancy.deposit,
          status
        ];

        return fields.some(value =>
          String(value ?? "").toLowerCase().includes(query)
        );
      });
    },

    invoiceTotals() {
      return this.invoices.reduce((totals, invoice) => {
        totals.total += Number(invoice.total || 0);
        totals.paid += Number(invoice.paid || 0);
        totals.balance += Number(invoice.balance || 0);

        return totals;
      }, {
        total: 0,
        paid: 0,
        balance: 0
      });
    }
  },

  methods: {
async downloadTenancyPdf(tenancy = null) {
  try {
    Swal.fire({
      title: "Generating PDF...",
      text: "Please wait while the report is prepared.",
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading()
    });

    const tenantId = this.tenant.id;

    const response = await axios.get(
      `/api/tenants/${tenantId}/tenancy-history/pdf`,
      {
        params: tenancy
          ? { tenancy_id: tenancy.id }
          : {},

        responseType: "blob"
      }
    );

    const blob = new Blob(
      [response.data],
      { type: "application/pdf" }
    );

    const url = window.URL.createObjectURL(blob);

    const link = document.createElement("a");
    link.href = url;

    link.download = tenancy
      ? `Tenancy-${tenancy.id}-Tenant-${tenantId}.pdf`
      : `Tenant-History-${tenantId}.pdf`;

    document.body.appendChild(link);
    link.click();

    link.remove();
    window.URL.revokeObjectURL(url);

    Swal.close();

  } catch (error) {
    console.error("PDF generation failed:", error);

    Swal.close();

    Swal.fire(
      "PDF Generation Failed",
      "Unable to generate the tenancy report. Please try again.",
      "error"
    );
  }
},    
    async loadTenancies() {
      this.loading = true;

      try {
        const tenantId = this.$route.params.id;

        if (!tenantId || tenantId === "undefined") {
          throw new Error("A valid tenant ID was not supplied.");
        }

        const response = await axios.get(
          `/api/tenants/${tenantId}/tenancies`
        );

        this.tenant = response.data.tenant;
        this.tenancies = response.data.tenancies || [];

      } catch (error) {
        console.error("Error loading tenant tenancies:", error);

        Swal.fire(
          "Error",
          error.response?.data?.message ||
            error.message ||
            "Unable to load tenancy history.",
          "error"
        );

      } finally {
        this.loading = false;
      }
    },

    viewTenancy(tenancy) {
      this.selectedTenancy = { ...tenancy };

      const element = document.getElementById("viewTenancyModal");
      const modal = bootstrap.Modal.getOrCreateInstance(element);

      modal.show();
    },

    async vacateTenancy(tenancy) {
      const result = await Swal.fire({
        title: "Vacate this tenancy?",
        html: `
          <p>You are about to close tenancy <strong>#${tenancy.id}</strong>.</p>
          <p class="text-muted mb-0">
            Property: ${tenancy.property?.name || "N/A"}<br>
            Unit: ${tenancy.unit?.unit_number || "N/A"}
          </p>
          <p class="text-danger mt-3 mb-0">
            This will mark the tenancy as vacated and release the unit.
          </p>
        `,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, vacate tenancy",
        cancelButtonText: "Cancel",
        confirmButtonColor: "#dc3545"
      });

      if (!result.isConfirmed) return;

      try {
        Swal.fire({
          title: "Processing...",
          text: "Closing tenancy record.",
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => Swal.showLoading()
        });

        await axios.put(`/api/tenancies/${tenancy.id}/vacate`);

        await this.loadTenancies();

        Swal.fire(
          "Vacated",
          "The tenancy has been closed and the unit released.",
          "success"
        );

      } catch (error) {
        console.error("Error vacating tenancy:", error);

        Swal.fire(
          "Unable to vacate",
          error.response?.data?.message ||
            "An error occurred while closing this tenancy.",
          "error"
        );
      }
    },

    async viewInvoices(tenancy) {
      this.invoiceTenancy = tenancy;
      this.invoices = [];
      this.invoicesLoading = true;

      const element = document.getElementById("tenancyInvoicesModal");
      const modal = bootstrap.Modal.getOrCreateInstance(element);

      modal.show();

      try {
        const response = await axios.get(
          `/api/tenancies/${tenancy.id}/statements`
        );

        this.invoices = response.data.statements || [];

      } catch (error) {
        console.error("Error loading tenancy invoices:", error);

        Swal.fire(
          "Error",
          error.response?.data?.message ||
            "Unable to load invoices for this tenancy.",
          "error"
        );

      } finally {
        this.invoicesLoading = false;
      }
    },

    formatDate(date) {
      if (!date) return "N/A";

      return moment(date).format("DD MMM YYYY");
    },

    formatMoney(amount) {
      return Number(amount || 0).toLocaleString("en-KE", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    }
  },

  mounted() {
    this.loadTenancies();
  },

  watch: {
    "$route.params.id"(newId) {
      if (newId) {
        this.loadTenancies();
      }
    }
  }
};
</script>