@extends('responsable-depart.layouts.master')

@section('content')
<div class="main-content">
  <section class="section">
    <div class="row">
      <!-- Card: Nombre de filières -->
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="row">
              <div class="col-lg-6 pr-0 pt-3">
                <div class="card-content">
                  <h5 class="font-15">Filières</h5>
                  <h2 class="mb-3 font-18">{{ $nombreFilieres }}</h2>
                </div>
              </div>
              <div class="col-lg-6 pl-0">
                <div class="banner-img">
                  <img src="{{ asset('images/icones/filieres.png') }}" alt="">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card: Modules -->
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="row">
              <div class="col-lg-6 pr-0 pt-3">
                <div class="card-content">
                  <h5 class="font-15">Modules</h5>
                  <h2 class="mb-3 font-18">{{ $nombreModules }}</h2>
                </div>
              </div>
              <div class="col-lg-6 pl-0">
                <div class="banner-img">
                  <img src="{{ asset('images/icones/modules.png') }}" alt="">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card: Professeurs -->
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="row">
              <div class="col-lg-6 pr-0 pt-3">
                <div class="card-content">
                  <h5 class="font-15">Professeurs</h5>
                  <h2 class="mb-3 font-18">{{$nombreProfesseurs }}</h2>
                </div>
              </div>
              <div class="col-lg-6 pl-0">
                <div class="banner-img">
                  <img src="{{ asset('images/icones/professeur.png') }}" alt="">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card: Étudiants -->
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="row">
              <div class="col-lg-6 pr-0 pt-3">
                <div class="card-content">
                  <h5 class="font-15">Étudiants</h5>
                  <h2 class="mb-3 font-18">{{ $nombreEtudiants }}</h2>
                </div>
              </div>
              <div class="col-lg-6 pl-0">
                <div class="banner-img">
                  <img src="{{ asset('images/icones/students.png') }}" alt="">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Graphique -->
    <div class="row mt-4">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4>Étudiants par Filière</h4>
          </div>
          <div class="card-body">
            <canvas id="chartFiliere" height="100"></canvas>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('chartFiliere').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: @json($labels), // Noms des filières
      datasets: [{
        label: 'Nombre d\'étudiants',
        data: @json($etudiantsParFiliere),
        backgroundColor: 'rgba(75, 192, 192, 0.6)',
        borderColor: 'rgba(75, 192, 192, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          suggestedMax: 500
        }
      },
      plugins: {
        legend: {
          display: true
        },
        title: {
          display: true,
          text: 'Répartition des étudiants par filière'
        }
      }
    }
  });
</script>
@endsection
