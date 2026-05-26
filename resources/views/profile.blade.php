@extends('admin-etab.layouts.master')
@section('content')


<style>



/* MAIN SETTINGS */
.settings {
    flex: 1;
    padding: 30px;
    position: relative;
    top:190px;
    
}





.profile-picture {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
}

.profile-picture img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
}

.profile-picture button {
    margin-left: 10px;
    cursor: pointer;
    padding: 5px 10px;
    border: none;
    background: #007bff;
    color: white;
    border-radius: 5px;
}

.form-container {
    background: white;
    padding: 50px;
    padding-bottom: 110px;
    border-radius: 5px;
   position: relative;
    left:70px;
}

.form-group {
    margin-top: 18px;
    margin-left: 30px;

}

label {
    font-weight: bold;
    margin-bottom: 5px;
    display: block;
}

input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    /* margin-left: 20px; */
    
}

.change-email {
    display: inline-block;
    margin-top: 5px;
    color: #ff6b6b;
    cursor: pointer;
}

.form-row {
    display: flex;
    gap: 15px;
}

.save-button {
    background: linear-gradient(to right, #5b47c2, #53b7ff);
    color: white;
    padding: 20px;
    border: none;
    width: 700px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
    position: absolute;
    left: 150px;
    font-weight: bold;
    font-size: 17px;

}
.save-button:hover{
    background: #090d82d7;
}
.password-container {
    position: relative;
    display: flex;
    align-items: center;
}

.password-container input {
    width: 100%;
    padding: 10px;
    padding-right: 40px; /* Espace pour l'icône */
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
}

.password-container i {
    position: absolute;
    right: 10px;
    cursor: pointer;
    color: #666; 
    font-size: 16px;
}
.profile-picture {
    position: relative;
    display: inline-block;
}

.profile-picture img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #ccc;
}

.upload-icon {
    position: absolute;
    bottom: 5px;
    right: 5px;
    background: #fff;
    padding: 8px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 16px;
    color: #333;
    box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.2);
}
/* .error-container {
    position: relative;
    display: flex;
    flex-direction: column;
}

.error-container input {
    border: 2px solid red;
    padding-right: 40px;
    background-color: #fff5f5; 
} */

.error-container .error-icon {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: red;
    font-size: 18px;
}

.error-message {
    border: 1px solid red;
    background-color: #fff5f5;
    padding: 10px;
    margin-top: 5px;
    font-size: 14px;
    color: red;
}

