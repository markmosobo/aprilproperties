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
                <!-- All Permissions <span>| User rights and privileges</span> -->
              </h5>
              <p class="card-text">
                <router-link to="#" custom v-slot="{ href, navigate, isActive }">
                  <a
                    :href="href"
                    :class="{ active: isActive }"
                    class="btn btn-sm btn-success rounded-pill"
                    @click="addPermission"
                  >
                    Add Permission
                  </a>
                </router-link>
              </p>

              <table id="AllPermissionsTable" class="table table-borderless">
                <thead>
                  <tr>
                    <!-- <th scope="col">Preview</th> -->
                    <th scope="col">Code</th>
                    <th scope="col">Name</th>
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
                  <tr v-for="permission in permissions" :key="permission.id">
                    <td>{{ permission.code }}</td>
                    <td>{{ permission.name ?? 'N/A' }}</td>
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
                          <!--        <a @click="navigateTo('/viewuser/' + user.id)" class="dropdown-item" href="#">
                            <i class="ri-eye-fill mr-2"></i> View
                          </a> -->
                          <a @click="editPermission(permission)" class="dropdown-item" href="#">
                            <i class="ri-pencil-fill mr-2"></i> Edit
                          </a>
                          <a v-if="permission.id > 21" @click="deletePermission(permission.id)" class="dropdown-item" href="#">
                            <i class="ri-delete-bin-line mr-2"></i> Delete
                          </a>
                        </div>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>

            </div>

            <!--Add Permission Modal -->
            <div class="modal fade" id="addPermissionModal" tabindex="-1" aria-labelledby="addPermissionModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="addPermissionModalLabel">Add Permission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <p>
                      <strong>Code:</strong>
                      <input type="text" id="add_code" name="add_code" v-model="form.add_code" class="form-control">
                      <div class="invalid-feedback" v-if="!form.add_code">Please enter code!</div>
                      <strong>Name:</strong>
                      <input type="text" id="add_name" name="name" v-model="form.add_name" class="form-control">
                      <div class="invalid-feedback" v-if="!form.add_name">Please enter name!</div>
                      <div class="row">
        
                      </div>
                    </p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click="savePermission">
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

            <!--Edit Permission Modal -->
            <div class="modal fade" id="editPermissionModal" tabindex="-1" aria-labelledby="editPermissionModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="editPermissionModalLabel">Edit Permission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <p>
                      <strong>Code:</strong>
                      <input type="text" id="code" name="code" v-model="form.code" class="form-control">
                      <div class="invalid-feedback" v-if="!form.code">Please enter code!</div>
                      <strong>Name:</strong>
                      <input type="text" id="name" name="name" v-model="form.name" class="form-control">
                      <div class="invalid-feedback" v-if="!form.name">Please enter name!</div>
                      <div class="row">
        
                      </div>
                    </p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click="confirmPermissions">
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
      permissions: [],
      user: [],
      form: {
        code: '',
        name: '',
        add_code: '',
        add_name: ''
      },
      permissionUser: '',
      permissions: [],
      assignAllChecked: false,
      loading: false,
      initializing: true
    }
  },
  methods: {
    format_date(value) {
      if (value) {
        return moment(String(value)).format('DD/MM/YYYY')
        
      }
    },
    navigateTo(location) {
      this.$router.push(location)
    },
    addPermission()
    {
      // Show the modal 
      const modal = new bootstrap.Modal(document.getElementById('addPermissionModal'));
      modal.show();
    },
    savePermission() {
      if (this.validateForm()) {        

        this.savePermissionData(); 
      }           
    },
    validateForm() {
      let isValid = true;
      if (!this.form.add_code) {
          isValid = false;
          document.getElementById('add_code').classList.add('is-invalid');
      } else {
          document.getElementById('add_code').classList.remove('is-invalid');
      }
      if (!this.form.add_name) {
          isValid = false;
          document.getElementById('add_name').classList.add('is-invalid');
      } else {
          document.getElementById('add_name').classList.remove('is-invalid');
      }
      return isValid;
    },
    async savePermissionData() {
      try {
        this.loading = true;

        // Define payload for permission creation
        const payload = {
          code: this.form.add_code,
          name: this.form.add_name,
        };

        // Await the permission creation request
        const response = await axios.post("/api/save-permission", payload);
        console.log(response);

        // Set createdPermissionId after receiving response
        this.createdPermissionId = response.data.permission.id;
        this.loading = false;

        // Show success notification
        toast.fire('Success!', 'Permission added!', 'success');

        // Register activity after permission creation
        const activityPayload = {
          description: `${this.current_user} added a new permission ID ${this.createdPermissionId}`,
          user_id: this.current_user_id,
        };

        // Await activity logging request
        const activityResponse = await axios.post('api/activity', activityPayload);
        console.log(activityResponse);

        // Close the modal after adding permission
        const modal = bootstrap.Modal.getInstance(document.getElementById('addPermissionModal'));
        modal.hide();

        // Reload permission lists
        this.loadLists();

      } catch (error) {
        // Log the error and handle it appropriately
        console.error("Error:", error);
        Swal.fire(
          'Error!',
          error.response?.data?.message || 'An error occurred while adding the permission.',
          'error'
        );
      } finally {
        this.loading = false; // Ensure loading is disabled in case of any error
      }
    },
    editPermission(permission)
    {
      this.selectedPermission = permission;
      this.form.code = this.selectedPermission.code;
      this.form.name = this.selectedPermission.name;
      console.log(this.form.code)
      // Show the modal after fetching data
      const modal = new bootstrap.Modal(document.getElementById('editPermissionModal'));
      modal.show();
    },
    confirmPermissions() {
      if (this.validateFormChanges()) {        

        this.confirmPermissionsChanges(); 
      }           
    },
    async confirmPermissionsChanges() {
      if (this.selectedPermission && this.selectedPermission.id) {
        // Implement your logic to invoice the tenant here
        console.log("Editing permission ID:", this.selectedPermission.id);
        await this.saveEditPermission();

        // Close the modal after invoicing
        const modal = bootstrap.Modal.getInstance(document.getElementById('editPermissionModal'));
        modal.hide();
        this.loadLists();
      }
    },
    validateFormChanges() {
      let isValid = true;
      if (!this.form.code) {
          isValid = false;
          document.getElementById('code').classList.add('is-invalid');
      } else {
          document.getElementById('code').classList.remove('is-invalid');
      }
      if (!this.form.name) {
          isValid = false;
          document.getElementById('name').classList.add('is-invalid');
      } else {
          document.getElementById('name').classList.remove('is-invalid');
      }
      return isValid;
    },
    saveEditPermission() {
        return new Promise((resolve, reject) => {
            let payload; // Define payload variable outside the if-else blocks

              payload = {
                  code: this.form.code,
                  name: this.form.name,
              };
           

            axios.put("/api/edit-permission/" + this.selectedPermission.id, payload)
                .then(response => {
                    console.log(response);
                     toast.fire(
                          'Success!',
                          'Permission updated!',
                          'success'
                      );

                     // Register activity after permission edit
                      const payload = {
                        description: `${this.current_user} updated permission ID ${this.selectedPermission.id}`,
                        user_id: this.current_user_id,
                      };

                      axios.post('api/activity', payload).then((response) => {
                        console.log(response)
                      })

                    resolve(); // Resolve the promise when settleTenant completes successfully
                })
                .catch(error => {
                    console.log(error);
                    reject(error); // Reject the promise if there's an error
                });
            this.loadLists();    
        });
    },
    deletePermission(id) {
      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#006400',
        cancelButtonColor: '#FFA500',
        confirmButtonText: 'Yes, delete!'
      }).then((result) => {
        if (result.isConfirmed) {
          // Send request to delete user
          axios.delete('/api/permission/' + id)
            .then(() => {
              toast.fire(
                'Deleted!',
                'Permission has been deleted.',
                'success'
              );

              // Register activity after permission edit
              const payload = {
                description: `${this.current_user} deleted permission ID ${id}`,
                user_id: this.current_user_id,
              };

              axios.post('api/activity', payload).then((response) => {
                console.log(response)
              })

              this.loadLists();
            })
            .catch(() => {
              Swal.fire(
                'Failed!',
                'There was something wrong.',
                'warning'
              );
            });
        } else if (result.isDenied) {
          console.log('Cancelled')
        }
      });
    },
    loadLists() {
      this.initializing = true; // Start spinner
      axios.get('api/lists')
        .then((response) => {
          this.users = response.data.lists.users;
          this.permissions = response.data.lists.permissions;

          // Register activity after permissions visit
          const payload = {
            description: `${this.current_user} visited permissions page`,
            user_id: this.current_user_id,
          };

          axios.post('/api/activity', payload).then((response) => {
            console.log(response)
          })

          setTimeout(() => {
            $("#AllPermissionsTable").DataTable();
          }, 10);
        })
        .catch((error) => {
          console.error('Error fetching user list:', error);
        })
        .finally(() => {
          this.initializing = false; // Stop spinner
        });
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
