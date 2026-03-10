<?php
$meta_title = 'Home Office Interview & Audit Preparation - Sponsor License | UK Sponsor Licence Specialists';
$meta_description = "Expert preparation for Home Office interviews and audits. Comprehensive support for sponsor licence holders. Mock interviews, compliance reviews, and audit readiness services.";
$meta_keywords = "Home Office Interview, Sponsor Licence Audit, Audit Preparation, Compliance Review, UK Immigration Audit";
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

    /* CONTENT GRID */
    .abbott-content-grid{
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      align-items: start;
      margin-top: 40px;
    }
    .abbott-content-card{
      background: #f8f9fa;
      border-radius: 12px;
      padding: 40px;
    }
    .abbott-content-card h3{
      font-size: 24px;
      font-weight: 700;
      color: #061a2b;
      margin-bottom: 20px;
    }
    .abbott-content-list{
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .abbott-content-list li{
      display: flex;
      gap: 12px;
      align-items: flex-start;
      margin-bottom: 20px;
      font-size: 15px;
      line-height: 1.6;
      color: #333;
    }
    .abbott-content-list li:last-child{
      margin-bottom: 0;
    }
    .abbott-content-icon{
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #C9A961;
      color: #061a2b;
      font-weight: 700;
      font-size: 12px;
      flex: 0 0 auto;
      margin-top: 2px;
    }
    .abbott-feature-list{
      display:grid;
      gap: 0;
      margin-top: 25px;
    }
    .abbott-feature{
      display:flex;
      gap: 15px;
      align-items:flex-start;
      padding: 0;
      border-radius: 0;
      background: transparent;
      border: none;
      margin-bottom: 28px;
    }
    .abbott-feature:last-child{
      margin-bottom: 0;
    }
    .abbott-feature i{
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
    .abbott-feature h5{ 
      font-size: 18px; 
      margin: 0 0 6px; 
      font-weight: 600;
      color: #061a2b;
    }
    .abbott-feature p{ 
      margin: 0; 
      color: #333; 
      font-size: 14px; 
      line-height: 1.6;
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
      .abbott-content-grid{ 
        grid-template-columns: 1fr; 
        gap: 30px;
      }
      .abbott-section{ padding: 50px 0; }
      .abbott-section h2{ font-size: clamp(28px, 4vw, 36px); }
      .abbott-content-card{ padding: 35px; }
      .abbott-content-card h3{ font-size: 22px; }
      .abbott-content-list li{ font-size: 14px; margin-bottom: 18px; }
      .abbott-content-icon{ width: 22px; height: 22px; font-size: 11px; }
      .abbott-feature{ margin-bottom: 22px; }
      .abbott-feature i{ width: 45px; height: 45px; font-size: 20px; }
      .abbott-feature h5{ font-size: 17px; }
      .abbott-feature p{ font-size: 13px; }
      .abbott-info-section > div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
      }
      section[style*="background: #f8f9fa"] > div > div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
      }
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
      .abbott-section p.lead{ font-size: 15px; }
      .abbott-content-card{ padding: 30px; }
      .abbott-content-card h3{ font-size: 20px; margin-bottom: 18px; }
      .abbott-content-list li{ font-size: 14px; margin-bottom: 16px; gap: 10px; }
      .abbott-content-icon{ width: 20px; height: 20px; font-size: 10px; }
      .abbott-feature{ margin-bottom: 20px; gap: 12px; }
      .abbott-feature i{ width: 42px; height: 42px; font-size: 19px; }
      .abbott-feature h5{ font-size: 16px; }
      .abbott-feature p{ font-size: 13px; }
      .abbott-cta-section h2{ font-size: clamp(24px, 5vw, 32px); }
      .abbott-btn{ padding: 12px 28px; font-size: 15px; }
      section[style*="background: #f8f9fa"] > div > div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
        gap: 20px !important;
      }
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
      .abbott-content-card{
        padding: 22px;
        border-radius: 10px;
      }
      .abbott-content-card h3{ font-size: 18px; margin-bottom: 15px; }
      .abbott-content-list li{ font-size: 13px; margin-bottom: 14px; gap: 9px; }
      .abbott-content-icon{ width: 18px; height: 18px; font-size: 9px; }
      .abbott-feature{ margin-bottom: 18px; gap: 10px; }
      .abbott-feature i{ width: 38px; height: 38px; font-size: 17px; }
      .abbott-feature h5{ font-size: 15px; }
      .abbott-feature p{ font-size: 12px; }
      .abbott-cta-section{ padding: 60px 0; }
      .abbott-cta-section h2{ font-size: 24px; }
      .abbott-cta-section .lead{ font-size: 15px; }
      .abbott-btn{ padding: 12px 24px; font-size: 14px; }
      .abbott-info-section > div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
        gap: 15px !important;
      }
      section[style*="background: #f8f9fa"] > div > div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
        gap: 15px !important;
      }
      section[style*="background: #f8f9fa"] h2{ font-size: 28px !important; }
      section[style*="background: #f8f9fa"] h3{ font-size: 20px !important; }
      section[style*="background: #f8f9fa"] h4{ font-size: 18px !important; }
      section[style*="background: #f8f9fa"] p{ font-size: 14px !important; }
      section[style*="background: #f8f9fa"] ul li{ font-size: 13px !important; }
    }
  </style>

  <!-- HERO -->
  <section class="abbott-hero">
    <div class="container">
      <div>
        <div class="abbott-pill">AUDIT PREPARATION</div>
        <h1>Home Office Interview & <span class="accent">Audit Preparation</span></h1>
        <p>Comprehensive support to ensure your sponsor licence audit success. Expert guidance from former Ministry officials.</p>
      </div>
    </div>
  </section>

  <!-- MAIN CONTENT -->
  <section class="abbott-section">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <span class="abbott-kicker">OUR SERVICES</span>
      <h2>Complete Audit Readiness Support</h2>
      <p class="lead">We provide end-to-end preparation services to ensure your business is fully compliant and ready for Home Office inspections.</p>

      <div class="abbott-content-grid">
        <div class="abbott-content-card">
          <h3>Interview Preparation</h3>
          <ul class="abbott-content-list">
            <li>
              <span class="abbott-content-icon">✓</span>
              <span>Mock Home Office interviews with realistic scenarios</span>
            </li>
            <li>
              <span class="abbott-content-icon">✓</span>
              <span>Key personnel briefing and training sessions</span>
            </li>
            <li>
              <span class="abbott-content-icon">✓</span>
              <span>Documentation review and organization</span>
            </li>
            <li>
              <span class="abbott-content-icon">✓</span>
              <span>Question preparation and response strategies</span>
            </li>
            <li>
              <span class="abbott-content-icon">✓</span>
              <span>Compliance gap analysis and remediation</span>
            </li>
          </ul>
        </div>

        <div class="abbott-content-card">
          <h3>Audit Support</h3>
          <ul class="abbott-content-list">
            <li>
              <span class="abbott-content-icon">✓</span>
              <span>Pre-audit compliance review and assessment</span>
            </li>
            <li>
              <span class="abbott-content-icon">✓</span>
              <span>Record-keeping system evaluation</span>
            </li>
            <li>
              <span class="abbott-content-icon">✓</span>
              <span>HR compliance framework audit</span>
            </li>
            <li>
              <span class="abbott-content-icon">✓</span>
              <span>On-site support during Home Office visits</span>
            </li>
            <li>
              <span class="abbott-content-icon">✓</span>
              <span>Post-audit follow-up and action plan</span>
            </li>
          </ul>
        </div>
      </div>

      <div style="margin-top: 50px;">
        <div class="abbott-feature-list">
          <div class="abbott-feature">
            <i class="fas fa-clipboard-check"></i>
            <div>
              <h5>Compliance Documentation</h5>
              <p>Complete review and organization of all required documentation to meet Home Office standards.</p>
            </div>
          </div>
          <div class="abbott-feature">
            <i class="fas fa-user-shield"></i>
            <div>
              <h5>Key Personnel Training</h5>
              <p>Comprehensive training for Authorising Officers, Key Contacts, and Level 1 Users on compliance requirements.</p>
            </div>
          </div>
          <div class="abbott-feature">
            <i class="fas fa-shield-alt"></i>
            <div>
              <h5>Risk Assessment</h5>
              <p>Identify potential compliance risks and develop mitigation strategies before the audit.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- HOME OFFICE INTERVIEW & AUDIT PREPARATION PAGE Section -->
  <section class="abbott-section" style="background: #f8f9fa;">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
        <div class="abbott-info-section" style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); margin-top: 40px; margin-bottom: 40px; padding: 50px 40px;">
        <div style="text-align: center; margin-bottom: 40px;">
          <span class="abbott-kicker" style="font-size: 18px; margin-bottom: 20px; display: block;">🏛️ HOME OFFICE INTERVIEW & AUDIT PREPARATION PAGE</span>
          <h3 style="font-size: 32px; color: #061a2b; margin-bottom: 25px; font-weight: 700;">Home Office Compliance Visit Preparation</h3>
        </div>
        <p style="text-align: center; color: #555; font-size: 18px; line-height: 1.8; margin-bottom: 30px; max-width: 900px; margin-left: auto; margin-right: auto; font-weight: 500;">
          The Home Office may conduct:
        </p>
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 25px; margin-top: 30px; margin-bottom: 40px;">
          <div style="display: flex; gap: 15px; align-items: flex-start; padding: 25px; background: #fff; border-radius: 12px; border-left: 4px solid #C9A961; box-shadow: 0 3px 12px rgba(0,0,0,0.08);">
            <span class="abbott-check" style="margin-top: 3px; width: 28px; height: 28px; font-size: 16px;">✓</span>
            <div>
              <h4 style="font-size: 20px; font-weight: 700; color: #061a2b; margin: 0 0 8px 0;">Pre-Licence Visits</h4>
            </div>
          </div>
          <div style="display: flex; gap: 15px; align-items: flex-start; padding: 25px; background: #fff; border-radius: 12px; border-left: 4px solid #C9A961; box-shadow: 0 3px 12px rgba(0,0,0,0.08);">
            <span class="abbott-check" style="margin-top: 3px; width: 28px; height: 28px; font-size: 16px;">✓</span>
            <div>
              <h4 style="font-size: 20px; font-weight: 700; color: #061a2b; margin: 0 0 8px 0;">Post-Licence Audits</h4>
            </div>
          </div>
          <div style="display: flex; gap: 15px; align-items: flex-start; padding: 25px; background: #fff; border-radius: 12px; border-left: 4px solid #C9A961; box-shadow: 0 3px 12px rgba(0,0,0,0.08);">
            <span class="abbott-check" style="margin-top: 3px; width: 28px; height: 28px; font-size: 16px;">✓</span>
            <div>
              <h4 style="font-size: 20px; font-weight: 700; color: #061a2b; margin: 0 0 8px 0;">Unannounced Inspections</h4>
            </div>
          </div>
          <div style="display: flex; gap: 15px; align-items: flex-start; padding: 25px; background: #fff; border-radius: 12px; border-left: 4px solid #C9A961; box-shadow: 0 3px 12px rgba(0,0,0,0.08);">
            <span class="abbott-check" style="margin-top: 3px; width: 28px; height: 28px; font-size: 16px;">✓</span>
            <div>
              <h4 style="font-size: 20px; font-weight: 700; color: #061a2b; margin: 0 0 8px 0;">Targeted Investigations</h4>
            </div>
          </div>
        </div>
        <p style="text-align: center; color: #d32f2f; font-size: 18px; line-height: 1.8; margin-top: 30px; font-weight: 600; font-style: italic;">
          Many refusals occur due to poor preparation.
        </p>
      </div>

      <!-- Our Audit Preparation Services -->
      <div style="margin-top: 60px;">
        <span class="abbott-kicker" style="font-size: 18px; margin-bottom: 15px; display: block; text-align: center;">OUR SERVICES</span>
        <h2 style="text-align: center; font-size: 36px; color: #061a2b; margin-bottom: 50px; font-weight: 700;">Our Audit Preparation Services</h2>
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 35px; margin-top: 40px;">
          <!-- Mock Compliance Interviews -->
          <div style="background: #fff; border-radius: 12px; padding: 35px; border: 2px solid #C9A961; box-shadow: 0 4px 16px rgba(0,0,0,0.1);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 25px;">
              <span style="font-size: 24px; color: #C9A961;">✔</span>
              <h3 style="font-size: 24px; font-weight: 700; color: #061a2b; margin: 0;">Mock Compliance Interviews</h3>
            </div>
            <p style="color: #555; font-size: 16px; line-height: 1.7; margin-bottom: 20px;">Simulated interviews for:</p>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="display: flex; gap: 12px; align-items: flex-start; margin-bottom: 12px; color: #333; font-size: 15px;">
                <span style="color: #C9A961; font-weight: 700; margin-top: 2px;">•</span>
                <span>Authorising Officer</span>
              </li>
              <li style="display: flex; gap: 12px; align-items: flex-start; margin-bottom: 12px; color: #333; font-size: 15px;">
                <span style="color: #C9A961; font-weight: 700; margin-top: 2px;">•</span>
                <span>Level 1 User</span>
              </li>
              <li style="display: flex; gap: 12px; align-items: flex-start; margin-bottom: 12px; color: #333; font-size: 15px;">
                <span style="color: #C9A961; font-weight: 700; margin-top: 2px;">•</span>
                <span>Directors</span>
              </li>
              <li style="display: flex; gap: 12px; align-items: flex-start; margin-bottom: 0; color: #333; font-size: 15px;">
                <span style="color: #C9A961; font-weight: 700; margin-top: 2px;">•</span>
                <span>HR Personnel</span>
              </li>
            </ul>
          </div>

          <!-- HR Systems Review -->
          <div style="background: #fff; border-radius: 12px; padding: 35px; border: 2px solid #C9A961; box-shadow: 0 4px 16px rgba(0,0,0,0.1);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 25px;">
              <span style="font-size: 24px; color: #C9A961;">✔</span>
              <h3 style="font-size: 24px; font-weight: 700; color: #061a2b; margin: 0;">HR Systems Review</h3>
            </div>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="display: flex; gap: 12px; align-items: flex-start; margin-bottom: 12px; color: #333; font-size: 15px; line-height: 1.6;">
                <span style="color: #C9A961; font-weight: 700; margin-top: 2px;">•</span>
                <span>Right-to-Work process audit</span>
              </li>
              <li style="display: flex; gap: 12px; align-items: flex-start; margin-bottom: 12px; color: #333; font-size: 15px; line-height: 1.6;">
                <span style="color: #C9A961; font-weight: 700; margin-top: 2px;">•</span>
                <span>Absence tracking review</span>
              </li>
              <li style="display: flex; gap: 12px; align-items: flex-start; margin-bottom: 12px; color: #333; font-size: 15px; line-height: 1.6;">
                <span style="color: #C9A961; font-weight: 700; margin-top: 2px;">•</span>
                <span>SMS reporting compliance check</span>
              </li>
              <li style="display: flex; gap: 12px; align-items: flex-start; margin-bottom: 0; color: #333; font-size: 15px; line-height: 1.6;">
                <span style="color: #C9A961; font-weight: 700; margin-top: 2px;">•</span>
                <span>Document file inspection</span>
              </li>
            </ul>
          </div>

          <!-- Policy Drafting & Review -->
          <div style="background: #fff; border-radius: 12px; padding: 35px; border: 2px solid #C9A961; box-shadow: 0 4px 16px rgba(0,0,0,0.1);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 25px;">
              <span style="font-size: 24px; color: #C9A961;">✔</span>
              <h3 style="font-size: 24px; font-weight: 700; color: #061a2b; margin: 0;">Policy Drafting & Review</h3>
            </div>
            <p style="color: #555; font-size: 16px; line-height: 1.7; margin-bottom: 20px;">We draft or review:</p>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="display: flex; gap: 12px; align-items: flex-start; margin-bottom: 12px; color: #333; font-size: 15px; line-height: 1.6;">
                <span style="color: #C9A961; font-weight: 700; margin-top: 2px;">•</span>
                <span>Sponsor Compliance Policies</span>
              </li>
              <li style="display: flex; gap: 12px; align-items: flex-start; margin-bottom: 12px; color: #333; font-size: 15px; line-height: 1.6;">
                <span style="color: #C9A961; font-weight: 700; margin-top: 2px;">•</span>
                <span>Recruitment Procedures</span>
              </li>
              <li style="display: flex; gap: 12px; align-items: flex-start; margin-bottom: 12px; color: #333; font-size: 15px; line-height: 1.6;">
                <span style="color: #C9A961; font-weight: 700; margin-top: 2px;">•</span>
                <span>Absence Reporting Policies</span>
              </li>
              <li style="display: flex; gap: 12px; align-items: flex-start; margin-bottom: 0; color: #333; font-size: 15px; line-height: 1.6;">
                <span style="color: #C9A961; font-weight: 700; margin-top: 2px;">•</span>
                <span>Record-Keeping Systems</span>
              </li>
            </ul>
          </div>

          <!-- Pre-Visit Risk Assessment -->
          <div style="background: #fff; border-radius: 12px; padding: 35px; border: 2px solid #C9A961; box-shadow: 0 4px 16px rgba(0,0,0,0.1);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 25px;">
              <span style="font-size: 24px; color: #C9A961;">✔</span>
              <h3 style="font-size: 24px; font-weight: 700; color: #061a2b; margin: 0;">Pre-Visit Risk Assessment</h3>
            </div>
            <p style="color: #555; font-size: 16px; line-height: 1.7; margin: 0;">We identify compliance weaknesses before the Home Office does.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA SECTION -->
  <section class="abbott-section abbott-cta-section">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <span class="abbott-kicker">GET STARTED</span>
      <h2>Ready for Your Audit?</h2>
      <p class="lead" style="color: #fff;">Schedule a consultation to discuss your audit preparation needs and ensure complete compliance readiness.</p>
      <a class="abbott-btn abbott-btn-primary" href="<?php echo e(route('contact.us')); ?>">Schedule Consultation</a>
    </div>
  </section>
</main>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/frontend/home_office_interview.blade.php ENDPATH**/ ?>