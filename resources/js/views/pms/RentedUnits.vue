
<template>
  <TheMaster>
    <section class="section dashboard rented-units-page">
      <div class="row">
        <div class="col-12">

          <!-- PAGE HEADER -->
          <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
              <h4 class="fw-bold mb-1">Rented Units</h4>
              <p class="text-muted mb-0">
                Manage occupied units across your properties.
              </p>
            </div>

            <div class="dropdown mt-3 mt-md-0">
              <button
                class="btn btn-success rounded-pill px-3 dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <i class="ri-add-line me-1"></i> Quick Links
              </button>

              <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li>
                  <a @click.prevent="navigateTo('/managedproperties')" class="dropdown-item" href="#">
                    <i class="ri-building-fill me-2"></i> Properties
                  </a>
                </li>
                <li>
                  <a @click.prevent="navigateTo('/pmstenants')" class="dropdown-item" href="#">
                    <i class="ri-user-fill me-2"></i> Tenants
                  </a>
                </li>
                <li>
                  <a @click.prevent="navigateTo('/pmslandlords')" class="dropdown-item" href="#">
                    <i class="ri-user-fill me-2"></i> Landlords
                  </a>
                </li>
              </ul>
            </div>
          </div>

          <!-- SUMMARY CARDS -->
          <div class="row g-3 mb-4">

            <div class="col-md-4">
              <div class="card rented-summary-card h-100">
                <div class="card-body d-flex align-items-center">
                  <div class="summary-icon bg-success-subtle text-success">
                    <i class="ri-home-4-line"></i>
                  </div>
                  <div class="ms-3">
                    <div class="text-muted small">Rented Units</div>
                    <h4 class="fw-bold mb-0">
                      {{ rentedunits.length }}
                    </h4>
                    <small class="text-muted">Currently occupied</small>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="card rented-summary-card h-100">
                <div class="card-body d-flex align-items-center">
                  <div class="summary-icon bg-primary-subtle text-primary">
                    <i class="ri-money-dollar-circle-line"></i>
                  </div>
                  <div class="ms-3">
                    <div class="text-muted small">Monthly Rent</div>
                    <h4 class="fw-bold mb-0">
                      {{ formatCurrency(totalMonthlyRent) }}
                    </h4>
                    <small class="text-muted">Combined monthly rent</small>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="card rented-summary-card h-100">
                <div class="card-body d-flex align-items-center">
                  <div class="summary-icon bg-warning-subtle text-warning">
                    <i class="ri-safe-2-line"></i>
                  </div>
                  <div class="ms-3">
                    <div class="text-muted small">Total Deposits</div>
                    <h4 class="fw-bold mb-0">
                      {{ formatCurrency(totalDeposits) }}
                    </h4>
                    <small class="text-muted">Deposits held for occupied units</small>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <!-- RENTED UNITS TABLE -->
          <div class="card rented-table-card">
            <div class="card-body">

              <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <div>
                  <h5 class="fw-bold mb-1">Occupied Units</h5>
                  <small class="text-muted">
                    View and manage rented units.
                  </small>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mt-md-0">
                  <div class="input-group rented-search">
                    <span class="input-group-text bg-white border-end-0">
                      <i class="ri-search-line text-muted"></i>
                    </span>
                    <input
                      type="text"
                      class="form-control border-start-0"
                      placeholder="Search units or properties..."
                      v-model="searchTerm"
                      @input="currentPage = 1"
                    />
                  </div>
                </div>
              </div>

              <div class="table-responsive">
                <table class="table align-middle rented-units-table">
                  <thead>
                    <tr>
                      <th>Unit</th>
                      <th>Property</th>
                      <th>Type</th>
                      <th>Monthly Rent</th>
                      <th>Deposit</th>
                      <th>Status</th>
                      <th class="text-end">Action</th>
                    </tr>
                  </thead>

                  <tbody v-if="loadingUnits">
                    <tr>
                      <td colspan="7" class="text-center py-5">
                        <div class="spinner-border text-success" role="status"></div>
                        <div class="text-muted mt-2">Loading rented units...</div>
                      </td>
                    </tr>
                  </tbody>

                  <tbody v-else-if="filteredRentedUnits.length === 0">
                    <tr>
                      <td colspan="7" class="text-center py-5">
                        <i class="ri-home-4-line text-muted empty-icon"></i>
                        <h6 class="fw-bold mt-2">No rented units found</h6>
                        <p class="text-muted mb-0">
                          {{ searchTerm ? 'Try another search term.' : 'There are currently no rented units.' }}
                        </p>
                      </td>
                    </tr>
                  </tbody>

                  <tbody v-else>
                    <tr v-for="unit in paginatedRentedUnits" :key="unit.id">

                      <td>
                        <div class="fw-bold text-dark">
                          {{ unit.unit_number || 'N/A' }}
                        </div>
                        <small class="text-muted">Unit ID: {{ unit.id }}</small>
                      </td>

                      <td>
                        <div class="fw-semibold">
                          {{ unit.property_name || unit.property?.name || 'N/A' }}
                        </div>
                        <small class="text-muted">
                          Property #{{ unit.property_id || unit.pms_property_id || 'N/A' }}
                        </small>
                      </td>

                      <td>
                        <span class="unit-type-badge">
                          {{ unit.type || 'Unspecified' }}
                        </span>
                      </td>

                      <td class="fw-semibold text-dark">
                        {{ formatCurrency(unit.monthly_rent) }}
                      </td>

                      <td>
                        {{ formatCurrency(unit.deposit) }}
                      </td>

                      <td>
                        <span
                          v-if="unit.status == 1"
                          class="badge bg-success-subtle text-success rounded-pill px-3 py-2"
                        >
                          <i class="ri-checkbox-circle-fill me-1"></i> Rented
                        </span>
                        <span
                          v-else
                          class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2"
                        >
                          Not Rented
                        </span>
                      </td>

                      <td class="text-end">
                        <div class="dropdown">
                          <button
                            class="btn btn-light btn-sm rounded-pill px-3 border dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                          >
                            Actions
                          </button>

                          <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li>
                              <a @click.prevent="viewUnit(unit)" class="dropdown-item" href="#">
                                <i class="ri-eye-line me-2"></i> View Details
                              </a>
                            </li>

                            <li v-if="editUnitPermission">
                              <a @click.prevent="editUnit(unit)" class="dropdown-item" href="#">
                                <i class="ri-pencil-line me-2"></i> Edit Unit
                              </a>
                            </li>

                            <li v-if="deleteUnitPermission">
                              <hr class="dropdown-divider">
                              <a
                                @click.prevent="deleteUnit(unit.id)"
                                class="dropdown-item text-danger"
                                href="#"
                              >
                                <i class="ri-delete-bin-line me-2"></i> Delete Unit
                              </a>
                            </li>
                          </ul>
                        </div>
                      </td>

                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- PAGINATION -->
              <div
                v-if="!loadingUnits && filteredRentedUnits.length > 0"
                class="d-flex flex-wrap justify-content-between align-items-center mt-3"
              >
                <div class="text-muted small mb-2 mb-md-0">
                  Showing {{ paginationStart }}–{{ paginationEnd }}
                  of {{ filteredRentedUnits.length }} units
                </div>

                <div class="d-flex align-items-center gap-2">
                  <select
                    class="form-select form-select-sm"
                    style="width: 75px;"
                    v-model.number="pageSize"
                    @change="currentPage = 1"
                  >
                    <option :value="10">10</option>
                    <option :value="25">25</option>
                    <option :value="50">50</option>
                    <option :value="100">100</option>
                  </select>

                  <button
                    class="btn btn-sm btn-outline-secondary"
                    :disabled="currentPage === 1"
                    @click="goToPage(currentPage - 1)"
                  >
                    Previous
                  </button>

                  <span class="small text-muted">
                    {{ currentPage }} / {{ totalPages }}
                  </span>

                  <button
                    class="btn btn-sm btn-outline-secondary"
                    :disabled="currentPage === totalPages"
                    @click="goToPage(currentPage + 1)"
                  >
                    Next
                  </button>
                </div>
              </div>

            </div>
          </div>

        </div>
      </div>

      <!-- VIEW UNIT MODAL -->
      <div
        class="modal fade"
        id="viewModal"
        tabindex="-1"
        aria-labelledby="viewModalLabel"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content border-0 shadow">

            <div class="modal-header text-white" style="background-color: #14532d;">
              <div>
                <h5 class="modal-title fw-bold mb-1" id="viewModalLabel">
                  Unit {{ selectedUnit.unit_number || '' }}
                </h5>
                <small class="text-white-50">
                  {{ selectedUnit.property_name || selectedUnit.property?.name || 'Property details' }}
                </small>
              </div>
              <button
                type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="modal"
                aria-label="Close"
              ></button>
            </div>

            <div class="modal-body p-4">

              <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                  <small class="text-muted">Unit status</small>
                  <div>
                    <span
                      v-if="selectedUnit.status == 1"
                      class="badge bg-success rounded-pill px-3 py-2"
                    >
                      Rented
                    </span>
                    <span v-else class="badge bg-secondary rounded-pill px-3 py-2">
                      Not Rented
                    </span>
                  </div>
                </div>

                <div class="text-end">
                  <small class="text-muted">Unit type</small>
                  <div class="fw-semibold">
                    {{ selectedUnit.type || 'N/A' }}
                  </div>
                </div>
              </div>

              <h6 class="fw-bold mb-3">Financial Information</h6>

              <div class="unit-detail-row">
                <span>Monthly Rent</span>
                <strong>{{ formatCurrency(selectedUnit.monthly_rent) }}</strong>
              </div>

              <div class="unit-detail-row">
                <span>Rent Deposit</span>
                <strong>{{ formatCurrency(selectedUnit.deposit) }}</strong>
              </div>

              <div class="unit-detail-row">
                <span>Garbage Fee</span>
                <strong>{{ formatCurrency(selectedUnit.garbage_fee) }}</strong>
              </div>

              <div class="unit-detail-row">
                <span>Security Fee</span>
                <strong>{{ formatCurrency(selectedUnit.security_fee) }}</strong>
              </div>

              <div class="unit-detail-row">
                <span>Water Deposit</span>
                <strong>{{ formatCurrency(selectedUnit.water_deposit) }}</strong>
              </div>

              <div class="unit-detail-row">
                <span>Electricity Deposit</span>
                <strong>{{ formatCurrency(selectedUnit.electricity_deposit) }}</strong>
              </div>

              <hr class="my-4">

              <h6 class="fw-bold mb-3">Utility & Payment Information</h6>

              <div class="unit-detail-row">
                <span>Water Meter</span>
                <strong>{{ selectedUnit.water_meter || 'Not provided' }}</strong>
              </div>

              <div class="unit-detail-row">
                <span>Electricity Meter</span>
                <strong>{{ selectedUnit.electricity_meter || 'Not provided' }}</strong>
              </div>

              <div class="unit-detail-row">
                <span>Paybill Number</span>
                <strong>
                  {{ selectedUnit.paybill_number || selectedUnit.property?.paybill_number || 'Not provided' }}
                </strong>
              </div>

              <div class="unit-detail-row">
                <span>Account Number</span>
                <strong>
                  {{ selectedUnit.account_number || selectedUnit.property?.account_number || 'Not provided' }}
                </strong>
              </div>

              <p class="text-muted small mt-3 mb-0">
                All financial amounts are in Kenya Shillings (KES).
              </p>

            </div>

            <div class="modal-footer border-0">
              <button
                type="button"
                class="btn btn-light rounded-pill px-4"
                data-bs-dismiss="modal"
              >
                Close
              </button>
            </div>

          </div>
        </div>
      </div>

      <!-- ADD UNIT MODAL -->
      <div
        class="modal fade"
        id="AddUnitModal"
        tabindex="-1"
        aria-labelledby="AddUnitModalLabel"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
          <div class="modal-content border-0 shadow">

            <div class="modal-header">
              <div>
                <h5 class="modal-title fw-bold" id="AddUnitModalLabel">Add Unit</h5>
                <small class="text-muted">Enter the new unit information.</small>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">

              <div class="row g-3">

                <div class="col-md-6">
                  <label class="form-label">Unit Number <span class="text-danger">*</span></label>
                  <input
                    type="text"
                    placeholder="e.g. 2F2"
                    v-model="data.unit_number"
                    class="form-control"
                    :class="{ 'is-invalid': addErrors.unit_number }"
                  />
                  <div class="invalid-feedback">Please enter unit number.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Type <span class="text-danger">*</span></label>
                  <select
                    v-model="data.type"
                    class="form-select"
                    :class="{ 'is-invalid': addErrors.type }"
                  >
                    <option value="" disabled>Select Type</option>
                    <option value="Residential">Residential</option>
                    <option value="Commercial">Commercial</option>
                  </select>
                  <div class="invalid-feedback">Please select unit type.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Rent Deposit <span class="text-danger">*</span></label>
                  <input
                    type="number"
                    min="0"
                    placeholder="Deposit"
                    v-model="data.deposit"
                    class="form-control"
                    :class="{ 'is-invalid': addErrors.deposit }"
                  />
                  <div class="invalid-feedback">Please enter deposit.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Monthly Rent <span class="text-danger">*</span></label>
                  <input
                    type="number"
                    min="0"
                    placeholder="Monthly Rent"
                    v-model="data.monthly_rent"
                    class="form-control"
                    :class="{ 'is-invalid': addErrors.monthly_rent }"
                  />
                  <div class="invalid-feedback">Please enter monthly rent.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Monthly Garbage Collection Fee</label>
                  <input
                    type="number"
                    min="0"
                    placeholder="Optional e.g. 500"
                    v-model="data.garbage_fee"
                    class="form-control"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Monthly Security Fee</label>
                  <input
                    type="number"
                    min="0"
                    placeholder="Optional e.g. 500"
                    v-model="data.security_fee"
                    class="form-control"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Electricity Deposit</label>
                  <input
                    type="number"
                    min="0"
                    placeholder="Optional"
                    v-model="data.electricity_deposit"
                    class="form-control"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Water Deposit</label>
                  <input
                    type="number"
                    min="0"
                    placeholder="Optional"
                    v-model="data.water_deposit"
                    class="form-control"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Electricity Meter Number</label>
                  <input
                    type="text"
                    placeholder="Optional"
                    v-model="data.electricity_meter"
                    class="form-control"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Water Meter Number</label>
                  <input
                    type="text"
                    placeholder="Optional"
                    v-model="data.water_meter"
                    class="form-control"
                  />
                </div>

              </div>
            </div>

            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-light rounded-pill px-4"
                data-bs-dismiss="modal"
              >
                Cancel
              </button>

              <button
                type="button"
                class="btn btn-success rounded-pill px-4"
                :disabled="submitting"
                @click.prevent="submit()"
              >
                <span v-if="submitting" class="spinner-border spinner-border-sm me-1"></span>
                {{ submitting ? 'Saving...' : 'Save Unit' }}
              </button>
            </div>

          </div>
        </div>
      </div>

      <!-- EDIT UNIT MODAL -->
      <div
        class="modal fade"
        id="EditUnitModal"
        tabindex="-1"
        aria-labelledby="EditUnitModalLabel"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
          <div class="modal-content border-0 shadow">

            <div class="modal-header">
              <div>
                <h5 class="modal-title fw-bold" id="EditUnitModalLabel">Edit Unit</h5>
                <small class="text-muted">Update unit information.</small>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">

              <div class="row g-3">

                <div class="col-md-6">
                  <label class="form-label">Unit Number <span class="text-danger">*</span></label>
                  <input
                    type="text"
                    placeholder="Unit Number"
                    v-model="form.unit_number"
                    class="form-control"
                    :class="{ 'is-invalid': editErrors.unit_number }"
                  />
                  <div class="invalid-feedback">Please enter unit number.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Type <span class="text-danger">*</span></label>
                  <select
                    v-model="form.type"
                    class="form-select"
                    :class="{ 'is-invalid': editErrors.type }"
                  >
                    <option value="" disabled>Select Type</option>
                    <option value="Residential">Residential</option>
                    <option value="Commercial">Commercial</option>
                  </select>
                  <div class="invalid-feedback">Please select unit type.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Rent Deposit <span class="text-danger">*</span></label>
                  <input
                    type="number"
                    min="0"
                    v-model="form.deposit"
                    class="form-control"
                    :class="{ 'is-invalid': editErrors.deposit }"
                  />
                  <div class="invalid-feedback">Please enter deposit.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Monthly Rent <span class="text-danger">*</span></label>
                  <input
                    type="number"
                    min="0"
                    v-model="form.monthly_rent"
                    class="form-control"
                    :class="{ 'is-invalid': editErrors.monthly_rent }"
                  />
                  <div class="invalid-feedback">Please enter monthly rent.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Monthly Garbage Collection Fee</label>
                  <input
                    type="number"
                    min="0"
                    v-model="form.garbage_fee"
                    class="form-control"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Monthly Security Fee</label>
                  <input
                    type="number"
                    min="0"
                    v-model="form.security_fee"
                    class="form-control"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Electricity Deposit</label>
                  <input
                    type="number"
                    min="0"
                    v-model="form.electricity_deposit"
                    class="form-control"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Water Deposit</label>
                  <input
                    type="number"
                    min="0"
                    v-model="form.water_deposit"
                    class="form-control"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Electricity Meter Number</label>
                  <input
                    type="text"
                    v-model="form.electricity_meter"
                    class="form-control"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Water Meter Number</label>
                  <input
                    type="text"
                    v-model="form.water_meter"
                    class="form-control"
                  />
                </div>

                <div v-if="form.pms_property_id == 5" class="col-12">
                  <hr>
                  <h6 class="fw-bold mb-3">Property Payment Details</h6>
                </div>

                <template v-if="form.pms_property_id == 5">
                  <div class="col-md-6">
                    <label class="form-label">Paybill Number</label>
                    <input
                      type="text"
                      placeholder="Paybill Number"
                      v-model="form.paybill_number"
                      class="form-control"
                    />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Account Number</label>
                    <input
                      type="text"
                      placeholder="Account Number"
                      v-model="form.account_number"
                      class="form-control"
                    />
                  </div>
                </template>

              </div>
            </div>

            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-light rounded-pill px-4"
                data-bs-dismiss="modal"
              >
                Cancel
              </button>

              <button
                type="button"
                class="btn btn-success rounded-pill px-4"
                :disabled="submitting"
                @click.prevent="submitChanges()"
              >
                <span v-if="submitting" class="spinner-border spinner-border-sm me-1"></span>
                {{ submitting ? 'Updating...' : 'Update Unit' }}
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

const toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000
});

window.toast = toast;

export default {
  components: {
    TheMaster
  },

  data() {
    return {
      rentedunits: [],
      categories: [],
      propertytypes: [],
      user: {},
      selectedUnit: {},
      unit: {},

      loadingUnits: false,
      submitting: false,
      submitted: false,

      searchTerm: "",
      currentPage: 1,
      pageSize: 10,

      current_user: "",
      current_user_id: null,
      userId: null,
      permissions: [],

      addErrors: {
        unit_number: false,
        type: false,
        deposit: false,
        monthly_rent: false
      },

      editErrors: {
        unit_number: false,
        type: false,
        deposit: false,
        monthly_rent: false
      },

      form: {
        id: null,
        pms_property_id: null,
        unit_number: "",
        type: "",
        deposit: "",
        monthly_rent: "",
        garbage_fee: "0.00",
        security_fee: "0.00",
        electricity_deposit: "0.00",
        water_deposit: "0.00",
        electricity_meter: "",
        water_meter: "",
        paybill_number: "",
        account_number: ""
      },

      data: {
        unit_number: "",
        type: "",
        deposit: "",
        monthly_rent: "",
        garbage_fee: "",
        security_fee: "",
        electricity_deposit: "",
        water_deposit: "",
        electricity_meter: "",
        water_meter: ""
      },

      addUnitPermission: false,
      editUnitPermission: false,
      deleteUnitPermission: false
    };
  },

  computed: {
    filteredRentedUnits() {
      const query = this.searchTerm.trim().toLowerCase();

      if (!query) {
        return this.rentedunits;
      }

      return this.rentedunits.filter(unit => {
        const propertyName =
          unit.property_name || unit.property?.name || "";

        return (
          String(unit.unit_number || "").toLowerCase().includes(query) ||
          String(propertyName).toLowerCase().includes(query) ||
          String(unit.type || "").toLowerCase().includes(query) ||
          String(unit.id || "").toLowerCase().includes(query)
        );
      });
    },

    totalMonthlyRent() {
      return this.rentedunits.reduce(
        (total, unit) => total + Number(unit.monthly_rent || 0),
        0
      );
    },

    totalDeposits() {
      return this.rentedunits.reduce(
        (total, unit) => total + Number(unit.deposit || 0),
        0
      );
    },

    totalPages() {
      return Math.max(
        1,
        Math.ceil(this.filteredRentedUnits.length / this.pageSize)
      );
    },

    paginatedRentedUnits() {
      const start = (this.currentPage - 1) * this.pageSize;

      return this.filteredRentedUnits.slice(
        start,
        start + this.pageSize
      );
    },

    paginationStart() {
      return this.filteredRentedUnits.length
        ? (this.currentPage - 1) * this.pageSize + 1
        : 0;
    },

    paginationEnd() {
      return Math.min(
        this.currentPage * this.pageSize,
        this.filteredRentedUnits.length
      );
    }
  },

  methods: {
    formatCurrency(amount) {
      return "KES " + Number(amount || 0).toLocaleString("en-KE", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    },

    goToPage(page) {
      if (page < 1 || page > this.totalPages) {
        return;
      }

      this.currentPage = page;
    },

    resetAddForm() {
      this.data = {
        unit_number: "",
        type: "",
        deposit: "",
        monthly_rent: "",
        garbage_fee: "",
        security_fee: "",
        electricity_deposit: "",
        water_deposit: "",
        electricity_meter: "",
        water_meter: ""
      };

      this.addErrors = {
        unit_number: false,
        type: false,
        deposit: false,
        monthly_rent: false
      };
    },

    viewUnit(unit) {
      this.selectedUnit = { ...unit };

      const modal = new bootstrap.Modal(
        document.getElementById("viewModal")
      );

      modal.show();
    },

    editUnit(unit) {
      this.form = {
        ...unit,
        unit_number: unit.unit_number || "",
        type: unit.type || "",
        deposit: unit.deposit ?? "",
        monthly_rent: unit.monthly_rent ?? "",
        garbage_fee: unit.garbage_fee ?? "0.00",
        security_fee: unit.security_fee ?? "0.00",
        electricity_deposit: unit.electricity_deposit ?? "0.00",
        water_deposit: unit.water_deposit ?? "0.00",
        electricity_meter: unit.electricity_meter || "",
        water_meter: unit.water_meter || "",
        paybill_number: unit.paybill_number || "",
        account_number: unit.account_number || ""
      };

      this.editErrors = {
        unit_number: false,
        type: false,
        deposit: false,
        monthly_rent: false
      };

      const modal = new bootstrap.Modal(
        document.getElementById("EditUnitModal")
      );

      modal.show();
    },

    addUnit() {
      this.resetAddForm();

      const modal = new bootstrap.Modal(
        document.getElementById("AddUnitModal")
      );

      modal.show();
    },

    validateForm() {
      this.addErrors = {
        unit_number: !String(this.data.unit_number || "").trim(),
        type: !this.data.type,
        deposit: this.data.deposit === "" || this.data.deposit === null,
        monthly_rent: this.data.monthly_rent === "" || this.data.monthly_rent === null
      };

      return !Object.values(this.addErrors).some(Boolean);
    },

    validateFormChanges() {
      this.editErrors = {
        unit_number: !String(this.form.unit_number || "").trim(),
        type: !this.form.type,
        deposit: this.form.deposit === "" || this.form.deposit === null,
        monthly_rent: this.form.monthly_rent === "" || this.form.monthly_rent === null
      };

      return !Object.values(this.editErrors).some(Boolean);
    },

    async submit() {
      if (!this.validateForm()) {
        return;
      }

      this.submitting = true;

      try {
        await this.submitForm();
      } finally {
        this.submitting = false;
      }
    },

    async submitForm() {
      try {
        const response = await axios.post(
          `/api/pmsunits/${this.$route.params.id}`,
          this.data
        );

        const createdUnitId = response.data.unit?.id;

        toast.fire("Success!", "Unit added!", "success");

        const payload = {
          description: `${this.current_user} added unit ID ${createdUnitId}`,
          user_id: this.current_user_id
        };

        await axios.post("/api/activity", payload);

        const modal = bootstrap.Modal.getInstance(
          document.getElementById("AddUnitModal")
        );

        if (modal) {
          modal.hide();
        }

        this.resetAddForm();
        await this.loadLists();

      } catch (error) {
        console.error("Submission error:", error);

        toast.fire(
          "Error!",
          error.response?.data?.message || "Failed to add unit.",
          "error"
        );
      }
    },

    async submitChanges() {
      if (!this.validateFormChanges()) {
        return;
      }

      this.submitting = true;

      try {
        await this.submitFormChanges();
      } finally {
        this.submitting = false;
      }
    },

    async submitFormChanges() {
      try {
        await axios.put(
          `/api/pmsunit/${this.form.id}`,
          this.form
        );

        toast.fire("Success!", "Unit updated!", "success");

        const payload = {
          description: `${this.current_user} updated unit ID ${this.form.id}`,
          user_id: this.current_user_id
        };

        await axios.post("/api/activity", payload);

        const modal = bootstrap.Modal.getInstance(
          document.getElementById("EditUnitModal")
        );

        if (modal) {
          modal.hide();
        }

        await this.loadLists();

      } catch (error) {
        console.error("Error updating unit:", error);

        toast.fire(
          "Error!",
          error.response?.data?.message || "Failed to update unit. Please try again.",
          "error"
        );
      }
    },

    getPhoto() {
      return "/storage/properties/";
    },

    navigateTo(location) {
      this.$router.push(location);
    },

    getProperty() {
      axios.get("/api/pmsproperty/" + this.$route.params.id)
        .then(response => {
          this.unit = response.data.property;
          console.log("Property:", this.unit);
        })
        .catch(error => {
          console.error("Error fetching property:", error);
        });
    },

    deleteUnit(id) {
      Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#006400",
        cancelButtonColor: "#FFA500",
        confirmButtonText: "Yes, delete it!"
      }).then(async result => {
        if (result.isConfirmed) {
          try {
            await axios.delete("/api/pmsunit/" + id);

            toast.fire(
              "Deleted!",
              "Unit has been deleted.",
              "success"
            );

            await this.loadLists();

          } catch (error) {
            console.error("Delete error:", error);

            Swal.fire(
              "Failed!",
              "There was something wrong.",
              "warning"
            );
          }
        }
      });
    },

    getUserPermissions(id) {
      axios.get("/api/userpermissions/" + id)
        .then(response => {
          this.permissions = response.data.permissions || [];

          const requiredAddPermissionId = 19;
          const requiredEditPermissionId = 20;
          const requiredDeletePermissionId = 21;
          const requiredStatus = 1;

          this.addUnitPermission = this.permissions.some(permission =>
            Number(permission.permission_id) === requiredAddPermissionId &&
            Number(permission.status) === requiredStatus
          );

          this.editUnitPermission = this.permissions.some(permission =>
            Number(permission.permission_id) === requiredEditPermissionId &&
            Number(permission.status) === requiredStatus
          );

          this.deleteUnitPermission = this.permissions.some(permission =>
            Number(permission.permission_id) === requiredDeletePermissionId &&
            Number(permission.status) === requiredStatus
          );

        })
        .catch(error => {
          console.error("Error fetching permissions:", error);
        });
    },

    async loadLists() {
      this.loadingUnits = true;

      try {
        const response = await axios.get("/api/lists/rented-units");

        this.rentedunits = response.data.rentedunits || [];
        this.currentPage = 1;

        console.log("Rented units:", this.rentedunits);

      } catch (error) {
        console.error("Error fetching rented units:", error);

        toast.fire(
          "Error!",
          "Unable to load rented units.",
          "error"
        );

      } finally {
        this.loadingUnits = false;
      }
    }
  },

  mounted() {
    const storedUser = localStorage.getItem("user");

    if (storedUser) {
      try {
        this.user = JSON.parse(storedUser);
        this.userId = this.user.id;
        this.current_user_id = this.user.id;

        this.current_user = [
          this.user.first_name,
          this.user.last_name
        ].filter(Boolean).join(" ");

        this.getUserPermissions(this.userId);

      } catch (error) {
        console.error("Error reading logged-in user:", error);
      }
    }

    this.loadLists();
  }
};
</script>

