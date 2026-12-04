
<template>
    <TheMaster>
        <section class="section dashboard">

            <div class="card">
                <div class="card-body">

                    <!-- HEADER -->
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                        <div>
                            <h5 class="card-title">
                                Tenant Harmonisation Review
                            </h5>
                            <p class="text-muted">
                                Review tenant identities, occupancy history
                                and financial records before consolidation.
                            </p>
                        </div>

                        <button
                            class="btn btn-outline-secondary"
                            @click="$router.push('/pmstenants')"
                        >
                            <i class="bi bi-arrow-left me-1"></i>
                            Back to Tenants
                        </button>
                    </div>

                    <!-- LOADING -->
                    <div v-if="loading" class="text-center py-5">
                        <div class="spinner-border text-success"></div>
                        <p class="mt-2">Loading tenant records...</p>
                    </div>

                    <!-- ERROR -->
                    <div v-else-if="error" class="alert alert-danger">
                        {{ error }}

                        <button
                            class="btn btn-sm btn-outline-danger ms-2"
                            @click="loadReview"
                        >
                            Retry
                        </button>
                    </div>

                    <template v-else-if="review">

                        <!-- SUMMARY -->
                        <div class="row g-3 mb-4">

                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <small>Profiles</small>
                                        <h4>{{ review.summary.profiles_count }}</h4>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <small>Tenancies</small>
                                        <h4>{{ review.summary.tenancies_count }}</h4>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <small>Statements</small>
                                        <h4>{{ review.summary.statements_count }}</h4>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <small>Unlinked Statements</small>
                                        <h4>{{ review.summary.unlinked_statements_count }}</h4>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- FINANCIAL SUMMARY -->
                        <div class="card border mb-4">
                            <div class="card-body">

                                <h6>Combined Financial Overview</h6>

                                <div class="row g-3">

                                    <div class="col-md-4">
                                        <small class="text-muted">Total Invoiced</small>
                                        <h5>
                                            {{ money(review.summary.total_invoiced) }}
                                        </h5>
                                    </div>

                                    <div class="col-md-4">
                                        <small class="text-muted">Total Paid</small>
                                        <h5 class="text-success">
                                            {{ money(review.summary.total_paid) }}
                                        </h5>
                                    </div>

                                    <div class="col-md-4">
                                        <small class="text-muted">Outstanding Balance</small>
                                        <h5 class="text-danger">
                                            {{ money(review.summary.total_balance) }}
                                        </h5>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- CONSOLIDATION TARGET -->
                        <div class="alert alert-success mb-4">
                            <h6>
                                <i class="bi bi-person-check me-2"></i>
                                Master Tenant
                            </h6>

                            <h5 class="mb-1">
                                {{ masterProfile?.first_name }}
                                {{ masterProfile?.middle_name }}
                                {{ masterProfile?.last_name }}
                            </h5>

                            <small>
                                Tenant Profile ID: {{ masterTenantId }}
                            </small>

                            <p class="mb-0 mt-2">
                                All selected tenant identities will be
                                consolidated under this master profile.
                            </p>
                        </div>

                        <!-- PROFILES -->
                        <div
                            v-for="profile in review.profiles"
                            :key="profile.id"
                            class="card border mb-4"
                        >
                            <div class="card-body">

                                <div class="d-flex justify-content-between flex-wrap">

                                    <div>
                                        <h5>
                                            {{ profile.first_name }}
                                            {{ profile.middle_name }}
                                            {{ profile.last_name }}
                                        </h5>

                                        <small class="text-muted">
                                            Tenant Profile ID: {{ profile.id }}
                                        </small>
                                    </div>

                                    <span
                                        v-if="Number(profile.id) === masterTenantId"
                                        class="badge bg-success"
                                    >
                                        Master Profile
                                    </span>

                                    <span
                                        v-else
                                        class="badge bg-secondary"
                                    >
                                        Profile to be absorbed
                                    </span>

                                </div>

                                <hr>

                                <!-- PROFILE DETAILS -->
                                <div class="row g-3 mb-3">

                                    <div class="col-md-3">
                                        <small class="text-muted">ID Number</small>
                                        <div>{{ profile.id_number || 'N/A' }}</div>
                                    </div>

                                    <div class="col-md-3">
                                        <small class="text-muted">Phone</small>
                                        <div>{{ profile.phone_number || 'N/A' }}</div>
                                    </div>

                                    <div class="col-md-3">
                                        <small class="text-muted">Email</small>
                                        <div>{{ profile.email_address || 'N/A' }}</div>
                                    </div>

                                    <div class="col-md-3">
                                        <small class="text-muted">Status</small>
                                        <div>
                                            {{ Number(profile.status) === 1 ? 'Renting' : 'Not Renting' }}
                                        </div>
                                    </div>

                                </div>

                                <!-- TENANCY HISTORY -->
                                <h6 class="mt-4">
                                    <i class="bi bi-house-door me-1"></i>
                                    Tenancy History
                                </h6>

                                <div class="table-responsive">

                                    <table class="table table-bordered table-sm">

                                        <thead>
                                            <tr>
                                                <th>Tenancy ID</th>
                                                <th>Property</th>
                                                <th>Unit</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Rent</th>
                                                <th>Deposit</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <tr
                                                v-for="tenancy in profile.tenancies || []"
                                                :key="tenancy.id"
                                            >
                                                <td>{{ tenancy.id }}</td>

                                                <td>
                                                    {{ tenancy.property?.name || 'N/A' }}
                                                </td>

                                                <td>
                                                    {{ tenancy.unit?.unit_number || 'N/A' }}
                                                </td>

                                                <td>{{ tenancy.start_date || 'N/A' }}</td>

                                                <td>{{ tenancy.end_date || '—' }}</td>

                                                <td>{{ money(tenancy.monthly_rent) }}</td>

                                                <td>{{ money(tenancy.deposit) }}</td>

                                                <td>
                                                    <span
                                                        :class="Number(tenancy.status) === 1
                                                            ? 'badge bg-success'
                                                            : 'badge bg-secondary'"
                                                    >
                                                        {{ Number(tenancy.status) === 1 ? 'Active' : 'Closed' }}
                                                    </span>
                                                </td>

                                            </tr>

                                            <tr v-if="!(profile.tenancies || []).length">
                                                <td colspan="8" class="text-center text-muted">
                                                    No tenancy history found.
                                                </td>
                                            </tr>

                                        </tbody>

                                    </table>

                                </div>

                                <!-- FINANCIAL STATEMENTS -->
                                <h6 class="mt-4">
                                    <i class="bi bi-receipt me-1"></i>
                                    Financial Statements
                                    ({{ (profile.statements || []).length }})
                                </h6>

                                <div class="table-responsive">

                                    <table class="table table-bordered table-sm">

                                        <thead>
                                            <tr>
                                                <th>Statement ID</th>
                                                <th>Reference</th>
                                                <th>Tenancy ID</th>
                                                <th>Rent Month</th>
                                                <th>Total</th>
                                                <th>Paid</th>
                                                <th>Balance</th>
                                                <th>Link Status</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <tr
                                                v-for="statement in profile.statements || []"
                                                :key="statement.id"
                                            >

                                                <td>{{ statement.id }}</td>

                                                <td>{{ statement.ref_no || 'N/A' }}</td>

                                                <td>
                                                    {{ statement.pms_tenancy_id || 'Unlinked' }}
                                                </td>

                                                <td>{{ statement.rent_month || 'N/A' }}</td>

                                                <td>{{ money(statement.total) }}</td>

                                                <td>{{ money(statement.paid) }}</td>

                                                <td>{{ money(statement.balance) }}</td>

                                                <td>
                                                    <span
                                                        :class="statement.pms_tenancy_id
                                                            ? 'badge bg-success'
                                                            : 'badge bg-warning text-dark'"
                                                    >
                                                        {{ statement.pms_tenancy_id ? 'Linked' : 'Unlinked' }}
                                                    </span>
                                                </td>

                                            </tr>

                                            <tr v-if="!(profile.statements || []).length">
                                                <td colspan="8" class="text-center text-muted">
                                                    No statements found.
                                                </td>
                                            </tr>

                                        </tbody>

                                    </table>

                                </div>

                            </div>
                        </div>

                        <!-- OCCUPANCY CONFLICTS -->
                        <div
                            v-if="(review.unit_conflicts || []).length"
                            class="alert alert-danger"
                        >
                            <h6>
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Occupancy Conflicts Detected
                            </h6>

                            <p class="mb-0">
                                There are units with multiple active tenancies
                                among the selected profiles.
                                Investigate and resolve these conflicts before
                                consolidation.
                            </p>

                            <ul class="mt-2 mb-0">
                                <li
                                    v-for="(conflict, index) in review.unit_conflicts"
                                    :key="index"
                                >
                                    {{ conflict.message || conflict.unit_number || 'Occupancy conflict detected' }}
                                </li>
                            </ul>
                        </div>

                        <div v-else class="alert alert-success">
                            <i class="bi bi-check-circle me-1"></i>
                            No overlapping active occupancy conflicts detected.
                        </div>

                        <!-- CONSOLIDATION PREVIEW -->
                        <div class="card border mb-4">

                            <div class="card-body">

                                <h6>
                                    <i class="bi bi-arrow-left-right me-1"></i>
                                    Consolidation Preview
                                </h6>

                                <p class="text-muted">
                                    The following changes will be applied
                                    when consolidation is executed.
                                </p>

                                <table class="table table-sm">

                                    <tbody>

                                        <tr>
                                            <td>Master tenant profile</td>
                                            <td class="text-end fw-bold">
                                                #{{ masterTenantId }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>Profiles to absorb</td>
                                            <td class="text-end">
                                                {{ duplicateProfiles.length }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>Tenancy records to reassign</td>
                                            <td class="text-end">
                                                {{ duplicateTenancyCount }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>Statements to reassign</td>
                                            <td class="text-end">
                                                {{ duplicateStatementCount }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>Unlinked statements to preserve</td>
                                            <td class="text-end">
                                                {{ duplicateUnlinkedCount }}
                                            </td>
                                        </tr>

                                    </tbody>

                                </table>

                                <div class="alert alert-warning mb-0">

                                    <strong>Important:</strong>

                                    <ul class="mb-0 mt-2">
                                        <li>
                                            The master tenant profile will be retained.
                                        </li>
                                        <li>
                                            Duplicate tenancy records will be reassigned,
                                            not deleted.
                                        </li>
                                        <li>
                                            Historical tenancy IDs on statements
                                            will remain unchanged.
                                        </li>
                                        <li>
                                            Unlinked statements will remain unlinked.
                                        </li>
                                        <li>
                                            Duplicate profiles will be retained
                                            for audit purposes.
                                        </li>
                                    </ul>

                                </div>

                            </div>

                        </div>

                        <!-- EXECUTION -->
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                            <button
                                class="btn btn-outline-secondary"
                                @click="$router.push('/pmstenants')"
                                :disabled="isConsolidating"
                            >
                                Cancel
                            </button>

                            <button
                                class="btn btn-success"
                                @click="confirmConsolidation"
                                :disabled="!canConsolidate"
                            >

                                <span
                                    v-if="isConsolidating"
                                    class="spinner-border spinner-border-sm me-2"
                                ></span>

                                <i
                                    v-else
                                    class="bi bi-arrow-left-right me-1"
                                ></i>

                                {{
                                    isConsolidating
                                        ? 'Consolidating...'
                                        : 'Execute Consolidation'
                                }}

                            </button>

                        </div>

                        <div
                            v-if="!canConsolidate"
                            class="text-danger small mt-2 text-end"
                        >
                            {{
                                review.unit_conflicts?.length
                                    ? 'Resolve occupancy conflicts before consolidation.'
                                    : 'Consolidation cannot proceed with the current selection.'
                            }}
                        </div>

                    </template>

                </div>
            </div>

        </section>
    </TheMaster>
</template>

<script>
import axios from "axios";
import Swal from "sweetalert2";
import TheMaster from "@/components/dashboard/TheMaster.vue";

export default {

    components: {
        TheMaster
    },

    data() {
        return {
            loading: false,
            isConsolidating: false,
            error: null,
            review: null,
            tenantIds: [],
            masterTenantId: null
        };
    },

    computed: {

        masterProfile() {

            if (!this.review) return null;

            return this.review.profiles.find(
                profile =>
                    Number(profile.id) === Number(this.masterTenantId)
            ) || null;
        },

        duplicateProfiles() {

            if (!this.review) return [];

            return this.review.profiles.filter(
                profile =>
                    Number(profile.id) !== Number(this.masterTenantId)
            );
        },

        duplicateTenancyCount() {

            return this.duplicateProfiles.reduce(
                (total, profile) =>
                    total + (profile.tenancies || []).length,
                0
            );
        },

        duplicateStatementCount() {

            return this.duplicateProfiles.reduce(
                (total, profile) =>
                    total + (profile.statements || []).length,
                0
            );
        },

        duplicateUnlinkedCount() {

            return this.duplicateProfiles.reduce(
                (total, profile) => {

                    const unlinked = (profile.statements || []).filter(
                        statement => !statement.pms_tenancy_id
                    ).length;

                    return total + unlinked;

                },
                0
            );
        },

        canConsolidate() {

            return Boolean(
                this.review &&
                this.masterProfile &&
                this.duplicateProfiles.length > 0 &&
                !(this.review.unit_conflicts || []).length &&
                !this.loading &&
                !this.isConsolidating
            );
        }

    },

    mounted() {
        this.loadReview();
    },

    methods: {

        async loadReview() {

            const tenantIds = String(
                this.$route.query.tenant_ids || ""
            )
                .split(",")
                .map(id => Number(id))
                .filter(id => Number.isInteger(id) && id > 0);

            const masterId = Number(
                this.$route.query.master_tenant_id
            );

            if (
                tenantIds.length < 2 ||
                new Set(tenantIds).size !== tenantIds.length ||
                !tenantIds.includes(masterId)
            ) {

                this.error =
                    "Invalid review selection. Please return to the tenants page and try again.";

                return;
            }

            this.tenantIds = tenantIds;
            this.masterTenantId = masterId;

            this.loading = true;
            this.error = null;

            try {

                const response = await axios.post(
                    "/api/tenant-harmonisation/review",
                    {
                        tenant_ids: this.tenantIds,
                        master_tenant_id: this.masterTenantId
                    }
                );

                this.review = response.data;

                if (
                    !this.review ||
                    !Array.isArray(this.review.profiles) ||
                    !this.review.summary
                ) {
                    throw new Error("Invalid review response received.");
                }

            } catch (error) {

                console.error("Harmonisation review error:", error);

                this.error =
                    error.response?.data?.message ||
                    error.message ||
                    "Unable to load the tenant harmonisation review.";

            } finally {

                this.loading = false;

            }

        },

        async confirmConsolidation() {

            if (!this.canConsolidate) return;

            const masterName = [
                this.masterProfile.first_name,
                this.masterProfile.middle_name,
                this.masterProfile.last_name
            ]
                .filter(Boolean)
                .join(" ");

            const duplicateNames = this.duplicateProfiles.map(
                profile => {
                    const name = [
                        profile.first_name,
                        profile.middle_name,
                        profile.last_name
                    ]
                        .filter(Boolean)
                        .join(" ");

                    return `${name} (#${profile.id})`;
                }
            );

            const confirmation = await Swal.fire({

                title: "Confirm Tenant Consolidation?",

                html: `
                    <div class="text-start">
                        <p>You are about to consolidate the following tenant profiles.</p>

                        <p>
                            <strong>Master tenant:</strong><br>
                            ${this.escapeHtml(masterName)}
                            (#${this.masterTenantId})
                        </p>

                        <p><strong>Profiles to absorb:</strong></p>

                        <ul>
                            ${duplicateNames.map(name =>
                                `<li>${this.escapeHtml(name)}</li>`
                            ).join("")}
                        </ul>

                        <hr>

                        <p>
                            <strong>${this.duplicateTenancyCount}</strong>
                            tenancy records will be reassigned.
                        </p>

                        <p>
                            <strong>${this.duplicateStatementCount}</strong>
                            financial statements will be reassigned.
                        </p>

                        <p class="text-danger">
                            This operation will modify database records.
                            Ensure the review is correct before proceeding.
                        </p>
                    </div>
                `,

                icon: "warning",

                showCancelButton: true,

                confirmButtonText: "Yes, consolidate",

                cancelButtonText: "Review again",

                confirmButtonColor: "#198754",

                reverseButtons: true

            });

            if (!confirmation.isConfirmed) return;

            await this.executeConsolidation();

        },

        async executeConsolidation() {

            if (!this.canConsolidate) return;

            this.isConsolidating = true;
            this.error = null;

            try {

                const response = await axios.post(
                    "/api/tenant-harmonisation/consolidate",
                    {
                        tenant_ids: this.tenantIds,
                        master_tenant_id: this.masterTenantId
                    }
                );

                await Swal.fire({

                    icon: "success",

                    title: "Consolidation Successful",

                    text:
                        response.data?.message ||
                        "Tenant profiles have been successfully consolidated.",

                    confirmButtonColor: "#198754"

                });

                // Reload the review to verify the resulting records.
                await this.loadReview();

            } catch (error) {

                console.error(
                    "Tenant consolidation error:",
                    error
                );

                const message =
                    error.response?.data?.message ||
                    "Tenant consolidation failed. No changes should be assumed.";

                this.error = message;

                await Swal.fire({

                    icon: "error",

                    title: "Consolidation Failed",

                    text: message,

                    confirmButtonColor: "#dc3545"

                });

            } finally {

                this.isConsolidating = false;

            }

        },

        escapeHtml(value) {

            return String(value || "").replace(
                /[&<>"']/g,
                character => ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#039;"
                })[character]
            );

        },

        money(value) {

            return "KSh " + Number(value || 0).toLocaleString(
                "en-KE",
                {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }
            );

        }

    }

};
</script>
