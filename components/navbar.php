
  <style>
    body{
      margin:0;
      font-family:system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial;
      background:#f5f7fb;
   
    }

    /* NAV */
    nav.site-nav{
      background: #22255bf6;
      color:#fff;
      width:100%;
    }

    nav.site-nav .nav-container{
      max-width:1401px;
      margin:0 auto;
      padding:10px 20px;
      display:flex;
      align-items:center;
      gap:16px;
    }

    /* brand */
    nav.site-nav .brand{
      display:flex;
      align-items:center;
      gap:10px;
      text-decoration:none;
      color:#fff;
      white-space:nowrap;
      font-weight:700;
      font-size:18px;
    }
    nav.site-nav .brand .mark{
      width:34px;height:34px;border-radius:6px;
      display:inline-flex;align-items:center;justify-content:center;
      border:2px solid rgba(255,255,255,0.12);
      font-size:16px;
    }

    /* main nav list */
    nav.site-nav .nav-list{
      display:flex;
      list-style:none;
      gap:4px;
      align-items:center;
    }
    nav.site-nav .nav-list > li{ position:relative; }

    nav.site-nav .nav-list a.top-link{
      display:flex;align-items:center;gap:8px;
      padding:14px 12px;
      color:#fff;
      text-decoration:none;
      font-size:15px;
    }
    nav.site-nav .nav-list a.top-link:hover{ color:#e9732a; }
    nav.site-nav .caret{ color:#cbd3e0; font-size:11px; margin-left:6px; }

    /* actions */
    nav.site-nav .nav-actions{ margin-left:auto; display:flex; align-items:center; gap:12px }
    nav.site-nav .search-icon{ color:#cbd3e0; font-size:16px; cursor:pointer }
    nav.site-nav .quote-btn{
      background:#e9732a;
      color:#fff;
      padding:9px 14px;
      border-radius:4px;
      text-decoration:none;
      font-weight:600;
    }

    /* dropdown base */
    nav.site-nav .dropdown,
    nav.site-nav .submenu{
      position:absolute;
      min-width:220px;
      background:#4c4f88cc;
      border-radius:4px;
      box-shadow:0 8px 20px rgba(0,0,0,0.35);
      padding:6px 0;
      opacity:0;
      visibility:hidden;
      transition:opacity .2s ease,visibility .2s ease;
      z-index:1200;
    }

    /* first-level dropdown */
    nav.site-nav .dropdown{ top:100%; left:0; }

    /* submenu (flyout) */
    nav.site-nav .submenu{ top:0; left:100%; z-index:1300; }

    /* list inside dropdown */
    nav.site-nav .dropdown ul,
    nav.site-nav .submenu ul{ list-style:none;margin:0;padding:0; }
    nav.site-nav .dropdown li,
    nav.site-nav .submenu li{ position:relative; }
    nav.site-nav .dropdown a,
    nav.site-nav .submenu a{
      display:block;
      padding:10px 14px;
      color:#fff;
      text-decoration:none;
      white-space:nowrap;
      font-size:14px;
    }
    nav.site-nav .dropdown a:hover,
    nav.site-nav .submenu a:hover{
      background:rgba(255,255,255,0.05);
      color:#e9732a;
    }

    /* hover activation */
    nav.site-nav .nav-list > li:hover > .dropdown{
      opacity:1; visibility:visible;
    }
    nav.site-nav .dropdown li:hover > .submenu,
    nav.site-nav .submenu:hover{
      opacity:1; visibility:visible;
    }

    /* mobile */
    nav.site-nav .menu-toggle{ display:none; font-size:22px; cursor:pointer; color:#fff }

    @media (max-width: 991px){
      nav.site-nav .menu-toggle{ display:block; }
      nav.site-nav .nav-container{ padding:12px 16px; gap:10px; }

      nav.site-nav .nav-list{ display:none; flex-direction:column; width:100%; gap:0; }
      nav.site-nav .nav-list.open{ display:flex; }

      nav.site-nav .nav-list > li{ width:100%; }
      nav.site-nav .nav-list a.top-link{ padding:12px 10px; }

      /* dropdowns stack */
      nav.site-nav .dropdown,
      nav.site-nav .submenu{
        position:static;
        opacity:1;
        visibility:visible;
        display:none;
        box-shadow:none;
        background:transparent;
        padding:0;
      }

      nav.site-nav .nav-list li.active > .dropdown{ display:flex; flex-direction:column; }
      nav.site-nav .dropdown li.active > .submenu{ display:flex; flex-direction:column; }

      nav.site-nav .dropdown a{ padding-left:20px; color:#cbd3e0; font-size:14px }
      nav.site-nav .submenu a{ padding-left:34px; color:#cbd3e0; font-size:14px }
      nav.site-nav .caret{ float:right; }
    }

    a:focus{ outline:2px solid rgba(233,115,42,0.18); outline-offset:2px; border-radius:4px; }
  </style>


<nav class="site-nav" aria-label="Main navigation">
  <div class="nav-container">

    <!-- Brand -->
    <a href="#" class="brand" aria-label="Maritime Cook Islands home">
  <img src="./img/logo.svg" alt="">
    </a>

    <!-- hamburger -->
    <div class="menu-toggle" aria-hidden="true" title="Toggle menu">
      <i class="fas fa-bars"></i>
    </div>

    <!-- NAV LIST (starts immediately after logo) -->
    <ul class="nav-list" role="menubar">

      <!-- About Us -->
      <li class="has-sub" role="none">
        <a class="top-link" href="#" role="menuitem" aria-haspopup="true" aria-expanded="false">
          About Us <i class="fas fa-caret-down caret" aria-hidden="true"></i>
        </a>

        <div class="dropdown" role="menu" aria-label="About Us submenu">
          <ul>
            <li><a href="#" role="menuitem">About MCI</a></li>
            <li><a href="#" role="menuitem">Why Choose The Cook Islands</a></li>
            <li><a href="#" role="menuitem">Meet The Team</a></li>
            <li><a href="#" role="menuitem">Cook Islands Agents</a></li>
            <li><a href="#" role="menuitem">Ministry of support</a></li>
          </ul>
        </div>
      </li>

      <!-- Cook Islands -->
      <li class="has-sub" role="none">
        <a class="top-link" href="#" role="menuitem" aria-haspopup="true" aria-expanded="false">
          Cook Islands <i class="fas fa-caret-down caret" aria-hidden="true"></i>
        </a>

        <div class="dropdown" role="menu" aria-label="Cook Islands submenu">
          <ul>
            <li><a href="#">Sanctions Monitoring Program</a></li>
            <li><a href="#">Cook Islands Maritime Legislation</a></li>
            <li><a href="#">Cook Islands Maritime Jurisdiction</a></li>
            <li><a href="#">International Maritime Organizaiton</a></li>
            <li><a href="#">CookIslands Lawyers</a></li>
            <li><a href="#">Approved Fule Suppliers</a></li>
          </ul>
        </div>
      </li>

      <!-- Registration -->
      <li class="has-sub" role="none">
        <a class="top-link" href="#" role="menuitem" aria-haspopup="true" aria-expanded="false">
          Registration <i class="fas fa-caret-down caret" aria-hidden="true"></i>
        </a>

        <div class="dropdown" role="menu" aria-label="Registration submenu">
          <ul>
            <li><a href="#">Online Registration</a></li>
            <li><a href="#">Vessel Registration Requirements</a></li>

            <!-- Yacht Registration (submenu flyout to right) -->
            <li class="has-sub">
              <a href="#">Yacht Registration <i class="fas fa-caret-right caret" aria-hidden="true"></i></a>
              <div class="submenu" role="menu" aria-label="Yacht Registration submenu">
                <ul>
                  <li><a href="#">Commercial Yachts</a></li>
                  <li><a href="#">Private Yachts</a></li>
                  <li><a href="#">Dual Registration</a></li>
                </ul>
              </div>
            </li>

            <li><a href="#">Ownership Structure</a></li>
            <li><a href="#">Mortgage Registration</a></li>

            <!-- Civil Liability Certificates (submenu flyout to right) -->
            <li class="has-sub">
              <a href="#">Civil Liability Certificates <i class="fas fa-caret-right caret" aria-hidden="true"></i></a>
              <div class="submenu" role="menu" aria-label="Civil Liability Certificates submenu">
                <ul>
                  <li><a href="#">P&amp;I Insurance</a></li>
                  <li><a href="#">Bunkers</a></li>
                  <li><a href="#">CLC</a></li>
                  <li><a href="#">Wrecks</a></li>
                </ul>
              </div>
            </li>

          </ul>
        </div>
      </li>

      <!-- Survey and Certification -->
      <li class="has-sub" role="none">
        <a class="top-link" href="#" role="menuitem" aria-haspopup="true" aria-expanded="false">
          Survey and Certification <i class="fas fa-caret-down caret" aria-hidden="true"></i>
        </a>

        <div class="dropdown" role="menu" aria-label="Survey submenu">
          <ul>
            <li><a href="#">Classification Societies</a></li>
            <li><a href="#">Recognised Security Organizations</a></li>
            <li><a href="#">Cook Islands Approved Surveyors</a></li>
            <li><a href="#">Port and State Control Compliance Support</a></li>
            <li><a href="#">Electronic Certification Verification</a></li>
            <li><a href="#">Ship to Ship Transfers</a></li>
            <li><a href="#">Safe Manning Guidlines</a></li>
          </ul>
        </div>
      </li>

      <!-- Seafarers -->
      <li class="has-sub" role="none">
        <a class="top-link" href="#" role="menuitem" aria-haspopup="true" aria-expanded="false">
          Seafarers <i class="fas fa-caret-down caret" aria-hidden="true"></i>
        </a>

        <div class="dropdown" role="menu" aria-label="Seafarers submenu">
          <ul>
            <li><a href="#">Seafarers Training &amp; Certifications</a></li>
            <li><a href="#">Certificate of Endorsement</a></li>
            <li><a href="#">Approved Training Centers</a></li>
            <li><a href="#">Fit &amp; Proper Person</a></li>
            <li><a href="#">Seafarer Discharge Book</a></li>
            <li><a href="#">STCW Dispensations</a></li>
            <li><a href="#">Certificate of Medical Fitness</a></li>
            <li><a href="#">Seafarer Certificate Verification</a></li>
            <li><a href="#">Appeals</a></li>
            <li><a href="#">Seafarer FAQ</a></li>
          </ul>
        </div>
      </li>

      <!-- Info Center -->
      <li class="has-sub" role="none">
        <a class="top-link" href="#" role="menuitem" aria-haspopup="true" aria-expanded="false">
          Info Center <i class="fas fa-caret-down caret" aria-hidden="true"></i>
        </a>

        <div class="dropdown" role="menu" aria-label="Info Center submenu">
          <ul>
            <li><a href="#">Document Library</a></li>
            <li><a href="#">Calendar of Events</a></li>
          </ul>
        </div>
      </li>

    </ul>

    <!-- right actions -->
    <div class="nav-actions" aria-hidden="false">
      <a class="search-icon" href="#" title="Search"><i class="fas fa-search"></i></a>

    </div>

  </div>
</nav>

<script>
/* Mobile behavior:
 - hamburger toggles nav-list
 - clicking any parent (.has-sub > a) toggles that parent's .active (accordion)
*/
(function(){
  const MOBILE_BREAKPOINT = 991;
  const menuToggle = document.querySelector('.menu-toggle');
  const navList = document.querySelector('.nav-list');

  if(menuToggle){
    menuToggle.addEventListener('click', () => {
      navList.classList.toggle('open');
    });
  }

  // Add click toggles for any item that has children
  document.querySelectorAll('.has-sub > a').forEach(anchor => {
    anchor.addEventListener('click', function(e){
      const parentLi = this.parentElement;
      if(window.innerWidth <= MOBILE_BREAKPOINT){
        // prevent default so top-level isn't followed on mobile
        e.preventDefault();
        parentLi.classList.toggle('active');
      }
      // on desktop do nothing (hover controls dropdown)
    });
  });

  // optional: close mobile nav when clicking outside
  document.addEventListener('click', (e)=>{
    if(window.innerWidth <= MOBILE_BREAKPOINT){
      const inside = e.target.closest('.nav-container');
      if(!inside){
        navList.classList.remove('open');
        document.querySelectorAll('.has-sub.active').forEach(li => li.classList.remove('active'));
      }
    }
  });

  // cleanup on resize
  window.addEventListener('resize', () => {
    if(window.innerWidth > MOBILE_BREAKPOINT){
      navList.classList.remove('open');
      document.querySelectorAll('.has-sub.active').forEach(li => li.classList.remove('active'));
    }
  });
})();
</script>


