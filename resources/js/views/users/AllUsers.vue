
<template>
  <TheMaster>
    <section class="section dashboard">

      <!-- PAGE HEADER -->
      <div class="pagetitle mb-4">
        <h1>User Management</h1>
        <p class="text-muted mb-0">
          Manage system users, account status and access privileges.
        </p>
      </div>

      <!-- USERS CARD -->
      <div class="card">
        <div class="card-body">

          <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
              <!-- <h5 class="card-title mb-1">System Users</h5> -->
              <small class="text-muted">
                Manage registered April Properties users.
              </small>
            </div>

            <button
              type="button"
              class="btn btn-success rounded-pill"
              @click="addUser"
            >
              <i class="bi bi-person-plus me-1"></i>
              Add User
            </button>
          </div>

          <!-- SEARCH AND FILTERS -->
          <div class="row g-2 mb-3">
            <div class="col-md-5">
              <input
                type="text"
                class="form-control"
                v-model="userSearch"
                placeholder="Search by name, email or phone..."
              />
            </div>

            <div class="col-md-3">
              <select class="form-select" v-model="statusFilter">
                <option value="">All account statuses</option>
                <option value="0">Pending</option>
                <option value="1">Active</option>
                <option value="2">Inactive</option>
              </select>
            </div>

            <div class="col-md-4 text-md-end align-self-center">
              <span class="text-muted small">
                {{ filteredUsers.length }} user(s)
              </span>
            </div>
          </div>

          <!-- LOADING -->
          <div v-if="initializing" class="text-center py-5">
            <div class="spinner-border text-success"></div>
            <p class="text-muted mt-2">Loading users...</p>
          </div>

          <!-- USERS TABLE -->
          <div v-else class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Role</th>
                  <th>Status</th>
                  <th>Registered</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>

              <tbody>
                <tr v-for="user in filteredUsers" :key="user.id">
                  <td>
                    <div class="fw-semibold">
                      {{ user.first_name }} {{ user.last_name }}
                    </div>
                    <small class="text-muted">User #{{ user.id }}</small>
                  </td>

                  <td>{{ user.email || 'N/A' }}</td>
                  <td>{{ user.phone || user.phone_number || 'N/A' }}</td>
                  <td>{{ user.role?.name || 'User' }}</td>

                  <td>
                    <span
                      v-if="Number(user.status) === 0"
                      class="badge bg-warning text-dark"
                    >
                      Pending
                    </span>

                    <span
                      v-else-if="Number(user.status) === 1"
                      class="badge bg-success"
                    >
                      Active
                    </span>

                    <span v-else class="badge bg-secondary">
                      Inactive
                    </span>
                  </td>

                  <td>{{ formatDate(user.created_at) }}</td>

                  <td class="text-end">
                    <div class="dropdown">
                      <button
                        class="btn btn-sm btn-outline-success rounded-pill dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                      >
                        Actions
                      </button>

                      <ul class="dropdown-menu dropdown-menu-end">

                        <li>
                          <button
                            class="dropdown-item"
                            @click="viewUser(user)"
                          >
                            <i class="bi bi-person me-2"></i>
                            View User
                          </button>
                        </li>

                        <li>
                          <button
                            class="dropdown-item"
                            @click="navigateTo('/viewuseractivity/' + user.id)"
                          >
                            <i class="bi bi-clock-history me-2"></i>
                            View Activity
                          </button>
                        </li>

                        <li>
                          <button
                            class="dropdown-item"
                            @click="setPermissions(user)"
                          >
                            <i class="bi bi-shield-lock me-2"></i>
                            Configure Access
                          </button>
                        </li>

                        <li>
                          <button
                            class="dropdown-item"
                            @click="resetPassword(user.id)"
                          >
                            <i class="bi bi-key me-2"></i>
                            Reset Password
                          </button>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li v-if="Number(user.status) !== 1">
                          <button
                            class="dropdown-item text-success"
                            @click="activateUser(user.id)"
                          >
                            <i class="bi bi-check-circle me-2"></i>
                            Activate
                          </button>
                        </li>

                        <li v-if="Number(user.status) === 1">
                          <button
                            class="dropdown-item text-warning"
                            @click="deactivateUser(user.id)"
                          >
                            <i class="bi bi-pause-circle me-2"></i>
                            Deactivate
                          </button>
                        </li>

                        <li>
                          <button
                            class="dropdown-item text-danger"
                            @click="deleteUser(user)"
                          >
                            <i class="bi bi-trash me-2"></i>
                            Delete User
                          </button>
                        </li>

                      </ul>
                    </div>
                  </td>
                </tr>

                <tr v-if="filteredUsers.length === 0">
                  <td colspan="7" class="text-center py-5 text-muted">
                    No users found.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

        </div>
      </div>

      <!-- ================================================= -->
      <!-- USER ACCESS MANAGEMENT                            -->
      <!-- ================================================= -->

      <div
        class="modal fade"
        id="userPermissionsModal"
        tabindex="-1"
        aria-labelledby="userPermissionsModalLabel"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
          <div class="modal-content access-modal">

            <!-- ACCESS HEADER -->
            <div class="modal-header access-header">
              <div>
                <h5 class="modal-title fw-bold" id="userPermissionsModalLabel">
                  <i class="bi bi-shield-lock me-2"></i>
                  Configure User Access
                </h5>
                <small class="text-white-50">
                  Manage the modules and actions this user can access.
                </small>
              </div>

              <button
                type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="modal"
                aria-label="Close"
              ></button>
            </div>

            <!-- ACCESS BODY -->
            <div class="modal-body access-body">

              <!-- USER IDENTITY -->
              <div class="access-user-panel mb-4">
                <div class="d-flex align-items-center gap-3">
                  <div class="access-avatar">
                    <i class="bi bi-person-fill"></i>
                  </div>

                  <div class="flex-grow-1 min-width-0">
                    <div class="fw-bold">
                      {{ permissionUser.first_name }}
                      {{ permissionUser.last_name }}
                    </div>

                    <small class="text-muted">
                      {{ permissionUser.email || 'No email' }}
                      · User #{{ permissionUser.id }}
                    </small>

                    <div class="mt-1">
                      <span class="small text-muted">
                        {{ permissionUser.role?.name || 'System User' }}
                      </span>
                    </div>
                  </div>

                  <div class="text-end">
                    <span
                      v-if="hasUnsavedChanges"
                      class="badge bg-warning text-dark"
                    >
                      Unsaved changes
                    </span>
                    <span
                      v-else
                      class="badge bg-success"
                    >
                      <i class="bi bi-check2 me-1"></i>
                      Up to date
                    </span>
                  </div>
                </div>
              </div>

              <!-- ACCESS SUMMARY -->
              <div class="access-summary mb-4">
                <div class="access-summary-item">
                  <span class="summary-number text-success">
                    {{ enabledPermissionCount }}
                  </span>
                  <span class="summary-label">Enabled</span>
                </div>

                <div class="access-summary-divider"></div>

                <div class="access-summary-item">
                  <span class="summary-number">
                    {{ disabledPermissionCount }}
                  </span>
                  <span class="summary-label">Disabled</span>
                </div>

                <div class="access-summary-divider"></div>

                <div class="access-summary-item">
                  <span class="summary-number">
                    {{ permissions.length }}
                  </span>
                  <span class="summary-label">Total permissions</span>
                </div>

                <div class="access-summary-divider"></div>

                <div class="access-summary-item">
                  <span class="summary-number">
                    {{ permissionGroups.length }}
                  </span>
                  <span class="summary-label">Modules</span>
                </div>
              </div>

              <!-- SEARCH AND GLOBAL ACTIONS -->
              <div class="access-toolbar mb-3">
                <div class="row g-2 align-items-center">

                  <div class="col-lg-6">
                    <div class="input-group">
                      <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                      </span>

                      <input
                        type="text"
                        class="form-control"
                        v-model="permissionSearch"
                        placeholder="Search modules or permissions..."
                      />

                      <button
                        v-if="permissionSearch"
                        class="btn btn-outline-secondary"
                        type="button"
                        @click="permissionSearch = ''"
                        title="Clear search"
                      >
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                  </div>

                  <div class="col-lg-6 text-lg-end">
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-success me-2"
                      @click="selectAllPermissions(true)"
                    >
                      <i class="bi bi-check-all me-1"></i>
                      Enable All
                    </button>

                    <button
                      type="button"
                      class="btn btn-sm btn-outline-secondary"
                      @click="selectAllPermissions(false)"
                    >
                      <i class="bi bi-slash-circle me-1"></i>
                      Disable All
                    </button>
                  </div>

                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                  <small class="text-muted">
                    Select individual actions or manage an entire module.
                  </small>

                  <div class="small">
                    <button
                      type="button"
                      class="btn btn-link btn-sm text-success p-0 text-decoration-none"
                      @click="expandAllGroups"
                    >
                      Expand all
                    </button>

                    <span class="text-muted mx-2">|</span>

                    <button
                      type="button"
                      class="btn btn-link btn-sm text-secondary p-0 text-decoration-none"
                      @click="collapseAllGroups"
                    >
                      Collapse all
                    </button>
                  </div>
                </div>
              </div>

              <!-- LOADING -->
              <div v-if="loadingPermissions" class="text-center py-5">
                <div class="spinner-border text-success"></div>
                <p class="text-muted mt-3 mb-0">
                  Preparing user access...
                </p>
              </div>

              <!-- EMPTY CATALOGUE -->
              <div
                v-else-if="permissions.length === 0"
                class="text-center py-5"
              >
                <i class="bi bi-shield-exclamation display-5 text-muted"></i>
                <h6 class="mt-3">No permissions available</h6>
                <p class="text-muted small">
                  The system permission catalogue is empty.
                </p>
              </div>

              <!-- PERMISSION MODULES -->
              <div v-else>

                <div
                  v-for="group in filteredPermissionGroups"
                  :key="group.name"
                  class="access-module mb-3"
                >

                  <!-- MODULE HEADING -->
                  <div
                    class="access-module-heading"
                    @click="toggleGroup(group.name)"
                  >
                    <div class="d-flex align-items-center gap-3">

                      <div class="module-icon">
                        <i class="bi bi-grid"></i>
                      </div>

                      <div>
                        <div class="fw-bold">
                          {{ group.name }}
                        </div>

                        <small class="text-muted">
                          {{ group.enabledCount }}
                          of {{ group.permissions.length }} permissions enabled
                        </small>
                      </div>

                    </div>

                    <div class="d-flex align-items-center gap-3">

                      <span
                        class="module-status"
                        :class="group.enabledCount === group.permissions.length
                          ? 'module-status-complete'
                          : group.enabledCount > 0
                            ? 'module-status-partial'
                            : 'module-status-empty'"
                      >
                        {{ group.enabledCount === group.permissions.length
                          ? 'Full access'
                          : group.enabledCount > 0
                            ? 'Partial access'
                            : 'No access' }}
                      </span>

                      <i
                        class="bi"
                        :class="expandedGroups[group.name]
                          ? 'bi-chevron-up'
                          : 'bi-chevron-down'"
                      ></i>
                    </div>
                  </div>

                  <!-- MODULE CONTENT -->
                  <div
                    v-if="expandedGroups[group.name]"
                    class="access-module-content"
                  >

                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                      <small class="text-muted">
                        Control access to the {{ group.name }} module.
                      </small>

                      <div class="module-actions">
                        <button
                          type="button"
                          class="btn btn-sm btn-link text-success text-decoration-none"
                          @click.stop="setGroupPermissions(group, true)"
                        >
                          Enable all
                        </button>

                        <span class="text-muted">|</span>

                        <button
                          type="button"
                          class="btn btn-sm btn-link text-secondary text-decoration-none"
                          @click.stop="setGroupPermissions(group, false)"
                        >
                          Clear all
                        </button>
                      </div>
                    </div>

                    <div class="row g-2">

                      <div
                        v-for="permission in group.permissions"
                        :key="permission.id"
                        class="col-md-6 col-xl-4"
                      >
                        <label
                          class="access-permission"
                          :class="{ 'access-permission-enabled': permission.status }"
                        >
                          <input
                            type="checkbox"
                            class="form-check-input"
                            v-model="permission.status"
                          />

                          <span class="access-permission-details">
                            <span class="access-permission-name">
                              {{ permission.name }}
                            </span>

                            <span class="access-permission-code">
                              {{ permission.code || 'Permission #' + permission.id }}
                            </span>
                          </span>

                          <i
                            v-if="permission.status"
                            class="bi bi-check-circle-fill access-check"
                          ></i>
                        </label>
                      </div>

                    </div>
                  </div>

                </div>

                <div
                  v-if="filteredPermissionGroups.length === 0"
                  class="text-center text-muted py-5"
                >
                  <i class="bi bi-search display-6"></i>
                  <p class="mt-2 mb-0">
                    No permissions match your search.
                  </p>
                </div>

              </div>

              <!-- ACCESS GUIDANCE -->
              <div class="access-guidance mt-4">
                <i class="bi bi-info-circle me-2"></i>
                Changes are not applied until you save. Disabling a permission
                removes the corresponding access after the changes are saved.
              </div>

            </div>

            <!-- STICKY FOOTER -->
            <div class="modal-footer access-footer">

              <div class="me-auto">
                <small
                  v-if="hasUnsavedChanges"
                  class="text-warning fw-semibold"
                >
                  <i class="bi bi-exclamation-circle me-1"></i>
                  You have unsaved changes.
                </small>

                <small v-else class="text-muted">
                  All changes are saved.
                </small>
              </div>

              <button
                type="button"
                class="btn btn-light"
                data-bs-dismiss="modal"
                :disabled="savingPermissions"
              >
                Cancel
              </button>

              <button
                type="button"
                class="btn btn-success px-4"
                :disabled="
                  savingPermissions ||
                  loadingPermissions ||
                  permissions.length === 0 ||
                  !hasUnsavedChanges
                "
                @click="confirmSetPermissions"
              >
                <span v-if="savingPermissions">
                  <span class="spinner-border spinner-border-sm me-1"></span>
                  Saving...
                </span>

                <span v-else>
                  <i class="bi bi-shield-check me-1"></i>
                  Save Changes
                </span>
              </button>

            </div>

          </div>
        </div>
      </div>

      <!-- ================================================= -->
      <!-- VIEW USER MODAL                                   -->
      <!-- ================================================= -->

      <div
        class="modal fade"
        id="viewUserModal"
        tabindex="-1"
        aria-hidden="true"
      >
        <div class="modal-dialog">
          <div class="modal-content">

            <div class="modal-header">
              <h5 class="modal-title">User Information</h5>
              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
              ></button>
            </div>

            <div class="modal-body">

              <div class="mb-3">
                <small class="text-muted">Full Name</small>
                <div class="fw-semibold">
                  {{ selectedUser.first_name }}
                  {{ selectedUser.last_name }}
                </div>
              </div>

              <div class="mb-3">
                <small class="text-muted">Email Address</small>
                <div>{{ selectedUser.email || 'N/A' }}</div>
              </div>

              <div class="mb-3">
                <small class="text-muted">Phone Number</small>
                <div>{{ selectedUser.phone || selectedUser.phone_number || 'N/A' }}</div>
              </div>

              <div class="mb-3">
                <small class="text-muted">Role</small>
                <div>{{ selectedUser.role?.name || 'User' }}</div>
              </div>

              <div class="mb-3">
                <small class="text-muted">Account Status</small>
                <div>
                  <span
                    class="badge"
                    :class="Number(selectedUser.status) === 1
                      ? 'bg-success'
                      : Number(selectedUser.status) === 0
                        ? 'bg-warning text-dark'
                        : 'bg-secondary'"
                  >
                    {{ Number(selectedUser.status) === 1
                      ? 'Active'
                      : Number(selectedUser.status) === 0
                        ? 'Pending'
                        : 'Inactive' }}
                  </span>
                </div>
              </div>

              <div>
                <small class="text-muted">Registered On</small>
                <div>{{ formatDate(selectedUser.created_at) }}</div>
              </div>

            </div>

            <div class="modal-footer">
              <button
                class="btn btn-secondary"
                data-bs-dismiss="modal"
              >
                Close
              </button>
            </div>

          </div>
        </div>
      </div>

      <!-- ================================================= -->
      <!-- ADD USER MODAL                                    -->
      <!-- ================================================= -->

      <div
        class="modal fade"
        id="AddUserModal"
        tabindex="-1"
        aria-hidden="true"
      >
        <div class="modal-dialog">
          <div class="modal-content">

            <div class="modal-header">
              <h5 class="modal-title">Add System User</h5>
              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
              ></button>
            </div>

            <div class="modal-body">

              <div class="row g-3">

                <div class="col-md-6">
                  <label class="form-label">First Name *</label>
                  <input
                    type="text"
                    class="form-control"
                    v-model.trim="form.first_name"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Last Name *</label>
                  <input
                    type="text"
                    class="form-control"
                    v-model.trim="form.last_name"
                  />
                </div>

                <div class="col-12">
                  <label class="form-label">Email Address *</label>
                  <input
                    type="email"
                    class="form-control"
                    v-model.trim="form.email"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Phone Number</label>
                  <input
                    type="text"
                    class="form-control"
                    v-model.trim="form.phone_number"
                  />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Role *</label>
                  <select
                    class="form-select"
                    v-model="form.role_id"
                  >
                    <option value="">Select Role</option>
                    <option
                      v-for="role in roles"
                      :key="role.id"
                      :value="role.id"
                    >
                      {{ role.name }}
                    </option>
                  </select>
                </div>

              </div>

              <div class="alert alert-light border mt-4 mb-0">
                <i class="bi bi-info-circle me-1"></i>
                The initial password is
                <strong>aprilproperties</strong>.
                Users should change it after their first login.
                New users receive the current permission catalogue automatically.
              </div>

            </div>

            <div class="modal-footer">
              <button
                class="btn btn-light"
                data-bs-dismiss="modal"
              >
                Cancel
              </button>

              <button
                class="btn btn-success"
                :disabled="savingUser"
                @click="submit"
              >
                <span v-if="savingUser">
                  <span class="spinner-border spinner-border-sm me-1"></span>
                  Creating...
                </span>

                <span v-else>
                  Create User
                </span>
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
import moment from "moment";

const toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true
});

export default {
  components: {
    TheMaster
  },

  data() {
    return {
      users: [],
      roles: [],
      allPermissions: [],

      initializing: true,
      loadingPermissions: false,
      savingPermissions: false,
      savingUser: false,

      userSearch: "",
      statusFilter: "",
      permissionSearch: "",

      permissionUser: {},
      selectedUser: {},

      permissions: [],
      expandedGroups: {},

      originalPermissionState: "",

      current_user_id: null,
      current_user: "",

      form: {
        first_name: "",
        last_name: "",
        email: "",
        phone_number: "",
        role_id: "",
        password: "aprilproperties"
      }
    };
  },

  computed: {

    // --------------------------------------------------
    // USERS
    // --------------------------------------------------

    filteredUsers() {
      const search = this.userSearch.toLowerCase().trim();

      return this.users.filter(user => {
        const fullName =
          `${user.first_name || ""} ${user.last_name || ""}`.toLowerCase();

        const matchesSearch =
          !search ||
          fullName.includes(search) ||
          String(user.email || "").toLowerCase().includes(search) ||
          String(user.phone || user.phone_number || "").toLowerCase().includes(search);

        const matchesStatus =
          this.statusFilter === "" ||
          String(user.status) === this.statusFilter;

        return matchesSearch && matchesStatus;
      });
    },

    // --------------------------------------------------
    // PERMISSION COUNTS
    // --------------------------------------------------

    enabledPermissionCount() {
      return this.permissions.filter(permission => permission.status).length;
    },

    disabledPermissionCount() {
      return this.permissions.filter(permission => !permission.status).length;
    },

    permissionGroups() {
      const groups = {};

      this.permissions.forEach(permission => {
        const moduleName = permission.module || "General";

        if (!groups[moduleName]) {
          groups[moduleName] = {
            name: moduleName,
            permissions: []
          };
        }

        groups[moduleName].permissions.push(permission);
      });

      return Object.values(groups).sort((a, b) =>
        a.name.localeCompare(b.name)
      );
    },

    filteredPermissionGroups() {
      const search = this.permissionSearch.toLowerCase().trim();

      return this.permissionGroups
        .map(group => {
          const groupMatches = group.name.toLowerCase().includes(search);

          const matchingPermissions = group.permissions.filter(permission => {
            return (
              groupMatches ||
              permission.name.toLowerCase().includes(search) ||
              String(permission.code || "").toLowerCase().includes(search)
            );
          });

          return {
            ...group,
            permissions: matchingPermissions,
            enabledCount: matchingPermissions.filter(p => p.status).length
          };
        })
        .filter(group => group.permissions.length > 0);
    },

    hasUnsavedChanges() {
      if (!this.originalPermissionState || !this.permissions.length) {
        return false;
      }

      return this.getPermissionSnapshot() !== this.originalPermissionState;
    }

  },

  methods: {

    // --------------------------------------------------
    // BASIC HELPERS
    // --------------------------------------------------

    getModal(id) {
      const element = document.getElementById(id);

      if (!element || !window.bootstrap) {
        return null;
      }

      return window.bootstrap.Modal.getOrCreateInstance(element);
    },

    formatDate(value) {
      return value ? moment(value).format("DD/MM/YYYY") : "N/A";
    },

    navigateTo(location) {
      this.$router.push(location);
    },

    humanizePermissionGroup(value) {
      if (!value) return "General";

      return String(value)
        .replace(/[._-]+/g, " ")
        .replace(/\b\w/g, character => character.toUpperCase());
    },

    getPermissionSnapshot() {
      return JSON.stringify(
        this.permissions
          .map(permission => ({
            id: Number(permission.id),
            status: permission.status ? 1 : 0
          }))
          .sort((a, b) => a.id - b.id)
      );
    },

    getCurrentUser() {
      try {
        const user = JSON.parse(localStorage.getItem("user") || "{}");

        this.current_user_id = user.id || null;

        this.current_user =
          `${user.first_name || ""} ${user.last_name || ""}`.trim();

      } catch (error) {
        console.error("Could not read logged-in user:", error);
      }
    },

    logActivity(description) {
      if (!this.current_user_id) return;

      axios.post("/api/activity", {
        description,
        user_id: this.current_user_id
      }).catch(error => {
        console.error("Activity logging failed:", error);
      });
    },

    // --------------------------------------------------
    // LOAD USERS AND PERMISSION CATALOGUE
    // --------------------------------------------------

    async loadLists() {
      this.initializing = true;

      try {
        const response = await axios.get("/api/lists/users");

        this.users = response.data.users || [];
        this.roles = response.data.roles || [];
        this.allPermissions = response.data.permissions || [];

        this.logActivity(`${this.current_user} visited users page`);

      } catch (error) {
        console.error("Unable to load users:", error);

        Swal.fire(
          "Loading Failed",
          error.response?.data?.message || "Unable to load users.",
          "error"
        );

      } finally {
        this.initializing = false;
      }
    },

    // --------------------------------------------------
    // ADD USER
    // --------------------------------------------------

    addUser() {
      this.form = {
        first_name: "",
        last_name: "",
        email: "",
        phone_number: "",
        role_id: "",
        password: "aprilproperties"
      };

      this.getModal("AddUserModal")?.show();
    },

    async submit() {
      if (
        !this.form.first_name ||
        !this.form.last_name ||
        !this.form.email ||
        !this.form.role_id
      ) {
        Swal.fire(
          "Missing Information",
          "Please complete the required user details.",
          "warning"
        );
        return;
      }

      this.savingUser = true;

      try {
        await axios.post("/api/users", this.form);

        toast.fire("Success", "User created successfully.", "success");

        this.getModal("AddUserModal")?.hide();

        this.logActivity(`${this.current_user} created a new system user`);

        await this.loadLists();

      } catch (error) {
        console.error("User creation failed:", error);

        Swal.fire(
          "Unable to Create User",
          error.response?.data?.message || "An error occurred.",
          "error"
        );

      } finally {
        this.savingUser = false;
      }
    },

    // --------------------------------------------------
    // VIEW USER
    // --------------------------------------------------

    viewUser(user) {
      this.selectedUser = { ...user };
      this.getModal("viewUserModal")?.show();
    },

    // --------------------------------------------------
    // OPEN AND PREPARE ACCESS MANAGEMENT
    // --------------------------------------------------

    async setPermissions(user) {
      this.permissionUser = { ...user };
      this.permissionSearch = "";
      this.permissions = [];
      this.expandedGroups = {};
      this.originalPermissionState = "";

      this.getModal("userPermissionsModal")?.show();

      await this.getUserPermissions();
    },

    // --------------------------------------------------
    // LOAD AND RECONCILE USER PERMISSIONS
    // --------------------------------------------------

    async getUserPermissions() {
      if (!this.permissionUser?.id) return;

      this.loadingPermissions = true;

      try {
        /*
         * Reconcile missing user-permission records first.
         * Existing records and their statuses must be preserved
         * by the Laravel generateUserPermissions method.
         */
        await axios.post(
          `/api/generate-permissions/${this.permissionUser.id}`
        );

        const response = await axios.get(
          `/api/userpermissions/${this.permissionUser.id}`
        );

        const existingRecords = response.data.permissions || [];
        const existingMap = {};

        existingRecords.forEach(record => {
          const permissionId = Number(
            record.permission_id || record.permission?.id
          );

          if (!permissionId) return;

          existingMap[permissionId] = {
            status: Number(record.status) === 1
          };
        });

        // Merge the catalogue with the user's assignments.
        this.permissions = this.allPermissions.map(permission => {
          const existing = existingMap[Number(permission.id)];

          return {
            id: Number(permission.id),
            module: permission.module || "General",
            name: permission.name || `Permission ${permission.id}`,
            code: permission.code || "",
            status: existing ? existing.status : false
          };
        });

        // Expand modules by default for initial visibility.
        this.expandedGroups = {};

        this.permissionGroups.forEach(group => {
          this.expandedGroups[group.name] = true;
        });

        // Record the initial state for unsaved-change detection.
        this.originalPermissionState = this.getPermissionSnapshot();

      } catch (error) {
        console.error("Could not prepare user permissions:", error);

        Swal.fire(
          "Unable to Load Access",
          error.response?.data?.message ||
            "Unable to prepare this user's access settings.",
          "error"
        );

      } finally {
        this.loadingPermissions = false;
      }
    },

    // --------------------------------------------------
    // MODULE EXPANSION
    // --------------------------------------------------

    toggleGroup(groupName) {
      this.expandedGroups[groupName] =
        !this.expandedGroups[groupName];
    },

    expandAllGroups() {
      this.filteredPermissionGroups.forEach(group => {
        this.expandedGroups[group.name] = true;
      });
    },

    collapseAllGroups() {
      this.filteredPermissionGroups.forEach(group => {
        this.expandedGroups[group.name] = false;
      });
    },

    // --------------------------------------------------
    // GLOBAL PERMISSION ACTIONS
    // --------------------------------------------------

    selectAllPermissions(enabled) {
      this.permissions.forEach(permission => {
        permission.status = enabled;
      });
    },

    // --------------------------------------------------
    // MODULE-LEVEL PERMISSION ACTIONS
    // --------------------------------------------------

    setGroupPermissions(group, enabled) {
      const permissionIds = new Set(
        group.permissions.map(permission => Number(permission.id))
      );

      this.permissions.forEach(permission => {
        if (permissionIds.has(Number(permission.id))) {
          permission.status = enabled;
        }
      });
    },

    // --------------------------------------------------
    // SAVE ACCESS SETTINGS
    // --------------------------------------------------

    async confirmSetPermissions() {
      if (!this.permissionUser?.id || !this.permissions.length) return;

      if (!this.hasUnsavedChanges) {
        return;
      }

      const result = await Swal.fire({
        title: "Save access changes?",
        html:
          `You are enabling <strong>${this.enabledPermissionCount}</strong> ` +
          `of <strong>${this.permissions.length}</strong> permissions ` +
          `for <strong>${this.permissionUser.first_name || ""} ` +
          `${this.permissionUser.last_name || ""}</strong>.`,
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Save Changes",
        cancelButtonText: "Continue Editing",
        confirmButtonColor: "#198754"
      });

      if (!result.isConfirmed) return;

      this.savingPermissions = true;

      try {
        const formattedPermissions = this.permissions.map(permission => ({
          permission_id: permission.id,
          status: permission.status ? 1 : 0
        }));

        await axios.post(
          `/api/update-permissions/${this.permissionUser.id}`,
          {
            permissions: formattedPermissions
          }
        );

        this.originalPermissionState = this.getPermissionSnapshot();

        this.logActivity(
          `${this.current_user} updated permissions for user ID ${this.permissionUser.id}`
        );

        toast.fire(
          "Saved",
          "User access settings updated successfully.",
          "success"
        );

        this.getModal("userPermissionsModal")?.hide();

      } catch (error) {
        console.error("Permission update failed:", error);

        Swal.fire(
          "Update Failed",
          error.response?.data?.message ||
            "Unable to save user access settings.",
          "error"
        );

      } finally {
        this.savingPermissions = false;
      }
    },

    // --------------------------------------------------
    // RESET PASSWORD
    // --------------------------------------------------

    async resetPassword(id) {
      const result = await Swal.fire({
        title: "Reset Password?",
        text: "The user's password will be reset to the system default.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Reset Password",
        confirmButtonColor: "#198754"
      });

      if (!result.isConfirmed) return;

      try {
        await axios.put(`/api/resetpassword/${id}`);

        toast.fire(
          "Success",
          "Password reset successfully.",
          "success"
        );

        this.logActivity(
          `${this.current_user} reset password for user ID ${id}`
        );

      } catch (error) {
        Swal.fire(
          "Reset Failed",
          error.response?.data?.message || "Unable to reset password.",
          "error"
        );
      }
    },

    // --------------------------------------------------
    // ACTIVATE USER
    // --------------------------------------------------

    async activateUser(id) {
      try {
        await axios.put(`/api/activateuser/${id}`);

        toast.fire("Success", "User activated successfully.", "success");

        this.logActivity(`${this.current_user} activated user ID ${id}`);

        await this.loadLists();

      } catch (error) {
        Swal.fire(
          "Activation Failed",
          error.response?.data?.message || "Unable to activate user.",
          "error"
        );
      }
    },

    // --------------------------------------------------
    // DEACTIVATE USER
    // --------------------------------------------------

    async deactivateUser(id) {
      const result = await Swal.fire({
        title: "Deactivate User?",
        text: "This user will no longer be able to access the system.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Deactivate",
        confirmButtonColor: "#dc3545"
      });

      if (!result.isConfirmed) return;

      try {
        await axios.put(`/api/deactivateuser/${id}`);

        toast.fire("Success", "User deactivated successfully.", "success");

        this.logActivity(`${this.current_user} deactivated user ID ${id}`);

        await this.loadLists();

      } catch (error) {
        Swal.fire(
          "Deactivation Failed",
          error.response?.data?.message || "Unable to deactivate user.",
          "error"
        );
      }
    },

    // --------------------------------------------------
    // DELETE USER
    // --------------------------------------------------

    async deleteUser(user) {
      const result = await Swal.fire({
        title: "Delete User?",
        text:
          `Are you sure you want to delete ${user.first_name} ${user.last_name}?`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Delete User",
        confirmButtonColor: "#dc3545"
      });

      if (!result.isConfirmed) return;

      try {
        await axios.delete(`/api/user/${user.id}`);

        toast.fire("Deleted", "User deleted successfully.", "success");

        this.logActivity(`${this.current_user} deleted user ID ${user.id}`);

        await this.loadLists();

      } catch (error) {
        Swal.fire(
          "Deletion Failed",
          error.response?.data?.message ||
            "Unable to delete this user.",
          "error"
        );
      }
    }

  },

  mounted() {
    this.getCurrentUser();
    this.loadLists();
  }
};
</script>

