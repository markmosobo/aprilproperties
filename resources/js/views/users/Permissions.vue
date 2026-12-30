
<template>
  <TheMaster>
    <section class="section dashboard permissions-page">

      <!-- Page heading -->
      <div class="pagetitle mb-4">
        <h1>User Access Management</h1>
        <p class="text-muted mb-0">
          Manage system access and permissions assigned to individual users.
        </p>
      </div>

      <!-- Summary cards -->
      <div class="row g-3 mb-4">

        <div class="col-md-4">
          <div class="card access-summary-card">
            <div class="card-body">
              <div class="d-flex align-items-center justify-content-between">
                <div>
                  <span class="summary-label">System Users</span>
                  <h3>{{ users.length }}</h3>
                </div>
                <div class="summary-icon">
                  <i class="bi bi-people"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card access-summary-card">
            <div class="card-body">
              <div class="d-flex align-items-center justify-content-between">
                <div>
                  <span class="summary-label">Available Permissions</span>
                  <h3>{{ permissions.length }}</h3>
                </div>
                <div class="summary-icon">
                  <i class="bi bi-shield-lock"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card access-summary-card">
            <div class="card-body">
              <div class="d-flex align-items-center justify-content-between">
                <div>
                  <span class="summary-label">Enabled for Selected User</span>
                  <h3>{{ enabledCount }}</h3>
                </div>
                <div class="summary-icon">
                  <i class="bi bi-shield-check"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Main workspace -->
      <div class="card access-card">

        <div class="card-header access-header">
          <div>
            <h5 class="mb-1">Permission Assignment</h5>
            <small class="text-muted">
              Select a user and configure their access rights.
            </small>
          </div>

          <span class="access-status">
            <i class="bi bi-shield-check me-1"></i>
            Access Control
          </span>
        </div>

        <div class="card-body">

          <!-- Initial loading -->
          <div v-if="initializing" class="loading-area">
            <div class="spinner-border text-success"></div>
            <p class="mt-3 text-muted mb-0">
              Loading users and permissions...
            </p>
          </div>

          <div v-else>

            <!-- User selection -->
            <div class="user-selection-panel mb-4">

              <div class="row align-items-end g-3">

                <div class="col-lg-6">
                  <label class="form-label fw-semibold">
                    Select System User
                  </label>

                  <select
                    class="form-select"
                    v-model="selectedUserId"
                    @change="onUserChange"
                  >
                    <option value="">Choose a user...</option>

                    <option
                      v-for="user in users"
                      :key="user.id"
                      :value="String(user.id)"
                    >
                      {{ user.first_name }} {{ user.last_name }}
                      — {{ user.email }}
                    </option>
                  </select>
                </div>

                <div class="col-lg-3">
                  <label class="form-label fw-semibold">
                    User Role
                  </label>

                  <input
                    type="text"
                    class="form-control"
                    :value="selectedUserRole"
                    readonly
                  />
                </div>

                <div class="col-lg-3">
                  <label class="form-label fw-semibold">
                    Permissions Enabled
                  </label>

                  <div class="form-control bg-light">
                    <strong class="text-success">
                      {{ enabledCount }}
                    </strong>
                    <span class="text-muted">
                      / {{ permissions.length }}
                    </span>
                  </div>
                </div>

              </div>

            </div>

            <!-- No user selected -->
            <div
              v-if="!selectedUserId"
              class="empty-state"
            >
              <i class="bi bi-person-lock"></i>
              <h5>Select a user to manage access</h5>
              <p>
                Choose a system user above to view and manage their permissions.
              </p>
            </div>

            <div v-else>

              <!-- Loading selected user's permissions -->
              <div
                v-if="loadingUserPermissions"
                class="loading-area"
              >
                <div class="spinner-border text-success"></div>
                <p class="mt-3 text-muted mb-0">
                  Loading user permissions...
                </p>
              </div>

              <div v-else>

                <!-- Selected user information -->
                <div class="selected-user-bar mb-4">

                  <div class="d-flex align-items-center gap-3">

                    <div class="user-avatar">
                      {{ userInitials(selectedUser) }}
                    </div>

                    <div>
                      <h6 class="mb-1">
                        {{ selectedUserName }}
                      </h6>

                      <small class="text-muted">
                        {{ selectedUser?.email || 'No email provided' }}
                      </small>
                    </div>

                  </div>

                  <div class="text-end">
                    <span class="badge bg-success-subtle text-success">
                      {{ enabledCount }} Active
                    </span>
                  </div>

                </div>

                <!-- Permission toolbar -->
                <div class="permission-toolbar mb-3">

                  <div class="toolbar-search">
                    <i class="bi bi-search"></i>

                    <input
                      type="text"
                      class="form-control"
                      v-model="searchQuery"
                      placeholder="Search permissions..."
                    />
                  </div>

                  <div class="toolbar-actions">

                    <button
                      type="button"
                      class="btn btn-sm btn-outline-success"
                      @click="enableAll"
                      :disabled="!permissions.length"
                    >
                      <i class="bi bi-check-all me-1"></i>
                      Enable All
                    </button>

                    <button
                      type="button"
                      class="btn btn-sm btn-outline-secondary"
                      @click="disableAll"
                      :disabled="!permissions.length"
                    >
                      <i class="bi bi-x-circle me-1"></i>
                      Clear All
                    </button>

                  </div>

                </div>

                <!-- Permission overview -->
                <div class="permission-overview mb-4">

                  <div class="d-flex justify-content-between mb-2">
                    <span class="fw-semibold">
                      Access allocation
                    </span>

                    <span class="text-muted">
                      {{ permissionPercentage }}%
                    </span>
                  </div>

                  <div class="progress">
                    <div
                      class="progress-bar bg-success"
                      role="progressbar"
                      :style="{ width: permissionPercentage + '%' }"
                      :aria-valuenow="permissionPercentage"
                      aria-valuemin="0"
                      aria-valuemax="100"
                    ></div>
                  </div>

                  <div class="d-flex justify-content-between mt-2">
                    <small class="text-muted">
                      {{ enabledCount }} enabled
                    </small>

                    <small class="text-muted">
                      {{ disabledCount }} disabled
                    </small>
                  </div>

                </div>

                <!-- Permission groups -->
                <div
                  v-if="filteredPermissionGroups.length"
                  class="permission-groups"
                >

                  <div
                    v-for="group in filteredPermissionGroups"
                    :key="group.name"
                    class="permission-group mb-4"
                  >

                    <div class="permission-group-heading">

                      <div>
                        <h6 class="mb-1">
                          <i class="bi bi-folder2-open me-2"></i>
                          {{ group.name }}
                        </h6>

                        <small class="text-muted">
                          {{ group.permissions.length }} permissions
                        </small>
                      </div>

                      <div class="d-flex align-items-center gap-2">

                        <span class="group-count">
                          {{ groupEnabledCount(group) }}
                          / {{ group.permissions.length }}
                        </span>

                        <button
                          type="button"
                          class="btn btn-sm btn-light"
                          @click="toggleGroup(group)"
                        >
                          {{
                            groupEnabledCount(group) === group.permissions.length
                              ? 'Clear group'
                              : 'Enable group'
                          }}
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
                          class="permission-item"
                          :class="{
                            'permission-enabled': isEnabled(permission.id)
                          }"
                        >

                          <div class="permission-checkbox">
                            <input
                              type="checkbox"
                              :checked="isEnabled(permission.id)"
                              @change="togglePermission(permission.id)"
                            />
                          </div>

                          <div class="permission-description">

                            <span class="permission-name">
                              {{ permission.name || permission.code }}
                            </span>

                            <small>
                              {{ permission.code }}
                            </small>

                          </div>

                          <span
                            class="permission-indicator"
                            :class="{
                              'indicator-enabled': isEnabled(permission.id)
                            }"
                          >
                            {{ isEnabled(permission.id) ? 'Enabled' : 'Off' }}
                          </span>

                        </label>

                      </div>

                    </div>

                  </div>

                </div>

                <!-- No matching permissions -->
                <div
                  v-else
                  class="empty-state py-4"
                >
                  <i class="bi bi-search"></i>
                  <h6>No permissions found</h6>
                  <p>
                    Try a different search term.
                  </p>
                </div>

                <!-- Save section -->
                <div class="save-panel mt-4">

                  <div>
                    <h6 class="mb-1">
                      Save access configuration
                    </h6>

                    <small class="text-muted">
                      Changes will take effect according to the system's
                      permission checks.
                    </small>
                  </div>

                  <div class="d-flex gap-2">

                    <button
                      type="button"
                      class="btn btn-outline-secondary"
                      @click="loadUserPermissions"
                      :disabled="saving || loadingUserPermissions"
                    >
                      <i class="bi bi-arrow-counterclockwise me-1"></i>
                      Reload
                    </button>

                    <button
                      type="button"
                      class="btn btn-success save-button"
                      @click="savePermissions"
                      :disabled="saving || loadingUserPermissions"
                    >
                      <span v-if="saving">
                        <span class="spinner-border spinner-border-sm me-2"></span>
                        Saving...
                      </span>

                      <span v-else>
                        <i class="bi bi-shield-check me-1"></i>
                        Save Permissions
                      </span>
                    </button>

                  </div>

                </div>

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
import Swal from "sweetalert2";

const toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true
});

export default {
  name: "UserAccessManagement",

  components: {
    TheMaster
  },

  data() {
    return {
      users: [],
      roles: [],
      permissions: [],

      currentUser: {},
      current_user: "",
      current_user_id: null,

      selectedUserId: "",

      // Object keyed by permission ID.
      // true = enabled, false = disabled.
      permissionStates: {},

      searchQuery: "",

      initializing: true,
      loadingUserPermissions: false,
      saving: false
    };
  },

  computed: {
    selectedUser() {
      return this.users.find(
        user => String(user.id) === String(this.selectedUserId)
      ) || null;
    },

    selectedUserName() {
      if (!this.selectedUser) {
        return "";
      }

      return [
        this.selectedUser.first_name,
        this.selectedUser.last_name
      ].filter(Boolean).join(" ");
    },

    selectedUserRole() {
      if (!this.selectedUser) {
        return "";
      }

      return this.selectedUser.role?.name || "No role assigned";
    },

    enabledCount() {
      return this.permissions.filter(permission =>
        this.isEnabled(permission.id)
      ).length;
    },

    disabledCount() {
      return this.permissions.length - this.enabledCount;
    },

    permissionPercentage() {
      if (!this.permissions.length) {
        return 0;
      }

      return Math.round(
        (this.enabledCount / this.permissions.length) * 100
      );
    },

    filteredPermissions() {
      const search = this.searchQuery.trim().toLowerCase();

      if (!search) {
        return this.permissions;
      }

      return this.permissions.filter(permission => {
        const name = String(permission.name || "").toLowerCase();
        const code = String(permission.code || "").toLowerCase();

        return name.includes(search) || code.includes(search);
      });
    },

    filteredPermissionGroups() {
      const groups = {};

      this.filteredPermissions.forEach(permission => {
        const groupName = this.getPermissionGroup(permission);

        if (!groups[groupName]) {
          groups[groupName] = [];
        }

        groups[groupName].push(permission);
      });

      return Object.keys(groups)
        .sort()
        .map(name => ({
          name,
          permissions: groups[name]
        }));
    }
  },

  methods: {

    // -----------------------------------------
    // INITIAL DATA
    // -----------------------------------------

    async loadLists() {
      this.initializing = true;

      try {
        const response = await axios.get("/api/lists/users");

        this.users = response.data.users || [];
        this.roles = response.data.roles || [];
        this.permissions = response.data.permissions || [];

        // Start with all catalogue permissions disabled.
        this.resetPermissionStates();

        // Select the first user when the page loads.
        if (this.users.length > 0) {
          this.selectedUserId = String(this.users[0].id);

          await this.loadUserPermissions();
        }

        // Record page visit.
        if (this.current_user_id) {
          axios.post("/api/activity", {
            description: `${this.current_user} visited user access management`,
            user_id: this.current_user_id
          }).catch(error => {
            console.error("Activity logging failed:", error);
          });
        }

      } catch (error) {
        console.error("Failed to load users and permissions:", error);
        console.error("HTTP status:", error.response?.status);
        console.error("Response:", error.response?.data);

        Swal.fire({
          icon: "error",
          title: "Unable to load access management",
          text:
            error.response?.data?.message ||
            error.message ||
            "An unexpected error occurred."
        });

      } finally {
        this.initializing = false;
      }
    },

    resetPermissionStates() {
      const states = {};

      this.permissions.forEach(permission => {
        states[permission.id] = false;
      });

      this.permissionStates = states;
    },

    // -----------------------------------------
    // USER PERMISSIONS
    // -----------------------------------------

    async onUserChange() {
      this.searchQuery = "";

      if (!this.selectedUserId) {
        this.resetPermissionStates();
        return;
      }

      await this.loadUserPermissions();
    },

    async loadUserPermissions() {
      if (!this.selectedUserId) {
        return;
      }

      this.loadingUserPermissions = true;

      try {
        // Reset all catalogue permissions first.
        this.resetPermissionStates();

        const response = await axios.get(
          `/api/userpermissions/${this.selectedUserId}`
        );

        const assignedPermissions = response.data.permissions || [];

        const states = {};

        // Ensure every catalogue permission has a default state.
        this.permissions.forEach(permission => {
          states[permission.id] = false;
        });

        // Merge the user's existing assignments.
        assignedPermissions.forEach(item => {
          const permissionId =
            item.permission_id || item.permission?.id;

          if (!permissionId) {
            return;
          }

          states[permissionId] = Number(item.status) === 1;
        });

        this.permissionStates = states;

      } catch (error) {
        console.error("Failed to load user permissions:", error);
        console.error("Response:", error.response?.data);

        Swal.fire({
          icon: "error",
          title: "Unable to load user permissions",
          text:
            error.response?.data?.message ||
            "Could not retrieve this user's permission assignments."
        });

      } finally {
        this.loadingUserPermissions = false;
      }
    },

    // -----------------------------------------
    // PERMISSION CONTROLS
    // -----------------------------------------

    isEnabled(permissionId) {
      return this.permissionStates[permissionId] === true;
    },

    togglePermission(permissionId) {
      this.permissionStates = {
        ...this.permissionStates,
        [permissionId]: !this.isEnabled(permissionId)
      };
    },

    enableAll() {
      const states = { ...this.permissionStates };

      this.permissions.forEach(permission => {
        states[permission.id] = true;
      });

      this.permissionStates = states;
    },

    disableAll() {
      const states = { ...this.permissionStates };

      this.permissions.forEach(permission => {
        states[permission.id] = false;
      });

      this.permissionStates = states;
    },

    groupEnabledCount(group) {
      return group.permissions.filter(permission =>
        this.isEnabled(permission.id)
      ).length;
    },

    toggleGroup(group) {
      const allEnabled =
        this.groupEnabledCount(group) === group.permissions.length;

      const states = { ...this.permissionStates };

      group.permissions.forEach(permission => {
        states[permission.id] = !allEnabled;
      });

      this.permissionStates = states;
    },

    // -----------------------------------------
    // PERMISSION GROUPING
    // -----------------------------------------

getPermissionGroup(permission) {
    if (permission.module && permission.module.trim()) {
        return permission.module.trim();
    }

    // Fallback for older permission records.
    const code = String(permission.code || "").trim();

    if (!code) {
        return "General";
    }

    const separator = code.match(/[._:-]/);

    if (separator && separator.index > 0) {
        return this.humanizeGroup(
            code.substring(0, separator.index)
        );
    }

    return "General";
},

    humanizeGroup(value) {
      return String(value)
        .replace(/[-_.:]/g, " ")
        .replace(/\b\w/g, character => character.toUpperCase());
    },

    // -----------------------------------------
    // SAVE PERMISSIONS
    // -----------------------------------------

    async savePermissions() {
      if (!this.selectedUserId) {
        toast.fire({
          icon: "warning",
          title: "Please select a user"
        });

        return;
      }

      if (!this.permissions.length) {
        toast.fire({
          icon: "warning",
          title: "No permissions available"
        });

        return;
      }

      const confirmed = await Swal.fire({
        title: "Save permission changes?",
        text: `You are updating access rights for ${this.selectedUserName}.`,
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#006400",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Yes, save changes",
        cancelButtonText: "Cancel"
      });

      if (!confirmed.isConfirmed) {
        return;
      }

      this.saving = true;

      try {
        // Send every catalogue permission.
        // Your existing controller expects:
        // permissions: [{ permission_id, status }]
        const payload = {
          permissions: this.permissions.map(permission => ({
            permission_id: permission.id,
            status: this.isEnabled(permission.id) ? 1 : 0
          }))
        };

        const response = await axios.post(
          `/api/update-permissions/${this.selectedUserId}`,
          payload
        );

        toast.fire({
          icon: "success",
          title: response.data.message || "Permissions updated successfully"
        });

        // Record activity.
        if (this.current_user_id) {
          axios.post("/api/activity", {
            description:
              `${this.current_user} updated permissions for ${this.selectedUserName} (User ID: ${this.selectedUserId})`,
            user_id: this.current_user_id
          }).catch(error => {
            console.error("Activity logging failed:", error);
          });
        }

        // Reload from backend to confirm saved state.
        await this.loadUserPermissions();

      } catch (error) {
        console.error("Permission update failed:", error);
        console.error("HTTP status:", error.response?.status);
        console.error("Response:", error.response?.data);

        Swal.fire({
          icon: "error",
          title: "Unable to save permissions",
          text:
            error.response?.data?.message ||
            error.message ||
            "An error occurred while saving permissions."
        });

      } finally {
        this.saving = false;
      }
    },

    // -----------------------------------------
    // USER DISPLAY HELPERS
    // -----------------------------------------

    userInitials(user) {
      if (!user) {
        return "U";
      }

      const first = user.first_name?.charAt(0) || "";
      const last = user.last_name?.charAt(0) || "";

      return (first + last).toUpperCase() || "U";
    }

  },

  async mounted() {
    try {
      this.currentUser = JSON.parse(
        localStorage.getItem("user") || "{}"
      );

      this.current_user_id = this.currentUser.id || null;

      this.current_user = [
        this.currentUser.first_name,
        this.currentUser.last_name
      ].filter(Boolean).join(" ");

      await this.loadLists();

    } catch (error) {
      console.error("User initialization failed:", error);
      this.initializing = false;
    }
  }
};
</script>

