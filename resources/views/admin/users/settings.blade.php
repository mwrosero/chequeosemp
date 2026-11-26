@extends('layouts.adminLayout.admin_design')
@section('content')

<div id="content">
    <div id="content-header">
        <div id="breadcrumb">
            <a href="{{ url('/') }}" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Escritorio</a><a href="#" class="current">Configuraciones</a> 
        </div>
        <h1>Administrador de Configuraciones</h1>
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
    <div class="container-fluid">
        <hr>
        <div class="row-fluid">
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Actualizar Clave</h5>
                        </div>
                        <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="{{ url('/update-pwd') }}" name="password_validate" id="password_validate" novalidate="novalidate">
                                @csrf
                                <div class="control-group">
                                    <label class="control-label">Clave actual</label>
                                    <div class="controls">
                                        <input type="password" name="current_pwd" id="current_pwd" class="span11" />
                                        <span id="chkPwd"></span>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">Nueva clave</label>
                                    <div class="controls">
                                        <input type="password" name="new_pwd" id="new_pwd" class="span11"/>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">Confirmar clave</label>
                                    <div class="controls">
                                        <input type="password" name="confirm_pwd" id="confirm_pwd" class="span11" />
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <input type="submit" value="Cambiar clave" class="btn btn-success">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection