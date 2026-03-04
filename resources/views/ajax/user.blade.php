@extends('layouts.master')
@section('title')
User | Home
@endsection
@section('css')
@endsection
@section('content')
<div class="row">
	<div class="col-sm-3"></div>
	<div class="col-sm-6 col-md-6">
		<h2>Create User</h2>
		<form action="{{url('create')}}" method="POST" enctype="multipart/form-data">
			@csrf

			<div class="mb-3 mt-3">
				<label for="name" class="form-label">{{__('Name:')}}</label>
				<input type="text" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Enter name" name="name" value="{{old('name')}}" autofocus>
				@error('name')
				<span class="invalid-feedback" role="alert">
					<strong>{{ $message }}</strong>
				</span>
				@enderror
			</div>
			<div class="mb-3 mt-3">
				<label for="email" class="form-label">{{__('Email:')}}</label>
				<input type="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Enter Email" name="email" value="{{old('email')}}" autofocus>
				@error('email')
				<span class="invalid-feedback" role="alert">
					<strong>{{ $message }}</strong>
				</span>
				@enderror
			</div>
			<div class="mb-3">
				<label for="profile" class="form-label">{{__('Profile:')}}</label>
				<input type="file" class="form-control @error('profile') is-invalid @enderror" id="profile"  name="profile">
				@error('profile')
				<span class="invalid-feedback" role="alert">
					<strong>{{$message}}</strong>
				</span>
				@enderror
			</div>
			
			<button type="submit" class="btn btn-primary">Submit</button>
		</form>
	</div>
</div>
<div class="row">
	<div class="col-sm-12">
		<table class="table table-bordered">
			<thead>
				<tr>
					<th>S.No</th>
					<th>Name</th>
					<th>Email</th>
					<th>Profile</th>
				</tr>
			</thead>
			<tbody>
				@php
				$a =0;
				@endphp
				@foreach($posts as $post)
				<tr>
					<td>{{++$a}}</td>
					<td>{{$post->data->name}}</td>
					<td>{{$post->data->email}}</td>
					<td>{{$post->data->profile}}</td>
					<td><a href="javascript:void(0)" data-id="{{$post->id}}" class="edit-post">Edit</a></td>
					<td><a href="{{route('user.delete', $post->id)}}">Delete</a></td>
				</tr>
				@endforeach
			</tbody>
		</table>
	</div>
</div>

<!-- The Modal -->
				<div class="modal" id="myModal">
					<div class="modal-dialog">
						<div class="modal-content">

							<!-- Modal Header -->
							<div class="modal-header">
								<h4 class="modal-title">Edit Info</h4>
								<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
							</div>

							<!-- Modal body -->
							<div class="modal-body">
								<form class="update_form" action="javascript:void(0)" method="POST" enctype="multipart/form-data" role="form">
									@csrf
									<input type="text" name="userid" id="userid">
									<div class="mb-3 mt-3">
										<label for="username" class="form-label">{{__('Name:')}}</label>
										<input type="text" class="form-control @error('username') is-invalid @enderror" id="username" placeholder="Enter name" name="username" value="{{old('username')}}" autofocus>
										@error('username')
										<span class="invalid-feedback" role="alert">
											<strong>{{ $message }}</strong>
										</span>
										@enderror
									</div>
									<div class="mb-3 mt-3">
										<label for="useremail" class="form-label">{{__('Email:')}}</label>
										<input type="email" class="form-control @error('useremail') is-invalid @enderror" id="useremail" placeholder="Enter Email" name="useremail" value="{{old('useremail')}}" autofocus>
										@error('useremail')
										<span class="invalid-feedback" role="alert">
											<strong>{{ $message }}</strong>
										</span>
										@enderror
									</div>
									<div class="mb-3">
										<label for="userprofile" class="form-label">{{__('Profile:')}}</label>
										<input type="file" class="form-control @error('userprofile') is-invalid @enderror" id="userprofile"  name="userprofile">
										@error('userprofile')
										<span class="invalid-feedback" role="alert">
											<strong>{{$message}}</strong>
										</span>
										@enderror
									</div>

									<button type="submit" class="btn btn-primary" >Submit</button>
								</form>
							</div>

							<!-- Modal footer -->
							<div class="modal-footer">
								<button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
							</div>

						</div>
					</div>
				</div>
@endsection
@section('extra-js')
<script>
	$(document).ready(function(){
		$('.edit-post').on('click', function(){
			var id = $(this).attr('data-id');
			$.ajax({
				type: 'GET',
				url: baseUrl+'edit-user',
				data: {
					id: id
				},
				dataType: 'JSON',
				cache: false,
				success: function(response){
					let result = response.data;
					
					$("#myModal").modal('toggle');
					$.each(result, function(key, value){
						$('.modal-body #userid').val(value.id);
						$('.modal-body #username').val(value.data.name);
						$('.modal-body #useremail').val(value.data.email);
						$('.modal-body #userprofile').val(value.data.profile);
					});
					
				},
				error: function(error){
					console.log(error);	
				}
			});
		});
		$(".update_form").on("submit", function(){
			let formData = new FormData(this);
			$.ajax({
				type: 'POST',
				url: baseUrl+'update-user',
				data: formData,
				dataType: 'JSON',
				contentType: false,
				cache: false,
				processData: false,
				beforeSend: function(){

				},
				success: function(response){
					let result = response.id;
					alert(result);
				},
				error: function(errors){

				}

			});
		});
	});
</script>
@endsection