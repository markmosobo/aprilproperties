<template>
    <TheMaster>
        <section class="section dashboard">
          <div class="row">
    
                <!-- Top Selling -->
                <div class="col-12">
                  <div class="card top-selling overflow-auto">
    
                    <div class="filter">
                      <!--                       <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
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
                      <h5 class="card-title">All Values<span>| Esteemed values at April Properties</span></h5>
                      <p class="card-text">
                         <div class="row">
                          <div class="col d-flex">
                   
                            <router-link to="#" custom v-slot="{ href, navigate, isActive }">
                                <a
                                  :href="href"
                                  :class="{ active: isActive }"
                                  class="btn btn-sm btn-primary rounded-pill"
                                  style="background-color: darkgreen; border-color: darkgreen;"
                                  @click="openModal"
                                >
                                  Add Value
                                </a>
                            </router-link>
 
                            </div>
                          <div class="col-auto d-flex justify-content-end">
                          <div class="btn-group" role="group">
                              <button id="btnGroupDrop1" type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-sm btn-primary rounded-pill dropdown-toggle" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ri-add-line"></i>
                              </button>
                              <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                     <a @click="navigateTo('/all-listings' )" class="dropdown-item" href="#"><i class="ri-building-fill mr-2"></i>Properties</a>                                     
                                    <a @click="navigateTo('/all-blogs' )" class="dropdown-item" href="#"><i class="ri-user-fill mr-2"></i>Landlords</a>
                                    <a @click="navigateTo('/pmstenants' )" class="dropdown-item" href="#"><i class="ri-user-fill mr-2"></i>Tenants</a>
                                </div>
                              </div>
                            </div>
                        </div>  
            
                      </p>
    
                      <table id="AllPropertiesTable" class="table table-borderless">
                        <thead>
                          <tr>
                            <th scope="col">Ttile</th>
                            <th scope="col">Description</th>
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
                          <tr v-for="value in values" :key="value.id">
                            <td>{{value.title ?? "N/A"}}</td>
                            <td>{{value.description ?? "N/A"}}</td>
                            <td>
                              <div class="btn-group" role="group">
                                  <button id="btnGroupDrop1" type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-sm btn-primary rounded-pill dropdown-toggle" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  Action
                                  </button>
                                  <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                  <a class="dropdown-item" @click="viewValue(value)" href="#"><i class="ri-eye-fill mr-2"></i>View</a>
                                  <a @click="editValue(value)" class="dropdown-item" href="#"><i class="ri-pencil-fill mr-2"></i>Edit</a>
                                  <a @click="deleteValue(value.id)" class="dropdown-item" href="#"><i class="ri-delete-bin-line mr-2"></i>Delete</a>
                                  </div>
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                      <!--show total tenants-->
                        <div><strong>{{values.length}} Values</strong></div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="viewValueModal" tabindex="-1" aria-labelledby="viewValueModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="viewValueModalLabel">View Value</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p v-if="selectedValue.title">
                              <strong>Title:</strong> {{ selectedValue.title }}
                            </p>
                            <p v-if="selectedValue.description">
                              <strong>Description:</strong> {{ selectedValue.description }}
                            </p>

                            
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Add Value Modal -->
                    <div class="modal fade" id="addValueModal" tabindex="-1" role="dialog" aria-labelledby="addValueModalLabel" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="addValueModalLabel">Add Value</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="closeModal">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <!-- Modal body content -->
                            <div class="modal-body">
                              <p>
                                <strong>Title:*</strong>
                                <input type="text" id="title" name="phone" v-model="form.title" class="form-control">
                                <div class="invalid-feedback" v-if="!form.title">Please enter title!</div>
                              </p> 

                              <p>
                                <strong>Description:</strong>
                                <textarea type="text" id="description" rows="2" name="address" v-model="form.description" class="form-control"/>
                                <div class="invalid-feedback" v-if="!form.description">Please enter description!</div>
                              </p>

                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal" @click="closeModal">Close</button>
                            <!-- Additional buttons or actions -->
                            <button type="button" @click="createValue" class="btn btn-primary" style="background-color: darkgreen; border-color: darkgreen;">Save</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!--Edit Value Modal -->
                    <div class="modal fade" id="EditValueModal" tabindex="-1" aria-labelledby="EditValueModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="EditValueModalLabel">Edit Value</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p>
                                <strong>Title:*</strong>
                                <input type="text" id="edit_title" name="phone" v-model="form.title" class="form-control">
                                <div class="invalid-feedback" v-if="!form.title">Please enter title!</div>
                              </p> 

                              <p>
                                <strong>Description:</strong>
                                <textarea type="text" id="edit_description" rows="2" name="address" v-model="form.description" class="form-control"/>
                                <div class="invalid-feedback" v-if="!form.description">Please enter description!</div>
                              </p>      

                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click.prevent="confirmEditValue">Save changes</button>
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
    
    const toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
    });
    
    window.toast = toast;
    
    export default {
      data(){
        return {
          values: [],
          categories: [],
          user: [],
          addTenantPermission: '',
          editTenantPermission: '',
          deleteTenantPermission: '',
          vacateTenantPermission: '',
          selectedValue: {},

          form: {
            title : '',
            description: '',
          },
          errors: {
            title : '',
            description: '',
          },
          initializing: true
        }
      },
      methods: {
        getPhoto()
        {
            return "/storage/properties/";
        },
        navigateTo(location){
            this.$router.push(location)
        },
        viewValue(value) {
          this.selectedValue = value;

          const modal = new bootstrap.Modal(document.getElementById('viewValueModal'));
          modal.show();
        },
        openModal() {
          //reset form 
          this.form.title = '';
          this.form.description = '';
          //reset error
          this.errors.title = '';
          this.errors.description = '';
          const modal = new bootstrap.Modal(document.getElementById('addValueModal'));
          modal.show();
        },
        closeModal() {
          // $('#addPaymentModal').modal('hide'); // Hide the modal using jQuery
          const modal = bootstrap.Modal.getInstance(document.getElementById('addValueModal'));
          modal.hide();
        },
        createValue() {
          if (this.validateForm()) {        

            this.createValueForm(); 
          }           
        },
        async createValueForm() {
          try {
            
            // Make the API call to create a contact and wait for the response
            const response = await axios.post("/api/values", this.form);
            this.successMessage = 'Value created!';
            this.createdContactId = response.data.value.id;

            // Show success notification
            toast.fire('Success!', 'Value created!', 'success');

            // Register activity after contact creation
            const activityPayload = {
              description: `${this.current_user} added value ID ${this.createdContactId}`,
              user_id: this.current_user_id,
            };

            // Await the activity logging request to ensure it happens after contact creation
            const activityResponse = await axios.post('api/activity', activityPayload);
            console.log(activityResponse);

          } catch (error) {
            console.error(error);

            // Handle the error appropriately
            toast.fire('Error!', error.response?.data?.message || 'An error occurred.', 'error');

          } finally {
            // Hide loading spinner
            this.loading = false;

            // Close the modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('addValueModal'));
            modal.hide();

            // Reset form
            this.form.title = '';
            this.form.description = '';

            // Reload the contact list
            this.loadLists();
          }
        },
        validateForm() {
          let isValid = true;
          if (!this.form.title) {
              isValid = false;
              document.getElementById('title').classList.add('is-invalid');
          } else {
              document.getElementById('title').classList.remove('is-invalid');
          }
          if (!this.form.description) {
              isValid = false;
              document.getElementById('description').classList.add('is-invalid');
          } else {
              document.getElementById('description').classList.remove('is-invalid');
          }
          return isValid;
        },
        editValue(value)
        {
          this.selectedValue = value;
          this.form.title = this.selectedValue.title;
          this.form.description = this.selectedValue.description;

          // Show the modal after fetching data
            const modal = new bootstrap.Modal(document.getElementById('EditValueModal'));
            modal.show();
        },
        confirmEditValue()
        {
          if (this.validateFormChanges()) {        

          this.confirmEditValueChanges(); 
          }    
        },
        validateFormChanges() {
          let isValid = true;
          if (!this.form.edit_title) {
              isValid = false;
              document.getElementById('edit_title').classList.add('is-invalid');
          } else {
              document.getElementById('edit_title').classList.remove('is-invalid');
          }
          if (!this.form.edit_description) {
              isValid = false;
              document.getElementById('edit_description').classList.add('is-invalid');
          } else {
              document.getElementById('edit_description').classList.remove('is-invalid');
          }
          return isValid;
        },
        async confirmEditValueChanges() {
          if (this.selectedValue && this.selectedValue.id) {
            // Implement your logic to edit contact here
            console.log("Editing contact with contact ID:", this.selectedValue.id);
            await this.saveEditValue();

            // Close the modal after 
            const modal = bootstrap.Modal.getInstance(document.getElementById('EditValueModal'));
            modal.hide();
            this.loadLists()
          }
        },
        saveEditValue() {
            return new Promise((resolve, reject) => {
                let payload; // Define payload variable outside the if-else blocks

                  payload = {
                      title: this.form.title,
                      description: this.form.description,
                  };
               

                axios.put("/api/value/" + this.selectedValue.id, payload)
                    .then(response => {
                        console.log(response);
                         toast.fire(
                              'Success!',
                              'Value updated!',
                              'success'
                          );

                         // Register activity after contact edit
                          const activityPayload = {
                            description: `${this.current_user} updated value ID ${this.selectedContact.id}`,
                            user_id: this.current_user_id,
                          };
                          axios.post('api/activity', activityPayload).then((response) => {
                            console.log(response)
                          })

                        resolve(); // Resolve the promise when settleTenant completes successfully
                    })
                    .catch(error => {
                        console.log(error);
                        reject(error); // Reject the promise if there's an error
                    });
            });
        },
        deleteValue(id){
                Swal.fire({
                  title: 'Are you sure?',
                  text: "You won't be able to revert this!",
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#006400',
                  cancelButtonColor: '#FFA500',
                  confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                  if (result.isConfirmed) { 
                  //send request to the server
                  axios.delete('/api/value/'+id).then(() => {
                  toast.fire(
                    'Deleted!',
                    'Value has been deleted.',
                    'success'
                  )

                  // Register activity after contact deletion
                  const activityPayload = {
                    description: `${this.current_user} deleted value ID ${id}`,
                    user_id: this.current_user_id,
                  };
                  axios.post('api/activity', activityPayload).then((response) => {
                    console.log(response)
                  })

                  this.loadLists();
                  }).catch(() => {
                    Swal.fire(
                    'Failed!',
                    'There was something wrong.',
                    'warning'
                  )
                  }); 
                  }else if(result.isDenied) {
                    console.log('cancelled')
                  }
                                   
                })
        },
        getUserPermissions(id) {
          axios.get('api/userpermissions/' + id)
            .then((response) => {
              this.permissions = response.data.permissions;
              console.log(this.permissions)

              // Define the permission id you want to check for
              const requiredAddPermissionId = 6;
              const requiredEditPermissionId = 7;
              const requiredDeletePermissionId = 8;
              const requiredVacatePermissionId = 9;
              const requiredStatus = 1;

              // Check if the user has the required permissions
              const hasAddPermission = this.permissions.some(permission => 
                permission.permission_id === requiredAddPermissionId && permission.status === requiredStatus);

              const hasEditPermission = this.permissions.some(permission => 
                permission.permission_id === requiredEditPermissionId && permission.status === requiredStatus);

              const hasDeletePermission = this.permissions.some(permission => 
                permission.permission_id === requiredDeletePermissionId && permission.status === requiredStatus);

              const hasVacatePermission = this.permissions.some(permission => 
                permission.permission_id === requiredVacatePermissionId && permission.status === requiredStatus);

              if (hasAddPermission) {
                // User has the required permission, allow them to view things
                this.addTenantPermission = true;
                console.log(`User has permission: ${this.addTenantPermission}`);
              } else {
                // User does not have the required permission
                this.addTenantPermission = false;
                console.log('User does not have the required permission');
              }

              if (hasEditPermission) {
                // User has the required permission, allow them to view things
                this.editTenantPermission = true;
                console.log(`User has permission: ${this.editTenantPermission}`);
              } else {
                // User does not have the required permission
                this.editTenantPermission = false;
                console.log('User does not have the required permission');
              }

              if (hasDeletePermission) {
                // User has the required permission, allow them to view things
                this.deleteTenantPermission = true;
                console.log(`User has permission: ${this.deleteTenantPermission}`);
              } else {
                // User does not have the required permission
                this.deleteTenantPermission = false;
                console.log('User does not have the required permission');
              }

              if (hasVacatePermission) {
                // User has the required permission, allow them to view things
                this.vacateTenantPermission = true;
                console.log(`User has permission: ${this.vacateTenantPermission}`);
              } else {
                // User does not have the required permission
                this.vacateTenantPermission = false;
                console.log('User does not have the required permission');
              }

              })
              .catch(error => {
                console.error('Error fetching permissions:', error);
                this.vacateTenantPermission = false;
              });
        },
        loadLists() {
          this.initializing = true; // Start spinner
          axios.get('api/lists')
            .then((response) => {
              this.values = response.data.lists.values;

              // Register activity after contacts visit
              const payload = {
                description: `${this.current_user} visited contacts page`,
                user_id: this.current_user_id,
              };

              axios.post('/api/activity', payload).then((response) => {
                console.log(response)
              })

              setTimeout(() => {
                $("#AllPropertiesTable").DataTable();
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
      components : {
          TheMaster,
      },
      mounted(){
        this.loadLists();
        this.user = localStorage.getItem('user');
        this.user = JSON.parse(this.user);
        this.userId = this.user.id;
        this.getUserPermissions(this.userId);
        this.currentUser = JSON.parse(localStorage.getItem('user')) || {};
        this.current_user_id = this.currentUser.id;
        this.current_user = this.currentUser.first_name + " " + this.currentUser.last_name;

      }
    }
    </script>
    
    
    