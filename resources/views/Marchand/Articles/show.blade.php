
@extends('layouts.marchand')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">
      <h3 class="m-0">{{ $article->name}}</h3>
    </div><!-- /.col -->
    <div class="col-sm-6">
      <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">ARTICLE</a></li>
        <li class="breadcrumb-item active">{{ $article->name }}</li>
      </ol>
    </div><!-- /.col -->
  </div><!-- /.row -->
@endsection

@section('content')
  <div class="container mb-2">
      <div class="row">
        <div class="col-md-4 col-sm-12">
            <div class="card card-img card-light">
                <div class="card-body">
                    <img src="{{ $article->photo }}" height="100" alt="">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li>
                            <h5 class="label">{{ $article->name }}</h5>
                        </li>
                        <li>
                            <span class="label">SKU : </span>
                            <span class="value">{{ $article->sku }}</span>
                        </li>
                        <li>
                            <span class="label">Prix : </span>
                            <span class="value"> {{ number_format( $article->price,0,',','.' ) }}</span>
                        </li>
                        <li>
                            <span class="value">Categorie : </span>
                            <span class="value"><a href="{{ $article->category?'/marchand/category/'.$article->category->id :'#' }}"> {{ $article->category?$article->category->name:'-' }} </a></span>
                            <img src="{{ $article->category?$article->category->photo :'#' }}" alt="ici le photo" height="100">
                        </li>
                        <li>
                            <div class="divider"></div>
                        </li>
                        <hr>
                        <li>
                            <span class="value">Resume : </span>
                            <span class="value text-light text-justify">{{ $article->short_description }}</span>
                        </li>
                        <hr>
                        <li>
                            <span class="value">DESCRIPTION COMPLETE : </span>
                            <span class="value text-light text-justify">{{ $article->full_description }}</span>
                        </li>
                    </ul>
                </div>
            </div>
          </div>
          <div class="col-md-8 col-sm-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h5 class="card-title">Chiffres</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li>
                                <h6>NOMBRE DE COMMANDES</h6>
                            </li>
                        </ul>
                    </div>
                </div>
          </div>
      </div>
  </div>

  <div class="modal fade" id="import">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Editer <span class="value">{{ $article->name }}</span></h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <form enctype="multipart/form-data" action="/marchand/import-into-rayon" method="POST">
                @csrf
                <input type="hidden" name="rayon_id" value="">
                <div class="row form-group">
                    <div class="col-md-10 col-sm-12">
                        <label for="fname">Fichier excel</label>
                        <input type="file" id="fname" name="file_to_upload" class="form-control">
                    </div>

                </div>



                <div class="form-group">
                    <input type="submit" value="Importer" class="btn btn-primary">
                </div>

            </form>
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


<div class="modal fade" id="edit">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Edition</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <form enctype="multipart/form-data" action="/marchand/article/save" method="POST">
                @csrf
                <input type="hidden" id="article_id" name="id">
                <div class="row form-group">
                    <div class="col-md-7 col-sm-12">
                        <label for="price">LIBELLE</label>
                        <input type="text" id="name" disabled class="form-control">
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <label for="price">CODE</label>
                        <input type="text" id="code" disabled class="form-control">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-10 col-sm-12">
                        <label for="price">Prix</label>
                        <input type="number" id="price" name="price" class="form-control">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-10 col-sm-12">
                        <label for="fname">Image</label>
                        <input type="file" id="fname" name="photo" class="form-control">
                    </div>
                </div>



                <div class="form-group">
                    <input type="submit" value="ENREGISTRER" class="btn btn-primary">
                </div>

            </form>
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<script>
    $('.btn-edit').click(function(){
        $('#article_id').val($(this).data('id'));
        $('#price').val($(this).data('price'));
        $('#code').val($(this).data('code'));
        $('#name').val($(this).data('name'));
    })
</script>

@endsection
