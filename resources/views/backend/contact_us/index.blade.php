@extends('backend.layouts.app')

@section('content')

<div class="card">
    <div class="card-header">
        <h5 class="mb-0 h6">{{ translate('Enquiry') }}</h5>
    </div>

    <div class="card-body">
        <!-- Search and Date Filters -->

        <form action="{{ route('contact-enquiry') }}" method="GET">
            <div class="row d-flex flex-wrap">

                <div class="col-8 col-md-6 mb-3">
                    <label><h6>Follow Date</h6></label>
                    <input type="date" name="follow_date" class="form-control" value="{{ request('follow_date') }}">
                </div>

                <div class="col-4 col-md-3 mb-3 d-flex align-items-end">
                    <a href="{{ route('contact-enquiry') }}" class="btn btn-secondary w-100">{{ translate('Clear') }}</a>
                </div>

                <div class="col-md-3">
                </div>
                
                <div class="col-7 col-md-4 mb-3">
                    <input type="text" name="search" class="form-control" placeholder="Search... Name, Email , Mobile No, Message" value="{{ request('search') }}">
                </div>

                <div class="col-5 col-md-3">
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-5 col-md-3">
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-7 col-md-2">
                    <button type="submit" class="btn btn-primary w-100">{{ translate('Filter') }}</button>
                </div>
                
            </div>
        </form>


        <table class="table aiz-table mt-4 mb-0">
            <thead>
                <tr>
                    <th>{{ translate('Name') }}</th>
                    <th>{{ translate('Email') }}</th>
                    <th>{{ translate('Mobile No.') }}</th>
                    <th>{{ translate('Message') }}</th>
                    <th>{{ translate('Date') }}</th>
                    <th>{{ translate('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @for($data as $key => $val)
                <tr>
                    <td>{{ $val->name }}</td>
                    <td>{{ $val->email }}</td>
                    <td>{{ $val->mobile }}</td>
                    <td>{{ $val->comment }}</td>
                    <td>{{ (new DateTime($val->created_at))->format('d-m-Y') }}</td>
                    <td class="text-right">
                        <a class="btn btn-soft-success btn-icon btn-circle btn-sm" href="{{route('remarks.show',$val->id)}}" title="{{ translate('View Remarks') }}">
                            <i class="las la-eye"></i>
                        </a>
                        <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="#" data-toggle="modal" data-target="#remarklead{{ $key }}" title="{{ translate('Add Remarks') }}">
                            <i class="las la-plus"></i>
                        </a>

                        <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('contact-enquiryr.destroys', $val->id)}}" title="{{ translate('Delete') }}">
                            <i class="las la-trash"></i>

                        </a>
                    </td>
                </tr>

                <!-- Modal remark add -->
                <div class="modal fade" id="remarklead{{ $key }}" tabindex="-1" role="dialog" aria-labelledby="remarkModalLabel{{ $key }}" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="remarkModalLabel{{ $key }}">Add Remark</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form action="{{ route('remarks.store', $val->id) }}" method="POST">
                                @csrf
                                <div class="modal-body" style="background-color:#F3F2EE;">
                                    <div class="form-group mb-3">
                                        <label for="followup_type" class="col-form-label">Follow Up <span class="text-danger">*</span>:</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="followup_type[]" value="Email" id="followupEmail">
                                            <label class="form-check-label" for="followupEmail">Email</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="followup_type[]" value="Call" id="followupCall">
                                            <label class="form-check-label" for="followupCall">Call</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="followup_type[]" value="Message" id="followupMessage">
                                            <label class="form-check-label" for="followupMessage">Message</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="followup_type[]" value="Whatsapp" id="followupWhatsapp">
                                            <label class="form-check-label" for="followupWhatsapp">Whatsapp</label>
                                        </div>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="description" class="col-form-label">Remark <span class="text-danger">*</span>:</label>
                                        <textarea name="description" id="description" class="form-control" placeholder="Type Here.." required></textarea>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="followup_date" class="col-form-label">Next FollowUp Date:</label>
                                        <input type="date" name="followup_date" id="followup_date" class="form-control">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                @endfor
            </tbody>
        </table>

        <div class="clearfix mt-3">
            <div class="pull-right">
                {{ $data->appends(request()->input())->links() }}
            </div>
        </div>
    </div>
</div>

@endsection

@section('modal')

    @include('modals.delete_modal')

@endsection