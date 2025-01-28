<template>
    <TheMaster>
        <section class="section dashboard">
          <div class="row">
    
                <!-- Top Selling -->
                <div class="col-12">
                  <div class="card top-selling overflow-auto">
    
                    <!-- <div class="filter">
                      <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                      <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <li class="dropdown-header text-start">
                          <h6>Filter</h6>
                        </li>
    
                        <li><a class="dropdown-item" href="#">Today</a></li>
                        <li><a class="dropdown-item" href="#">This Month</a></li>
                        <li><a class="dropdown-item" href="#">This Year</a></li>
                      </ul>
                    </div> -->
    
                    <div class="card-body pb-0">
                      <h5 class="card-title">All Roles <span>| Today</span></h5>
                      <p class="card-text">
                   
                      <!-- <router-link to="/add-role" custom v-slot="{ href, navigate, isActive }"> -->
                          <a
                            :href="href"
                            :class="{ active: isActive }"
                            class="btn btn-sm btn-success rounded-pill "
                            @click="addRole()"
                          >
                            Add Role
                          </a>
                      <!-- </router-link> -->
            
                      </p>

                      <table id="AllCategoriesTable" class="table table-borderless">
                        <thead>
                          <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Created On</th>
                            <!--<th scope="col">Action</th>-->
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
                          <tr v-for="category in categories" :key="category.id">
                            <td>{{category.name}}</td>
                            <td>{{format_date(category.created_at) }}</td>
                            <!--<td>
                              <div class="btn-group" role="group">
                                  <button id="btnGroupDrop1" type="button" class="btn btn-sm btn-primary rounded-pill dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  Action
                                  </button>
                                  <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a @click="navigateTo('/edit-category/'+category.id )" class="dropdown-item" href="#"><i class="ri-pencil-fill mr-2"></i>Edit</a>
                                    <a @click="deleteCategory(category.id)" class="dropdown-item" href="#"><i class="ri-eye-fill mr-2"></i>Delete</a>   
                                  </div>
                              </div>
                            </td>-->
                          </tr>
                        </tbody>
                      </table>
    
                    </div>

                    <!--Add Role Modal -->
                    <div class="modal fade" id="AddRoleModal" tabindex="-1" aria-labelledby="AddRoleModalLabel" aria-hidden="true">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="AddUserModalLabel">Add Role</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body">
        
                                    <div class="row m-auto p-auto justify-content- g-3 needs-validation" novalidate="" autocomplete="off">

                                        <div class="row mb-3"></div>
                                        <div class="form-group row">
                                            <div class="col-sm-12">
                                              <label for="inputPassword" class="form-label">Name*</label>
                                              <div class="col-sm-12">
                                                <input type="text" v-model="form.name" class="form-control" id="name">
                                                <div class="invalid-feedback" v-if="!form.name">Please enter name!</div>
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
          categories: [],
          form : {
              name: ''
          },
          initializing: true

        }
      },
      methods: {
        addRole()
        {
          // Show the modal 
          const modal = new bootstrap.Modal(document.getElementById('AddRoleModal'));
          modal.show();
        },
        submit() {
          if (this.validateForm()) {        

            this.submitForm(); 
          }           
        },
        validateForm() {
          let isValid = true;
          if (!this.form.name) {
              isValid = false;
              document.getElementById('name').classList.add('is-invalid');
          } else {
              document.getElementById('name').classList.remove('is-invalid');
          }
          return isValid;
       },
        async submitForm() {
        try {
          // Create role and wait for response
          const response = await axios.post("/api/roles", this.form);
          console.log(response);
          this.createdRoleId = response.data.role.id;

          // Show success notification
          toast.fire('Success!', 'Role added!', 'success');

           // Close the modal after submit
           const modal = bootstrap.Modal.getInstance(document.getElementById('AddRoleModal'));
                modal.hide();
                this.form = '';
                this.loadLists();

        } catch (error) {
          console.error("Error occurred:", error);

          // Display error message if available
          Swal.fire(
            'Error!',
            error.response?.data?.message || 'An error occurred while adding the role.',
            'error'
          );
        }
        },
        format_date(value){
          if(value){
            return moment(String(value)).format('MMM Do YYYY')
          }
        },
        navigateTo(location){
            this.$router.push(location)
        },
        deleteCategory(id){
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
                  axios.delete('/api/category/'+id).then(() => {
                  toast.fire(
                    'Deleted!',
                    'Category has been deleted.',
                    'success'
                  )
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
        loadLists() {
          this.initializing = true; // Start spinner
          axios.get('api/lists')
            .then((response) => {
              this.categories = response.data.lists.roles;

              // Register activity after roles visit
              const payload = {
                description: `${this.current_user} visited roles page`,
                user_id: this.current_user_id,
              };

              axios.post('/api/activity', payload).then((response) => {
                console.log(response)
              })

              setTimeout(() => {
                $("#AllCategoriesTable").DataTable();
              }, 10);
            })
            .catch((error) => {
              console.error('Error fetching user list:', error);
            })
            .finally(() => {
              this.initializing = false; // Stop spinner
            });
        },
      },
      components : {
          TheMaster,
      },
      mounted(){
        this.loadLists();
        this.currentUser = JSON.parse(localStorage.getItem('user')) || {};
        this.current_user_id = this.currentUser.id;
        this.current_user = this.currentUser.first_name + " " + this.currentUser.last_name;
      }
    }
    </script>
    
    
    