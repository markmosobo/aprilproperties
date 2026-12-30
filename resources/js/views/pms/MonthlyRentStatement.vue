
<template>
  <TheMaster>
    <section class="section dashboard">
      <div class="row">
        <div class="col-12">
          <div class="card top-selling overflow-auto">
            <div class="card-body">

              <h5 class="card-title">
                <!-- Monthly Rent Statement
                <span>| Portfolio Financial Report</span> -->
              </h5>

              <!-- REPORT FILTERS -->
              <div class="row mb-3 align-items-end">

                <div class="col-md-3 mb-2">
                  <label class="form-label">From Month</label>
                  <input
                    type="month"
                    class="form-control"
                    v-model="fromMonth"
                  >
                </div>

                <div class="col-md-3 mb-2">
                  <label class="form-label">To Month</label>
                  <input
                    type="month"
                    class="form-control"
                    v-model="toMonth"
                  >
                </div>

                <div class="col-md-3 mb-2">
                  <label class="form-label">Property</label>
                  <select
                    class="form-select"
                    v-model="propertyId"
                  >
                    <option value="all">All Properties</option>
                    <option
                      v-for="property in availableProperties"
                      :key="property.id"
                      :value="String(property.id)"
                    >
                      {{ property.name }}
                    </option>
                  </select>
                </div>

                <div class="col-md-3 mb-2">
                  <button
                    class="btn btn-primary w-100"
                    style="background-color: darkgreen; border-color: darkgreen;"
                    @click="getMonthlyRentStatement"
                    :disabled="loading"
                  >
                    <i class="bi bi-search"></i>
                    {{ loading ? 'Generating...' : 'Generate Report' }}
                  </button>
                </div>

              </div>

              <!-- QUICK PERIODS -->
              <div class="d-flex flex-wrap gap-2 mb-4">
                <button
                  class="btn btn-sm btn-outline-success"
                  @click="setQuickRange('this-month')"
                >
                  This Month
                </button>

                <button
                  class="btn btn-sm btn-outline-success"
                  @click="setQuickRange('last-month')"
                >
                  Last Month
                </button>

                <button
                  class="btn btn-sm btn-outline-success"
                  @click="setQuickRange('3-months')"
                >
                  Last 3 Months
                </button>

                <button
                  class="btn btn-sm btn-outline-success"
                  @click="setQuickRange('6-months')"
                >
                  Last 6 Months
                </button>

                <button
                  class="btn btn-sm btn-outline-success"
                  @click="setQuickRange('ytd')"
                >
                  Year to Date
                </button>

                <button
                  class="btn btn-sm btn-outline-success"
                  @click="setQuickRange('full-year')"
                >
                  Full Year
                </button>
              </div>

              <!-- REPORT PERIOD -->
              <div class="alert alert-light border mb-4">
                <i class="bi bi-calendar-range"></i>
                <strong> Reporting Period:</strong>
                {{ formattedReportMonth }}

                <span v-if="propertyId !== 'all'">
                  | <strong>Property:</strong>
                  {{ selectedPropertyName }}
                </span>

                <span v-else>
                  | <strong>Property:</strong> All Properties
                </span>
              </div>

              <!-- SUMMARY CARDS -->
              <div class="row">

                <div class="col-md-3 mb-3">
                  <div class="card info-card">
                    <div class="card-body">
                      <h5 class="card-title">Total Due</h5>
                      <h4>KES {{ formatNumber(summary.total_due) }}</h4>
                    </div>
                  </div>
                </div>

                <div class="col-md-3 mb-3">
                  <div class="card info-card">
                    <div class="card-body">
                      <h5 class="card-title">Total Collected</h5>
                      <h4 class="text-success">
                        KES {{ formatNumber(summary.total_paid) }}
                      </h4>
                    </div>
                  </div>
                </div>

                <div class="col-md-3 mb-3">
                  <div class="card info-card">
                    <div class="card-body">
                      <h5 class="card-title">Outstanding Balance</h5>
                      <h4 class="text-danger">
                        KES {{ formatNumber(summary.total_balance) }}
                      </h4>
                    </div>
                  </div>
                </div>

                <div class="col-md-3 mb-3">
                  <div class="card info-card">
                    <div class="card-body">
                      <h5 class="card-title">Properties</h5>
                      <h4>{{ summary.properties_count }}</h4>
                    </div>
                  </div>
                </div>

              </div>

              <!-- ADDITIONAL SUMMARY -->
              <div class="row mb-3">

                <div class="col-md-3">
                  <div class="border rounded p-3 mb-2">
                    <small class="text-muted">Rent Billed</small>
                    <h6>KES {{ formatNumber(summary.total_rent) }}</h6>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="border rounded p-3 mb-2">
                    <small class="text-muted">Management Commission</small>
                    <h6>KES {{ formatNumber(summary.total_commission) }}</h6>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="border rounded p-3 mb-2">
                    <small class="text-muted">Deposits</small>
                    <h6>KES {{ formatNumber(summary.total_deposits) }}</h6>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="border rounded p-3 mb-2">
                    <small class="text-muted">Statements</small>
                    <h6>{{ summary.statements_count }}</h6>
                  </div>
                </div>

              </div>

              <!-- PROPERTY BREAKDOWN -->
              <h5 class="card-title mt-3">
                Property Financial Breakdown
              </h5>

              <div class="table-responsive">
                <table class="table table-borderless table-hover">
                  <thead>
                    <tr>
                      <th>Property</th>
                      <th class="text-end">Due</th>
                      <th class="text-end">Rent</th>
                      <th class="text-end">Commission</th>
                      <th class="text-end">Arrears</th>
                      <th class="text-end">Overpayments</th>
                      <th class="text-end">Collected</th>
                      <th class="text-end">Balance</th>
                      <th class="text-center">Action</th>
                    </tr>
                  </thead>

                  <tbody>
                    <tr
                      v-for="item in properties"
                      :key="item.property?.id"
                    >
                      <td>
                        <strong>
                          {{ item.property?.name ?? 'Unknown Property' }}
                        </strong>
                        <small class="d-block text-muted">
                          {{ item.months_count }} reporting month(s)
                        </small>
                      </td>

                      <td class="text-end">
                        {{ formatNumber(item.total_due) }}
                      </td>

                      <td class="text-end">
                        {{ formatNumber(item.total_rent) }}
                      </td>

                      <td class="text-end">
                        {{ formatNumber(item.commission_amount) }}
                        <small
                          class="d-block text-muted"
                          v-if="item.commission_type === 'percentage'"
                        >
                          {{ item.commission_rate }}%
                        </small>
                        <small
                          class="d-block text-muted"
                          v-else-if="item.commission_type === 'fixed'"
                        >
                          Fixed/month
                        </small>
                        <small v-else class="d-block text-muted">
                          None
                        </small>
                      </td>

                      <td class="text-end">
                        {{ formatNumber(item.previous_arrears) }}
                      </td>

                      <td class="text-end">
                        {{ formatNumber(item.overpayments) }}
                      </td>

                      <td class="text-end text-success">
                        {{ formatNumber(item.total_paid) }}
                      </td>

                      <td class="text-end text-danger">
                        {{ formatNumber(item.total_balance) }}
                      </td>

                      <td class="text-center">
                        <button
                          class="btn btn-sm btn-outline-success"
                          @click="toggleProperty(item.property?.id)"
                        >
                          <i
                            :class="expandedProperty === item.property?.id
                              ? 'bi bi-eye-slash'
                              : 'bi bi-eye'"
                          ></i>

                          {{ expandedProperty === item.property?.id
                            ? 'Hide'
                            : 'View' }}
                        </button>
                      </td>
                    </tr>

                    <tr v-if="properties.length === 0 && !loading">
                      <td colspan="9" class="text-center text-muted py-4">
                        No statements found for the selected reporting period.
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- PROPERTY DETAILS -->
              <div
                v-for="item in properties"
                :key="'details-' + item.property?.id"
              >
                <div
                  v-if="expandedProperty === item.property?.id"
                  class="card mt-3 mb-4"
                >
                  <div class="card-body">

                    <div
                      class="d-flex justify-content-between align-items-center flex-wrap mb-3"
                    >
                      <div>
                        <h5 class="card-title mb-1">
                          {{ item.property?.name ?? 'Unknown Property' }}
                        </h5>

                        <small class="text-muted">
                          {{ formattedReportMonth }}
                          — Tenant Financial Statements
                        </small>
                      </div>

