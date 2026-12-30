
<template>
  <TheMaster>
    <section class="section dashboard">

      <div class="pagetitle mb-4">
        <h1>Role Management</h1>
        <p class="text-muted mb-0">
          Assign system roles and manage access levels for individual users.
        </p>
      </div>

      <!-- SUMMARY -->
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div class="card">
            <div class="card-body d-flex align-items-center">
              <div class="role-summary-icon bg-success-subtle text-success">
                <i class="bi bi-shield-lock"></i>
              </div>
              <div class="ms-3">
                <small class="text-muted">System Roles</small>
                <h3 class="mb-0">{{ roles.length }}</h3>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card">
            <div class="card-body d-flex align-items-center">
              <div class="role-summary-icon bg-primary-subtle text-primary">
                <i class="bi bi-people"></i>
              </div>
              <div class="ms-3">
                <small class="text-muted">Registered Users</small>
                <h3 class="mb-0">{{ users.length }}</h3>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card">
            <div class="card-body d-flex align-items-center">
              <div class="role-summary-icon bg-warning-subtle text-warning">
                <i class="bi bi-key"></i>
              </div>
              <div class="ms-3">
                <small class="text-muted">Available Permissions</small>
                <h3 class="mb-0">{{ permissions.length }}</h3>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ROLE DEFINITIONS -->
      <div class="card mb-4">
        <div class="card-body">
          <h5 class="card-title">System Role Definitions</h5>

          <div class="row g-3">
            <div
              v-for="role in roles"
              :key="role.id"
              class="col-md-6 col-xl-3"
            >
              <div class="role-definition h-100">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="role-definition-icon" :class="roleClass(role.slug)">
                    <i :class="roleIcon(role.slug)"></i>
                  </div>
                  <span class="badge bg-success-subtle text-success">
                    System Role
                  </span>
                </div>

                <h6 class="fw-bold mt-3 mb-1">{{ role.name }}</h6>
                <small class="text-muted d-block mb-2">
                  {{ role.slug }}
                </small>

                <p class="small text-muted mb-2">
                  {{ role.description || roleDescription(role.slug) }}
                </p>

                <div class="small fw-semibold">
                  {{ usersInRole(role.id) }} assigned user(s)
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- USER ROLE ASSIGNMENTS -->
      <div class="card">
        <div class="card-body">

          <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
              <h5 class="card-title mb-1">User Role Assignments</h5>
              <small class="text-muted">
                Change the role assigned to an individual user.
              </small>
            </div>

            <button
              class="btn btn-outline-success rounded-pill"
              @click="loadLists"
              :disabled="initializing"
            >
              <i class="bi bi-arrow-clockwise me-1"></i>
              Refresh
            </button>
          </div>

          <!-- FILTERS -->
          <div class="row g-2 mb-3">
            <div class="col-md-5">
              <input
                type="text"
                class="form-control"
                v-model="search"
                placeholder="Search by name, email or phone..."
              >
            </div>

            <div class="col-md-4">
              <select class="form-select" v-model="roleFilter">
                <option value="">All roles</option>
                <option
                  v-for="role in roles"
                  :key="role.id"
                  :value="String(role.id)"
                >
                  {{ role.name }}
                </option>
              </select>
            </div>

            <div class="col-md-3 align-self-center text-md-end">
              <small class="text-muted">
                {{ filteredUsers.length }} user(s)
              </small>
            </div>
          </div>

          <!-- LOADING -->
          <div v-if="initializing" class="text-center py-5">
            <div class="spinner-border text-success"></div>
            <p class="text-muted mt-2">Loading users and roles...</p>
          </div>

          <!-- TABLE -->
          <div v-else-if="!loadError" class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th>User</th>
                  <th>Contact</th>
                  <th>Current Role</th>
                  <th>Assign Role</th>
                  <th>Account Status</th>
                  <th class="text-end">Action</th>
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

                  <td>
                    <div>{{ user.email || 'N/A' }}</div>
                    <small class="text-muted">
                      {{ user.phone || 'No phone number' }}
                    </small>
                  </td>

                  <td>
                    <span
                      class="role-badge"
                      :class="roleClass(user.role?.slug)"
                    >
                      {{ user.role?.name || 'Unassigned' }}
                    </span>
                  </td>

                  <td>
                    <select
                      class="form-select form-select-sm role-select"
                      v-model="roleAssignments[user.id]"
                      :disabled="savingUserId === user.id"
                    >
                      <option
                        v-for="role in roles"
                        :key="role.id"
                        :value="Number(role.id)"
                      >
                        {{ role.name }}
                      </option>
                    </select>

                    <small
                      v-if="Number(roleAssignments[user.id]) !== Number(user.role_id)"
                      class="text-warning"
                    >
                      Role change pending
                    </small>
                  </td>

                  <td>
                    <span
                      class="badge"
                      :class="Number(user.status) === 1
                        ? 'bg-success'
                        : Number(user.status) === 0
                          ? 'bg-warning text-dark'
                          : 'bg-secondary'"
                    >
                      {{ Number(user.status) === 1
                        ? 'Active'
                        : Number(user.status) === 0
                          ? 'Pending'
                          : 'Inactive' }}
                    </span>
                  </td>

                  <td class="text-end">
                    <button
                      class="btn btn-sm btn-success rounded-pill"
                      :disabled="
                        savingUserId === user.id ||
                        Number(roleAssignments[user.id]) === Number(user.role_id)
                      "
                      @click="saveRole(user)"
                    >
                      <span v-if="savingUserId === user.id">
                        <span class="spinner-border spinner-border-sm me-1"></span>
                        Saving
                      </span>

                      <span v-else>
                        <i class="bi bi-check2 me-1"></i>
                        Save Role
                      </span>
                    </button>
                  </td>

                </tr>

                <tr v-if="filteredUsers.length === 0">
                  <td colspan="6" class="text-center py-5 text-muted">
                    No matching users found.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div v-if="loadError" class="alert alert-danger">
            {{ loadError }}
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

