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
		<x-page-breadcrumb title="Add Domestic Courier" viewRoute="listDomesticCourier" buttonTitle="View All" />
		<!-- Page breadcrumb content -->

		<form class="form-horizontal" role="form" action="{{ route('addDomesticCourier') }} " enctype="multipart/form-data" method="post">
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
					<div class="form-group @error('state') has_error @enderror ">
						<label class="col-sm-2 control-label"> State <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<input type="text" class="form-control " name="state" required value="{{ old('state') }}" placeholder="Enter State Name Here..">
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
							<input type="text" class="form-control " name="address" required value="{{ old('address') }}" placeholder="Enter Address Here..">
							<span class="text-danger">
								@error('address')
									{{ $message }}
								@enderror
							</span>
						</div>
					</div>
					
					<div class="form-group">
						<label class="col-sm-2 control-label">Cash/COD <span class="mandatory">*</span></label>
						<div class="col-sm-4">
							<input type="text" class="form-control " name="cash_cod" required value="{{ old('cash_cod') }}" placeholder="Enter Payment Mode Here..">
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
							<input type="text" class="form-control " name="payment_mode" required value="{{ old('payment_mode') }}" placeholder="Enter Payment Mode Here..">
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
								<input type="text" class="form-control numeric" name="weight" value="{{ old('weight') }}" placeholder="Enter Weight Here..">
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
								<input type="text" class="form-control numeric" required name="price"  value="{{ old('price') }}" placeholder="Enter Price Here.." id="price">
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
							<input class="form-control datepicker" type="text" name="date" value="@if(old('date')){{ old('date') }}@else{{date("d-m-Y")}}@endif" placeholder="Select Date">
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
								<input type="checkbox" class="switch" data-on="success" name="is_delivery" data-off="info" >
							</label>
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
<x-footer-script title="addDomesticCourier" firmNames="{!! $firm_names !!}" courierCompanies="{!! $courier_companies !!}" />
@endsection