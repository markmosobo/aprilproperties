
<template>
  <aside id="sidebar" class="sidebar modern-sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <template
        v-for="section in navigationSections"
        :key="section.title"
      >

        <li class="nav-heading">
          {{ section.title }}
        </li>

        <li
          v-for="item in section.items"
          :key="item.to"
          class="nav-item"
        >

          <router-link
            :to="item.to"
            custom
            v-slot="{ href, navigate, isActive }"
          >

            <a
              :href="href"
              class="nav-link modern-nav-link"
              :class="{ active: isActive }"
              :aria-current="isActive ? 'page' : null"
              @click="navigate"
            >

              <i :class="item.icon"></i>

              <span>{{ item.label }}</span>

              <i
                v-if="isActive"
                class="bi bi-chevron-right ms-auto active-indicator"
              ></i>

            </a>

          </router-link>

        </li>

      </template>

    </ul>

  </aside>
</template>

<script>
export default {

  name: "TheSidebar",

  data() {
    return {
      user: null
    };
  },

  computed: {

    userRole() {
      return Number(this.user?.role_id || 0);
    },

    isPropertyManager() {
      return this.userRole === 1 || this.userRole === 2;
    },

    isAdmin() {
      return this.userRole === 1;
    },

    navigationSections() {

      const sections = [];

      // =====================================
      // GENERAL
      // =====================================

      sections.push({
        title: "GENERAL",

        items: [
          {
            label: "Dashboard",
            to: "/dashboard",
            icon: "bi bi-grid"
          }
        ]
      });


      // =====================================
      // PROPERTY OPERATIONS
      // =====================================

      if (this.isPropertyManager) {

        sections.push({

          title: "PROPERTY OPERATIONS",

          items: [

            {
              label: "Landlords",
              to: "/pmslandlords",
              icon: "bi bi-people"
            },

            {
              label: "Properties",
              to: "/managedproperties",
              icon: "bi bi-buildings"
            },

            {
              label: "Rented Units",
              to: "/rentedunits",
              icon: "bi bi-house-check"
            },

            {
              label: "Vacant Units",
              to: "/vacantunits",
              icon: "bi bi-house"
            },

            {
              label: "Tenants",
              to: "/pmstenants",
              icon: "bi bi-person-vcard"
            }

          ]

        });


        // =====================================
        // FINANCE & BILLING
        // =====================================

        // sections.push({

        //   title: "FINANCE & BILLING",

        //   items: [

        //     {
        //       label: "Expenses",
        //       to: "/pmsexpenses",
        //       icon: "bi bi-wallet2"
        //     },

        //     {
        //       label: "Draft Invoices",
        //       to: "/draft-invoices",
        //       icon: "bi bi-file-earmark-plus"
        //     },

        //     {
        //       label: "Issued Invoices",
        //       to: "/invoicestosettle",
        //       icon: "bi bi-file-earmark-text"
        //     },

        //     {
        //       label: "Settled Invoices",
        //       to: "/settledinvoices",
        //       icon: "bi bi-file-earmark-check"
        //     }

        //   ]

        // });


        // =====================================
        // REPORTS & ANALYTICS
        // =====================================

        sections.push({

          title: "REPORTS & ANALYTICS",

          items: [

            {
              label: "Monthly Rent Statement",
              to: "/monthlyrentstatement",
              icon: "bi bi-file-earmark-spreadsheet"
            }

          ]

        });


        // =====================================
        // WEBSITE CONTENT
        // =====================================

        // sections.push({

        //   title: "WEBSITE CONTENT",

        //   items: [

        //     {
        //       label: "Property Listings",
        //       to: "/all-listings",
        //       icon: "bi bi-buildings"
        //     },

        //     {
        //       label: "Blogs",
        //       to: "/all-blogs",
        //       icon: "bi bi-journal-text"
        //     }

        //   ]

        // });


        // =====================================
        // COMPANY PROFILE
        // =====================================

        // sections.push({

        //   title: "COMPANY PROFILE",

        //   items: [

        //     {
        //       label: "About Us",
        //       to: "/all-abouts",
        //       icon: "bi bi-info-circle"
        //     },

        //     {
        //       label: "Company History",
        //       to: "/all-history",
        //       icon: "bi bi-clock-history"
        //     },

        //     {
        //       label: "Mission & Vision",
        //       to: "/all-missions",
        //       icon: "bi bi-bullseye"
        //     },

        //     {
        //       label: "Our Values",
        //       to: "/all-values",
        //       icon: "bi bi-gem"
        //     },

        //     {
        //       label: "Our Team",
        //       to: "/all-team",
        //       icon: "bi bi-people"
        //     },

        //     {
        //       label: "Testimonials",
        //       to: "/all-testimonials",
        //       icon: "bi bi-chat-quote"
        //     },

        //     {
        //       label: "Awards",
        //       to: "/all-awards",
        //       icon: "bi bi-award"
        //     },

        //     {
        //       label: "Partnerships",
        //       to: "/all-partners",
        //       icon: "bi bi-diagram-3"
        //     },

        //     {
        //       label: "FAQs",
        //       to: "/all-faqs",
        //       icon: "bi bi-question-circle"
        //     }

        //   ]

        // });


        // =====================================
        // COMMUNICATION
        // =====================================

        // sections.push({

        //   title: "COMMUNICATION",

        //   items: [

        //     {
        //       label: "Messages",
        //       to: "/all-contact-messages",
        //       icon: "bi bi-chat-left-text"
        //     }

        //   ]

        // });

      }


      // =====================================
      // ADMINISTRATION
      // Administrator only
      // =====================================

      if (this.isAdmin) {

        sections.push({

          title: "ADMINISTRATION",

          items: [

            {
              label: "All Users",
              to: "/all-users",
              icon: "bi bi-people"
            },

            {
              label: "Roles",
              to: "/roles",
              icon: "bi bi-person-gear"
            },

            {
              label: "Permissions",
              to: "/permissions",
              icon: "bi bi-shield-lock"
            }

          ]

        });

      }


      // =====================================
      // ACCOUNT & SETUP
      // =====================================

      sections.push({

        title: "ACCOUNT & SETUP",

        items: [

          {
            label: "Contact Info",
            to: "/contactus",
            icon: "bi bi-person-lines-fill"
          },

          {
            label: "Payment Info",
            to: "/payments",
            icon: "bi bi-credit-card"
          }

        ]

      });


      // =====================================
      // SUPPORT
      // =====================================

      sections.push({

        title: "SUPPORT",

        items: [

          {
            label: "IT Support",
            to: "/itsupport",
            icon: "bi bi-headset"
          }

        ]

      });


      return sections;

    }

  },

  mounted() {

    try {

      const storedUser = localStorage.getItem("user");

      this.user = storedUser
        ? JSON.parse(storedUser)
        : null;

    } catch (error) {

      console.error(
        "Unable to load user information:",
        error
      );

      this.user = null;

    }

  }

};
</script>

