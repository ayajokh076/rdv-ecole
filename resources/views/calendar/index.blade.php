@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')
@section('title', 'Calendrier des rendez-vous')
@section('page-title', 'Calendrier des rendez-vous')
@section('page-subtitle', 'Consultez les rendez-vous par jour, semaine ou mois.')

@section('styles')
<style>
    .calendar-card {
        background: white;
        border: 1px solid #E8EEEA;
        border-radius: 15px;
        padding: 23px;
        margin-bottom: 22px;
    }

    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .toolbar h2 {
        font-size: 18px;
        font-weight: 800;
        color: #354B50;
    }

    .filters {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .filters select,
    .filters input {
        padding: 11px 13px;
        border: 1px solid #E1E9E4;
        border-radius: 9px;
        outline: none;
        background: white;
        font-family: inherit;
        font-size: 13px;
        color: #354B50;
    }

    .filters select:focus,
    .filters input:focus {
        border-color: #477C69;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 16px;
        border-radius: 9px;
        border: none;
        cursor: pointer;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
        text-decoration: none;
    }

    .btn-primary {
        background: #477C69;
        color: white;
    }

    .btn-primary:hover {
        background: #35664D;
    }

    .btn-light {
        background: #E8F1EC;
        color: #477C69;
    }

    .btn-light:hover {
        background: #DDEAE3;
    }

    .navigation {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .navigation h3 {
        font-size: 16px;
        font-weight: 700;
        color: #354B50;
    }

    .nav-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .legend {
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        margin-top: 22px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #71817A;
        font-size: 12px;
    }

    .dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
    }

    .pending-dot { background: #E6A23C; }
    .accepted-dot { background: #35A879; }
    .refused-dot { background: #DF6262; }
    .cancelled-dot { background: #9299AA; }
    .completed-dot { background: #6574C9; }

    .appointments {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 16px;
        margin-top: 22px;
    }

    .appointment {
        border: 1px solid #E8EEEA;
        border-left: 4px solid #E6A23C;
        border-radius: 12px;
        padding: 18px;
        background: white;
        min-width: 0;
    }

    .appointment.Accepted {
        border-left-color: #35A879;
    }

    .appointment.Refused {
        border-left-color: #DF6262;
    }

    .appointment.Cancelled {
        border-left-color: #9299AA;
    }

    .appointment.Completed {
        border-left-color: #6574C9;
    }

    .appointment-top {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        align-items: flex-start;
        margin-bottom: 14px;
    }

    .appointment h3 {
        font-size: 15px;
        margin-bottom: 5px;
        color: #354B50;
        overflow-wrap: anywhere;
    }

    .appointment small {
        color: #929F98;
        font-size: 11px;
    }

    .status {
        font-size: 10px;
        font-weight: 700;
        padding: 6px 9px;
        border-radius: 20px;
        background: #FFF3DF;
        color: #B87912;
        white-space: nowrap;
    }

    .status.Accepted {
        background: #E4F7EE;
        color: #16834E;
    }

    .status.Refused {
        background: #FFF0F0;
        color: #C03939;
    }

    .status.Cancelled {
        background: #EEF0F5;
        color: #737B91;
    }

    .status.Completed {
        background: #EDF0FF;
        color: #5369DF;
    }

    .details {
        border-top: 1px solid #EFF2EF;
        padding-top: 12px;
        color: #71817A;
        font-size: 12px;
        line-height: 1.9;
        overflow-wrap: anywhere;
    }

    .details strong {
        color: #354B50;
    }

    .empty {
        text-align: center;
        padding: 45px 15px;
        color: #87958E;
        background: #F7F9F7;
        border-radius: 10px;
        grid-column: 1 / -1;
    }

    @media(max-width: 700px) {
        .toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .filters {
            width: 100%;
        }

        .filters select,
        .filters input,
        .filters button {
            width: 100%;
        }

        .navigation {
            align-items: flex-start;
            flex-direction: column;
        }

        .appointment-top {
            flex-direction: column;
        }
    }
</style>
@endsection

@section('content')

<section class="calendar-card">

    <div class="toolbar">

        <h2>Planning des rendez-vous</h2>

        <form action="{{ route('calendar.index') }}" method="GET" class="filters">

            <select name="view" onchange="this.form.submit()">
                <option value="day" {{ $view === 'day' ? 'selected' : '' }}>Jour</option>
                <option value="week" {{ $view === 'week' ? 'selected' : '' }}>Semaine</option>
                <option value="month" {{ $view === 'month' ? 'selected' : '' }}>Mois</option>
            </select>

            <input
                type="date"
                name="date"
                value="{{ $date->format('Y-m-d') }}"
                onchange="this.form.submit()"
            >

            <select name="status" onchange="this.form.submit()">
                <option value="">Tous les statuts</option>
                <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>En attente</option>
                <option value="Accepted" {{ request('status') === 'Accepted' ? 'selected' : '' }}>Accepté</option>
                <option value="Refused" {{ request('status') === 'Refused' ? 'selected' : '' }}>Refusé</option>
                <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>Annulé</option>
                <option value="Completed" {{ request('status') === 'Completed' ? 'selected' : '' }}>Terminé</option>
            </select>

            <button type="submit" class="btn btn-primary">
                Filtrer
            </button>

        </form>

    </div>

    <div class="navigation">

        <div class="nav-buttons">

            <a href="{{ route('calendar.index', ['view' => $view, 'date' => $previousDate->format('Y-m-d'), 'status' => request('status')]) }}"
               class="btn btn-light">
                ← Précédent
            </a>

            <a href="{{ route('calendar.index', ['view' => $view, 'date' => now()->format('Y-m-d'), 'status' => request('status')]) }}"
               class="btn btn-primary">
                Aujourd'hui
            </a>

            <a href="{{ route('calendar.index', ['view' => $view, 'date' => $nextDate->format('Y-m-d'), 'status' => request('status')]) }}"
               class="btn btn-light">
                Suivant →
            </a>

        </div>

        <h3>
            @if($view === 'day')
                {{ $date->translatedFormat('d F Y') }}
            @elseif($view === 'week')
                Du {{ $startDate->format('d/m/Y') }} au {{ $endDate->format('d/m/Y') }}
            @else
                {{ $date->translatedFormat('F Y') }}
            @endif
        </h3>

    </div>

    <div class="legend">

        <div class="legend-item">
            <span class="dot pending-dot"></span>
            En attente
        </div>

        <div class="legend-item">
            <span class="dot accepted-dot"></span>
            Accepté
        </div>

        <div class="legend-item">
            <span class="dot refused-dot"></span>
            Refusé
        </div>

        <div class="legend-item">
            <span class="dot cancelled-dot"></span>
            Annulé
        </div>

        <div class="legend-item">
            <span class="dot completed-dot"></span>
            Terminé
        </div>

    </div>

</section>


<section class="calendar-card">

    <div class="toolbar">

        <h2>Rendez-vous de la période</h2>

        <span style="color:#87958E;font-size:13px;">
            {{ $appointments->count() }} rendez-vous
        </span>

    </div>

    <div class="appointments">

        @forelse($appointments as $appointment)

            <article class="appointment {{ $appointment->status }}">

                <div class="appointment-top">

                    <div>
                        <h3>{{ $appointment->subject }}</h3>

                        <small>
                            {{ $appointment->appointment_date->format('d/m/Y') }}
                            —
                            {{ \Carbon\Carbon::parse($appointment->start_time)->format('H:i') }}
                            à
                            {{ \Carbon\Carbon::parse($appointment->end_time)->format('H:i') }}
                        </small>
                    </div>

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

                </div>

                <div class="details">

                    <div>
                        <strong>Étudiant :</strong>
                        {{ $appointment->student?->user?->name ?? 'Non disponible' }}
                    </div>

                    <div>
                        <strong>Professeur :</strong>
                        {{ $appointment->professor?->user?->name ?? 'Non spécifié' }}
                    </div>

                    <div>
                        <strong>Service :</strong>
                        {{ $appointment->administrativeService?->name ?? 'Non spécifié' }}
                    </div>

                    <div>
                        <strong>Salle :</strong>
                        {{ $appointment->room?->name ?? 'Non attribuée' }}
                    </div>

                    @if($appointment->description)
                        <div>
                            <strong>Description :</strong>
                            {{ $appointment->description }}
                        </div>
                    @endif

                </div>

            </article>

        @empty

            <div class="empty">
                Aucun rendez-vous trouvé pour cette période.
            </div>

        @endforelse

    </div>

</section>

@endsection
