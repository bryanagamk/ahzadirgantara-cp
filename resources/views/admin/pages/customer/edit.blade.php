@extends('admin.layouts.app')

@section('title', $state.' | '.$title)

@section('content')
    <!-- MK Drawer Layout -->
    <div class="mdk-drawer-layout__content page">

        <x-admin.breadcrumb :title="$title" :subtitle="$subtitle" items="Master Data,{{ $title }},{{ $state }}"/>

        <div class="container-fluid page__container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <form action="{{ route('admin.customer.update', ['id' => $data->guid_customer]) }}" class="form-insert" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-header card-header-large bg-white">
                                <h1 class="text-center mb-0" style="font-size: 20px">FORM <small style="font-size: 18px">{{ $state }}</small></h1>
                            </div>
                            <div class="card-body pb-1">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="name">Nama Pelanggan</label>
                                            <input class="form-control" type="text" name="name" id="name" placeholder="" value="{{ old('name')!=''?old('name'):$data->name }}" required autofocus>
                                            @if( $errors->first('name') )
                                                <small class="text-red">{{ $errors->first('name') }}</small>
                                            @else
                                                <small class="text-muted">Masukkan nama pelanggan</small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="logo">Logo / Gambar</label>
                                            <input type="file" class="dropify" name="logo" id="logo" data-height="200" data-max-file-size="2M" data-show-remove="false" data-allowed-file-extensions="png jpg jpeg" data-default-file="/storage/images/customer/{{ $data->logo }}">
                                            @if( $errors->first('logo') )
                                                <small class="text-red">{{ $errors->first('logo') }}</small>
                                            @else
                                                <small class="text-muted">Masukkan logo / gambar pelanggan</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="form-group mt-2 mb-2" style="text-align: right">
                                    <a href="{{ route('admin.customer.index') }}" class="btn btn-warning text-white"><i class="fa fa-reply"></i>&nbsp; Kembali</a>
                                    <button type="submit" name="submit" id="btnSubmit" class="btn btn-success" value="submit"><i class="fa fa-save"></i>&nbsp; Simpan perubahan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection