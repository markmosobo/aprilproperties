<template>
    <TheMaster>
    <section class="section profile">
      <div class="row">
        <div class="col-xl-4">

          <div class="card">
            <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
              <!-- <img :src="getPhoto() + user.image" class="rounded-circle" alt="Profile" /> -->

              <h2>{{user.first_name}} {{user.last_name}}</h2>
              <h3 v-if="user.role_id == '1'">Administrator</h3>
              <h3 v-if="user.role_id == '2'">Agent</h3>
              <p>since <strong>{{format_date(user.created_at)}}</strong></p>
              <!--               <div class="social-links mt-2">
                <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
                <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
              </div> -->
            </div>
          </div>

        </div>

        <div class="col-xl-8">

          <div class="card">
            <div class="card-body pt-3">
              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered">

                <li class="nav-item">
                  <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Overview</button>
                </li>

<!--                 <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit Profile</button>
                </li>

                <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-settings">Settings</button>
                </li>

                <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password">Change Password</button>
                </li> -->

              </ul>
              <div class="tab-content pt-2">

                <div class="tab-pane fade show active profile-overview" id="profile-overview">

                  <h5 class="card-title">User Details</h5>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label ">Name</div>
                    <div class="col-lg-9 col-md-8">{{user.first_name}} {{user.last_name}}</div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Email</div>
                    <div class="col-lg-9 col-md-8">{{user.email}}</div>
                  </div>

                  <div v-if="user.phone" class="row">
                    <div class="col-lg-3 col-md-4 label">Phone</div>
                    <div class="col-lg-9 col-md-8">{{user.phone}}</div>
                  </div>

<!--                   <div class="row">
                    <div class="col-lg-3 col-md-4 label">Role</div>
                    <div v-if="user.role_id == 1" class="col-lg-9 col-md-8">Administrator</div>
                    <div v-if="user.role_id == 2" class="col-lg-9 col-md-8">Agent</div>
                  </div> -->
<!-- 
                  <h5 class="card-title">Description</h5>
                  <p class="small fst-italic">{{product.description}}</p> -->

                </div>

                <div class="row mb-3">
                  <div class="bg-light clearfix">
                      <button type="button" @click="goToUsers" class="btn btn-sm btn-success float-right rounded-pill">Back</button>
                  </div>  
                </div>
              </div><!-- End Bordered Tabs -->

            </div>
          </div>

        </div>
      </div>
  </section>
    </TheMaster>
    
 
 
    <!--  actual form -->
 </template>

 <script>
 import TheMaster from "@/components/dashboard/TheMaster.vue";
import axios from 'axios';
import moment from 'moment';

export default {
    data() {
        return {
            user: []
        }
    },
    components: {
        TheMaster

    },
    methods: 
    {
      async getUser() {
        try {
          // Retrieve user data
          const response = await axios.get(`/api/user/${this.$route.params.id}`);
          this.user = response.data.user;
          this.viewedUserId = this.user.id;
          console.log("user", this.user);

          // Register activity after successfully retrieving the user
          const payload = {
            description: `${this.current_user} viewed user ID ${this.viewedUserId}`,
            user_id: this.current_user_id
          };

          // Await activity logging request
          const activityResponse = await axios.post('/api/activity', payload);
          console.log(activityResponse);

        } catch (error) {
          console.error("Error retrieving user or logging activity:", error);
        }
      },

      goToUsers()
      {
        this.$router.push('/all-users')
      },
      getPhoto()
      {
        return "/storage/users/";
      },
      format_date(date)
      {
        return moment(date).format("MMM D YYYY");
      }
    },
    mounted()
    {
       this.getUser();
       this.currentUser = JSON.parse(localStorage.getItem('user')) || {};
       this.current_user_id = this.currentUser.id;
       this.current_user = this.currentUser.first_name + " " + this.currentUser.last_name;
       console.log(this.currentUser)
    }


};

</script>