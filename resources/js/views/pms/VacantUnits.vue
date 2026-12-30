<template>
  <TheMaster>
    <section class="section dashboard vacant-units-page">

      <!-- Page heading -->
      <div class="page-heading d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
          <h4 class="mb-1">Vacant Units</h4>
          <p class="text-muted mb-0">
            Manage available units across your properties.
          </p>
        </div>

        <div class="d-flex align-items-center gap-2 mt-3 mt-md-0">

          <button
            v-if="addUnitPermission"
            class="btn btn-success btn-sm rounded-pill px-3"
            @click="addUnit"
          >
            <i class="ri-add-line me-1"></i>
            Add Unit
          </button>

          <div class="dropdown">
            <button
              class="btn btn-outline-success btn-sm rounded-pill"
              type="button"
              data-bs-toggle="dropdown"
              aria-expanded="false"
            >
              <i class="ri-more-2-fill"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
              <li>
                <a class="dropdown-item" href="#" @click.prevent="navigateTo('/managedproperties')">
                  <i class="ri-building-fill me-2"></i> Properties
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="#" @click.prevent="navigateTo('/pmstenants')">
                  <i class="ri-user-fill me-2"></i> Tenants
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="#" @click.prevent="navigateTo('/pmslandlords')">
                  <i class="ri-user-fill me-2"></i> Landlords
                </a>
              </li>
            </ul>
          </div>

        </div>
      </div>

      <!-- Summary cards -->
      <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
          <div class="summary-card">
            <div class="summary-icon bg-soft-green">
              <i class="ri-door-open-line"></i>
            </div>
            <div>
              <p class="summary-label">Vacant Units</p>
              <h4>{{ vacantunits.length }}</h4>
              <small>Available for occupation</small>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
          <div class="summary-card">
            <div class="summary-icon bg-soft-blue">
              <i class="ri-money-dollar-circle-line"></i>
            </div>
            <div>
              <p class="summary-label">Potential Monthly Rent</p>
              <h4>{{ formatCurrency(totalMonthlyRent) }}</h4>
              <small>Based on vacant units</small>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
          <div class="summary-card">
            <div class="summary-icon bg-soft-orange">
              <i class="ri-wallet-3-line"></i>
            </div>
            <div>
              <p class="summary-label">Potential Deposits</p>
              <h4>{{ formatCurrency(totalDeposits) }}</h4>
              <small>Rent deposits available</small>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
          <div class="summary-card">
            <div class="summary-icon bg-soft-purple">
              <i class="ri-building-2-line"></i>
            </div>
            <div>
              <p class="summary-label">Properties</p>
              <h4>{{ propertyCount }}</h4>
              <small>With vacant units</small>
            </div>
          </div>
        </div>

      </div>

      <!-- Main table card -->
      <div class="card main-card">

        <div class="card-body">

          <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
              <h5 class="card-heading mb-1">Available Units</h5>
              <p class="text-muted small mb-0">
                Browse and manage currently vacant units.
              </p>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">

              <div class="search-box">
                <i class="ri-search-line"></i>
                <input
                  type="text"
                  class="form-control"
                  placeholder="Search units or properties..."
                  v-model="searchTerm"
                  @input="currentPage = 1"
                />
              </div>

              <select
                class="form-select page-size-select"
                v-model.number="perPage"
                @change="currentPage = 1"
              >
                <option :value="10">10 per page</option>
                <option :value="25">25 per page</option>
                <option :value="50">50 per page</option>
              </select>

            </div>
          </div>

          <!-- Loading -->
          <div v-if="loading" class="text-center py-5">
            <div class="spinner-border text-success" role="status"></div>
            <p class="text-muted mt-2 mb-0">Loading vacant units...</p>
          </div>

          <template v-else>

            <div class="table-responsive">
              <table class="table align-middle units-table">
                <thead>
                  <tr>
                    <th>Property</th>
                    <th>Unit Number</th>
                    <th>Type</th>
                    <th>Monthly Rent</th>
                    <th>Deposit</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                  </tr>
                </thead>

                <tbody>

                  <tr v-for="unit in paginatedUnits" :key="unit.id">

                    <td>
                      <div class="property-name">
                        <i class="ri-building-4-line me-2"></i>
                        {{ unit.property?.name || 'N/A' }}
                      </div>
                    </td>

                    <td>
                      <span class="unit-number">
                        {{ unit.unit_number || 'N/A' }}
                      </span>
                    </td>

                    <td>
                      <span class="type-label">
                        {{ unit.type || 'N/A' }}
                      </span>
                    </td>

                    <td class="amount-cell">
                      {{ formatCurrency(unit.monthly_rent) }}
                    </td>

                    <td class="amount-cell">
                      {{ formatCurrency(unit.deposit) }}
                    </td>

                    <td>
                      <span
                        v-if="Number(unit.status) === 0"
                        class="status-badge vacant"
                      >
                        <i class="ri-checkbox-circle-fill"></i>
                        Vacant
                      </span>

                      <span
                        v-else-if="Number(unit.status) === 1"
                        class="status-badge rented"
                      >
                        <i class="ri-check-line"></i>
                        Rented
                      </span>

                      <span v-else class="status-badge closed">
                        Closed
                      </span>
                    </td>

                    <td class="text-end">
                      <div class="dropdown">
                        <button
                          class="btn btn-sm action-button dropdown-toggle"
                          type="button"
                          data-bs-toggle="dropdown"
                          aria-expanded="false"
                        >
                          Actions
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                          <li>
                            <a
                              href="#"
                              class="dropdown-item"
                              @click.prevent="viewUnit(unit)"
                            >
                              <i class="ri-eye-line me-2"></i>
                              View Details
                            </a>
                          </li>

                          <li v-if="editUnitPermission">
                            <a
                              href="#"
                              class="dropdown-item"
                              @click.prevent="editUnit(unit)"
                            >
                              <i class="ri-pencil-line me-2"></i>
                              Edit Unit
                            </a>
                          </li>

                          <li v-if="deleteUnitPermission">
                            <a
                              href="#"
                              class="dropdown-item text-danger"
                              @click.prevent="deleteUnit(unit.id)"
                            >
                              <i class="ri-delete-bin-line me-2"></i>
                              Delete Unit
                            </a>
                          </li>

                        </ul>
                      </div>
                    </td>

                  </tr>

                  <tr v-if="paginatedUnits.length === 0">
                    <td colspan="7" class="text-center py-5">
                      <div class="empty-state">
                        <i class="ri-home-4-line"></i>
                        <h6 class="mt-3 mb-1">No vacant units found</h6>
                        <p class="text-muted small mb-0">
                          Try another search term or check back later.
                        </p>
                      </div>
                    </td>
                  </tr>

                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <div
              v-if="filteredUnits.length > 0"
              class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-3"
            >
              <small class="text-muted">
                Showing {{ paginationStart }}–{{ paginationEnd }}
                of {{ filteredUnits.length }} units
              </small>

              <nav aria-label="Vacant units pagination">
                <ul class="pagination pagination-sm mb-0">

                  <li class="page-item" :class="{ disabled: currentPage === 1 }">
                    <button
                      class="page-link"
                      @click="goToPage(currentPage - 1)"
                      :disabled="currentPage === 1"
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
                    <button class="page-link" @click="goToPage(page)">
                      {{ page }}
                    </button>
                  </li>

                  <li
                    class="page-item"
                    :class="{ disabled: currentPage === totalPages }"
                  >
                    <button
                      class="page-link"
                      @click="goToPage(currentPage + 1)"
                      :disabled="currentPage === totalPages"
                    >
                      Next
                    </button>
                  </li>

                </ul>
              </nav>
            </div>

          </template>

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
          <div class="modal-content modern-modal">

            <div class="modal-header">
              <div>
                <h5 class="modal-title" id="viewModalLabel">Unit Details</h5>
                <small class="text-muted">
                  {{ selectedUnit.property?.name || 'Property information' }}
                </small>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

              <div class="unit-detail-heading mb-4">
                <div class="unit-detail-icon">
                  <i class="ri-home-4-line"></i>
                </div>
                <div>
                  <h5 class="mb-1">{{ selectedUnit.unit_number || 'N/A' }}</h5>
                  <span class="text-muted small">
                    {{ selectedUnit.type || 'Unit' }}
                  </span>
                </div>

                <span class="status-badge vacant ms-auto" v-if="Number(selectedUnit.status) === 0">
                  Vacant
                </span>
                <span class="status-badge rented ms-auto" v-else-if="Number(selectedUnit.status) === 1">
                  Rented
                </span>
                <span class="status-badge closed ms-auto" v-else>
                  Closed
                </span>
              </div>

              <div class="detail-section">
                <h6>Rental Information</h6>

                <div class="detail-row">
                  <span>Monthly Rent</span>
                  <strong>{{ formatCurrency(selectedUnit.monthly_rent) }}</strong>
                </div>

                <div class="detail-row">
                  <span>Rent Deposit</span>
                  <strong>{{ formatCurrency(selectedUnit.deposit) }}</strong>
                </div>
              </div>

              <div class="detail-section">
                <h6>Additional Charges & Deposits</h6>

                <div class="detail-row">
                  <span>Electricity Deposit</span>
                  <strong>{{ formatCurrency(selectedUnit.electricity_deposit) }}</strong>
                </div>

                <div class="detail-row">
                  <span>Water Deposit</span>
                  <strong>{{ formatCurrency(selectedUnit.water_deposit) }}</strong>
                </div>

                <div class="detail-row">
                  <span>Garbage Fee</span>
                  <strong>{{ formatCurrency(selectedUnit.garbage_fee) }}</strong>
                </div>

                <div class="detail-row">
                  <span>Security Fee</span>
                  <strong>{{ formatCurrency(selectedUnit.security_fee) }}</strong>
                </div>
              </div>

              <div class="detail-section">
                <h6>Meter Information</h6>

                <div class="detail-row">
                  <span>Electricity Meter</span>
                  <strong>{{ selectedUnit.electricity_meter || 'N/A' }}</strong>
                </div>

                <div class="detail-row">
                  <span>Water Meter</span>
                  <strong>{{ selectedUnit.water_meter || 'N/A' }}</strong>
                </div>
              </div>

              <div class="text-muted small mt-3">
                All amounts are in Kenya Shillings (KES).
              </div>

            </div>

            <div class="modal-footer">
              <button class="btn btn-light" data-bs-dismiss="modal">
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
          <div class="modal-content modern-modal">

            <div class="modal-header">
              <div>
                <h5 class="modal-title" id="AddUnitModalLabel">Add Unit</h5>
                <small class="text-muted">Enter the new unit's details.</small>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

              <div class="form-section">
                <h6>Basic Information</h6>

                <div class="row g-3">

                  <div class="col-md-6">
                    <label class="form-label">Unit Number <span class="text-danger">*</span></label>
                    <input
                      type="text"
                      class="form-control"
                      :class="{ 'is-invalid': addAttempted && !data.unit_number }"
                      v-model="data.unit_number"
                      placeholder="e.g. 2F2"
                    />
                    <div class="invalid-feedback">Please enter unit number.</div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Unit Type <span class="text-danger">*</span></label>
                    <select
                      class="form-select"
                      :class="{ 'is-invalid': addAttempted && !data.type }"
                      v-model="data.type"
                    >
                      <option value="" disabled>Select Type</option>
                      <option value="Residential">Residential</option>
                      <option value="Commercial">Commercial</option>
                    </select>
                    <div class="invalid-feedback">Please select unit type.</div>
                  </div>

                </div>
              </div>

              <div class="form-section">
                <h6>Rental Information</h6>

                <div class="row g-3">

                  <div class="col-md-6">
                    <label class="form-label">Rent Deposit (KES) <span class="text-danger">*</span></label>
                    <input
                      type="number"
                      min="0"
                      class="form-control"
                      :class="{ 'is-invalid': addAttempted && !validAmount(data.deposit) }"
                      v-model="data.deposit"
                      placeholder="Rent deposit"
                    />
                    <div class="invalid-feedback">Enter a valid deposit amount.</div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Monthly Rent (KES) <span class="text-danger">*</span></label>
                    <input
                      type="number"
                      min="0"
                      class="form-control"
                      :class="{ 'is-invalid': addAttempted && !validAmount(data.monthly_rent) }"
                      v-model="data.monthly_rent"
                      placeholder="Monthly rent"
                    />
                    <div class="invalid-feedback">Enter a valid monthly rent.</div>
                  </div>

                </div>
              </div>

              <div class="form-section">
                <h6>Additional Charges & Deposits</h6>

                <div class="row g-3">

                  <div class="col-md-6">
                    <label class="form-label">Monthly Garbage Collection Fee</label>
                    <input type="number" min="0" class="form-control" v-model="data.garbage_fee" placeholder="0.00" />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Monthly Security Fee</label>
                    <input type="number" min="0" class="form-control" v-model="data.security_fee" placeholder="0.00" />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Electricity Deposit</label>
                    <input type="number" min="0" class="form-control" v-model="data.electricity_deposit" placeholder="0.00" />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Water Deposit</label>
                    <input type="number" min="0" class="form-control" v-model="data.water_deposit" placeholder="0.00" />
                  </div>

                </div>
              </div>

              <div class="form-section mb-0">
                <h6>Meter Information</h6>

                <div class="row g-3">

                  <div class="col-md-6">
                    <label class="form-label">Electricity Meter Number</label>
                    <input type="text" class="form-control" v-model="data.electricity_meter" placeholder="Optional" />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Water Meter Number</label>
                    <input type="text" class="form-control" v-model="data.water_meter" placeholder="Optional" />
                  </div>

                </div>
              </div>

            </div>

            <div class="modal-footer">
              <button class="btn btn-light" data-bs-dismiss="modal" :disabled="submitting">
                Cancel
              </button>

              <button
                class="btn btn-success px-4"
                @click.prevent="submit"
                :disabled="submitting"
              >
                <span v-if="submitting" class="spinner-border spinner-border-sm me-2"></span>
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
          <div class="modal-content modern-modal">

            <div class="modal-header">
              <div>
                <h5 class="modal-title" id="EditUnitModalLabel">Edit Unit</h5>
                <small class="text-muted">Update the unit's information.</small>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

              <div class="form-section">
                <h6>Basic Information</h6>

                <div class="row g-3">

                  <div class="col-md-6">
                    <label class="form-label">Unit Number <span class="text-danger">*</span></label>
                    <input
                      type="text"
                      class="form-control"
                      :class="{ 'is-invalid': editAttempted && !form.unit_number }"
                      v-model="form.unit_number"
                      placeholder="Unit Number"
                    />
                    <div class="invalid-feedback">Please enter unit number.</div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Unit Type <span class="text-danger">*</span></label>
                    <select
                      class="form-select"
                      :class="{ 'is-invalid': editAttempted && !form.type }"
                      v-model="form.type"
                    >
                      <option value="" disabled>Select Type</option>
                      <option value="Residential">Residential</option>
                      <option value="Commercial">Commercial</option>
                    </select>
                    <div class="invalid-feedback">Please select unit type.</div>
                  </div>

                </div>
              </div>

              <div class="form-section">
                <h6>Rental Information</h6>

                <div class="row g-3">

                  <div class="col-md-6">
                    <label class="form-label">Rent Deposit (KES) <span class="text-danger">*</span></label>
                    <input
                      type="number"
                      min="0"
                      class="form-control"
                      :class="{ 'is-invalid': editAttempted && !validAmount(form.deposit) }"
                      v-model="form.deposit"
                    />
                    <div class="invalid-feedback">Enter a valid deposit amount.</div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Monthly Rent (KES) <span class="text-danger">*</span></label>
                    <input
                      type="number"
                      min="0"
                      class="form-control"
                      :class="{ 'is-invalid': editAttempted && !validAmount(form.monthly_rent) }"
                      v-model="form.monthly_rent"
                    />
                    <div class="invalid-feedback">Enter a valid monthly rent.</div>
                  </div>

                </div>
              </div>

              <div class="form-section">
                <h6>Additional Charges & Deposits</h6>

                <div class="row g-3">

                  <div class="col-md-6">
                    <label class="form-label">Monthly Garbage Collection Fee</label>
                    <input type="number" min="0" class="form-control" v-model="form.garbage_fee" />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Monthly Security Fee</label>
                    <input type="number" min="0" class="form-control" v-model="form.security_fee" />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Electricity Deposit</label>
                    <input type="number" min="0" class="form-control" v-model="form.electricity_deposit" />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Water Deposit</label>
                    <input type="number" min="0" class="form-control" v-model="form.water_deposit" />
                  </div>

                </div>
              </div>

              <div class="form-section">
                <h6>Meter Information</h6>

                <div class="row g-3">

                  <div class="col-md-6">
                    <label class="form-label">Electricity Meter Number</label>
                    <input type="text" class="form-control" v-model="form.electricity_meter" />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Water Meter Number</label>
                    <input type="text" class="form-control" v-model="form.water_meter" />
                  </div>

                </div>
              </div>

              <div class="form-section mb-0" v-if="Number(form.pms_property_id) === 5">
                <h6>Payment Details</h6>

                <div class="row g-3">

                  <div class="col-md-6">
                    <label class="form-label">Paybill Number</label>
                    <input type="text" class="form-control" v-model="form.paybill_number" />
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Account Number</label>
                    <input type="text" class="form-control" v-model="form.account_number" />
                  </div>

                </div>
              </div>

            </div>

            <div class="modal-footer">
              <button class="btn btn-light" data-bs-dismiss="modal" :disabled="submitting">
                Cancel
              </button>

              <button
                class="btn btn-success px-4"
                @click.prevent="submitChanges"
                :disabled="submitting"
              >
                <span v-if="submitting" class="spinner-border spinner-border-sm me-2"></span>
                {{ submitting ? 'Updating...' : 'Save Changes' }}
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

