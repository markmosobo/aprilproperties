
<template>
  <TheMaster>
    <section class="section dashboard">
      <div class="row">
        <div class="col-12">
          <div class="card top-selling overflow-auto">

            <div class="card-body pb-0">

              <!-- PAGE TITLE -->
              <h5 class="card-title">
                <!-- All Tenants
                <span>| Tenants under April management</span> -->
              </h5>

              <!-- SEARCH AND ACTIONS -->
              <div class="d-flex flex-column mb-3">

                <!-- SEARCH -->
                <div class="d-flex align-items-center flex-wrap gap-2 mb-2">

                  <div class="d-flex flex-column me-2">
                    <input
                      type="text"
                      v-model="searchQuery"
                      @input="handleSearch"
                      class="form-control form-control-sm"
                      placeholder="Search tenants..."
                      style="max-width: 250px;"
                    />

                    <small class="text-muted mt-1">
                      Search by name, ID, phone, property, unit or status
                    </small>
                  </div>

                  <button
                    v-if="searchQuery"
                    class="btn btn-sm btn-outline-secondary"
                    @click="clearFilters"
                  >
                    Clear
                  </button>

                </div>

                <!-- POSSIBLE DUPLICATE TENANTS -->
                <div
                  v-if="duplicateGroups.length > 0"
                  class="alert alert-warning mt-2 mb-3"
                >

                  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">

                    <div>
                      <strong>
                        <i class="ri-error-warning-line me-1"></i>
                        Possible duplicate profiles detected
                      </strong>

                      <div class="small mt-1">
                        Your search has identified
                        {{ duplicateGroups.reduce((total, group) => total + group.length, 0) }}
                        matching tenant records across
                        {{ duplicateGroups.length }} group(s).
                      </div>
                    </div>

                  </div>

                  <div class="mt-3">

                    <div
                      v-for="(group, index) in duplicateGroups"
                      :key="index"
                      class="bg-white border rounded p-2 mb-2"
                    >

                      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <div>

                          <strong>
                            {{ group[0].first_name }}
                            {{ group[0].middle_name }}
                            {{ group[0].last_name }}
                          </strong>

                          <div class="small text-muted">
                            Phone: {{ group[0].phone_number }}
                          </div>

                          <div class="small text-muted">
                            {{ group.length }} separate tenant profiles found
                          </div>

                        </div>

                        <button
                          class="btn btn-sm btn-outline-dark"
                          type="button"
                          @click="openHarmonisationReview(group)"
                        >
                          <i class="ri-user-settings-line me-1"></i>
                          Review Profiles
                        </button>

                      </div>

                    </div>

                  </div>

                </div>

                <!-- ACTION BUTTONS -->
                <div class="d-flex flex-wrap gap-2">

                  <router-link
                    to="/add-pmstenant"
                    class="btn btn-sm btn-primary rounded-pill"
                    style="background-color: darkgreen; border-color: darkgreen;"
                  >
                    Add Tenant & Invoice
                  </router-link>

                  <button
                    type="button"
                    class="btn btn-sm btn-warning rounded-pill"
                    @click="addTenant"
                  >
                    Add Tenant
                  </button>

                  <div class="btn-group">
                    <button
                      type="button"
                      class="btn btn-sm btn-primary rounded-pill dropdown-toggle"
                      style="background-color: darkgreen; border-color: darkgreen;"
                      data-bs-toggle="dropdown"
                    >
                      <i class="ri-add-line"></i> More
                    </button>

                    <div class="dropdown-menu">
                      <a
                        @click.prevent="navigateTo('/managedproperties')"
                        class="dropdown-item"
                        href="#"
                      >
                        <i class="ri-building-fill mr-2"></i>
                        Properties
                      </a>

                      <a
                        @click.prevent="navigateTo('/pmslandlords')"
                        class="dropdown-item"
                        href="#"
                      >
                        <i class="ri-group-fill mr-2"></i>
                        Landlords
                      </a>

                      <a
                        @click.prevent="navigateTo('/pmstenants')"
                        class="dropdown-item"
                        href="#"
                      >
                        <i class="ri-group-fill mr-2"></i>
                        All Tenants
                      </a>

                      <a
                        @click.prevent="navigateTo('/pmsrentingtenants')"
                        class="dropdown-item"
                        href="#"
                      >
                        <i class="ri-home-2-fill mr-2"></i>
                        Renting Tenants
                      </a>

                      <a
                        @click.prevent="navigateTo('/pmsvacatedtenants')"
                        class="dropdown-item"
                        href="#"
                      >
                        <i class="ri-door-open-fill mr-2"></i>
                        Vacated Tenants
                      </a>
                    </div>
                  </div>

                </div>
<!-- BULK SMS ACTION -->
<div
  v-if="selectedTenantIds.length > 0"
  class="alert alert-success d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 mb-2"
>
  <div>
    <strong>{{ selectedTenantIds.length }} tenant(s) selected</strong>
    <div class="small">
      Ready to receive a bulk SMS.
    </div>
  </div>

  <div class="d-flex gap-2">
    <button
      type="button"
      class="btn btn-sm btn-success"
      @click="openBulkSms"
    >
      <i class="fas fa-paper-plane me-1"></i>
      Compose Bulk SMS
    </button>

<button
  type="button"
  class="btn btn-sm btn-outline-secondary"
  @click="clearTenantSelection"
>
  Clear Selection
</button>
  </div>
</div>                
              </div>

              <!-- LOADING -->
              <div v-if="initializing" class="text-center my-4">
                <div class="spinner-border text-primary" role="status">
                  <span class="visually-hidden">Loading...</span>
                </div>
              </div>

              <!-- TENANTS TABLE -->
              <div v-else class="table-responsive">

                <table class="table table-borderless align-middle">

<thead>
  <tr>
    <th style="width: 40px;">
      <input
        type="checkbox"
        class="form-check-input"
        :checked="allSmsTenantsSelected"
        @change="toggleAllSmsTenants($event.target.checked)"
        title="Select tenants with phone numbers on this page"
      />
    </th>

    <th>Full Name</th>
                      <th>Property</th>
                      <th>Unit No</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>

                  <tbody>

                    <tr
                      v-for="tenant in filteredTenants"
                      :key="tenant.id"
                    >

                    <td>
  <input
    type="checkbox"
    class="form-check-input"
    :value="String(tenant.id)"
    :checked="selectedTenantIds.includes(String(tenant.id))"
    :disabled="!String(tenant.phone_number || '').trim()"
    @change="toggleTenantSelection(tenant, $event.target.checked)"
  />
