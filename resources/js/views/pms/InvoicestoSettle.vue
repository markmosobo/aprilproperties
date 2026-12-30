<template>
    <TheMaster>
        <section class="section dashboard">
          <div class="row">
    
                <!-- Top Selling -->
                <div class="col-12">
                  <div class="card top-selling overflow-auto">

                    <div class="card-body pb-0">
                      <h5 class="card-title">
                        <!-- Issued Invoices 
                        <span v-if="statements.length">| {{statements.length}} invoices to settle</span> -->
                      </h5>
                      <div class="row mb-3">
                          <div class="col-md-6">
                              <div class="input-group">
                                  <input
                                      type="text"
                                      class="form-control"
                                      v-model="searchTerm"
                                      placeholder="Search tenant, property, invoice..."
                                      @keyup.enter="searchInvoices"
                                  />

                                  <button
                                      class="btn btn-success"
                                      type="button"
                                      @click="searchInvoices"
                                      :disabled="initializing"
                                  >
                                      Search
                                  </button>

                                  <button
                                      class="btn btn-outline-secondary"
                                      type="button"
                                      @click="clearSearch"
                                      :disabled="initializing"
                                  >
                                      Clear
                                  </button>
                              </div>
                          </div>
                      </div>
                      <div class="row mb-3 align-items-center">
                          <div class="col-md-6">
                              <div class="d-flex align-items-center flex-wrap gap-2">
                                  <span class="text-muted">
                                      {{ selectedSmsReminderIds.length }} selected
                                  </span>

                                  <button
                                      type="button"
                                      class="btn btn-success btn-sm"
                                      @click="openBulkSmsReminderModal"
                                      :disabled="selectedSmsReminderIds.length === 0 || sendingBulkSms"
                                  >
                                      <i class="fas fa-sms me-1"></i>
                                      Bulk SMS Reminder
                                  </button>

                                  <button
                                      type="button"
                                      class="btn btn-outline-secondary btn-sm"
                                      @click="selectedSmsReminderIds = []"
                                      :disabled="selectedSmsReminderIds.length === 0 || sendingBulkSms"
                                  >
                                      Clear Selection
                                  </button>
                              </div>
                          </div>

                          <div class="col-md-6 text-md-end mt-2 mt-md-0">
                              <small class="text-muted">
                                  Select invoices with outstanding balances to send reminders.
                              </small>
                          </div>
                      </div>                      
                      <table class="table table-borderless">
                        <thead>
                          <tr>
                            <th style="width: 40px;">
                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    :checked="allEligibleSmsSelected"
                                    :indeterminate="someEligibleSmsSelected && !allEligibleSmsSelected"
                                    @change="toggleAllSmsReminders($event.target.checked)"
                                    :disabled="eligibleSmsStatements.length === 0"
                                    title="Select all eligible invoices on this page"
                                >
                            </th>                            
                            <th>Tenant</th>
                            <th>Property</th>
                            <th>Detail</th>
                            <th>Due</th>
                            <th>Paid</th>
                            <th>Bal</th>
                            <th>Invoiced</th>
                            <th>Reminders</th>
                            <th>Remind</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          <!-- Skeleton rows while loading -->
                          <tr v-if="initializing" v-for="n in 5" :key="'skeleton-'+n">                        
                            <td><div class="skeleton-cell"></div></td>
                            <td><div class="skeleton-cell"></div></td>
                            <td><div class="skeleton-cell"></div></td>
                            <td><div class="skeleton-cell"></div></td>
                            <td><div class="skeleton-cell"></div></td>
                            <td><div class="skeleton-cell"></div></td>
                            <td><div class="skeleton-cell"></div></td>
                            <td><div class="skeleton-cell"></div></td>
                            <td><div class="skeleton-cell"></div></td>
                            <td><div class="skeleton-cell"></div></td>
                            <td><div class="skeleton-cell"></div></td>
                          </tr>

                          <!-- Actual data rows -->
                          <tr v-else v-for="statement in statements" :key="statement.id">
                            <td>
                                <input
                                    v-if="statement && statement.id != null"
                                    type="checkbox"
                                    class="form-check-input"
                                    :value="statement.id"
                                    :checked="selectedSmsReminderIds.includes(statement.id)"
                                    @change="toggleSmsReminderSelection(statement.id, $event.target.checked)"
                                    :disabled="!isEligibleForSmsReminder(statement)"
                                    :title="isEligibleForSmsReminder(statement)
                                        ? 'Select invoice'
                                        : 'Invoice has no outstanding balance, is voided, or has no tenant phone number'"
                                >

                                <span v-else class="text-muted">-</span>
                            </td> 
                            <td>
                                {{ statement.tenant
                                    ? `${statement.tenant.first_name} ${statement.tenant.last_name}`
                                    : 'N/A'
                                }}
                            </td>
                            <td>{{ statement.property?.name || 'N/A' }}</td>
                            <td>{{ statement.details }}</td>
                            <td>{{ formatNumber(statement.total) }}</td>
                            <td>{{ formatNumber(statement.paid) }}</td>
                            <td>{{ formatNumber(statement.balance) }}</td>
                            <td>{{ format_date(statement.updated_at) }}</td>
                            <td>
                              <div class="d-flex align-items-center">
                                <i class="fab fa-whatsapp me-1" style="color: darkgreen;"></i>
                                <span>{{ statement.whatsapp_count || 0 }}</span>

                                <span class="mx-1"></span>

                                <i class="fas fa-envelope me-1"></i>
                                <span>{{ statement.email_count || 0 }}</span>

                                <span class="mx-1"></span>

                                <i class="fas fa-sms me-1" style="color: darkgreen;"></i>
                                <span>{{ statement.sms_reminders_count || 0 }}</span>
                              </div>
                            </td>
                            <td>
                              <div class="d-flex align-items-center">
                                <a href="#" @click="generateWhatsAppLink(statement, $event)" class="dropdown-item" target="_blank">
                                  <i class="fab fa-whatsapp" style="color: darkgreen;"></i>
                                </a>
                                <a href="#" @click.prevent="generateMailLink(statement)" class="dropdown-item">
                                  <i class="fas fa-envelope"></i>
                                </a>
                                <a
                                  href="#"
                                  @click.prevent="sendSmsReminder(statement)"
                                  class="dropdown-item"
                                  title="Send SMS Reminder"
                                >
                                  <i class="fas fa-sms" style="color: darkgreen;"></i>
                                </a>
                                <!-- Row-level spinner -->
                                <div v-if="statement.loading" class="loading-spinner ms-2">
                                  <div class="spinner-border spinner-border-sm text-primary"></div>
                                </div>
                              </div>
                            </td>
                            <td>
                                <span v-if="statement.is_void"
                                    class="badge bg-danger">
                                  Voided
                              </span>
                              <span v-if="statement.status == 1" class="badge bg-success">Settled</span>
                              <span v-else-if="statement.status == 0" class="badge bg-warning text-dark">Not Settled</span>
                              <span v-else class="badge bg-info text-dark">Vacant</span>
                            </td>
                            <td>
                              <div class="btn-group" role="group">
                                <button
                                  type="button"
                                  style="background-color: darkgreen; border-color: darkgreen;"
                                  class="btn btn-sm btn-primary rounded-pill dropdown-toggle"
                                  data-bs-toggle="dropdown"
                                  aria-expanded="false"
                                >
                                  Action
                                </button>

                                <div class="dropdown-menu">

                                  <!-- Always available -->
                                  <a @click="navigateTo('/viewstatement/'+statement.id)"
                                    class="dropdown-item" href="#">
                                    <i class="ri-eye-fill mr-2"></i>View Invoice
                                  </a>

                                  <a
                                      v-if="statement.tenant && statement.tenant.id"
                                      @click="navigateTo('/pmstenant/' + statement.tenant.id)"
                                      class="dropdown-item"
                                      href="#"
                                  >
                                      <i class="ri-user-line mr-2"></i>View Tenant
                                  </a>

                                  <!-- Normal statement actions -->
                                  <template v-if="!statement.is_void">

                                    <a v-if="statement.status == 0 && statement.water_bill !== null && settleInvoicePermission && statement.balance > 0"
                                      @click="settleTenant(statement)"
                                      class="dropdown-item" href="#">
                                        <i class="ri-check-fill mr-2"></i>Settle Invoice
                                    </a>

                                    <a v-if="statement.status == 0 && statement.paid == 0 && voidInvoicePermission"
                                      @click.prevent="voidStatement(statement)"
                                      class="dropdown-item text-danger" href="#">
                                      <i class="ri-forbid-2-line mr-2"></i>Void Statement
                                    </a>

                                    <a @click="print(statement)" class="dropdown-item" href="#">
                                      <i class="ri-printer-line mr-2"></i>Print Invoice
                                    </a>

                                    <a @click="openMailModal(statement)"
                                      class="dropdown-item" href="#">
                                      <i class="ri-mail-send-line mr-2"></i>Custom Mail
                                    </a>

                                    <a
                                        href="#"
                                        v-if="statement.paid > 0"
                                        @click.prevent="sendSmsReceipt(statement)"
                                        class="dropdown-item"
                                    >
                                        <i class="fas fa-sms mr-2" style="color: darkgreen;"></i>
                                        SMS Receipt
                                        <span class="badge bg-secondary ms-2">
                                            {{ statement.sms_receipts_count || 0 }}
                                        </span>
                                    </a>

                                    <a href="#" v-if="statement.paid > 0"
                                      @click="whatsappReceipt(statement, $event)"
                                      target="_blank" class="dropdown-item">
                                      <i class="ri-whatsapp-fill mr-2"></i>WhatsApp Receipt
                                    </a>

                                    <a href="#" v-if="statement.paid > 0"
                                      @click.prevent="emailReceipt(statement)"
                                      class="dropdown-item">
                                      <i class="ri-mail-fill mr-2"></i>Email Receipt
                                    </a>

                                  </template>

                                  <!-- Voided statement actions -->
                                  <template v-else>

                                    <div class="dropdown-divider"></div>

                                    <span class="dropdown-item-text text-danger">
                                      <i class="ri-forbid-2-line mr-2"></i>
                                      Voided Invoice
                                    </span>
                                    <a
                                      v-if="!statement.replacement_statement_id && replaceInvoicePermission"
                                      @click.prevent="replaceVoidedStatement(statement)"
                                      class="dropdown-item text-success"
                                      href="#"
                                    >
                                      <i class="ri-file-copy-line mr-2"></i>
                                      Create Replacement
                                    </a>

                                    <a
                                      v-if="statement.replacement_statement_id"
                                      @click.prevent="navigateTo('/viewstatement/' + statement.replacement_statement_id)"
                                      class="dropdown-item"
                                      href="#"
                                    >
                                      <i class="ri-external-link-line mr-2"></i>
                                      View Replacement Invoice
                                    </a>                                   

                                    <a @click="print(statement)" class="dropdown-item" href="#">
                                      <i class="ri-printer-line mr-2"></i>Print Void Copy
                                    </a>

                                  </template>

                                  <!-- Audit history -->
                                  <a
                                    @click.prevent="navigateTo('/viewstatementaudit/' + statement.id)"
                                    class="dropdown-item"
                                    href="#"
                                  >
                                    <i class="ri-history-line mr-2"></i>
                                    View Audit History
                                  </a>

                                </div>
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>

                      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                          <div>
                              Showing
                              {{ totalInvoices === 0 ? 0 : ((currentPage - 1) * perPage) + 1 }}
                              to
                              {{ Math.min(currentPage * perPage, totalInvoices) }}
                              of {{ totalInvoices }} invoices
                          </div>

                          <div class="btn-group">
                              <button
                                  type="button"
                                  class="btn btn-outline-primary"
                                  :disabled="currentPage <= 1 || initializing"
                                  @click="changePage(currentPage - 1)"
                              >
                                  Previous
                              </button>

                              <button
                                  type="button"
                                  class="btn btn-outline-secondary"
                                  disabled
                              >
                                  Page {{ currentPage }} of {{ lastPage }}
                              </button>

                              <button
                                  type="button"
                                  class="btn btn-outline-primary"
                                  :disabled="currentPage >= lastPage || initializing"
                                  @click="changePage(currentPage + 1)"
                              >
                                  Next
                              </button>
                          </div>
                      </div>

                      <!-- Totals -->
                      <div v-if="statements.length" class="mt-2">
                        <strong>
                          Total: Due: {{ formatNumber(calculateTotal('total')) }}, 
                          Paid: {{ formatNumber(calculateTotal('paid')) }}, 
                          Bal: {{ formatNumber(calculateTotal('balance')) }}
                        </strong>
                      </div>
                    </div>




                    <!--Settle Invoice Modal -->

<div
  class="modal fade"
  id="settleTenantModal"
  tabindex="-1"
  aria-labelledby="settleTenantModalLabel"
  aria-hidden="true"
