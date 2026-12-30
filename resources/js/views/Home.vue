<template>
  <TheMaster>
    <section
      v-if="permissionsLoaded && hasPermission('dashboard.view')"
      class="section dashboard modern-dashboard"
    >

      <!-- WELCOME HEADER -->
      <div class="dashboard-welcome mb-4">
        <div>
          <span class="dashboard-eyebrow">APRIL PROPERTIES LTD. MANAGEMENT</span>
          <h3>Welcome back, {{ current_user || 'User' }}</h3>
          <p>Here's an overview of your property management operations.</p>
        </div>

        <div class="dashboard-date">
          <i class="bi bi-calendar3"></i>
          {{ formattedDate }}
        </div>
      </div>

      <!-- PORTFOLIO OVERVIEW -->
      <template v-if="hasAnyPermission([
        'properties.view',
        'units.view',
        'landlords.view',
        'tenants.view',
        'users.view'
      ])">

        <div class="section-heading">
          <div>
            <h5>Portfolio Overview</h5>
            <p>Your property management portfolio at a glance.</p>
          </div>
        </div>

        <div class="row g-3 mb-4">

          <!-- PROPERTIES -->
          <div
            v-if="hasPermission('properties.view')"
            class="col-xl-2 col-md-4 col-6"
          >
            <div class="dashboard-card" @click="goProperties">
              <div class="metric-top">
                <div class="metric-icon green">
                  <i class="bi bi-buildings"></i>
                </div>
                <span class="metric-label">Portfolio</span>
              </div>
              <h3>{{ pmsPropertyCount }}</h3>
              <p>Properties</p>
            </div>
          </div>

          <!-- RENTED UNITS -->
          <div
            v-if="hasPermission('units.view')"
            class="col-xl-2 col-md-4 col-6"
          >
            <div class="dashboard-card" @click="goRentedUnits">
              <div class="metric-top">
                <div class="metric-icon blue">
                  <i class="bi bi-house-check"></i>
                </div>
                <span class="metric-label">Occupied</span>
              </div>
              <h3>{{ pmsrentedpropertycount }}</h3>
              <p>Rented Units</p>
            </div>
          </div>

          <!-- VACANT UNITS -->
          <div
            v-if="hasPermission('units.view')"
            class="col-xl-2 col-md-4 col-6"
          >
            <div class="dashboard-card" @click="goVacantUnits">
              <div class="metric-top">
                <div class="metric-icon orange">
                  <i class="bi bi-house-exclamation"></i>
                </div>
                <span class="metric-label">Available</span>
              </div>
              <h3>{{ pmsvacantpropertycount }}</h3>
              <p>Vacant Units</p>
            </div>
          </div>

          <!-- LANDLORDS -->
          <div
            v-if="hasPermission('landlords.view')"
            class="col-xl-2 col-md-4 col-6"
          >
            <div class="dashboard-card" @click="goLandlords">
              <div class="metric-top">
                <div class="metric-icon purple">
                  <i class="bi bi-person-badge"></i>
                </div>
                <span class="metric-label">Partners</span>
              </div>
              <h3>{{ landlordscount }}</h3>
              <p>Landlords</p>
            </div>
          </div>

          <!-- TENANTS -->
          <div
            v-if="hasPermission('tenants.view')"
            class="col-xl-2 col-md-4 col-6"
          >
            <div class="dashboard-card" @click="goTenants">
              <div class="metric-top">
                <div class="metric-icon teal">
                  <i class="bi bi-people"></i>
                </div>
                <span class="metric-label">Residents</span>
              </div>
              <h3>{{ tenantscount }}</h3>
              <p>Tenants</p>
            </div>
          </div>

          <!-- USERS -->
          <div
            v-if="hasPermission('users.view')"
            class="col-xl-2 col-md-4 col-6"
          >
            <div class="dashboard-card" @click="goUsers">
              <div class="metric-top">
                <div class="metric-icon dark">
                  <i class="bi bi-person-gear"></i>
                </div>
                <span class="metric-label">System</span>
              </div>
              <h3>{{ userscount }}</h3>
              <p>Users</p>
            </div>
          </div>

        </div>
      </template>

      <!-- INVOICE OVERVIEW -->
      <template v-if="hasPermission('invoices.view')">

        <div class="section-heading">
          <div>
            <h5>Invoicing Overview</h5>
            <p>Monitor invoices awaiting processing and settlement.</p>
          </div>
        </div>

        <div class="row g-3 mb-4">

          <div class="col-lg-4 col-md-4 col-12">
            <div
              class="dashboard-card operational-card"
              @click="goAwaitingInvoicing"
            >
              <div class="metric-top">
                <div class="metric-icon orange">
                  <i class="bi bi-file-earmark-plus"></i>
                </div>
                <span class="status-pill warning-pill">Action required</span>
              </div>
              <h3>{{ awaitingInvoicingCount }}</h3>
              <p>Awaiting Invoicing</p>
              <span class="card-link">
                Prepare invoices <i class="bi bi-arrow-right"></i>
              </span>
            </div>
          </div>

          <div class="col-lg-4 col-md-4 col-12">
            <div
              class="dashboard-card operational-card"
              @click="goAwaitingSettling"
            >
              <div class="metric-top">
                <div class="metric-icon blue">
                  <i class="bi bi-receipt"></i>
                </div>
                <span class="status-pill info-pill">Pending</span>
              </div>
              <h3>{{ awaitingSettlingCount }}</h3>
              <p>Awaiting Settlement</p>
              <span class="card-link">
                Review invoices <i class="bi bi-arrow-right"></i>
              </span>
            </div>
          </div>

          <div class="col-lg-4 col-md-4 col-12">
            <div
              class="dashboard-card operational-card"
              @click="goSettledInvoices"
            >
              <div class="metric-top">
                <div class="metric-icon green">
                  <i class="bi bi-file-earmark-check"></i>
                </div>
                <span class="status-pill success-pill">Completed</span>
              </div>
              <h3>{{ settledInvoicesCount }}</h3>
              <p>Settled Invoices</p>
              <span class="card-link">
                View settled invoices <i class="bi bi-arrow-right"></i>
              </span>
            </div>
          </div>

        </div>
      </template>

      <!-- OCCUPANCY AND FINANCIAL ANALYTICS -->
      <div
        v-if="hasAnyPermission(['units.view', 'reports.view'])"
        class="row g-3 mb-4"
      >

        <!-- OCCUPANCY -->
        <div
          v-if="hasPermission('units.view')"
          :class="hasPermission('reports.view') ? 'col-lg-4' : 'col-lg-12'"
        >
          <div class="dashboard-panel h-100">
            <div class="panel-heading">
              <div>
                <h5>Occupancy Overview</h5>
                <span>Current unit distribution</span>
              </div>
              <i class="bi bi-pie-chart"></i>
            </div>

            <div class="occupancy-content">
              <div class="occupancy-number">
                <h2>{{ occupancyRate }}%</h2>
                <span>Occupancy rate</span>
              </div>

              <div class="occupancy-track">
                <div
                  class="occupancy-filled"
                  :style="{ width: occupancyRate + '%' }"
                ></div>
              </div>

              <div class="occupancy-legend">
                <div>
                  <span class="legend-dot occupied-dot"></span>
                  <span>Rented Units</span>
                  <strong>{{ pmsrentedpropertycount }}</strong>
                </div>

                <div>
                  <span class="legend-dot vacant-dot"></span>
                  <span>Vacant Units</span>
                  <strong>{{ pmsvacantpropertycount }}</strong>
                </div>
              </div>

              <div class="occupancy-footer">
                Total units:
                <strong>{{ totalUnits }}</strong>
              </div>
            </div>
          </div>
        </div>

        <!-- FINANCIAL PERFORMANCE -->
        <div
          v-if="hasPermission('reports.view')"
          :class="hasPermission('units.view') ? 'col-lg-8' : 'col-lg-12'"
        >
          <div class="dashboard-panel h-100">
            <div class="panel-heading">
              <div>
                <h5>Financial Performance</h5>
                <span>
                  Monthly revenue versus expenses · {{ currentYear }}
                </span>
              </div>
              <i class="bi bi-graph-up-arrow"></i>
            </div>

            <div class="chart-container" v-if="hasFinancialData">
              <LineChart
                :chartData="lineChartData"
                :chartOptions="lineChartOptions"
              />
            </div>

            <div v-else class="empty-chart">
              <i class="bi bi-bar-chart-line"></i>
              <p>Financial performance data is not available yet.</p>
            </div>
          </div>
        </div>

      </div>

      <!-- STAKEHOLDER DIRECTORY -->
      <div
        v-if="hasAnyPermission(['landlords.view', 'tenants.view'])"
        class="dashboard-panel mb-4"
      >
        <div class="panel-heading">
          <div>
            <h5>Stakeholder Directory</h5>
            <span>Landlords and tenants under management</span>
          </div>
          <i class="bi bi-people"></i>
        </div>

        <div class="stakeholder-list">

          <div
            v-if="hasPermission('landlords.view')"
            class="stakeholder-item"
            @click="goLandlords"
          >
            <div class="metric-icon purple">
              <i class="bi bi-person-badge"></i>
            </div>
            <div>
              <strong>{{ landlordscount }}</strong>
              <span>Registered Landlords</span>
            </div>
            <i class="bi bi-arrow-right ms-auto"></i>
          </div>

          <div
            v-if="hasPermission('tenants.view')"
            class="stakeholder-item"
            @click="goTenants"
          >
            <div class="metric-icon teal">
              <i class="bi bi-people"></i>
            </div>
            <div>
              <strong>{{ tenantscount }}</strong>
              <span>Registered Tenants</span>
            </div>
            <i class="bi bi-arrow-right ms-auto"></i>
          </div>

        </div>
      </div>

      <!-- RECENT ACTIVITY -->
      <div
        v-if="hasPermission('activity.view')"
        class="dashboard-panel"
      >
        <div class="panel-heading">
          <div>
            <h5>Recent Activity</h5>
            <span>Monitor activity across the system</span>
          </div>

          <div class="activity-filter">
            <router-link to="/activities">
              View all activity
            </router-link>
          </div>
        </div>

        <div
          v-if="dashboardactivities.length"
          class="modern-activity"
        >
          <div
            v-for="item in dashboardactivities"
            :key="item.id"
            class="modern-activity-item"
          >
            <div class="activity-indicator">
              <i class="bi bi-activity"></i>
            </div>

            <div class="activity-description">
              <p>{{ item.description }}</p>
              <span>{{ getRelativeTime(item.created_at) }}</span>
            </div>
          </div>
        </div>

        <div v-else class="empty-state">
          <i class="bi bi-clock-history"></i>
          <p>No recent activity available.</p>
        </div>
      </div>

    </section>

    <!-- PERMISSION LOADING -->
    <section
      v-else-if="!permissionsLoaded"
      class="section dashboard"
    >
      <div class="dashboard-panel text-center py-5">
        <div class="spinner-border text-success" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-3 mb-0 text-muted">
          Loading your dashboard permissions...
        </p>
      </div>
    </section>

    <!-- NO DASHBOARD ACCESS -->
    <section
      v-else
      class="section dashboard"
    >
      <div class="dashboard-panel text-center py-5">
        <i class="bi bi-shield-lock fs-1 text-muted"></i>
        <h5 class="mt-3">Dashboard access restricted</h5>
        <p class="text-muted mb-0">
          Your account does not currently have permission to view the dashboard.
          Please contact your system administrator.
        </p>
      </div>
    </section>

  </TheMaster>
