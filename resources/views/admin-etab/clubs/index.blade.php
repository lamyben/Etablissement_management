@extends('admin-etab.layouts.master')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>Liste des Clubs</h4>
                            <a href="{{ route('admin-etab.clubs.create') }}" class="btn btn-primary">
                                <i class="fa-solid fa-plus"></i> Nouveau Club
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
                                            <th>Nom</th>
                                            <th>Logo</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($clubs as $club)
                                            <tr>
                                                <td>{{ $club->nom }}</td>
                                                <td>
                                                    @if($club->logo)
                                                        <img src="{{ asset('storage/' . $club->logo) }}" alt="image" width="100">
                                                    @else
                                                        -
                                                    @endif
                                                </td>

                                                <td>
                                                    <a href="{{ route('admin-etab.clubs.detail', $club->id) }}" class="btn btn-info btn-sm"><i class="fa-solid fa-eye"></i> Details</a>
                                                    <a href="{{ route('admin-etab.clubs.edit', $club->id) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen"></i> Editer</a>
                                                    <form action="{{ route('admin-etab.clubs.destroy', $club->id) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce club ?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Supprimer</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Aucune club disponible.</td>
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
