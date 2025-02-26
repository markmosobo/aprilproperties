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
                      <h5 class="card-title">All Partners<span> | Partners working with April Properties</span></h5>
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
                                  Add Partner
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
                            <th scope="col">Preview</th>
                            <th scope="col">Name</th>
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
                          <tr v-for="item in partners" :key="item.id">
                            <th scope="row"><a href="#">
                              <img :src="getPhoto() + item.image" />
                            </a></th>
                            <td>{{item.name ?? "N/A"}}</td>
                            <td>{{item.description ?? "N/A"}}</td>
                            <td>
                              <div class="btn-group" role="group">
                                  <button id="btnGroupDrop1" type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-sm btn-primary rounded-pill dropdown-toggle" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  Action
                                  </button>
                                  <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                  <a class="dropdown-item" @click="viewPartner(item)" href="#"><i class="ri-eye-fill mr-2"></i>View</a>
                                  <a @click="editPartner(item)" class="dropdown-item" href="#"><i class="ri-pencil-fill mr-2"></i>Edit</a>
                                  <a @click="deletePartner(item.id)" class="dropdown-item" href="#"><i class="ri-delete-bin-line mr-2"></i>Delete</a>
                                  </div>
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                      <!--show total tenants-->
                        <div><strong>{{partners.length}} Partnerships</strong></div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="viewPartnerModal" tabindex="-1" aria-labelledby="viewPartnerModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="viewValueModalLabel">View Partner</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p v-if="selectedPartner.name">
                              <strong>Name:</strong> {{ selectedPartner.name }}
                            </p>
                            <p v-if="selectedPartner.description">
                              <strong>Description:</strong> {{ selectedPartner.description }}
                            </p>

                            
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Add Partner Modal -->
                    <div class="modal fade" id="addPartnerModal" tabindex="-1" role="dialog" aria-labelledby="addPartnerModalLabel" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="addPartnerModalLabel">Add Partner</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="closeModal">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <!-- Modal body content -->
                            <div class="modal-body">
                              <p>
                                <strong>Name:*</strong>
                                <input type="text" id="name" name="phone" v-model="form.name" class="form-control">
                                <div class="invalid-feedback" v-if="!form.name">Please enter name!</div>
                              </p> 

                              <p>
                                <strong>Description:</strong>
                                <textarea type="text" id="description" rows="2" name="address" v-model="form.description" class="form-control"/>
                                <div class="invalid-feedback" v-if="!form.description">Please enter description!</div>
                              </p>

                              <p>
                                <strong>Add Image:</strong>
                                <input type="file" @change="onChangePhoto" name="image" id="wizard-picture" class="form-control">
                                <div v-if="errors.image" class="text-danger">{{ errors.image }}</div>
                              </p>

                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal" @click="closeModal">Close</button>
                            <!-- Additional buttons or actions -->
                            <button type="button" @click="createPartner" class="btn btn-primary" style="background-color: darkgreen; border-color: darkgreen;">Save</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!--Edit Value Modal -->
                    <div class="modal fade" id="EditPartnerModal" tabindex="-1" aria-labelledby="EditPartnerModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="EditValueModalLabel">Edit Partner</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p>
                                <strong>Name:*</strong>
                                <input type="text" id="edit_name" name="phone" v-model="form.name" class="form-control">
                                <div class="invalid-feedback" v-if="!form.name">Please enter name!</div>
                              </p> 

                              <p>
                                <strong>Description:</strong>
                                <textarea type="text" id="edit_description" rows="2" name="address" v-model="form.description" class="form-control"/>
                                <div class="invalid-feedback" v-if="!form.description">Please enter description!</div>
                              </p>   
                              
                              <p>
                                <strong>Add Image:</strong>
                                <input type="file" @change="onChangePhoto" name="image" id="wizard-picture" class="form-control">
                                <div v-if="errors.image" class="text-danger">{{ errors.image }}</div>
                              </p>

                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click.prevent="confirmEditPartner">Save changes</button>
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
          partners: [],
          categories: [],
          user: [],
          addTenantPermission: '',
          editTenantPermission: '',
          deleteTenantPermission: '',
          vacateTenantPermission: '',
          selectedPartner: {},

          form: {
            name : '',
            image: '',
            description: '',
          },
          errors: {
            name : '',
            description: '',
          },
          initializing: true
        }
      },
      methods: {
        onChangePhoto(e) {
         console.log('loadings');
         let file = e.target.files[0];
         console.log(file)
         let reader = new FileReader();
         reader.onloadend = (file) => {
            // console.log('RESULT', reader.result)
            this.form.image = reader.result;
         }
         reader.readAsDataURL(file);
       },
        getPhoto()
        {
            return "/storage/partners/";
        },
        navigateTo(location){
            this.$router.push(location)
        },
        viewPartner(value) {
          this.selectedPartner = value;

          const modal = new bootstrap.Modal(document.getElementById('viewPartnerModal'));
          modal.show();
        },
        openModal() {
          //reset form 
          this.form.name = '';
          this.form.description = '';
          //reset error
          this.errors.name = '';
          this.errors.description = '';
          const modal = new bootstrap.Modal(document.getElementById('addPartnerModal'));
          modal.show();
        },
        closeModal() {
          const modal = bootstrap.Modal.getInstance(document.getElementById('addPartnerModal'));
          modal.hide();
        },
        createPartner() {
          if (this.validateForm()) {        

            this.createValueForm(); 
          }           
        },
        async createValueForm() {
          try {
            
            // Make the API call to create a contact and wait for the response
            const response = await axios.post("/api/partners", this.form);
            this.successMessage = 'Value created!';
            this.createdContactId = response.data.partner.id;

            // Show success notification
            toast.fire('Success!', 'Partner created!', 'success');

            // Register activity after contact creation
            const activityPayload = {
              description: `${this.current_user} added partner ID ${this.createdContactId}`,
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
            const modal = bootstrap.Modal.getInstance(document.getElementById('addPartnerModal'));
            modal.hide();

            // Reset form
            this.form.name = '';
            this.form.description = '';

            // Reload the contact list
            this.loadLists();
          }
        },
        validateForm() {
          let isValid = true;
          if (!this.form.name) {
              isValid = false;
              document.getElementById('name').classList.add('is-invalid');
          } else {
              document.getElementById('name').classList.remove('is-invalid');
          }
          if (!this.form.description) {
              isValid = false;
              document.getElementById('description').classList.add('is-invalid');
          } else {
              document.getElementById('description').classList.remove('is-invalid');
          }
          return isValid;
        },
        editPartner(item)
        {
          this.selectedPartner = item;
          this.form.name = this.selectedPartner.name;
          this.form.description = this.selectedPartner.description;

          // Show the modal after fetching data
            const modal = new bootstrap.Modal(document.getElementById('EditPartnerModal'));
            modal.show();
        },
        confirmEditPartner()
        {
          if (this.validateFormChanges()) {        

          this.confirmEditPartnerChanges(); 
          }    
        },
        validateFormChanges() {
          let isValid = true;
          if (!this.form.name) {
              isValid = false;
              document.getElementById('edit_name').classList.add('is-invalid');
          } else {
              document.getElementById('edit_name').classList.remove('is-invalid');
          }
          if (!this.form.description) {
              isValid = false;
              document.getElementById('edit_description').classList.add('is-invalid');
          } else {
              document.getElementById('edit_description').classList.remove('is-invalid');
          }
          return isValid;
        },
        async confirmEditPartnerChanges() {
          if (this.selectedPartner && this.selectedPartner.id) {
            // Implement your logic to edit contact here
            console.log("Editing contact with contact ID:", this.selectedPartner.id);
            await this.saveEditPartner();

            // Close the modal after 
            const modal = bootstrap.Modal.getInstance(document.getElementById('EditPartnerModal'));
            modal.hide();
            this.loadLists()
          }
        },
        saveEditPartner() {
            return new Promise((resolve, reject) => {
                let payload; // Define payload variable outside the if-else blocks

                  payload = {
                      name: this.form.name,
                      description: this.form.description,
                  };
               

                axios.put("/api/partner/" + this.selectedPartner.id, payload)
                    .then(response => {
                        console.log(response);
                         toast.fire(
                              'Success!',
                              'Partner updated!',
                              'success'
                          );

                         // Register activity after contact edit
                          const activityPayload = {
                            description: `${this.current_user} updated partner ID ${this.selectedPartner.id}`,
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
        deletedPartner(id){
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
                  axios.delete('/api/partner/'+id).then(() => {
                  toast.fire(
                    'Deleted!',
                    'Partner has been deleted.',
                    'success'
                  )

                  // Register activity after contact deletion
                  const activityPayload = {
                    description: `${this.current_user} deleted partner ID ${id}`,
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
              this.partners = response.data.lists.partners;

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
    
    
    