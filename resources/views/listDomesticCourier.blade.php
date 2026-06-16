@extends('layouts.app')
@section('content')
		<!-- Page content -->
		<div class="page-content">

			<!-- Page breadcrumb content -->
			<x-page-breadcrumb title="Domestic Courier List" viewRoute="addDomesticCourier" buttonTitle="Add New" />
			<!-- Page breadcrumb content -->
						
			<!-- Search line -->
			<form action="{{ route('searchDomesticCourier') }}"  method="GET" class="search-line block" role="form" id="searchForm">
				<span class="subtitle"><i class="icon-search3"></i> Search anything in Domestic Courier:</span>
				<div class="input-group">
					<input type="text" class="form-control" name="keyword" placeholder="Enter Your Keyword Here...">
					<div class="input-group-btn">
						Select All option: 
						<select multiple="multiple" class="multi-select-all" name="field_names[]">
							<option value="parcel_number">Parcel number</option> 
							<option value="courier_company">Courier Company</option> 
							<option value="firm_name">Firm Name</option> 
							<option value="city">City</option> 
							<option value="weight">Weight</option> 
							<option value="cash_cod">Cash/COD</option> 
							<option value="payment_mode">Payment Mode</option> 
							<option value="is_delivery">Is Delivery</option> 
						</select>
					</div>
					<div class="input-group input-daterange">
						<div class="input-group-addon">From</div>
						<input type="text" class="form-control form-control-calendar from-date" value="" name="start_date" placeholder="Select From Date" autocomplete="off" >
						<div class="input-group-addon">To</div>
						<input type="text" class="form-control form-control-calendar to-date" value="" name="end_date" placeholder="Select To Date" autocomplete="off" >
					</div>

					<span class="input-group-btn">
						<button class="btn btn-primary" type="submit">Search</button>
					</span>
				</div>
				
			</form>	
			<!-- /search line -->
							
			<div class="block">
				<div class="panel panel-default">
					<div class="panel-heading"><h6 class="panel-title"><i class="icon-list"></i> List Record </h6></div>
					<div class="panel-body">
						<div class="pull-right">
							<form id="columnFilterForm">
								<select multiple="multiple" class="multi-select-right column_filter" >
									<option value="1" selected>Parcel No.</option> 
									<option value="2" selected>Company</option> 
									<option value="3" selected>Firm Name</option> 
									<option value="4" selected>Address</option> 
									<option value="5" selected>City</option> 
									<option value="6" selected>State</option> 
									<option value="7" selected>Cash/COD</option> 
									<option value="8" selected>Payment Mode</option> 
									<option value="9" selected>Weight</option> 
									<option value="10" selected>Price</option> 
									<option value="11" selected>Date</option> 
									<option value="12" selected>Is Delivered</option> 
									<option value="13"selected>Action</option> 
								</select>
							</form>
						</div>
						<div class="table-responsive">
							<table class="table table-striped table-bordered">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Parcel No.</th>
										<th>Company</th>
										<th>Firm Name</th>
										<th>Address</th>
										<th>City</th>
										<th>State</th>
										<th>Pay. Mode</th>
										<th>Weight</th>
										<th>Cash/COD</th>
										<th>Price</th>
										<th style="width:9%">Date</th>
										<th>Is Delivery</th>
										<th style="width:9%">Action</th>
									</tr>
								</thead>
								<tbody>
									@forelse($data as $record)
									<tr>
										<td style="width:5%">{{ $loop->iteration }}</td>
										<td>{{ $record->parcel_number }}</td>
										<td>{{ $record->courier_company }}</td>
										<td>{{ $record->firm_name }}</td>
										<td>{{ $record->address }}</td>
										<td>{{ $record->city }}</td>
										<td>{{ $record->state }}</td>
										<td>{{ $record->payment_mode }}</td>
										<td>{{ $record->weight }} Kg</td>
										<td>{{ $record->cash_cod }}</td>
										<td>Rs. {{ $record->price }}</td>
										<td>{{ date('d-m-Y', strtotime($record->courier_date)) }}</td>
										<td>@if($record->is_delivery == 0) <span class="label label-warning"> No </span> @else <span class="label label-success"> Yes </span> @endif</td>
										<td>
											<a href="{{ route('editDomesticCourier',$record->id) }}" class="btn btn-icon btn-info tip" data-original-title="Edit"><i class="icon-pencil3"></i></a>
											<form action="{{ route('deleteDomesticCourier', $record->id) }}" method="POST" class="d-contents delete-form">
												@csrf
												@method('DELETE')
												<button type="submit" class="btn btn-icon btn-danger tip" data-original-title="Delete"><i class="icon-remove"></i></button>
											</form>
											
										</td>
									</tr>
									@empty
									<tr>
										<td colspan="14" class="text-center"> Sorry! No Result Found </td>
									</tr>
									@endforelse
								</tbody>
							</table>
						</div>
						<div class="table-footer">
						{{ $data->links('pagination::bootstrap-4', ['paginator' => $data, 'key' => 'page']) }}
						</div>
					</div>
				</div>
			</div>
              
	        <!-- Footer -->
	        <x-footer />
	        <!-- /footer -->
		</div>
		<!-- /page content -->
@endsection

@section('custom_script')
<x-footer-script title="listDomesticCourier" />
@endsection