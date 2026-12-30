
<template>
  <TheMaster>
    <section class="section dashboard">

      <!-- PAGE HEADER -->
      <div class="pagetitle d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
          <h1>User Activity</h1>
          <p class="text-muted mb-0">
            Review account activity and system actions.
          </p>
        </div>

        <button
          class="btn btn-outline-success"
          @click="loadLists(currentPage)"
          :disabled="initializing"
        >
          <i class="bi bi-arrow-clockwise me-1"></i>
          Refresh
        </button>
      </div>

      <!-- SUMMARY CARDS -->
      <div class="row g-3 mb-4">

        <div class="col-md-6">
          <div class="card border-0 shadow-sm activity-summary">
            <div class="card-body d-flex align-items-center">
              <div class="summary-icon bg-success-subtle text-success">
                <i class="bi bi-activity"></i>
              </div>

              <div class="ms-3">
                <h4 class="mb-0">{{ totalActivities }}</h4>
                <small class="text-muted">Total Activities</small>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card border-0 shadow-sm activity-summary">
            <div class="card-body d-flex align-items-center">
              <div class="summary-icon bg-primary-subtle text-primary">
                <i class="bi bi-calendar-check"></i>
              </div>

              <div class="ms-3">
                <h4 class="mb-0">{{ todayActivities }}</h4>
                <small class="text-muted">Today's Activities</small>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- ACTIVITY HISTORY -->
      <div class="card border-0 shadow-sm">
        <div class="card-body">

          <!-- TITLE -->
          <div class="mb-4">
            <h5 class="card-title mb-1">Activity History</h5>
            <small class="text-muted">
              Search activity records within a specific date range.
            </small>
          </div>

          <!-- DATE FILTER -->
          <div class="activity-filter-panel p-3 mb-4">

            <div class="row g-3 align-items-end">

              <div class="col-md-4">
                <label class="form-label small fw-semibold">
                  From Date
                </label>

                <input
                  type="date"
                  class="form-control"
                  v-model="fromDate"
                  :max="toDate || undefined"
                >
              </div>

              <div class="col-md-4">
                <label class="form-label small fw-semibold">
                  To Date
                </label>

                <input
                  type="date"
                  class="form-control"
                  v-model="toDate"
                  :min="fromDate || undefined"
                >
              </div>

              <div class="col-md-4">
                <div class="d-flex gap-2">

                  <button
                    class="btn btn-success flex-grow-1"
                    @click="applyFilters"
                    :disabled="initializing"
                  >
                    <i class="bi bi-search me-1"></i>
                    Apply
                  </button>

                  <button
                    class="btn btn-outline-secondary"
                    @click="clearFilters"
                    :disabled="initializing"
                  >
                    Clear
                  </button>

                </div>
              </div>

            </div>

            <div v-if="dateError" class="text-danger small mt-2">
              {{ dateError }}
            </div>

          </div>

          <!-- RESULTS INFORMATION -->
          <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">

            <div class="text-muted small">
              Showing
              <strong>{{ showingFrom }}</strong>
              -
              <strong>{{ showingTo }}</strong>
              of
              <strong>{{ pagination.total }}</strong>
              matching records
            </div>

            <div class="text-muted small">
              Page {{ currentPage }} of {{ pagination.lastPage }}
            </div>

          </div>

          <!-- LOADING -->
          <div v-if="initializing" class="text-center py-5">
            <div class="spinner-border text-success" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>

            <p class="text-muted mt-2 mb-0">
              Loading activity...
            </p>
          </div>

          <!-- ERROR -->
          <div v-else-if="errorMessage" class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ errorMessage }}

            <button
              class="btn btn-sm btn-outline-danger ms-2"
              @click="loadLists(currentPage)"
            >
              Retry
            </button>
          </div>

          <!-- EMPTY STATE -->
          <div
            v-else-if="useractivities.length === 0"
            class="text-center py-5"
          >
            <i class="bi bi-journal-x empty-activity-icon"></i>

            <h6 class="mt-3">No activity found</h6>

            <p class="text-muted mb-0">
              No activity records match the selected date range.
            </p>
          </div>

          <!-- ACTIVITY TIMELINE -->
          <div v-else class="activity-timeline">

            <div
              v-for="item in useractivities"
              :key="item.id"
              class="activity-entry"
            >

              <div class="activity-marker">
                <i class="bi bi-check2"></i>
              </div>

              <div class="activity-entry-content">

                <div class="d-flex flex-wrap justify-content-between gap-2">

                  <div class="activity-description">
                    {{ item.description }}
                  </div>

                  <span class="activity-time">
                    {{ formatDateTime(item.created_at) }}
                  </span>

                </div>

                <small class="text-muted">
                  {{ getRelativeTime(item.created_at) }}
                </small>

              </div>

            </div>

          </div>

          <!-- PAGINATION -->
          <div
            v-if="!initializing && !errorMessage && pagination.lastPage > 1"
            class="d-flex flex-wrap justify-content-between align-items-center mt-4 pt-3 border-top gap-3"
          >

            <small class="text-muted">
              {{ pagination.perPage }} records per page
            </small>

            <nav aria-label="Activity pagination">
              <ul class="pagination pagination-sm mb-0">

                <li
                  class="page-item"
                  :class="{ disabled: currentPage <= 1 }"
                >
                  <button
                    class="page-link"
                    @click="changePage(currentPage - 1)"
                    :disabled="currentPage <= 1 || initializing"
                  >
                    <i class="bi bi-chevron-left"></i>
                    Previous
                  </button>
                </li>

                <li
                  v-for="page in visiblePages"
                  :key="page"
                  class="page-item"
                  :class="{ active: currentPage === page }"
                >
                  <button
                    class="page-link"
                    @click="changePage(page)"
                    :disabled="initializing"
                  >
                    {{ page }}
                  </button>
                </li>

                <li
                  class="page-item"
                  :class="{ disabled: currentPage >= pagination.lastPage }"
                >
                  <button
                    class="page-link"
                    @click="changePage(currentPage + 1)"
                    :disabled="currentPage >= pagination.lastPage || initializing"
                  >
                    Next
                    <i class="bi bi-chevron-right"></i>
                  </button>
                </li>

              </ul>
            </nav>

          </div>

        </div>
      </div>

    </section>
  </TheMaster>