<div class="d-flex flex-wrap gap-2">
  <button
    class="btn btn-success"
    @click="downloadPropertyPDF(item)"
    :disabled="!item.statements?.length"
  >
    <i class="bi bi-file-earmark-pdf"></i>
    Download Property PDF
  </button>

  <button
    class="btn btn-outline-success"
    @click="downloadPropertyExcel(item)"
    :disabled="!item.statements?.length"
  >
    <i class="bi bi-file-earmark-excel"></i>
    Download Property Excel
  </button>
</div>
                    </div>

                    <!-- PROPERTY SUMMARY -->
                    <div class="row mb-4">

                      <div class="col-md-3 mb-2">
                        <div class="border rounded p-3">
                          <small class="text-muted">Rent Billed</small>
                          <h6>
                            KES {{ formatNumber(item.total_rent) }}
                          </h6>
                        </div>
                      </div>

                      <div class="col-md-3 mb-2">
                        <div class="border rounded p-3">
                          <small class="text-muted">Commission</small>
                          <h6 class="text-primary">
                            KES {{ formatNumber(item.commission_amount) }}
                          </h6>
                          <small class="text-muted">
                            {{ commissionDescription(item) }}
                          </small>
                        </div>
                      </div>

                      <div class="col-md-3 mb-2">
                        <div class="border rounded p-3">
                          <small class="text-muted">Collected</small>
                          <h6 class="text-success">
                            KES {{ formatNumber(item.total_paid) }}
                          </h6>
                        </div>
                      </div>

                      <div class="col-md-3 mb-2">
                        <div class="border rounded p-3">
                          <small class="text-muted">Outstanding</small>
                          <h6 class="text-danger">
                            KES {{ formatNumber(item.total_balance) }}
                          </h6>
                        </div>
                      </div>

                    </div>

                    <!-- TENANT STATEMENTS -->
                    <div class="table-responsive">
                      <table class="table table-striped table-bordered">
                        <thead>
                          <tr>
                            <th>Rent Month</th>
                            <th>Hse/No</th>
                            <th>Tenant Name</th>
                            <th class="text-end">Due</th>
                            <th class="text-end">Rent</th>
                            <th class="text-end">Garbage</th>
                            <th class="text-end">Security</th>
                            <th class="text-end">Water</th>
                            <th class="text-end">Electricity</th>
                            <th class="text-end">Arrears</th>
                            <th class="text-end">Deposits</th>
                            <th class="text-end">Overpayment</th>
                            <th class="text-end">Paid</th>
                            <th class="text-end">Balance</th>
                            <th>Date</th>
                            <th>Status</th>
                          </tr>
                        </thead>

                        <tbody>
                          <tr
                            v-for="statement in item.statements"
                            :key="statement.id"
                          >
                            <td>{{ statement.rent_month }}</td>
                            <td>{{ statement.unit_number ?? 'N/A' }}</td>
                            <td>{{ statement.tenant_name ?? 'N/A' }}</td>

                            <td class="text-end">
                              {{ formatNumber(statement.due) }}
                            </td>

                            <td class="text-end">
                              {{ formatNumber(statement.rent) }}
                            </td>

                            <td class="text-end">
                              {{ formatNumber(statement.garbage) }}
                            </td>

                            <td class="text-end">
                              {{ formatNumber(statement.security) }}
                            </td>

                            <td class="text-end">
                              {{ formatNumber(statement.water) }}
                            </td>

                            <td class="text-end">
                              {{ formatNumber(statement.electricity) }}
                            </td>

                            <td class="text-end">
                              {{ formatNumber(statement.arrears) }}
                            </td>

                            <td class="text-end">
                              {{ formatNumber(statement.deposit) }}
                            </td>

                            <td class="text-end">
                              {{ formatNumber(statement.overpayment) }}
                            </td>

                            <td class="text-end text-success">
                              {{ formatNumber(statement.paid) }}
                            </td>

                            <td class="text-end text-danger">
                              {{ formatNumber(statement.balance) }}
                            </td>

                            <td>
                              {{
                                statement.date
                                  ? moment(statement.date).format('DD/MM/YYYY')
                                  : '—'
                              }}
                            </td>

                            <td>
                              <span
                                :class="Number(statement.status) === 1
                                  ? 'badge bg-success'
                                  : 'badge bg-warning text-dark'"
                              >
                                {{
                                  Number(statement.status) === 1
                                    ? 'Settled'
                                    : 'Outstanding'
                                }}
                              </span>
                            </td>
                          </tr>

                          <tr
                            v-if="!item.statements ||
                              item.statements.length === 0"
                          >
                            <td colspan="16" class="text-center">
                              No tenant statements available.
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>

                  </div>
                </div>
              </div>

              <!-- GENERATION INFORMATION -->
              <div
                v-if="generatedAt"
                class="text-muted text-end mt-3"
              >
                <small>
                  Report generated: {{ generatedAt }}
                </small>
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
import moment from "moment";