<style scoped>
/* --------------------------------------------------
   ACCESS MODAL
-------------------------------------------------- */

.access-modal {
  border: 0;
  border-radius: 12px;
  overflow: hidden;
}

.access-header {
  background: #14532d;
  color: #fff;
  padding: 20px 24px;
}

.access-body {
  background: #fbfcfb;
  padding: 22px;
}

.access-footer {
  position: sticky;
  bottom: 0;
  z-index: 5;
  background: #fff;
  border-top: 1px solid #e7ece8;
  padding: 14px 22px;
  box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.035);
}

/* --------------------------------------------------
   USER IDENTITY
-------------------------------------------------- */

.access-user-panel {
  background: #fff;
  border: 1px solid #e4ebe6;
  border-radius: 10px;
  padding: 16px;
}

.access-avatar {
  width: 48px;
  height: 48px;
  min-width: 48px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #e5f2e9;
  color: #14532d;
  border-radius: 50%;
  font-size: 23px;
}

.min-width-0 {
  min-width: 0;
}

/* --------------------------------------------------
   SUMMARY
-------------------------------------------------- */

.access-summary {
  display: flex;
  align-items: center;
  justify-content: space-around;
  gap: 12px;
  background: #fff;
  border: 1px solid #e6ece8;
  border-radius: 10px;
  padding: 16px 10px;
}

