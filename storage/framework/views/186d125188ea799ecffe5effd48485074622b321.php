<?php
$meta_title = 'About Us - Sponsor License';
$meta_description = "We are a premium UK immigration consultancy dedicated to helping businesses navigate sponsor license requirements. Driving growth, stability, and long-term success.";
$meta_keywords = "About Sponsor License, UK immigration consultancy, sponsor license services, business immigration";
?>

<?php $__env->startSection('meta_title'); ?><?php echo e($meta_title); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_description'); ?><?php echo e($meta_description); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_keywords'); ?><?php echo e($meta_keywords); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<main class="abbott-about">
  <style>
    :root{
      --abbott-bg: #061a2b;
      --abbott-bg-2: #0b2a44;
      --abbott-card: #ffffff;
      --abbott-muted: rgba(255,255,255,.72);
      --abbott-text: #0b1220;
      --abbott-border: rgba(255,255,255,.14);
      --abbott-accent: #e9c46a;
      --abbott-accent-2: #C9A961;
      --abbott-shadow: 0 18px 50px rgba(0,0,0,.20);
    }

    .abbott-about{ 
      background:#fff; 
      color: var(--abbott-text);
      display: block !important;
      visibility: visible !important;
      opacity: 1 !important;
      min-height: 100vh;
    }
    
    /* PREVENT BLUE LINK COLORS */
    .abbott-about a:hover {
      color: #C9A961 !important;
    }
    .abbott-about a:visited {
      color: inherit;
    }
    .abbott-about a:active {
      color: #C9A961 !important;
    }

    /* KICKER */
    .abbott-kicker{
      display: block;
      font-size: 12px;
      letter-spacing: 2px;
      text-transform: uppercase;
      font-weight: 700;
      color: #C9A961;
      margin-bottom: 15px;
    }

    /* SECTION SPACING */
    .abbott-section{
      padding: 30px 0;
    }

    /* HERO */
    .abbott-hero{
      position: relative;
      overflow: hidden;
      height: auto;
      min-height: 280px;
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
      padding: 2.5rem 1rem 1.5rem;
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
      font-size: 64px;
      line-height: 1.1;
      margin: 0;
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
    .abbott-hero-stats .abbott-stat{
      padding: 0;
      border-radius: 0;
      background: transparent;
      border: none;
      text-align: left;
    }
    .abbott-hero-stats .abbott-stat strong{
      display: block;
      font-size: 36px;
      font-weight: 700;
      letter-spacing: 0;
      color: #fff;
      line-height: 1;
      margin-bottom: 8px;
    }
    .abbott-hero-stats .abbott-stat span{
      display: block;
      color: #d1d5db;
      font-size: 14px;
      margin-top: 0;
      font-weight: 400;
      line-height: 1.4;
    }

    /* WHO WE ARE / SPLIT SECTION */
    .abbott-split{
      display:grid;
      grid-template-columns: 1.1fr .9fr;
      gap: 34px;
      align-items:center;
    }
    @media (max-width: 992px){
      .abbott-split{ grid-template-columns: 1fr; }
    }
    .abbott-illustration img{
      width: 100%;
      height: auto;
      display: block;
      border-radius: 12px;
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

    /* OUR STORY SECTION */
    .abbott-story{
      background: #fff;
    }
    .abbott-story-content{
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: center;
    }
    @media (max-width: 992px){
      .abbott-story-content{
        grid-template-columns: 1fr;
        gap: 40px;
      }
    }
    .abbott-story-text h2{
      font-size: clamp(32px, 4vw, 48px);
      font-weight: 700;
      line-height: 1.2;
      margin: 0 0 20px;
      color: #061a2b;
    }
    .abbott-story-text .lead{
      font-size: 18px;
      line-height: 1.7;
      color: #333;
      margin-bottom: 35px;
    }
    .abbott-story-grid{
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }
    @media (max-width: 992px){
      .abbott-story-grid{
        grid-template-columns: repeat(2, 1fr);
      }
    }
    @media (max-width: 576px){
      .abbott-story-grid{
        grid-template-columns: 1fr;
      }
    }
    .abbott-story-card{
      padding: 20px;
      border-radius: 12px;
      background: #f8f9fa;
      border: 1px solid rgba(15,23,42,.08);
      transition: all 0.3s ease;
    }
    .abbott-story-card:hover{
      transform: translateY(-4px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .abbott-story-card-inner{
      display: flex;
      gap: 15px;
      align-items: flex-start;
    }
    .abbott-story-icon{
      width: 50px;
      height: 50px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #e3f2fd;
      color: #061a2b;
      font-size: 22px;
      flex-shrink: 0;
    }
    .abbott-story-card h4{
      font-size: 16px;
      font-weight: 700;
      margin: 0;
      color: #061a2b;
      line-height: 1.4;
    }
    .abbott-story-card p{
      font-size: 14px;
      color: #555;
      margin: 0;
      line-height: 1.5;
    }
    .abbott-story-img{
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    }
    .abbott-story-img img{
      width: 100%;
      height: auto;
      display: block;
    }

    /* MISSION SECTION */
    .abbott-mission{
      background: #fff;
    }
    .abbott-mission-header{
      text-align: center;
      max-width: 800px;
      margin: 0 auto 60px;
    }
    .abbott-mission-header h2{
      font-size: clamp(32px, 4vw, 42px);
      font-weight: 700;
      line-height: 1.2;
      margin: 0 0 20px;
      color: #061a2b;
    }
    .abbott-mission-header .lead{
      font-size: 18px;
      line-height: 1.7;
      color: #555;
    }

    /* STATS SECTION */
    .abbott-stats{
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 30px;
      margin: 50px 0;
    }
    @media (max-width: 992px){
      .abbott-stats{
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
      }
    }
    @media (max-width: 576px){
      .abbott-stats{
        grid-template-columns: 1fr;
      }
    }
    .abbott-stat{
      text-align: center;
      padding: 30px 20px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
    }
    .abbott-stat:hover{
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    }
    .abbott-stat-number{
      display: block;
      font-size: 42px;
      font-weight: 700;
      color: #C9A961;
      margin-bottom: 10px;
      line-height: 1;
    }
    .abbott-stat-label{
      display: block;
      font-size: 13px;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: #666;
      font-weight: 600;
    }

    /* VALUES SECTION */
    .abbott-values-header{
      text-align: center;
      max-width: 700px;
      margin: 0 auto 50px;
    }
    .abbott-values-header h2{
      font-size: clamp(32px, 4vw, 42px);
      font-weight: 700;
      line-height: 1.2;
      margin: 0 0 15px;
      color: #061a2b;
    }
    .abbott-values-grid{
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 25px;
      max-width: 1100px;
      margin: 0 auto;
    }
    @media (max-width: 992px){
      .abbott-values-grid{
        grid-template-columns: repeat(2, 1fr);
      }
    }
    @media (max-width: 576px){
      .abbott-values-grid{
        grid-template-columns: 1fr;
      }
    }
    .abbott-value-card{
      text-align: center;
      padding: 35px 25px;
      background: #fff;
      border-radius: 12px;
      border: 1px solid rgba(15,23,42,.08);
      transition: all 0.3s ease;
    }
    .abbott-value-card:hover{
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(0,0,0,0.1);
      border-color: #C9A961;
    }
    .abbott-value-icon{
      width: 70px;
      height: 70px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #e3f2fd;
      color: #061a2b;
      font-size: 32px;
      margin: 0 auto 20px;
    }
    .abbott-value-card h4{
      font-size: 20px;
      font-weight: 700;
      margin: 0 0 12px;
      color: #061a2b;
    }
    .abbott-value-card p{
      font-size: 14px;
      color: #555;
      line-height: 1.6;
      margin: 0;
    }

    /* HERO BANNER SECTION */
    .abbott-hero-banner{
      position: relative;
      overflow: hidden;
      min-height: 500px;
      background: url('https://abbothealthcare.vinecork.com/public/assets/fronted_img/about_us _home.png') center/cover no-repeat;
      background-position: center;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .abbott-hero-banner::before{
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(6, 26, 43, 0.75);
      pointer-events: none;
      z-index: 0;
    }
    .abbott-hero-banner-content{
      position: relative;
      z-index: 1;
      text-align: center;
      max-width: 800px;
      padding: 60px 20px;
    }
    .abbott-hero-banner h2{
      font-size: clamp(36px, 5vw, 56px);
      font-weight: 700;
      line-height: 1.2;
      margin: 0 0 20px;
      color: #fff;
      font-family: Georgia, 'Times New Roman', serif;
      font-style: italic;
    }
    .abbott-hero-banner p{
      font-size: 18px;
      line-height: 1.6;
      color: rgba(255,255,255,0.95);
      margin: 0 0 30px;
    }
    .abbott-hero-btn{
      display: inline-block;
      padding: 14px 32px;
      background: #fff;
      color: #061a2b !important;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 16px;
      transition: all 0.3s ease;
    }
    .abbott-hero-btn:hover{
      background: #fff;
      color: #C9A961 !important;
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }
    .abbott-hero-btn:visited, 
    .abbott-hero-btn:active,
    .abbott-hero-btn:focus{
      color: #061a2b !important;
    }
    .abbott-icon-wrapper{
      width: 56px;
      height: 56px;
      border-radius: 50%;
      display:flex;
      align-items:center;
      justify-content:center;
      background: #e5e7eb;
      box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.1);
      flex-shrink: 0;
    }
    .abbott-icon{
      width: 32px;
      height: 32px;
      border-radius: 6px;
      display:flex;
      align-items:center;
      justify-content:center;
      background: transparent;
      color: #061a2b;
      flex-shrink: 0;
    }
    .abbott-icon svg{
      width: 20px;
      height: 20px;
      stroke: #061a2b;
      stroke-width: 2;
      fill: none;
    }

    /* LEADER SECTION */
    .abbott-leader{
      display:grid;
      grid-template-columns: .9fr 1.1fr;
      gap: 40px;
      align-items:flex-start;
    }
    @media (max-width: 992px){
      .abbott-leader{ grid-template-columns: 1fr; gap: 15px; }
    }
    .abbott-portrait{
      border-radius: 12px;
      padding: 0;
      overflow: hidden;
      position: relative;
      background: #fff;
    }
    .abbott-portrait img{
      width:100%;
      height: auto;
      display:block;
      object-fit: cover;
    }
    .abbott-portrait-overlay{
      position: relative;
      bottom: 0;
      left: 0;
      right: 0;
      /* background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 50%, transparent 100%); */
      padding: 28px 25px 22px;
      color: #fff;
      top: -7.5rem;
    }
    .abbott-portrait-name{
      font-size: 28px;
      font-weight: 700;
      color: #fff;
      margin: 0 0 4px;
      line-height: 1.2;
    }
    .abbott-portrait-title{
      font-size: 18px;
      font-weight: 600;
      color: #C9A961;
      margin: 0;
      line-height: 1.3;
    }
    .abbott-portrait-info{
      padding: 0 20px;
      background: #fff;
      border-top: 1px solid rgba(15,23,42,.08);
      position: relative;
      top: -7.5rem;
    }
    .abbott-portrait-info-row{
      /* display: flex; */
      align-items: center;
      justify-content: space-between;
      gap: 15px;
      margin-bottom: 10px;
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
    @media (max-width: 992px){
      .abbott-cards{ grid-template-columns: 1fr; }
    }
    .abbott-card{
      border-radius: 8px;
      padding: 25px;
      background: #f3f7ff;
      border: 1px solid rgb(2 32 59 / 8%);
      box-shadow: none;
    }
    .abbott-card-top{
      display: flex;
      gap: 15px;
      align-items: flex-start;
      margin-bottom: 0;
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
    .abbott-section p.lead{
      color: #333;
      line-height: 1.7;
      margin: 0 0 15px;
      max-width: 70ch;
      font-size: 16px;
    }
    .abbott-section h2{
      font-size: clamp(32px, 4vw, 42px);
      font-weight: 700;
      letter-spacing:-.02em;
      color: #061a2b;
      line-height: 1.2;
      margin: 0 0 20px;
    }

    /* FAQ SECTION */
    .abbott-faq{
      background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
      padding: 80px 0;
    }
    .abbott-faq-header{
      text-align: center;
      max-width: 800px;
      margin: 0 auto 60px;
    }
    .abbott-faq-header h2{
      font-size: clamp(32px, 4vw, 42px);
      font-weight: 700;
      line-height: 1.2;
      margin: 0 0 15px;
      color: #061a2b;
      font-family: Georgia, 'Times New Roman', serif;
      font-style: italic;
    }
    .abbott-faq-list{
      max-width: 900px;
      margin: 0 auto;
      list-style: none;
      padding: 0;
    }
    .abbott-faq-item{
      background: #fff;
      border-radius: 10px;
      margin-bottom: 16px;
      border: 1px solid #e5e7eb;
      overflow: hidden;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
      transition: all 0.3s ease;
    }
    .abbott-faq-item:hover{
      border-color: #C9A961;
      box-shadow: 0 2px 8px rgba(201,169,97,0.1);
    }
    .abbott-faq-item-open{
      border-color: #C9A961;
      border-width: 1px;
      box-shadow: 0 2px 8px rgba(201,169,97,0.12);
      background: #fefbf5;
    }
    .abbott-faq-toggle{
      width: 100%;
      padding: 20px 24px;
      background: transparent;
      border: none;
      outline: none !important;
      text-align: left;
      font-size: 17px;
      font-weight: 600;
      color: #061a2b;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: all 0.3s ease;
      position: relative;
    }
    .abbott-faq-toggle:focus,
    .abbott-faq-toggle:active{
      outline: none !important;
      box-shadow: none !important;
    }
    .abbott-faq-toggle:hover{
      background: #fafafa;
    }
    .abbott-faq-item-open .abbott-faq-toggle{
      background: transparent;
      color: #061a2b;
      padding-bottom: 16px;
    }
    .abbott-faq-toggle svg{
      width: 20px;
      height: 20px;
      transition: transform 0.3s ease;
      flex-shrink: 0;
      margin-left: 15px;
      color: #C9A961;
      stroke-width: 2.5;
    }
    .abbott-faq-item-open .abbott-faq-toggle svg{
      transform: rotate(180deg);
      color: #C9A961;
    }
    .abbott-faq-content{
      padding: 0 24px 20px;
      color: #555;
      line-height: 1.7;
      font-size: 15px;
      display: none;
      animation: fadeIn 0.3s ease;
      background: transparent;
      border-top: 1px solid rgba(201,169,97,0.15);
      margin-top: 0;
      padding-top: 16px;
    }
    .abbott-faq-content p{
      margin: 0;
      color: #555;
      padding-top: 0;
    }
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    .abbott-faq-item-open .abbott-faq-content{
      display: block;
    }

    /* RESPONSIVE */
    @media (max-width: 1200px){
      .abbott-hero h1{ font-size: 56px; }
      .abbott-section h2{ font-size: clamp(28px, 3.5vw, 38px); }
      .abbott-story-text h2{ font-size: clamp(28px, 4vw, 42px); }
    }
    @media (max-width: 992px){
      .abbott-hero{ 
        height: auto;
        min-height: 250px;
        padding-top: 20px;
      }
      .abbott-hero > .container{ 
        padding: 80px 20px 20px;
        align-items: flex-start;
      }
      .abbott-hero h1{ font-size: 48px; }
      .abbott-hero p{ font-size: 17px; }
      .abbott-hero-stats .container{ grid-template-columns: repeat(2, minmax(0,1fr)); }
      .abbott-hero-stats .abbott-stat strong{ font-size: 32px; }
      .abbott-split{ grid-template-columns: 1fr; gap: 30px; }
      .abbott-story-content{ grid-template-columns: 1fr; gap: 40px; }
      .abbott-story-grid{ grid-template-columns: repeat(2, 1fr); }
      .abbott-stats{ grid-template-columns: repeat(2, 1fr); }
      .abbott-values-grid{ grid-template-columns: repeat(2, 1fr); }
      .abbott-leader{ grid-template-columns: 1fr; gap: 12px !important; }
      .abbott-cards{ grid-template-columns: 1fr; }
      .abbott-section{ padding: 50px 0; }
      .abbott-leadership-section { padding-top: 0 !important; margin-top: -20px !important; }
      .abbott-section h2{ font-size: clamp(28px, 4vw, 36px); }
      .abbott-feature{ margin-bottom: 20px; }
      .abbott-portrait-info-row{ flex-direction: column; align-items: flex-start; margin-bottom: 10px; }
      .abbott-portrait-read-more-btn{ margin-top: 8px; }
      .abbott-portrait-overlay{ top: -8rem; padding: 25px 40px 18px; }
      .abbott-portrait-info{ top: -8rem; padding: 10px 20px; }
      .abbott-portrait { margin-bottom: 0 !important; height: 920px;}
      .abbott-leader > div:last-child { margin-top: 0 !important; padding-top: 0 !important; }
      .abbott-kicker { margin-bottom: 8px !important; }
    }
    @media (max-width: 768px){
      .container{ padding: 0 15px !important; }
      .abbott-hero{ 
        height: auto;
        min-height: 240px;
        padding-top: 20px;
      }
      .abbott-hero > .container{ 
        padding: 70px 20px 20px;
        align-items: flex-start;
      }
      .abbott-hero h1{ font-size: 36px; line-height: 1.1; }
      .abbott-hero p{ font-size: 16px; max-width: 100%; }
      .abbott-pill{ margin-top: 10px; margin-bottom: 15px; }
      .abbott-section{ padding: 40px 0; }
      .abbott-leadership-section { padding-top: 0 !important; margin-top: -25px !important; }
      .abbott-section h2{ font-size: clamp(24px, 5vw, 32px); }
      .abbott-kicker{ font-size: 11px; margin-bottom: 10px; }
      .abbott-split{ gap: 25px; }
      .abbott-feature{ margin-bottom: 18px; }
      .abbott-feature i{ width: 45px; height: 45px; font-size: 20px; }
      .abbott-feature h5{ font-size: 16px; }
      .abbott-feature p{ font-size: 13px; }
      .abbott-story-content{ gap: 30px; }
      .abbott-story-text h2{ font-size: clamp(24px, 5vw, 32px); }
      .abbott-story-text .lead{ font-size: 16px; }
      .abbott-story-grid{ grid-template-columns: 1fr; gap: 15px; }
      .abbott-story-card{ padding: 18px; }
      .abbott-story-icon{ width: 45px; height: 45px; font-size: 20px; }
      .abbott-story-card h4{ font-size: 15px; }
      .abbott-stats{ grid-template-columns: repeat(2, 1fr); gap: 20px; }
      .abbott-stat{ padding: 25px 15px; }
      .abbott-stat-number{ font-size: 36px; }
      .abbott-stat-label{ font-size: 12px; }
      .abbott-values-header{ margin-bottom: 40px; }
      .abbott-values-header h2{ font-size: clamp(24px, 5vw, 32px); }
      .abbott-values-grid{ grid-template-columns: repeat(2, 1fr); gap: 20px; }
      .abbott-value-card{ padding: 30px 20px; }
      .abbott-value-icon{ width: 60px; height: 60px; font-size: 28px; margin-bottom: 15px; }
      .abbott-value-card h4{ font-size: 18px; }
      .abbott-value-card p{ font-size: 13px; }
      .abbott-leader{ gap: 10px !important; }
      .abbott-portrait-info{ padding: 12px; }
      .abbott-portrait-info-text{ font-size: 13px; }
      .abbott-portrait-overlay{ padding: 18px 20px 12px; top: -5.5rem; }
      .abbott-portrait-name{ font-size: 24px; margin-bottom: 3px; }
      .abbott-portrait-title{ font-size: 16px; margin: 0; }
      .abbott-portrait-info{ top: -5.5rem; padding: 10px 20px; }
      .abbott-ecosystem-heading{ font-size: 18px; margin: 20px 0 0; }
      section[style*="padding-top: 10px"] { padding-top: 0 !important; margin-top: -15px !important; }
      .abbott-leader > div:last-child { margin-top: 0 !important; padding-top: 0 !important; }
      .abbott-portrait { margin-bottom: 0 !important; }
      .abbott-kicker { margin-bottom: 8px !important; }
      .abbott-card{ padding: 20px; }
      .abbott-card h4{ font-size: 16px; }
      .abbott-card small{ font-size: 13px; }
      .abbott-hero-banner{ min-height: 400px; }
      .abbott-hero-banner h2{ font-size: clamp(28px, 5vw, 42px); }
      .abbott-hero-banner p{ font-size: 16px; }
      .abbott-hero-btn{ padding: 12px 28px; font-size: 15px; }
      .abbott-faq{ padding: 50px 0; }
      .abbott-faq-header{ margin-bottom: 40px; }
      .abbott-faq-header h2{ font-size: clamp(24px, 5vw, 32px); }
      .abbott-faq-toggle{ padding: 18px 20px; font-size: 16px; }
      .abbott-faq-content{ padding: 0 20px 18px; font-size: 14px; }
    }
    @media (max-width: 576px){
      .abbott-hero{ 
        height: auto;
        min-height: 220px;
        padding-top: 20px;
      }
      .abbott-hero > .container{ 
        padding: 60px 15px 15px;
        align-items: flex-start;
      }
      .abbott-hero h1{ font-size: 32px; }
      .abbott-hero p{ font-size: 15px; margin: 20px 0 25px; }
      .abbott-pill{ padding: 8px 20px; font-size: 11px; margin-top: 10px; margin-bottom: 15px; }
      .abbott-btn{ padding: 12px 20px; font-size: 14px; }
      .abbott-hero-stats .container{ grid-template-columns: 1fr; gap: 12px; }
      .abbott-hero-stats .abbott-stat{ text-align: center; }
      .abbott-hero-stats .abbott-stat strong{ font-size: 32px; }
      .abbott-hero-stats .abbott-stat span{ font-size: 12px; }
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
      .abbott-story-content{ gap: 25px; }
      .abbott-story-text h2{ font-size: 24px; }
      .abbott-story-text .lead{ font-size: 15px; }
      .abbott-story-grid{ gap: 12px; }
      .abbott-story-card{ padding: 15px; }
      .abbott-story-card-inner{ gap: 12px; }
      .abbott-story-icon{ width: 40px; height: 40px; font-size: 18px; }
      .abbott-story-card h4{ font-size: 14px; }
      .abbott-stats{ grid-template-columns: 1fr; gap: 15px; }
      .abbott-stat{ padding: 20px 15px; }
      .abbott-stat-number{ font-size: 32px; }
      .abbott-stat-label{ font-size: 11px; }
      .abbott-values-header{ margin-bottom: 30px; }
      .abbott-values-header h2{ font-size: 24px; }
      .abbott-values-grid{ grid-template-columns: 1fr; gap: 15px; }
      .abbott-value-card{ padding: 25px 18px; }
      .abbott-value-icon{ width: 55px; height: 55px; font-size: 26px; margin-bottom: 12px; }
      .abbott-value-card h4{ font-size: 17px; }
      .abbott-value-card p{ font-size: 12px; }
      .abbott-leader{ gap: 5px !important; }
      .abbott-portrait{ border-radius: 8px; margin-bottom: 0 !important; max-height: 520px; min-height: 520px; }
      .abbott-portrait img{ height: auto; max-height: 400px; object-fit: cover; }
      .abbott-portrait-info{ padding: 10px 10px 6px 10px; top: -4.5rem; }
      .abbott-portrait-info-left{ padding: 0.3rem; gap: 8px; }
      .abbott-portrait-info-icon{ width: 18px; height: 18px; }
      .abbott-portrait-info-text{ font-size: 12px; }
      .abbott-portrait-read-more-btn{ padding: 8px 16px; font-size: 13px; margin-top: 6px; }
      .abbott-portrait-overlay{ padding: 16px 15px 10px; top: -4.5rem; }
      .abbott-portrait-name{ font-size: 20px; margin-bottom: 2px; }
      .abbott-portrait-title{ font-size: 14px; margin: 0; }
      .abbott-ecosystem-heading{ font-size: 16px; margin: 15px 0 0; }
      section[style*="padding-top: 10px"] { padding-top: 0 !important; margin-top: -20px !important; }
      .abbott-leader > div:last-child { margin-top: 0 !important; padding-top: 0 !important; }
      .abbott-kicker { margin-bottom: 6px !important; }
      .abbott-ecosystem-desc{ font-size: 13px; margin-bottom: 15px; }
      .abbott-card{ padding: 18px; border-radius: 6px; }
      .abbott-card-top{ gap: 12px; }
      .abbott-icon-wrapper{ width: 48px; height: 48px; }
      .abbott-icon{ width: 28px; height: 28px; }
      .abbott-icon svg{ width: 18px; height: 18px; }
      .abbott-card h4{ font-size: 15px; margin: 0 0 6px; }
      .abbott-card small{ font-size: 12px; }
      .abbott-hero-banner{ min-height: 350px; padding: 40px 0; }
      .abbott-hero-banner-content{ padding: 40px 15px; }
      .abbott-hero-banner h2{ font-size: 28px; }
      .abbott-hero-banner p{ font-size: 15px; }
      .abbott-hero-btn{ padding: 12px 24px; font-size: 14px; }
      .abbott-faq{ padding: 40px 0; }
      .abbott-faq-header{ margin-bottom: 30px; }
      .abbott-faq-header h2{ font-size: 24px; }
      .abbott-faq-toggle{ padding: 16px 18px; font-size: 15px; }
      .abbott-faq-content{ padding: 0 18px 16px; font-size: 13px; }
      .abbott-faq-toggle svg{ width: 18px; height: 18px; }
    }
  </style>

  <!-- HERO -->
  <section class="abbott-hero">
    <div class="container">
      <div>
        <div class="abbott-pill">ABOUT US</div>
        <h1>Strategic Immigration <span class="accent">Advisory Excellence</span></h1>
        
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
          <p class="lead">Part of The NO17 Group, we provide specialized compliance and legal expertise to ensure your business growth in the UK market.</p>
          <p class="lead" style="margin-top: 15px;">We don't just process applications; we build strategic pathways for talent acquisition.</p>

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

  <!-- MISSION & STATS SECTION -->
  <section class="abbott-section abbott-mission">
      
      
      <!-- VALUES SECTION -->
      <div class="abbott-values-header">
        <span class="abbott-kicker">OUR VALUES</span>
        <h2>The Principles That Guide Us</h2>
      </div>
      <div class="abbott-values-grid">
        <div class="abbott-value-card">
          <div class="abbott-value-icon">
            <i class="fas fa-gavel"></i>
          </div>
          <h4>Immigration Law</h4>
        </div>
        <div class="abbott-value-card">
          <div class="abbott-value-icon">
            <i class="fas fa-user-tie"></i>
                </div>
          <h4>Recruitment</h4>
            </div>
        <div class="abbott-value-card">
          <div class="abbott-value-icon">
            <i class="fas fa-clipboard-check"></i>
                </div>
          <h4>HR Compliance</h4>
            </div>
        <div class="abbott-value-card">
          <div class="abbott-value-icon">
            <i class="fas fa-graduation-cap"></i>
                </div>
          <h4>Education & Training</h4>
            </div>
        <div class="abbott-value-card">
          <div class="abbott-value-icon">
            <i class="fas fa-shield-alt"></i>
                </div>
          <h4>Security & Risk Management</h4>
            </div>
        <div class="abbott-value-card">
          <div class="abbott-value-icon">
            <i class="fas fa-building"></i>
                </div>
          <h4>Business Structuring Support</h4>
            </div>
        </div>
      </div>
      <section class="abbott-section abbott-leadership-section">
        <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
          <div class="abbott-leader" style="gap: 40px;">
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
              <p class="lead">Navigating the complexities of UK immigration requires more than just legal knowledge; it requires strategic foresight derived from decades of public service.</p>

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
</section>

  <!-- HERO BANNER SECTION -->
  <!-- <section class="abbott-hero-banner">
    <div class="abbott-hero-banner-content">
      <h2>Let's Grow Your Care Business</h2>
      <p>Schedule your free 30-minute strategy session with a senior consultant today.</p>
      <a href="<?php echo e(route('contact.us')); ?>" class="abbott-hero-btn">Book Your Growth Consultation</a>
    </div>
  </section> -->

  <!-- FAQ SECTION -->
  <!-- <section class="abbott-faq">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <div class="abbott-faq-header">
        <h2>Frequently Asked Questions</h2>
      </div>
      <ul class="abbott-faq-list">
        <li class="abbott-faq-item">
          <button class="abbott-faq-toggle" data-faq-toggle aria-expanded="false">
            <span>What size of care businesses do you work with?</span>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div class="abbott-faq-content">
            <p>We work with care businesses of all sizes, from small startups to large enterprises. Our services are tailored to meet the specific needs of each client, regardless of their size or industry.</p>
          </div>
        </li>
        <li class="abbott-faq-item">
          <button class="abbott-faq-toggle" data-faq-toggle aria-expanded="false">
            <span>Do you guarantee contract wins?</span>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div class="abbott-faq-content">
            <p>While we cannot guarantee contract wins, our proven track record and strategic approach significantly increase your chances of success. We work closely with you to develop winning proposals and strategies.</p>
          </div>
        </li>
        <li class="abbott-faq-item">
          <button class="abbott-faq-toggle" data-faq-toggle aria-expanded="false">
            <span>How long does the sponsor license process take?</span>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div class="abbott-faq-content">
            <p>The sponsor license application process typically takes 8-12 weeks from submission, depending on the complexity of your case and Home Office processing times. We guide you through every step to ensure a smooth process.</p>
          </div>
        </li>
        <li class="abbott-faq-item">
          <button class="abbott-faq-toggle" data-faq-toggle aria-expanded="false">
            <span>What support do you provide after license approval?</span>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div class="abbott-faq-content">
            <p>We provide ongoing compliance support, including HR management, record-keeping, reporting obligations, and renewal assistance. Our team ensures you maintain full compliance throughout your license period.</p>
          </div>
        </li>
      </ul>
    </div>
  </section> -->

</main>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var triggers = document.querySelectorAll('[data-faq-toggle]');
  var items = document.querySelectorAll('.abbott-faq-item');
  triggers.forEach(function(btn) {
    btn.addEventListener('click', function() {
      var item = this.closest('.abbott-faq-item');
      var content = item.querySelector('.abbott-faq-content');
      var isOpen = this.getAttribute('aria-expanded') === 'true';
      
      // Close all items
      items.forEach(function(faqItem) {
        var toggle = faqItem.querySelector('[data-faq-toggle]');
        var contentEl = faqItem.querySelector('.abbott-faq-content');
        if (toggle && contentEl) {
          toggle.setAttribute('aria-expanded', 'false');
          faqItem.classList.remove('abbott-faq-item-open');
        }
      });
      
      // Toggle current item
      if (!isOpen) {
        this.setAttribute('aria-expanded', 'true');
        item.classList.add('abbott-faq-item-open');
      }
    });
  });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/frontend/about.blade.php ENDPATH**/ ?>