.error-input {
    border: 2px solid rgb(255, 0, 0);
    /* background-color: #ffe6e69c; Fond légèrement rouge pour mieux voir l'erreur */
}

    .btn-save {
        width: 100%;
        padding: 15px;
        background: linear-gradient(45deg, #3498db, #1f3a93);
        border: none;
        color: white;
        font-size: 1.2em;
        font-weight: 600;
        cursor: pointer;
        border-radius: 8px;
        margin-top: 35px;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        background: linear-gradient(45deg, #2980b9, #1a2d6d);
        transform: translateY(-2px);
    }

</style>

<body>
    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                            <div class="card card-primary">
                                    <div class="card-header">

                                            <h3>Votre Profil</h3>                     
                                    </div>      

                                    <div class="card-body">
                                                <div class="profile-picture">
                                                    <img src="{{ $user->image_profile ? asset($user->image_profile) : asset('images/login.png') }}" alt="Photo de profil" id="profileImage">
                                                    <input type="file" id="uploadPhoto" accept="image/*" hidden>
                                                    <label for="uploadPhoto">
                                                        <i class="fa-solid fa-camera upload-icon"></i>
                                                    </label>
                                                </div>
                                                
                                                
                                                <form action="{{route('update',['id'=>$user->id]) }}" method="post"  id="updateProfileForm">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="form-group">
                                                            <label>Prénom</label>
                                                            @error('prenom')
                                                            <i class="fa-solid fa-exclamation-circle error-icon" style="color:#ff6b6b;position:absolute;left:50px;top:105px;"></i> <!-- Icône d'alerte -->
                                                            @enderror 
                                                            <input type="text" name="prenom"  class=" @error('prenom') border-danger @enderror" id="prenom" value="{{old('prenom',$user->prenom ?? '')}}">
                                                                @error('prenom')
                                                                    <div class="error-message">{{ $message }}</div>
                                                                @enderror
                                                    </div>
                                                    <div class="form-group">
                                                            <label>Nom</label>
                                                            @error('nom')
                                                            <i class="fa-solid fa-exclamation-circle error-icon" style="color:#ff6b6b;position:absolute;left:300px;top:105px;"></i> <!-- Icône d'alerte -->
                                                            @enderror 
                                                            <input type="text" name="nom"  class=" @error('nom') border-danger @enderror" id="nom" value="{{old('nom',$user->nom ?? '')}}">
                                                        @error('nom')
                                                            <div class="error-message">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group">
                                                            <label>Telephone</label>
                                                            @error('telephone')
                                                            <i class="fa-solid fa-exclamation-circle error-icon" style="color:#ff6b6b;position:absolute;left:530px;top:105px;"></i> <!-- Icône d'alerte -->
                                                            @enderror 
                                                            <input type="tel" name="telephone" id="telephone" class="@error('telephone') border-danger @enderror" value="{{old('telephone',$user->telephone ?? '')}}" name="phone" placeholder="+212 636188875" maxlength="10">
                                                            @error('telephone')
                                                            <div class="error-message">{{ $message }}</div>
                                                            @enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Email</label>
                                                        @error('email')
                                                        <i class="fa-solid fa-exclamation-circle error-icon" style="color:#ff6b6b;position:absolute;right:250px;"></i> <!-- Icône d'alerte -->
                                                        @enderror 
                                                        <input type="email" class="@error('email') is-invalid @enderror" 
                                                        id="email" 
                                                        name="email" 
                                                        value="{{old('email',$user->email ?? '')}}"
                                                        placeholder="mail@mail.com" >
                                                        @error('email')
                                                        <div class="error-message">{{ $message }}</div>
                                                        @enderror


                                                        <h3>Changer le mot de passe</h3>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Mot de passe actuel</label>
                                                        <div class="password-container">
                                                            @error('oldpassword')
                                                            <i class="fa-solid fa-exclamation-circle error-icon" style="color:#ff6b6b;position:absolute;right:250px;"></i> <!-- Icône d'alerte -->
                                                            @enderror 
                                                            <input type="password" id="currentPassword" name="oldpassword" placeholder="••••••••"
                                                            class="@error('oldpassword')border-danger @enderror">
                                                            <i class="fa-solid fa-eye togglePassword"></i>
                                                        </div>
                                                    
                                                        @error('oldpassword')
                                                            <div class="error-message">{{$message}}</div>
                                                        @enderror

                                                    </div>
                                                
                                                    <div class="form-group" id="updateProfileForm">
                                                        <label>Nouveau mot de passe</label>
                                                    
                                                        <div class="password-container"> 
                                                        @error('password')
                                                            <i class="fa-solid fa-exclamation-circle error-icon" style="color:#ff6b6b;position:absolute;right:250px;"></i> <!-- Icône d'alerte -->
                                                        @enderror
                                                        <input type="password" id="newPassword" name="password" placeholder="••••••••"
                                                        class="@error('password')border-danger @enderror">
                                                            <i class="fa-solid fa-eye togglePassword"></i>
                                                        </div>
                                                    
                                                        @error('password')
                                                            <div class="error-message">
                                                                {{$message}}</div>
                                                        @enderror
                                                    
                                                        
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Confirmer le mot de passe</label>
                                                        <div class="password-container">
                                                            @error('password_confirmation')
                                                            <i class="fa-solid fa-exclamation-circle error-icon" style="color:#ff6b6b;position:absolute;right:300px;"></i> <!-- Icône d'alerte -->
                                                            @enderror
                                                            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="••••••••"
                                                            class="@error('password_confirmation') border-danger @enderror"  >
                                                            <i class="fa-solid fa-eye togglePassword"></i>
                                                            <br>
                                                        
                                                        </div>    @error('password_confirmation')
                                                            <div class="error-message">{{ $message }}</div>
                                                            @enderror
                                                    </div>
                                                    <button type="submit" class="btn-save">Enregistrer les modifications</button>

                                                </form>
                                            

                                            
                                                
                                            

                                    </div>
                            </div>
                    </div>
                                
                            
                </div>
            </div>

        </section>
    </div>
    
</body>

<script type="module">
    import toast from "https://cdn.jsdelivr.net/npm/solid-toast@latest/dist/toast.min.js";
    window.toast = toast;
</script>
<script>
    document.querySelectorAll(".togglePassword").forEach(function (eyeIcon) {
        eyeIcon.addEventListener("click", function () {
            let passwordField = this.previousElementSibling; // Trouve l'input associé
    
            if (passwordField.type === "password") {
                passwordField.type = "text";
                this.classList.remove("fa-eye");
                this.classList.add("fa-eye-slash");
            } else {
                passwordField.type = "password";
                this.classList.remove("fa-eye-slash");
                this.classList.add("fa-eye");
            }
        });
    });

    document.getElementById("uploadPhoto").addEventListener("change", function(event) {
    let file = event.target.files[0];
    if (file) {
        let reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById("profileImage").src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

</script>
    
    
    
    
@endsection