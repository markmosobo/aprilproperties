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
                      <h5 class="card-title">All Team<span> | Team members</span></h5>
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
                                  Add Member
                                </a>
                            </router-link>
 
                            </div>
                          <div class="col-auto d-flex justify-content-end">
                          <div class="btn-group" role="group">
                              <button id="btnGroupDrop1" type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-sm btn-primary rounded-pill dropdown-toggle" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ri-add-line"></i>
                              </button>
                              <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                     <a @click="navigateTo('/all-listings' )" class="dropdown-item" href="#"><i class="ri-building-fill mr-2"></i>Listings</a>                                     
                                    <a @click="navigateTo('/all-team' )" class="dropdown-item" href="#"><i class="ri-user-fill mr-2"></i>Team</a>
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
                            <th scope="col">Full Name</th>
                            <th scope="col">Phone No.</th>
                            <th scope="col">Email Address</th>
                            <th scope="col">Status</th>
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
                          <tr v-for="member in team" :key="member.id">
                            <th scope="row"><a href="#">
                              <img :src="getPhoto() + member.image" />
                            </a></th>
                            <td>{{member.first_name ?? "N/A"}} {{member.last_name ?? "N/A"}}</td>
                            <td>{{member.phone_number ?? "N/A"}}</td>
                            <td>{{member.email_address ?? "N/A"}}</td>
                            <td>
                              <span v-if="member.status == 0" class="badge bg-warning text-dark">
                                <i class="bi bi-exclamation-triangle me-1"></i> Pending
                              </span>
                              <span v-else-if="member.status == 1" class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i> Active (Website)
                              </span>
                              <span v-else class="badge bg-light text-dark">
                                <i class="bi bi-star me-1"></i> Inactive (Website)
                              </span>
                            </td>
                            <td>
                              <div class="btn-group" role="group">
                                  <button id="btnGroupDrop1" type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-sm btn-primary rounded-pill dropdown-toggle" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  Action
                                  </button>
                                  <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                  <a class="dropdown-item" @click="viewMember(member)" href="#"><i class="ri-eye-fill mr-2"></i>View</a>
                                  <a @click="editMember(member)" class="dropdown-item" href="#"><i class="ri-pencil-fill mr-2"></i>Edit</a>
                                  <a v-if="member.id !== 1" @click="deleteMember(member.id)" class="dropdown-item" href="#"><i class="ri-delete-bin-line mr-2"></i>Delete</a>
                                  </div>
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                      <!--show total tenants-->
                        <div><strong>{{team.length}} Members</strong></div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="viewMemberModal" tabindex="-1" aria-labelledby="viewMemberModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="viewMemberModalLabel">View Member</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p v-if="selectedMember.first_name">
                              <strong>Full Name:</strong> {{ selectedMember.first_name }} {{ selectedMember.last_name }} 
                            </p>
                            <p v-if="selectedMember.phone_number">
                              <strong>Phone Number:</strong> {{ selectedMember.phone_number }}
                            </p>
                            <p v-if="selectedMember.email_address">
                              <strong>Email Address:</strong> {{selectedMember.email_address}}
                            </p>
                            <p v-if="selectedMember.description">
                              <strong>Description:</strong> {{ selectedMember.description }}
                            </p>
                            
                            <p v-if="selectedMember.biography">
                              <strong>Biography:</strong> {{ selectedMember.biography }}
                            </p>

                           
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Add Team Modal -->
                    <div class="modal fade" id="addMemberModal" tabindex="-1" role="dialog" aria-labelledby="addMemberModalLabel" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="addMemberModalLabel">Add Member</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="closeModal">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <!-- Modal body content -->
                            <div class="modal-body">
                              <p>
                                <strong>First Name:</strong>
                                <input type="text" name="first_name" v-model="form.first_name" class="form-control">
                                <div v-if="errors.first_name" class="text-danger">{{ errors.first_name }}</div>
                              </p> 
                              <p>
                                <strong>Last Name:</strong>
                                <input type="text" name="last_name" v-model="form.last_name" class="form-control">
                                <div v-if="errors.last_name" class="text-danger">{{ errors.last_name }}</div>
                              </p> 

                              <p>
                                <strong>Phone Number:</strong>
                                <input type="text" name="phone_number" v-model="form.phone_number" class="form-control">
                                <div v-if="errors.phone_number" class="text-danger">{{ errors.phone_number }}</div>
                              </p>

                              <p>
                                <strong>Email Address:</strong>
                                <input type="text" name="email_address" v-model="form.email_address" class="form-control">
                                <div v-if="errors.email_address" class="text-danger">{{ errors.email_address }}</div>
                              </p>

                              <p>
                                <strong>Job Description:</strong>
                                <input type="text" name="description" v-model="form.description" class="form-control">
                                <div v-if="errors.description" class="text-danger">{{ errors.description }}</div>
                              </p>

                              <p>
                                <strong>Biography:</strong>
                                <input type="text" name="biography" v-model="form.biography" class="form-control">
                                <div v-if="errors.biography" class="text-danger">{{ errors.biography }}</div>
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
                            <button type="button" @click="createMember" class="btn btn-primary" style="background-color: darkgreen; border-color: darkgreen;">Save</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!--Edit Member Modal -->
                    <div class="modal fade" id="EditMemberModal" tabindex="-1" aria-labelledby="EditMemberModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="EditPaymentModalLabel">Edit Member</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p>
                                <strong>First Name:</strong>
                                <input type="text" name="first_name" v-model="form.first_name" class="form-control">
                                <div v-if="errors.first_name" class="text-danger">{{ errors.first_name }}</div>
                              </p> 
                              <p>
                                <strong>Last Name:</strong>
                                <input type="text" name="last_name" v-model="form.last_name" class="form-control">
                                <div v-if="errors.last_name" class="text-danger">{{ errors.last_name }}</div>
                              </p> 

                              <p>
                                <strong>Phone Number:</strong>
                                <input type="text" name="phone_number" v-model="form.phone_number" class="form-control">
                                <div v-if="errors.phone_number" class="text-danger">{{ errors.phone_number }}</div>
                              </p>

                              <p>
                                <strong>Email Address:</strong>
                                <input type="text" name="till_number" v-model="form.email_address" class="form-control">
                                <div v-if="errors.email_address" class="text-danger">{{ errors.email_address }}</div>
                              </p>

                              <p>
                                <strong>Job Description:</strong>
                                <input type="text" name="paybill_number" v-model="form.description" class="form-control">
                                <div v-if="errors.description" class="text-danger">{{ errors.description }}</div>
                              </p>

                              <p>
                                <strong>Biography:</strong>
                                <input type="text" name="account_number" v-model="form.biography" class="form-control">
                                <div v-if="errors.biography" class="text-danger">{{ errors.biography }}</div>
                              </p>
                              
                              <p>
                                <strong>Add Image:</strong>
                                <input type="file" @change="onChangePhoto" name="image" id="wizard-picture" class="form-control">
                                <div v-if="errors.image" class="text-danger">{{ errors.image }}</div>
                              </p>
                         

                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click.prevent="confirmEditMember">Save changes</button>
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
          team: [],
          categories: [],
          user: [],
          addTenantPermission: '',
          editTenantPermission: '',
          deleteTenantPermission: '',
          vacateTenantPermission: '',
          selectedMember: {},

          form: {
            first_name : '',
            middle_name: '',
            last_name: '',
            biography: '',
            description: '',
            phone_number: '',
            email_address: '',
            image: '',
            status: '',
          },
          errors: {
            first_name : '',
            middle_name: '',
            last_name: '',
            biography: '',
            description: '',
            phone_number: '',
            email_address: '',
            image: '',
            status: '',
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
            return "/storage/team/";
        },
        navigateTo(location){
            this.$router.push(location)
        },
        viewMember(member) {
          this.selectedMember = member;

          const modal = new bootstrap.Modal(document.getElementById('viewMemberModal'));
          modal.show();
        },
        openModal() {
          //reset form 
          this.form.first_name = '';
          this.form.middle_name = '';
          this.form.last_name = '';
          this.form.biography = '';
          this.form.description = '';
          this.form.phone_number = '';
          this.form.email_address = '';
          this.form.image = '';
          this.form.status = '';
          //reset error
          this.errors.first_name = '';
          this.errors.middle_name = '';
          this.errors.last_name = '';
          this.errors.biography = '';
          this.errors.description = '';
          this.errors.phone_number = '';
          this.errors.email_address = '';
          this.errors.image = '';
          this.errors.status = '';
          const modal = new bootstrap.Modal(document.getElementById('addMemberModal'));
          modal.show();
        },
        closeModal() {
          const modal = bootstrap.Modal.getInstance(document.getElementById('addMemberModal'));
          modal.hide();
        },
        async createMember() {
        try {
          // Validate transfer type
          if (!this.form.first_name) {
            this.errors.first_name = 'First name is required.';
            return;
          }

          if (!this.form.last_name) {
            this.errors.last_name = 'Last name is required.';
            return;
          }


          // Validate account name for bank transfer
        //   if (this.form.transfer_type === 'Bank Transfer' && !this.form.account_name) {
        //     this.errors.account_name = 'Account name is required.';
        //     return;
        //   }

          console.log(this.form);

          // Make the API call to create a payment and wait for the response
          const response = await axios.post("/api/team", this.form);
          this.successMessage = 'Member method created!';
          this.createdPaymentId = response.data.team.id;

          // Show success notification
          toast.fire('Success!', 'Team member created!', 'success');

          // Register activity after payment creation
          const activityPayload = {
            description: `${this.current_user} added team member ID ${this.createdPaymentId}`,
            user_id: this.current_user_id,
          };

          // Await the activity logging request to ensure it happens after payment creation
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
          const modal = bootstrap.Modal.getInstance(document.getElementById('addMemberModal'));
          modal.hide();

          // Reset form fields
          this.form.first_name = '';
          this.form.middle_name = '';
          this.form.last_name = '';
          this.form.biography = '';
          this.form.description = '';
          this.form.phone_number = '';
          this.form.email_address = '';
          this.form.image = '';
          this.form.status = '';

          // Reload the payment list
          this.loadLists();
        }
        },

        editMember(member)
        {
          this.selectedMember = member;
          this.form.first_name = this.selectedMember.first_name;
          this.form.last_name = this.selectedMember.last_name;
          this.form.phone_number = this.selectedMember.phone_number;
          this.form.email_address = this.selectedMember.email_address;
          this.form.description = this.selectedMember.description;
          this.form.biography = this.selectedMember.biography;

          // Show the modal after fetching data
            const modal = new bootstrap.Modal(document.getElementById('EditMemberModal'));
            modal.show();
        },
        async confirmEditMember() {
          if (this.selectedMember && this.selectedMember.id) {
            // Implement your logic to edit payment method here
            console.log("Editing member ID:", this.selectedMember.id);
            await this.saveEditMember();

            // Close the modal after invoicing
            const modal = bootstrap.Modal.getInstance(document.getElementById('EditMemberModal'));
            modal.hide();
            this.loadLists()
          }
        },
        saveEditMember() {
            return new Promise((resolve, reject) => {
                let payload; // Define payload variable outside the if-else blocks

                  payload = {
                      first_name: this.form.first_name,
                      last_name: this.form.last_name,
                      biography: this.form.biography,
                      phone_number: this.form.phone_number,
                      email_address: this.form.email_address,
                      image: this.form.image,
                      description: this.form.description,
                      status: this.form.status,
                  };
               

                axios.put("/api/team/" + this.selectedMember.id, payload)
                    .then(response => {
                        console.log(response);
                         toast.fire(
                              'Success!',
                              'Member updated!',
                              'success'
                          );

                           // Register activity after payment edit
                            const payload = {
                              description: `${this.current_user} updated team member ID ${this.selectedMember.id}`,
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
            });
        },
        deleteMember(id){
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
                  axios.delete('/api/team/'+id).then(() => {
                  toast.fire(
                    'Deleted!',
                    'Member has been deleted.',
                    'success'
                  )

                  // Register activity after payment deletion
                  const payload = {
                    description: `${this.current_user} deleted payment method ID ${id}`,
                    user_id: this.current_user_id,
                  };

                  axios.post('api/activity', payload).then((response) => {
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
              this.team = response.data.lists.team;

              // Register activity after payments viewing
              const payload = {
                description: `${this.current_user} visited team members page`,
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
    
    
    