</template>

<script>
import TheMaster from '@/components/dashboard/TheMaster.vue';
import LineChart from '@/components/LineChart.vue';
import axios from 'axios';
import Swal from 'sweetalert2';

const toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 3000
});

window.toast = toast;

export default {
  name: 'Home',

  components: {
    TheMaster,
    LineChart
  },

  data() {
    return {
      // PERMISSIONS
      permissions: [],
      permissionsLoaded: false,

      // USER
      currentYear: '',
      user: {},
      currentUser: {},
      current_user: '',
      current_user_id: null,

      // DASHBOARD DATA
      properties: [],
      openproperties: [],
      closedproperties: [],
      users: [],

      dashboardactivities: [],
      userdashboardactivities: [],

      // COUNTS
      pmsPropertyCount: 0,
      pmsvacantpropertycount: 0,
      pmsrentedpropertycount: 0,

      userscount: 0,
      landlordscount: 0,
      tenantscount: 0,

      rentingTenantscount: 0,
      vacatedTenantscount: 0,

      awaitingInvoicingCount: 0,
      awaitingSettlingCount: 0,
      settledInvoicesCount: 0,

      // MONTHLY REVENUE
      januaryrevenue: 0,
      februaryyearrevenue: 0,
      marchyearrevenue: 0,
      aprilyearrevenue: 0,
      mayyearrevenue: 0,
      juneyearrevenue: 0,
      julyyearrevenue: 0,
      augustyearrevenue: 0,
      septemberyearrevenue: 0,
      octoberyearrevenue: 0,
      novemberyearrevenue: 0,
      decemberyearrevenue: 0,

      // CHART DATA
      lineChartData: {
        labels: [],
        datasets: [
          {
            label: 'Revenue (KES)',
            data: [],
            borderColor: '#16845b',
            backgroundColor: 'rgba(22, 132, 91, 0.12)',
            fill: true,
            tension: 0.4,
            pointRadius: 3,
            pointHoverRadius: 6
          },
          {
            label: 'Expenses (KES)',
            data: [],
            borderColor: '#e5a43b',
            backgroundColor: 'rgba(229, 164, 59, 0.08)',
            fill: true,
            tension: 0.4,
            pointRadius: 3,
            pointHoverRadius: 6
          }
        ]
      },

      // CHART OPTIONS
      lineChartOptions: {
        responsive: true,
        maintainAspectRatio: false,

        interaction: {
          intersect: false,
          mode: 'index'
        },

        plugins: {
          legend: {
            position: 'top',
            align: 'end'
          },

          tooltip: {
            callbacks: {
              label(context) {
                return context.dataset.label + ': KES ' +
                  Number(context.parsed.y || 0).toLocaleString();
              }
            }
          }
        },

        scales: {
          y: {
            beginAtZero: true,

            ticks: {
              callback(value) {
                return Number(value).toLocaleString();
              }
            },

            grid: {
              color: 'rgba(0,0,0,0.05)'
            }
          },

          x: {
            grid: {
              display: false
            }
          }
        }
      }
    };
  },

  computed: {
    formattedDate() {
      return new Date().toLocaleDateString('en-KE', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      });
    },

    totalUnits() {
      return Number(this.pmsrentedpropertycount || 0) +
        Number(this.pmsvacantpropertycount || 0);
    },

    occupancyRate() {
      if (!this.totalUnits) return 0;

      return Math.round(
        (Number(this.pmsrentedpropertycount || 0) / this.totalUnits) * 100
      );
    },

    hasFinancialData() {
      return this.lineChartData.datasets.some(dataset =>
        dataset.data.some(value => Number(value) !== 0)
      );
    }
  },

  methods: {

    // -----------------------------------------
    // PERMISSION CHECKING
    // -----------------------------------------

    hasPermission(code) {
      return this.permissions.includes(code);
    },

    hasAnyPermission(codes) {
      return codes.some(code => this.hasPermission(code));
    },

    getUserPermissions() {
      if (!this.current_user_id) {
        this.permissions = [];
        this.permissionsLoaded = true;
        return Promise.resolve();
      }

      return axios.get('/api/userpermissions/' + this.current_user_id)
        .then(response => {
          const records = response.data.permissions || [];

          this.permissions = records
            .filter(item =>
              Number(item.status) === 1 &&
              item.permission &&
              item.permission.code
            )
            .map(item => item.permission.code);

          this.permissionsLoaded = true;
        })
        .catch(error => {
          console.error('Permission loading failed:', error);

          this.permissions = [];
          this.permissionsLoaded = true;

          Swal.fire({
            icon: 'error',
            title: 'Permission Error',
            text: 'Unable to retrieve your access permissions.'
          });
        });
    },

    // -----------------------------------------
    // NAVIGATION
    // -----------------------------------------

    navigateTo(location) {
      this.$router.push(location);
    },

    goAwaitingInvoicing() {
      this.$router.push('/awaitinginvoicing');
    },

    goAwaitingSettling() {
      this.$router.push('/invoicestosettle');
    },

    goSettledInvoices() {
      this.$router.push('/settledinvoices');
    },

    goProperties() {
      this.$router.push('/managedproperties');
    },

    goUsers() {
      this.$router.push('/all-users');
    },

    goLandlords() {
      this.$router.push('/pmslandlords');
    },

    goTenants() {
      this.$router.push('/pmstenants');
    },

    goRentingTenants() {
      this.$router.push('/pmsrentingtenants');
    },

    goVacatedTenants() {
      this.$router.push('/pmsvacatedtenants');
    },

    goRentedUnits() {
      this.$router.push('/rentedunits');
    },

    goVacantUnits() {
      this.$router.push('/vacantunits');
    },

    // -----------------------------------------
    // DATE AND TIME
    // -----------------------------------------

    getCurrentYear() {
      this.currentYear = new Date().getFullYear();
    },

    getRelativeTime(createdAt) {
      const currentTime = new Date();
      const activityTime = new Date(createdAt);

      const differenceInSeconds =
        (currentTime - activityTime) / 1000;

      if (differenceInSeconds < 60) {
        return `${Math.floor(differenceInSeconds)} seconds ago`;
      }

      const differenceInMinutes = differenceInSeconds / 60;

      if (differenceInMinutes < 60) {
        return `${Math.floor(differenceInMinutes)} mins ago`;
      }

      const differenceInHours = differenceInMinutes / 60;

      if (differenceInHours < 24) {
        return `${Math.floor(differenceInHours)} hrs ago`;
      }

      const differenceInDays = differenceInHours / 24;

      if (differenceInDays < 7) {
        return `${Math.floor(differenceInDays)} days ago`;
      }

      const differenceInWeeks = differenceInDays / 7;

      return `${Math.floor(differenceInWeeks)} weeks ago`;
    },

    // -----------------------------------------
    // DASHBOARD DATA
    // -----------------------------------------

    loadLists() {
      axios.get('/api/dashboard')
        .then(response => {
          const data = response.data.dashboard || {};

          this.properties = data.properties || [];
          this.openproperties = data.openproperties || [];
          this.closedproperties = data.closedproperties || [];
          this.users = data.users || [];

          this.pmsPropertyCount =
            Number(data.pmspropertycount || 0);

          this.pmsvacantpropertycount =
            Number(data.pmsvacantpropertycount || 0);

          this.pmsrentedpropertycount =
            Number(data.pmsrentedpropertycount || 0);

          this.userscount =
            Number(data.userscount || 0);

          this.landlordscount =
            Number(data.landlordscount || 0);

          this.tenantscount =
            Number(data.tenantscount || 0);

          this.vacatedTenantscount =
            Number(data.vacatedtenantscount || 0);

          this.rentingTenantscount =
            Number(data.rentingtenantscount || 0);

          this.awaitingInvoicingCount =
            (data.allawaitinginvoicing || []).length;

          this.awaitingSettlingCount =
            (data.invoicestosettle || []).length;

          this.settledInvoicesCount =
            (data.settledinvoices || []).length;

          // FINANCIAL CHART
          if (this.hasPermission('reports.view')) {
            this.lineChartData.labels =
              data.revenueMonths || [];

            this.lineChartData.datasets[0].data =
              data.monthlyRevenue || [];

            this.lineChartData.datasets[1].data =
              data.monthlyExpenses || [];
          }

          // LOG DASHBOARD VISIT
          const payload = {
            description: `${this.current_user} visited dashboard page`,
            user_id: this.current_user_id
          };

          axios.post('/api/activity', payload)
            .catch(error => {
              console.error(
                'Dashboard activity logging failed:',
                error
              );
            });
        })
        .catch(error => {
          console.error('Dashboard loading failed:', error);

          Swal.fire({
            icon: 'error',
            title: 'Dashboard Error',
            text: 'Unable to load dashboard information.'
          });
        });
    },

    // -----------------------------------------
    // REPORTS
    // -----------------------------------------

    getReports() {
      axios.get('/api/reports')
        .then(response => {
          this.januaryrevenue =
            response.data.januaryrevenue;

          this.februaryyearrevenue =
            response.data.februaryyearrevenue;

          this.marchyearrevenue =
            response.data.marchyearrevenue;

          this.aprilyearrevenue =
            response.data.aprilyearrevenue;

          this.mayyearrevenue =
            response.data.mayyearrevenue;

          this.juneyearrevenue =
            response.data.juneyearrevenue;

          this.julyyearrevenue =
            response.data.julyyearrevenue;

          this.augustyearrevenue =
            response.data.augustyearrevenue;

          this.septemberyearrevenue =
            response.data.septemberyearrevenue;

          this.octoberyearrevenue =
            response.data.octoberyearrevenue;

          this.novemberyearrevenue =
            response.data.novemberyearrevenue;

          this.decemberyearrevenue =
            response.data.decemberyearrevenue;
        })
        .catch(error => {
          console.error('Reports loading failed:', error);
        });
    },

    // -----------------------------------------
    // ACTIVITY
    // -----------------------------------------

    getActivities() {
      axios.get('/api/dashboardactivities')
        .then(response => {
          this.dashboardactivities =
            response.data.dashboardactivities || [];
        })
        .catch(error => {
          console.error('Activities loading failed:', error);
        });
    },

    getUserActivities() {
      if (!this.current_user_id) return;

      axios.get('/api/userdashboardactivities/' + this.current_user_id)
        .then(response => {
          this.userdashboardactivities =
            response.data.userdashboardactivities || [];
        })
        .catch(error => {
          console.error('User activities loading failed:', error);
        });
    }
  },

  // -----------------------------------------
  // INITIALIZATION
  // -----------------------------------------

  async mounted() {
    this.user = JSON.parse(localStorage.getItem('user')) || {};
    this.currentUser = this.user;

    this.current_user_id = this.currentUser.id;

    this.current_user =
      `${this.currentUser.first_name || ''} ${this.currentUser.last_name || ''}`.trim();

    this.getCurrentYear();

    // Always retrieve permissions before dashboard data.
    await this.getUserPermissions();

    // Stop if dashboard.view is not assigned.
    if (!this.hasPermission('dashboard.view')) {
      return;
    }

    // Load dashboard metrics if the user has at least
    // one permission for a dashboard data section.
    const canViewDashboardData = this.hasAnyPermission([
      'properties.view',
      'units.view',
      'landlords.view',
      'tenants.view',
      'users.view',
      'invoices.view',
      'reports.view'
    ]);

    if (canViewDashboardData) {
      this.loadLists();
    }

    // Reports endpoint is loaded only for report viewers.
    if (this.hasPermission('reports.view')) {
      this.getReports();
    }

    // Activity endpoint is loaded only for activity viewers.
    if (this.hasPermission('activity.view')) {
      this.getActivities();
    }
  }
};
</script>