</td>
                      <td>
                        <strong>
                          {{ tenant.first_name }}
                          {{ tenant.middle_name }}
                          {{ tenant.last_name }}
                        </strong>
                      </td>

                      <td>
                        {{ tenant.property?.name ?? 'N/A' }}
                      </td>

                      <td>
                        {{ tenant.unit?.unit_number ?? 'N/A' }}
                      </td>

                      <td>

                        <span
                          v-if="Number(tenant.status) === 0"
                          class="badge bg-warning text-dark"
                        >
                          <i class="bi bi-exclamation-triangle me-1"></i>
                          Vacated
                        </span>

                        <span
                          v-else-if="Number(tenant.status) === 1"
                          class="badge bg-success"
                        >
                          <i class="bi bi-check-circle me-1"></i>
                          Renting
                        </span>

                        <span
                          v-else
                          class="badge bg-secondary"
                        >
                          <i class="bi bi-star me-1"></i>
                          Closed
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

                            <a
                              class="dropdown-item"
                              href="#"
                              @click.prevent="viewTenant(tenant)"
                            >
                              <i class="ri-eye-fill mr-2"></i>
                              View
                            </a>

                            <a
                              class="dropdown-item"
                              href="#"
                              @click.prevent="navigateTo('/pmstenanttenancies/' + tenant.id)"
                            >
                              <i class="ri-history-line mr-2"></i>
                              View Tenancies
                            </a>

                            <a
                              v-if="addTenantPermission"
                              class="dropdown-item text-success"
                              href="#"
                              @click.prevent="addTenancy(tenant)"
                            >
                              <i class="ri-add-circle-line me-2"></i>
                              Add Tenancy
                            </a>

                            <a
                              v-if="Number(tenant.status) === 1 && addTenantPermission"
                              class="dropdown-item text-primary"
                              href="#"
                              @click.prevent="openTransferTenancy(tenant)"
                            >
                              <i class="ri-arrow-left-right-line me-2"></i>
                              Transfer Tenancy
                            </a>

                            <a
                              class="dropdown-item"
                              href="#"
                              @click.prevent="navigateTo('/pmstenantinvoices/' + tenant.id)"
                            >
                              <i class="ri-file-list-3-line mr-2"></i>
                              View Invoices
                            </a>
                            <a
                              class="dropdown-item"
                              href="#"
                              @click.prevent="openCustomSms(tenant)"
                            >
                              <i class="fas fa-sms me-2 text-success"></i>
                              Send Custom SMS
                            </a>

                            <a
                              v-if="editTenantPermission"
                              class="dropdown-item"
                              href="#"
                              @click.prevent="editTenant(tenant)"
                            >
                              <i class="ri-pencil-fill mr-2"></i>
                              Edit
                            </a>

                            <!-- <a
                              v-if="Number(tenant.status) === 1 && vacateTenantPermission"
                              class="dropdown-item"
                              href="#"
                              @click.prevent="vacateTenant(tenant.id)"
                            >
                              <i class="ri-eye-close-fill mr-2"></i>
                              Vacate
                            </a> -->

                            <a
                              v-if="Number(tenant.status) === 2"
                              class="dropdown-item"
                              href="#"
                              @click.prevent="reopenTenant(tenant.id)"
                            >
                              <i class="ri-refresh-fill mr-2"></i>
                              Reopen
                            </a>

                            <a
                              v-if="deleteTenantPermission"
                              class="dropdown-item text-danger"
                              href="#"
                              @click.prevent="deleteTenant(tenant.id)"
                            >
                              <i class="ri-delete-bin-line mr-2"></i>
                              Delete
                            </a>

                          </div>
                        </div>

                      </td>
                    </tr>

                    <!-- EMPTY STATE -->
                    <tr v-if="filteredTenants.length === 0">
                      <td colspan="6" class="text-center text-muted py-4">
                        No tenants found.
                      </td>
                    </tr>

                  </tbody>
                </table>

              </div>

              <!-- TOTALS AND PAGINATION -->
              <div
                v-if="!initializing"
                class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mb-3"
              >

                <div>
                  <strong>
                    Total Tenants: {{ pagination.total }}
                  </strong>

                  <div class="small text-muted">
                    Showing {{ pagination.from || 0 }}
                    to {{ pagination.to || 0 }}
                    of {{ pagination.total }} records
                  </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">

                  <label class="small text-muted">
                    Records per page
                  </label>

                  <select
                    v-model.number="pagination.per_page"
                    @change="changePerPage"
                    class="form-select form-select-sm"
                    style="width: 85px;"
                  >
                    <option :value="10">10</option>
                    <option :value="15">15</option>
                    <option :value="25">25</option>
                    <option :value="50">50</option>
                    <option :value="100">100</option>
                  </select>

                  <button
                    type="button"
                    class="btn btn-sm btn-outline-secondary"
                    :disabled="pagination.current_page <= 1"
                    @click="changePage(pagination.current_page - 1)"
                  >
                    <i class="bi bi-chevron-left"></i>
                    Previous
                  </button>

                  <span class="small text-muted">
                    Page {{ pagination.current_page }}
                    of {{ pagination.last_page }}
                  </span>

                  <button
                    type="button"
                    class="btn btn-sm btn-outline-secondary"
                    :disabled="pagination.current_page >= pagination.last_page"
                    @click="changePage(pagination.current_page + 1)"
                  >
                    Next
                    <i class="bi bi-chevron-right"></i>
                  </button>

                </div>

              </div>

            </div>
          </div>
        </div>


        <!-- ===================================== -->
        <!-- VIEW TENANT MODAL -->
        <!-- ===================================== -->

        <div
          class="modal fade"
          id="viewTenantModal"
          tabindex="-1"
          aria-labelledby="viewTenantModalLabel"
          aria-hidden="true"
        >

          <div class="modal-dialog modal-lg">
            <div class="modal-content">

              <div class="modal-header">
                <h5 class="modal-title" id="viewTenantModalLabel">
                  View Tenant Details
                </h5>

                <button
                  type="button"
                  class="btn-close"
                  data-bs-dismiss="modal"
                ></button>
              </div>

              <div class="modal-body" v-if="selectedTenant">

                <div class="row g-3">

                  <div class="col-md-6">
                    <strong>First Name:</strong>
                    <div>{{ selectedTenant.first_name || 'N/A' }}</div>
                  </div>

                  <div class="col-md-6">
                    <strong>Middle Name:</strong>
                    <div>{{ selectedTenant.middle_name || 'N/A' }}</div>
                  </div>

                  <div class="col-md-6">
                    <strong>Last Name:</strong>
                    <div>{{ selectedTenant.last_name || 'N/A' }}</div>
                  </div>

                  <div class="col-md-6">
                    <strong>ID Number:</strong>
                    <div>{{ selectedTenant.id_number || 'N/A' }}</div>
                  </div>

                  <div class="col-md-6">
                    <strong>Phone Number:</strong>
                    <div>{{ selectedTenant.phone_number || 'N/A' }}</div>
                  </div>

                  <div class="col-md-6">
                    <strong>Email Address:</strong>
                    <div>{{ selectedTenant.email_address || 'N/A' }}</div>
                  </div>

                  <div class="col-md-6">
                    <strong>Property:</strong>
                    <div>{{ selectedTenant.property?.name || 'N/A' }}</div>
                  </div>

                  <div class="col-md-6">
                    <strong>Unit:</strong>
                    <div>{{ selectedTenant.unit?.unit_number || 'N/A' }}</div>
                  </div>

                  <div class="col-md-6">
                    <strong>Status:</strong>
                    <div>
                      <span
                        v-if="Number(selectedTenant.status) === 1"
                        class="badge bg-success"
                      >
                        Renting
                      </span>

                      <span
                        v-else-if="Number(selectedTenant.status) === 0"
                        class="badge bg-warning text-dark"
                      >
                        Vacated
                      </span>

                      <span v-else class="badge bg-secondary">
                        Closed
                      </span>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <strong>Added On:</strong>
                    <div>{{ format_date(selectedTenant.created_at) || 'N/A' }}</div>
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


        <!-- ===================================== -->
        <!-- ADD TENANT MODAL -->
        <!-- ===================================== -->

        <div
          class="modal fade"
          id="AddTenantModal"
          tabindex="-1"
          aria-labelledby="AddTenantModalLabel"
          aria-hidden="true"
        >

          <div class="modal-dialog modal-lg">
            <div class="modal-content">

              <div class="modal-header">
                <h5 class="modal-title" id="AddTenantModalLabel">
                  Add Tenant
                </h5>

                <button
                  type="button"
                  class="btn-close"
                  data-bs-dismiss="modal"
                ></button>
              </div>

              <div class="modal-body">

                <form class="row g-3" @submit.prevent="submit">

                  <!-- PERSONAL INFORMATION -->
                  <div class="col-12">
                    <h6 class="text-muted border-bottom pb-2">
                      Personal Information
                    </h6>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">First Name *</label>

                    <input
                      type="text"
                      id="first_name"
                      v-model="form.first_name"
                      class="form-control"
                      placeholder="First Name"
                    />
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Middle Name</label>

                    <input
                      type="text"
                      v-model="form.middle_name"
                      class="form-control"
                      placeholder="Middle Name"
                    />
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Last Name *</label>

                    <input
                      type="text"
                      id="last_name"
                      v-model="form.last_name"
                      class="form-control"
                      placeholder="Last Name"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">ID Number</label>

                    <input
                      type="text"
                      v-model="form.id_number"
                      class="form-control"
                      placeholder="National ID Number"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Phone Number *</label>

                    <input
                      type="text"
                      id="phone_number"
                      v-model="form.phone_number"
                      class="form-control"
                      placeholder="Phone Number"
                    />
                  </div>

                  <div class="col-md-12">
                    <label class="form-label">Email Address</label>

                    <input
                      type="email"
                      v-model="form.email_address"
                      class="form-control"
                      placeholder="Email Address"
                    />
                  </div>

                  <!-- PROPERTY INFORMATION -->
                  <div class="col-12 mt-4">
                    <h6 class="text-muted border-bottom pb-2">
                      Property & Unit Information
                    </h6>
                  </div>

                  <div class="col-md-6">

                    <label class="form-label">Property *</label>

                    <input
                      type="text"
                      v-model="propertySearchQuery"
                      @input="filterProperties"
                      placeholder="Search property..."
                      class="form-control mb-2"
                    />

                    <select
                      id="property"
                      v-model="form.pms_property_id"
                      @change="handleAddPropertyChange"
                      class="form-select"
                      size="5"
                    >

                      <option
                        v-for="property in filteredProperties"
                        :key="property.id"
                        :value="property.id"
                      >
                        {{ property.name }}
                      </option>

                    </select>

                  </div>

                  <div class="col-md-6">

                    <label class="form-label">Unit *</label>

                    <select
                      id="unit"
                      v-model="form.pms_unit_id"
                      @change="getUnitInfo"
                      :disabled="!form.pms_property_id"
                      class="form-select"
                    >

                      <option value="" disabled>
                        Select Unit
                      </option>

                      <option
                        v-for="unit in propunits"
                        :key="unit.id"
                        :value="unit.id"
                        :disabled="!unitHasPricing(unit)"
                      >
                        {{ unit.unit_number }}
                        (Rent: {{ unit.monthly_rent ?? 'Not configured' }},
                        Deposit: {{ unit.deposit ?? 'Not configured' }})
                        {{ !unitHasPricing(unit) ? '- PRICING REQUIRED' : '' }}
                      </option>

                    </select>

                    <small
                      v-if="form.pms_property_id && showNoUnitsMessage"
                      class="text-danger"
                    >
                      No vacant units available for this property.
                    </small>

                  </div>

                </form>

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
                  style="background-color: darkgreen; border-color: darkgreen;"
                  :disabled="submitting"
                  @click="submit"
                >
                  <span
                    v-if="submitting"
                    class="spinner-border spinner-border-sm me-1"
                  ></span>

                  {{ submitting ? 'Saving...' : 'Save Tenant' }}
                </button>

              </div>

            </div>
          </div>
        </div>


        <!-- ===================================== -->
        <!-- EDIT TENANT MODAL -->
        <!-- ===================================== -->

        <div
          class="modal fade"
          id="EditTenantModal"
          tabindex="-1"
          aria-labelledby="EditTenantModalLabel"
          aria-hidden="true"
        >

          <div class="modal-dialog modal-lg">
            <div class="modal-content">

              <div class="modal-header">
                <h5 class="modal-title" id="EditTenantModalLabel">
                  Edit Tenant
                </h5>

                <button
                  type="button"
                  class="btn-close"
                  data-bs-dismiss="modal"
                ></button>
              </div>

              <div class="modal-body">

                <form class="row g-3" @submit.prevent="submitChanges">

                  <!-- PERSONAL INFORMATION -->
                  <div class="col-12">
                    <h6 class="text-muted border-bottom pb-2">
                      Personal Information
                    </h6>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">First Name *</label>

                    <input
                      type="text"
                      v-model="data.first_name"
                      class="form-control"
                    />
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Middle Name</label>

                    <input
                      type="text"
                      v-model="data.middle_name"
                      class="form-control"
                    />
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Last Name *</label>

                    <input
                      type="text"
                      v-model="data.last_name"
                      class="form-control"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">ID Number</label>

                    <input
                      type="text"
                      v-model="data.id_number"
                      class="form-control"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Phone Number *</label>

                    <input
                      type="text"
                      v-model="data.phone_number"
                      class="form-control"
                    />
                  </div>

                  <div class="col-md-12">
                    <label class="form-label">Email Address</label>

                    <input
                      type="email"
                      v-model="data.email_address"
                      class="form-control"
                    />
                  </div>

                  <!-- PROPERTY INFORMATION -->
                  <div class="col-12 mt-4">
                    <h6 class="text-muted border-bottom pb-2">
                      Property & Unit Information
                    </h6>
                  </div>

                  <div class="col-md-6">

                    <label class="form-label">Property *</label>

                    <select
                      v-model="data.pms_property_id"
                      @change="handleEditPropertyChange"
                      class="form-select"
                    >

                      <option value="" disabled>
                        Select Property
                      </option>

                      <option
                        v-for="property in properties"
                        :key="property.id"
                        :value="property.id"
                      >
                        {{ property.name }}
                      </option>

                    </select>

                  </div>

                  <div class="col-md-6">

                    <label class="form-label">
                      Unit *

                      <small class="text-muted">
                        Current Unit: {{ data.unit?.unit_number || 'N/A' }}
                      </small>
                    </label>

                    <select
                      v-model="data.pms_unit_id"
                      :disabled="!data.pms_property_id"
                      class="form-select"
                    >

                      <option value="" disabled>
                        Select Unit
                      </option>

                      <option
                        v-for="unit in propunits"
                        :key="unit.id"
                        :value="unit.id"
                      >
                        {{ unit.unit_number }}
                      </option>

                    </select>

                  </div>

                </form>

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
                  style="background-color: darkgreen; border-color: darkgreen;"
                  :disabled="submitting"
                  @click="submitChanges"
                >
                  <span
                    v-if="submitting"
                    class="spinner-border spinner-border-sm me-1"
                  ></span>

                  {{ submitting ? 'Saving...' : 'Save Changes' }}
                </button>

              </div>

            </div>
          </div>
        </div>


        <!-- ===================================== -->
        <!-- ADD NEW TENANCY FOR EXISTING TENANT -->
        <!-- ===================================== -->

        <div
          class="modal fade"
          id="AddTenancyModal"
          tabindex="-1"
          aria-labelledby="AddTenancyModalLabel"
          aria-hidden="true"
        >
          <div class="modal-dialog modal-lg">
            <div class="modal-content">

              <div class="modal-header">
                <div>
                  <h5 class="modal-title" id="AddTenancyModalLabel">
                    Add New Tenancy
                  </h5>
                  <small class="text-muted">
                    Register a new occupancy for an existing tenant profile.
                  </small>
                </div>

                <button
                  type="button"
                  class="btn-close"
                  data-bs-dismiss="modal"
                ></button>
              </div>

              <div class="modal-body">

                <form class="row g-3" @submit.prevent="submitNewTenancy">

                  <!-- EXISTING TENANT -->
                  <div class="col-12">
                    <h6 class="text-muted border-bottom pb-2">
                      Existing Tenant
                    </h6>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Tenant Name</label>
                    <input
                      type="text"
                      class="form-control"
                      :value="[
                        tenancyForm.first_name,
                        tenancyForm.middle_name,
                        tenancyForm.last_name
                      ].filter(Boolean).join(' ')"
                      readonly
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">ID Number</label>
                    <input
                      type="text"
                      class="form-control"
                      v-model="tenancyForm.id_number"
                      readonly
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Phone Number</label>
                    <input
                      type="text"
                      class="form-control"
                      v-model="tenancyForm.phone_number"
                      readonly
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Email Address</label>
                    <input
                      type="email"
                      class="form-control"
                      v-model="tenancyForm.email_address"
                      readonly
                    />
                  </div>

                  <!-- NEW TENANCY -->
                  <div class="col-12 mt-4">
                    <h6 class="text-muted border-bottom pb-2">
                      New Tenancy Details
                    </h6>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Property *</label>

                    <select
                      class="form-select"
                      v-model="tenancyForm.pms_property_id"
                      @change="handleTenancyPropertyChange"
                    >
                      <option value="">Select Property</option>

                      <option
                        v-for="property in properties"
                        :key="property.id"
                        :value="property.id"
                      >
                        {{ property.name }}
                      </option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Vacant Unit *</label>

                    <select
                      class="form-select"
                      v-model="tenancyForm.pms_unit_id"
                      @change="getTenancyUnitInfo"
                      :disabled="!tenancyForm.pms_property_id"
                    >
                      <option value="">Select Unit</option>

                      <option
                        v-for="unit in tenancyUnits"
                        :key="unit.id"
                        :value="unit.id"
                        :disabled="!unitHasPricing(unit)"
                      >
                        {{ unit.unit_number }}
                        (Rent: {{ unit.monthly_rent ?? 'Not configured' }},
                        Deposit: {{ unit.deposit ?? 'Not configured' }})
                        {{ !unitHasPricing(unit) ? '- PRICING REQUIRED' : '' }}
                      </option>
                    </select>

                    <small
                      v-if="tenancyForm.pms_property_id && tenancyUnits.length === 0"
                      class="text-danger"
                    >
                      No vacant units available for this property.
                    </small>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Tenancy Start Date *</label>

                    <input
                      type="date"
                      class="form-control"
                      v-model="tenancyForm.start_date"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Monthly Rent *</label>

                    <input
                      type="number"
                      min="0"
                      step="0.01"
                      class="form-control"
                      v-model="tenancyForm.monthly_rent"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Security Deposit *</label>

                    <input
                      type="number"
                      min="0"
                      step="0.01"
                      class="form-control"
                      v-model="tenancyForm.deposit"
                    />
                  </div>

                  <div class="col-12">
                    <div class="alert alert-info mb-0">
                      <small>
                        This creates a new tenancy record. The tenant's previous
                        tenancy and historical statements will remain unchanged.
                      </small>
                    </div>
                  </div>

                </form>

              </div>

              <div class="modal-footer">

                <button
                  type="button"
                  class="btn btn-secondary"
                  data-bs-dismiss="modal"
                >
                  Cancel
                </button>

                <button
                  type="button"
                  class="btn btn-success"
                  style="background-color: darkgreen; border-color: darkgreen;"
                  :disabled="submitting"
                  @click="submitNewTenancy"
                >
                  <span
                    v-if="submitting"
                    class="spinner-border spinner-border-sm me-1"
                  ></span>

                  {{ submitting ? 'Saving...' : 'Create Tenancy' }}
                </button>

              </div>

            </div>
          </div>
        </div>


        <!-- ===================================== -->
        <!-- TRANSFER TENANCY MODAL -->
        <!-- ===================================== -->

        <div
          class="modal fade"
          id="TransferTenancyModal"
          tabindex="-1"
          aria-labelledby="TransferTenancyModalLabel"
          aria-hidden="true"
        >
          <div class="modal-dialog modal-lg">
            <div class="modal-content">

              <div class="modal-header">
                <div>
                  <h5 class="modal-title" id="TransferTenancyModalLabel">
                    Transfer Tenancy
                  </h5>
                  <small class="text-muted">
                    Move an existing tenant from their current unit to another vacant unit.
                  </small>
                </div>

                <button
                  type="button"
                  class="btn-close"
                  data-bs-dismiss="modal"
                ></button>
              </div>

              <div class="modal-body">

                <div v-if="transferLoading" class="text-center py-4">
                  <div class="spinner-border text-success"></div>
                  <p class="small text-muted mt-2">Loading active tenancies...</p>
                </div>

                <form v-else class="row g-3" @submit.prevent="submitTransfer">

                  <div class="col-12">
                    <h6 class="text-muted border-bottom pb-2">
                      Tenant Information
                    </h6>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Tenant</label>
                    <input
                      type="text"
                      class="form-control"
                      :value="transferForm.tenant_name"
                      readonly
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">ID Number</label>
                    <input
                      type="text"
                      class="form-control"
                      :value="transferForm.id_number"
                      readonly
                    />
                  </div>

                  <div class="col-12 mt-4">
                    <h6 class="text-muted border-bottom pb-2">
                      Existing Tenancy
                    </h6>
                  </div>

                  <div class="col-12">
                    <label class="form-label">Active Tenancy *</label>

                    <select
                      class="form-select"
                      v-model="transferForm.tenancy_id"
                      @change="handleTransferTenancySelection"
                    >
                      <option value="">Select active tenancy</option>

                      <option
                        v-for="tenancy in transferActiveTenancies"
                        :key="tenancy.id"
                        :value="tenancy.id"
                      >
                        {{ tenancy.property?.name || 'Property' }}
                        -
                        {{ tenancy.unit?.unit_number || 'Unit' }}
                        (Rent: {{ tenancy.monthly_rent }})
                      </option>
                    </select>

                    <small class="text-muted">
                      Select the specific occupancy you want to transfer.
                    </small>
                  </div>

                  <div
                    v-if="transferCurrentTenancy"
                    class="col-12"
                  >
                    <div class="alert alert-secondary mb-0">
                      <strong>Current location:</strong>

                      {{ transferCurrentTenancy.property?.name || 'N/A' }}
                      -
                      {{ transferCurrentTenancy.unit?.unit_number || 'N/A' }}

                      <div class="small mt-1">
                        Current rent: KSh {{ transferCurrentTenancy.monthly_rent }}
                        |
                        Deposit: KSh {{ transferCurrentTenancy.deposit }}
                      </div>
                    </div>
                  </div>

                  <div class="col-12 mt-4">
                    <h6 class="text-muted border-bottom pb-2">
                      Destination Tenancy
                    </h6>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Destination Property *</label>

                    <select
                      class="form-select"
                      v-model="transferForm.pms_property_id"
                      @change="handleTransferPropertyChange"
                    >
                      <option value="">Select property</option>

                      <option
                        v-for="property in properties"
                        :key="property.id"
                        :value="property.id"
                      >
                        {{ property.name }}
                      </option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Destination Vacant Unit *</label>

                    <select
                      class="form-select"
                      v-model="transferForm.pms_unit_id"
                      @change="getTransferUnitInfo"
                      :disabled="!transferForm.pms_property_id"
                    >
                      <option value="">Select vacant unit</option>

                      <option
                        v-for="unit in transferUnits"
                        :key="unit.id"
                        :value="unit.id"
                        :disabled="!unitHasPricing(unit)"
                      >
                        {{ unit.unit_number }}
                        (Rent: {{ unit.monthly_rent ?? 'Not configured' }},
                        Deposit: {{ unit.deposit ?? 'Not configured' }})
                        {{ !unitHasPricing(unit) ? '- PRICING REQUIRED' : '' }}
                      </option>
                    </select>

                    <small
                      v-if="transferForm.pms_property_id && transferUnits.length === 0"
                      class="text-danger"
                    >
                      No vacant units available for this property.
                    </small>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Transfer Date *</label>

                    <input
                      type="date"
                      class="form-control"
                      v-model="transferForm.start_date"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">New Monthly Rent</label>

                    <input
                      type="number"
                      class="form-control"
                      :value="transferForm.monthly_rent"
                      readonly
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">New Security Deposit</label>

                    <input
                      type="number"
                      class="form-control"
                      :value="transferForm.deposit"
                      readonly
                    />
                  </div>

                  <div class="col-12">
                    <div class="alert alert-warning mb-0">
                      <strong>Important:</strong>
                      The existing tenancy will be closed and a new tenancy created.
                      Previous tenancy records and statements will remain unchanged.
                      The new rent and deposit will come from the destination unit's configuration.
                    </div>
                  </div>

                </form>

              </div>

              <div class="modal-footer">

                <button
                  type="button"
                  class="btn btn-secondary"
                  data-bs-dismiss="modal"
                >
                  Cancel
                </button>

                <button
                  type="button"
                  class="btn btn-success"
                  :disabled="submitting || transferLoading"
                  @click="submitTransfer"
                >
                  <span
                    v-if="submitting"
                    class="spinner-border spinner-border-sm me-1"
                  ></span>

                  {{ submitting ? 'Transferring...' : 'Confirm Transfer' }}
                </button>

              </div>

            </div>
          </div>
        </div>

        <!-- ===================================== -->
        <!-- TENANT HARMONISATION REVIEW MODAL -->
        <!-- ===================================== -->

        <div
          class="modal fade"
          id="TenantHarmonisationModal"
          tabindex="-1"
          aria-labelledby="TenantHarmonisationModalLabel"
          aria-hidden="true"
        >

          <div class="modal-dialog modal-xl modal-dialog-scrollable">

            <div class="modal-content">

              <div class="modal-header">

                <div>
                  <h5 class="modal-title" id="TenantHarmonisationModalLabel">
                    Review Tenant Profiles
                  </h5>

                  <small class="text-muted">
                    Compare records before deciding whether they represent the same person.
                  </small>
                </div>

                <button
                  type="button"
                  class="btn-close"
                  data-bs-dismiss="modal"
                ></button>

              </div>

              <div class="modal-body">

                <div class="alert alert-info">

                  <strong>Important</strong>

                  <p class="mb-0 small">
                    These profiles have matching names and phone numbers.
                    This does not automatically mean they are duplicates.
                    Check their property, unit and occupancy history before proceeding.
                  </p>

                </div>

                <h6 class="mb-3">
                  Matching profiles ({{ harmonisationGroup.length }})
                </h6>

                <div
                  v-for="tenant in harmonisationGroup"
                  :key="tenant.id"
                  class="card mb-3"
                >

                  <div class="card-body">

                    <div class="d-flex justify-content-between flex-wrap gap-2">

                      <div>

                        <strong>
                          {{ tenant.first_name }}
                          {{ tenant.middle_name }}
                          {{ tenant.last_name }}
                        </strong>

                        <div class="small text-muted">
                          Tenant ID: {{ tenant.id }}
                        </div>

                      </div>

                      <div>

                        <span
                          v-if="Number(tenant.status) === 1"
                          class="badge bg-success"
                        >
                          Renting
                        </span>

                        <span
                          v-else-if="Number(tenant.status) === 0"
                          class="badge bg-warning text-dark"
                        >
                          Vacated
                        </span>

                        <span v-else class="badge bg-secondary">
                          Closed
                        </span>

                      </div>

                    </div>

                    <hr>

                    <div class="row g-3">

                      <div class="col-md-4">
                        <small class="text-muted">Phone Number</small>
                        <div>{{ tenant.phone_number || 'N/A' }}</div>
                      </div>

                      <div class="col-md-4">
                        <small class="text-muted">ID Number</small>
                        <div>{{ tenant.id_number || 'N/A' }}</div>
                      </div>

                      <div class="col-md-4">
                        <small class="text-muted">Email</small>
                        <div>{{ tenant.email_address || 'N/A' }}</div>
                      </div>

                      <div class="col-md-4">
                        <small class="text-muted">Property</small>
                        <div>{{ tenant.property?.name || 'N/A' }}</div>
                      </div>

                      <div class="col-md-4">
                        <small class="text-muted">Unit</small>
                        <div>{{ tenant.unit?.unit_number || 'N/A' }}</div>
                      </div>

                      <div class="col-md-4">
                        <small class="text-muted">Registered On</small>
                        <div>{{ format_date(tenant.created_at) || 'N/A' }}</div>
                      </div>

                    </div>

                    <hr>

                    <div class="form-check">

                      <input
                        class="form-check-input"
                        type="radio"
                        :id="'master_' + tenant.id"
                        :value="tenant.id"
                        v-model="masterTenantId"
                      />

                      <label
                        class="form-check-label"
                        :for="'master_' + tenant.id"
                      >
                        <strong>Choose as master tenant profile</strong>
                      </label>

                    </div>

                  </div>

                </div>

                <div
                  v-if="masterTenantId"
                  class="alert alert-success"
                >
                  Selected master profile:
                  <strong>Tenant ID {{ masterTenantId }}</strong>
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
                  :disabled="!masterTenantId"
                  @click="prepareHarmonisation"
                >
                  Continue to Review
                </button>

              </div>

            </div>

          </div>

        </div>

        <!-- INDIVIDUAL CUSTOM SMS MODAL -->
        <div
          class="modal fade"
          id="CustomSmsModal"
          tabindex="-1"
          aria-labelledby="CustomSmsModalLabel"
          aria-hidden="true"
        >
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

              <div class="modal-header">
                <h5 class="modal-title" id="CustomSmsModalLabel">
                  <i class="fas fa-sms text-success me-2"></i>
                  Send Custom SMS
                </h5>

                <button
                  type="button"
                  class="btn-close"
                  data-bs-dismiss="modal"
                  aria-label="Close"
                ></button>
              </div>

              <div class="modal-body">

                <div v-if="customSmsTenant" class="mb-3">
                  <label class="form-label">Recipient</label>

                  <input
                    type="text"
                    class="form-control"
                    :value="[
                      customSmsTenant.first_name,
                      customSmsTenant.middle_name,
                      customSmsTenant.last_name
                    ].filter(Boolean).join(' ')"
                    readonly
                  />
                </div>

                <div v-if="customSmsTenant" class="mb-3">
                  <label class="form-label">Phone Number</label>

                  <input
                    type="text"
                    class="form-control"
                    :value="customSmsTenant.phone_number"
                    readonly
                  />
                </div>

                <div class="mb-3">
                  <label for="customSmsMessage" class="form-label">
                    Message
                  </label>

                  <textarea
                    id="customSmsMessage"
                    class="form-control"
                    rows="5"
                    v-model="customSmsMessage"
                    maxlength="1000"
                    placeholder="Type your message here..."
                    :disabled="sendingCustomSms"
                  ></textarea>

                  <small class="text-muted">
                    {{ customSmsMessage.length }} / 1000 characters
                  </small>
                </div>

              </div>

              <div class="modal-footer">

                <button
                  type="button"
                  class="btn btn-secondary"
                  data-bs-dismiss="modal"
                  :disabled="sendingCustomSms"
                >
                  Cancel
                </button>

                <button
                  type="button"
                  class="btn btn-success"
                  @click="sendCustomSms"
                  :disabled="sendingCustomSms || !customSmsMessage.trim()"
                >
                  <span
                    v-if="sendingCustomSms"
                    class="spinner-border spinner-border-sm me-2"
                  ></span>

                  <i v-else class="fas fa-paper-plane me-2"></i>

                  {{ sendingCustomSms ? 'Sending...' : 'Send SMS' }}
                </button>

              </div>

            </div>
          </div>
        </div>   
        