import jsPDF from "jspdf";
import autoTable from "jspdf-autotable";
import aprilLogo from "@/assets/img/april-logo.jpeg";
import * as XLSX from "xlsx";
export default {
  components: {
    TheMaster
  },

  data() {
    return {
      fromMonth: moment().format("YYYY-MM"),
      toMonth: moment().format("YYYY-MM"),

      propertyId: "all",

      availableProperties: [],
      properties: [],

      loading: false,
      expandedProperty: null,

      generatedAt: null,
      reconciliation: {},

      summary: {
        total_due: 0,
        total_charges: 0,
        total_rent: 0,
        total_garbage: 0,
        total_security: 0,
        total_water: 0,
        total_electricity: 0,
        previous_arrears: 0,
        overpayments: 0,
        total_deposits: 0,
        total_paid: 0,
        total_balance: 0,
        total_commission: 0,
        properties_count: 0,
        statements_count: 0,
        months_count: 0
      }
    };
  },

  computed: {
    moment() {
      return moment;
    },

    formattedReportMonth() {
      if (!this.fromMonth || !this.toMonth) {
        return "";
      }

      const from = moment(this.fromMonth, "YYYY-MM");
      const to = moment(this.toMonth, "YYYY-MM");

      if (!from.isValid() || !to.isValid()) {
        return "";
      }

      if (this.fromMonth === this.toMonth) {
        return from.format("MMMM YYYY");
      }

      return `${from.format("MMMM YYYY")} – ${to.format("MMMM YYYY")}`;
    },

    selectedPropertyName() {
      const property = this.availableProperties.find(
        item => String(item.id) === String(this.propertyId)
      );

      return property?.name || "Selected Property";
    }
  },

  methods: {
// --------------------------------------------------
// PROPERTY EXCEL GENERATION
// --------------------------------------------------

downloadPropertyExcel(property) {

  if (!property) return;

  const statements = property.statements || [];

  if (!statements.length) {
    Swal.fire(
      "No Data",
      "There are no tenant statements available for this property.",
      "warning"
    );
    return;
  }

  try {

    const propertyName =
      property.property?.name || "Unknown Property";

    const reportPeriod = this.formattedReportMonth;

    const generatedAt = this.generatedAt ||
      moment().format("DD MMM YYYY, hh:mm A");

    const workbook = XLSX.utils.book_new();

    // --------------------------------------------------
    // COMMON HELPERS
    // --------------------------------------------------

    const addWorksheet = (name, rows, columnWidths) => {

      const worksheet = XLSX.utils.aoa_to_sheet(rows);

      worksheet["!cols"] = columnWidths.map(width => ({
        wch: width
      }));

      XLSX.utils.book_append_sheet(
        workbook,
        worksheet,
        name
      );

      return worksheet;
    };

    const money = value => Number(value || 0);

    const sum = field => statements.reduce(
      (total, statement) =>
        total + money(statement[field]),
      0
    );

    // --------------------------------------------------
    // 1. PROPERTY FINANCIAL SUMMARY
    // --------------------------------------------------

    const summaryRows = [

      ["APRIL PROPERTIES LTD."],

      ["PROPERTY RENT STATEMENT"],

      ["Property", propertyName],

      ["Reporting Period", reportPeriod],

      ["Generated", generatedAt],

      [],

      ["PROPERTY FINANCIAL SUMMARY", "AMOUNT (KES)"],

      ["Rent Billed", money(property.total_rent)],

      ["Garbage Charges", money(property.total_garbage)],

      ["Security Charges", money(property.total_security)],

      ["Water Charges", money(property.total_water)],

      ["Electricity Charges", money(property.total_electricity)],

      ["Previous Arrears", money(property.previous_arrears)],

      ["Total Due", money(property.total_due)],

      ["Total Deposits", money(property.total_deposits)],

      ["Overpayments", money(property.overpayments)],

      ["Total Collections", money(property.total_paid)],

      ["Outstanding Balance", money(property.total_balance)],

      [],

      ["MANAGEMENT COMMISSION"],

      ["Commission Basis", this.commissionDescription(property)],

      ["Commission Type", property.commission_type || "none"],

      ["Commission Rate (%)", money(property.commission_rate)],

      ["Fixed Commission Per Month (KES)", money(property.fixed_commission)],

      ["Total Commission (KES)", money(property.commission_amount)]

    ];

    const summarySheet = addWorksheet(
      "Property Summary",
      summaryRows,
      [38, 28]
    );

    // Apply numeric formatting to financial amounts.
    for (let row = 7; row <= 18; row++) {

      const cell = summarySheet[`B${row}`];

      if (cell && typeof cell.v === "number") {
        cell.z = '#,##0.00';
      }
    }

    for (let row = 23; row <= 25; row++) {

      const cell = summarySheet[`B${row}`];

      if (cell && typeof cell.v === "number") {
        cell.z = '#,##0.00';
      }
    }

    // --------------------------------------------------
    // 2. TENANT STATEMENTS
    // --------------------------------------------------

    const tenantHeaders = [

      "Rent Month",
      "House / Unit No.",
      "Tenant Name",
      "Due (KES)",
      "Rent (KES)",
      "Garbage (KES)",
      "Security (KES)",
      "Water (KES)",
      "Electricity (KES)",
      "Arrears (KES)",
      "Deposits (KES)",
      "Overpayment (KES)",
      "Paid (KES)",
      "Balance (KES)",
      "Payment Date",
      "Status"

    ];

    const tenantRows = statements.map(statement => [

      statement.rent_month || "",

      statement.unit_number || "N/A",

      statement.tenant_name || "N/A",

      money(statement.due),

      money(statement.rent),

      money(statement.garbage),

      money(statement.security),

      money(statement.water),

      money(statement.electricity),

      money(statement.arrears),

      money(statement.deposit),

      money(statement.overpayment),

      money(statement.paid),

      money(statement.balance),

      statement.date
        ? moment(statement.date).format("DD/MM/YYYY")
        : "",

      Number(statement.status) === 1
        ? "Settled"
        : "Outstanding"

    ]);

    const tenantTotals = [

      "",

      "",

      "PROPERTY TOTAL",

      sum("due"),

      sum("rent"),

      sum("garbage"),

      sum("security"),

      sum("water"),

      sum("electricity"),

      sum("arrears"),

      sum("deposit"),

      sum("overpayment"),

      sum("paid"),

      sum("balance"),

      "",

      ""

    ];

    const tenantSheet = addWorksheet(
      "Tenant Statements",
      [
        ["APRIL PROPERTIES LTD."],
        ["PROPERTY TENANT FINANCIAL STATEMENTS"],
        ["Property", propertyName],
        ["Reporting Period", reportPeriod],
        ["Generated", generatedAt],
        [],
        tenantHeaders,
        ...tenantRows,
        [],
        tenantTotals
      ],
      [
        18, 18, 28, 16, 16, 16, 16, 16,
        18, 16, 16, 18, 16, 16, 16, 16
      ]
    );

    // Format financial columns.
    const firstTenantRow = 8;
    const lastTenantRow = 7 + tenantRows.length;

    for (let row = firstTenantRow; row <= lastTenantRow + 2; row++) {

      [4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14].forEach(column => {

        const cellAddress = XLSX.utils.encode_cell({
          r: row - 1,
          c: column - 1
        });

        const cell = tenantSheet[cellAddress];

        if (cell && typeof cell.v === "number") {
          cell.z = '#,##0.00';
        }

      });
    }

    // Enable filtering on the tenant statement headers.
    if (tenantRows.length > 0) {

      tenantSheet["!autofilter"] = {
        ref: `A7:P${7 + tenantRows.length}`
      };

    }

    // --------------------------------------------------
    // 3. PROPERTY FINANCIAL RECONCILIATION
    // --------------------------------------------------

    const totalCollections =
      money(property.total_paid);

    const commission =
      money(property.commission_amount);

    const deposits =
      money(property.total_deposits);

    // These currently match the PDF placeholders.
    const expenses = 0;

    const housingLevy = 0;

    const garbage =
      money(property.total_garbage);

    const water =
      money(property.total_water);

    const electricity =
      money(property.total_electricity);

    const netRentCollection =
      totalCollections -
      commission -
      deposits -
      expenses -
      housingLevy -
      garbage -
      water -
      electricity;

    const reconciliationRows = [

      ["APRIL PROPERTIES LTD."],

      ["PROPERTY FINANCIAL RECONCILIATION"],

      ["Property", propertyName],

      ["Reporting Period", reportPeriod],

      ["Generated", generatedAt],

      [],

      ["RECONCILIATION ITEM", "AMOUNT (KES)"],

      ["Total Collections", totalCollections],

      ["Less: Commission on Rent Billed", commission],

      ["Less: Deposits Received", deposits],

      ["Less: Expenses", expenses],

      ["Less: Housing Levy", housingLevy],

      ["Less: Pay Garbage", garbage],

      ["Less: Pay Water", water],

      ["Less: Pay Electricity", electricity],

      [],

      ["NET RENT COLLECTION LESS BILLS", netRentCollection]

    ];

    const reconciliationSheet = addWorksheet(
      "Reconciliation",
      reconciliationRows,
      [42, 28]
    );

    [8, 9, 10, 11, 12, 13, 14, 15, 17].forEach(row => {

      const cell = reconciliationSheet[`B${row}`];

      if (cell && typeof cell.v === "number") {
        cell.z = '#,##0.00';
      }

    });

    // --------------------------------------------------
    // WORKBOOK PROPERTIES
    // --------------------------------------------------

    workbook.Props = {

      Title: "April Properties Rent Statement",

      Subject: `Property financial report - ${reportPeriod}`,

      Author: "April Properties Ltd.",

      Company: "April Properties Ltd.",

      CreatedDate: new Date()

    };

    // --------------------------------------------------
    // SAVE EXCEL WORKBOOK
    // --------------------------------------------------

    const safePropertyName = propertyName
      .replace(/[^a-z0-9]/gi, "_");

    const safePeriod =
      `${this.fromMonth}_to_${this.toMonth}`;

    const fileName =
      `April_Properties_${safePropertyName}_Rent_Statement_${safePeriod}.xlsx`;

    XLSX.writeFile(workbook, fileName);

    Swal.fire(
      "Success",
      `${propertyName} Excel statement generated successfully.`,
      "success"
    );

  } catch (error) {

    console.error(
      "Property Excel generation error:",
      error
    );

    Swal.fire(
      "Excel Error",
      error.message ||
        "Unable to generate this property's Excel statement.",
      "error"
    );

  }

},    

    // --------------------------------------------------
    // RESET REPORT
    // --------------------------------------------------

    resetReport() {
      this.properties = [];
      this.expandedProperty = null;
      this.reconciliation = {};
      this.generatedAt = null;

      this.summary = {
        total_due: 0,
        total_charges: 0,
        total_rent: 0,
        total_garbage: 0,
        total_security: 0,
        total_water: 0,
        total_electricity: 0,
        previous_arrears: 0,
        overpayments: 0,
        total_deposits: 0,
        total_paid: 0,
        total_balance: 0,
        total_commission: 0,
        properties_count: 0,
        statements_count: 0,
        months_count: 0
      };
    },

    // --------------------------------------------------
    // QUICK DATE RANGE SELECTIONS
    // --------------------------------------------------

    setQuickRange(period) {
      const currentMonth = moment().startOf("month");

      switch (period) {

        case "this-month":
          this.fromMonth = currentMonth.format("YYYY-MM");
          this.toMonth = currentMonth.format("YYYY-MM");
          break;

        case "last-month": {
          const lastMonth = currentMonth.clone().subtract(1, "month");

          this.fromMonth = lastMonth.format("YYYY-MM");
          this.toMonth = lastMonth.format("YYYY-MM");
          break;
        }

        case "3-months":
          this.fromMonth = currentMonth.clone()
            .subtract(2, "months")
            .format("YYYY-MM");

          this.toMonth = currentMonth.format("YYYY-MM");
          break;

        case "6-months":
          this.fromMonth = currentMonth.clone()
            .subtract(5, "months")
            .format("YYYY-MM");

          this.toMonth = currentMonth.format("YYYY-MM");
          break;

        case "ytd":
          this.fromMonth = currentMonth.clone()
            .startOf("year")
            .format("YYYY-MM");

          this.toMonth = currentMonth.format("YYYY-MM");
          break;

        case "full-year":
          this.fromMonth = currentMonth.clone()
            .startOf("year")
            .format("YYYY-MM");

          this.toMonth = currentMonth.clone()
            .endOf("year")
            .format("YYYY-MM");
          break;
      }

      this.getMonthlyRentStatement();
    },

    // --------------------------------------------------
    // LOAD MONTHLY RENT STATEMENT
    // --------------------------------------------------

    async getMonthlyRentStatement() {

      if (!this.fromMonth || !this.toMonth) {
        Swal.fire(
          "Required",
          "Please select both the starting and ending months.",
          "warning"
        );
        return;
      }

      const from = moment(this.fromMonth, "YYYY-MM", true);
      const to = moment(this.toMonth, "YYYY-MM", true);

      if (!from.isValid() || !to.isValid()) {
        Swal.fire(
          "Invalid Dates",
          "Please select valid reporting months.",
          "warning"
        );
        return;
      }

      if (to.isBefore(from, "month")) {
        Swal.fire(
          "Invalid Period",
          "The ending month cannot be earlier than the starting month.",
          "warning"
        );
        return;
      }

      this.loading = true;
      this.resetReport();

      try {
        const response = await axios.get(
          "/api/monthly-rent-statement",
          {
            params: {
              from_month: this.fromMonth,
              to_month: this.toMonth,
              property_id: this.propertyId
            }
          }
        );

        if (response.data.status) {

          this.properties = response.data.properties || [];

          this.availableProperties =
            response.data.available_properties || [];

          this.summary = {
            ...this.summary,
            ...response.data.summary
          };

          this.reconciliation =
            response.data.reconciliation || {};

          this.generatedAt =
            response.data.generated_at || null;

          if (this.properties.length === 0) {
            Swal.fire(
              "No Records",
              "No statements were found for the selected reporting period.",
              "info"
            );
          }

        } else {

          this.resetReport();

          Swal.fire(
            "Notice",
            response.data.message || "No report data available.",
            "info"
          );
        }

      } catch (error) {

        console.error(
          "Monthly rent statement error:",
          error
        );

        Swal.fire(
          "Error",
          error.response?.data?.message ||
            "Unable to load the monthly rent statement.",
          "error"
        );

      } finally {
        this.loading = false;
      }
    },

    // --------------------------------------------------
    // PROPERTY EXPANSION
    // --------------------------------------------------

    toggleProperty(propertyId) {
      this.expandedProperty =
        this.expandedProperty === propertyId
          ? null
          : propertyId;
    },

    // --------------------------------------------------
    // COMMISSION DESCRIPTION
    // --------------------------------------------------

    commissionDescription(property) {

      if (property.commission_type === "percentage") {
        return `${property.commission_rate}% of rent billed`;
      }

      if (property.commission_type === "fixed") {
        return `KES ${this.formatNumber(
          property.fixed_commission
        )} per month`;
      }

      return "No commission configured";
    },

    // --------------------------------------------------
    // NUMBER FORMATTING
    // --------------------------------------------------

    formatNumber(value) {
      if (value == null || value === "") return "0.00";

      const number = Number(value);

      if (!Number.isFinite(number)) return "0.00";

      return number.toLocaleString("en-KE", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    },

    pdfNumber(value) {
      return Number(value || 0).toLocaleString("en-KE", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    },

    // --------------------------------------------------
    // LOAD COMPANY LOGO
    // --------------------------------------------------

    async loadImageAsDataURL(imageUrl) {
      const response = await fetch(imageUrl);

      if (!response.ok) {
        throw new Error("Unable to load April Properties logo.");
      }

      const blob = await response.blob();

      return new Promise((resolve, reject) => {
        const reader = new FileReader();

        reader.onload = () => resolve(reader.result);

        reader.onerror = () => reject(
          new Error("Unable to read April Properties logo.")
        );

        reader.readAsDataURL(blob);
      });
    },

    // --------------------------------------------------
    // PROPERTY PDF GENERATION
    // --------------------------------------------------

    async downloadPropertyPDF(property) {

      if (!property) return;

      const statements = property.statements || [];

      if (!statements.length) {
        Swal.fire(
          "No Data",
          "There are no tenant statements available for this property.",
          "warning"
        );
        return;
      }

      try {

        const logoData = await this.loadImageAsDataURL(aprilLogo);

        const doc = new jsPDF({
          orientation: "landscape",
          unit: "mm",
          format: "a4"
        });

        const pageWidth = doc.internal.pageSize.getWidth();
        const pageHeight = doc.internal.pageSize.getHeight();

        const green = [0, 80, 40];

        const propertyName =
          property.property?.name || "Unknown Property";

        const reportPeriod = this.formattedReportMonth;

        const generatedAt = this.generatedAt ||
          moment().format("DD MMM YYYY, hh:mm A");

        const money = value => this.pdfNumber(value);

        // --------------------------------------------------
        // COMMON PDF HEADING
        // --------------------------------------------------

        const addHeading = () => {

          doc.setFont("helvetica", "bold");
          doc.setFontSize(18);
          doc.setTextColor(...green);

          doc.text("APRIL PROPERTIES LTD.", 14, 15);

          doc.setFontSize(12);
          doc.setTextColor(40, 40, 40);

          doc.text(
            "PROPERTY RENT STATEMENT",
            14,
            23
          );

          doc.setFont("helvetica", "normal");
          doc.setFontSize(9);
          doc.setTextColor(60, 60, 60);

          doc.text(`Property: ${propertyName}`, 14, 30);
          doc.text(`Reporting Period: ${reportPeriod}`, 14, 35);
          doc.text(`Generated: ${generatedAt}`, 14, 40);

          const logoBox = {
            x: pageWidth - 46,
            y: 6,
            width: 32,
            height: 32
          };

          const imageProperties =
            doc.getImageProperties(logoData);

          const imageRatio =
            imageProperties.width / imageProperties.height;

          let logoWidth = logoBox.width;
          let logoHeight = logoWidth / imageRatio;

          if (logoHeight > logoBox.height) {
            logoHeight = logoBox.height;
            logoWidth = logoHeight * imageRatio;
          }

          const logoX =
            logoBox.x + (logoBox.width - logoWidth) / 2;

          const logoY =
            logoBox.y + (logoBox.height - logoHeight) / 2;

          doc.addImage(
            logoData,
            "JPEG",
            logoX,
            logoY,
            logoWidth,
            logoHeight
          );

          doc.setDrawColor(...green);
          doc.setLineWidth(0.5);

          doc.line(
            14,
            44,
            pageWidth - 14,
            44
          );
        };

        // --------------------------------------------------
        // COMMON TABLE STYLING
        // --------------------------------------------------

        const tableOptions = {
          theme: "grid",

          styles: {
            font: "helvetica",
            fontSize: 8,
            cellPadding: 2.5,
            overflow: "linebreak",
            valign: "middle"
          },

          headStyles: {
            fillColor: green,
            textColor: 255,
            fontStyle: "bold"
          },

          margin: {
            left: 14,
            right: 14,
            bottom: 17
          }
        };

        // --------------------------------------------------
        // 1. PROPERTY FINANCIAL SUMMARY
        // --------------------------------------------------

        addHeading();

        doc.setFont("helvetica", "bold");
        doc.setFontSize(12);

        doc.text(
          "1. PROPERTY FINANCIAL SUMMARY",
          14,
          54
        );

        autoTable(doc, {
          ...tableOptions,

          startY: 59,

          head: [[
            "Description",
            "Amount (KES)"
          ]],

          body: [
            ["Rent Billed", money(property.total_rent)],
            ["Garbage Charges", money(property.total_garbage)],
            ["Security Charges", money(property.total_security)],
            ["Water Charges", money(property.total_water)],
            ["Electricity Charges", money(property.total_electricity)],
            ["Previous Arrears", money(property.previous_arrears)],
            ["Total Due", money(property.total_due)],
            ["Total Deposits", money(property.total_deposits)],
            ["Overpayments", money(property.overpayments)],
            ["Total Collections", money(property.total_paid)],
            ["Outstanding Balance", money(property.total_balance)]
          ],

          columnStyles: {
            0: { cellWidth: 110 },
            1: { halign: "right" }
          }
        });

        // --------------------------------------------------
        // 2. MANAGEMENT COMMISSION
        // --------------------------------------------------

        let y = doc.lastAutoTable.finalY + 12;

        doc.setFont("helvetica", "bold");
        doc.setFontSize(12);

        doc.text(
          "2. MANAGEMENT COMMISSION",
          14,
          y
        );

        autoTable(doc, {
          ...tableOptions,

          startY: y + 5,

          head: [[
            "Commission Basis",
            "Commission Amount (KES)"
          ]],

          body: [[
            this.commissionDescription(property),
            money(property.commission_amount)
          ]],

          columnStyles: {
            1: { halign: "right" }
          }
        });

        // --------------------------------------------------
        // 3. TENANT STATEMENTS
        // --------------------------------------------------

        doc.addPage();

        addHeading();

        doc.setFont("helvetica", "bold");
        doc.setFontSize(12);

        doc.text(
          "3. TENANT RENT STATEMENTS",
          14,
          54
        );

        const tenantRows = statements.map(statement => [
          statement.rent_month || "",
          statement.unit_number || "N/A",
          statement.tenant_name || "N/A",
          money(statement.due),
          money(statement.rent),
          money(statement.garbage),
          money(statement.security),
          money(statement.water),
          money(statement.electricity),
          money(statement.arrears),
          money(statement.deposit),
          money(statement.overpayment),
          money(statement.paid),
          money(statement.balance),
          statement.date
            ? moment(statement.date).format("DD/MM/YYYY")
            : "—",
          Number(statement.status) === 1
            ? "Settled"
            : "Outstanding"
        ]);

        const sum = field => statements.reduce(
          (total, statement) =>
            total + Number(statement[field] || 0),
          0
        );

        const tenantTotals = [
          "",
          "",
          "PROPERTY TOTAL",
          money(sum("due")),
          money(sum("rent")),
          money(sum("garbage")),
          money(sum("security")),
          money(sum("water")),
          money(sum("electricity")),
          money(sum("arrears")),
          money(sum("deposit")),
          money(sum("overpayment")),
          money(sum("paid")),
          money(sum("balance")),
          "",
          ""
        ];

        autoTable(doc, {
          ...tableOptions,

          startY: 59,

          head: [[
            "Month",
            "Hse/No",
            "Tenant",
            "Due",
            "Rent",
            "Garbage",
            "Security",
            "Water",
            "Electricity",
            "Arrears",
            "Deposit",
            "Overpayment",
            "Paid",
            "Balance",
            "Date",
            "Status"
          ]],

          body: tenantRows,

          foot: [tenantTotals],

          showFoot: "lastPage",

          styles: {
            ...tableOptions.styles,
            fontSize: 6,
            cellPadding: 1.5
          },

          headStyles: {
            ...tableOptions.headStyles,
            fontSize: 6
          },

          footStyles: {
            fillColor: [230, 238, 233],
            textColor: [0, 0, 0],
            fontStyle: "bold"
          }
        });

        // --------------------------------------------------
        // 4. FINANCIAL RECONCILIATION
        // --------------------------------------------------

        doc.addPage();

        addHeading();

        doc.setFont("helvetica", "bold");
        doc.setFontSize(12);

        doc.text(
          "4. PROPERTY FINANCIAL RECONCILIATION",
          14,
          54
        );

        const totalCollections =
          Number(property.total_paid || 0);

        const commission =
          Number(property.commission_amount || 0);

        const deposits =
          Number(property.total_deposits || 0);

        // These remain placeholders until actual records
        // are connected to the reconciliation report.
        const expenses = 0;
        const housingLevy = 0;

        const garbage =
          Number(property.total_garbage || 0);

        const water =
          Number(property.total_water || 0);

        const electricity =
          Number(property.total_electricity || 0);

        const netRentCollection =
          totalCollections -
          commission -
          deposits -
          expenses -
          housingLevy -
          garbage -
          water -
          electricity;

        autoTable(doc, {
          ...tableOptions,

          startY: 60,

          head: [[
            "Reconciliation Item",
            "Amount (KES)"
          ]],

          body: [
            ["Total Collections", money(totalCollections)],
            ["Less: Commission on Rent Billed", money(commission)],
            ["Less: Deposits Received", money(deposits)],
            ["Less: Expenses", money(expenses)],
            ["Less: Housing Levy", money(housingLevy)],
            ["Less: Pay Garbage", money(garbage)],
            ["Less: Pay Water", money(water)],
            ["Less: Pay Electricity", money(electricity)]
          ],

          columnStyles: {
            0: { cellWidth: 110 },
            1: { halign: "right" }
          }
        });

        y = doc.lastAutoTable.finalY + 10;

        autoTable(doc, {
          ...tableOptions,

          startY: y,

          body: [[
            "NET RENT COLLECTION LESS BILLS",
            money(netRentCollection)
          ]],

          styles: {
            ...tableOptions.styles,
            fontSize: 12,
            fontStyle: "bold",
            cellPadding: 5,
            fillColor: [230, 238, 233],
            textColor: green
          },

          columnStyles: {
            0: { cellWidth: 110 },
            1: {
              halign: "right",
              fontStyle: "bold"
            }
          }
        });

        // --------------------------------------------------
        // 5. FOOTERS AND PAGE NUMBERS
        // --------------------------------------------------

        const pageCount = doc.internal.getNumberOfPages();

        for (let page = 1; page <= pageCount; page++) {

          doc.setPage(page);

          doc.setFont("helvetica", "normal");
          doc.setFontSize(8);
          doc.setTextColor(120, 120, 120);

          doc.text(
            "APRIL PROPERTIES LTD. | PROPERTY FINANCIAL STATEMENT",
            14,
            pageHeight - 8
          );

          doc.text(
            `Page ${page} of ${pageCount}`,
            pageWidth - 14,
            pageHeight - 8,
            { align: "right" }
          );
        }

        // --------------------------------------------------
        // SAVE PDF
        // --------------------------------------------------

        const safePropertyName = propertyName
          .replace(/[^a-z0-9]/gi, "_");

        const safePeriod = `${this.fromMonth}_to_${this.toMonth}`;

        doc.save(
          `April_Properties_${safePropertyName}_Rent_Statement_${safePeriod}.pdf`
        );

        Swal.fire(
          "Success",
          `${propertyName} rent statement PDF generated successfully.`,
          "success"
        );

      } catch (error) {

        console.error(
          "Property PDF generation error:",
          error
        );

        Swal.fire(
          "PDF Error",
          error.message ||
            "Unable to generate this property's rent statement.",
          "error"
        );
      }
    }
  },

  mounted() {
    this.getMonthlyRentStatement();
  }
};
</script>
