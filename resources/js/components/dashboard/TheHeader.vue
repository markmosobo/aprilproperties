<template>
    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">
  
      <div class="d-flex align-items-center justify-content-between">
        <a href="#" class="logo d-flex align-items-center">
          <img src="@/assets/img/apex-logo.png" alt="">
        </a>
        <i class="bi bi-list toggle-sidebar-btn" @click="handleSidebar"></i>
        <span class="d-none d-lg-block" style="color: darkgreen;">APRIL PROPERTIES</span>

      </div><!-- End Logo -->
  
      <div class="search-bar">
        <form @submit.prevent="performSearch" class="search-form d-flex align-items-center">
          <input
            v-model="query"
            type="text"
            name="query"
            placeholder="Search"
            title="Enter search keyword"
          />
          <button type="submit" title="Search">
            <i class="bi bi-search"></i>
          </button>
        </form>
      </div>



      <!-- End Search Bar -->
  
      <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center">
  

          <!-- <li class="nav-item dropdown">
            <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-bell"></i>
              <span class="badge bg-danger badge-number">{{ notificationCount }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
              <li class="dropdown-header">
                You have {{ notificationCount }} new notifications
              </li>
              <li><hr class="dropdown-divider"></li>

              <li class="notification-item" v-for="(notification, index) in notifications" :key="index">
                <i class="bi bi-exclamation-circle text-warning"></i>
                <div>
                  <h4>{{ notification.title }}</h4>
                  <p>{{ notification.message }}</p>
                  <p>{{ notification.time }}</p>
                </div>
              </li>

              <li><hr class="dropdown-divider"></li>
              <li class="dropdown-footer">
                <a href="#">Show all notifications</a>
              </li>
            </ul>
          </li> -->


  
          <li class="nav-item dropdown pe-3">
  
            <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
              <!-- <img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle"> -->
              <i class="bi bi-person-fill"></i>
              <span class="d-none d-md-block dropdown-toggle ps-2">{{user.first_name}} {{user.last_name}}</span>
            </a><!-- End Profile Image Icon -->
  
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
              <li class="dropdown-header">
                <h6>{{user.first_name}} {{user.last_name}}</h6>
                <span v-if="user.role_id == 1">Admin</span>
                <span v-else>Agent</span>
              </li>
              <li>
                <hr class="dropdown-divider">
              </li>
  
              <li>
                <router-link to="/profile" custom v-slot="{ href, navigate, isActive }">
                  <a 
                  class="dropdown-item d-flex align-items-center"
                  :href="href"
                  :class="{ active: isActive }" 
                  @click="navigate"
                  >
                  <i class="bi bi-person"></i>
                  <span>My Profile</span>
                </a>
                </router-link>
              </li>
              <li>
                <hr class="dropdown-divider">
              </li>
  
              <li>
                <hr class="dropdown-divider">
              </li>
  
              <li>
                <a @click.prevent="logout" class="dropdown-item d-flex align-items-center" href="#">
                  <i class="bi bi-box-arrow-right"></i>
                  <span>Sign Out</span>
                </a>
              </li>
  
            </ul><!-- End Profile Dropdown Items -->
          </li><!-- End Profile Nav -->
  
        </ul>
      </nav>
      <!-- End Icons Navigation -->
  
    </header><!-- End Header -->

    <!-- Search Results Modal -->
    <div
      class="modal fade"
      id="searchResultsModal"
      tabindex="-1"
      aria-labelledby="searchResultsModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="searchResultsModalLabel">Search Results</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div v-if="searchResults.length > 0">
              <ul>
                <li v-for="(item, index) in searchResults" :key="index">
                  <strong>{{ item.table }}</strong>:
                  <ul>
                    <li v-for="(value, key) in item.result" :key="key">
                      <span v-if="value">{{ key }}: {{ value }}</span>
                    </li>
                  </ul>
                </li>
              </ul>
            </div>
            <div v-else>
              <p>No results found for "{{ query }}".</p>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script>
import axios from 'axios';

  export default {
    name: 'TheHeader',
    data(){
      return {
        user: [],
        query: "",
        searchResults: [],
        idleTimeout: null,
        idleTime: 600000, // 10 minutes in milliseconds
        notificationCount: 2
      }
    },
      methods: {
      handleSidebar() {
        if (document.body.classList.contains("toggle-sidebar")) {
          document.body.classList.remove("toggle-sidebar");
        } else {
          document.body.classList.add("toggle-sidebar");
        }
      },
      async performSearch() {
      if (!this.query.trim()) {
        this.searchResults = [];
        return;
      }

      try {
        const response = await axios.post('/api/universalsearch', { query: this.query });
        this.searchResults = response.data || [];
        
        // Show the modal when results are fetched
        const modal = new bootstrap.Modal(document.getElementById('searchResultsModal'));
        modal.show();
      } catch (error) {
        console.error("Search error:", error);
        this.searchResults = [];
      }
    },
    startIdleTimer() {
      this.clearIdleTimer();
      this.idleTimeout = setTimeout(this.handleIdle, this.idleTime);
    },
    clearIdleTimer() {
      if (this.idleTimeout) {
        clearTimeout(this.idleTimeout);
        this.idleTimeout = null;
      }
    },
    handleIdle() {
    // Register activity after time elapse
    const payload = {
        description: `${this.current_user} autologged out by system`,
        user_id: this.current_user_id,
      };

      axios.post('/api/activity', payload).then((response) => {
        console.log(response)
      })      
      this.logout(); // Call the logout function
    },
    resetIdleTimer() {
      this.startIdleTimer();
    },
    addActivityListeners() {
      window.addEventListener("mousemove", this.resetIdleTimer);
      window.addEventListener("keydown", this.resetIdleTimer);
      window.addEventListener("click", this.resetIdleTimer);
    },
    removeActivityListeners() {
      window.removeEventListener("mousemove", this.resetIdleTimer);
      window.removeEventListener("keydown", this.resetIdleTimer);
      window.removeEventListener("click", this.resetIdleTimer);
    },
    logout() {
      // Get the user from localStorage before logging out
      const user = JSON.parse(localStorage.getItem('user'));
      console.log("Logged-in User before logout:", user);
      this.current_user = user.first_name + " " + user.last_name;
      this.current_user_id = user.id;


      // Register activity on user logout
      const payload = {
        description: `${this.current_user} logged out`,
        user_id: this.current_user_id,
      };

      axios.post('/api/activity', payload).then((response) => {
        console.log(response)
      })

      // Make the logout request
      axios.get('api/logout')
        .then((response) => {
          // Remove user from localStorage after logging out
          localStorage.removeItem('user');
          console.log(response);

          // Redirect to login page
          this.$router.push('/login');
        })
        .catch((error) => {
          console.log(error);
        });
    }
  
      // loadLists(){
      //   axios.get('api/lists').then((response) => {
      //       this.displaymessages = response.data.lists.displaymessages
      //       console.log("messages",this.displaymessages)
      //   }).catch((error) => {
      //       console.log(error)
      //   })
      // },
    },
    beforeDestroy() {
      this.clearIdleTimer();
      this.removeActivityListeners();
    },
    mounted(){ 
      this.startIdleTimer();
      this.addActivityListeners();
      this.user = JSON.parse(localStorage.getItem('user'));
      // this.loadLists();
      this.currentUser = JSON.parse(localStorage.getItem('user')) || {};
      this.current_user_id = this.currentUser.id;
      this.current_user = this.currentUser.first_name + " " + this.currentUser.last_name;

    }
    
  }
  </script>
  
  
  