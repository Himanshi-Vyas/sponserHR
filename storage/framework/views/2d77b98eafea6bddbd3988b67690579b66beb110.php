<?php
$meta_title = 'Home - Sponsor License | UK Sponsor Licence Specialists';
$meta_description = "Strategic UK Sponsor Licence specialists providing end-to-end application support, Skilled Worker sponsorship, and Home Office compliance solutions. 38+ years experience, 1000+ approvals secured.";
$meta_keywords = "UK Sponsor Licence, Sponsor Licence Application, Skilled Worker Sponsorship, Home Office Compliance, UK Immigration, Sponsor Licence Specialists, Certificate of Sponsorship";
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
      min-height: 600px;
      height: 720px;
      background: url('https://abbothealthcare.vinecork.com/public/assets/fronted_img/Home-banner-top.jpeg') center/cover no-repeat;
      background-position: center right;
      background-attachment: scroll;
      color:#fff;
      display: flex;
      flex-direction: column;
      width: 100%;
    }
    .abbott-hero::before{
      content:"";
      position:absolute; 
      inset:0;
      /* background: rgba(6,25,45,0.5); */
      pointer-events:none;
      z-index: 0;
    }
    .abbott-hero > .container{ 
      position:relative; 
      z-index:1; 
      width: 95%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 4rem 1rem 2rem;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      align-items: flex-start;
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
      font-size: 64px;
      line-height: 1.1;
      margin: 0 0 0 0;
      color: #fff;
    }
    .abbott-hero h1 .accent{ 
      color: #e9c46a; 
    }
    .abbott-hero p{
      max-width: 520px;
      color: #fff;
      font-size: 18px;
      line-height: 1.6;
      margin: 25px 0 35px;
    }
    .abbott-hero-actions{
      display:flex;
      gap: 15px;
      flex-wrap: wrap;
      align-items:center;
      margin-bottom: 0;
    }
    .abbott-btn{
      display:inline-block;
      border-radius: 9px;
      padding: 8px 29px;
      font-weight: 600;
      text-decoration:none;
      border: 1px solid transparent;
      transition: all 0.3s ease;
      white-space: nowrap;
      font-size: 16px;
    }
    .abbott-btn,
    .abbott-btn:hover,
    .abbott-btn:focus,
    .abbott-btn:active{
      text-decoration: none !important;
    }
    .abbott-btn:hover{ transform: translateY(-2px); }
    .abbott-btn-primary{
      background: #e9c46a;
      color: #061a2b;
    }
    .abbott-btn-primary:hover{ 
      background: #d4af5a; 
      color: #fff;
    }
    .abbott-btn-ghost{
      background: rgba(6,25,45,0.3);
      color: #fff;
      border: 1px solid #eae9e5;
      backdrop-filter: blur(4px);
    }
    .abbott-btn-ghost:hover{ 
      background: rgba(6,25,45,0.5);
      border-color: #d4af5a;
      color: #C9A961;
    }
    .abbott-hero-stats{
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      width: 100%;
      padding: 35px 0;
      /* background: rgba(0,0,0,0.4); */
      /* backdrop-filter: blur(10px); */
      -webkit-backdrop-filter: blur(10px);
      border-top: 1px solid rgba(255,255,255,0.1);
      z-index: 2;
    }
    .abbott-hero-stats .container{
      width: 95%;
      margin: 0 auto;
      padding: 0 20px;
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 20px;
    }
    .abbott-stat{
      padding: 0;
      border-radius: 0;
      background: transparent;
      border: none;
      text-align: left;
    }
    .abbott-stat strong{
      display: block;
      font-size: 36px;
      font-weight: 700;
      letter-spacing: 0;
      color: #fff;
      line-height: 1;
      margin-bottom: 8px;
    }
    .abbott-stat span{
      display: block;
      color: #d1d5db;
      font-size: 14px;
      margin-top: 0;
      font-weight: 400;
      line-height: 1.4;
    }

    /* SECTION BASE */
    .abbott-section{ padding: 30px 0; }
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
      /* margin: 0 0 20px; */
      color: #061a2b;
      line-height: 1.2;
    }
    .abbott-section p.lead{
      color: #fff;
      line-height: 1.7;
      margin: 0 0 15px;
      max-width: 70ch;
      font-size: 16px;
    }

    /* WHO WE ARE */
    .abbott-split{
      display:grid;
      grid-template-columns: 1.1fr .9fr;
      gap: 34px;
      align-items:center;
    }
    
    .abbott-illustration img{
      width: 100%;
      height: auto;
      display: block;
      border-radius: 12px;
    }
    
    .abbott-illus-badge-icon{
      width: 32px;
      height: 32px;
      background: #e9c46a;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      flex-shrink: 0;
    }
    .abbott-illus-badge-icon svg{
      width: 18px;
      height: 18px;
    }
    .abbott-illus-badge-icon svg path{
      stroke: #fff;
    }
    .abbott-illus-badge-text{
      display: flex;
      flex-direction: column;
    }
    .abbott-illus-badge-text strong{
      font-size: 14px;
      color: #061a2b;
      font-weight: 700;
      line-height: 1.3;
    }
    .abbott-illus-badge-text small{
      font-size: 11px;
      color: #666;
      line-height: 1.4;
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
    .abbott-link{
      color: #061a2b;
      text-decoration: none;
      font-weight: 700;
      font-size: 14px;
      letter-spacing: 0.5px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-top: 10px;
    }
    .abbott-link:hover{
      color: #e9c46a;
    }

    /* LEADERSHIP */
    .abbott-leader{
      display:grid;
      grid-template-columns: .9fr 1.1fr;
      gap: 40px;
      align-items:flex-start;
    }
    .abbott-portrait{
      border-radius: 12px;
      /* background: #fff; */
      /* border: 1px solid rgba(15,23,42,.08); */
      padding: 0;
      /* box-shadow: 0 10px 30px rgba(0,0,0,0.08); */
      overflow: hidden;
      position: relative;
    }
    .abbott-portrait img{
      width:100%;
      height: auto;
      display:block;
      object-fit: cover;
    }
    .abbott-portrait-overlay{
      position: inherit;
      bottom: 0;
      left: 0;
      right: 0;
      /* background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 50%, transparent 100%); */
      padding: 30px 25px 25px;
      color: #fff;
      top: -8rem;
    }
    .abbott-portrait-name{
      font-size: 28px;
      font-weight: 700;
      color: #fff;
      margin: 0 4px 8px;
      line-height: 1.2;
    }
    .abbott-portrait-title{
      font-size: 18px;
      font-weight: 600;
      color: #C9A961;
      margin: 0 4px;
      line-height: 1.3;
    }
    .abbott-portrait-info{
      padding: 0 20px;
      background: #fff;
      border-top: 1px solid rgba(15,23,42,.08);
      position: relative;
      top: -8rem;
    }
    .abbott-portrait-info-row{
      /* display: flex; */
      align-items: center;
      justify-content: space-between;
      gap: 15px;
      margin-bottom: 15px;
    }
    .abbott-portrait-info-left{
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 0.4rem;
    }
    .abbott-portrait-info-icon{
      width: 20px;
      height: 20px;
      color: #C9A961;
      flex-shrink: 0;
    }
    .abbott-portrait-info-text{
      font-size: 14px;
      color: #06164d;
      font-weight: 600;
    }
    .abbott-portrait-read-more-btn{
      display: inline-block;
      padding: 10px 20px;
      background: #fff;
      border: 1px solid rgba(15,23,42,.14);
      border-radius: 6px;
      color: #061a2b;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      transition: all 0.3s ease;
    }
    .abbott-portrait-read-more-btn:hover{
      background: #f8f9fa;
      border-color: #C9A961;
    }

    /* SERVICES */
    .abbott-ecosystem-heading{
      font-size: 20px;
      font-weight: 700;
      color: #061a2b;
      margin: 25px 0 0px;
    }
    .abbott-ecosystem-desc{
      color: #555;
      font-size: 14px;
      margin-bottom: 20px;
      line-height: 1.6;
    }
    .abbott-cards{
      display:grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 15px;
      margin-top: 0;
    }
    .abbott-card{
        border-radius: 8px;
        padding: 25px;
        background: #F8FAFB;
        border: 1px solid rgb(2 32 59 / 8%);
        box-shadow: none;
    }
    .abbott-card2{
        border-radius: 8px;
        padding: 25px;
        background:rgb(255, 255, 255);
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
    .abbott-icon-wrapper{
      width: 56px;
      height: 56px;
      border-radius: 12px;
      display:flex;
      align-items:center;
      justify-content:center;
      background: linear-gradient(135deg, #C9A961 0%, #d4af5a 100%);
      box-shadow: 0 4px 12px rgba(201, 169, 97, 0.3);
      flex-shrink: 0;
      transition: all 0.3s ease;
    }
    .abbott-icon{
      width: 100%;
      height: 100%;
      border-radius: 12px;
      display:flex;
      align-items:center;
      justify-content:center;
      background: transparent;
      color: #fff;
      flex-shrink: 0;
    }
    .abbott-icon svg{
      width: 28px;
      height: 28px;
      stroke: #fff;
      stroke-width: 2.5;
      fill: none;
    }
    .abbott-card2 .abbott-icon-wrapper{
      background: linear-gradient(135deg, #C9A961 0%, #d4af5a 100%);
      transition: all 0.3s ease;
    }
    .abbott-card2 .abbott-icon{
      background: transparent;
      transition: all 0.3s ease;
    }
    .abbott-card2 .abbott-icon svg{
      stroke: #fff;
    }
    .abbott-card2:hover .abbott-icon-wrapper{
      background: linear-gradient(135deg, #d4af5a 0%, #C9A961 100%);
      transform: scale(1.08) rotate(5deg);
      box-shadow: 0 6px 20px rgba(201, 169, 97, 0.4);
    }
    .abbott-card2:hover .abbott-icon svg{
      stroke: #fff;
      transform: scale(1.1);
    }
    .abbott-card h4{ 
      margin:0 0 8px; 
      font-size: 18px; 
      font-weight: 700;
      color: #061a2b;
    }
    .abbott-card small{
      display: block;
      font-size: 14px;
      color: #555;
      line-height: 1.5;
      margin-bottom: 0;
    }
    .abbott-card p{ 
      margin: 0; 
      color: #555; 
      line-height: 1.5; 
      font-size: 13px;
    }
    .abbott-link{
      display:inline-flex;
      align-items:center;
      gap: 10px;
      font-weight: 800;
      color: #C9A961;
      text-decoration: none;
    }
    .abbott-link:hover{ text-decoration: underline; }

    /* WHY + FORM */
    .abbott-why{
      background: #0B203C;
      color:#fff;
      position: relative;
    }
    .abbott-why .container{ position:relative; z-index:1; }
    .abbott-why .abbott-kicker{
      color: #C9A961;
      margin-bottom: 12px;
    }
    .abbott-why h2{
      color: #fff;
      font-size: clamp(32px, 4vw, 42px);
      font-weight: 700;
      margin-bottom: 20px;
      line-height: 1.2;
    }
    .abbott-why .lead{
      color: rgba(255,255,255,0.9);
      font-size: 16px;
      line-height: 1.7;
      margin-bottom: 25px;
    }
    .abbott-checks{
      display:grid;
      gap: 15px;
      margin: 0;
      padding-left: 0;
      list-style: none;
    }
    .abbott-checks li{
      display:flex;
      gap: 12px;
      align-items:flex-start;
      color: #fff;
      font-size: 15px;
      line-height: 1.6;
    }
    .abbott-check{
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display:flex;
      align-items:center;
      justify-content:center;
      margin-top: 0;
      background: #C9A961;
      border: none;
      color: #061a2b;
      font-weight: 700;
      font-size: 14px;
      flex: 0 0 auto;
    }
    .abbott-form-card{
      border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.1);
      background: #94a3b847;
      padding: 30px;
      backdrop-filter: blur(4px);
    }
    .abbott-form-card h4{
      margin: 0 0 20px;
      font-weight: 700;
      font-size: 24px;
      color: #fff;
    }
    .abbott-field{
      width: 100%;
      border-radius: 6px;
      padding: 12px;
      border: 1px solid rgba(255,255,255,0.1);
      background: rgba(3,10,18,0.4);
      color: #fff;
      outline: none;
      font-size: 14px;
      margin-bottom: 12px;
    }
    .abbott-field::placeholder{
      color: rgba(255,255,255,0.7);
    }
    .abbott-field:focus{
      border-color: rgba(201,169,97,0.5);
      background: rgba(3,10,18,0.5);
      color: #fff;
    }
    .abbott-field option{
      background: #0B203C;
      color: #fff;
    }
    select.abbott-field{
      color: #fff !important;
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23ffffff' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 12px center;
      padding-right: 35px;
    }
    select.abbott-field option{
      background: #0B203C;
      color: #fff;
      padding: 10px;
    }
    .abbott-form-grid{
      display:grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }
    .abbott-form-grid .full{
      grid-column: 1 / -1;
    }
    .abbott-form-submit{
      width: 100%;
      border-radius: 6px;
      padding: 14px;
      border: 0;
      background: #C9A961;
      color: #fff;
      font-weight: 600;
      font-size: 16px;
      cursor:pointer;
      transition: all 0.3s ease;
    }
    .abbott-form-submit:hover{
      background: #b8944f;
    }

    /* RESPONSIVE */
    @media (max-width: 1200px){
      .abbott-hero h1{ font-size: 56px; }
      .abbott-section h2{ font-size: clamp(28px, 3.5vw, 38px); }
    }
    @media (max-width: 991px){
      .abbott-hero{ 
        height: auto;
        min-height: 500px;
        background-position: center right;
        padding-top: 0;
      }
      .abbott-hero > .container{ 
        padding: 100px 20px 180px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
      }
      .abbott-pill{ 
        margin-bottom: 22px;
      }
      .abbott-hero h1{ 
        font-size: 48px; 
        line-height: 1.15;
        margin-bottom: 18px;
      }
      .abbott-hero p{ 
        font-size: 17px; 
        margin: 20px 0 28px;
        max-width: 100%;
      }
      .abbott-hero-actions{ 
        gap: 12px;
      }
      .abbott-hero-stats{ 
        padding: 30px 0;
      }
      .abbott-hero-stats .container{ 
        grid-template-columns: repeat(2, minmax(0,1fr)); 
        gap: 15px;
      }
      .abbott-hero-stats .abbott-stat{ 
        text-align: center;
      }
      .abbott-hero-stats .abbott-stat strong{ 
        font-size: 32px; 
        margin-bottom: 6px;
      }
      .abbott-hero-stats .abbott-stat span{ 
        font-size: 13px;
      }
      .abbott-split{ grid-template-columns: 1fr; gap: 30px; }
      .abbott-leader{ grid-template-columns: 1fr; gap: 12px !important; }
      .abbott-cards{ grid-template-columns: 1fr; }
      .abbott-section{ padding: 50px 0; }
      .abbott-leadership-section { padding-top: 0 !important; margin-top: -20px !important; }
      .abbott-section h2{ font-size: clamp(28px, 4vw, 36px); }
      .abbott-feature{ margin-bottom: 20px; }
      .abbott-portrait-info-row{ flex-direction: column; align-items: flex-start; }
      .abbott-portrait-read-more-btn{ margin-top: 10px; }
      .abbott-portrait { margin-bottom: 0 !important; height: 920px;}
      .abbott-leader > div:last-child { margin-top: 0 !important; padding-top: 0 !important; }
      .abbott-kicker { margin-bottom: 8px !important; }
      section[style*="padding-top: 10px"] { padding-top: 0 !important; margin-top: -15px !important; }
    }
    @media (max-width: 768px){
      .container{ padding: 0 15px !important; }
      .abbott-hero{ 
        height: auto;
        min-height: 450px;
        background-position: center center;
        padding-top: 0;
      }
      .abbott-hero > .container{ 
        padding: 90px 15px 160px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
      }
      .abbott-pill{ 
        font-size: 11px;
        padding: 8px 18px;
        margin-top: 10px;
        margin-bottom: 20px;
        display: inline-block;
      }
      .abbott-hero h1{ 
        font-size: 38px; 
        line-height: 1.2; 
        margin-bottom: 15px;
      }
      .abbott-hero h1 .accent{ 
        display: block;
        margin-top: 5px;
      }
      .abbott-hero p{ 
        font-size: 15px; 
        max-width: 100%; 
        margin: 15px 0 25px;
        line-height: 1.5;
      }
      .abbott-hero-actions{ 
        flex-direction: column; 
        align-items: stretch; 
        gap: 12px;
      }
      .abbott-btn{ 
        width: 100%; 
        text-align: center; 
        padding: 12px 20px;
        font-size: 15px;
      }
      .abbott-hero-stats{ 
        padding: 25px 0; 
        position: relative;
        margin-top: 0;
      }
      .abbott-hero-stats .container{ 
        padding: 0 15px; 
        gap: 12px; 
        grid-template-columns: repeat(2, 1fr);
      }
      .abbott-hero-stats .abbott-stat{ 
        text-align: center;
        padding: 10px 5px;
      }
      .abbott-hero-stats .abbott-stat strong{ 
        font-size: 28px; 
        margin-bottom: 5px;
      }
      .abbott-hero-stats .abbott-stat span{ 
        font-size: 12px; 
        line-height: 1.3;
      }
      .abbott-section{ padding: 40px 0; }
      .abbott-leadership-section { padding-top: 0 !important; margin-top: -25px !important; }
      .abbott-section h2{ font-size: clamp(24px, 5vw, 32px); }
      .abbott-kicker{ font-size: 11px; margin-bottom: 10px; }
      .abbott-split{ gap: 25px; }
      .abbott-feature{ margin-bottom: 18px; }
      .abbott-feature i{ width: 45px; height: 45px; font-size: 20px; }
      .abbott-feature h5{ font-size: 16px; }
      .abbott-feature p{ font-size: 13px; }
      .abbott-leader{ gap: 10px !important; }
      .abbott-portrait-info{ padding: 15px; }
      .abbott-portrait-info-text{ font-size: 13px; }
      .abbott-portrait-overlay{ padding: 25px 20px 20px; }
      .abbott-portrait-name{ font-size: 24px; }
      .abbott-portrait-title{ font-size: 16px; }
      .abbott-ecosystem-heading{ font-size: 18px; margin: 20px 0 0; }
      .abbott-portrait { margin-bottom: 0 !important; }
      .abbott-leader > div:last-child { margin-top: 0 !important; padding-top: 0 !important; }
      .abbott-kicker { margin-bottom: 8px !important; }
      section[style*="padding-top: 10px"] { padding-top: 0 !important; margin-top: -15px !important; }
      .abbott-section .abbott-leader { margin-top: -20px; }
      .abbott-card{ padding: 20px; }
      .abbott-card h4{ font-size: 16px; }
      .abbott-card small{ font-size: 13px; }
      .abbott-why .container{ padding: 0 15px; }
      .abbott-form-card{ padding: 25px 20px; }
      .abbott-form-card h4{ font-size: 20px; }
    }
    @media (max-width: 520px){
      .abbott-hero{ 
        height: auto;
        min-height: 400px;
        background-position: center center;
        background-size: cover;
        padding-top: 0;
      }
      .abbott-hero > .container{ 
        padding: 80px 15px 150px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
      }
      .abbott-pill{ 
        padding: 8px 16px; 
        font-size: 10px; 
        margin-top: 10px;
        margin-bottom: 18px;
        letter-spacing: 1px;
        line-height: 1.4;
      }
      .abbott-hero h1{ 
        font-size: 32px; 
        line-height: 1.2;
        margin-bottom: 12px;
      }
      .abbott-hero h1 .accent{ 
        display: block;
        margin-top: 3px;
      }
      .abbott-hero p{ 
        font-size: 14px; 
        margin: 15px 0 22px; 
        line-height: 1.5;
      }
      .abbott-btn{ 
        padding: 12px 18px; 
        font-size: 14px; 
        width: 100%;
      }
      .abbott-hero-stats{ 
        padding: 20px 0; 
        position: relative;
      }
      .abbott-hero-stats .container{ 
        grid-template-columns: repeat(2, 1fr); 
        gap: 12px; 
        padding: 0 15px;
      }
      .abbott-hero-stats .abbott-stat{ 
        text-align: center; 
        padding: 10px 0;
      }
      .abbott-hero-stats .abbott-stat strong{ 
        font-size: 30px; 
        margin-bottom: 6px;
      }
      .abbott-hero-stats .abbott-stat span{ 
        font-size: 12px; 
        line-height: 1.4;
      }
      .abbott-section{ padding: 30px 0; }
      .abbott-leadership-section { padding-top: 0 !important; margin-top: -30px !important; }
      .abbott-section h2{ font-size: 24px; }
      .abbott-kicker{ font-size: 10px; letter-spacing: 1.5px; }
      .abbott-section p.lead{ font-size: 15px; }
      .abbott-split{ gap: 20px; }
      .abbott-illustration img{ border-radius: 8px; }
      .abbott-feature{ margin-bottom: 15px; gap: 12px; }
      .abbott-feature i{ width: 40px; height: 40px; font-size: 18px; }
      .abbott-feature h5{ font-size: 15px; margin-bottom: 4px; }
      .abbott-feature p{ font-size: 12px; }
      .abbott-link{ font-size: 13px; }
      .abbott-leader{ gap: 5px !important; }
      .abbott-portrait{ border-radius: 8px; margin-bottom: 0 !important; max-height: 520px; min-height: 520px; }
      .abbott-portrait img{ height: auto; max-height: 400px; object-fit: cover; }
      .abbott-portrait-info{ padding: 12px 12px 8px 12px; }
      .abbott-portrait-info-left{ padding: 0.3rem; gap: 8px; }
      .abbott-portrait-info-icon{ width: 18px; height: 18px; }
      .abbott-portrait-info-text{ font-size: 12px; }
      .abbott-portrait-read-more-btn{ padding: 8px 16px; font-size: 13px; }
      .abbott-portrait-overlay{ padding: 20px 15px 15px; }
      .abbott-portrait-name{ font-size: 20px; }
      .abbott-portrait-title{ font-size: 14px; }
      .abbott-ecosystem-heading{ font-size: 16px; margin: 15px 0 0; }
      .abbott-leader > div:last-child { margin-top: 0 !important; padding-top: 0 !important; }
      .abbott-kicker { margin-bottom: 6px !important; }
      section[style*="padding-top: 10px"] { padding-top: 0 !important; margin-top: -20px !important; }
      .abbott-section .abbott-leader { margin-top: -30px; }
      .abbott-ecosystem-desc{ font-size: 13px; margin-bottom: 15px; }
      .abbott-card{ padding: 18px; border-radius: 6px; }
      .abbott-card-top{ gap: 12px; }
      .abbott-icon-wrapper{ width: 52px; height: 52px; }
      .abbott-icon svg{ width: 24px; height: 24px; }
      .abbott-card h4{ font-size: 15px; margin: 0 0 6px; }
      .abbott-card small{ font-size: 12px; }
      .abbott-why{ padding: 40px 0; }
      .abbott-why h2{ font-size: 28px; }
      .abbott-why .lead{ font-size: 15px; }
      .abbott-checks{ gap: 12px; }
      .abbott-checks li{ font-size: 14px; gap: 10px; }
      .abbott-check{ width: 22px; height: 22px; font-size: 13px; }
      .abbott-form-card{ padding: 20px 15px; }
      .abbott-form-card h4{ font-size: 18px; margin-bottom: 15px; }
      .abbott-field{ padding: 10px; font-size: 13px; margin-bottom: 10px; }
      .abbott-form-submit{ padding: 12px; font-size: 15px; }
    }
  </style>

  <!-- HERO -->
  <section class="abbott-hero">
    <div class="container">
      <div class="abbott-pill">UK SPONSOR LICENCE SPECIALISTS</div>
      <h1>Strategic. Compliant.<br><span class="accent">Proven.</span></h1>
      <p>End-to-end Sponsor Licence, Skilled Worker and Home Office compliance solutions for UK employers.</p>

      <div class="abbott-hero-actions">
        <a class="abbott-btn abbott-btn-primary" href="<?php echo e(route('contact.us')); ?>">Apply for a Sponsor Licence</a>
        <a class="abbott-btn abbott-btn-ghost" href="<?php echo e(route('contact.us')); ?>">Book a Compliance Consultation</a>
      </div>
    </div>

    <div class="abbott-hero-stats">
      <div class="container">
        <div class="abbott-stat">
          <strong>1,000+</strong>
          <span>Approvals Secured</span>
        </div>
        <div class="abbott-stat">
          <strong>38+</strong>
          <span>Years Experience</span>
        </div>
        <div class="abbott-stat">
          <strong>100%</strong>
          <span>Audit Success Rate</span>
        </div>
        <div class="abbott-stat">
          <strong>500+</strong>
          <span>Consultations</span>
        </div>
      </div>
    </div>
  </section>

  <!-- WHO WE ARE -->
  <section class="abbott-section">
    <div class="container">
      <div class="abbott-split">
        <div class="abbott-illustration" style="position: relative;">
          <img src="https://abbothealthcare.vinecork.com/public/assets/fronted_img/strategic-home.png" alt="Strategic Immigration Advisory">
          
        </div>

        <div>
          <span class="abbott-kicker">WHO WE ARE</span>
          <h2>Strategic Immigration Advisory</h2>
          <p class="lead" style="color: #061a2b;">Part of The NO17 Group, we provide specialized compliance and legal expertise to ensure your business growth in the UK market.</p>
          <p class="lead" style="margin-top: 15px;color: #061a2b;">We don't just process applications; we build strategic pathways for talent acquisition.</p>

          <div class="abbott-feature-list">
            <div class="abbott-feature">
              <i class="fas fa-scale-balanced"></i>
              <div>
                <h5>Legal Expertise</h5>
                <p>Guidance directly from former Ministry officials ensuring 100% compliance.</p>
              </div>
            </div>
            <div class="abbott-feature">
              <i class="fas fa-clipboard-check"></i>
              <div>
                <h5>Compliance Assurance</h5>
                <p>Full audit preparation, mock inspections, and ongoing license management.</p>
              </div>
            </div>
            <div class="abbott-feature">
              <i class="fas fa-chart-line"></i>
              <div>
                <h5>Business Growth</h5>
                <p>Scalable solutions for expanding teams across borders.</p>
              </div>
            </div>
          </div>

          <div style="margin-top: 25px;">
            <a class="abbott-link" href="<?php echo e(route('about.us')); ?>">LEARN MORE ABOUT US <span aria-hidden="true">→</span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- LEADERSHIP -->
  <section class="abbott-section abbott-leadership-section">
    <div class="container">
      <div class="abbott-leader">
        <div class="abbott-portrait">
          <img
            src="https://abbothealthcare.vinecork.com/public/assets/fronted_img/baljinder-Image.jpg"
            alt="Baljinder Singh Rathour">
          <div class="abbott-portrait-overlay">
            <div class="abbott-portrait-name">Baljinder Singh Rathour</div>
            <div class="abbott-portrait-title">Head of Legal & Compliance</div>
          </div>
          <div class="abbott-portrait-info">
            <div class="abbott-portrait-info-row">
              <div class="abbott-portrait-info-left">
                <svg class="abbott-portrait-info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" fill="#C9A961" stroke="#C9A961"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6" stroke="#fff"></path>
                </svg>
                <span class="abbott-portrait-info-text">Former Ministry of Home Affairs Official (38+ Years)</span>
              </div>
              <a href="#" class="abbott-portrait-read-more-btn">Read More</a>
            </div>
          </div>
        </div>

        <div style="margin-top: 0; padding-top: 0;">
          <span class="abbott-kicker" style="margin-bottom: 10px;">LEADERSHIP</span>
          <h2>Guided by Experience</h2>
          <p class="lead" style="color: #333;">Navigating the complexities of UK immigration requires more than just legal knowledge; it requires strategic foresight derived from decades of public service.</p>

          <h3 class="abbott-ecosystem-heading">The NO17 Group Ecosystem</h3>
          <p class="abbott-ecosystem-desc">Comprehensive support across recruitment, HR, and legal sectors.</p>

          <div class="abbott-cards">
            <div class="abbott-card">
              <div class="abbott-card-top">
                <div class="abbott-icon-wrapper">
                  <div class="abbott-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v7m0-7l-6.16-3.422a12.083 12.083 0 00-.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 006.824-2.998 12.078 12.078 0 00-.665-6.479L12 14z"></path>
                    </svg>
                  </div>
                </div>
                <div>
                  <h4>LIIE</h4>
                  <small>London Institute of International Education. Training & Certifications.</small>
                </div>
              </div>
            </div>
            <div class="abbott-card">
              <div class="abbott-card-top">
                <div class="abbott-icon-wrapper">
                  <div class="abbott-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                  </div>
                </div>
                <div>
                  <h4>Signature Jobs</h4>
                  <small>Premium recruitment connecting skilled talent with sponsored roles.</small>
                </div>
              </div>
            </div>
            <div class="abbott-card">
              <div class="abbott-card-top">
                <div class="abbott-icon-wrapper">
                  <div class="abbott-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                  </div>
                </div>
                <div>
                  <h4>SponsorHR</h4>
                  <small>Dedicated HR management for sponsor licence holders.</small>
                </div>
              </div>
            </div>
            <div class="abbott-card">
              <div class="abbott-card-top">
                <div class="abbott-icon-wrapper">
                  <div class="abbott-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                  </div>
                </div>
                <div>
                  <h4>Property Services</h4>
                  <small>Relocation and property management for international staff.</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SERVICES -->
  <section class="abbott-section" style="background: #F8FAFB;">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end flex-wrap" style="gap: 12px;">
        <div>
          <span class="abbott-kicker" style="color:#C9A961;">Our expertise</span>
          <h2>Specialized Services</h2>
        </div>
      </div>

      <div class="abbott-cards">
        <div class="abbott-card2">
          <div class="abbott-card-top">
            <div class="abbott-icon-wrapper">
              <div class="abbott-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
              </div>
            </div>
            <h4>Sponsor Licence Application</h4>
          </div>
          <p>We provide complete end-to-end application support, including eligibility assessment, documentation preparation, HR compliance structuring, mock interviews, application submission and post-licence compliance support.</p>
          <a class="abbott-link" href="<?php echo e(route('sponsor.licence.requirements')); ?>">Learn more <span aria-hidden="true">→</span></a>
        </div>

        <div class="abbott-card2">
          <div class="abbott-card-top">
            <div class="abbott-icon-wrapper">
              <div class="abbott-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
              </div>
            </div>
            <h4>Skilled Worker Sponsorship</h4>
          </div>
          <p>From Certificate of Sponsorship (CoS) allocation to Defined/Undefined CoS and salary thresholds, we guide you through eligibility and visa application delivery.</p>
          <a class="abbott-link" href="<?php echo e(route('sponsor.licence.requirements')); ?>">Learn more <span aria-hidden="true">→</span></a>
        </div>
      </div>
    </div>
  </section>

  <!-- WHY CHOOSE US + FORM -->
  <section class="abbott-section abbott-why">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <span class="abbott-kicker">WHY CHOOSE US</span>
          <h2>Built on Integrity,<br>Defined by Results.</h2>
          <p class="lead">
            We bridge the gap between complex immigration policy and your business objectives. Our approach is not just about paperwork; it's about securing your workforce future.
          </p>
          <ul class="abbott-checks">
            <li><span class="abbott-check">✓</span> 99.8% Success Rate on First Applications</li>
            <li><span class="abbott-check">✓</span> Direct Access to Senior Consultants</li>
            <li><span class="abbott-check">✓</span> Flat Fee Structure - No Hidden Costs</li>
          </ul>
        </div>

        <div class="col-lg-6">
          <div class="abbott-form-card">
            <h4>Schedule a Discovery Call</h4>
            <form method="POST" action="<?php echo e(route('lead.home.store')); ?>">
              <?php echo csrf_field(); ?>
              <?php if(session('success')): ?>
                <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 15px; border: 1px solid #c3e6cb;">
                  <?php echo e(session('success')); ?>

                </div>
              <?php endif; ?>
              <div class="abbott-form-grid">
                <input class="abbott-field" name="first_name" placeholder="First Name" required>
                <input class="abbott-field" name="last_name" placeholder="Last Name">
                <input class="abbott-field full" type="email" name="email" placeholder="Business Email" required>
                <input class="abbott-field full" name="company_name" placeholder="Company Name">
                <select class="abbott-field full" name="interest" aria-label="Interested in">
                  <option value="">Interested in Sponsor Licence</option>
                  <option value="Sponsor Licence">Sponsor Licence</option>
                  <option value="Skilled Worker Sponsorship">Skilled Worker Sponsorship</option>
                  <option value="Compliance Audit Support">Compliance Audit Support</option>
                  <option value="Other">Other</option>
                </select>
                <button class="abbott-form-submit full" type="submit">Request Consultation</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/frontend/index.blade.php ENDPATH**/ ?>