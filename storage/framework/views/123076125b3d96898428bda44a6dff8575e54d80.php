<?php 
$meta_title = 'SponsorHr - Sponsor Ltd'; 
$meta_description = "Discover how Sponsor Ltd helps international entrepreneurs achieve UK residency through business sponsorship.";
$meta_keywords = "SponsorHr, Skilled Worker Visa, UK Business Visa, Sponsor Ltd, Business Immigration UK";
?>

<?php $__env->startSection('meta_title'); ?><?php echo e($meta_title); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_description'); ?><?php echo e($meta_description); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_keywords'); ?><?php echo e($meta_keywords); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<section class="pricing-section py-6">
  <div class="container">
    <div class="text-center py-5">
      <h2 class="section-title">Select your company size to get updated pricing information</h2>
      <p class="text-muted mx-auto">
        Whether you're just starting out, your business is growing faster than you ever expected,
        or you're a pro looking to up your HR game, we've got you covered.
      </p>
    </div>

    <!-- Pricing cards -->
    <div class="row">
      <!-- Card 1 -->
      <div class="col-md-4 mb-4">
        <div class="card pricing-card shadow-sm overflow-hidden h-100">
          <div class="card-head text-center p-4 text-white bg-blue">
            <h5 class="mb-1 text-white">Micro</h5>
            <small class="d-block text-uppercase">Built for small business</small>

            <div class="price-block mt-3">
              <div class="price">
                <div class="old-price">£499</div>
                <span class="badge badge-warning mb-2 d-inline-block">
                  Limited Period Offer
                </span>
                <div class="display-4 font-weight-bold">£250</div>
                <div class="frequency">1–10 employees per year</div>
              </div>
            </div>
          </div>

          <div class="card-body">
            <p class="small text-muted">All plans include Sponsor's core HR software as standard — ideal for managing your daily HR tasks efficiently.</p>

            <ul class="list-unstyled mb-4">
              <li>• Holiday & absence management</li>
              <li>• Dashboard & reporting</li>
              <li>• Document & policy management</li>
              <li>• Performance management</li>
            </ul>
            <a href="<?php echo e(route('company.register', 'micro')); ?>" class="btn btn-primary btn-block">Buy Now</a>
          </div>
        </div>
      </div>
      <!-- Card 2 -->
      <div class="col-md-4 mb-4">
        <div class="card pricing-card shadow-sm overflow-hidden h-100">
          <div class="card-head text-center p-4 text-white bg-teal">
            <h5 class="mb-1 text-white">Regular</h5>
            <small class="d-block text-uppercase">Built for growing teams</small>

            <div class="price-block mt-3">
              <div class="price">
                <div class="old-price">£799</div>
                <span class="badge badge-warning mb-2 d-inline-block">
                  Limited Period Offer
                </span>
                <div class="display-4 font-weight-bold">£490</div>
                <div class="frequency">11–20 employees per year</div>
              </div>
            </div>
          </div>

          <div class="card-body">
            <p class="small text-muted">All plans include Sponsor's core HR software as standard — ideal for managing your daily HR tasks efficiently.</p>

            <ul class="list-unstyled mb-4">
              <li>• Holiday & absence management</li>
              <li>• Dashboard & reporting</li>
              <li>• Document & policy management</li>
              <li>• Performance management</li>
            </ul>

            <a href="<?php echo e(route('company.register', 'regular')); ?>" class="btn btn-primary btn-block">Buy Now</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4 mb-4">
        <div class="card pricing-card shadow-sm overflow-hidden h-100">
          <div class="card-head text-center p-4 text-white" style="background: linear-gradient(180deg,#8e2de2,#4a00e0);>
            <h5 class="mb-1 text-white">Premium</h5>
            <small class="d-block text-uppercase">Built for established teams</small>

            <div class="price-block mt-3">
              <div class="price">
                <div class="old-price">£1299</div>
                <span class="badge badge-warning mb-2 d-inline-block">
                  Limited Period Offer
                </span>
                <div class="display-4 font-weight-bold">£990</div>
                <div class="frequency">21–40 employees per year</div>
              </div>
            </div>
          </div>

          <div class="card-body">
            <p class="small text-muted">All plans include Sponsor's core HR software as standard — ideal for managing your daily HR tasks efficiently.</p>

            <ul class="list-unstyled mb-4">
              <li>• Holiday & absence management</li>
              <li>• Dashboard & reporting</li>
              <li>• Document & policy management</li>
              <li>• Performance management</li>
            </ul>

            <a href="<?php echo e(route('company.register', 'premium')); ?>" class="btn btn-primary btn-block">Buy Now</a>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card pricing-card shadow-sm overflow-hidden h-100">
          <div class="card-head text-center p-4 text-white bg-danger">
            <h5 class="mb-1 text-white">HR compliance</h5>
            <small class="d-block text-uppercase">Built for ambitious businesses</small>

            <div class="price-block mt-3">
              <div class="price">
                <div class="old-price">£699</div>
                <span class="badge badge-warning mb-2 d-inline-block">
                  Limited Period Offer
                </span>
                <div class="display-4 font-weight-bold">£400</div>
                <div class="frequency">Yearly for hr compliance</div>
              </div>
            </div>
          </div>

          <div class="card-body">
            <p class="small text-muted">We focus on complete HR compliance management — from legal documentation and policy formulation to audits and employee training. Our goal is to create a compliant, ethical, and performance-driven workplace that aligns with both business goals and statutory obligations.</p>

            <a href="<?php echo e(route('company.register', 'hr-compliance')); ?>" class="btn btn-primary btn-block">Buy Now</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Styles -->
<style>
  .pricing-section { background:#fbfdff; }
  .section-title { font-weight:700; margin-bottom:8px; }
  .small-text { letter-spacing:1px; font-size:12px; }

  .pricing-card { border-radius:12px; }
  .card-head { border-bottom-left-radius: 40% 20px; border-bottom-right-radius: 40% 20px; }
  .bg-blue { background: linear-gradient(180deg,#3164ff,#2857e6); }
  .bg-teal { background: linear-gradient(180deg,#00c2d7,#00a8be); }
  .bg-orange { background: linear-gradient(180deg,#ffb300,#ff9900); }

  .price { margin-top:6px; }
  .old-price { text-decoration: line-through; opacity:.8; font-size:.95rem; }
  .frequency { font-size:.9rem; opacity:.9; }

  .card-body ul li { margin-bottom:6px; color:#6c757d; }
  .btn-primary { background:#1b6fff; border-color:#1b6fff; }
  .btn-primary:hover { background:#155bd1; border-color:#155bd1; }

  @media (max-width:767px) {
    .price-toggle { margin-top:10px; }
  }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/frontend/pricing.blade.php ENDPATH**/ ?>