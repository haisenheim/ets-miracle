
@extends('layouts.marchand')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">
      <h1 class="m-0">CATEGORIES</h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
      <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">Articles</a></li>
        <li class="breadcrumb-item active">all</li>
      </ol>
    </div><!-- /.col -->
  </div><!-- /.row -->
@endsection

@section('content')
  <div class="container-fluid">
        <div class="row">
            <div class="col-md-4 col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="">
                            <ul class="pull-right list-inline" style="float: right">
                                <li class="list-inline-item">
                                    <a href="#" data-toggle="modal" data-target="#new" class="btn btn-xs btn-success"><i class="fa fa-plus"></i> Creer </a>
                                </li>
                            </ul>
                          <ul id="tree1">
                              @foreach($categories as $category)
                                  <li>
                                    <span><img src="{{ $category->photo }}" height="25" alt=""></span>
                                    @if ($category->articles->count())
                                    <a href="/marchand/category/{{ $category->id }}">{{ $category->name }}</a>
                                    @else
                                    {{ $category->name }}
                                    @endif
                                      @if(count($category->children))
                                          @include('includes.manageChild',['childs' => $category->children])
                                      @endif

                                  </li>
                              @endforeach
                          </ul>
                          <link rel="stylesheet" href="{{asset('css/treeview.css')}}">
                        <script src="/js/treeview.js"></script>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8 col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ $first->name }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-striped data-table">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>CODE</th>
                                        <th>DESIGNATION</th>
                                        <th>PRIX</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($first->articles as $article )
                                        <tr>
                                            <td><img src="http://{{ $article->photo }}" height="75" alt=""></td>
                                            <td>{{ $article->sku }}</td>
                                            <td>{{ $article->name }}</td>
                                            <td>{{ number_format($article->price,0,',','.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
  </div>

  <div class="modal fade" id="new">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Nouveau rayon</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <form enctype="multipart/form-data" action="/marchand/rayon" method="POST">
                @csrf
                <div class="row form-group">
                    <div class="col-md-12">
                        <!-- <label for="fname">First Name</label> -->
                        <input type="text" id="name" name="name" class="form-control" placeholder="Nom du rayon">
                    </div>
                </div>

                <div class="row form-group">
                    <div class="col-md-12">
                        <label for="photo">Photo</label>
                        <input type="file" required id="photo" name="photo" class="form-control" placeholder="Nom du rayon">
                    </div>
                </div>

                <div class="form-group">
                    <input type="submit" value="Creer" class="btn btn-primary">
                </div>

            </form>
        </div>

      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
<link rel="stylesheet" href="{{asset('css/adminlte.css')}}">
<link rel="stylesheet" href="{{asset('css/treeview.css')}}">
<script src="{{asset('js/treeview.js')}}"></script>

@endsection
