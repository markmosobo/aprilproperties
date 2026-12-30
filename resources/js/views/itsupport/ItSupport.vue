
<template>
    <TheMaster>
        <section class="section dashboard tickets-page">

            <!-- Page Heading -->
            <div class="pagetitle d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                    <h1>{{ Number(loggedOnUser.role_id) === 1 ? 'All Tickets' : 'My Tickets' }}</h1>
                    <p class="text-muted mb-0">
                        Manage support requests and track their progress.
                    </p>
                </div>

                <router-link
                    to="/add-ticket"
                    class="btn btn-success rounded-pill px-4"
                >
                    <i class="bi bi-plus-lg me-2"></i>
                    Create Ticket
                </router-link>
            </div>

            <!-- Summary Cards -->
            <div class="row g-3 mb-4">

                <div class="col-12 col-md-4">
                    <div class="ticket-stat-card">
                        <div class="ticket-stat-icon total">
                            <i class="bi bi-ticket-perforated"></i>
                        </div>
                        <div>
                            <p>Total Tickets</p>
                            <h3>{{ visibleTickets.length }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="ticket-stat-card">
                        <div class="ticket-stat-icon open">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div>
                            <p>Open Tickets</p>
                            <h3>{{ ticketCount(0) }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="ticket-stat-card">
                        <div class="ticket-stat-icon closed">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <p>Closed Tickets</p>
                            <h3>{{ ticketCount(1) }}</h3>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tickets Section -->
            <div class="card ticket-main-card">

                <div class="card-body p-3 p-md-4">

                    <!-- Toolbar -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                        <div>
                            <h5 class="fw-bold mb-1">Support Requests</h5>
                            <small class="text-muted">
                                Review and manage your support tickets.
                            </small>
                        </div>

                        <div class="d-flex flex-wrap gap-2">

                            <div class="ticket-search">
                                <i class="bi bi-search"></i>
                                <input
                                    type="text"
                                    v-model="searchQuery"
                                    class="form-control"
                                    placeholder="Search tickets..."
                                >
                            </div>

                            <select
                                v-model="statusFilter"
                                class="form-select ticket-filter"
                            >
                                <option value="all">All Statuses</option>
                                <option value="0">Open</option>
                                <option value="1">Closed</option>
                                <option value="2">Archived</option>
                            </select>

                        </div>
                    </div>

                    <!-- Loading -->
                    <div v-if="initializing" class="ticket-loading">
                        <div class="spinner-border text-success"></div>
                        <p class="mt-3 text-muted mb-0">Loading support tickets...</p>
                    </div>

                    <!-- Table -->
                    <div v-else class="table-responsive">

                        <table class="table ticket-table align-middle">

                            <thead>
                                <tr>
                                    <th>Ticket Details</th>
                                    <th>Submitted By</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                <tr
                                    v-for="ticket in filteredTickets"
                                    :key="ticket.id"
                                >

                                    <!-- Ticket Details -->
                                    <td class="ticket-details-cell">

                                        <div class="ticket-title">
                                            {{ ticket.title || 'Untitled Ticket' }}
                                        </div>

                                        <div class="ticket-description">
                                            {{ ticket.content || 'No description provided.' }}
                                        </div>

                                        <small class="text-muted">
                                            Ticket #{{ ticket.id }}
                                        </small>

                                    </td>

                                    <!-- Author -->
                                    <td>
                                        <div class="ticket-author">

                                            <div class="author-avatar">
                                                {{ getInitials(ticket.author) }}
                                            </div>

                                            <div>
                                                <div class="fw-semibold">
                                                    {{ ticket.author?.first_name || 'Unknown' }}
                                                    {{ ticket.author?.last_name || '' }}
                                                </div>
                                                <small class="text-muted">Requester</small>
                                            </div>

                                        </div>
                                    </td>

                                    <!-- Status -->
                                    <td>
                                        <span
                                            v-if="ticket.status == 0"
                                            class="ticket-status open-status"
                                        >
                                            <span></span> Open
                                        </span>

                                        <span
                                            v-else-if="ticket.status == 1"
                                            class="ticket-status closed-status"
                                        >
                                            <span></span> Closed
                                        </span>

                                        <span
                                            v-else
                                            class="ticket-status archived-status"
                                        >
                                            <span></span> Archived
                                        </span>
                                    </td>

                                    <!-- Actions -->
                                    <td class="text-end">

                                        <div class="dropdown">

                                            <button
                                                class="btn ticket-action-btn dropdown-toggle"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                            >
                                                Actions
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                                                <li>
                                                    <a
                                                        href="#"
                                                        class="dropdown-item"
                                                        @click.prevent="navigateTo('/viewticket/' + ticket.id)"
                                                    >
                                                        <i class="bi bi-eye me-2"></i>
                                                        View Ticket
                                                    </a>
                                                </li>

                                                <li v-if="ticket.created_by == user.id">
                                                    <a
                                                        href="#"
                                                        class="dropdown-item"
                                                        @click.prevent="navigateTo('/edit-ticket/' + ticket.id)"
                                                    >
                                                        <i class="bi bi-pencil me-2"></i>
                                                        Edit Ticket
                                                    </a>
                                                </li>

                                                <li v-if="ticket.status == 0 && current_user_id == 1">
                                                    <a
                                                        href="#"
                                                        class="dropdown-item"
                                                        @click.prevent="replyBlog(ticket)"
                                                    >
                                                        <i class="bi bi-chat-left-text me-2"></i>
                                                        Reply
                                                    </a>
                                                </li>

                                                <li v-if="ticket.status == 0">
                                                    <a
                                                        href="#"
                                                        class="dropdown-item text-success"
                                                        @click.prevent="approveBlog(ticket.id)"
                                                    >
                                                        <i class="bi bi-check-circle me-2"></i>
                                                        Close Ticket
                                                    </a>
                                                </li>

                                                <li v-if="ticket.status == 1">
                                                    <a
                                                        href="#"
                                                        class="dropdown-item"
                                                        @click.prevent="archiveBlog(ticket.id)"
                                                    >
                                                        <i class="bi bi-archive me-2"></i>
                                                        Archive
                                                    </a>
                                                </li>

                                                <li v-if="ticket.status == 2">
                                                    <a
                                                        href="#"
                                                        class="dropdown-item"
                                                        @click.prevent="unarchiveBlog(ticket.id)"
                                                    >
                                                        <i class="bi bi-arrow-counterclockwise me-2"></i>
                                                        Restore Ticket
                                                    </a>
                                                </li>

                                                <li v-if="user.role_id == 1">
                                                    <hr class="dropdown-divider">
                                                    <a
                                                        href="#"
                                                        class="dropdown-item text-danger"
                                                        @click.prevent="deleteBlog(ticket.id)"
                                                    >
                                                        <i class="bi bi-trash me-2"></i>
                                                        Delete
                                                    </a>
                                                </li>

                                            </ul>

                                        </div>

                                    </td>

                                </tr>

                                <!-- Empty State -->
                                <tr v-if="filteredTickets.length === 0">
                                    <td colspan="4">

                                        <div class="ticket-empty-state">
                                            <i class="bi bi-inbox"></i>
                                            <h6>No tickets found</h6>
                                            <p>
                                                Try changing your search or status filter.
                                            </p>

                                            <router-link
                                                to="/add-ticket"
                                                class="btn btn-success btn-sm rounded-pill px-3"
                                            >
                                                Create a Ticket
                                            </router-link>
                                        </div>

                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                    <div
                        v-if="!initializing && filteredTickets.length > 0"
                        class="ticket-footer"
                    >
                        Showing {{ filteredTickets.length }} of
                        {{ visibleTickets.length }} tickets
                    </div>

                </div>
            </div>

            <!-- Reply Modal -->
            <div
                class="modal fade"
                id="replyTicketModal"
                tabindex="-1"
                aria-labelledby="replyTicketModalLabel"
                aria-hidden="true"
            >
                <div class="modal-dialog modal-dialog-centered modal-lg">

                    <div class="modal-content ticket-reply-modal">

                        <div class="modal-header">
                            <div>
                                <h5 class="modal-title fw-bold" id="replyTicketModalLabel">
                                    Reply to Support Ticket
                                </h5>
                                <small class="text-muted">
                                    Respond to the submitted support request.
                                </small>
                            </div>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                            ></button>
                        </div>

                        <div class="modal-body p-4">

                            <div v-if="selectedTicket" class="ticket-original-message">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <span class="small fw-semibold text-muted">
                                        ORIGINAL REQUEST
                                    </span>

                                    <span class="ticket-reference">
                                        #{{ selectedTicket.id }}
                                    </span>

                                </div>

                                <h6 class="fw-bold mb-2">
                                    {{ selectedTicket.title }}
                                </h6>

                                <p class="mb-0 text-muted">
                                    {{ selectedTicket.content }}
                                </p>

                                <div v-if="selectedTicket.image_path" class="mt-3">
                                    <img
                                        :src="getPhoto() + selectedTicket.image_path"
                                        class="img-fluid rounded ticket-attachment"
                                        alt="Ticket attachment"
                                    >
                                </div>

                            </div>

                            <div class="mt-4">

                                <label for="replyText" class="form-label fw-semibold">
                                    Your Response
                                </label>

                                <textarea
                                    v-model="replyText"
                                    id="replyText"
                                    class="form-control ticket-reply-input"
                                    rows="5"
                                    placeholder="Write your response to this support request..."
                                ></textarea>

                                <div class="invalid-feedback">
                                    Please enter your reply before submitting.
                                </div>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button
                                type="button"
                                class="btn btn-light rounded-pill px-4"
                                data-bs-dismiss="modal"
                            >
                                Cancel
                            </button>

                            <button
                                type="button"
                                class="btn btn-success rounded-pill px-4"
                                :disabled="submitting"
                                @click.prevent="submitChanges()"
                            >
                                <span
                                    v-if="submitting"
                                    class="spinner-border spinner-border-sm me-2"
                                ></span>

                                <i v-else class="bi bi-send me-2"></i>

                                {{ submitting ? 'Sending...' : 'Send Reply' }}
                            </button>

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

const toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 3000
});

