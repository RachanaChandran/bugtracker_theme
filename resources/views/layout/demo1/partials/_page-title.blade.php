<!--begin::Page title-->
<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
	<!--begin::Title-->
	<!-- <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Default</h1> -->
	<!--end::Title-->
	<!--begin::Breadcrumb-->
	<nav aria-label="breadcrumb">
	<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
		<!--begin::Item-->
		<li class="breadcrumb-item text-muted">
			<a href="{{ url('/dashboard') }}" class="text-muted text-hover-primary">Home</a>
		</li>
		@foreach(generateBreadcrumbs() as $breadcrumb)
		
		<li class="breadcrumb-item">
			<span class="bullet bg-gray-400 w-5px h-2px"></span>
		</li>
		
		<li class="breadcrumb-item text-muted">
			<a href="#" class="text-muted text-hover-primary">{{$breadcrumb['label']}}</a>
		</li>
		@endforeach
	</ul>
	</nav>
	<!--end::Breadcrumb-->
</div>
<!--end::Page title-->
