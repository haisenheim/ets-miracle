<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Operations</title>

</head>
<body>
    <style>
        .table-bordered thead th, .table-bordered thead td {
            border-bottom-width: 2px;
        }
        .table thead th {
        vertical-align: bottom;
        border-bottom: 2px solid #dee2e6;
            border-bottom-width: 2px;
        }
        .table-striped tbody tr:nth-of-type(2n+1) {
        background-color: rgba(0, 0, 0, 0.05);
        }
        .table-bordered th, .table-bordered td {
        border: 1px solid #dee2e6;
            border-bottom-width: 1px;
            border-left-width: 1px;
        }

élément {

}
table.table-bordered.dataTable tbody th, table.table-bordered.dataTable tbody td {

    border-bottom-width: 0;

}
table.table-bordered.dataTable th, table.table-bordered.dataTable td {

    border-left-width: 0;

}
table.dataTable td, table.dataTable th {

    -webkit-box-sizing: content-box;
    box-sizing: content-box;

}
.table-bordered th, .table-bordered td {

    border: 1px solid #dee2e6;
        border-bottom-width: 1px;
        border-left-width: 1px;

}
.table-sm th, .table-sm td {
    font-size: 11px;
    padding: 0.3rem;

}
    </style>
    <div class="container">
        <h3>LISTING DES OPERATIONS DU {{ date_format($from,'d/m/Y') }} - {{ date_format($to,'d/m/Y') }}</h3>
    </div>
    <table class="table table-sm table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th>DATE ET HEURE</th>
                                <th>OPERATEUR</th>
                                <th>NUMERO</th>
                                <th>MONTANT</th>
                                <th>EXPEDITEUR</th>
                                <th>BENEFICIAIRE</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $somme = 0; ?>
                            @foreach ($operations as $operation)
                                <tr>
                                    <td>{{ date_format($operation->created_at,'d/m/Y H:i:s') }}</td>
                                    <td>{{ $operation->user?$operation->user->name:'-' }} </td>
                                    <td>{{ $operation->name }}</td>
                                    <td>{{ number_format($operation->montant,0,',','.') }}</td>
                                    <td>{{ $operation->client?$operation->client->name:'-' }} - {{ $operation->client?$operation->client->phone:'-' }}</td>
                                    <td>{{ $operation->beneficiaire }} - {{ $operation->phone }} - {{ $operation->pays->code }}</td>
                                </tr>
                                <?php $somme = $somme + $operation->montant; ?>
                            @endforeach
                            <tr>
                                <th colspan="3">TOTAL</th>
                                <th>{{ number_format($operation->montant,0,',','.') }}</th>
                                <th colspan="2"></th>
                            </tr>
                        </tbody>
                    </table>

</body>
</html>
