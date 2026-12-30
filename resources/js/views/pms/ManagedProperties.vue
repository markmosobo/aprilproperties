<template>
    <TheMaster>
        <section class="section dashboard">
          <div class="row">
    
                <!-- Top Selling -->
                <div class="col-12">
                  <div class="card top-selling overflow-auto">
    
                    <div class="filter">
                    <!--<a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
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
                        <!-- All Managed Properties <span>| Properties under management</span> -->
                      </h5>
                      <p class="card-text">
                        <div class="row">
                          <div class="col d-flex">
                         
                            <!-- <router-link  v-if="addPropertyPermission" to="/add-pmsproperty" custom v-slot="{ href, navigate, isActive }"> -->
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
                                     <a @click="navigateTo('/pmstenants' )" class="dropdown-item" href="#"><i class="ri-user-fill mr-2"></i>Tenants</a>
                                    <a @click="navigateTo('/pmslandlords' )" class="dropdown-item" href="#"><i class="ri-user-fill mr-2"></i>Landlords</a>
                                </div>
                              </div>
                            </div>
                        </div>  
            
                      </p>

<div class="row mb-3 align-items-center">
  <!-- Search -->
  <div class="col-md-6 mb-2 mb-md-0">
    <input
      type="text"
      class="form-control"
      v-model="searchTerm"
      @input="currentPage = 1"
      placeholder="Search property or landlord..."
    />
  </div>

  <!-- Page size -->
  <div class="col-md-6 d-flex justify-content-md-end align-items-center">
    <label class="me-2 mb-0">Show</label>

    <select
      class="form-select form-select-sm"
      style="width: 85px;"
      v-model.number="pageSize"
      @change="currentPage = 1"
    >
      <option :value="10">10</option>
      <option :value="25">25</option>
      <option :value="50">50</option>
      <option :value="100">100</option>
    </select>

    <span class="ms-2">entries</span>
  </div>
</div>

<table id="AllPropertiesTable" class="table table-borderless align-middle">
  <thead>
    <tr>
      <th scope="col">Name</th>
      <th scope="col">Landlord</th>
      <th scope="col">Number of Units</th>
      <th scope="col">Action</th>
    </tr>
  </thead>

  <!-- Loading -->
  <tbody v-if="initializing">
    <tr>
      <td colspan="4" class="text-center py-4">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </td>
    </tr>
  </tbody>

  <!-- No matching records -->
  <tbody v-else-if="filteredProperties.length === 0">
    <tr>
      <td colspan="4" class="text-center py-4 text-muted">
        {{ searchTerm ? 'No matching properties found.' : 'No properties found.' }}
      </td>
    </tr>
  </tbody>

  <!-- Property records -->
  <tbody v-else>
    <tr v-for="property in paginatedProperties" :key="property.id">

      <td>{{ property.name }}</td>

      <td>
        {{ property.landlord?.first_name || '' }}
        {{ property.landlord?.last_name || '' }}
      </td>

      <td>{{ property.units?.length || 0 }}</td>

      <td>
        <div class="btn-group" role="group">
          <button
            type="button"
            style="background-color: darkgreen; border-color: darkgreen;"
            class="btn btn-sm btn-primary rounded-pill dropdown-toggle"
            data-bs-toggle="dropdown"
            aria-expanded="false"
          >
            Action
          </button>

          <div class="dropdown-menu">

            <a
              @click.prevent="viewProperty(property)"
              class="dropdown-item"
              href="#"
            >
              <i class="ri-eye-fill mr-2"></i> View
            </a>

            <a
              @click.prevent="navigateTo('/pmsunits/' + property.id)"
              class="dropdown-item"
              href="#"
            >
              <i class="ri-building-fill mr-2"></i> View Units
            </a>

            <!-- <a
              @click.prevent="navigateTo('/pmstenants?property_id=' + property.id)"
              class="dropdown-item"
              href="#"
            >
              <i class="ri-user-search-line mr-2"></i> View Tenants
            </a> -->

            <a
              @click.prevent="navigateTo('/propertyawaitinginvoicing/' + property.id)"
              class="dropdown-item"
              href="#"
            >
              <i class="ri-file-list-2-fill mr-2"></i> Awaiting Invoicing
            </a>

            <a
              @click.prevent="navigateTo('/propertyinvoicestosettle/' + property.id)"
              class="dropdown-item"
              href="#"
            >
              <i class="ri-file-edit-fill mr-2"></i> Invoices to Settle
            </a>

            <a
              v-if="editPropertyPermission"
              @click.prevent="editProperty(property)"
              class="dropdown-item"
              href="#"
            >
              <i class="ri-pencil-fill mr-2"></i> Edit
            </a>

            <a
              v-if="deletePropertyPermission"
              @click.prevent="deleteProperty(property.id)"
              class="dropdown-item"
              href="#"
            >
              <i class="ri-delete-bin-line mr-2"></i> Delete
            </a>

          </div>
        </div>
      </td>

    </tr>
  </tbody>