<style scoped>
.permissions-page {
  padding-bottom: 30px;
}

.access-summary-card,
.access-card {
  border: 1px solid #e9ecef;
  border-radius: 12px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.035);
}

.access-summary-card .card-body {
  padding: 20px;
}

.summary-label {
  color: #6c757d;
  font-size: 13px;
  display: block;
  margin-bottom: 8px;
}

.access-summary-card h3 {
  color: #174c32;
  font-size: 27px;
  font-weight: 700;
  margin: 0;
}

.summary-icon {
  width: 45px;
  height: 45px;
  border-radius: 10px;
  background: #edf5ef;
  color: #17643b;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 21px;
}

.access-header {
  background: #fff;
  padding: 20px 24px;
  border-bottom: 1px solid #edf0ed;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.access-header h5 {
  font-size: 16px;
  font-weight: 700;
  color: #183e2b;
}

.access-status {
  background: #edf5ef;
  color: #17643b;
  padding: 7px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}

.access-card .card-body {
  padding: 24px;
}

.user-selection-panel {
  background: #f8faf8;
  border: 1px solid #e8eee9;
  border-radius: 10px;
  padding: 20px;
}

.form-label {
  color: #344b3b;
  font-size: 13px;
}

.form-select,
.form-control {
  min-height: 42px;
  border-color: #dfe6e1;
  border-radius: 7px;
  font-size: 13px;
}

