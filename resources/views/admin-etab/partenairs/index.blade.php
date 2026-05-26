@extends('admin-etab.layouts.master')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>Liste des partenairs</h4>
                            <a href="{{ route('admin-etab.partenairs.create') }}" class="btn btn-primary">
                                <i class="fa-solid fa-plus"></i> Nouveau partenair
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
                                        @forelse ($partenairs as $partenair)
                                            <tr>
                                                <td>{{ $partenair->nom }}</td>
                                                <td>
                                                    @if($partenair->logo)
                                                        <img src="{{ asset('storage/' . $partenair->logo) }}" alt="image" width="100">
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin-etab.partenairs.detail', $partenair->id) }}" class="btn btn-info btn-sm"><i class="fa-solid fa-eye"></i> Voir</a>
                                                    <a href="{{ route('admin-etab.partenairs.edit', $partenair->id) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen"></i> Editer</a>
                                                    <form action="{{ route('admin-etab.partenairs.destroy', $partenair->id) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce partenair ?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Supprimer</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Aucune partenair disponible.</td>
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
