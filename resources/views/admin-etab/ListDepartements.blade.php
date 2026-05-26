@extends('admin-etab.layouts.master')
@section('content')
<style>
    body {
    font-family: Arial, sans-serif;
    background-color: #f4f7fc;
    margin: 0;
    padding: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.container {
    /* width: 90%;
    max-width: 1000px;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); */
}

h2 {
    text-align: left;
    color: #333;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

thead {
    background: #007bff;
    color: white;
}

th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}

th {
    text-transform: uppercase;
    font-size: 14px;
}

tbody tr:nth-child(even) {
    background: #f8f9fa;
}

tbody tr:hover {
    background: #e9ecef;
}

button {
    border: none;
    cursor: pointer;
    padding: 5px;
    border-radius: 5px;
    margin: 2px;
}

.edit {
    background: #ffc107;
    color: white;
}

.delete {
    background: #dc3545;
    color: white;
}


.add-department {
    background: #14d3ed;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-bottom: 10px;
    position: relative;
    top:10px;
    left:700px;
}

.add-department:hover {
    background: #0d7b8e;
}

select {
    appearance: none; /* Supprime le style par défaut */
    background-color: white;
    cursor: pointer;
    padding: 10px;
    font-size: 16px;
    font-weight: bold;
    border: 2px solid #007bff;
    border-radius: 5px;
    color: #333;
}

</style>

<body>
 
    <button type="button" class="add-department" onclick="window.location.href='{{ url('/AjouterDepartement') }}'">Nouveau département</button>
    {{-- <button type="button" class="add-department" onclick="ajouterDepartement()" data-toggle="modal" data-target="#exampleModal">➕ Ajouter un Département</button>    </div> --}}
    <div class="container">
        <h2>Listes des départements </h2><br>
        <table>
            <thead>
                <tr>
                   
                    <th>Nom de Département </th>
                    <th>Description</th>
                    <th>Responsable</th>
             
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>ENCG</td>
                    <td>École Nationale de Commerce et de Gestion</td>
                    <td>Responsable_A</td>
                   
                   
                </tr>
                <tr>
                    <td>FST</td>
                    <td>Faculté des Sciences et Technique</td>
                    <td>Responsable_B</td>
                   
                
                </tr>
                <tr>
                    <td>I2S</td>
                    <td>Institut des Sciences du Sport</td>
                    <td>Responsable_C </td>
                 
                </tr>
            </tbody>
        </table>
    </div>
  

    <!-- Modal with form -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="formModal"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="formModal">Ajouter un Département</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form class="">
            <div class="form-group">
              <label for="name">Nom :</label>
              <div class="input-group">
                <input type="text" id="name" name="name"  class="form-control" placeholder="Nom du département" required>
              </div>
            </div>
            <div class="form-group">
                <label for="name">Description  :</label>
                <div class="input-group">
                    <input type="text" id="description" name="description" class="form-control" placeholder="Description" required>
                </div>
            </div>

            <div class="form-group">
                <label for="responsable">Responsable :</label>
                    <select id="responsable" name="responsable" class="form-control" required>
                        <option value="" disabled selected>Choisissez un responsable</option>
                        <option value="ali">Ali Mohamed</option>
                        <option value="sarah">Sarah Benali</option>
                        <option value="youssef">Youssef El Amrani</option>
                        <option value="nadia">Nadia Kacem</option>
                        <option value="autre"><button type="button" data-toggle="modal" data-target="#basicModal">autre</button></option>

                    </select>
            </div>
            <button type="button" class="btn btn-primary m-t-15 waves-effect">Ajouter</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  
</body> 
   
@endsection