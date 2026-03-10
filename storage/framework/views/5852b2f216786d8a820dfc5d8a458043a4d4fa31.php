<?php
$meta_title = 'Sponsor HR License Services - Sponsor License | UK Sponsor Licence Specialists';
$meta_description = "Comprehensive Sponsor HR License Services including application support, skilled worker sponsorship, and compliance management. Expert guidance for UK employers.";
$meta_keywords = "Sponsor HR License Services, Sponsor Licence Application, Skilled Worker Sponsorship, HR Compliance, UK Sponsor Licence";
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
    .abbott-section h3{
      font-size: clamp(28px, 4vw, 36px);
      font-weight: 700;
      line-height: 1.3;
      margin: 0 0 20px;
      color: #061a2b;
    }
    .abbott-section p.lead{
      color: #333;
      line-height: 1.7;
      margin: 0 0 15px;
      max-width: 70ch;
      font-size: 16px;
    }

    /* SPECIALIZED SERVICES SECTION */
    .abbott-cards{
      display:grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 15px;
      margin-top: 30px;
    }
    @media (max-width: 992px){
      .abbott-cards{ grid-template-columns: 1fr; }
    }
    .abbott-card2{
      border-radius: 8px;
      padding: 25px;
      background: rgb(255, 255, 255);
      border: 1px solid rgb(2 32 59 / 8%);
      box-shadow: none;
      transition: all 0.3s ease;
    }
    .abbott-card2:hover{
      transform: translateY(-4px);
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
      border-color: #C9A961;
    }
    .abbott-card-top{
      display: flex;
      gap: 15px;
      align-items: flex-start;
      margin-bottom: 15px;
    }
    .abbott-icon{
      width: 50px;
      height: 50px;
      border-radius: 8px;
      display:flex;
      align-items:center;
      justify-content:center;
      background: #f0f4f8;
      color: #061a2b;
      font-size: 22px;
      flex-shrink: 0;
    }
    .abbott-card2 h4{ 
      margin:0 0 12px; 
      font-size: 20px; 
      font-weight: 700;
      color: #061a2b;
      line-height: 1.3;
    }
    .abbott-card2 p{ 
      margin: 0 0 15px; 
      color: #555; 
      line-height: 1.6; 
      font-size: 15px;
    }
    .abbott-link{
      display:inline-flex;
      align-items:center;
      gap: 10px;
      font-weight: 800;
      color: #C9A961;
      text-decoration: none;
      font-size: 14px;
      margin-top: 10px;
    }
    .abbott-link:hover{ 
      text-decoration: underline; 
      color: #b8944f;
    }

    /* APPLICATION LIST */
    .abbott-application-list{
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
      margin-top: 30px;
      list-style: none;
      padding: 0;
    }
    @media (max-width: 768px){
      .abbott-application-list{
        grid-template-columns: 1fr;
        gap: 15px;
      }
    }
    .abbott-application-item{
      display: flex;
      gap: 15px;
      align-items: flex-start;
      padding: 20px;
      background: #f8f9fa;
      border-radius: 12px;
      border-left: 4px solid #C9A961;
      transition: all 0.3s ease;
    }
    .abbott-application-item:hover{
      transform: translateX(5px);
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }
    .abbott-application-number{
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #C9A961;
      color: #061a2b;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 18px;
      flex-shrink: 0;
    }
    .abbott-application-text{
      flex: 1;
      font-size: 16px;
      font-weight: 600;
      color: #061a2b;
      line-height: 1.5;
      padding-top: 4px;
    }

    /* SKILLED WORKER LIST */
    .abbott-skilled-list{
      list-style: none;
      padding: 0;
      margin: 25px 0;
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 15px;
    }
    @media (max-width: 768px){
      .abbott-skilled-list{
        grid-template-columns: 1fr;
      }
    }
    .abbott-skilled-item{
      display: flex;
      gap: 12px;
      align-items: flex-start;
      padding: 18px 20px;
      background: #f8f9fa;
      border-radius: 10px;
      border-left: 4px solid #C9A961;
      transition: all 0.3s ease;
    }
    .abbott-skilled-item:hover{
      transform: translateX(5px);
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }
    .abbott-skilled-item::before{
      content: "•";
      color: #C9A961;
      font-size: 24px;
      font-weight: bold;
      line-height: 1;
      margin-top: 2px;
      flex-shrink: 0;
    }
    .abbott-skilled-text{
      font-size: 15px;
      color: #061a2b;
      line-height: 1.6;
      font-weight: 500;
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

    /* SPECIALIZED SERVICES HEADER */
    .abbott-services-header{
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      flex-wrap: wrap;
      gap: 12px;
      margin-bottom: 30px;
    }

    /* RESPONSIVE */
    @media (max-width: 1200px){
      .abbott-hero h1{ font-size: clamp(40px, 4.5vw, 52px); }
      .abbott-section h2{ font-size: clamp(28px, 3.5vw, 38px); }
    }
    @media (max-width: 991px){
      .container{ padding: 0 15px !important; }
      .abbott-hero{ 
        height: auto;
        min-height: 350px;
        padding-top: 20px;
      }
      .abbott-hero > .container{ 
        padding: 100px 20px 20px;
        align-items: flex-start;
      }
      .abbott-hero h1{ font-size: 42px; }
      .abbott-hero p{ font-size: 17px; }
      .abbott-section{ padding: 50px 0; }
      .abbott-section h2{ font-size: clamp(28px, 4vw, 36px); }
      .abbott-section h3{ font-size: clamp(24px, 4vw, 30px); }
    }
    @media (max-width: 768px){
      .abbott-hero{ 
        height: auto;
        min-height: 350px;
        padding-top: 20px;
      }
      .abbott-hero > .container{ 
        padding: 80px 20px 20px;
        align-items: flex-start;
      }
      .abbott-hero h1{ font-size: 36px; line-height: 1.1; }
      .abbott-hero p{ font-size: 16px; max-width: 100%; }
      .abbott-pill{ padding: 8px 20px; font-size: 11px; margin-top: 10px; margin-bottom: 20px; }
      .abbott-section{ padding: 40px 0; }
      .abbott-section h2{ font-size: clamp(24px, 5vw, 32px); }
      .abbott-section h3{ font-size: clamp(22px, 5vw, 28px); }
      .abbott-kicker{ font-size: 14px; margin-bottom: 10px; }
      .abbott-card2{ padding: 22px; }
      .abbott-card2 h4{ font-size: 18px; }
      .abbott-card2 p{ font-size: 14px; }
      .abbott-icon{ width: 45px; height: 45px; font-size: 20px; }
      .abbott-application-item{ padding: 18px; }
      .abbott-application-number{ width: 36px; height: 36px; font-size: 16px; }
      .abbott-application-text{ font-size: 15px; }
      .abbott-skilled-item{ padding: 16px 18px; }
      .abbott-skilled-text{ font-size: 14px; }
      .abbott-cta-section h2{ font-size: clamp(24px, 5vw, 32px); }
      .abbott-btn{ padding: 12px 28px; font-size: 15px; }
    }
    @media (max-width: 520px){
      .abbott-hero{ 
        height: auto;
        min-height: 350px;
        padding-top: 20px;
      }
      .abbott-hero > .container{ 
        padding: 70px 15px 15px;
        align-items: flex-start;
      }
      .abbott-hero h1{ font-size: 28px; }
      .abbott-hero p{ font-size: 15px; }
      .abbott-pill{ padding: 7px 18px; font-size: 10px; letter-spacing: 1px; margin-top: 10px; }
      .abbott-section{ padding: 30px 0; }
      .abbott-section h2{ font-size: 24px; }
      .abbott-section h3{ font-size: 22px; }
      .abbott-kicker{ font-size: 12px; letter-spacing: 1.5px; }
      .abbott-section p.lead{ font-size: 15px; }
      .abbott-card2{ padding: 20px; border-radius: 8px; }
      .abbott-card2 h4{ font-size: 17px; }
      .abbott-card2 p{ font-size: 13px; }
      .abbott-icon{ width: 40px; height: 40px; font-size: 18px; }
      .abbott-application-item{ padding: 16px; border-radius: 10px; }
      .abbott-application-number{ width: 32px; height: 32px; font-size: 14px; }
      .abbott-application-text{ font-size: 14px; }
      .abbott-skilled-item{ padding: 14px 16px; }
      .abbott-skilled-text{ font-size: 13px; }
      .abbott-cta-section{ padding: 60px 0; }
      .abbott-cta-section h2{ font-size: 24px; }
      .abbott-cta-section .lead{ font-size: 15px; }
      .abbott-btn{ padding: 12px 24px; font-size: 14px; }
    }
  </style>

  <!-- HERO -->
  <section class="abbott-hero">
    <div class="container">
      <div>
        <div class="abbott-pill">SPONSOR HR LICENSE SERVICES</div>
        <h1>Comprehensive <span class="accent">HR License Solutions</span></h1>
        <p>Expert support for Sponsor Licence applications, skilled worker sponsorship, and ongoing HR compliance management for UK employers.</p>
      </div>
    </div>
  </section>

  <!-- SPECIALIZED SERVICES SECTION -->
  <section class="abbott-section" style="background: rgb(171 195 250 / 22%)">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <div class="abbott-services-header">
        <div>
          <span class="abbott-kicker" style="color:#C9A961;">Our expertise</span>
          <h2>Specialized Services</h2>
        </div>
      </div>

      <div class="abbott-cards">
        <div class="abbott-card2">
          <div class="abbott-card-top">
            <div class="abbott-icon"><i class="fas fa-id-badge"></i></div>
            <h4>Sponsor Licence Application</h4>
          </div>
          <p>We provide complete end-to-end application support, including eligibility assessment, documentation preparation, HR compliance structuring, mock interviews, application submission and post-licence compliance support.</p>
          <a class="abbott-link" href="<?php echo e(route('contact.us')); ?>">Learn more <span aria-hidden="true">→</span></a>
        </div>

        <div class="abbott-card2">
          <div class="abbott-card-top">
            <div class="abbott-icon"><i class="fas fa-briefcase"></i></div>
            <h4>Skilled Worker Sponsorship</h4>
          </div>
          <p>From Certificate of Sponsorship (CoS) allocation to Defined/Undefined CoS and salary thresholds, we guide you through eligibility and visa application delivery.</p>
          <a class="abbott-link" href="<?php echo e(route('contact.us')); ?>">Learn more <span aria-hidden="true">→</span></a>
        </div>
      </div>
    </div>
  </section>

  <!-- SPONSOR LICENCE APPLICATION DETAILS -->
  <section class="abbott-section">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <span class="abbott-kicker">SPONSOR LICENCE SERVICES</span>
      <h2>Sponsor Licence Application</h2>
      <p class="lead">We provide full end-to-end application support:</p>

      <ol class="abbott-application-list">
        <li class="abbott-application-item">
          <div class="abbott-application-number">1</div>
          <div class="abbott-application-text">Eligibility Assessment</div>
        </li>
        <li class="abbott-application-item">
          <div class="abbott-application-number">2</div>
          <div class="abbott-application-text">Documentation Preparation</div>
        </li>
        <li class="abbott-application-item">
          <div class="abbott-application-number">3</div>
          <div class="abbott-application-text">HR Compliance System Structuring</div>
        </li>
        <li class="abbott-application-item">
          <div class="abbott-application-number">4</div>
          <div class="abbott-application-text">Mock Home Office Interview</div>
        </li>
        <li class="abbott-application-item">
          <div class="abbott-application-number">5</div>
          <div class="abbott-application-text">Application Submission</div>
        </li>
        <li class="abbott-application-item">
          <div class="abbott-application-number">6</div>
          <div class="abbott-application-text">Post-Licence Compliance Support</div>
        </li>
      </ol>
    </div>
  </section>

  <!-- SKILLED WORKER SPONSORSHIP -->
  <section class="abbott-section" style="background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <span class="abbott-kicker">SKILLED WORKER SPONSORSHIP</span>
      <h2>Skilled Worker Sponsorship</h2>
      <p class="lead">Comprehensive support for skilled worker visa sponsorship:</p>

      <ul class="abbott-skilled-list">
        <li class="abbott-skilled-item">
          <span class="abbott-skilled-text">Certificate of Sponsorship (CoS) allocation</span>
        </li>
        <li class="abbott-skilled-item">
          <span class="abbott-skilled-text">Defined & Undefined CoS support</span>
        </li>
        <li class="abbott-skilled-item">
          <span class="abbott-skilled-text">Salary threshold guidance</span>
        </li>
        <li class="abbott-skilled-item">
          <span class="abbott-skilled-text">Role eligibility review</span>
        </li>
        <li class="abbott-skilled-item">
          <span class="abbott-skilled-text">Visa application assistance</span>
        </li>
      </ul>
    </div>
  </section>

  <!-- CTA SECTION -->
  <section class="abbott-section abbott-cta-section">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <span class="abbott-kicker">GET STARTED</span>
      <h2>Ready to Get Your Sponsor Licence?</h2>
      <p class="lead" style="color: #fff;">Contact us today to discuss your sponsor licence needs and start the application process.</p>
      <a class="abbott-btn abbott-btn-primary" href="<?php echo e(route('contact.us')); ?>">Get Started</a>
    </div>
  </section>
</main>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/frontend/sponser_license_hr_services.blade.php ENDPATH**/ ?>