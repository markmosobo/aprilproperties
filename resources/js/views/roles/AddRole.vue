<template>
    <TheMaster>
        <div class="card px-2">
            <div class="card-body">
            <h5 class="card-title">Add Role</h5>

            <!-- Vertical Form -->
            <form class="row g-3">
                <div class="col-12">
                <label for="inputNanme4" class="form-label">Name</label>
                <input type="text" v-model="form.name" class="form-control" id="inputNanme4">
                </div>

                <div class="col-lg-12 felx mt-4 row">
                        <div class="col-sm-6 col-lg-6">
                            <!-- <button @click.prevent="prev()" class="btn btn-dark">Previous</button> -->
                        </div>
                        <div class="col-sm-6 col-lg-6 text-end">
                            <button type="submit" @click.prevent="submit()" class="btn btn-success rounded-pill">Submit</button>
                        </div>
                    </div>
            </form><!-- Vertical Form -->

            </div>
        </div>        
    </TheMaster>
</template>

<script>
import TheMaster from "@/components/dashboard/TheMaster.vue";
import axios from "axios";
import Swal from 'sweetalert2';

const toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000
});

window.toast = toast;

export default {
   components : {
       TheMaster,
   },
   data () {
      return {
         form: {
          name: '',
         
         },
         message: "",
         successMessage: "",
         loading: false,
      }   
   },
   methods: {
      async submit() {
  try {
    // Create role and wait for response
    const response = await axios.post("api/roles", this.form);
    console.log(response);
    this.createdRoleId = response.data.role.id;

    // Show success notification
    toast.fire('Success!', 'Role added!', 'success');

    // Register activity after role creation
    const payload = {
      description: `${this.current_user} added a new role ID ${this.createdRoleId}`,
      user_id: this.current_user_id,
    };

    // Log activity and wait for completion
    const activityResponse = await axios.post('api/activity', payload);
    console.log(activityResponse);

    // Redirect to roles page after successful operations
    this.$router.push('/roles');

  } catch (error) {
    console.error("Error occurred:", error);

    // Display error message if available
    Swal.fire(
      'Error!',
      error.response?.data?.message || 'An error occurred while adding the role.',
      'error'
    );
  }
}


   },
   mounted() {
    this.currentUser = JSON.parse(localStorage.getItem('user')) || {};
    this.current_user_id = this.currentUser.id;
    this.current_user = this.currentUser.first_name + " " + this.currentUser.last_name;
   }   
}
</script>