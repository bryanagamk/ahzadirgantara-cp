@extends('admin.layouts.app')

@section('title', $state.' | '.$title)

@section('content')
    <!-- MK Drawer Layout -->
    <div class="mdk-drawer-layout__content page">

        <x-admin.breadcrumb :title="$title" :subtitle="$subtitle" items="Contact,{{ $title }},{{ $state }}"/>

        <div class="container-fluid page__container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <form action="{{ route('admin.cp.update', ['id' => $data->guid_cp]) }}" class="form-insert" method="POST">
                            @csrf
                            <div class="card-header card-header-large bg-white">
                                <h1 class="text-center mb-0" style="font-size: 20px">FORM <small style="font-size: 18px">Ubah Data</small></h1>
                            </div>
                            <div class="card-body pb-1">
                                <input type="hidden" id="_cookie_last_page" name="_cookie_last_page">
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label for="name">Nama</label>
                                        <input class="form-control" type="text" name="name" id="name" placeholder="" value="{{ old('name') != '' ? old('name') : $data->name }}" autofocus>
                                        @if( $errors->first('name') )
                                            <small class="text-red">{{ $errors->first('name') }}</small>
                                        @else
                                            <small class="text-muted">Masukkan nama cp</small>
                                        @endif
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="email">Email</label>
                                        <input class="form-control" type="email" name="email" id="email" placeholder="" value="{{ old('email') != '' ? old('email') : $data->email }}" autofocus>
                                        @if( $errors->first('email') )
                                            <small class="text-red">{{ $errors->first('email') }}</small>
                                        @else
                                            <small class="text-muted">Masukkan email cp</small>
                                        @endif
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="phone">Nomor Telepon</label>
                                        <input class="form-control" type="text" name="phone" id="phone" placeholder="" value="{{ old('phone') != '' ? old('phone') : $data->phone }}" autofocus>
                                        @if( $errors->first('phone') )
                                            <small class="text-red">{{ $errors->first('phone') }}</small>
                                        @else
                                            <small class="text-muted">Masukkan nomor telepon cp</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="form-group mt-2 mb-2" style="text-align: right">
                                    <a href="{{ route('admin.cp.index') }}" class="btn btn-warning text-white"><i class="fa fa-reply"></i>&nbsp; Kembali</a>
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