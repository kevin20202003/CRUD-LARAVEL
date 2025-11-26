@extends('layouts.app')

@section('title', 'Crear Persona')

@section('content')
	<h1>Crear Persona</h1>

	@if ($errors->any())
		<div class="alert alert-danger">
			<ul class="mb-0">
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
	@endif

	<form action="{{ route('persona.store') }}" method="POST">
		@csrf
		<div class="mb-3">
			<label class="form-label">Nombre</label>
			<input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Email</label>
			<input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Fecha de Nacimiento</label>
			<input type="date" name="birthdate" class="form-control" value="{{ old('birthdate') }}">
		</div>
		<div class="mb-3">
			<label class="form-label">Contraseña</label>
			<input type="password" name="password" class="form-control" required>
		</div>

		<button class="btn btn-primary">Guardar</button>
		<a href="{{ route('persona.index') }}" class="btn btn-secondary">Cancelar</a>
	</form>
@endsection
