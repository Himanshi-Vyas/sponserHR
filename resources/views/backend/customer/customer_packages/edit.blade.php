@extends('backend.layouts.app')


@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
	<div class="align-items-center">
			<h1 class="h3">{{translate('Update Package Information')}}</h1>
	</div>
</div>

<div class="row">

    <div class="col-lg-10 mx-auto">

        <div class="card">

            <div class="card-body p-0">

                <ul class="nav nav-tabs nav-fill border-light">

                  @foreach (\App\Models\Language::all() as $key => $language)

                    <li class="nav-item">

                      <a class="nav-link text-reset @if ($language->code == $lang) active @else bg-soft-dark border-light border-left-0 @endif py-3" href="{{ route('customer_packages.edit', ['id'=>$customer_package->id, 'lang'=> $language->code] ) }}">

                        <img src="{{ static_asset('assets/img/flags/'.$language->code.'.png') }}" height="11" class="mr-1">

                        <span>{{$language->name}}</span>

                      </a>

                    </li>

                      @endforeach

                </ul>

                <form class="p-4" action="{{ route('customer_packages.update', $customer_package->id) }}" method="POST" enctype="multipart/form-data" id="choice_form">

                    <input type="hidden" name="lang" value="{{ $lang }}">

                  	@csrf

                    <div class="form-group row">
                        <div class="col-sm-6">

                             <label class="col-from-label">{{translate('Package Name')}} <i class="las la-language text-danger" title="{{translate('Translatable')}}"></i></label>

                            <input type="text" placeholder="{{translate('Name')}}" id="name" name="name" value="{{ $customer_package->getTranslation('name', $lang) }}" class="form-control">

                        </div>

                        <div class="col-sm-6">
                            <label class="col-form-label">{{translate('Parent Category')}}</label>

                            <select class="select2 form-control aiz-selectpicker" name="package_category_id" data-toggle="select2" data-placeholder="Choose ..."data-live-search="true" data-selected="{{ $customer_package->package_category_id }}">

                                <option value="0">{{ translate('No Parent') }}</option>

                                @foreach ($categories as $acategory)

                                    <option value="{{ $acategory->id }}">{{ $acategory->getTranslation('name') }}</option>

                                    @foreach ($acategory->childrenCategories as $childCategory)

                                        @include('categories.child_category', ['child_category' => $childCategory])

                                    @endforeach

                                @endforeach

                            </select>

                        </div>

                    </div>

    

                    <div class="form-group row">

                        <div class="col-sm-6">
                            <label class="col-from-label" for="name">{{translate('Processor Model')}}</label>

                            <input type="text" placeholder="{{translate('Processor Model')}}"  name="processor" value="{{$customer_package->processor}}" class="form-control">

                        </div>

                        <div class="col-sm-6">

                            <label class="col-from-label" for="name">{{translate('Per GB Ram')}}</label>

                            <input type="text" placeholder="{{translate('Per GB Ram')}}"  name="per_gb_ram" value="{{$customer_package->per_gb_ram}}" class="form-control">

                        </div>

                    </div>


                    <div class="form-group row">

                        <div class="col-sm-6">

                            <label class="col-from-label" for="name">{{translate('Logical vCores')}}</label>

                            <input type="text" placeholder="{{translate('Logical vCores')}}"  name="logical_vcores" value="{{$customer_package->logical_vcores}}" class="form-control">

                        </div>

                        <div class="col-sm-6">
                            <label class="col-from-label" for="name">{{translate('Storage - SSD/NVME')}}</label>

                            <input type="text" placeholder="{{translate('Storage - SSD/NVME')}}"  name="storage" value="{{$customer_package->storage}}" class="form-control">

                        </div>

                    </div>


                    <div class="form-group row">

                        <div class="col-sm-6">

                            <label class="col-from-label" for="name">{{translate('Clock Speed')}}</label>

                            <input type="text" placeholder="{{translate('Clock Speed')}}"  name="clock_speed" value="{{$customer_package->clock_speed}}" class="form-control">

                        </div>

                        <div class="col-sm-6">
                            <label class="col-from-label" for="name">{{translate('Bandwidth')}}</label>

                            <input type="text" placeholder="{{translate('Bandwidth')}}" name="bandwidth" value="{{$customer_package->bandwidth}}" class="form-control">

                        </div>

                    </div>

               


                    <div class="form-group row">

                        <div class="col-sm-6">

                            <label class="col-from-label" for="name">{{translate('Price/Month')}}</label>

                            <input type="number" lang="en" min="0" step="0.01" placeholder="{{translate('Amount')}}" value="{{$customer_package->amount}}" id="amount" name="amount" class="form-control">


                        </div>

                        <div class="col-md-6">

                            <label class="col-form-label" for="signinSrEmail">{{translate('Package logo')}}</label>


                            <div class="input-group" data-toggle="aizuploader" data-type="image">


                                <div class="input-group-prepend">

                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>

                                </div>

                                <div class="form-control file-amount">{{ translate('Choose File') }}</div>

                                <input type="hidden" name="logo" value="{{$customer_package->logo}}" class="selected-files">

                            </div>
                            <div class="file-preview box sm">

                            </div>

                        </div>


                    </div>

                    <div class="form-group row">

                        <div class="col-sm-12">
                            <label class="col-form-label">{{translate('Description')}}</label>

                            <textarea name="meta_description" rows="5" class="form-control">{{ $customer_package->meta_description }}</textarea>

                        </div>

                    </div>

                    

                     <div class="customer_choice_options">
                        <div class="form-group row">
                            <div class="col-md-12">

                                <label class="col-form-label">{{translate('Attributes')}}</label>

                                <select class="form-control aiz-selectpicker attribute_choice" data-live-search="true" name="choice_options[]" multiple>
                                    @foreach (\App\Models\AttributeValue::all() as $key => $attribute)
                                        @if($customer_package_ids)
                                            @if(in_array($attribute->id,$customer_package_ids))
                                            <option value="{{ $attribute->id }}" selected>{{ $attribute->value }}</option>
                                            @else
                                            <option value="{{ $attribute->id }}">{{ $attribute->value }}</option>
                                            @endif
                                        @else
                                        <option value="{{ $attribute->id }}">{{ $attribute->value }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                        </div>
                    </div>
                    <div>
                        <p>{{ translate('Choose the attributes of this product and then input values of each attribute') }}</p>
                        <br>
                    </div>

                    <div class="sku_combination" id="sku_combination">

                        @include('backend.customer.customer_packages.sku_combinations_edit')                        
                    </div>

                    <div class="form-group mb-0 text-right">

                        <button type="submit" class="btn btn-primary">{{translate('Save')}}</button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>


@endsection

@section('script')

<script type="text/javascript">
    $('form').bind('submit', function (e) {
        if ( $(".action-btn").attr('attempted') == 'true' ) {
            e.preventDefault();
        }
        else {
            $(".action-btn").attr("attempted", 'true');
        }
        // Disable the submit button while evaluating if the form should be submitted
        // $("button[type='submit']").prop('disabled', true);
        
        // var valid = true;

        // if (!valid) {
            // e.preventDefault();
            
            ////Reactivate the button if the form was not submitted
            // $("button[type='submit']").button.prop('disabled', false);
        // }
    });
    
    $("[name=shipping_type]").on("change", function (){
        $(".flat_rate_shipping_div").hide();

        if($(this).val() == 'flat_rate'){
            $(".flat_rate_shipping_div").show();
        }

    });

    function add_more_customer_choice_option(i, name){
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type:"POST",
            url:'{{ route('packages.add-more-choice-option') }}',
            data:{
               attribute_id: i
            },
            success: function(data) {
                var obj = JSON.parse(data);
                $('#customer_choice_options').append('\
                <div class="form-group row">\
                    <div class="col-md-3">\
                        <input type="hidden" name="choice_no[]" value="'+i+'">\
                        <input type="text" class="form-control" name="choice[]" value="'+name+'" placeholder="{{ translate('Choice Title') }}" readonly>\
                    </div>\
                    <div class="col-md-8">\
                        <select class="form-control aiz-selectpicker attribute_choice" data-live-search="true" name="choice_options_'+ i +'[]" multiple>\
                            '+obj+'\
                        </select>\
                    </div>\
                </div>');
                AIZ.plugins.bootstrapSelect('refresh');
           }
       });


    }

    $('input[name="colors_active"]').on('change', function() {
        if(!$('input[name="colors_active"]').is(':checked')) {
            $('#colors').prop('disabled', true);
            AIZ.plugins.bootstrapSelect('refresh');
        }
        else {
            $('#colors').prop('disabled', false);
            AIZ.plugins.bootstrapSelect('refresh');
        }
        update_sku();
    });

    $(document).on("change", ".attribute_choice",function() {
        update_sku();
    });

    $('#colors').on('change', function() {
        update_sku();
    });

    $('input[name="unit_price"]').on('keyup', function() {
        update_sku();
    });

    $('input[name="name"]').on('keyup', function() {
        update_sku();
    });

    function delete_row(em){
        $(em).closest('.form-group row').remove();
        update_sku();
    }

    function delete_variant(em){
        $(em).closest('.variant').remove();
    }

    function update_sku(){
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
           type:"POST",
           url:'{{ route('packages.sku_combination_edit') }}',
           data:$('#choice_form').serialize(),
           success: function(data) {
                $('#sku_combination').html(data);
                AIZ.uploader.previewGenerate();
                AIZ.plugins.fooTable();
                if (data.length > 1) {
                   $('#show-hide-div').hide();
                }
                else {
                    $('#show-hide-div').show();
                }
           }
       });
    }

    $('#choice_attributes').on('change', function() {
        $('#customer_choice_options').html(null);
        $.each($("#choice_attributes option:selected"), function(){
            add_more_customer_choice_option($(this).val(), $(this).text());
        });

        update_sku();
    });

</script>

@endsection



