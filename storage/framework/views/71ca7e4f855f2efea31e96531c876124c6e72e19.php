<style>
nav { 
  display: block !important; 
  visibility: visible !important; 
  opacity: 1 !important;
  transition: all 0.3s ease;
}
nav .container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
}
.nav-links a:hover {
  color: #C9A961 !important;
}
.nav-links a[style*="background:#061a2b"]:hover {
  background: #C9A961 !important;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(201,169,97,0.3);
}
.nav-links .nav-get-started-btn:hover,
.nav-get-started-btn:hover {
  color: #fff !important;
  background: #C9A961 !important;
}
.nav-dropdown {
  position: relative;
}
.nav-dropdown-toggle {
  color: #061a2b;
  text-decoration: none;
  font-weight: 500;
  font-size: 15px;
  display: flex;
  align-items: center;
  gap: 5px;
  padding: 5px 0;
  position: relative;
  cursor: pointer;
}
.nav-dropdown-toggle:hover {
  color: #C9A961;
}
.nav-dropdown-toggle:hover svg path {
  stroke: #C9A961;
}
.nav-dropdown-toggle.active {
  color: #C9A961 !important;
}
.nav-dropdown-toggle.active svg path {
  stroke: #C9A961 !important;
}
.nav-dropdown.active .nav-dropdown-toggle {
  color: #C9A961 !important;
}
.nav-dropdown.active .nav-dropdown-toggle svg path {
  stroke: #C9A961 !important;
}
.nav-dropdown-toggle.active::after {
  content: '';
  position: absolute;
  bottom: -2px;
  left: 0;
  right: 0;
  height: 2px;
  background: #C9A961;
}
.nav-dropdown-menu {
  position: absolute;
  top: 100%;
  left: 50%;
  transform: translateX(-50%);
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  min-width: 280px;
  padding: 10px 0;
  margin-top: 10px;
  opacity: 0;
  visibility: hidden;
  transition: all 0.3s ease;
  z-index: 1000;
}
.nav-dropdown:hover .nav-dropdown-menu,
.nav-dropdown.active .nav-dropdown-menu {
  opacity: 1;
  visibility: visible;
}
.nav-dropdown-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 20px;
  color: #061a2b;
  text-decoration: none;
  font-size: 14px;
  transition: all 0.2s ease;
}
.nav-dropdown-item:hover {
  background: #f8f9fa;
  color: #C9A961;
}
.nav-dropdown-item:active {
  background: #f8f9fa;
  color: #C9A961;
}
.nav-dropdown-item.active {
  background: #f8f9fa;
  color: #C9A961;
}
.nav-dropdown-item.active .nav-dropdown-item-icon {
  border-left-color: #C9A961;
}
.nav-dropdown-item-icon {
  width: 0;
  height: 0;
  border-top: 4px solid transparent;
  border-bottom: 4px solid transparent;
  border-left: 6px solid #061a2b;
  flex-shrink: 0;
}
.nav-dropdown-item:hover .nav-dropdown-item-icon {
  border-left-color: #C9A961;
}
/* Mobile Menu Button */
.nav-mobile-toggle {
  display: none;
  background: none;
  border: none;
  cursor: pointer;
  padding: 8px;
  flex-direction: column;
  gap: 5px;
  justify-content: center;
  align-items: center;
}
.nav-mobile-toggle span {
  display: block;
  width: 25px;
  height: 3px;
  background: #061a2b;
  border-radius: 2px;
  transition: all 0.3s ease;
}
.nav-mobile-toggle.active span:nth-child(1) {
  transform: rotate(45deg) translate(8px, 8px);
}
.nav-mobile-toggle.active span:nth-child(2) {
  opacity: 0;
}
.nav-mobile-toggle.active span:nth-child(3) {
  transform: rotate(-45deg) translate(7px, -7px);
}

