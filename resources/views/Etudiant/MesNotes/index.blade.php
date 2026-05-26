@extends('Etudiant.layouts.master')

@section('content')
<body>
    <div class="main-content">
        <section class="section">
            <div class="section-body">

                <div class="row">
                    <div class="col-12">
                        <div class="card">

                            {{-- En-tête --}}
                            <div class="card-header">
                                <h4>Notes</h4>
                            </div>

                            {{-- Formulaire de sélection du niveau --}}
                            <div class="card-body">
                                <form action="{{ route('Etudiant.MesNotes.filter') }}" method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <label for="niveau">Sélectionner une année :</label>
                                        <select name="niveau_id" id="niveau" class="form-control" required>
                                            <option value="">-- Choisir une année --</option>
                                            <option value="1" {{ old('niveau_id', $niveauId ?? '') == 1 ? 'selected' : '' }}>Première année</option>
                                            <option value="2" {{ old('niveau_id', $niveauId ?? '') == 2 ? 'selected' : '' }}>Deuxième année</option>
                                            <option value="3" {{ old('niveau_id', $niveauId ?? '') == 3 ? 'selected' : '' }}>Troisième année</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary mt-2">Afficher les notes</button>
                                </form>
                            </div>

                            {{-- Affichage des notes --}}
                            @isset($notesModulesSimples, $notesAvecElements)
                            <div class="card-body">

                                {{-- -------------------- MODULES SANS ÉLÉMENTS -------------------- --}}
                                <h5 class="mt-4">Modules sans éléments</h5>
                                <ul class="nav nav-tabs" id="semestreTabsSimples" role="tablist">
                                    @foreach($notesModulesSimples as $semestre => $notesSemestre)
                                        <li class="nav-item">
                                            <a class="nav-link {{ $loop->first ? 'active' : '' }}"
                                               data-toggle="tab"
                                               href="#semestre-simple-{{ $semestre }}">
                                                Semestre {{ $semestre }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>

                                <div class="tab-content mt-2">
                                    @foreach($notesModulesSimples as $semestre => $notesSemestre)
                                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                             id="semestre-simple-{{ $semestre }}">
                                            <table class="table table-bordered mt-3">
                                                <thead>
                                                    <tr>
                                                        <th>Module</th>
                                                        <th>Note</th>
                                                        <th>Session</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($notesSemestre as $note)
                                                        <tr>
                                                            <td>{{ $note->module->intitule ?? 'N/A' }}</td>
                                                            <td>{{ $note->note }}</td>
                                                            <td>
                                                                {{ ucfirst($note->session) }}
                                                                @if($note->session === 'normale')
                                                                    @if($note->note >= 10)
                                                                        <span class="badge badge-success ml-2">valide</span>
                                                                    @else
                                                                        <span class="badge badge-danger ml-2">rattrapage</span>
                                                                    @endif
                                                                @elseif($note->session === 'rattrapage')
                                                                    @if($note->note >= 10)
                                                                        <span class="badge badge-success ml-2">valide</span>
                                                                    @else
                                                                        <span class="badge badge-danger ml-2">non valide</span>
                                                                    @endif
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- -------------------- MODULES AVEC ÉLÉMENTS -------------------- --}}
                                <h5 class="mt-5">Modules avec éléments</h5>
                                <ul class="nav nav-tabs" id="semestreTabsElements" role="tablist">
                                    @foreach($notesAvecElements as $semestre => $notesSemestre)
                                        <li class="nav-item">
                                            <a class="nav-link {{ $loop->first ? 'active' : '' }}"
                                               data-toggle="tab"
                                               href="#semestre-elements-{{ $semestre }}">
                                                Semestre {{ $semestre }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>

                                <div class="tab-content mt-2">
                                    @foreach($notesAvecElements as $semestre => $notesSemestre)
                                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                             id="semestre-elements-{{ $semestre }}">

                                            @php
                                                $noteFirst = $notesSemestre->first();
                                                $noteDate = optional($noteFirst)->created_at;

                                                if ($noteDate) {
                                                    $startYear = $noteDate->month >= 9 ? $noteDate->year : $noteDate->year - 1;
                                                    $anneeUniversitaire = $startYear . '/' . ($startYear + 1);
                                                } else {
                                                    $anneeUniversitaire = 'Non défini';
                                                }
                                            @endphp

                                            <h6 class="mt-3">Année universitaire : {{ $anneeUniversitaire }}</h6>

                                            <div class="table-responsive mt-3">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Module</th>
                                                            <th>Élément</th>
                                                            <th>Note</th>
                                                            <th>Session</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($notesSemestre as $note)
                                                            <tr>
                                                                <td>{{ $note->module->intitule ?? 'N/A' }}</td>
                                                                <td>{{ $note->elementModule->nom ?? 'N/A' }}</td>
                                                                <td>{{ $note->note }}</td>
                                                                <td>
                                                                    {{ ucfirst($note->session) }}
                                                                    @if($note->session === 'normale')
                                                                        @if($note->note >= 10)
                                                                            <span class="badge badge-success ml-2">valide</span>
                                                                        @else
                                                                            <span class="badge badge-danger ml-2">rattrapage</span>
                                                                        @endif
                                                                    @elseif($note->session === 'rattrapage')
                                                                        @if($note->note >= 10)
                                                                            <span class="badge badge-success ml-2">valide</span>
                                                                        @else
                                                                            <span class="badge badge-danger ml-2">non valide</span>
                                                                        @endif
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                            @php
                                                $hasRattrapage = $notesSemestre->contains(function($note) {
                                                    return $note->session === 'normale' && $note->note < 10;
                                                });
                                            @endphp

                                            @if($hasRattrapage)
                                                <button class="btn btn-secondary mb-3" disabled>
                                                    Télécharger le bulletin (PDF)
                                                </button>
                                            @else
                                                <a href="{{ route('Etudiant.MesNotes.bulletin', $semestre) }}" class="btn btn-primary mb-3" target="_blank">
                                                    Télécharger le bulletin (PDF)
                                                </a>
                                            @endif

                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            @endisset

                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div>
</body>
@endsection
