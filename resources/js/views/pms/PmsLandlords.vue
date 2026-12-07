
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

      <!-- View Landlord Modal -->
      <div
        class="modal fade"
        id="viewLandlordModal"
        tabindex="-1"
        aria-labelledby="viewLandlordModalLabel"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="viewLandlordModalLabel">
                Landlord Details
              </h5>

              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
              ></button>
            </div>

            <div class="modal-body" v-if="selectedLandlord">
              <div class="row g-3">
                <div class="col-md-6">
                  <strong>Landlord Type:</strong>
                  <div>{{ selectedLandlord.landlord_type || 'Individual' }}</div>
                </div>

                <template v-if="selectedLandlord.landlord_type === 'company'">
                  <div class="col-md-6">
                    <strong>Company Name:</strong>
                    <div>{{ selectedLandlord.company_name || 'N/A' }}</div>
                  </div>

                  <div class="col-md-6">
                    <strong>Contact Person:</strong>
                    <div>{{ selectedLandlord.contact_person || 'N/A' }}</div>
                  </div>

                  <div class="col-md-6">
                    <strong>Registration Number:</strong>
                    <div>{{ selectedLandlord.registration_number || 'N/A' }}</div>
                  </div>
                </template>

                <template v-else>
                  <div class="col-md-6">
                    <strong>First Name:</strong>
                    <div>{{ selectedLandlord.first_name || 'N/A' }}</div>
                  </div>

                  <div class="col-md-6">
                    <strong>Last Name:</strong>
                    <div>{{ selectedLandlord.last_name || 'N/A' }}</div>
                  </div>

                  <div class="col-md-6">
                    <strong>National ID Number:</strong>
                    <div>{{ selectedLandlord.nid || 'N/A' }}</div>
                  </div>
                </template>

                <div class="col-md-6">
                  <strong>Email Address:</strong>
                  <div>{{ selectedLandlord.email || 'N/A' }}</div>
                </div>

                <div class="col-md-6">
                  <strong>Phone Number:</strong>
                  <div>{{ selectedLandlord.phone_no || 'N/A' }}</div>
                </div>

                <div class="col-md-6">
                  <strong>Postal Address:</strong>
                  <div>{{ selectedLandlord.postal_address || 'N/A' }}</div>
                </div>

                <div class="col-md-6">
                  <strong>Physical Address:</strong>
                  <div>
                    {{ selectedLandlord.physical_address || selectedLandlord.address || 'N/A' }}
                  </div>
                </div>

                <div class="col-md-6">
                  <strong>Commission Percentage:</strong>
                  <div>
                    {{
                      selectedLandlord.commission !== null &&
                      selectedLandlord.commission !== ''
                        ? selectedLandlord.commission + '%'
                        : 'N/A'
                    }}
                  </div>
                </div>

                <div class="col-md-6">
                  <strong>Fixed Commission:</strong>
                  <div>
                    {{
                      selectedLandlord.fixed_commission !== null &&
                      selectedLandlord.fixed_commission !== ''
                        ? selectedLandlord.fixed_commission
                        : 'N/A'
                    }}
                  </div>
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

