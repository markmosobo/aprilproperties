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
                      <h5 class="card-title">All Landlords <span>| Landlords with agreements at April Properties</span></h5>
                      <p class="card-text">
                        <div class="row">
                          <div class="col d-flex">
                   
                   
                            <!-- <router-link v-if="addLandlordPermission" to="/add-pmslandlord" custom v-slot="{ href, navigate, isActive }"> -->
                                <a
                                  :href="href"
                                  :class="{ active: isActive }"
                                  class="btn btn-sm btn-primary rounded-pill"
                                  style="background-color: darkgreen; border-color: darkgreen;"
                                  @click="addLandlord()"
                                >
                                  Add Landlord
                                </a>
                            <!-- </router-link> -->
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
    
                      <table id="AlllandlordsTable" class="table table-borderless">
                        <thead>
                          <tr>
                            <th scope="col">Full Name</th>
                            <th scope="col">Email Address</th>
                            <th scope="col">Phone No.</th>
                            <th scope="col">Commission</th>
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
                          <tr v-for="landlord in landlords" :key="landlord.id">
                            <td>{{landlord.first_name}} {{landlord.last_name}}</td>
                            <td>{{landlord.email ?? "N/A"}}</td>
                            <td>{{landlord.phone_no ?? "N/A"}}</td>
                            <td>
                              {{landlord.commission ?? landlord.fixed_commission ?? 'N/A' }}
                            </td>

                            <td>
                              <div class="btn-group" role="group">
                                  <button id="btnGroupDrop1" type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-sm btn-primary rounded-pill dropdown-toggle" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  Action
                                  </button>
                                  <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                  <a @click="viewLandlord(landlord)" class="dropdown-item" href="#"><i class="ri-eye-fill mr-2"></i>View</a> 
                                  <a @click="navigateTo('/pmslandlordproperties/'+landlord.id )" class="dropdown-item" href="#"><i class="ri-eye-fill mr-2"></i>View Property</a>
                                   <!-- <a @click="navigateTo('/pmslandlordstatements/'+landlord.id )" class="dropdown-item" href="#"><i class="ri-eye-fill mr-2"></i>View Invoices</a>                                            -->
                                  <a v-if="editLandlordPermission" @click="editLandlord(landlord)" class="dropdown-item" href="#"><i class="ri-pencil-fill mr-2"></i>Edit</a>
                                  <a v-if="deleteLandlordPermission" @click="deleteLandlord(landlord.id)" class="dropdown-item" href="#"><i class="ri-delete-bin-line mr-2"></i>Delete</a>
                                  </div>
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
    
                    </div>
    
                  </div>
                </div><!-- End Top Selling -->

                <!-- Modal -->
                <div class="modal fade" id="viewLandlordModal" tabindex="-1" aria-labelledby="viewLandlordModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="viewLandlordModalLabel">View Landlord</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p v-if="selectedLandlord">
                              <strong>Full Name:</strong> {{ selectedLandlord.first_name }} {{ selectedLandlord.last_name }}
                            </p>
                            <p v-if="selectedLandlord">
                              <strong>Phone Number:</strong> {{ selectedLandlord.phone_no }}
                            </p>
                            <p v-else>
                              <strong>Phone Number:</strong> N/A
                            </p>
                            <p v-if="selectedLandlord.email">
                              <strong>Email Address:</strong> {{ selectedLandlord.email }}
                            </p>
                            <p v-else>
                              
                            </p>
                            <p v-if="selectedLandlord.address">
                              <strong>Physical Address:</strong> {{ selectedLandlord.address }}
                            </p>
                            <p v-else>
                              
                            </p>

                            
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                </div>

                <!--Add Landlord Modal -->
                <div class="modal fade" id="AddLandlordModal" tabindex="-1" aria-labelledby="AddLandlordModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="AddLandlordModalLabel">Add Landlord</h5>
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
                                                v-model="data.first_name"
                                                class="form-control"
                                                required=""
                                            />
                                            <div class="invalid-feedback" v-if="!data.first_name">Please enter first name!</div>
                                          </div>
                                      </div>
                                      <div class="col-sm-6">
                                          <label for="inputPassword" class="form-label">Last Name*</label>
                                          <div class="col-sm-12">
                                            <input
                                                type="text"
                                                placeholder="Last Name"
                                                id="last_name"
                                                name="last_name"
                                                v-model="data.last_name"
                                                class="form-control"
                                                required=""
                                            />
                                            <div class="invalid-feedback" v-if="!data.last_name">Please enter last name!</div>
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
                                                id="title"
                                                name="title"
                                                v-model="data.email"
                                                class="form-control"
                                                required=""
                                            />
                                            <div class="invalid-feedback">Please enter title!</div>
                                          </div>
                                      </div>
                                      <div class="col-sm-6">
                                          <label for="inputPassword" class="form-label">Phone Number</label>
                                          <div class="col-sm-12">
                                            <input
                                                type="text"
                                                placeholder="Format 0XXX"
                                                id="title"
                                                name="title"
                                                v-model="data.phone_no"
                                                class="form-control"
                                                required=""
                                            />
                                            <div class="invalid-feedback">Please enter title!</div>
                                          </div>
                                      </div>

                                    </div>

                                    <div class="row mb-3"></div>
                                    <div class="form-group row">
                                      <div class="col-sm-6">
                                          <label for="inputPassword" class="form-label">Physical Address</label>
                                          <div class="col-sm-12">
                                            <input
                                                type="text"
                                                placeholder="Physical Address"
                                                id="title"
                                                name="title"
                                                v-model="data.address"
                                                class="form-control"
                                                required=""
                                            />
                                            <div class="invalid-feedback">Please enter title!</div>
                                          </div>
                                      </div>
                                      <div class="col-sm-6">
                                          <label for="inputPassword" class="form-label">National ID Number</label>
                                          <div class="col-sm-12">
                                            <input
                                                type="text"
                                                placeholder="National ID Number"
                                                id="title"
                                                name="title"
                                                v-model="data.id_number"
                                                class="form-control"
                                                required=""
                                            />
                                            <div class="invalid-feedback">Please enter title!</div>
                                          </div>
                                      </div>

                                    </div>
                                    <div class="row mb-3"></div>
                                    <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="inputPassword" class="form-label">Commission Percentage</label>
                                        <div class="col-sm-12 input-group">
                                            <input
                                                type="number"
                                                placeholder="Commission Percentage"
                                                id="commission"
                                                name="commission"
                                                v-model="data.commission"
                                                @input="clearFixedModalCommission"                            
                                                class="form-control"
                                                required=""
                                            />
                                            <div class="input-group-append">
                                                <span class="input-group-text">%</span>
                                            </div>
                                            <div class="invalid-feedback">Please enter title!</div>
                                        </div>
                                    </div>

                                      <div class="col-sm-6">
                                          <label for="inputPassword" class="form-label">Fixed Commission</label>
                                          <div class="col-sm-12">
                                            <input
                                                type="number"
                                                placeholder="Fixed Commission"
                                                id="fixed_commission"
                                                name="fixed_commission"
                                                v-model="data.fixed_commission"
                                                @input="clearModalCommission"
                                                class="form-control"
                                                required=""
                                            />
                                            <div class="invalid-feedback">Please enter title!</div>
                                          </div>
                                      </div>

                                    </div>

                                </div>


                                

                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click.prevent="submit()">Save changes</button>
                              </div>
                            </div>
                          </div>
                </div>

                <!--Edit Landlord Modal -->
                <div class="modal fade" id="EditLandlordModal" tabindex="-1" aria-labelledby="EditLandlordModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="AddLandlordModalLabel">Edit Landlord</h5>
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
                                          <label for="inputPassword" class="form-label">Last Name*</label>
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
                                                id="title"
                                                name="title"
                                                v-model="form.email"
                                                class="form-control"
                                                required=""
                                            />
                                            <div class="invalid-feedback">Please enter title!</div>
                                          </div>
                                      </div>
                                      <div class="col-sm-6">
                                          <label for="inputPassword" class="form-label">Phone Number</label>
                                          <div class="col-sm-12">
                                            <input
                                                type="text"
                                                placeholder="Format 0XXX"
                                                id="title"
                                                name="title"
                                                v-model="form.phone_no"
                                                class="form-control"
                                                required=""
                                            />
                                            <div class="invalid-feedback">Please enter title!</div>
                                          </div>
                                      </div>

                                    </div>

                                    <div class="row mb-3"></div>
                                    <div class="form-group row">
                                      <div class="col-sm-6">
                                          <label for="inputPassword" class="form-label">Physical Address</label>
                                          <div class="col-sm-12">
                                            <input
                                                type="text"
                                                placeholder="Physical Address"
                                                id="title"
                                                name="title"
                                                v-model="form.address"
                                                class="form-control"
                                                required=""
                                            />
                                            <div class="invalid-feedback">Please enter title!</div>
                                          </div>
                                      </div>
                                      <div class="col-sm-6">
                                          <label for="inputPassword" class="form-label">National ID Number</label>
                                          <div class="col-sm-12">
                                            <input
                                                type="text"
                                                placeholder="National ID Number"
                                                id="title"
                                                name="title"
                                                v-model="form.id_number"
                                                class="form-control"
                                                required=""
                                            />
                                            <div class="invalid-feedback">Please enter title!</div>
                                          </div>
                                      </div>

                                    </div>
                                    <div class="row mb-3"></div>
                                    <div class="form-group row">
                                      <div class="col-sm-6">
                                          <label for="inputPassword" class="form-label">Commission Percentage</label>
                                          <div class="col-sm-10 input-group">
                                            <input
                                                type="text"
                                                placeholder="Commission"
                                                id="title"
                                                name="title"
                                                v-model="form.commission"
                                                @input="clearFixedCommission"
                                                class="form-control"
                                                required=""
                                            />
                                            <div class="input-group-append">
                                                <span class="input-group-text">%</span>
                                            </div>
                                            <div class="invalid-feedback">Please enter title!</div>
                                          </div>
                                      </div>
                                      <div class="col-sm-6">
                                          <label for="inputPassword" class="form-label">Fixed Commission</label>
                                          <div class="col-sm-10">
                                            <input
                                                type="text"
                                                placeholder="Fixed Commission"
                                                id="title"
                                                name="title"
                                                v-model="form.fixed_commission"
                                                @input="clearCommission"
                                                class="form-control"
                                                required=""
                                            />
                                            <div class="invalid-feedback">Please enter title!</div>
                                          </div>
                                      </div>

                                    </div>

                                </div>


                                

                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click.prevent="submitChanges()">Save changes</button>
                              </div>
                            </div>
                          </div>
                </div>
                    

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
          landlords: [],
          categories: [],
          landlordtypes: [],
          user: [],
          selectedLandlord: {},
          form: {
            first_name: '',
            last_name: '',
            email: '',
            address: '',
            id_number: '',
            commission: '',
            fixed_commission: ''
          
          },
          data: {
            first_name: '',
            last_name: '',
            email: '',
            address: '',
            id_number: '',
            commission: '',
            fixed_commission: ''
          
          },
          addLandlordPermission: '',
          editLandlordPermission: '',
          deleteLandlordPermission: '',
          initializing: true

        }
      },
      methods: {
        viewLandlord(landlord)
        {
          console.log(this.selectedLandlord)
          this.selectedLandlord = landlord;
          // Show the modal after fetching data
          const modal = new bootstrap.Modal(document.getElementById('viewLandlordModal'));
          modal.show();
        },
        clearCommission() {
            if (this.form.commission) {
                this.form.fixed_commission = '';
            }
        },
        clearModalCommission() {
            if (this.data.commission) {
                this.data.fixed_commission = '';
            }
        },
        clearFixedCommission() {
            if (this.form.fixed_commission) {
                this.form.commission = '';
            }
        },
        clearFixedModalCommission() {
            if (this.data.fixed_commission) {
                this.data.commission = '';
            }
        },
        editLandlord(landlord)
        {
          this.form = landlord;
          // Show the modal after fetching data
          const modal = new bootstrap.Modal(document.getElementById('EditLandlordModal'));
          modal.show();
        },
        validateFormChanges() {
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
          return isValid;
       },    
        async submitChanges() {
            if (this.validateFormChanges()) {        
                // Start submitting process
                this.submitting = true;
                
                try {
                    // Simulate asynchronous submission process (you would replace this with your actual submission logic)
                    await this.submitFormChanges();

                    // Submission successful
                    this.submitted = true;
                } catch (error) {
                    // Handle submission error
                    console.error("Submission error:", error);
                } finally {
                    // End submitting process
                    this.submitting = false;
                }
            }
        },
        async submitFormChanges() {
          try {
            // Update landlord details
            const response = await axios.put(`/api/landlord/${this.form.id}`, this.form);
            console.log(response);

            // Show success notification
            toast.fire(
              'Success!',
              'Landlord details updated!',
              'success'
            );

            // Register activity after landlord edit
            const payload = {
              description: `${this.current_user} updated landlord ID ${this.$route.params.id}`,
              user_id: this.current_user_id,
            };

            // Log activity
            const activityResponse = await axios.post('/api/activity', payload);
            console.log(activityResponse);

            // Close the modal after submit
            const modal = bootstrap.Modal.getInstance(document.getElementById('EditLandlordModal'));
            modal.hide();
            // this.form = '';
            this.loadLists();
            
          } catch (error) {
            console.error(error);
            // Display an error notification
            toast.fire(
              'Error!',
              error.response?.data?.message || 'An error occurred while updating the landlord details.',
              'error'
            );
          }
        },
        addLandlord()
        {
          // Show the modal after fetching data
          const modal = new bootstrap.Modal(document.getElementById('AddLandlordModal'));
          modal.show();
        },
        async submit() {
            if (this.validateForm()) {

                // Start submitting process
                this.submitting = true;
                
                try {
                    // Simulate asynchronous submission process (you would replace this with your actual submission logic)
                    await this.submitForm();

                    // Submission successful
                    this.submitted = true;
                } catch (error) {
                    // Handle submission error
                    console.error("Submission error:", error);
                } finally {
                    // End submitting process
                    this.submitting = false;
                }
            }
        },
        validateForm() {
          let isValid = true;
          if (!this.data.first_name) {
              isValid = false;
              document.getElementById('first_name').classList.add('is-invalid');
          } else {
              document.getElementById('first_name').classList.remove('is-invalid');
          }
          if (!this.data.last_name) {
              isValid = false;
              document.getElementById('last_name').classList.add('is-invalid');
          } else {
              document.getElementById('last_name').classList.remove('is-invalid');
          }
          return isValid;
       },        
       async submitForm() {
          try {
            // Create landlord and wait for the response
            const response = await axios.post("api/landlords", this.data);
            console.log(response);

            // Assign createdLandlordId
            this.createdLandlordId = response.data.landlord.id;
            toast.fire(
              'Success!',
              'Landlord added!',
              'success'
            );

            // Register activity after landlord creation
            const payload = {
              description: `${this.current_user} added landlord ID ${this.createdLandlordId}`,
              user_id: this.current_user_id,
            };

            // Wait for the activity registration to complete
            const activityResponse = await axios.post('/api/activity', payload);
            console.log(activityResponse);

            // Close the modal after submit
            const modal = bootstrap.Modal.getInstance(document.getElementById('AddLandlordModal'));
            modal.hide();
            this.data = '';
            this.loadLists();

          } catch (error) {
            console.log(error);
            // Display error notification
            toast.fire(
              'Error!',
              error.response?.data?.message || 'An error occurred while adding the landlord.',
              'error'
            );
          }
        },
        getPhoto()
        {
            return "/storage/landlords/";
        },
        navigateTo(location){
            this.$router.push(location)
        },
        deleteLandlord(id){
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
                  axios.delete('/api/landlord/'+id).then(() => {
                  toast.fire(
                    'Deleted!',
                    'Landlord has been deleted.',
                    'success'
                  )
                  // Register activity after landlord deletion
                  const payload = {
                    description: `${this.current_user} deleted landlord ID ${id}`,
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
              const requiredAddPermissionId = 10;
              const requiredEditPermissionId = 11;
              const requiredDeletePermissionId = 12;
              const requiredStatus = 1;

              // Check if the user has the required permissions
              const hasAddPermission = this.permissions.some(permission => 
                permission.permission_id === requiredAddPermissionId && permission.status === requiredStatus);

              const hasEditPermission = this.permissions.some(permission => 
                permission.permission_id === requiredEditPermissionId && permission.status === requiredStatus);

              const hasDeletePermission = this.permissions.some(permission => 
                permission.permission_id === requiredDeletePermissionId && permission.status === requiredStatus);

              if (hasAddPermission) {
                // User has the required permission, allow them to view things
                this.addLandlordPermission = true;
                console.log(`User has permission: ${this.addLandlordPermission}`);
              } else {
                // User does not have the required permission
                this.addLandlordPermission = false;
                console.log('User does not have the required permission');
              }

              if (hasEditPermission) {
                // User has the required permission, allow them to view things
                this.editLandlordPermission = true;
                console.log(`User has permission: ${this.editLandlordPermission}`);
              } else {
                // User does not have the required permission
                this.editLandlordPermission = false;
                console.log('User does not have the required permission');
              }

              if (hasDeletePermission) {
                // User has the required permission, allow them to view things
                this.deleteLandlordPermission = true;
                console.log(`User has permission: ${this.deleteLandlordPermission}`);
              } else {
                // User does not have the required permission
                this.deleteLandlordPermission = false;
                console.log('User does not have the required permission');
              }
              })
              .catch(error => {
                console.error('Error fetching permissions:', error);
                this.deleteLandlordPermission = false;
              });
        },
        loadLists() {
          this.initializing = true; // Start spinner
          axios.get('api/lists')
            .then((response) => {
              this.landlords = response.data.lists.landlords;

              // Register activity after landlords retrieval
              const payload = {
                description: `${this.current_user} visited landlords page`,
                user_id: this.current_user_id,
              };

              axios.post('api/activity', payload).then((response) => {
                console.log(response)
              })

              setTimeout(() => {
                $("#AlllandlordsTable").DataTable();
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
      computed: {
          disableFixedCommission() {
              return this.form.commission !== '';
          },
          disableCommission() {
              return this.form.fixed_commission !== '';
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
    
    
    