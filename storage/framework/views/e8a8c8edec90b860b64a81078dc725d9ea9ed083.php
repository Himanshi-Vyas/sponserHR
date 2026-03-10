<!DOCTYPE html>

<head>

    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <meta name="app-url" content="<?php echo e(getBaseURL()); ?>">

    <meta name="file-base-url" content="<?php echo e(getFileBaseURL()); ?>">

    <title><?php echo $__env->yieldContent('meta_title', get_setting('website_name').' | '.get_setting('site_motto')); ?></title>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css2?family=Abhaya+Libre:wght@700;800&family=Source+Sans+3:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <meta name="robots" content="index, follow">

    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', get_setting('meta_description') ); ?>" />

    <meta name="keywords" content="<?php echo $__env->yieldContent('meta_keywords', get_setting('meta_keywords') ); ?>">

    <!-- Favicon -->

    <link rel="icon" href="<?php echo e(uploaded_asset(get_setting('site_icon'))); ?>">


    <link rel="stylesheet" href="<?php echo e(static_asset('assets/css/fonted_css/open-iconic-bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(static_asset('assets/css/fonted_css/animate.css')); ?>">
    
    <link rel="stylesheet" href="<?php echo e(static_asset('assets/css/fonted_css/owl.carousel.min.css')); ?> ">
    <link rel="stylesheet" href="<?php echo e(static_asset('assets/css/fonted_css/owl.theme.default.min.css')); ?> ">
    <link rel="stylesheet" href="<?php echo e(static_asset('assets/css/fonted_css/magnific-popup.css')); ?> ">

    <link rel="stylesheet" href="<?php echo e(static_asset('assets/css/fonted_css/aos.css')); ?>">

    <link rel="stylesheet" href="<?php echo e(static_asset('assets/css/fonted_css/ionicons.min.css')); ?> ">
    
    <link rel="stylesheet" href="<?php echo e(static_asset('assets/css/fonted_css/flaticon.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(static_asset('assets/css/fonted_css/icomoon.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(static_asset('assets/css/fonted_css/style.css')); ?>">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">



    <script>

        var AIZ = AIZ || {};

        AIZ.local = {

            nothing_selected: '<?php echo translate('Nothing selected', null, true); ?>',

            nothing_found: '<?php echo translate('Nothing found', null, true); ?>',

            choose_file: '<?php echo e(translate('Choose file')); ?>',

            file_selected: '<?php echo e(translate('File selected')); ?>',

            files_selected: '<?php echo e(translate('Files selected')); ?>',

            add_more_files: '<?php echo e(translate('Add more files')); ?>',

            adding_more_files: '<?php echo e(translate('Adding more files')); ?>',

            drop_files_here_paste_or: '<?php echo e(translate('Drop files here, paste or')); ?>',

            browse: '<?php echo e(translate('Browse')); ?>',

            upload_complete: '<?php echo e(translate('Upload complete')); ?>',

            upload_paused: '<?php echo e(translate('Upload paused')); ?>',

            resume_upload: '<?php echo e(translate('Resume upload')); ?>',

            pause_upload: '<?php echo e(translate('Pause upload')); ?>',

            retry_upload: '<?php echo e(translate('Retry upload')); ?>',

            cancel_upload: '<?php echo e(translate('Cancel upload')); ?>',

            uploading: '<?php echo e(translate('Uploading')); ?>',

            processing: '<?php echo e(translate('Processing')); ?>',

            complete: '<?php echo e(translate('Complete')); ?>',

            file: '<?php echo e(translate('File')); ?>',

            files: '<?php echo e(translate('Files')); ?>',

        }

    </script>

    <?php
        echo get_setting('header_script');
    ?>

    <style>
        .blog-description {
            height: 50px;
        }
    </style>
</head>


<body>


    <!-- aiz-main-wrapper -->

    <div class="aiz-main-wrapper d-flex flex-column bg-white">

        <?php echo $__env->make('frontend.inc.nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


        <?php echo $__env->yieldContent('content'); ?>


        <?php echo $__env->make('frontend.inc.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


    </div>

    <?php echo $__env->yieldContent('modal'); ?>

    <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>


  <script src="<?php echo e(static_asset('assets/js/fronted_js/jquery.min.js')); ?>"></script>
  <script src="<?php echo e(static_asset('assets/js/fronted_js/jquery-migrate-3.0.1.min.js')); ?>"></script>
  <script src="<?php echo e(static_asset('assets/js/fronted_js/popper.min.js')); ?>"></script>
  <script src="<?php echo e(static_asset('assets/js/fronted_js/bootstrap.min.js')); ?>"></script>
  <script src="<?php echo e(static_asset('assets/js/fronted_js/jquery.easing.1.3.js')); ?>"></script>
  <script src="<?php echo e(static_asset('assets/js/fronted_js/jquery.waypoints.min.js')); ?>"></script>
  <script src="<?php echo e(static_asset('assets/js/fronted_js/jquery.stellar.min.js')); ?>"></script>
  <script src="<?php echo e(static_asset('assets/js/fronted_js/owl.carousel.min.js')); ?>"></script>
  <script src="<?php echo e(static_asset('assets/js/fronted_js/jquery.magnific-popup.min.js')); ?>"></script>
  <script src="<?php echo e(static_asset('assets/js/fronted_js/aos.js')); ?>"></script>
  <script src="<?php echo e(static_asset('assets/js/fronted_js/jquery.animateNumber.min.js')); ?>"></script>
  <script src="<?php echo e(static_asset('assets/js/fronted_js/scrollax.min.js')); ?>"></script>
  
  
  <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&callback=initGoogleMap"></script>
  <script>
    // Only initialize Google Map if map div exists
    function initGoogleMap() {
      if (typeof google !== 'undefined' && document.getElementById('map')) {
        if (typeof initMap === 'function') {
          initMap();
        }
      }
    }
    // Fallback: if google-map.js tries to initialize before API loads
    window.initGoogleMap = initGoogleMap;
  </script>
  <script src="<?php echo e(static_asset('assets/js/fronted_js/google-map.js')); ?>"></script>
  <script src="<?php echo e(static_asset('assets/js/fronted_js/main.js')); ?>"></script>
  
  
  <script>
    $(document).ready(function() {
      // Suppress datepicker errors if plugin not loaded
      if (typeof $.fn.datepicker === 'undefined') {
        // Create a dummy datepicker function to prevent errors
        $.fn.datepicker = function() {
          console.warn('jQuery UI Datepicker plugin not loaded. Datepicker functionality disabled.');
          return this;
        };
      }
    });
  </script>

<!-- SCRIPTS -->
<!-- <script src="<?php echo e(static_asset('assets/js/vendors.js')); ?>"></script>
<script src="<?php echo e(static_asset('assets/js/aiz-core.js?v=')); ?><?php echo e(rand(1000,9999)); ?>"></script> -->


<?php echo $__env->yieldContent('script'); ?>

<?php

    echo get_setting('footer_script');

?>


<script>
$(document).ready(function () {
  $('#searchInput').on('keyup', function () {
    let query = $(this).val();
    if (query.length >= 2) {
      $.ajax({
        url: '<?php echo e(route("ajax.search.blogs")); ?>',
        type: 'GET',
        data: { query: query },
        success: function (data) {
          $('#searchResults').html(data).fadeIn();
        }
      });
    } else {
      $('#searchResults').fadeOut();
    }
  });

  $(document).click(function (e) {
    if (!$(e.target).closest('#searchForm').length) {
      $('#searchResults').fadeOut();
    }
  });
});
</script>

</body>

</html>



<?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/frontend/layouts/app.blade.php ENDPATH**/ ?>