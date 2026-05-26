@extends('responsable-filiere.layouts.master')

@section('content')
<div class="main-content">
  <section class="section">
    <div class="row">
      {{-- Carte : Nombre de niveaux --}}
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="row align-items-center justify-content-between">
              <div class="col-6 pr-0 pt-3">
                <div class="card-content">
                  <h5 class="font-15">Nombre de niveaux</h5>
                  <h2 class="mb-3 font-18">{{ $nombreNiveaux }}</h2>
                </div>
              </div>
              <div class="col-6 pl-0">
                <div class="banner-img">
                  <img src="{{ asset('images/icones/niveau.png') }}" alt="">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Carte : Nombre de modules --}}
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="row align-items-center justify-content-between">
              <div class="col-6 pr-0 pt-3">
                <div class="card-content">
                  <h5 class="font-15">Modules de la filière</h5>
                  <h2 class="mb-3 font-18">{{ $totalModules }}</h2>
                </div>
              </div>
              <div class="col-6 pl-0">
                <div class="banner-img">
                  <img src="{{ asset('images/icones/modules.png') }}" alt="">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Carte : Nombre de professeurs --}}
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="row align-items-center justify-content-between">
              <div class="col-6 pr-0 pt-3">
                <div class="card-content">
                  <h5 class="font-15">Professeurs</h5>
                  <h2 class="mb-3 font-18">{{ $nombreProfs }}</h2>
                </div>
              </div>
              <div class="col-6 pl-0">
                <div class="banner-img">
                  <img src="{{ asset('images/icones/professeur.png') }}" alt="">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Carte : Nombre d'étudiants --}}
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="row align-items-center justify-content-between">
              <div class="col-6 pr-0 pt-3">
                <div class="card-content">
                  <h5 class="font-15">Étudiants</h5>
                  <h2 class="mb-3 font-18">{{ $nombreEtudiants }}</h2>
                </div>
              </div>
              <div class="col-6 pl-0">
                <div class="banner-img">
                  <img src="{{ asset('images/icones/students.png') }}" alt="">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Graphe : Étudiants par niveau --}}
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4>Étudiants par niveau</h4>
          </div>
          <div class="card-body">
            <canvas id="chart2" height="230"></canvas>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

{{-- Chart.js CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

{{-- Script Graphique --}}
<script>
const ctx = document.getElementById('chart2').getContext('2d');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($labels),
        datasets: [{
            label: 'Nombre d\'étudiants',
            data: @json($dataEtudiants),
            backgroundColor: 'rgba(75, 192, 192, 0.6)',
            borderRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            title: {
                display: true,
                text: 'Nombre d\'étudiants par niveau'
            }
        },
   scales: {
    y: {
        beginAtZero: true,
        max: 200,
        ticks: {
            stepSize: 10
        }
    }
}


    }
});
</script>

@endsection
