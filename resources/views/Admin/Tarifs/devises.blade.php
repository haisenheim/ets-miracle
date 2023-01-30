
@extends('layouts.admin')



@section('content')
  <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h3>DEVISES</h3>
                        <a href="" data-toggle='modal' data-target='#addAgence' class="btn btn-xs btn-danger pull-right">Ajouter</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-bordered data-table">
                            <thead>
                                <tr>
                                    <th>NOM</th>
                                    <th>ABBRIVIATION</th>
                                    <th>VALEUR</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($devises as $agence)
                                    <tr>
                                        <td>{{ $agence->name }}</td>
                                        <td>{{ $agence->abb }}</td>
                                        <td>{{ $agence->valeur }}</td>
                                        <td>
                                            <a data-id="{{ $agence->id }}" data-valeur="{{ $agence->valeur }}" data-toggle="modal" data-target="#editModal" class="btn btn-edit btn-sm btn-warning" title="Modifier" ><i class="fa fa-pen"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
  </div>
  <div class="modal fade" id="editModal">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">MODIFIER LA VALEUR</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="POST" action="/admin/devises">
        <div class="modal-body">
            @csrf
            <input type="hidden" name="id" id="id">
            <div class="form-group">
                <input type="text" id="valeur" class="form-control" name="valeur">
            </div>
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

  <script>
    $('.btn-edit').click(function(){
        var valeur = $(this).data('valeur');
        var id = $(this).data('id');
        $('#id').val(id);
        $('#valeur').val(valeur);
    });
  </script>
@endsection