<style scoped>
.modern-dashboard {
  padding-top: 5px;
}

.dashboard-welcome {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 15px;
  padding: 25px 28px;
  background: linear-gradient(120deg, #123d2c, #176b4a);
  border-radius: 14px;
  color: white;
}

.dashboard-eyebrow {
  display: block;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 2px;
  color: #b6dfca;
  margin-bottom: 8px;
}

.dashboard-welcome h3 {
  font-size: 25px;
  font-weight: 700;
  margin: 0 0 7px;
  color: white;
}

.dashboard-welcome p {
  margin: 0;
  color: rgba(255,255,255,0.75);
  font-size: 13px;
}

.dashboard-date {
  font-size: 12px;
  background: rgba(255,255,255,0.12);
  padding: 11px 15px;
  border-radius: 8px;
}

.dashboard-date i {
  margin-right: 7px;
}

.section-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin: 25px 0 15px;
}

.section-heading h5 {
  font-size: 16px;
  font-weight: 700;
  color: #263b32;
  margin: 0 0 4px;
}

.section-heading p {
  font-size: 12px;
  color: #89958e;
  margin: 0;
}

.dashboard-card {
  height: 100%;
  min-height: 145px;
  padding: 17px;
  background: #fff;
  border: 1px solid #edf0ed;
  border-radius: 12px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.dashboard-card:hover {
  transform: translateY(-3px);
  border-color: #b9d9c9;
  box-shadow: 0 8px 22px rgba(30, 80, 55, 0.07);
}

.metric-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  margin-bottom: 15px;
}

