<template>
    <TheMaster>
        <div class="container mt-3">
            <div class="row">
              <div class="col-lg-6">
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title">Ticket Details</h5>
                    <p class="card-text">
                      <strong>Ticket ID:</strong>#{{ ticket.id }} <br>
                      <strong>Title:</strong> {{ ticket.title }} <br>
                      <strong>Status:</strong>
                        <span v-if="ticket.status == 0" class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle me-1"></i> Pending</span>   
                        <span v-else-if="ticket.status == 1" class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Approved</span>
                        <span v-else class="badge bg-light text-dark"><i class="bi bi-star me-1"></i> Archived</span>
                      <br>
                    </p>
                  </div>
                </div>
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title">Description</h5>
                    <ul class="list-group">
                     <li class="list-group-item"> {{ticket.content}} </li>
    
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title">Feature Photo</h5>
                    <img :src="getPhoto() + ticket.image_path" class="img-thumbnail avatar"  alt="No Image">

                  </div>
                </div>
              </div> 
              
              
            </div>
        </div>
    </TheMaster>
</template>

<script>
import TheMaster from "@/components/dashboard/TheMaster.vue";

export default {
   components : {
       TheMaster,
   },
   data() {
    return {
      ticket: []
    }
   },
   methods: {
    getPhoto()
    {
        return "/storage/tickets/";
    },
    getData(){
      axios.get('/api/ticket/'+this.$route.params.id, {
      }).then((response) => {
          this.ticket = response.data.ticket
          // console.log(response)
          console.log("data", this.ticket)
      })
    }
   },
   mounted(){
    this.getData();
   }
}
</script>