.form-select:focus,
.form-control:focus {
  border-color: #398052;
  box-shadow: 0 0 0 0.15rem rgba(25, 100, 55, 0.1);
}

.selected-user-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 15px 17px;
  border: 1px solid #e9eee9;
  border-radius: 9px;
  background: #fff;
}

.selected-user-bar h6 {
  font-size: 14px;
  font-weight: 700;
  color: #254b34;
}

.user-avatar {
  width: 43px;
  height: 43px;
  border-radius: 50%;
  background: #174c32;
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 14px;
}

.permission-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 15px;
  flex-wrap: wrap;
}

.toolbar-search {
  position: relative;
  flex: 1;
  max-width: 400px;
}

.toolbar-search i {
  position: absolute;
  left: 13px;
  top: 13px;
  color: #839087;
}

.toolbar-search input {
  padding-left: 38px;
}

.toolbar-actions {
  display: flex;
  gap: 8px;
}

.permission-overview {
  padding: 15px;
  background: #f8faf8;
  border: 1px solid #edf0ed;
  border-radius: 8px;
}

.permission-overview span {
  font-size: 13px;
}

.permission-overview .progress {
  height: 8px;
  border-radius: 10px;
  background: #e5ebe6;
}

.permission-overview .progress-bar {
  border-radius: 10px;
  transition: width 0.25s ease;
}

