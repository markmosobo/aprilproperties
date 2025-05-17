<template>
    <TheMaster>
        <section class="section dashboard">
          <div class="row">
    
                <!-- Top Selling -->
                <div class="col-12">
                  <div class="card top-selling overflow-auto">
    
                    <div class="filter">
                      <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                      <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <li class="dropdown-header text-start">
                          <h6>Filter</h6>
                        </li>
    
                        <!-- <li><a class="dropdown-item" href="#">Today</a></li>
                        <li><a class="dropdown-item" href="#">This Month</a></li>
                        <li><a class="dropdown-item" href="#">This Year</a></li> -->
                      </ul>
                    </div>
    
                    <div class="card-body pb-0">
                        <h5 v-if="loggedOnUser.role_id == 1" class="card-title">All Tickets <span>| Create a ticket for help by IT Support</span></h5>
                        <h5 v-if="loggedOnUser.role_id == 2" class="card-title">My Tickets <span>| Create a ticket for help by IT Support</span></h5>
                      <p class="card-text">
                   
                      <router-link to="/add-ticket" custom v-slot="{ href, navigate, isActive }">
                          <a
                            :href="href"
                            :class="{ active: isActive }"
                            style="background-color: darkgreen; border-color: darkgreen;"
                            class="btn btn-sm btn-primary rounded-pill"
                            @click="navigate"
                          >
                            Create Ticket
                          </a>
                      </router-link>
            
                      </p>
    
                      <table id="AllBlogsTable" class="table table-borderless">
                        <thead>
                          <tr>
                            <th scope="col">Title</th>
                            <th scope="col">Content</th>
                            <th scope="col">Sent By</th>
                            <th scope="col">Status</th>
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
                          <tr v-for="ticket in visibleTickets" :key="ticket.id">
                            <td>{{ticket.title.substring(0,10)+".."}}</td>
                            <td>{{ticket.content.substring(0,10)+".."}}</td>
                            <td>{{ ticket.author.first_name }} {{ ticket.author.last_name }}</td>
                            <td>
                              <span v-if="ticket.status == 0" class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle me-1"></i> Open</span>   
                              <span v-else-if="ticket.status == 1" class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Closed</span>
                              <span v-else class="badge bg-light text-dark"><i class="bi bi-star me-1"></i> Archived</span>

                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button id="btnGroupDrop1" 
                                        type="button" 
                                        style="background-color: darkgreen; border-color: darkgreen;"
                                        class="btn btn-sm btn-primary rounded-pill dropdown-toggle" 
                                        data-bs-toggle="dropdown" 
                                        aria-haspopup="true" 
                                        aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                        <a @click="navigateTo('/viewticket/'+ticket.id )" class="dropdown-item" href="#"><i class="ri-eye-fill mr-2"></i>View</a>                                            
                                        <a v-if="ticket.created_by == user.id" @click="navigateTo('/edit-ticket/'+ticket.id )" class="dropdown-item" href="#"><i class="ri-pencil-fill mr-2"></i>Edit</a>
                                        <a v-if="ticket.status == 0 && current_user_id == 1" @click="replyBlog(ticket)" class="dropdown-item" href="#"><i class="ri-message-fill mr-2"></i>Reply</a>
                                        <a v-if="ticket.status == 0" @click="approveBlog(ticket.id)" class="dropdown-item" href="#"><i class="ri-check-fill mr-2"></i>Approve</a>
                                        <a v-if="ticket.status == 1" @click="archiveBlog(ticket.id)" class="dropdown-item" href="#"><i class="ri-eye-close-fill mr-2"></i>Archive</a>
                                        <a v-if="ticket.status == 2" @click="unarchiveBlog(ticket.id)" class="dropdown-item" href="#"><i class="ri-refresh-fill mr-2"></i>Unarchive</a>
                                        <a v-if="user.role_id == 1" @click="deleteBlog(ticket.id)" class="dropdown-item" href="#"><i class="ri-delete-bin-line mr-2"></i>Delete</a>
                                    </div>
                                </div>
                            </td>

                          </tr>
                        </tbody>
                      </table>
    
                    </div>
    
                  </div>
                </div><!-- End Top Selling -->

                <!-- Modal -->
                <div class="modal fade" id="replyTicketModal" tabindex="-1" aria-labelledby="replyTicketModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="replyTicketModalLabel">Reply Ticket</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p v-if="selectedTicket">
                              <strong> {{ selectedTicket.title }} </strong>
                            </p>
                            <p v-if="selectedTicket">
                              {{ selectedTicket.content }}
                            </p>
                            <p v-if="selectedTicket.image_path">
                              <img :src="getPhoto() + selectedTicket.image_path" class="img-thumbnail avatar"  alt="No Image">
                            </p>

                            <div class="mt-3">
                              <label for="replyText" class="form-label">Your Reply</label>
                              <textarea v-model="replyText" id="replyText" class="form-control" rows="3" placeholder="Type your reply here..."></textarea>
                              <div class="invalid-feedback">Please enter reply!</div>
                            </div>
                            
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" style="background-color: darkgreen; border-color: darkgreen;" class="btn btn-primary" @click.prevent="submitChanges()">Submit</button>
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
    import Swal from 'sweetalert2';
    import "jquery/dist/jquery.min.js";
    import "datatables.net-dt/js/dataTables.dataTables";
    import "datatables.net-dt/css/jquery.dataTables.min.css";
    import $ from "jquery";
    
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
          tickets: [],
          mytickets: [],
          users: [],
          user: [],
          loggedOnUser: '',
          current_user_id: '',
          initializing: true,
          selectedTicket: '',
          replyText: ''
        }
      },
      computed: {
        visibleTickets() {
            return this.loggedOnUser.role_id == 1 ? this.tickets : this.mytickets;
        }
      },
      methods: {
        getPhoto()
        {
            return "/storage/tickets/";
        },
        navigateTo(location){
            this.$router.push(location)
        },
        approveBlog(id){
          axios.put('api/approveticket/'+ id).then(() => {
            toast.fire(
              'Successful',
              'Ticket has been approved',
              'success'
            ); 
            this.loadLists();                    
          }).catch(() => {
              console.log('error')
          })
        },
        replyBlog(ticket)
        {
          console.log(this.selectedTicket)
          this.selectedTicket = ticket;
          // Show the modal after fetching data
          const modal = new bootstrap.Modal(document.getElementById('replyTicketModal'));
          modal.show();
        },
        validateForm() {
          let isValid = true;
          if (!this.replyText) {
              isValid = false;
              document.getElementById('replyText').classList.add('is-invalid');
          } else {
              document.getElementById('replyText').classList.remove('is-invalid');
          }
          return isValid;
       }, 
       async submitChanges() {
            if (this.validateForm()) {        
                // Start submitting process
                this.submitting = true;
                
                try {
                    // Simulate asynchronous submission process (you would replace this with your actual submission logic)
                    await this.submitReply();

                    // Submission successful
                    this.submitted = true;
                } catch (error) {
                    // Handle submission error
                    console.error("Submission error:", error);
                } finally {
                    // End submitting process
                    this.submitting = false;
                }
            }
        },
        async submitReply() {
          try {
            // Update ticket details
            const response = await axios.put(`/api/replyticket/${this.selectedTicket.id}`, this.replyText);
            console.log(response);

            // Show success notification
            toast.fire(
              'Success!',
              'Ticket replied!',
              'success'
            );

            // Register activity after ticket reply
            const payload = {
              description: `${this.current_user} updated ticket ID ${this.selectedTicket.id}`,
              user_id: this.current_user_id,
            };

            // Log activity
            const activityResponse = await axios.post('/api/activity', payload);
            console.log(activityResponse);

            // Close the modal after submit
            const modal = bootstrap.Modal.getInstance(document.getElementById('replyTicketModal'));
            modal.hide();
            // this.form = '';
            this.loadLists();
            
          } catch (error) {
            console.error(error);
            // Display an error notification
            toast.fire(
              'Error!',
              error.response?.data?.message || 'An error occurred while updating the landlord details.',
              'error'
            );
          }
        },
        archiveBlog(id){
          axios.put('api/archiveticket/'+ id).then(() => {
            toast.fire(
              'Successful',
              'Ticket has been archived',
              'success'
            ); 
            this.loadLists();                    
          }).catch(() => {
              console.log('error')
          })
        },
        unarchiveBlog(id){
          axios.put('api/unarchiveticket/'+ id).then(() => {
            toast.fire(
              'Successful',
              'Ticket has been unarchived',
              'success'
            ); 
            this.loadLists();                    
          }).catch(() => {
              console.log('error')
          })
        },
        deleteBlog(id){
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
                  axios.delete('/api/ticket/'+id).then(() => {
                  toast.fire(
                    'Deleted!',
                    'Ticket has been deleted.',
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
        getUserTickets(id)
        {
            this.initializing = true; // Start spinner
            axios.get('api/usertickets/'+id,)
            .then((response) => {
              this.mytickets = response.data.usertickets

              // Register activity after user tickets retrieval
              const payload = {
                description: `${this.current_user} visited my tickets page`,
                user_id: this.current_user_id,
              };

              axios.post('api/activity', payload).then((response) => {
                console.log(response)
              })

              setTimeout(() => {
                $("#AllBlogsTable").DataTable();
              }, 10);
            })
            .catch((error) => {
              console.error('Error fetching user list:', error);
            })
            .finally(() => {
              this.initializing = false; // Stop spinner
            });
            axios.get('/api/usertickets/'+id, {
            }).then((response) => {
                this.mytickets = response.data.usertickets
                // console.log(response)
                console.log("user data", this.mytickets)
            })
        },
        loadLists() {
           this.initializing = true; // Start spinner
            axios.get('api/lists')
            .then((response) => {
             this.tickets = response.data.lists.tickets;
             this.users = response.data.lists.users;

              // Register activity after tickets retrieval
              const payload = {
                description: `${this.current_user} visited tickets page`,
                user_id: this.current_user_id,
              };

              axios.post('api/activity', payload).then((response) => {
                console.log(response)
              })

              setTimeout(() => {
                $("#AllBlogsTable").DataTable();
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
        this.loggedUser = localStorage.getItem('user');
        this.loggedOnUser = JSON.parse(this.loggedUser);
        this.currentUser = JSON.parse(localStorage.getItem('user')) || {};
        this.current_user = this.currentUser.first_name + " " + this.currentUser.last_name;
        this.current_user_id = this.currentUser.id;
        console.log("ambush", this.loggedOnUser.role_id);
        this.user = JSON.parse(localStorage.getItem('user'));
        const userData = localStorage.getItem('user');

        if (!userData) {
            console.warn("No user found in localStorage!");
            return;
        }

        try {
            this.user = JSON.parse(userData);
            this.loggedUser = userData;
            this.loggedOnUser = this.user;
            this.getUserTickets(this.user.id);
            console.log("User role:", this.user.role_id);
        } catch (error) {
            console.error("Error parsing user from localStorage:", error);
        }


      }
    }
    </script>
    
    
    