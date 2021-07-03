<!doctype html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <title>NyotaShop Manager</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="NyotaShop Manager By Alliages Technologies" name="description" />
        <meta content="NyotaShop Manager" name="Clement ESSOMBA" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset('img/logo.png') }}">

        <link rel="stylesheet" href="{{asset('css/adminlte.css')}}">
        <style>
            body{
                background: #f9faf9;
                background: -webkit-gradient(to right, #ccc444, #40e0d0,#4fd345);
                background: linear-gradient(to right, #5bbdd6,#FFFFFF,#5bbdd6);
            }

        </style>

    </head>

    <body class="">

        <div class="account-pages my-5 pt-1">
            <div class="container">

                <!-- end row -->

                <div class="row justify-content-center">
                    <div class="col-lg-5">
                        <div class="" style="background: transparent; border: none">
                            <div class="card-body p-4">
                                 <div class="text-center mb-5">
                                    <a href="/" class="logo"><img src="{{ asset('img/logo.png') }}" style="border-radius: 50%" height="120" alt="logo"></a>
                                    <h5 class="font-size-24 font-bold mb-4 text-info" style="margin-top:20px; font-weight: 900">NYOTA SHOP MANAGER</h5>
                                </div>

                                <div class="p-2">

                                    <form class="form-horizontal" action="{{ route('login') }}" method="post">
                                         {{ csrf_field() }}
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group mb-4">
                                                    <input type="email" name="email" class="form-control" id="email" placeholder="Saisir votre adresse email">
                                                </div>
                                                <div class="form-group mb-4">
                                                    <input name="password" type="password" class="form-control" id="password" placeholder="Saisir votre mot de passe">
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="customControlInline">
                                                            <label class="custom-control-label" for="customControlInline">Se souvenir de moi</label>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="mt-4">
                                                    <button class="btn btn-info btn-block waves-effect waves-light" type="submit">Se Connecter</button>
                                                </div>

                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
        </div>
        <!-- end Account pages -->
        <div style="position: fixed; bottom: 20px; height: 90px; width: 100%; text-align: center;">
           <span style="color: #cc6600; font-style:italic">By</span>
           <img src="<?= asset('img/logo-alt.png') ?>" height="90" alt=""/>
        </div>

    </body>
</html>