</table>

<div
  v-if="!initializing && filteredProperties.length > 0"
  class="row align-items-center mt-3 mb-3"
>
  <div class="col-md-6 text-muted mb-2 mb-md-0">
    Showing {{ paginationStart }} to {{ paginationEnd }}
    of {{ filteredProperties.length }} properties
  </div>

  <div class="col-md-6">
    <nav aria-label="Properties pagination">
      <ul class="pagination pagination-sm justify-content-md-end mb-0">

        <li class="page-item" :class="{ disabled: currentPage === 1 }">
          <button
            class="page-link"
            :disabled="currentPage === 1"
            @click="goToPage(currentPage - 1)"
          >
            Previous
          </button>
        </li>

        <li
          v-for="page in visiblePages"
          :key="page"
          class="page-item"
          :class="{ active: currentPage === page }"
        >
          <button
            class="page-link"
            @click="goToPage(page)"
            :style="currentPage === page
              ? 'background-color: darkgreen; border-color: darkgreen;'
              : ''"
          >
            {{ page }}
          </button>
        </li>

        <li class="page-item" :class="{ disabled: currentPage === totalPages }">
          <button
            class="page-link"
            :disabled="currentPage === totalPages"
            @click="goToPage(currentPage + 1)"
          >
            Next
          </button>
        </li>

      </ul>
    </nav>
  </div>
