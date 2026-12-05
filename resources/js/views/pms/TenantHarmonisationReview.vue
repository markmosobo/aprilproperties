
<template>
    <TheMaster>
        <section class="section dashboard">
            <div class="card">
                <div class="card-body">

                    <!-- HEADER -->
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                        <div>
                            <h5 class="card-title">Tenant Harmonisation Review</h5>
                            <p class="text-muted">
                                Review tenant identities, occupancy history and financial records before consolidation.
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

                        <!-- TENANCY ANALYSIS SUMMARY -->
                        <div v-if="review.tenancy_analysis" class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="card border-warning">
                                    <div class="card-body">
                                        <small class="text-muted">Potential Duplicates</small>
                                        <h4 class="text-warning">{{ duplicateCandidateCount }}</h4>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card border-danger">
                                    <div class="card-body">
                                        <small class="text-muted">Occupancy Overlaps</small>
                                        <h4 class="text-danger">{{ occupancyConflictCount }}</h4>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card border-info">
                                    <div class="card-body">
                                        <small class="text-muted">Tenancy Data Issues</small>
                                        <h4 class="text-info">{{ tenancyDataIssueCount }}</h4>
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
                                        <h5>{{ money(review.summary.total_invoiced) }}</h5>
                                    </div>

                                    <div class="col-md-4">
                                        <small class="text-muted">Total Paid</small>
                                        <h5 class="text-success">{{ money(review.summary.total_paid) }}</h5>
                                    </div>

                                    <div class="col-md-4">
                                        <small class="text-muted">Outstanding Balance</small>
                                        <h5 class="text-danger">{{ money(review.summary.total_balance) }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- MASTER TENANT -->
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

                            <small>Tenant Profile ID: {{ masterTenantId }}</small>

                            <p class="mb-0 mt-2">
                                All selected tenant identities will be consolidated under this master profile.
                            </p>
                        </div>

                        <!-- TENANT PROFILES -->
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

                                    <span v-else class="badge bg-secondary">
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
                                    Tenancy History ({{ (profile.tenancies || []).length }})
                                </h6>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm align-middle">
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
                                                <th style="width: 100px;">Actions</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr
                                                v-for="tenancy in profile.tenancies || []"
                                                :key="tenancy.id"
                                                :class="{
                                                    'table-warning': tenancy.superseded_by_tenancy_id
                                                }"
                                            >
                                                <td>#{{ tenancy.id }}</td>
                                                <td>{{ tenancy.property?.name || 'N/A' }}</td>
                                                <td>{{ tenancy.unit?.unit_number || 'N/A' }}</td>
                                                <td>{{ formatDate(tenancy.start_date) }}</td>
                                                <td>{{ formatDate(tenancy.end_date) }}</td>
                                                <td>{{ money(tenancy.monthly_rent) }}</td>
                                                <td>{{ money(tenancy.deposit) }}</td>

                                                <td>
                                                    <span
                                                        v-if="tenancy.superseded_by_tenancy_id"
                                                        class="badge bg-warning text-dark"
                                                    >
                                                        Superseded
                                                    </span>

                                                    <span
                                                        v-else-if="Number(tenancy.status) === 1"
                                                        class="badge bg-success"
                                                    >
                                                        Active
                                                    </span>

                                                    <span v-else class="badge bg-secondary">
                                                        Closed
                                                    </span>

                                                    <div
                                                        v-if="tenancy.superseded_by_tenancy_id"
                                                        class="small text-muted mt-1"
                                                    >
                                                        Replaced by #{{ tenancy.superseded_by_tenancy_id }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <button
                                                        v-if="!tenancy.superseded_by_tenancy_id"
                                                        class="btn btn-sm btn-outline-primary"
                                                        :disabled="isSavingTenancy || isSavingStatement || isConsolidating || isReconciling"
                                                        @click="openTenancyEditor(tenancy)"
                                                    >
                                                        <i class="bi bi-pencil-square me-1"></i>
                                                        Edit
                                                    </button>

                                                    <span v-else class="small text-muted">
                                                        Locked
                                                    </span>
                                                </td>
                                            </tr>

                                            <tr v-if="!(profile.tenancies || []).length">
                                                <td colspan="9" class="text-center text-muted">
                                                    No tenancy history found.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- FINANCIAL STATEMENTS -->
                                <h6 class="mt-4">
                                    <i class="bi bi-receipt me-1"></i>
                                    Financial Statements ({{ (profile.statements || []).length }})
                                </h6>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm align-middle">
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
                                                <th>Actions</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr
                                                v-for="statement in profile.statements || []"
                                                :key="statement.id"
                                            >
                                                <td>#{{ statement.id }}</td>
                                                <td>{{ statement.ref_no || 'N/A' }}</td>
                                                <td>{{ statement.pms_tenancy_id || 'Unlinked' }}</td>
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

                                                <td class="text-nowrap">
                                                    <button
                                                        v-if="!statement.pms_tenancy_id"
                                                        class="btn btn-sm btn-outline-success"
                                                        :disabled="isSavingStatement || isConsolidating || isReconciling || isSavingTenancy"
                                                        @click="openStatementEditor(statement, 'link')"
                                                    >
                                                        <i class="bi bi-link-45deg me-1"></i>
                                                        Link
                                                    </button>

                                                    <template v-else>
                                                        <button
                                                            class="btn btn-sm btn-outline-primary me-1"
                                                            :disabled="isSavingStatement || isConsolidating || isReconciling || isSavingTenancy"
                                                            @click="openStatementEditor(statement, 'change')"
                                                        >
                                                            <i class="bi bi-pencil-square me-1"></i>
                                                            Change
                                                        </button>

                                                        <button
                                                            class="btn btn-sm btn-outline-danger"
                                                            :disabled="isSavingStatement || isConsolidating || isReconciling || isSavingTenancy"
                                                            @click="openStatementEditor(statement, 'unlink')"
                                                        >
                                                            <i class="bi bi-link-45deg me-1"></i>
                                                            Unlink
                                                        </button>
                                                    </template>
                                                </td>
                                            </tr>

                                            <tr v-if="!(profile.statements || []).length">
                                                <td colspan="9" class="text-center text-muted">
                                                    No statements found.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- TENANCY RECONCILIATION -->
                        <div
                            v-if="review.tenancy_analysis"
                            class="card border-warning mb-4"
                        >
                            <div class="card-body">
                                <h6>
                                    <i class="bi bi-arrow-left-right me-1"></i>
                                    Tenancy Reconciliation
                                </h6>

                                <p class="text-muted">
                                    For each potential duplicate, choose the tenancy record to retain.
                                    The other record will be marked as superseded, not deleted.
                                </p>

                                <div v-if="duplicateCandidateCount" class="alert alert-warning">
                                    <strong>
                                        {{ duplicateCandidateCount }} potential duplicate pair(s) require review.
                                    </strong>
                                </div>

                                <div
                                    v-for="(item, index) in review.tenancy_analysis.duplicate_candidates"
                                    :key="'reconcile-' + index"
                                    class="border rounded p-3 mb-3"
                                >
                                    <div class="mb-3">
                                        <strong>{{ item.property_name }}</strong>
                                        <span class="text-muted">— Unit {{ item.unit_number }}</span>

                                        <div class="small text-muted mt-1">{{ item.message }}</div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="border rounded p-3 h-100">
                                                <strong>Tenancy #{{ item.first_tenancy.id }}</strong>

                                                <div class="small mt-2">
                                                    Tenant: {{ item.first_tenancy.tenant_name }}
                                                </div>

                                                <div class="small">
                                                    Period:
                                                    {{ formatDate(item.first_tenancy.start_date) }}
                                                    to
                                                    {{ formatDate(item.first_tenancy.end_date) || 'Ongoing' }}
                                                </div>

                                                <div class="small">
                                                    Rent: {{ money(item.first_tenancy.monthly_rent) }}
                                                </div>

                                                <div class="small">
                                                    Deposit: {{ money(item.first_tenancy.deposit) }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="border rounded p-3 h-100">
                                                <strong>Tenancy #{{ item.second_tenancy.id }}</strong>

                                                <div class="small mt-2">
                                                    Tenant: {{ item.second_tenancy.tenant_name }}
                                                </div>

                                                <div class="small">
                                                    Period:
                                                    {{ formatDate(item.second_tenancy.start_date) }}
                                                    to
                                                    {{ formatDate(item.second_tenancy.end_date) || 'Ongoing' }}
                                                </div>

                                                <div class="small">
                                                    Rent: {{ money(item.second_tenancy.monthly_rent) }}
                                                </div>

                                                <div class="small">
                                                    Deposit: {{ money(item.second_tenancy.deposit) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <label class="form-label">
                                            Select the canonical tenancy to retain
                                        </label>

                                        <select
                                            class="form-select"
                                            v-model="reconciliationChoices[item.first_tenancy.id + '-' + item.second_tenancy.id]"
                                        >
                                            <option value="">Choose the tenancy to retain</option>

                                            <option :value="String(item.first_tenancy.id)">
                                                Retain tenancy #{{ item.first_tenancy.id }}
                                            </option>

                                            <option :value="String(item.second_tenancy.id)">
                                                Retain tenancy #{{ item.second_tenancy.id }}
                                            </option>
                                        </select>
                                    </div>

                                    <div class="mt-3 d-flex justify-content-end">
                                        <button
                                            class="btn btn-warning"
                                            :disabled="
                                                !reconciliationChoices[item.first_tenancy.id + '-' + item.second_tenancy.id]
                                                || isReconciling
                                                || isSavingStatement
                                                || isSavingTenancy
                                            "
                                            @click="reconcileCandidate(item)"
                                        >
                                            <span
                                                v-if="isReconciling"
                                                class="spinner-border spinner-border-sm me-1"
                                            ></span>
                                            Reconcile This Pair
                                        </button>
                                    </div>
                                </div>

                                <div
                                    v-if="!duplicateCandidateCount"
                                    class="alert alert-success mb-0"
                                >
                                    No potential duplicate tenancy pairs remain.
                                </div>
                            </div>
                        </div>

                        <!-- OCCUPANCY CONFLICTS -->
                        <div
                            v-if="occupancyConflictCount"
                            class="alert alert-danger mb-4"
                        >
                            <h6>
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Overlapping Occupancy Conflicts ({{ occupancyConflictCount }})
                            </h6>

                            <p>
                                These tenancy periods overlap but are not identical.
                                They cannot be automatically reconciled as duplicates.
                                Investigate and correct the underlying tenancy records.
                            </p>

                            <ul class="mb-0">
                                <li
                                    v-for="(item, index) in review.tenancy_analysis.occupancy_conflicts"
                                    :key="'conflict-' + index"
                                >
                                    {{ item.message }}
                                </li>
                            </ul>
                        </div>

                        <!-- DATA ISSUES -->
                        <div
                            v-if="tenancyDataIssueCount"
                            class="alert alert-info mb-4"
                        >
                            <h6>
                                <i class="bi bi-info-circle me-1"></i>
                                Tenancy Data Issues ({{ tenancyDataIssueCount }})
                            </h6>

                            <p>
                                These records have inconsistent tenancy status and end-date information.
                            </p>

                            <ul class="mb-0">
                                <li
                                    v-for="(item, index) in review.tenancy_analysis.data_issues"
                                    :key="'issue-' + index"
                                >
                                    {{ item.message }}
                                </li>
                            </ul>
                        </div>

                        <!-- NO ISSUES -->
                        <div
                            v-if="review.tenancy_analysis && !hasTenancyIssues"
                            class="alert alert-success"
                        >
                            <i class="bi bi-check-circle me-1"></i>
                            No unresolved tenancy overlaps, duplicate candidates or data inconsistencies detected.
                        </div>

                        <!-- ANALYSIS UNAVAILABLE -->
                        <div
                            v-else-if="!review.tenancy_analysis"
                            class="alert alert-warning"
                        >
                            Tenancy analysis is unavailable. Consolidation is blocked.
                            Reload the page or check the review endpoint.
                        </div>

                        <!-- CONSOLIDATION PREVIEW -->
                        <div class="card border mb-4">
                            <div class="card-body">
                                <h6>
                                    <i class="bi bi-arrow-left-right me-1"></i>
                                    Consolidation Preview
                                </h6>

                                <p class="text-muted">
                                    The following changes will be applied when consolidation is executed.
                                </p>

                                <table class="table table-sm">
                                    <tbody>
                                        <tr>
                                            <td>Master tenant profile</td>
                                            <td class="text-end fw-bold">#{{ masterTenantId }}</td>
                                        </tr>

                                        <tr>
                                            <td>Profiles to absorb</td>
                                            <td class="text-end">{{ duplicateProfiles.length }}</td>
                                        </tr>

                                        <tr>
                                            <td>Tenancy records to reassign</td>
                                            <td class="text-end">{{ duplicateTenancyCount }}</td>
                                        </tr>

                                        <tr>
                                            <td>Statements to reassign</td>
                                            <td class="text-end">{{ duplicateStatementCount }}</td>
                                        </tr>

                                        <tr>
                                            <td>Unlinked statements to preserve</td>
                                            <td class="text-end">{{ duplicateUnlinkedCount }}</td>
                                        </tr>

                                        <tr>
                                            <td>Potential duplicate tenancies</td>
                                            <td class="text-end">{{ duplicateCandidateCount }}</td>
                                        </tr>

                                        <tr>
                                            <td>Occupancy overlaps</td>
                                            <td class="text-end">{{ occupancyConflictCount }}</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <div class="alert alert-warning mb-0">
                                    <strong>Important:</strong>

                                    <ul class="mb-0 mt-2">
                                        <li>The master tenant profile will be retained.</li>
                                        <li>Duplicate tenant profiles will be retained for audit purposes.</li>
                                        <li>Tenancy history will not be deleted.</li>
                                        <li>Statement amounts, payments, balances and references will be preserved.</li>
                                        <li>Unlinked statements will remain unlinked unless explicitly linked above.</li>
                                        <li>Only explicitly reconciled duplicate tenancies will be marked as superseded.</li>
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

                                <i v-else class="bi bi-arrow-left-right me-1"></i>

                                {{
                                    isConsolidating
                                        ? 'Consolidating...'
                                        : 'Execute Consolidation'
                                }}
                            </button>
                        </div>

                        <!-- EXECUTION BLOCK REASON -->
                        <div
                            v-if="!canConsolidate"
                            class="text-danger small mt-2 text-end"
                        >
                            <template v-if="!review.tenancy_analysis">
                                Tenancy analysis is unavailable. Consolidation is blocked.
                            </template>

                            <template v-else-if="duplicateCandidateCount">
                                Reconcile all potential duplicate tenancies first.
                            </template>

                            <template v-else-if="occupancyConflictCount">
                                Resolve all overlapping occupancy conflicts first.
                            </template>

                            <template v-else-if="tenancyDataIssueCount">
                                Resolve tenancy data inconsistencies first.
                            </template>

                            <template v-else-if="!masterProfile || !duplicateProfiles.length">
                                Check the selected tenant profiles.
                            </template>

                            <template v-else-if="isSavingStatement || isSavingTenancy">
                                Finish the current correction before consolidating.
                            </template>

                            <template v-else>
                                Consolidation cannot proceed with the current selection.
                            </template>
                        </div>

                    </template>
                </div>
            </div>
        </section>

        <!-- TENANCY EDITOR MODAL -->
        <div
            v-if="showTenancyEditor"
            class="harmonisation-modal-backdrop"
            @click.self="closeTenancyEditor"
        >
            <div class="harmonisation-modal">

                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                    <div>
                        <h5 class="mb-1">Edit Tenancy #{{ editForm.id }}</h5>
                        <small class="text-muted">
                            Correct the historical tenancy information.
                        </small>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        :disabled="isSavingTenancy"
                        @click="closeTenancyEditor"
                    ></button>
                </div>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-1"></i>
                    Changes are recorded in the harmonisation audit log.
                    Existing financial statements and their amounts will not be modified.
                </div>

                <form @submit.prevent="saveTenancy">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Start Date</label>
                            <input
                                v-model="editForm.start_date"
                                type="date"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">End Date</label>
                            <input
                                v-model="editForm.end_date"
                                type="date"
                                class="form-control"
                                :disabled="Number(editForm.status) === 1"
                                :required="Number(editForm.status) === 0"
                            >
                            <small class="text-muted">
                                Leave empty for an active tenancy.
                            </small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Monthly Rent (KSh)</label>
                            <input
                                v-model="editForm.monthly_rent"
                                type="number"
                                class="form-control"
                                min="0"
                                step="0.01"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Deposit (KSh)</label>
                            <input
                                v-model="editForm.deposit"
                                type="number"
                                class="form-control"
                                min="0"
                                step="0.01"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tenancy Status</label>
                            <select
                                v-model="editForm.status"
                                class="form-select"
                                required
                            >
                                <option value="1">Active</option>
                                <option value="0">Closed</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">
                                Reason for Correction <span class="text-danger">*</span>
                            </label>

                            <textarea
                                v-model="editForm.reason"
                                class="form-control"
                                rows="3"
                                maxlength="2000"
                                minlength="5"
                                placeholder="Explain why this tenancy record needs correction..."
                                required
                            ></textarea>

                            <small class="text-muted">
                                Minimum 5 characters. This will be saved in the audit log.
                            </small>
                        </div>
                    </div>

                    <div class="alert alert-warning mt-3 mb-0">
                        <strong>Review before saving:</strong>
                        Correcting dates or status may change the occupancy conflict analysis.
                        The page will refresh the review after saving.
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            :disabled="isSavingTenancy"
                            @click="closeTenancyEditor"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="btn btn-primary"
                            :disabled="!canSaveTenancy"
                        >
                            <span
                                v-if="isSavingTenancy"
                                class="spinner-border spinner-border-sm me-1"
                            ></span>

                            {{ isSavingTenancy ? 'Saving...' : 'Save Corrections' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- STATEMENT LINK EDITOR MODAL -->
        <div
            v-if="showStatementEditor"
            class="harmonisation-modal-backdrop"
            @click.self="closeStatementEditor"
        >
            <div class="harmonisation-modal">

                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                    <div>
                        <h5 class="mb-1">{{ statementActionTitle }}</h5>

                        <small class="text-muted">
                            Statement #{{ statementForm.id }}
                            — {{ statementForm.ref_no || 'No reference' }}
                        </small>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        :disabled="isSavingStatement"
                        @click="closeStatementEditor"
                    ></button>
                </div>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-1"></i>
                    This action changes only the tenancy association.
                    Statement amounts, payments, balances, billing details and references will remain unchanged.
                </div>

                <div class="border rounded p-3 mb-3">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <small class="text-muted">Total</small>
                            <div class="fw-bold">{{ money(statementForm.total) }}</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Paid</small>
                            <div class="fw-bold text-success">{{ money(statementForm.paid) }}</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Balance</small>
                            <div class="fw-bold text-danger">{{ money(statementForm.balance) }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Rent Month</small>
                            <div>{{ statementForm.rent_month || 'N/A' }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Current Tenancy</small>
                            <div>
                                {{ statementForm.current_tenancy_id
                                    ? `#${statementForm.current_tenancy_id}`
                                    : 'Unlinked'
                                }}
                            </div>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="saveStatementLink">

                    <div
                        v-if="statementForm.action !== 'unlink'"
                        class="mb-3"
                    >
                        <label class="form-label">
                            Select Tenancy <span class="text-danger">*</span>
                        </label>

                        <select
                            v-model="statementForm.tenancy_id"
                            class="form-select"
                            required
                        >
                            <option value="">Choose a tenancy</option>

                            <option
                                v-for="tenancy in statementEligibleTenancies"
                                :key="tenancy.id"
                                :value="String(tenancy.id)"
                            >
                                #{{ tenancy.id }}
                                — {{ tenancy.property?.name || 'Unknown Property' }}
                                — Unit {{ tenancy.unit?.unit_number || 'N/A' }}
                                — {{ formatDate(tenancy.start_date) }}
                                to {{ formatDate(tenancy.end_date) || 'Ongoing' }}
                            </option>
                        </select>

                        <small class="text-muted">
                            Only canonical tenancy records are available.
                            Superseded records cannot receive statement links.
                        </small>
                    </div>

                    <div v-else class="alert alert-warning">
                        You are about to remove the tenancy association from
                        statement #{{ statementForm.id }}.
                        The statement itself will not be deleted.
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Reason for Action <span class="text-danger">*</span>
                        </label>

                        <textarea
                            v-model="statementForm.reason"
                            class="form-control"
                            rows="3"
                            minlength="5"
                            maxlength="2000"
                            required
                            placeholder="Explain why this statement is being linked, changed or unlinked..."
                        ></textarea>

                        <small class="text-muted">
                            Minimum 5 characters. This reason will be saved in the audit log.
                        </small>
                    </div>

                    <div class="alert alert-warning">
                        <strong>Please verify:</strong>
                        Ensure the selected tenancy is the correct tenancy for this statement.
                        The original financial values will be retained.
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            :disabled="isSavingStatement"
                            @click="closeStatementEditor"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="btn"
                            :class="statementForm.action === 'unlink' ? 'btn-danger' : 'btn-success'"
                            :disabled="!canSaveStatement"
                        >
                            <span
                                v-if="isSavingStatement"
                                class="spinner-border spinner-border-sm me-1"
                            ></span>

                            {{ isSavingStatement ? 'Saving...' : statementActionButton }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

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
            isReconciling: false,
            isSavingTenancy: false,
            isSavingStatement: false,

            error: null,
            review: null,

            tenantIds: [],
            masterTenantId: null,

            reconciliationChoices: {},

            showTenancyEditor: false,
            showStatementEditor: false,

            editForm: {
                id: null,
                start_date: "",
                end_date: "",
                monthly_rent: 0,
                deposit: 0,
                status: "1",
                reason: ""
            },

            statementForm: {
                id: null,
                ref_no: "",
                total: 0,
                paid: 0,
                balance: 0,
                rent_month: "",
                current_tenancy_id: null,
                tenancy_id: "",
                action: "link",
                reason: ""
            }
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

        duplicateCandidateCount() {
            return (
                this.review?.tenancy_analysis?.duplicate_candidates || []
            ).length;
        },

        occupancyConflictCount() {
            return (
                this.review?.tenancy_analysis?.occupancy_conflicts || []
            ).length;
        },

        tenancyDataIssueCount() {
            return (
                this.review?.tenancy_analysis?.data_issues || []
            ).length;
        },

        hasTenancyIssues() {
            return Boolean(
                this.duplicateCandidateCount ||
                this.occupancyConflictCount ||
                this.tenancyDataIssueCount
            );
        },

        statementEligibleTenancies() {
            if (!this.review) return [];

            return this.review.profiles
                .flatMap(profile => profile.tenancies || [])
                .filter(tenancy => !tenancy.superseded_by_tenancy_id)
                .sort((a, b) => Number(b.id) - Number(a.id));
        },

        statementActionTitle() {
            const titles = {
                link: "Link Statement to Tenancy",
                change: "Change Statement Tenancy",
                unlink: "Unlink Statement"
            };

            return titles[this.statementForm.action] || "Statement Reconciliation";
        },

        statementActionButton() {
            const labels = {
                link: "Link Statement",
                change: "Update Link",
                unlink: "Unlink Statement"
            };

            return labels[this.statementForm.action] || "Save";
        },

        canSaveStatement() {
            const form = this.statementForm;

            if (
                !form.id ||
                !form.reason ||
                form.reason.trim().length < 5 ||
                this.isSavingStatement ||
                this.isSavingTenancy ||
                this.isConsolidating ||
                this.isReconciling
            ) {
                return false;
            }

            if (form.action !== "unlink") {
                return this.statementEligibleTenancies.some(
                    tenancy => Number(tenancy.id) === Number(form.tenancy_id)
                );
            }

            return true;
        },

        canSaveTenancy() {
            const form = this.editForm;

            if (
                !form.id ||
                !form.start_date ||
                !form.reason ||
                form.reason.trim().length < 5 ||
                form.monthly_rent === "" ||
                form.deposit === "" ||
                Number(form.monthly_rent) < 0 ||
                Number(form.deposit) < 0 ||
                this.isSavingTenancy
            ) {
                return false;
            }

            if (
                Number(form.status) === 0 &&
                !form.end_date
            ) {
                return false;
            }

            if (
                Number(form.status) === 1 &&
                form.end_date
            ) {
                return false;
            }

            if (
                form.end_date &&
                form.end_date < form.start_date
            ) {
                return false;
            }

            return true;
        },

        canConsolidate() {
            const analysis = this.review?.tenancy_analysis;

            return Boolean(
                this.review &&
                analysis &&
                Array.isArray(analysis.duplicate_candidates) &&
                Array.isArray(analysis.occupancy_conflicts) &&
                Array.isArray(analysis.data_issues) &&
                this.masterProfile &&
                this.duplicateProfiles.length > 0 &&
                analysis.duplicate_candidates.length === 0 &&
                analysis.occupancy_conflicts.length === 0 &&
                analysis.data_issues.length === 0 &&
                !(this.review.unit_conflicts || []).length &&
                !this.loading &&
                !this.isConsolidating &&
                !this.isReconciling &&
                !this.isSavingTenancy &&
                !this.isSavingStatement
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

                this.review = null;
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

                const data = response.data;

                if (
                    !data ||
                    !Array.isArray(data.profiles) ||
                    !data.summary ||
                    !data.tenancy_analysis
                ) {
                    throw new Error(
                        "The review endpoint returned an incomplete response. Consolidation is blocked."
                    );
                }

                this.review = data;
                this.reconciliationChoices = {};

            } catch (error) {
                console.error("Harmonisation review error:", error);

                this.review = null;

                this.error =
                    error.response?.data?.message ||
                    error.message ||
                    "Unable to load the tenant harmonisation review.";

            } finally {
                this.loading = false;
            }
        },

        openTenancyEditor(tenancy) {
            if (
                tenancy.superseded_by_tenancy_id ||
                this.isSavingTenancy ||
                this.isSavingStatement ||
                this.isConsolidating ||
                this.isReconciling
            ) {
                return;
            }

            this.editForm = {
                id: tenancy.id,
                start_date: this.toDateInput(tenancy.start_date),
                end_date: this.toDateInput(tenancy.end_date),
                monthly_rent: Number(tenancy.monthly_rent || 0),
                deposit: Number(tenancy.deposit || 0),
                status: String(tenancy.status),
                reason: ""
            };

            this.showTenancyEditor = true;
        },

        closeTenancyEditor() {
            if (this.isSavingTenancy) return;

            this.showTenancyEditor = false;

            this.editForm = {
                id: null,
                start_date: "",
                end_date: "",
                monthly_rent: 0,
                deposit: 0,
                status: "1",
                reason: ""
            };
        },

        toDateInput(value) {
            if (!value) return "";

            const date = new Date(value);

            if (Number.isNaN(date.getTime())) {
                return String(value).substring(0, 10);
            }

            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, "0");
            const day = String(date.getDate()).padStart(2, "0");

            return `${year}-${month}-${day}`;
        },

        formatDate(value) {
            if (!value) return null;

            const dateValue = this.toDateInput(value);

            if (!dateValue) return "N/A";

            const parts = dateValue.split("-");

            if (parts.length !== 3) return dateValue;

            return `${parts[2]}/${parts[1]}/${parts[0]}`;
        },

        async saveTenancy() {
            if (!this.canSaveTenancy) return;

            const tenancyId = this.editForm.id;

            const confirmation = await Swal.fire({
                title: "Save Tenancy Corrections?",
                html: `
                    <div class="text-start">
                        <p>
                            You are updating tenancy
                            <strong>#${tenancyId}</strong>.
                        </p>
                        <p>
                            The changes will be recorded in the audit log.
                        </p>
                        <p class="text-warning">
                            Existing financial statements and payment records
                            will not be changed.
                        </p>
                    </div>
                `,
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Save Corrections",
                cancelButtonText: "Go Back",
                confirmButtonColor: "#198754",
                reverseButtons: true
            });

            if (!confirmation.isConfirmed) return;

            this.isSavingTenancy = true;

            try {
                const payload = {
                    tenant_ids: this.tenantIds,
                    start_date: this.editForm.start_date,
                    end_date: Number(this.editForm.status) === 1
                        ? null
                        : this.editForm.end_date,
                    monthly_rent: Number(this.editForm.monthly_rent),
                    deposit: Number(this.editForm.deposit),
                    status: Number(this.editForm.status),
                    reason: this.editForm.reason.trim()
                };

                const response = await axios.put(
                    `/api/tenant-harmonisation/tenancies/${tenancyId}`,
                    payload
                );

                this.showTenancyEditor = false;

                await Swal.fire({
                    icon: "success",
                    title: "Tenancy Updated",
                    text: response.data?.message ||
                        `Tenancy #${tenancyId} was updated successfully.`,
                    confirmButtonColor: "#198754"
                });

                await this.loadReview();

            } catch (error) {
                console.error("Tenancy update error:", error);

                const validationErrors = error.response?.data?.errors;

                let message =
                    error.response?.data?.message ||
                    "Unable to update this tenancy.";

                if (validationErrors) {
                    message = Object.values(validationErrors)
                        .flat()
                        .join("\n");
                }

                await Swal.fire({
                    icon: "error",
                    title: "Update Failed",
                    text: message,
                    confirmButtonColor: "#dc3545"
                });

            } finally {
                this.isSavingTenancy = false;
            }
        },

        openStatementEditor(statement, action = "link") {
            if (
                this.isSavingStatement ||
                this.isSavingTenancy ||
                this.isConsolidating ||
                this.isReconciling
            ) {
                return;
            }

            if (!["link", "change", "unlink"].includes(action)) {
                return;
            }

            this.statementForm = {
                id: statement.id,
                ref_no: statement.ref_no || "",
                total: Number(statement.total || 0),
                paid: Number(statement.paid || 0),
                balance: Number(statement.balance || 0),
                rent_month: statement.rent_month || "",
                current_tenancy_id: statement.pms_tenancy_id || null,
                tenancy_id: statement.pms_tenancy_id
                    ? String(statement.pms_tenancy_id)
                    : "",
                action,
                reason: ""
            };

            this.showStatementEditor = true;
        },

        closeStatementEditor() {
            if (this.isSavingStatement) return;

            this.showStatementEditor = false;

            this.statementForm = {
                id: null,
                ref_no: "",
                total: 0,
                paid: 0,
                balance: 0,
                rent_month: "",
                current_tenancy_id: null,
                tenancy_id: "",
                action: "link",
                reason: ""
            };
        },

        async saveStatementLink() {
            if (!this.canSaveStatement) return;

            const form = this.statementForm;
            const statementId = form.id;

            const selectedTenancyId = form.action === "unlink"
                ? null
                : Number(form.tenancy_id);

            const actionDescription = {
                link: "link this statement to the selected tenancy",
                change: "change this statement's tenancy association",
                unlink: "remove this statement's tenancy association"
            };

            const confirmation = await Swal.fire({
                title: "Confirm Statement Reconciliation?",
                html: `
                    <div class="text-start">
                        <p>
                            You are about to
                            <strong>${actionDescription[form.action]}</strong>.
                        </p>

                        <p>
                            <strong>Statement:</strong> #${statementId}
                        </p>

                        <p>
                            <strong>Current tenancy:</strong>
                            ${form.current_tenancy_id
                                ? `#${form.current_tenancy_id}`
                                : "Unlinked"
                            }
                        </p>

                        <p>
                            <strong>New tenancy:</strong>
                            ${selectedTenancyId
                                ? `#${selectedTenancyId}`
                                : "Unlinked"
                            }
                        </p>

                        <p class="text-danger">
                            Financial values and payment history must remain unchanged.
                        </p>
                    </div>
                `,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Confirm Action",
                cancelButtonText: "Go Back",
                confirmButtonColor: form.action === "unlink"
                    ? "#dc3545"
                    : "#198754",
                reverseButtons: true
            });

            if (!confirmation.isConfirmed) return;

            this.isSavingStatement = true;

            try {
                const response = await axios.put(
                    `/api/tenant-harmonisation/statements/${statementId}/link`,
                    {
                        tenant_ids: this.tenantIds,
                        tenancy_id: selectedTenancyId,
                        reason: form.reason.trim()
                    }
                );

                this.showStatementEditor = false;

                await Swal.fire({
                    icon: "success",
                    title: "Statement Updated",
                    text: response.data?.message ||
                        "The statement tenancy association was updated successfully.",
                    confirmButtonColor: "#198754"
                });

                await this.loadReview();

            } catch (error) {
                console.error("Statement reconciliation error:", error);

                const validationErrors = error.response?.data?.errors;

                let message =
                    error.response?.data?.message ||
                    "Unable to update the statement tenancy association.";

                if (validationErrors) {
                    message = Object.values(validationErrors)
                        .flat()
                        .join("\n");
                }

                await Swal.fire({
                    icon: "error",
                    title: "Statement Update Failed",
                    text: message,
                    confirmButtonColor: "#dc3545"
                });

            } finally {
                this.isSavingStatement = false;
            }
        },

        async reconcileCandidate(item) {
            if (
                this.isReconciling ||
                this.isConsolidating ||
                this.isSavingTenancy ||
                this.isSavingStatement
            ) {
                return;
            }

            const choiceKey =
                `${item.first_tenancy.id}-${item.second_tenancy.id}`;

            const selectedId = Number(
                this.reconciliationChoices[choiceKey]
            );

            const firstId = Number(item.first_tenancy.id);
            const secondId = Number(item.second_tenancy.id);

            if (![firstId, secondId].includes(selectedId)) {
                await Swal.fire({
                    icon: "warning",
                    title: "Choose a canonical tenancy",
                    text: "Select which tenancy record should be retained."
                });

                return;
            }

            const duplicateId = selectedId === firstId
                ? secondId
                : firstId;

            const canonicalId = selectedId;

            const confirmation = await Swal.fire({
                title: "Confirm Tenancy Reconciliation?",
                html: `
                    <div class="text-start">
                        <p>
                            Tenancy <strong>#${duplicateId}</strong>
                            will be marked as superseded by
                            tenancy <strong>#${canonicalId}</strong>.
                        </p>
                        <p>
                            The duplicate record will remain in the database
                            for historical and audit purposes.
                        </p>
                        <p class="text-danger">
                            This decision should only be made after confirming
                            that both records represent the same occupancy.
                        </p>
                    </div>
                `,
                input: "textarea",
                inputLabel: "Reason for reconciliation",
                inputPlaceholder: "Explain why these records represent the same tenancy...",
                inputAttributes: {
                    maxlength: 2000
                },
                inputValidator: value => {
                    if (!value || value.trim().length < 5) {
                        return "Please provide a reason of at least 5 characters.";
                    }

                    return null;
                },
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Reconcile Tenancies",
                cancelButtonText: "Cancel",
                confirmButtonColor: "#d39e00",
                reverseButtons: true
            });

            if (!confirmation.isConfirmed) return;

            this.isReconciling = true;
            this.error = null;

            try {
                const response = await axios.post(
                    "/api/tenant-harmonisation/reconcile-tenancies",
                    {
                        tenant_ids: this.tenantIds,
                        master_tenant_id: this.masterTenantId,
                        duplicate_tenancy_id: duplicateId,
                        canonical_tenancy_id: canonicalId,
                        reason: confirmation.value.trim()
                    }
                );

                await Swal.fire({
                    icon: "success",
                    title: "Tenancies Reconciled",
                    text: response.data?.message ||
                        "The duplicate tenancy has been successfully reconciled.",
                    confirmButtonColor: "#198754"
                });

                await this.loadReview();

            } catch (error) {
                console.error("Tenancy reconciliation error:", error);

                const message =
                    error.response?.data?.message ||
                    error.response?.data?.errors?.duplicate_tenancy_id?.[0] ||
                    "Tenancy reconciliation failed.";

                await Swal.fire({
                    icon: "error",
                    title: "Reconciliation Failed",
                    text: message,
                    confirmButtonColor: "#dc3545"
                });

            } finally {
                this.isReconciling = false;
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

            const duplicateNames = this.duplicateProfiles.map(profile => {
                const name = [
                    profile.first_name,
                    profile.middle_name,
                    profile.last_name
                ]
                    .filter(Boolean)
                    .join(" ");

                return `${name} (#${profile.id})`;
            });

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
                            Statement amounts, payments and balances will be preserved.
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
                    text: response.data?.message ||
                        "Tenant profiles have been successfully consolidated.",
                    confirmButtonColor: "#198754"
                });

                await this.loadReview();

            } catch (error) {
                console.error("Tenant consolidation error:", error);

                const message =
                    error.response?.data?.message ||
                    "Tenant consolidation failed. Please review the records and try again.";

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

<style scoped>
.harmonisation-modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 1060;
    background: rgba(0, 0, 0, 0.55);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    overflow-y: auto;
}

.harmonisation-modal {
    background: #fff;
    width: 100%;
    max-width: 650px;
    max-height: 90vh;
    overflow-y: auto;
    border-radius: 8px;
    padding: 24px;
    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.2);
}

@media (max-width: 576px) {
    .harmonisation-modal {
        padding: 16px;
    }
}
</style>
