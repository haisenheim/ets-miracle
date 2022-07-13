
@extends('layouts.marchand')


@section('content')
    <style>
        ul#custom-tabs{
            margin: 0.5rem 0;
            background-color: transparent;
            padding: 0 10px;
            border: none;

        }
        .content-submenu a.nav-link.active {
            background: #1199EE;
            border: 1px solid #1199FF;
            color: #ffffff;
            border-radius: 5px;
            padding: 0.25rem 1.5rem;
            box-shadow: none;
        }
        .content-submenu a.nav-link {
            border: none;
            box-shadow: none;
            text-align: center;
            font-weight: bold;
            color: #cccccc
        }
        ul#custom-tabs .nav-item {
           width: 50%;
        }
    </style>
  <div class="container">

      <div class="">
                  <ul style="" class="nav nav-tabs content-submenu" id="custom-tabs" role="tablist">
                    <li class="nav-item">
                      <a class="nav-link active" id="custom-tabs-tous-tab" data-toggle="pill" href="#custom-tabs-tous" role="tab" aria-controls="custom-tabs-tous" aria-selected="true">Cashback</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="custom-tabs-bienvenu-tab" data-toggle="pill" href="#custom-tabs-bienvenu" role="tab" aria-controls="custom-tabs-bienvenu" aria-selected="false">Factures NYOTA</a>
                    </li>
                  </ul>
                <div class="tab-content" id="custom-tabs-two-tabContent">
                  <div class="tab-pane fade show active" id="custom-tabs-tous" role="tabpanel" aria-labelledby="custom-tabs-tous">
                      <div class="container table-responsive">
                              <table class="table table-striped table-sm table-hover data-table">
                                  <thead>
                                      <tr>
                                          <th>Description de la récompense</th>
                                          <th>Validité</th>
                                          <th>Echéance</th>
                                          <th>Nombre de
                                            bénéficiaires</th>
                                            <th>ROI
                                                <span style="font-size: 0.6rem">(vente additionnelle / vente
                                                habituelle)</span>
                                            </th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                      <tr>
                                        <td>Réduction immédiate de 5%</td>
                                        <td><a href="#">Tous les mardis: 15h-18h</a></td>
                                        <td><a href="#">30 juin 22</a></td>
                                        <td>4677</td>
                                        <td><a href="#">23%</a></td>
                                    </tr>
                                    <tr>
                                        <td>Réduction immédiate de 5%</td>
                                        <td><a href="#">Tous les mardis: 15h-18h</a></td>
                                        <td><a href="#">30 juin 22</a></td>
                                        <td>4677</td>
                                        <td><a href="#">23%</a></td>
                                    </tr>
                                    <tr>
                                        <td>Réduction immédiate de 5%</td>
                                        <td><a href="#">Tous les mardis: 15h-18h</a></td>
                                        <td><a href="#">30 juin 22</a></td>
                                        <td>4677</td>
                                        <td><a href="#">23%</a></td>
                                    </tr>
                                    <tr>
                                        <td>Réduction immédiate de 5%</td>
                                        <td><a href="#">Tous les mardis: 15h-18h</a></td>
                                        <td><a href="#">30 juin 22</a></td>
                                        <td>4677</td>
                                        <td><a href="#">23%</a></td>
                                    </tr>
                                  </tbody>
                              </table>
                              <div class="pull-right text-right mb-3">
                                    <button class="btn btn-primary">Créer une récompense</button>
                              </div>
                      </div>
                  </div>
                  <div class="tab-pane fade" id="custom-tabs-bienvenu" role="tabpanel" aria-labelledby="custom-tabs-bienvenu">
                     something
                   </div>
                </div>

      </div>
  </div>
@endsection
