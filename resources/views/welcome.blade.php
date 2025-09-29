@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Bienvenido al Sistema MVC') }}</div>

                <div class="card-body">
                    <h1 class="mb-4">Sistema de Login y Registro</h1>
                    <p class="lead">Este es un sistema MVC completo con autenticación de usuarios implementado con Laravel y Bootstrap.</p>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Características del Sistema</h5>
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-check text-success"></i> Registro de usuarios</li>
                                        <li><i class="fas fa-check text-success"></i> Login seguro</li>
                                        <li><i class="fas fa-check text-success"></i> Logout</li>
                                        <li><i class="fas fa-check text-success"></i> Validación de formularios</li>
                                        <li><i class="fas fa-check text-success"></i> Protección de rutas</li>
                                        <li><i class="fas fa-check text-success"></i> Diseño responsive con Bootstrap</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Arquitectura MVC</h5>
                                    <ul class="list-unstyled">
                                        <li><strong>Modelos:</strong> User.php</li>
                                        <li><strong>Vistas:</strong> Blade templates con Bootstrap</li>
                                        <li><strong>Controladores:</strong> Auth controllers</li>
                                        <li><strong>Rutas:</strong> Web routes con middleware</li>
                                        <li><strong>Base de datos:</strong> MySQL con migraciones</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    @guest
                        <div class="alert alert-info mt-4">
                            <h5>¡Comienza ahora!</h5>
                            <p>Para probar el sistema, puedes:</p>
                            <div class="btn-group" role="group">
                                <a href="{{ route('register') }}" class="btn btn-primary">Registrarte</a>
                                <a href="{{ route('login') }}" class="btn btn-outline-primary">Iniciar Sesión</a>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-success mt-4">
                            <h5>¡Bienvenido, {{ Auth::user()->name }}!</h5>
                            <p>Has iniciado sesión correctamente en el sistema.</p>
                            <a href="{{ route('home') }}" class="btn btn-success">Ir al Dashboard</a>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
