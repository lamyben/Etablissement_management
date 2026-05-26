<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
      <div class="sidebar-brand">
        <a href="index.html"> <img alt="image" src="{{asset('images')}}/uh1.png" class="header-logo" /> <span
            class="logo-name">UH1</span>
        </a>
      </div>
      <ul class="sidebar-menu">
        <li class="menu-header">Main</li>
        <li class="dropdown {{ Route::currentRouteName() == 'admin-etab.dashboard' ? 'active' : '' }} ">
          <a href="{{ route('admin-etab.dashboard') }}" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'admin-etab.etablissement.index' ? 'active' : '' }}">
          <a href="{{route('admin-etab.etablissement.index')}}" class="nav-link"><i class="fa-solid fa-school"></i><span>Etablissement</span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'admin-etab.departement.index' ? 'active' : '' }}  ">
          <a href="{{route('admin-etab.departement.index')}}" class="nav-link"><i class="fa-solid fa-city"></i><span>Départements</span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'admin-etab.programme-types.index' ? 'active' : '' }} ">
          <a href="{{route('admin-etab.programme-types.index')}}" class="nav-link"><i class="fas fa-scroll"></i><span>Programmes</span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'admin-etab.etablissement.ToutEtudiants' ? 'active' : '' }} ">
          <a href="{{route('admin-etab.etablissement.ToutEtudiants')}}" class="nav-link"><i class="fa-solid fa-users-rectangle"></i><span>Etudiants </span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'admin-etab.professeur.list' ? 'active' : '' }} ">
          <a href="{{route('admin-etab.professeur.list')}}" class="nav-link"><i class="fa-solid fa-chalkboard-user"></i><span>Professeurs</span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'admin-etab.annonces.index' ? 'active' : '' }} ">
          <a href="{{route('admin-etab.annonces.index')}}" class="nav-link"><i class="fa-solid fa-newspaper"></i><span>Annonces </span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'admin-etab.clubs.index' ? 'active' : '' }} ">
          <a href="{{route('admin-etab.clubs.index')}}" class="nav-link"><i class="fa-solid fa-circle-nodes"></i><span>Clubs </span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'admin-etab.partenairs.index' ? 'active' : '' }} ">
          <a href="{{route('admin-etab.partenairs.index')}}" class="nav-link"><i class="fa-solid fa-handshake"></i><span>Partenairs </span></a>
        </li>
       
      
      </ul>
    </aside>
  </div>