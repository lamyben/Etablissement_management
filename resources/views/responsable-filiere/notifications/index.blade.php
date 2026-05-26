@extends('responsable-filiere.layouts.master')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>Liste des Notifications</h4>
                            <a href="{{ route('responsable-filiere.notifications.create')}}" class="btn btn-primary">
                                <i class="fa-solid fa-plus"></i> Ajouter une Notification
                            </a>
                        </div>

                        <div class="card-body">  
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                        
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="save-stage" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>Titre</th>
                                            <th>Description</th>
                                            <th>Date début</th>
                                            <th>Date fin</th>
                                            <th>Niveau</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($notifications as $notification)
                                            <tr>
                                                <td>{{ $notification->title }}</td>
                                                <td>{{ Str::limit($notification->description, 50) }}</td>
                                                <td>{{ $notification->date_debut }}</td>
                                                <td>{{ $notification->date_fin }}</td>
                                                <td>{{ $notification->niveau->nom ?? '---' }}</td>

                                                <td>
                                                    {{-- <a href="{{ route('notifications.edit', $notification->id) }}" class="btn btn-warning btn-sm">
                                                        <i class="fa-solid fa-pen"></i> Éditer
                                                    </a> --}}
                                                    <a href="{{ route('responsable-filiere.notifications.edit', $notification->id) }}" class="btn btn-warning btn-sm">
                                                        <i class="fa-solid fa-pen"></i> Éditer
                                                    </a>

                                                    <a href="{{ route('responsable-filiere.notifications.details', $notification->id) }}" class="btn btn-info btn-sm">
                                                        details
                                                    </a>
                                                  
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">Aucune notification disponible.</td>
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
