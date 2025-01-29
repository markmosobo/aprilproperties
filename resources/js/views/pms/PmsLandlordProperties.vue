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
                      <h5 class="card-title">{{landlord}}'s Managed Properties <span>| Properties under April Properties</span></h5>
                      <p class="card-text">
                        <div class="row">
                        <div class="col d-flex">
                       
                          <!-- <router-link to="/add-pmsproperty" custom v-slot="{ href, navigate, isActive }"> -->
                              <a
                                :href="href"
                                :class="{ active: isActive }"
                                class="btn btn-sm btn-primary rounded-pill"
                                style="background-color: darkgreen; border-color: darkgreen;"
                                @click="addProperty()"
                              >
                                Add Property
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
    
                      <table id="AllPropertiesTable" class="table table-borderless">
                        <thead>
                          <tr>
                            <!--<th scope="col">Preview</th>-->
                            <th scope="col">Name</th>
                            <th scope="col">Number of Units</th>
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
                          <tr v-for="property in properties" :key="property.id">
                            <!--<th scope="row"><a href="#">
                              <img :src="getPhoto() + property.images[0].name" />
                            </a></th>-->
                            <!-- <td>{{property["images"][0]["name"]}}</td> -->
                            <td>{{property.name}}</td>
                            <td>{{property.units.length}}</td>
                            <td>
                              <div class="btn-group" role="group">
                                  <button id="btnGroupDrop1" type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-sm btn-primary rounded-pill dropdown-toggle" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  Action
                                  </button>
                                  <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                  <a @click="viewProperty(property)" class="dropdown-item" href="#"><i class="ri-eye-fill mr-2"></i>View</a>                                            
                                  <a @click="navigateTo('/pmsunits/'+property.id )" class="dropdown-item" href="#"><i class="ri-eye-fill mr-2"></i>View Units</a>
                                  <!-- <a @click="navigateTo('/pmspropertystatements/'+property.id )" class="dropdown-item" href="#"><i class="ri-eye-fill mr-2"></i>View Statements</a>  -->
                                  <a @click="navigateTo('/propertysettledinvoices/'+property.id)" class="dropdown-item" href="#">
                                    <i class="ri-bank-card-fill mr-2"></i>View Invoices
                                  </a>
 
                                  <a @click="editProperty(property)" class="dropdown-item" href="#"><i class="ri-pencil-fill mr-2"></i>Edit</a> 
                                  <a @click="deleteProperty(property.id)" class="dropdown-item" href="#"><i class="ri-delete-bin-line mr-2"></i>Delete</a>
                                 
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
                <div class="modal fade" id="viewPropertyModal" tabindex="-1" aria-labelledby="viewPropertyModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="viewPropertyModalLabel">View Property</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p v-if="selectedProperty.name">
                              <strong>Name:</strong> {{ selectedProperty.name }} 
                            </p>
                            <p v-if="selectedProperty.units_no">
                              <strong>Units:</strong> {{ selectedProperty.units_no }}
                            </p>
                            <p v-if="selectedProperty.landlord">
                              <strong>Landlord:</strong> {{ selectedProperty.landlord.first_name }} {{ selectedProperty.landlord.last_name }}
                            </p>
                           <p v-if="selectedProperty.commission !==null">
                              <strong>Deductible Commission:</strong> {{ selectedProperty.commission }}%
                            </p>
                            <p v-else>
                              <strong>Deductible Commission:</strong> {{ selectedProperty.fixed_commission }}
                            </p>

                            
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                </div>

                <!--Add Property Modal -->
                <div class="modal fade" id="AddPropertyModal" tabindex="-1" aria-labelledby="AddPropertyModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="AddPropertyModalLabel">Add Property</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
    
                                <div class="row m-auto p-auto justify-content- g-3" autocomplete="off">
                  
                                  <div class="row mb-3"></div>
                                  <div class="form-group row">
                                    <input
                                        type="hidden"
                                        id="user_id"
                                        name="user_id"
                                        value="1"
                                        class="form-control"
                                    />
                                      <div class="col-sm-12">
                                        <label for="title" class="form-label">Name*</label>
                                        <div class="col-sm-12">
                                            <input type="text" placeholder="Name" id="name" v-model="form.name" name="title" class="form-control"
                                              required />
                                            <div class="invalid-feedback" v-if="!form.name">Please enter name</div>
                                        </div>
                                      </div>
                  
                                  </div>
                                  <div class="row mb-3"></div>
                                  <div class="form-group row">
                                    <input
                                        type="hidden"
                                        id="user_id"
                                        name="user_id"
                                        value="1"
                                        class="form-control"
                                    />
                                      <div class="col-sm-12">
                                        <label for="units_no" class="form-label">Number of Units*</label>
                                        <div class="col-sm-12">
                                            <input type="number" placeholder="Number of Units" v-model="form.units_no" id="units_no" name="units_no" class="form-control"
                                              required />
                                            <div class="invalid-feedback" v-if="!form.units_no">Please enter number of units</div>
                                        </div>
                                      </div>
                  
                                  </div>
                                  <div class="row mb-3"></div>
                                
                              </div>                                

                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click.prevent="submit()">Save changes</button>
                              </div>
                            </div>
                          </div>
                </div>

                <!--Edit Property Modal -->
                <div class="modal fade" id="EditPropertyModal" tabindex="-1" aria-labelledby="EditPropertyModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="EditPropertyModalLabel">Edit Property</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">

                                <div class="row m-auto p-auto justify-content- g-3" autocomplete="off">
                                    <div class="row  mb-3"></div>
                    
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
                                          <label for="title" class="form-label">Name*</label>
                                          <div class="col-sm-12">
                                              <input type="text" placeholder="Name" id="edit_name" v-model="data.name" name="title" class="form-control"
                                                required />
                                              <div class="invalid-feedback" v-if="!data.name">Please enter name</div>
                                          </div>
                                        </div>
                                      <div class="col-sm-6">
                                          <label for="landlord" class="form-label">Number of Units*</label>
                                          <div class="col-sm-12">
                                            <input type="text" placeholder="Number of Units" id="edit_units" v-model="data.units_no" name="title" class="form-control"
                                                required />
                
                                          <div class="invalid-feedback" v-if="!data.units_no">Please enter number of units</div>
                                          </div>
                                      </div>                      
                    
                                    </div>
                                    <div class="row mb-3"></div>
                                  
                                </div>

                                

                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click.prevent="submitFormChanges()">Save changes</button>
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
          properties: [],
          categories: [],
          selectedProperty: {},
          landlord: '',
          user: [],
          form: {
            name: '',
            landlord_id: '',
            commission: '',
            fixed_commission: '',
            paybill_number: '',
            account_number: '',
            units_no: ''
          
          },
          data: {
            name: '',
            landlord_id: '',
            commission: '',
            fixed_commission: '',
            paybill_number: '',
            account_number: '',
            units_no: ''
          
          },
          addPropertyPermission: '',
          editPropertyPermission: '',
          deletePropertyPermission: '',
          initializing: true

        }
      },
      methods: {
        viewProperty(property)
        {
          this.selectedProperty = property;
          // Show the modal after fetching data
          const modal = new bootstrap.Modal(document.getElementById('viewPropertyModal'));
          modal.show();
        },
        editProperty(property)
        {
          this.data = property;
          // Show the modal after fetching data
          const modal = new bootstrap.Modal(document.getElementById('EditPropertyModal'));
          modal.show();
        },
            
        async submitFormChanges() {
            if (this.validateFormChanges()) {
                this.submitting = true;
                try {
                    const response = await axios.put("/api/pmsproperty/"+this.data.id, this.data);
                    console.log(response);
                    let propdata = response.data.property;
                    this.propertyId = response.data.property.id;
                    console.log("property", this.propertyId);

                    console.log("data", propdata.id);

                    toast.fire(
                        'Success!',
                        'Property updated!',
                        'success'
                    );

                  // Register activity after property edit
                  const payload = {
                    description: `${this.current_user} updated property ID ${this.$route.params.id}`,
                    user_id: this.current_user_id,
                  };

                  axios.post('/api/activity', payload).then((response) => {
                    console.log(response)
                  })                    

                  // Close the modal after submit
                  const modal = bootstrap.Modal.getInstance(document.getElementById('EditPropertyModal'));
                  modal.hide();
                  this.form = '';
                  this.loadLists();

                } catch (error) {
                    console.error("Submission error:", error);
                } finally {
                    this.submitting = false;
                }
            }
        },
        validateFormChanges() {
            let isValid = true;
            if (!this.data.name) {
                isValid = false;
                document.getElementById('edit_name').classList.add('is-invalid');
            } else {
                document.getElementById('edit_name').classList.remove('is-invalid');
            }
            if (!this.data.units_no) {
                isValid = false;
                document.getElementById('edit_units').classList.add('is-invalid');
            } else {
                document.getElementById('edit_units').classList.remove('is-invalid');
            }
            return isValid;
        },
        addProperty()
        {
          // Show the modal after fetching data
          const modal = new bootstrap.Modal(document.getElementById('AddPropertyModal'));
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
          if (!this.form.name) {
              isValid = false;
              document.getElementById('name').classList.add('is-invalid');
          } else {
              document.getElementById('name').classList.remove('is-invalid');
          }
          if (!this.form.units_no) {
              isValid = false;
              document.getElementById('units_no').classList.add('is-invalid');
          } else {
              document.getElementById('units_no').classList.remove('is-invalid');
          }
          return isValid;
      },        
      async submitForm() {
            if (this.validateForm()) {
                this.submitting = true;
                try {
                    // Create the property and wait for the response
                    this.form.landlord_id = this.$route.params.id;
                    const response = await axios.post("/api/pmsproperties", this.form);
                    console.log(response);

                    // Retrieve property ID
                    this.propertyId = response.data.property.id;
                    console.log("property", this.propertyId);

                    // Display success notification
                    toast.fire(
                        'Success!',
                        'Property added!',
                        'success'
                    );

                    // Register activity after property creation
                    const payload = {
                        description: `${this.current_user} added property ID ${this.propertyId}`,
                        user_id: this.current_user_id,
                    };

                    // Wait for the activity logging request to complete
                    const activityResponse = await axios.post('/api/activity', payload);
                    console.log(activityResponse);

                    // Navigate to the units page of the newly created property
                    this.$router.push('/pmsunits/' + this.propertyId);
                } catch (error) {
                    console.error("Submission error:", error);

                    // Handle the error appropriately with a notification
                    toast.fire(
                        'Error!',
                        error.response?.data?.message || 'An error occurred while adding the property.',
                        'error'
                    );
                } finally {
                    // Reset the submitting state
                    this.submitting = false;
                }
            }
       },
        getPhoto()
        {
            return "/storage/properties/";
        },
        getLandlord()
        {
            axios.get('/api/landlord/'+this.$route.params.id).then((response) => {
                this.landlord = response.data.landlord
                this.landlordId = response.data.landlord.id
                this.landlord = this.landlord.first_name + " " + this.landlord.last_name;
                console.log("user", this.landlord)
            })
        },
        getLandlordProperties() {
          this.initializing = true; // Start spinner
          axios.get('/api/landlordproperty/'+this.$route.params.id)
            .then((response) => {
                this.properties = response.data.landlordproperty

                // Register activity after properties viewing
                  const payload = {
                    description: `${this.current_user} viewed properties of landlord ID ${this.$route.params.id}`,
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
        },
        navigateTo(location){
            this.$router.push(location)
        },

        featureProperty(id){
          axios.put('api/featureproperty/'+ id).then(() => {
            toast.fire(
              'Successful',
              'Property has been featured',
              'success'
            ); 
            this.loadLists();                    
          }).catch(() => {
              console.log('error')
          })
        },
        unfeatureProperty(id){
          axios.put('api/unfeatureproperty/'+ id).then(() => {
            toast.fire(
              'Successful',
              'Property has been unfeatured',
              'success'
            ); 
            this.loadLists();                    
          }).catch(() => {
              console.log('error')
          })
        },
        closeProperty(id){
          axios.put('api/closeproperty/'+ id).then(() => {
            toast.fire(
              'Successful',
              'Property has been closed',
              'success'
            ); 
            this.loadLists();                    
          }).catch(() => {
              console.log('error')
          })
        },
        reopenProperty(id){
          axios.put('api/reopenproperty/'+ id).then(() => {
            toast.fire(
              'Successful',
              'Property has been reopened',
              'success'
            ); 
            this.loadLists();                    
          }).catch(() => {
              console.log('error')
          })
        },
        deleteProperty(id){
                Swal.fire({
                  title: 'Are you sure?',
                  text: "All units associated with property will be deleted. You won't be able to revert this!",
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#006400',
                  cancelButtonColor: '#FFA500',
                  confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                  if (result.isConfirmed) { 
                  //send request to the server
                  axios.delete('/api/pmsproperty/'+id).then(() => {
                  toast.fire(
                    'Deleted!',
                    'Property has been deleted.',
                    'success'
                  )

                  // Register activity after property deletion
                  const payload = {
                    description: `${this.current_user} deleted property ID ${id}`,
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
      },
      components : {
          TheMaster,
      },
      mounted(){
        this.getLandlordProperties();
        this.getLandlord();
        this.user = localStorage.getItem('user');
        this.user = JSON.parse(this.user);
        this.currentUser = JSON.parse(localStorage.getItem('user')) || {};
        this.current_user_id = this.currentUser.id;
        this.current_user = this.currentUser.first_name + " " + this.currentUser.last_name;

      }
    }
    </script>
    
    
    