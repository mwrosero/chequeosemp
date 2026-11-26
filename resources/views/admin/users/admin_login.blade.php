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
    <!--link rel="stylesheet" href="{{ asset('css/backend_css/icon-captcha.min.css') }}" /-->
</head>
<body>
    <div id="messagesbox">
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
    </div>
    <div id="loginbox">
        <form id="loginform" class="form-vertical" method="post" action="{{ url('login') }}">
            @csrf
            <input type="hidden" name="correct_answer" value="{{ $correcta }}">
            <input type="hidden" name="user_answer" id="user_answer">
            <div class="control-group normal_text">
                <h3>
                    <img src="{{ asset('images/backend_images/logo.png') }}" alt="Logo" id="logo" />
                </h3>
            </div>
            <div class="control-group">
                <div class="controls">
                    <div class="main_input_box">
                        <span class="add-on bg_lb"><i class="icon-user"> </i></span>
                        <input type="text" placeholder="Usuario" name="email" required autofocus value="{{ $email }}" />
                    </div>
                </div>
            </div>
            <div class="control-group">
                <div class="controls">
                    <div class="main_input_box">
                        <span class="add-on bg_lb"><i class="icon-lock"></i></span>
                        <input type="password" placeholder="Clave" name="password" required/>
                    </div>
                </div>
            </div>
            <div class="captcha-box">
                <p class="title-captcha">Verificación de seguridad</p>
                <span class="subtitle-captcha">Presione sobre la imagen que contenga  <b>{{ $correcta_label }}</b></span>
                <div class="images-box">
                    @foreach ($imagenes as $key => $imagen)
                        <div class="item-image" data-rel="{{ $imagen['id'] }}">
                            <img src="{{ asset('images/backend_images/captcha/icon-'.$imagen['id'].'.png') }}" alt="">
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="captcha-holder"></div>

            <div class="form-actions">
                <span class="pull-left">
                    <a href="#" class="flip-link btn btn-info" id="to-recover">Olvidé mi clave</a>
                </span>
                <span class="pull-right">
                    <input type="submit" value="Acceder" class="btn btn-success btn_login" />
                </span>
            </div>
        </form>
        <form id="recoverform" class="form-vertical" method="post" action="{{ url('recuperar') }}">
            @csrf
            <p class="normal_text">Ingrese su correo electrónico y se le enviara un correo con las instrucciones para recuperar su clave.</p>
            
            <div class="controls">
                <div class="main_input_box">
                    <span class="add-on bg_lb"><i class="icon-envelope"></i></span><input name="email_recuperar" type="email" placeholder="Correo electrónico" required="true" />
                </div>
            </div>
            
            <div class="form-actions">
                <span class="pull-left"><a href="#" class="flip-link btn btn-success" id="to-login">&laquo; Volver para acceder</a></span>
                <span class="pull-right"><input type="submit" value="Recuperar" class="btn btn-info" /></span>
            </div>
        </form>
    </div>
    
    <script src="{{ asset('js/backend_js/jquery.min.js') }}"></script> 
    <script src="{{ asset('js/backend_js/matrix.login.js') }}"></script> 
    <script src="{{ asset('js/backend_js/jquery.min.js') }}"></script> 
    <script src="{{ asset('js/backend_js/bootstrap.min.js') }}"></script>
    <!--script src="{{ asset('js/backend_js/icon-captcha.min.js') }}"></script-->

    <script>
        $(document).ajaxStart(function () {
            console.log('Empezo Ajax');
        }).ajaxStop(function () {
            $(this).unbind("ajaxStart");
            console.log('Finalizo Ajax');
        }).ajaxError(function (e,xhr,opt) {     
            console.log('Location: '+ opt.url + ' - Status Code: ' + xhr.status + ' - Reason: ' + xhr.statusText);
        });
        
        $(document).ready(function(){
            $('.item-image').click(function(){
                $('.btn_login').css("pointer-events","auto");
                $('.item-image').removeClass('item-selected');
                $(this).addClass('item-selected');
                var id = $(this).attr("data-rel");
                $("#user_answer").val(id);
            });
            $('.pull-right').click(function(){
                //alert(9);
            });
        });
    </script>
</body>

</html>