const emptyUnit = () => ({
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
});

export default {
  name: "VacantUnits",

  components: {
    TheMaster
  },

  data() {
    return {
      vacantunits: [],

      user: null,
      userId: null,
      current_user: "",
      current_user_id: null,

      permissions: [],

      selectedUnit: {},

      form: emptyUnit(),
      data: emptyUnit(),

      addUnitPermission: false,
      editUnitPermission: false,
      deleteUnitPermission: false,

      loading: false,
      submitting: false,

      addAttempted: false,
      editAttempted: false,

      searchTerm: "",
      currentPage: 1,
      perPage: 10
    };
  },

  computed: {
    totalMonthlyRent() {
      return this.vacantunits.reduce(
        (total, unit) => total + Number(unit.monthly_rent || 0),
        0
      );
    },

    totalDeposits() {
      return this.vacantunits.reduce(
        (total, unit) => total + Number(unit.deposit || 0),
        0
      );
    },

    propertyCount() {
      return new Set(
        this.vacantunits
          .map(unit => unit.pms_property_id)
          .filter(id => id !== null && id !== undefined)
      ).size;
    },

    filteredUnits() {
      const term = this.searchTerm.trim().toLowerCase();

      if (!term) {
        return this.vacantunits;
      }

      return this.vacantunits.filter(unit => {
        const searchable = [
          unit.unit_number,
          unit.type,
          unit.property?.name,
          unit.monthly_rent,
          unit.deposit,
          unit.status
        ];

        return searchable.some(value =>
          String(value ?? "").toLowerCase().includes(term)
        );
      });
    },

    totalPages() {
      return Math.max(1, Math.ceil(this.filteredUnits.length / this.perPage));
    },

    paginatedUnits() {
      const start = (this.currentPage - 1) * this.perPage;

      return this.filteredUnits.slice(start, start + this.perPage);
    },

    paginationStart() {
      return this.filteredUnits.length === 0
        ? 0
        : (this.currentPage - 1) * this.perPage + 1;
    },

    paginationEnd() {
      return Math.min(
        this.currentPage * this.perPage,
        this.filteredUnits.length
      );
    },

    visiblePages() {
      const pages = [];
      const start = Math.max(1, this.currentPage - 2);
      const end = Math.min(this.totalPages, this.currentPage + 2);

      for (let page = start; page <= end; page++) {
        pages.push(page);
      }

      return pages;
    }
  },

  watch: {
    totalPages(newValue) {
      if (this.currentPage > newValue) {
        this.currentPage = newValue;
      }
    }
  },

  methods: {
    formatCurrency(value) {
      return "KSh " + Number(value || 0).toLocaleString("en-KE", {
        maximumFractionDigits: 2
      });
    },

    validAmount(value) {
      return value !== "" &&
        value !== null &&
        value !== undefined &&
        Number.isFinite(Number(value)) &&
        Number(value) >= 0;
    },

    goToPage(page) {
      if (page >= 1 && page <= this.totalPages) {
        this.currentPage = page;
      }
    },

    showModal(id) {
      const element = document.getElementById(id);

      if (element && window.bootstrap) {
        window.bootstrap.Modal.getOrCreateInstance(element).show();
      }
    },

    hideModal(id) {
      const element = document.getElementById(id);

      if (element && window.bootstrap) {
        window.bootstrap.Modal.getOrCreateInstance(element).hide();
      }
    },

    navigateTo(location) {
      this.$router.push(location);
    },

    viewUnit(unit) {
      this.selectedUnit = { ...unit };
      this.showModal("viewModal");
    },

    editUnit(unit) {
      this.form = {
        ...emptyUnit(),
        ...unit
      };

      this.editAttempted = false;
      this.showModal("EditUnitModal");
    },

    addUnit() {
      this.data = emptyUnit();
      this.addAttempted = false;
      this.showModal("AddUnitModal");
    },

    validateForm() {
      this.addAttempted = true;

      return Boolean(
        this.data.unit_number &&
        this.data.type &&
        this.validAmount(this.data.deposit) &&
        this.validAmount(this.data.monthly_rent)
      );
    },

    validateFormChanges() {
      this.editAttempted = true;

      return Boolean(
        this.form.unit_number &&
        this.form.type &&
        this.validAmount(this.form.deposit) &&
        this.validAmount(this.form.monthly_rent)
      );
    },

    async submit() {
      if (!this.validateForm()) {
        toast.fire("Incomplete Form", "Please complete all required fields.", "warning");
        return;
      }

      this.submitting = true;

      try {
        const response = await axios.post(
          `/api/pmsunits/${this.$route.params.id}`,
          this.data
        );

        const createdUnitId = response.data.unit?.id;

        toast.fire("Success!", "Unit added successfully!", "success");

        if (createdUnitId) {
          await this.logActivity(
            `${this.current_user} added unit ID ${createdUnitId}`
          );
        }

        this.hideModal("AddUnitModal");
        this.data = emptyUnit();
        this.addAttempted = false;

        await this.loadLists();

      } catch (error) {
        console.error("Error adding unit:", error);

        toast.fire(
          "Error!",
          error.response?.data?.message || "Failed to add unit.",
          "error"
        );
      } finally {
        this.submitting = false;
      }
    },

    async submitChanges() {
      if (!this.validateFormChanges()) {
        toast.fire("Incomplete Form", "Please complete all required fields.", "warning");
        return;
      }

      this.submitting = true;

      try {
        await axios.put(
          `/api/pmsunit/${this.form.id}`,
          this.form
        );

        toast.fire("Success!", "Unit updated successfully!", "success");

        await this.logActivity(
          `${this.current_user} updated unit ID ${this.form.id}`
        );

        this.hideModal("EditUnitModal");
        this.form = emptyUnit();
        this.editAttempted = false;

        await this.loadLists();

      } catch (error) {
        console.error("Error updating unit:", error);

        toast.fire(
          "Error!",
          error.response?.data?.message || "Failed to update unit.",
          "error"
        );
      } finally {
        this.submitting = false;
      }
    },

    async logActivity(description) {
      if (!this.current_user_id) {
        return;
      }

      try {
        await axios.post("/api/activity", {
          description,
          user_id: this.current_user_id
        });
      } catch (error) {
        // Activity logging should not undo a successful unit operation.
        console.error("Activity logging failed:", error);
      }
    },

    async deleteUnit(id) {
      const result = await Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#14532d",
        cancelButtonColor: "#d97706",
        confirmButtonText: "Yes, delete it!"
      });

      if (!result.isConfirmed) {
        return;
      }

      try {
        await axios.delete(`/api/pmsunit/${id}`);

        toast.fire("Deleted!", "Unit has been deleted.", "success");

        await this.loadLists();

      } catch (error) {
        console.error("Error deleting unit:", error);

        Swal.fire(
          "Failed!",
          error.response?.data?.message || "There was a problem deleting this unit.",
          "error"
        );
      }
    },

    async getUserPermissions(id) {
      if (!id) {
        return;
      }

      try {
        const response = await axios.get(`/api/userpermissions/${id}`);

        this.permissions = response.data.permissions || [];

        const hasPermission = permissionId =>
          this.permissions.some(permission =>
            Number(permission.permission_id) === permissionId &&
            Number(permission.status) === 1
          );

        this.addUnitPermission = hasPermission(19);
        this.editUnitPermission = hasPermission(20);
        this.deleteUnitPermission = hasPermission(21);

      } catch (error) {
        console.error("Error fetching permissions:", error);
      }
    },

    async loadLists() {
      this.loading = true;

      try {
        const response = await axios.get("/api/lists/vacant-units");

        this.vacantunits = response.data.vacantunits || [];

        if (this.currentPage > this.totalPages) {
          this.currentPage = this.totalPages;
        }

      } catch (error) {
        console.error("Error loading vacant units:", error);

        toast.fire(
          "Error!",
          "Unable to load vacant units. Please try again.",
          "error"
        );
      } finally {
        this.loading = false;
      }
    }
  },

  mounted() {
    try {
      const storedUser = localStorage.getItem("user");

      if (storedUser) {
        this.user = JSON.parse(storedUser);
        this.userId = this.user?.id;
        this.current_user = this.user?.name || this.user?.username || "";
        this.current_user_id = this.userId;

        this.getUserPermissions(this.userId);
      }
    } catch (error) {
      console.error("Unable to read logged-in user:", error);
    }

    this.loadLists();
  }
};
</script>

