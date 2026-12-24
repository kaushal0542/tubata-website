<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


?>

<style>
/* ============================================================
   DARK BROWN THEME — Left Sidebar + Top Bar + Footer
   ============================================================ */

:root {
  --brown-dark:   #2c1a0e;   /* deepest brown — sidebar bg */
  --brown-mid:    #3d2410;   /* sidebar hover / active */
  --brown-accent: #7b3f00;   /* accent / active highlight */
  --brown-top:    #2c1a0e;   /* topbar bg */
  --brown-border: #4a2c14;   /* dividers */
  --sidebar-w:    240px;
  --topbar-h:     54px;
  --text-light:   #f5e6d3;
  --text-muted:   #c4a882;
}

/* ── Reset body ── */
body {
  margin: 0;
  padding: 0;
  background: #c8a882;
}

/* ============================================================
   TOP BAR
   ============================================================ */
#topbar {
  position: fixed;
  top: 0;
  left: var(--sidebar-w);
  right: 0;
  height: var(--topbar-h);
  background: linear-gradient(90deg, #3d1f08 0%, #6b3410 40%, #3d1f08 100%);
  border-bottom: 2px solid #c87941;
  box-shadow: 0 3px 16px rgba(0,0,0,0.5), 0 1px 0 rgba(255,180,80,0.15) inset;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 18px;
  gap: 10px;
  z-index: 1040;
  transition: left 0.3s ease;
}

/* ── Left section: hamburger + nav links ── */
.topbar-left {
  display: flex;
  align-items: center;
  gap: 4px;
  flex-shrink: 0;
}

/* ── Right section: user + logout ── */
.topbar-right {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-shrink: 0;
}

/* Mobile hamburger (shown only on small screens) */
#sidebarToggle {
  display: none;
  background: none;
  border: none;
  color: var(--text-light);
  font-size: 1.5rem;
  cursor: pointer;
  padding: 0 6px;
  line-height: 1;
}

/* Topbar centre title */
.topbar-title {
  flex: 1;
  text-align: center;
  color: #f5e6d3;
  font-size: 1rem;
  font-weight: 700;
  letter-spacing: 0.8px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  pointer-events: none;
  text-shadow: 0 1px 4px rgba(0,0,0,0.4);
}

@media (max-width: 575px) {
  .topbar-title { display: none; }
}

.topbar-user {
  display: flex;
  align-items: center;
  gap: 7px;
  color: var(--text-light);
  font-size: 0.88rem;
  font-weight: 600;
  background: rgba(255,255,255,0.07);
  padding: 5px 12px;
  border-radius: 20px;
  border: 1px solid rgba(200,130,60,0.3);
}

.topbar-user i {
  font-size: 1.1rem;
  color: #e8b87a;
}

