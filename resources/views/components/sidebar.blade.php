<!-- Sidebar -->
<div class="sidebar">
	<div class="sidebar-content">
		<div class="user-menu">
			<a href="{{ route('home') }}">
				<img src="{{ asset('images/profile.png')}}" alt="">
				<div class="user-info">
					{{ Auth::user()->name }}
				</div>
			</a>
		</div>
		<!-- Main navigation -->
		<ul class="navigation">
			<li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
				<a href="{{ route('dashboard') }}"><span>Dashboard</span> <i class="icon-screen2"></i></a>
			</li>
			<li class="{{ request()->routeIs('listFirms') ? 'active' : '' }}">
				<a href="{{ route('listFirms') }}"><span>List Firms</span> <i class="icon-screen2"></i></a>
			</li>
			<li class="{{ request()->routeIs('addDomesticCourier') ? 'active' : '' }}">
				<a href="{{ route('addDomesticCourier') }}"><span>Add Domestic Courier</span> <i class="icon-plus"></i></a>
			</li>
			<li class="{{ request()->routeIs('addInternationalCourier') ? 'active' : '' }}">
				<a href="{{ route('addInternationalCourier') }}"><span>Add International Courier</span> <i class="icon-plus"></i></a>
			</li>
			<li class="{{ request()->routeIs('listDomesticCourier') ? 'active' : '' }}">
				<a href="{{ route('listDomesticCourier') }}"><span>Domestic Courier List</span> <i class="icon-list"></i></a></li>
			<li class="{{ request()->routeIs('listInternationalCourier') ? 'active' : '' }}">
				<a href="{{ route('listInternationalCourier') }}"><span>International Courier List</span> <i class="icon-list"></i></a></li>
		</ul>
					
		<!-- /main navigation -->
	</div>
</div>
<!-- /sidebar -->