export default {
  components: {
    TheMaster
  },

  data() {
    return {
      users: [],
      roles: [],
      permissions: [],

      roleAssignments: {},

      search: "",
      roleFilter: "",

      initializing: false,
      savingUserId: null,
      loadError: "",

      current_user: "",
      current_user_id: null
    };
  },

  computed: {
    filteredUsers() {
      const keyword = this.search.trim().toLowerCase();

      return this.users.filter(user => {
        const name =
          `${user.first_name || ""} ${user.last_name || ""}`.toLowerCase();

        const contact =
          `${user.email || ""} ${user.phone || ""}`.toLowerCase();

        const matchesSearch =
          !keyword ||
          name.includes(keyword) ||
          contact.includes(keyword);

        const matchesRole =
          !this.roleFilter ||
          String(user.role_id) === this.roleFilter;

        return matchesSearch && matchesRole;
      });
    }
  },

  methods: {
    async loadLists() {
      this.initializing = true;
      this.loadError = "";

      try {
        const response = await axios.get("/api/lists/roles");

        this.users = response.data.users || [];
        this.roles = response.data.roles || [];
        this.permissions = response.data.permissions || [];

        // Initialise the role selector for each user.
        const assignments = {};

        this.users.forEach(user => {
          assignments[user.id] = Number(user.role_id);
        });

        this.roleAssignments = assignments;

        if (this.current_user_id) {
          axios.post("/api/activity", {
            description: `${this.current_user} visited role management`,
            user_id: this.current_user_id
          }).catch(error => {
            console.error("Activity logging failed:", error);
          });
        }

      } catch (error) {
        console.error("Role management loading failed:", error);

        this.loadError =
          error.response?.data?.message ||
          "Unable to load users and roles.";

      } finally {
        this.initializing = false;
      }
    },

    async saveRole(user) {
      const newRoleId = Number(this.roleAssignments[user.id]);
      const currentRoleId = Number(user.role_id);

      if (!newRoleId || newRoleId === currentRoleId) {
        return;
      }

      const selectedRole = this.roles.find(
        role => Number(role.id) === newRoleId
      );

      if (!selectedRole) {
        toast.fire("Error", "Please select a valid role.", "error");
        return;
      }

      const result = await Swal.fire({
        title: "Change User Role?",
        html: `
          <p>You are changing the role for
          <strong>${user.first_name} ${user.last_name}</strong>.</p>
          <p class="mb-1">New role:</p>
          <strong>${selectedRole.name}</strong>
          <hr>
          <small class="text-muted">
            The user's existing permissions will be reset to the
            default permissions for the selected role.
          </small>
        `,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Confirm Role Change",
        cancelButtonText: "Cancel",
        confirmButtonColor: "#198754"
      });

      if (!result.isConfirmed) {
        this.roleAssignments[user.id] = currentRoleId;
        return;
      }

      this.savingUserId = user.id;

      try {
        // UserController@update changes role_id and resets role defaults.
        const response = await axios.put(`/api/user/${user.id}`, {
          role_id: newRoleId
        });

        // Update the local user record with the returned data.
        const updatedUser = response.data.user;

        if (updatedUser) {
          const index = this.users.findIndex(
            item => Number(item.id) === Number(user.id)
          );

          if (index !== -1) {
            this.users.splice(index, 1, updatedUser);
          }
        } else {
          await this.loadLists();
        }

        this.roleAssignments[user.id] = newRoleId;

        axios.post("/api/activity", {
          description:
            `${this.current_user} changed ${user.first_name} ${user.last_name}'s role to ${selectedRole.name}`,
          user_id: this.current_user_id
        }).catch(error => {
          console.error("Activity logging failed:", error);
        });

        toast.fire(
          "Role Updated",
          `${user.first_name}'s role is now ${selectedRole.name}.`,
          "success"
        );

      } catch (error) {
        console.error("Role update failed:", error);

        this.roleAssignments[user.id] = currentRoleId;

        Swal.fire(
          "Update Failed",
          error.response?.data?.message ||
            "Unable to change this user's role.",
          "error"
        );

      } finally {
        this.savingUserId = null;
      }
    },

    usersInRole(roleId) {
      return this.users.filter(
        user => Number(user.role_id) === Number(roleId)
      ).length;
    },

    roleDescription(slug) {
      const descriptions = {
        admin: "Full system administration and access control.",
        support: "Technical support and operational assistance.",
        auditor: "Read-only access to operational and financial records.",
        staff: "Daily property operations, invoicing and receipting."
      };

      return descriptions[slug] || "System access role.";
    },

    roleIcon(slug) {
      const icons = {
        admin: "bi bi-shield-fill-check",
        support: "bi bi-headset",
        auditor: "bi bi-clipboard2-check",
        staff: "bi bi-person-workspace"
      };

      return icons[slug] || "bi bi-shield";
    },

    roleClass(slug) {
      return {
        admin: "role-admin",
        support: "role-support",
        auditor: "role-auditor",
        staff: "role-staff"
      }[slug] || "role-default";
    }
  },

  mounted() {
    try {
      const user = JSON.parse(localStorage.getItem("user") || "{}");

      this.current_user_id = user.id || null;
      this.current_user =
        `${user.first_name || ""} ${user.last_name || ""}`.trim();

    } catch (error) {
      console.error(error);
    }

    this.loadLists();
  }
};
</script>

<style scoped>
.role-summary-icon {
  width: 48px;
  height: 48px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 10px;
  font-size: 22px;
}

.role-definition {
  border: 1px solid #e8ece9;
  border-radius: 10px;
  padding: 17px;
  background: #fff;
}

.role-definition-icon {
  width: 38px;
  height: 38px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 9px;
  font-size: 18px;
}

.role-admin {
  background: #e5f3e9;
  color: #146c43;
}

.role-support {
  background: #e8f0fc;
  color: #0d6efd;
}

.role-auditor {
  background: #fff3df;
  color: #b7791f;
}

.role-staff {
  background: #eeeafa;
  color: #6851a5;
}

.role-default {
  background: #f1f3f5;
  color: #6c757d;
}

.role-badge {
  display: inline-block;
  padding: 6px 10px;
  border-radius: 5px;
  font-size: 12px;
  font-weight: 600;
}

.role-select {
  min-width: 150px;
}

.table th {
  font-size: 12px;
  text-transform: uppercase;
  color: #6c757d;
  white-space: nowrap;
}

.table td {
  font-size: 13px;
}

@media (max-width: 767px) {
  .role-select {
    min-width: 130px;
  }
}
</style>
