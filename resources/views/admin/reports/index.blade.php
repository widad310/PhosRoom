@extends('layouts.admin')

@section('content')
<style>
    .reports-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #eaeef2;
    }

    .page-title {
        font-size: 28px;
        font-weight: bold;
        color: #2c3e50;
        margin: 0;
    }

    .btn-create {
        background-color: #4e73df;
        border-color: #4e73df;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-create:hover {
        background-color: #2e59d9;
        border-color: #2e59d9;
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
    }

    .reports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }

    .report-card {
        background: white;
        border: 1px solid #eaeef2;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .report-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .report-type {
        background-color: #e3e9f7;
        color: #4e73df;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8em;
        font-weight: 600;
        text-transform: uppercase;
    }

    .report-date {
        color: #6c757d;
        font-size: 0.9em;
    }

    .report-info {
        margin-bottom: 15px;
    }

    .report-info h4 {
        color: #2c3e50;
        margin: 0 0 10px 0;
        font-size: 16px;
    }

    .report-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-bottom: 15px;
    }

    .stat-item {
        text-align: center;
        padding: 8px;
        background-color: #f8f9fa;
        border-radius: 6px;
    }

    .stat-value {
        font-size: 1.2em;
        font-weight: 600;
        color: #4e73df;
        display: block;
    }

    .stat-label {
        font-size: 0.8em;
        color: #6c757d;
    }

    .report-actions {
        display: flex;
        gap: 10px;
    }

    .btn-action {
        flex: 1;
        padding: 8px 12px;
        border-radius: 6px;
        text-decoration: none;
        text-align: center;
        font-size: 0.9em;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-view {
        background-color: #28a745;
        color: white;
        border: 1px solid #28a745;
    }

    .btn-view:hover {
        background-color: #218838;
        color: white;
        text-decoration: none;
    }

    .btn-download {
        background-color: #17a2b8;
        color: white;
        border: 1px solid #17a2b8;
    }

    .btn-download:hover {
        background-color: #138496;
        color: white;
        text-decoration: none;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .empty-state h3 {
        color: #2c3e50;
        margin-bottom: 10px;
    }

    .pagination {
        margin-top: 30px;
        display: flex;
        justify-content: center;
    }

    @media (max-width: 768px) {
        .reports-grid {
            grid-template-columns: 1fr;
        }

        .page-header {
            flex-direction: column;
            gap: 15px;
            align-items: stretch;
        }

        .report-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="reports-container">
    <div class="page-header">
        <h1 class="page-title">📊 Rapports générés</h1>
        <a href="{{ route('admin.reports.create') }}" class="btn-create">
            ➕ Nouveau rapport
        </a>
    </div>

    @if($reports->count() > 0)
        <div class="reports-grid">
            @foreach($reports as $report)
                <div class="report-card">
                    <div class="report-header">
                        <span class="report-type">{{ ucfirst($report->type) }}</span>
                        <span class="report-date">{{ $report->date_generation->format('d/m/Y H:i') }}</span>
                    </div>

                    <div class="report-info">
                        <h4>Période analysée</h4>
                        <p>{{ $report->date_debut_periode->format('d/m/Y') }} - {{ $report->date_fin_periode->format('d/m/Y') }}</p>
                    </div>

                    <div class="report-stats">
                        <div class="stat-item">
                            <span class="stat-value">{{ $report->nb_reservations }}</span>
                            <span class="stat-label">Réservations</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value">{{ $report->date_debut_periode->diffInDays($report->date_fin_periode) + 1 }}</span>
                            <span class="stat-label">Jours</span>
                        </div>
                    </div>

                    @if($report->utilisateur)
                        <div class="report-info">
                            <small>Généré par: {{ $report->utilisateur->nom }} {{ $report->utilisateur->prenom }}</small>
                        </div>
                    @endif

                    <div class="report-actions">
                        <a href="{{ route('admin.reports.show', $report->id) }}" class="btn-action btn-view">
                            👁️ Voir
                        </a>
                        <a href="#" class="btn-action btn-download">
                            📥 Télécharger
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination">
            {{ $reports->links() }}
        </div>
    @else
        <div class="empty-state">
            <h3>📋 Aucun rapport généré</h3>
            <p>Vous n'avez pas encore généré de rapports. Commencez par créer votre premier rapport pour analyser les données de réservation.</p>
            <a href="{{ route('admin.reports.create') }}" class="btn-create" style="display: inline-block; margin-top: 20px;">
                🚀 Créer mon premier rapport
            </a>
        </div>
    @endif
</div>
@endsection 