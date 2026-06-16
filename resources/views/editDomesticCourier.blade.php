@extends('layouts.app')
@section('content')
<style>
	.has-switch span,.has-switch label {
		height:auto;
	}
	.ui-datepicker
	{
		z-index:3 !important;
	}
</style>

	<!-- Page content -->
	<div class="page-content">

		<!-- Page breadcrumb content -->
		<x-page-breadcrumb title="Edit Domestic Courier" viewRoute="listDomesticCourier" buttonTitle="View All" />
		<!-- Page breadcrumb content -->

		<form class="form-horizontal" role="form" action="{{ route('editDomesticCourier',$data->id) }} " enctype="multipart/form-data" method="post">
	    {{ csrf_field() }}

			<!-- Basic inputs -->
			<div class="panel panel-info">
				<div class="panel-heading"><h6 class="panel-title"><i class="icon-bubble4"></i> Edit Record</h6></div>
				<div class="panel-body">

				<div class="form-group @error('parcel_number') has_error @enderror ">
						<label class="col-sm-2 control-label">Parcel Number <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<input type="text" class="form-control" name="parcel_number" placeholder="Enter Parcel Number Here..." required  value="{{ $data->parcel_number }}" readonly onfocus="selectInputText(this)">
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
						<input class="form-control bs-autocomplete" id="courier_company" name="courier_company" value="{{ $data->courier_company }}" placeholder="Type two characters of a courier company ..." type="text"  autocomplete="off" onfocus="selectInputText(this)">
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
						<input class="form-control bs-autocomplete" id="firm_names" name="firm_name" value="{{ $data->firm_name }}" placeholder="Type two characters of a firm name ..." type="text"  autocomplete="off" onfocus="selectInputText(this)">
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
							<input type="text" class="form-control " name="city" placeholder="Enter City Name Here.." required value="{{ $data->city }}" onfocus="selectInputText(this)">
							<span class="text-danger">
								@error('city')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>
					<div class="form-group @error('state') has_error @enderror ">
						<label class="col-sm-2 control-label"> State <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<input type="text" class="form-control" name="state" placeholder="Enter State Name Here..." required value="{{ $data->state }}" onfocus="selectInputText(this)">
							<span class="text-danger">
								@error('state')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>

					<div class="form-group @error('address') has_error @enderror ">
						<label class="col-sm-2 control-label"> Address <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<input type="text" class="form-control" name="address" placeholder="Enter Address Here..." required value="{{ $data->address }}" onfocus="selectInputText(this)">
							<span class="text-danger">
								@error('address')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>
					
					<div class="form-group">
						<label class="col-sm-2 control-label">Cash/Cod <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<input type="text" class="form-control " name="cash_cod" required value="{{ $data->cash_cod }}" placeholder="Enter Payment Mode Here..">
							<span class="text-danger">
								@error('cash_cod')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>

					<div class="form-group">
						<label class="col-sm-2 control-label">Payment Mode <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<input type="text" class="form-control " name="payment_mode" required value="{{ $data->payment_mode }}" placeholder="Enter Payment Mode Here..">
							<span class="text-danger">
								@error('payment_mode')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>
					
					<div class="form-group">
						<label class="col-sm-2 control-label">Weight <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<div class="input-group">
								<input type="text" class="form-control numeric" name="weight" placeholder="Enter Weight Here..." value="{{ $data->weight }}" onfocus="selectInputText(this)">
								<span class="input-group-addon">KG</span>
							</div>
							<span class="text-danger">
								@error('weight')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>

					<div class="form-group">
						<label class="col-sm-2 control-label">Price <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<div class="input-group">
								<span class="input-group-addon">₹</span>
								<input type="text" class="form-control numeric" id="price" required name="price" placeholder="Enter Price Here.."  value="{{ $data->price }}" onfocus="selectInputText(this)">
								<span class="input-group-addon">.00</span>
							</div>
							<span class="text-danger">
								@error('price')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>

					<div class="form-group">
						<label class="col-sm-2 control-label">Date <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<input class="form-control datepicker" type="text" name="date" placeholder="Select Date" value="{{ date('d-m-Y', strtotime($data->courier_date)) }}" onfocus="selectInputText(this)">
							<span class="text-danger">
								@error('date')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>

					<div class="form-group">
						<label class="col-sm-2 control-label">Is Delivery <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<label class="checkbox-inline">
								<input type="checkbox" class="switch" data-on="success" name="is_delivery" data-off="info" @if($data->is_delivery == "1") checked @endif >
							</label>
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
<x-footer-script title="editDomesticCourier" firmNames="{!! $firm_names !!}" courierCompanies="{!! $courier_companies !!}" />
@endsection