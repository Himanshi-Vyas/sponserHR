@extends('backend.layouts.app')



@section('content')







<div class="row">



	<div class="col-xl-10 mx-auto">



		<h6 class="fw-600">{{ translate('Home Page Settings') }}</h6>







		{{-- Home Slider --}}



		<div class="card">



			<div class="card-header">



				<h6 class="mb-0">{{ translate('Home Banner 1 (Max 3)') }}</h6>



			</div>



			<div class="card-body">



				<div class="alert alert-info">



					{{ translate('We have limited banner height to maintain UI. We had to crop from both left & right side in view for different devices to make it responsive. Before designing banner keep these points in mind.') }}



				</div>



				<form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">



					@csrf



					<div class="form-group">



						<label>{{ translate('Photos & Links') }}</label>



						<div class="home-slider-target">



							<input type="hidden" name="types[]" value="home_slider_images">



							<input type="hidden" name="types[]" value="home_slider_links">



							@if (get_setting('home_slider_images') != null)



								@foreach (json_decode(get_setting('home_slider_images'), true) as $key => $value)



									<div class="row gutters-5">







										<div class="col-md-6">



											<div class="form-group">



												<div class="input-group" data-toggle="aizuploader" data-type="image">



					                                <div class="input-group-prepend">



					                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>



					                                </div>



					                                <div class="form-control file-amount">{{ translate('Choose File') }}</div>



													<input type="hidden" name="types[]" value="home_slider_images">



					                                <input type="hidden" name="home_slider_images[]" class="selected-files" value="{{ json_decode(get_setting('home_slider_images'), true)[$key] }}">



					                            </div>



					                            <div class="file-preview box sm">



					                            </div>



				                            </div>



										</div>



										<div class="col-md">



											<div class="form-group">



												<input type="hidden" name="types[]" value="home_slider_links">



												<input type="text" class="form-control" placeholder="http://" name="home_slider_links[]" value="{{ json_decode(get_setting('home_slider_links'), true)[$key] }}">



											</div>



										</div>



										<div class="col-md-auto">



											<div class="form-group">



												<button type="button" class="mt-1 btn btn-icon btn-circle btn-sm btn-soft-danger" data-toggle="remove-parent" data-parent=".row">



													<i class="las la-times"></i>



												</button>



											</div>



										</div>



									</div>



								@endforeach



							@endif



						</div>



						<button



							type="button"



							class="btn btn-soft-secondary btn-sm"



							data-toggle="add-more"



							data-content='



							<div class="row gutters-5">



								<div class="col-md-6">



									<div class="form-group">



										<div class="input-group" data-toggle="aizuploader" data-type="image">



											<div class="input-group-prepend">



												<div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>



											</div>



											<div class="form-control file-amount">{{ translate('Choose File') }}</div>



											<input type="hidden" name="types[]" value="home_slider_images">



											<input type="hidden" name="home_slider_images[]" class="selected-files">



										</div>



										<div class="file-preview box sm">



										</div>



									</div>



								</div>



								<div class="col-md">



									<div class="form-group">



										<input type="hidden" name="types[]" value="home_slider_links">



										<input type="text" class="form-control" placeholder="http://" name="home_slider_links[]">



									</div>



								</div>



								<div class="col-md-auto">



									<div class="form-group">



										<button type="button" class="mt-1 btn btn-icon btn-circle btn-sm btn-soft-danger" data-toggle="remove-parent" data-parent=".row">



											<i class="las la-times"></i>



										</button>



									</div>



								</div>



							</div>'



							data-target=".home-slider-target">



							{{ translate('Add New') }}



						</button>



					</div>



					<div class="text-right">



						<button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>



					</div>



				</form>



			</div>



		</div>





		{{-- Today's Special Offer --}}



		<div class="card">



			<div class="card-header">



				<h6 class="mb-0">{{ translate("Special Offer") }}</h6>



			</div>



			<div class="card-body">



				<form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">



					@csrf



					<div class="form-group">



						<label class="col-from-label">{{ translate("Large Banner") }}</label>



						<div class="input-group " data-toggle="aizuploader" data-type="image">



							<div class="input-group-prepend">



								<div class="input-group-text bg-soft-secondary">{{ translate('Browse') }}</div>



							</div>



							<div class="form-control file-amount">{{ translate('Choose File') }}</div>



							<input type="hidden" name="types[]" value="todays_deal_banner">



							<input type="hidden" name="todays_deal_banner" value="{{ get_setting('todays_deal_banner') }}" class="selected-files">



						</div>



						<div class="file-preview box"></div>



					</div>



					<div class="form-group">



						<label class="col-from-label">{{ translate("Small Banner") }}</label>



						<div class="input-group " data-toggle="aizuploader" data-type="image">



							<div class="input-group-prepend">



								<div class="input-group-text bg-soft-secondary">{{ translate('Browse') }}</div>



							</div>



							<div class="form-control file-amount">{{ translate('Choose File') }}</div>



							<input type="hidden" name="types[]" value="todays_deal_banner_small">



							<input type="hidden" name="todays_deal_banner_small" value="{{ get_setting('todays_deal_banner_small') }}" class="selected-files">



						</div>



						<div class="file-preview box"></div>



					</div>



					<div class="form-group">



						<label class="col-from-label">{{ translate("Products background color") }}</label>



						<input type="hidden" name="types[]" value="todays_deal_bg_color">



						<input type="text" class="form-control" placeholder="#3d4666" name="todays_deal_bg_color" value="{{ get_setting('todays_deal_bg_color') }}">



					</div>



					<div class="text-right">



						<button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>



					</div>



				</form>



			</div>



		</div>







		{{-- Home Banner 3 --}}



		<div class="card">



			<div class="card-header">



				<h6 class="mb-0">{{ translate('Home Banner 3 (Max 3)') }}</h6>



			</div>



			<div class="card-body">



				<form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">



					@csrf



					<div class="form-group">



						<label>{{ translate('Banner & Links') }}</label>



						<div class="home-banner3-target">



							<input type="hidden" name="types[]" value="home_banner3_images">



							<input type="hidden" name="types[]" value="home_banner3_links">



							@if (get_setting('home_banner3_images') != null)



								@foreach (json_decode(get_setting('home_banner3_images'), true) as $key => $value)



									<div class="row gutters-5">



										<div class="col-md-5">



											<div class="form-group">



												<div class="input-group" data-toggle="aizuploader" data-type="image">



					                                <div class="input-group-prepend">



					                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>



					                                </div>



					                                <div class="form-control file-amount">{{ translate('Choose File') }}</div>



													<input type="hidden" name="types[]" value="home_banner3_images">



					                                <input type="hidden" name="home_banner3_images[]" class="selected-files" value="{{ json_decode(get_setting('home_banner3_images'), true)[$key] }}">



					                            </div>



					                            <div class="file-preview box sm">



					                            </div>



				                            </div>



										</div>



										<div class="col-md">



											<div class="form-group">



												<input type="hidden" name="types[]" value="home_banner3_links">



												<input type="text" class="form-control" placeholder="http://" name="home_banner3_links[]" value="{{ json_decode(get_setting('home_banner3_links'), true)[$key] }}">



											</div>



										</div>



										<div class="col-md-auto">



											<div class="form-group">



												<button type="button" class="mt-1 btn btn-icon btn-circle btn-sm btn-soft-danger" data-toggle="remove-parent" data-parent=".row">



													<i class="las la-times"></i>



												</button>



											</div>



										</div>



									</div>



								@endforeach



							@endif



						</div>



						<button



							type="button"



							class="btn btn-soft-secondary btn-sm"



							data-toggle="add-more"



							data-content='



							<div class="row gutters-5">



								<div class="col-md-5">



									<div class="form-group">



										<div class="input-group" data-toggle="aizuploader" data-type="image">



											<div class="input-group-prepend">



												<div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>



											</div>



											<div class="form-control file-amount">{{ translate('Choose File') }}</div>



											<input type="hidden" name="types[]" value="home_banner3_images">



											<input type="hidden" name="home_banner3_images[]" class="selected-files">



										</div>



										<div class="file-preview box sm">



										</div>



									</div>



								</div>



								<div class="col-md">



									<div class="form-group">



										<input type="hidden" name="types[]" value="home_banner3_links">



										<input type="text" class="form-control" placeholder="http://" name="home_banner3_links[]">



									</div>



								</div>



								<div class="col-md-auto">



									<div class="form-group">



										<button type="button" class="mt-1 btn btn-icon btn-circle btn-sm btn-soft-danger" data-toggle="remove-parent" data-parent=".row">



											<i class="las la-times"></i>



										</button>



									</div>



								</div>



							</div>'



							data-target=".home-banner3-target">



							{{ translate('Add New') }}



						</button>



					</div>



					<div class="text-right">



						<button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>



					</div>



				</form>



			</div>



		</div>







		{{-- Home Banner Apps 1 (Max 3) --}}



		<div class="card">



			<div class="card-header">



				<h6 class="mb-0">{{ translate('Home Banner Apps 1 (Max 3)') }}</h6>



			</div>



			<div class="card-body">



				<div class="alert alert-info">



					{{ translate('We have limited banner height to maintain UI. We had to crop from both left & right side in view for different devices to make it responsive. Before designing banner keep these points in mind.') }}



				</div>



				<form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">



					@csrf



					<div class="form-group">



						<label>{{ translate('Photos & Links') }}</label>



						<div class="home-slider-target-app">



							<input type="hidden" name="types[]" value="home_slider_images_app">



							<input type="hidden" name="types[]" value="home_slider_links_app">



							@if (get_setting('home_slider_images_app') != null)



								@foreach (json_decode(get_setting('home_slider_images_app'), true) as $key => $value)



									<div class="row gutters-5">



										<div class="col-md-6">



											<div class="form-group">



												<div class="input-group" data-toggle="aizuploader" data-type="image">



					                                <div class="input-group-prepend">



					                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>



					                                </div>



					                                <div class="form-control file-amount">{{ translate('Choose File') }}</div>



													<input type="hidden" name="types[]" value="home_slider_images_app">



					                                <input type="hidden" name="home_slider_images_app[]" class="selected-files" value="{{ json_decode(get_setting('home_slider_images_app'), true)[$key] }}">



					                            </div>



					                            <div class="file-preview box sm">



					                            </div>



				                            </div>



										</div>



										<div class="col-md">



											<div class="form-group">



												<input type="hidden" name="types[]" value="home_slider_links_app">



												<input type="text" class="form-control" placeholder="http://" name="home_slider_links_app[]" value="{{ json_decode(get_setting('home_slider_links_app'), true)[$key] }}">



											</div>



										</div>



										<div class="col-md-auto">



											<div class="form-group">



												<button type="button" class="mt-1 btn btn-icon btn-circle btn-sm btn-soft-danger" data-toggle="remove-parent" data-parent=".row">



													<i class="las la-times"></i>



												</button>



											</div>



										</div>



									</div>



								@endforeach



							@endif



						</div>



						<button



							type="button"



							class="btn btn-soft-secondary btn-sm"



							data-toggle="add-more"



							data-content='



							<div class="row gutters-5">





								<div class="col-md-6">



									<div class="form-group">



										<div class="input-group" data-toggle="aizuploader" data-type="image">



											<div class="input-group-prepend">



												<div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>



											</div>



											<div class="form-control file-amount">{{ translate('Choose File') }}</div>



											<input type="hidden" name="types[]" value="home_slider_images_app">



											<input type="hidden" name="home_slider_images_app[]" class="selected-files">



										</div>



										<div class="file-preview box sm">



										</div>



									</div>



								</div>



								<div class="col-md">



									<div class="form-group">



										<input type="hidden" name="types[]" value="home_slider_links_app">



										<input type="text" class="form-control" placeholder="http://" name="home_slider_links_app[]">



									</div>



								</div>



								<div class="col-md-auto">



									<div class="form-group">



										<button type="button" class="mt-1 btn btn-icon btn-circle btn-sm btn-soft-danger" data-toggle="remove-parent" data-parent=".row">



											<i class="las la-times"></i>



										</button>



									</div>



								</div>



							</div>'



							data-target=".home-slider-target-app">



							{{ translate('Add New') }}



						</button>



					</div>



					<div class="text-right">



						<button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>



					</div>



				</form>



			</div>



		</div>







		{{-- Home Banner Apps 2 (Special Offers) --}}



		<div class="card">



			<div class="card-header">



				<h6 class="mb-0">{{ translate('Home Banner Apps 2 (Special Offers)') }}</h6>



			</div>



			<div class="card-body">



				<form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">



					@csrf



					<div class="form-group">



						<label>{{ translate('Banner & Links') }}</label>



						<div class="home-banner2-target">



							<input type="hidden" name="types[]" value="home_banner2_images">



							<input type="hidden" name="types[]" value="home_banner2_links">



							@if (get_setting('home_banner2_images') != null)



								@foreach (json_decode(get_setting('home_banner2_images'), true) as $key => $value)



									<div class="row gutters-5">



										<div class="col-md-5">



											<div class="form-group">



												<div class="input-group" data-toggle="aizuploader" data-type="image">



					                                <div class="input-group-prepend">



					                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>



					                                </div>



					                                <div class="form-control file-amount">{{ translate('Choose File') }}</div>



													<input type="hidden" name="types[]" value="home_banner2_images">



					                                <input type="hidden" name="home_banner2_images[]" class="selected-files" value="{{ json_decode(get_setting('home_banner2_images'), true)[$key] }}">



					                            </div>



					                            <div class="file-preview box sm">



					                            </div>



				                            </div>



										</div>



										<div class="col-md">



											<div class="form-group">



												<input type="hidden" name="types[]" value="home_banner2_links">



												<input type="text" class="form-control" placeholder="http://" name="home_banner2_links[]" value="{{ json_decode(get_setting('home_banner2_links'), true)[$key] }}">



											</div>



										</div>



										<div class="col-md-auto">



											<div class="form-group">



												<button type="button" class="mt-1 btn btn-icon btn-circle btn-sm btn-soft-danger" data-toggle="remove-parent" data-parent=".row">



													<i class="las la-times"></i>



												</button>



											</div>



										</div>



									</div>



								@endforeach



							@endif



						</div>



						<button



							type="button"



							class="btn btn-soft-secondary btn-sm"



							data-toggle="add-more"



							data-content='



							<div class="row gutters-5">



								<div class="col-md-5">



									<div class="form-group">



										<div class="input-group" data-toggle="aizuploader" data-type="image">



											<div class="input-group-prepend">



												<div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>



											</div>



											<div class="form-control file-amount">{{ translate('Choose File') }}</div>



											<input type="hidden" name="types[]" value="home_banner2_images">



											<input type="hidden" name="home_banner2_images[]" class="selected-files">



										</div>



										<div class="file-preview box sm">



										</div>



									</div>



								</div>



								<div class="col-md">



									<div class="form-group">



										<input type="hidden" name="types[]" value="home_banner2_links">



										<input type="text" class="form-control" placeholder="http://" name="home_banner2_links[]">



									</div>



								</div>



								<div class="col-md-auto">



									<div class="form-group">



										<button type="button" class="mt-1 btn btn-icon btn-circle btn-sm btn-soft-danger" data-toggle="remove-parent" data-parent=".row">



											<i class="las la-times"></i>



										</button>



									</div>



								</div>



							</div>'



							data-target=".home-banner2-target">



							{{ translate('Add New') }}



						</button>



					</div>



					<div class="text-right">



						<button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>



					</div>



				</form>



			</div>



		</div>


	</div>



</div>







@endsection







@section('script')



    <script type="text/javascript">



		$(document).ready(function(){



		    AIZ.plugins.bootstrapSelect('refresh');



		});



    </script>



@endsection