<!-- BULK CUSTOM SMS MODAL -->
<div
  class="modal fade"
  id="BulkSmsModal"
  tabindex="-1"
  aria-labelledby="BulkSmsModalLabel"
  aria-hidden="true"
>
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="BulkSmsModalLabel">
          <i class="fas fa-sms text-success me-2"></i>
          Bulk SMS
        </h5>

        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
          aria-label="Close"
          :disabled="sendingBulkSms"
        ></button>
      </div>

      <div class="modal-body">

        <!-- RECIPIENT SUMMARY -->
        <div class="alert alert-info">
          <strong>
            {{ selectedSmsTenants.length }}
            recipient(s) selected
          </strong>

          <div class="small">
            Only selected tenants with registered phone numbers will receive this message.
          </div>
        </div>

        <!-- SELECTED RECIPIENTS -->
        <div class="mb-3">

          <div class="d-flex justify-content-between align-items-center mb-2">

            <label class="form-label fw-semibold mb-0">
              Selected Recipients
            </label>

            <button
              type="button"
              class="btn btn-sm btn-outline-danger"
              :disabled="sendingBulkSms || selectedSmsTenants.length === 0"
              @click="clearTenantSelection"
            >
              <i class="bi bi-trash me-1"></i>
              Remove All
            </button>

          </div>

          <div
            class="border rounded p-2"
            style="max-height: 220px; overflow-y: auto;"
          >

            <div
              v-for="tenant in selectedSmsTenants"
              :key="tenant.id"
              class="d-flex justify-content-between align-items-center border-bottom py-2"
            >

              <div class="me-2">

                <div class="fw-semibold">
                  {{ tenant.first_name }}
                  {{ tenant.middle_name }}
                  {{ tenant.last_name }}
                </div>

                <small class="text-muted">
                  {{ tenant.phone_number }}
                </small>

                <div class="small text-muted">
                  {{ tenant.property?.name || 'N/A' }}
                  -
                  {{ tenant.unit?.unit_number || 'N/A' }}
                </div>

              </div>

              <button
                type="button"
                class="btn btn-sm btn-outline-danger rounded-circle flex-shrink-0"
                title="Remove recipient"
                aria-label="Remove recipient"
                :disabled="sendingBulkSms"
                @click="removeBulkSmsRecipient(tenant.id)"
              >
                <i class="bi bi-x-lg"></i>
              </button>

            </div>

            <!-- EMPTY RECIPIENT LIST -->
            <div
              v-if="selectedSmsTenants.length === 0"
              class="text-center text-muted py-3"
            >
              <i class="bi bi-people fs-4 d-block mb-1"></i>
              No recipients selected.
            </div>

          </div>

          <small class="text-muted">
            Use the X button to remove an individual tenant.
            Removed tenants can be selected again from the tenants table.
          </small>

        </div>

        <!-- MESSAGE -->
        <div class="mb-3">

          <label for="bulkSmsMessage" class="form-label">
            Message
          </label>

          <textarea
            id="bulkSmsMessage"
            class="form-control"
            rows="5"
            v-model="bulkSmsMessage"
            maxlength="1000"
            placeholder="Type your message here..."
            :disabled="sendingBulkSms"
          ></textarea>

          <small class="text-muted">
            {{ bulkSmsMessage.length }} / 1000 characters
          </small>

        </div>

        <!-- WARNING -->
        <div class="alert alert-warning mb-0">
          Please verify your message and recipient count before sending.
          SMS charges may apply to every recipient.
        </div>

      </div>

      <div class="modal-footer">

        <button
          type="button"
          class="btn btn-secondary"
          data-bs-dismiss="modal"
          :disabled="sendingBulkSms"
        >
          Cancel
        </button>

        <button
          type="button"
          class="btn btn-success"
          @click="sendBulkSms"
          :disabled="
            sendingBulkSms ||
            !bulkSmsMessage.trim() ||
            selectedSmsTenants.length === 0
          "
        >

          <span
            v-if="sendingBulkSms"
            class="spinner-border spinner-border-sm me-2"
          ></span>

          <i
            v-else
            class="fas fa-paper-plane me-2"
          ></i>

          {{ sendingBulkSms ? 'Sending...' : 'Send to Selected Tenants' }}

        </button>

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
import moment from "moment";
import Swal from "sweetalert2";

const toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000
});

export default {

  components: {
    TheMaster
  },

  data() {
    return {
      // INDIVIDUAL CUSTOM SMS
      customSmsTenant: null,
      customSmsMessage: "",
      sendingCustomSms: false,  
// BULK SMS
selectedTenantIds: [],
selectedSmsTenants: [],
bulkSmsMessage: "",
sendingBulkSms: false,          
      transferForm: {
        tenant_id: null,
        tenant_name: "",
        id_number: "",
        tenancy_id: "",
        pms_property_id: "",
        pms_unit_id: "",
        start_date: new Date().toISOString().slice(0, 10),
        monthly_rent: "",
        deposit: ""
      },

      transferActiveTenancies: [],
      transferUnits: [],
      transferLoading: false,      
      tenancyForm: {
        tenant_id: null,
        first_name: "",
        middle_name: "",
        last_name: "",
        id_number: "",
        phone_number: "",
        email_address: "",
        pms_property_id: "",
        pms_unit_id: "",
        start_date: new Date().toISOString().slice(0, 10),
        monthly_rent: "",
        deposit: ""
      },

      tenancyUnits: [],

      // TENANT HARMONISATION
      harmonisationGroup: [],
      masterTenantId: null,

      // TENANT DATA
      tenants: [],
      properties: [],
      units: [],
      propunits: [],

      // SEARCH
      searchQuery: "",
      propertySearchQuery: "",
      filteredProperties: [],

      // PAGINATION
      pagination: {
        current_page: 1,
        last_page: 1,
        per_page: 15,
        total: 0,
        from: 0,
        to: 0
      },

      searchTimer: null,

      // GLOBAL DUPLICATE PROFILES
      duplicateProfiles: [],

      // ADD TENANT FORM
      form: this.emptyTenantForm(),

      // EDIT TENANT FORM
      data: this.emptyTenantForm(),

      // SELECTED TENANT
      selectedTenant: {},

      // USER AND PERMISSIONS
      user: {},
      permissions: [],

      addTenantPermission: false,
      editTenantPermission: false,
      deleteTenantPermission: false,
      vacateTenantPermission: false,

      currentUser: {},
      current_user_id: null,
      current_user: "",

      // UI STATE
      initializing: true,
      submitting: false,

      // UNIT INFORMATION
      unitinfo: {},
      deposit: 0,
      monthly_rent: 0,
      garbage_fee: 0,
      security_fee: 0,
      water_deposit: 0,
      electricity_deposit: 0,

      depositAmount: 0,
      monthRent: 0,
      garbageFee: 0,
      securityFee: 0,
      waterDeposit: 0,
      electricityDeposit: 0,
      depositRent: 0,

      unitNumber: "",
      unitId: null

    };
  },


  computed: {
// TENANTS ON CURRENT PAGE WITH PHONE NUMBERS
smsEligibleTenants() {
  return this.tenants.filter(tenant =>
    !!String(tenant.phone_number || "").trim()
  );
},

// CHECK WHETHER ALL ELIGIBLE TENANTS ON CURRENT PAGE ARE SELECTED
allSmsTenantsSelected() {
  return (
    this.smsEligibleTenants.length > 0 &&
    this.smsEligibleTenants.every(tenant =>
      this.selectedTenantIds.includes(String(tenant.id))
    )
  );
},    
    transferCurrentTenancy() {

      return this.transferActiveTenancies.find(
        tenancy => Number(tenancy.id) === Number(this.transferForm.tenancy_id)
      ) || null;

    },
    // CURRENT PAGE TENANTS
    filteredTenants() {
      return this.tenants;
    },

    // IDENTIFY POSSIBLE DUPLICATE TENANT PROFILES
    // These records come from the global duplicate endpoint,
    // not from the currently displayed pagination page.
    duplicateGroups() {

      const q = (this.searchQuery || "").toLowerCase().trim();

      if (!q) {
        return this.duplicateProfiles;
      }

      return this.duplicateProfiles.filter(group => {

        return group.some(tenant => {

          const status = Number(tenant.status) === 1
            ? "renting active"
            : Number(tenant.status) === 0
              ? "vacated"
              : "closed";

          const searchableFields = [

            tenant.first_name,
            tenant.middle_name,
            tenant.last_name,

            tenant.id_number,
            tenant.phone_number,
            tenant.email_address,

            tenant.property?.name,
            tenant.unit?.unit_number,

            status

          ];

          return searchableFields.some(value =>
            String(value ?? "").toLowerCase().includes(q)
          );

        });

      });

    },

    // NO VACANT UNITS
    showNoUnitsMessage() {
      return !this.propunits || this.propunits.length === 0;
    }

  },


  methods: {
    // =====================================
    // INDIVIDUAL CUSTOM SMS
    // =====================================

    openCustomSms(tenant) {

      if (!String(tenant.phone_number || "").trim()) {
        Swal.fire(
          "Missing Phone Number",
          "This tenant does not have a registered phone number.",
          "warning"
        );
        return;
      }

      this.customSmsTenant = { ...tenant };
      this.customSmsMessage = "";

      const modalElement = document.getElementById("CustomSmsModal");

      const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

      modal.show();

    },


    async sendCustomSms() {

      if (this.sendingCustomSms) return;

      const message = this.customSmsMessage.trim();

      if (!this.customSmsTenant?.id) return;

      if (!message) {
        Swal.fire(
          "Message Required",
          "Please type your message.",
          "warning"
        );
        return;
      }

      this.sendingCustomSms = true;

      try {

        const response = await axios.post(
          `/api/pmstenant/${this.customSmsTenant.id}/send-custom-sms`,
          { message }
        );

        toast.fire(
          "SMS Sent",
          response.data.message || "Your message was submitted successfully.",
          "success"
        );

        const modalElement = document.getElementById("CustomSmsModal");

        const modal = bootstrap.Modal.getInstance(modalElement);

        modal?.hide();

        this.customSmsTenant = null;
        this.customSmsMessage = "";

      } catch (error) {

        console.error("Custom SMS failed:", error);

        Swal.fire(
          "SMS Failed",
          error.response?.data?.message ||
          "Unable to send the SMS. Please try again.",
          "error"
        );

      } finally {

        this.sendingCustomSms = false;

      }

    },    
  // =====================================
// BULK SMS SELECTION
// =====================================

toggleTenantSelection(tenant, checked) {

  const tenantId = String(tenant.id);

  if (checked) {

    // Avoid selecting the same tenant twice.
    if (!this.selectedTenantIds.includes(tenantId)) {

      this.selectedTenantIds.push(tenantId);

      this.selectedSmsTenants.push({ ...tenant });

    }

  } else {

    this.selectedTenantIds =
      this.selectedTenantIds.filter(id => id !== tenantId);

    this.selectedSmsTenants =
      this.selectedSmsTenants.filter(
        item => String(item.id) !== tenantId
      );

  }

},


toggleAllSmsTenants(checked) {

  const currentPageIds = this.smsEligibleTenants.map(
    tenant => String(tenant.id)
  );

  if (checked) {

    this.smsEligibleTenants.forEach(tenant => {

      const tenantId = String(tenant.id);

      if (!this.selectedTenantIds.includes(tenantId)) {

        this.selectedTenantIds.push(tenantId);

        this.selectedSmsTenants.push({ ...tenant });

      }

    });

  } else {

    // Remove only current-page selections.
    // Selections from other pages remain untouched.

    this.selectedTenantIds =
      this.selectedTenantIds.filter(
        id => !currentPageIds.includes(id)
      );

    this.selectedSmsTenants =
      this.selectedSmsTenants.filter(
        tenant => !currentPageIds.includes(String(tenant.id))
      );

  }

},

openBulkSms() {

  if (this.selectedSmsTenants.length === 0) {

    Swal.fire(
      "No Recipients",
      "Please select at least one tenant with a registered phone number.",
      "warning"
    );

    return;

  }

  this.bulkSmsMessage = "";

  const modalElement = document.getElementById("BulkSmsModal");

  const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

  modal.show();

}, 
// =====================================
// REMOVE BULK SMS RECIPIENT
// =====================================

removeBulkSmsRecipient(tenantId) {

  const id = String(tenantId);

  if (this.sendingBulkSms) return;

  // Remove tenant ID from the selected IDs.
  this.selectedTenantIds =
    this.selectedTenantIds.filter(
      selectedId => String(selectedId) !== id
    );

  // Remove tenant from the SMS recipient list.
  this.selectedSmsTenants =
    this.selectedSmsTenants.filter(
      tenant => String(tenant.id) !== id
    );

  toast.fire({
    icon: "success",
    title: "Tenant removed from recipients."
  });

},


// =====================================
// CLEAR ALL TENANT SELECTIONS
// =====================================

clearTenantSelection() {

  if (this.sendingBulkSms) return;

  // Clear both arrays to keep selection state synchronized.
  this.selectedTenantIds = [];

  this.selectedSmsTenants = [];

  toast.fire({
    icon: "success",
    title: "Recipient selection cleared."
  });

},
// =====================================
// SEND BULK SMS
// Uses the existing individual tenant SMS endpoint
// =====================================

async sendBulkSms() {

  if (this.sendingBulkSms) return;

  const message = String(this.bulkSmsMessage || "").trim();

  if (!message) {
    Swal.fire(
      "Message Required",
      "Please type a message before sending.",
      "warning"
    );
    return;
  }

  // Keep only valid selected recipients.
  const recipients = this.selectedSmsTenants.filter(tenant =>
    this.selectedTenantIds.includes(String(tenant.id)) &&
    String(tenant.phone_number || "").trim()
  );

  if (recipients.length === 0) {
    Swal.fire(
      "No Recipients",
      "Please select at least one tenant with a registered phone number.",
      "warning"
    );
    return;
  }

  const confirmation = await Swal.fire({
    title: "Confirm Bulk SMS?",
    html: `
      <p>You are about to send this message to
      <strong>${recipients.length} tenant(s)</strong>.</p>
      <p class="text-muted small mb-0">
        SMS charges may apply to every recipient.
      </p>
    `,
    icon: "question",
    showCancelButton: true,
    confirmButtonColor: "#006400",
    cancelButtonColor: "#6c757d",
    confirmButtonText: "Yes, Send SMS"
  });

  if (!confirmation.isConfirmed) return;

  this.sendingBulkSms = true;

  let successful = [];
  let failed = [];

  try {

    // Send sequentially to avoid firing many requests simultaneously.
    for (const tenant of recipients) {

      try {

        await axios.post(
          `/api/pmstenant/${tenant.id}/send-custom-sms`,
          { message }
        );

        successful.push(tenant);

      } catch (error) {

        console.error(
          `Bulk SMS failed for tenant ${tenant.id}:`,
          error
        );

        failed.push({
          tenant,
          reason:
            error.response?.data?.message ||
            "SMS delivery request failed."
        });

      }

    }

    // Remove successful recipients from the selection.
    const successfulIds = successful.map(
      tenant => String(tenant.id)
    );

    this.selectedTenantIds =
      this.selectedTenantIds.filter(
        id => !successfulIds.includes(String(id))
      );

    this.selectedSmsTenants =
      this.selectedSmsTenants.filter(
        tenant => !successfulIds.includes(String(tenant.id))
      );

    // All messages were submitted successfully.
    if (failed.length === 0) {

      Swal.fire({
        title: "Bulk SMS Completed",
        html: `
          <div class="text-success mb-2">
            <strong>${successful.length} SMS request(s) submitted successfully.</strong>
          </div>
          <div class="small text-muted">
            All selected recipients have been processed.
          </div>
        `,
        icon: "success"
      });

      const modalElement = document.getElementById("BulkSmsModal");
      const modal = bootstrap.Modal.getInstance(modalElement);

      modal?.hide();

      this.bulkSmsMessage = "";

    } else {

      // Keep failed recipients selected for retry.
      Swal.fire({
        title: "Bulk SMS Partially Completed",
        html: `
          <div class="text-success mb-2">
            <strong>${successful.length}</strong> SMS request(s) submitted successfully.
          </div>

          <div class="text-danger mb-2">
            <strong>${failed.length}</strong> SMS request(s) failed.
          </div>

          <p class="small text-muted mb-0">
            Failed recipients remain selected in the recipient list.
            You can retry after checking their details.
          </p>
        `,
        icon: "warning"
      });

    }

  } catch (error) {

    console.error("Bulk SMS processing failed:", error);

    Swal.fire(
      "Bulk SMS Failed",
      "An unexpected error occurred while processing the recipients.",
      "error"
    );

  } finally {

    this.sendingBulkSms = false;

  }

},
    // =====================================
    // TRANSFER TENANCY
    // =====================================


    async openTransferTenancy(tenant) {

      this.transferLoading = true;

      this.transferActiveTenancies = [];
      this.transferUnits = [];

      this.transferForm = {
        tenant_id: tenant.id,
        tenant_name: [
          tenant.first_name,
          tenant.middle_name,
          tenant.last_name
        ].filter(Boolean).join(" "),
        id_number: tenant.id_number || "",
        tenancy_id: "",
        pms_property_id: "",
        pms_unit_id: "",
        start_date: new Date().toISOString().slice(0, 10),
        monthly_rent: "",
        deposit: ""
      };

      const modal = new bootstrap.Modal(
        document.getElementById("TransferTenancyModal")
      );

      modal.show();

      try {

        const response = await axios.get(
          "/api/pmstenant/" + tenant.id
        );

        const profiles = response.data.tenant?.tenancies || [];

        this.transferActiveTenancies = profiles.filter(
          tenancy => Number(tenancy.status) === 1
        );

        if (this.transferActiveTenancies.length === 1) {

          this.transferForm.tenancy_id =
            this.transferActiveTenancies[0].id;

        }

        if (this.transferActiveTenancies.length === 0) {

          Swal.fire(
            "No Active Tenancy",
            "This tenant does not have an active tenancy to transfer.",
            "info"
          );

        }

      } catch (error) {

        console.error("Unable to load tenant tenancies:", error);

        Swal.fire(
          "Error",
          "Unable to retrieve the tenant's active tenancies.",
          "error"
        );

      } finally {

        this.transferLoading = false;

      }

    },


    handleTransferTenancySelection() {

      this.transferForm.pms_property_id = "";
      this.transferForm.pms_unit_id = "";
      this.transferForm.monthly_rent = "";
      this.transferForm.deposit = "";

      this.transferUnits = [];

    },


    async handleTransferPropertyChange() {

      this.transferForm.pms_unit_id = "";
      this.transferForm.monthly_rent = "";
      this.transferForm.deposit = "";

      this.transferUnits = [];

      if (!this.transferForm.pms_property_id) return;

      try {

        const response = await axios.get(
          "/api/pmsvacantunits/" + this.transferForm.pms_property_id
        );

        this.transferUnits = response.data.units || [];

      } catch (error) {

        console.error("Unable to load destination units:", error);

        Swal.fire(
          "Error",
          "Unable to load vacant units for the selected property.",
          "error"
        );

      }

    },


    async getTransferUnitInfo() {

      this.transferForm.monthly_rent = "";
      this.transferForm.deposit = "";

      if (!this.transferForm.pms_unit_id) return;

      try {

        const response = await axios.get(
          "/api/pmsunit/" + this.transferForm.pms_unit_id
        );

        const unit = response.data.unit;

        if (!unit || !this.unitHasPricing(unit)) {

          Swal.fire(
            "Pricing Required",
            "The selected unit does not have valid rent and deposit configured.",
            "warning"
          );

          this.transferForm.pms_unit_id = "";

          return;

        }

        this.transferForm.monthly_rent = unit.monthly_rent;
        this.transferForm.deposit = unit.deposit;

      } catch (error) {

        console.error("Unable to retrieve destination unit:", error);

        Swal.fire(
          "Error",
          "Unable to retrieve the selected unit's details.",
          "error"
        );

      }

    },


    async submitTransfer() {

      if (this.submitting) return;

      if (
        !this.transferForm.tenant_id ||
        !this.transferForm.tenancy_id ||
        !this.transferForm.pms_property_id ||
        !this.transferForm.pms_unit_id ||
        !this.transferForm.start_date
      ) {

        Swal.fire(
          "Missing Information",
          "Select the active tenancy, destination property, vacant unit and transfer date.",
          "warning"
        );

        return;

      }

      const selectedUnit = this.transferUnits.find(
        unit => Number(unit.id) === Number(this.transferForm.pms_unit_id)
      );

      if (!selectedUnit || !this.unitHasPricing(selectedUnit)) {

        Swal.fire(
          "Pricing Required",
          "The destination unit must have valid rent and deposit configured.",
          "warning"
        );

        return;

      }

      if (
        Number(this.transferForm.pms_unit_id) ===
        Number(this.transferCurrentTenancy?.pms_unit_id)
      ) {

        Swal.fire(
          "Invalid Destination",
          "The destination unit cannot be the tenant's current unit.",
          "warning"
        );

        return;

      }

      const confirmation = await Swal.fire({

        title: "Confirm Tenancy Transfer?",
        html: `
          <p>This will close the selected active tenancy and create a new one.</p>
          <p><strong>Previous tenancy and statements will be retained.</strong></p>
        `,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#006400",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Yes, transfer tenancy"

      });

      if (!confirmation.isConfirmed) return;

      this.submitting = true;

      try {

        await axios.post(
          "/api/pmstenancies/" +
          this.transferForm.tenancy_id +
          "/transfer",
          {
            pms_property_id: this.transferForm.pms_property_id,
            pms_unit_id: this.transferForm.pms_unit_id,
            start_date: this.transferForm.start_date
          }
        );

        toast.fire(
          "Successful",
          "Tenancy transferred successfully.",
          "success"
        );

        const modal = bootstrap.Modal.getInstance(
          document.getElementById("TransferTenancyModal")
        );

        modal?.hide();

        this.transferActiveTenancies = [];
        this.transferUnits = [];

        await this.loadLists();

      } catch (error) {

        console.error("Tenancy transfer failed:", error);

        const message =
          error.response?.data?.errors?.pms_unit_id?.[0] ||
          error.response?.data?.errors?.tenancy?.[0] ||
          error.response?.data?.message ||
          "Unable to transfer tenancy.";

        Swal.fire(
          "Transfer Failed",
          message,
          "error"
        );

      } finally {

        this.submitting = false;

      }

    },
    // =====================================
    // PAGINATION AND SEARCH
    // =====================================

    handleSearch() {

      clearTimeout(this.searchTimer);

      this.searchTimer = setTimeout(() => {

        this.pagination.current_page = 1;

        this.loadLists();

      }, 400);

    },


    async changePage(page) {

      if (
        page < 1 ||
        page > this.pagination.last_page ||
        page === this.pagination.current_page
      ) {
        return;
      }

      this.pagination.current_page = page;

      await this.loadLists();

    },


    async changePerPage() {

      this.pagination.current_page = 1;

      await this.loadLists();

    },


    // =====================================
    // UNIT PRICING
    // =====================================

    unitHasPricing(unit) {

      return (
        unit.monthly_rent !== null &&
        unit.monthly_rent !== "" &&
        Number(unit.monthly_rent) > 0 &&

        unit.deposit !== null &&
        unit.deposit !== "" &&
        Number(unit.deposit) > 0
      );

    },


    // =====================================
    // ADD NEW TENANCY FOR EXISTING TENANT
    // =====================================

    async addTenancy(tenant) {

      this.tenancyForm = {
        tenant_id: tenant.id,

        first_name: tenant.first_name || "",
        middle_name: tenant.middle_name || "",
        last_name: tenant.last_name || "",

        id_number: tenant.id_number || "",
        phone_number: tenant.phone_number || "",
        email_address: tenant.email_address || "",

        pms_property_id: "",
        pms_unit_id: "",

        start_date: new Date().toISOString().slice(0, 10),

        monthly_rent: "",
        deposit: ""
      };

      this.tenancyUnits = [];

      const modal = new bootstrap.Modal(
        document.getElementById("AddTenancyModal")
      );

      modal.show();

    },


    async handleTenancyPropertyChange() {

      this.tenancyForm.pms_unit_id = "";
      this.tenancyForm.monthly_rent = "";
      this.tenancyForm.deposit = "";

      this.tenancyUnits = [];

      if (!this.tenancyForm.pms_property_id) return;

      try {

        const response = await axios.get(
          "/api/pmsvacantunits/" + this.tenancyForm.pms_property_id
        );

        this.tenancyUnits = response.data.units || [];

      } catch (error) {

        console.error("Unable to load vacant units:", error);

        Swal.fire(
          "Error",
          "Unable to load vacant units for the selected property.",
          "error"
        );

      }

    },


    async getTenancyUnitInfo() {

      if (!this.tenancyForm.pms_unit_id) return;

      try {

        const response = await axios.get(
          "/api/pmsunit/" + this.tenancyForm.pms_unit_id
        );

        const unit = response.data.unit;

        if (!unit) return;

        this.tenancyForm.monthly_rent = unit.monthly_rent || 0;
        this.tenancyForm.deposit = unit.deposit || 0;

      } catch (error) {

        console.error("Unable to retrieve unit details:", error);

        Swal.fire(
          "Error",
          "Unable to retrieve the selected unit details.",
          "error"
        );

      }

    },


    async submitNewTenancy() {

      if (this.submitting) return;

      if (
        !this.tenancyForm.tenant_id ||
        !this.tenancyForm.pms_property_id ||
        !this.tenancyForm.pms_unit_id ||
        !this.tenancyForm.start_date ||
        this.tenancyForm.monthly_rent === "" ||
        this.tenancyForm.deposit === ""
      ) {

        Swal.fire(
          "Missing Information",
          "Please select a property and unit and complete the tenancy dates, rent and deposit.",
          "warning"
        );

        return;

      }

      if (
        Number(this.tenancyForm.monthly_rent) < 0 ||
        Number(this.tenancyForm.deposit) < 0
      ) {

        Swal.fire(
          "Invalid Amount",
          "Rent and deposit cannot be negative.",
          "warning"
        );

        return;

      }

      const selectedUnit = this.tenancyUnits.find(
        unit => Number(unit.id) === Number(this.tenancyForm.pms_unit_id)
      );

      if (!selectedUnit || !this.unitHasPricing(selectedUnit)) {

        Swal.fire(
          "Unit Pricing Not Configured",
          "Configure the monthly rent and security deposit for this unit before creating a tenancy.",
          "warning"
        );

        return;
      }

      this.submitting = true;

      try {

        const payload = {
          pms_property_id: this.tenancyForm.pms_property_id,
          pms_unit_id: this.tenancyForm.pms_unit_id,
          start_date: this.tenancyForm.start_date,
          monthly_rent: this.tenancyForm.monthly_rent,
          deposit: this.tenancyForm.deposit
        };

        await axios.post(
          "/api/tenants/" + this.tenancyForm.tenant_id + "/tenancies",
          payload
        );

        toast.fire(
          "Successful",
          "New tenancy created successfully.",
          "success"
        );

        const modal = bootstrap.Modal.getInstance(
          document.getElementById("AddTenancyModal")
        );

        modal?.hide();

        this.tenancyUnits = [];

        await this.loadLists();

      } catch (error) {

        console.error("New tenancy registration failed:", error);

        const message =
          error.response?.data?.errors?.pms_unit_id?.[0] ||
          error.response?.data?.errors?.start_date?.[0] ||
          error.response?.data?.message ||
          "Unable to create the new tenancy.";

        Swal.fire(
          "Unable to Create Tenancy",
          message,
          "error"
        );

      } finally {

        this.submitting = false;

      }

    },


    // =====================================
    // TENANT HARMONISATION
    // =====================================

    openHarmonisationReview(group) {

      this.harmonisationGroup = [...group];

      // No master profile selected by default.
      this.masterTenantId = null;

      const modal = new bootstrap.Modal(
        document.getElementById("TenantHarmonisationModal")
      );

      modal.show();

    },


    async prepareHarmonisation() {

      if (!this.masterTenantId) {
        Swal.fire(
          "Select Master Profile",
          "Please choose the tenant profile that should be retained.",
          "warning"
        );
        return;
      }

      const tenantIds = this.harmonisationGroup.map(
        tenant => Number(tenant.id)
      );

      const masterId = Number(this.masterTenantId);

      if (
        tenantIds.length < 2 ||
        !tenantIds.includes(masterId)
      ) {
        Swal.fire(
          "Invalid Selection",
          "Please select valid tenant profiles and a master profile.",
          "error"
        );
        return;
      }

      // Close the selection modal.
      const modalElement = document.getElementById(
        "TenantHarmonisationModal"
      );

      const modal = bootstrap.Modal.getInstance(modalElement);

      modal?.hide();

      // Navigate to the dedicated review page.
      this.$router.push({
        name: "TenantHarmonisationReview",
        query: {
          tenant_ids: tenantIds.join(","),
          master_tenant_id: masterId
        }
      });

    },


    // =====================================
    // FORM HELPERS
    // =====================================

    emptyTenantForm() {

      return {
        first_name: "",
        middle_name: "",
        last_name: "",
        id_number: "",
        email_address: "",
        phone_number: "",
        mpesa_code: "",
        balance: "",
        pms_property_id: "",
        pms_unit_id: ""
      };

    },


    clearFilters() {

      clearTimeout(this.searchTimer);

      this.searchQuery = "";

      this.pagination.current_page = 1;

      this.loadLists();

    },


    // =====================================
    // ADD TENANT
    // =====================================

    addTenant() {

      this.form = this.emptyTenantForm();

      this.propunits = [];
      this.propertySearchQuery = "";
      this.filteredProperties = [...this.properties];

      const modal = new bootstrap.Modal(
        document.getElementById("AddTenantModal")
      );

      modal.show();

    },


    validateForm() {

      let isValid = true;

      const fields = [
        "first_name",
        "last_name",
        "phone_number",
        "property",
        "unit"
      ];

      fields.forEach(id => {

        const element = document.getElementById(id);

        if (!element) return;

        element.classList.remove("is-invalid");

      });


      if (!this.form.first_name?.trim()) {

        document.getElementById("first_name").classList.add("is-invalid");

        isValid = false;

      }


      if (!this.form.last_name?.trim()) {

        document.getElementById("last_name").classList.add("is-invalid");

        isValid = false;

      }


      if (!this.form.phone_number?.trim()) {

        document.getElementById("phone_number").classList.add("is-invalid");

        isValid = false;

      }


      if (!this.form.pms_property_id) {

        document.getElementById("property").classList.add("is-invalid");

        isValid = false;

      }


      if (!this.form.pms_unit_id) {

        document.getElementById("unit").classList.add("is-invalid");

        isValid = false;

      }

      return isValid;

    },


    async submit() {

      if (this.submitting) return;

      if (!this.validateForm()) return;

      const selectedUnit = this.propunits.find(
        unit => Number(unit.id) === Number(this.form.pms_unit_id)
      );

      if (!selectedUnit || !this.unitHasPricing(selectedUnit)) {

        Swal.fire(
          "Unit Pricing Not Configured",
          "The selected unit must have a valid monthly rent and security deposit configured before a tenant can be registered.",
          "warning"
        );

        return;
      }

      this.submitting = true;

      try {

        const response = await axios.post(
          "/api/tenants",
          this.form
        );

        this.createdTenantId = response.data.tenant?.id;

        toast.fire(
          "Success!",
          "Tenant added successfully!",
          "success"
        );

        const modal = bootstrap.Modal.getInstance(
          document.getElementById("AddTenantModal")
        );

        modal?.hide();

        this.form = this.emptyTenantForm();

        this.propunits = [];

        await this.loadLists();

      } catch (error) {

        console.error("Error registering tenant:", error);

        const message =
          error.response?.data?.errors?.id_number?.[0] ||
          error.response?.data?.errors?.pms_unit_id?.[0] ||
          error.response?.data?.errors?.phone_number?.[0] ||
          error.response?.data?.message ||
          "An error occurred while adding the tenant.";

        Swal.fire(
          "Unable to Register Tenant",
          message,
          "warning"
        );

      } finally {

        this.submitting = false;

      }

    },


    // =====================================
    // EDIT TENANT
    // =====================================

    async editTenant(tenant) {

      // Avoid editing the original table object directly
      this.data = {
        ...this.emptyTenantForm(),
        ...tenant,
        pms_property_id: tenant.pms_property_id,
        pms_unit_id: tenant.pms_unit_id
      };

      // Keep the existing unit available for selection
      await this.getUnits(
        tenant.pms_property_id,
        tenant.unit
      );

      const modal = new bootstrap.Modal(
        document.getElementById("EditTenantModal")
      );

      modal.show();

    },


    async submitChanges() {

      if (this.submitting) return;

      if (
        !this.data.first_name?.trim() ||
        !this.data.last_name?.trim() ||
        !this.data.phone_number?.trim() ||
        !this.data.pms_property_id ||
        !this.data.pms_unit_id
      ) {

        Swal.fire(
          "Missing Information",
          "Please complete the required tenant details.",
          "warning"
        );

        return;

      }

      this.submitting = true;

      try {

        await axios.put(
          "/api/pmstenant/" + this.data.id,
          this.data
        );

        toast.fire(
          "Success!",
          "Tenant updated successfully!",
          "success"
        );

        const modal = bootstrap.Modal.getInstance(
          document.getElementById("EditTenantModal")
        );

        modal?.hide();

        await this.loadLists();

      } catch (error) {

        console.error("Tenant update error:", error);

        Swal.fire(
          "Unable to Update Tenant",
          error.response?.data?.message ||
          "Failed to update tenant.",
          "error"
        );

      } finally {

        this.submitting = false;

      }

    },


    // =====================================
    // VIEW TENANT
    // =====================================

    viewTenant(tenant) {

      this.selectedTenant = { ...tenant };

      const modal = new bootstrap.Modal(
        document.getElementById("viewTenantModal")
      );

      modal.show();

    },


    format_date(value) {

      if (value) {
        return moment(String(value)).format("lll");
      }

      return "";

    },


    // =====================================
    // PROPERTY SEARCH
    // =====================================

    filterProperties() {

      const query = (
        this.propertySearchQuery || ""
      ).toLowerCase().trim();

      if (!query) {

        this.filteredProperties = [...this.properties];

        return;

      }

      this.filteredProperties = this.properties.filter(property => {

        return String(property.name || "")
          .toLowerCase()
          .includes(query);

      });

    },


    // =====================================
    // PROPERTY / UNIT SELECTION
    // =====================================

    handleAddPropertyChange() {

      this.form.pms_unit_id = "";

      this.propunits = [];

      this.getUnits(this.form.pms_property_id);

    },


    handleEditPropertyChange() {

      this.data.pms_unit_id = "";

      this.propunits = [];

      this.getUnits(this.data.pms_property_id);

    },


    async getUnits(propertyId, currentUnit = null) {

      if (!propertyId) {

        this.propunits = [];

        return;

      }

      try {

        const response = await axios.get(
          "/api/pmsvacantunits/" + propertyId
        );

        this.propunits = response.data.units || [];


        /*
         * When editing a tenant, their current unit may not be
         * returned by the vacant-units endpoint.
         *
         * Add the current unit back into the list so that it
         * remains selectable.
         */

        if (
          currentUnit &&
          String(currentUnit.pms_property_id) === String(propertyId)
        ) {

          const exists = this.propunits.some(unit =>
            Number(unit.id) === Number(currentUnit.id)
          );

          if (!exists) {

            this.propunits.push(currentUnit);

          }

        }

      } catch (error) {

        console.error("Error loading units:", error);

        this.propunits = [];

      }

    },


    async getUnitInfo() {

      if (!this.form.pms_unit_id) return;

      try {

        const response = await axios.get(
          "/api/pmsunit/" + this.form.pms_unit_id
        );

        this.unitinfo = response.data.unit;

        this.deposit = parseInt(this.unitinfo.deposit || 0);
        this.monthly_rent = parseInt(this.unitinfo.monthly_rent || 0);
        this.garbage_fee = parseInt(this.unitinfo.garbage_fee || 0);
        this.security_fee = parseInt(this.unitinfo.security_fee || 0);
        this.water_deposit = parseInt(this.unitinfo.water_deposit || 0);
        this.electricity_deposit = parseInt(this.unitinfo.electricity_deposit || 0);

        this.depositAmount = this.unitinfo.deposit;
        this.monthRent = this.unitinfo.monthly_rent;
        this.garbageFee = this.unitinfo.garbage_fee;
        this.securityFee = this.unitinfo.security_fee;
        this.waterDeposit = this.unitinfo.water_deposit;
        this.electricityDeposit = this.unitinfo.electricity_deposit;

        this.depositRent =
          this.deposit +
          this.monthly_rent +
          this.garbage_fee +
          this.security_fee +
          this.water_deposit +
          this.electricity_deposit;

        this.unitNumber = this.unitinfo.unit_number;
        this.unitId = this.unitinfo.id;

      } catch (error) {

        console.error("Error fetching unit information:", error);

      }

    },


    // =====================================
    // NAVIGATION
    // =====================================

    navigateTo(location) {

      this.$router.push(location);

    },


    getPhoto() {

      return "/storage/properties/";

    },


    // =====================================
    // VACATE TENANT
    // =====================================

    async vacateTenant(id) {

      const result = await Swal.fire({

        title: "Vacate Tenant?",
        text: "This will mark the tenant as vacated.",
        icon: "warning",

        showCancelButton: true,

        confirmButtonColor: "#006400",
        cancelButtonColor: "#FFA500",

        confirmButtonText: "Yes, vacate tenant"

      });

      if (!result.isConfirmed) return;

      try {

        await axios.put("/api/vacatetenant/" + id);

        toast.fire(
          "Successful",
          "Tenant has been vacated.",
          "success"
        );

        await this.loadLists();

      } catch (error) {

        console.error("Vacating tenant failed:", error);

        Swal.fire(
          "Failed",
          error.response?.data?.message ||
          "Unable to vacate tenant.",
          "error"
        );

      }

    },


    // =====================================
    // REOPEN TENANT
    // =====================================

    async reopenTenant(id) {

      const result = await Swal.fire({

        title: "Reopen Tenant?",
        text: "Are you sure you want to reopen this tenant?",
        icon: "question",

        showCancelButton: true,

        confirmButtonColor: "#006400",
        cancelButtonColor: "#FFA500",

        confirmButtonText: "Yes, reopen"

      });

      if (!result.isConfirmed) return;

      try {

        await axios.put("/api/reopentenant/" + id);

        toast.fire(
          "Successful",
          "Tenant has been reopened.",
          "success"
        );

        await this.loadLists();

      } catch (error) {

        console.error("Reopening tenant failed:", error);

        Swal.fire(
          "Failed",
          error.response?.data?.message ||
          "Unable to reopen tenant.",
          "error"
        );

      }

    },


    // =====================================
    // DELETE TENANT
    // =====================================

    deleteTenant(id) {

      Swal.fire({

        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",

        showCancelButton: true,

        confirmButtonColor: "#006400",
        cancelButtonColor: "#FFA500",

        confirmButtonText: "Yes, delete it!"

      }).then(async result => {

        if (!result.isConfirmed) return;

        try {

          await axios.delete("/api/pmstenant/" + id);

          toast.fire(
            "Deleted!",
            "Tenant has been deleted.",
            "success"
          );


          // REGISTER ACTIVITY
          if (this.current_user_id) {

            const payload = {

              description:
                `${this.current_user} deleted tenant ID ${id}`,

              user_id: this.current_user_id

            };

            try {

              await axios.post("/api/activity", payload);

            } catch (activityError) {

              console.error(
                "Activity registration failed:",
                activityError
              );

            }

          }

          await this.loadLists();

        } catch (error) {

          console.error("Tenant deletion failed:", error);

          Swal.fire(
            "Failed!",
            error.response?.data?.message ||
            "There was a problem deleting this tenant.",
            "error"
          );

        }

      });

    },


    // =====================================
    // USER PERMISSIONS
    // =====================================

    async getUserPermissions(id) {

      try {

        const response = await axios.get(
          "/api/userpermissions/" + id
        );

        this.permissions = response.data.permissions || [];

        const hasPermission = permissionId => {

          return this.permissions.some(permission =>

            Number(permission.permission_id) === permissionId &&
            Number(permission.status) === 1

          );

        };

        this.addTenantPermission = hasPermission(6);

        this.editTenantPermission = hasPermission(7);

        this.deleteTenantPermission = hasPermission(8);

        this.vacateTenantPermission = hasPermission(9);

      } catch (error) {

        console.error("Error fetching permissions:", error);

        this.addTenantPermission = false;
        this.editTenantPermission = false;
        this.deleteTenantPermission = false;
        this.vacateTenantPermission = false;

      }

    },


    // =====================================
    // LOAD TENANTS / PROPERTIES
    // =====================================

    async loadLists() {

      this.initializing = true;

      try {

        const results = await Promise.allSettled([

          // PAGINATED TENANT RECORDS
          axios.get("/api/lists/tenants", {
            params: {
              page: this.pagination.current_page,
              per_page: this.pagination.per_page,
              search: this.searchQuery
            }
          }),

          // GLOBAL DUPLICATE DETECTION
          // This endpoint must inspect ALL primary profiles,
          // independently of the pagination request.
          axios.get("/api/lists/tenant-duplicates")

        ]);

        // -------------------------------------
        // TENANT LIST RESPONSE
        // -------------------------------------

        if (results[0].status === "fulfilled") {

          const response = results[0].value;

          this.properties = response.data.pmsproperties || [];

          this.filteredProperties = [...this.properties];

          this.units = response.data.units || [];

          const paginator = response.data.pmstenants;

          this.tenants = paginator?.data || [];

          this.pagination = {
            current_page: paginator?.current_page || 1,
            last_page: paginator?.last_page || 1,
            per_page: paginator?.per_page || this.pagination.per_page,
            total: paginator?.total || 0,
            from: paginator?.from || 0,
            to: paginator?.to || 0
          };

        } else {

          throw results[0].reason;

        }


        // -------------------------------------
        // GLOBAL DUPLICATE RESPONSE
        // -------------------------------------

        if (results[1].status === "fulfilled") {

          this.duplicateProfiles =
            results[1].value.data.duplicateGroups || [];

        } else {

          console.error(
            "Unable to retrieve global duplicate profiles:",
            results[1].reason
          );

          this.duplicateProfiles = [];

        }

      } catch (error) {

        console.error("Error fetching tenant list:", error);

        Swal.fire(
          "Error",
          "Unable to load tenant records.",
          "error"
        );

      } finally {

        this.initializing = false;

      }

    }

  },


  // =====================================
  // COMPONENT MOUNTED
  // =====================================

  async mounted() {

    await this.loadLists();


    // CURRENT USER
    try {

      this.currentUser = JSON.parse(
        localStorage.getItem("user")
      ) || {};

      this.user = this.currentUser;

      this.current_user_id = this.currentUser.id;

      this.current_user =
        `${this.currentUser.first_name || ""} ${this.currentUser.last_name || ""}`.trim();


      if (this.current_user_id) {

        await this.getUserPermissions(this.current_user_id);

      }

    } catch (error) {

      console.error("Unable to read logged-in user:", error);

    }

  },


  // =====================================
  // COMPONENT CLEANUP
  // =====================================

  beforeUnmount() {

    clearTimeout(this.searchTimer);

  }

};
</script>
