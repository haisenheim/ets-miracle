
@extends('layouts.admin')



@section('content')
  <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h3>LISTE DES AGENCES</h3>
                        <a href="" data-toggle='modal' data-target='#addAgence' class="btn btn-xs btn-danger pull-right">Ajouter</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-bordered data-table">
                            <thead>
                                <tr>
                                    <th>NOM</th>
                                    <th>CODE</th>
                                    <th>VILLE</th>
                                    <th>PAYS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($agences as $agence)
                                    <tr>
                                        <td>{{ $agence->name }}</td>
                                        <td>{{ $agence->code }}</td>
                                        <td>{{ $agence->ville?$agence->ville->name:'-' }}</td>
                                        <td>{{ $agence->pay?$agence->pay->name:'-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
  </div>
  <div class="modal fade" id="addAgence">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">NOUVELLE AGENCE</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="POST" action="/admin/agences">
        <div class="modal-body">
            @csrf
          <fieldset>
              <legend>Infos</legend>
              <div class="row">

                <div class="col-md-12 col-sm-12">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Nom" class="form-control">
                    </div>
                </div>
                <div class="col-md-12 col-sm-12">
                    <div class="form-group">
                        <select name="ville_id" id="" required class="form-control">
                            <option value="">Choisir la ville ....</option>
                            @foreach ($villes as $ville)
                                <option value="{{ $ville->id }}">{{ $ville->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
              </div>
          </fieldset>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="submit" class="btn btn-danger">Enregistrer</button>
        </div>
        </form>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
@endsection
