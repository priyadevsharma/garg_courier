@extends('layouts.app')
@section('content')

	<!-- Page content -->
	<div class="page-content">

		<!-- Page breadcrumb content -->
		<x-page-breadcrumb title="Edit International Courier" viewRoute="listInternationalCourier" buttonTitle="View All"/>
		<!-- Page breadcrumb content -->
	
		<form class="form-horizontal" role="form" action="{{ route('editInternationalCourier',$data->id) }} " enctype="multipart/form-data" method="post">
	    {{ csrf_field() }}

			<!-- Basic inputs -->
			<div class="panel panel-info">
				<div class="panel-heading"><h6 class="panel-title"><i class="icon-bubble4"></i> Edit Record</h6></div>
				<div class="panel-body">

					<div class="form-group @error('parcel_number') has_error @enderror ">
						<label class="col-sm-2 control-label">Parcel Number <span class="mandatory">*</span></label>
						<div class="col-sm-4">
						<input type="text" class="form-control" name="parcel_number" required placeholder="Enter Unique Parcel Number Here..." onfocus="selectInputText(this)" value="{{ $data->parcel_number }}" readonly>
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
						<input class="form-control bs-autocomplete" id="courier_company" name="courier_company" value="{{ $data->courier_company }}" placeholder="Type two characters of a courier company ..." onfocus="selectInputText(this)" type="text"  autocomplete="off">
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
						<input class="form-control bs-autocomplete" id="firm_names"  name="firm_name" value="{{ $data->firm_name }}" placeholder="Type two characters of a firm name ..." type="text"  autocomplete="off" onfocus="selectInputText(this)">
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
							<input type="text" class="form-control " name="city" required value="{{ $data->city }}" onfocus="selectInputText(this)" placeholder="Enter City Name Here...">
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
									<option value="{{ $country->name }}" @if($data->country == $country->name) selected @endif>{{ $country->name }}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="form-group @error('sender_name') has_error @enderror ">
						<label class="col-sm-2 control-label"> Sender Name <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<input type="text" class="form-control " name="sender_name" required value="{{ $data->sender_name }}" onfocus="selectInputText(this)" placeholder="Enter Sender Name Here...">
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
							<input type="text" class="form-control" name="sender_address" value="{{ $data->sender_address }}" onfocus="selectInputText(this)" placeholder="Enter Sender Address Here...">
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
							<input type="text" class="form-control" name="receiver_name" required value="{{ $data->receiver_name }}" onfocus="selectInputText(this)" placeholder="Enter Receiver Name Here...">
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
							<input type="text" class="form-control" name="receiver_address"  value="{{ $data->receiver_address }}" onfocus="selectInputText(this)" placeholder="Enter Receiver Address Here...">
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
							<textarea rows="5" cols="5" name="item_detail" class="form-control editor" placeholder="Add Item Details Here." >{{ $data->item_details }}</textarea>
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
							<input class="form-control datepicker" type="text" name="date" value="{{ date('d-m-Y', strtotime($data->courier_date)) }}" onfocus="selectInputText(this)" placeholder="Select Date">
							<span class="text-danger">
								@error('date')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>

					
					<div class="form-actions text-right">
						<button type="submit" class="btn btn-primary">Update</button>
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
<x-footer-script title="editInternationalCourier" firmNames="{!! $firm_names !!}" courierCompanies="{!! $courier_companies !!}" />
@endsection