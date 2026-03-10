@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
	<div class=" align-items-center">
       <h1 class="h3">{{translate('Contact Enquiry')}}</h1>
	</div>
</div>

<div class="row">
    <div class="col-md-12 mx-auto">
        <div class="card">
            <div class="card-body">

                <table class="table table-bordered aiz-table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ translate('Name') }}</th>
                            <th>{{ translate('Email') }}</th>
                            <th>{{ translate('Subject') }}</th>
                            <th>{{ translate('Message') }}</th>
                            <th>{{ translate('Date') }}</th>
                            <th>{{ translate('Option') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($enquiry as $key => $item)
                            <tr>
                                <td>{{ ($key+1) + ($enquiry->currentPage() - 1)*$enquiry->perPage() }}</td>
                                <td>{{ $item->f_name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->l_name }}</td>
                                <td>{{ $item->comment }}</td>
                                <td>{{ date("d-m-Y", strtotime($item->created_at)) }}</td>

                                <td>
                                    <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('admin.contact.enquiry.destroy', $item->id)}}" title="{{ translate('Delete') }}">
                                        <i class="las la-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                   
                </table>
                <div class="aiz-pagination mt-4">
                    {{ $enquiry->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