<style scoped>
.rented-units-page .card {
  border: 0;
  border-radius: 12px;
  box-shadow: 0 2px 14px rgba(0, 0, 0, 0.045);
}

.rented-summary-card .card-body {
  padding: 22px;
}

.summary-icon {
  width: 52px;
  height: 52px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 25px;
  flex-shrink: 0;
}

.rented-table-card .card-body {
  padding: 24px;
}

.rented-search {
  width: 280px;
}

.rented-search .input-group-text,
.rented-search .form-control {
  border-color: #e5e7eb;
}

.rented-search .form-control:focus {
  box-shadow: none;
  border-color: #198754;
}

.rented-units-table {
  margin-bottom: 0;
}

.rented-units-table thead th {
  background: #f8faf9;
  color: #64748b;
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  padding: 15px 12px;
  border-bottom: 1px solid #e9eeeb;
  white-space: nowrap;
}

.rented-units-table tbody td {
  padding: 16px 12px;
  border-bottom: 1px solid #f0f2f1;
  font-size: 13px;
  vertical-align: middle;
}

.rented-units-table tbody tr:hover {
  background-color: #f8fbf9;
}

.unit-type-badge {
  display: inline-block;
  background: #eef5f0;
  color: #24613c;
  padding: 6px 11px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
}

.unit-detail-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 15px;
  padding: 11px 0;
  border-bottom: 1px solid #f0f2f1;
  font-size: 13px;
}

.unit-detail-row span {
  color: #64748b;
}

.unit-detail-row strong {
  color: #26352b;
  text-align: right;
}

.empty-icon {
  font-size: 35px;
}

.rented-units-page .btn-success {
  background-color: #14532d;
  border-color: #14532d;
}

.rented-units-page .btn-success:hover {
  background-color: #0f4224;
  border-color: #0f4224;
}

@media (max-width: 767px) {
  .rented-table-card .card-body {
    padding: 16px;
  }

  .rented-search {
    width: 100%;
  }

  .rented-units-table {
    min-width: 800px;
  }
}
</style>
