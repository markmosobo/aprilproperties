
<template>
  <TheHeader />
  <TheSidebar />

  <main id="main" class="main modern-main">

    <!-- Page introduction -->
    <div class="page-intro">

      <div class="page-intro-content">

        <div class="page-eyebrow">
          <i class="bi bi-grid-1x2"></i>
          APRIL PROPERTIES LTD. MANAGEMENT
        </div>

        <h1>{{ pageTitle }}</h1>

        <p>{{ pageSubtitle }}</p>

      </div>

      <div class="page-intro-side">

        <div class="breadcrumb-modern">

          <router-link to="/dashboard">
            <i class="bi bi-house-door"></i>
            Home
          </router-link>

          <i class="bi bi-chevron-right"></i>

          <span>{{ pageTitle }}</span>

        </div>

      </div>

    </div>

    <!-- Actual page content -->
    <div class="page-content">
      <slot></slot>
    </div>

  </main>

  <TheFooter />
</template>

<script>
import TheHeader from "./TheHeader.vue";
import TheSidebar from "./TheSidebar.vue";
import TheFooter from "./TheFooter.vue";

export default {
  name: "TheMaster",

  components: {
    TheHeader,
    TheSidebar,
    TheFooter
  },

  computed: {

    pageTitle() {

      const titles = {

        "/dashboard": "Dashboard",

        // Account
        "/contactus": "Contact Information",
        "/payments": "Payment Information",

        // Property operations
        "/pmslandlords": "Landlords",
        "/managedproperties": "Properties",
        "/rentedunits": "Rented Units",
        "/vacantunits": "Vacant Units",
        "/pmstenants": "Tenants",

        // Finance
        "/pmsexpenses": "Expenses",
        "/awaitinginvoicing": "Draft Invoices",
        "/invoicestosettle": "Issued Invoices",
        "/settledinvoices": "Settled Invoices",

        // Reports
        "/monthlyrentstatement": "Monthly Rent Statement",

        // Administration
        "/all-users": "User Management",
        "/roles": "Roles",
        "/permissions": "Permissions",

        // Website management
        "/all-listings": "Property Listings",
        "/all-blogs": "Blog Management",
        "/all-abouts": "About Us",
        "/all-history": "Company History",
        "/all-testimonials": "Testimonials",
        "/all-team": "Our Team",
        "/all-missions": "Mission & Vision",
        "/all-values": "Our Values",
        "/all-awards": "Awards",
        "/all-partners": "Partnerships",
        "/all-faqs": "Frequently Asked Questions",
        "/all-contact-messages": "Messages",

        // Support
        "/itsupport": "IT Support"

      };

      return this.$route.meta?.title ||
        titles[this.$route.path] ||
        "Workspace";

    },

    pageSubtitle() {

      const subtitles = {

        "/dashboard":
          "Your property management overview.",

        "/pmslandlords":
          "Manage landlord profiles and agreements.",

        "/managedproperties":
          "Manage and monitor your property portfolio.",

        "/rentedunits":
          "View and manage occupied rental units.",

        "/vacantunits":
          "Monitor available rental units.",

        "/pmstenants":
          "Manage tenant information and tenancy records.",

        "/pmsexpenses":
          "Track and manage property expenses.",

        "/awaitinginvoicing":
          "Review and prepare invoices for issuance.",

        "/invoicestosettle":
          "Monitor invoices awaiting settlement.",

        "/settledinvoices":
          "Review completed invoice payments.",

        "/monthlyrentstatement":
          "Review monthly rental performance and collections.",

        "/all-users":
          "Manage system users and access.",

        "/roles":
          "Configure user roles.",

        "/permissions":
          "Manage system permissions.",

        "/all-listings":
          "Manage properties displayed on your website.",

        "/all-blogs":
          "Manage company news and blog content.",

        "/all-abouts":
          "Manage your company profile and information.",

        "/all-contact-messages":
          "Review messages received from website visitors."

      };

      return this.$route.meta?.subtitle ||
        subtitles[this.$route.path] ||
        "Manage your April Properties workspace.";

    }

  },

  mounted() {
    document.body.classList.remove("toggle-sidebar");
  }

};
</script>

<style scoped>

/* Main application background */
.modern-main {
  min-height: calc(100vh - 60px);
  padding-top: 24px;
  padding-bottom: 30px;
  background: #f7f9fc;
}

/* Page introduction */
.page-intro {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;

  margin-bottom: 25px;
  padding: 22px 25px;

  background: #ffffff;
  border: 1px solid #edf0f4;
  border-radius: 12px;

  box-shadow: 0 3px 15px rgba(30, 50, 70, 0.035);
}

.page-intro-content {
  min-width: 0;
}

/* Eyebrow */
.page-eyebrow {
  display: flex;
  align-items: center;
  gap: 7px;

  margin-bottom: 8px;

  color: #07804b;
  font-size: 10px;
  font-weight: 800;
  letter-spacing: 1.2px;
}

/* Heading */
.page-intro h1 {
  margin: 0;

  color: #253247;
  font-size: 25px;
  font-weight: 700;
  line-height: 1.3;
}

/* Subtitle */
.page-intro p {
  margin: 6px 0 0;

  color: #8490a1;
  font-size: 13px;
  line-height: 1.5;
}

/* Breadcrumb */
.breadcrumb-modern {
  display: flex;
  align-items: center;
  gap: 9px;

  color: #9aa4b2;
  font-size: 12px;
  white-space: nowrap;
}

.breadcrumb-modern a {
  display: flex;
  align-items: center;
  gap: 5px;

  color: #657386;
  text-decoration: none;
  transition: color 0.2s ease;
}

.breadcrumb-modern a:hover {
  color: #07804b;
}

.breadcrumb-modern span {
  color: #07804b;
  font-weight: 600;
}

/* Page content */
.page-content {
  width: 100%;
}

/* Responsive layout */
@media (max-width: 768px) {

  .modern-main {
    padding-top: 15px;
  }

  .page-intro {
    align-items: flex-start;
    flex-direction: column;

    padding: 18px;
    margin-bottom: 18px;
  }

  .page-intro h1 {
    font-size: 21px;
  }

  .breadcrumb-modern {
    white-space: normal;
    flex-wrap: wrap;
  }

}

</style>
