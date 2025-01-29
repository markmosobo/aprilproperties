<template>
    <TheMaster>
        <section class="section dashboard">
          <div class="row">
    
                <!-- Top Selling -->
                <div class="col-12">
                  <div class="card top-selling overflow-auto">
    
                    <div class="filter">
                      <!--                       <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                      <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <li class="dropdown-header text-start">
                          <h6>Filter</h6>
                        </li>
    
                        <li><a class="dropdown-item" href="#">Today</a></li>
                        <li><a class="dropdown-item" href="#">This Month</a></li>
                        <li><a class="dropdown-item" href="#">This Year</a></li>
                      </ul> -->
                    </div>
    
                    <div class="card-body pb-0">
                      <h5 class="card-title">All Expenses <span>| All expenses incurred</span></h5>
                      <p class="card-text">
                   
                      <!-- <router-link to="/add-pmsexpense" custom v-slot="{ href, navigate, isActive }"> -->
                          <a
                            :href="href"
                            v-if="addExpensePermission"
                            :class="{ active: isActive }"
                            class="btn btn-sm btn-primary rounded-pill"
                            style="background-color: darkgreen; border-color: darkgreen;"
                            @click="addExpense()"
                          >
                            Add Expense
                          </a>
                      <!-- </router-link> -->
            
                      </p>
    
                      <table id="AllPropertiesTable" class="table table-borderless">
                        <thead>
                          <tr>
                            <th scope="col">Reference No.</th>
                            <th scope="col">Type</th>
                            <th scope="col">Amount(KES)</th>
                            <th scope="col">Expended To</th>
                            <th scope="col">Checked By</th>
                            <th scope="col">Checked On</th>
                            <th scope="col">Action</th>
                          </tr>
                        </thead>
                        <!-- Spinner shown while data is initializing -->
                        <tbody v-if="initializing">
                          <tr>
                            <td colspan="7" class="text-center">
                              <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                              </div>
                            </td>
                          </tr>
                        </tbody>
                        <tbody v-else>
                          <tr v-for="expense in expenses" :key="expense.id">
                            <td>{{expense.ref_no}}</td>
                            <td>{{expense.payment_type}}</td>
                            <td>{{formatNumber(expense.amount_paid)}}</td>
                            <td>{{expense.paid_to}}</td>
                            <td>{{expense.user.first_name}} {{expense.user.last_name}}</td>
                            <td>{{format_date(expense.created_at)}}</td>
                            <td>
                              <div class="btn-group" role="group">
                                  <button id="btnGroupDrop1" type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-sm btn-primary rounded-pill dropdown-toggle" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  Action
                                  </button>
                                  <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                  <a class="dropdown-item" @click="viewExpense(expense)" href="#"><i class="ri-eye-fill mr-2"></i>View</a>                                            
                                  <a v-if="expense.created_by == user.id" @click="navigateTo('/editexpense/'+expense.id )" class="dropdown-item" href="#"><i class="ri-pencil-fill mr-2"></i>Edit</a>
                                  <a class="dropdown-item" @click="generateInvoice(expense.id)" href="#"><i class="ri-printer-fill mr-2"></i>Download Invoice</a>
                                  <a v-if="editExpensePermission" @click="editExpense(expense)" class="dropdown-item" href="#"><i class="ri-pencil-fill mr-2"></i>Edit</a>
                                  <a v-if="deleteExpensePermission" @click="deleteExpense(expense.id)" class="dropdown-item" href="#"><i class="ri-delete-bin-line mr-2"></i>Delete</a>
                                  </div>
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                      <div><strong>Total Amount Paid: {{ formatNumber(calculateTotal()) }}</strong></div>

                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="viewExpenseModal" tabindex="-1" aria-labelledby="viewExpenseModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="viewExpenseModalLabel">View Expense</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <p v-if="selectedExpense.ref_no">
                                  <strong></strong> #{{ selectedExpense.ref_no }} 
                                </p>
                                <p v-if="selectedExpense.amount_paid">
                                  <strong>Amount:</strong> {{ selectedExpense.amount_paid }}
                                </p>
                                <p v-else>
                                  <strong></strong>
                                </p>
                                <p v-if="selectedExpense.rent_month">
                                  <strong>Month:</strong> {{ selectedExpense.rent_month }}
                                </p>
                                <p v-else>
                                  
                                </p>
                                <p v-if="selectedExpense.paid_to">
                                  <strong>Paid To:</strong> {{ selectedExpense.paid_to }}
                                </p>
                                <p v-else>
                                  
                                </p>
                                <p v-if="selectedExpense.checked_by">
                                  <strong>Served By:</strong> {{ selectedExpense.user.first_name }} {{ selectedExpense.user.last_name }}
                                </p>
                                <p v-else>
                                  
                                </p>
                                <p v-if="selectedExpense.payment_type">
                                  <strong>Remarks:</strong> {{ selectedExpense.payment_type }}
                                </p>
                                <p v-else>
                                  
                                </p>
                                <p>served on {{ format_date(selectedExpense.created_at) }}</p>

                                
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                              </div>
                            </div>
                          </div>
                    </div>

                    <!--Add Expense Modal -->
                    <div class="modal fade" id="AddExpenseModal" tabindex="-1" aria-labelledby="AddExpenseModalLabel" aria-hidden="true">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="AddExpenseModalLabel">Add Expense</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body">
        
                                    <div class="row m-auto p-auto justify-content- g-3 needs-validation" novalidate="" autocomplete="off">
                                        <div class="row  mb-3"></div>
                                        <div class="form-group row">
                                          <div class="col-sm-12">
                                              <label for="validationCustom04" class="form-label"
                                              >Property*</label
                                              >
                                              <div class="col-sm-12">
                                                <input
                                                  type="text"
                                                  id="pms_property_id"
                                                  v-model="searchQuery"
                                                  @input="filterProperties"
                                                  placeholder="Search property..."
                                                  class="form-control"
                                                />
                                                <select v-model="data.pms_property_id" class="form-control" size="5">
                                                  <option
                                                    v-for="property in filteredProperties"
                                                    :key="property.id"
                                                    :value="property.id"
                                                  >
                                                    {{ property.name }} 
                                                  </option>
                                                </select>
                        
                                                <div class="invalid-feedback" v-if="!data.pms_property_id">Please choose property!</div>
                                              </div>
                                          </div>                      
                                        </div>
                                        <div class="row mb-3"></div>
                                        <div class="form-group row">
                                          <div class="col-sm-12">
                                              <label for="inputPassword" class="form-label">Rent Month*</label>
                                              <div class="col-sm-12">
                                                <select id="rentMonth" v-model="data.rentMonth" class="form-control">
                                                <option v-for="month in months" :key="month" :value="month">{{ month }}</option>
                                              </select>
                                              <div class="invalid-feedback" v-if="!data.rentMonth">Please choose month!</div>
                                            </div>
                                          </div>                    
                                        </div>
                                        <div class="row mb-3"></div>
                                        <div class="form-group row">
                                          <input
                                              type="hidden"
                                              id="user_id"
                                              name="user_id"
                                              value="1"
                                              class="form-control"
                                          />
                                          <div class="col-sm-6">
                                              <label for="inputPassword" class="form-label">Amount Paid*</label>
                                              <div class="col-sm-12">
                                                <input
                                                    type="number"
                                                    placeholder="Amount Paid"
                                                    id="amount_paid"
                                                    name="title"
                                                    v-model="data.amount_paid"
                                                    class="form-control"
                                                    required=""
                                                />
                                                <div class="invalid-feedback" v-if="!data.amount_paid">Please enter amount paid!</div>
                                              </div>
                                          </div>
                                          <div class="col-sm-6">
                                              <label for="inputPassword" class="form-label">Paid To*</label>
                                              <div class="col-sm-12">
                                                <input
                                                    type="text"
                                                    placeholder="Paid To"
                                                    id="paid_to"
                                                    name="title"
                                                    v-model="data.paid_to"
                                                    class="form-control"
                                                    required=""
                                                />
                                                <div class="invalid-feedback" v-if="!data.paid_to">Please enter name of recepient!</div>
                                              </div>
                                          </div>
                        
                                        </div>
                                        <div class="row mb-3"></div>
                                        <div class="form-group row">



                                          <div class="col-sm-12">
                                              <label for="inputPassword" class="form-label">Remarks*</label>
                                              <div class="col-sm-12">
                                                <input
                                                    type="text"
                                                    placeholder="e.g Slashing or Repair Works"
                                                    id="payment_type"
                                                    name="title"
                                                    v-model="data.payment_type"
                                                    class="form-control"
                                                    required=""
                                                />
                                                <div class="invalid-feedback">Please describe payment type!</div>
                                              </div>
                                          </div>


                                        </div>

                                    </div>

                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click.prevent="submit()">Save changes</button>
                                  </div>
                                </div>
                              </div>
                    </div>


                    <!--Edit Expense Modal -->
                    <div class="modal fade" id="EditExpenseModal" tabindex="-1" aria-labelledby="EditExpenseModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="EditExpenseModalLabel">Edit Invoice</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p>#{{ref_no}}</p>
                            <p v-if="selectedExpense">
                              <div class="row">
                                <div class="col-sm-6">
                                  <strong>Property:</strong> 
                                  <select @change="getUnits" name="landlord" v-model="form.pms_property_id" class="form-select" id="">
                                    <option value="0" selected disabled>Select Property</option>
                                    <option v-for="property in properties" :value="property.id"
                                    :selected="property.id == form.pms_property_id" :key="property.id">{{ property.name}} </option>
         
                                 </select>
                                </div>
                                <div class="col-sm-6">
                                 <strong>Unit:</strong>
                                  <select :disabled="!form.pms_property_id" name="unit" v-model="form.pms_unit_id" class="form-select" id="">
                                      <option value="0" selected disabled>Select Unit</option>
                                      <option v-for="unit in propunits" :value="unit.id"
                                      :selected="unit.id == form.unit_id" :key="unit.id">{{ unit.unit_number}}</option>
           
                                   </select>
                                </div>
                              </div>   
                            </p>
                            <p v-if="selectedExpense">
                              <div class="row">
                                <div class="col-sm-6">
                                  <strong>Amount Paid:</strong> 
                                  <input
                                      type="number"
                                      placeholder="Amount Paid"
                                      id="title"
                                      name="title"
                                      v-model="form.amount_paid"
                                      class="form-control"
                                      required=""
                                  />
                                </div>
                                <div class="col-sm-6">
                                 <strong>Paid To:</strong>
                                 <input
                                      type="text"
                                      placeholder="Paid To"
                                      id="title"
                                      name="title"
                                      v-model="form.paid_to"
                                      class="form-control"
                                      required=""
                                  />
                                </div>
                              </div>   
                            </p>
                            <p v-if="selectedExpense">
                              <div class="row">
                                <div class="col-sm-12">
                                  <strong>Remarks:</strong> 
                                 <textarea placeholder="Briefly describe what was paid fore.g Slashing or Repair Works" name="payment_type" v-model="form.payment_type" class="form-control" />
                                </div>
                              </div>   
                            </p>

                            

                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click.prevent="confirmEditExpense">Save changes</button>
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
    import moment  from 'moment';
    import jsPDF from 'jspdf';
