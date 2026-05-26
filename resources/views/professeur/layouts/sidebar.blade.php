<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
      <div class="sidebar-brand">
        <a href="index.html"> <img alt="image" src="{{asset('dashboard')}}/img/logo.png" class="header-logo" /> <span
            class="logo-name">Otika</span>
        </a> 
      </div>
      <ul class="sidebar-menu">
        <li class="menu-header">Main</li>
        <li class="dropdown {{ Route::currentRouteName() == 'responsable-depart.dashboard' ? 'active' : '' }} ">
          <a href="{{route('responsable-depart.dashboard')}}" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
        </li>
       
        <li class="dropdown {{ Route::currentRouteName() == 'responsable-depart.departement.index' ? 'active' : '' }} ">
          <a href="{{route('responsable-depart.departement.index')}}" class="nav-link"><i class="fa-solid fa-city"></i><span>Département</span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'responsable-depart.filieres.index' ? 'active' : '' }} ">
          <a href="{{route('responsable-depart.filieres.index')}}" class="nav-link"><i class="fa-solid fa-graduation-cap"></i><span>Filières</span></a>
        </li>

        <li class="dropdown {{ Route::currentRouteName() == 'responsable-depart.departement.ToutEtudiants' ? 'active' : '' }} ">
          <a href="{{route('responsable-depart.departement.ToutEtudiants')}}" class="nav-link"><i class="fa-solid fa-users-rectangle"></i><span>Etudiants </span></a>
        </li>
      
      </ul>  
    </aside>
  </div>