/* Sidebar */
.nav-sidebar {
  position: fixed;
  top: 0;
  right: -100%;
  width: 320px;
  max-width: 85vw;
  height: 100vh;
  background: #fff;
  box-shadow: -2px 0 10px rgba(0,0,0,0.1);
  z-index: 10000;
  transition: right 0.3s ease;
  overflow-y: auto;
  padding: 0;
}
.nav-sidebar.active {
  right: 0;
}
.nav-sidebar-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px;
  border-bottom: 1px solid #eee;
  background: #061a2b;
}
.nav-sidebar-header .nav-logo {
  display: flex;
  align-items: center;
  gap: 12px;
}
.nav-sidebar-header .nav-logo h3 {
  font-size: 14px !important;
  color: #fff !important;
}
.nav-sidebar-close {
  background: none;
  border: none;
  color: #fff;
  font-size: 28px;
  cursor: pointer;
  padding: 0;
  width: 30px;
  height: 30px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  transition: all 0.3s ease;
}
.nav-sidebar-close:hover {
  background: rgba(255,255,255,0.1);
  color: #C9A961;
}
.nav-sidebar-content {
  padding: 20px 0;
}
.nav-sidebar-item {
  display: block;
  padding: 15px 20px;
  color: #061a2b;
  text-decoration: none;
  font-weight: 500;
  font-size: 15px;
  border-bottom: 1px solid #f0f0f0;
  transition: all 0.2s ease;
}
.nav-sidebar-item:hover {
  background: #f8f9fa;
  color: #C9A961;
  padding-left: 25px;
}
.nav-sidebar-dropdown {
  border-bottom: 1px solid #f0f0f0;
}
.nav-sidebar-dropdown-toggle {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 20px;
  color: #061a2b;
  text-decoration: none;
  font-weight: 500;
  font-size: 15px;
  cursor: pointer;
  transition: all 0.2s ease;
}
.nav-sidebar-dropdown-toggle:hover {
  background: #f8f9fa;
  color: #C9A961;
}
.nav-sidebar-dropdown-toggle.active {
  color: #C9A961;
  background: #f8f9fa;
}
.nav-sidebar-dropdown-toggle svg {
  transition: transform 0.3s ease;
}
.nav-sidebar-dropdown-toggle.active svg {
  transform: rotate(180deg);
}
.nav-sidebar-dropdown-menu {
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.3s ease;
  background: #f8f9fa;
}
.nav-sidebar-dropdown-menu.active {
  max-height: 500px;
}
.nav-sidebar-dropdown-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 20px 12px 40px;
  color: #061a2b;
  text-decoration: none;
  font-size: 14px;
  transition: all 0.2s ease;
  border-bottom: 1px solid #eee;
}
.nav-sidebar-dropdown-item:hover {
  background: #fff;
  color: #C9A961;
  padding-left: 45px;
}
.nav-sidebar-dropdown-item-icon {
  width: 0;
  height: 0;
  border-top: 4px solid transparent;
  border-bottom: 4px solid transparent;
  border-left: 6px solid #061a2b;
  flex-shrink: 0;
}
.nav-sidebar-dropdown-item:hover .nav-sidebar-dropdown-item-icon {
  border-left-color: #C9A961;
}
.nav-sidebar-get-started {
  display: block;
  margin: 20px;
  background: #061a2b;
  color: #fff;
  padding: 12px 24px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  font-size: 15px;
  text-align: center;
  transition: all 0.3s ease;
}
.nav-sidebar-get-started:hover {
  background: #C9A961;
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(201,169,97,0.3);
}

/* Overlay */
.nav-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.5);
  z-index: 9999;
  opacity: 0;
  visibility: hidden;
  transition: all 0.3s ease;
}
.nav-overlay.active {
  opacity: 1;
  visibility: visible;
}

/* Tablet Styles */
@media (max-width: 991px) and (min-width: 769px) {
  nav {
    padding: 12px 0 !important;
  }
  nav .container {
    padding: 0 15px !important;
    width: 95% !important;
    max-width: 1200px !important;
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    flex-wrap: nowrap !important;
    gap: 15px !important;
  }
  .nav-logo {
    gap: 10px !important;
    display: flex !important;
    align-items: center !important;
    flex-shrink: 0 !important;
  }
  .nav-logo svg {
    width: 35px !important;
    height: 35px !important;
    flex-shrink: 0 !important;
  }
  .nav-logo h3 {
    font-size: 14px !important;
    white-space: nowrap !important;
    margin: 0 !important;
    line-height: 1.2 !important;
  }
  .nav-links {
    gap: 15px !important;
    flex-wrap: nowrap !important;
    display: flex !important;
    align-items: center !important;
    flex-shrink: 1 !important;
  }
  .nav-links a,
  .nav-dropdown-toggle {
    font-size: 13px !important;
    padding: 5px !important;
    white-space: nowrap !important;
    line-height: 1.4 !important;
  }
  .nav-get-started-btn {
    padding: 8px 16px !important;
    font-size: 13px !important;
    white-space: nowrap !important;
    flex-shrink: 0 !important;
  }
  .nav-dropdown {
    position: relative;
  }
  .nav-dropdown-menu {
    min-width: 260px;
    max-width: 300px;
    padding: 8px 0;
    left: 50%;
    transform: translateX(-50%);
    margin-top: 8px;
    z-index: 1001;
    white-space: nowrap;
  }
  .nav-dropdown-item {
    padding: 10px 16px;
    font-size: 13px;
    white-space: normal;
    word-wrap: break-word;
  }
}

