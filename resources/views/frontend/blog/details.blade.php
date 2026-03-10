@extends('frontend.layouts.app')

@section('meta_title'){{ $blog->meta_title }}@stop

@section('meta_description'){{ $blog->meta_description }}@stop

@section('meta_keywords'){{ $blog->meta_keywords }}@stop

@section('meta')

    <!-- Schema.org markup for Google+ -->

    <meta itemprop="name" content="{{ $blog->meta_title }}">

    <meta itemprop="description" content="{{ $blog->meta_description }}">

    <meta itemprop="image" content="{{ uploaded_asset($blog->meta_img) }}">

    <!-- Twitter Card data -->

    <meta name="twitter:card" content="summary">

    <meta name="twitter:site" content="@publisher_handle">

    <meta name="twitter:title" content="{{ $blog->meta_title }}">

    <meta name="twitter:description" content="{{ $blog->meta_description }}">

    <meta name="twitter:creator" content="@author_handle">

    <meta name="twitter:image" content="{{ uploaded_asset($blog->meta_img) }}">

    <!-- Open Graph data -->

    <meta property="og:title" content="{{ $blog->meta_title }}" />

    <meta property="og:type" content="website" />

    <meta property="og:url" content="{{ route('services', $blog->slug) }}" />

    <meta property="og:image" content="{{ uploaded_asset($blog->meta_img) }}" />

    <meta property="og:description" content="{{ $blog->meta_description }}" />

    <meta property="og:site_name" content="{{ env('APP_NAME') }}" />

@endsection
@section('content')

<section class="ftco-section">
    <div class="container">
      <div class="row pb-2">
          <div class="col-lg-12 ftco-animate">
            <div class="blog-image mb-4">
              <img src="{{ uploaded_asset($blog->banner) }}" alt="{{ $blog->title }}" class="img-fluid">

            </div>
          </div>
      </div>
        <div class="row">
          <div class="col-lg-8 ftco-animate">
            <div class="row d-flex align-items-center pb-2">
              <div class="col-lg-9">
                <h2 class="mb-0 text-start">{{ $blog->title }}</h2>
              </div>

              <div class="col-lg-3 d-flex align-items-center justify-content-end">
                <a href="https://fs8.formsite.com/ZjFLbV/Self-Sponsorship/index" class="btn py-2 px-3 btn-primary" target="_blank">
                  <i class="fas fa-envelope-open-text me-2"></i>
                  <span>Apply Now</span>
                </a>
              </div>
            </div>
            <p>{{ $blog->short_description }}</p>
            <p>{!! $blog->description !!}</p>
          </div>
          <div class="col-lg-4 sidebar ftco-animate">
            <div class="sidebar-box ftco-animate">
              <h3>Popular Your Business</h3>
              @foreach($recent_blogs as $recent)
              <div class="block-21 mb-4 d-flex">
                <img src="{{ uploaded_asset($recent->banner) }}" alt="{{ $recent->title }}" class="img-fluid blog-img mr-4">
                <div class="text">
                  <h3 class="heading"><a href="{{ route('services.details', $recent->slug) }}">{{ $recent->title }}</a></h3>
                  <div class="meta">
                    <div><span class="icon-calendar"></span> {{ date("M d, Y", strtotime($recent->created_at)) }}</div>
                  </div>
                </div>
              </div>
              @endforeach
              
            </div>
          </div><!-- END COL -->
        </div>
    </div>
</section>

@endsection

@section('script')
<!-- <script>

    $(document).ready(function () {
    $('#cart-login-1').submit(function (e) {
        e.preventDefault();
     
        var formData = $(this).serialize();
        var div = $('#contactvalidation');

        div.html('');
        $('.form-btn').val('Loading...');
        $.ajax({
            url: '{{ route("store.contact.us") }}',
            type: 'POST',
            data: formData,
            success: function (data) {
                if (data.status == 1) {
                    $('.confirm_msg').text(data.message);
                    div.html('<span class="text-success">' + data.message + '</span>').fadeIn();
                    $('#cart-login-1')[0].reset();
                } else {
                    div.html('<span class="text-danger">' + data.message + '</span>').fadeIn();
                }
                $('.form-btn').val('Send Enquiry');
                setTimeout(function () {
                    div.fadeOut();
                }, 3000);
            },
            error: function (error) {
                div.html('<span class="text-danger">Something went wrong. Please try again.</span>').fadeIn();
                setTimeout(function () {
                    div.fadeOut();
                }, 3000);
            }
        });
    });
});
</script> -->

@endsection