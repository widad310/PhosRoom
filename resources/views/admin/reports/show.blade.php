@extends('layouts.admin')

@section('content')
<style>
    .report-detail-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 30px;
        background: #fff;
        box-shadow: 0 0 30px rgba(0,0,0,0.05);
        border-radius: 12px;
    }
    
    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eaeef2;
    }
    
    .report-title {
        font-size: 28px;
        font-weight: 600;
        color: #2c3e50;
        margin: 0;
    }
    
    .report-meta {
        color: #6c757d;
        font-size: 0.9em;
    }
    
    .back-link {
        display: inline-block;
        margin-bottom: 25px;
        color: #4e73df;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }
    
    .back-link:hover {
        color: #2a56c6;
        text-decoration: underline;
    }
    
    .summary-tiles {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    
    .summary-tile {
        background: #fff;
        border: 1px solid #eaeef2;
        border-radius: 10px;
        padding: 25px 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        text-align: center;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .summary-tile:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    
    .summary-tile .icon {
        font-size: 2.2em;
        margin-bottom: 12px;
        color: #4e73df;
    }
    
    .summary-tile-primary {
        border-left: 4px solid #4e73df;
    }
    
    .summary-tile-success {
        border-left: 4px solid #28a745;
    }
    
    .summary-tile-warning {
        border-left: 4px solid #ffc107;
    }
    
    .summary-tile-danger {
        border-left: 4px solid #dc3545;
    }
    
    .summary-tile-info {
        border-left: 4px solid #17a2b8;
    }
    
    .summary-tile-secondary {
        border-left: 4px solid #6c757d;
    }
    
    .summary-tile .value {
        font-size: 2.2em;
        font-weight: 700;
        color: #2c3e50;
        margin: 8px 0;
    }
    
    .summary-tile .label {
        color: #6c757d;
        font-size: 0.95em;
        margin-top: 5px;
    }
    
    .section-title {
        font-size: 22px;
        font-weight: 600;
        color: #2c3e50;
        margin: 50px 0 25px 0;
        padding-bottom: 12px;
        border-bottom: 1px solid #eaeef2;
        display: flex;
        align-items: center;
    }
    
    .section-title i {
        margin-right: 12px;
        font-size: 1.2em;
    }
    
    .chart-container {
        background: #fff;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 30px;
        border: 1px solid #eaeef2;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
    
    .bar-chart {
        margin: 20px 0;
    }
    
    .bar {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }
    
    .bar-label {
        min-width: 150px;
        color: #495057;
        font-size: 0.95em;
    }
    
    .bar-bg {
        flex: 1;
        background: #f1f3f9;
        border-radius: 8px;
        margin: 0 15px;
        height: 24px;
        position: relative;
        overflow: hidden;
    }
    
    .bar-fill {
        height: 100%;
        border-radius: 8px;
        transition: width 1s ease-out;
    }
    
    .bar-value {
        min-width: 50px;
        text-align: right;
        font-weight: 600;
        color: #2c3e50;
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin: 25px 0 40px 0;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        border: 1px solid #eaeef2;
    }
    
    .data-table th {
        background: #f8fafd;
        color: #495057;
        font-weight: 600;
        padding: 15px;
        text-align: left;
        border-bottom: 2px solid #eaeef2;
    }
    
    .data-table td {
        padding: 15px;
        border-bottom: 1px solid #eaeef2;
        color: #495057;
    }
    
    .data-table tr:last-child td {
        border-bottom: none;
    }
    
    .data-table tr:hover td {
        background-color: #f8fafd;
    }
    
    .pdf-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #4e73df;
        color: #fff;
        font-weight: 600;
        border-radius: 8px;
        padding: 12px 28px;
        font-size: 1.1em;
        margin: 0 0 30px 0;
        text-decoration: none;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(78, 115, 223, 0.2);
        border: none;
        cursor: pointer;
    }
    
    .pdf-btn:hover {
        background: #2a56c6;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(78, 115, 223, 0.3);
        color: #fff;
        text-decoration: none;
    }
    
    .pdf-btn i {
        margin-right: 8px;
        font-size: 1.2em;
    }
    
    .report-footer {
        margin-top: 50px;
        padding-top: 20px;
        border-top: 1px solid #eaeef2;
        text-align: center;
        color: #6c757d;
        font-size: 0.9em;
    }
    
    .badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.8em;
        font-weight: 600;
    }
    
    .badge-primary {
        background-color: #e3e9f7;
        color: #4e73df;
    }
    
    .badge-success {
        background-color: #e6f4ea;
        color: #28a745;
    }
    
    .badge-warning {
        background-color: #fff8e6;
        color: #ffc107;
    }
    
    .badge-danger {
        background-color: #fce8e8;
        color: #dc3545;
    }
    
    .badge-info {
        background-color: #e6f4f7;
        color: #17a2b8;
    }
    
    @media (max-width: 768px) {
        .report-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .report-title {
            margin-bottom: 10px;
        }
        
        .summary-tiles {
            grid-template-columns: 1fr 1fr;
        }
    }
    
    @media (max-width: 576px) {
        .summary-tiles {
            grid-template-columns: 1fr;
        }
        
        .report-detail-container {
            padding: 20px 15px;
        }
    }
</style>

<div class="report-detail-container">
    <a href="{{ route('admin.reports.index') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Retour aux rapports
    </a>

    <div class="report-header">
        <h1 class="report-title">Rapport {{ ucfirst($report->type) }}</h1>
        <div class="report-meta">
            Généré le {{ $report->date_generation->format('d/m/Y à H:i') }}
            <span class="badge badge-primary">ID #{{ $report->id }}</span>
        </div>
    </div>

    <div class="summary-tiles">
        <div class="summary-tile summary-tile-primary">
            <div class="icon"><i class="far fa-calendar-alt"></i></div>
            <div class="value">{{ $report->date_debut_periode->format('d/m/Y') }}</div>
            <div class="label">Début de période</div>
        </div>
        <div class="summary-tile summary-tile-primary">
            <div class="icon"><i class="far fa-calendar-alt"></i></div>
            <div class="value">{{ $report->date_fin_periode->format('d/m/Y') }}</div>
            <div class="label">Fin de période</div>
        </div>
        <div class="summary-tile summary-tile-info">
            <div class="icon"><i class="far fa-calendar-check"></i></div>
            <div class="value">{{ $report->date_debut_periode->diffInDays($report->date_fin_periode) + 1 }}</div>
            <div class="label">Jours analysés</div>
        </div>
        <div class="summary-tile summary-tile-success">
            <div class="icon"><i class="fas fa-calendar-day"></i></div>
            <div class="value">{{ $report->nb_reservations }}</div>
            <div class="label">Réservations</div>
        </div>
        <div class="summary-tile summary-tile-warning">
            <div class="icon"><i class="fas fa-chart-line"></i></div>
            <div class="value">{{ number_format($tauxOccupation, 1) }}%</div>
            <div class="label">Taux d'occupation</div>
        </div>
        <div class="summary-tile summary-tile-info">
            <div class="icon"><i class="fas fa-users"></i></div>
            <div class="value">{{ $statistiques['total_participants'] ?? 0 }}</div>
            <div class="label">Participants</div>
        </div>
    </div>

    <a href="{{ route('admin.reports.generate', ['id' => $report->id]) }}" class="pdf-btn">
        <i class="fas fa-file-pdf"></i> Télécharger le PDF
    </a>

    <h2 class="section-title">
        <i class="fas fa-chart-pie"></i> Statistiques détaillées
    </h2>
    
    <div class="summary-tiles">
        <div class="summary-tile summary-tile-success">
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <div class="value">{{ $statistiques['confirmees'] ?? 0 }}</div>
            <div class="label">Confirmées</div>
        </div>
        <div class="summary-tile summary-tile-warning">
            <div class="icon"><i class="fas fa-hourglass-half"></i></div>
            <div class="value">{{ $statistiques['en_attente'] ?? 0 }}</div>
            <div class="label">En attente</div>
        </div>
        <div class="summary-tile summary-tile-danger">
            <div class="icon"><i class="fas fa-times-circle"></i></div>
            <div class="value">{{ $statistiques['annulees'] ?? 0 }}</div>
            <div class="label">Annulées</div>
        </div>
        <div class="summary-tile summary-tile-primary">
            <div class="icon"><i class="fas fa-percentage"></i></div>
            <div class="value">{{ number_format($statistiques['taux_confirmation'] ?? 0, 1) }}%</div>
            <div class="label">Taux de confirmation</div>
        </div>
        <div class="summary-tile summary-tile-info">
            <div class="icon"><i class="far fa-clock"></i></div>
            <div class="value">{{ $statistiques['total_duree'] ?? 0 }}h</div>
            <div class="label">Heures réservées</div>
        </div>
        <div class="summary-tile summary-tile-info">
            <div class="icon"><i class="fas fa-clock"></i></div>
            <div class="value">{{ $statistiques['moyenne_duree'] ?? 0 }}h</div>
            <div class="label">Durée moyenne</div>
        </div>
        <div class="summary-tile summary-tile-secondary">
            <div class="icon"><i class="fas fa-coffee"></i></div>
            <div class="value">{{ $statistiques['avec_pause'] ?? 0 }}</div>
            <div class="label">Avec pause</div>
        </div>
    </div>

    @if($statutsReservations->count() > 0)
    <div class="chart-container">
        <h3 class="section-title">
            <i class="fas fa-chart-bar"></i> Répartition par statut
        </h3>
        <div class="bar-chart">
            @foreach($statutsReservations as $statut => $count)
            <div class="bar">
                <div class="bar-label">{{ ucfirst($statut) }}</div>
                <div class="bar-bg">
                    <div class="bar-fill" style="width: {{ ($count / max(1, $statistiques['total'])) * 100 }}%; background: linear-gradient(90deg, #4e73df, #6f8cea);"></div>
                </div>
                <div class="bar-value">{{ $count }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($dureesReservations->count() > 0)
    <div class="chart-container">
        <h3 class="section-title">
            <i class="fas fa-clock"></i> Répartition par durée
        </h3>
        <div class="bar-chart">
            @foreach($dureesReservations as $duree => $count)
            <div class="bar">
                <div class="bar-label">{{ ucfirst($duree) }}</div>
                <div class="bar-bg">
                    <div class="bar-fill" style="width: {{ ($count / max(1, $statistiques['total'])) * 100 }}%; background: linear-gradient(90deg, #17a2b8, #39c6dd);"></div>
                </div>
                <div class="bar-value">{{ $count }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($reservationsParJour->sum() > 0)
    <div class="chart-container">
        <h3 class="section-title">
            <i class="fas fa-calendar-week"></i> Répartition par jour de la semaine
        </h3>
        <div class="bar-chart">
            @foreach($reservationsParJour as $jour => $count)
            @if($count > 0)
            <div class="bar">
                <div class="bar-label">{{ $jour }}</div>
                <div class="bar-bg">
                    <div class="bar-fill" style="width: {{ ($count / max(1, $reservationsParJour->max())) * 100 }}%; background: linear-gradient(90deg, #ffc107, #ffd351);"></div>
                </div>
                <div class="bar-value">{{ $count }}</div>
            </div>
            @endif
            @endforeach
        </div>
    </div>
    @endif

    @if ($topSalles->count())
    <div class="chart-container">
        <h3 class="section-title">
            <i class="fas fa-building"></i> Salles les plus demandées
        </h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Salle</th>
                    <th>Nombre de réservations</th>
                    <th>Pourcentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($topSalles as $salle => $count)
                <tr>
                    <td>{{ $salle }}</td>
                    <td><strong>{{ $count }}</strong></td>
                    <td>{{ number_format(($count / max(1, $statistiques['total'])) * 100, 1) }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if ($topUtilisateurs->count())
    <div class="chart-container">
        <h3 class="section-title">
            <i class="fas fa-user-tie"></i> Utilisateurs les plus actifs
        </h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Nombre de réservations</th>
                    <th>Pourcentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($topUtilisateurs as $nomComplet => $count)
                <tr>
                    <td>{{ $nomComplet }}</td>
                    <td><strong>{{ $count }}</strong></td>
                    <td>{{ number_format(($count / max(1, $statistiques['total'])) * 100, 1) }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($equipementsPopulaires->count() > 0)
    <div class="chart-container">
        <h3 class="section-title">
            <i class="fas fa-laptop"></i> Équipements les plus demandés
        </h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Équipement</th>
                    <th>Quantité totale demandée</th>
                </tr>
            </thead>
            <tbody>
                @foreach($equipementsPopulaires as $equipement => $quantite)
                <tr>
                    <td>{{ $equipement }}</td>
                    <td><strong>{{ $quantite }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($report->contenu)
    <div class="chart-container">
        <h3 class="section-title">
            <i class="fas fa-file-alt"></i> Notes du rapport
        </h3>
        <div style="color:#495057; font-size:1.05em; line-height:1.6; padding: 0 10px;">
            {!! nl2br(e($report->contenu)) !!}
        </div>
    </div>
    @endif

    <div class="report-footer">
        <p>
            Ce rapport a été généré automatiquement par le système de réservation de salles.<br>
            <small>Dernière mise à jour : {{ $report->updated_at->format('d/m/Y à H:i') }}</small>
        </p>
    </div>
</div>
@endsection