@media (max-width: 768px) {
  .nav-links { display: none !important; }
  .nav-mobile-toggle { display: flex !important; }
  .nav-logo h3 { font-size: 14px !important; }
  .nav-dropdown-menu {
    position: static;
    transform: none;
    box-shadow: none;
    border-top: 1px solid #eee;
    margin-top: 0;
    left: auto;
    min-width: 100%;
    max-width: 100%;
  }
}

/* Fix dropdown overflow on smaller tablets */
@media (max-width: 900px) and (min-width: 769px) {
  .nav-dropdown-menu {
    left: auto;
    right: 0;
    transform: none;
    min-width: 240px;
    max-width: 280px;
  }
  .nav-dropdown-item {
    font-size: 12px;
    padding: 10px 14px;
  }
}
</style>
<nav style="background:#fff;padding:15px 0;box-shadow:0 2px 10px rgba(0,0,0,0.1);position:sticky;top:0;z-index:1000;width:100%;display:block !important;">
<div class="container" style="width:95%;max-width:1200px;margin:0 auto;padding:0 20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;">
<a href="<?php echo e(route('home')); ?>" class="nav-logo" style="display:flex;align-items:center;gap:12px;text-decoration:none;">
<svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
<rect width="40" height="40" fill="#061a2b" rx="4"/>
<path d="M20 8L10 12v8c0 6 4 10 10 12 6-2 10-6 10-12v-8l-10-4z" stroke="#e9c46a" stroke-width="2" fill="none"/>
<rect x="15" y="16" width="10" height="8" stroke="#e9c46a" stroke-width="1.5" fill="none"/>
<line x1="18" y1="18" x2="22" y2="18" stroke="#e9c46a" stroke-width="1"/>
<line x1="18" y1="20" x2="22" y2="20" stroke="#e9c46a" stroke-width="1"/>
</svg>
<h3 style="font-weight:bold;color:#061a2b;text-transform:uppercase;margin:0;font-size:18px;line-height:1.2;white-space:nowrap;">SPONSOR LICENSE LTD</h3>
</a>
<button class="nav-mobile-toggle" id="navMobileToggle" aria-label="Toggle menu">
<span></span>
<span></span>
<span></span>
</button>
<div class="nav-links" style="display:flex;align-items:center;gap:25px;flex-wrap:wrap;">
<a href="<?php echo e(route('home')); ?>" style="color:#061a2b;text-decoration:none;font-weight:500;font-size:15px;white-space:nowrap;line-height:1.4;">Home</a>
<a href="<?php echo e(route('about.us')); ?>" style="color:#061a2b;text-decoration:none;font-weight:500;font-size:15px;white-space:nowrap;line-height:1.4;">About Us</a>
<div class="nav-dropdown">
<a href="#" class="nav-dropdown-toggle">
Services
<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M3 4.5L6 7.5L9 4.5" stroke="#061a2b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</a>
<div class="nav-dropdown-menu">
<a href="<?php echo e(route('sponsor.hr.license.services')); ?>" class="nav-dropdown-item">
<span class="nav-dropdown-item-icon"></span>
<span>Sponsor HR License Services</span>
</a>
<a href="<?php echo e(route('sponsor.licence.requirements')); ?>" class="nav-dropdown-item">
<span class="nav-dropdown-item-icon"></span>
<span>Sponsor Licence Requirements</span>
</a>
<a href="<?php echo e(route('home.office.interview')); ?>" class="nav-dropdown-item">
<span class="nav-dropdown-item-icon"></span>
<span>Home Office Interview & Audit Preparation</span>
</a>
<a href="<?php echo e(route('for.employers')); ?>" class="nav-dropdown-item">
<span class="nav-dropdown-item-icon"></span>
<span>For Employers</span>
</a>
<a href="<?php echo e(route('self.sponsor.route')); ?>" class="nav-dropdown-item">
<span class="nav-dropdown-item-icon"></span>
<span>Self Sponsor Route</span>
</a>
</div>
</div>
<a href="<?php echo e(route('contact.us')); ?>" style="color:#061a2b;text-decoration:none;font-weight:500;font-size:15px;transition:color 0.3s;white-space:nowrap;line-height:1.4;">Contact Us</a>
<a href="<?php echo e(route('contact.us')); ?>" class="nav-get-started-btn" style="background:#061a2b;color:#fff;padding:10px 24px;border-radius:6px;text-decoration:none;font-weight:600;font-size:15px;transition:all 0.3s;display:inline-block;white-space:nowrap;line-height:1.4;">Get Started</a>
</div>
</div>
</nav>

<!-- Overlay -->
<div class="nav-overlay" id="navOverlay"></div>