>
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow">

      <!-- HEADER -->
      <div class="modal-header bg-light">
        <div>
          <h5 class="modal-title fw-bold" id="settleTenantModalLabel">
            <i class="fas fa-file-invoice-dollar me-2 text-success"></i>
            Settle Invoice
          </h5>
          <small class="text-muted">
            Record and track tenant payments
          </small>
        </div>

        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
          aria-label="Close"
        ></button>
      </div>

      <div class="modal-body">

        <!-- STATEMENT DETAILS -->
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <small class="text-muted">Statement Reference</small>
            <h6 class="fw-bold mb-1">
              #{{ selectedStatement.ref_no }}
            </h6>

            <div v-if="selectedStatement && selectedStatement.tenant">
              <strong>
                {{ selectedStatement.tenant.first_name }}
                {{ selectedStatement.tenant.last_name }}
              </strong>
            </div>

            <small class="text-muted">
              {{ selectedStatement.rent_month || 'Statement' }}
            </small>
          </div>

          <span
            class="badge"
            :class="Number(selectedStatement.balance) <= 0
              ? 'bg-success'
              : 'bg-warning text-dark'"
          >
            {{ Number(selectedStatement.balance) <= 0 ? 'Settled' : 'Outstanding' }}
          </span>
        </div>

        <!-- FINANCIAL SUMMARY -->
        <div class="row g-2 mb-4">

          <div class="col-4">
            <div class="p-3 rounded bg-light h-100">
              <small class="text-muted d-block">Amount Due</small>
              <h6 class="fw-bold mb-0">
                KSh {{ formatNumber(selectedStatement.total || 0) }}
              </h6>
            </div>
          </div>

          <div class="col-4">
            <div class="p-3 rounded bg-light h-100">
              <small class="text-muted d-block">Paid So Far</small>
              <h6 class="fw-bold text-success mb-0">
                KSh {{ formatNumber(selectedStatement.paid || 0) }}
              </h6>
            </div>
          </div>

          <div class="col-4">
            <div class="p-3 rounded bg-light h-100">
              <small class="text-muted d-block">Balance</small>
              <h6 class="fw-bold text-danger mb-0">
                KSh {{ formatNumber(selectedStatement.balance || 0) }}
              </h6>
            </div>
          </div>

        </div>

        <!-- PREVIOUS MONTH POSITION -->
        <div
          v-if="Number(lastmonthBalance) !== 0"
          class="alert py-2"
          :class="Number(lastmonthBalance) < 0 ? 'alert-success' : 'alert-warning'"
        >
          <div v-if="Number(lastmonthBalance) < 0">
            <i class="fas fa-wallet me-2"></i>
            Previous month credit:
            <strong>
              KSh {{ formatNumber(Math.abs(Number(lastmonthBalance))) }}
            </strong>
          </div>

          <div v-else>
            <i class="fas fa-exclamation-circle me-2"></i>
            Previous month arrears:
            <strong>
              KSh {{ formatNumber(Number(lastmonthBalance)) }}
            </strong>
          </div>
        </div>

        <hr>

        <!-- RECORD PAYMENT -->
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="fw-bold mb-0">
            <i class="fas fa-money-bill-wave text-success me-2"></i>
            Record a Payment
          </h6>
          <small class="text-muted">Enter the new transaction</small>
        </div>

        <div class="row g-3">

          <!-- PAYMENT METHOD -->
          <div class="col-md-6">
            <label class="form-label fw-semibold">Payment Method</label>

            <select
              v-model="form.payment_method"
              class="form-select"
            >
              <option value="" disabled>Select payment method</option>
              <option value="Mpesa">MPESA</option>
              <option value="Cash">Cash</option>
              <option value="Bank">Bank Transfer</option>
            </select>

            <small v-if="errors.payment_method" class="text-danger">
              {{ errors.payment_method }}
            </small>
          </div>

          <!-- MPESA CODE -->
          <div class="col-md-6" v-if="form.payment_method === 'Mpesa'">
            <label class="form-label fw-semibold">MPESA Transaction Code</label>

            <input
              type="text"
              v-model="form.mpesa_code"
              class="form-control"
              placeholder="e.g. QAB123XYZ"
            >

            <small v-if="errors.mpesa_code" class="text-danger">
              {{ errors.mpesa_code }}
            </small>
          </div>

          <!-- PAYMENT AMOUNT -->
          <div class="col-md-6">
            <label class="form-label fw-semibold">
              Payment Amount (KSh)
            </label>

            <input
              type="number"
              min="0.01"
              step="0.01"
              v-model="form.cash"
              class="form-control"
              placeholder="Enter amount received"
            >

            <small class="text-muted">
              Enter the amount received in this transaction only.
            </small>

            <small v-if="errors.cash" class="text-danger d-block">
              {{ errors.cash }}
            </small>
          </div>

          <!-- PAYMENT DATE -->
          <div class="col-md-6">
            <label class="form-label fw-semibold">Payment Date</label>

            <input
              type="datetime-local"
              v-model="form.payment_date"
              class="form-control"
            >
          </div>

          <!-- NOTES -->
          <div class="col-12">
            <label class="form-label fw-semibold">Payment Notes (Optional)</label>

            <textarea
              v-model="form.notes"
              class="form-control"
              rows="2"
              placeholder="Additional payment details..."
            ></textarea>
          </div>

        </div>

        <!-- OVERPAYMENT ACTION -->
        <div v-if="Number(lastmonthBalance) < 0" class="mt-3">
          <button
            type="button"
            class="btn btn-outline-success btn-sm"
            @click.prevent="applyOverPayment"
            :disabled="!form.cash"
          >
            <i class="fas fa-wallet me-1"></i>
            Apply Previous Month Credit
          </button>
        </div>

        <!-- PROJECTED BALANCE -->
        <div class="mt-3 p-3 rounded border bg-light">
          <div class="d-flex justify-content-between">
            <span class="text-muted">New payment</span>
            <strong>
              KSh {{ formatNumber(Number(form.cash || 0)) }}
            </strong>
          </div>

          <div class="d-flex justify-content-between mt-2">
            <span class="text-muted">Current statement balance</span>
            <strong>
              KSh {{ formatNumber(Number(selectedStatement.balance || 0)) }}
            </strong>
          </div>

          <hr class="my-2">

          <div class="d-flex justify-content-between">
            <strong>Projected balance after payment</strong>
            <strong class="text-success">
              KSh {{
                formatNumber(
                  Number(selectedStatement.balance || 0) -
                  Number(form.cash || 0)
                )
              }}
            </strong>
          </div>

          <small class="text-muted d-block mt-2">
            This is an estimate. Final balances are calculated by the server
            when the payment is saved.
          </small>
        </div>

        <hr class="my-4">

        <!-- PAYMENT HISTORY -->
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <h6 class="fw-bold mb-0">
              <i class="fas fa-history text-primary me-2"></i>
              Payment History
            </h6>
            <small class="text-muted">
              Previous transactions against this statement
            </small>
          </div>

          <span class="badge bg-primary">
            {{ paymentHistory.length }} Transactions
          </span>
        </div>

        <div v-if="loadingPaymentHistory" class="text-center py-3">
          <div class="spinner-border spinner-border-sm text-primary"></div>
          <small class="text-muted ms-2">Loading payment history...</small>
        </div>

        <div
          v-else-if="paymentHistory.length === 0"
          class="text-center py-4 bg-light rounded"
        >
          <i class="fas fa-receipt fa-2x text-muted mb-2"></i>
          <p class="mb-0 fw-semibold">No payment history found</p>
          <small class="text-muted">
            Payments recorded against this statement will appear here.
          </small>
        </div>

        <div v-else class="table-responsive">
          <table class="table table-sm table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Date</th>
                <th>Method</th>
                <th>Reference</th>
                <th class="text-end">Amount</th>
              </tr>
            </thead>

            <tbody>
              <tr v-for="payment in paymentHistory" :key="payment.id">
<td>
  <div class="fw-semibold">
    {{ formatPaymentDate(payment.payment_date) }}
  </div>
</td>

                <td>
                  <span class="badge bg-light text-dark">
                    {{ payment.payment_method || 'N/A' }}
                  </span>
                </td>

                <td>
                  <small>{{ payment.mpesa_code || '—' }}</small>
                </td>

                <td class="text-end fw-semibold text-success">
                  KSh {{ formatNumber(payment.amount_paid) }}
                </td>
              </tr>
            </tbody>

            <tfoot class="table-light">
              <tr>
                <th colspan="3">Total Recorded Payments</th>
                <th class="text-end">
                  KSh {{
                    formatNumber(
                      paymentHistory.reduce(
                        (sum, payment) => sum + Number(payment.amount_paid || 0),
                        0
                      )
                    )
                  }}
                </th>
              </tr>
            </tfoot>
          </table>
        </div>

      </div>

      <!-- FOOTER -->
      <div class="modal-footer bg-light">

        <button
          type="button"
          class="btn btn-secondary"
          data-bs-dismiss="modal"
        >
          Close
        </button>

        <button
          type="button"
          class="btn btn-success"
          :disabled="loading || mailing || !form.cash || !form.payment_method"
          @click.prevent="confirmSettleTenant"
        >
          <i class="fas fa-print me-1"></i>
          Settle & Print
        </button>

        <button
          type="button"
          class="btn btn-primary"
          :disabled="loading || mailing || !form.cash || !form.payment_method"
          @click.prevent="mailSettleTenant"
        >
          <span v-if="loading || mailing">
            <i class="fas fa-spinner fa-spin me-1"></i>
            Processing...
          </span>

          <span v-else>
            <i class="fas fa-envelope me-1"></i>
            Settle & Mail
          </span>
        </button>

      </div>

    </div>
  </div>
</div>


                    <!--Edit Invoice Modal -->
                    <div class="modal fade" id="EditInvoiceModal" tabindex="-1" aria-labelledby="EditInvoiceModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="EditInvoiceModalLabel">Edit Invoice</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p>#{{selectedStatement.ref_no}}</p>
                            <p>{{ tenant}}</p>
                            <p v-if="selectedStatement">
                              <div class="row">
                                <div class="col-sm-6">
                                  <strong>Amount Due(Inclusive of Water Bill):</strong> 
                                 <input type="text" name="total" v-model="form.total" class="form-control">
                                </div>
                                <div class="col-sm-6">
                                 <strong>Amount Paid:</strong>
                                 <input type="text" name="paid" v-model="form.paid" class="form-control">
                                </div>
                              </div>   
                            </p>
                            <p v-if="selectedStatement">
                              <div class="row">
                                <div class="col-sm-6">
                                  <strong>Balance:</strong> 
                                 <input type="text" name="balance" v-model="form.balance" class="form-control">
                                </div>
                                <div class="col-sm-6">
                                 <strong>Water Bill:</strong>
                                 <input type="text" name="water_bill" v-model="form.water_bill" class="form-control">
                                </div>
                              </div>   
                            </p>

                            <p v-if="selectedStatement">
                              <div class="row">
                                <div class="col-sm-6">
                                  <strong>Prev. Arrears:</strong> 
                                 <input type="text" name="prev_arrears" v-model="form.prev_arrears" class="form-control">
                                </div>
                                <div class="col-sm-6">
                                 <strong>Overpayment:</strong>
                                 <input type="text" name="overpayment" v-model="form.overpayment" class="form-control">
                                </div>
                              </div>   
                            </p>

                            

                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click.prevent="confirmEditInvoice">Save changes</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Custom Mail Modal -->
                    <div class="modal fade" id="customMailModal" tabindex="-1" aria-labelledby="customMailModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="customMailModalLabel">Send Custom Mail</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="customMailForm" v-on:submit.prevent="submitCustomMail" enctype="multipart/form-data">
                                        <!-- To Input -->
                                        <div class="mb-3">
                                            <label v-if="toEmail" for="emailSubject" class="form-label">To: {{ toEmail }} for {{ toName }}</label>
                                            <label v-else for="emailSubject" class="form-label" style="color: red;">Please provide a valid email address for {{ toName }}</label>
                                        </div>

                                        <!-- Subject Input -->
                                        <div class="mb-3">
                                            <label for="emailSubject" class="form-label">Email Subject</label>
                                            <input type="text" class="form-control" id="emailSubject" v-model="emailSubject" />
                                            <div v-if="errors.emailSubject" class="text-danger">{{ errors.emailSubject }}</div>
                                        </div>

                                        <!-- Email Body Input -->
                                        <div class="mb-3">
                                            <label for="emailBody" class="form-label">Email Body</label>
                                            <textarea class="form-control" id="emailBody" v-model="emailBody" rows="3"></textarea>
                                            <div v-if="errors.emailBody" class="text-danger">{{ errors.emailBody }}</div>
                                        </div>

                                        <!-- File Attachment Input -->
                                        <div class="mb-3">
                                            <label for="fileAttachment" class="form-label">Attach File</label>
                                            <input type="file" class="form-control" id="fileAttachment" @change="handleFileUpload" />
                                            <div v-if="errors.file" class="text-danger">{{ errors.file }}</div>
                                        </div>

                                        <input type="hidden" v-model="selectedInvoiceId" />
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button class="btn btn-primary" type="button" style="background-color: darkgreen; border-color: darkgreen;" @click="submitCustomMail">
                                    <span v-if="loading">
                                      <i class="fa fa-spinner fa-spin"></i> Mailing...
                                    </span>

                                    <span v-else>
                                      Send Mail
                                    </span>
                                    </button>    
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="modal fade"
                        id="smsReminderModal"
                        tabindex="-1"
                        aria-labelledby="smsReminderModalLabel"
                        aria-hidden="true"
                    >
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title" id="smsReminderModalLabel">
                                        <i class="fas fa-sms me-2 text-success"></i>
                                        SMS Invoice Reminder
                                    </h5>
                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"
                                    ></button>
                                </div>

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Tenant</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            :value="smsStatement?.tenant
                                                ? `${smsStatement.tenant.first_name} ${smsStatement.tenant.last_name}`
                                                : ''"
                                            readonly
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            :value="smsStatement?.tenant?.phone_number || ''"
                                            readonly
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Subject</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            v-model="smsSubject"
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">SMS Message</label>
                                        <textarea
                                            class="form-control"
                                            rows="6"
                                            v-model="smsMessage"
                                            maxlength="5000"
                                        ></textarea>

                                        <small class="text-muted">
                                            {{ smsMessage.length }} characters
                                        </small>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button
                                        type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal"
                                    >
                                        Cancel
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-success"
                                        @click="confirmSendSmsReminder"
                                        :disabled="sendingSms || !smsMessage.trim()"
                                    >
                                        <span v-if="sendingSms">
                                            <i class="fas fa-spinner fa-spin me-1"></i>
                                            Sending...
                                        </span>
                                        <span v-else>
                                            <i class="fas fa-paper-plane me-1"></i>
                                            Send SMS
                                        </span>
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div
                        class="modal fade"
                        id="smsReceiptModal"
                        tabindex="-1"
                        aria-labelledby="smsReceiptModalLabel"
                        aria-hidden="true"
                    >
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title" id="smsReceiptModalLabel">
                                        <i class="fas fa-receipt me-2 text-success"></i>
                                        SMS Payment Receipt
                                    </h5>

                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"
                                    ></button>
                                </div>

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <label class="form-label">Tenant</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            :value="smsReceiptStatement?.tenant
                                                ? `${smsReceiptStatement.tenant.first_name} ${smsReceiptStatement.tenant.last_name}`
                                                : ''"
                                            readonly
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            :value="smsReceiptStatement?.tenant?.phone_number || ''"
                                            readonly
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Subject</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            v-model="smsReceiptSubject"
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">SMS Message</label>
                                        <textarea
                                            class="form-control"
                                            rows="7"
                                            maxlength="5000"
                                            v-model="smsReceiptMessage"
                                        ></textarea>

                                        <small class="text-muted">
                                            {{ smsReceiptMessage.length }} characters
                                        </small>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button
                                        type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal"
                                    >
                                        Cancel
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-success"
                                        @click="confirmSendSmsReceipt"
                                        :disabled="sendingSmsReceipt || !smsReceiptMessage.trim()"
                                    >
                                        <span v-if="sendingSmsReceipt">
                                            <i class="fas fa-spinner fa-spin me-1"></i>
                                            Sending...
                                        </span>

                                        <span v-else>
                                            <i class="fas fa-paper-plane me-1"></i>
                                            Send Receipt
                                        </span>
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div
                        class="modal fade"
                        id="bulkSmsReminderModal"
                        tabindex="-1"
                        aria-labelledby="bulkSmsReminderModalLabel"
                        aria-hidden="true"
                    >
                        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title" id="bulkSmsReminderModalLabel">
                                        <i class="fas fa-sms me-2 text-success"></i>
                                        Bulk SMS Invoice Reminders
                                    </h5>

                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        :disabled="sendingBulkSms"
                                    ></button>
                                </div>

                                <div class="modal-body">

                                    <div class="alert alert-info">
                                        You are about to send reminders to
                                        <strong>{{ bulkSmsRecipients.length }}</strong> tenants.
                                        Each message is personalized using the tenant's invoice details.
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">
                                            Message Template
                                        </label>

                                        <textarea
                                            class="form-control"
                                            rows="4"
                                            v-model="bulkSmsTemplate"
                                            maxlength="2000"
                                            :disabled="sendingBulkSms"
                                        ></textarea>

                                        <small class="text-muted">
                                            Available placeholders:
                                            <code>{name}</code>,
                                            <code>{month}</code>,
                                            <code>{balance}</code>,
                                            <code>{dueDate}</code>
                                        </small>
                                    </div>

                                    <hr>

                                    <h6 class="mb-3">Message Preview</h6>

                                    <div
                                        v-for="recipient in bulkSmsPreviews"
                                        :key="recipient.id"
                                        class="border rounded p-3 mb-3"
                                    >
                                        <div class="d-flex justify-content-between flex-wrap mb-2">
                                            <strong>{{ recipient.name }}</strong>
                                            <small class="text-muted">{{ recipient.phone }}</small>
                                        </div>

                                        <div class="small text-muted mb-2">
                                            Outstanding balance:
                                            KSh {{ recipient.balance }}
                                        </div>

                                        <div class="bg-light rounded p-2">
                                            {{ recipient.message }}
                                        </div>
                                    </div>

                                    <div v-if="bulkSmsRecipients.length === 0" class="alert alert-warning">
                                        There are no recipients remaining to send.
                                    </div>

                                    <div v-if="bulkSmsFailures.length" class="alert alert-warning">
                                        <strong>Some messages were not sent.</strong>
                                        You can retry the remaining recipients.
                                        <ul class="mb-0 mt-2">
                                            <li v-for="failure in bulkSmsFailures" :key="failure.id">
                                                {{ failure.name }}: {{ failure.error }}
                                            </li>
                                        </ul>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button
                                        type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal"
                                        :disabled="sendingBulkSms"
                                    >
                                        Close
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-success"
                                        @click="confirmBulkSmsReminders"
                                        :disabled="sendingBulkSms || bulkSmsRecipients.length === 0"
                                    >
                                        <span v-if="sendingBulkSms">
                                            <i class="fas fa-spinner fa-spin me-1"></i>
                                            Sending {{ bulkSmsProgress }} of {{ bulkSmsTotal }}...
                                        </span>

                                        <span v-else>
                                            <i class="fas fa-paper-plane me-1"></i>
                                            Send {{ bulkSmsRecipients.length }} SMS
                                        </span>
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>
                    
                  </div>
                </div><!-- End Top Selling -->
    
          </div>
        </section>
    </TheMaster>