.access-summary-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  flex: 1;
}

.summary-number {
  font-size: 23px;
  line-height: 1.2;
  font-weight: 700;
  color: #34423a;
}

.summary-label {
  color: #7a857e;
  font-size: 11px;
  margin-top: 4px;
}

.access-summary-divider {
  width: 1px;
  height: 36px;
  background: #e6ece8;
}

/* --------------------------------------------------
   TOOLBAR
-------------------------------------------------- */

.access-toolbar {
  background: #f2f6f3;
  border: 1px solid #e5ece7;
  border-radius: 9px;
  padding: 15px;
}

/* --------------------------------------------------
   MODULES
-------------------------------------------------- */

.access-module {
  background: #fff;
  border: 1px solid #e3eae5;
  border-radius: 10px;
  overflow: hidden;
}

.access-module-heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 15px 17px;
  cursor: pointer;
  transition: background 0.15s ease;
}

.access-module-heading:hover {
  background: #f7faf8;
}

.module-icon {
  width: 39px;
  height: 39px;
  min-width: 39px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #eaf4ed;
  color: #198754;
  border-radius: 9px;
  font-size: 17px;
}

.module-status {
  font-size: 10px;
  font-weight: 600;
  padding: 5px 9px;
  border-radius: 20px;
  white-space: nowrap;
}

