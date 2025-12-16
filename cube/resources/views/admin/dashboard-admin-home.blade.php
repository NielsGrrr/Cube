@extends('admin.dashboard-admin')

@section('admin-main')
    <h1 style="font-size: 2rem; font-weight: 900; font-style: italic; margin-bottom: 20px;">VUE D'ENSEMBLE</h1>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $totalVelos }}</div>
            <div class="stat-label">Vélos en catalogue</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $totalClients }}</div>
            <div class="stat-label">Clients Inscrits</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" style="color: #e30613;">0</div>
            <div class="stat-label">Commandes à traiter</div>
        </div>
    </div>
@endsection