</template>
    
<script>
  import TheMaster from "@/components/dashboard/TheMaster.vue";
  import axios from "axios";
import Swal from 'sweetalert2';
import "jquery/dist/jquery.min.js";
import "datatables.net-dt/js/dataTables.dataTables";
import "datatables.net-dt/css/jquery.dataTables.min.css";
import $ from "jquery";
import moment from 'moment';
import jsPDF from 'jspdf';
import * as XLSX from 'xlsx';
import aprilLogo from '@/assets/img/april-logo.jpeg';

const toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000
});

window.toast = toast;

export default {
  data(){
    return {
paymentHistory: [],
loadingPaymentHistory: false,      
      selectedSmsReminderIds: [],

      bulkSmsRecipients: [],
      bulkSmsFailures: [],

      bulkSmsTemplate:
          'Dear {name}, this is a reminder that your rent invoice for {month} has an outstanding balance of KSh {balance}. Kindly make payment by {dueDate}. Thank you. April Properties Ltd.',

      sendingBulkSms: false,
      bulkSmsProgress: 0,
      bulkSmsTotal: 0,      
      smsReceiptStatement: null,
      smsReceiptSubject: '',
      smsReceiptMessage: '',
      sendingSmsReceipt: false,      
      smsStatement: null,
      smsSubject: '',
      smsMessage: '',
      sendingSms: false,      
      searchTerm: '',
      currentPage: 1,
      lastPage: 1,
      totalInvoices: 0,
      perPage: 50,
      statements: [],
      awaitinginvoicing: [],
      invoicestosettlesmsnotsent: [],
      invoicestosettlesmssent: [],
      collectedTotal: 0,
      expensesTotal: 0,
      user: [],
      authorizationCode: '',
      accessToken: '',
      selectedStatement: {}, // Initialize as an empty object
      property: '',
      logoBase64: '',
      paymentMethod: '',
      accountNo: '',
      paybillNo: '',
      name: '',
      tenant: '',
      phoneNumber: '',
      unitNumber: '',
      refNo: '',
      details: '',
      date: '',
      status: '',
      paid: '',
      balance: '',
      total: '',
      emailBody: '',
      emailSubject : '',
      toEmail: '',
      toName: '',
      file: '',
      isAmountValid: true,
      lastmonthstatement: [],
      lastmonthBalance: '',
      overPayment: false,
      loading: false,
      isLoading: false, // Loading state
      mailing: false,
      emailing: false,
      initializing: true,


      form: {
        payment_method: '',
        cash: '',
        mpesa_code: '',
        balance: '',
        amountPaid: '',
        balAmount: '',
        prev_arrears: '',
        overpayment: '',
        payment_date: '',
        notes: ''
      },
      errors: {
        cash: '',
        mpesa_code: '',
        emailSubject: '',
        emailBody: '',
        file: '',
      },
      settleInvoicePermission: '',
      editInvoicePermission: '',
      deleteInvoicePermission: '',
      voidInvoicePermission: true,
      replaceInvoicePermission: true,
    }
  },
  methods: {
formatPaymentDate(date) {
    if (!date) return '—';

    const parsedDate = new Date(date);

    if (isNaN(parsedDate.getTime())) return '—';

    return parsedDate.toLocaleString('en-KE', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    });
},    
async loadPaymentHistory(statementId) {
    this.loadingPaymentHistory = true;
    this.paymentHistory = [];

    try {
        const response = await axios.get(
            `/api/pmspaymenthistory/${statementId}`
        );

        this.paymentHistory = response.data.payments || [];

    } catch (error) {
        console.error('Error loading payment history:', error);

        this.paymentHistory = [];

        toast.fire(
            'Error!',
            'Unable to load payment history.',
            'error'
        );

    } finally {
        this.loadingPaymentHistory = false;
    }
},    
    isEligibleForSmsReminder(statement) {
        if (!statement) return false;

        return (
            !statement.is_void &&
            Number(statement.status) === 0 &&
            Number(statement.balance) > 0 &&
            !!statement.tenant &&
            !!statement.tenant.phone_number
        );
    },

    toggleSmsReminderSelection(id, checked) {
        const invoiceId = String(id);

        if (checked) {
            if (!this.selectedSmsReminderIds.includes(invoiceId)) {
                this.selectedSmsReminderIds.push(invoiceId);
            }
        } else {
            this.selectedSmsReminderIds =
                this.selectedSmsReminderIds.filter(item => item !== invoiceId);
        }
    },

    toggleAllSmsReminders(checked) {
        const eligibleIds = this.eligibleSmsStatements.map(
            statement => String(statement.id)
        );

        if (checked) {
            this.selectedSmsReminderIds = [
                ...new Set([
                    ...this.selectedSmsReminderIds,
                    ...eligibleIds
                ])
            ];
        } else {
            this.selectedSmsReminderIds =
                this.selectedSmsReminderIds.filter(
                    id => !eligibleIds.includes(id)
                );
        }
    },

    openBulkSmsReminderModal() {
        const selected = this.statements.filter(statement =>
            statement &&
            this.selectedSmsReminderIds.includes(String(statement.id)) &&
            this.isEligibleForSmsReminder(statement)
        );

        if (!selected.length) {
            Swal.fire(
                'No Eligible Invoices',
                'Select at least one eligible invoice from the current results.',
                'warning'
            );
            return;
        }

        this.bulkSmsRecipients = selected;
        this.bulkSmsFailures = [];
        this.bulkSmsProgress = 0;
        this.bulkSmsTotal = selected.length;

        const modalElement = document.getElementById('bulkSmsReminderModal');

        bootstrap.Modal.getOrCreateInstance(modalElement).show();
    },
    async confirmBulkSmsReminders() {
        if (this.sendingBulkSms || !this.bulkSmsRecipients.length) {
            return;
        }

        this.sendingBulkSms = true;
        this.bulkSmsProgress = 0;
        this.bulkSmsTotal = this.bulkSmsRecipients.length;
        this.bulkSmsFailures = [];

        const failedRecipients = [];
        let successfulCount = 0;

        // Use a snapshot so the preview stays stable during sending.
        const previews = [...this.bulkSmsPreviews];

        try {
            for (const recipient of previews) {
                const statement = this.bulkSmsRecipients.find(
                    item => item.id === recipient.id
                );

                try {
                    const response = await axios.post(
                        `/api/pmsstatement/${recipient.id}/send-sms`,
                        {
                            type: 'reminder',
                            subject: 'Invoice Payment Reminder',
                            message: recipient.message
                        }
                    );

                    if (!response.data.status) {
                        throw new Error(
                            response.data.message || 'SMS could not be sent.'
                        );
                    }

                    successfulCount++;

                } catch (error) {
                    const failure = {
                        id: recipient.id,
                        name: recipient.name,
                        error: error.response?.data?.message ||
                            error.message ||
                            'SMS sending failed.'
                    };

                    failedRecipients.push(statement);
                    this.bulkSmsFailures.push(failure);
                }

                this.bulkSmsProgress++;
            }

            // Refresh the invoice list so the SMS counts are updated.
            await this.loadLists(this.currentPage);

            if (failedRecipients.length === 0) {
                const modalElement = document.getElementById('bulkSmsReminderModal');
                bootstrap.Modal.getInstance(modalElement)?.hide();

                this.selectedSmsReminderIds = [];
                this.bulkSmsRecipients = [];
                this.bulkSmsFailures = [];

                Swal.fire({
                    icon: 'success',
                    title: 'Bulk SMS Completed',
                    text: `${successfulCount} invoice reminders were processed successfully.`
                });

            } else {
                // Retain only failed recipients for a possible retry.
                this.bulkSmsRecipients = failedRecipients;
                this.selectedSmsReminderIds = failedRecipients.map(item => item.id);

                Swal.fire({
                    icon: 'warning',
                    title: 'Bulk SMS Partially Completed',
                    text: `${successfulCount} messages processed successfully; ${failedRecipients.length} failed. The failed recipients remain in the preview for retry.`
                });
            }

        } finally {
            this.sendingBulkSms = false;
        }
    },    
    sendSmsReceipt(statement) {
        if (!statement.tenant) {
            Swal.fire(
                'Missing Tenant',
                'No tenant is associated with this invoice.',
                'warning'
            );
            return;
        }

        if (!statement.tenant.phone_number) {
            Swal.fire(
                'Missing Phone Number',
                'This tenant has no registered phone number.',
                'warning'
            );
            return;
        }

        if (Number(statement.paid) <= 0) {
            Swal.fire(
                'No Payment',
                'There is no recorded payment for this invoice.',
                'warning'
            );
            return;
        }

        this.smsReceiptStatement = statement;
        this.smsReceiptSubject = 'Rent Payment Receipt';

        const tenantName =
            `${statement.tenant.first_name} ${statement.tenant.last_name}`;

        const amountPaid = this.formatNumber(statement.paid);
        const balance = this.formatNumber(statement.balance);
        const rentMonth = statement.rent_month || 'the current month';

        // Property 5 uses unit-level payment details.
        const isSpecialProperty = Number(statement.pms_property_id) === 5;

        const paybill = isSpecialProperty
            ? statement.unit?.paybill_number
            : statement.property?.paybill_number;

        const accountNumber = isSpecialProperty
            ? statement.unit?.account_number
            : statement.property?.account_number;

        let message =
            `Dear ${tenantName}, we acknowledge receipt of KSh ${amountPaid} ` +
            `towards your rent for ${rentMonth}. ` +
            `Your outstanding balance is KSh ${balance}.`;

        if (paybill && accountNumber) {
            message +=
                ` Payment details: M-Pesa Paybill ${paybill}, ` +
                `Account ${accountNumber}.`;
        }

        message += ' Thank you. April Properties Ltd.';

        this.smsReceiptMessage = message;

        const modalElement = document.getElementById('smsReceiptModal');
        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        modal.show();
    },
    async confirmSendSmsReceipt() {
        if (!this.smsReceiptStatement || !this.smsReceiptMessage.trim()) {
            return;
        }

        this.sendingSmsReceipt = true;

        try {
            const response = await axios.post(
                `/api/pmsstatement/${this.smsReceiptStatement.id}/send-sms`,
                {
                    type: 'receipt',
                    subject: this.smsReceiptSubject,
                    message: this.smsReceiptMessage,
                }
            );

            if (!response.data.status) {
                throw new Error(
                    response.data.message || 'SMS receipt could not be sent.'
                );
            }

            const modalElement = document.getElementById('smsReceiptModal');
            bootstrap.Modal.getInstance(modalElement)?.hide();

            this.smsReceiptStatement = null;
            this.smsReceiptSubject = '';
            this.smsReceiptMessage = '';

            await this.loadLists(this.currentPage);

            Swal.fire({
                icon: 'success',
                title: 'Receipt Sent',
                text: 'The payment receipt SMS was processed successfully.',
            });

        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Receipt Not Sent',
                text: error.response?.data?.message ||
                    error.message ||
                    'An error occurred while sending the SMS.',
            });

            // Modal remains open for review or retry.

        } finally {
            this.sendingSmsReceipt = false;
        }
    },    
    sendSmsReminder(statement) {
        if (!statement.tenant) {
            Swal.fire('Missing Tenant', 'No tenant is associated with this invoice.', 'warning');
            return;
        }

        if (!statement.tenant.phone_number) {
            Swal.fire('Missing Phone Number', 'This tenant has no registered phone number.', 'warning');
            return;
        }

        this.smsStatement = statement;
        this.smsSubject = 'Invoice Payment Reminder';

        const tenantName = `${statement.tenant.first_name} ${statement.tenant.last_name}`;
        const amountDue = this.formatNumber(statement.balance);
        const rentMonth = statement.rent_month || 'the current month';

        const dueDate = this.calculateDueDate
            ? this.calculateDueDate(rentMonth)
            : '';

        this.smsMessage =
            `Dear ${tenantName}, this is a reminder that your rent invoice for ${rentMonth} has an outstanding balance of KSh ${amountDue}. ` +
            (dueDate ? `Kindly make payment by ${dueDate}. ` : '') +
            `Thank you. April Properties Ltd.`;

        const modalElement = document.getElementById('smsReminderModal');
        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        modal.show();
    },
    async confirmSendSmsReminder() {
        if (!this.smsStatement || !this.smsMessage.trim()) {
            return;
        }

        this.sendingSms = true;

        try {
            const response = await axios.post(
                `/api/pmsstatement/${this.smsStatement.id}/send-sms`,
                {
                    type: 'reminder',
                    subject: this.smsSubject,
                    message: this.smsMessage,
                }
            );

            if (!response.data.status) {
                throw new Error(response.data.message || 'SMS could not be sent.');
            }

            Swal.fire({
                icon: 'success',
                title: 'SMS Sent',
                text: response.data.message,
            });

            const modalElement = document.getElementById('smsReminderModal');
            bootstrap.Modal.getInstance(modalElement)?.hide();

            this.smsStatement = null;
            this.smsSubject = '';
            this.smsMessage = '';

            await this.loadLists(this.currentPage);

        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'SMS Not Sent',
                text: error.response?.data?.message ||
                    error.message ||
                    'An error occurred while sending the SMS.',
            });

            // Keep the modal open so the message can be reviewed or retried.
        } finally {
            this.sendingSms = false;
        }
    },    
    async replaceVoidedStatement(statement) {
        const result = await Swal.fire({
            title: 'Create Replacement Invoice?',
            text: `A new invoice will be created to replace ${statement.ref_no}. The original voided invoice will remain in the system.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Create Replacement',
            cancelButtonText: 'Cancel',
            confirmButtonColor: 'darkgreen'
        });

        if (!result.isConfirmed) return;

        try {
            const response = await axios.post(
                `/api/pmsstatement/${statement.id}/replace`
            );

            await Swal.fire({
                icon: 'success',
                title: 'Replacement Created',
                text: response.data.message
            });

            this.loadLists();

        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Replacement Failed',
                text: error.response?.data?.message
                    || 'Unable to create replacement invoice.'
            });
        }
    },    
    async voidStatement(statement) {
        const { value: reason } = await Swal.fire({
            title: 'Void Statement?',
            text: `You are about to void statement #${statement.id}. This action will be recorded in the audit trail.`,
            input: 'textarea',
            inputLabel: 'Reason for voiding',
            inputPlaceholder: 'Enter the reason for voiding this statement...',
            inputAttributes: {
                maxlength: 1000
            },
            showCancelButton: true,
            confirmButtonText: 'Void Statement',
            confirmButtonColor: '#dc3545',
            cancelButtonText: 'Cancel',
            inputValidator: (value) => {
                if (!value || !value.trim()) {
                    return 'Please provide a reason for voiding.';
                }
            }
        });

        if (!reason) return;

        try {
            const response = await axios.put(
                `/api/pmsstatement/${statement.id}/void`,
                { reason: reason.trim() }
            );

            Swal.fire(
                'Voided!',
                response.data.message,
                'success'
            );

            // Refresh your statements list
            this.loadLists();

        } catch (error) {
            Swal.fire(
                'Unable to Void',
                error.response?.data?.message || 'Something went wrong.',
                'error'
            );
        }
    },    
    navigateTo(location){
        this.$router.push(location)
    },
    async emailReceipt(statement) {
        // Set the specific statement's loading to true
        this.dueAmount = statement.total;
        this.dueBalance = statement.balance;
        this.dueWater = statement.water_bill;
        this.tenantId = statement.pms_tenant_id;
        this.rentMonth = statement.rent_month;
        this.details = statement.details;
        this.refNo = statement.ref_no;
        this.createdAt = statement.created_at;
        this.invoicedAt = statement.updated_at;
        this.paidAt = statement.paid_at;
        this.propertyId = statement.pms_property_id;
        this.unitId = statement.pms_unit_id;
        this.waterBillAmount = statement.water_bill;
        if(this.waterBillAmount == 0)
          {
            this.water = '';
          }
          else
          {
            this.water = '(Incl. Water Bill)';
          }

        // Check if tenantEmail is provided
        if (!statement.tenant.email_address) {
            Swal.fire({
                title: 'Error sending email',
                text: 'Please ensure ' + statement.tenant.first_name + ' ' + statement.tenant.last_name + ' has a valid email address. To update, click on View Tenant on the Action button',
                icon: 'warning',
            });
            return;
        }

        this.emailing = true;
        // Calculate the due date (5th of the rent month)
        this.dueDate = this.calculateDueDate(statement.rent_month);

        // Check the property ID and get the relevant info
        if (statement.pms_property_id == 5) {
            this.accountNo = statement.unit.account_number;
            this.paybillNo = statement.unit.paybill_number;
        } else {
            this.accountNo = statement.property.account_number;
            this.paybillNo = statement.property.paybill_number;
        }
        
        // Generate the invoice content and create a Blob
        const invoiceContent = this.buildReceiptContent();
        const blob = new Blob([invoiceContent], { type: 'text/html' });
        const file = new File([blob], 'invoice.html', { type: 'text/html' });

        // Prepare form data to send the email request to the backend
        const formData = new FormData();
        formData.append('name', statement.tenant.first_name + ' ' + statement.tenant.last_name);
        formData.append('email', statement.tenant.email_address); // For prod
        // formData.append('email', 'mmosobo@gmail.com'); // For testing
        formData.append('due_water', this.dueWater);
        formData.append('due_amount', this.dueAmount);
        formData.append('account_no', this.accountNo);
        formData.append('paybill_no', this.paybillNo);
        formData.append('subject', this.rentMonth + ' Invoice Payment Confirmation');
        formData.append('message', 'Dear ' + statement.tenant.first_name + ' ' + statement.tenant.last_name + ', this is a payment confirmation that ' + this.formatNumber(statement.paid) + ' was paid on ' + this.format_date(statement.paid_at) + ' for your invoice #' + this.refNo  +'. Your current balance is ' + this.formatNumber(this.dueBalance) + '. To service this invoice, pay via M-Pesa paybill number: ' + this.paybillNo + ' account number: ' + this.accountNo + ' amount: ' + this.formatNumber(this.dueBalance));
        formData.append('invoice', file);

        try {
            // Send the email
            await axios.post('/api/send-tenantinvoice', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            });

            // Increment the email_receipt_count in the pms_statements table
            await axios.post('/api/update-email-receipt-count', { 
              id: statement.id,
              tenantId: statement.tenant.id,
              subject: this.rentMonth + ' Invoice Payment Confirmation',
              message: 'Dear ' + statement.tenant.first_name + ' ' + statement.tenant.last_name + ', this is a payment confirmation that ' + this.formatNumber(statement.paid) + ' was paid on ' + this.format_date(statement.paid_at) + ' for your invoice #' + this.refNo  +'. Your current balance is ' + this.formatNumber(this.dueBalance) + '. To service this invoice, pay via M-Pesa paybill number: ' + this.paybillNo + ' account number: ' + this.accountNo + ' amount: ' + this.formatNumber(this.dueBalance), 
            });

            toast.fire(
                'To: ' + statement.tenant.email_address,
                'Email has been sent successfully.',
                'success'
            );
        } catch (error) {
            Swal.fire({
                title: 'Error sending email',
                text: error.response?.data?.message || error.message,
                icon: 'warning',
            });
        } finally {
            this.emailing = false; // Stop loading in both success and error cases
        }
    },
    async whatsappReceipt(statement, event) {
        // Prevent the default anchor behavior
        event.preventDefault();

        this.unitId = statement.pms_unit_id;
        this.rentMonth = statement.rent_month;

        // Ensure the tenant's phone number exists
        if (!statement.tenant || !statement.tenant.phone_number) {
            Swal.fire({
                title: 'Error sending WhatsApp',
                text: 'Please ensure ' + (statement.tenant ? statement.tenant.first_name : 'the tenant') + ' has a valid phone number',
                icon: 'warning',
            });
            return;
        }

        // Check the property ID and get the relevant info
        if (statement.pms_property_id == 5) {
            this.accountNo = statement.unit.account_number;
            this.paybillNo = statement.unit.paybill_number;
        } else {
            this.accountNo = statement.property.account_number;
            this.paybillNo = statement.property.paybill_number;
        }

        // Calculate the due date (5th of the rent month)
        this.dueDate = this.calculateDueDate(this.rentMonth);

        // Prepare the message with a more professional format
        const message = `Dear ${statement.tenant.first_name} ${statement.tenant.last_name},\n\n` +
            `${this.formatNumber(statement.paid)} was paid for ${statement.rent_month} rent. ` +
            ` Your current balance is ${this.formatNumber(statement.balance)}.\n\n` +
            `Payment via M-Pesa Paybill Number: ${this.paybillNo},\n` +
            `Account Number: ${this.accountNo}, for the amount of ${this.formatNumber(statement.balance)}.\n\n` +
            `April Properties`;

        // WhatsApp URL scheme with tenant's phone number and the encoded message
        const whatsappUrl = `https://api.whatsapp.com/send?phone=${statement.tenant.phone_number}&text=${encodeURIComponent(message)}`;

        try {
            // Open the WhatsApp URL in a new tab
            window.open(whatsappUrl, '_blank');

            // Increment the WhatsApp receipt count in the pms_statements table
            await axios.post('/api/update-whatsapp-receipt-count', { 
              id: statement.id,
              tenantId: statement.tenant.id,
              subject: this.rentMonth + ' Invoice Payment Confirmation',
              message: message,

                });

            toast.fire(
                'WhatsApp message sent to: ' + statement.tenant.phone_number,
                'WhatsApp message has been sent successfully.',
                'success'
            );
        } catch (error) {
            Swal.fire({
                title: 'Error sending WhatsApp',
                text: error.response?.data?.message || error.message,
                icon: 'warning',
            });
        }
    },
    openMailModal(statement) {
        console.log("asp", statement)
        this.toEmail = statement.tenant.email_address;
        this.toName = statement.tenant.first_name + " " + statement.tenant.last_name; 
        this.emailBody = ''; // Reset email body
        this.emailSubject = ''; // Reset email subject
        const modal = new bootstrap.Modal(document.getElementById('customMailModal'));
        modal.show(); // Show the modal
    },
    async submitCustomMail() {
        // Clear previous errors
        this.errors = {};

        // Validate subject
        if (!this.emailSubject) {
            this.errors.emailSubject = 'Email subject is required.';
            return;
        }

        // Validate body
        if (!this.emailBody) {
            this.errors.emailBody = 'Email body is required.';
            return;
        }

        // Validate file
        if (!this.file) {
            this.errors.file = 'File attachment is required.';
            return;
        }

        // Check if tenantEmail is provided
        if (!this.toEmail) {
            this.loading = false; // Stop loading on error
            Swal.fire({
                title: 'Error sending email',
                text: 'Please ensure ' + this.toName + ' has a valid email address. To update, click on View Tenant on the Action button.',
                icon: 'warning',
            });
            return;
        }

        // Prepare form data
        const formData = new FormData();
        formData.append('email', this.toEmail);
        formData.append('subject', this.emailSubject);
        formData.append('message', this.emailBody);
        // formData.append('invoiceId', this.selectedInvoiceId);

        if (this.file) {
            formData.append('file', this.file);
        }

        // Try to send the email
        try {
            this.loading = true; // Set loading state
            await axios.post('/api/send-custom-mail', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                },
            });

            // Close the modal using existing modal instance
            const modalEl = document.getElementById('customMailModal');
            const modal = bootstrap.Modal.getInstance(modalEl); // Use existing instance
            modal.hide(); // Hide the modal

            // Show success message
            toast.fire({
                title: 'To: '+ this.toEmail,
                text: 'Email has been sent successfully.',
                icon: 'success',
            });

            // Reset form fields after submission
            this.emailSubject = '';
            this.emailBody = '';
            this.selectedInvoiceId = '';
            this.file = null;
            this.loading = false; // Stop loading after successful send

        } catch (error) {
            this.loading = false; // Stop loading on error
            console.error('Error sending email:', error);
            Swal.fire({
                title: 'Error',
                text: error.response.data.message,
                icon: 'error',
            });
        }
    },

    handleFileUpload(event) {
        this.file = event.target.files[0]; // Get the first selected file
    },
    async generateWhatsAppLink(statement, event) {
        // Prevent the default anchor behavior
        event.preventDefault();

        this.unitId = statement.pms_unit_id;
        this.rentMonth = statement.rent_month;

        // Ensure the tenant's phone number exists
        if (!statement.tenant || !statement.tenant.phone_number) {
            Swal.fire({
                title: 'Error sending WhatsApp',
                text: 'Please ensure ' + (statement.tenant ? statement.tenant.first_name : 'the tenant') + ' has a valid phone number',
                icon: 'warning',
            });
            return;
        }

        // Check the property ID and get the relevant info
        if (statement.pms_property_id == 5) {
            this.accountNo = statement.unit.account_number;
            this.paybillNo = statement.unit.paybill_number;
        } else {
            this.accountNo = statement.property.account_number;
            this.paybillNo = statement.property.paybill_number;
        }

        // Calculate the due date (5th of the rent month)
        this.dueDate = this.calculateDueDate(this.rentMonth);

        // Prepare the message with a more professional format
        const message = `Dear ${statement.tenant.first_name} ${statement.tenant.last_name},\n\n` +
            `Your invoice for ${statement.rent_month}` +
            ` is due on or before ${this.dueDate}.\n\n` +
            `Please make your payment via M-Pesa Paybill Number: ${this.paybillNo},\n` +
            `Account Number: ${this.accountNo}, for the amount of ${this.formatNumber(statement.total)}.\n\n` +
            `April Properties`;

        // WhatsApp URL scheme with tenant's phone number and the encoded message
        const whatsappUrl = `https://api.whatsapp.com/send?phone=${statement.tenant.phone_number}&text=${encodeURIComponent(message)}`;

        try {
            // Open the WhatsApp URL in a new tab
            window.open(whatsappUrl, '_blank');

            // Increment the WhatsApp count in the pms_statements table
            await axios.post('/api/update-whatsapp-count', { 
              id: statement.id,
              tenantId: statement.tenant.id,
              subject: this.rentMonth + ' Invoice Payment Reminder',
              message: message,
              });

            toast.fire(
                'WhatsApp message sent to: ' + statement.tenant.phone_number,
                'WhatsApp message has been sent successfully.',
                'success'
            );

            // Register activity after whatsapp sending
              const payload = {
                description: `${this.current_user} sent a WhatsApp invoice reminder to tenant ID ${statement.tenant.id}`,
                user_id: this.current_user_id,
              };

              axios.post('api/activity', payload).then((response) => {
                console.log(response)
              })

              this.loadLists();

        } catch (error) {
            Swal.fire({
                title: 'Error sending WhatsApp',
                text: error.response?.data?.message || error.message,
                icon: 'warning',
            });
        }
    },

    buildInvoiceContent() {
      // Determine whether to include the row
      const logoBase64 = this.logoBase64 || ''; // Fallback if no logo is provided
      const watermarkText = 'INVOICE';
      // Build the HTML content for the receipt
      const receiptHTML = `
        <!DOCTYPE html>
        <html lang="en">
        <head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Invoice Of Payment - ${this.refNo}</title>
          <style>
            body {
              font-family: Arial, sans-serif;
              margin: 0;
              padding: 0;
              background-color: #f5f5f5;
            }
            .receipt {
              max-width: 600px;
              margin: 20px auto;
              padding: 20px;
              background-color: #fff;
              border: 2px solid #ccc;
              display: flex;
              flex-direction: column;
            }
              .watermark {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%) rotate(-45deg);
                font-size: 80px;
                color: rgba(0, 0, 0, 0.1); /* Adjust the transparency as needed */
                white-space: nowrap;
                z-index: 0;
                pointer-events: none; /* Prevents watermark from interfering with other elements */
              }
            .receipt-header {
              display: flex;
              justify-content: space-between;
              align-items: center;
              margin-bottom: 50px;
            }
            .company-info {
              text-align: left;
            }
            .company-info img {
              max-width: 150px;
              height: auto;
            }
            .receipt-info {
              margin-bottom: 50px;
            }
            .receipt-info p {
              margin: 5px 0;
              color: #555;
            }
              .additional-info {
              margin-bottom: 30px;
              font-size: 16px;
              color: #333333;
            }
            .additional-info p {
              margin: 8px 0;
            }
            .payment-info {
              margin-bottom: 30px;
              font-size: 16px;
              color: #333333;
              text-align: center;
            }
            .payment-info p {
              margin: 8px 0;
            }
            .receipt-table {
              width: 100%;
              border-collapse: collapse;
              margin-bottom: 50px;
            }
            .receipt-table th, .receipt-table td {
              padding: 8px;
              border-bottom: 1px solid #ccc;
            }
            .receipt-table th {
              text-align: left;
              background-color: #f2f2f2;
              color: #333;
            }
            .receipt-table td {
              text-align: left;
              color: #666;
            }
            .receipt-footer {
              text-align: center;
              margin-top: auto;
            }
            .receipt-footer p {
              margin: 5px 0;
              color: #777;
            }
          </style>
        </head>
        <body>
        <div class="watermark">${watermarkText}</div>
          <div class="receipt">
            <div class="receipt-header">
              <div class="company-logo">
                <img src="${logoBase64}" alt="Company Logo" style="max-width: 150px; height: auto;">
              </div>
              <div class="company-info">
                <p>Kakamega-Webuye Rd, ACK Building</p>
                <p>Phone: (0720) 020-401 </p>
                <p> Email: propertapril@gmail.com</p>
                <p> Website: www.aprilproperties.co.ke</p>
              </div>
            </div>
            <div class="receipt-info">
              <p><strong>#${this.refNo}</strong></p>
              <p><strong>Invoice Date:</strong> ${this.format_date(this.invoicedAt ?? 'N/A')}</p>
              <p><strong>Due Date:</strong>  ${this.dueDate ?? 'N/A'}</p>
              
            </div>
            <div class="additional-info">
                <p><strong>Invoiced To</strong></p>
                <p><strong></strong> ${this.invoicedTenantFullName}</p>
                <p><strong></strong> ${this.name ?? 'Victoria Apartments'} - ${this.unitName}</p>
                <p><strong></strong> ${this.rentMonth}</p>
            </div>
            <table class="receipt-table">
              <thead>
                <tr>
                  <th>Description</th>
                  <th>Amount</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Total Rent Due ${this.water}</td>
                  <td>KES ${this.formatNumber(this.dueAmount)}</td>
                </tr>
              </tbody>
              <tfoot>
                <tr>
                  <th>Total Amount Due:</th>
                  <td>KES ${this.formatNumber(this.dueAmount)}</td>
                </tr>
              </tfoot>
            </table>
            <div class="payment-info">
              <p><strong>Payment Options:</strong></p>
              <p>Mobile Money: Paybill - ${this.paybillNo ?? 'N/A'} Account Number - ${this.accountNo ?? 'N/A'}</p>
            </div>
            <div class="receipt-footer">
              <p>Printed on ${this.format_date(new Date().toLocaleString())}</p>
            </div>
          </div>
        </body>
        </html>
      `;

      return receiptHTML;
    },
    async generateMailLink(statement) {
        // Set the specific statement's loading to true
        statement.loading = true;

        this.dueAmount = statement.total;
        this.dueWater = statement.water_bill;
        this.tenantId = statement.pms_tenant_id;
        this.rentMonth = statement.rent_month;
        this.details = statement.details;
        this.refNo = statement.ref_no;
        this.createdAt = statement.created_at;
        this.invoicedAt = statement.updated_at;
        this.propertyId = statement.pms_property_id;
        this.unitId = statement.pms_unit_id;
        this.waterBillAmount = statement.water_bill;

        this.water = this.waterBillAmount === 0 ? '' : '(Incl. Water Bill)';

        // Check if tenantEmail is provided
        if (!statement.tenant.email_address) {
            statement.loading = false; // Stop loading on error
            Swal.fire({
                title: 'Error sending email',
                text: 'Please ensure ' + statement.tenant.first_name + ' ' + statement.tenant.last_name + ' has a valid email address. To update, click on View Tenant on the Action button',
                icon: 'warning',
            });
            return;
        }

        // Calculate the due date (5th of the rent month)
        this.dueDate = this.calculateDueDate(statement.rent_month);

        // Check the property ID and get the relevant info
        if (statement.pms_property_id == 5) {
            this.accountNo = statement.unit.account_number;
            this.paybillNo = statement.unit.paybill_number;
        } else {
            this.accountNo = statement.property.account_number;
            this.paybillNo = statement.property.paybill_number;
        }

        // Generate the invoice content and create a Blob
        const invoiceContent = this.buildInvoiceContent();
        const blob = new Blob([invoiceContent], { type: 'text/html' });
        const file = new File([blob], 'invoice.html', { type: 'text/html' });

        // Prepare form data to send the email request to the backend
        const formData = new FormData();
        formData.append('name', statement.tenant.first_name + ' ' + statement.tenant.last_name);
        formData.append('email', statement.tenant.email_address); // For prod
        // formData.append('email', 'mmosobo@gmail.com'); // For testing
        formData.append('due_water', this.dueWater);
        formData.append('due_amount', this.dueAmount);
        formData.append('account_no', this.accountNo);
        formData.append('paybill_no', this.paybillNo);
        formData.append('subject', this.rentMonth + ' Invoice Payment Reminder');
        formData.append('message', 'Dear ' + statement.tenant.first_name + ' ' + statement.tenant.last_name + ', this is a kind reminder that your invoice no. ' + this.refNo + ' which was generated on ' + this.format_date(this.createdAt) + ' is due on ' + this.dueDate + '. To service this invoice, pay via M-Pesa paybill number: ' + this.paybillNo + ' account number: ' + this.accountNo + ' amount: ' + this.dueAmount);
        formData.append('invoice', file);

        try {
            // Send the email
            await axios.post('/api/send-tenantinvoice', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            });

            // Increment the email_count in the pms_statements table
            await axios.post('/api/update-email-count', { 
              id: statement.id,
              tenantId: statement.tenant.id,
              subject: this.rentMonth + ' Invoice Payment Confirmation',
              message: 'Dear ' + statement.tenant.first_name + ' ' + statement.tenant.last_name + ', this is a kind reminder that your invoice no. ' + this.refNo + ' which was generated on ' + this.format_date(this.createdAt) + ' is due on ' + this.dueDate + '. To service this invoice, pay via M-Pesa paybill number: ' + this.paybillNo + ' account number: ' + this.accountNo + ' amount: ' + this.dueAmount, 
            });

            toast.fire(
                'To: ' + statement.tenant.email_address,
                'Email has been sent successfully.',
                'success'
            );
            // Register activity after email sending
            const payload = {
              description: `${this.current_user} sent an email invoice reminder to tenant ID ${statement.tenant.id}`,
              user_id: this.current_user_id,
            };

            axios.post('api/activity', payload).then((response) => {
              console.log(response)
            })
            this.loadLists();
        } catch (error) {
            Swal.fire({
                title: 'Error sending email',
                text: error.response?.data?.message || error.message,
                icon: 'warning',
            });
        } finally {
            statement.loading = false; // Stop loading in both success and error cases
        }
    },
            
    invoiceTenant(id){
        this.$router.push('invoicestatement/'+id)
    },
    getCurrentTimestamp() {
      const now = new Date();
      const year = now.getFullYear();
      const month = String(now.getMonth() + 1).padStart(2, '0');
      const day = String(now.getDate()).padStart(2, '0');
      const hours = String(now.getHours()).padStart(2, '0');
      const minutes = String(now.getMinutes()).padStart(2, '0');
      const seconds = String(now.getSeconds()).padStart(2, '0');

      return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
    },
    editInvoice(statement)
    {
      this.selectedStatement = statement;
      this.form.paid = this.selectedStatement.paid;
      this.form.balance = this.selectedStatement.balance;
      this.form.total = this.selectedStatement.total;
      this.form.water_bill = this.selectedStatement.water_bill;
      this.form.prev_arrears = this.selectedStatement.prev_arrears;
      this.form.overpayment = this.selectedStatement.overpayment;
      this.firstName = this.selectedStatement.tenant.first_name;
      this.lastName = this.selectedStatement.tenant.last_name;
      this.tenant = this.firstName + " " + this.lastName;
      // Show the modal after fetching data
        const modal = new bootstrap.Modal(document.getElementById('EditInvoiceModal'));
        modal.show();
    },
    async confirmEditInvoice() {
      if (this.selectedStatement && this.selectedStatement.id) {
        // Implement your logic to invoice the tenant here
        console.log("Editing invoice with statement ID:", this.selectedStatement.id);
        await this.saveEditInvoice();

        // Close the modal after invoicing
        const modal = bootstrap.Modal.getInstance(document.getElementById('EditInvoiceModal'));
        modal.hide();
        this.loadLists()
      }
    },
    saveEditInvoice() {
        return new Promise((resolve, reject) => {
            let payload; // Define payload variable outside the if-else blocks

              payload = {
                  total: this.form.total,
                  paid: this.form.paid,
                  balance: this.form.balance,
                  water_bill: this.form.water_bill,
                  prev_arrears: this.form.prev_arrears,
                  overpayment: this.form.overpayment,
              };
            

            axios.put("/api/edit-statement/" + this.selectedStatement.id, payload)
                .then(response => {
                    console.log(response);
                      toast.fire(
                          'Success!',
                          'Invoice updated!',
                          'success'
                      );

                      // Register activity after invoice edit
                      const activityPayload = {
                        description: `${this.current_user} updated invoice ID ${this.selectedStatement.id}`,
                        user_id: this.current_user_id,
                      };

                      axios.post('api/activity', activityPayload).then((response) => {
                        console.log(response)
                      })
                    resolve(); // Resolve the promise when settleTenant completes successfully
                })
                .catch(error => {
                    console.log(error);
                    reject(error); // Reject the promise if there's an error
                });
        });
    },
    async settleTenant(statement) {
      try {
        this.selectedStatement = statement;
        this.status = this.selectedStatement.status;
        this.paid = this.selectedStatement.paid;
        this.balance = this.selectedStatement.balance;
        this.total = this.selectedStatement.total;
        this.unitNumber = this.selectedStatement.pms_unit_id;
        this.getUnit(this.unitNumber);
        this.refNo = this.selectedStatement.ref_no;
        this.firstName = this.selectedStatement.tenant.first_name;
        this.lastName = this.selectedStatement.tenant.last_name;
        this.tenant = this.firstName + " " + this.lastName;
        this.date = this.selectedStatement.created_at;
        this.rentMonth = this.selectedStatement.rent_month;
        this.waterBillAmount = this.selectedStatement.water_bill;

        // Fetch last month's statement asynchronously
        await this.checkLastMonthStatement();

        await this.loadPaymentHistory(statement.id);

        console.log(this.selectedStatement.total);

        this.form.cash = ''; // Reset the form field
        this.errors.cash = ''; // Reset the error message

        // Show the modal after fetching data
        const modal = new bootstrap.Modal(document.getElementById('settleTenantModal'));
        modal.show();
      } catch (error) {
        console.error("Error settling tenant:", error);
      }
    },
    async checkLastMonthStatement() {
      try {
        const response = await axios.get('/api/pmslastmonthtenantstatements/' + this.selectedStatement.pms_tenant_id);
        if (response.data?.pmslastmonthtenantstatements?.length > 0) {
          this.lastmonthstatement = response.data.pmslastmonthtenantstatements[0];
          this.lastmonthBalance = this.lastmonthstatement.balance;
          console.log("OverPayment", this.lastmonthstatement);
        } else {
          console.log("No last month statement found for the tenant.");
        }
      } catch (error) {
        console.error("Error fetching last month tenant statements:", error);
        throw error; // Propagate the error upwards
      }
    },
    async confirmSettleTenant() {
        // Validate amount
      if (!this.form.cash) {
        this.errors.cash = 'Amount paid is required.';
        return;
      }
      if (this.selectedStatement && this.selectedStatement.id) {
        // Implement your logic to invoice the tenant here
        console.log("Settling tenant with statement ID:", this.selectedStatement.id);
        await this.settleInvoice();

        // Open a new window for printing
        const printWindow = window.open("", "_blank");

        // Build the content for printing
        const receiptContent = this.buildReceiptContent();

        // Write the content to the new window
        printWindow.document.write(receiptContent);

        // Close the document stream
        printWindow.document.close();

        // Trigger the print dialog
        printWindow.print();
        toast.fire(
            'Success!',
            'Invoice updated!',
            'success'
        );

        // Register activity after settling invoice
        const payload = {
          description: `${this.current_user} settled and initiated an action to print invoice ID ${this.selectedStatement.id}`,
          user_id: this.current_user_id,
        };

        axios.post('api/activity', payload).then((response) => {
          console.log(response)
        }) 


        // Close the modal after invoicing
        const modal = bootstrap.Modal.getInstance(document.getElementById('settleTenantModal'));
        modal.hide();
        //reset form
        this.form.cash = '';
        this.form.payment_method = 'Mpesa';
        this.loadLists()
      }
    },
    async mailSettleTenant()
    {
        // Validate amount
      if (!this.form.cash) {
        this.errors.cash = 'Amount paid is required.';
        return;
      }
      if (this.selectedStatement && this.selectedStatement.id) {
        // Implement your logic to invoice the tenant here
        console.log("Settling tenant with statement ID:", this.selectedStatement.id);
        this.loading = true;
        await this.settleInvoice();
        this.loading = false;
        toast.fire(
            'Success!',
            'Invoice updated!',
            'success'
        );
        // Register activity after settling invoice
        const payload = {
          description: `${this.current_user} settled and mailed invoice ID ${this.selectedStatement.id}`,
          user_id: this.current_user_id,
        };

        axios.post('api/activity', payload).then((response) => {
          console.log(response)
        }) 
        
      }

    },
    async sendMail(statement)
    {
      console.log("motto", statement)
      this.dueAmount = statement.total;
      this.dueWater = statement.water_bill;
      this.tenantId = statement.pms_tenant_id;
      this.rentMonth = statement.rent_month;
      this.details = statement.details;
      this.refNo = statement.ref_no;
      this.createdAt = statement.created_at;
      this.invoicedAt = statement.updated_at;
      this.paidAt = statement.paid_at;
      this.propertyId = statement.pms_property_id;
      this.unitId = statement.pms_unit_id;
      this.waterBillAmount = statement.water_bill;
      if(this.waterBillAmount == 0)
        {
          this.water = '';
        }
        else
        {
          this.water = '(Incl. Water Bill)';
        }
      this.mailing = true;

      this.getUnit(this.unitId);

      // Fetch tenant data and wait for it to complete
      await this.getTenant(this.tenantId);

      // Check if tenantEmail is provided
        if (!this.invoicedTenantMail) {
            Swal.fire({
                title: 'Error sending email',
                text: 'Please ensure ' + this.invoicedTenantFullName + ' has a valid email address',
                icon: 'warning',
            });
            return;
        }

      // Calculate the due date (5th of the rent month)
      this.dueDate = this.calculateDueDate(this.rentMonth);

      //fetch payment details
      if(this.propertyId == 5)
      {
        await this.getUnitInfo(this.unitId);              
      }
      else
      {
        await this.getProperty(this.propertyId);              
      }

      // First, generate the invoice content and create a Blob
        const invoiceContent = this.buildReceiptContent();
        const blob = new Blob([invoiceContent], { type: 'text/html' });
        const file = new File([blob], 'invoice.html', { type: 'text/html' });

      // Prepare form data to send the email request to the backend
        const formData = new FormData();
        formData.append('name', this.invoicedTenantFullName);
        formData.append('email', this.invoicedTenantMail);
        // formData.append('email', 'mmosobo@gmail.com'); //for testing
        formData.append('due_water', this.dueWater);
        formData.append('due_amount', this.dueAmount);
        formData.append('account_no', this.accountNo);
        formData.append('paybill_no', this.paybillNo);
        formData.append('subject', this.rentMonth + ' Invoice Payment Confirmation');
        formData.append('message', 'Dear ' + this.invoicedTenantFullName +', this is a payment receipt for invoice no. '+ this.refNo +' sent on '+ this.format_date(this.paidAt));
        formData.append('invoice', file);

        try {
            // Make API call to send email
            await axios.post('/api/send-tenantinvoice', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            });
            this.mailing = false;
            // Close the modal after invoicing
            const modal = bootstrap.Modal.getInstance(document.getElementById('settleTenantModal'));
            modal.hide();
            //reset form
            this.form.cash = '';
            this.form.payment_method = 'Mpesa';
            this.loadLists()
            toast.fire(
                'To: ' + this.invoicedTenantMail,
                'Email has been sent successfully.',
                'success'
            );
        } catch (error) {
            Swal.fire({
                title: 'Error sending email',
                text: error.response?.data?.message || error.message,
                icon: 'warning',
            });
        }
    },
    async getTenant(id) {
          try {
              const response = await axios.get('/api/pmstenant/' + id);
              this.tenant = response.data.tenant;
              console.log("omollo", this.tenant);
              this.invoicedTenantName = this.tenant.first_name;
              this.invoicedTenantLName = this.tenant.last_name;
              this.invoicedTenantFullName = this.invoicedTenantName + " " + this.invoicedTenantLName;
              this.invoicedTenantPhone = this.tenant.phone_number;
              this.invoicedTenantMail = this.tenant.email_address;
          } catch (error) {
              console.log('error', error);
          }
    },
    calculateDueDate(rentMonth) {
      let dueDate = new Date(rentMonth);
      dueDate.setDate(5);

      const day = String(dueDate.getDate()).padStart(2, '0');
      const month = String(dueDate.getMonth() + 1).padStart(2, '0');
      const year = dueDate.getFullYear();

      return `${day}/${month}/${year}`;
    }, 
