@extends('layouts.app')
@section('content')

	<!-- Page content -->
	<div class="page-content">
		
		<!-- Page breadcrumb content -->
		<x-page-breadcrumb title="Add International Courier" viewRoute="listInternationalCourier" buttonTitle="View All" />
		<!-- Page breadcrumb content -->

		
		<form class="form-horizontal" role="form" action="{{ route('addInternationalCourier') }} " enctype="multipart/form-data" method="post">
	    {{ csrf_field() }}

			<!-- Basic inputs -->
			<div class="panel panel-info">
				<div class="panel-heading"><h6 class="panel-title"><i class="icon-bubble4"></i> Add New Record</h6></div>
				<div class="panel-body">

					<div class="form-group @error('parcel_number') has_error @enderror ">
						<label class="col-sm-2 control-label">Parcel Number <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<input type="text" class="form-control " name="parcel_number" required  value="{{ old('parcel_number') }}" placeholder="Enter Unique Parcel Number Here..">
							<span class="text-danger">
								@error('parcel_number')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>

					<div class="form-group @error('courier_company') has_error @enderror ">
						<label class="col-sm-2 control-label">Courier Company <span class="mandatory">*</span></label>
						<div class="col-sm-4">
						<input class="form-control bs-autocomplete" id="courier_company" name="courier_company" value="{{ old('courier_company') }}" placeholder="Type two characters of a courier company ..." type="text"  autocomplete="off">
							<span class="text-danger">
								@error('courier_company')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>

					<div class="form-group @error('firm_name') has_error @enderror ">
						<label class="col-sm-2 control-label">Firm Name <span class="mandatory">*</span></label>
						<div class="col-sm-4">
						<input class="form-control bs-autocomplete" id="firm_names" name="firm_name" value="{{ old('firm_name') }}" placeholder="Type two characters of a firm name ..." type="text"  autocomplete="off">
							<span class="text-danger">
								@error('firm_name')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>
					<div class="form-group @error('city') has_error @enderror ">
						<label class="col-sm-2 control-label"> City <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<input type="text" class="form-control " name="city" required value="{{ old('city') }}" placeholder="Enter City Name Here..">
							<span class="text-danger">
								@error('city')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>
					<div class="form-group @error('country') has_error @enderror ">
						<label class="col-sm-2 control-label"> Country <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<select name="country"  class="select-full" >
								<option value="" style="display:none;">Choose Country</option> 
								@foreach($countries as $country)
									<option value="{{ $country->name }}" @if(old('country') == $country->name) selected @endif>{{ $country->name }}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="form-group @error('sender_name') has_error @enderror ">
						<label class="col-sm-2 control-label"> Sender Name <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<input type="text" class="form-control " name="sender_name" required value="{{ old('sender_name') }}" placeholder="Enter Sender Name Here..">
							<span class="text-danger">
								@error('sender_name')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>
					<div class="form-group @error('sender_address') has_error @enderror ">
						<label class="col-sm-2 control-label"> Sender Address </label>
						<div class="col-sm-4">
							<input type="text" class="form-control " name="sender_address" value="{{ old('sender_address') }}" 
							placeholder="Enter Sender Address Here..">
							<span class="text-danger">
								@error('sender_address')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>

					<div class="form-group @error('receiver_name') has_error @enderror ">
						<label class="col-sm-2 control-label"> Receiver Name <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<input type="text" class="form-control " name="receiver_name" required value="{{ old('receiver_name') }}" placeholder="Enter Receiver Here..">
							<span class="text-danger">
								@error('receiver_name')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>
					<div class="form-group @error('receiver_address') has_error @enderror ">
						<label class="col-sm-2 control-label"> Receiver Address </label>
						<div class="col-sm-4">
							<input type="text" class="form-control " name="receiver_address"  value="{{ old('receiver_address') }}" placeholder="Enter Receiver Address Here..">
							<span class="text-danger">
								@error('receiver_address')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>
					
					<div class="form-group">
						<label class="col-sm-2 control-label">Item Detail <span class="mandatory">*</span></label>
						<div class="col-sm-10">
							<textarea rows="5" cols="5" name="item_detail" class="editor form-control" placeholder="Add Item Details Here." >{{ old('item_detail') }}</textarea>
							<span class="text-danger">
								@error('item_detail')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>

					
					<div class="form-group">
						<label class="col-sm-2 control-label">Date <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<input class="form-control datepicker" type="text" name="date" value="@if(old('date')){{ old('date') }}@else{{date("d-m-Y")}}@endif" placeholder="Select Date">
							<span class="text-danger">
								@error('date')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>

					
					<div class="form-actions text-right">
						<button type="submit" class="btn btn-primary">Submit</button>
					</div>
				</div>
			</div>
			<!-- /basic inputs -->

		</form>
		<!-- /form components -->

		<!-- Footer -->
		<x-footer />
	    <!-- /footer -->
	</div>
	<!-- /page content -->

@endsection

@section('custom_script')
<x-footer-script title="addInternationalCourier" firmNames="{!! $firm_names !!}" courierCompanies="{!! $courier_companies !!}" />
@endsection