<?php
$meta_title = 'Why Choose Us - Management Consultancy - ' . get_setting('website_name');
$meta_description = 'Why Abbot Health Care for management consultancy: sector expertise, ROI focus, and partner-led delivery for UK care providers.';
$meta_keywords = 'why us, care consultancy, management consultancy, CQC compliance, care business growth';
?>

<?php $__env->startSection('meta_title'); ?><?php echo e($meta_title); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_description'); ?><?php echo e($meta_description); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_keywords'); ?><?php echo e($meta_keywords); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


<section class="page-hero whyus-hero py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <span class="about-subtitle about-subtitle-center">WHY CHOOSE US</span>
                <h1 class="page-hero-title">Management Consultancy Built for Care Providers</h1>
                <p class="page-hero-desc">We don’t do generic. We combine deep regulatory knowledge with commercial focus so your care business grows sustainably—and stays compliant.</p>
            </div>
        </div>
    </div>
</section>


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

<?php echo $__env->make('frontend.partials.grow_care_banner', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/frontend/why_us.blade.php ENDPATH**/ ?>