.metric-icon {
  width: 38px;
  height: 38px;
  border-radius: 10px;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 17px;
}

.metric-icon.green {
  color: #16845b;
  background: #e8f5ee;
}

.metric-icon.blue {
  color: #3776bd;
  background: #eaf1fb;
}

.metric-icon.orange {
  color: #d58b22;
  background: #fff5e5;
}

.metric-icon.purple {
  color: #8160b6;
  background: #f1ecfa;
}

.metric-icon.teal {
  color: #168d91;
  background: #e6f5f4;
}

.metric-icon.dark {
  color: #53635b;
  background: #edf0ee;
}

.metric-label {
  font-size: 10px;
  color: #89958e;
}

.dashboard-card h3 {
  font-size: 25px;
  font-weight: 700;
  color: #243b30;
  margin: 0 0 3px;
}

.dashboard-card p {
  font-size: 12px;
  color: #87938b;
  margin: 0;
}

.dashboard-panel {
  background: white;
  border: 1px solid #edf0ed;
  border-radius: 12px;
  padding: 20px;
}

.panel-heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding-bottom: 16px;
  border-bottom: 1px solid #f0f2f0;
}

.panel-heading h5 {
  font-size: 14px;
  font-weight: 700;
  color: #293e33;
  margin: 0 0 5px;
}

