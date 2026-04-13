
<div style="display:flex;min-height:100vh;">
	@include('layouts.sidebar')
	<div style="flex:1;display:flex;flex-direction:column;">
		@include('layouts.header')
		<div class="main-content">
			@yield('main-section')
		</div>
		@include('layouts.footer')
	</div>
</div>
