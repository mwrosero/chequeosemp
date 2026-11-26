<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
         
        <title>Login - Integrador de Sercicios Médicos</title>

        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
        <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
         
        <!-- Bootstrap -->
        <link href="{{ asset('vendors/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
        <!-- Font Awesome -->
        <link href="{{ asset('vendors/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
        <!-- NProgress -->
        <link href="{{ asset('vendors/nprogress/nprogress.css') }}" rel="stylesheet">
        <!-- Animate.css -->
        <link href="{{ asset('vendors/animate.css/animate.min.css') }}" rel="stylesheet">
        <!-- Custom Theme Style -->
        <link href="{{ asset('css/custom.min.css') }}" rel="stylesheet">

        <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
    </head>
    <body class="login">
        <div>
            <a class="hiddenanchor" id="signup"></a>
            <a class="hiddenanchor" id="signin"></a>
            <div class="login_wrapper">
                <div class="animate form login_form">
                    @if(Session::has('flash_message_error'))
                        <div class="alert alert-error alert-block">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                            <strong>{{ session('flash_message_error') }}</strong>
                        </div>
                    @endif
                    @if(Session::has('flash_message_success'))
                        <div class="alert alert-success alert-block">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                            <strong>{{ session('flash_message_success') }}</strong>
                        </div>
                    @endif
                    @if(Session::has('flash_message_warning'))
                        <div class="alert alert-warning alert-block">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                            <strong>{{ session('flash_message_warning') }}</strong>
                        </div>
                    @endif
                    <section class="login_content">
                        <form method="POST" action="{{ url('/access') }}">
                            @csrf
                            <h1>Iniciar Sesión</h1>
                            <div>
                                <input type="text" name="username" class="form-control" placeholder="Usuario" required="" />
                            </div>
                            <div>
                                <input type="password" name="password" class="form-control" placeholder="Clave" required="" />
                            </div>
                            <div>
                                <input type="submit" class="btn btn-default submit" value="Acceder">
                                <a class="reset_pass" href="{{ url('/recuperar') }}">¿Olvidó su clave?</a>
                            </div>
                            <div class="clearfix"></div>
                            <div class="separator">
                                <p class="change_link">¿No tiene cuenta?
                                    <a href="#signup" class="to_register"> Crear Cuenta </a>
                                </p>
                                <div class="clearfix"></div>
                                <br />
                                <div>
                                    <h1><img src="{{ asset('images/logo_color.png') }}" alt="..." ></h1>
                                    <p>©2018 - Akold</p>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
                <div id="register" class="animate form registration_form">
                    <section class="login_content">
                        <form>
                            <h1>Crear cuenta</h1>
                            <div>
                                <input type="text" class="form-control" placeholder="Usuario" required="" />
                            </div>
                            <div>
                                <input type="email" class="form-control" placeholder="Correo electrónico" required="" />
                            </div>
                            <div>
                                <input type="password" class="form-control" placeholder="Clave" required="" />
                            </div>
                            <div>
                                <a class="btn btn-default submit" href="{{ url('/home') }}">Registrarme</a>
                            </div>
                            <div class="clearfix"></div>
                            <div class="separator">
                                <p class="change_link">¿Ya está registrado ?
                                    <a href="#signin" class="to_register"> Acceder </a>
                                </p>
                                <div class="clearfix"></div>
                                <br />
                                <div>
                                    <h1><img src="{{ asset('images/logo_color.png') }}" alt="..." ></h1>
                                    <p>©2018 - Akold</p>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
        <style>
            .form {
                background: #ffffff;
                padding: 25px;
            }
        </style>
        <!-- jQuery -->
        <script src="{{ asset('vendors/jquery/dist/jquery.min.js') }}"></script>
        <!-- Bootstrap -->
        <script src="{{ asset('vendors/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    </body>
</html>