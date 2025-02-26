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
                      <h5 class="card-title">Messages<span>| Messages sent to April Properties</span></h5>
                      <p class="card-text">
                         <div class="row">
                          <div class="col d-flex">
                   
                            <!-- <router-link to="#" custom v-slot="{ href, navigate, isActive }">
                                <a
                                  :href="href"
                                  :class="{ active: isActive }"
                                  class="btn btn-sm btn-primary rounded-pill"
                                  style="background-color: darkgreen; border-color: darkgreen;"
                                  @click="openModal"
                                >
                                  Add Contact Info
                                </a>
                            </router-link> -->
 
                            </div>
                          <div class="col-auto d-flex justify-content-end">
                          <div class="btn-group" role="group">
                              <button id="btnGroupDrop1" type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-sm btn-primary rounded-pill dropdown-toggle" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ri-add-line"></i>
                              </button>
                              <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                     <a @click="navigateTo('/managedproperties' )" class="dropdown-item" href="#"><i class="ri-building-fill mr-2"></i>Properties</a>                                     
                                    <a @click="navigateTo('/pmslandlords' )" class="dropdown-item" href="#"><i class="ri-user-fill mr-2"></i>Landlords</a>
                                    <a @click="navigateTo('/pmstenants' )" class="dropdown-item" href="#"><i class="ri-user-fill mr-2"></i>Tenants</a>
                                </div>
                              </div>
                            </div>
                        </div>  
            
                      </p>
    
                      <table id="AllPropertiesTable" class="table table-borderless">
                        <thead>
                          <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Email Address</th>
                            <th scope="col">Message</th>
                            <th>Status</th>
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
                          <tr v-for="contact in contactmessages" :key="contact.id">
                            <td>{{contact.name ?? "N/A"}}</td>
                            <td>{{contact.email ?? "N/A"}}</td>
                            <td>{{truncate(contact.message, 100)}}</td>
                            <td>
                              <span v-if="contact.status == 0" class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle me-1"></i> Pending</span>   
                              <span v-else-if="contact.status == 1" class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Replied</span>
                              <span v-else class="badge bg-light text-dark"><i class="bi bi-star me-1"></i> Closed</span>

                            </td>
                            <td>
                              <div class="btn-group" role="group">
                                  <button id="btnGroupDrop1" type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-sm btn-primary rounded-pill dropdown-toggle" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  Action
                                  </button>
                                  <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                  <a class="dropdown-item" @click="viewContact(contact)" href="#"><i class="ri-eye-fill mr-2"></i>View</a>
                                  <a @click="editContact(contact)" class="dropdown-item" href="#"><i class="ri-reply-fill mr-2"></i>Reply</a>
                                  <a v-if="contact.id !== 2" @click="deleteContact(contact.id)" class="dropdown-item" href="#"><i class="ri-delete-bin-line mr-2"></i>Delete</a>
                                  </div>
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                      <!--show total tenants-->
                        <div><strong>Messages: {{contactmessages.length}}</strong></div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="viewContactModal" tabindex="-1" aria-labelledby="viewContactModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="viewContactModalLabel">View Message</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p v-if="selectedContact.name">
                              <strong>Name:</strong> {{ selectedContact.name }}
                            </p>
                            <p v-if="selectedContact.email">
                              <strong>Email:</strong> {{ selectedContact.email }}
                            </p>
                            <p v-if="selectedContact.message">
                              <strong>Message:</strong> {{ selectedContact.message }}
                            </p>

                            
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Add ContactModal -->
                    <div class="modal fade" id="addContactModal" tabindex="-1" role="dialog" aria-labelledby="addContactModalLabel" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="addContactModalLabel">Create Contact</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="closeModal">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <!-- Modal body content -->
                            <div class="modal-body">
                              <p>
                                <strong>Primary Phone:*</strong>
                                <input type="text" id="phone" name="phone" v-model="form.phone" class="form-control">
                                <div class="invalid-feedback" v-if="!form.phone">Please enter phone no!</div>
                              </p> 
                              <p>
                                <strong>Secondary Phone:</strong>
                                <input type="text" name="phone_2" v-model="form.phone_2" class="form-control">
                              </p>

                              <p>
                                <strong>Email Address:</strong>
                                <input type="text" id="email" name="email" v-model="form.email" class="form-control">
                                <div class="invalid-feedback" v-if="!form.email">Please enter email address!</div>
                              </p>

                              <p>
                                <strong>Physical Address:</strong>
                                <textarea type="text" id="address" rows="2" name="address" v-model="form.address" class="form-control"/>
                                <div class="invalid-feedback" v-if="!form.address">Please enter address!</div>
                              </p>

                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal" @click="closeModal">Close</button>
                            <!-- Additional buttons or actions -->
                            <button type="button" @click="createContact" class="btn btn-primary" style="background-color: darkgreen; border-color: darkgreen;">Save</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!--Edit Contact Modal -->
                    <div class="modal fade" id="EditContactModal" tabindex="-1" aria-labelledby="EditContactModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="EditContactModalLabel">Reply Message</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p v-if="selectedContact.name">
                            <strong>Name:</strong> {{ selectedContact.name }}
                            </p>
                            <p v-if="selectedContact.email">
                            <strong>Email:</strong> {{ selectedContact.email }}
                            </p>
                            <p v-if="selectedContact.message">
                            <strong>Message:</strong> {{ selectedContact.message }}
                            </p>  
                            <p>
                            <strong>Reply:</strong>
                            <textarea type="text" rows="3" id="edit_reply" name="edit_reply" v-model="form.reply" class="form-control" />
                            <div class="invalid-feedback" v-if="!form.reply">Please enter reply!</div>
                            </p>           

                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click.prevent="confirmEditContact">Send</button>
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
          contactmessages: [],
          categories: [],
          user: [],
          addTenantPermission: '',
          editTenantPermission: '',
          deleteTenantPermission: '',
          vacateTenantPermission: '',
          selectedContact: {},

          form: {
            name : '',
            email: '',
            message: '',
            reply: ''
          },
          errors: {
            name : '',
            email: '',
            message: '',
            reply: ''
          },
          initializing: true
        }
      },
      methods: {
        getPhoto()
        {
            return "/storage/properties/";
        },
        truncate(value, length) {
          if (value.length > length) {
              return value.substring(0, length) + "...";
          } else {
              return value;
            }
        },
        navigateTo(location){
            this.$router.push(location)
        },
        viewContact(contact) {
          this.selectedContact = contact;

          const modal = new bootstrap.Modal(document.getElementById('viewContactModal'));
          modal.show();
        },
        openModal() {
          //reset form 
          this.form.name = '';
          this.form.phone = '';
          this.form.email = '';
          this.form.message = '';
          //reset error
          this.errors.phone_2 = '';
          this.errors.phone = '';
          this.errors.email = '';
          this.errors.address = '';
          const modal = new bootstrap.Modal(document.getElementById('addContactModal'));
          modal.show();
        },
        closeModal() {
          // $('#addPaymentModal').modal('hide'); // Hide the modal using jQuery
          const modal = bootstrap.Modal.getInstance(document.getElementById('addContactModal'));
          modal.hide();
        },
        createContact() {
          if (this.validateForm()) {        

            this.createContactForm(); 
          }           
        },
        async createContactForm() {
          try {
            
            // Make the API call to create a contact and wait for the response
            const response = await axios.post("/api/contacts", this.form);
            this.successMessage = 'Contact created!';
            this.createdContactId = response.data.contact.id;

            // Show success notification
            toast.fire('Success!', 'Contact created!', 'success');

            // Register activity after contact creation
            const activityPayload = {
              description: `${this.current_user} added contact ID ${this.createdContactId}`,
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
            const modal = bootstrap.Modal.getInstance(document.getElementById('addContactModal'));
            modal.hide();

            // Reset form
            this.form.phone_2 = '';
            this.form.phone = '';
            this.form.email = '';
            this.form.address = '';

            // Reload the contact list
            this.loadLists();
          }
        },
        validateForm() {
          let isValid = true;
          if (!this.form.phone) {
              isValid = false;
              document.getElementById('phone').classList.add('is-invalid');
          } else {
              document.getElementById('phone').classList.remove('is-invalid');
          }
          if (!this.form.email) {
              isValid = false;
              document.getElementById('email').classList.add('is-invalid');
          } else {
              document.getElementById('email').classList.remove('is-invalid');
          }
          if (!this.form.address) {
              isValid = false;
              document.getElementById('address').classList.add('is-invalid');
          } else {
              document.getElementById('address').classList.remove('is-invalid');
          }
          return isValid;
        },
        editContact(contact)
        {
          this.selectedContact = contact;
          this.form.name = this.selectedContact.name;
          this.form.phone = this.selectedContact.phone;
          this.form.email = this.selectedContact.email;
          this.form.message = this.selectedContact.message;

          // Show the modal after fetching data
            const modal = new bootstrap.Modal(document.getElementById('EditContactModal'));
            modal.show();
        },
        confirmEditContact()
        {
          if (this.validateFormChanges()) {        

          this.confirmEditContactChanges(); 
          }    
        },
        validateFormChanges() {
          let isValid = true;
          if (!this.form.reply) {
              isValid = false;
              document.getElementById('edit_reply').classList.add('is-invalid');
          } else {
              document.getElementById('edit_reply').classList.remove('is-invalid');
          }
          return isValid;
        },
        async confirmEditContactChanges() {
          if (this.selectedContact && this.selectedContact.id) {
            // Implement your logic to edit contact here
            console.log("Editing contact with contact ID:", this.selectedContact.id);
            await this.saveEditContact();

            // Close the modal after 
            const modal = bootstrap.Modal.getInstance(document.getElementById('EditContactModal'));
            modal.hide();
            this.loadLists()
          }
        },
        saveEditContact() {
            return new Promise((resolve, reject) => {
                let payload; // Define payload variable outside the if-else blocks

                  payload = {
                    reply: this.form.reply,
                    email: this.form.email,
                    subject: this.form.website
                  };
               

                axios.put("/api/contactmessage/" + this.selectedContact.id, payload)
                    .then(response => {
                        console.log(response);
                         toast.fire(
                              'Success!',
                              'Reply sent!',
                              'success'
                          );

                         // Register activity after contact edit
                          const activityPayload = {
                            description: `${this.current_user} replied to message ID ${this.selectedContact.id}`,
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
        deleteContact(id){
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
                  axios.delete('/api/contactmessage/'+id).then(() => {
                  toast.fire(
                    'Deleted!',
                    'Message has been deleted.',
                    'success'
                  )

                  // Register activity after contact deletion
                  const activityPayload = {
                    description: `${this.current_user} deleted message ID ${id}`,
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
              this.contactmessages = response.data.lists.contactmessages;

              // Register activity after contacts visit
              const payload = {
                description: `${this.current_user} visited messages page`,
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
    
    
    