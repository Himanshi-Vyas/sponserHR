<?php
$meta_title = 'Sponsor Licence Services & Requirements - Sponsor License';
$meta_description = "Complete sponsor licence application support, skilled worker sponsorship, and compliance services. Learn about UK Sponsor Licence duties, reporting obligations, and requirements.";
$meta_keywords = "Sponsor Licence Services, Sponsor Licence Requirements, UK Sponsor Licence Duties, Compliance Obligations, Reporting Duties, Skilled Worker Sponsorship, CoS allocation";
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
      --abbott-dark-blue: #061a2b;
      --abbott-dark-blue-2: #0F172A;
      --abbott-gold: #C9A961;
      --abbott-white: #FFFFFF;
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
    .abbott-section h4{
      font-size: 22px;
      font-weight: 700;
      line-height: 1.4;
      margin: 0 0 15px;
      color: #061a2b;
    }
    .abbott-section p.lead{
      color: #333;
      line-height: 1.7;
      margin: 0 0 15px;
      max-width: 70ch;
      font-size: 16px;
    }

    /* APPLICATION SECTION */
    .abbott-application{
      background: var(--abbott-white);
    }
    .abbott-application-header{
      max-width: 1000px;
      margin: 0 auto 60px;
    }
    .abbott-application-intro{
      font-size: 17px;
      line-height: 1.7;
      color: #555;
      margin-bottom: 50px;
      text-align: center;
      max-width: 800px;
      margin-left: auto;
      margin-right: auto;
    }
    .abbott-application-list{
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 25px;
      max-width: 1000px;
      margin: 0 auto;
      list-style: none;
      padding: 0;
    }
    @media (max-width: 768px){
      .abbott-application-list{
        grid-template-columns: 1fr;
        gap: 20px;
      }
    }
    .abbott-application-item{
      display: flex;
      gap: 20px;
      align-items: flex-start;
      padding: 28px;
      background: #fff;
      border-radius: 16px;
      border: 1px solid rgba(6,26,43,0.1);
      transition: all 0.3s ease;
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .abbott-application-item:hover{
      transform: translateY(-4px);
      box-shadow: 0 8px 24px rgba(0,0,0,0.12);
      border-color: #C9A961;
    }
    .abbott-application-number{
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: #C9A961;
      color: #061a2b;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 20px;
      flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(201, 169, 97, 0.3);
    }
    .abbott-application-text{
      flex: 1;
      font-size: 15px;
      font-weight: 600;
      color: #061a2b;
      line-height: 1.6;
      padding-top: 4px;
    }

    /* SKILLED WORKER SECTION */
    .abbott-skilled-worker{
      background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
    }
    .abbott-skilled-worker-header{
      max-width: 1000px;
      margin: 0 auto 50px;
      text-align: center;
    }
    .abbott-skilled-list{
      max-width: 1000px;
      margin: 0 auto;
      list-style: none;
      padding: 0;
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
    @media (max-width: 768px){
      .abbott-skilled-list{
        grid-template-columns: 1fr;
      }
    }
    .abbott-skilled-item{
      display: flex;
      gap: 15px;
      align-items: flex-start;
      padding: 22px 24px;
      background: #fff;
      border-radius: 12px;
      border-left: 4px solid #C9A961;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
      transition: all 0.3s ease;
    }
    .abbott-skilled-item:hover{
      transform: translateX(5px);
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }
    .abbott-skilled-item::before{
      content: "•";
      color: #C9A961;
      font-size: 28px;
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

    /* INTRO SECTION */
    .abbott-intro{
      background: var(--abbott-white);
    }
    .abbott-intro-header{
      max-width: 1000px;
      margin: 0 auto 60px;
    }
    .abbott-intro-text{
      font-size: 17px;
      line-height: 1.7;
      color: #555;
      text-align: center;
      max-width: 900px;
      margin: 0 auto 50px;
    }
    .abbott-duties-grid{
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 25px;
      max-width: 1200px;
      margin: 0 auto;
    }
    @media (max-width: 992px){
      .abbott-duties-grid{
        grid-template-columns: repeat(2, 1fr);
      }
    }
    @media (max-width: 576px){
      .abbott-duties-grid{
        grid-template-columns: 1fr;
      }
    }
    .abbott-duty-card{
      text-align: center;
      padding: 35px 25px;
      background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
      border-radius: 16px;
      border: 2px solid #C9A961;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }
    .abbott-duty-card:hover{
      transform: translateY(-6px);
      box-shadow: 0 12px 32px rgba(0,0,0,0.12);
      border-color: #C9A961;
    }
    .abbott-duty-number{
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
      box-shadow: 0 4px 16px rgba(201, 169, 97, 0.4);
    }
    .abbott-duty-title{
      font-size: 16px;
      font-weight: 700;
      color: #061a2b;
      line-height: 1.4;
    }

    /* DUTY SECTIONS */
    .abbott-duty-section{
      background: #fafbfc;
      margin-bottom: 50px;
    }
    .abbott-duty-section:last-child{
      margin-bottom: 0;
    }
    .abbott-duty-content{
      max-width: 1100px;
      margin: 0 auto;
      background: var(--abbott-white);
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      border: 2px solid rgba(11, 32, 60, 0.08);
      overflow: hidden;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .abbott-duty-content:hover{
      border-color: rgba(201,169,97,0.3);
      box-shadow: 0 6px 24px rgba(0,0,0,0.12);
    }
    .abbott-duty-content.active{
      border-color: #C9A961;
      box-shadow: 0 8px 32px rgba(201,169,97,0.2);
    }
    @media (max-width: 768px){
      .abbott-duty-content{
        border-radius: 16px;
      }
    }
    .abbott-duty-header{
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 24px 32px;
      cursor: pointer;
      transition: all 0.3s ease;
      border-bottom: 2px solid rgba(201,169,97,0.2);
      user-select: none;
    }
    .abbott-duty-header:hover{
      background: rgba(201,169,97,0.05);
    }
    .abbott-duty-content.active .abbott-duty-header{
      border-bottom-color: #C9A961;
      background: rgba(201,169,97,0.08);
    }
     .abbott-duty-icon{
       width: 48px;
       height: 48px;
       border-radius: 10px;
       background: linear-gradient(135deg, #C9A961 0%, #d4af5a 100%);
       color: #061a2b;
       display: flex;
       align-items: center;
       justify-content: center;
       font-size: 24px;
       font-weight: 700;
       flex-shrink: 0;
       box-shadow: 0 3px 12px rgba(201, 169, 97, 0.3);
     }
     .abbott-duty-icon svg{
       width: 24px;
       height: 24px;
       stroke: #061a2b;
       stroke-width: 2;
     }
    .abbott-duty-header h3{
      margin: 0;
      flex: 1;
      font-size: 22px;
      font-weight: 700;
      color: #061a2b;
    }
    .abbott-duty-toggle-icon{
      width: 28px;
      height: 28px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #C9A961;
      color: #061a2b;
      font-size: 18px;
      font-weight: 300;
      line-height: 1;
      flex-shrink: 0;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      margin-left: auto;
      box-shadow: 0 2px 6px rgba(201,169,97,0.3);
      user-select: none;
    }
    .abbott-duty-header:hover .abbott-duty-toggle-icon{
      background: #b8944f;
      transform: scale(1.1);
      box-shadow: 0 4px 12px rgba(201,169,97,0.4);
    }
    .abbott-duty-content.active .abbott-duty-toggle-icon{
      background: #061a2b;
      color: #C9A961;
      transform: rotate(180deg) scale(1.05);
      box-shadow: 0 4px 16px rgba(6,26,43,0.3);
    }
    .abbott-duty-content-wrapper{
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1), padding 0.5s ease, opacity 0.3s ease;
      padding: 0 32px;
      opacity: 0;
    }
    .abbott-duty-content.active .abbott-duty-content-wrapper{
      max-height: 5000px;
      padding: 24px 32px;
      opacity: 1;
    }
    .abbott-duty-intro{
      font-size: 16px;
      line-height: 1.7;
      color: #555;
      margin-bottom: 24px;
      padding: 16px 18px;
      background: #f8f9fa;
      border-radius: 10px;
      border-left: 4px solid #C9A961;
    }
    .abbott-duty-list{
      list-style: none;
      padding: 0;
      margin: 25px 0;
    }
     .abbott-duty-list{
       display: grid;
       grid-template-columns: 1fr;
       gap: 16px;
     }
     .abbott-duty-list li{
       display: flex;
       gap: 16px;
       align-items: center;
       padding: 18px 22px;
       font-size: 15px;
       line-height: 1.6;
       color: #061a2b;
       background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
       border-radius: 12px;
       border: 1px solid rgba(201, 169, 97, 0.2);
       box-shadow: 0 2px 6px rgba(0,0,0,0.06);
       transition: all 0.3s ease;
       position: relative;
       overflow: hidden;
     }
     .abbott-duty-list li::before{
       content: '';
       position: absolute;
       left: 0;
       top: 0;
       bottom: 0;
       width: 4px;
       background: linear-gradient(180deg, #C9A961 0%, #d4af5a 100%);
       transition: width 0.3s ease;
     }
     .abbott-duty-list li:hover{
       background: linear-gradient(135deg, #ffffff 0%, #f0f4f8 100%);
       transform: translateX(8px);
       box-shadow: 0 6px 20px rgba(201, 169, 97, 0.25);
       border-color: #C9A961;
     }
     .abbott-duty-list li:hover::before{
       width: 6px;
     }
     .abbott-duty-list li:last-child{
       margin-bottom: 0;
     }
     .abbott-duty-list-icon{
       width: 40px;
       height: 40px;
       border-radius: 50%;
       background: linear-gradient(135deg, #C9A961 0%, #d4af5a 100%);
       color: #061a2b;
       display: flex;
       align-items: center;
       justify-content: center;
       flex-shrink: 0;
       box-shadow: 0 4px 12px rgba(201, 169, 97, 0.3);
       transition: all 0.3s ease;
     }
     .abbott-duty-list li:hover .abbott-duty-list-icon{
       transform: scale(1.1) rotate(5deg);
       box-shadow: 0 6px 16px rgba(201, 169, 97, 0.4);
     }
     .abbott-duty-list-icon svg{
       width: 18px;
       height: 18px;
       stroke: #061a2b;
       stroke-width: 2.5;
     }
     .abbott-duty-list li span{
       flex: 1;
       font-weight: 500;
     }
    .abbott-duty-highlight{
      background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
      padding: 16px 20px;
      border-radius: 10px;
      border-left: 4px solid #C9A961;
      margin: 20px 0;
      font-size: 15px;
      line-height: 1.7;
      color: #061a2b;
      font-weight: 600;
    }

    /* CONSEQUENCES SECTION */
    .abbott-consequences{
      background: linear-gradient(180deg, #fafbfc 0%, #ffffff 100%);
    }
    .abbott-consequences-header{
      max-width: 1000px;
      margin: 0 auto 50px;
      text-align: center;
    }
    .abbott-consequences-content{
      max-width: 1100px;
      margin: 0 auto;
    }
    .abbott-warning-box{
      background: linear-gradient(135deg, #fff5e6 0%, #ffffff 100%);
      border: 2px solid #C9A961;
      padding: 40px;
      border-radius: 20px;
      margin-bottom: 40px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    }
    .abbott-warning-icon{
      font-size: 48px;
      margin-bottom: 20px;
      text-align: center;
    }
    .abbott-warning-box h3{
      text-align: center;
      margin-bottom: 25px;
      color: #061a2b;
    }
    .abbott-consequences-list{
      list-style: none;
      padding: 0;
      margin: 25px 0;
      display: grid;
      grid-template-columns: 1fr;
      gap: 16px;
    }
     .abbott-consequences-list li{
       display: flex;
       gap: 16px;
       align-items: center;
       padding: 18px 22px;
       font-size: 15px;
       line-height: 1.6;
       color: #061a2b;
       background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
       border-radius: 12px;
       border: 1px solid rgba(201, 169, 97, 0.2);
       box-shadow: 0 2px 6px rgba(0,0,0,0.06);
       transition: all 0.3s ease;
       position: relative;
       overflow: hidden;
     }
     .abbott-consequences-list li::before{
       content: '';
       position: absolute;
       left: 0;
       top: 0;
       bottom: 0;
       width: 4px;
       background: linear-gradient(180deg, #C9A961 0%, #d4af5a 100%);
       transition: width 0.3s ease;
     }
     .abbott-consequences-list li:hover{
       background: linear-gradient(135deg, #ffffff 0%, #f0f4f8 100%);
       transform: translateX(8px);
       box-shadow: 0 6px 20px rgba(201, 169, 97, 0.25);
       border-color: #C9A961;
     }
     .abbott-consequences-list li:hover::before{
       width: 6px;
     }
     .abbott-consequences-list-icon{
       width: 40px;
       height: 40px;
       border-radius: 50%;
       background: linear-gradient(135deg, #C9A961 0%, #d4af5a 100%);
       color: #061a2b;
       display: flex;
       align-items: center;
       justify-content: center;
       flex-shrink: 0;
       box-shadow: 0 4px 12px rgba(201, 169, 97, 0.3);
       transition: all 0.3s ease;
     }
     .abbott-consequences-list li:hover .abbott-consequences-list-icon{
       transform: scale(1.1) rotate(5deg);
       box-shadow: 0 6px 16px rgba(201, 169, 97, 0.4);
     }
     .abbott-consequences-list-icon svg{
       width: 18px;
       height: 18px;
       stroke: #061a2b;
       stroke-width: 2.5;
     }
     .abbott-consequences-list li span{
       flex: 1;
       font-weight: 500;
     }
    .abbott-revocation-box{
      background: #fff;
      border-left: 5px solid #061a2b;
      padding: 35px;
      border-radius: 16px;
      margin: 30px 0;
      box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    }
    .abbott-revocation-box h4{
      margin-bottom: 20px;
      color: #061a2b;
    }
    .abbott-final-note{
      background: linear-gradient(135deg, #061a2b 0%, #0F172A 100%);
      color: #fff;
      padding: 40px;
      border-radius: 20px;
      text-align: center;
      margin-top: 50px;
      box-shadow: 0 8px 32px rgba(6, 26, 43, 0.3);
    }
    .abbott-final-note p{
      font-size: 19px;
      line-height: 1.8;
      margin: 0;
      color: #fff;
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

    /* RESPONSIVE */
    @media (max-width: 1200px){
      .abbott-hero h1{ font-size: clamp(40px, 4.5vw, 52px); }
      .abbott-section h2{ font-size: clamp(28px, 3.5vw, 38px); }
      .abbott-section h3{ font-size: clamp(24px, 3.5vw, 32px); }
      .abbott-duties-grid{ grid-template-columns: repeat(4, 1fr); gap: 20px; }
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
      .abbott-duties-grid{ 
        grid-template-columns: repeat(2, 1fr); 
        gap: 20px;
      }
      .abbott-section{ padding: 50px 0; }
      .abbott-section h2{ font-size: clamp(28px, 4vw, 36px); }
      .abbott-section h3{ font-size: clamp(24px, 4vw, 30px); }
      .abbott-duty-card{ padding: 30px 20px; }
      .abbott-duty-number{ width: 55px; height: 55px; font-size: 22px; }
      .abbott-duty-title{ font-size: 17px; }
      .abbott-application-list,
      .abbott-skilled-list{ 
        grid-template-columns: 1fr; 
        gap: 20px;
      }
      .abbott-application-item{ padding: 24px; }
      .abbott-application-number{ width: 44px; height: 44px; font-size: 18px; }
      .abbott-application-text{ font-size: 16px; }
      .abbott-skilled-item{ padding: 20px 22px; }
      .abbott-skilled-text{ font-size: 15px; }
      .abbott-duty-header{ padding: 22px 28px; gap: 14px; }
      .abbott-duty-content-wrapper{ padding: 0 28px; }
      .abbott-duty-content.active .abbott-duty-content-wrapper{ padding: 20px 28px; }
      .abbott-duty-toggle-icon{ width: 26px; height: 26px; font-size: 16px; }
      .abbott-duty-icon{ width: 44px; height: 44px; font-size: 20px; }
      .abbott-duty-icon svg{ width: 20px; height: 20px; }
      .abbott-duty-header h3{ font-size: clamp(20px, 4vw, 24px); }
      .abbott-duty-intro{ font-size: 17px; padding: 18px; }
      .abbott-duty-list li{ padding: 20px 24px; font-size: 16px; }
      .abbott-duty-list-icon{ width: 36px; height: 36px; }
      .abbott-duty-list-icon svg{ width: 16px; height: 16px; }
      .abbott-duty-highlight{ font-size: 16px; padding: 18px 22px; }
      .abbott-warning-box{ padding: 35px; }
      .abbott-warning-icon{ font-size: 42px; }
      .abbott-warning-box h3{ font-size: 22px; }
      .abbott-consequences-list li{ padding: 20px 24px; font-size: 16px; }
      .abbott-consequences-list-icon{ width: 36px; height: 36px; }
      .abbott-consequences-list-icon svg{ width: 16px; height: 16px; }
      .abbott-revocation-box{ padding: 30px; }
      .abbott-revocation-box h4{ font-size: 20px; }
      .abbott-final-note{ padding: 35px; }
      .abbott-final-note p{ font-size: 18px; }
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
      .abbott-section p.lead{ font-size: 15px; }
      .abbott-intro-text{ font-size: 17px; margin-bottom: 40px; }
      .abbott-duties-grid{ grid-template-columns: repeat(2, 1fr); gap: 18px; }
      .abbott-duty-card{ padding: 28px 18px; }
      .abbott-duty-number{ width: 50px; height: 50px; font-size: 20px; margin-bottom: 15px; }
      .abbott-duty-title{ font-size: 16px; }
      .abbott-application-intro{ font-size: 17px; margin-bottom: 40px; }
      .abbott-application-item{ padding: 22px; gap: 16px; }
      .abbott-application-number{ width: 42px; height: 42px; font-size: 17px; }
      .abbott-application-text{ font-size: 15px; }
      .abbott-skilled-item{ padding: 18px 20px; }
      .abbott-skilled-text{ font-size: 14px; }
      .abbott-duty-header{ padding: 20px 24px; gap: 14px; }
      .abbott-duty-content-wrapper{ padding: 0 24px; }
      .abbott-duty-content.active .abbott-duty-content-wrapper{ padding: 18px 24px; }
      .abbott-duty-toggle-icon{ width: 26px; height: 26px; font-size: 16px; }
      .abbott-duty-icon{ width: 42px; height: 42px; font-size: 20px; }
      .abbott-duty-icon svg{ width: 20px; height: 20px; }
      .abbott-duty-header h3{ font-size: 20px; }
      .abbott-duty-intro{ font-size: 16px; padding: 16px; margin-bottom: 25px; }
      .abbott-duty-list li{ padding: 18px 22px; font-size: 15px; gap: 16px; }
      .abbott-duty-list-icon{ width: 34px; height: 34px; }
      .abbott-duty-list-icon svg{ width: 15px; height: 15px; }
      .abbott-duty-highlight{ font-size: 15px; padding: 16px 20px; }
      .abbott-consequences-header{ margin-bottom: 40px; }
      .abbott-consequences-header h2{ font-size: clamp(28px, 5vw, 36px); }
      .abbott-warning-box{ padding: 30px; }
      .abbott-warning-icon{ font-size: 38px; margin-bottom: 18px; }
      .abbott-warning-box h3{ font-size: 20px; margin-bottom: 22px; }
      .abbott-consequences-list li{ padding: 18px 22px; font-size: 15px; gap: 16px; }
      .abbott-consequences-list-icon{ width: 34px; height: 34px; }
      .abbott-consequences-list-icon svg{ width: 15px; height: 15px; }
      .abbott-revocation-box{ padding: 28px; }
      .abbott-revocation-box h4{ font-size: 19px; margin-bottom: 18px; }
      .abbott-final-note{ padding: 32px; margin-top: 40px; }
      .abbott-final-note p{ font-size: 17px; }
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
      .abbott-section h3{ font-size: 20px; }
      .abbott-section h4{ font-size: 18px; }
      .abbott-kicker{ font-size: 12px; letter-spacing: 1.5px; }
      .abbott-section p.lead{ font-size: 15px; }
      .abbott-intro-text{ font-size: 16px; margin-bottom: 30px; }
      .abbott-duties-grid{ 
        grid-template-columns: 1fr; 
        gap: 15px;
      }
      .abbott-duty-card{ padding: 24px 16px; border-radius: 12px; }
      .abbott-duty-number{ width: 45px; height: 45px; font-size: 18px; margin-bottom: 12px; }
      .abbott-duty-title{ font-size: 15px; }
      .abbott-application-intro{ font-size: 16px; margin-bottom: 30px; }
      .abbott-application-item{ padding: 18px; gap: 14px; border-radius: 12px; }
      .abbott-application-number{ width: 40px; height: 40px; font-size: 16px; }
      .abbott-application-text{ font-size: 14px; }
      .abbott-skilled-item{ padding: 16px 18px; }
      .abbott-skilled-text{ font-size: 13px; }
      .abbott-duty-header{ padding: 16px 20px; gap: 12px; flex-direction: row; align-items: center; }
      .abbott-duty-content-wrapper{ padding: 0 20px; }
      .abbott-duty-content.active .abbott-duty-content-wrapper{ padding: 16px 20px; }
      .abbott-duty-toggle-icon{ width: 24px; height: 24px; font-size: 14px; }
      .abbott-duty-icon{ width: 40px; height: 40px; font-size: 18px; }
      .abbott-duty-icon svg{ width: 18px; height: 18px; }
      .abbott-duty-header h3{ font-size: 18px; }
      .abbott-duty-intro{ font-size: 15px; padding: 14px; margin-bottom: 22px; }
      .abbott-duty-list li{ padding: 16px 18px; font-size: 14px; gap: 14px; }
      .abbott-duty-list-icon{ width: 32px; height: 32px; }
      .abbott-duty-list-icon svg{ width: 14px; height: 14px; }
      .abbott-duty-highlight{ font-size: 14px; padding: 14px 18px; }
      .abbott-consequences-header{ margin-bottom: 30px; }
      .abbott-consequences-header h2{ font-size: 26px; }
      .abbott-warning-box{ padding: 25px; border-radius: 16px; }
      .abbott-warning-icon{ font-size: 34px; margin-bottom: 15px; }
      .abbott-warning-box h3{ font-size: 19px; margin-bottom: 20px; }
      .abbott-consequences-list li{ padding: 16px 18px; font-size: 14px; gap: 14px; }
      .abbott-consequences-list-icon{ width: 32px; height: 32px; }
      .abbott-consequences-list-icon svg{ width: 14px; height: 14px; }
      .abbott-revocation-box{ padding: 24px; border-radius: 14px; }
      .abbott-revocation-box h4{ font-size: 18px; margin-bottom: 15px; }
      .abbott-final-note{ padding: 28px; margin-top: 30px; border-radius: 16px; }
      .abbott-final-note p{ font-size: 16px; }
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
        <div class="abbott-pill">SPONSOR LICENCE SERVICES & REQUIREMENTS</div>
        <h1>Complete Sponsor Licence <span class="accent">Services & Compliance</span></h1>
        <p>Expert guidance for UK businesses seeking to recruit international talent through the sponsor licence system. Understanding your obligations and ensuring continuous compliance.</p>
      </div>
    </div>
  </section>

  <!-- MAIN CONTENT -->
  <section class="abbott-section">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <span class="abbott-kicker">OUR REQUIREMENTS</span>
      <h2>UK Sponsor Licence Duties & Compliance Obligations</h2>
      <p class="lead">Holding a UK Sponsor Licence means acting as a compliance partner to the Home Office.</p>
      <p style="text-align: center; font-weight: 600; color: #061a2b; font-size: 16px; margin-top: 20px;">Sponsors must meet strict duties in four key areas:</p>

      <div class="abbott-duties-grid">
        <div class="abbott-duty-card">
          <div class="abbott-duty-number">1</div>
          <div class="abbott-duty-title">Reporting Duties</div>
        </div>
        <div class="abbott-duty-card">
          <div class="abbott-duty-number">2</div>
          <div class="abbott-duty-title">Record-Keeping Duties</div>
        </div>
        <div class="abbott-duty-card">
          <div class="abbott-duty-number">3</div>
          <div class="abbott-duty-title">Monitoring Duties</div>
        </div>
        <div class="abbott-duty-card">
          <div class="abbott-duty-number">4</div>
          <div class="abbott-duty-title">Compliance with UK Law</div>
        </div>
      </div>
    </div>
  </section>

  <!-- SPONSOR LICENCE APPLICATION SECTION -->
  <section class="abbott-section abbott-application">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <span class="abbott-kicker">OUR SERVICES</span>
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

  <!-- SKILLED WORKER SPONSORSHIP SECTION -->
  <div style="margin-top: 60px; background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%); padding: 50px 40px; border-radius: 12px;">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <div class="abbott-skilled-worker-header" style="text-align: center; max-width: 1000px; margin: 0 auto 50px;">
        <h3>Skilled Worker Sponsorship</h3>
      </div>
      <ul class="abbott-skilled-list" style="max-width: 1000px; margin: 0 auto;">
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
  </div>

  <!-- DUTIES SECTION -->
  <section class="abbott-section" style="margin-top: 60px;">

      <!-- REPORTING DUTIES -->
      <div class="abbott-duty-section" style="margin-top: 60px;">
        <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <div class="abbott-duty-content">
         <div class="abbott-duty-header" data-accordion-toggle>
           <div class="abbott-duty-icon">
             <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
             </svg>
           </div>
           <h3>Reporting Duties</h3>
           <span class="abbott-duty-toggle-icon">+</span>
         </div>
         <div class="abbott-duty-content-wrapper">
           <p class="abbott-duty-intro">Sponsors must report events via the Sponsor Management System (SMS) within 10–20 working days.</p>
           <p style="font-size: 15px; color: #555; margin-bottom: 18px;"><strong>Reportable events include:</strong></p>
           <ul class="abbott-duty-list">
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Worker fails to start employment</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Employment termination</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Unauthorised absence over 10 consecutive working days</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Salary or role changes</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Work location changes</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Company mergers or restructuring</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Changes in key personnel</span>
             </li>
           </ul>
          <div class="abbott-duty-highlight">
            Absences exceeding 10 consecutive working days must be reported within 10 working days.
          </div>
         </div>
      </div>
      </div>

      <!-- RECORD-KEEPING DUTIES -->
      <div class="abbott-duty-section" style="margin-top: 50px;">
        <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <div class="abbott-duty-content">
         <div class="abbott-duty-header" data-accordion-toggle>
           <div class="abbott-duty-icon">
             <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
             </svg>
           </div>
           <h3>Record-Keeping Duties</h3>
           <span class="abbott-duty-toggle-icon">+</span>
         </div>
         <div class="abbott-duty-content-wrapper">
           <p class="abbott-duty-intro">Sponsors must maintain comprehensive records for all sponsored workers.</p>
           <p style="font-size: 15px; color: #555; margin-bottom: 18px;"><strong>Required records include:</strong></p>
           <ul class="abbott-duty-list">
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Passport and visa copies</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>eVisa or BRP details</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Right to Work evidence</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Up-to-date contact details</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Absence records</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Employment contracts</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Salary payment evidence</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Qualification proof (if applicable)</span>
             </li>
           </ul>
          <div class="abbott-duty-highlight">
            All records must be audit-ready at all times.
          </div>
         </div>
      </div>
      </div>

      <!-- MONITORING DUTIES -->
      <div class="abbott-duty-section" style="margin-top: 50px;">
        <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <div class="abbott-duty-content">
         <div class="abbott-duty-header" data-accordion-toggle>
           <div class="abbott-duty-icon">
             <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
             </svg>
           </div>
           <h3>Monitoring Duties</h3>
           <span class="abbott-duty-toggle-icon">+</span>
         </div>
         <div class="abbott-duty-content-wrapper">
           <p class="abbott-duty-intro">Sponsors must actively monitor their sponsored workers to ensure ongoing compliance.</p>
           <p style="font-size: 15px; color: #555; margin-bottom: 18px;"><strong>Monitoring requirements include:</strong></p>
           <ul class="abbott-duty-list">
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Track attendance</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Monitor visa expiry dates</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Ensure salary compliance</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Prevent unauthorised secondary employment</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Confirm job roles match Certificate of Sponsorship</span>
             </li>
           </ul>
          <div class="abbott-duty-highlight">
            Active monitoring is mandatory — not optional.
          </div>
         </div>
      </div>
      </div>

      <!-- COMPLIANCE WITH UK LAW -->
      <div class="abbott-duty-section" style="margin-top: 50px;">
        <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <div class="abbott-duty-content">
         <div class="abbott-duty-header" data-accordion-toggle>
           <div class="abbott-duty-icon">
             <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
             </svg>
           </div>
           <h3>Compliance with UK Law</h3>
           <span class="abbott-duty-toggle-icon">+</span>
         </div>
         <div class="abbott-duty-content-wrapper">
           <p class="abbott-duty-intro">Sponsors must comply with all relevant UK legislation and regulations.</p>
           <p style="font-size: 15px; color: #555; margin-bottom: 18px;"><strong>Key compliance areas include:</strong></p>
           <ul class="abbott-duty-list">
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Immigration skill & salary thresholds</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>National Minimum Wage laws</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>UK employment law</span>
             </li>
             <li>
               <div class="abbott-duty-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                 </svg>
               </div>
               <span>Health & Safety regulations</span>
             </li>
           </ul>
          <div class="abbott-duty-highlight">
            Non-compliance in general law can trigger immigration enforcement action.
          </div>
         </div>
      </div>
      </div>

      <!-- CONSEQUENCES SECTION -->
      <div style="margin-top: 60px; background: linear-gradient(180deg, #fafbfc 0%, #ffffff 100%); padding: 50px 40px; border-radius: 12px;">
        <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <div class="abbott-consequences-header">
        <span class="abbott-kicker">CONSEQUENCES</span>
        <h2>⚠ Consequences of Non-Compliance</h2>
      </div>

      <div class="abbott-consequences-content">
        <div class="abbott-warning-box">
          <div class="abbott-warning-icon">⚠️</div>
           <h3>Failure to meet duties may result in:</h3>
           <ul class="abbott-consequences-list">
             <li>
               <div class="abbott-consequences-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                 </svg>
               </div>
               <span>Downgrading to B-Rating</span>
             </li>
             <li>
               <div class="abbott-consequences-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                 </svg>
               </div>
               <span>Mandatory Action Plan</span>
             </li>
             <li>
               <div class="abbott-consequences-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                 </svg>
               </div>
               <span>Suspension</span>
             </li>
             <li>
               <div class="abbott-consequences-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                 </svg>
               </div>
               <span>Revocation</span>
             </li>
           </ul>
        </div>

        <div class="abbott-revocation-box">
           <h4>Revocation can lead to:</h4>
           <ul class="abbott-consequences-list">
             <li>
               <div class="abbott-consequences-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                 </svg>
               </div>
               <span>Visa curtailment of all sponsored workers</span>
             </li>
             <li>
               <div class="abbott-consequences-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                 </svg>
               </div>
               <span>Workers required to leave the UK</span>
             </li>
             <li>
               <div class="abbott-consequences-list-icon">
                 <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                 </svg>
               </div>
               <span>Cooling-off period before reapplying</span>
             </li>
           </ul>
        </div>

        <div class="abbott-final-note">
          <p>Compliance is continuous — not a one-time requirement.</p>
        </div>
      </div>
      </div>
    </div>
  </section>

  <!-- CTA SECTION -->
  <section class="abbott-section abbott-cta-section">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <span class="abbott-kicker">GET STARTED</span>
      <h2>Need Help with Compliance?</h2>
      <p class="lead" style="color: #fff;">Contact us today to ensure your sponsor licence remains compliant and avoid potential penalties.</p>
      <a class="abbott-btn abbott-btn-primary" href="<?php echo e(route('contact.us')); ?>">Get Started</a>
    </div>
  </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const accordionToggles = document.querySelectorAll('[data-accordion-toggle]');
  
  accordionToggles.forEach(function(toggle) {
    toggle.addEventListener('click', function() {
      const content = this.closest('.abbott-duty-content');
      const icon = this.querySelector('.abbott-duty-toggle-icon');
      const isActive = content.classList.contains('active');
      
      // Toggle current accordion
      if (isActive) {
        content.classList.remove('active');
        icon.textContent = '+';
      } else {
        content.classList.add('active');
        icon.textContent = '−';
      }
    });
  });
});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/frontend/sponsor_licence_requirements.blade.php ENDPATH**/ ?>