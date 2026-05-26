@extends('Etudiant.layouts.master')
@section('content')

 <div class="main-content">
  
        <section class="section">
          <div class="section-body">
            <div class="row">

              <div class="col-xs-12 col-sm-12 col-md-9 col-lg-9">
                <div class="card">
                    <div class="boxs mail_listing">
                      <div class="inbox-body no-pad">
                        <section class="mail-list">
                          <div class="mail-sender">
                            <div class="mail-heading">
                              <h1><b>{{ $notification->title }}</b></h1>
                            </div>
                            <hr>
                              <div class="media">
                                <a href="#" class="table-img m-r-15">
                                  <img alt="image" src="{{asset('images/b-user.jpeg')}}" class="rounded-circle" width="35"
                                    data-toggle="tooltip" title="Sachin Pandit">
                                </a>
                                <div class="media-body">
                                  <span class="date pull-right">4:15AM 04 April 2017</span>
                                  <h5>{{ $nom_responsable}}</h5>
                                  <small class="text-muted">From: {{ $email_responsable }}</small>
                                </div>
                              </div>

                              <div class="view-mail p-t-20">
                                <p><strong>Du :</strong> {{ $notification->date_debut }}</p>
                                <p><strong>Jusqu’au :</strong> {{ $notification->date_fin ?? 'Indéfinie' }}</p>
                                <p>{{ $notification->description }}</p>
                                {{-- <a href="{{ route('etudiant.notifications.index') }}" class="btn btn-secondary mt-3">⬅ Retour</a> --}}
                              </div>
                        </section>
                      </div>
                    </div>
                </div> 
              </div>  
            </div>
          </div>
        </section>
 </div>       


@endsection
