
<template>
  <TheMaster>
    <section class="section dashboard">
      <div class="row">
        <div class="col-12">
          <div class="card top-selling overflow-auto">
            <div class="card-body pb-0">

              <h5 class="card-title">
                Monthly Rent Statement
                <span>| Portfolio Financial Report</span>
              </h5>

              <!-- Filters -->
              <div class="row mb-4 align-items-end">
                <div class="col-md-4">
                  <label class="form-label">Reporting Month</label>
                  <input
                    type="month"
                    class="form-control"
                    v-model="rentMonth"
                  >
                </div>

                <div class="col-md-3">
                  <button
                    class="btn btn-primary"
                    style="background-color: darkgreen; border-color: darkgreen;"
                    @click="getMonthlyRentStatement"
                    :disabled="loading"
                  >
                    <i class="bi bi-search"></i>
                    {{ loading ? 'Loading...' : 'Generate Report' }}
                  </button>
                </div>
              </div>

              <!-- Summary Cards -->
              <div class="row">

                <div class="col-md-3">
                  <div class="card info-card">
                    <div class="card-body">
                      <h5 class="card-title">Total Due</h5>
                      <h4>KES {{ formatNumber(summary.total_due) }}</h4>
                    </div>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="card info-card">
                    <div class="card-body">
                      <h5 class="card-title">Total Collected</h5>
                      <h4 class="text-success">
                        KES {{ formatNumber(summary.total_paid) }}
                      </h4>
                    </div>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="card info-card">
                    <div class="card-body">
                      <h5 class="card-title">Outstanding Balance</h5>
                      <h4 class="text-danger">
                        KES {{ formatNumber(summary.total_balance) }}
                      </h4>
                    </div>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="card info-card">
                    <div class="card-body">
                      <h5 class="card-title">Properties</h5>
                      <h4>{{ summary.properties_count }}</h4>
                    </div>
                  </div>
                </div>

              </div>

              <!-- Property Breakdown -->
              <h5 class="card-title mt-3">
                Property Financial Breakdown
              </h5>

              <div class="table-responsive">
                <table class="table table-borderless">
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
                      v-for="(item, index) in properties"
                      :key="item.property?.id ?? index"
                    >
                      <td>
                        {{ item.property?.name ?? 'Unknown Property' }}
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
                          Fixed
                        </small>
                        <small
                          class="d-block text-muted"
                          v-else
                        >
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
                          @click="toggleProperty(index)"
                        >
                          <i
                            :class="expandedProperty === index
                              ? 'bi bi-eye-slash'
                              : 'bi bi-eye'"
                          ></i>

                          {{ expandedProperty === index ? 'Hide' : 'View' }}
                        </button>
                      </td>
                    </tr>

                    <tr v-if="properties.length === 0 && !loading">
                      <td colspan="9" class="text-center">
                        No statements found for this month.
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Property Details -->
              <div
                v-for="(item, index) in properties"
                :key="'details-' + index"
              >
                <div
                  v-if="expandedProperty === index"
                  class="card mt-3 mb-4"
                >
                  <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                      <div>
                        <h5 class="card-title mb-1">
                          {{ item.property?.name ?? 'Unknown Property' }}
                        </h5>

                        <small class="text-muted">
                          {{ formattedReportMonth }} — Tenant Financial Statements
                        </small>
                      </div>

                      <!-- PROPERTY PDF DOWNLOAD -->
                      <button
                        class="btn btn-success"
                        @click="downloadPropertyPDF(item)"
                        :disabled="!item.statements || item.statements.length === 0"
                      >
                        <i class="bi bi-file-earmark-pdf"></i>
                        Download Rent Statement PDF
                      </button>

                    </div>

                    <!-- Property Financial Summary -->
                    <div class="row mb-4">

                      <div class="col-md-3 mb-2">
                        <div class="border rounded p-3">
                          <small class="text-muted">Rent Billed</small>
                          <h6 class="mb-0">
                            KES {{ formatNumber(item.total_rent) }}
                          </h6>
                        </div>
                      </div>

                      <div class="col-md-3 mb-2">
                        <div class="border rounded p-3">
                          <small class="text-muted">Commission</small>
                          <h6 class="mb-0 text-primary">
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
                          <h6 class="mb-0 text-success">
                            KES {{ formatNumber(item.total_paid) }}
                          </h6>
                        </div>
                      </div>

                      <div class="col-md-3 mb-2">
                        <div class="border rounded p-3">
                          <small class="text-muted">Outstanding</small>
                          <h6 class="mb-0 text-danger">
                            KES {{ formatNumber(item.total_balance) }}
                          </h6>
                        </div>
                      </div>

                    </div>

                    <!-- Tenant Statements -->
                    <div class="table-responsive">
                      <table class="table table-striped table-bordered">
                        <thead>
                          <tr>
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
                            <th class="text-end">Paid Amount</th>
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
                            <td colspan="15" class="text-center">
                              No tenant statements available.
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>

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
import moment from "moment";

