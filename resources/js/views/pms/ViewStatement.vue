<template>
    <TheMaster>
        <section class="section">
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Statement Details</h5>
                            <hr class="mb-4">

                            <div class="row mb-3">
                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-between">
                                        <div>Invoice No.</div>
                                        <div><strong>{{refNo}}</strong></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-between">
                                        <div>Invoice Date</div>
                                        <div v-if="invoice !== null"><strong>{{format_date(invoice.created_at)}}</strong></div>
                                        <div v-else><strong>N/A</strong></div>
                                    </div>
                                </div>
                            </div>                            

                             <div class="row mb-3">
                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-between">
                                        <div>Property</div>
                                        <div><strong>{{name}}</strong></div>
                                    </div>
                                </div>
                            </div>

                             <div class="row mb-3">
                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-between">
                                        <div>Unit</div>
                                        <div><strong>{{unitName}}</strong></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-between">
                                        <div>Tenant</div>
                                        <div><strong>{{tenant}}</strong></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-between">
                                        <div>Phone Number</div>
                                        <div><strong>0{{phoneNumber}}</strong></div>
                                    </div>
                                </div>
                            </div>                           

                            <div class="row mb-3">
                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-between">
                                        <div>Details</div>
                                        <div><strong>{{details}}</strong></div>
                                    </div>
                                </div>
                            </div>  

                            <!-- Email Reminder Section -->
                            <div v-if="emailCount > 0" class="row mb-3">
                              <div class="col-lg-12">
                                <div class="d-flex justify-content-between">
                                  <div @click="viewEmailReminders" style="cursor: pointer;">
                                    <i class="fas fa-envelope"></i> <!-- FontAwesome Email Icon -->
                                    View Email Reminder(s) 
                                  </div>
                                  <div><strong>{{emailCount}}</strong></div>
                                </div>
                              </div>
                            </div>

                            <!-- WhatsApp Reminder Section -->
                            <div v-if="whatsappCount > 0" class="row mb-3">
                              <div class="col-lg-12">
                                <div class="d-flex justify-content-between">
                                  <div @click="viewWhatsAppReminders" style="cursor: pointer;">
                                        <i class="fab fa-whatsapp"></i> <!-- FontAwesome WhatsApp Icon -->
                                        View WhatsApp Reminder(s) 
                                      </div>
                                  <div><strong>{{whatsappCount}}</strong></div>
                                </div>
                              </div>
                            </div>

                            <!-- SMS Reminder Section -->
                            <div v-if="smsCount > 0" class="row mb-3">
                              <div class="col-lg-12">
                                <div class="d-flex justify-content-between">
                                  <div>
                                    <i class="fas fa-sms"></i> <!-- FontAwesome SMS Icon -->
                                    View SMS Reminder(s)
                                  </div>
                                  <div><strong>{{smsCount}}</strong></div>
                                </div>
                              </div>
                            </div>
                             

                            <div class="row mt-4">
                                <div class="col-sm-6">
                                    <!-- <button @click.prevent="editStatement()" v-if="user.role_id == 1" style="background-color: orange; border-color: orange;" class="btn btn-dark w-100">Edit</button> -->
                                </div>
                                <div class="col-sm-6 text-end">
                                    <!-- Additional buttons can be added here if needed -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card px-2">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Invoice</h5>
                            <hr class="mb-4">

                            <form class="row g-3 needs-validation" novalidate method="post" autocomplete="off" @submit.prevent="submit">
                                <div class="row mb-3"></div>

                                <!-- Default Table -->
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Rent</th>
                                            <th scope="col">Garbage</th>
                                            <th scope="col">Water</th>
                                            <th scope="col">Security</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{formatNumber(unitRent)}}</td>
                                            <td>{{formatNumber(unitGarbageFee)}}</td>
                                            <td v-if="waterBill !== null">{{formatNumber(waterBill)}}</td>
                                            <td v-else>N/A</td>
                                            <td>{{formatNumber(unitSecurityFee)}}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Status</th>
                                            <td></td>
                                            <td></td>
                                            <td v-if="status == 1" scope="row"><span style="color: green;">Settled</span></td>
                                            <td v-else scope="row"><span style="color: red;">Unsettled</span></td>
                                        </tr>
                                                                                                                       
                                        <tr>
                                            <th scope="row">Paid</th>
                                            <td></td>
                                            <td></td>
                                            <td>{{formatNumber(paid)}}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Balance</th>
                                            <td></td>
                                            <td></td>
                                            <td>{{formatNumber(balance)}}</td>
                                        </tr> 
                                        <tr v-if="overPayment">
                                          <th scope="row">Overpayment</th>
                                          <td></td>
                                          <td></td>
                                          <td><strong style="color: green;">KES. {{formatNumber(overPayment)}}</strong></td>
                                        </tr>
                                        <tr v-if="prevArrears">
                                          <th scope="row">Prev. Arrears</th>
                                          <td></td>
                                          <td></td>
                                          <td><strong style="color: green;">KES. {{formatNumber(prevArrears)}}</strong></td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Due</th>
                                            <td></td>
                                            <td></td>
                                            <td><strong>KES. {{formatNumber(total)}}</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <!-- End Default Table Example -->

                                <!-- Email Receipts Section -->
                                <div v-if="emailReceiptCount > 0" class="row mb-3">
                                  <div class="col-lg-12">
                                    <div class="d-flex justify-content-between">
                                      <div @click="viewEmailReceipts" style="cursor: pointer;">
                                        <i class="fas fa-envelope"></i> <!-- FontAwesome Email Icon -->
                                        View Email Receipt(s) 
                                      </div>
                                      <div><strong>{{emailReceiptCount}}</strong></div>
                                    </div>
                                  </div>
                                </div>

                                <!-- WhatsApp Receipts Section -->
                                <div v-if="whatsappReceiptCount > 0" class="row mb-3">
                                  <div class="col-lg-12">
                                    <div class="d-flex justify-content-between">
                                      <div @click="viewWhatsAppReceipts" style="cursor: pointer;">
                                        <i class="fab fa-whatsapp"></i> <!-- FontAwesome WhatsApp Icon -->
                                        View WhatsApp Receipt(s) 
                                      </div>
                                      <div><strong>{{whatsappReceiptCount}}</strong></div>
                                    </div>
                                  </div>
                                </div>



                                <div class="row mt-4">
                                    <div class="col-sm-6">
                                        <button @click.prevent="cancel()" class="btn btn-dark w-100">Back</button>
                                    </div>
                                    <div class="col-sm-6 text-end">
                                        <button @click.prevent="settleTenant()" type="submit" v-if="status == 0 && waterBill !== null && settleInvoicePermission" class="btn btn-primary w-100" style="background-color: darkgreen; border-color: darkgreen;">Settle</button>
                                        <button @click.prevent="invoiceTenant()" type="submit" v-else-if="status == 0 && waterBill == null && invoiceTenantPermission" class="btn btn-primary w-100" style="background-color: darkgreen; border-color: darkgreen;">Invoice</button>
                                        <button @click="printReceipt" v-else class="btn btn-primary w-100" style="background-color: darkgreen; border-color: darkgreen;">Print Receipt</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                    <!--Settle Invoice Modal -->
                    <div class="modal fade" id="settleTenantModal" tabindex="-1" aria-labelledby="settleTenantModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="settleTenantModalLabel">Settle Invoice</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p>#{{refNo}}</p>
                            <p v-if="tenant">
                              <strong>Tenant Name:</strong> {{ tenant }}
                            </p>
                            <p v-else>
                              <strong>Tenant Name:</strong> N/A
                            </p>
                            <p v-if="statement">
                              <div class="row">
                                <div class="col-sm-6">
                                 <strong>Amount Due:</strong> {{ formatNumber(statement.total) }}
                                </div>
                                <div class="col-sm-6">
                                 <strong>Amount Paid:</strong> {{ formatNumber(statement.paid) }}
                                </div>
                              </div>   
                            </p>
                            <p v-else>
                              <strong>Amount Due:</strong> N/A
                            </p>
                            <label v-if="lastmonthBalance < 0" for="validationCustom04" class="form-label"
                                ><span style="color: green;">Overpayment: <strong>KES {{lastmonthstatement.balance}}</strong></span>              
                            </label>

                            <label v-if="lastmonthstatement.balance > 0" for="validationCustom04" class="form-label"
                              ><span style="color: red;">Last Month Arrears: <strong>KES {{lastmonthstatement.balance}}</strong></span></label
                            >
                            <p>
                              <div class="row">
                                <div class="col-sm-6">
                                  <strong>Payment Method:</strong>
                                  <select name="category" v-model="form.payment_method" class="form-select" id="payment-method-1">
                                    <option value="0" disabled>Select Payment</option>
                                    <option value="Mpesa" selected>MPESA</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Bank">Bank Transfer</option>
                                  </select>
                                  <div v-if="errors.payment_method" class="text-danger">{{ errors.payment_method }}</div>
                                </div>
                                <div v-if="form.payment_method === 'Mpesa'" class="col-sm-6">
                                  <strong>MPESA Code:</strong>
                                  <input type="text" name="mpesa_code" v-model="form.mpesa_code" class="form-control">
                                  <div v-if="errors.mpesa_code" class="text-danger">{{ errors.mpesa_code }}</div>
                                </div>
                              </div>
                            </p>
                            <p>
                              <div class="row">
                                <div class="col-sm-6">
                                  <strong>Amount Paid:</strong>
                                  <input type="number" :disabled="!form.payment_method" name="cash" v-model="form.cash" class="form-control">
                                  <div v-if="errors.cash" class="text-danger">{{ errors.cash }}</div>
                                </div>
                                <div class="col-sm-6">
                                  <strong>Balance</strong>
                                  <h6 v-if="lastmonthBalance < 0">{{payableOverAmount}}</h6>
                                  <h6 v-else>{{payableAmount}}</h6>
                                </div>
                              </div>    
                            </p>

                            <p>
                              <button v-if="lastmonthBalance < 0" @click.prevent="applyOverPayment" :disabled="!form.cash">Apply Overpayment</button>
                            </p>
                            

                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary me-2" @click.prevent="confirmSettleTenant">
                                <i class="fas fa-print"></i> Settle & Print
                            </button>

                            <button type="button" style="background-color: green; border-color: green;" class="btn btn-primary" :disabled="loading" @click.prevent="mailSettleTenant">
                                <i class="fas fa-envelope"></i>
                               
                                <span v-if="loading">
                                  <i class="fa fa-spinner fa-spin"></i> Settling...
                                </span>
                                <span v-else-if="mailing">
                                  <i class="fa fa-spinner fa-spin"></i> Mailing...
                                </span>

                                <span v-else>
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
                            <p>#{{statement.ref_no}}</p>
                            <p>{{ tenant}}</p>
                            <p v-if="statement">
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
                            <p v-if="statement">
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

                            <p v-if="statement">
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

            </div>
        </section>
    </TheMaster>