export default {
    components: {
        TheMaster
    },

    data() {
        return {
            tickets: [],
            mytickets: [],

            user: {},
            loggedOnUser: {},
            current_user: "",
            current_user_id: null,

            initializing: true,
            submitting: false,

            selectedTicket: null,
            replyText: "",

            // UX/UI filters
            searchQuery: "",
            statusFilter: "all"
        };
    },

    computed: {
        visibleTickets() {
            return Number(this.loggedOnUser.role_id) === 1
                ? this.tickets
                : this.mytickets;
        },

        filteredTickets() {
            const search = this.searchQuery.trim().toLowerCase();

            return this.visibleTickets.filter(ticket => {
                const title = (ticket.title || "").toLowerCase();
                const content = (ticket.content || "").toLowerCase();

                const authorName = [
                    ticket.author?.first_name || "",
                    ticket.author?.last_name || ""
                ].join(" ").toLowerCase();

                const ticketId = String(ticket.id || "");

                const matchesSearch =
                    !search ||
                    title.includes(search) ||
                    content.includes(search) ||
                    authorName.includes(search) ||
                    ticketId.includes(search);

                const matchesStatus =
                    this.statusFilter === "all" ||
                    String(ticket.status) === this.statusFilter;

                return matchesSearch && matchesStatus;
            });
        }
    },

    methods: {
        getPhoto() {
            return "/storage/tickets/";
        },

        navigateTo(location) {
            this.$router.push(location);
        },

        ticketCount(status) {
            return this.visibleTickets.filter(
                ticket => Number(ticket.status) === Number(status)
            ).length;
        },

        getInitials(author) {
            if (!author) return "NA";

            const firstName = author.first_name || "";
            const lastName = author.last_name || "";

            const initials = [
                firstName.charAt(0),
                lastName.charAt(0)
            ].join("");

            return initials.toUpperCase() || "NA";
        },

        async loadTickets() {
            this.initializing = true;

            try {
                let response;

                // Admin loads all tickets.
                if (Number(this.loggedOnUser.role_id) === 1) {
                    response = await axios.get("/api/tickets");
                    this.tickets = response.data.tickets || [];
                } else {
                    // Other users load only their own tickets.
                    response = await axios.get(
                        `/api/usertickets/${this.current_user_id}`
                    );

                    this.mytickets = response.data.usertickets || [];
                }

                // Log activity without delaying ticket display.
                axios.post("/api/activity", {
                    description: Number(this.loggedOnUser.role_id) === 1
                        ? `${this.current_user} visited tickets page`
                        : `${this.current_user} visited my tickets page`,
                    user_id: this.current_user_id
                }).catch(error => {
                    console.error("Activity logging failed:", error);
                });

            } catch (error) {
                console.error("Error loading tickets:", error);

                toast.fire({
                    icon: "error",
                    title: "Unable to load tickets"
                });
            } finally {
                this.initializing = false;
            }
        },

        async approveBlog(id) {
            try {
                await axios.put(`/api/approveticket/${id}`);

                toast.fire({
                    icon: "success",
                    title: "Ticket has been approved"
                });

                await this.loadTickets();

            } catch (error) {
                console.error("Approve ticket error:", error);

                toast.fire({
                    icon: "error",
                    title: "Unable to approve ticket"
                });
            }
        },

        async archiveBlog(id) {
            try {
                await axios.put(`/api/archiveticket/${id}`);

                toast.fire({
                    icon: "success",
                    title: "Ticket has been archived"
                });

                await this.loadTickets();

            } catch (error) {
                console.error("Archive ticket error:", error);

                toast.fire({
                    icon: "error",
                    title: "Unable to archive ticket"
                });
            }
        },

        async unarchiveBlog(id) {
            try {
                await axios.put(`/api/unarchiveticket/${id}`);

                toast.fire({
                    icon: "success",
                    title: "Ticket has been unarchived"
                });

                await this.loadTickets();

            } catch (error) {
                console.error("Unarchive ticket error:", error);

                toast.fire({
                    icon: "error",
                    title: "Unable to unarchive ticket"
                });
            }
        },

        replyBlog(ticket) {
            this.selectedTicket = ticket;
            this.replyText = "";

            const element = document.getElementById("replyTicketModal");

            if (element) {
                bootstrap.Modal.getOrCreateInstance(element).show();
            }
        },

        validateForm() {
            const reply = this.replyText.trim();
            const input = document.getElementById("replyText");

            if (!reply) {
                input?.classList.add("is-invalid");
                return false;
            }

            input?.classList.remove("is-invalid");

            return true;
        },

        async submitChanges() {
            if (!this.validateForm() || this.submitting) {
                return;
            }

            this.submitting = true;

            try {
                await this.submitReply();
            } finally {
                this.submitting = false;
            }
        },

        async submitReply() {
            if (!this.selectedTicket) return;

            try {
                const ticketId = this.selectedTicket.id;

                await axios.put(
                    `/api/replyticket/${ticketId}`,
                    this.replyText
                );

                toast.fire({
                    icon: "success",
                    title: "Ticket replied successfully"
                });

                // Log activity without blocking the reply workflow.
                axios.post("/api/activity", {
                    description: `${this.current_user} updated ticket ID ${ticketId}`,
                    user_id: this.current_user_id
                }).catch(error => {
                    console.error("Activity logging failed:", error);
                });

                const element = document.getElementById("replyTicketModal");

                if (element) {
                    const modal = bootstrap.Modal.getInstance(element);
                    modal?.hide();
                }

                this.replyText = "";
                this.selectedTicket = null;

                await this.loadTickets();

            } catch (error) {
                console.error("Reply error:", error);

                toast.fire({
                    icon: "error",
                    title: error.response?.data?.message ||
                        "Unable to submit reply"
                });
            }
        },

        async deleteBlog(id) {
            const result = await Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#176b45",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            });

            if (!result.isConfirmed) return;

            try {
                await axios.delete(`/api/ticket/${id}`);

                toast.fire({
                    icon: "success",
                    title: "Ticket has been deleted"
                });

                await this.loadTickets();

            } catch (error) {
                console.error("Delete ticket error:", error);

                toast.fire({
                    icon: "error",
                    title: "Unable to delete ticket"
                });
            }
        },

        initializeUser() {
            try {
                const userData = localStorage.getItem("user");

                if (!userData) {
                    this.$router.push("/login");
                    return false;
                }

                this.user = JSON.parse(userData);
                this.loggedOnUser = this.user;

                this.current_user_id = this.user.id;

                this.current_user = [
                    this.user.first_name,
                    this.user.last_name
                ].filter(Boolean).join(" ");

                return true;

            } catch (error) {
                console.error("Invalid user information:", error);

                this.$router.push("/login");

                return false;
            }
        }
    },

    async mounted() {
        if (!this.initializeUser()) return;

        await this.loadTickets();
    }
};
</script>


    
    
    