window.toast = toast;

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
      landlords: [],
      user: {},
      selectedLandlord: null,

      form: emptyLandlord(),
      data: emptyLandlord(),

      addLandlordPermission: false,
      editLandlordPermission: false,
      deleteLandlordPermission: false,

      initializing: true,
      submitting: false,

      current_user: "",
      current_user_id: null,
      userId: null,
      permissions: [],
    };
  },

  methods: {
    landlordDisplayName(landlord) {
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
        return landlord.fixed_commission;
      }

      return "N/A";
    },

    logActivity(description) {
      if (!this.current_user_id) return;

      axios.post("/api/activity", {
        description,
        user_id: this.current_user_id,
      }).catch(error => {
        console.error("Activity logging failed:", error);
      });
    },

    showModal(id) {
      const element = document.getElementById(id);

      if (element) {
        bootstrap.Modal.getOrCreateInstance(element).show();
      }
    },

    hideModal(id) {
      const element = document.getElementById(id);

      if (element) {
        bootstrap.Modal.getInstance(element)?.hide();
      }
    },

    viewLandlord(landlord) {
      this.selectedLandlord = { ...landlord };
      this.showModal("viewLandlordModal");
    },

    addLandlord() {
      this.data = emptyLandlord();
      this.showModal("AddLandlordModal");
    },

    editLandlord(landlord) {
      this.form = {
        ...emptyLandlord(),
        ...landlord,
        landlord_type: landlord.landlord_type || "individual",
        physical_address: landlord.physical_address || landlord.address || "",
      };

      this.showModal("EditLandlordModal");
    },

    clearCommission() {
      if (this.form.fixed_commission !== "" && this.form.fixed_commission !== null) {
        this.form.commission = "";
      }
    },

    clearFixedCommission() {
      if (this.form.commission !== "" && this.form.commission !== null) {
        this.form.fixed_commission = "";
      }
    },

    clearModalCommission() {
      if (this.data.fixed_commission !== "" && this.data.fixed_commission !== null) {
        this.data.commission = "";
      }
    },

    clearFixedModalCommission() {
      if (this.data.commission !== "" && this.data.commission !== null) {
        this.data.fixed_commission = "";
      }
    },

    validateLandlord(landlord) {
      if (!landlord.landlord_type) {
        toast.fire("Validation", "Please select a landlord type.", "warning");
        return false;
      }

      if (landlord.landlord_type === "individual") {
        if (!landlord.first_name || !landlord.last_name) {
          toast.fire(
            "Validation",
            "First name and last name are required for an individual landlord.",
            "warning"
          );
          return false;
        }
      }

      if (landlord.landlord_type === "company") {
        if (!landlord.company_name || !landlord.contact_person) {
          toast.fire(
            "Validation",
            "Company name and contact person are required for a company landlord.",
            "warning"
          );
          return false;
        }
      }

      if (
        landlord.email &&
        !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(landlord.email)
      ) {
        toast.fire("Validation", "Please enter a valid email address.", "warning");
        return false;
      }

      if (
        landlord.commission !== "" &&
        landlord.fixed_commission !== ""
      ) {
        toast.fire(
          "Validation",
          "Use either percentage commission or fixed commission, not both.",
          "warning"
        );
        return false;
      }

      if (
        landlord.commission !== "" &&
        (Number(landlord.commission) < 0 || Number(landlord.commission) > 100)
      ) {
        toast.fire(
          "Validation",
          "Commission percentage must be between 0 and 100.",
          "warning"
        );
        return false;
      }

      if (
        landlord.fixed_commission !== "" &&
        Number(landlord.fixed_commission) < 0
      ) {
        toast.fire(
          "Validation",
          "Fixed commission cannot be negative.",
          "warning"
        );
        return false;
      }

      return true;
    },

    preparePayload(landlord) {
      return {
        ...landlord,

        // Maintain compatibility with existing code using address.
        address: landlord.physical_address || landlord.address || null,

        first_name: landlord.first_name || null,
        last_name: landlord.last_name || null,
        company_name: landlord.company_name || null,
        contact_person: landlord.contact_person || null,
        email: landlord.email || null,
        phone_no: landlord.phone_no || null,
        nid: landlord.nid || null,
        registration_number: landlord.registration_number || null,
        postal_address: landlord.postal_address || null,
        physical_address: landlord.physical_address || null,

        commission: landlord.commission === "" ? null : landlord.commission,
        fixed_commission: landlord.fixed_commission === "" ? null : landlord.fixed_commission,
      };
    },

    async submit() {
      if (!this.validateLandlord(this.data)) return;

      this.submitting = true;

      try {
        const payload = this.preparePayload(this.data);

        const response = await axios.post("/api/landlords", payload);

        const createdLandlordId = response.data.landlord?.id;

        toast.fire("Success!", "Landlord added successfully.", "success");

        this.logActivity(
          `${this.current_user} added landlord ID ${createdLandlordId}`
        );

        this.hideModal("AddLandlordModal");
        this.data = emptyLandlord();

        await this.loadLists();
      } catch (error) {
        console.error("Landlord creation failed:", error);

        toast.fire(
          "Error!",
          error.response?.data?.message ||
            "An error occurred while adding the landlord.",
          "error"
        );
      } finally {
        this.submitting = false;
      }
    },

    async submitChanges() {
      if (!this.validateLandlord(this.form)) return;

      this.submitting = true;

      try {
        const payload = this.preparePayload(this.form);

        await axios.put(`/api/landlord/${this.form.id}`, payload);

        toast.fire("Success!", "Landlord details updated.", "success");

        this.logActivity(
          `${this.current_user} updated landlord ID ${this.form.id}`
        );

        this.hideModal("EditLandlordModal");
        this.form = emptyLandlord();

        await this.loadLists();
      } catch (error) {
        console.error("Landlord update failed:", error);

        toast.fire(
          "Error!",
          error.response?.data?.message ||
            "An error occurred while updating the landlord.",
          "error"
        );
      } finally {
        this.submitting = false;
      }
    },

    navigateTo(location) {
      this.$router.push(location);
    },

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
        await axios.delete(`/api/landlord/${id}`);

        toast.fire("Deleted!", "Landlord has been deleted.", "success");

        this.logActivity(`${this.current_user} deleted landlord ID ${id}`);

        await this.loadLists();
      } catch (error) {
        console.error("Landlord deletion failed:", error);

        Swal.fire(
          "Unable to delete",
          error.response?.data?.message ||
            "The landlord could not be deleted. They may still have associated properties.",
          "warning"
        );
      }
    },

    async getUserPermissions(id) {
      try {
        const response = await axios.get(`/api/userpermissions/${id}`);

        this.permissions = response.data.permissions || [];

        const hasPermission = (permissionId) =>
          this.permissions.some(permission =>
            Number(permission.permission_id) === permissionId &&
            Number(permission.status) === 1
          );

        this.addLandlordPermission = hasPermission(10);
        this.editLandlordPermission = hasPermission(11);
        this.deleteLandlordPermission = hasPermission(12);
      } catch (error) {
        console.error("Error fetching permissions:", error);

        this.addLandlordPermission = false;
        this.editLandlordPermission = false;
        this.deleteLandlordPermission = false;
      }
    },

    async loadLists() {
      this.initializing = true;

      try {
        const response = await axios.get("/api/landlords");

        this.landlords = response.data.landlords || [];

        this.logActivity(`${this.current_user} visited landlords page`);

        await this.$nextTick();

        if ($.fn.DataTable.isDataTable("#AlllandlordsTable")) {
          $("#AlllandlordsTable").DataTable().destroy();
        }

        $("#AlllandlordsTable").DataTable({
          destroy: true,
          pageLength: 10,
          order: [],
        });
      } catch (error) {
        console.error("Error fetching landlords:", error);

        toast.fire(
          "Error!",
          "Unable to load landlord records.",
          "error"
        );
      } finally {
        this.initializing = false;
      }
    },
  },

  async mounted() {
    try {
      this.user = JSON.parse(localStorage.getItem("user") || "{}");

      this.userId = this.user.id;
      this.current_user_id = this.user.id;

      this.current_user = [
        this.user.first_name,
        this.user.last_name,
      ].filter(Boolean).join(" ");

      if (this.userId) {
        await this.getUserPermissions(this.userId);
      }

      await this.loadLists();
    } catch (error) {
      console.error("Page initialization failed:", error);
      this.initializing = false;
    }
  },
};
</script>
