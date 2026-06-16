<!-- Page header -->
<div class="page-header">
    <div class="page-title">
        <h3> {{ $title }}  @if($viewRoute!=="") | <a href="{{ route($viewRoute) }}" class="btn btn-info"> {{ $buttonTitle }} </a> @endif </h3>
    </div>
    <div class="range">
        <ul class="breadcrumb">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li class="active">{{ $title }} </li>
        </ul>
    </div>
</div>
<!-- /page header -->
<!-- Callout -->	
@if (session('success'))
    <div class="callout callout-info fade in">
        <button type="button" class="close" data-dismiss="alert">×</button>
        <h5>Success</h5>
        <p>{{ session('success') }}</p>
    </div>
@endif
<!-- /callout -->

<!-- Callout -->
@if (session('error'))
    <div class="callout callout-danger fade in">
        <button type="button" class="close" data-dismiss="alert">×</button>
        <h5>Error</h5>
        <p>{{ session('error') }}</p>
    </div>
@endif
<!-- /callout -->