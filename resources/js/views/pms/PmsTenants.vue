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
                      <h5 class="card-title">All Tenants <span>| Tenants under April management</span></h5>
                      <p class="card-text">
                         <div class="row">
                          <div class="col d-flex">
                   
                            <!-- <router-link v-if="addTenantPermission" to="/add-pmstenant" custom v-slot="{ href, navigate, isActive }">
                                <a
                                  :href="href"
                                  :class="{ active: isActive }"
                                  class="btn btn-sm btn-primary rounded-pill"
                                  style="background-color: darkgreen; border-color: darkgreen;"
                                  @click="navigate"
                                >
                                  Add Tenant & Invoice
                                </a>
                            </router-link> -->

                            <!-- <router-link to="/add-pmscurrenttenant" custom v-slot="{ href, navigate, isActive }"> -->
                                <a
                                  :href="href"
                                  :class="{ active: isActive }"
                                  class="btn btn-sm btn-primary rounded-pill"
                                  style="background-color: orange; border-color: orange;"
                                  @click="addTenant()"
                                >
                                  Add Tenant
                                </a>
                            <!-- </router-link>  -->
                            </div>
                          <div class="col-auto d-flex justify-content-end">
                          <div class="btn-group" role="group">
                              <button id="btnGroupDrop1" type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-sm btn-primary rounded-pill dropdown-toggle" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ri-add-line"></i>
                              </button>
                              <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                     <a @click="navigateTo('/managedproperties' )" class="dropdown-item" href="#"><i class="ri-building-fill mr-2"></i>Properties</a>                                     
                                    <a @click="navigateTo('/pmslandlords' )" class="dropdown-item" href="#"><i class="ri-group-fill mr-2"></i>Landlords</a>
                                    <a @click="navigateTo('/pmstenants')" class="dropdown-item" href="#">
                                      <i class="ri-group-fill mr-2"></i>All Tenants
                                    </a>
                                    <a @click="navigateTo('/pmsrentingtenants')" class="dropdown-item" href="#">
                                      <i class="ri-home-2-fill mr-2"></i>Renting Tenants
                                    </a>
                                    <a @click="navigateTo('/pmsvacatedtenants')" class="dropdown-item" href="#">
                                      <i class="ri-door-open-fill mr-2"></i>Vacated Tenants
                                    </a>

                                </div>
                              </div>
                            </div>
                        </div>  
            
                      </p>
    
                      <!-- Spinner shown when initializing -->
                      <div v-if="initializing" class="text-center my-4">
                        <div class="spinner-border text-primary" role="status">
                          <span class="visually-hidden">Loading...</span>
                        </div>
                      </div>

                      <!-- Table always in DOM; content filled after loading -->
                      <table v-show="!initializing" id="AllPropertiesTable" class="table table-borderless">
                        <thead>
                          <tr>
                            <th>Full Name</th>
                            <th>Property</th>
                            <th>Unit No</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr v-for="tenant in tenants" :key="tenant.id">
                            <td>{{ tenant.first_name }} {{ tenant.last_name }}</td>
                            <td>{{ tenant.property.name }}</td>
                            <td>{{ tenant.unit?.unit_number ?? 'N/A' }}</td>
                            <td>
                              <span v-if="tenant.status == 0" class="badge bg-warning text-dark">
                                <i class="bi bi-exclamation-triangle me-1"></i> Vacated
                              </span>
                              <span v-else-if="tenant.status == 1" class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i> Renting
                              </span>
                              <span v-else class="badge bg-light text-dark">
                                <i class="bi bi-star me-1"></i> Closed
                              </span>
                            </td>
                            <td>
                              <div class="btn-group" role="group">
                                <button
                                  type="button"
                                  class="btn btn-sm btn-primary rounded-pill dropdown-toggle"
                                  style="background-color: darkgreen; border-color: darkgreen;"
                                  data-bs-toggle="dropdown"
                                >
                                  Action
                                </button>
                                <div class="dropdown-menu">
                                  <a class="dropdown-item" @click="viewTenant(tenant)" href="#">
                                    <i class="ri-eye-fill mr-2"></i>View
                                  </a>
                                  <a @click="navigateTo('/pmstenantinvoices/' + tenant.id)" class="dropdown-item" href="#">
                                    <i class="ri-eye-fill mr-2"></i>View Invoices
                                  </a>
                                  <a v-if="editTenantPermission" @click="editTenant(tenant)" class="dropdown-item" href="#">
                                    <i class="ri-pencil-fill mr-2"></i>Edit
                                  </a>
                                  <a v-if="tenant.status == 1 && vacateTenantPermission" @click="vacateTenant(tenant.id)" class="dropdown-item" href="#">
                                    <i class="ri-eye-close-fill mr-2"></i>Vacate
                                  </a>
                                  <a v-if="tenant.status == 2" @click="reopenTenant(tenant.id)" class="dropdown-item" href="#">
                                    <i class="ri-refresh-fill mr-2"></i>Reopen
                                  </a>
                                  <a v-if="deleteTenantPermission" @click="deleteTenant(tenant.id)" class="dropdown-item" href="#">
                                    <i class="ri-delete-bin-line mr-2"></i>Delete
                                  </a>
                                </div>
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                      <!--show total tenants-->
                        <div><strong>Total Tenants: {{tenants.length}}</strong></div>
                    </div>
    
                  </div>
                </div><!-- End Top Selling -->

                <!-- Modal -->
                <div class="modal fade" id="viewTenantModal" tabindex="-1" aria-labelledby="viewTenantModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="viewTenantModalLabel">View Tenant</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p v-if="selectedTenant.first_name">
                              <strong>Full Name:</strong> {{ selectedTenant.first_name }} {{ selectedTenant.last_name }}
                            </p>
                            <p v-if="selectedTenant.phone_number">
                              <strong>Phone Number:</strong> {{ selectedTenant.phone_number }}
                            </p>
                            <p v-else>
                              <strong>Phone Number:</strong> N/A
                            </p>
                            <p v-if="selectedTenant.email_address">
                              <strong>Email Address:</strong> {{ selectedTenant.email_address }}
                            </p>
                            <p v-else>
                              
                            </p>
                            <p>added on {{ format_date(selectedTenant.created_at) }}</p>

                            
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                </div>

                <!--Add Tenant Modal -->
                <div class="modal fade" id="AddTenantModal" tabindex="-1" aria-labelledby="AddTenantModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="AddTenantModalLabel">Add Tenant</h5>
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
                                        <label for="inputPassword" class="form-label">Middle Name</label>
                                        <div class="col-sm-12">
                                          <input
                                              type="text"
                                              placeholder="Middle Name"
                                              id="middle_name"
                                              name="middle_name"
                                              v-model="form.middle_name"
                                              class="form-control"
                                              required=""
                                          />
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
                                    <div class="col-sm-6">
                                        <label for="inputPassword" class="form-label">ID Number*</label>
                                        <div class="col-sm-12">
                                          <input
                                              type="text"
                                              placeholder="ID Number"
                                              id="title"
                                              name="title"
                                              v-model="form.id_number"
                                              class="form-control"
                                              required=""
                                          />
                                          <div class="invalid-feedback">Please enter ID number!</div>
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
                                    <div class="col-sm-6">
                                        <label for="inputPassword" class="form-label">Email Address*</label>
                                        <div class="col-sm-12">
                                          <input
                                              type="text"
                                              placeholder="Email Address"
                                              id="email_address"
                                              name="email_address"
                                              v-model="form.email_address"
                                              class="form-control"
                                              required=""
                                          />
                                          <div class="invalid-feedback">Please enter email address!</div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="inputPassword" class="form-label">Phone Number*</label>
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
                                  <div class="row mb-3"></div>
                                  <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="validationCustom04" class="form-label"
                                        >Property*</label
                                        >
                                        <div class="col-sm-12">

                                          <input
                                            type="text"
                                            id="property"
                                            v-model="searchQuery"
                                            @input="filterProperties"
                                            placeholder="Search property..."
                                            class="form-control"
                                          />
                                          <select @change="getUnits" v-model="form.pms_property_id" class="form-control" size="5">
                                            <option
                                              v-for="property in filteredProperties"
                                              :key="property.id"
                                              :value="property.id"
                                            >
                                              {{ property.name }} 
                                            </option>
                                          </select>
                  
                                          <div class="invalid-feedback" v-if="!form.pms_property_id">Please select property!</div>
                                        </div>
                                    </div>  
                                    <div class="col-sm-6">
                                        <label for="validationCustom04" class="form-label"
                                        >Unit*</label
                                        >
                                        <div class="col-sm-12">
                                          <select @change="getUnitInfo" :disabled="!form.pms_property_id" name="unit" v-model="form.pms_unit_id" class="form-select" id="unit">
                                              <option value="0" selected disabled>Select Unit</option>
                                              <option v-for="unit in propunits" :value="unit.id"
                                              :selected="unit.id == form.unit_id" :key="unit.id">{{ unit.unit_number}}</option>
                  
                                          </select>
                  
                                          <div class="invalid-feedback" v-if="!form.pms_unit_id">Please select unit!</div>
                                          <div v-if="showNoUnitsMessage" class="text-danger">No units available for selected property.</div>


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

                <!--Edit Tenant Modal -->
                <div class="modal fade" id="EditTenantModal" tabindex="-1" aria-labelledby="EditTenantModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="EditTenantModalLabel">Edit Tenant</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
    
                                <div class="row m-auto p-auto justify-content- g-3 needs-validation" novalidate="" autocomplete="off">
                                  <div class="row  mb-3"></div>
                  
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
                                        <div class="col-sm-10">
                                          <input
                                              type="text"
                                              placeholder="First Name"
                                              id="title"
                                              name="title"
                                              v-model="data.first_name"
                                              class="form-control"
                                              required=""
                                          />
                                          <div class="invalid-feedback">Please enter title!</div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="inputPassword" class="form-label">Middle Name*</label>
                                        <div class="col-sm-10">
                                          <input
                                              type="text"
                                              placeholder="Middle Name"
                                              id="title"
                                              name="title"
                                              v-model="data.middle_name"
                                              class="form-control"
                                              required=""
                                          />
                                          <div class="invalid-feedback">Please enter title!</div>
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
                                      <div class="col-sm-6">
                                        <label for="inputPassword" class="form-label">Last Name*</label>
                                        <div class="col-sm-10">
                                          <input
                                              type="text"
                                              placeholder="Last Name"
                                              id="title"
                                              name="title"
                                              v-model="data.last_name"
                                              class="form-control"
                                              required=""
                                          />
                                          <div class="invalid-feedback">Please enter title!</div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="inputPassword" class="form-label">Email Address*</label>
                                        <div class="col-sm-10">
                                          <input
                                              type="text"
                                              placeholder="Email Address"
                                              id="title"
                                              name="title"
                                              v-model="data.email_address"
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
                                        <label for="inputPassword" class="form-label">ID Number*</label>
                                        <div class="col-sm-10">
                                          <input
                                              type="text"
                                              placeholder="ID Number"
                                              id="title"
                                              name="title"
                                              v-model="data.id_number"
                                              class="form-control"
                                              required=""
                                          />
                                          <div class="invalid-feedback">Please enter title!</div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="inputPassword" class="form-label">Phone Number*</label>
                                        <div class="col-sm-10">
                                          <input
                                              type="text"
                                              placeholder="Phone Number"
                                              id="title"
                                              name="title"
                                              v-model="data.phone_number"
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
                                        <label for="validationCustom04" class="form-label"
                                        >Property*</label
                                        >
                                        <div class="col-sm-10">
                                          <select @change="getUnits" name="landlord" v-model="data.pms_property_id" class="form-select" id="">
                                              <option value="0" selected disabled>Select Property</option>
                                              <option v-for="property in properties" :value="property.id"
                                              :selected="property.id == data.pms_property_id" :key="property.id">{{ property.name}} </option>
                  
                                          </select>
                  
                                        <div class="invalid-feedback">Please enter category!</div>
                                        </div>
                                    </div>  
                                    <div class="col-sm-6">
                                        <label for="validationCustom04" class="form-label"
                                        >Unit*<p>Current Unit: <strong>{{unitNumber}}</strong></p></label
                                        >
                                        <div class="col-sm-10">
                                          <select :disabled="!data.pms_property_id" name="unit" v-model="form.pms_unit_id" class="form-select" id="">
                                              <option value="0" selected disabled>Select Unit</option>
                                              <option v-for="unit in propunits" :value="unit.id"
                                              :selected="unit.id == data.unit_id" :key="unit.id">{{ unit.unit_number}}</option>
                  
                                          </select>
                  
                                        <div class="invalid-feedback">Please enter category!</div>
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
     import moment from 'moment';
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
          tenants: [],
          categories: [],
          user: [],
          propunits: [],
          properties: [],
          searchQuery: '',
          filteredProperties: [],
          form:
          {
            first_name: '',
            middle_name: '',
            last_name: '',
            id_number: '',
            email_address: '',
            phone_number: '',
            mpesa_code: '',
            balance: '',
            pms_property_id: '',
            pms_unit_id: ''
          },
          data:
          {
            first_name: '',
            middle_name: '',
            last_name: '',
            id_number: '',
            email_address: '',
            phone_number: '',
            mpesa_code: '',
            balance: '',
            pms_property_id: '',
            pms_unit_id: ''
          },
          selectedTenant: '',
          addTenantPermission: '',
          editTenantPermission: '',
          deleteTenantPermission: '',
          vacateTenantPermission: '',
          initializing: true

        }
      },
      methods: {
        addTenant()
        {
          // Show the modal after fetching data
          const modal = new bootstrap.Modal(document.getElementById('AddTenantModal'));
          modal.show();          
        },
        submit() {
          if (this.validateForm()) {        

            this.submitForm(); 
          }           
        },
        async submitForm() {
        try {
          // Create tenant and wait for response
          const response = await axios.post("/api/tenants", this.form);
          console.log(response);
          this.createdTenantId = response.data.tenant.id;

          // Show success notification
          toast.fire('Success!', 'Tenant added!', 'success');

           // Close the modal after submit
           const modal = bootstrap.Modal.getInstance(document.getElementById('AddTenantModal'));
            modal.hide();
            this.form = '';
            this.loadLists();

        } catch (error) {
          console.error("Error occurred:", error);

          // Display error message if available
          Swal.fire(
            'Error!',
            error.response?.data?.message || 'An error occurred while adding the role.',
            'error'
          );
        }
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
          if (!this.form.pms_property_id) {
              isValid = false;
              document.getElementById('property').classList.add('is-invalid');
          } else {
              document.getElementById('property').classList.remove('is-invalid');
          }
          if (!this.form.pms_unit_id) {
              isValid = false;
              document.getElementById('unit').classList.add('is-invalid');
          } else {
              document.getElementById('unit').classList.remove('is-invalid');
          }
          return isValid;
       }, 
       editTenant(tenant)
       {
        this.data = tenant;
        // Show the modal after fetching data
        const modal = new bootstrap.Modal(document.getElementById('EditTenantModal'));
        modal.show();
       },
       submitChanges(){
          axios.put("/api/pmstenant/"+this.data.id, this.data)
          .then(function (response) {
             // this.step = 1;
             toast.fire(
                'Success!',
                'Tenant updated!',
                'success'
             )


          })
          .catch(function (error) {
             console.log(error);
             // Swal.fire(
             //    'error!',
             //    // phone_error + id_error + pass_number,
             //    'error'
             // )
          });
          // Close the modal after submit
          const modal = bootstrap.Modal.getInstance(document.getElementById('EditTenantModal'));
          modal.hide();
          this.loadLists();
       },
        format_date(value){
          if(value){
            return moment(String(value)).format('lll')
          }
        },
        viewTenant(tenant)
        {
          this.selectedTenant = tenant;
          // Show the modal after fetching data
          const modal = new bootstrap.Modal(document.getElementById('viewTenantModal'));
          modal.show();
        },

        getPhoto()
        {
            return "/storage/properties/";
        },
        navigateTo(location){
            this.$router.push(location)
        },  
        filterProperties() {
          const query = this.searchQuery.toLowerCase();
          this.filteredProperties = this.properties.filter(property => {
            const fullName = `${property.name}`.toLowerCase();
            return fullName.includes(query);
          });
        },
        vacateTenant(id){
          axios.put('api/vacatetenant/'+ id).then(() => {
            toast.fire(
              'Successful',
              'Tenant has been vacated',
              'success'
            ); 


            this.loadLists();                    
          }).catch(() => {
              console.log('error')
          })
        },
        reopenTenant(id){
          axios.put('api/reopentenant/'+ id).then(() => {
            toast.fire(
              'Successful',
              'tenant has been reopened',
              'success'
            ); 
            this.loadLists();                    
          }).catch(() => {
              console.log('error')
          })
        },
        deleteTenant(id){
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
                  axios.delete('/api/pmstenant/'+id).then(() => {
                  toast.fire(
                    'Deleted!',
                    'Tenant has been deleted.',
                    'success'
                  )

                  // Register activity after tenant deletion
                  const payload = {
                    description: `${this.current_user} deleted tenant ID ${id}`,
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
        getUnits() {
             axios.get('/api/pmsvacantunits/'+this.form.pms_property_id).then((response) => {
     
             this.propunits = response.data.units;
             console.log("props", response)
    
             });

         // try {
         //   //const propunits = this.units.find(unit => unit.pms_property_id === this.form.pms_property_id);
         //   this.propunits = this.units.filter(item => item.pms_property_id === this.form.pms_property_id && item.status === 0);

         //   console.log("amoit", this.propunits)
         // } catch (error) {
         //   console.error(error);
         // }
       }, 
       getUnitInfo()
       {
            axios.get('/api/pmsunit/'+this.form.pms_unit_id).then((response) => {
     
             this.unitinfo = response.data.unit;
             this.deposit = parseInt(this.unitinfo.deposit);
             this.monthly_rent = parseInt(this.unitinfo.monthly_rent);
             this.garbage_fee = parseInt(this.unitinfo.garbage_fee);
             this.security_fee = parseInt(this.unitinfo.security_fee);
             this.water_deposit = parseInt(this.unitinfo.water_deposit);
             this.electricity_deposit = parseInt(this.unitinfo.electricity_deposit);
             this.depositAmount = this.unitinfo.deposit;
             this.monthRent = this.unitinfo.monthly_rent;
             this.garbageFee = this.unitinfo.garbage_fee;
             this.securityFee = this.unitinfo.security_fee;
             this.waterDeposit = this.unitinfo.water_deposit;
             this.electricityDeposit = this.unitinfo.electricity_deposit;
             this.waterDeposit = this.unitinfo.water_deposit;
             this.depositRent = this.deposit + this.monthly_rent + this.garbage_fee + this.security_fee + this.water_deposit + this.electricity_deposit;
             this.unitNumber = this.unitinfo.unit_number;
             this.unitId = this.unitinfo.id;
             console.log("unitinfo", response)
    
             });
       }, 
        loadLists() {
          this.initializing = true; // Start spinner
          axios.get('/api/lists/tenants')
            .then((response) => {
              this.properties = response.data.pmsproperties;
              this.filteredProperties = this.properties;
              this.units = response.data.units;
              this.tenants = response.data.pmstenants;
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
      computed: {
        showNoUnitsMessage() {
          return !this.propunits || this.propunits.length === 0;
        }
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
    
    
    