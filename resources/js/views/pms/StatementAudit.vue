
<template>
  <TheMaster>
    <div class="container-fluid">

      <!-- Page heading -->
      <div class="row mb-3">
        <div class="col-md-8">
          <h4 class="mb-1">Statement Audit History</h4>
          <p class="text-muted mb-0">
            Review the recorded history and changes made to this statement.
          </p>
        </div>

        <div class="col-md-4 text-md-end">
          <button
            class="btn btn-outline-secondary rounded-pill"
            @click="$router.back()"
          >
            <i class="ri-arrow-left-line me-1"></i>
            Back
          </button>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="card">
        <div class="card-body text-center py-5">
          <div class="spinner-border text-success"></div>
          <p class="text-muted mt-2 mb-0">
            Loading statement audit history...
          </p>
        </div>
      </div>

      <!-- Error -->
      <div v-else-if="error" class="alert alert-danger">
        <i class="ri-error-warning-line me-2"></i>
        {{ error }}

        <div class="mt-3">
          <button
            class="btn btn-sm btn-outline-danger"
            @click="loadAudit(1)"
          >
            Retry
          </button>
        </div>
      </div>

      <template v-else-if="statement">

        <!-- Statement summary -->
        <div class="card mb-4">

          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Statement Information</h5>

            <span
              v-if="statement.is_void"
              class="badge bg-danger"
            >
              VOIDED
            </span>

            <span
              v-else-if="Number(statement.status) === 1"
              class="badge bg-success"
            >
              SETTLED
            </span>

            <span
              v-else-if="Number(statement.status) === 0"
              class="badge bg-warning text-dark"
            >
              NOT SETTLED
            </span>

            <span v-else class="badge bg-info text-dark">
              VACANT
            </span>
          </div>

          <div class="card-body">

            <div class="row g-3">

              <div class="col-md-3">
                <small class="text-muted d-block">
                  Statement Reference
                </small>
                <strong>
                  {{ statement.ref_no || statement.id }}
                </strong>
              </div>

              <div class="col-md-3">
                <small class="text-muted d-block">
                  Statement ID
                </small>
                <strong>#{{ statement.id }}</strong>
              </div>

              <div class="col-md-3">
                <small class="text-muted d-block">
                  Tenant
                </small>
                <strong>{{ tenantName }}</strong>
              </div>

              <div class="col-md-3">
                <small class="text-muted d-block">
                  Property
                </small>
                <strong>{{ propertyName }}</strong>
              </div>

              <div class="col-md-3">
                <small class="text-muted d-block">
                  Total
                </small>
                <strong>{{ money(statement.total) }}</strong>
              </div>

              <div class="col-md-3">
                <small class="text-muted d-block">
                  Paid
                </small>
                <strong>{{ money(statement.paid) }}</strong>
              </div>

              <div class="col-md-3">
                <small class="text-muted d-block">
                  Balance
                </small>
                <strong>{{ money(statement.balance) }}</strong>
              </div>

              <div class="col-md-3">
                <small class="text-muted d-block">
                  Created
                </small>
                <strong>{{ formatDate(statement.created_at) }}</strong>
              </div>

            </div>

            <!-- Void information -->
            <div
              v-if="statement.is_void"
              class="alert alert-danger mt-4 mb-0"
            >
              <strong>
                <i class="ri-forbid-2-line me-1"></i>
                This statement has been voided.
              </strong>

              <div class="mt-2">
                {{ statement.void_reason || 'No void reason recorded.' }}
              </div>

              <small class="d-block mt-2">
                Voided on: {{ formatDate(statement.voided_at) }}
              </small>

              <small class="d-block">
                Voided by: {{ statement.voided_by || 'N/A' }}
              </small>
            </div>

          </div>
        </div>

        <!-- Audit history -->
        <div class="card">

          <div class="card-header d-flex justify-content-between align-items-center">

            <div>
              <h5 class="mb-0">Audit Timeline</h5>
              <small class="text-muted">
                {{ pagination.total }} recorded event(s)
              </small>
            </div>

            <button
              class="btn btn-sm btn-outline-success rounded-pill"
              @click="loadAudit(currentPage)"
              :disabled="loading"
            >
              <i class="ri-refresh-line me-1"></i>
              Refresh
            </button>

          </div>

          <div class="card-body">

            <!-- Empty state -->
            <div
              v-if="audits.length === 0"
              class="text-center py-5"
            >
              <i class="ri-history-line display-4 text-muted"></i>

              <h6 class="mt-3">
                No audit records found
              </h6>

              <p class="text-muted mb-0">
                No audit events have been recorded for this statement yet.
              </p>
            </div>

            <!-- Audit table -->
            <div v-else class="table-responsive">

              <table class="table table-hover align-middle">

                <thead class="table-light">
                  <tr>
                    <th>Date & Time</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Description</th>
                    <th class="text-end">Details</th>
                  </tr>
                </thead>

                <tbody>

                  <template
                    v-for="audit in audits"
                    :key="audit.id"
                  >

                    <tr>

                      <td style="min-width: 160px;">
                        <strong>
                          {{ formatDate(audit.created_at) }}
                        </strong>
                      </td>

                      <td>
                        <strong>
                        {{
                            audit.user
                            ? [audit.user.first_name, audit.user.last_name]
                                .filter(Boolean)
                                .join(' ') || 'Unknown user'
                            : 'Unknown user'
                        }}
                        </strong>

                        <small class="d-block text-muted">
                          {{ audit.user?.email || 'User ID: ' + (audit.user_id || 'N/A') }}
                        </small>
                      </td>

                      <td>
                        <span
                          class="badge"
                          :class="actionClass(audit.action)"
                        >
                          {{ audit.action }}
                        </span>
                      </td>

                      <td style="min-width: 220px;">
                        {{ audit.description || 'No description provided.' }}
                      </td>

                      <td class="text-end">
                        <button
                          class="btn btn-sm btn-outline-primary rounded-pill"
                          @click="toggleDetails(audit.id)"
                        >
                          <i class="ri-eye-line me-1"></i>

                          {{
                            expandedAudit === audit.id
                              ? 'Hide'
                              : 'View'
                          }}
                        </button>
                      </td>

                    </tr>

                    <!-- Expanded audit details -->
                    <tr v-if="expandedAudit === audit.id">

                      <td colspan="5" class="bg-light">

                        <div class="row g-3 p-2">

                          <div class="col-md-6">

                            <h6 class="text-muted">
                              Previous Values
                            </h6>

                            <pre class="audit-json">{{ prettyJson(audit.old_values) }}</pre>

                          </div>

                          <div class="col-md-6">

                            <h6 class="text-muted">
                              New Values
                            </h6>

                            <pre class="audit-json">{{ prettyJson(audit.new_values) }}</pre>

                          </div>

                        </div>

                      </td>

                    </tr>

                  </template>

                </tbody>

              </table>

            </div>

            <!-- Pagination -->
            <div
              v-if="pagination.last_page > 1"
              class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2"
            >

              <small class="text-muted">
                Showing {{ pagination.from }} to {{ pagination.to }}
                of {{ pagination.total }} records
              </small>

              <div class="btn-group">

                <button
                  class="btn btn-sm btn-outline-secondary"
                  :disabled="currentPage <= 1"
                  @click="loadAudit(currentPage - 1)"
                >
                  Previous
                </button>

                <button
                  class="btn btn-sm btn-outline-secondary"
                  disabled
                >
                  {{ currentPage }} / {{ pagination.last_page }}
                </button>

                <button
                  class="btn btn-sm btn-outline-secondary"
                  :disabled="currentPage >= pagination.last_page"
                  @click="loadAudit(currentPage + 1)"
                >
                  Next
                </button>

              </div>

            </div>

          </div>
        </div>

      </template>

    </div>
  </TheMaster>