</template>

<script>
import TheMaster from "@/components/dashboard/TheMaster.vue";
import axios from "axios";

export default {
  components: {
    TheMaster
  },

  data() {
    return {
      useractivities: [],

      initializing: false,
      errorMessage: "",
      dateError: "",

      fromDate: "",
      toDate: "",

      currentPage: 1,

      totalActivities: 0,
      todayActivities: 0,

      pagination: {
        currentPage: 1,
        lastPage: 1,
        perPage: 20,
        total: 0
      }
    };
  },

  computed: {
    showingFrom() {
      if (this.pagination.total === 0) return 0;

      return (
        (this.pagination.currentPage - 1) *
        this.pagination.perPage
      ) + 1;
    },

    showingTo() {
      return Math.min(
        this.pagination.currentPage * this.pagination.perPage,
        this.pagination.total
      );
    },

    visiblePages() {
      const total = this.pagination.lastPage;
      const current = this.currentPage;

      let start = Math.max(1, current - 2);
      let end = Math.min(total, current + 2);

      if (end - start < 4) {
        if (start === 1) {
          end = Math.min(total, start + 4);
        } else if (end === total) {
          start = Math.max(1, end - 4);
        }
      }

      const pages = [];

      for (let page = start; page <= end; page++) {
        pages.push(page);
      }

      return pages;
    }
  },

  methods: {

    formatDateTime(value) {
      if (!value) return "";

      return new Date(value).toLocaleString("en-GB", {
        day: "2-digit",
        month: "short",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit"
      });
    },

    getRelativeTime(value) {
      const seconds = Math.floor(
        (Date.now() - new Date(value).getTime()) / 1000
      );

      if (seconds < 0) return "Just now";

      if (seconds < 60) return "Just now";

      const minutes = Math.floor(seconds / 60);

      if (minutes < 60) {
        return `${minutes} minutes ago`;
      }

      const hours = Math.floor(minutes / 60);

      if (hours < 24) {
        return `${hours} hours ago`;
      }

      const days = Math.floor(hours / 24);

      if (days < 7) {
        return `${days} days ago`;
      }

      const weeks = Math.floor(days / 7);

      if (weeks < 5) {
        return `${weeks} weeks ago`;
      }

      return this.formatDateTime(value);
    },

    validateDates() {
      this.dateError = "";

      if (this.fromDate && this.toDate) {
        if (this.fromDate > this.toDate) {
          this.dateError =
            "The From Date cannot be later than the To Date.";

          return false;
        }
      }

      return true;
    },

    async applyFilters() {
      if (!this.validateDates()) return;

      this.currentPage = 1;

      await this.loadLists(1);
    },

    async clearFilters() {
      this.fromDate = "";
      this.toDate = "";
      this.dateError = "";
      this.currentPage = 1;

      await this.loadLists(1);
    },

    async changePage(page) {
      if (
        page < 1 ||
        page > this.pagination.lastPage ||
        page === this.currentPage
      ) {
        return;
      }

      this.currentPage = page;

      await this.loadLists(page);
    },

    async loadLists(page = 1) {
      if (!this.validateDates()) return;

      this.initializing = true;
      this.errorMessage = "";

      try {
        const userId = this.$route.params.id;

        const params = {
          page: page,
          from_date: this.fromDate || undefined,
          to_date: this.toDate || undefined
        };

        const response = await axios.get(
          `/api/useractivities/${userId}`,
          { params }
        );

        const data = response.data;

        const result = data.useractivities;

        this.useractivities = result.data || [];

        this.totalActivities = data.total_activities || 0;
        this.todayActivities = data.today_activities || 0;

        this.pagination = {
          currentPage: result.current_page || 1,
          lastPage: result.last_page || 1,
          perPage: result.per_page || 20,
          total: result.total || 0
        };

        this.currentPage = this.pagination.currentPage;

      } catch (error) {
        console.error("Activity loading failed:", error);

        this.useractivities = [];

        this.errorMessage =
          error.response?.data?.message ||
          "Unable to load user activity. Please try again.";

      } finally {
        this.initializing = false;
      }
    }
  },

  mounted() {
    this.loadLists(1);
  }
};
</script>