.permission-group {
  border: 1px solid #e9eee9;
  border-radius: 10px;
  padding: 17px;
  background: #fff;
}

.permission-group-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  margin-bottom: 16px;
}

.permission-group-heading h6 {
  font-size: 14px;
  font-weight: 700;
  color: #214a32;
}

.permission-group-heading h6 i {
  color: #328052;
}

.permission-group-heading small {
  font-size: 11px;
}

.group-count {
  color: #17643b;
  font-size: 12px;
  font-weight: 700;
}

.permission-item {
  min-height: 74px;
  padding: 12px;
  display: flex;
  align-items: center;
  gap: 10px;
  border: 1px solid #e7ece8;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.15s ease;
  background: #fff;
  margin: 0;
}

.permission-item:hover {
  border-color: #8eb79a;
  background: #fbfdfb;
}

.permission-enabled {
  border-color: #9bc5a6;
  background: #f3faf4;
}

.permission-checkbox {
  display: flex;
  align-items: center;
}

.permission-checkbox input {
  width: 17px;
  height: 17px;
  accent-color: #17643b;
  cursor: pointer;
}

.permission-description {
  flex: 1;
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.permission-name {
  font-size: 12px;
  font-weight: 600;
  color: #344b3b;
  overflow-wrap: anywhere;
}

.permission-description small {
  color: #89938b;
  font-size: 10px;
  overflow-wrap: anywhere;
}

.permission-indicator {
  font-size: 10px;
  font-weight: 600;
  color: #89938b;
  white-space: nowrap;
}

.indicator-enabled {
  color: #17643b;
}

.save-panel {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 15px;
  padding: 20px;
  background: #f8faf8;
  border: 1px solid #e7eee8;
  border-radius: 9px;
}

.save-panel h6 {
  color: #214a32;
  font-size: 14px;
  font-weight: 700;
}

.save-panel small {
  font-size: 11px;
}

.save-button {
  background: #17643b;
  border-color: #17643b;
  min-width: 160px;
}

.save-button:hover,
.save-button:focus {
  background: #104d2c;
  border-color: #104d2c;
}

.empty-state {
  text-align: center;
  padding: 55px 20px;
  border: 1px dashed #d9e2da;
  border-radius: 10px;
  background: #fbfcfb;
}

.empty-state > i {
  font-size: 36px;
  color: #6b9b78;
  margin-bottom: 15px;
  display: block;
}

.empty-state h5,
.empty-state h6 {
  font-weight: 700;
  color: #284b34;
}

.empty-state p {
  color: #87918a;
  font-size: 13px;
  margin-bottom: 0;
}

.loading-area {
  text-align: center;
  padding: 55px 20px;
}

@media (max-width: 767px) {
  .access-card .card-body {
    padding: 15px;
  }

  .access-header {
    padding: 16px;
  }

  .permission-toolbar {
    align-items: stretch;
  }

  .toolbar-search {
    max-width: none;
    width: 100%;
  }

  .toolbar-actions {
    width: 100%;
  }

  .toolbar-actions button {
    flex: 1;
  }

  .permission-group-heading {
    align-items: flex-start;
  }

  .save-panel {
    flex-direction: column;
    align-items: stretch;
  }

  .save-panel > div:last-child {
    width: 100%;
  }

  .save-panel button {
    flex: 1;
  }
}
</style>