async settleInvoice() {
    try {
        const paymentAmount = Number(this.form.cash || 0);

        if (!paymentAmount || paymentAmount <= 0) {
            throw new Error('Enter a valid payment amount.');
        }

        this.paid_at = this.getCurrentTimestamp();

        let payload;

        if (Number(this.lastmonthBalance) >= 0) {
            payload = {
                mpesa_code: this.form.mpesa_code,
                payment_method: this.form.payment_method,

                // Cumulative amount paid
                paid: Number(this.paid || 0) + paymentAmount,

                // Existing balance calculation
                balance: Number(this.payableAmount),

                paid_at: this.paid_at
            };
        } else {
            payload = {
                mpesa_code: this.form.mpesa_code,
                payment_method: this.form.payment_method,

                // Preserve existing overpayment calculation
                paid: Number(this.paid),

                balance: Number(this.payableOverAmount),

                paid_at: this.paid_at
            };
        }

        // New payment ledger fields
        payload.amount_paid = paymentAmount;
        payload.payment_date = this.form.payment_date || this.paid_at;
        payload.notes = this.form.notes || null;

        // Preserve existing previous-month credit handling
        if (Number(this.lastmonthBalance) < 0) {
            this.updateLastMonthStatement();
        }

        const response = await axios.put(
            "/api/pmssettlestatement/" + this.selectedStatement.id,
            payload
        );

        console.log(response);

        this.statement = response.data.statement;
        this.amountPaid = this.statement.paid;
        this.balAmount = this.statement.balance;
        await this.loadPaymentHistory(this.selectedStatement.id);
        return response.data;

    } catch (error) {
        console.error("Settlement error:", error);

        throw error;
    }
},
    loadLogo() {
      fetch(aprilLogo)
        .then(response => response.blob())
        .then(blob => {
          const reader = new FileReader();
          reader.readAsDataURL(blob);
          reader.onloadend = () => {
            this.logoBase64 = reader.result;
            // console.log(this.logoBase64)
          };
        })
        .catch(error => {
          console.error('Error converting image to base64:', error);
        });
    },
    async print(statement) {
        console.log("merc",statement);
        this.name = statement.property.name;
        this.firstName = statement.tenant.first_name;
        this.lastName = statement.tenant.last_name;
        this.tenant = this.firstName + " " + this.lastName;
        this.phoneNumber = statement.tenant.phone_number;
        this.unitNumber = statement.tenant.pms_unit_id;
        this.tenantId = statement.pms_tenant_id;
        this.propertyId = statement.pms_property_id;
        this.unitId = statement.pms_unit_id;

        // Register activity before print initiation
        const payload = {
          description: `${this.current_user} initiated an action to print invoice ID ${statement.id}`,
          user_id: this.current_user_id,
        };

        axios.post('api/activity', payload).then((response) => {
          console.log(response)
        })

        if(this.propertyId == 5)
        {
          await this.getUnitInfo(this.unitId);              
        }
        else
        {
          await this.getProperty(this.propertyId);              
        }
        this.refNo = statement.ref_no;
        this.details = statement.details;
        this.date = statement.created_at;
        this.status = statement.status;
        this.paid = statement.paid;
        // this.balance = statement.balance;
        this.balance = statement.total - statement.paid;
        this.invoiceDate = statement.updated_at;
        this.payDate = statement.created_at;
        // Assuming this.payDate is already assigned with statement.created_at
        let payDate = new Date(this.payDate);

        // Create a new Date object for dueDate based on payDate
        let dueDate = new Date(payDate);

        // Add one month to payDate
        dueDate.setMonth(dueDate.getMonth() + 1);

        // Set the date to the 5th of the succeeding month
        dueDate.setDate(5);

        // Assign the result to this.dueDate
        this.dueDate = dueDate;

        this.total = statement.total;
        this.payment = statement.payment_method;
        this.statementId = statement.id;
        this.waterBill = statement.water_bill;
        console.log("pooma", this.waterBill)
        if(this.total == this.paid)
          {
            this.paymentMethod = 'SETTLED'; 
          } 
          else{
            this.paymentMethod = 'NOT SETTLED'
          }
          if(this.waterBill == 0)
          {
            this.water = '';
          }
          else
          {
            this.water = '(Incl. Water Bill)';
          }
        //unit info
        this.unitName = statement.unit.unit_number;
        this.unitRent = statement.unit.monthly_rent;
        this.unitSecurityFee = statement.unit.security_fee;
        this.unitGarbageFee = statement.unit.garbage_fee;
        this.unitType = statement.unit.type;

        // Open a new window for printing
        const printWindow = window.open("", "_blank");

        // Build the content for printing
        const invoiceContent = this.buildPrintContent();

        // Write the content to the new window
        printWindow.document.write(invoiceContent);

        // Close the document stream
        printWindow.document.close();

        // Wait for the content to be fully loaded
        printWindow.onload = function() {
            // Find the logo image element
            const logoImage = printWindow.document.querySelector('img');

            if (logoImage) {
                // Ensure the image is loaded
                logoImage.onload = function() {
                    // Trigger the print dialog after the image has loaded
                    printWindow.print();
                };

                // Handle case where the image might already be cached
                if (logoImage.complete) {
                    logoImage.onload();  // Manually trigger onload if image is already loaded
                }
            } else {
                // If there's no image, just print immediately
                printWindow.print();
            }
        };
    },
    buildPrintContent() {
      // Determine whether to include the row
      const showExpensesDeductionRow = this.expenses !== 0;
      const logoBase64 = this.logoBase64;
      const watermarkText = 'INVOICE';
      // Build the HTML content for the receipt
      const receiptHTML = `
        <!DOCTYPE html>
        <html lang="en">
        <head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Invoice Of Payment - ${this.refNo}</title>
          <style>
            body {
              font-family: Arial, sans-serif;
              margin: 0;
              padding: 0;
              background-color: #f5f5f5;
            }
            .receipt {
              max-width: 600px;
              margin: 20px auto;
              padding: 20px;
              background-color: #fff;
              border: 2px solid #ccc;
              display: flex;
              flex-direction: column;
            }
              .watermark {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%) rotate(-45deg);
                font-size: 80px;
                color: rgba(0, 0, 0, 0.1); /* Adjust the transparency as needed */
                white-space: nowrap;
                z-index: 0;
                pointer-events: none; /* Prevents watermark from interfering with other elements */
              }
            .receipt-header {
              display: flex;
              justify-content: space-between;
              align-items: center;
              margin-bottom: 50px;
            }
            .company-info {
              text-align: left;
            }
            .company-info img {
              max-width: 150px;
              height: auto;
            }
            .receipt-info {
              margin-bottom: 50px;
            }
            .receipt-info p {
              margin: 5px 0;
              color: #555;
            }
              .additional-info {
              margin-bottom: 30px;
              font-size: 16px;
              color: #333333;
            }
            .additional-info p {
              margin: 8px 0;
            }
            .payment-info {
              margin-bottom: 30px;
              font-size: 16px;
              color: #333333;
              text-align: center;
            }
            .payment-info p {
              margin: 8px 0;
            }
            .receipt-table {
              width: 100%;
              border-collapse: collapse;
              margin-bottom: 50px;
            }
            .receipt-table th, .receipt-table td {
              padding: 8px;
              border-bottom: 1px solid #ccc;
            }
            .receipt-table th {
              text-align: left;
              background-color: #f2f2f2;
              color: #333;
            }
            .receipt-table td {
              text-align: left;
              color: #666;
            }
            .receipt-footer {
              text-align: center;
              margin-top: auto;
            }
            .receipt-footer p {
              margin: 5px 0;
              color: #777;
            }
          </style>
        </head>
        <body>
        <div class="watermark">${watermarkText}</div>
          <div class="receipt">
            <div class="receipt-header">
              <div class="company-logo">
                <img src="${logoBase64}" alt="Company Logo" style="max-width: 150px; height: auto;">
              </div>
              <div class="company-info">
                <p>Kakamega-Webuye Rd, ACK Building</p>
                <p>Phone: (0720) 020-401 </p>
                <p> Email: propertapril@gmail.com</p>
                <p> Website: www.aprilproperties.co.ke</p>
              </div>
            </div>
            <div class="receipt-info">
              <p><strong>#${this.refNo}</strong></p>
              <p><strong>Invoice Date:</strong> ${this.format_date(this.invoiceDate ?? 'N/A')}</p>
              <p><strong>Due Date:</strong>  ${this.format_date(this.dueDate ?? 'N/A')}</p>
              
            </div>
            <div class="additional-info">
                <p><strong>Invoiced To</strong></p>
                <p><strong></strong> ${this.tenant}</p>
                <p><strong></strong> ${this.name} - ${this.unitName}</p>
                <p><strong></strong> ${this.details}</p>
            </div>
            <table class="receipt-table">
              <thead>
                <tr>
                  <th>Description</th>
                  <th>Amount</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Total Rent Due ${this.water}</td>
                  <td>KES ${this.formatNumber(this.total)}</td>
                </tr>
                <tr>
                  <td>Total Amount Paid</td>
                  <td>KES ${this.formatNumber(this.paid)}</td>
                </tr>
              </tbody>
              <tfoot>
                <tr>
                  <th>Total Balance:</th>
                  <td>KES ${this.formatNumber(this.balance)}</td>
                </tr>
              </tfoot>
            </table>
            <div class="payment-info">
              <p><strong>Payment Options:</strong></p>
              <p>Mobile Money: Paybill - ${this.paybillNo ?? 'N/A'} Account Number - ${this.accountNo ?? 'N/A'}</p>
            </div>
            <div class="receipt-footer">
              <p>Printed on ${this.format_date(new Date().toLocaleString())}</p>
            </div>
          </div>
        </body>
        </html>
      `;

      return receiptHTML;
    },
    printReceipt() {
      this.submit().then(() => {
          // Continue with the rest of the function after submit completes
          // this.$router.push('/statements');
          this.$router.go(-1);

          // Open a new window for printing
          const printWindow = window.open("", "_blank");

          // Build the content for printing
          const receiptContent = this.buildReceiptContent();

          // Write the content to the new window
          printWindow.document.write(receiptContent);

          // Close the document stream
          printWindow.document.close();

          // Trigger the print dialog
          printWindow.print();
          toast.fire(
              'Success!',
              'Invoice updated!',
              'success'
          );
      }).catch(error => {
          console.error("Error during submission:", error);
          // Handle error if needed
      });
    },

    buildReceiptContent(refNo) {
      // Determine whether to include the row
      const showGarbageFeeRow = this.unitGarbageFee !== 0;
      const showSecurityFeeRow = this.unitSecurityFee !== 0;
      const showWaterBillRow = this.waterBillAmount !== 0;
      // Build the HTML content for the receipt
      const receiptHTML = `
      <!DOCTYPE html>
      <html lang="en">
      <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Receipt Of Payment</title>
        <style>
          body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
          }
          .receipt {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border: 2px solid #ccc;
            border-radius: 10px;
          }
          .receipt-header {
            text-align: center;
            margin-bottom: 20px;
          }
          .receipt-header h1 {
            margin: 10px 0;
            color: #333;
          }
          .receipt-info {
            margin-bottom: 20px;
          }
          .receipt-info p {
            margin: 5px 0;
            color: #555;
          }
          .receipt-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
          }
          .receipt-table th, .receipt-table td {
            padding: 8px;
            border-bottom: 1px solid #ccc;
          }
          .receipt-table th {
            text-align: left;
            background-color: #f2f2f2;
            color: #333;
          }
          .receipt-table td {
            text-align: left;
            color: #666;
          }
          .receipt-footer {
            text-align: center;
          }
          .receipt-footer p {
            margin: 5px 0;
            color: #777;
          }
        </style>
      </head>
      <body>
        <img src="@/assets/img/apex-logo.png" alt="Company Logo" style="display: block; margin: 0 auto; max-width: 100%;">

        <div class="receipt">
          <div class="receipt-header">
            <h1>April Properties</h1>
            <p>Kakamega-Webuye Rd, ACK Building</p>
            <p>Phone: (0720) 020-401 | Email: propertapril@gmail.com</p>
          </div>
          <div class="receipt-info">
            <p><strong>Invoice Number:</strong> ${this.refNo}</p>
            <p><strong>Receipt Date:</strong> ${this.format_date(new Date().toLocaleString())}</p>
            <p><strong>Rent Month:</strong> ${this.rentMonth}</p>
            <p><strong>Tenant:</strong> ${this.invoicedTenantFullName}</p>
            <p><strong>Property:</strong> ${this.name} - ${this.unitName}</p>
            <p><strong>Payment Mode:</strong> ${this.form.payment_method}</p>
          </div>
          <table class="receipt-table">
            <thead>
              <tr>
                <th>Description</th>
                <th>Amount</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Rent Payment</td>
                <td>KES ${this.formatNumber(this.unitRent)}</td>
              </tr>
              ${showWaterBillRow ? `
              <tr>
                <td>Water Bill</td>
                <td>KES ${this.formatNumber(this.waterBillAmount)}</td>
              </tr>
              ` : ''}
              <!-- Conditionally include garbage collection fee row -->
              ${showGarbageFeeRow ? `
              <tr>
                <td>Garbage Collection Fee</td>
                <td>KES ${this.formatNumber(this.unitGarbageFee)}</td>
              </tr>
              ` : ''}
              </tr>
              <!-- Conditionally include security fee row -->
              ${showSecurityFeeRow ? `
              <tr>
                <td>Security Fee</td>
                <td>KES ${this.formatNumber(this.unitSecurityFee)}</td>
              </tr>
              ` : ''}
            </tbody>
            <tfoot>
              <tr>
                <th>Total Amount Due:</th>
                <td>KES ${this.formatNumber(this.total)}</td>
              </tr>
              <tr>
                <th>Amount Paid:</th>
                <td>KES ${this.formatNumber(this.amountPaid)}</td>
              </tr>
              <tr>
                <th>Balance:</th>
                <td>KES ${this.formatNumber(this.balAmount)}</td>
              </tr>
            </tfoot>
          </table>
          <div class="receipt-footer">
            <p>You were served by ${this.user.first_name} ${this.user.last_name}.Thank you for your payment.</p>
            <p>This receipt acknowledges the payment received for the above property management services.</p>
          </div>
        </div>
      </body>
      </html>


      `;

      return receiptHTML;
    },
    updateLastMonthStatement() {
        axios.put('/api/pmslastmonthtenantstatement/' + this.$route.params.tenantId)
            .then((response) => {
                    console.log("Tenant.", response);
            })
            .catch((error) => {
                console.error("Error fetching last month tenant statements:", error);
            });
    },
    applyOverPayment()
    {
      this.overPayment = true;
      this.newTotal =  this.total + this.lastmonthstatement.balance;
      this.paid = -this.lastmonthstatement.balance + this.form.cash;
      console.log("changed", this.newTotal)
    },
    getUnit(unitNumber) {
        axios.get('/api/pmsunit/' + parseInt(unitNumber))
            .then((response) => {
              this.unit = response.data.unit;
              this.unitName = this.unit.unit_number;
              this.unitRent = this.unit.monthly_rent;
              this.unitSecurityFee = this.unit.security_fee;
              this.unitGarbageFee = this.unit.garbage_fee;
              this.unitType = this.unit.type;
                console.log("unit", this.unit);
                // Further processing of the response data if needed
            })
            .catch((error) => {
                console.error("Error fetching unit:", error);
            });
    },
    exportToExcel() {
      const invoicesData = this.statements.map(statement => ({
        "H/S NO": statement.unit ? statement.unit.unit_number : 'N/A',
        "TENANT": statement.tenant ? statement.tenant.first_name + ' ' + statement.tenant.last_name : 'N/A',
        "DUE": this.formatNumber(statement.total),
        "RENT": statement.unit ? this.formatNumber(statement.unit.monthly_rent) : 'N/A',
        "GARBAGE": statement.unit ? this.formatNumber(statement.unit.garbage_fee) : 'N/A',
        "WATER": this.formatNumber(statement.water_bill ?? "N/A"),
        "PAID": this.formatNumber(statement.paid),
        "BALANCE": this.formatNumber(statement.balance),
      }));

      const worksheet = XLSX.utils.json_to_sheet(invoicesData);
      const workbook = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(workbook, worksheet, "INVOICES TO SETTLE");

      XLSX.writeFile(workbook, "INVOICES TO SETTLE.xlsx");
    },
    capitalizeFirstLetter(str) {
      return str.charAt(0).toUpperCase() + str.slice(1);
    },
    formatMonth(value){
        if(value){
          return moment(String(value)).format('MMM YYYY');
        }
    },
    formatNumber(value) {
        // Check if the value is a valid number
        if (isNaN(parseFloat(value))) {
            return value; // Return as it is if not a number
        }

        // Convert the value to a float and ensure two decimal places
        let floatValue = parseFloat(value).toFixed(2);

        // Split the string into integer and decimal parts
        let parts = floatValue.split('.');

        // Format the integer part with commas
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');

        // Join the parts back together
        return parts.join('.');
    },


    format_date(value){
      if(value){
        return moment(String(value)).format('DD/MM/YYYY')
      }
    },
    capitalizeFirstLetter(str) {
      return str.charAt(0).toUpperCase() + str.slice(1);
    },
    async loginUwazii() {
      try {
        const data = JSON.stringify({
          "username": "April_Properties",
          "password": "Mosobo*123#"
        });

        const config = {
          method: 'post',
          maxBodyLength: Infinity,
          url: 'https://restapi.uwaziimobile.com/v1/authorize',
          headers: {
            'Content-Type': 'application/json'
          },
          data: data
        };

        const response = await axios(config);
        this.authorizationCode = response.data.data.authorization_code; // Save authorizationCode into this.authorizationCode
        // console.log(this.authorizationCode);
      } catch (error) {
        console.log(error);
      }
    },

    async getAccessToken() {
      try {
        const data = JSON.stringify({
          "authorization_code": this.authorizationCode
        });

        const config = {
          method: 'post',
          maxBodyLength: Infinity,
          url: 'https://restapi.uwaziimobile.com/v1/accesstoken',
          headers: {
            'Content-Type': 'application/json'
          },
          data: data
        };

        const response = await axios(config);
        this.accessToken = response.data.data.access_token; // Save accessToken into this.accessToken
        // console.log(this.accessToken);
      } catch (error) {
        console.log(error);
      }
    },

    async sendSms() {
      await this.loginUwazii();
      await this.getAccessToken();

      //Uncomment and use this block to send an SMS once the token is obtained.
      // try {
      //   const data = JSON.stringify({
      //     "senderID": "Uwazii",
      //     "text": "Hello Mark, We send sms to #number#",
      //     "type": "sms",
      //     "number": [
      //       "254790659917"
      //     ],
      //     // "id_group": [17],
      //     // "id_group_excluded": [24, 26]
      //   });

      //   const config = {
      //     method: 'post',
      //     maxBodyLength: Infinity,
      //     url: 'https://restapi.uwaziimobile.com/v1/send',
      //     headers: {
      //       'X-Access-Token': this.accessToken,
      //       'Content-Type': 'application/json'
      //     },
      //     data: data
      //   };

      //   const response = await axios(config);
      //   console.log(JSON.stringify(response.data));
      // } catch (error) {
      //   console.log(error);
      // }

      const payload = {
            'token' : this.accessToken,
      }
            axios.post('/api/sendsms', payload )
            .then((response) => {
                    console.log("sms status", response);
            })
            .catch((error) => {
                console.error("Error sending sms:", error);
            });
    },

    getFormattedDate() {
      const today = new Date();
      const year = today.getFullYear();
      const month = String(today.getMonth() + 1).padStart(2, '0'); // Months are zero-based
      const day = String(today.getDate()).padStart(2, '0');

      return `${year}-${month}-${day}`;
    },


    generatePDF() {
        let pdfName = 'Full Statement';
        var doc = new jsPDF('landscape');
        const maxRowsPerPage = 13; // Adjust this value based on the number of rows you want per page

        // Add top-left header
        const rightHeaderText = 'April Properties\nKakamega-Webuye Rd, ACK Building\nTel: 0720 020 401\nP. O. Box 2973-50100, Kakamega\nEmail: propertapril@gmail.com';
        const rightHeaderFontSize = 12;
        const rightheaderX = 20; // Adjust the X coordinate
        const rightheaderY = 10;

        doc.setFontSize(rightHeaderFontSize);
        doc.setTextColor(44, 62, 80);
        doc.text(rightHeaderText, rightheaderX, rightheaderY, { align: 'left' });

        // Add top-right header
        const headerText = 'Generated on: ' + new Date().toLocaleString();
        const headerFontSize = 12;
        const headerX = doc.internal.pageSize.width - 20; // Adjust the X coordinate
        const headerY = 10;

        doc.setFontSize(headerFontSize);
        doc.setTextColor(44, 62, 80);
        doc.text(headerText, headerX, headerY, { align: 'right' });

        // Add image at the top
        const imageUrl = '/images/apex-logo.png'; // Replace with the URL of your image
        const imageWidth = 50; // Adjust the width of the image as needed
        const imageHeight = 50; // Adjust the height of the image as needed
        const imageX = (doc.internal.pageSize.width - imageWidth) / 2;
        const imageY = 20;
        doc.addImage(imageUrl, 'JPEG', imageX, imageY, imageWidth, imageHeight);

        // Add title
        const titleText = (' Full Rent Statement').toUpperCase();
        const titleFontSize = 18;
        const titleWidth = doc.getStringUnitWidth(titleText) * titleFontSize / doc.internal.scaleFactor;
        const titleX = (doc.internal.pageSize.width - titleWidth) / 2;
        const titleY = imageY + imageHeight + 10;

        doc.setFontSize(titleFontSize);
        doc.setTextColor(44, 62, 80); // Set text color to a dark shade
        doc.text(titleText, titleX, titleY);



        // // Add subtitle with date information
        // doc.setFontSize(14);
        // doc.setTextColor(52, 73, 94); // Set text color to a slightly lighter shade
        // doc.text('Generated on: ' + new Date().toLocaleString(), 20, imageY + imageHeight + 20);

        const netRentTotal = this.totalPaid - this.totalAmountPaid;          

        doc.setFontSize(14);
        doc.setTextColor(52, 73, 94); // Set text color to a slightly lighter shade

        let textY = imageY + imageHeight + 20; // Initial y-coordinate for the first text

        doc.text('Total Rent Collected: '  + 'KES ' + this.formatNumber(this.totalPaid), 20, textY);
        textY += 10; // Increment y-coordinate for the next text

        doc.text('Total Expenses Incurred: '  + 'KES ' + this.formatNumber(this.totalAmountPaid), 20, textY);
        textY += 10; // Increment y-coordinate for the next text

        doc.text('Total Rent Less Expenses: ' + 'KES ' + this.formatNumber(netRentTotal) , 20, textY);
        textY += 10; // Increment y-coordinate for the next text
        

        doc.setFontSize(12);
        doc.setTextColor(0);

        let headerYPos = imageY + imageHeight + 45;
        let cellHeight = 10;
        let cellPadding = 2;
        let lineHeight = 5;
        let columnWidths = [60, 30, 70, 30, 30, 30];
        let columnHeaders = ['Invoiced On', 'Status', 'Detail', 'Total', 'Paid', 'Bal'];

        let xPos = 20;
        doc.setDrawColor(0);

        for (let i = 0; i < columnWidths.length; i++) {
            doc.rect(xPos, headerYPos, columnWidths[i], cellHeight);
            doc.setTextColor(0); // Set text color to black
            doc.text(columnHeaders[i], xPos + cellPadding, headerYPos + cellHeight - cellPadding);
            xPos += columnWidths[i];
        }


        let currentPage = 1;
        let currentRow = 0;

        this.statements.forEach((statement, index) => {
            if (currentRow >= maxRowsPerPage) {
                doc.addPage();
                headerYPos = 20;
                currentRow = 0;
                currentPage++;
                xPos = 20;
                for (let i = 0; i < columnWidths.length; i++) {
                    doc.rect(xPos, headerYPos, columnWidths[i], cellHeight, 'F');
                    doc.setTextColor(0); // Set text color to black
                    doc.text(columnHeaders[i], xPos + cellPadding, headerYPos + cellHeight - cellPadding);
                    xPos += columnWidths[i];
                }
                headerYPos += cellHeight;
            }

            let yPos = headerYPos + (currentRow + 1) * lineHeight;
            xPos = 20;
            for (let i = 0; i < columnWidths.length; i++) {
                doc.rect(xPos, yPos, columnWidths[i], cellHeight);
                switch (i) {
                    case 0:
                        doc.text(this.format_date(statement.updated_at), xPos + cellPadding, yPos + cellHeight - cellPadding);
                        break;
                    case 1:
                    let statusText;

                    if (statement.status === 1) {
                        statusText = 'Settled';
                    } else if (statement.status === 0) {
                        statusText = 'Not Settled';
                    } else {
                        statusText = 'Vacant';
                    }
                        doc.text(statusText, xPos + cellPadding, yPos + cellHeight - cellPadding);
                        break;
                    case 2:
                        doc.text(statement.details, xPos + cellPadding, yPos + cellHeight - cellPadding);
                        break;
                    case 3:
                        doc.text(this.formatNumber(statement.total), xPos + cellPadding, yPos + cellHeight - cellPadding);
                        break;
                    case 4:
                        doc.text(this.formatNumber(statement.paid), xPos + cellPadding, yPos + cellHeight - cellPadding);
                        break;
                    case 5:
                        doc.text(this.formatNumber(statement.balance), xPos + cellPadding, yPos + cellHeight - cellPadding);
                        break;
                }
                xPos += columnWidths[i];
            }
            currentRow++;

        });
        

        // Add subtitle with date information
        
        // Add footer
        doc.setFontSize(10);
        doc.text('Generated on: ' + new Date().toLocaleString(), 20, doc.internal.pageSize.height - 10);



        // Call the function to add expenses to the PDF with pagination
        let totalPages = this.addExpensesToPDF(this.expenses, doc);
        // Save the PDF
        // let fileName = 'Full Statement' + '_Page_' + currentPage + '.pdf';
        let fileName = 'Full Statement' + '_Total_Pages_' + totalPages + '.pdf';

        doc.save(fileName);
    },
    // Function to add expenses to the PDF with pagination
    addExpensesToPDF(expenses, doc) {
        // Add content headers for expenses
        doc.addPage(); // Add a new page for Expenses
        doc.setFontSize(14);
        doc.setTextColor(44, 62, 80);
        doc.text('Expenses', 20, 20);

        doc.setFontSize(12);
        doc.setTextColor(0);

        // Draw table headers and borders dynamically based on the HTML structure
        let expenseHeaderYPos = 30;
        let expenseCellHeight = 10;
        let expenseCellPadding = 2;
        let expenseLineHeight = 5;
        let expenseColumnWidths = [60, 40, 60, 30, 60];

        // Define column headers for Expenses
        let expenseColumnHeaders = ['Type', 'Amount(KES)', 'Expended To', 'Checked By', 'Checked On'];

        // Draw headers with borders dynamically based on calculated column widths
        let expenseXPos = 20;
        doc.setDrawColor(0);
        doc.setFillColor(255, 255, 255); // Set header background color to white

        for (let i = 0; i < expenseColumnWidths.length; i++) {
            doc.setFillColor(255, 255, 255); // Set fill color to white
            doc.rect(expenseXPos, expenseHeaderYPos, expenseColumnWidths[i], expenseCellHeight, 'F');
            doc.setTextColor(0); // Set text color to black
            doc.text(expenseColumnHeaders[i], expenseXPos + expenseCellPadding, expenseHeaderYPos + expenseCellHeight - expenseCellPadding);
            expenseXPos += expenseColumnWidths[i];
        }


        let currentPage = 1;
        let currentRow = 0;
        const maxRowsPerPage = 28; // Adjust this value based on the number of rows you want per page

        // Iterate through expenses and add them to the PDF with dynamic borders
        expenses.forEach((expense, index) => {
            if (currentRow >= maxRowsPerPage) {
                doc.addPage(); // Add a new page if the maximum rows per page is exceeded
                expenseHeaderYPos = 20;
                currentRow = 0;
                currentPage++;
                expenseXPos = 20;
                // Draw headers for expenses on new page
                for (let i = 0; i < expenseColumnWidths.length; i++) {
                    doc.rect(expenseXPos, expenseHeaderYPos, expenseColumnWidths[i], expenseCellHeight, 'F');
                    doc.setTextColor(0); // Set text color to black
                    doc.text(expenseColumnHeaders[i], expenseXPos + expenseCellPadding, expenseHeaderYPos + expenseCellHeight - expenseCellPadding);
                    expenseXPos += expenseColumnWidths[i];
                }
                expenseHeaderYPos += expenseCellHeight;
            }

            let yPos = expenseHeaderYPos + (currentRow + 1) * expenseLineHeight;
            expenseXPos = 20;
            // Add expense data
            for (let i = 0; i < expenseColumnWidths.length; i++) {
                doc.rect(expenseXPos, yPos, expenseColumnWidths[i], expenseCellHeight);
                switch (i) {
                    case 0:
                        doc.text(this.capitalizeFirstLetter(expense.payment_type), expenseXPos + expenseCellPadding, yPos + expenseCellHeight - expenseCellPadding);
                        break;
                    case 1:
                        doc.text(this.formatNumber(expense.amount_paid), expenseXPos + expenseCellPadding, yPos + expenseCellHeight - expenseCellPadding);
                        break;
                    case 2:
                        doc.text(expense.paid_to, expenseXPos + expenseCellPadding, yPos + expenseCellHeight - expenseCellPadding);
                        break;
                    case 3:
                        doc.text(`${expense.user.first_name} ${expense.user.last_name}`, expenseXPos + expenseCellPadding, yPos + expenseCellHeight - expenseCellPadding);
                        break;
                    case 4:
                        doc.text(this.format_date(expense.created_at), expenseXPos + expenseCellPadding, yPos + expenseCellHeight - expenseCellPadding);
                        break;
                }
                expenseXPos += expenseColumnWidths[i];
            }
            currentRow++;
        });

        doc.setFontSize(10);
        doc.text('Generated on: ' + new Date().toLocaleString(), 20, doc.internal.pageSize.height - 10);

        return currentPage; // Return the total number of pages used for expenses
    },
    async getProperty() {
        try {
            const response = await axios.get('/api/pmsproperty/' + this.propertyId);
            this.property = response.data.property;
            this.accountNo = response.data.property.account_number;
            this.paybillNo = response.data.property.paybill_number;
            console.log("property", response);
        } catch (error) {
            console.error("Error fetching property data:", error);
        }
    },

    async getUnitInfo() {
        try {
            const response = await axios.get(`/api/pmsunit/${this.unitId}`);
            this.unit = response.data.unit;
            this.accountNo = response.data.unit.account_number;
            this.paybillNo = response.data.unit.paybill_number;
            console.log("aprilthings", response);
        } catch (error) {
            console.error("Error fetching unit data:", error);
        }
    },
    deleteInvoice(id){
      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#006400',
        cancelButtonColor: '#FFA500',
        confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
        if (result.isConfirmed) { 
        //send request to the server
        axios.delete('/api/pmsstatement/'+id).then(() => {
        toast.fire(
          'Deleted!',
          'Invoice has been deleted.',
          'success'
        )

        // Register activity after invoice deletion
        const payload = {
          description: `${this.current_user} deleted invoice ID ${id}`,
          user_id: this.current_user_id,
        };

        axios.post('api/activity', payload).then((response) => {
          console.log(response)
        })

        this.loadLists();
        }).catch(() => {
          Swal.fire(
          'Failed!',
          'There was something wrong.',
          'warning'
        )
        }); 
        }else if(result.isDenied) {
          console.log('cancelled')
        }
                          
      })
    },
    getUserPermissions(id) {
      axios.get('api/userpermissions/' + id)
        .then((response) => {
          this.permissions = response.data.permissions;
          console.log(this.permissions)

          // Define the permission id you want to check for
          const requiredSettlePermissionId = 5;
          const requiredEditPermissionId = 2;
          const requiredDeletePermissionId = 3;
          const requiredStatus = 1;

          // Check if the user has the required permissions
          const hasSettlePermission = this.permissions.some(permission => 
            permission.permission_id === requiredSettlePermissionId && permission.status === requiredStatus);

          const hasEditPermission = this.permissions.some(permission => 
            permission.permission_id === requiredEditPermissionId && permission.status === requiredStatus);

          const hasDeletePermission = this.permissions.some(permission => 
            permission.permission_id === requiredDeletePermissionId && permission.status === requiredStatus);

          if (hasSettlePermission) {
            // User has the required permission, allow them to view things
            this.settleInvoicePermission = true;
            console.log(`User has permission: ${this.settleInvoicePermission}`);
          } else {
            // User does not have the required permission
            this.settleInvoicePermission = false;
            console.log('User does not have the required permission');
          }

          if (hasEditPermission) {
            // User has the required permission, allow them to view things
            this.editInvoicePermission = true;
            console.log(`User has permission: ${this.editInvoicePermission}`);
          } else {
            // User does not have the required permission
            this.editInvoicePermission = false;
            console.log('User does not have the required permission');
          }

          if (hasDeletePermission) {
            // User has the required permission, allow them to view things
            this.deleteInvoicePermission = true;
            console.log(`User has permission: ${this.deleteInvoicePermission}`);
          } else {
            // User does not have the required permission
            this.deleteInvoicePermission = false;
            console.log('User does not have the required permission');
          }
          })
          .catch(error => {
            console.error('Error fetching permissions:', error);
          });
    },
    loadLists(page = 1) {
        this.initializing = true;

        axios.get('api/lists/invoices/to-settle', {
            params: {
                page: page,
                search: this.searchTerm
            }
        })
        .then((response) => {
            const result = response.data;

            // Current page of invoices
            this.statements = result.data || [];

            // Pagination information from Laravel
            this.currentPage = result.current_page || 1;
            this.lastPage = result.last_page || 1;
            this.totalInvoices = result.total || 0;
            this.perPage = result.per_page || 50;

            // Preserve your existing expenses handling
            this.expenses = result.pmsexpenses || [];

            // Log the page visit once, not on every pagination click
            if (page === 1) {
                axios.post('api/activity', {
                    description: `${this.current_user} visited invoices to settle page`,
                    user_id: this.current_user_id,
                }).catch(error => {
                    console.error('Activity logging failed:', error);
                });
            }

            this.totalAmountPaid = this.calculateTotalAmountPaid();
        })
        .catch((error) => {
            console.error('Error fetching invoices to settle:', error);
        })
        .finally(() => {
            this.initializing = false;
        });
    },
    changePage(page) {
        if (
            page < 1 ||
            page > this.lastPage ||
            page === this.currentPage
        ) {
            return;
        }
        this.selectedSmsReminderIds = [];
        this.loadLists(page);
    },
    searchInvoices() {
      this.selectedSmsReminderIds = [];
      this.loadLists(1);
    },

    clearSearch() {
        this.searchTerm = '';
        this.selectedSmsReminderIds = [];
        this.loadLists(1);
    },
    calculateTotalAmountPaid() {
    if (!this.expenses || this.expenses.length === 0) {
          return 0; // If expenses data is empty or undefined, return 0
        }

        // Use reduce to sum up the amount_paid property for all expenses
        return this.expenses.reduce((total, expense) => total + expense.amount_paid, 0);
    },
    calculateTotal(property) {
      // Function to calculate total for Total, Paid, and Bal columns

      return this.statements.reduce((total, statement) => total + (statement[property] || 0), 0);
    },
    async sendSmsActivity(statement, type, message, subject = '') {
        try {
            const response = await axios.post(
                `/api/pmsstatement/${statement.id}/send-sms`,
                {
                    type,
                    subject,
                    message,
                }
            );

            if (!response.data.status) {
                throw new Error(response.data.message || 'SMS failed.');
            }

            toast.fire({
                icon: 'success',
                title: response.data.message,
            });

            // Refresh counts using the existing paginated endpoint.
            await this.loadLists(this.currentPage);

            return true;

        } catch (error) {
            const message =
                error.response?.data?.message ||
                error.message ||
                'Unable to send SMS.';

            Swal.fire({
                icon: 'error',
                title: 'SMS not sent',
                text: message,
            });

            return false;
        }
    },    
  },
  components : {
      TheMaster,
  },
  computed:
  {
    eligibleSmsStatements() {
        return this.statements.filter(statement =>
            this.isEligibleForSmsReminder(statement)
        );
    },

    allEligibleSmsSelected() {
        return this.eligibleSmsStatements.length > 0 &&
            this.eligibleSmsStatements.every(statement =>
                this.selectedSmsReminderIds.includes(statement.id)
            );
    },

    someEligibleSmsSelected() {
        return this.eligibleSmsStatements.some(statement =>
            this.selectedSmsReminderIds.includes(statement.id)
        );
    },

    bulkSmsPreviews() {
        return this.bulkSmsRecipients.map(statement => {
            const tenant = statement.tenant || {};

            const name = `${tenant.first_name || ''} ${tenant.last_name || ''}`.trim();

            const dueDate = this.calculateDueDate(statement.rent_month) || 'the due date';

            const message = this.bulkSmsTemplate
                .replace(/\{name\}/g, name)
                .replace(/\{month\}/g, statement.rent_month || 'current month')
                .replace(/\{balance\}/g, this.formatNumber(statement.balance))
                .replace(/\{dueDate\}/g, dueDate);

            return {
                id: statement.id,
                name,
                phone: tenant.phone_number,
                balance: this.formatNumber(statement.balance),
                message
            };
        });
    },    
    // Computed property to calculate total due
    totalDue() {
      return this.calculateTotal('total');
    },
    // Computed property to calculate total paid
    totalPaid() {
      return this.calculateTotal('paid');
    },
    // Computed property to calculate total balance
    totalBalance() {
      return this.calculateTotal('balance');
    },
    payableAmount() {

        if (this.paid > 0) {
          return this.balance - this.form.cash;
        }
        else
        {
            return this.total - this.form.cash; // Multiply inputValue by 2 (change this multiplier as needed)
        } 
      
    
    },
    payableOverAmount() {
        return this.total - this.paid; // Multiply inputValue by 2 (change this multiplier as needed                              
    }, 
  },      
  mounted(){
    this.loadLists();
    this.loadLogo();                        
    // this.loginUwazii();
    this.formattedDate = this.getFormattedDate();
    this.user = localStorage.getItem('user');
    this.user = JSON.parse(this.user);
    this.userId = this.user.id;
    this.getUserPermissions(this.userId);
    this.currentUser = JSON.parse(localStorage.getItem('user')) || {};
    this.current_user_id = this.currentUser.id;
    this.current_user = this.currentUser.first_name + " " + this.currentUser.last_name;

  }
}
</script>
    
<style>
/* Skeleton placeholder for table cells */
.skeleton-cell {
  height: 30px; /* approximate row height */
  border-radius: 4px;
  background: linear-gradient(90deg, #eee 25%, #ddd 50%, #eee 75%);
  background-size: 200% 100%;
  animation: shimmer 1.5s infinite;
}

/* Shimmer animation */
@keyframes shimmer {
  0% { background-position: -200% 0; }
  100% { background-position: 200% 0; }
}


</style>