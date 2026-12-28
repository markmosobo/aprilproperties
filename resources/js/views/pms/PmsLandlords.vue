
<template>
  <TheMaster>
    <section class="section dashboard">
      <div class="row">
        <div class="col-12">
          <div class="card top-selling overflow-auto">
            <div class="card-body pb-0">
              <h5 class="card-title">
                All Landlords
                <span>| Landlords with agreements at April Properties</span>
              </h5>

              <div class="row mb-3">
                <div class="col d-flex">
                  <button
                    v-if="addLandlordPermission"
                    type="button"
                    class="btn btn-sm btn-primary rounded-pill"
                    style="background-color: darkgreen; border-color: darkgreen;"
                    @click="addLandlord"
                  >
                    Add Landlord
                  </button>
                </div>

                <div class="col-auto d-flex justify-content-end">
                  <div class="btn-group" role="group">
                    <button
                      type="button"
                      class="btn btn-sm btn-primary rounded-pill dropdown-toggle"
                      style="background-color: darkgreen; border-color: darkgreen;"
                      data-bs-toggle="dropdown"
                      aria-expanded="false"
                    >
                      <i class="ri-add-line"></i>
                    </button>

                    <div class="dropdown-menu">
                      <a
                        @click.prevent="navigateTo('/managedproperties')"
                        class="dropdown-item"
                        href="#"
                      >
                        <i class="ri-building-fill me-2"></i>Properties
                      </a>

                      <a
                        @click.prevent="navigateTo('/pmslandlords')"
                        class="dropdown-item"
                        href="#"
                      >
                        <i class="ri-user-fill me-2"></i>Landlords
                      </a>

                      <a
                        @click.prevent="navigateTo('/pmstenants')"
                        class="dropdown-item"
                        href="#"
                      >
                        <i class="ri-user-fill me-2"></i>Tenants
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Bulk SMS Toolbar -->
              <div class="row mb-3 align-items-center">
                <div class="col-md-8">
                  <div v-if="selectedLandlordIds.length > 0"
                      class="alert alert-success py-2 mb-0 d-flex align-items-center justify-content-between">

                    <span>
                      <strong>{{ selectedLandlordIds.length }}</strong>
                      landlord(s) selected
                    </span>

                    <div>
                      <button
                        type="button"
                        class="btn btn-sm btn-success me-2"
                        @click="openBulkSms"
                      >
                        <i class="fas fa-sms me-1"></i>
                        Send Bulk SMS
                      </button>

                      <button
                        type="button"
                        class="btn btn-sm btn-outline-secondary"
                        @click="clearLandlordSelection"
                      >
                        Clear Selection
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <div v-show="initializing" class="text-center my-4">
                <div class="spinner-border text-primary" role="status">
                  <span class="visually-hidden">Loading...</span>
                </div>
              </div>

              <table
                id="AlllandlordsTable"
                class="table table-borderless"
                v-show="!initializing"
              >
                <thead>
                  <tr>
                    <th scope="col" style="width: 40px;">
                      <input
                        type="checkbox"
                        class="form-check-input"
                        :checked="allSmsLandlordsSelected"
                        :disabled="smsEligibleLandlords.length === 0"
                        @change="toggleAllSmsLandlords($event.target.checked)"
                      />
                    </th>
                    <th scope="col">Landlord</th>
                    <th scope="col">Type</th>
                    <th scope="col">Email Address</th>
                    <th scope="col">Phone No.</th>
                    <th scope="col">Commission</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>

                <tbody>
                  <tr v-for="landlord in landlords" :key="landlord.id">
                    <td>
                      <input
                        type="checkbox"
                        class="form-check-input"
                        :checked="selectedLandlordIds.includes(String(landlord.id))"
                        :disabled="!landlord.phone_no"
                        @change="toggleLandlordSelection(landlord, $event.target.checked)"
                      />
                    </td>                    
                    <td>{{ landlordDisplayName(landlord) }}</td>

                    <td>
                      <span class="badge bg-secondary">
                        {{ landlord.landlord_type || 'individual' }}
                      </span>
                    </td>

                    <td>{{ landlord.email || 'N/A' }}</td>
                    <td>{{ landlord.phone_no || 'N/A' }}</td>
                    <td>{{ commissionDisplay(landlord) }}</td>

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
                          <a
                            @click.prevent="viewLandlord(landlord)"
                            class="dropdown-item"
                            href="#"
                          >
                            <i class="ri-eye-fill me-2"></i>View
                          </a>

                          <a
                            @click.prevent="navigateTo('/pmslandlordproperties/' + landlord.id)"
                            class="dropdown-item"
                            href="#"
                          >
                            <i class="ri-building-fill me-2"></i>View Properties
                          </a>

                          <a
                            v-if="editLandlordPermission"
                            @click.prevent="editLandlord(landlord)"
                            class="dropdown-item"
                            href="#"
                          >
                            <i class="ri-pencil-fill me-2"></i>Edit
                          </a>

                          <a
                            @click.prevent="openCustomSms(landlord)"
                            class="dropdown-item"
                            href="#"
                          >
                            <i class="fas fa-sms me-2 text-success"></i>
                            Send Custom SMS
                          </a>                          

                          <a
                            v-if="deleteLandlordPermission"
                            @click.prevent="deleteLandlord(landlord.id)"
                            class="dropdown-item"
                            href="#"
                          >
                            <i class="ri-delete-bin-line me-2"></i>Delete
                          </a>
                        </div>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- View Landlord Profile Modal -->
      <div
        class="modal fade"
        id="viewLandlordModal"
        tabindex="-1"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
          <div class="modal-content">

            <div class="modal-header">
              <div>
                <h5 class="modal-title">
                  {{ landlordDisplayName(viewData) }}
                </h5>

                <small class="text-muted">
                  Landlord Profile #{{ viewData.id || '—' }}
                </small>
              </div>

              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
              ></button>
            </div>

            <div class="modal-body">

              <div v-if="viewLoading" class="text-center py-5">
                <div class="spinner-border text-success"></div>
                <p class="mt-2">Loading landlord details...</p>
              </div>

              <div v-else>

                <!-- Overview -->
                <div class="row mb-4">

                  <div class="col-md-4">
                    <div class="card bg-light border-0">
                      <div class="card-body">
                        <small class="text-muted">
                          LANDLORD TYPE
                        </small>

                        <h5 class="text-capitalize mb-0">
                          {{ viewData.landlord_type || 'Individual' }}
                        </h5>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-4">
                    <div class="card bg-light border-0">
                      <div class="card-body">
                        <small class="text-muted">
                          PROPERTIES
                        </small>

                        <h4 class="mb-0">
                          {{ viewProperties.length }}
                        </h4>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-4">
                    <div class="card bg-light border-0">
                      <div class="card-body">
                        <small class="text-muted">
                          TOTAL UNITS
                        </small>

                        <h4 class="mb-0">
                          {{ viewTotalUnits }}
                        </h4>
                      </div>
                    </div>
                  </div>

                </div>

                <!-- Personal / Company Details -->
                <div class="card mb-4">

                  <div class="card-header bg-white">
                    <h6 class="mb-0">Landlord Information</h6>
                  </div>

                  <div class="card-body">
                    <div class="row">

                      <template v-if="viewData.landlord_type === 'company'">

                        <div class="col-md-6 mb-3">
                          <label class="text-muted small">
                            Company Name
                          </label>
                          <div class="fw-semibold">
                            {{ viewData.company_name || '—' }}
                          </div>
                        </div>

                        <div class="col-md-6 mb-3">
                          <label class="text-muted small">
                            Registration Number
                          </label>
                          <div class="fw-semibold">
                            {{ viewData.registration_number || '—' }}
                          </div>
                        </div>

                        <div class="col-md-6 mb-3">
                          <label class="text-muted small">
                            Contact Person
                          </label>
                          <div class="fw-semibold">
                            {{ viewData.contact_person || '—' }}
                          </div>
                        </div>

                      </template>

                      <template v-else>

                        <div class="col-md-6 mb-3">
                          <label class="text-muted small">
                            First Name
                          </label>
                          <div class="fw-semibold">
                            {{ viewData.first_name || '—' }}
                          </div>
                        </div>

                        <div class="col-md-6 mb-3">
                          <label class="text-muted small">
                            Last Name
                          </label>
                          <div class="fw-semibold">
                            {{ viewData.last_name || '—' }}
                          </div>
                        </div>

                        <div class="col-md-6 mb-3">
                          <label class="text-muted small">
                            National ID (NID)
                          </label>
                          <div class="fw-semibold">
                            {{ viewData.nid || '—' }}
                          </div>
                        </div>

                      </template>

                      <div class="col-md-6 mb-3">
                        <label class="text-muted small">
                          Email
                        </label>
                        <div class="fw-semibold">
                          {{ viewData.email || '—' }}
                        </div>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="text-muted small">
                          Phone Number
                        </label>
                        <div class="fw-semibold">
                          {{ viewData.phone_no || '—' }}
                        </div>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="text-muted small">
                          Postal Address
                        </label>
                        <div class="fw-semibold">
                          {{ viewData.postal_address || '—' }}
                        </div>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="text-muted small">
                          Physical Address
                        </label>
                        <div class="fw-semibold">
                          {{ viewData.physical_address || viewData.address || '—' }}
                        </div>
                      </div>

                    </div>
                  </div>
                </div>

                <!-- Commission -->
                <div class="card mb-4">

                  <div class="card-header bg-white">
                    <h6 class="mb-0">Commission Arrangement</h6>
                  </div>

                  <div class="card-body">
                    <div class="row">

                      <div class="col-md-6">
                        <label class="text-muted small">
                          Percentage Commission
                        </label>

                        <h5>
                          {{ viewData.commission !== null &&
                             viewData.commission !== undefined &&
                             viewData.commission !== ''
                              ? viewData.commission + '%'
                              : 'Not configured' }}
                        </h5>
                      </div>

                      <div class="col-md-6">
                        <label class="text-muted small">
                          Fixed Commission
                        </label>

                        <h5>
                          {{ viewData.fixed_commission !== null &&
                             viewData.fixed_commission !== undefined &&
                             viewData.fixed_commission !== ''
                              ? 'KSh ' + Number(viewData.fixed_commission).toLocaleString('en-KE')
                              : 'Not configured' }}
                        </h5>
                      </div>

                    </div>
                  </div>
                </div>

                <!-- Properties -->
                <div class="card mb-4">

                  <div class="card-header bg-white d-flex justify-content-between">
                    <h6 class="mb-0">Associated Properties</h6>

                    <span class="badge bg-success">
                      {{ viewProperties.length }}
                    </span>
                  </div>

                  <div class="card-body">

                    <div
                      v-if="viewProperties.length === 0"
                      class="text-center text-muted py-4"
                    >
                      No properties associated with this landlord.
                    </div>

                    <div
                      v-for="property in viewProperties"
                      :key="property.id"
                      class="border rounded p-3 mb-3"
                    >

                      <div class="d-flex justify-content-between">
                        <div>
                          <h6 class="mb-1">
                            {{ property.property_name ||
                               property.name ||
                               property.title ||
                               'Property #' + property.id }}
                          </h6>

                          <small class="text-muted">
                            {{ property.location ||
                               property.address ||
                               'Location not provided' }}
                          </small>
                        </div>

                        <span class="badge bg-light text-dark">
                          {{ (property.units || []).length }} Units
                        </span>
                      </div>

                      <hr>

                      <div class="row mb-3">

                        <div class="col-md-4">
                          <small class="text-muted">
                            Total Units
                          </small>

                          <h6>
                            {{ (property.units || []).length }}
                          </h6>
                        </div>

                        <div class="col-md-4">
                          <small class="text-muted">
                            Occupied Units
                          </small>

                          <h6 class="text-success">
                            {{ occupiedUnits(property) }}
                          </h6>
                        </div>

                        <div class="col-md-4">
                          <small class="text-muted">
                            Vacant Units
                          </small>

                          <h6 class="text-warning">
                            {{ vacantUnits(property) }}
                          </h6>
                        </div>

                      </div>

                      <div
                        v-if="property.units && property.units.length"
                        class="table-responsive"
                      >
                        <table class="table table-sm table-bordered mb-0">

                          <thead class="table-light">
                            <tr>
                              <th>Unit</th>
                              <th>Status</th>
                              <th>Monthly Rent</th>
                            </tr>
                          </thead>

                          <tbody>
                            <tr
                              v-for="unit in property.units"
                              :key="unit.id"
                            >
                              <td>
                                {{ unit.unit_name ||
                                   unit.name ||
                                   unit.unit_number ||
                                   'Unit #' + unit.id }}
                              </td>

                              <td>
                                {{ unit.status || 'Not specified' }}
                              </td>

                              <td>
                                {{ unit.monthly_rent !== null &&
                                   unit.monthly_rent !== undefined
                                    ? 'KSh ' + Number(unit.monthly_rent).toLocaleString('en-KE')
                                    : '—' }}
                              </td>
                            </tr>
                          </tbody>

                        </table>
                      </div>

                    </div>

                  </div>
                </div>

                <!-- Audit Information -->
                <div class="text-muted small">
                  Created: {{ formatViewDate(viewData.created_at) }}
                  |
                  Last Updated: {{ formatViewDate(viewData.updated_at) }}
                </div>

              </div>
            </div>

            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal"
              >
                Close
              </button>
            </div>

          </div>
        </div>
      </div>

      <!-- Add Landlord Modal -->
      <div
        class="modal fade"
        id="AddLandlordModal"
        tabindex="-1"
        aria-labelledby="AddLandlordModalLabel"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="AddLandlordModalLabel">
                Add Landlord
              </h5>

              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
              ></button>
            </div>

            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Landlord Type *</label>
                  <select
                    v-model="data.landlord_type"
                    class="form-select"
                  >
                    <option value="individual">Individual</option>
                    <option value="company">Company</option>
                  </select>
                </div>

                <template v-if="data.landlord_type === 'individual'">
                  <div class="col-md-6">
                    <label class="form-label">First Name *</label>
                    <input
                      type="text"
                      v-model.trim="data.first_name"
                      class="form-control"
                      placeholder="First Name"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Last Name *</label>
                    <input
                      type="text"
                      v-model.trim="data.last_name"
                      class="form-control"
                      placeholder="Last Name"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">National ID Number</label>
                    <input
                      type="text"
                      v-model.trim="data.nid"
                      class="form-control"
                      placeholder="National ID Number"
                    />
                  </div>
                </template>

                <template v-else>
                  <div class="col-md-6">
                    <label class="form-label">Company Name *</label>
                    <input
                      type="text"
                      v-model.trim="data.company_name"
                      class="form-control"
                      placeholder="Registered Company Name"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Contact Person *</label>
                    <input
                      type="text"
                      v-model.trim="data.contact_person"
                      class="form-control"
                      placeholder="Contact Person"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Registration Number</label>
                    <input
                      type="text"
                      v-model.trim="data.registration_number"
                      class="form-control"
                      placeholder="Company Registration Number"
                    />
                  </div>
                </template>

                <div class="col-md-6">
                  <label class="form-label">Email Address</label>
                  <input
                    type="email"
                    v-model.trim="data.email"
                    class="form-control"
                    placeholder="Email Address"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Phone Number</label>
                  <input
                    type="text"
                    v-model.trim="data.phone_no"
                    class="form-control"
                    placeholder="e.g. 07XXXXXXXX"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Postal Address</label>
                  <input
                    type="text"
                    v-model.trim="data.postal_address"
                    class="form-control"
                    placeholder="Postal Address"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Physical Address</label>
                  <input
                    type="text"
                    v-model.trim="data.physical_address"
                    class="form-control"
                    placeholder="Physical Address"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Commission Percentage</label>
                  <div class="input-group">
                    <input
                      type="number"
                      min="0"
                      max="100"
                      step="0.01"
                      v-model="data.commission"
                      @input="clearFixedModalCommission"
                      class="form-control"
                      placeholder="Percentage"
                    />
                    <span class="input-group-text">%</span>
                  </div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Fixed Commission</label>
                  <input
                    type="number"
                    min="0"
                    step="0.01"
                    v-model="data.fixed_commission"
                    @input="clearModalCommission"
                    class="form-control"
                    placeholder="Fixed Amount"
                  />
                </div>
              </div>
            </div>

            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal"
              >
                Close
              </button>

              <button
                type="button"
                class="btn btn-primary"
                style="background-color: darkgreen; border-color: darkgreen;"
                :disabled="submitting"
                @click="submit"
              >
                {{ submitting ? 'Saving...' : 'Save Landlord' }}
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Edit Landlord Modal -->
      <div
        class="modal fade"
        id="EditLandlordModal"
        tabindex="-1"
        aria-labelledby="EditLandlordModalLabel"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="EditLandlordModalLabel">
                Edit Landlord
              </h5>

              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
              ></button>
            </div>

            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Landlord Type *</label>
                  <select
                    v-model="form.landlord_type"
                    class="form-select"
                  >
                    <option value="individual">Individual</option>
                    <option value="company">Company</option>
                  </select>
                </div>

                <template v-if="form.landlord_type === 'individual'">
                  <div class="col-md-6">
                    <label class="form-label">First Name *</label>
                    <input
                      type="text"
                      v-model.trim="form.first_name"
                      class="form-control"
                      placeholder="First Name"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Last Name *</label>
                    <input
                      type="text"
                      v-model.trim="form.last_name"
                      class="form-control"
                      placeholder="Last Name"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">National ID Number</label>
                    <input
                      type="text"
                      v-model.trim="form.nid"
                      class="form-control"
                      placeholder="National ID Number"
                    />
                  </div>
                </template>

                <template v-else>
                  <div class="col-md-6">
                    <label class="form-label">Company Name *</label>
                    <input
                      type="text"
                      v-model.trim="form.company_name"
                      class="form-control"
                      placeholder="Registered Company Name"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Contact Person *</label>
                    <input
                      type="text"
                      v-model.trim="form.contact_person"
                      class="form-control"
                      placeholder="Contact Person"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Registration Number</label>
                    <input
                      type="text"
                      v-model.trim="form.registration_number"
                      class="form-control"
                      placeholder="Company Registration Number"
                    />
                  </div>
                </template>

                <div class="col-md-6">
                  <label class="form-label">Email Address</label>
                  <input
                    type="email"
                    v-model.trim="form.email"
                    class="form-control"
                    placeholder="Email Address"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Phone Number</label>
                  <input
                    type="text"
                    v-model.trim="form.phone_no"
                    class="form-control"
                    placeholder="e.g. 07XXXXXXXX"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Postal Address</label>
                  <input
                    type="text"
                    v-model.trim="form.postal_address"
                    class="form-control"
                    placeholder="Postal Address"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Physical Address</label>
                  <input
                    type="text"
                    v-model.trim="form.physical_address"
                    class="form-control"
                    placeholder="Physical Address"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Commission Percentage</label>
                  <div class="input-group">
                    <input
                      type="number"
                      min="0"
                      max="100"
                      step="0.01"
                      v-model="form.commission"
                      @input="clearFixedCommission"
                      class="form-control"
                      placeholder="Percentage"
                    />
                    <span class="input-group-text">%</span>
                  </div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Fixed Commission</label>
                  <input
                    type="number"
                    min="0"
                    step="0.01"
                    v-model="form.fixed_commission"
                    @input="clearCommission"
                    class="form-control"
                    placeholder="Fixed Amount"
                  />
                </div>
              </div>
            </div>

            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal"
              >
                Close
              </button>

              <button
                type="button"
                class="btn btn-primary"
                style="background-color: darkgreen; border-color: darkgreen;"
                :disabled="submitting"
                @click="submitChanges"
              >
                {{ submitting ? 'Updating...' : 'Save Changes' }}
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Individual Custom SMS Modal -->
      <div
        class="modal fade"
        id="LandlordCustomSmsModal"
        tabindex="-1"
        aria-hidden="true"
      >
        <div class="modal-dialog">
          <div class="modal-content">

            <div class="modal-header">
              <h5 class="modal-title">Send Custom SMS</h5>

              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
              ></button>
            </div>

            <div class="modal-body">

              <div class="alert alert-light border">
                <div>
                  <strong>Recipient:</strong>
                  {{ landlordDisplayName(customSmsLandlord) }}
                </div>

                <div>
                  <strong>Phone:</strong>
                  {{ customSmsLandlord.phone_no || 'No phone number' }}
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">SMS Message</label>

                <textarea
                  v-model="customSmsMessage"
                  class="form-control"
                  rows="5"
                  maxlength="5000"
                  placeholder="Type your message here..."
                ></textarea>

                <small class="text-muted">
                  {{ customSmsMessage.length }} / 5000 characters
                </small>
              </div>

            </div>

            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal"
              >
                Close
              </button>

              <button
                type="button"
                class="btn btn-success"
                :disabled="sendingCustomSms || !customSmsMessage.trim() || !customSmsLandlord.phone_no"
                @click="sendCustomSms"
              >
                {{ sendingCustomSms ? 'Sending...' : 'Send SMS' }}
              </button>
            </div>

          </div>
        </div>
      </div>

      <!-- Bulk SMS Modal -->
      <div
        class="modal fade"
        id="LandlordBulkSmsModal"
        tabindex="-1"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
          <div class="modal-content">

            <div class="modal-header">
              <h5 class="modal-title">Send Bulk SMS to Landlords</h5>

              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
              ></button>
            </div>

            <div class="modal-body">

              <div class="alert alert-info">
                You are about to send a common message to
                <strong>{{ selectedSmsLandlords.length }}</strong>
                landlord(s).
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">
                  Selected Recipients
                </label>

                <div class="border rounded p-2" style="max-height: 180px; overflow-y: auto;">
                  <div
                    v-for="landlord in selectedSmsLandlords"
                    :key="landlord.id"
                    class="d-flex justify-content-between border-bottom py-2"
                  >
                    <span>{{ landlordDisplayName(landlord) }}</span>
                    <small class="text-muted">{{ landlord.phone_no }}</small>
                  </div>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">SMS Message</label>

                <textarea
                  v-model="bulkSmsMessage"
                  class="form-control"
                  rows="5"
                  maxlength="5000"
                  placeholder="Type your bulk message here..."
                ></textarea>

                <small class="text-muted">
                  {{ bulkSmsMessage.length }} / 5000 characters
                </small>
              </div>

            </div>

            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal"
              >
                Close
              </button>

              <button
                type="button"
                class="btn btn-success"
                :disabled="sendingBulkSms || !bulkSmsMessage.trim() || selectedLandlordIds.length === 0"
                @click="sendBulkSms"
              >
                {{ sendingBulkSms ? 'Processing...' : 'Send Bulk SMS' }}
              </button>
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
import Swal from "sweetalert2";
import "jquery/dist/jquery.min.js";
import "datatables.net-dt/js/dataTables.dataTables";
import "datatables.net-dt/css/jquery.dataTables.min.css";
import $ from "jquery";

const toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
});

const emptyLandlord = () => ({
  landlord_type: "individual",
  first_name: "",
  last_name: "",
  company_name: "",
  contact_person: "",
  email: "",
  phone_no: "",
  nid: "",
  registration_number: "",
  postal_address: "",
  physical_address: "",
  address: "",
  commission: "",
  fixed_commission: "",
});

export default {
  components: {
    TheMaster,
  },

  data() {
    return {
      // Individual SMS
      customSmsLandlord: {},
      customSmsMessage: "",
      sendingCustomSms: false,

      // Bulk SMS
      selectedLandlordIds: [],
      selectedSmsLandlords: [],
      bulkSmsMessage: "",
      sendingBulkSms: false,      
      // Landlord profile
      viewData: {},
      viewProperties: [],
      viewLoading: false,

      // Landlord records
      landlords: [],

      // User information
      user: {},
      selectedLandlord: null,
      current_user: "",
      current_user_id: null,
      userId: null,
      permissions: [],

      // Forms
      form: emptyLandlord(),
      data: emptyLandlord(),

      // Permissions
      addLandlordPermission: false,
      editLandlordPermission: false,
      deleteLandlordPermission: false,

      // Loading states
      initializing: true,
      submitting: false,
    };
  },

  computed: {
    smsEligibleLandlords() {
      return this.landlords.filter(landlord =>
        !!String(landlord.phone_no || "").trim()
      );
    },

    allSmsLandlordsSelected() {
      return (
        this.smsEligibleLandlords.length > 0 &&
        this.smsEligibleLandlords.every(landlord =>
          this.selectedLandlordIds.includes(String(landlord.id))
        )
      );
    },    
    viewTotalUnits() {
      return this.viewProperties.reduce((total, property) => {
        const units = Array.isArray(property.units)
          ? property.units
          : [];

        return total + units.length;
      }, 0);
    },
  },

  methods: {
    // --------------------------------------------------
    // LANDLORD SMS MANAGEMENT
    // --------------------------------------------------

    // Select or deselect an individual landlord.
    toggleLandlordSelection(landlord, checked) {
      const id = String(landlord.id);

      if (checked) {
        if (!this.selectedLandlordIds.includes(id)) {
          this.selectedLandlordIds.push(id);
          this.selectedSmsLandlords.push({ ...landlord });
        }
      } else {
        this.selectedLandlordIds =
          this.selectedLandlordIds.filter(item => item !== id);

        this.selectedSmsLandlords =
          this.selectedSmsLandlords.filter(
            item => String(item.id) !== id
          );
      }
    },

    // Select or deselect all landlords with phone numbers.
    toggleAllSmsLandlords(checked) {
      if (checked) {
        this.smsEligibleLandlords.forEach(landlord => {
          const id = String(landlord.id);

          if (!this.selectedLandlordIds.includes(id)) {
            this.selectedLandlordIds.push(id);
            this.selectedSmsLandlords.push({ ...landlord });
          }
        });
      } else {
        this.clearLandlordSelection();
      }
    },

    // Clear all selected landlords.
    clearLandlordSelection() {
      this.selectedLandlordIds = [];
      this.selectedSmsLandlords = [];
    },

    // Open individual SMS modal.
    openCustomSms(landlord) {
      if (!landlord.phone_no) {
        toast.fire({
          icon: "warning",
          title: "This landlord has no registered phone number.",
        });
        return;
      }

      this.customSmsLandlord = { ...landlord };
      this.customSmsMessage = "";

      this.showModal("LandlordCustomSmsModal");
    },

    // Send individual custom SMS.
    async sendCustomSms() {
      if (this.sendingCustomSms) return;

      const landlord = this.customSmsLandlord;
      const message = this.customSmsMessage.trim();

      if (!landlord?.id || !message) {
        toast.fire({
          icon: "warning",
          title: "Please enter an SMS message.",
        });
        return;
      }

      this.sendingCustomSms = true;

      try {
        const response = await axios.post(
          `/api/pmslandlord/${landlord.id}/send-custom-sms`,
          { message }
        );

        if (response.data.status === false) {
          throw new Error(
            response.data.message || "SMS submission failed."
          );
        }

        toast.fire({
          icon: "success",
          title: "SMS submitted successfully.",
        });

        this.logActivity(
          `${this.current_user} sent a custom SMS to landlord ID ${landlord.id}`
        );

        this.hideModal("LandlordCustomSmsModal");

        this.customSmsLandlord = {};
        this.customSmsMessage = "";

      } catch (error) {
        console.error("Individual landlord SMS failed:", error);

        Swal.fire(
          "SMS Failed",
          error.response?.data?.message ||
            error.message ||
            "Unable to send SMS. Please try again.",
          "error"
        );

      } finally {
        this.sendingCustomSms = false;
      }
    },

    // Open bulk SMS modal.
    openBulkSms() {
      if (!this.selectedLandlordIds.length) {
        toast.fire({
          icon: "warning",
          title: "Please select at least one landlord.",
        });
        return;
      }

      this.bulkSmsMessage = "";

      this.showModal("LandlordBulkSmsModal");
    },

    // Submit bulk SMS.
    async sendBulkSms() {
      if (this.sendingBulkSms) return;

      const message = this.bulkSmsMessage.trim();

      if (!message || !this.selectedLandlordIds.length) {
        toast.fire({
          icon: "warning",
          title: "Select recipients and enter your message.",
        });
        return;
      }

      const confirmation = await Swal.fire({
        title: "Send Bulk SMS?",
        text: `You are about to send an SMS to ${this.selectedLandlordIds.length} landlord(s).`,
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#006400",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Yes, send SMS",
      });

      if (!confirmation.isConfirmed) return;

      this.sendingBulkSms = true;

      try {
        const response = await axios.post(
          "/api/pmslandlords/send-bulk-sms",
          {
            landlord_ids: this.selectedLandlordIds.map(Number),
            message,
          }
        );

        if (response.data.status === false) {
          throw new Error(
            response.data.message || "Bulk SMS failed."
          );
        }

        const summary = response.data.summary || {};

        this.hideModal("LandlordBulkSmsModal");

        this.logActivity(
          `${this.current_user} sent bulk SMS to ${summary.sent || 0} landlords`
        );

        this.clearLandlordSelection();
        this.bulkSmsMessage = "";

        await Swal.fire({
          title: "Bulk SMS Processing Complete",
          html: `
            <div class="text-start">
              <p><strong>Selected:</strong> ${summary.selected ?? 0}</p>
              <p class="text-success"><strong>Submitted:</strong> ${summary.sent ?? 0}</p>
              <p class="text-danger"><strong>Failed:</strong> ${summary.failed ?? 0}</p>
              <p class="text-warning"><strong>Skipped:</strong> ${summary.skipped ?? 0}</p>
            </div>
          `,
          icon: summary.failed > 0 ? "warning" : "success",
          confirmButtonColor: "#006400",
        });

      } catch (error) {
        console.error("Bulk landlord SMS failed:", error);

        Swal.fire(
          "Bulk SMS Failed",
          error.response?.data?.message ||
            error.message ||
            "Unable to process bulk SMS.",
          "error"
        );

      } finally {
        this.sendingBulkSms = false;
      }
    },
    // --------------------------------------------------
    // LANDLORD DISPLAY
    // --------------------------------------------------

    landlordDisplayName(landlord = {}) {
      if (landlord.landlord_type === "company") {
        return landlord.company_name || "Unnamed Company";
      }

      return [
        landlord.first_name,
        landlord.last_name,
      ].filter(Boolean).join(" ") || "Unnamed Landlord";
    },

    commissionDisplay(landlord) {
      if (
        landlord.commission !== null &&
        landlord.commission !== undefined &&
        landlord.commission !== ""
      ) {
        return `${landlord.commission}%`;
      }

      if (
        landlord.fixed_commission !== null &&
        landlord.fixed_commission !== undefined &&
        landlord.fixed_commission !== ""
      ) {
        return `KSh ${Number(
          landlord.fixed_commission
        ).toLocaleString("en-KE")}`;
      }

      return "N/A";
    },

    occupiedUnits(property) {
      const units = Array.isArray(property.units)
        ? property.units
        : [];

      return units.filter(unit =>
        String(unit.status || "")
          .toLowerCase()
          .includes("occupied")
      ).length;
    },

    vacantUnits(property) {
      const units = Array.isArray(property.units)
        ? property.units
        : [];

      return units.filter(unit =>
        String(unit.status || "")
          .toLowerCase()
          .includes("vacant")
      ).length;
    },

    formatViewDate(date) {
      if (!date) return "—";

      const parsed = new Date(date);

      return Number.isNaN(parsed.getTime())
        ? "—"
        : parsed.toLocaleDateString("en-KE");
    },

    // --------------------------------------------------
    // ACTIVITY LOGGING
    // --------------------------------------------------

    logActivity(description) {
      if (!this.current_user_id) return;

      axios.post("/api/activity", {
        description,
        user_id: this.current_user_id,
      }).catch(error => {
        console.error("Activity logging failed:", error);
      });
    },

    // --------------------------------------------------
    // BOOTSTRAP MODALS
    // --------------------------------------------------

    showModal(id) {
      const element = document.getElementById(id);

      if (element) {
        bootstrap.Modal
          .getOrCreateInstance(element)
          .show();
      }
    },

    hideModal(id) {
      const element = document.getElementById(id);

      if (element) {
        bootstrap.Modal
          .getOrCreateInstance(element)
          .hide();
      }
    },

    // --------------------------------------------------
    // VIEW LANDLORD PROFILE
    // --------------------------------------------------

    async viewLandlord(landlord) {
      this.viewData = { ...landlord };
      this.viewProperties = [];
      this.viewLoading = true;

      // Display the existing profile modal.
      this.showModal("viewLandlordModal");

      try {
        // First retrieve the landlord's profile.
        const profileResponse = await axios.get(
          `/api/landlord/${landlord.id}`
        );

        if (
          profileResponse.data.status &&
          profileResponse.data.landlord
        ) {
          this.viewData = profileResponse.data.landlord;
        }

        // Then retrieve the landlord's properties and units.
        const propertyResponse = await axios.get(
          `/api/landlordproperty/${landlord.id}`
        );

        if (propertyResponse.data.status) {
          this.viewProperties = Array.isArray(
            propertyResponse.data.landlordproperty
          )
            ? propertyResponse.data.landlordproperty
            : [];
        }

      } catch (error) {
        console.error(
          "Unable to retrieve landlord profile:",
          error
        );

        Swal.fire(
          "Error",
          error.response?.data?.message ||
            "Unable to retrieve landlord details.",
          "error"
        );

      } finally {
        this.viewLoading = false;
      }
    },

    // --------------------------------------------------
    // ADD LANDLORD
    // --------------------------------------------------

    addLandlord() {
      this.data = emptyLandlord();
      this.showModal("AddLandlordModal");
    },

    // --------------------------------------------------
    // EDIT LANDLORD
    // --------------------------------------------------

    editLandlord(landlord) {
      this.form = {
        ...emptyLandlord(),
        ...landlord,

        landlord_type:
          landlord.landlord_type || "individual",

        nid: landlord.nid || "",

        physical_address:
          landlord.physical_address ||
          landlord.address ||
          "",
      };

      this.showModal("EditLandlordModal");
    },

    // --------------------------------------------------
    // COMMISSION HANDLING
    // --------------------------------------------------

    clearCommission() {
      if (
        this.form.fixed_commission !== "" &&
        this.form.fixed_commission !== null
      ) {
        this.form.commission = "";
      }
    },

    clearFixedCommission() {
      if (
        this.form.commission !== "" &&
        this.form.commission !== null
      ) {
        this.form.fixed_commission = "";
      }
    },

    clearModalCommission() {
      if (
        this.data.fixed_commission !== "" &&
        this.data.fixed_commission !== null
      ) {
        this.data.commission = "";
      }
    },

    clearFixedModalCommission() {
      if (
        this.data.commission !== "" &&
        this.data.commission !== null
      ) {
        this.data.fixed_commission = "";
      }
    },

    // --------------------------------------------------
    // VALIDATION
    // --------------------------------------------------

    validateLandlord(landlord) {
      if (
        !["individual", "company"].includes(
          landlord.landlord_type
        )
      ) {
        toast.fire({
          icon: "warning",
          title: "Please select a valid landlord type.",
        });

        return false;
      }

      if (landlord.landlord_type === "individual") {
        if (
          !landlord.first_name?.trim() ||
          !landlord.last_name?.trim()
        ) {
          toast.fire({
            icon: "warning",
            title:
              "First name and last name are required for an individual landlord.",
          });

          return false;
        }
      }

      if (landlord.landlord_type === "company") {
        if (
          !landlord.company_name?.trim() ||
          !landlord.contact_person?.trim()
        ) {
          toast.fire({
            icon: "warning",
            title:
              "Company name and contact person are required for a company landlord.",
          });

          return false;
        }
      }

      if (
        landlord.email &&
        !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(
          landlord.email
        )
      ) {
        toast.fire({
          icon: "warning",
          title: "Please enter a valid email address.",
        });

        return false;
      }

      const hasPercentage =
        landlord.commission !== "" &&
        landlord.commission !== null &&
        landlord.commission !== undefined;

      const hasFixed =
        landlord.fixed_commission !== "" &&
        landlord.fixed_commission !== null &&
        landlord.fixed_commission !== undefined;

      if (hasPercentage && hasFixed) {
        toast.fire({
          icon: "warning",
          title:
            "Use either percentage commission or fixed commission, not both.",
        });

        return false;
      }

      if (hasPercentage) {
        const percentage = Number(landlord.commission);

        if (
          !Number.isFinite(percentage) ||
          percentage < 0 ||
          percentage > 100
        ) {
          toast.fire({
            icon: "warning",
            title:
              "Commission percentage must be between 0 and 100.",
          });

          return false;
        }
      }

      if (hasFixed) {
        const fixed = Number(landlord.fixed_commission);

        if (
          !Number.isFinite(fixed) ||
          fixed < 0
        ) {
          toast.fire({
            icon: "warning",
            title: "Fixed commission cannot be negative.",
          });

          return false;
        }
      }

      return true;
    },

    // --------------------------------------------------
    // PREPARE API PAYLOAD
    // --------------------------------------------------

    preparePayload(landlord) {
      const isCompany =
        landlord.landlord_type === "company";

      const physicalAddress =
        landlord.physical_address ||
        landlord.address ||
        null;

      return {
        landlord_type: landlord.landlord_type,

        // Individual details
        first_name: isCompany
          ? null
          : landlord.first_name || null,

        last_name: isCompany
          ? null
          : landlord.last_name || null,

        nid: isCompany
          ? null
          : landlord.nid || null,

        // Company details
        company_name: isCompany
          ? landlord.company_name || null
          : null,

        contact_person: isCompany
          ? landlord.contact_person || null
          : null,

        registration_number: isCompany
          ? landlord.registration_number || null
          : null,

        // Shared contact details
        email: landlord.email || null,
        phone_no: landlord.phone_no || null,
        postal_address: landlord.postal_address || null,

        physical_address: physicalAddress,

        // Retain compatibility with the existing address field.
        address: physicalAddress,

        // Commission
        commission:
          landlord.commission === "" ||
          landlord.commission === null ||
          landlord.commission === undefined
            ? null
            : Number(landlord.commission),

        fixed_commission:
          landlord.fixed_commission === "" ||
          landlord.fixed_commission === null ||
          landlord.fixed_commission === undefined
            ? null
            : Number(landlord.fixed_commission),
      };
    },

    // --------------------------------------------------
    // CREATE LANDLORD
    // --------------------------------------------------

    async submit() {
      if (this.submitting) return;

      if (!this.validateLandlord(this.data)) return;

      this.submitting = true;

      try {
        const payload = this.preparePayload(this.data);

        const response = await axios.post(
          "/api/landlords",
          payload
        );

        if (response.data.status === false) {
          throw new Error(
            response.data.message ||
              "Landlord creation failed."
          );
        }

        const createdLandlordId =
          response.data.landlord?.id;

        toast.fire({
          icon: "success",
          title: "Landlord added successfully.",
        });

        this.logActivity(
          `${this.current_user} added landlord ID ${createdLandlordId}`
        );

        this.hideModal("AddLandlordModal");

        this.data = emptyLandlord();

        await this.loadLists();

      } catch (error) {
        console.error(
          "Landlord creation failed:",
          error
        );

        toast.fire({
          icon: "error",
          title:
            error.response?.data?.message ||
            error.message ||
            "An error occurred while adding the landlord.",
        });

      } finally {
        this.submitting = false;
      }
    },

    // --------------------------------------------------
    // UPDATE LANDLORD
    // --------------------------------------------------

    async submitChanges() {
      if (this.submitting) return;

      if (!this.form.id) {
        toast.fire({
          icon: "error",
          title: "No landlord has been selected.",
        });

        return;
      }

      if (!this.validateLandlord(this.form)) return;

      this.submitting = true;

      try {
        const payload = this.preparePayload(this.form);

        const response = await axios.put(
          `/api/landlord/${this.form.id}`,
          payload
        );

        if (response.data.status === false) {
          throw new Error(
            response.data.message ||
              "Landlord update failed."
          );
        }

        toast.fire({
          icon: "success",
          title: "Landlord details updated.",
        });

        this.logActivity(
          `${this.current_user} updated landlord ID ${this.form.id}`
        );

        this.hideModal("EditLandlordModal");

        this.form = emptyLandlord();

        await this.loadLists();

      } catch (error) {
        console.error(
          "Landlord update failed:",
          error
        );

        toast.fire({
          icon: "error",
          title:
            error.response?.data?.message ||
            error.message ||
            "An error occurred while updating the landlord.",
        });

      } finally {
        this.submitting = false;
      }
    },

    // --------------------------------------------------
    // NAVIGATION
    // --------------------------------------------------

    navigateTo(location) {
      this.$router.push(location);
    },

    // --------------------------------------------------
    // DELETE LANDLORD
    // --------------------------------------------------

    async deleteLandlord(id) {
      const result = await Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#006400",
        cancelButtonColor: "#FFA500",
        confirmButtonText: "Yes, delete it!",
      });

      if (!result.isConfirmed) return;

      try {
        const response = await axios.delete(
          `/api/landlord/${id}`
        );

        if (response.data.status === false) {
          throw new Error(
            response.data.message ||
              "Landlord deletion failed."
          );
        }

        toast.fire({
          icon: "success",
          title: "Landlord has been deleted.",
        });

        this.logActivity(
          `${this.current_user} deleted landlord ID ${id}`
        );

        await this.loadLists();

      } catch (error) {
        console.error(
          "Landlord deletion failed:",
          error
        );

        Swal.fire(
          "Unable to delete",
          error.response?.data?.message ||
            error.message ||
            "The landlord could not be deleted. They may still have associated properties.",
          "warning"
        );
      }
    },

    // --------------------------------------------------
    // USER PERMISSIONS
    // --------------------------------------------------

    async getUserPermissions(id) {
      try {
        const response = await axios.get(
          `/api/userpermissions/${id}`
        );

        this.permissions =
          response.data.permissions || [];

        const hasPermission = permissionId =>
          this.permissions.some(permission =>
            Number(permission.permission_id) === permissionId &&
            Number(permission.status) === 1
          );

        this.addLandlordPermission =
          hasPermission(10);

        this.editLandlordPermission =
          hasPermission(11);

        this.deleteLandlordPermission =
          hasPermission(12);

      } catch (error) {
        console.error(
          "Error fetching permissions:",
          error
        );

        this.addLandlordPermission = false;
        this.editLandlordPermission = false;
        this.deleteLandlordPermission = false;
      }
    },

    // --------------------------------------------------
    // DATATABLE MANAGEMENT
    // --------------------------------------------------

    destroyLandlordsTable() {
      if (
        $.fn.DataTable &&
        $.fn.DataTable.isDataTable("#AlllandlordsTable")
      ) {
        $("#AlllandlordsTable")
          .DataTable()
          .destroy();
      }
    },

    initializeLandlordsTable() {
      if (!this.landlords.length) return;

      this.destroyLandlordsTable();

      $("#AlllandlordsTable").DataTable({
        pageLength: 10,
        order: [],
        responsive: true,
        autoWidth: false,
      });
    },

    // --------------------------------------------------
    // LOAD LANDLORD RECORDS
    // --------------------------------------------------

    async loadLists() {
      this.initializing = true;

      this.destroyLandlordsTable();

      try {
        const response = await axios.get(
          "/api/landlords"
        );

        this.landlords =
          response.data.landlords || [];

        const existingIds = new Set(
          this.landlords.map(landlord => String(landlord.id))
        );

        this.selectedLandlordIds =
          this.selectedLandlordIds.filter(id => existingIds.has(id));

        this.selectedSmsLandlords =
          this.selectedSmsLandlords.filter(landlord =>
            existingIds.has(String(landlord.id))
          );  

        this.logActivity(
          `${this.current_user} visited landlords page`
        );

      } catch (error) {
        console.error(
          "Error fetching landlords:",
          error
        );

        toast.fire({
          icon: "error",
          title: "Unable to load landlord records.",
        });

      } finally {
        // Show the table before initializing DataTables.
        this.initializing = false;

        await this.$nextTick();

        this.initializeLandlordsTable();
      }
    },
  },

  // --------------------------------------------------
  // COMPONENT INITIALIZATION
  // --------------------------------------------------

  async mounted() {
    try {
      this.user = JSON.parse(
        localStorage.getItem("user") || "{}"
      );

      this.userId = this.user.id || null;
      this.current_user_id = this.user.id || null;

      this.current_user = [
        this.user.first_name,
        this.user.last_name,
      ].filter(Boolean).join(" ");

      if (this.userId) {
        await this.getUserPermissions(this.userId);
      }

      await this.loadLists();

    } catch (error) {
      console.error(
        "Page initialization failed:",
        error
      );

      this.initializing = false;
    }
  },

  // --------------------------------------------------
  // COMPONENT CLEANUP
  // --------------------------------------------------

  beforeUnmount() {
    this.destroyLandlordsTable();
  },
};
</script>
