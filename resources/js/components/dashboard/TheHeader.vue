<template>
    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-centre d-flex align-items-center">
  
      <div class="d-flex align-items-center justify-content-between">
        <a href="#" class="logo d-flex align-items-center">
          <img src="@/assets/img/apex-logo.png" alt="">
        </a>
        <i class="bi bi-list toggle-sidebar-btn" @click="handleSidebar"></i>
        <span class="d-none d-lg-block" style="color: darkgoldenrod;">BOS PROPERTIES</span>

      </div><!-- End Logo -->
  
      <div class="search-bar">
<!--         <form class="search-form d-flex align-items-center" method="POST" action="#">
          <input type="text" name="query" placeholder="Search" title="Enter search keyword">
          <button type="submit" title="Search"><i class="bi bi-search"></i></button>
        </form> -->
      </div>
      <!-- End Search Bar -->
  
      <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center">
  

  

  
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
      </nav><!-- End Icons Navigation -->
  
    </header><!-- End Header -->
  </template>
  
  <script>
import axios from 'axios';

  export default {
    name: 'TheHeader',
    data(){
      return {
        user: [],
        // displaymessages: []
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
      logout(){
        axios.get('api/logout').then((response) => {
          localStorage.removeItem('user');
          console.log(response)
          this.$router.push('/login')
        }).catch((error) => {
          console.log(error)
        })
      },
      // loadLists(){
      //   axios.get('api/lists').then((response) => {
      //       this.displaymessages = response.data.lists.displaymessages
      //       console.log("messages",this.displaymessages)
      //   }).catch((error) => {
      //       console.log(error)
      //   })
      // },
    },
    mounted(){ 
      this.user = JSON.parse(localStorage.getItem('user'));
      // this.loadLists();

    }
    
  }
  </script>
  
  
  