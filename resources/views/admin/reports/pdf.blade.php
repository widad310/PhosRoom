<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Rapport {{ $report->type }} - {{ $report->date_generation->format('d/m/Y') }}</title>
    <style>
        body { 
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; 
            line-height: 1.6;
            color: #444;
            padding: 30px;
            background-color: #f9fafc;
        }
        .page-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eaeef2;
        }
        h2 {
            color: #3a5169;
            margin: 0 0 5px 0;
            font-size: 28px;
            font-weight: 600;
        }
        .subtitle {
            color: #6c757d;
            font-size: 0.95em;
            margin: 0;
        }
        .summary {
            background-color: #f8fafd;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #4e73df;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        .summary-item {
            padding: 5px;
        }
        .summary-item strong {
            display: block;
            color: #6c757d;
            font-size: 0.9em;
            margin-bottom: 5px;
        }
        .summary-item span {
            font-size: 1.1em;
            color: #2c3e50;
            font-weight: 500;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .stats-card {
            background: white;
            border: 1px solid #eaeef2;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .stats-card h4 {
            color: #4e73df;
            margin: 0 0 15px 0;
            font-size: 16px;
            font-weight: 600;
        }
        .stat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #f8f9fa;
        }
        .stat-item:last-child {
            border-bottom: none;
        }
        .stat-label {
            color: #6c757d;
            font-size: 0.9em;
        }
        .stat-value {
            font-weight: 600;
            color: #2c3e50;
        }
        .stat-value.success { color: #28a745; }
        .stat-value.warning { color: #ffc107; }
        .stat-value.danger { color: #dc3545; }
        .stat-value.primary { color: #4e73df; }
        table {
            width: 100%; 
            border-collapse: separate;
            border-spacing: 0;
            margin: 25px 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border-radius: 8px;
            overflow: hidden;
        }
        th {
            background-color: #4e73df;
            color: white;
            text-align: left;
            padding: 12px 15px;
            font-weight: 500;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eaeef2;
            vertical-align: top;
        }
        tr:nth-child(even) {
            background-color: #f8fafd;
        }
        tr:hover {
            background-color: #f1f5fd;
        }
        tr:last-child td {
            border-bottom: none;
        }
        .section-title {
            margin: 40px 0 20px 0;
            color: #3a5169;
            font-size: 20px;
            font-weight: 500;
            padding-bottom: 8px;
            border-bottom: 1px solid #eaeef2;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eaeef2;
            font-size: 0.85em;
            color: #6c757d;
            text-align: center;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.8em;
            font-weight: 500;
            background-color: #e3e9f7;
            color: #4e73df;
        }
        .progress-bar {
            width: 100%;
            height: 8px;
            background-color: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 5px;
        }
        .progress-fill {
            height: 100%;
            background-color: #4e73df;
            border-radius: 4px;
            transition: width 0.3s ease;
        }
        .chart-container {
            margin: 20px 0;
            padding: 15px;
            background-color: #f8fafd;
            border-radius: 8px;
        }
        .chart-bar {
            display: flex;
            align-items: center;
            margin: 8px 0;
        }
        .chart-label {
            min-width: 100px;
            font-size: 0.9em;
            color: #6c757d;
        }
        .chart-bar-fill {
            flex: 1;
            height: 20px;
            background-color: #4e73df;
            border-radius: 10px;
            margin: 0 10px;
            position: relative;
        }
        .chart-value {
            min-width: 50px;
            text-align: right;
            font-weight: 600;
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <div class="page-container">
        <div class="header">
            <h2>Rapport {{ ucfirst($report->type) }}</h2>
            <div class="subtitle">Synthèse détaillée des réservations sur la période</div>
        </div>

        <div class="summary">
            <div class="summary-item">
                <strong>Date de génération</strong>
                <span>{{ $report->date_generation->format('d/m/Y à H:i') }}</span>
            </div>
            <div class="summary-item">
                <strong>Période couverte</strong>
                <span>{{ $report->date_debut_periode->format('d/m/Y') }} au {{ $report->date_fin_periode->format('d/m/Y') }}</span>
            </div>
            <div class="summary-item">
                <strong>Total réservations</strong>
                <span style="color: #4e73df; font-weight: 600;">{{ $statistiques['total'] }}</span>
            </div>
            <div class="summary-item">
                <strong>Taux d'occupation</strong>
                <span style="color: #4e73df; font-weight: 600;">{{ number_format($tauxOccupation, 2) }}%</span>
            </div>
        </div>

        <!-- Statistiques détaillées -->
        <div class="stats-grid">
            <div class="stats-card">
                <h4>📊 Vue d'ensemble</h4>
                <div class="stat-item">
                    <span class="stat-label">Total réservations</span>
                    <span class="stat-value primary">{{ $statistiques['total'] }}</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Confirmées</span>
                    <span class="stat-value success">{{ $statistiques['confirmees'] }}</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">En attente</span>
                    <span class="stat-value warning">{{ $statistiques['en_attente'] }}</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Annulées</span>
                    <span class="stat-value danger">{{ $statistiques['annulees'] }}</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Taux de confirmation</span>
                    <span class="stat-value primary">{{ number_format($statistiques['taux_confirmation'], 1) }}%</span>
                </div>
            </div>

            <div class="stats-card">
                <h4> Participants</h4>
                <div class="stat-item">
                    <span class="stat-label">Total participants</span>
                    <span class="stat-value primary">{{ $statistiques['total_participants'] }}</span>
                </div>
                
            </div>

          

        <!-- Répartition par statut -->
        @if($statutsReservations->count() > 0)
        <h3 class="section-title"> Répartition par statut</h3>
        <div class="chart-container">
            @foreach($statutsReservations as $statut => $count)
            <div class="chart-bar">
                <div class="chart-label">{{ ucfirst($statut) }}</div>
                <div class="chart-bar-fill" style="width: {{ ($count / $statistiques['total']) * 100 }}%"></div>
                <div class="chart-value">{{ $count }}</div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Répartition par durée -->
        @if($dureesReservations->count() > 0)
        <h3 class="section-title"> Répartition par durée</h3>
        <div class="chart-container">
            @foreach($dureesReservations as $duree => $count)
            <div class="chart-bar">
                <div class="chart-label">{{ ucfirst($duree) }}</div>
                <div class="chart-bar-fill" style="width: {{ ($count / $statistiques['total']) * 100 }}%"></div>
                <div class="chart-value">{{ $count }}</div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Réservations par jour de la semaine -->
        @if($reservationsParJour->sum() > 0)
        <h3 class="section-title"> Répartition par jour de la semaine</h3>
        <div class="chart-container">
            @foreach($reservationsParJour as $jour => $count)
            @if($count > 0)
            <div class="chart-bar">
                <div class="chart-label">{{ $jour }}</div>
                <div class="chart-bar-fill" style="width: {{ ($count / $reservationsParJour->max()) * 100 }}%"></div>
                <div class="chart-value">{{ $count }}</div>
            </div>
            @endif
            @endforeach
        </div>
        @endif

        @if ($topSalles->count())
            <h3 class="section-title"> Salles les plus demandées</h3>
            <table>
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
                            <td>{{ number_format(($count / $statistiques['total']) * 100, 1) }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if ($topUtilisateurs->count())
            <h3 class="section-title"> Utilisateurs les plus actifs</h3>
            <table>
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
                            <td>{{ number_format(($count / $statistiques['total']) * 100, 1) }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if($equipementsPopulaires->count() > 0)
        <h3 class="section-title">🖥️ Équipements les plus demandés</h3>
        <table>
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
        @endif

        <div class="footer">
            <p><strong>Rapport généré automatiquement le {{ $report->date_generation->format('d/m/Y à H:i') }}</strong></p>
            <p>Système de Réservation de Salles - © {{ date('Y') }}</p>
            <p>Période analysée : {{ $statistiques['periode_jours'] }} jours</p>
        </div>
    </div>
</body>
</html>