.topbar-logout {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 5px 14px;
  background: linear-gradient(135deg, #8b1a1a, #6b1010);
  color: #fff;
  border-radius: 6px;
  font-size: 0.82rem;
  font-weight: 600;
  text-decoration: none;
  border: 1px solid #c03030;
  box-shadow: 0 2px 6px rgba(0,0,0,0.3);
  transition: background 0.2s, box-shadow 0.2s;
  white-space: nowrap;
}
.topbar-logout:hover {
  background: linear-gradient(135deg, #a02020, #801515);
  box-shadow: 0 3px 10px rgba(0,0,0,0.4);
  color: #fff;
}

/* ============================================================
   LEFT SIDEBAR
   ============================================================ */
#sidebar {
  position: fixed;
  top: 0;
  left: 0;
  width: var(--sidebar-w);
  height: 100vh;
  background: var(--brown-dark);
  display: flex;
  flex-direction: column;
  z-index: 1050;
  overflow-y: auto;
  box-shadow: 3px 0 12px rgba(0,0,0,0.4);
  transition: left 0.3s ease;
}

/* Logo area */
.sidebar-logo {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 20px 18px;
  border-bottom: 1px solid transparent;
  border-image: linear-gradient(90deg, transparent, #c87941, transparent) 1;
  text-decoration: none;
  background: linear-gradient(180deg, rgba(255,255,255,0.06) 0%, transparent 100%);
  position: relative;
}

.sidebar-logo::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 10%;
  width: 80%;
  height: 1px;
  background: linear-gradient(90deg, transparent, #c87941 50%, transparent);
}

.sidebar-logo img {
  height: 46px;
  width: 46px;
  border-radius: 10px;
  object-fit: cover;
  box-shadow: 0 0 0 2px #c87941, 0 4px 12px rgba(0,0,0,0.4);
  flex-shrink: 0;
}

.sidebar-logo .sitename {
  font-size: 1.55rem;
  font-weight: 800;
  margin: 0;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  background: linear-gradient(135deg, #f5e6d3 0%, #e8b87a 50%, #c87941 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  text-shadow: none;
  line-height: 1.2;
  filter: drop-shadow(0 1px 3px rgba(0,0,0,0.4));
}

/* Nav list */
.sidebar-nav {
  list-style: none;
  margin: 10px 0 0;
  padding: 0 10px;
  flex: 1;
}

.sidebar-nav li {
  margin-bottom: 2px;
}

.sidebar-nav > li > a,
.sidebar-nav > li > .sidebar-toggle-link {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 12px;
  color: var(--text-muted);
  font-size: 0.88rem;
  font-weight: 500;
  border-radius: 7px;
  text-decoration: none;
  cursor: pointer;
  transition: background 0.2s, color 0.2s;
  user-select: none;
}

.sidebar-nav > li > a:hover,
.sidebar-nav > li > .sidebar-toggle-link:hover,
.sidebar-nav > li > a.active,
.sidebar-nav > li.open > .sidebar-toggle-link {
  background: var(--brown-mid);
  color: var(--text-light);
}

.sidebar-nav > li > a i,
.sidebar-nav > li > .sidebar-toggle-link i {
  font-size: 1rem;
  margin-right: 8px;
  flex-shrink: 0;
}

.sidebar-nav .chevron {
  font-size: 0.75rem;
  transition: transform 0.25s;
  margin-left: auto;
}

.sidebar-nav li.open .chevron {
  transform: rotate(180deg);
}

/* Sub-menu */
.sidebar-submenu {
  list-style: none;
  margin: 4px 0 4px 14px;
  padding: 0;
  display: none;
  border-left: 2px solid var(--brown-accent);
}

.sidebar-nav li.open .sidebar-submenu {
  display: block;
}

.sidebar-submenu li a {
  display: block;
  padding: 8px 14px;
  color: var(--text-muted);
  font-size: 0.83rem;
  text-decoration: none;
  border-radius: 5px;
  transition: background 0.2s, color 0.2s;
}

.sidebar-submenu li a:hover,
.sidebar-submenu li a.active {
  background: var(--brown-mid);
  color: var(--text-light);
}

/* ============================================================
   MAIN CONTENT OFFSET
   ============================================================ */
body > main,
body .main,
main.main {
  margin-left: var(--sidebar-w);
  margin-top: var(--topbar-h);
  min-height: calc(100vh - var(--topbar-h));
  padding: 16px;
  box-sizing: border-box;
}

/* ============================================================
   FOOTER
   ============================================================ */
footer {
  margin-left: var(--sidebar-w) !important;
  background: var(--brown-dark) !important;
  color: var(--text-muted) !important;
  padding: 14px 0 !important;
  text-align: center;
  font-size: 0.85rem;
  border-top: 1px solid var(--brown-border);
}

footer p { margin: 0; color: var(--text-muted); }
footer strong { color: var(--text-light); }

/* ============================================================
   OVERLAY (mobile)
   ============================================================ */
#sidebarOverlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.5);
  z-index: 1045;
}
#sidebarOverlay.active { display: block; }

/* ============================================================
   RESPONSIVE — collapse sidebar on small screens
   ============================================================ */
@media (max-width: 991px) {
  #sidebar {
    left: calc(-1 * var(--sidebar-w));
  }
  #sidebar.open {
    left: 0;
  }
  #topbar {
    left: 0;
  }
  #sidebarToggle {
    display: block;
  }
  body > main,
  body .main,
  main.main {
    margin-left: 0;
  }
  footer {
    margin-left: 0 !important;
  }
}
</style>

<!-- Sidebar Overlay -->
<div id="sidebarOverlay"></div>

<!-- ============================================================
     LEFT SIDEBAR
     ============================================================ -->