<!-- Sidebar -->
<div class="nav-sidebar" id="navSidebar">
<div class="nav-sidebar-header">
<a href="<?php echo e(route('home')); ?>" class="nav-logo" style="display:flex;align-items:center;gap:12px;text-decoration:none;">
<svg width="35" height="35" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
<rect width="40" height="40" fill="#e9c46a" rx="4"/>
<path d="M20 8L10 12v8c0 6 4 10 10 12 6-2 10-6 10-12v-8l-10-4z" stroke="#061a2b" stroke-width="2" fill="none"/>
<rect x="15" y="16" width="10" height="8" stroke="#061a2b" stroke-width="1.5" fill="none"/>
<line x1="18" y1="18" x2="22" y2="18" stroke="#061a2b" stroke-width="1"/>
<line x1="18" y1="20" x2="22" y2="20" stroke="#061a2b" stroke-width="1"/>
</svg>
<h3 style="font-weight:bold;color:#fff;text-transform:uppercase;margin:0;font-size:14px;">SPONSOR LICENSE LTD</h3>
</a>
<button class="nav-sidebar-close" id="navSidebarClose" aria-label="Close menu">×</button>
</div>
<div class="nav-sidebar-content">
<a href="<?php echo e(route('home')); ?>" class="nav-sidebar-item">Home</a>
<a href="<?php echo e(route('about.us')); ?>" class="nav-sidebar-item">About Us</a>
<div class="nav-sidebar-dropdown">
<a href="#" class="nav-sidebar-dropdown-toggle" id="sidebarServicesToggle">
<span>Services</span>
<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M3 4.5L6 7.5L9 4.5" stroke="#061a2b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</a>
<div class="nav-sidebar-dropdown-menu" id="sidebarServicesMenu">
<a href="<?php echo e(route('sponsor.hr.license.services')); ?>" class="nav-sidebar-dropdown-item">
<span class="nav-sidebar-dropdown-item-icon"></span>
<span>Sponsor HR License Services</span>
</a>
<a href="<?php echo e(route('sponsor.licence.requirements')); ?>" class="nav-sidebar-dropdown-item">
<span class="nav-sidebar-dropdown-item-icon"></span>
<span>Sponsor Licence Requirements</span>
</a>
<a href="<?php echo e(route('home.office.interview')); ?>" class="nav-sidebar-dropdown-item">
<span class="nav-sidebar-dropdown-item-icon"></span>
<span>Home Office Interview & Audit Preparation</span>
</a>
<a href="<?php echo e(route('for.employers')); ?>" class="nav-sidebar-dropdown-item">
<span class="nav-sidebar-dropdown-item-icon"></span>
<span>For Employers</span>
</a>
<a href="<?php echo e(route('self.sponsor.route')); ?>" class="nav-sidebar-dropdown-item">
<span class="nav-sidebar-dropdown-item-icon"></span>
<span>Self Sponsor Route</span>
</a>
</div>
</div>
<a href="<?php echo e(route('contact.us')); ?>" class="nav-sidebar-item">Contact Us</a>
<a href="<?php echo e(route('contact.us')); ?>" class="nav-sidebar-get-started">Get Started</a>
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const mobileToggle = document.getElementById('navMobileToggle');
  const sidebar = document.getElementById('navSidebar');
  const overlay = document.getElementById('navOverlay');
  const sidebarClose = document.getElementById('navSidebarClose');
  const sidebarServicesToggle = document.getElementById('sidebarServicesToggle');
  const sidebarServicesMenu = document.getElementById('sidebarServicesMenu');

  function openSidebar() {
    sidebar.classList.add('active');
    overlay.classList.add('active');
    mobileToggle.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeSidebar() {
    sidebar.classList.remove('active');
    overlay.classList.remove('active');
    mobileToggle.classList.remove('active');
    document.body.style.overflow = '';
  }

  // Toggle sidebar
  mobileToggle.addEventListener('click', function() {
    if (sidebar.classList.contains('active')) {
      closeSidebar();
    } else {
      openSidebar();
    }
  });

  // Close sidebar
  sidebarClose.addEventListener('click', closeSidebar);
  overlay.addEventListener('click', closeSidebar);

  // Toggle services dropdown in sidebar
  if (sidebarServicesToggle) {
    sidebarServicesToggle.addEventListener('click', function(e) {
      e.preventDefault();
      sidebarServicesToggle.classList.toggle('active');
      sidebarServicesMenu.classList.toggle('active');
    });
  }

  // Close sidebar when clicking on a link
  const sidebarLinks = sidebar.querySelectorAll('.nav-sidebar-item, .nav-sidebar-dropdown-item');
  sidebarLinks.forEach(link => {
    link.addEventListener('click', function() {
      setTimeout(closeSidebar, 300);
    });
  });

  // Close sidebar on escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && sidebar.classList.contains('active')) {
      closeSidebar();
    }
  });
});
</script>
<?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/frontend/inc/nav.blade.php ENDPATH**/ ?>