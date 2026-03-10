@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">

    <div class="row align-items-center">

        <div class="col-md-6">

            <h1 class="h3">{{translate('All Classifies Packages')}}</h1>

        </div>

       @can('add_classified_package')


            <div class="col-md-6 text-md-right">


                <a href="{{ route('customer_packages.create') }}" class="btn btn-circle btn-info">


                    <span>{{translate('Add New Package')}}</span>


                </a>


            </div>


        @endcan

    </div>

</div>

<div class="card">

    <div class="card-header d-block d-md-flex">

        <h5 class="mb-0 h6">{{ translate('Packages') }}</h5>

        <form class="" id="sort_categories" action="" method="GET">

            <div class="box-inline pad-rgt pull-left">

                <div class="" style="min-width: 200px;">

                    <input type="text" class="form-control" id="search" name="search"@isset($sort_search) value="{{ $sort_search }}" @endisset placeholder="{{ translate('Type name & Enter') }}">

                </div>

            </div>

        </form>

    </div>

    <div class="card-body">

        <table class="table aiz-table mb-0">

            <thead>

                <tr>

                    <th data-breakpoints="lg">#</th>

                    <th>{{translate('Name')}}</th>

                    <th>{{ translate('Price/Month') }}</th>

                    <th data-breakpoints="lg">{{ translate('Parent Category') }}</th>

                    <th data-breakpoints="lg">{{ translate('Processor Model') }}</th>

                    <th data-breakpoints="lg">{{ translate('Per GB Ram') }}</th>

                    <th data-breakpoints="lg">{{ translate('Logical vCores') }}</th>

                    <th data-breakpoints="lg">{{ translate('Storage - SSD/NVME') }}</th>

                    <th data-breakpoints="lg">{{ translate('Clock Speed') }}</th>

                    <th data-breakpoints="lg">{{ translate('Bandwidth') }}</th>

                    <th data-breakpoints="lg">{{translate('Icon')}}</th>

                    <th data-breakpoints="lg">{{translate('Meta Title')}}</th>

                    <th width="10%" class="text-right">{{translate('Options')}}</th>

                </tr>

            </thead>

            <tbody>

                @foreach ($customer_packages as $key => $customer_package)

                    <tr>

                        <td>{{ ($key+1) + ($customer_packages->currentPage() - 1)*$customer_packages->perPage() }}</td>

                        <td>{{$customer_package->getTranslation('name')}}</td>

                        <td>Rs {{$customer_package->amount}} /-</td>

                        <td>

                            @php

                                $parent = \App\Models\Category::where('id', $customer_package-> package_category_id)->first();

                            @endphp

                            @if ($parent != null)

                                {{ $parent->getTranslation('name') }}

                            @else

                                —

                            @endif

                        </td>

                        <td>{{$customer_package->processor}}</td>

                        <td>{{$customer_package->per_gb_ram}}</td>

                        <td>{{$customer_package->logical_vcores}}</td>

                        <td>{{$customer_package->storage}}</td>

                        <td>{{$customer_package->clock_speed}}</td>

                        <td>{{$customer_package->bandwidth}}</td>

                        <td>

                            @if($customer_package->logo != null)

                                <span class="avatar avatar-square avatar-xs">

                                    <img alt="{{ translate('Package Logo')}}" src="{{ uploaded_asset($customer_package->logo) }}">

                                </span>

                            @else

                                —

                            @endif

                        </td>

                        <td>{{$customer_package->meta_description}}</td>

                        <td class="text-right">

                        @can('edit_classified_package')

                            <a href="{{route('customer_packages.edit', ['id'=>$customer_package->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" class="btn btn-soft-primary btn-icon btn-circle btn-sm"><i class="las la-edit"></i></a>

                        @endcan

                        @can('delete_classified_package')
                            <a href="#" data-href="{{route('customer_packages.destroy', $customer_package->id)}}" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" ><i class="las la-trash"></i></a>
                        @endcan

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

        <div class="aiz-pagination">

            {{ $customer_packages->appends(request()->input())->links() }}

        </div>

    </div>

</div>

@endsection


@section('modal')


    @include('modals.delete_modal')


@endsection




