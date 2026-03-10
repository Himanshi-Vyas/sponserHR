<?php
$meta_title = 'Guaranteed Care Leads - ' . get_setting('website_name');
$meta_description = 'Get qualified, high-intent private domiciliary care leads. GDPR compliant, exclusive leads delivered to your CRM. 30 qualified leads in 90 days.';
$meta_keywords = 'care leads, domiciliary care leads, lead generation, CRM leads, UK care';
?>

<?php $__env->startSection('meta_title'); ?><?php echo e($meta_title); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_description'); ?><?php echo e($meta_description); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_keywords'); ?><?php echo e($meta_keywords); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<section class="lead-hero py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="lead-hero-content">
                    <span class="lead-hero-label">OUR STORY</span>
                    <h1 class="lead-hero-title">Guaranteed Care<br> Leads Delivered<br> Directly to Your <span class="lead-hero-accent">CRM</span></h1>
                    <p class="lead-hero-desc">Stop chasing referrals. Get qualified, high-intent private domiciliary care leads. Fully compliant with UK standards. We guarantee 30 qualified leads in 90 days.</p>
                    <ul class="lead-hero-list d-flex flex-wrap">
                        <li><span class="lead-hero-check"><i class="fas fa-check"></i></span> GDPR Compliant</li>
                        <li><span class="lead-hero-check"><i class="fas fa-check"></i></span> Exclusive Leads</li>
                        <li><span class="lead-hero-check"><i class="fas fa-check"></i></span> High Intent</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="lead-form-card">
                    <h3 class="lead-form-title">Check Availability in Your Area</h3>
                    <p class="lead-form-sub">See how many leads are available in your postcode right now.</p>
                    <form class="lead-form" action="#" method="post">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <input type="text" class="form-control lead-form-input" name="agency_name" placeholder="Agency Name" required>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control lead-form-input" name="postcode" placeholder="Target Postcode (e.g. SW1A 1AA)" required>
                        </div>
                        <div class="form-group">
                            <input type="email" class="form-control lead-form-input" name="email" placeholder="Email Address (e.g. director@agency.com)" required>
                        </div>
                        <button type="submit" class="btn lead-form-btn">Unlock Lead Volume Report</button>
                        <p class="lead-form-secure"><i class="fas fa-lock"></i> Your data is secure and 100% confidential</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="lead-trust">
    <div class="container">
        <h2 class="lead-trust-heading">TRUSTED BY UK CARE PROVIDERS & COMPLIANT WITH</h2>
        <div class="lead-trust-strip">
        <div class="row justify-content-center lead-trust-icons">
            <div class="col-6 col-md lead-trust-item">
                <div class="lead-trust-icon-wrap"><i class="fas fa-plus"></i></div>
                <span>CQC Standards</span>
            </div>
            <div class="col-6 col-md lead-trust-item">
                <div class="lead-trust-icon-wrap"><i class="fas fa-shield-alt"></i></div>
                <span>GDPR Ready</span>
            </div>
            <div class="col-6 col-md lead-trust-item">
                <div class="lead-trust-icon-wrap"><i class="fas fa-check-circle"></i></div>
                <span>ICO Registered</span>
            </div>
            <div class="col-6 col-md lead-trust-item">
                <div class="lead-trust-icon-wrap"><i class="fas fa-eye"></i></div>
                <span>DBS Checked</span>
            </div>
            <div class="col-6 col-md lead-trust-item">
                <div class="lead-trust-icon-wrap"><i class="fas fa-user-nurse"></i></div>
                <span>Care Quality</span>
            </div>
        </div>
        </div>
    </div>
</section>


