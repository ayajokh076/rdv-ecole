@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')
@section('title', 'Statistiques')
@section('page-title', 'Statistiques et rapports')
@section('page-subtitle', 'Vue globale des activités de RDV École.')

@section('styles')
<style>
    .year-filter {
        background: white;
        border: 1px solid #E8EEEA;
        border-radius: 15px;
        padding: 20px 23px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .filter-info {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .filter-info label {
        font-size: 13px;
        font-weight: 700;
        color: #354B50;
    }

    .filter-info small {
        font-size: 11px;
        color: #8A9992;
    }

    .filter-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .year-filter select {
        min-width: 130px;
        padding: 11px 14px;
        border: 1px solid #E1E9E4;
        border-radius: 9px;
        background: white;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        color: #354B50;
        cursor: pointer;
    }

    .year-filter select:focus {
        border-color: #477C69;
    }

    .btn-pdf {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 18px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: .2s;
        background: #F8EEEE;
        color: #B45B5B;
        text-decoration: none;
    }

    .btn-pdf:hover {
        background: #F2DDDD;
    }

    .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .section-heading h2 {
        font-size: 16px;
        font-weight: 800;
        color: #354B50;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border: 1px solid #E8EEEA;
        border-radius: 15px;
        padding: 21px;
        transition: .2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 20px rgba(53, 75, 80, .05);
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 16px;
    }

    .icon-green { background: #E8F1EC; }
    .icon-blue { background: #E9F1F8; }
    .icon-orange { background: #FFF3E3; }
    .icon-purple { background: #F1EAF8; }

    .stat-card p {
        color: #8A9992;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .stat-card h2 {
        font-size: 27px;
        font-weight: 800;
        color: #354B50;
    }

    .status-section {
        margin-bottom: 25px;
    }

    .status-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 13px;
    }

    .status-card {
        background: white;
        padding: 18px;
        border: 1px solid #E8EEEA;
        border-radius: 13px;
    }

    .status-card p {
        font-size: 11px;
        color: #8A9992;
        margin-bottom: 9px;
    }

    .status-card h3 {
        font-size: 23px;
        font-weight: 800;
        color: #354B50;
    }

    .percentage-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 25px;
    }

    .percentage-card {
        background: white;
        border: 1px solid #E8EEEA;
        border-radius: 15px;
        padding: 22px;
    }

    .percentage-card p {
        color: #8A9992;
        font-size: 12px;
        margin-bottom: 9px;
    }

    .percentage-card h2 {
        font-size: 27px;
        font-weight: 800;
        color: #354B50;
    }

    .progress {
        height: 8px;
        background: #EDF2EF;
        border-radius: 20px;
        overflow: hidden;
        margin-top: 15px;
    }

    .progress span {
        display: block;
        height: 100%;
        border-radius: 20px;
        transition: width .4s ease;
    }

    .progress-green { background: #477C69; }
    .progress-red { background: #C66B6B; }

    .charts-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 18px;
        margin-bottom: 25px;
    }

    .chart-card {
        background: white;
        border: 1px solid #E8EEEA;
        border-radius: 15px;
        padding: 23px;
        min-width: 0;
    }

    .chart-card h2 {
        font-size: 16px;
        font-weight: 800;
        color: #354B50;
        margin-bottom: 20px;
    }

    .chart-container {
        position: relative;
        height: 290px;
        width: 100%;
    }

    .table-card {
        background: white;
        border: 1px solid #E8EEEA;
        border-radius: 15px;
        padding: 23px;
    }

    .table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 20px;
    }

    .table-header h2 {
        font-size: 16px;
        font-weight: 800;
        color: #354B50;
    }

    .table-label {
        background: #E8F1EC;
        color: #477C69;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .table-wrapper table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .table-wrapper th {
        background: #F7F9F7;
        color: #87958E;
        text-align: left;
        font-size: 10px;
        padding: 15px 12px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: .4px;
    }

    .table-wrapper td {
        padding: 15px 12px;
        border-bottom: 1px solid #EFF2EF;
        font-size: 12px;
        color: #71817A;
    }

    .table-wrapper tbody tr:hover {
        background: #FCFDFC;
    }

    .table-wrapper tbody tr:last-child td {
        border-bottom: none;
    }

    .subject {
        color: #354B50 !important;
        font-weight: 700;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .Pending {
        background: #FFF3E3;
        color: #B87912;
    }

    .Accepted {
        background: #E8F5EC;
        color: #31744B;
    }

    .Refused {
        background: #FFF0EE;
        color: #B74D43;
    }

    .Cancelled {
        background: #EEF0F5;
        color: #737B91;
    }

    .Completed {
        background: #E9F1F8;
        color: #557C9E;
    }

    .empty {
        text-align: center;
        padding: 35px !important;
        color: #87958E !important;
    }

    @media(max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .status-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .charts-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 800px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .main {
            padding: 22px 16px;
        }
    }

    @media(max-width: 550px) {
        .stats-grid,
        .percentage-grid {
            grid-template-columns: 1fr;
        }

        .status-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .year-filter {
            align-items: flex-start;
            flex-direction: column;
        }

        .filter-actions {
            width: 100%;
        }

        .filter-actions select,
        .filter-actions a {
            flex: 1;
        }

        .chart-container {
            height: 250px;
        }

        .table-card,
        .chart-card {
            padding: 16px;
        }
    }
</style>
@endsection

@section('content')

{{-- FILTRE PAR ANNÉE --}}

<form action="{{ route('statistics.index') }}" method="GET" class="year-filter">

    <div class="filter-info">
        <label for="year">Année des statistiques</label>
        <small>Choisissez une année pour consulter les rapports.</small>
    </div>

    <div class="filter-actions">

        <select name="year" id="year" onchange="this.form.submit()">

            @for($y = now()->year; $y >= now()->year - 5; $y--)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                    {{ $y }}
                </option>
            @endfor

        </select>

        <a href="{{ route('pdf.statistics', ['year' => $year]) }}" class="btn-pdf">
            ↓ Télécharger PDF
        </a>

    </div>

</form>


{{-- STATISTIQUES GÉNÉRALES --}}

<div class="section-heading">
    <h2>Vue générale</h2>
</div>

<section class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon icon-blue">👨‍🎓</div>
        <p>Total étudiants</p>
        <h2>{{ $totalStudents }}</h2>
    </div>

    <div class="stat-card">
        <div class="stat-icon icon-purple">👨‍🏫</div>
        <p>Total professeurs</p>
        <h2>{{ $totalProfessors }}</h2>
    </div>

    <div class="stat-card">
        <div class="stat-icon icon-green">📅</div>
        <p>Total rendez-vous</p>
        <h2>{{ $totalAppointments }}</h2>
    </div>

    <div class="stat-card">
        <div class="stat-icon icon-orange">⏳</div>
        <p>En attente</p>
        <h2>{{ $pendingAppointments }}</h2>
    </div>

</section>


{{-- RENDEZ-VOUS PAR STATUT --}}

<section class="status-section">

    <div class="section-heading">
        <h2>Rendez-vous par statut</h2>
    </div>

    <div class="status-grid">

        <div class="status-card">
            <p>En attente</p>
            <h3>{{ $pendingAppointments }}</h3>
        </div>

        <div class="status-card">
            <p>Acceptés</p>
            <h3>{{ $acceptedAppointments }}</h3>
        </div>

        <div class="status-card">
            <p>Refusés</p>
            <h3>{{ $refusedAppointments }}</h3>
        </div>

        <div class="status-card">
            <p>Annulés</p>
            <h3>{{ $cancelledAppointments }}</h3>
        </div>

        <div class="status-card">
            <p>Terminés</p>
            <h3>{{ $completedAppointments }}</h3>
        </div>

    </div>

</section>


{{-- POURCENTAGES --}}

<div class="section-heading">
    <h2>Taux de traitement</h2>
</div>

<section class="percentage-grid">

    <div class="percentage-card">
        <p>Taux d'acceptation</p>
        <h2>{{ $acceptedPercentage }}%</h2>

        <div class="progress">
            <span class="progress-green"
                  style="width: {{ min(100, max(0, $acceptedPercentage)) }}%;"></span>
        </div>
    </div>

    <div class="percentage-card">
        <p>Taux de refus</p>
        <h2>{{ $refusedPercentage }}%</h2>

        <div class="progress">
            <span class="progress-red"
                  style="width: {{ min(100, max(0, $refusedPercentage)) }}%;"></span>
        </div>
    </div>

</section>


{{-- GRAPHIQUES --}}

<div class="section-heading">
    <h2>Analyse graphique</h2>
</div>

<section class="charts-grid">

    <div class="chart-card">
        <h2>Évolution des rendez-vous par mois</h2>

        <div class="chart-container">
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>

    <div class="chart-card">
        <h2>Répartition par statut</h2>

        <div class="chart-container">
            <canvas id="statusChart"></canvas>
        </div>
    </div>

</section>


{{-- DERNIERS RENDEZ-VOUS --}}

<section class="table-card">

    <div class="table-header">
        <h2>Derniers rendez-vous</h2>
        <span class="table-label">Activité récente</span>
    </div>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Sujet</th>
                    <th>Étudiant</th>
                    <th>Professeur / Service</th>
                    <th>Date</th>
                    <th>Statut</th>
                </tr>
            </thead>

            <tbody>

                @forelse($recentAppointments as $appointment)

                    <tr>

                        <td class="subject">
                            {{ $appointment->subject }}
                        </td>

                        <td>
                            {{ $appointment->student?->user?->name ?? 'Non disponible' }}
                        </td>

                        <td>
                            {{ $appointment->professor?->user?->name
                                ?? $appointment->administrativeService?->name
                                ?? 'Non spécifié' }}
                        </td>

                        <td>
                            {{ $appointment->appointment_date->format('d/m/Y') }}
                        </td>

                        <td>
                            <span class="status {{ $appointment->status }}">
                                @switch($appointment->status)
                                    @case('Pending')
                                        En attente
                                        @break

                                    @case('Accepted')
                                        Accepté
                                        @break

                                    @case('Refused')
                                        Refusé
                                        @break

                                    @case('Cancelled')
                                        Annulé
                                        @break

                                    @case('Completed')
                                        Terminé
                                        @break

                                    @default
                                        {{ $appointment->status }}
                                @endswitch
                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="empty">
                            Aucun rendez-vous enregistré.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const monthlyLabels = @json($monthlyLabels);
    const monthlyData = @json($monthlyData);

    const statusLabels = @json($statusLabels);
    const statusData = @json($statusData);

    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: monthlyLabels,
            datasets: [{
                label: 'Nombre de rendez-vous',
                data: monthlyData,
                backgroundColor: '#477C69',
                borderRadius: 7,
                maxBarThickness: 35
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusData,
                backgroundColor: [
                    '#D9A441',
                    '#477C69',
                    '#C66B6B',
                    '#9299AA',
                    '#557C9E'
                ],
                borderWidth: 2,
                borderColor: '#FFFFFF'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endsection
