<template>
  <TheMaster>
    <section class="section dashboard">
      <div class="row">
        <!-- Top Selling -->
        <div class="col-12">
          <div class="card top-selling overflow-auto">
            <div class="filter">
              <!-- <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
              <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                <li class="dropdown-header text-start">
                  <h6>Filter</h6>
                </li>
                <li><a class="dropdown-item" href="#">Today</a></li>
                <li><a class="dropdown-item" href="#">This Month</a></li>
                <li><a class="dropdown-item" href="#">This Year</a></li>
              </ul> -->
            </div>

            <div class="card-body pb-0">
              <h5 class="card-title">
                <!-- System Users <span>| All Users</span> -->
              </h5>
              <p class="card-text">
                <!-- <router-link to="/add-user" custom v-slot="{ href, navigate, isActive }"> -->
                  <a
                    :href="href"
                    :class="{ active: isActive }"
                    class="btn btn-sm btn-success rounded-pill"
                    @click="addUser()"
                  >
                    Add User
                  </a>
                <!-- </router-link> -->
              </p>

              <table id="AllUsersTable" class="table table-borderless">
                <thead>
                  <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Role</th>
                    <th scope="col">Status</th>
                    <th scope="col">Registered On</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <!-- Spinner shown while data is initializing -->
                <tbody v-if="initializing">
                  <tr>
                    <td colspan="7" class="text-center">
                      <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                      </div>
                    </td>
                  </tr>
                </tbody>
                <tbody v-else>
                  <tr v-for="user in users" :key="user.id">
                    <td>{{ user.first_name }} {{ user.last_name }}</td>
                    <td>{{ user.email }}</td>
                    <td>{{ user.phone ?? 'N/A' }}</td>
                    <td>{{ user.role['name'] }}</td>
                    <td>
                      <span v-if="user.status == 0" class="badge bg-warning text-dark">
                        <i class="bi bi-exclamation-triangle me-1"></i> Pending
                      </span>
                      <span v-else-if="user.status == 1" class="badge bg-success">
                        <i class="bi bi-check-circle me-1"></i> Active
                      </span>
                      <span v-else class="badge bg-light text-dark">
                        <i class="bi bi-star me-1"></i> Inactive
                      </span>
                    </td>
                    <td>{{ format_date(user.created_at) }}</td>
                    <td>
                      <div class="btn-group" role="group">
                        <button
                          id="btnGroupDrop1"
                          type="button"
                          class="btn btn-sm btn-success rounded-pill dropdown-toggle"
                          data-toggle="dropdown"
                          data-bs-toggle="dropdown"
                          aria-haspopup="true"
                          aria-expanded="false"
                        >
                          Action
                        </button>
                        <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                          <a @click="viewUser(user)" class="dropdown-item" href="#">
                            <i class="ri-eye-fill mr-2"></i> View
                          </a>
                          <a @click="navigateTo('/viewuseractivity/' + user.id)" class="dropdown-item" href="#">
                            <i class="ri-eye-fill mr-2"></i> View Activity
                          </a>                          
                          <a @click="resetPassword(user.id)" class="dropdown-item" href="#">
                            <i class="ri-lock-fill mr-2"></i> Reset Password
                          </a>
                          <a @click="generatePermissions(user.id)" class="dropdown-item" href="#">
                            <i class="ri-user-settings-fill mr-2"></i> Generate Permissions
                          </a>
                          <a @click="setPermissions(user)" class="dropdown-item" href="#">
                            <i class="ri-user-settings-fill mr-2"></i> Set Permissions
                          </a>
                          <a v-if="user.status == 2" @click="activateUser(user.id)" class="dropdown-item" href="#">
                            <i class="ri-eye-close-fill mr-2"></i> Activate
                          </a>
                          <a v-if="user.status == 1" @click="deactivateUser(user.id)" class="dropdown-item" href="#">
                            <i class="ri-refresh-fill mr-2"></i> Deactivate
                          </a>
                          <a @click="deleteUser(user.id)" class="dropdown-item" href="#">
                            <i class="ri-delete-bin-line mr-2"></i> Delete
                          </a>
                        </div>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>

            </div>

            <!-- Modal -->
            <div class="modal fade" id="viewUserModal" tabindex="-1" aria-labelledby="viewUserModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="viewUserModalLabel">View User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p v-if="selectedUser.first_name">
                              <strong>Full Name:</strong> {{ selectedUser.first_name }} {{ selectedUser.last_name }}
                              <span v-if="selectedUser.status == 0" class="badge bg-warning text-dark">
                                <i class="bi bi-exclamation-triangle me-1"></i> Pending
                              </span>
                              <span v-else-if="selectedUser.status == 1" class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i> Active
                              </span>
                              <span v-else class="badge bg-light text-dark">
                                <i class="bi bi-star me-1"></i> Inactive
                              </span>
                            </p>
                            <p v-if="selectedUser.phone">
                              <strong>Phone Number:</strong> {{ selectedUser.phone }}
                            </p>
                            <p v-if="selectedUser.email">
                              <strong>Email Address:</strong> {{ selectedUser.email }}
                            </p>
                            <p v-if="selectedUser.role_id == 1">
                              <strong>Role:</strong> Administrator
                            </p>
                            <p v-else-if="selectedUser.role_id == 2">
                              <strong>Role:</strong> Staff
                            </p>
                            <p v-else>
                              <strong>Role:</strong> User
                            </p>
                            <p>added on {{ format_date(selectedUser.created_at) }}</p>

                            
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                </div>

            <!-- Modal -->
            <div class="modal fade" id="invoiceTenantModal" tabindex="-1" aria-labelledby="invoiceTenantModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="invoiceTenantModalLabel">Set Permissions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <p>#{{ permissionUser.first_name }} {{ permissionUser.last_name }}</p>
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="assignAllCheck" v-model="assignAllChecked" @change="toggleAllPermissions">
                      <label class="form-check-label" for="assignAllCheck">Assign All Rights & Privileges</label>
                    </div>
                    <p>
                      <strong>Rights & Privileges:</strong>
                      <div class="row">
                        <div v-for="permission in permissions" :key="permission.id" class="col-sm-4">
                          <div class="form-check">
                            <input type="checkbox" class="form-check-input" :id="'permission_' + permission.id" v-model="permission.status" :checked="permission.status === 1">
                            <label class="form-check-label" :for="'permission_' + permission.id">{{ permission.permission.name }}</label>
                          </div>
                        </div>
                      </div>
                    </p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click="confirmSetPermissions">
                      <span v-if="loading">
                        <i class="fa fa-spinner fa-spin"></i> Saving...
                      </span>
                      <span v-else>
                        Save changes
                      </span>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!--Add User Modal -->
            <div class="modal fade" id="AddUserModal" tabindex="-1" aria-labelledby="AddUserModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="AddUserModalLabel">Add User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
 
                            <div class="row m-auto p-auto justify-content- g-3 needs-validation" novalidate="" autocomplete="off">

                                <div class="row mb-3"></div>
                                <div class="form-group row">
                                  <input
                                      type="hidden"
                                      id="user_id"
                                      name="user_id"
                                      value="1"
                                      class="form-control"
                                  />
                                    <div class="col-sm-6">
                                      <label for="inputPassword" class="form-label">First Name*</label>
                                      <div class="col-sm-12">
                                        <input
                                            type="text"
                                            placeholder="First Name"
                                            id="first_name"
                                            name="first_name"
                                            v-model="form.first_name"
                                            class="form-control"
                                            required=""
                                        />
                                        <div class="invalid-feedback" v-if="!form.first_name">Please enter first name!</div>
                                      </div>
                                  </div>
                                  <div class="col-sm-6">
                                      <label for="inputPassword" class="form-label">Last Name</label>
                                      <div class="col-sm-12">
                                        <input
                                            type="text"
                                            placeholder="Last Name"
                                            id="last_name"
                                            name="last_name"
                                            v-model="form.last_name"
                                            class="form-control"
                                            required=""
                                        />
                                        <div class="invalid-feedback" v-if="!form.last_name">Please enter last name!</div>
                                      </div>
                                  </div>

                                </div>
                                <div class="row mb-3"></div>
                                <div class="form-group row">
                                  <div class="col-sm-6">
                                      <label for="inputPassword" class="form-label">Email Address</label>
                                      <div class="col-sm-12">
                                        <input
                                            type="text"
                                            placeholder="Email Address"
                                            id="email"
                                            name="email"
                                            v-model="form.email"
                                            class="form-control"
                                            required=""
                                        />
                                        <div class="invalid-feedback" v-if="!form.email">Please enter email address!</div>
                                      </div>
                                  </div>
                                  <div class="col-sm-6">
                                      <label for="validationCustom04" class="form-label"
                                      >Role</label
                                      >
                                      <div class="col-sm-12">
                                        <select name="role" v-model="form.role_id" class="form-select" id="role">
                                            <option value="0" selected>Select Role</option>
                                            <option v-for="role in roles" :value="role.id"
                                            :selected="role.id == form.role_id" :key="role.id">{{ role.name}}</option>

                                        </select>

                                        <div class="invalid-feedback" v-if="!form.role_id">Please select role!</div>
                                      </div>
                                  </div>

                                </div>
                                <div class="row mb-3"></div>
                                <div class="form-group row">
                                  <div class="col-sm-6">
                                      <label for="inputPassword" class="form-label">Phone Number</label>
                                      <div class="col-sm-12">
                                        <input
                                            type="text"
                                            placeholder="Phone Number"
                                            id="phone_number"
                                            name="phone_number"
                                            v-model="form.phone_number"
                                            class="form-control"
                                            required=""
                                        />
                                        <div class="invalid-feedback" v-if="!form.phone_number">Please enter phone number!</div>
                                      </div>
                                  </div>

                                </div>

                            </div>

                              <p class="mt-3">Users should change it after first time login. The default password is: <strong>aprilproperties</strong></p>


                            

                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click.prevent="submit()">Save changes</button>
                          </div>
                        </div>
                      </div>
            </div>

          </div>
        </div><!-- End Top Selling -->

      </div>
    </section>
  </TheMaster>
