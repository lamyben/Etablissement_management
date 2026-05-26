<!-- General JS Scripts -->
<script src="{{asset('dashboard/js/app.min.js')}}"></script>
<!-- JS Libraies -->
<script src="{{ asset('dashboard/bundles/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('dashboard/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('dashboard/bundles/jquery-ui/jquery-ui.min.js') }}"></script>

<script src="{{asset('dashboard/bundles/apexcharts/apexcharts.min.js')}}"></script>

<!-- Page Specific JS File -->
<script src="{{asset('dashboard/js/page/index.js')}}"></script>

<!-- Template JS File -->
<script src="{{asset('dashboard/js/scripts.js')}}"></script>
<!-- Custom JS File -->
<script src="{{asset('dashboard/js/custom.js')}}"></script>
<!-- Toast JS File -->
<script src="{{asset('dashboard/bundles/select2/dist/js/select2.full.min.js')}}"></script>
{{-- <script src="{{asset('dashboard/js/toastr.js')}}"></script> --}}

<!-- Validation de modal script -->


<script>
  $(document).ready(function() {
    toastr.options = {
    "closeButton": true,
    "progressBar": true,
    "positionClass": "toast-top-right",
  }
      @if (Session::has('message'))
        toastr.success('{{ Session::get('message') }}');
      @endif
      @if (Session::has('warning'))
        toastr.warning('{{ Session::get('warning') }}');
      @endif
      @if (Session::has('error'))
        toastr.error('{{ Session::get('error') }}');
      @endif
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


<!-- Modal with form -->

<script>
  $(document).ready(function() {
  $('#submitButton').on('click', function(e) {
   e.preventDefault(); // Empêche le rechargement de la page
  
   $('.text-danger').text(''); // Réinitialiser les erreurs
   $('.form-control').removeClass('is-invalid'); // Supprimer les bordures rouges des anciens champs erronés
  
   $.ajax({
       url: "{{ route('user.store') }}", // Assurez-vous que cette route est correcte
       method: "POST",
       data: $('#userForm').serialize(), // Récupération des données du formulaire
       dataType: 'json',
       headers: {
           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
       },
       success: function(response) {
           // Ajouter le nouveau responsable dans le dropdown
           $('#responsableDropdown').append(response.option);
  
           // Fermer le modal
           $('#exampleModal').modal('hide');
  
           // Réinitialiser le formulaire après soumission réussie
           $('#userForm')[0].reset();
  
           toastr.success("Utilisateur ajouté avec succès !");
       },
       error: function(xhr) {
           if (xhr.status === 422) {
               var errors = xhr.responseJSON.errors;
  
               // Affichage des erreurs sous chaque champ
               if (errors.nom) {
                   $('#nomError').text(errors.nom[0]);
                   $('#nom').addClass('is-invalid');
               }
               if (errors.prenom) {
                   $('#prenomError').text(errors.prenom[0]);
                   $('#prenom').addClass('is-invalid');
               }
               if (errors.email) {
                   $('#emailError').text(errors.email[0]);
                   $('#email').addClass('is-invalid');
               }
               if (errors.telephone) {
                   $('#telephoneError').text(errors.telephone[0]);
                   $('#telephone').addClass('is-invalid');
               }
               if (errors.password) {
                   $('#passwordError').text(errors.password[0]);
                   $('#password').addClass('is-invalid');
               }
               if (errors.DateFct) {
                   $('#DateFctError').text(errors.DateFct[0]);
                   $('#DateFct').addClass('is-invalid');
               }
  
               // Message d'erreur global avec Toastr
               toastr.error("Veuillez corriger les erreurs et réessayer.", "Erreur !");
           }
       }
   });
  });
  });
</script>
  
  
 <!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Summernote JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

  <script>
    $(document).ready(function () {
        // Initialisation de Summernote
        $('#summernote').summernote({
    height: 300,
    dialogsInBody: true,
    placeholder: 'Écrivez ici...',
    toolbar: [
                ['style', ['style']],
                ['fontname', ['fontname']],
                ['fontsize', ['fontsize']],
                ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['picture', 'link', 'video', 'table', 'hr']],
                ['view', ['fullscreen', 'codeview', 'help']],
                ['misc', ['undo', 'redo']]
            ]
});


        // Initialisation de NiceScroll sur le body (ou remplace "body" par ton sélecteur)
        
    });
</script>


<!-- NiceScroll -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.nicescroll/3.7.6/jquery.nicescroll.min.js"></script>
