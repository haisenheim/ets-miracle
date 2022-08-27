
@extends('layouts.admin')


@section('content')
  <div class="container-fluid">
    <div class="">

        <table class="table table-bordered table-striped table-sm data-table">
            <thead>
                <tr>
                    <th>NOM</th>
                    <th>TELEPHONE</th>
                    <th>PAYS</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($clients as $client )
                    <tr>
                        <td>{{ $client->name }}</td>
                        <td>{{ $client->phone }}</td>
                        <td>{{ $client->pay?$client->pay->name:'-' }}</td>
                        <td></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="pagination">
            {{ $clients->links() }}
        </div>
      </div>
  </div>
  <script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- ChartJS -->
<script src="{{asset('plugins/chart.js/Chart.min.js')}}"></script>
<script src="{{asset('js/canvasjs.min.js')}}"></script>

@include('includes.data-table')
<!-- AdminLTE App -->
<script src="{{asset('dist/js/adminlte.min.js')}}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{asset('dist/js/demo.js')}}"></script>


@endsection
