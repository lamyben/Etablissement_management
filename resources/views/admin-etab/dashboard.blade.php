@extends('admin-etab.layouts.master')
@section('content')

<div class="main-content">
  <section class="section">
    <div class="row">
      <!-- Nombre de Départements -->
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
              <div class="row">
                <div class="col-lg-6 pr-0 pt-3">
                  <div class="card-content">
                    <h5 class="font-15">Départements</h5>
                    <h2 class="mb-3 font-18">{{ $nombreDepartements }}</h2>
                  </div>
                </div>
                <div class="col-lg-6 pl-0">
                  <div class="banner-img">
                    <img src="{{ asset('images/icones/departement.png') }}" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Nombre de Filières -->
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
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
      </div>

      <!-- Nombre de Professeurs -->
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
              <div class="row">
                <div class="col-lg-6 pr-0 pt-3">
                  <div class="card-content">
                    <h5 class="font-15">Professeurs</h5>
                    <h2 class="mb-3 font-18">{{ $nombreProfesseurs }}</h2>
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
      </div>

      <!-- Nombre d'Étudiants -->
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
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
    </div>

    <!-- Graphique -->
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4>Nombre d'Étudiants par Département</h4>
          </div>
          <div class="card-body">
            <canvas id="chartEtudiantsDepartement" height="100"></canvas>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('chartEtudiantsDepartement').getContext('2d');
  const chart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: @json($departementsLabels), // noms des départements
      datasets: [{
        label: 'Étudiants',
        data: @json($etudiantsParDepartement), // nombre d’étudiants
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
          ticks: {
            stepSize: 10,
            maxTicksLimit: 1000
          }
        }
      }
    }
  });
</script>

@endsection