<aside id="sidebar">

  <!-- Logo -->
  <a href="home.php" class="sidebar-logo">
    <img src="assets/img/logo.png" alt="lotusleaf Logo">
    <h1 class="sitename">lotusleaf</h1>
  </a>

  <!-- Navigation -->
  <ul class="sidebar-nav">

    <li>
      <a href="home.php">
        <i class="bi bi-house-door"></i> Home
      </a>
    </li>
    <?php if(in_array($_SESSION['RoleID'], [1,2,3])) { ?>
    <li class="dropdown-item-wrap">
      <span class="sidebar-toggle-link" data-target="sub-master">
        <span><i class="bi bi-balloon-fill"></i>Party</span>
        <i class="bi bi-chevron-down chevron"></i>
      </span>
      <ul class="sidebar-submenu" id="sub-master">
     
         <li><a href="book_party.php">Party Booking</a></li>
        <li><a href="party_booking_report.php">Party Book Report</a></li>
        <li><a href="web_booking_report.php">Web Booking Report</a></li>
        
      </ul>
    </li>
    
    
     <?php }?>
    <!-- Master -->
    <!--
    <li class="dropdown-item-wrap">
      <span class="sidebar-toggle-link" data-target="sub-master">
        <span><i class="bi bi-grid"></i> Master</span>
        <i class="bi bi-chevron-down chevron"></i>
      </span>
      <ul class="sidebar-submenu" id="sub-master">
        <li><a href="company_master.php">Company Master</a></li>
         <li><a href="party_type_master.php">Party Type</a></li>
        <li><a href="aggregate_master.php">Aggregate Master</a></li>
        <li><a href="discount_master.php">Aggregate Commission</a></li>
      </ul>
    </li>  --> 

    <!-- Sale -->
     <?php if(in_array($_SESSION['RoleID'], [1,2])) { ?> 
    <li class="dropdown-item-wrap">
      <span class="sidebar-toggle-link" data-target="sub-sale">
        <span><i class="bi bi-cart3"></i> Sale</span>
        <i class="bi bi-chevron-down chevron"></i>
      </span>
      <ul class="sidebar-submenu" id="sub-sale">
        <li><a href="salepunch.php">Sale Punch</a></li>
        <!--<li><a href="sale_modify.php">Sale Modify</a></li>--> 
        <li><a href="party_sale_punch.php">Party Sale Punch</a></li>
        
      </ul>
    </li>

     <li class="dropdown-item-wrap">
      <span class="sidebar-toggle-link" data-target="sub-sale">
        <span><i class="bi bi-cash-stack"></i>Cash</span>
        <i class="bi bi-chevron-down chevron"></i>
      </span>
      <ul class="sidebar-submenu" id="sub-sale">
          <!--<li><a href="cash_management.php">Cash Management</a></li>-->
          <li><a href="cash_save.php">Cash Entry</a></li>
          <li><a href="cash_ledger.php">Cash Ledger</a></li>
      </ul>
    </li>

    
    <!-- Report -->
    <li class="dropdown-item-wrap">
      <span class="sidebar-toggle-link" data-target="sub-report">
        <span><i class="bi bi-bar-chart-line"></i> Report</span>
        <i class="bi bi-chevron-down chevron"></i>
      </span>
      <ul class="sidebar-submenu" id="sub-report">
        <li><a href="mis_report.php">MIS Report</a></li>
         <li><a href="report.php">Sale Report</a></li>
        <!--<li><a href="cash_management_report.php">Cash Management Report</a></li>-->
        <li><a href="lunch_report.php">Lunch Report</a></li>
       
      </ul>
    </li>
    <?php }?>
    <!--<li>
      <a href="#">
        <i class="bi bi-telephone"></i> Contact
      </a>
    </li>-->

  </ul>
</aside>

<!-- ============================================================
     TOP BAR  (nav links left | title centre | user + logout right)
     ============================================================ -->
<div id="topbar">

  <!-- LEFT: hamburger -->
  <div class="topbar-left">
    <button id="sidebarToggle" aria-label="Toggle sidebar">
      <i class="bi bi-list"></i>
    </button>
  </div>

  <!-- CENTRE: title -->
  <div class="topbar-title">
    lotusleaf Sale Management System
  </div>

  <!-- RIGHT: user + logout -->
  <div class="topbar-right">
    <?php if (isset($_SESSION['username'])): ?>
      <div class="topbar-user">
        <i class="bi bi-person-circle"></i>
        <span><?= htmlspecialchars($_SESSION['username']); ?></span>
      </div>
      <a href="logout.php" class="topbar-logout">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    <?php endif; ?>
  </div>

</div>

<script>
(function () {
  const sidebar  = document.getElementById('sidebar');
  const overlay  = document.getElementById('sidebarOverlay');
  const toggle   = document.getElementById('sidebarToggle');

  /* ── Mobile open/close ── */
  function openSidebar()  { sidebar.classList.add('open');  overlay.classList.add('active'); }
  function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('active'); }

  toggle.addEventListener('click', () =>
    sidebar.classList.contains('open') ? closeSidebar() : openSidebar()
  );
  overlay.addEventListener('click', closeSidebar);
  window.addEventListener('resize', () => { if (window.innerWidth > 991) closeSidebar(); });

  /* ── Accordion sub-menus ── */
  document.querySelectorAll('.sidebar-toggle-link').forEach(link => {
    link.addEventListener('click', function () {
      const parent = this.closest('li');
      const isOpen = parent.classList.contains('open');

      /* Close all */
      document.querySelectorAll('.sidebar-nav li.open').forEach(li => li.classList.remove('open'));

      if (!isOpen) parent.classList.add('open');
    });
  });

  /* ── Auto-open active section based on current page ── */
  const page = window.location.pathname.split('/').pop();
  const map = {
    'company_master.php':          'sub-master',
    'aggregate_master.php':        'sub-master',
    'discount_master.php':         'sub-master',
    'salepunch.php':               'sub-sale',
    'sale_modify.php':             'sub-sale',
    'cash_management.php':         'sub-sale',
    'mis_report.php':              'sub-report',
    'lunch_report.php':            'sub-report',
    'report.php':                  'sub-report',
    'cash_management_report.php':  'sub-report',
  };

  if (map[page]) {
    const subId = map[page];
    const subEl = document.getElementById(subId);
    if (subEl) {
      subEl.closest('li').classList.add('open');
    }
  }

  /* ── Mark active link ── */
  document.querySelectorAll('.sidebar-nav a').forEach(a => {
    if (a.getAttribute('href') === page) a.classList.add('active');
  });
})();
</script>
