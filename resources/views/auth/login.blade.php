@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg mt-5">
                <div class="card-body p-4">
                    <h3 class="card-title mb-3 text-center">Bienvenido</h3>
                    <p class="text-center text-muted">Ingresa tus credenciales para continuar</p>

                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember">Recordarme</label>
                            </div>
                            <a href="{{ route('password.request') }}" class="small">¿Olvidaste tu contraseña?</a>
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-primary btn-lg">Iniciar Sesión</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-3 text-muted small">
                ¿No tienes cuenta? Contacta al administrador para crear una.
            </div>
        </div>
    </div>

    @if($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: '¡Error en la autenticación!',
                text: "{{ $errors->first() }}",
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
@endsection