</template>

<script>
import TheMaster from "@/components/dashboard/TheMaster.vue";
import axios from "axios";
import Swal from 'sweetalert2';
import "jquery/dist/jquery.min.js";
import "datatables.net-dt/js/dataTables.dataTables";
import "datatables.net-dt/css/jquery.dataTables.min.css";
import $ from "jquery";
import moment from 'moment';

const toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 3000
});

window.toast = toast;

export default {
  components: {
    TheMaster,
  },
  data() {
    return {
      users: [],
      roles: [],
      user: [],
      form: {
        first_name: '',
        last_name: '',
        email: '',
        phone_number: '',
        role_id: '',
        title: '',
        password: 'password'
        
      },
      permissionUser: '',
      selectedUser: [],
      permissions: [],
      assignAllChecked: false,
      loading: false,
      initializing: true
    }
  },
  methods: {
    viewUser(user)
    {
      this.selectedUser = user;
      // Show the modal after fetching data
      const modal = new bootstrap.Modal(document.getElementById('viewUserModal'));
      modal.show();
    },
   addUser()
    {
      // Show the modal after fetching data
      const modal = new bootstrap.Modal(document.getElementById('AddUserModal'));
      modal.show();
    },
    validateForm() {
          let isValid = true;
          if (!this.form.first_name) {
              isValid = false;
              document.getElementById('first_name').classList.add('is-invalid');
          } else {
              document.getElementById('first_name').classList.remove('is-invalid');
          }
          if (!this.form.last_name) {
              isValid = false;
              document.getElementById('last_name').classList.add('is-invalid');
          } else {
              document.getElementById('last_name').classList.remove('is-invalid');
          }
          if (!this.form.phone_number) {
              isValid = false;
              document.getElementById('phone_number').classList.add('is-invalid');
          } else {
              document.getElementById('phone_number').classList.remove('is-invalid');
          }
          if (!this.form.email) {
              isValid = false;
              document.getElementById('email').classList.add('is-invalid');
          } else {
              document.getElementById('email').classList.remove('is-invalid');
          }
          if (!this.form.role_id) {
              isValid = false;
              document.getElementById('role').classList.add('is-invalid');
          } else {
              document.getElementById('role').classList.remove('is-invalid');
          }
          return isValid;
       },
       async submit() {
           if (this.validateForm()) {
             try {
               // Create user request
               const userResponse = await axios.post("api/users", this.form);
               console.log(userResponse);
               
               // Store created user ID
              //  this.createdUserId = userResponse.data.user.id;

               // Show success notification
               toast.fire('Success!', 'User added!', 'success');

               // Register activity after user creation
              //  const payload = {
              //    description: `${this.current_user} added a new user ID ${this.createdUserId}`,
              //    user_id: this.current_user_id
              //  };

               // Await the activity logging request
              //  const activityResponse = await axios.post("api/activity", payload);
              //  console.log(activityResponse);

               // Close the modal after submit
               const modal = bootstrap.Modal.getInstance(document.getElementById('AddUserModal'));
                modal.hide();
                this.form = '';
                this.loadLists();
             } catch (error) {
               console.error(error);

               // Handle error based on the request that failed
               Swal.fire(
                 'Error!',
                 error.response?.data?.message || 'An error occurred',
                 'error'
               );
             }
           }
         },
    format_date(value) {
      if (value) {
        return moment(String(value)).format('DD/MM/YYYY')
        
      }
    },
    getPhoto() {
      return "users/";
    },
    navigateTo(location) {
      this.$router.push(location)
    },
    generatePermissions(id) {
      axios.post(`api/generate-permissions/${id}`)
        .then((response) => {
          console.log(response);

          // Show success notification
          toast.fire('Success!', 'Permissions generated!', 'success');

          // Register activity after generating user permissions
          const payload = {
            description: `${this.current_user} generated permissions for user ID ${id}`,
            user_id: this.current_user_id
          };

          // Log activity
          axios.post('api/activity', payload)
            .then((kcse) => {
              console.log(kcse);
            })
            .catch((error) => {
              console.error("Activity logging error:", error);
            });
        })
        .catch((error) => {
          console.error(error);

          // Handle the error correctly with error.response
          Swal.fire(
            'Error!',
            error.response?.data?.message || 'An error occurred while generating permissions.',
            'error'
          );
        });
    },
    async setPermissions(user) {
      try {
        this.permissionUser = user;

        // Fetch user permissions asynchronously
        await this.getUserPermissions();

        // Show the modal after fetching data
        const modal = new bootstrap.Modal(document.getElementById('invoiceTenantModal'));
        modal.show();
      } catch (error) {
        console.error("Error fetching user permissions:", error);
      }
    },
    async getUserPermissions() {
      try {
        const response = await axios.get('/api/userpermissions/' + this.permissionUser.id);
        this.permissions = response.data.permissions;
        console.log("Permissions", this.permissions);

        if (response.data?.userpermissions?.length > 0) {
          // Handle logic if permissions are found
        } else {
          console.log("No permissions found for the user.");
        }
      } catch (error) {
        console.error("Error fetching user permissions:", error);
        throw error; // Propagate the error upwards
      }
    },
    async confirmSetPermissions() {
      if (this.permissionUser && this.permissionUser.id) {
        try {
          // Set permissions for the user
          await this.settingPermissions();

          // Display success message
          toast.fire(
            'Success!',
            'Permissions saved!',
            'success'
          );

          // Register activity after user permissions set
           const payload = {
             description: `${this.current_user} set permissions for user ID ${this.permissionUser.id}`,
             user_id: this.current_user_id
           };
           axios.post('api/activity', payload).then((response) => {
            console.log(response)
           })

          // Close the modal after saving permissions
          const modal = bootstrap.Modal.getInstance(document.getElementById('invoiceTenantModal'));
          modal.hide();

          // Reload user list or update as needed
          this.loadLists();
        } catch (error) {
          console.error("Error setting permissions:", error);
        }
      }
    },
    settingPermissions() {
      return new Promise((resolve, reject) => {
        this.loading = true;

        // Format permissions for API request
        const formattedPermissions = this.permissions.map(permission => ({
          id: permission.id,
          status: permission.status,
          user_id: this.permissionUser.id,
          permission_id: permission.permission.id
        }));

        // Send API request to update permissions
        axios.post(`api/update-permissions/${this.permissionUser.id}`, {
            permissions: formattedPermissions
          })
          .then(response => {
            this.loading = false;
            resolve(); // Resolve the promise when permissions are updated
          })
          .catch(error => {
            this.loading = false;
            console.error("Error updating permissions:", error);
            reject(error); // Reject the promise if there's an error
          });
      });
    },
    resetPassword(id) {
      axios.put('api/resetpassword/' + id)
        .then(() => {
          toast.fire(
            'Successful',
            'Password has been reset',
            'success'
          );

          // Register activity after user password reset
           const payload = {
             description: `${this.current_user} reset password for user ID ${id}`,
             user_id: this.current_user_id
           };
           axios.post('api/activity', payload).then((response) => {
            console.log(response)
           })

          this.loadLists();
        })
        .catch(() => {
          console.log('error')
        });
    },
    activateUser(id) {
      axios.put('api/activateuser/' + id)
        .then(() => {
          toast.fire(
            'Successful',
            'User has been activated',
            'success'
          );

          // Register activity after user account activation
           const payload = {
             description: `${this.current_user} activated the login account for user ID ${id}`,
             user_id: this.current_user_id
           };
           axios.post('api/activity', payload).then((response) => {
            console.log(response)
           })

          this.loadLists();
        })
        .catch(() => {
          console.log('error')
        });
    },
    deactivateUser(id) {
      axios.put('api/deactivateuser/' + id)
        .then(() => {
          toast.fire(
            'Successful',
            'User has been deactivated',
            'success'
          );

          // Register activity after user account deactivation
           const payload = {
             description: `${this.current_user} deactivated the login account for user ID ${id}`,
             user_id: this.current_user_id
           };
           axios.post('api/activity', payload).then((response) => {
            console.log(response)
           })

          this.loadLists();
        })
        .catch(() => {
          console.log('error')
        });
    },
    deleteUser(id) {
      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete!'
      }).then((result) => {
        if (result.isConfirmed) {
          // Send request to delete user
          axios.delete('/api/user/' + id)
            .then(() => {
              toast.fire(
                'Deleted!',
                'User has been deleted.',
                'success'
              );
              this.loadLists();
            })
            .catch(() => {
              Swal.fire(
                'Failed!',
                'There was something wrong.',
                'warning'
              );
            });

            // Register activity after user deletion
             const payload = {
               description: `${this.current_user} deleted user ID ${id}`,
               user_id: this.current_user_id
             };
             axios.post('api/activity', payload).then((response) => {
              console.log(response)
             })

        } else if (result.isDenied) {
          console.log('Cancelled')
        }
      });
    },
    loadLists() {
      this.initializing = true; // Start spinner
      axios.get('api/lists/users')
        .then((response) => {
          this.users = response.data.users;
          this.roles = response.data.roles;
          this.allPermissions = response.data.permissions;
          // Register activity after user visit
          const payload = {
            description: `${this.current_user} visited users page`,
            user_id: this.current_user_id,
          };

          axios.post('/api/activity', payload).then((response) => {
            console.log(response)
          })

          setTimeout(() => {
            $("#AllUsersTable").DataTable();
          }, 10);
        })
        .catch((error) => {
          console.error('Error fetching user list:', error);
        })
        .finally(() => {
          this.initializing = false; // Stop spinner
        });
    },
    toggleAllPermissions() {
      this.permissions.forEach(permission => {
        permission.status = this.assignAllChecked;
      });
    },
  },
  watch: {
    permissions: {
      handler() {
        this.assignAllChecked = this.permissions.every(permission => permission.status);
      },
      deep: true
    }
  },
  mounted() {
    this.loadLists();
    this.user = localStorage.getItem('user');
    this.user = JSON.parse(this.user);
    this.currentUser = JSON.parse(localStorage.getItem('user')) || {};
    this.current_user_id = this.currentUser.id;
    this.current_user = this.currentUser.first_name + " " + this.currentUser.last_name;
  }
}
</script>