</template>

<script>
import TheMaster from '@/components/dashboard/TheMaster.vue'
import axios from 'axios';
import Swal from 'sweetalert2';
import moment from 'moment';

const toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000
});

window.toast = toast;

export default {
    data() {
        return {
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
            overPayment: '',
            prevArrears: '',
            emailCount: '',
            whatsappCount: '',
            smsCount: '',
            whatsappReceiptCount: '',
            emailReceiptCount: '',
            total: '',
            statementId: '',
            waterBill: '',
            unitRent: '',
            unitSecurityFee: '',
            unitGarbageFee: '',
            unitName: '',
            invoice: '',
            statement: '',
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

            user: [],
            form: {
                payment_method: '',
                cash: '',
                mpesa_code: '',
                balance: '',
                amountPaid: '',
                balAmount: '',
                prev_arrears: '',
                overpayment: ''
              },
              errors: {
                cash: '',
                mpesa_code: '',
                emailSubject: '',
                emailBody: '',
                file: '',
              },
            invoiceTenantPermission: '',
            settleInvoicePermission: ''
        }
    },
    components: {
        TheMaster,
    },
    methods: {
        viewEmailReceipts() {
            // Logic to view email receipts, e.g., open a modal or redirect to a new page
            console.log("Viewing email receipts");
            // You can use router navigation or show a modal here
            this.$router.push('/viewemailreceipts/' + this.statement.id); // Example of navigation
          },
          viewWhatsAppReceipts() {
            // Logic to view WhatsApp receipts, e.g., open a modal or redirect to a new page
            console.log("Viewing WhatsApp receipts");
            // You can use router navigation or show a modal here
            this.$router.push('/viewwhatsappreceipts/'+ this.statement.id); // Example of navigation
          },
          viewEmailReminders() {
            // Logic to view email reminders, e.g., open a modal or redirect to a new page
            console.log("Viewing email reminders");
            // You can use router navigation or show a modal here
            this.$router.push('/viewemailreminders/' + this.statement.id); // Example of navigation
          },
          viewWhatsAppReminders() {
            // Logic to view WhatsApp reminders, e.g., open a modal or redirect to a new page
            console.log("Viewing WhatsApp reminders");
            // You can use router navigation or show a modal here
            this.$router.push('/viewwhatsappreminders/'+ this.statement.id); // Example of navigation
          },
        getStatement() {
            axios.get('/api/pmsstatement/' + this.$route.params.id).then((response) => {
                this.statement = response.data.pmsstatement[0]
                this.name = this.statement.property.name;
                this.firstName = this.statement.tenant.first_name;
                this.lastName = this.statement.tenant.last_name;
                this.tenant = this.firstName + " " + this.lastName;
                this.phoneNumber = this.statement.tenant.phone_number;
                this.unitNumber = this.statement.tenant.pms_unit_id;
                this.tenantId = this.statement.pms_tenant_id;
                this.getUnit(this.unitNumber);
                this.refNo = this.statement.ref_no;
                this.details = this.statement.details;
                this.date = this.statement.created_at;
                this.status = this.statement.status;
                this.paid = this.statement.paid;
                this.balance = this.statement.balance;
                this.overPayment = this.statement.overpayment;
                this.prevArrears = this.statement.prev_arrears;
                this.emailCount = this.statement.email_count;
                this.whatsappCount = this.statement.whatsapp_count;
                this.smsCount = this.statement.sms_count;
                this.whatsappReceiptCount = this.statement.whatsapp_receipt_count;
                this.emailReceiptCount = this.statement.email_receipt_count;
                this.total = this.statement.total;
                this.payment = this.statement.payment_method;
                this.statementId = this.statement.id;
                this.waterBill = this.statement.water_bill;
                console.log("statement", this.statement)

                // Register activity after invoice retrieval
                  const payload = {
                    description: `${this.current_user} viewed invoice ID ${this.statement.id}`,
                    user_id: this.current_user_id,
                  };

                  axios.post('/api/activity', payload).then((response) => {
                    console.log(response)
                  })
            })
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
        getInvoiceDate()
        {
          axios.get('/api/pmsinvoicedatethrostatement/'+ this.$route.params.id)
          .then((response) => {
            this.invoice = response.data.invoice;
            // this.invoiceDate = this.invoice.created_at;
            console.log("date", response)
          })
          .catch((error) => {
                    console.error("Error fetching unit:", error);            
          })
        },
        getUserPermissions(id) {
          axios.get('/api/userpermissions/' + id)
            .then((response) => {
              this.permissions = response.data.permissions;
              console.log(this.permissions)

              // Define the permission id you want to check for
              const requiredEditPermissionId = 4;
              const requiredSettlePermissionId = 5;
              const requiredStatus = 1;

              // Check if the user has the required permissions
              const hasEditPermission = this.permissions.some(permission => 
                permission.permission_id === requiredEditPermissionId && permission.status === requiredStatus);

              const hasSettlePermission = this.permissions.some(permission => 
                permission.permission_id === requiredSettlePermissionId && permission.status === requiredStatus);

              if (hasEditPermission) {
                // User has the required permission, allow them to view things
                this.invoiceTenantPermission = true;
                console.log(`User has permission: ${this.invoiceTenantPermission}`);
              } else {
                // User does not have the required permission
                this.invoiceTenantPermission = false;
                console.log('User does not have the required permission');
              }

              if (hasSettlePermission) {
                // User has the required permission, allow them to view things
                this.settleInvoicePermission = true;
                console.log(`User has permission: ${this.settleInvoicePermission}`);
              } else {
                // User does not have the required permission
                this.settleInvoicePermission = false;
                console.log('User does not have the required permission');
              }
              })
              .catch(error => {
                console.error('Error fetching permissions:', error);
              });
        },
        cancel() {
          this.$router.go(-1);
        },
        viewInvoice()
        {
          this.$router.push('/invoicestatement/'+this.statementId)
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
            this.selectedStatement = this.statement;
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
            const response = await axios.get('/api/pmslastmonthtenantstatements/' + this.statement.pms_tenant_id);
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
        settleInvoice() {
            return new Promise((resolve, reject) => {
                let payload; // Define payload variable outside the if-else blocks
                this.paid_at = this.getCurrentTimestamp();

                if (this.lastmonthBalance >= 0) {
                    payload = {
                        mpesa_code: this.form.mpesa_code,
                        payment_method: this.form.payment_method,
                        paid: this.paid + this.form.cash,
                        balance: this.payableAmount,
                        paid_at: this.paid_at
                    };
                } else {
                    payload = {
                        mpesa_code: this.form.mpesa_code,
                        payment_method: this.form.payment_method,
                        paid: this.paid,
                        balance: this.payableOverAmount,
                        paid_at: this.paid_at
                    };
                }

                if (this.lastmonthBalance < 0) {
                    this.updateLastMonthStatement();
                }

                axios.put("/api/pmssettlestatement/" + this.selectedStatement.id, payload)
                    .then(response => {
                        console.log(response);
                        this.statement = response.data.statement;
                        this.amountPaid = this.statement.paid;
                        this.balAmount = this.statement.balance;
                        // Share invoice via email
                        // this.sendMail(this.statement);
                        // self.step = 1;
                        // toast.fire(
                        //     'Success!',
                        //     'Invoice updated!',
                        //     'success'
                        // );
                        resolve(); // Resolve the promise when settleTenant completes successfully
                    })
                    .catch(error => {
                        console.log(error);
                        reject(error); // Reject the promise if there's an error
                    });
            });
        },              
        invoiceTenant() {
            this.$router.push('/invoicestatement/' + this.statementId)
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
        submit() {
            let self = this;  // Store the reference to this
            let payload = {
                // mpesa_code: this.form.mpesa_code,
                // payment_method: this.form.payment_method,
                paid: this.paid,
                balance: this.balance
            };

            axios.put("/api/pmssettlestatement/" + this.$route.params.id, payload)
                .then(function (response) {
                    console.log(response);
                    // self.step = 1;
                    toast.fire(
                        'Success!',
                        'Invoice updated!',
                        'success'
                    );
                })
                .catch(function (error) {
                    console.log(error);
                    // Swal.fire(
                    //    'error!',
                    //    // phone_error + id_error + pass_number,
                    //    'error'
                    // )
                });

            this.$router.push('/settledinvoices');
        },
        printReceipt() {
            // this.submit();
            this.$router.push('/settledinvoices')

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
                <p><strong>Tenant:</strong> ${this.tenant}</p>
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
        formatMonth(value) {
            if (value) {
                return moment(String(value)).format('MMM YYYY');
            }
        },
         format_date(value){
          if(value){
            return moment(String(value)).format('lll');
          }
        }, 
        formatNumber(value) {
            // Use the toLocaleString method to format the number with commas and decimal places
            return value.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        },
    },
      computed:
      {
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
    mounted() {
        this.getStatement();
        this.getInvoiceDate();
        this.user = localStorage.getItem('user');
        this.user = JSON.parse(this.user);
        this.userId = this.user.id;
        this.getUserPermissions(this.userId);
        this.currentUser = JSON.parse(localStorage.getItem('user')) || {};
        this.current_user_id = this.currentUser.id;
        this.current_user = this.currentUser.first_name + " " + this.currentUser.last_name;
        // Get the current date
        const todayDate = new Date();

        // Convert to desired format dd/mm/yy
        this.formattedTodayDate = todayDate.toLocaleDateString('en-GB', {
          day: '2-digit',
          month: '2-digit',
          year: '2-digit'
        });
    }
}
</script>

<style scoped>
.section {
    padding: 20px;
}

.card {
    border-radius: 10px;
}

.card-title {
    font-size: 1.25rem;
}

.label {
    font-weight: bold;
    color: #333;
}

.row.mb-3 {
    margin-bottom: 1rem;
}

.row.mt-4 {
    margin-top: 1rem;
}

.text-end {
    text-align: right;
}
</style>
