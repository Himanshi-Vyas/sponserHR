<?php 
$meta_title = 'Your Business Best.'; 
$meta_description = "We are best tally on cloud, AWS, ERP servers providers of India. We provide our server worldwide. We are trusted and secure tally company of India with ISO Certification.";
$meta_keywords = "We are best tally on cloud, AWS, ERP servers providers of India. We provide our server worldwide. We are trusted and secure tally company of India with ISO Certification.";
?>
<?php $__env->startSection('meta_title'); ?><?php echo e($meta_title); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('meta_description'); ?><?php echo e($meta_description); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('meta_keywords'); ?><?php echo e($meta_keywords); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="ftco-section bg-light">
    <div class="container">
        <h1>All Your Business</h1>
        <div class="row">
            <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6 col-lg-4 d-flex">
                    <div class="blog-entry w-100 d-flex flex-column">
                        <a href="<?php echo e(route('services.details', $blog->slug)); ?>" 
                           class="block-20 d-flex align-items-end" 
                           style="background-image: url(<?php echo e(uploaded_asset($blog->banner)); ?>); height: 200px; background-size: cover; background-position: center;">
                        </a>
                        <div class="text bg-white p-4 flex-grow-1 d-flex flex-column">
                            <h3 class="heading">
                                <a href="<?php echo e(route('services.details', $blog->slug)); ?>"><?php echo e($blog->title); ?></a>
                            </h3>
                            <p class="blog-description mb-4">
                                <?php echo e(\Illuminate\Support\Str::limit($blog->short_description, 75, '...')); ?>

                            </p>
                            <div class="mt-auto">
                                <a href="<?php echo e(route('services.details', $blog->slug)); ?>" class="btn btn-primary">Read Details &nbsp;<span class="ion-ios-arrow-round-forward"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/frontend/blog/listing.blade.php ENDPATH**/ ?>