<?php
$meta_title = 'Contact Us - Sponsor License | UK Sponsor Licence Specialists';
$meta_description = "Get in touch with UK Sponsor Licence specialists. Schedule a consultation for Sponsor Licence applications, compliance audits, or long-term support. Expert guidance from former Ministry officials.";
$meta_keywords = "Contact Sponsor Licence, UK Immigration Consultation, Sponsor Licence Help, Compliance Support Contact";
?>

<?php $__env->startSection('meta_title'); ?><?php echo e($meta_title); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_description'); ?><?php echo e($meta_description); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_keywords'); ?><?php echo e($meta_keywords); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
  $siteName = function_exists('get_setting') ? (get_setting('site_name') ?? 'Sponsor License') : 'Sponsor License';
?>

<main class="abbott-home ">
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
      height: 500px;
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
      padding: 1rem;
      flex: 1;
      display: flex;
      align-items: flex-start;
      padding-top: 80px;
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

    /* CONTACT GRID */
    .abbott-contact-grid{
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      align-items: start;
    }
    .abbott-contact-info{
      background: #f8f9fa;
      border-radius: 12px;
      padding: 40px;
    }
    .abbott-contact-info h3{
      font-size: 24px;
      font-weight: 700;
      color: #061a2b;
      margin-bottom: 30px;
    }
    .abbott-contact-list{
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .abbott-contact-list li{
      display: flex;
      gap: 12px;
      align-items: flex-start;
      margin-bottom: 25px;
      font-size: 15px;
      line-height: 1.6;
      color: #333;
    }
    .abbott-contact-list li:last-child{
      margin-bottom: 0;
    }
    .abbott-contact-icon{
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #fff;
      color: #061a2b;
      font-weight: 700;
      font-size: 12px;
      flex: 0 0 auto;
      margin-top: 2px;
      border: 2px solid #061a2b;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .abbott-contact-item{
      flex: 1;
    }
    .abbott-contact-item strong{
      display: block;
      color: #061a2b;
      font-weight: 700;
      margin-bottom: 4px;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .abbott-contact-item span{
      display: block;
      color: #333;
      font-size: 15px;
    }
    .abbott-contact-item a{
      color: #333;
      text-decoration: none;
      font-weight: 600;
    }
    .abbott-contact-item a:hover{
      color: #C9A961;
      text-decoration: underline;
    }

    /* WHY SECTION */
    .abbott-why-section{
      background: #f8f9fa;
      border-radius: 12px;
      padding: 40px;
      margin-bottom: 30px;
    }
    .abbott-why-section h3{
      font-size: 20px;
      font-weight: 700;
      color: #061a2b;
      margin-bottom: 20px;
    }
    .abbott-why-list{
      list-style: none;
      padding: 0;
      margin: 0;
      display: grid;
      gap: 15px;
    }
    .abbott-why-list li{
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
      margin-top: 0;
      background: #C9A961;
      border: none;
      color: #061a2b;
      font-weight: 700;
      font-size: 14px;
      flex: 0 0 auto;
    }
    .abbott-why-section p{
      color: #555;
      font-size: 15px;
      line-height: 1.7;
      margin-top: 20px;
      margin-bottom: 0;
    }

    /* FORM CARD */
    .abbott-form-card{
      border-radius: 12px;
      border: 1px solid rgba(6,26,43,0.1);
      background: #fff;
      padding: 40px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }
    .abbott-form-card h4{
      margin: 0 0 25px;
      font-weight: 700;
      font-size: 28px;
      color: #061a2b;
    }
    .abbott-field{
      width: 100%;
      border-radius: 8px;
      padding: 14px;
      border: 1px solid rgba(6,26,43,0.15);
      background: #fff;
      color: #061a2b;
      outline: none;
      font-size: 15px;
      margin-bottom: 15px;
      transition: all 0.3s ease;
    }
    .abbott-field::placeholder{
      color: #999;
    }
    .abbott-field:focus{
      border-color: #C9A961;
      background: #fafafa;
      box-shadow: 0 0 0 3px rgba(201,169,97,0.1);
    }
    .abbott-field textarea{
      min-height: 120px;
      resize: vertical;
      font-family: inherit;
    }
    .abbott-form-grid{
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
    }
    .abbott-form-grid .full{
      grid-column: 1 / -1;
    }
    .abbott-form-submit{
      width: 100%;
      border-radius: 8px;
      padding: 16px;
      border: 0;
      background: #C9A961;
      color: #fff;
      font-weight: 700;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .abbott-form-submit:hover{
      background: #b8944f;
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(201,169,97,0.3);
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
      .abbott-contact-grid{ 
        grid-template-columns: 1fr; 
        gap: 30px;
      }
      .abbott-form-grid{ 
        grid-template-columns: 1fr; 
      }
      .abbott-section{ padding: 50px 0; }
      .abbott-section h2{ font-size: clamp(28px, 4vw, 36px); }
      .abbott-contact-info h3{ font-size: 22px; }
      .abbott-form-card h4{ font-size: 24px; }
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
      .abbott-contact-info,
      .abbott-why-section,
      .abbott-form-card{
        padding: 30px;
      }
      .abbott-contact-info h3{ font-size: 20px; margin-bottom: 25px; }
      .abbott-contact-list li{ margin-bottom: 20px; font-size: 14px; }
      .abbott-contact-icon{ width: 22px; height: 22px; font-size: 11px; }
      .abbott-contact-item strong{ font-size: 13px; }
      .abbott-contact-item span{ font-size: 14px; }
      .abbott-why-section h3{ font-size: 18px; }
      .abbott-why-list{ gap: 12px; }
      .abbott-why-list li{ font-size: 14px; }
      .abbott-check{ width: 22px; height: 22px; font-size: 13px; }
      .abbott-form-card h4{ font-size: 22px; margin-bottom: 20px; }
      .abbott-field{ padding: 12px; font-size: 14px; margin-bottom: 12px; }
      .abbott-form-submit{ padding: 14px; font-size: 15px; }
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
      .abbott-contact-info,
      .abbott-why-section,
      .abbott-form-card{
        padding: 20px;
        border-radius: 10px;
      }
      .abbott-contact-info h3{ font-size: 18px; margin-bottom: 20px; }
      .abbott-contact-list li{ margin-bottom: 18px; font-size: 13px; gap: 10px; }
      .abbott-contact-icon{ width: 20px; height: 20px; font-size: 10px; }
      .abbott-contact-item strong{ font-size: 12px; }
      .abbott-contact-item span{ font-size: 13px; }
      .abbott-why-section h3{ font-size: 17px; margin-bottom: 15px; }
      .abbott-why-list{ gap: 10px; }
      .abbott-why-list li{ font-size: 13px; gap: 10px; }
      .abbott-why-section p{ font-size: 14px; margin-top: 15px; }
      .abbott-check{ width: 20px; height: 20px; font-size: 12px; }
      .abbott-form-card h4{ font-size: 20px; margin-bottom: 18px; }
      .abbott-field{ padding: 11px; font-size: 13px; margin-bottom: 10px; border-radius: 6px; }
      .abbott-field textarea{ min-height: 100px; }
      .abbott-form-submit{ padding: 12px; font-size: 14px; }
    }
  </style>

  <!-- HERO -->
  <section class="abbott-hero">
    <div class="container">
      <div>
        <div class="abbott-pill">GET IN TOUCH</div>
        <h1>Speak to a <span class="accent">Sponsor Licence Specialist</span></h1>
        <p>Get expert guidance tailored to your business needs. Schedule a consultation today.</p>
      </div>
    </div>
  </section>

  <!-- MAIN CONTENT -->
  <section class="abbott-section">
    <div class="container">
      <div class="abbott-contact-grid">
        <!-- LEFT SIDE: INFO & WHY -->
        <div>
          <div class="abbott-form-card">
            <h4>Contact Us Today</h4>
            <form method="POST" action="<?php echo e(route('lead.contact.store')); ?>">
              <?php echo csrf_field(); ?>
              <?php if(session('success')): ?>
                <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 15px; border: 1px solid #c3e6cb;">
                  <?php echo e(session('success')); ?>

                </div>
              <?php endif; ?>
              <?php if($errors->any()): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px; margin-bottom: 15px; border: 1px solid #f5c6cb;">
                  <ul style="margin: 0; padding-left: 20px;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </ul>
                </div>
              <?php endif; ?>
              <div class="abbott-form-grid">
                <input class="abbott-field" name="first_name" placeholder="First Name" required value="<?php echo e(old('first_name')); ?>">
                <input class="abbott-field" name="last_name" placeholder="Last Name" value="<?php echo e(old('last_name')); ?>">
                <input class="abbott-field full" type="email" name="email" placeholder="Business Email" required value="<?php echo e(old('email')); ?>">
                <input class="abbott-field full" name="phone" placeholder="Phone Number" value="<?php echo e(old('phone')); ?>">
                <input class="abbott-field full" name="company_name" placeholder="Company Name" value="<?php echo e(old('company_name')); ?>">
                <select class="abbott-field full" name="interest" aria-label="Interested in">
                  <option value="">Select Your Interest</option>
                  <option value="Applying for a Sponsor Licence" <?php echo e(old('interest') == 'Applying for a Sponsor Licence' ? 'selected' : ''); ?>>Applying for a Sponsor Licence</option>
                  <option value="Facing suspension" <?php echo e(old('interest') == 'Facing suspension' ? 'selected' : ''); ?>>Facing suspension</option>
                  <option value="Preparing for audit" <?php echo e(old('interest') == 'Preparing for audit' ? 'selected' : ''); ?>>Preparing for audit</option>
                  <option value="Seeking long-term compliance support" <?php echo e(old('interest') == 'Seeking long-term compliance support' ? 'selected' : ''); ?>>Seeking long-term compliance support</option>
                  <option value="Other" <?php echo e(old('interest') == 'Other' ? 'selected' : ''); ?>>Other</option>
                </select>
                <textarea class="abbott-field full" name="message" rows="4" placeholder="Tell us about your requirements (optional)"><?php echo e(old('message')); ?></textarea>
                <button class="abbott-form-submit full" type="submit">SUBMIT</button>
              </div>
            </form>
          </div>
        </div>
        

        <!-- RIGHT SIDE: FORM -->
        <div>
          <div class="abbott-why-section">
            <h3>Whether you are:</h3>
            <ul class="abbott-why-list">
              <li><span class="abbott-check">✓</span> Applying for a Sponsor Licence</li>
              <li><span class="abbott-check">✓</span> Facing suspension</li>
              <li><span class="abbott-check">✓</span> Preparing for audit</li>
              <li><span class="abbott-check">✓</span> Seeking long-term compliance support</li>
            </ul>
            <p>We provide structured, strategic, legally aligned guidance.</p>
          </div>

          <div class="abbott-contact-info">
            <h3>Contact Information</h3>
            <ul class="abbott-contact-list">
              <li>
                <span class="abbott-contact-icon">📞</span>
                <div class="abbott-contact-item">
                  <strong>Call</strong>
                  <span>+44 (0) 20 7123 4567</span>
                </div>
              </li>
              <li>
                <span class="abbott-contact-icon">✉</span>
                <div class="abbott-contact-item">
                  <strong>Email</strong>
                  <span><a href="mailto:consult@premiumimmigration.uk]">consult@premiumimmigration.uk</a></span>
                </div>
              </li>
              <li>
                <span class="abbott-contact-icon">📍</span>
                <div class="abbott-contact-item">
                  <strong>Office</strong>
                  <span>Liie Access House, 1 Nestle Avenue, Hayes, United Kingdom, UB3 4UZ</span>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<style>
@media (max-width: 768px) {
.footer-grid { grid-template-columns: 1fr !important; gap: 30px !important; }
}
footer a:hover {
color: #C9A961 !important;
}
</style>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/frontend/contact_us.blade.php ENDPATH**/ ?>