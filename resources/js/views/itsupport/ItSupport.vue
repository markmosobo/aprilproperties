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
    
                        <li><a class="dropdown-item" href="#">Today</a></li>
                        <li><a class="dropdown-item" href="#">This Month</a></li>
                        <li><a class="dropdown-item" href="#">This Year</a></li>
                      </ul>
                    </div>
    
                    <div class="card-body pb-0">
                        <h5 v-if="loggedOnUser.role_id == 1" class="card-title">All Tickets <span>| Today</span></h5>
                        <h5 v-if="loggedOnUser.role_id == 2" class="card-title">My Tickets <span>| Today</span></h5>
                      <p class="card-text">
                   
                      <router-link to="/add-ticket" custom v-slot="{ href, navigate, isActive }">
                          <a
                            :href="href"
                            :class="{ active: isActive }"
                            style="background-color: darkgreen; border-color: darkgreen;"
                            class="btn btn-sm btn-primary rounded-pill"
                            @click="navigate"
                          >
                            Submit Ticket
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
                        <tbody>
                          <tr v-for="ticket in visibleTickets" :key="ticket.id">
                            <td>{{ticket.title.substring(0,10)+".."}}</td>
                            <td>{{ticket.content.substring(0,10)+".."}}</td>
                            <td>{{ ticket.author.first_name }} {{ ticket.author.last_name }}</td>
                            <td>
                              <span v-if="ticket.status == 0" class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle me-1"></i> Pending</span>   
                              <span v-else-if="ticket.status == 1" class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Approved</span>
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
          loggedOnUser: ''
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
            return "/storage/blogs/";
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
            axios.get('/api/usertickets/'+id, {
            }).then((response) => {
                this.mytickets = response.data.usertickets
                // console.log(response)
                console.log("user data", this.mytickets)
            })
        },
        loadLists() {
             axios.get('api/lists').then((response) => {
             this.tickets = response.data.lists.tickets;
             this.users = response.data.lists.users;
             setTimeout(() => {
                            $("#AllBlogsTable").DataTable();
                        }, 10);
    
             });
          },
      },
      components : {
          TheMaster,
      },
      mounted(){
        this.loadLists();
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

        this.loggedUser = localStorage.getItem('user');
        this.loggedOnUser = JSON.parse(this.loggedUser);
        console.log("ambush", this.loggedOnUser.role_id)
      }
    }
    </script>
    
    
    