<section class="lead-process py-5">
    <div class="container">
        <h2 class="lead-process-title">Our Proven Lead Generation Process</h2>
        <p class="lead-process-sub">From first click to signed contract, we handle the entire funnel so you can focus on care delivery.</p>
        <div class="lead-timeline">
            <div class="lead-timeline-line"></div>

            <div class="lead-timeline-item lead-timeline-left">
                <div class="lead-timeline-card">
                    <h4 class="lead-timeline-card-title">Targeted Google Advertising</h4>
                    <p class="lead-timeline-card-desc">We deploy high-converting ads on Google & Social Media targeting families actively searching for domiciliary care in your specific postcode.</p>
                </div>
                <div class="lead-timeline-marker"><i class="fas fa-search"></i></div>
                <div class="lead-timeline-img-wrap">
                    <img src="<?php echo e(static_asset('assets/fronted_img/lead_first.jpg')); ?>" alt="Lead generation process" class="img-fluid">
                </div>
            </div>

            <div class="lead-timeline-item lead-timeline-right">
                <div class="lead-timeline-img-wrap">
                    <img src="<?php echo e(static_asset('assets/fronted_img/lead_second.jpg')); ?>" alt="CRM integration" class="img-fluid">
                </div>
                <div class="lead-timeline-marker"><i class="fas fa-search"></i></div>
                <div class="lead-timeline-card">
                    <h4 class="lead-timeline-card-title">CRM Lead Integration</h4>
                    <p class="lead-timeline-card-desc">Leads flow directly into your CRM. No manual data entry—we sync with your existing systems so your team can follow up instantly.</p>
                </div>
            </div>

            <div class="lead-timeline-item lead-timeline-left">
                <div class="lead-timeline-card">
                    <h4 class="lead-timeline-card-title">Automated Follow-Up Systems</h4>
                    <p class="lead-timeline-card-desc">We deploy high-converting ads on Google & Social Media targeting families actively searching for domiciliary care in your specific postcode.</p>
                </div>
                <div class="lead-timeline-marker"><i class="fas fa-search"></i></div>
                <div class="lead-timeline-img-wrap">
                    <img src="<?php echo e(static_asset('assets/fronted_img/lead_third.jpg')); ?>" alt="Automated follow-up" class="img-fluid">
                </div>
            </div>

            <div class="lead-timeline-item lead-timeline-right">
                <div class="lead-timeline-img-wrap">
                    <img src="<?php echo e(static_asset('assets/fronted_img/lead_four.jpg')); ?>" alt="Bespoke content" class="img-fluid">
                </div>
                <div class="lead-timeline-marker"><i class="fas fa-rocket"></i></div>
                <div class="lead-timeline-card">
                    <h4 class="lead-timeline-card-title">Bespoke Content Creation</h4>
                    <p class="lead-timeline-card-desc">We deploy high-converting ads on Google & Social Media targeting families actively searching for domiciliary care in your specific postcode.</p>
                </div>
            </div>

            <div class="lead-timeline-item lead-timeline-left">
                <div class="lead-timeline-card">
                    <h4 class="lead-timeline-card-title">Weekly Performance Reporting</h4>
                    <p class="lead-timeline-card-desc">We deploy high-converting ads on Google & Social Media targeting families actively searching for domiciliary care in your specific postcode.</p>
                </div>
                <div class="lead-timeline-marker"><i class="fas fa-search"></i></div>
                <div class="lead-timeline-img-wrap">
                    <img src="<?php echo e(static_asset('assets/fronted_img/lead_five.jpg')); ?>" alt="Performance reporting" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>


<section class="lead-value py-5">
    <div class="container">
        <h2 class="lead-value-title">Value vs Investment</h2>
        <p class="lead-value-sub">See exactly where your money goes and the return you can expect.</p>
        <div class="row lead-value-row">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="lead-value-card lead-value-card-investment">
                    <div class="lead-value-card-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                    <h3 class="lead-value-card-heading">Your Investment</h3>
                    <p class="lead-value-card-desc">One-time setup & management fee</p>
                    <p class="lead-value-amount lead-value-amount-invest">£4,800 <span>/ 90 days</span></p>
                    <ul class="lead-value-list lead-value-list-minus">
                        <li><i class="fas fa-minus"></i> Requires upfront capital</li>
                        <li><i class="fas fa-minus"></i> Campaign optimization period (2 weeks)</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="lead-value-card lead-value-card-roi">
                    <span class="lead-value-badge">PROJECTED OUTCOME</span>
                    <div class="lead-value-card-icon lead-value-card-icon-green"><i class="fas fa-chart-line"></i></div>
                    <h3 class="lead-value-card-heading">Your Potential ROI</h3>
                    <p class="lead-value-card-desc">Based on 30 qualified clients</p>
                    <p class="lead-value-amount lead-value-amount-roi">£54,000+ <span>/ year revenue</span></p>
                    <ul class="lead-value-list lead-value-list-check">
                        <li><i class="fas fa-check"></i> 30 Guaranteed Leads</li>
                        <li><i class="fas fa-check"></i> Average Client LTV: £12,000+</li>
                        <li><i class="fas fa-check"></i> Full CRM & Automation Setup Included</li>
                    </ul>
                    <a href="#" class="btn lead-value-btn">Start Generating ROI</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php echo $__env->make('frontend.partials.grow_care_banner', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/frontend/lead_gen.blade.php ENDPATH**/ ?>