<style scoped>

/* Sidebar */
.modern-sidebar {
  padding-top: 12px;
  padding-bottom: 25px;
}

/* Navigation container */
.sidebar-nav {
  padding: 0 12px;
}

/* Section headings */
.sidebar-nav .nav-heading {
  padding: 19px 12px 8px;

  font-size: 10px;
  font-weight: 700;
  letter-spacing: 1.1px;

  color: #8a94a6;

  text-transform: uppercase;
}

/* Navigation links */
.sidebar-nav .modern-nav-link {

  display: flex;
  align-items: center;
  gap: 12px;

  min-height: 43px;

  margin: 3px 0;
  padding: 10px 12px;

  border-radius: 8px;

  font-size: 13px;
  font-weight: 500;

  color: #596579;
  background: transparent;

  transition:
    background-color 0.2s ease,
    color 0.2s ease,
    padding-left 0.2s ease;

}

/* Icons */
.sidebar-nav .modern-nav-link > i:first-child {

  width: 19px;

  font-size: 16px;
  text-align: center;

  color: #8993a4;

  transition: color 0.2s ease;

}

/* Hover */
.sidebar-nav .modern-nav-link:hover {

  background-color: #f3f7f5;
  color: #00502d;

  padding-left: 15px;

}

.sidebar-nav .modern-nav-link:hover > i:first-child {
  color: #00502d;
}

/* Active page */
.sidebar-nav .modern-nav-link.active {

  background-color: #e8f2ed;
  color: #00502d;

  font-weight: 700;

}

.sidebar-nav .modern-nav-link.active > i:first-child {
  color: #00502d;
}

/* Active indicator */
.active-indicator {

  font-size: 11px;
  color: #00502d;

}

/* Link labels */
.sidebar-nav .modern-nav-link span {
  line-height: 1.4;
}

/* Responsive */
@media (max-width: 768px) {

  .sidebar-nav {
    padding-left: 8px;
    padding-right: 8px;
  }

  .sidebar-nav .modern-nav-link {

    min-height: 42px;
    font-size: 13px;

  }

}

</style>
