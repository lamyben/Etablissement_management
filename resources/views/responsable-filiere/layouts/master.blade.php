<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->
<head>
  <meta charset="UTF-8">
  <title>Otika - Admin Dashboard Template</title>
  <!-- General CSS Files -->
  @include('responsable-filiere.layouts.head')
  <style>
    .footer-fixed {
        position: relative;
        bottom: 0;
        left: 0;
        width: 100%;
        background-color: #343a40; /* Couleur de fond */
        color: white; /* Couleur du texte */
        text-align: center;
        padding: 40px 0;
        font-size: 14px;
        box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.2); /* Ombre en haut */
    }
   
    .footer-content {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .footer-link {
        color: white;
        text-decoration: none;
        font-weight: bold;
    }

    .footer-link:hover {
        text-decoration: underline;
    }
 

    .footer-rights {
        font-size: 12px;
        opacity: 0.8;
      } 
  </style>
</head>

<body>
  <div class="loader"></div>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
      @include('responsable-filiere.layouts.navbar')
      @include('responsable-filiere.layouts.sidebar')
      <!-- Main Content -->
      @yield('content')
       <footer class="footer-fixed">
        <div class="footer-content">
            <a href="templateshub.net" class="footer-link">Université Hassan Premier</a>
        </div>
        <div class="footer-extra">
          <span class="footer-rights">© 2025 Tous droits réservés.</span>
        </div>
      </footer>      
      
    </div>
  </div>
  @include('responsable-filiere.layouts.scripts')
</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->
</html>