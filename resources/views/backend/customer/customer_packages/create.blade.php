@extends('backend.layouts.app')

@section('content')

<div class="row">

    <div class="col-lg-10 mx-auto">

        <div class="card">

            <div class="card-header">

                <h5 class="mb-0 h6">{{translate('Create New Package')}}</h5>

            </div>

            <div class="card-body">

                <form action="{{ route('customer_packages.store') }}" method="POST" enctype="multipart/form-data" id="choice_form">

                  	@csrf

                    <div class="form-group row">

                        <div class="col-sm-6">
                            <label class="col-from-label" for="name">{{translate('Package Name')}}</label>

                            <input type="text" placeholder="{{translate('Name')}}" id="name" name="name" class="form-control" >

                        </div>

                            <div class="col-md-6">
                                <label class="col-from-label">{{translate('Category')}} <span class="text-danger">*</span></label>

                                <select class="form-control aiz-selectpicker" name="package_category_id"  data-live-search="true" required>

                                    <option value="">Select Category</option>

                                    @foreach ($categories as $category)

                                    <option value="{{ $category->id }}">{{ $category->getTranslation('name') }}</option>

                                    @foreach ($category->childrenCategories as $childCategory)

                                    @include('categories.child_category', ['child_category' => $childCategory])

                                    @endforeach

                                    @endforeach

                                </select>

                            </div>

                    </div>

                    <div class="form-group row">

                        <div class="col-sm-6">
                            <label class="col-from-label" for="name">{{translate('Processor Model')}}</label>

                            <input type="text" placeholder="{{translate('Processor Model')}}"  name="processor" class="form-control" >

                        </div>


                        <div class="col-sm-6">
                            <label class="col-from-label" for="name">{{translate('Per GB Ram')}}</label>

                            <input type="text" placeholder="{{translate('Per GB Ram')}}"  name="per_gb_ram" class="form-control" >

                        </div>

                    </div>

                    <div class="form-group row">

                        <div class="col-sm-6">
                            <label class="col-from-label" for="name">{{translate('Logical vCores')}}</label>

                            <input type="text" placeholder="{{translate('Logical vCores')}}"  name="logical_vcores" class="form-control" >

                        </div>

                        <div class="col-sm-6">
                            <label class="col-from-label" for="name">{{translate('Storage - SSD/NVME')}}</label>

                            <input type="text" placeholder="{{translate('Storage - SSD/NVME')}}"  name="storage" class="form-control" >

                        </div>

                    </div>


                    <div class="form-group row">

                        <div class="col-sm-6">
                            <label class="col-from-label" for="name">{{translate('Clock Speed')}}</label>

                            <input type="text" placeholder="{{translate('Clock Speed')}}"  name="clock_speed" class="form-control" >

                        </div>
                        <div class="col-sm-6">
                            <label class="col-from-label" for="name">{{translate('Bandwidth')}}</label>

                            <input type="text" placeholder="{{translate('Bandwidth')}}" name="bandwidth" class="form-control" >

                        </div>

                    </div>

                    <div class="form-group row">

                        <div class="col-sm-6">
                            <label class="col-from-label" for="name">{{translate('Price/Month')}}</label>

                            <input type="number" lang="en" min="0" step="0.01" placeholder="{{translate('Amount')}}" id="amount" name="amount" class="form-control" required>
                        </div>

                        <div class="col-sm-6">

                            <label class="col-form-label" for="signinSrEmail">{{translate('Package logo')}}</label>

                            <div class="input-group" data-toggle="aizuploader" data-type="image">

                                <div class="input-group-prepend">

                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>

                                </div>

                                <div class="form-control file-amount">{{ translate('Choose File') }}</div>

                                <input type="hidden" name="logo" class="selected-files">

                            </div>
                            <div class="file-preview box sm">
                            </div>
                        </div>


                    </div>


                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label class="col-form-label">{{translate('Description')}}</label>

                            <textarea name="meta_description" rows="5" class="form-control"></textarea>

                        </div>

                    </div>

                    <!-- <div class="form-group row gutters-5">
                            <div class="col-md-12">

                                 <label class="col-form-label">{{translate('Attributes')}}</label>

                                <select name="choice_attributes[]" id="choice_attributes" class="form-control aiz-selectpicker" data-selected-text-format="count" data-live-search="true" multiple data-placeholder="{{ translate('Choose Attributes') }}">
                                    @foreach (\App\Models\Attribute::all() as $key => $attribute)
                                    <option value="{{ $attribute->id }}">{{ $attribute->getTranslation('name') }}</option>
                                    @endforeach
                                </select>
                            </div>
                    </div> -->
                        

                    <div class="customer_choice_options">
                        <div class="form-group row">
                            <div class="col-md-12">

                                <label class="col-form-label">{{translate('Attributes')}}</label>

                                <select class="form-control aiz-selectpicker attribute_choice" data-live-search="true" name="choice_options[]" multiple>
                                    @foreach (\App\Models\AttributeValue::all() as $key => $attribute)
                                    <option value="{{ $attribute->id }}">{{ $attribute->value }}</option>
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
           url:'{{ route('packages.sku_combination') }}',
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


