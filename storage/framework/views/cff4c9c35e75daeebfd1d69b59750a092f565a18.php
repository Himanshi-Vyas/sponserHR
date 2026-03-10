<?php
$meta_title = 'Self Sponsor Route - Sponsor License | UK Immigration Services';
$meta_description = "Self-sponsorship route for business directors and entrepreneurs. Secure your UK sponsor licence to sponsor yourself and grow your business in the UK.";
$meta_keywords = "Self Sponsor Route, Director Sponsorship, UK Business Immigration, Self-Sponsorship, Entrepreneur Visa";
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

    /* INFO SECTION */
    .abbott-info-section{
      background: #f8f9fa;
      border-radius: 12px;
      padding: 40px;
      margin-top: 40px;
    }
    .abbott-info-section h3{
      font-size: 24px;
      font-weight: 700;
      color: #061a2b;
      margin-bottom: 20px;
    }
    .abbott-info-section p{
      color: #555;
      font-size: 16px;
      line-height: 1.8;
      margin-bottom: 20px;
    }

    /* PROCESS GRID */
    .abbott-process-grid{
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 25px;
      margin-top: 40px;
    }
    .abbott-process-card{
      background: #fff;
      border-radius: 12px;
      padding: 30px;
      text-align: center;
      border: 1px solid rgba(6,26,43,0.1);
      transition: all 0.3s ease;
    }
    .abbott-process-card:hover{
      transform: translateY(-4px);
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
      border-color: #C9A961;
    }
    .abbott-process-number{
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: #C9A961;
      color: #061a2b;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 24px;
      margin: 0 auto 20px;
    }
    .abbott-process-card h4{
      font-size: 18px;
      font-weight: 700;
      color: #061a2b;
      margin-bottom: 12px;
    }
    .abbott-process-card p{
      color: #555;
      font-size: 14px;
      line-height: 1.6;
      margin: 0;
    }

    /* BENEFITS SECTION */
    .abbott-benefits{
      background: #fff;
      border-radius: 12px;
      padding: 40px;
      margin-top: 50px;
      border: 1px solid rgba(6,26,43,0.1);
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

    /* MODEL SECTION */
    .abbott-model-section{
      background: #fff;
      border-radius: 16px;
      padding: 60px 20px;
      margin-top: 60px;
      text-align: center;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }
    .abbott-model-header{
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 20px;
      margin-bottom: 25px;
    }
    .abbott-model-logo{
      width: 48px;
      height: 48px;
      border: 2px solid #061a2b;
      border-radius: 6px;
      display: flex;
      align-items: flex-end;
      justify-content: space-around;
      padding: 6px 8px;
      background: #fff;
    }
    .abbott-model-logo-bar{
      width: 8px;
      background: #061a2b;
      border-radius: 2px;
    }
    .abbott-model-logo-bar:nth-child(1){
      height: 60%;
      background: #10b981;
    }
    .abbott-model-logo-bar:nth-child(2){
      height: 80%;
      background: #ef4444;
    }
    .abbott-model-logo-bar:nth-child(3){
      height: 100%;
      background: #3b82f6;
    }
    .abbott-model-section h3{
      font-size: clamp(28px, 4vw, 36px);
      font-weight: 700;
      color: #061a2b;
      margin: 0;
      text-align: left;
    }
    .abbott-model-section .abbott-model-subtitle{
      font-size: 17px;
      color: #555;
      margin-bottom: 40px;
      font-weight: 400;
      text-align: center;
    }
    .abbott-model-cards-container{
      display: flex;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      gap: 8px;
      margin: 30px 0;
    }
    .abbott-model-card{
      background: #fff;
      border: 2px solid #C9A961;
      border-radius: 10px;
      padding: 16px 20px;
      font-size: 15px;
      font-weight: 700;
      color: #061a2b;
      transition: all 0.3s ease;
      box-shadow: 0 2px 6px rgba(0,0,0,0.04);
      text-align: center;
      white-space: nowrap;
      flex-shrink: 0;
    }
    .abbott-model-card:hover{
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(201,169,97,0.25);
      border-color: #d4af5a;
    }
    .abbott-model-plus{
      font-size: 22px;
      font-weight: 400;
      color: #C9A961;
      line-height: 1;
      flex-shrink: 0;
      margin: 0 4px;
      display: inline-block;
    }
    .abbott-model-description{
      font-size: 16px;
      color: #555;
      line-height: 1.7;
      max-width: 800px;
      margin: 35px auto 0;
      font-weight: 400;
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
      .abbott-process-grid{ grid-template-columns: repeat(2, 1fr); }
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
      .abbott-process-grid,
      .abbott-benefits-list{ 
        grid-template-columns: 1fr; 
        gap: 20px;
      }
      .abbott-model-cards-container{ 
        flex-direction: column;
        gap: 12px;
      }
      .abbott-model-card{ 
        width: 100%;
        max-width: 320px;
      }
      .abbott-model-plus{ 
        margin: 4px 0;
      }
      .abbott-section{ padding: 50px 0; }
      .abbott-section h2{ font-size: clamp(28px, 4vw, 36px); }
      .abbott-info-section > div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
      }
      .abbott-process-card{ padding: 25px; }
      .abbott-process-number{ width: 55px; height: 55px; font-size: 22px; }
      .abbott-process-card h4{ font-size: 17px; }
      .abbott-process-card p{ font-size: 13px; }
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
      .abbott-kicker{ font-size: 14px; margin-bottom: 10px; }
      .abbott-info-section,
      .abbott-benefits,
      .abbott-model-section{
        padding: 30px;
        margin-top: 30px;
      }
      .abbott-info-section h3{ font-size: 22px; }
      .abbott-info-section p{ font-size: 15px; }
      .abbott-benefits h3{ font-size: 22px; }
      .abbott-model-header{ gap: 15px; margin-bottom: 20px; }
      .abbott-model-logo{ width: 40px; height: 40px; }
      .abbott-model-section h3{ font-size: 24px; }
      .abbott-model-section .abbott-model-subtitle{ font-size: 16px; margin-bottom: 30px; }
      .abbott-model-cards-container{ 
        flex-direction: column;
        gap: 12px; 
        margin: 25px 0;
      }
      .abbott-model-card{ 
        padding: 14px 18px; 
        font-size: 15px; 
        width: 100%;
        max-width: 300px;
      }
      .abbott-model-plus{ 
        font-size: 20px; 
        margin: 4px 0;
      }
      .abbott-model-description{ font-size: 15px; margin-top: 25px; }
      .abbott-benefits-list{ gap: 15px; }
      .abbott-benefits-list li{ font-size: 14px; }
      .abbott-check{ width: 22px; height: 22px; font-size: 13px; }
      .abbott-process-card{ padding: 22px; }
      .abbott-process-number{ width: 50px; height: 50px; font-size: 20px; margin-bottom: 15px; }
      .abbott-process-card h4{ font-size: 16px; }
      .abbott-process-card p{ font-size: 12px; }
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
      .abbott-kicker{ font-size: 12px; letter-spacing: 1.5px; }
      .abbott-section p.lead{ font-size: 15px; }
      .abbott-info-section,
      .abbott-benefits,
      .abbott-model-section{
        padding: 20px;
        border-radius: 10px;
        margin-top: 25px;
      }
      .abbott-info-section h3{ font-size: 20px; margin-bottom: 15px; }
      .abbott-info-section p{ font-size: 14px; }
      .abbott-benefits h3{ font-size: 20px; margin-bottom: 20px; }
      .abbott-model-header{ 
        flex-direction: column; 
        gap: 12px; 
        margin-bottom: 18px; 
      }
      .abbott-model-logo{ width: 36px; height: 36px; }
      .abbott-model-section h3{ 
        font-size: 20px; 
        text-align: center; 
      }
      .abbott-model-section .abbott-model-subtitle{ 
        font-size: 15px; 
        margin-bottom: 25px; 
      }
      .abbott-model-cards-container{ 
        flex-direction: column;
        gap: 10px; 
        margin: 20px 0;
      }
      .abbott-model-card{ 
        padding: 12px 16px; 
        font-size: 14px; 
        width: 100%;
        max-width: 280px;
      }
      .abbott-model-plus{ 
        font-size: 18px; 
        margin: 3px 0;
      }
      .abbott-model-description{ 
        font-size: 14px; 
        margin-top: 20px; 
      }
      .abbott-benefits-list{ gap: 12px; }
      .abbott-benefits-list li{ font-size: 13px; gap: 10px; }
      .abbott-check{ width: 20px; height: 20px; font-size: 12px; }
      .abbott-process-card{ padding: 18px; }
      .abbott-process-number{ width: 45px; height: 45px; font-size: 18px; margin-bottom: 12px; }
      .abbott-process-card h4{ font-size: 15px; margin-bottom: 10px; }
      .abbott-process-card p{ font-size: 12px; }
      .abbott-cta-section{ padding: 60px 0; }
      .abbott-cta-section h2{ font-size: 24px; }
      .abbott-cta-section .lead{ font-size: 15px; }
      .abbott-btn{ padding: 12px 24px; font-size: 14px; }
      .abbott-info-section > div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
        gap: 15px !important;
      }
    }
  </style>

  <!-- HERO -->
  <section class="abbott-hero">
    <div class="container">
      <div>
        <div class="abbott-pill">SELF-SPONSORSHIP</div>
        <h1>Self Sponsor <span class="accent">Route</span></h1>
        <p>Secure your UK sponsor licence to sponsor yourself as a director or key employee of your own business.</p>
      </div>
    </div>
  </section>

  <!-- MAIN CONTENT -->
  <section class="abbott-section">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <span class="abbott-kicker">SELF-SPONSORSHIP</span>
      <h2>Sponsor Yourself in the UK</h2>
      <p class="lead">The self-sponsor route allows business directors and entrepreneurs to obtain a sponsor licence for their own company, enabling them to sponsor themselves for a Skilled Worker visa.</p>

      <!-- NO17 Group Ecosystem Section -->
      <div class="abbott-info-section" style="background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%); margin-top: 50px;">
        <div style="text-align: center; margin-bottom: 30px;">
          <span class="abbott-kicker" style="font-size: 18px; margin-bottom: 15px;">🌍 NO17 Group Ecosystem Collaboration</span>
          <!-- <h3 style="font-size: 28px; color: #061a2b; margin-bottom: 20px;"></h3> -->
        </div>
        <p style="text-align: center; color: #555; font-size: 17px; line-height: 1.8; margin-bottom: 30px; max-width: 800px; margin-left: auto; margin-right: auto;">
          Through collaboration within the NO17 Group ecosystem, we support entrepreneurs to:
        </p>
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 25px; margin-top: 30px;">
          <div style="display: flex; gap: 15px; align-items: flex-start; padding: 20px; background: #fff; border-radius: 10px; border-left: 4px solid #C9A961; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
            <span class="abbott-check" style="margin-top: 2px;">✓</span>
            <div>
              <h4 style="font-size: 18px; font-weight: 700; color: #061a2b; margin: 0 0 8px 0;">Establish UK Companies</h4>
              <p style="color: #555; font-size: 15px; line-height: 1.6; margin: 0;">Complete company formation services to set up your UK business entity.</p>
            </div>
          </div>
          <div style="display: flex; gap: 15px; align-items: flex-start; padding: 20px; background: #fff; border-radius: 10px; border-left: 4px solid #C9A961; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
            <span class="abbott-check" style="margin-top: 2px;">✓</span>
            <div>
              <h4 style="font-size: 18px; font-weight: 700; color: #061a2b; margin: 0 0 8px 0;">Secure Sponsor Licences</h4>
              <p style="color: #555; font-size: 15px; line-height: 1.6; margin: 0;">Expert assistance in obtaining and maintaining your sponsor licence.</p>
            </div>
          </div>
          <div style="display: flex; gap: 15px; align-items: flex-start; padding: 20px; background: #fff; border-radius: 10px; border-left: 4px solid #C9A961; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
            <span class="abbott-check" style="margin-top: 2px;">✓</span>
            <div>
              <h4 style="font-size: 18px; font-weight: 700; color: #061a2b; margin: 0 0 8px 0;">Sponsor Themselves</h4>
              <p style="color: #555; font-size: 15px; line-height: 1.6; margin: 0;">Navigate the self-sponsorship process to secure your UK residency.</p>
            </div>
          </div>
          <div style="display: flex; gap: 15px; align-items: flex-start; padding: 20px; background: #fff; border-radius: 10px; border-left: 4px solid #C9A961; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
            <span class="abbott-check" style="margin-top: 2px;">✓</span>
            <div>
              <h4 style="font-size: 18px; font-weight: 700; color: #061a2b; margin: 0 0 8px 0;">Build Compliant Scalable Businesses</h4>
              <p style="color: #555; font-size: 15px; line-height: 1.6; margin: 0;">Ongoing support to ensure compliance and facilitate business growth.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="abbott-model-section">
        <div class="abbott-model-header">
          <div class="abbott-model-logo">
            <div class="abbott-model-logo-bar"></div>
            <div class="abbott-model-logo-bar"></div>
            <div class="abbott-model-logo-bar"></div>
          </div>
          <h3>WHY OUR MODEL WORKS</h3>
        </div>
        <p class="abbott-model-subtitle">Our integrated framework combines:</p>
        <div class="abbott-model-cards-container">
          <div class="abbott-model-card">Immigration</div>
          <span class="abbott-model-plus">+</span>
          <div class="abbott-model-card">Recruitment</div>
          <span class="abbott-model-plus">+</span>
          <div class="abbott-model-card">HR</div>
          <span class="abbott-model-plus">+</span>
          <div class="abbott-model-card">Compliance</div>
          <span class="abbott-model-plus">+</span>
          <div class="abbott-model-card">Education</div>
          <span class="abbott-model-plus">+</span>
          <div class="abbott-model-card">Security</div>
        </div>
        <p class="abbott-model-description">This reduces risk, improves efficiency, and builds long-term growth infrastructure.</p>
      </div>
    </div>
  </section>

  <!-- CTA SECTION -->
  <section class="abbott-section abbott-cta-section">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <span class="abbott-kicker">GET STARTED</span>
      <h2>Ready to Sponsor Yourself?</h2>
      <p class="lead" style="color: #fff;">Schedule a consultation to explore the self-sponsor route and determine if it's the right pathway for your UK business goals.</p>
      <a class="abbott-btn abbott-btn-primary" href="<?php echo e(route('contact.us')); ?>">Book Consultation</a>
    </div>
  </section>
</main>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/frontend/self_sponsor_route.blade.php ENDPATH**/ ?>