</template>

<script>
  import TheMaster from "@/components/dashboard/TheMaster.vue";

export default {

  name: 'StatementAudit',

  components: {
    TheMaster,
  },

  data() {
    return {

      loading: false,
      error: null,

      statement: null,
      audits: [],

      currentPage: 1,

      expandedAudit: null,

      pagination: {
        current_page: 1,
        last_page: 1,
        from: 0,
        to: 0,
        total: 0,
      },

    };
  },

  computed: {

    statementId() {
      return this.$route.params.id;
    },

    tenantName() {

      const tenant = this.statement?.tenant;

      if (!tenant) return 'N/A';

      return [
        tenant.first_name,
        tenant.middle_name,
        tenant.last_name,
      ].filter(Boolean).join(' ') ||
        tenant.name ||
        `Tenant #${tenant.id}`;

    },

    propertyName() {

      const property = this.statement?.property;

      return property?.property_name ||
        property?.name ||
        (property ? `Property #${property.id}` : 'N/A');

    },

  },

  mounted() {
    this.loadAudit(1);
  },

  watch: {

    statementId() {
      this.loadAudit(1);
    },

  },

  methods: {

    async loadAudit(page = 1) {

      this.loading = true;
      this.error = null;

      try {

        const response = await axios.get(
          `/api/pmsstatement/${this.statementId}/audit`,
          {
            params: {
              page: page,
            },
          }
        );

        this.statement = response.data.statement;

        const result = response.data.audits;

        this.audits = result.data || [];

        this.pagination = {
          current_page: result.current_page || 1,
          last_page: result.last_page || 1,
          from: result.from || 0,
          to: result.to || 0,
          total: result.total || 0,
        };

        this.currentPage = result.current_page || 1;
        this.expandedAudit = null;

      } catch (error) {

        console.error('Statement audit error:', error);

        this.error =
          error.response?.data?.message ||
          'Unable to retrieve statement audit history.';

      } finally {

        this.loading = false;

      }

    },

    toggleDetails(id) {

      this.expandedAudit =
        this.expandedAudit === id ? null : id;

    },

    prettyJson(value) {

      if (!value) {
        return 'No values recorded.';
      }

      try {

        return JSON.stringify(value, null, 2);

      } catch (error) {

        return String(value);

      }

    },

    formatDate(value) {

      if (!value) return 'N/A';

      const date = new Date(value);

      if (isNaN(date.getTime())) return value;

      return date.toLocaleString('en-KE', {
        year: 'numeric',
        month: 'short',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
      });

    },

    money(value) {

      return new Intl.NumberFormat('en-KE', {
        style: 'currency',
        currency: 'KES',
        minimumFractionDigits: 2,
      }).format(Number(value || 0));

    },

    actionClass(action) {

      const value = String(action || '').toLowerCase();

      if (value === 'voided') {
        return 'bg-danger';
      }

      if (value === 'issued') {
        return 'bg-primary';
      }

      if (value === 'edited' || value === 'updated') {
        return 'bg-warning text-dark';
      }

      if (value === 'settled' || value === 'payment') {
        return 'bg-success';
      }

      return 'bg-secondary';

    },

  },

};
</script>

<style scoped>

.audit-json {
  background: #f8f9fa;
  border: 1px solid #dee2e6;
  border-radius: 6px;
  padding: 14px;
  white-space: pre-wrap;
  overflow-wrap: anywhere;
  font-size: 12px;
  max-height: 350px;
  overflow-y: auto;
  color: #333;
}

.table td {
  vertical-align: middle;
}

</style>
