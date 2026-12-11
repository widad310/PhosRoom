@extends('layouts.admin')

@section('content')
    <style>
        .report-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 25px;
            color: #2c3e50;
            text-align: center;
        }

        .description {
            background-color: #f8f9fa;
            border-left: 4px solid #4e73df;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 8px;
        }

        .description h3 {
            color: #4e73df;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .description p {
            color: #6c757d;
            margin-bottom: 0;
            line-height: 1.6;
        }

        .form-card {
            background: white;
            border: 1px solid #eaeef2;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #2c3e50;
            display: block;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #ddd;
            box-shadow: none;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        select.form-control,
        input.form-control {
            padding: 12px 15px;
            font-size: 16px;
        }

        .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2e59d9;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            margin-top: 20px;
            border-radius: 8px;
            padding: 10px 20px;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #5a6268;
        }

        .mb-3 {
            margin-bottom: 25px;
        }

        .input-group {
            position: relative;
        }

        .input-group .form-control {
            width: 100%;
        }

        .help-text {
            font-size: 0.85em;
            color: #6c757d;
            margin-top: 5px;
        }

        .type-option {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .type-option:hover {
            border-color: #4e73df;
            background-color: #f8f9fa;
        }

        .type-option.selected {
            border-color: #4e73df;
            background-color: #e3e9f7;
        }

        .type-option h4 {
            margin: 0 0 5px 0;
            color: #2c3e50;
            font-size: 16px;
        }

        .type-option p {
            margin: 0;
            color: #6c757d;
            font-size: 0.9em;
        }

        .loading {
            display: none;
            text-align: center;
            margin-top: 20px;
        }

        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #4e73df;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 0 auto 10px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 576px) {
            h1 {
                font-size: 22px;
            }

            .form-card {
                padding: 20px;
            }
        }
    </style>

    <div class="report-container">
        <h1>📊 Générer un rapport</h1>

        <div class="description">
            <h3>📋 Informations sur les rapports</h3>
            <p>Générez des rapports détaillés sur les réservations de salles. Les rapports incluent des statistiques complètes, des analyses par période, et des graphiques pour une meilleure compréhension de l'utilisation des salles.</p>
        </div>

        <div class="form-card">
            <form action="{{ route('admin.reports.generate') }}" method="POST" id="reportForm">
                @csrf

                <div class="mb-3">
                    <label>Type de rapport</label>
                    <div class="type-options">
                        <div class="type-option" data-type="mensuel">
                            <h4>📅 Rapport mensuel</h4>
                            <p>Analyse complète d'un mois spécifique avec toutes les statistiques détaillées.</p>
                        </div>
                        <div class="type-option" data-type="annuel">
                            <h4>📈 Rapport annuel</h4>
                            <p>Vue d'ensemble de l'année avec tendances et comparaisons.</p>
                        </div>
                        <div class="type-option" data-type="personnalise">
                            <h4>🎯 Rapport personnalisé</h4>
                            <p>Période sur mesure selon vos besoins spécifiques.</p>
                        </div>
                    </div>
                    <select name="type" id="reportType" class="form-control" required style="display: none;">
                        <option value="" disabled selected>-- Sélectionnez un type --</option>
                        <option value="mensuel">Mensuel</option>
                        <option value="annuel">Annuel</option>
                        <option value="personnalise">Personnalisé</option>
                    </select>
                </div>

                <!-- Pour mensuel : mois + année -->
                <div class="mb-3" id="mensuelInput" style="display:none;">
                    <label>📅 Mois et année</label>
                    <input type="month" name="mois" class="form-control" value="{{ date('Y-m') }}">
                    <div class="help-text">Sélectionnez le mois et l'année pour analyser</div>
                </div>

                <!-- Pour annuel : année seulement -->
                <div class="mb-3" id="annuelInput" style="display:none;">
                    <label>📈 Année</label>
                    <input type="number" name="annee" min="2000" max="2100" step="1" class="form-control" placeholder="Ex: 2025" value="{{ date('Y') }}">
                    <div class="help-text">Sélectionnez l'année à analyser</div>
                </div>

                <!-- Pour personnalisé : date début + date fin -->
                <div id="personnaliseInputs" style="display:none;">
                    <div class="mb-3">
                        <label>📅 Date de début</label>
                        <input type="date" name="date_debut" class="form-control">
                        <div class="help-text">Date de début de la période d'analyse</div>
                    </div>
                    <div class="mb-3">
                        <label>📅 Date de fin</label>
                        <input type="date" name="date_fin" class="form-control">
                        <div class="help-text">Date de fin de la période d'analyse</div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" id="generateBtn">
                    <span class="btn-text">🚀 Générer le rapport</span>
                    <span class="btn-loading" style="display: none;">
                        <div class="spinner"></div>
                        Génération en cours...
                    </span>
                </button>
            </form>
        </div>

        <div class="text-center">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                ← Retour au dashboard
            </a>
        </div>

        <div class="loading" id="loading">
            <div class="spinner"></div>
            <p>Génération du rapport en cours...</p>
        </div>
    </div>

    <script>
        const reportType = document.getElementById('reportType');
        const mensuelInput = document.getElementById('mensuelInput');
        const annuelInput = document.getElementById('annuelInput');
        const personnaliseInputs = document.getElementById('personnaliseInputs');
        const typeOptions = document.querySelectorAll('.type-option');
        const form = document.getElementById('reportForm');
        const generateBtn = document.getElementById('generateBtn');
        const btnText = generateBtn.querySelector('.btn-text');
        const btnLoading = generateBtn.querySelector('.btn-loading');

        // Gestion des options de type
        typeOptions.forEach(option => {
            option.addEventListener('click', function() {
                // Retirer la sélection précédente
                typeOptions.forEach(opt => opt.classList.remove('selected'));
                
                // Sélectionner l'option cliquée
                this.classList.add('selected');
                
                // Mettre à jour le select caché
                const type = this.dataset.type;
                reportType.value = type;
                
                // Afficher les champs appropriés
                toggleInputs();
            });
        });

        function toggleInputs() {
            mensuelInput.style.display = 'none';
            annuelInput.style.display = 'none';
            personnaliseInputs.style.display = 'none';

            // Clear all inputs when changing type
            mensuelInput.querySelector('input').value = '';
            annuelInput.querySelector('input').value = '';
            personnaliseInputs.querySelectorAll('input').forEach(i => i.value = '');

            switch(reportType.value) {
                case 'mensuel':
                    mensuelInput.style.display = 'block';
                    mensuelInput.querySelector('input').setAttribute('required', 'required');
                    annuelInput.querySelector('input').removeAttribute('required');
                    personnaliseInputs.querySelectorAll('input').forEach(i => i.removeAttribute('required'));
                    break;
                case 'annuel':
                    annuelInput.style.display = 'block';
                    annuelInput.querySelector('input').setAttribute('required', 'required');
                    mensuelInput.querySelector('input').removeAttribute('required');
                    personnaliseInputs.querySelectorAll('input').forEach(i => i.removeAttribute('required'));
                    break;
                case 'personnalise':
                    personnaliseInputs.style.display = 'block';
                    personnaliseInputs.querySelectorAll('input').forEach(i => i.setAttribute('required', 'required'));
                    mensuelInput.querySelector('input').removeAttribute('required');
                    annuelInput.querySelector('input').removeAttribute('required');
                    break;
                default:
                    // Aucun
                    mensuelInput.querySelector('input').removeAttribute('required');
                    annuelInput.querySelector('input').removeAttribute('required');
                    personnaliseInputs.querySelectorAll('input').forEach(i => i.removeAttribute('required'));
            }
        }

        // Gestion de la soumission du formulaire
        form.addEventListener('submit', function(e) {
            if (!reportType.value) {
                e.preventDefault();
                alert('Veuillez sélectionner un type de rapport');
                return;
            }

            // Afficher l'état de chargement
            btnText.style.display = 'none';
            btnLoading.style.display = 'inline-block';
            generateBtn.disabled = true;
        });

        // Initialisation
        window.addEventListener('DOMContentLoaded', function() {
            // Sélectionner le type mensuel par défaut
            const defaultOption = document.querySelector('[data-type="mensuel"]');
            if (defaultOption) {
                defaultOption.click();
            }
        });
    </script>
@endsection