<style scoped>
.vacant-units-page {
  color: #344054;
}

/* Page heading */
.page-heading h4 {
  color: #173f2b;
  font-weight: 700;
  font-size: 1.35rem;
}

.page-heading p {
  font-size: 0.88rem;
}

/* Summary cards */
.summary-card {
  display: flex;
  align-items: center;
  gap: 15px;
  height: 100%;
  min-height: 112px;
  padding: 20px;
  background: #fff;
  border: 1px solid #edf0ed;
  border-radius: 12px;
  box-shadow: 0 3px 12px rgba(20, 50, 30, 0.035);
}

.summary-icon {
  width: 48px;
  height: 48px;
  flex-shrink: 0;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 23px;
}

.bg-soft-green {
  background: #e7f4eb;
  color: #167344;
}

.bg-soft-blue {
  background: #eaf2fc;
  color: #3478bd;
}

.bg-soft-orange {
  background: #fff3e6;
  color: #d88727;
}

.bg-soft-purple {
  background: #f2edfc;
  color: #7956bd;
}

.summary-label {
  margin-bottom: 4px;
  font-size: 0.78rem;
  color: #667085;
  font-weight: 500;
}

.summary-card h4 {
  margin-bottom: 2px;
  font-size: 1.18rem;
  font-weight: 700;
  color: #173f2b;
}

