<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
      <div class="sidebar-brand">
        <a href="index.html"> <img alt="image" src="{{asset('images')}}/uh1.png" class="header-logo" /> <span
            class="logo-name">UH1</span>
        </a>
      </div>
      <ul class="sidebar-menu">
        <li class="menu-header">Main</li>
        <li class="dropdown {{ Route::currentRouteName() == 'responsable-filiere.dashboard' ? 'active' : '' }} ">
          <a href="{{route('responsable-filiere.dashboard')}}" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
        </li>
       
        <li class="dropdown {{ Route::currentRouteName() == 'responsable-filiere.filieres.index' ? 'active' : '' }} ">
          <a href="{{route('responsable-filiere.filieres.index')}}" class="nav-link"><i class="fa-solid fa-graduation-cap"></i><span>Filière</span></a>
        </li>
 
        <li class="dropdown {{ Route::currentRouteName() == 'responsable-filiere.niveaux.index' ? 'active' : '' }} ">
          <a href="{{route('responsable-filiere.niveaux.index')}}" class="nav-link"><i class="fa-solid fa-chalkboard"></i><span>Niveaux</span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'responsable-filiere.filieres.ToutEtudiants' ? 'active' : '' }} ">
          <a href="{{route('responsable-filiere.filieres.ToutEtudiants')}}" class="nav-link"><i class="fa-solid fa-users-rectangle"></i><span>Etudiants </span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'responsable-filiere.emplois_temps.index' ? 'active' : '' }} ">
          <a href="{{route('responsable-filiere.emplois_temps.index')}}" class="nav-link"><i class="fa-solid fa-calendar-days"></i><span>Emplois_temps </span></a>
        </li>

        <li class="dropdown {{ Route::currentRouteName() == 'responsable-filiere.emplois_exam.index' ? 'active' : '' }} ">
          <a href="{{route('responsable-filiere.emplois_exam.index')}}" class="nav-link"><i class="fa-regular fa-paste"></i><span>Emplois_Examen</span></a>
        </li>
        
        <li class="dropdown {{ Route::currentRouteName() == 'responsable-filiere.notifications.index' ? 'active' : '' }} ">
          <a href="{{route('responsable-filiere.notifications.index')}}" class="nav-link"><i class="fa-solid fa-bell"></i><span>Notifications</span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'responsable-filiere.notes.index' ? 'active' : '' }} ">
          <a href="{{route('responsable-filiere.notes.index')}}" class="nav-link"><i class="fa-solid fa-list-ol"></i><span>Notes</span></a>
        </li>
        
        
      </ul>
    </aside>
  </div>