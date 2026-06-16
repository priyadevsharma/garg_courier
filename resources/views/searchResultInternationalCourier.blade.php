@extends('layouts.app')
@section('content')
		<!-- Page content -->
		<div class="page-content">

			<!-- Page breadcrumb content -->
			<x-page-breadcrumb title="Search International Courier" viewRoute="listInternationalCourier" buttonTitle="View All" />
			<!-- Page breadcrumb content -->
			
			<!-- Search line -->
			<form action="{{ route('searchInternationalCourier') }}"  method="Get" class="search-line block" role="form" id="searchForm">
				<span class="subtitle"><i class="icon-search3"></i> Search anything in International Courier: <a href="{{ route('listInternationalCourier') }}"> Reset and list all </a> </span>
				<div class="input-group">
					<input type="text" class="form-control" name="keyword" placeholder="Enter Your Keyword Here..." value="{{ $keyword }}">
					<div class="input-group-btn">
						Select All option: 
						<select multiple="multiple" class="multi-select-all" tabindex="2" name="field_names[]">
							<option value="parcel_number" <?php echo (in_array('parcel_number', $field_names)) ? 'selected' : ''; ?>>Parcel number</option>
							<option value="courier_company" <?php echo (in_array('courier_company', $field_names)) ? 'selected' : ''; ?>>Courier Company</option>
							<option value="firm_name" <?php echo (in_array('firm_name', $field_names)) ? 'selected' : ''; ?>>Firm Name</option>
							<option value="city" <?php echo (in_array('city', $field_names)) ? 'selected' : ''; ?>>City</option>
							<option value="country" <?php echo (in_array('country', $field_names)) ? 'selected' : ''; ?>>Country</option>
							<option value="sender_name" <?php echo (in_array('sender_name', $field_names)) ? 'selected' : ''; ?>>Sender Name</option>
							<option value="receiver_name" <?php echo (in_array('receiver_name', $field_names)) ? 'selected' : ''; ?>>Receiver Name</option>
						</select>
					</div>
					<div class="input-group input-daterange">
						<div class="input-group-addon">From</div>
						<input type="text" class="form-control form-control-calendar from-date" value="{{ $start_date }}" name="start_date" placeholder="Select From Date" autocomplete="off" >
						<div class="input-group-addon">To</div>
						<input type="text" class="form-control form-control-calendar to-date" value="{{ $end_date }}" name="end_date" placeholder="Select To Date" autocomplete="off" >
					</div>

					<span class="input-group-btn">
						<button class="btn btn-primary" type="submit">Search</button>
					</span>
				</div>
				
			</form>	
			<!-- /search line -->
			
			<div class="block">
				<div class="panel panel-default">
					<div class="panel-heading">
						<h6 class="panel-title"><i class="icon-list"></i> List Record </h6>
						@if(count($data)!=0)
							<div class="pull-right">
								<button class="btn btn-primary" id="print" data-type="International"> <i class="icon-print2"></i> Print </button>
							</div>
						@endif
					</div>
					<div class="panel-body">
						<div class="pull-right">
							<form id="columnFilterForm">
								<select multiple="multiple" class="multi-select-right column_filter">
									<option value="1" selected>Parcel No.</option> 
									<option value="2" selected>Company</option> 
									<option value="3" selected>Firm Name</option> 
									<option value="4" selected>City</option> 
									<option value="5" selected>Country</option> 
									<option value="6" selected>Sender Name</option> 
									<option value="7" selected>Sender Address</option> 
									<option value="8" selected>Receiver Name</option> 
									<option value="9" selected>Receiver Address</option> 
									<option value="10" selected>Item Details</option> 
									<option value="11" selected>Courier Date</option> 
									<option value="12"selected>Action</option> 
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
										<th>City</th>
										<th>Country</th>
										<th>Sender Name</th>
										<th>Sender Address</th>
										<th>Receiver Name</th>
										<th>Receiver Address</th>
										<th>Item Details</th>
										<th style="width:9%">Date</th>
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
										<td>{{ $record->city }}</td>
										<td>{{ $record->country }}</td>
										<td>{{ $record->sender_name }}</td>
										<td>{{ $record->sender_address }}</td>
										<td>{{ $record->receiver_name }}</td>
										<td>{{ $record->receiver_address }}</td>
										<td>
											{!! substr($record->item_details, 0, 30) !!}{!! strlen($record->item_details) > 30 ? '...' : '' !!}
											@if (strlen($record->item_details) > 30)
												<a href="#" data-container="body" data-toggle="popover" data-placement="top" data-content="{!! $record->item_details !!}" title="" data-original-title="Item Details" class="readmore">Read more</a>
											@endif
										</td>
										<td>{{ date('d-m-Y', strtotime($record->courier_date)) }}</td>
										<!-- <td>@if($record->is_delivery == 0) No @else Yes @endif</td> -->
										<td >
											<a href="{{ route('editInternationalCourier',$record->id) }}" class="btn btn-icon btn-info tip" data-original-title="Edit"><i class="icon-pencil3"></i></a>
											<form action="{{ route('deleteInternationalCourier', $record->id) }}" method="POST" class="d-contents delete-form">
												@csrf
												@method('DELETE')
												<button type="submit" class="btn btn-icon btn-danger tip" data-original-title="Delete"><i class="icon-remove"></i></button>
											</form>
										</td>
									</tr>
									@empty
									<tr>
										<td colspan="13" class="text-center"> Sorry! No Result Found </td>
									</tr>
									@endforelse
								</tbody>
							</table>
						</div>
						<div class="table-footer">
						{{ $data->appends(request()->query())->links('pagination::bootstrap-4', ['paginator' => $data, 'key' => 'page']) }}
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
<x-footer-script title="searchResultInternationalCourier" />
@endsection