@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
	<div class="row align-items-center">
		<div class="col-md-6">
			<h1 class="h3">{{translate('All Classifies Packages Category')}}</h1>
		</div>
        <div class="col-md-6 text-md-right">
            <a href="{{ route('customer_packages_category.create') }}" class="btn btn-circle btn-info">
                <span>{{translate('Add New Package Category')}}</span>
            </a>
        </div>
	</div>
</div>

<div class="row">
    @foreach ($customer_packages_category as $key => $customer_packages_category)
        <div class="col-lg-3 col-md-4 col-sm-12">
            <div class="card">
                <div class="card-body text-center">
                    <img alt="{{ translate('Package Category Logo')}}" src="{{ uploaded_asset($customer_packages_category->logo) }}" class="mw-100 mx-auto mb-4" height="150px">
                    <p class="mb-3 h6 fw-600">{{$customer_packages_category->name}}</p>

                    <div class="mar-top">
                        @can('edit_classified_package_category')
                            <a href="{{route('customer_packages_category.edit', ['id'=>$customer_packages_category->id] )}}" class="btn btn-sm btn-info">{{translate('Edit')}}</a>
                        @endcan
                        @can('delete_classified_package_category')
                            <a href="#" data-href="{{route('customer_packages_category.destroy', $customer_packages_category->id)}}" class="btn btn-sm btn-danger confirm-delete" >{{translate('Delete')}}</a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
