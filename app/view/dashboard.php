{{-- dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Título y bienvenida -->
    <div class="row mb-4">
        <div class="col">
            <h1 class="display-6">Dashboard</h1>
            <p class="lead">Bienvenido/a, {{ Auth::user()->name }}!</p>
        </div>
    </div>

    <!-- Cards de métricas -->
    <div class="row mb-4">
        <!-- Card 1 -->
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h5 class="card-title">Usuarios</h5>
                    <p class="display-4">1,024</p>
                    <small class="d-block">+12% este mes</small>
                </div>
            </div>
        </div>
        
        <!-- Card 2 -->
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <h5 class="card-title">Ventas</h5>
                    <p class="display-4">$24.8k</p>
                    <small class="d-block">+18% este mes</small>
                </div>
            </div>
        </div>
        
        <!-- Card 3 -->
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <h5 class="card-title">Pedidos</h5>
                    <p class="display-4">356</p>
                    <small class="d-block">+5% este mes</small>
                </div>
            </div>
        </div>
        
        <!-- Card 4 -->
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-dark shadow">
                <div class="card-body">
                    <h5 class="card-title">Tickets</h5>
                    <p class="display-4">42</p>
                    <small class="d-block">-3% este mes</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfico y tabla -->
    <div class="row">
        <!-- Gráfico (usando Chart.js) -->
        <div class="col-md-8 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    Ventas Mensuales
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="250"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Tabla de actividad reciente -->
        <div class="col-md-4 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    Actividad Reciente
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Nuevo pedido #1256</span>
                        <small class="text-muted">Hace 2 min</small>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Usuario registrado</span>
                        <small class="text-muted">Hace 15 min</small>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Pago completado</span>
                        <small class="text-muted">Hace 1 hora</small>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Actualización de sistema</span>
                        <small class="text-muted">Ayer</small>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Script para el gráfico
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                datasets: [{
                    label: 'Ventas 2023',
                    data: [6500, 12500, 9800, 18000, 21000, 24800],
                    borderColor: '#0d6efd',
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
</script>
@endpush