<style scoped>
.activity-summary {
  border-radius: 10px;
}

.summary-icon {
  width: 48px;
  height: 48px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
}

.activity-filter-panel {
  background: #f8f9fa;
  border: 1px solid #e9ecef;
  border-radius: 10px;
}

.activity-timeline {
  position: relative;
  padding-left: 8px;
}

.activity-entry {
  display: flex;
  position: relative;
  padding-bottom: 28px;
}

.activity-entry:not(:last-child)::before {
  content: "";
  position: absolute;
  left: 13px;
  top: 30px;
  bottom: -2px;
  width: 2px;
  background: #e9ecef;
}

.activity-marker {
  width: 28px;
  height: 28px;
  min-width: 28px;
  border-radius: 50%;
  background: #e8f5e9;
  color: #198754;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1;
}

.activity-entry-content {
  padding-left: 16px;
  flex: 1;
  min-width: 0;
}

.activity-description {
  font-weight: 500;
  color: #343a40;
  overflow-wrap: anywhere;
}

.activity-time {
  font-size: 12px;
  color: #6c757d;
  white-space: nowrap;
}

.empty-activity-icon {
  font-size: 42px;
  color: #adb5bd;
}

.pagination .page-link {
  color: #198754;
}

.pagination .page-item.active .page-link {
  background-color: #198754;
  border-color: #198754;
  color: #fff;
}

.pagination .page-item.disabled .page-link {
  cursor: not-allowed;
}

@media (max-width: 576px) {
  .activity-time {
    width: 100%;
  }

  .activity-entry-content {
    padding-left: 12px;
  }
}
</style>
