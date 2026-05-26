{{-- <!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>ENCG_Settat </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="{{asset('fontawesome-free-6.7.2-web/fontawesome-free-6.7.2-web/css/all.min.css') }}">
  <link rel='shortcut icon' type='image/x-icon' href='{{asset('dashboard/img/encg.ico')}}' />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
      
      .navbar {

      height:70px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      /* background: #e0e5ec; */
      /* background: linear-gradient(to bottom, #ffffff, #cfbeb2); */
      /* box-shadow: 0px  10px 10px#465091; */
      /* border: 1px solid #000000; */
      /* background-color: rgba(230, 230, 230, 0.739); */
      padding: 10px 20px;
      }
      nav ul {
        list-style: none;
        display: flex;
        justify-content: center;
            }

      nav ul li {
          margin: 0 25px;
      }


      .nav-center {
        display: flex;
        align-items:baseline;
        position: absolute;
        top:20px;
        left:400px;
        
      }
      .nav-center ul {
      list-style: none;
      display: flex;
      gap: 20px;
      padding: 0;
      }



    .nav-center a {
        text-decoration: none;
        font-family: "Lucida Console", "Courier New", monospace;
        font-weight: bold;
        color: #090d82df;
        font-size: 19px;
        padding: 5px 0;
        display: inline-block;
        position: relative;
    }

    /* Ligne qui apparaît au survol */
    .nav-center  a::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -3px; /* Position sous le texte */
        width: 100%;
        height: 3px;
        background: #fdf6ab;
        transform: scaleX(0); /* Caché par défaut */
        transition: transform 0.4s ease-in-out;
    }

    /* Effet au survol */
    .nav-center a:hover::after {
        transform: scaleX(1); /* Affiche la ligne */
    }
      .nav-left {
        display: flex;
        align-items: center;
        position: absolute;
        top: 4px;
        
      }
      .separator {
        width: 1px;
        height: 50px;
        background-color:#090d82;
        margin: 10px;
      }

      .btun {
        position: absolute;
        right: 40px;
        /* background: #090d82d7; */
        background: linear-gradient(45deg, #0928f1d0, #0e86f6c9);
        top: 20px;
        color: #fff;
        border: none;
        padding: 8px 18px;
        cursor: pointer;
        border-radius: 40px;
      }
      .btun:hover{
        /* background: linear-gradient(45deg, #0928f1d0, #0e86f6c9); */
        background: #090d82d7;


      }

      /* .list {
        position: absolute;
        right: 100px;
        top: 30%;
      } */
      .social-icons {
        display: flex;
        margin-left:350px;
        gap: 20px;
        position: absolute;
        top: 10px;
        left:720px;
    }

    i {
        color: rgb(255, 255, 255);
        font-size: 26px;
    }
    .facebook i:hover {
        color: rgba(8, 28, 136, 0.781);
        font-size: 30px;

    }
    .instagram i:hover {
        color: rgba(255, 0, 187, 0.781);
        font-size: 30px;
    }
    .twitter i:hover {
        color: rgba(0, 0, 0, 0.781);
        font-size: 30px;
    }
    .linkdin i:hover {
        color: rgba(6, 35, 167, 0.781);
        font-size: 30px;
    }

    .forgot:hover {
          text-decoration: underline;
      }

      .footer {
        position:;
        bottom: 0;
        
        width: 100%;
              background-color: #003580; /* Bleu foncé */
              color: white;
              text-align: center;
              padding: 15px;
              font-size: 14px;
              width: 100%;
          }

      .icons-footer {
        display: flex;
        align-items: center;
        justify-content: center;
        gap:40px;   

    }
  </style>

</head>





<nav class="navbar">

      <div class="nav-left">
          <img src="{{ asset($logo_Dashboard) }}" width="100" height="65" class="d-inline-block align-top" alt="">
          <div class="separator"></div>
          <img src="{{ asset($logo_navbar) }}" width="80" height="50" class="d-inline-block align-top" alt="">
      </div>

      <div class="nav-center">
          <ul>
              <li><a href="{{route('Accueil') }}">Accueil</a></li>
              <li><a href="#">À propos</a></li>
              <li><a href="#">Services</a></li>
              <li><a href="#">Contact</a></li>
          </ul>
       
      </div>
       
      <a href="{{route('login') }}" class="button-link">
        <button type="button" class="btun">Login</button>
      </a>

</nav>
  

  @yield('content')

<footer class="footer">
    <p>© 2024 Université Hassan 1er. Tous droits réservés.</p>
    <div class="icons-footer">
      <a href="#" class="facebook"><i class="fa-brands fa-facebook-f"></i></a>
      <a href="#" class="instagram"><i class="fab fa-instagram"></i></a>
      <a href="#" class="twitter"><i class="fa-brands fa-x-twitter"></i></a>
      <a href="#" class="linkdin"><i class="fa-brands fa-linkedin"></i></a>
    </div>
</footer>

</html> --}}




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ENCG_Settat</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="shortcut icon" href="{{asset('dashboard/img/encg.ico')}}" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    .navbar-custom {
      background-color: #f8f9fa;
      padding: 0.8rem 1.5rem;
    }

    .navbar-brand img {
      height: 60px;
    }

    .nav-link {
      font-family: "Lucida Console", monospace;
      font-weight: bold;
      color: #090d82df !important;
      font-size: 23px;
      position: relative;
      margin-right:40px;
    }

    .nav-link::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -3px;
      width: 100%;
      height: 3px;
      background: #fdf6ab;
      transform: scaleX(0);
      transition: transform 0.4s ease-in-out;
    }

    .nav-link:hover::after {
      transform: scaleX(1);
    }

    .btun {
      background: linear-gradient(45deg, #0928f1d0, #0e86f6c9);
      color: white;
      border: none;
      padding: 8px 18px;
      border-radius: 30px;
      transition: background 0.3s ease;
    }

    .btun:hover {
      background: #090d82d7;
    }

    .footer {
      background-color: #003580;
      color: white;
      text-align: center;
      padding: 20px 0;
    }

    .icons-footer a i {
      color: white;
      font-size: 22px;
      margin: 0 10px;
      transition: transform 0.3s, color 0.3s;
    }

    .icons-footer a:hover i {
      transform: scale(1.2);
    }

    .facebook i:hover { color: #3b5998; }
    .instagram i:hover { color: #e1306c; }
    .twitter i:hover { color: #1da1f2; }
    .linkdin i:hover { color: #0077b5; }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-light navbar-custom">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src="{{ asset($logo_Dashboard) }}" alt="Logo 1">
        <span class="mx-2">|</span>
        <img src="{{ asset($logo_navbar) }}" alt="Logo 2" height="40">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-between" id="navMenu">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="{{ route('Accueil') }}">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('Apropos') }}">À propos</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('Services') }}">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('Contact') }}">Contact</a></li>
        </ul>
        <a href="{{ route('login') }}">
          <button class="btun">Login</button>
        </a>
      </div>
    </div>
  </nav>

  <main class="container-fluid py-4">
    @yield('content')
  </main>

  <footer class="footer mt-auto">
    <p class="mb-2">© 2024 Université Hassan 1er. Tous droits réservés.</p>
    <div class="icons-footer">
      <a href="#" class="facebook"><i class="fab fa-facebook-f"></i></a>
      <a href="#" class="instagram"><i class="fab fa-instagram"></i></a>
      <a href="#" class="twitter"><i class="fab fa-x-twitter"></i></a>
      <a href="#" class="linkdin"><i class="fab fa-linkedin"></i></a>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
