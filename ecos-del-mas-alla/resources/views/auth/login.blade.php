@extends('layouts.app')

@section('content')
    <section class="auth-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="auth-card">
                        <div class="auth-card__header">
                            <p class="auth-eyebrow">Acceso seguro</p>
                            <h1 class="auth-title">Inicia sesión</h1>
                            <p class="auth-subtitle">Ingresa con las credenciales asignadas para continuar con la investigación.</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}" class="auth-form">
                            @csrf

                            <div class="auth-field">
                                <label for="email" class="auth-label">Correo electrónico</label>
                                <div class="auth-input-wrapper @error('email') has-error @enderror">
                                    <i class="bi bi-envelope-fill"></i>
                                    <input
                                        id="email"
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        autofocus
                                        placeholder="investigador@ecos.com"
                                        class="auth-input"
                                    >
                                </div>
                                @error('email')
                                    <span class="auth-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="auth-field">
                                <label for="password" class="auth-label">Contraseña</label>
                                <div class="auth-input-wrapper @error('password') has-error @enderror">
                                    <i class="bi bi-lock-fill"></i>
                                    <input
                                        id="password"
                                        type="password"
                                        name="password"
                                        required
                                        placeholder="********"
                                        class="auth-input"
                                    >
                                </div>
                                @error('password')
                                    <span class="auth-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="auth-options">
                                <label class="auth-remember">
                                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <span>Recordarme</span>
                                </label>
                                <a href="{{ route('home') }}" class="auth-link">Volver al inicio</a>
                            </div>

                            <button type="submit" class="btn-paranormal w-100">Ingresar al portal</button>
                        </form>

                        <div class="auth-footnote">
                            <p>¿No tienes credenciales? Ponte en contacto con el administrador del proyecto.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

