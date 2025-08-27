@extends('layouts.app')

@section('template_title')
    {{ $dato->name ?? __('Show') . " " . __('Dato') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Dato</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('datos.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Nombre Empresa:</strong>
                                    {{ $dato->nombre_empresa }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Numero Empleado:</strong>
                                    {{ $dato->numero_empleado }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Ubicacion:</strong>
                                    {{ $dato->ubicacion }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Ciudad:</strong>
                                    {{ $dato->ciudad }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
