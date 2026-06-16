@extends('layouts.app')
@section('content')
		<!-- Page content -->
		<div class="page-content">

			<!-- Page breadcrumb content -->
			<x-page-breadcrumb title="Firm List" viewRoute="" buttonTitle="" />
			<!-- Page breadcrumb content -->
						
			<div class="row">
				
				<div class="col-md-4">
					<div class="block">
						<div class="panel panel-default">
							<div class="panel-heading"><h6 class="panel-title"><i class="icon-list"></i> Add New Record </h6></div>
							<div class="panel-body">
								<form class="form-horizontal" role="form" action="{{ route('addFirm') }} " enctype="multipart/form-data" method="post">
									{{ csrf_field() }}

									<div class="form-group @error('firm_name') has_error @enderror ">
										<label class="col-sm-4 control-label">Firm Name <span class="mandatory">*</span></label>
										<div class="col-sm-8">
										<input class="form-control bs-autocomplete" id="firm_names" name="firm_name" value="{{ old('firm_name') }}" placeholder="Type two characters of a firm name ..." type="text"  autocomplete="off">
											<span class="text-danger">
												@error('firm_name')
													{{ $message }}
												@enderror
											</span>
										</div>
									</div>

									<div class="form-group">
										<label class="col-sm-4 control-label">Price <span class="mandatory">*</span></label>
										<div class="col-sm-8">
											<div class="input-group">
												<span class="input-group-addon">₹</span>
												<input type="text" class="form-control numeric" required name="firm_price"  value="{{ old('price') }}" placeholder="Enter Price Here..">
												<span class="input-group-addon">.00</span>
											</div>
											<span class="text-danger">
												@error('firm_price')
													{{ $message }}
												@enderror
											</span>
										</div>
									</div>

									<div class="form-actions text-right">
										<button type="submit" class="btn btn-primary">Submit</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-8">
					<div class="block">
						<div class="panel panel-default">
							<div class="panel-heading"><h6 class="panel-title"><i class="icon-list"></i> List Record </h6></div>
							<div class="panel-body">
								<div class="table-responsive">
									<table class="table table-striped table-bordered">
										<thead>
											<tr>
												<th>S.No</th>
												<th>Firm Name</th>
												<th>Firm Price</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											@forelse($data as $record)
											<tr>
												<td style="width:5%">{{ $loop->iteration }}</td>
												<td>{{ $record->firm_name }}</td>
												<td>Rs. {{ $record->firm_price }}</td>
												<td>
													<form action="{{ route('deleteFirm', $record->id) }}" method="POST" class="d-contents delete-form">
														@csrf
														@method('DELETE')
														<button type="submit" class="btn btn-icon btn-danger tip" data-original-title="Delete"><i class="icon-remove"></i></button>
													</form>
													
												</td>
											</tr>
											@empty
											<tr>
												<td colspan="4" class="text-center"> Sorry! No Result Found </td>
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
				</div>
			</div>
              
	        <!-- Footer -->
	        <x-footer />
	        <!-- /footer -->
		</div>
		<!-- /page content -->
@endsection

@section('custom_script')
<x-footer-script title="listFirms" />
@endsection