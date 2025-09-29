@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="auth-card" style="max-width: 800px; margin: 0 auto;">
                <div class="auth-header">
                    <h2>{{ __('¡Bienvenido!') }}</h2>
                    <p>{{ __('Has iniciado sesión correctamente') }}</p>
                </div>

                <div class="auth-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert" style="border-radius: 12px; border: none; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                                <div class="card-body text-center p-4">
                                    <div class="mb-3">
                                        <div style="width: 60px; height: 60px; background: var(--background-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                            <svg width="24" height="24" fill="white" viewBox="0 0 24 24">
                                                <path d="M12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2ZM21 9V7L15 1H5C3.89 1 3 1.89 3 3V21C3 22.11 3.89 23 5 23H19C20.11 23 21 22.11 21 21V9M19 21H5V3H13V9H19Z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <h5 class="card-title">{{ __('Perfil') }}</h5>
                                    <p class="card-text text-muted">{{ __('Gestiona tu información personal') }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                                <div class="card-body text-center p-4">
                                    <div class="mb-3">
                                        <div style="width: 60px; height: 60px; background: var(--background-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                            <svg width="24" height="24" fill="white" viewBox="0 0 24 24">
                                                <path d="M12,2A3,3 0 0,1 15,5V7A3,3 0 0,1 12,10A3,3 0 0,1 9,7V5A3,3 0 0,1 12,2M12,4A1,1 0 0,0 11,5V7A1,1 0 0,0 12,8A1,1 0 0,0 13,7V5A1,1 0 0,0 12,4M21,12A9,9 0 0,1 12,21A9,9 0 0,1 3,12A9,9 0 0,1 12,3A9,9 0 0,1 21,12M19,12A7,7 0 0,0 12,5A7,7 0 0,0 5,12A7,7 0 0,0 12,19A7,7 0 0,0 19,12Z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <h5 class="card-title">{{ __('Configuración') }}</h5>
                                    <p class="card-text text-muted">{{ __('Ajusta tus preferencias') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <div class="alert" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 12px;">
                            <strong>{{ __('¡Hola, ') }}{{ Auth::user()->name }}!</strong><br>
                            {{ __('Estás conectado y listo para comenzar.') }}
                        </div>
                    </div>

                    <div class="auth-links">
                        <a href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           style="color: #ef4444; font-weight: 600;">
                            {{ __('Cerrar Sesión') }}
                        </a>
                        
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
