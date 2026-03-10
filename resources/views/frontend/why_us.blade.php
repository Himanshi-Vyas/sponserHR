@extends('frontend.layouts.app')

<?php
$meta_title = 'Why Choose Us - Management Consultancy - ' . get_setting('website_name');
$meta_description = 'Why Abbot Health Care for management consultancy: sector expertise, ROI focus, and partner-led delivery for UK care providers.';
$meta_keywords = 'why us, care consultancy, management consultancy, CQC compliance, care business growth';
?>

@section('meta_title'){{ $meta_title }}@stop
@section('meta_description'){{ $meta_description }}@stop
@section('meta_keywords'){{ $meta_keywords }}@stop

@section('content')

<style>
  /* RESPONSIVE STYLES FOR WHY US PAGE */
  @media (max-width: 1200px){
    .page-hero-title{ font-size: clamp(36px, 4vw, 48px) !important; }
    .section-title{ font-size: clamp(28px, 3.5vw, 36px) !important; }
  }
  @media (max-width: 991px){
    .whyus-hero{ padding: 100px 0 60px 0 !important; }
    .page-hero-title{ font-size: 38px !important; }
    .page-hero-desc{ font-size: 17px !important; }
    .whyus-section{ padding: 50px 0 !important; }
    .section-title{ font-size: 32px !important; margin-bottom: 35px !important; }
    .whyus-card{ padding: 25px !important; }
    .whyus-card-icon{ width: 55px !important; height: 55px !important; font-size: 24px !important; margin-bottom: 18px !important; }
    .whyus-card-title{ font-size: 20px !important; margin-bottom: 12px !important; }
    .whyus-card-desc{ font-size: 14px !important; }
  }
  @media (max-width: 768px){
    .whyus-hero{ padding: 80px 0 50px 0 !important; }
    .page-hero-title{ font-size: 32px !important; line-height: 1.2 !important; }
    .page-hero-desc{ font-size: 16px !important; }
    .about-subtitle{ font-size: 12px !important; letter-spacing: 1.5px !important; }
    .whyus-section{ padding: 40px 0 !important; }
    .section-title{ font-size: 28px !important; margin-bottom: 30px !important; }
    .whyus-card{ padding: 22px !important; margin-bottom: 20px !important; }
    .whyus-card-icon{ width: 50px !important; height: 50px !important; font-size: 22px !important; margin-bottom: 15px !important; }
    .whyus-card-title{ font-size: 18px !important; margin-bottom: 10px !important; }
    .whyus-card-desc{ font-size: 14px !important; line-height: 1.6 !important; }
  }
  @media (max-width: 520px){
    .whyus-hero{ padding: 70px 0 40px 0 !important; }
    .page-hero-title{ font-size: 26px !important; }
    .page-hero-desc{ font-size: 15px !important; }
    .about-subtitle{ font-size: 11px !important; letter-spacing: 1px !important; }
    .whyus-section{ padding: 30px 0 !important; }
    .section-title{ font-size: 24px !important; margin-bottom: 25px !important; }
    .whyus-card{ padding: 20px !important; margin-bottom: 18px !important; border-radius: 10px !important; }
    .whyus-card-icon{ width: 45px !important; height: 45px !important; font-size: 20px !important; margin-bottom: 12px !important; }
    .whyus-card-title{ font-size: 17px !important; margin-bottom: 8px !important; }
    .whyus-card-desc{ font-size: 13px !important; line-height: 1.6 !important; }
  }
</style>

{{-- Hero --}}
<section class="page-hero whyus-hero py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <span class="about-subtitle about-subtitle-center">WHY CHOOSE US</span>
                <h1 class="page-hero-title">Management Consultancy Built for Care Providers</h1>
                <p class="page-hero-desc">We don't do generic. We combine deep regulatory knowledge with commercial focus so your care business grows sustainably—and stays compliant.</p>
            </div>
        </div>
    </div>
</section>

{{-- Differentiators --}}
<section class="whyus-section py-5">
    <div class="container">
        <span class="about-subtitle about-subtitle-center">WHAT SETS US APART</span>
        <h2 class="section-title text-center mb-5">The Abbot Health Care Difference</h2>
        <div class="row">
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="whyus-card">
                    <div class="whyus-card-icon"><i class="fas fa-stethoscope"></i></div>
                    <h3 class="whyus-card-title">Sector-Specific Expertise</h3>
                    <p class="whyus-card-desc">We only work in healthcare. Our insights are built around CQC, local authority frameworks, and the realities of running domiciliary and supported living services.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="whyus-card">
                    <div class="whyus-card-icon"><i class="fas fa-chart-line"></i></div>
                    <h3 class="whyus-card-title">ROI Focused</h3>
                    <p class="whyus-card-desc">Every recommendation is measured against financial returns and operational efficiency. We help you invest where it pays—not in paperwork for its own sake.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="whyus-card">
                    <div class="whyus-card-icon"><i class="fas fa-handshake"></i></div>
                    <h3 class="whyus-card-title">Partner-Led Delivery</h3>
                    <p class="whyus-card-desc">Senior consultants work with you directly. No junior handoffs—you get experience and accountability from day one.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="whyus-card">
                    <div class="whyus-card-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3 class="whyus-card-title">Compliance at the Core</h3>
                    <p class="whyus-card-desc">CQC readiness, policies, and audit support are built into every engagement. We keep you safe while you scale.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="whyus-card">
                    <div class="whyus-card-icon"><i class="fas fa-users"></i></div>
                    <h3 class="whyus-card-title">People & Culture</h3>
                    <p class="whyus-card-desc">Retention, recruitment, and leadership frameworks that reduce churn and build teams that deliver quality care.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="whyus-card">
                    <div class="whyus-card-icon"><i class="fas fa-rocket"></i></div>
                    <h3 class="whyus-card-title">Growth That Lasts</h3>
                    <p class="whyus-card-desc">We design for sustainable scale—not quick fixes. From census growth to tender wins, we align strategy with your long-term goals.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@include('frontend.partials.grow_care_banner')

@endsection
