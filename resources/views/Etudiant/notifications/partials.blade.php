@foreach($notifications as $notif)
<a href="{{ route('Etudiant.notifications.show', $notif->id) }}" 
   class="dropdown-item {{ $notif->is_read ? 'bg-light' : '' }}" target="_blank">
    <span class="dropdown-item-avatar text-white">
        <img alt="image" src="{{ asset('images/b-user.jpeg') }}" class="rounded-circle">
    </span>
    <span class="dropdown-item-desc">
        <h6>{{ $notif->nom_responsable }}</h6>
        <span class="message-user">{{ Str::limit($notif->title, 27) }}</span>
        <span class="time messege-text">{{ Str::limit($notif->description, 15) }}</span>
        <span class="time">{{ \Carbon\Carbon::parse($notif->date_debut)->diffForHumans() }}</span>
    </span>
</a>
@endforeach
