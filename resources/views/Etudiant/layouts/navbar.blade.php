
<nav class="navbar navbar-expand-lg main-navbar sticky">
    <div class="form-inline mr-auto">
      <ul class="navbar-nav mr-3">
        <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg
                                collapse-btn"> <i data-feather="align-justify"></i></a></li>
        <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">
            <i data-feather="maximize"></i>
          </a></li>
        <li>
      
        </li>
      </ul>
    </div>
    <ul class="navbar-nav navbar-right">
          <li class="dropdown dropdown-list-toggle">
            <a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle">
              <i data-feather="bell" class="bell"></i>
              @if($etudiant_notifications && $etudiant_notifications->count())
                <span class="badge headerBadge1">{{ $etudiant_notifications->count() }}</span>
              @endif
            </a>
            <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">
              <div class="dropdown-header">
                Notifications
                {{-- <div class="float-right">
                  <a href="#">Tout marquer comme lu</a>
                </div> --}}
              </div>

              <div class="dropdown-list-content dropdown-list-message">
              @forelse($etudiant_notifications as $notif)
                <a href="{{ route('Etudiant.notifications.show', $notif->id) }}" 
                  class="dropdown-item {{ $notif->is_read ? 'bg-light' : '' }}" 
                  target="_blank">
                <span class="dropdown-item-avatar text-white">
                  <img alt="image" src="{{asset('images/b-user.jpeg')}}" class="rounded-circle">
                </span>
                <span class="dropdown-item-desc">
                  <h6>{{ $nom_responsable ?? 'Responsable' }}</h6>
                  <span class="message-user">{{ Str::limit($notif->title, 27)  }}</span>
                  <span class="time messege-text">{{ Str::limit($notif->description, 15) }}</span>
                  <span class="time">{{ \Carbon\Carbon::parse($notif->date_debut)->diffForHumans() }}</span>
                </span>
              </a>
            @empty
              <span class="dropdown-item text-center">Aucune notification</span>
            @endforelse

              </div>

              <div class="dropdown-footer text-center">
                {{-- <a href="{{ route('etudiant.notifications.index') }}">Voir toutes <i class="fas fa-chevron-right"></i></a> --}}
              </div>
            </div>
          </li>

    
      <li class="dropdown"><a href="#" data-toggle="dropdown"
          class="nav-link dropdown-toggle nav-link-lg nav-link-user">
           <img src="{{ asset($image_profile) }}" alt="profile" class="user-img-radious-style">
           <span class="d-sm-none d-lg-inline-block"></span></a>
        <div class="dropdown-menu dropdown-menu-right pullDown">
          <div class="dropdown-title">Hello {{ $prenom }} {{ $nom }}</div>
          <a href="{{ route('profile') }}" class="dropdown-item has-icon"> 
            Profile
          </a> 
          <div class="dropdown-divider"></div>
          <a href="{{ route('login') }}" class="dropdown-item has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>
            Logout
          </a>
        </div>
      </li>
    </ul>
  </nav>
 
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function refreshNotifications() {
        $.ajax({
            url: "{{ route('Etudiant.notifications.recentes') }}", // la route qui retourne JSON
            method: "GET",
            success: function(data) {
                // ✅ C'EST ICI que tu mets ton code :
                $('.headerBadge1').text(data.count); // met à jour le nombre de notifications
                $('.dropdown-list-message').html(data.html); // met à jour le HTML des notifications
            },
            error: function(xhr) {
                console.error("Erreur AJAX :", xhr.responseText);
            }
        });
    }

    // Appel au chargement de la page
    $(document).ready(function() {
        refreshNotifications();

        // Appel toutes les 10 secondes (ou 20 si tu préfères)
        setInterval(refreshNotifications, 5000);
    });
</script>