import jsPDF from "jspdf";
import autoTable from "jspdf-autotable";
import aprilLogo from "@/assets/img/april-logo.jpeg";

export default {
  components: {
    TheMaster
  },

  data() {
    return {
      rentMonth: moment().format("YYYY-MM"),
      loading: false,
      properties: [],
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
        properties_count: 0
      }
    };
  },

  computed: {
    moment() {
      return moment;
    },

    formattedReportMonth() {
      return moment(this.rentMonth, "YYYY-MM").format("MMMM YYYY");
    }
  },

  methods: {

    // --------------------------------------------------
    // COMMISSION DESCRIPTION
    // --------------------------------------------------

    commissionDescription(property) {
      if (property.commission_type === "percentage") {
        return `${property.commission_rate}% of rent billed`;
      }

      if (property.commission_type === "fixed") {
        return "Fixed commission per property per month";
      }

      return "No commission configured";
    },

    // --------------------------------------------------
    // LOAD MONTHLY RENT STATEMENT
    // --------------------------------------------------

    async getMonthlyRentStatement() {
      if (!this.rentMonth) {
        Swal.fire(
          "Required",
          "Please select a reporting month.",
          "warning"
        );
        return;
      }

      this.loading = true;
      this.expandedProperty = null;

      const formattedMonth = moment(
        this.rentMonth,
        "YYYY-MM"
      ).format("MMMM YYYY");

      try {
        const response = await axios.get(
          "/api/monthly-rent-statement",
          {
            params: {
              rent_month: formattedMonth
            }
          }
        );

        if (response.data.status) {
          this.properties = response.data.properties || [];

          this.summary = {
            ...this.summary,
            ...response.data.summary
          };

          this.reconciliation =
            response.data.reconciliation || {};

          this.generatedAt =
            response.data.generated_at || null;

        } else {
          this.properties = [];
          this.reconciliation = {};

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

    toggleProperty(index) {
      this.expandedProperty =
        this.expandedProperty === index ? null : index;
    },

    // --------------------------------------------------
    // NUMBER FORMATTING
    // --------------------------------------------------

    formatNumber(value) {
      if (value == null || value === "") return "0.00";

      const number = Number(value);

      if (!Number.isFinite(number)) return "0.00";

      let stringValue = number.toFixed(2);

      let [integerPart, decimalPart] =
        stringValue.split(".");

      integerPart = integerPart.replace(
        /\B(?=(\d{3})+(?!\d))/g,
        ","
      );

      return `${integerPart}.${decimalPart}`;
    },

    pdfNumber(value) {
      return Number(value || 0).toLocaleString("en-KE", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    },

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
    // PROPERTY-SPECIFIC PDF GENERATION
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
        // ------------------------------------------
        // LOAD COMPANY LOGO
        // ------------------------------------------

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

        const reportMonth = this.formattedReportMonth;

        const generatedAt = this.generatedAt ||
          moment().format("DD MMM YYYY, hh:mm A");

        const money = (value) => this.pdfNumber(value);

        // ------------------------------------------
        // COMMON PDF HEADING
        // ------------------------------------------

        const addHeading = () => {

          // Company name
          doc.setFont("helvetica", "bold");
          doc.setFontSize(18);
          doc.setTextColor(...green);

          doc.text("APRIL PROPERTIES LTD.", 14, 15);

          // Report title
          doc.setFontSize(12);
          doc.setTextColor(40, 40, 40);

          doc.text(
            "PROPERTY MONTHLY RENT STATEMENT",
            14,
            23
          );

          // Property information
          doc.setFont("helvetica", "normal");
          doc.setFontSize(9);
          doc.setTextColor(60, 60, 60);

          doc.text(`Property: ${propertyName}`, 14, 30);
          doc.text(`Reporting Month: ${reportMonth}`, 14, 35);
          doc.text(`Generated: ${generatedAt}`, 14, 40);

          // ----------------------------------------
          // COMPANY LOGO - FAR RIGHT
          // ----------------------------------------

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

          // Preserve the original image proportions.
          if (logoHeight > logoBox.height) {
            logoHeight = logoBox.height;
            logoWidth = logoHeight * imageRatio;
          }

          // Center the logo within its allocated space.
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

          // Header divider
          doc.setDrawColor(...green);
          doc.setLineWidth(0.5);

          doc.line(
            14,
            44,
            pageWidth - 14,
            44
          );
        };

        // ------------------------------------------
        // COMMON TABLE STYLING
        // ------------------------------------------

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

        // ------------------------------------------
        // 1. PROPERTY FINANCIAL SUMMARY
        // ------------------------------------------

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

        // ------------------------------------------
        // 2. MANAGEMENT COMMISSION
        // ------------------------------------------

        let y = doc.lastAutoTable.finalY + 12;

        doc.setFont("helvetica", "bold");
        doc.setFontSize(12);

        doc.text(
          "2. MANAGEMENT COMMISSION",
          14,
          y
        );

        const commissionDescription =
          this.commissionDescription(property);

        autoTable(doc, {
          ...tableOptions,

          startY: y + 5,

          head: [[
            "Commission Basis",
            "Commission Amount (KES)"
          ]],

          body: [[
            commissionDescription,
            money(property.commission_amount)
          ]],

          columnStyles: {
            1: { halign: "right" }
          }
        });

        // ------------------------------------------
        // 3. TENANT-BY-TENANT RENT STATEMENTS
        // ------------------------------------------

        doc.addPage();

        addHeading();

        doc.setFont("helvetica", "bold");
        doc.setFontSize(12);

        doc.text(
          "3. TENANT RENT STATEMENTS",
          14,
          54
        );

        const tenantRows = statements.map((statement) => [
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

        const sum = (field) => statements.reduce(
          (total, statement) =>
            total + Number(statement[field] || 0),
          0
        );

        const tenantTotals = [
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
            fontSize: 6.5,
            cellPadding: 1.8
          },

          headStyles: {
            ...tableOptions.headStyles,
            fontSize: 6.5
          },

          footStyles: {
            fillColor: [230, 238, 233],
            textColor: [0, 0, 0],
            fontStyle: "bold"
          },

          columnStyles: {
            0: { cellWidth: 14 },
            1: { cellWidth: 27 },
            2: { halign: "right" },
            3: { halign: "right" },
            4: { halign: "right" },
            5: { halign: "right" },
            6: { halign: "right" },
            7: { halign: "right" },
            8: { halign: "right" },
            9: { halign: "right" },
            10: { halign: "right" },
            11: { halign: "right" },
            12: { halign: "right" },
            13: { cellWidth: 17 },
            14: { cellWidth: 20 }
          }
        });

        // ------------------------------------------
        // 4. PROPERTY FINANCIAL RECONCILIATION
        // ------------------------------------------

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

        // ------------------------------------------
        // 5. FOOTERS AND PAGE NUMBERS
        // ------------------------------------------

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

        // ------------------------------------------
        // SAVE PROPERTY-SPECIFIC PDF
        // ------------------------------------------

        const safePropertyName = propertyName
          .replace(/[^a-z0-9]/gi, "_");

        doc.save(
          `April_Properties_${safePropertyName}_Rent_Statement_${this.rentMonth}.pdf`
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
            "Unable to generate this property's rent statement. Check the console for details.",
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
