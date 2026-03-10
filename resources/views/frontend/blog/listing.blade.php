@extends('frontend.layouts.app')

<?php 
$meta_title = 'Your Business Best.'; 
$meta_description = "We are best tally on cloud, AWS, ERP servers providers of India. We provide our server worldwide. We are trusted and secure tally company of India with ISO Certification.";
$meta_keywords = "We are best tally on cloud, AWS, ERP servers providers of India. We provide our server worldwide. We are trusted and secure tally company of India with ISO Certification.";
?>
@section('meta_title'){{$meta_title}}@stop

@section('meta_description'){{$meta_description}}@stop

@section('meta_keywords'){{$meta_keywords}}@stop

@section('content')

<section class="ftco-section bg-light">
    <div class="container">
        <h1>All Your Business</h1>
        <div class="row">
            @foreach($blogs as $key => $blog)
                <div class="col-md-6 col-lg-4 d-flex">
                    <div class="blog-entry w-100 d-flex flex-column">
                        <a href="{{ route('services.details', $blog->slug) }}" 
                           class="block-20 d-flex align-items-end" 
                           style="background-image: url({{ uploaded_asset($blog->banner) }}); height: 200px; background-size: cover; background-position: center;">
                        </a>
                        <div class="text bg-white p-4 flex-grow-1 d-flex flex-column">
                            <h3 class="heading">
                                <a href="{{ route('services.details', $blog->slug) }}">{{ $blog->title }}</a>
                            </h3>
                            <p class="blog-description mb-4">
                                {{ \Illuminate\Support\Str::limit($blog->short_description, 75, '...') }}
                            </p>
                            <div class="mt-auto">
                                <a href="{{ route('services.details', $blog->slug) }}" class="btn btn-primary">Read Details &nbsp;<span class="ion-ios-arrow-round-forward"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection

@section('script')

@endsection