import { property } from "lodash";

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
          expenses: [],
          properties: [],
          units: [],
          user: [],
          months: [],
          pmsexpense: [],
          selectedExpense: '',
          searchQuery: '',
          filteredProperties: [],
          form: {
            pms_property_id: '',
            pms_unit_id: '',
            paid_to: '',
            amount_paid: '',
            payment_type: ''
          },
          data: {
            pms_property_id: '',
            pms_unit_id: '',
            paid_to: '',
            amount_paid: '',
            payment_type: ''
          },
          loading: false,
          initializing: true,
          addExpensePermission: '',
          editExpensePermission: '',
          deleteExpensePermission: ''
        }
      },
      methods: {
        viewExpense(expense)
        {
          this.selectedExpense = expense;
          // Show the modal after fetching data
          const modal = new bootstrap.Modal(document.getElementById('viewExpenseModal'));
          modal.show();
        },
        addExpense()
        {
          // Show the modal after fetching data
          const modal = new bootstrap.Modal(document.getElementById('AddExpenseModal'));
          modal.show();          
        },
        submit() {
          if (this.validateForm()) {        

            this.submitForm(); 
          }           
        },
        validateForm() {
          let isValid = true;
          if (!this.data.pms_property_id) {
              isValid = false;
              document.getElementById('pms_property_id').classList.add('is-invalid');
          } else {
              document.getElementById('pms_property_id').classList.remove('is-invalid');
          }
          if (!this.data.amount_paid) {
              isValid = false;
              document.getElementById('amount_paid').classList.add('is-invalid');
          } else {
              document.getElementById('amount_paid').classList.remove('is-invalid');
          }
          if (!this.data.paid_to) {
              isValid = false;
              document.getElementById('paid_to').classList.add('is-invalid');
          } else {
              document.getElementById('paid_to').classList.remove('is-invalid');
          }
          if (!this.data.rentMonth) {
              isValid = false;
              document.getElementById('rentMonth').classList.add('is-invalid');
          } else {
              document.getElementById('rentMonth').classList.remove('is-invalid');
          }
          if (!this.data.payment_type) {
              isValid = false;
              document.getElementById('payment_type').classList.add('is-invalid');
          } else {
              document.getElementById('payment_type').classList.remove('is-invalid');
          }
          return isValid;
       },
        submitForm(){
          axios.post("api/pmsexpenses", this.data)
          .then(function (response) {
             console.log(response);
             self.expenseId = response.data.expense.id;
             console.log("expense", self.expenseId);

             // this.step = 1;
             toast.fire(
                'Success!',
                'Expense added!',
                'success'
             )

            // Close the modal after submit
            const modal = bootstrap.Modal.getInstance(document.getElementById('AddExpenseModal'));
            modal.hide();
            this.loadLists();
          })
          .catch(function (error) {
             console.log(error);
            //  Swal.fire(
            //     'error!',
            //     response.message,
            //     'error'
            //  )
          });
       },
        editExpense(expense)
        {
          this.selectedExpense = expense;
          this.ref_no = this.selectedExpense.ref_no;
          this.form.pms_property_id = this.selectedExpense.pms_property_id;
          this.form.pms_unit_id = this.selectedExpense.pms_unit_id;
          this.form.paid_to = this.selectedExpense.paid_to;
          this.form.amount_paid = this.selectedExpense.amount_paid;
          this.form.payment_type = this.selectedExpense.payment_type;

          // Show the modal after fetching data
            const modal = new bootstrap.Modal(document.getElementById('EditExpenseModal'));
            modal.show();
        },
        async confirmEditExpense() {
          if (this.selectedExpense && this.selectedExpense.id) {
            // Implement your logic to invoice the tenant here
            console.log("Editing expense ID:", this.selectedExpense.id);
            await this.saveEditExpense();

            // Close the modal after invoicing
            const modal = bootstrap.Modal.getInstance(document.getElementById('EditExpenseModal'));
            modal.hide();
            this.loadLists()
          }
        },
        saveEditExpense() {
            return new Promise((resolve, reject) => {
                this.loading = true;
                let payload; // Define payload variable outside the if-else blocks

                  payload = {
                      pms_property_id: this.form.pms_property_id,
                      pms_unit_id: this.form.pms_unit_id,
                      paid_to: this.form.paid_to,
                      amount_paid: this.form.amount_paid,
                      payment_type: this.form.payment_type,
                  };
               

                axios.put("/api/pmsexpense/" + this.selectedExpense.id, payload)
                    .then(response => {
                        console.log(response);
                        this.loading = false;
                         toast.fire(
                              'Success!',
                              'Expense updated!',
                              'success'
                          );

                         // Register activity after expense deletion
                          const payload = {
                            description: `${this.current_user} updated expense ID ${this.selectedExpense.id}`,
                            user_id: this.current_user_id,
                          };

                          axios.post('/api/activity', payload).then((response) => {
                            console.log(response)
                          })
                        resolve(); // Resolve the promise when settleTenant completes successfully
                    })
                    .catch(error => {
                        this.loading = false;
                        console.log(error);
                        reject(error); // Reject the promise if there's an error
                    });
                    this.loadLists();
            });
        },
        async getUnits() {
         try {
           //const propunits = this.units.find(unit => unit.pms_property_id === this.form.pms_property_id);
           this.propunits = this.units.filter(item => item.pms_property_id === this.form.pms_property_id);

           console.log("amoit", this.propunits)
         } catch (error) {
           console.error(error);
         }
       },
       filterProperties() {
          const query = this.searchQuery.toLowerCase();
          this.filteredProperties = this.properties.filter(property => {
            const fullName = `${property.name}`.toLowerCase();
            return fullName.includes(query);
          });
        },
        format_date(value){
          if(value){
            return moment(String(value)).format('MMM Do YYYY')
          }
        },
        formatNumber(value) {
          // Use the toLocaleString method to format the number with commas and decimal places
          return value.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
        },
        calculateTotal() {
          // Function to calculate total amount paid
          this.paidTotal = this.expenses.reduce((total, expense) => total + (expense.amount_paid || 0), 0);
          console.log("mbichwa", this.paidTotal)
          return this.expenses.reduce((total, expense) => total + (expense.amount_paid || 0), 0);
        },
        navigateTo(location){
            this.$router.push(location)
        },
        generateInvoice(id) {
          //get expense
          axios.get('/api/pmsexpense/'+id).then((response) => {
              this.pmsexpense = response.data.pmsexpense
                        // Create a new instance of jsPDF
          const pdf = new jsPDF();
          var img = new Image();
          img.src = '/images/apex-logo.png';

          // pdf.addImage(img, 'PNG', 10, 10, 40, 40, { align: "center" });
          pdf.setFont("helvetica");
          pdf.setFontSize(20);
          pdf.text("Expense Invoice", 100, 20, { align: "center" });

          // Invoice Information
          pdf.setFontSize(12);
          pdf.text("Reference Number: "+this.pmsexpense.ref_no, 10, 40);
          pdf.text("Date: " + new Date(this.pmsexpense['created_at']).toLocaleDateString(), 10, 50);

          // Customer Information
          pdf.text("Expended To: "+ this.pmsexpense.paid_to, 10, 70);
          pdf.text("Checked By: "+this.pmsexpense.user.first_name + " "+ this.pmsexpense.user.last_name, 10, 80);
          pdf.text("Remarks: "+this.pmsexpense.payment_type+" by "+this.pmsexpense.paid_to, 10, 90);
          // pdf.text("Unit: "+this.pmsexpense.unit.unit_number, 10, 100);

          // Add a horizontal line
          pdf.line(10, 110, 200, 110);

          // Table Header
          // pdf.setFontType("bold");
          pdf.text("Property", 20, 120);
          pdf.text("Remarks", 80, 120);
          pdf.text("Cost", 160, 120);

          // Table Rows
          // pdf.setFontType("normal");
          pdf.text(this.pmsexpense.property.name+" - "+this.pmsexpense.unit.unit_number, 20, 130);
          pdf.text(this.pmsexpense.payment_type, 80, 130);
          pdf.text("KES "+this.pmsexpense.amount_paid.toFixed(2), 160, 130);


          // Total
          // pdf.setFontType("bold");
          pdf.text("Total: KES " + this.pmsexpense.amount_paid.toFixed(2), 160, 160);
          pdf.text("Balance: KES " + "0.00", 160, 170);
          pdf.setFontSize(10);
          pdf.text("Because you are worth it!", 100, 190, { align: "center" });
         
          // Add content to the PDF
          // pdf.text('Hello, this is a PDF generated with Vue.js!', 10, 10);
          img.onload = function() {
          // pdf.addImage(img, 'PNG', 10, 10, 40, 40);
          pdf.addImage(img, 'PNG', 10, 10, 20, 20);


          // Save the PDF
          pdf.save('invoice-pdf.pdf');
          };
              console.log("user", response)
          })

        },
        deleteExpense(id){
                Swal.fire({
                  title: 'Are you sure?',
                  text: "You won't be able to revert this!",
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#3085d6',
                  cancelButtonColor: '#d33',
                  confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                  if (result.isConfirmed) { 
                  //send request to the server
                  axios.delete('/api/pmsexpense/'+id).then(() => {
                  toast.fire(
                    'Deleted!',
                    'Expense has been deleted.',
                    'success'
                  )

                  // Register activity after expense deletion
                  const payload = {
                    description: `${this.current_user} deleted expense ID ${id}`,
                    user_id: this.current_user_id,
                  };

                  axios.post('/api/activity', payload).then((response) => {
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
              const requiredAddPermissionId = 13;
              const requiredEditPermissionId = 14;
              const requiredDeletePermissionId = 15;
              const requiredStatus = 1;

              // Check if the user has the required permissions
              const hasAddPermission = this.permissions.some(permission => 
                permission.permission_id === requiredAddPermissionId && permission.status === requiredStatus);

              const hasEditPermission = this.permissions.some(permission => 
                permission.permission_id === requiredEditPermissionId && permission.status === requiredStatus);

              const hasDeletePermission = this.permissions.some(permission => 
                permission.permission_id === requiredDeletePermissionId && permission.status === requiredStatus);

              if (hasAddPermission) {
                // User has the required permission, allow them to view things
                this.addExpensePermission = true;
                console.log(`User has permission: ${this.addExpensePermission}`);
              } else {
                // User does not have the required permission
                this.addExpensePermission = false;
                console.log('User does not have the required permission');
              }

              if (hasEditPermission) {
                // User has the required permission, allow them to view things
                this.editExpensePermission = true;
                console.log(`User has permission: ${this.editExpensePermission}`);
              } else {
                // User does not have the required permission
                this.editExpensePermission = false;
                console.log('User does not have the required permission');
              }

              if (hasDeletePermission) {
                // User has the required permission, allow them to view things
                this.deleteExpensePermission = true;
                console.log(`User has permission: ${this.deleteExpensePermission}`);
              } else {
                // User does not have the required permission
                this.deleteExpensePermission = false;
                console.log('User does not have the required permission');
              }
              })
              .catch(error => {
                console.error('Error fetching permissions:', error);
              });
        },
        generateMonthsArray() {
          const date = new Date();
          const currentYear = date.getFullYear();
          const monthsArray = [];

          const monthNames = [
            "January", "February", "March", "April", "May", "June",
            "July", "August", "September", "October", "November", "December"
          ];

          for (let i = 0; i < 12; i++) {
            monthsArray.push(`${monthNames[i]} ${currentYear}`);
          }

          return monthsArray;
        },  
        loadLists() {
          this.initializing = true; // Start spinner
          axios.get('api/lists')
            .then((response) => {
               this.expenses = response.data.lists.pmsexpenses;
               this.units = response.data.lists.units;
               this.tenants = response.data.lists.pmstenants;
               this.filteredTenants = this.tenants;
               this.properties = response.data.lists.pmsproperties;
               this.filteredProperties = this.properties;
              setTimeout(() => {
                $("#AllPropertiesTable").DataTable();
              }, 10);
            })
            .catch((error) => {
              console.error('Error fetching user list:', error);
            })
            .finally(() => {
              this.initializing = false; // Stop spinner
            });
        }
      },
      components : {
          TheMaster,
      },
      mounted(){
        this.loadLists();
        this.months = this.generateMonthsArray();
        this.user = localStorage.getItem('user');
        this.user = JSON.parse(this.user);
        this.userId = this.user.id;
        this.getUserPermissions(this.userId);
        this.currentUser = JSON.parse(localStorage.getItem('user')) || {};
        this.current_user_id = this.currentUser.id;
        this.data.checked_by = this.currentUser.id;
        this.current_user = this.currentUser.first_name + " " + this.currentUser.last_name;

      }
    }
    </script>
    
    
    