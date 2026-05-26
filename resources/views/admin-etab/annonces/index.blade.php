@extends('admin-etab.layouts.master')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>Liste des annonces</h4>
                            <a href="{{ route('admin-etab.annonces.create') }}" class="btn btn-primary">
                                <i class="fa-solid fa-plus"></i> Nouvelle annonce
                            </a>
                        </div>

                        <div class="card-body">  
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="save-stage" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>Titre</th>
                                            <th>Date de publication</th>
                                            <th>Image</th>
                                            <th>État</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($annonces as $annonce)
                                            <tr>
                                                <td>{{ $annonce->titre }}</td>
                                                <td>{{ $annonce->created_at->format('d/m/Y') }}</td>
                                                <td>
                                                    @if($annonce->imageAnnonce)
                                                        <img src="{{ asset('storage/' . $annonce->imageAnnonce) }}" alt="image" width="100">
                                                    @else
                                                        -
                                                    @endif
                                                </td>

                                                <td>
                                                    @php
                                                        $etat = 'Publié';
                                                        if ($annonce->finished && \Carbon\Carbon::parse($annonce->finished)->isPast()) {
                                                            $etat = 'Expiré';
                                                        }
                                                    @endphp
                                                
                                                    <span class="badge {{ $etat === 'Expiré' ? 'badge-danger' : 'badge-success' }}">
                                                        {{ $etat }}
                                                    </span>
                                                </td>
                                                
                                                <td>
                                                    <a href="{{ route('admin-etab.annonces.detail', $annonce->id) }}" class="btn btn-info btn-sm"><i class="fa-solid fa-eye"></i> Voir</a>
                                                    <a href="{{ route('admin-etab.annonces.edit', $annonce->id) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen"></i> Editer</a>
                                                    <form action="{{ route('admin-etab.annonces.destroy', $annonce->id) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette annonce ?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Supprimer</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Aucune annonce disponible.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div> 
                    </div> 
                </div>
            </div>

        </div>
    </section>
</div>

@endsection
