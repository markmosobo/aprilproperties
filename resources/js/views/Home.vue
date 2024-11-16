<template>
  <TheMaster>
    <section v-if="user.role_id == 1" class="section dashboard">
      <div class="row">
        <div class="col-lg-12">
          <div class="row">

            <!-- Properties Card -->
            <div @click="goProperties" class="col-xxl-2 col-md-3 col-sm-4 mb-3">
              <div class="card info-card sales-card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title text-success">Properties</h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                      <span style="color: darkgreen;"><i class="bi bi-building"></i></span>
                    </div>
                    <div class="ps-3">
                      <h6>{{ pmsPropertyCount }}</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Properties Card -->

            <!-- Rented Units Card -->
            <div @click="goRentedUnits" class="col-xxl-2 col-md-3 col-sm-4 mb-3">
              <div class="card info-card revenue-card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title text-warning">Rented Units</h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                      <i class="bi bi-house-door" style="color: orange;"></i>
                    </div>
                    <div class="ps-3">
                      <h6>{{ pmsrentedpropertycount }}</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Rented Units Card -->

            <!-- Vacant Units Card -->
            <div @click="goVacantUnits" class="col-xxl-2 col-md-3 col-sm-4 mb-3">
              <div class="card info-card revenue-card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title text-danger">Vacated Units</h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                    <i class="bi bi-box-arrow-right" style="color: darkslategray;"></i>
                    </div>
                    <div class="ps-3">
                      <h6>{{ pmsvacantpropertycount }}</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Vacant Units Card -->

            <!-- Users Card -->
            <div @click="goUsers" class="col-xxl-2 col-md-3 col-sm-4 mb-3">
              <div class="card info-card customers-card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title text-primary">System Users</h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                      <i class="bi bi-people" style="color: blue;"></i>
                    </div>
                    <div class="ps-3">
                      <h6>{{ userscount }}</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Users Card -->

            <!-- Landlords Card -->
            <div @click="goLandlords" class="col-xxl-2 col-md-3 col-sm-4 mb-3">
              <div class="card info-card customers-card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title text-info">Landlords</h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                      <i class="bi bi-person-lines-fill" style="color: teal;"></i>
                    </div>
                    <div class="ps-3">
                      <h6>{{ landlordscount }}</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Landlords Card -->

            <!-- Tenants Card -->
            <div @click="goTenants" class="col-xxl-2 col-md-3 col-sm-4 mb-3">
              <div class="card info-card customers-card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title text-secondary">Tenants</h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                      <!-- Using bi-people for all tenants -->
                      <i class="bi bi-people" style="color: darkslategray;"></i>
                    </div>
                    <div class="ps-3">
                      <h6>{{ tenantscount }}</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Tenants Card -->

            <!-- Reports -->
            <div class="col-8">
              <div class="card">

                <div class="filter">
                  <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <li class="dropdown-header text-start">
                      <h6>Filter</h6>
                    </li>

                    <li><a class="dropdown-item" href="#">This Year</a></li>
                    <li><a class="dropdown-item" href="#">Last Year</a></li>
                    <li><a class="dropdown-item" href="#">All Time</a></li>
                  </ul>
                </div>

                <div class="card-body">
                  <h5 class="card-title">Reports <span> | This Year ({{currentYear}})</span></h5>

                  <!-- Line Chart -->
                  <div>
                    <!-- Line Chart -->
                    <LineChart
                      :chartData="lineChartData"
                      :chartOptions="lineChartOptions"
                    />

                  </div>

                </div>

              </div>
            </div>

            <!-- Right side columns -->
            <div class="col-lg-4">
              <!-- Recent Activity -->
              <div class="card">
                <div class="filter">
                  <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <li class="dropdown-header text-start">
                      <h6>Filter</h6>
                    </li>

                    <li>
                      <router-link to="/todayactivities" custom v-slot="{ href, navigate, isActive }">
                        <a
                            :href="href"
                            :class="{ active: isActive }"
                            class="dropdown-item"
                            @click="navigate"
                        >
                          Today
                        </a>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/monthactivities" custom v-slot="{ href, navigate, isActive }">
                        <a
                            :href="href"
                            :class="{ active: isActive }"
                            class="dropdown-item"
                            @click="navigate"
                        >
                          This Month
                        </a>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/yearactivities" custom v-slot="{ href, navigate, isActive }">
                        <a
                            :href="href"
                            :class="{ active: isActive }"
                            class="dropdown-item"
                            @click="navigate"
                        >
                          This Year
                        </a>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/activities" custom v-slot="{ href, navigate, isActive }">
                        <a
                            :href="href"
                            :class="{ active: isActive }"
                            class="dropdown-item"
                            @click="navigate"
                        >
                          All Time
                        </a>
                      </router-link>
                    </li>
                  </ul>
                </div>

                <div class="card-body">
                  <h5 class="card-title">Recent Activity <span>| User Monitoring</span></h5>

                  <div class="activity">

                   <div v-for="item in dashboardactivities" :key="item.id" class="activity-item d-flex">
                    <div class="activite-label">{{ getRelativeTime(item.created_at) }}</div>
                    <i
                      class="bi bi-circle-fill activity-badge align-self-start"
                      :class="getRandomBadgeClass()"
                    ></i>
                    <div class="activity-content">
                      {{ item.description }}
                    </div>
                  </div>

                  </div>

                </div>
              </div>
              <!-- End Recent Activity -->

            </div>

          </div>
        </div><!-- End Left side columns -->

        

      </div>
    </section>

    <section v-if="user.role_id == 2" class="section dashboard">
      <div class="row">
        <div class="col-lg-12">
          <div class="row">

            <!-- Awaiting Invoicing Card -->
            <div @click="goAwaitingInvoicing" class="col-xxl-2 col-md-3 col-sm-4 mb-3">
              <div class="card info-card sales-card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title text-success">Awaiting Invoicing</h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                      <span style="color: darkgreen;"><i class="bi bi-file-earmark-text" style="color: darkgreen;"></i></span>
                    </div>
                    <div class="ps-3">
                      <h6>{{ awaitingInvoicingCount }}</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Awaiting Invoicing Card -->

            <!-- Awaiting Settling Card -->
            <div @click="goAwaitingSettling" class="col-xxl-2 col-md-3 col-sm-4 mb-3">
              <div class="card info-card revenue-card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title text-warning" style="color: darkorange;">Awaiting Settling</h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                      <i class="bi bi-clipboard" style="color: darkorange;"></i>

                    </div>
                    <div class="ps-3">
                      <h6>{{ awaitingSettlingCount }}</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Awaiting Settling Card -->

            <!-- Settled Invoices Card -->
            <div @click="goSettledInvoices" class="col-xxl-2 col-md-3 col-sm-4 mb-3">
              <div class="card info-card revenue-card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title text-danger">Settled Invoices</h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                      <i class="bi bi-file-earmark-check" style="color: red;"></i>
                    </div>
                    <div class="ps-3">
                      <h6>{{ settledInvoicesCount }}</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Settled Invoices Card -->

            <!-- All Properties Card -->
            <div @click="goProperties" class="col-xxl-2 col-md-3 col-sm-4 mb-3">
              <div class="card info-card sales-card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title text-success">Managed Properties</h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                      <span style="color: darkgreen;"><i class="bi bi-building"></i></span>
                    </div>
                    <div class="ps-3">
                      <h6>{{ pmsPropertyCount }}</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End All Properties Card -->

            <!-- Rented Units Card -->
            <div @click="goRentedUnits" class="col-xxl-2 col-md-3 col-sm-4 mb-3">
              <div class="card info-card revenue-card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title text-warning">Currently Rented Units</h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                      <i class="bi bi-house-door" style="color: orange;"></i>
                    </div>
                    <div class="ps-3">
                      <h6>{{ pmsrentedpropertycount }}</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Rented Units Card -->

            <!-- Vacant Units Card -->
            <div @click="goVacantUnits" class="col-xxl-2 col-md-3 col-sm-4 mb-3">
              <div class="card info-card revenue-card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title text-danger">Currently Vacant Units</h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                      <i class="bi bi-house" style="color: red;"></i>
                    </div>
                    <div class="ps-3">
                      <h6>{{ pmsvacantpropertycount }}</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Vacant Units Card -->

            <!-- Landlords Card -->
            <div @click="goLandlords" class="col-xxl-3 col-md-4 mb-4">
              <div class="card info-card revenue-card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title text-danger">All Landlords <span>| All Time</span></h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                      <i class="bi bi-house" style="color: red;"></i>
                    </div>
                    <div class="ps-3">
                      <h6>{{ landlordscount }}</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Landlords Card -->

            <!-- Tenants Card -->
            <div @click="goTenants" class="col-xxl-3 col-md-4 mb-4">
              <div class="card info-card revenue-card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title text-danger">All Tenants <span>| All Time</span></h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                      <i class="bi bi-house" style="color: red;"></i>
                    </div>
                    <div class="ps-3">
                      <h6>{{ tenantscount }}</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Tenants Card -->

            <!-- Right side columns -->
            <div class="col-lg-4">
              <!-- Recent Activity -->
              <div class="card">
                <div class="filter">
                  <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <li class="dropdown-header text-start">
                      <h6>Filter</h6>
                    </li>

                    <li>
                      <router-link to="/usertodayactivities" custom v-slot="{ href, navigate, isActive }">
                        <a
                            :href="href"
                            :class="{ active: isActive }"
                            class="dropdown-item"
                            @click="navigate"
                        >
                          Today
                        </a>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/usermonthactivities" custom v-slot="{ href, navigate, isActive }">
                        <a
                            :href="href"
                            :class="{ active: isActive }"
                            class="dropdown-item"
                            @click="navigate"
                        >
                          This Month
                        </a>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/useryearactivities" custom v-slot="{ href, navigate, isActive }">
                        <a
                            :href="href"
                            :class="{ active: isActive }"
                            class="dropdown-item"
                            @click="navigate"
                        >
                          This Year
                        </a>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/useractivities" custom v-slot="{ href, navigate, isActive }">
                        <a
                            :href="href"
                            :class="{ active: isActive }"
                            class="dropdown-item"
                            @click="navigate"
                        >
                          All Time
                        </a>
                      </router-link>
                    </li>
                  </ul>
                </div>

                <div class="card-body">
                  <h5 class="card-title">User Activity <span>| My Activities</span></h5>

                  <div class="activity">

                   <div v-for="item in userdashboardactivities" :key="item.id" class="activity-item d-flex">
                    <div class="activite-label">{{ getRelativeTime(item.created_at) }}</div>
                    <i
                      class="bi bi-circle-fill activity-badge align-self-start"
                      :class="getRandomBadgeClass()"
                    ></i>
                    <div class="activity-content">
                      {{ item.description }}
                    </div>
                  </div>

                  </div>

                </div>
              </div>
              <!-- End Recent Activity -->

            </div>            

          </div>
        </div><!-- End Left side columns -->
      </div>
    </section>
  </TheMaster>
