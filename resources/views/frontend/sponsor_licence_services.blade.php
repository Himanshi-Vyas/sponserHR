@extends('frontend.layouts.app')

<?php
$meta_title = 'Sponsor Licence Services - Sponsor License';
$meta_description = "Complete sponsor licence application support, skilled worker sponsorship, and compliance services. Expert guidance for UK businesses.";
$meta_keywords = "Sponsor Licence, UK Sponsor Licence, Skilled Worker Sponsorship, CoS allocation, Sponsor Licence Application";
?>

@section('meta_title'){{ $meta_title }}@stop
@section('meta_description'){{ $meta_description }}@stop
@section('meta_keywords'){{ $meta_keywords }}@stop

@section('content')
@php
  $siteName = function_exists('get_setting') ? (get_setting('site_name') ?? 'Sponsor License') : 'Sponsor License';
@endphp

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
      padding: 80px 1rem 1rem;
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
      font-size: 19px;
      line-height: 1.8;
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
      font-size: 17px;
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
      font-size: 16px;
      color: #061a2b;
      line-height: 1.7;
      font-weight: 500;
    }

    /* WHY SECTION */
    .abbott-why-section{
      background: var(--abbott-white);
    }
    .abbott-why-header{
      text-align: center;
      max-width: 1000px;
      margin: 0 auto 60px;
    }
    .abbott-why-header h2{
      font-size: clamp(36px, 5vw, 52px);
      color: #061a2b;
    }
    .abbott-why-content{
      max-width: 1100px;
      margin: 0 auto;
    }
    .abbott-why-subsection{
      margin-bottom: 25px;
      background: #fafbfc;
      border-radius: 16px;
      border: 2px solid rgba(6,26,43,0.08);
      overflow: hidden;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .abbott-why-subsection:last-child{
      margin-bottom: 0;
    }
    .abbott-why-subsection:hover{
      border-color: rgba(201,169,97,0.3);
      box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    }
    .abbott-why-subsection.active{
      border-color: #C9A961;
      box-shadow: 0 8px 24px rgba(201,169,97,0.2);
      background: #fff;
    }
    .abbott-why-subsection-header{
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 25px 40px;
      cursor: pointer;
      transition: all 0.3s ease;
      background: #fff;
      border-bottom: 1px solid rgba(6,26,43,0.08);
    }
    .abbott-why-subsection-header:hover{
      background: #f8f9fa;
    }
    .abbott-why-subsection.active .abbott-why-subsection-header{
      background: linear-gradient(135deg, #fefbf5 0%, #fff 100%);
      border-bottom-color: #C9A961;
    }
    .abbott-why-subsection h3{
      margin: 0;
      padding: 0;
      border: none;
      color: #061a2b;
      font-size: clamp(24px, 3vw, 28px);
      font-weight: 700;
      flex: 1;
    }
    .abbott-why-toggle-icon{
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #C9A961;
      color: #061a2b;
      font-size: 28px;
      font-weight: 300;
      line-height: 1;
      flex-shrink: 0;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      margin-left: 20px;
      box-shadow: 0 2px 8px rgba(201,169,97,0.3);
      user-select: none;
    }
    .abbott-why-subsection-header:hover .abbott-why-toggle-icon{
      background: #b8944f;
      transform: scale(1.1);
      box-shadow: 0 4px 12px rgba(201,169,97,0.4);
    }
    .abbott-why-subsection.active .abbott-why-toggle-icon{
      background: #061a2b;
      color: #C9A961;
      transform: rotate(180deg) scale(1.05);
      box-shadow: 0 4px 16px rgba(6,26,43,0.3);
    }
    .abbott-why-subsection-content{
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1), padding 0.5s ease, opacity 0.3s ease;
      padding: 0 40px;
      opacity: 0;
    }
    .abbott-why-subsection.active .abbott-why-subsection-content{
      max-height: 5000px;
      padding: 30px 40px;
      opacity: 1;
    }
    .abbott-why-subsection p{
      font-size: 17px;
      line-height: 1.8;
      color: #444;
      margin-bottom: 20px;
    }
    .abbott-why-subsection p strong{
      color: #061a2b;
      font-weight: 700;
    }
    .abbott-why-list{
      list-style: none;
      padding: 0;
      margin: 25px 0;
    }
    .abbott-why-list li{
      display: flex;
      gap: 15px;
      align-items: flex-start;
      padding: 14px 0;
      font-size: 17px;
      line-height: 1.8;
      color: #444;
    }
    .abbott-why-list li::before{
      content: "•";
      color: #C9A961;
      font-size: 28px;
      font-weight: bold;
      line-height: 1;
      margin-top: 2px;
      flex-shrink: 0;
    }
    .abbott-benefits-grid{
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 25px;
      margin: 40px 0;
    }
    @media (max-width: 768px){
      .abbott-benefits-grid{
        grid-template-columns: 1fr;
      }
    }
    .abbott-benefit-item{
      display: flex;
      gap: 18px;
      align-items: flex-start;
      padding: 28px;
      background: #fff;
      border-radius: 14px;
      border-left: 5px solid #C9A961;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
    }
    .abbott-benefit-item:hover{
      transform: translateY(-4px);
      box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
    .abbott-benefit-icon{
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: #C9A961;
      color: #061a2b;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 16px;
      flex-shrink: 0;
      margin-top: 2px;
      box-shadow: 0 2px 8px rgba(201, 169, 97, 0.3);
    }
    .abbott-benefit-text{
      flex: 1;
    }
    .abbott-benefit-text strong{
      display: block;
      font-size: 19px;
      font-weight: 700;
      color: #061a2b;
      margin-bottom: 8px;
    }
    .abbott-benefit-text span{
      font-size: 16px;
      color: #555;
      line-height: 1.7;
    }
    .abbott-compliance-box{
      background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
      border-left: 5px solid #C9A961;
      padding: 35px;
      border-radius: 14px;
      margin: 35px 0;
      box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    }
    .abbott-compliance-box h4{
      margin-bottom: 20px;
      color: #061a2b;
      font-size: 22px;
    }
    .abbott-compliance-box ul{
      list-style: none;
      padding: 0;
      margin: 20px 0;
    }
    .abbott-compliance-box ul li{
      display: flex;
      gap: 15px;
      align-items: flex-start;
      padding: 12px 0;
      font-size: 16px;
      color: #444;
      line-height: 1.7;
    }
    .abbott-compliance-box ul li::before{
      content: "•";
      color: #C9A961;
      font-size: 24px;
      font-weight: bold;
      flex-shrink: 0;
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
      .abbott-application-list{ grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 991px){
      .container{ padding: 0 15px !important; }
      .abbott-hero{ 
        height: auto;
        min-height: 400px;
        padding-top: 20px;
      }
      .abbott-hero > .container{ 
        padding: 100px 20px 20px;
        align-items: flex-start;
      }
      .abbott-hero h1{ font-size: 42px; }
      .abbott-hero p{ font-size: 17px; }
      .abbott-application-list,
      .abbott-skilled-list,
      .abbott-benefits-grid{ 
        grid-template-columns: 1fr; 
        gap: 20px;
      }
      .abbott-section{ padding: 50px 0; }
      .abbott-section h2{ font-size: clamp(28px, 4vw, 36px); }
      .abbott-section h3{ font-size: clamp(24px, 4vw, 30px); }
      .abbott-application-item{ padding: 24px; }
      .abbott-application-number{ width: 44px; height: 44px; font-size: 18px; }
      .abbott-application-text{ font-size: 16px; }
      .abbott-skilled-item{ padding: 20px 22px; }
      .abbott-skilled-text{ font-size: 15px; }
      .abbott-why-subsection{ margin-bottom: 20px; }
      .abbott-why-subsection-header{ padding: 22px 35px; }
      .abbott-why-subsection h3{ font-size: clamp(22px, 4vw, 26px); }
      .abbott-why-subsection-content{ padding: 0 35px; }
      .abbott-why-subsection.active .abbott-why-subsection-content{ padding: 25px 35px; }
      .abbott-why-toggle-icon{ width: 36px; height: 36px; font-size: 22px; margin-left: 15px; }
      .abbott-why-subsection p{ font-size: 16px; }
      .abbott-why-list li{ font-size: 16px; }
      .abbott-benefit-item{ padding: 24px; }
      .abbott-benefit-text strong{ font-size: 18px; }
      .abbott-benefit-text span{ font-size: 15px; }
      .abbott-compliance-box{ padding: 30px; }
      .abbott-compliance-box h4{ font-size: 20px; }
      .abbott-compliance-box ul li{ font-size: 15px; }
    }
    @media (max-width: 768px){
      .abbott-hero{ 
        height: auto;
        min-height: 380px;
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
      .abbott-application-intro{ font-size: 17px; margin-bottom: 40px; }
      .abbott-application-item{ padding: 22px; gap: 16px; }
      .abbott-application-number{ width: 42px; height: 42px; font-size: 17px; }
      .abbott-application-text{ font-size: 15px; }
      .abbott-skilled-item{ padding: 18px 20px; }
      .abbott-skilled-text{ font-size: 14px; }
      .abbott-why-header h2{ font-size: clamp(28px, 5vw, 36px); }
      .abbott-why-subsection{ margin-bottom: 18px; }
      .abbott-why-subsection-header{ padding: 20px 30px; }
      .abbott-why-subsection h3{ font-size: 20px; }
      .abbott-why-subsection-content{ padding: 0 30px; }
      .abbott-why-subsection.active .abbott-why-subsection-content{ padding: 22px 30px; }
      .abbott-why-toggle-icon{ width: 34px; height: 34px; font-size: 20px; margin-left: 12px; }
      .abbott-why-subsection p{ font-size: 15px; }
      .abbott-why-list li{ font-size: 15px; padding: 12px 0; }
      .abbott-benefit-item{ padding: 22px; gap: 15px; }
      .abbott-benefit-icon{ width: 30px; height: 30px; font-size: 15px; }
      .abbott-benefit-text strong{ font-size: 17px; }
      .abbott-benefit-text span{ font-size: 14px; }
      .abbott-compliance-box{ padding: 28px; }
      .abbott-compliance-box h4{ font-size: 19px; margin-bottom: 18px; }
      .abbott-compliance-box ul li{ font-size: 14px; padding: 10px 0; }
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
      .abbott-section h4{ font-size: 19px; }
      .abbott-kicker{ font-size: 12px; letter-spacing: 1.5px; }
      .abbott-section p.lead{ font-size: 15px; }
      .abbott-application-intro{ font-size: 16px; margin-bottom: 30px; }
      .abbott-application-item{ padding: 18px; gap: 14px; border-radius: 12px; }
      .abbott-application-number{ width: 40px; height: 40px; font-size: 16px; }
      .abbott-application-text{ font-size: 14px; }
      .abbott-skilled-item{ padding: 16px 18px; }
      .abbott-skilled-text{ font-size: 13px; }
      .abbott-why-header{ margin-bottom: 40px; }
      .abbott-why-header h2{ font-size: 28px; }
      .abbott-why-subsection{ margin-bottom: 15px; border-radius: 12px; }
      .abbott-why-subsection-header{ padding: 18px 25px; }
      .abbott-why-subsection h3{ font-size: 18px; }
      .abbott-why-subsection-content{ padding: 0 25px; }
      .abbott-why-subsection.active .abbott-why-subsection-content{ padding: 20px 25px; }
      .abbott-why-toggle-icon{ width: 32px; height: 32px; font-size: 18px; margin-left: 10px; }
      .abbott-why-subsection p{ font-size: 14px; }
      .abbott-why-list li{ font-size: 14px; padding: 10px 0; gap: 12px; }
      .abbott-benefit-item{ padding: 20px; gap: 12px; border-radius: 12px; }
      .abbott-benefit-icon{ width: 28px; height: 28px; font-size: 14px; }
      .abbott-benefit-text strong{ font-size: 16px; }
      .abbott-benefit-text span{ font-size: 13px; }
      .abbott-compliance-box{ padding: 22px; border-radius: 12px; }
      .abbott-compliance-box h4{ font-size: 18px; margin-bottom: 15px; }
      .abbott-compliance-box ul li{ font-size: 13px; padding: 8px 0; gap: 12px; }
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
        <div class="abbott-pill">SPONSOR LICENCE SERVICES</div>
        <h1>Complete Sponsor Licence <span class="accent">Services</span></h1>
        <p>Expert guidance for UK businesses seeking to recruit international talent through the sponsor licence system.</p>
      </div>
    </div>
  </section>

  <!-- MAIN CONTENT -->
  <section class="abbott-section">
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

      <!-- WHY A UK SPONSOR LICENCE IS REQUIRED SECTION -->
      <div style="margin-top: 60px;">
        <div class="abbott-why-header" style="text-align: center; max-width: 1000px; margin: 0 auto 60px;">
          <span class="abbott-kicker">WHY A UK SPONSOR LICENCE IS REQUIRED</span>
          <h2>Why a UK Sponsor Licence Is Required</h2>
        </div>

        <div class="abbott-why-content">
        <!-- What Is a Sponsor Licence? -->
        <div class="abbott-why-subsection">
          <div class="abbott-why-subsection-header" data-accordion-toggle>
            <h3>What Is a Sponsor Licence?</h3>
            <span class="abbott-why-toggle-icon">+</span>
          </div>
          <div class="abbott-why-subsection-content">
            <p>A UK Sponsor Licence is official permission granted by the Home Office allowing a UK organisation to employ non-settled workers under sponsored visa routes such as the Skilled Worker visa.</p>
            <p>Without a valid Sponsor Licence, a UK business cannot legally sponsor overseas workers.</p>
          </div>
        </div>

        <!-- Why Is a Sponsor Licence Required? -->
        <div class="abbott-why-subsection">
          <div class="abbott-why-subsection-header" data-accordion-toggle>
            <h3>Why Is a Sponsor Licence Required?</h3>
            <span class="abbott-why-toggle-icon">+</span>
          </div>
          <div class="abbott-why-subsection-content">
            <p>Following the end of free movement, UK employers must obtain a Sponsor Licence if they wish to recruit workers from outside the UK resident labour market.</p>
            <p>The licence is required because the Home Office transfers immigration compliance responsibility to employers.</p>
            <p><strong>In practical terms:</strong></p>
            <p>A Sponsor Licence makes the employer accountable for ensuring that sponsored workers:</p>
            <ul class="abbott-why-list">
              <li>Are genuinely employed in eligible roles</li>
              <li>Are paid appropriate salaries</li>
              <li>Meet skill and qualification requirements</li>
              <li>Comply with visa conditions</li>
              <li>Do not breach immigration rules</li>
            </ul>
            <p>Sponsors effectively act as compliance partners to the UK Government.</p>
          </div>
        </div>

        <!-- When Do You Need a Sponsor Licence? -->
        <div class="abbott-why-subsection">
          <div class="abbott-why-subsection-header" data-accordion-toggle>
            <h3>When Do You Need a Sponsor Licence?</h3>
            <span class="abbott-why-toggle-icon">+</span>
          </div>
          <div class="abbott-why-subsection-content">
            <p>You need a Sponsor Licence if you want to:</p>
            <ul class="abbott-why-list">
              <li>Recruit a Skilled Worker from overseas</li>
              <li>Employ a non-settled worker already in the UK requiring sponsorship</li>
              <li>Sponsor a director under a Self-Sponsor structure</li>
              <li>Transfer a worker from an overseas branch to the UK</li>
              <li>Fill long-term skill shortages within your business</li>
            </ul>
            <p>Even small businesses, startups, and care providers must hold a licence before assigning a Certificate of Sponsorship (CoS).</p>
          </div>
        </div>

        <!-- Business Benefits -->
        <div class="abbott-why-subsection">
          <div class="abbott-why-subsection-header" data-accordion-toggle>
            <h3>Business Benefits of Holding a Sponsor Licence</h3>
            <span class="abbott-why-toggle-icon">+</span>
          </div>
          <div class="abbott-why-subsection-content">
            <p>While it carries compliance responsibilities, a Sponsor Licence also provides strategic advantages:</p>
            <div class="abbott-benefits-grid">
              <div class="abbott-benefit-item">
                <div class="abbott-benefit-icon">✔</div>
                <div class="abbott-benefit-text">
                  <strong>Access to Global Talent</strong>
                  <span>Recruit highly skilled professionals internationally.</span>
                </div>
              </div>
              <div class="abbott-benefit-item">
                <div class="abbott-benefit-icon">✔</div>
                <div class="abbott-benefit-text">
                  <strong>Business Growth & Expansion</strong>
                  <span>Fill critical roles that cannot be sourced locally.</span>
                </div>
              </div>
              <div class="abbott-benefit-item">
                <div class="abbott-benefit-icon">✔</div>
                <div class="abbott-benefit-text">
                  <strong>Workforce Stability</strong>
                  <span>Sponsor employees on long-term visas (up to 5 years).</span>
                </div>
              </div>
              <div class="abbott-benefit-item">
                <div class="abbott-benefit-icon">✔</div>
                <div class="abbott-benefit-text">
                  <strong>Competitive Advantage</strong>
                  <span>Access niche skills in healthcare, IT, engineering, construction, hospitality, and finance.</span>
                </div>
              </div>
              <div class="abbott-benefit-item">
                <div class="abbott-benefit-icon">✔</div>
                <div class="abbott-benefit-text">
                  <strong>Pathway to Business Scaling</strong>
                  <span>Enables structured growth across sectors reliant on overseas expertise.</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Legal Obligation -->
        <div class="abbott-why-subsection">
          <div class="abbott-why-subsection-header" data-accordion-toggle>
            <h3>Legal Obligation & Compliance Responsibility</h3>
            <span class="abbott-why-toggle-icon">+</span>
          </div>
          <div class="abbott-why-subsection-content">
            <p>Holding a Sponsor Licence is not optional if you wish to sponsor overseas workers.</p>
            <p>It is a regulated status requiring:</p>
            <div class="abbott-compliance-box">
              <h4>Compliance Requirements:</h4>
              <ul>
                <li>Reporting duties</li>
                <li>Record-keeping obligations</li>
                <li>Monitoring responsibilities</li>
                <li>Compliance with immigration and UK employment law</li>
              </ul>
              <h4 style="margin-top: 20px; margin-bottom: 15px;">Failure to comply can result in:</h4>
              <ul>
                <li>Licence downgrading</li>
                <li>Suspension</li>
                <li>Revocation</li>
                <li>Visa curtailment for sponsored workers</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA SECTION -->
  <section class="abbott-section abbott-cta-section">
    <div class="container" style="width: 95%; margin: 0 auto; padding: 0 20px;">
      <span class="abbott-kicker">GET STARTED</span>
      <h2>Ready to Apply for Your Sponsor Licence?</h2>
      <p class="lead">Contact us today to discuss your sponsor licence needs and start the application process.</p>
      <a class="abbott-btn abbott-btn-primary" href="{{ route('contact.us') }}">Get Started</a>
    </div>
  </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const accordionToggles = document.querySelectorAll('[data-accordion-toggle]');
  
  accordionToggles.forEach(function(toggle) {
    toggle.addEventListener('click', function() {
      const subsection = this.closest('.abbott-why-subsection');
      const icon = this.querySelector('.abbott-why-toggle-icon');
      const isActive = subsection.classList.contains('active');
      
      // Close all other accordions (optional - remove if you want multiple open)
      // accordionToggles.forEach(function(otherToggle) {
      //   const otherSubsection = otherToggle.closest('.abbott-why-subsection');
      //   if (otherSubsection !== subsection) {
      //     otherSubsection.classList.remove('active');
      //     otherSubsection.querySelector('.abbott-why-toggle-icon').textContent = '+';
      //   }
      // });
      
      // Toggle current accordion
      if (isActive) {
        subsection.classList.remove('active');
        icon.textContent = '+';
      } else {
        subsection.classList.add('active');
        icon.textContent = '−';
      }
    });
  });
});
</script>

@endsection
