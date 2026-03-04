<!DOCTYPE html>
<html>
<head>
	<title>@yield('title')</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--CSRF Token-->
	<meta name="csrf-token" content="{{csrf_token()}}">
	<!--font-awesome-->
	 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" />
	 
	<!--For jquery-->
	<link href="{{ asset('css/app.css') }}" rel="stylesheet">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js"></script>
	<!--For bootstrap modal opening-->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
	<style>
		@yield('css')
	</style>
</head>
<body>
	<div class="container-fluid">
		@yield('content')
	</div>
	<script>
 $.ajaxSetup({
  headers : {
   'X-CSRF-TOKEN' : $('meta[name="csrf-token"]').attr('content')
 }
});

 var baseUrl = window.location.protocol + "//" + window.location.host + "/";

</script>
	@yield('extra-js')
</body>
</html>