.summary-card small {
  color: #98a2b3;
  font-size: 0.72rem;
}

/* Main card */
.main-card {
  border: 1px solid #edf0ed;
  border-radius: 12px;
  box-shadow: 0 3px 14px rgba(20, 50, 30, 0.035);
}

.main-card .card-body {
  padding: 24px;
}

.card-heading {
  color: #173f2b;
  font-size: 1.05rem;
  font-weight: 700;
}

/* Search */
.search-box {
  position: relative;
  width: 250px;
}

.search-box i {
  position: absolute;
  top: 50%;
  left: 12px;
  transform: translateY(-50%);
  color: #98a2b3;
  z-index: 2;
}

.search-box input {
  padding-left: 35px;
  border-radius: 8px;
  font-size: 0.82rem;
  min-height: 38px;
}

.page-size-select {
  width: 125px;
  min-height: 38px;
  font-size: 0.8rem;
  border-radius: 8px;
}

/* Table */
.units-table {
  margin-bottom: 0;
}

.units-table thead th {
  padding: 14px 12px;
  background: #f7faf8;
  color: #66756b;
  font-size: 0.74rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.035em;
  border-bottom: 1px solid #e9eee9;
  white-space: nowrap;
}

.units-table tbody td {
  padding: 16px 12px;
  border-bottom: 1px solid #f0f2f0;
  font-size: 0.83rem;
  color: #475467;
}