.module-status-complete {
  background: #e5f5e9;
  color: #198754;
}

.module-status-partial {
  background: #fff4d8;
  color: #9a6b00;
}

.module-status-empty {
  background: #f0f1f2;
  color: #737b75;
}

.access-module-content {
  padding: 15px 17px 17px;
  border-top: 1px solid #edf1ee;
  background: #fff;
}

.module-actions {
  display: flex;
  align-items: center;
  gap: 8px;
}

/* --------------------------------------------------
   PERMISSION ITEMS
-------------------------------------------------- */

.access-permission {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  min-height: 70px;
  height: 100%;
  padding: 12px;
  border: 1px solid #e5eae6;
  border-radius: 8px;
  background: #fff;
  cursor: pointer;
  transition: all 0.15s ease;
}

.access-permission:hover {
  border-color: #9bc6a7;
  background: #fbfdfb;
}

.access-permission-enabled {
  background: #f0f8f2;
  border-color: #a7cfb0;
}

.access-permission .form-check-input {
  flex-shrink: 0;
  margin-top: 3px;
  cursor: pointer;
}

.access-permission .form-check-input:checked {
  background-color: #198754;
  border-color: #198754;
}

.access-permission-details {
  display: flex;
  flex-direction: column;
  flex: 1;
  min-width: 0;
}

.access-permission-name {
  color: #34423a;
  font-size: 13px;
  font-weight: 600;
  line-height: 1.4;
}

.access-permission-code {
  color: #89928c;
  font-size: 10px;
  margin-top: 5px;
  overflow-wrap: anywhere;
}

.access-check {
  color: #198754;
  font-size: 14px;
  margin-top: 2px;
}

/* --------------------------------------------------
   GUIDANCE
-------------------------------------------------- */

.access-guidance {
  padding: 12px 14px;
  background: #f1f6f2;
  border: 1px solid #e2ebe4;
  border-radius: 8px;
  color: #68766c;
  font-size: 12px;
}

/* --------------------------------------------------
   RESPONSIVE
-------------------------------------------------- */

@media (max-width: 767px) {
  .access-body {
    padding: 14px;
  }

  .access-summary {
    gap: 5px;
    padding: 13px 5px;
  }

  .summary-number {
    font-size: 19px;
  }

  .summary-label {
    font-size: 10px;
  }

  .access-module-heading {
    padding: 13px;
  }

  .access-module-content {
    padding: 13px;
  }

  .module-status {
    display: none;
  }

  .access-footer {
    padding: 12px;
  }

  .access-footer .btn {
    font-size: 12px;
  }
}
</style>