.panel-heading span {
  display: block;
  font-size: 11px;
  color: #929d96;
}

.panel-heading > i {
  color: #16845b;
  font-size: 20px;
}

.occupancy-content {
  padding-top: 23px;
}

.occupancy-number {
  display: flex;
  align-items: baseline;
  gap: 10px;
  margin-bottom: 20px;
}

.occupancy-number h2 {
  font-size: 34px;
  font-weight: 700;
  color: #176b4a;
  margin: 0;
}

.occupancy-number span {
  font-size: 12px;
  color: #8b978f;
}

.occupancy-track {
  width: 100%;
  height: 11px;
  background: #f1e9dc;
  border-radius: 20px;
  overflow: hidden;
  margin-bottom: 22px;
}

.occupancy-filled {
  height: 100%;
  background: #16845b;
  border-radius: 20px;
  transition: width 0.5s ease;
}

.occupancy-legend > div {
  display: flex;
  align-items: center;
  gap: 9px;
  margin-bottom: 13px;
  font-size: 12px;
  color: #78867d;
}

.occupancy-legend strong {
  margin-left: auto;
  color: #293e33;
}

.legend-dot {
  width: 9px;
  height: 9px;
  border-radius: 50%;
}

.occupied-dot {
  background: #16845b;
}

.vacant-dot {
  background: #e5a43b;
}

