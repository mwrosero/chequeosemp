<!DOCTYPE html>
<html lang="en">

<head>
    <title>Veris - Sistema de Documentación de Facturas</title><meta charset="UTF-8" />
    <meta author="Michael Rosero Peralta - Akold">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset('css/backend_css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/backend_css/bootstrap-responsive.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/backend_css/matrix-login.css') }}" />
    <link href="{{ asset('fonts/backend_fonts/css/font-awesome.css') }}" rel="stylesheet" />
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>

</head>
<body>
    <div id="loginbox">
        <form id="resetform" class="form-vertical" method="post" action="{{ url('restaurar') }}">
            @csrf
            <input type="hidden" value="{{ $email }}" name="email">
            <input type="hidden" value="{{ $token }}" name="token">
            <div class="control-group normal_text">
                <h3>
                    <img src="{{ asset('images/backend_images/logo.png') }}" alt="Logo" id="logo" />
                </h3>
            </div>
            <p class="subtitle-form">Recuperación de Clave</p>
            <div class="control-group">
                <div class="controls">
                    <div class="main_input_box">
                        <span class="add-on bg_lb"><i class="icon-lock"></i></span>
                        <input type="text" placeholder="Clave Nueva" name="new_pwd" id="new_pwd" required/>
                    </div>
                </div>
            </div>
            <div class="control-group">
                <div class="controls">
                    <div class="main_input_box">
                        <span class="add-on bg_lb"><i class="icon-lock"></i></span>
                        <input type="text" placeholder="Confirmar Clave Nueva" name="confirm_pwd" id="confirm_pwd" required/>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <span class="pull-right">
                    <input type="submit" value="Recuperar" class="btn btn-success" />
                </span>
            </div>
        </form>
        @if(Session::has('flash_message_error'))
            <div class="alert alert-warning alert-block">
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
    </div>
    <script src="{{ asset('js/backend_js/jquery.min.js') }}"></script> 

    <script src="{{ asset('js/backend_js/jquery.ui.custom.js') }}"></script> 
    <script src="{{ asset('js/backend_js/bootstrap.min.js') }}"></script> 
    <script src="{{ asset('js/backend_js/bootstrap-datepicker.js') }}"></script> 
    <script src="{{ asset('js/backend_js/bootstrap-datetimepicker.js') }}"></script> 
    <script src="{{ asset('js/backend_js/bootstrap-datetimepicker.es.js') }}"></script> 
    <script src="{{ asset('js/backend_js/jquery.uniform.js') }}"></script>
    <script src="{{ asset('js/backend_js/jquery.validate.js') }}"></script> 
    <script src="{{ asset('js/backend_js/matrix.js') }}"></script> 
    <script src="{{ asset('js/backend_js/matrix.form_validation.js') }}"></script>
    <script src="{{ asset('js/backend_js/jquery.ui.custom.js') }}"></script> 
</body>

</html>