.units-table tbody tr {
  transition: background 0.2s ease;
}

.units-table tbody tr:hover {
  background: #fafcfb;
}

.units-table tbody tr:last-child td {
  border-bottom: none;
}

.property-name {
  display: flex;
  align-items: center;
  font-weight: 600;
  color: #344b3c;
  white-space: nowrap;
}

.property-name i {
  color: #24804d;
  font-size: 17px;
}

.unit-number {
  font-weight: 700;
  color: #173f2b;
}

.type-label {
  display: inline-block;
  padding: 5px 9px;
  border-radius: 5px;
  background: #f2f5f3;
  color: #59675e;
  font-size: 0.75rem;
}

.amount-cell {
  font-weight: 600;
  color: #344b3c !important;
  white-space: nowrap;
}

/* Status */
.status-badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 6px 10px;
  border-radius: 20px;
  font-size: 0.72rem;
  font-weight: 600;
  white-space: nowrap;
}

.status-badge.vacant {
  background: #fff4dc;
  color: #946200;
}

.status-badge.rented {
  background: #e7f5ec;
  color: #197344;
}

.status-badge.closed {
  background: #eef0f2;
  color: #667085;
}

/* Actions */
.action-button {
  background: #edf5ef;
  color: #17613b;
  border: 1px solid #dcebe0;
  border-radius: 7px;
  font-size: 0.75rem;
  font-weight: 600;
}