</template>

<script>
import TheMaster from '@/components/dashboard/TheMaster.vue';
import axios from 'axios';
import Swal from 'sweetalert2';

const toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 3000
});

window.toast = toast;

import LineChart from '@/components/LineChart.vue';

export default {
  name: 'Home',
  components: {
    TheMaster,
    LineChart
  },
  data() {
    return {
      currentYear: '',
      user: {},
      properties: [],
      openproperties: [],
      closedproperties: [],
      users: [],
      badgeClasses: [
        'text-success',
        'text-danger',
        'text-primary',
        'text-info',
        'text-warning',
        'text-muted',
      ],
      dashboardactivities: [],
      userdashboardactivities: [],
      pmsPropertyCount: 0,
      pmsvacantpropertycount: 0,
      pmsrentedpropertycount: 0,
      userscount: 0,
      landlordscount: 0,
      tenantscount: 0,
      rentingTenantscount: 0,
      vacatedTenantscount: 0,
      awaitingInvoicingCount: 0, // New data property for awaiting invoicing
      awaitingSettlingCount: 0, // New data property for awaiting settling
      settledInvoicesCount: 0, // New data property for settled invoices

      lineChartData: {
        labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'October', 'November', 'December'],
        datasets: [
          {
            label: 'Revenue (KES)',
            data: [1200000, 1900000, 3000000, 5000000, 2500000, 4000000, 1200000, 1900000, 3000000, 5000000, 0, 4000000],
            borderColor: 'rgba(75, 192, 192, 1)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.4,
          },
          {
            label: 'Expenses (KES)',
            data: [1000000, 1500000, 2000000, 3500000, 1500000, 3000000, 1000000, 1500000, 2000000, 3500000, 1500000, 3000000],
            borderColor: 'rgba(255, 99, 132, 1)',
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            tension: 0.4,
          },
        ],
      },
      lineChartOptions: {
        responsive: true,
        plugins: {
          legend: {
            position: 'top',
          },
        },
        scales: {
          y: {
            ticks: {
              // Format the Y-axis ticks to display in millions (e.g., 2M)
              callback: function(value) {
                return (value / 1000000).toFixed(1) + 'M'; // Convert to millions
              },
            },
          },
        },
      },

    };
  },
  methods: {
    navigateTo(location) {
      this.$router.push(location);
    },
    getRandomBadgeClass() {
      // Select a random class from the badgeClasses array
      const randomIndex = Math.floor(Math.random() * this.badgeClasses.length);
      return this.badgeClasses[randomIndex];
    },
    getRelativeTime(createdAt) {
      const currentTime = new Date();
      const activityTime = new Date(createdAt);
      const differenceInSeconds = (currentTime - activityTime) / 1000;

      if (differenceInSeconds < 60) return `${Math.floor(differenceInSeconds)} seconds ago`;
      const differenceInMinutes = differenceInSeconds / 60;
      if (differenceInMinutes < 60) return `${Math.floor(differenceInMinutes)} mins ago`;
      const differenceInHours = differenceInMinutes / 60;
      if (differenceInHours < 24) return `${Math.floor(differenceInHours)} hrs ago`;
      const differenceInDays = differenceInHours / 24;
      if (differenceInDays < 7) return `${Math.floor(differenceInDays)} days ago`;
      const differenceInWeeks = differenceInDays / 7;
      return `${Math.floor(differenceInWeeks)} weeks ago`;
    },
    goAwaitingInvoicing()
    {
      this.$router.push('/awaitinginvoicing')
    },
    goAwaitingSettling()
    {
      this.$router.push('/invoicestosettle')
    },
    goSettledInvoices()
    {
      this.$router.push('/settledinvoices')
    },
    goProperties()
    {
      this.$router.push('/managedproperties')
    },
    goUsers()
    {
      this.$router.push('/all-users')
    },
    goLandlords()
    {
      this.$router.push('/pmslandlords')
    },
    goTenants()
    {
      this.$router.push('/pmstenants')
    },
    goRentingTenants()
    {
      this.$router.push('/pmsrentingtenants')
    },
    goVacatedTenants()
    {
      this.$router.push('/pmsvacatedtenants')
    },
    goRentedUnits()
    {
      this.$router.push('/rentedunits')
    },
    goVacantUnits()
    {
      this.$router.push('/vacantunits')
    },
    getCurrentYear()
    {
      this.currentYear = new Date().getFullYear();
    },
    loadLists() {
      axios.get('api/lists').then(response => {
        const data = response.data.lists;
        this.properties = data.properties;
        this.openproperties = data.openproperties;
        this.closedproperties = data.closedproperties;
        this.users = data.users;
        this.pmsPropertyCount = data.pmspropertycount;
        this.pmsvacantpropertycount = data.pmsvacantpropertycount;
        this.pmsrentedpropertycount = data.pmsrentedpropertycount;
        this.userscount = data.userscount;
        this.landlordscount = data.landlordscount;
        this.tenantscount = data.tenantscount;
        this.vacatedTenantscount = data.vacatedtenantscount;
        this.rentingTenantscount = data.rentingtenantscount;
        this.awaitingInvoicingCount = data.allawaitinginvoicing.length; // Fetch new data
        this.awaitingSettlingCount = data.invoicestosettle.length; // Fetch new data
        this.settledInvoicesCount = data.settledinvoices.length; // Fetch new data

        this.lineChartData.labels = data.revenueMonths; // Array of months
        this.lineChartData.datasets[0].data = data.monthlyRevenue; // Array of revenue data
        this.lineChartData.datasets[1].data = data.monthlyExpenses; // Array of expenses data

        // Register activity on dashboard visit
        const payload = {
          description: `${this.current_user} visited dashboard page`,
          user_id: this.current_user_id,
        };

        axios.post('/api/activity', payload).then((response) => {
          console.log(response)
        })

      });
    },
    getReports()
    {
      axios.get('api/reports').then(response => {
        this.januaryrevenue = response.data.januaryrevenue;
        this.februaryyearrevenue = response.data.februaryyearrevenue;
        this.marchyearrevenue = response.data.marchyearrevenue;
        this.aprilyearrevenue = response.data.aprilyearrevenue;
        this.mayyearrevenue = response.data.mayyearrevenue;
        this.juneyearrevenue = response.data.juneyearrevenue;
        this.julyyearrevenue = response.data.julyyearrevenue;
        this.augustyearrevenue = response.data.augustyearrevenue;
        this.septemberyearrevenue = response.data.septemberyearrevenue;
        this.octoberyearrevenue = response.data.octoberyearrevenue;
        this.novemberyearrevenue = response.data.novemberyearrevenue;
        this.decemberyearrevenue = response.data.decemberyearrevenue;
        console.log(response)
        

      });
    },
    getActivities()
    {
      axios.get('api/dashboardactivities').then(response => {
        this.dashboardactivities = response.data.dashboardactivities
        console.log(response)
        

      });
    },
    getUserActivities()
    {
      axios.get('api/userdashboardactivities/'+this.current_user_id).then(response => {
        this.userdashboardactivities = response.data.userdashboardactivities
        console.log(response)
        

      });
    }
  },
  mounted() {
    this.user = JSON.parse(localStorage.getItem('user')) || {};
    this.currentUser = JSON.parse(localStorage.getItem('user')) || {};
    this.current_user_id = this.currentUser.id;
    this.current_user = this.currentUser.first_name + " " + this.currentUser.last_name;
    this.loadLists();
    this.getReports();
    this.getActivities();
    this.getUserActivities();
    this.getCurrentYear();
  }
};
</script>

<style scoped>
.card {
  transition: transform 0.2s;
}

.card:hover {
  transform: scale(1.02);
}

.bg-light {
  background-color: rgba(255, 255, 255, 0.8);
}
</style>
