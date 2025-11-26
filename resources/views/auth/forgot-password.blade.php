@extends('layouts.app')

@section('title', 'Olvidaste tu Contraseña')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg mt-5">
                <div class="card-body p-4">
                    <h3 class="card-title mb-3 text-center">Recuperar Contraseña</h3>
                    <p class="text-center text-muted">Ingresa tu email para recibir las instrucciones de reseteo</p>

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email') }}" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-primary btn-lg">Enviar Instrucciones</button>
                        </div>
                    </form>

                    <hr class="my-3">

                    <div class="text-center">
                        <a href="{{ route('login') }}" class="small">Volver al inicio de sesión</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: '¡Error!',
                text: "{{ $errors->first() }}",
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        </script>
    @endif

    @if(session('message'))
        <script>
            Swal.fire({
                icon: 'info',
                title: '¡Token Generado!',
                text: "{{ session('message') }}",
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
@endsection
