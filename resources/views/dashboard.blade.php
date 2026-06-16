@extends('layouts.app')
@section('content')
		<!-- Page content -->
		<div class="page-content">
			
			<!-- Page breadcrumb content -->
			<x-page-breadcrumb title="Dashboard" viewRoute="" buttonTitle=""/>
			<!-- Page breadcrumb content -->

			<div class="block">
	    		<ul class="statistics">
	    			<li>
	    				<div class="statistics-info">
		    				<a href="#" title="" class="bg-success"><i class="icon-truck"></i></a>
		    				<strong>{{ count($domestic) }}</strong>
		    			</div>
						<div class="progress progress-micro">
							<div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%;">
								<span class="sr-only">100% Complete</span>
							</div>
						</div>
						<span>Today's Domestic Courier</span>
	    			</li>
	    			<li>
	    				<div class="statistics-info">
		    				<a href="#" title="" class="bg-warning"><i class="icon-truck"></i></a>
		    				<strong>{{ count($international) }}</strong>
		    			</div>
						<div class="progress progress-micro">
							<div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%;">
								<span class="sr-only">100% Complete</span>
							</div>
						</div>
						<span>Today's International Courier</span>
	    			</li>
	    			<li>
	    				<div class="statistics-info">
		    				<a href="#" title="" class="bg-info"><i class="icon-truck"></i></a>
		    				<strong>{{ $domestic_courier_count }}</strong>
		    			</div>
						<div class="progress progress-micro">
							<div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%;">
								<span class="sr-only">100% Complete</span>
							</div>
						</div>
						<span>Total Domestic Couriers This Month</span>
	    			</li>
	    			<li>
	    				<div class="statistics-info">
		    				<a href="#" title="" class="bg-danger"><i class="icon-truck"></i></a>
		    				<strong>{{ $international_courier_count }}</strong>
		    			</div>
						<div class="progress progress-micro">
							<div class="progress-bar progress-bar-danger" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%;">
								<span class="sr-only">100% Complete</span>
							</div>
						</div>
						<span>Total international Courier This Month</span>
	    			</li>
	    			
	    		</ul>
    		</div>
			<hr/>
			<!-- Page Tabs -->
			<div class="tabbable page-tabs">
                <ul class="nav nav-tabs">
                    <li class="active"><a href="#domestic" data-toggle="tab"><i class="icon-paragraph-justify2"></i> Domestic Courier </a></li>
                    <li><a href="#international" data-toggle="tab"><i class="icon-paragraph-justify2"></i> International Courier </a></li>
                </ul>

                <div class="tab-content">
                	<!-- First tab -->
                    <div class="tab-pane active fade in" id="domestic">
						<div class="block">
							<div class="panel panel-default">
								<div class="panel-heading"><h6 class="panel-title"><i class="icon-list"></i> Today's Record </h6></div>
								<div class="panel-body">
									<div class="datatable">
										<table id="domestic_table" class="table table-striped table-bordered">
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
													<th>Date</th>
													<th>Is Delivery</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
												<?php $total_weight = $total_cod = $total_price = 0; ?>
												@foreach($domestic as $record)
													<?php 
														$total_weight+= $record->weight;
														$total_price+= $record->price;
														if(is_numeric($record->cash_cod)) 
														{
															$total_cod+= $record->cash_cod;
														}
													?>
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
													<td style="width:10%">
														<a href="{{ route('editDomesticCourier',$record->id) }}" class="btn btn-icon btn-info tip" data-original-title="Edit"><i class="icon-pencil3"></i></a>
														<form action="{{ route('deleteDomesticCourier', $record->id) }}" method="POST" class="d-contents delete-form">
															@csrf
															@method('DELETE')
															<button type="submit" class="btn btn-icon btn-danger tip" data-original-title="Delete"><i class="icon-remove"></i></button>
														</form>
														
													</td>
												</tr>
												@endforeach
											</tbody>
											@if(count($domestic)!=0)
												<tfoot>
													<tr>
														<th colspan="8" style="text-align:right">Overall Total:</th>
														<th>{{ $total_weight }} Kg</th>
														<th> Rs. {{ number_format($total_cod,2) }}</th>
														<th colspan="3">Rs. {{ number_format($total_price,2) }}</th>
													</tr>
												</tfoot>
											@endif
										</table>
									</div>
								</div>
							</div>
						</div>
                    </div>
                    <!-- /first tab -->


                    <!-- Second tab -->
                    <div class="tab-pane fade" id="international">
						<div class="block">
							<div class="panel panel-default">
								<div class="panel-heading"><h6 class="panel-title"><i class="icon-list"></i> Today's Record </h6></div>
								<div class="panel-body">
									<div class="datatable">
										<table id="international_table" class="table table-striped table-bordered">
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
													<th>Courier Date</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
												@foreach($international as $record)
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
													<td style="width:10%">
														<a href="{{ route('editInternationalCourier',$record->id) }}" class="btn btn-icon btn-info tip" data-original-title="Edit"><i class="icon-pencil3"></i></a>
														<form action="{{ route('deleteInternationalCourier', $record->id) }}" method="POST" class="d-contents delete-form">
															@csrf
															@method('DELETE')
															<button type="submit" class="btn btn-icon btn-danger tip" data-original-title="Delete"><i class="icon-remove"></i></button>
														</form>
													</td>
												</tr>
												@endforeach
											</tbody>
											
										</table>
									</div>
								</div>
							</div>
						</div>	
					
                    </div>
                    <!-- /second tab -->
							
                </div>

            </div>
            <!-- /page tabs -->
			
	        <!-- Footer -->
	        <x-footer />
	        <!-- /footer -->
		</div>
		<!-- /page content -->
@endsection

@section('custom_script')
<x-footer-script title="dashboard" />
@endsection