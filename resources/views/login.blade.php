
@extends('layout')

@section('content')
<style>
            
    body {
           background-image: url('images/back5.png'); 
           background-size: cover; /* L'image couvre toute la page */
           background-position: center; /* Centrer l'image */
           background-attachment: fixed; /* L'image reste fixe quand tu fais défiler la page */
           height: 120vh; /* Hauteur de la page */
           margin: 0;
           font-family: Arial, sans-serif;
           color: white; /* Couleur du texte pour contraste */
           display: flex;
           flex-direction: column;
           min-height: 100vh;
           }     
       
   .container {
       position: relative;
       top:50px; 
       display: flex;
       justify-content: center;
       align-items: center;
       width: 100%;
       flex: 1;

   }
   
   .login-box {
       
       background: white;
       padding: 30px;
       /* border-radius: 10px; */
       box-shadow: 20px  20px 20px#24449c;        
       text-align: center;
       width: 400px;
       height:400px;
       position: relative;
       background-color: rgba(13, 72, 159, 0.528);

   }
   
   .profile-pic {
       width: 80px;
       height: 80px;
       border-radius: 50%;
       overflow: hidden;
       position: absolute;
       top: -30px;
       left: 50%;
       transform: translateX(-50%);
       background: white;
       border: 2px solid #24449c;
   }

   .profile-pic img {
       width: 100%;
       height: 100%;
       object-fit: cover;
   }
   
   h2 {
       margin-top: 50px;
       margin-bottom: 10px;
       color: #ffffff;
   }
   
   p {
       color: #777;
       font-size: 14px;
       margin-bottom: 20px;
   }
   
   label {
       display: block;
       text-align: left;
       font-weight: bold;
       margin: 10px 0 5px;
   }
   
   input {
       width: 100%;
       padding: 10px;
       border: 1px solid #ccc;
       border-radius: 5px;
   }
   
   .submit {
       width: 100%;
       margin-top:15px;
       background: #090d82d7;
       color: white;
       padding: 10px;
       border: none;
       border-radius: 5px;
       cursor: pointer;
       font-size: 16px;
   }
   
   .submit:hover {
       background: linear-gradient(45deg, #0928f1d0, #0e86f6c9);
   }
   
   .forgot {
       display: block;
       margin-top: 10px;
       font-size: 14px;
       color: #ffffff;
       text-decoration: none;
   }
   
   .forgot:hover {
       text-decoration: underline;
   }

    .alert-danger{
    margin-top: 10px;
    padding-top: 0px;
    padding-bottom: 0px;
    }

    .is-invalid {
        border: 2px solid red !important;
    }

</style> 

<body>
        <div class="container">
            <div class="login-box">
                <div class="profile-pic">
                    <img src="{{ asset('images/login.png') }}" alt="Profile Picture">
                </div>
                <h2>Login</h2>

                @if (Session::has('login_error'))
                <div class="alert alert-danger">{{ Session::get('login_error') }}</div>
                    
                @endif
                <form action="{{ route('cnx') }}" method="POST">
                    @csrf
                
                    <label for="email">Email:</label>
                    <input type="email" class="@error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           placeholder="mail@mail.com" 
                           >
                    @error('email')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                
                  <label for="password">Mot de passe :</label>
                    <div style="position: relative;">
                        <input type="password" 
                            class="@error('password') is-invalid @enderror"  
                            id="password" 
                            name="password" 
                            placeholder="••••••••" 
                            style="padding-right: 35px;">
                        <i class="fa-solid fa-eye togglePassword" 
                        style="color: #000;position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>


                    </div>
                    @error('password')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror


                
                    <button class="submit" type="submit">Sign in</button>
<a href="{{ url('/forgot-password') }}">Mot de passe oublié ?</a>

                </form>
                
            </div>
        </div>


</body>

   <script>
  document.querySelectorAll(".togglePassword").forEach(function (eyeIcon) {
    eyeIcon.addEventListener("click", function () {
        const passwordField = this.previousElementSibling;
        if (passwordField.type === "password") {
            passwordField.type = "text";
        } else {
            passwordField.type = "password";
        }
        this.classList.toggle("fa-eye");
        this.classList.toggle("fa-eye-slash");
    });
});


</script>



@endsection