</div>
    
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
                            <p v-if="selectedProperty">
                              <strong>Name:</strong> {{ selectedProperty.name }} 
                            </p>
                            <p v-if="selectedProperty.units_no">
                              <strong>Units:</strong> {{ selectedProperty.units_no }}
                            </p>
                            <p v-else>
                              
                            </p>
                            <p v-if="selectedProperty.landlord">
                              <strong>Landlord:</strong> {{ selectedProperty.landlord.first_name }} {{ selectedProperty.landlord.last_name }}
                            </p>
                            <p v-else>
                              <strong>Landlord:</strong> N/A
                            </p>                            <p v-if="selectedProperty.commission !==null">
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
                                              <input type="text" placeholder="Name" id="title" v-model="form.name" name="title" class="form-control"
                                                required />
                                              <div class="invalid-feedback" v-if="!form.name">Please enter name</div>
                                          </div>
                                        </div>
                                        <div class="col-sm-6">
                                          <label for="units_no" class="form-label">Number of Units*</label>
                                          <div class="col-sm-12">
                                              <input type="number" placeholder="Number of Units" v-model="form.units_no" id="units_no" name="units_no" class="form-control"
                                                required />
                                              <div class="invalid-feedback" v-if="!form.units_no">Please enter number of units</div>
                                          </div>
                                        </div>
                    
                                    </div>
                                    <div class="row mb-3"></div>
                                    <div class="form-group row">
                                      <div class="col-sm-12">
                                          <label for="landlord" class="form-label">Landlord*<p>in case landlord is not listed, click <strong @click="addLandlord">here</strong> to add</p></label>
                                          <div class="col-sm-12">
                                            <input
                                              type="text"
                                              v-model="searchQuery"
                                              @input="filterLandlords"
                                              placeholder="Search landlord..."
                                              class="form-control"
                                            />
                                            <select v-model="form.landlord_id" class="form-control" size="5">
                                              <option
                                                v-for="landlord in filteredLandlords"
                                                :key="landlord.id"
                                                :value="landlord.id"
                                              >
                                                {{ landlord.first_name }} {{ landlord.last_name }} - {{ landlord.phone_no ?? 'N/A' }}
                                              </option>
                                            </select>
                    
                                          <div class="invalid-feedback" v-if="!form.landlord_id">Please select a landlord</div>
                                          </div>
                                      </div>                
                                              <!--             <div class="col-sm-6">
                                          <label for="commission" class="form-label">% of Commission*
                                              <p>the percentage to be deducted from the total rent collected. Click <strong @click="showFixed">here</strong> to add fixed amount</p>
                                          </label>
                                          <div class="col-sm-10">
                                              <input v-if="!showFixedCommission" type="text" placeholder="Write in decimal e.g 0.05" v-model="form.commission" id="commission" name="commission" class="form-control" required />
                                              <input v-else type="text" placeholder="Fixed commission amount" v-model="form.fixed_commission" id="fixedCommission" name="fixedCommission" class="form-control" required />
                                          </div>
                                      </div> -->
                                  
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
                                              <input type="text" placeholder="Name" id="title" v-model="form.name" name="title" class="form-control"
                                                required />
                                              <div class="invalid-feedback" v-if="!form.name">Please enter name</div>
                                          </div>
                                        </div>
                                      <div class="col-sm-6">
                                          <label for="landlord" class="form-label">Landlord*<p>in case landlord is not listed, click <strong @click="addLandlord">here</strong> to add</p></label>
                                          <div class="col-sm-12">
                                            <input
                                              id="landlord"
                                              type="text"
                                              v-model="searchQuery"
                                              @input="filterLandlords"
                                              placeholder="Search landlord..."
                                              class="form-control"
                                            />
                                            <select v-model="form.landlord_id" class="form-control" size="5">
                                              <option
                                                v-for="landlord in filteredLandlords"
                                                :key="landlord.id"
                                                :selected="landlord.id == form.landlord_id"
                                                :value="landlord.id"
                                              >
                                                {{ landlord.first_name }} {{ landlord.last_name }} - {{ landlord.phone_no ?? 'N/A' }}
                                              </option>
                                            </select>

                    
                                          <div class="invalid-feedback" v-if="!form.landlord_id">Please select a landlord</div>
                                          </div>
                                      </div>                      
                    
                                    </div>
                                    <div class="row mb-3"></div>
                                    <div v-if="victoriaId !== 5" class="form-group row">
                                      <div class="col-sm-6">
                                          <label for="title" class="form-label">Paybill Number*</label>
                                          <div class="col-sm-12">
                                              <input type="text" placeholder="Paybill Number" id="title" v-model="form.paybill_number" name="title" class="form-control"
                                                required />
                                              <div class="invalid-feedback" v-if="!form.name">Please enter name</div>
                                          </div>
                                        </div>              
                                      <div class="col-sm-6">
                                          <label for="title" class="form-label">Account Number*</label>
                                          <div class="col-sm-12">
                                              <input type="text" placeholder="Account Number" id="title" v-model="form.account_number" name="title" class="form-control"
                                                required />
                                              <div class="invalid-feedback" v-if="!form.name">Please enter name</div>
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
                                        <div class="col-sm-12 input-group">
                                            <input
                                                type="number"
                                                placeholder="Commission Percentage"
                                                id="commission"
                                                name="commission"
                                                v-model="form.commission"
                                                :disabled="disableCommission"                            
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
                                                v-model="form.fixed_commission"
                                                :disabled="disableFixedCommission"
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
                                <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click.prevent="submitLandlord()">Save changes</button>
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
searchTerm: '',
currentPage: 1,
pageSize: 10,          
          properties: [],
          categories: [],
          propertytypes: [],
          user: [],
          victoriaId: '',
          searchQuery: '',
          filteredLandlords: [],
          selectedProperty: {},
          form: {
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
computed: {
  filteredProperties() {
    const query = this.searchTerm.trim().toLowerCase();

    if (!query) {
      return this.properties;
    }

    return this.properties.filter(property => {
      const propertyName = property.name || '';

      const landlordFirstName = property.landlord?.first_name || '';
      const landlordLastName = property.landlord?.last_name || '';

      const landlordName = `${landlordFirstName} ${landlordLastName}`;

      return (
        propertyName.toLowerCase().includes(query) ||
        landlordName.toLowerCase().includes(query)
      );
    });
  },

  totalPages() {
    return Math.max(
      1,
      Math.ceil(this.filteredProperties.length / this.pageSize)
    );
  },

  paginatedProperties() {
    const start = (this.currentPage - 1) * this.pageSize;

    return this.filteredProperties.slice(
      start,
      start + this.pageSize
    );
  },

  paginationStart() {
    return this.filteredProperties.length === 0
      ? 0
      : (this.currentPage - 1) * this.pageSize + 1;
  },

  paginationEnd() {
    return Math.min(
      this.currentPage * this.pageSize,
      this.filteredProperties.length
    );
  },

  visiblePages() {
    const start = Math.max(
      1,
      Math.min(this.currentPage - 2, this.totalPages - 4)
    );

    const end = Math.min(this.totalPages, start + 4);

    return Array.from(
      { length: end - start + 1 },
      (_, index) => start + index
    );
  }
},      
      methods: {
goToPage(page) {
  if (page < 1 || page > this.totalPages) {
    return;
  }

  this.currentPage = page;
},        
        filterLandlords() {
          const query = this.searchQuery.toLowerCase();
          this.filteredLandlords = this.landlords.filter(landlord => {
            const fullName = `${landlord.first_name} ${landlord.last_name}`.toLowerCase();
            return fullName.includes(query);
          });
        },
        addLandlord()
        {
          // Show the modal after fetching data
          const modal = new bootstrap.Modal(document.getElementById('AddLandlordModal'));
          modal.show();
        },
        async submitLandlord() {
            if (this.validateLandlordForm()) {

                // Start submitting process
                this.submitting = true;
                
                try {
                    // Simulate asynchronous submission process (you would replace this with your actual submission logic)
                    await this.submitLandlordForm();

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
        validateLandlordForm() {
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
       async submitLandlordForm() {
          try {
            // Create landlord and wait for the response
            const response = await axios.post("api/landlords", this.form);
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
                this.form = '';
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
        viewProperty(property)
        {
          this.selectedProperty = property;
          console.log("pussy",this.selectedProperty)
          // Show the modal after fetching data
          const modal = new bootstrap.Modal(document.getElementById('viewPropertyModal'));
          modal.show();
        },
        editProperty(property)
        {
          this.form = property;
          this.victoriaId = this.form.id;
          // Show the modal after fetching data
          const modal = new bootstrap.Modal(document.getElementById('EditPropertyModal'));
          modal.show();
        },
            
        async submitFormChanges() {
            if (this.validateFormChanges()) {
                this.submitting = true;
                try {
                    const response = await axios.put("/api/pmsproperty/"+this.form.id, this.form);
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
            if (!this.form.name) {
                isValid = false;
                document.getElementById('title').classList.add('is-invalid');
            } else {
                document.getElementById('title').classList.remove('is-invalid');
            }
            if (!this.form.landlord_id) {
                isValid = false;
                document.getElementById('landlord').classList.add('is-invalid');
            } else {
                document.getElementById('landlord').classList.remove('is-invalid');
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
              document.getElementById('title').classList.add('is-invalid');
          } else {
              document.getElementById('title').classList.remove('is-invalid');
          }
          if (!this.form.units_no) {
              isValid = false;
              document.getElementById('units_no').classList.add('is-invalid');
          } else {
              document.getElementById('units_no').classList.remove('is-invalid');
          }
          if (!this.form.landlord_id) {
              isValid = false;
              document.getElementById('landlord').classList.add('is-invalid');
          } else {
              document.getElementById('landlord').classList.remove('is-invalid');
          }
          return isValid;
      },        
      async submitForm() {
            if (this.validateForm()) {
                this.submitting = true;
                try {
                    // Create the property and wait for the response
                    const response = await axios.post("api/pmsproperties", this.form);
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
                    const activityResponse = await axios.post('api/activity', payload);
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
        getUserPermissions(id) {
          axios.get('api/userpermissions/' + id)
            .then((response) => {
              this.permissions = response.data.permissions;
              console.log(this.permissions)

              // Define the permission id you want to check for
              const requiredAddPermissionId = 16;
              const requiredEditPermissionId = 17;
              const requiredDeletePermissionId = 18;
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
                this.addPropertyPermission = true;
                console.log(`User has permission: ${this.addPropertyPermission}`);
              } else {
                // User does not have the required permission
                this.addPropertyPermission = false;
                console.log('User does not have the required permission');
              }

              if (hasEditPermission) {
                // User has the required permission, allow them to view things
                this.editPropertyPermission = true;
                console.log(`User has permission: ${this.editPropertyPermission}`);
              } else {
                // User does not have the required permission
                this.editPropertyPermission = false;
                console.log('User does not have the required permission');
              }

              if (hasDeletePermission) {
                // User has the required permission, allow them to view things
                this.deletePropertyPermission = true;
                console.log(`User has permission: ${this.deletePropertyPermission}`);
              } else {
                // User does not have the required permission
                this.deletePropertyPermission = false;
                console.log('User does not have the required permission');
              }
              })
              .catch(error => {
                console.error('Error fetching permissions:', error);
              });
        },
async loadLists() {
  this.initializing = true;

  try {
    const response = await axios.get('api/lists/properties');

    this.properties = response.data.pmsproperties || [];
    this.landlords = response.data.landlords || [];
    this.filteredLandlords = this.landlords;

    this.currentPage = 1;

    const payload = {
      description: `${this.current_user} viewed properties page`,
      user_id: this.current_user_id,
    };

    axios.post('/api/activity', payload).catch(error => {
      console.error('Activity logging error:', error);
    });

  } catch (error) {
    console.error('Error fetching properties:', error);

    toast.fire(
      'Error!',
      'Unable to load properties.',
      'error'
    );

  } finally {
    this.initializing = false;
  }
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
        console.log(this.user)
        this.currentUser = JSON.parse(localStorage.getItem('user')) || {};
        this.current_user_id = this.currentUser.id;
        this.current_user = this.currentUser.first_name + " " + this.currentUser.last_name;

      }
    }
    </script>
    
    
    