.action-button:hover,
.action-button:focus {
  background: #dcefe2;
  color: #14532d;
}

.dropdown-menu {
  border: 1px solid #edf0ed;
  border-radius: 8px;
  padding: 6px;
  min-width: 165px;
}

.dropdown-item {
  padding: 8px 10px;
  border-radius: 5px;
  font-size: 0.8rem;
}

.dropdown-item:hover {
  background: #f1f7f2;
}

/* Empty state */
.empty-state {
  padding: 15px;
}

.empty-state > i {
  font-size: 38px;
  color: #a6b8aa;
}

.empty-state h6 {
  color: #344b3c;
  font-weight: 700;
}

/* Pagination */
.pagination .page-link {
  color: #17613b;
  border-color: #e5ebe6;
  cursor: pointer;
  min-width: 34px;
  text-align: center;
}

.pagination .page-item.active .page-link {
  background: #17613b;
  border-color: #17613b;
  color: #fff;
}

.pagination .page-item.disabled .page-link {
  color: #aab3ac;
  cursor: not-allowed;
}

/* Modals */
.modern-modal {
  border: none;
  border-radius: 13px;
  overflow: hidden;
}

.modern-modal .modal-header {
  padding: 20px 24px;
  background: #f8fbf8;
  border-bottom: 1px solid #edf0ed;
}

