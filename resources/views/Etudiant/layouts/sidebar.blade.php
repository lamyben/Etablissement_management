<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
      <div class="sidebar-brand">
          <a href="index.html"> <img alt="image" src="{{asset('images')}}/uh1.png" class="header-logo" /> <span
            class="logo-name">UH1</span>
        </a>
      </div>
      <ul class="sidebar-menu">
        <li class="menu-header">Main</li>
        <li class="dropdown {{ Route::currentRouteName() == 'Etudiant.dashboard' ? 'active' : '' }} ">
          <a href="{{route('Etudiant.dashboard')}}" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
        </li>
       
        <li class="dropdown {{ Route::currentRouteName() == 'Etudiant.MonCursus.index' ? 'active' : '' }} ">
          <a href="{{route('Etudiant.MonCursus.index')}}" class="nav-link"><i class="fa-solid fa-graduation-cap"></i><span>Mon Cursus</span></a>
        </li>
        
        <li class="dropdown {{ Route::currentRouteName() == 'Etudiant.Modules.index' ? 'active' : '' }} ">
          <a href="{{route('Etudiant.Modules.index')}}" class="nav-link"><i class="fa-solid fa-book-open"></i><span>Modules</span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'Etudiant.Emplois.index' ? 'active' : '' }} ">
          <a href="{{route('Etudiant.Emplois.index')}}" class="nav-link"><i class="fa-solid fa-calendar-week"></i><span>Emplois</span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'Etudiant.Emplois_exam.index' ? 'active' : '' }} ">
          <a href="{{route('Etudiant.Emplois_exam.index')}}" class="nav-link"><i class="fa-regular fa-paste"></i><span>Emplois_Examens</span></a>
        </li>
        <li class="dropdown {{ Route::currentRouteName() == 'Etudiant.MesNotes.index' ? 'active' : '' }} ">
          <a href="{{route('Etudiant.MesNotes.index')}}" class="nav-link"><i class="fa-solid fa-list-ol"></i><span>Mes Notes</span></a>
        </li>
       

      </ul>
    </aside>
  </div>