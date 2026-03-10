<?php
$meta_title = 'For Employers - Sponsor License | UK Sponsor Licence Services';
$meta_description = "Comprehensive sponsor licence services for UK employers. From application to compliance, we support businesses in recruiting international talent legally and efficiently.";
$meta_keywords = "Sponsor Licence Employers, UK Employer Sponsorship, Business Immigration, Employer Services";
?>

<?php $__env->startSection('meta_title'); ?><?php echo e($meta_title); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_description'); ?><?php echo e($meta_description); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_keywords'); ?><?php echo e($meta_keywords); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
  $siteName = function_exists('get_setting') ? (get_setting('site_name') ?? 'Sponsor License') : 'Sponsor License';
?>

<main class="abbott-home">
  <style>
    :root{
      --abbott-bg: #061a2b;
      --abbott-bg-2: #0b2a44;
      --abbott-card: #ffffff;
      --abbott-muted: rgba(255,255,255,.72);
      --abbott-text: #0b1220;
      --abbott-border: rgba(255,255,255,.14);
      --abbott-accent: #f4c34f;
      --abbott-accent-2:#0d9488;
      --abbott-shadow: 0 18px 50px rgba(0,0,0,.20);
    }

    .abbott-home{ background:#fff; color: var(--abbott-text); }

    /* HERO */
    .abbott-hero{
      position: relative;
      overflow: hidden;
      height: auto;
      min-height: 350px;
      background: url('https://abbothealthcare.vinecork.com/public/assets/fronted_img/Home-banner-top.jpeg') center/cover no-repeat;
      background-position: center right;
      color:#fff;
      display: flex;
      flex-direction: column;
    }
    .abbott-hero::before{
      content:"";
      position:absolute; 
      inset:0;
      background: rgba(6,25,45,0.6);
      pointer-events:none;
      z-index: 0;
    }
    .abbott-hero > .container{ 
      position:relative; 
      z-index:1; 
      width: 95%;
      margin: 0 auto;
      padding: 3rem 1rem 1rem;
      flex: 1;
      display: flex;
      align-items: flex-start;
      justify-content: flex-start;
    }
    .abbott-pill{
      display:inline-block;
      padding: 10px 24px;
      border-radius: 30px;
      color: #e9c46a;
      background: #2a2a2a;
      border: 1px solid #e9c46a;
      font-size: 12px;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      font-weight: 600;
      margin-bottom: 20px;
      margin-top: 0;
    }
    .abbott-hero h1{
      font-weight: 700;
      font-size: clamp(36px, 5vw, 56px);
      line-height: 1.1;
      margin: 0 0 20px 0;
      color: #fff;
    }
    .abbott-hero h1 .accent{ 
      color: #e9c46a; 
    }
    .abbott-hero p{
      max-width: 600px;
      color: #fff;
      font-size: 18px;
      line-height: 1.6;
      margin: 0;
    }

    /* SECTION BASE */
    .abbott-section{ padding: 60px 0; }
    .abbott-section .abbott-kicker{
      font-size: 16px;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: #C9A961;
      margin-bottom: 12px;
      display:inline-block;
      font-weight: 600;
    }
    .abbott-section h2{
      font-size: clamp(32px, 4vw, 42px);
      font-weight: 700;
      letter-spacing:-.02em;
      color: #061a2b;
      line-height: 1.2;
      margin-bottom: 25px;
    }
    .abbott-section p.lead{
      color: #333;
      line-height: 1.7;
      margin: 0 0 15px;
      max-width: 70ch;
      font-size: 16px;
    }

    /* SERVICES GRID */
    .abbott-services-grid{
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 25px;
      margin-top: 40px;
    }
    .abbott-service-card{
      background: #f8f9fa;
      border-radius: 12px;
      padding: 35px;
      transition: all 0.3s ease;
    }
    .abbott-service-card:hover{
      transform: translateY(-4px);
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    }
    .abbott-service-icon{
      width: 56px;
      height: 56px;
      border-radius: 12px;
      display:flex;
      align-items:center;
      justify-content:center;
      background: linear-gradient(135deg, #C9A961 0%, #d4af5a 100%);
      color: #fff;
      margin-bottom: 20px;
      box-shadow: 0 4px 12px rgba(201, 169, 97, 0.3);
      transition: all 0.3s ease;
    }
    .abbott-service-icon svg{
      width: 28px;
      height: 28px;
      stroke: #fff;
      stroke-width: 2.5;
      fill: none;
    }
    .abbott-service-card:hover .abbott-service-icon{
      background: linear-gradient(135deg, #d4af5a 0%, #C9A961 100%);
      transform: scale(1.08) rotate(5deg);
      box-shadow: 0 6px 20px rgba(201, 169, 97, 0.4);
    }
    .abbott-service-card h3{
      font-size: 22px;
      font-weight: 700;
      color: #061a2b;
      margin-bottom: 15px;
    }
    .abbott-service-card p{
      color: #555;
      font-size: 15px;
      line-height: 1.7;
      margin: 0;
    }

    /* BENEFITS SECTION */
    .abbott-benefits{
      background: #f8f9fa;
      border-radius: 12px;
      padding: 40px;
      margin-top: 50px;
    }
    .abbott-benefits h3{
      font-size: 24px;
      font-weight: 700;
      color: #061a2b;
      margin-bottom: 25px;
    }
    .abbott-benefits-list{
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .abbott-benefits-list li{
      display: flex;
      gap: 12px;
      align-items: flex-start;
      color: #333;
      font-size: 15px;
      line-height: 1.6;
    }
    .abbott-check{
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #C9A961;
      color: #061a2b;
      font-weight: 700;
      font-size: 14px;
      flex: 0 0 auto;
    }

    /* CTA SECTION */
    .abbott-cta-section{
      background: #0B203C;
      color:#fff;
      position: relative;
      padding: 80px 0;
    }
    .abbott-cta-section .container{ 
      position:relative; 
      z-index:1; 
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .abbott-cta-section .abbott-kicker{
      color: #C9A961;
      margin-bottom: 15px;
      display: block;
    }
    .abbott-cta-section h2{
      color: #fff;
      font-size: clamp(32px, 4vw, 42px);
      font-weight: 700;
      margin-bottom: 20px;
      line-height: 1.2;
      text-align: center;
    }
    .abbott-cta-section .lead{
      color: #fff;
      font-size: 16px;
      line-height: 1.7;
      margin-bottom: 30px;
      max-width: 700px;
      text-align: center;
    }
    .abbott-btn{
      display:inline-block;
      border-radius: 9px;
      padding: 14px 32px;
      font-weight: 600;
      text-decoration:none;
      border: 1px solid transparent;
      transition: all 0.3s ease;
      white-space: nowrap;
      font-size: 16px;
    }
    .abbott-btn:hover{ transform: translateY(-2px); }
    .abbott-btn-primary{
      background: #C9A961;
      color: #fff;
    }
    .abbott-btn-primary:hover{ 
      background: #b8944f; 
      color: #fff;
    }

    /* RESPONSIVE */
    @media (max-width: 1200px){
      .abbott-hero h1{ font-size: clamp(40px, 4.5vw, 52px); }
      .abbott-section h2{ font-size: clamp(28px, 3.5vw, 38px); }
      .abbott-services-grid{ grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 991px){
      .container{ padding: 0 15px !important; }
      .abbott-hero{ 
        height: auto;
        min-height: 350px;
      }
      .abbott-hero > .container{ 
        padding: 3rem 20px 20px;
        align-items: flex-start;
      }
      .abbott-hero h1{ font-size: 42px; }
      .abbott-hero p{ font-size: 17px; }
      .abbott-services-grid,
      .abbott-benefits-list{ 
        grid-template-columns: 1fr; 
        gap: 20px;
      }
      .abbott-section{ padding: 50px 0; }
      .abbott-section h2{ font-size: clamp(28px, 4vw, 36px); }
      .abbott-service-card{ padding: 30px; }
      .abbott-service-icon{ width: 52px; height: 52px; }
      .abbott-service-icon svg{ width: 24px; height: 24px; }
      .abbott-service-card h3{ font-size: 20px; }
      .abbott-service-card p{ font-size: 14px; }
      .abbott-info-section > div[style*="grid-template-columns"] {
        grid-template-columns: repeat(2, 1fr) !important;
      }
    }
    @media (max-width: 768px){
      .abbott-hero{ 
        height: auto;
        min-height: 350px;
      }
      .abbott-hero > .container{ 
        padding: 3rem 20px 20px;
        align-items: flex-start;
      }
      .abbott-hero h1{ font-size: 36px; line-height: 1.1; }
      .abbott-hero p{ font-size: 16px; max-width: 100%; }
      .abbott-pill{ padding: 8px 20px; font-size: 11px; margin-bottom: 20px; }
      .abbott-section{ padding: 40px 0; }
      .abbott-section h2{ font-size: clamp(24px, 5vw, 32px); }
      .abbott-kicker{ font-size: 14px; margin-bottom: 10px; }
      .abbott-service-card,
      .abbott-benefits{
        padding: 28px;
      }
      .abbott-service-icon{ width: 50px; height: 50px; margin-bottom: 18px; }
      .abbott-service-icon svg{ width: 24px; height: 24px; }
      .abbott-service-card h3{ font-size: 19px; margin-bottom: 12px; }
      .abbott-service-card p{ font-size: 14px; }
      .abbott-benefits h3{ font-size: 22px; margin-bottom: 20px; }
      .abbott-benefits-list{ gap: 15px; }
      .abbott-benefits-list li{ font-size: 14px; }
      .abbott-check{ width: 22px; height: 22px; font-size: 13px; }
      .abbott-cta-section h2{ font-size: clamp(24px, 5vw, 32px); }
      .abbott-btn{ padding: 12px 28px; font-size: 15px; }
      .abbott-info-section > div[style*="grid-template-columns"] {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 20px !important;
      }
      .abbott-info-section > div[style*="grid-template-columns: repeat(3"] {
        grid-template-columns: repeat(2, 1fr) !important;
      }
    }
    @media (max-width: 520px){
      .abbott-hero{ 
        height: auto;
        min-height: 350px;
      }
      .abbott-hero > .container{ 
        padding: 3rem 15px 15px;
        align-items: flex-start;
      }
      .abbott-hero h1{ font-size: 28px; }
      .abbott-hero p{ font-size: 15px; }
      .abbott-pill{ padding: 7px 18px; font-size: 10px; letter-spacing: 1px; }
      .abbott-section{ padding: 30px 0; }
      .abbott-section h2{ font-size: 24px; }
      .abbott-kicker{ font-size: 12px; letter-spacing: 1.5px; }
      .abbott-section p.lead{ font-size: 15px; }
      .abbott-service-card,
      .abbott-benefits{
        padding: 20px;
        border-radius: 10px;
      }
      .abbott-service-icon{ width: 45px; height: 45px; margin-bottom: 15px; }
      .abbott-service-icon svg{ width: 20px; height: 20px; }
      .abbott-service-card h3{ font-size: 18px; margin-bottom: 10px; }
      .abbott-service-card p{ font-size: 13px; }
      .abbott-benefits h3{ font-size: 20px; margin-bottom: 18px; }
      .abbott-benefits-list{ gap: 12px; }
      .abbott-benefits-list li{ font-size: 13px; gap: 10px; }
      .abbott-check{ width: 20px; height: 20px; font-size: 12px; }
      .abbott-cta-section{ padding: 60px 0; }
      .abbott-cta-section h2{ font-size: 24px; }
      .abbott-cta-section .lead{ font-size: 15px; }
      .abbott-btn{ padding: 12px 24px; font-size: 14px; }
      .abbott-info-section > div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
        gap: 15px !important;
      }
      .abbott-info-section > div[style*="grid-template-columns: repeat(3"] {
        grid-template-columns: 1fr !important;
      }
    }
  </style>

  <!-- HERO -->
  <section class="abbott-hero">
    <div class="container">
      <div>
        <div class="abbott-pill">EMPLOYER SERVICES</div>
        <h1>Sponsor Licence Services <span class="accent">For Employers</span></h1>
        <p>Complete support for UK employers seeking to recruit international talent through the sponsor licence system.</p>
      </div>
    </div>
  </section>

  <!-- MAIN CONTENT -->
  <section class="abbott-section">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <span class="abbott-kicker">OUR SERVICES</span>
      <h2>Comprehensive Employer Support</h2>
      <p class="lead">We guide UK employers through every step of the sponsor licence process, from initial application to ongoing compliance management.</p>

      <!-- FOR EMPLOYERS PAGE Section -->
      <div class="abbott-info-section" style="background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%); margin-top: 60px; margin-bottom: 60px; padding: 50px 40px;">
        <div style="text-align: center; margin-bottom: 40px;">
          <span class="abbott-kicker" style="font-size: 18px; margin-bottom: 20px; display: block;">We Support</span>
          <!-- <h3 style="font-size: 32px; color: #061a2b; margin-bottom: 25px; font-weight: 700;"></h3> -->
        </div>
        <p style="text-align: center; color: #555; font-size: 18px; line-height: 1.8; margin-bottom: 45px; max-width: 900px; margin-left: auto; margin-right: auto; font-weight: 500;">
          We help employers scale confidently while remaining fully compliant.
        </p>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 35px; margin-top: 40px;">
          <div style="display: flex; gap: 20px; align-items: flex-start; padding: 30px; background: #fff; border-radius: 12px; border-left: 4px solid #C9A961; box-shadow: 0 3px 12px rgba(0,0,0,0.08); transition: transform 0.3s ease;">
            <span class="abbott-check" style="margin-top: 3px; width: 28px; height: 28px; font-size: 16px;">✓</span>
            <div>
              <h4 style="font-size: 20px; font-weight: 700; color: #061a2b; margin: 0 0 12px 0; line-height: 1.3;">Care Homes</h4>
              <p style="color: #555; font-size: 16px; line-height: 1.7; margin: 0;">Specialized support for healthcare and care home providers.</p>
            </div>
          </div>
          <div style="display: flex; gap: 20px; align-items: flex-start; padding: 30px; background: #fff; border-radius: 12px; border-left: 4px solid #C9A961; box-shadow: 0 3px 12px rgba(0,0,0,0.08); transition: transform 0.3s ease;">
            <span class="abbott-check" style="margin-top: 3px; width: 28px; height: 28px; font-size: 16px;">✓</span>
            <div>
              <h4 style="font-size: 20px; font-weight: 700; color: #061a2b; margin: 0 0 12px 0; line-height: 1.3;">IT Companies</h4>
              <p style="color: #555; font-size: 16px; line-height: 1.7; margin: 0;">Expert guidance for technology and software companies.</p>
            </div>
          </div>
          <div style="display: flex; gap: 20px; align-items: flex-start; padding: 30px; background: #fff; border-radius: 12px; border-left: 4px solid #C9A961; box-shadow: 0 3px 12px rgba(0,0,0,0.08); transition: transform 0.3s ease;">
            <span class="abbott-check" style="margin-top: 3px; width: 28px; height: 28px; font-size: 16px;">✓</span>
            <div>
              <h4 style="font-size: 20px; font-weight: 700; color: #061a2b; margin: 0 0 12px 0; line-height: 1.3;">Construction Firms</h4>
              <p style="color: #555; font-size: 16px; line-height: 1.7; margin: 0;">Comprehensive support for construction and engineering businesses.</p>
            </div>
          </div>
          <div style="display: flex; gap: 20px; align-items: flex-start; padding: 30px; background: #fff; border-radius: 12px; border-left: 4px solid #C9A961; box-shadow: 0 3px 12px rgba(0,0,0,0.08); transition: transform 0.3s ease;">
            <span class="abbott-check" style="margin-top: 3px; width: 28px; height: 28px; font-size: 16px;">✓</span>
            <div>
              <h4 style="font-size: 20px; font-weight: 700; color: #061a2b; margin: 0 0 12px 0; line-height: 1.3;">Hospitality Businesses</h4>
              <p style="color: #555; font-size: 16px; line-height: 1.7; margin: 0;">Tailored solutions for hotels, restaurants, and hospitality sector.</p>
            </div>
          </div>
          <div style="display: flex; gap: 20px; align-items: flex-start; padding: 30px; background: #fff; border-radius: 12px; border-left: 4px solid #C9A961; box-shadow: 0 3px 12px rgba(0,0,0,0.08); transition: transform 0.3s ease;">
            <span class="abbott-check" style="margin-top: 3px; width: 28px; height: 28px; font-size: 16px;">✓</span>
            <div>
              <h4 style="font-size: 20px; font-weight: 700; color: #061a2b; margin: 0 0 12px 0; line-height: 1.3;">Manufacturing Companies</h4>
              <p style="color: #555; font-size: 16px; line-height: 1.7; margin: 0;">Support for manufacturing and production businesses.</p>
            </div>
          </div>
          <div style="display: flex; gap: 20px; align-items: flex-start; padding: 30px; background: #fff; border-radius: 12px; border-left: 4px solid #C9A961; box-shadow: 0 3px 12px rgba(0,0,0,0.08); transition: transform 0.3s ease;">
            <span class="abbott-check" style="margin-top: 3px; width: 28px; height: 28px; font-size: 16px;">✓</span>
            <div>
              <h4 style="font-size: 20px; font-weight: 700; color: #061a2b; margin: 0 0 12px 0; line-height: 1.3;">Professional Services</h4>
              <p style="color: #555; font-size: 16px; line-height: 1.7; margin: 0;">Expert assistance for professional service providers.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="abbott-services-grid">
        <div class="abbott-service-card">
          <div class="abbott-service-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
          </div>
          <h3>Application Support</h3>
          <p>Complete end-to-end sponsor licence application assistance, including eligibility assessment, documentation preparation, and submission support.</p>
        </div>

        <div class="abbott-service-card">
          <div class="abbott-service-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
          </div>
          <h3>HR Compliance Setup</h3>
          <p>Establish compliant HR systems and processes to meet Home Office requirements, including record-keeping and monitoring procedures.</p>
        </div>

        <div class="abbott-service-card">
          <div class="abbott-service-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
            </svg>
          </div>
          <h3>Certificate of Sponsorship</h3>
          <p>Assistance with CoS allocation, defined and undefined CoS applications, and skilled worker visa support.</p>
        </div>

        <div class="abbott-service-card">
          <div class="abbott-service-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
          </div>
          <h3>Compliance Management</h3>
          <p>Ongoing compliance support, reporting obligations, and renewal assistance to maintain your sponsor licence status.</p>
        </div>
      </div>

      <div class="abbott-benefits">
        <h3>Why Choose Our Employer Services</h3>
        <ul class="abbott-benefits-list">
          <li><span class="abbott-check">✓</span> Expert guidance from former Ministry officials</li>
          <li><span class="abbott-check">✓</span> 99.8% success rate on first applications</li>
          <li><span class="abbott-check">✓</span> Comprehensive compliance framework setup</li>
          <li><span class="abbott-check">✓</span> Ongoing support and monitoring</li>
          <li><span class="abbott-check">✓</span> Flat fee structure with no hidden costs</li>
          <li><span class="abbott-check">✓</span> Fast-track processing options available</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- CTA SECTION -->
  <section class="abbott-section abbott-cta-section">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <span class="abbott-kicker">GET STARTED</span>
      <h2>Ready to Recruit International Talent?</h2>
      <p class="lead" style="color: #fff;">Contact us today to discuss your sponsor licence needs and start the application process.</p>
      <a class="abbott-btn abbott-btn-primary" href="<?php echo e(route('contact.us')); ?>">Get Started</a>
    </div>
  </section>
</main>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/frontend/for_employers.blade.php ENDPATH**/ ?>