.occupancy-footer {
  border-top: 1px solid #f0f2f0;
  padding-top: 13px;
  font-size: 12px;
  color: #87938b;
}

.occupancy-footer strong {
  color: #293e33;
}

.chart-container {
  height: 300px;
  padding-top: 20px;
  position: relative;
}

.empty-chart {
  height: 300px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  color: #98a39c;
}

.empty-chart i {
  font-size: 32px;
  margin-bottom: 10px;
}

.empty-chart p {
  font-size: 12px;
}

.modern-activity {
  padding-top: 10px;
}

.modern-activity-item {
  display: flex;
  align-items: flex-start;
  gap: 13px;
  padding: 14px 0;
  border-bottom: 1px solid #f1f3f1;
}

.modern-activity-item:last-child {
  border-bottom: none;
}

.activity-indicator {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #e8f5ee;
  color: #16845b;
  flex-shrink: 0;
}

.activity-description p {
  font-size: 12px;
  font-weight: 600;
  color: #394b40;
  margin: 0 0 5px;
}

.activity-description span {
  font-size: 10px;
  color: #98a39c;
}

.activity-filter a {
  color: #16845b;
  font-size: 11px;
  font-weight: 600;
  text-decoration: none;
}

.empty-state {
  text-align: center;
  padding: 30px 10px;
  color: #98a39c;
}

