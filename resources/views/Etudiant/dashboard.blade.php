
@extends('Etudiant.layouts.master')
@section('content')
<div class="main-content">
  <section class="section">
    <div class="row ">
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
              <div class="row ">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                  <div class="card-content">
                    <h5 class="font-15">Niveaux</h5>
                    <h2 class="mb-3 font-18">{{ $nombreNiveaux }}</h2>
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                  <div class="banner-img">
                    <img src="{{ asset('images/icones/niveau.png') }}" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
              <div class="row ">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                  <div class="card-content">
                    <h5 class="font-15">Nombre de modules validés</h5>
                    <h2 class="mb-3 font-18">{{ $modulesValides }}</h2>
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                  <div class="banner-img">
                    <img src="{{asset('images/icones/checklist.png')}}" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
              <div class="row ">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                  <div class="card-content">
                    <h5 class="font-15">Nombre de modules non validés</h5>
                    <h2 class="mb-3 font-18">{{ $modulesNonValides }}</h2>
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                  <div class="banner-img">
                    <img src="{{asset('images/icones/fail.png')}}" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
              <div class="row ">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                  <div class="card-content">
                    <h5 class="font-15">Nombre totale des Modules</h5>
                   <h2 class="mb-3 font-18">{{ $totalModules }}</h2>
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                  <div class="banner-img">
                    <img src="{{asset('images/icones/programme.png')}}" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
    <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4>Notes par module</h4>
          </div>
          <div class="card-body">
            <canvas id="chart2" height="250"></canvas>
          </div>
        </div>

      </div>
    </div>
  
   
  </section>
  
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('chart2').getContext('2d');

  const chart = new Chart(ctx, {
      type: 'bar',
      data: {
          labels: @json($labels),
          datasets: [
              {
                  label: 'Session normale',
                  data: @json($notesNormale),
                  backgroundColor: 'rgba(54, 162, 235, 0.6)'
              },
              {
                  label: 'Session rattrapage',
                  data: @json($notesRattrapage),
                  backgroundColor: 'rgba(255, 99, 132, 0.6)'
              }
          ]
      },
      options: {
          responsive: true,
          plugins: {
              legend: { position: 'top' },
              title: {
                  display: true,
                  text: 'Notes par Module (Session Normale vs Rattrapage)'
              }
          },
          scales: {
              y: {
                  beginAtZero: true,
                  max: 20
              }
          }
      }
  });
</script>

@endsection