.modern-modal .modal-title {
  font-size: 1.05rem;
  font-weight: 700;
  color: #173f2b;
}

.modern-modal .modal-body {
  padding: 24px;
}

.modern-modal .modal-footer {
  padding: 15px 24px;
  border-top: 1px solid #edf0ed;
}

.form-section {
  padding-bottom: 22px;
  margin-bottom: 22px;
  border-bottom: 1px solid #edf0ed;
}

.form-section h6,
.detail-section h6 {
  color: #17613b;
  font-size: 0.82rem;
  font-weight: 700;
  margin-bottom: 16px;
}

.modern-modal .form-label {
  color: #475467;
  font-size: 0.78rem;
  font-weight: 600;
  margin-bottom: 7px;
}

.modern-modal .form-control,
.modern-modal .form-select {
  min-height: 40px;
  border-radius: 7px;
  border-color: #dfe6e1;
  font-size: 0.83rem;
}

.modern-modal .form-control:focus,
.modern-modal .form-select:focus {
  border-color: #5b9a70;
  box-shadow: 0 0 0 3px rgba(36, 128, 77, 0.1);
}

.btn-success {
  background-color: #17613b;
  border-color: #17613b;
}

.btn-success:hover {
  background-color: #104a2c;
  border-color: #104a2c;
}

/* Unit details */
.unit-detail-heading {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 15px;
  border-radius: 10px;
  background: #f7faf8;
}

.unit-detail-heading h5 {
  color: #173f2b;
  font-size: 1rem;
  font-weight: 700;
}

.unit-detail-icon {
  width: 42px;
  height: 42px;
  background: #e4f1e8;
  color: #17613b;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
}

.detail-section {
  padding-bottom: 15px;
  margin-bottom: 17px;
  border-bottom: 1px solid #edf0ed;
}

.detail-section:last-of-type {
  border-bottom: none;
  margin-bottom: 0;
}

.detail-row {
  display: flex;
  justify-content: space-between;
  gap: 15px;
  padding: 8px 0;
  font-size: 0.82rem;
}

.detail-row span {
  color: #667085;
}

.detail-row strong {
  color: #344b3c;
  font-weight: 600;
  text-align: right;
}

@media (max-width: 767px) {
  .main-card .card-body {
    padding: 16px;
  }

  .search-box {
    width: 100%;
  }

  .page-size-select {
    width: 100%;
  }

  .modern-modal .modal-body {
    padding: 18px;
  }

  .summary-card {
    padding: 15px;
  }
}
</style>