.empty-state i {
  font-size: 28px;
}

.empty-state p {
  font-size: 12px;
  margin: 8px 0 0;
}

.operational-card {
  min-height: 175px;
}

.status-pill {
  padding: 5px 9px;
  border-radius: 20px;
  font-size: 9px;
  font-weight: 600;
}

.warning-pill {
  color: #b77b20;
  background: #fff5e5;
}

.info-pill {
  color: #3776bd;
  background: #eaf1fb;
}

.success-pill {
  color: #16845b;
  background: #e8f5ee;
}

.card-link {
  display: block;
  margin-top: 14px;
  font-size: 10px;
  color: #16845b;
  font-weight: 600;
}

.card-link i {
  margin-left: 4px;
}

.stakeholder-list {
  padding-top: 12px;
}

.stakeholder-item {
  display: flex;
  align-items: center;
  gap: 13px;
  padding: 16px 5px;
  border-bottom: 1px solid #f0f2f0;
  cursor: pointer;
}

.stakeholder-item:last-child {
  border-bottom: none;
}

.stakeholder-item strong {
  display: block;
  font-size: 19px;
  color: #293e33;
}

.stakeholder-item span {
  display: block;
  font-size: 11px;
  color: #89958e;
}

.stakeholder-item > i {
  color: #16845b;
}

@media (max-width: 767px) {
  .dashboard-welcome {
    padding: 20px;
  }

  .dashboard-welcome h3 {
    font-size: 20px;
  }

  .dashboard-date {
    font-size: 10px;
  }

  .dashboard-card {
    min-height: 130px;
    padding: 13px;
  }

  .dashboard-card h3 {
    font-size: 21px;
  }

  .metric-icon {
    width: 34px;
    height: 34px;
    font-size: 15px;
  }

  .dashboard-panel {
    padding: 16px;
  }

  .chart-container {
    height: 250px;
  }
}
</style>