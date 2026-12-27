<template>
    <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <router-link to="/dashboard" custom v-slot="{ href, navigate, isActive }">
                  <a
                    :href="href"
                    :class="{ active: isActive }"
                    class="nav-link"
                    @click="navigate"
                  >
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
        </router-link>
      </li>
      <li>
        <router-link to="/contactus" custom v-slot="{ href, navigate, isActive }">
          <a
            :href="href"
            :class="{ active: isActive }"
            class="nav-link"
            @click="navigate"
          >
            <i class="bi bi-person-lines-fill"></i>
            <span>Contact Info</span>
          </a>
        </router-link>
      </li>

      <li>
        <router-link to="/payments" custom v-slot="{ href, navigate, isActive }">
          <a
            :href="href"
            :class="{ active: isActive }"
            class="nav-link"
            @click="navigate"
          >
            <i class="bi bi-credit-card-fill"></i>
            <span>Payment Info</span>
          </a>
        </router-link>
      </li>
      <!-- End Dashboard Nav -->

      <li v-show="user.role_id == 1 || user.role_id == 2" class="nav-heading">Property Management</li>
      <li v-show="user.role_id == 1" class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#users-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-people"></i><span>Manage Users</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="users-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <router-link to="/all-users" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>All Users</span>
              </a>
            </router-link>
          </li>  
          <li>
            <router-link to="/roles" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>Roles</span>
              </a>
            </router-link>
          </li>
          <li>
            <router-link to="/permissions" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>Permissions</span>
              </a>
            </router-link>
          </li>                          
        </ul>
      </li>
      <li v-show="user.role_id == 1 || user.role_id == 2" class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#land-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-people"></i><span>Manage Landlords</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="land-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          
          <li>
              <router-link to="/pmslandlords" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
                <i class="bi bi-circle"></i><span>All Landlords</span>
                </a>
              </router-link>
          </li>

        </ul>
      </li>
      <!-- End Icons Nav -->

      <li v-show="user.role_id == 1 || user.role_id == 2" class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#icons-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-building"></i><span>Manage Properties</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="icons-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
              <router-link to="/managedproperties" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
                <i class="bi bi-circle"></i><span>All Properties</span>
                </a>
              </router-link>
          </li>
          <li>
              <router-link to="/rentedunits" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
                <i class="bi bi-circle"></i><span>Rented Units</span>
                </a>
              </router-link>
          </li>
          <li>
              <router-link to="/vacantunits" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
                <i class="bi bi-circle"></i><span>Vacant Units</span>
                </a>
              </router-link>
          </li>
        </ul>
      </li>
      <!-- End Icons Nav -->


      <li v-show="user.role_id == 1 || user.role_id == 2" class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tenants-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-people"></i><span>Manage Tenants</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tenants-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <router-link to="/pmstenants" custom v-slot="{ href, navigate, isActive }">
              <a
                :href="href"
                :class="{ active: isActive }"
                class="nav-link"
                @click="navigate"
              >          
              <i class="bi bi-circle"></i><span>All Tenants</span>
            </a>
            </router-link>
          </li>
          <!-- <li>
            <router-link to="/pmsrentingtenants" custom v-slot="{ href, navigate, isActive }">
              <a
                :href="href"
                :class="{ active: isActive }"
                class="nav-link"
                @click="navigate"
              >          
              <i class="bi bi-circle"></i><span>Renting Tenants</span>
            </a>
            </router-link>
          </li>
          <li>
            <router-link to="/pmsvacatedtenants" custom v-slot="{ href, navigate, isActive }">
              <a
                :href="href"
                :class="{ active: isActive }"
                class="nav-link"
                @click="navigate"
              >          
              <i class="bi bi-circle"></i><span>Vacated Tenants</span>
            </a>
            </router-link>
          </li> -->

        </ul>
      </li><!-- End Tenants Nav -->

      <li v-show="user.role_id == 1 || user.role_id == 2" class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#expenses-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-coin"></i><span>Manage Expenses</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="expenses-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <router-link to="/pmsexpenses" custom v-slot="{ href, navigate, isActive }">
              <a
                :href="href"
                :class="{ active: isActive }"
                class="nav-link"
                @click="navigate"
              >          
              <i class="bi bi-circle"></i><span>All Expenses</span>
            </a>
            </router-link>
          </li>
        </ul>
      </li>
      <!-- End Expenses Nav -->

      <li v-show="user.role_id == 1 || user.role_id == 2" class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#invoices-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-file-earmark-text"></i><span>Manage Invoices</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="invoices-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <router-link to="/awaitinginvoicing" custom v-slot="{ href, navigate, isActive }">
              <a
                :href="href"
                :class="{ active: isActive }"
                class="nav-link"
                @click="navigate"
              >          
              <i class="bi bi-circle"></i><span>Draft Invoices</span>
            </a>
            </router-link>
          </li>
         <li>
            <router-link to="/invoicestosettle" custom v-slot="{ href, navigate, isActive }">
              <a
                :href="href"
                :class="{ active: isActive }"
                class="nav-link"
                @click="navigate"
              >          
              <i class="bi bi-circle"></i><span>Issued Invoices</span>
            </a>
            </router-link>
          </li> 
         <li>
            <router-link to="/settledinvoices" custom v-slot="{ href, navigate, isActive }">
              <a
                :href="href"
                :class="{ active: isActive }"
                class="nav-link"
                @click="navigate"
              >          
              <i class="bi bi-circle"></i><span>Settled Invoices</span>
            </a>
            </router-link>
          </li>    
        </ul>
      </li>

      <!-- Property Reports -->
      <li v-show="user.role_id == 1 || user.role_id == 2"
          class="nav-heading">
        Property Reports
      </li>

      <!-- <li v-show="user.role_id == 1 || user.role_id == 2"
          class="nav-item">

        <router-link to="/monthlyrentstatement"
                    custom
                    v-slot="{ href, navigate, isActive }">
          <a
            :href="href"
            :class="{ active: isActive }"
            class="nav-link"
            @click="navigate"
          >
            <i class="bi bi-file-earmark-spreadsheet"></i>
            <span>Monthly Rent Statement</span>
          </a>
        </router-link>

      </li> -->

      <!-- <li v-show="user.role_id == 1 || user.role_id == 2" class="nav-heading">Website Management</li>
      <li v-show="user.role_id == 3" class="nav-heading">Profile Management</li>

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#listing-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-building"></i><span>Manage Listings</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="listing-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          
          <li>
              <router-link to="/all-listings" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
                <i class="bi bi-circle"></i><span>All Listings</span>
                </a>
              </router-link>
          </li>
        </ul>
      </li>

      <li v-show="user.role_id == 1 || user.role_id == 2" class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#blogs-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-chat"></i><span>Manage Blogs</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="blogs-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          
          <li>
              <router-link to="/all-blogs" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
                <i class="bi bi-circle"></i><span>All Blogs</span>
                </a>
              </router-link>
          </li>
        </ul>
      </li>

      <li v-show="user.role_id == 1" class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#users-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-people"></i><span>Manage Users</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="users-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <router-link to="/all-users" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>All Users</span>
              </a>
            </router-link>
          </li>  
          <li>
            <router-link to="/roles" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>Roles</span>
              </a>
            </router-link>
          </li>
          <li>
            <router-link to="/permissions" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>Permissions</span>
              </a>
            </router-link>
          </li>                          
        </ul>
      </li>
      <li v-show="user.role_id == 1 || user.role_id == 2" class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#sms-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-people"></i><span>Manage About Info</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="sms-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <router-link to="/all-abouts" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>About Us Info</span>
              </a>
            </router-link>
            </li>  
          <li>
            <router-link to="/contactus" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>Contact Info</span>
              </a>
            </router-link>
            </li>
            <li>
            <router-link to="/payments" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>Payment Info</span>
              </a>
            </router-link>
            </li>  
            <li>
            <router-link to="/all-history" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>History</span>
              </a>
            </router-link>
            </li>  
            <li>
            <router-link to="/all-testimonials" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>Testimonials</span>
              </a>
            </router-link>
            </li>  
            <li>
            <router-link to="/all-team" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>Our Team</span>
              </a>
            </router-link>
            </li>  
            <li>
            <router-link to="/all-missions" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>Mission & Vision</span>
              </a>
            </router-link>
            </li>    
            <li>
            <router-link to="/all-values" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>Our Values</span>
              </a>
            </router-link>
            </li>    
            <li>
            <router-link to="/all-awards" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>Awards</span>
              </a>
            </router-link>
            </li> 
            <li>
            <router-link to="/all-partners" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>Partnerships</span>
              </a>
            </router-link>
            </li>      
            <li>
            <router-link to="/all-faqs" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
              <i class="bi bi-circle"></i><span>FAQs</span>
              </a>
            </router-link>
            </li>                       
        </ul>
      </li>

      <li v-show="user.role_id == 1 || user.role_id == 2" class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#message-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-chat"></i><span>Manage Messages</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="message-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          
          <li>
              <router-link to="/all-contact-messages" custom v-slot="{ href, navigate, isActive }">
                <a
                  :href="href"
                  :class="{ active: isActive }"
                  class="nav-link"
                  @click="navigate"
                >
                <i class="bi bi-circle"></i><span>All Messages</span>
                </a>
              </router-link>
          </li>
        </ul>
      </li>

      <li class="nav-item">
        <router-link to="/itsupport" custom v-slot="{ href, navigate, isActive }">
          <a
            :href="href"
            class="nav-link"
            @click="navigate"
          >
          <i class="bi bi-headset"></i>
          <span>IT Support</span>
        </a>
        </router-link>
      </li> -->

    </ul>

  </aside><!-- End Sidebar-->
</template>

<script>
export default {
  name: 'TheSidebar',
  data(){
    return {
      user: []
    }
  },
  mounted(){
    this.user = localStorage.getItem('user');
    this.user = JSON.parse(this.user);
  }
  
}
</script>

<style scoped>

</style>
