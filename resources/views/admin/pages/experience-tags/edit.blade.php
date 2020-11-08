@extends('admin.layouts.app')

@section('title', $state.' | '.$title)

@section('content')
    <!-- MK Drawer Layout -->
    <div class="mdk-drawer-layout__content page">

        <x-admin.breadcrumb :title="$title" :subtitle="$subtitle" items="Master Data,{{ $title }},Pengalaman,{{ $state }}"/>

        <div class="container-fluid page__container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="card">
                        <form action="{{ route('admin.experience-tags.update', ['id' => $data->id]) }}" class="form-insert" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-header card-header-large bg-white">
                                <h1 class="text-center mb-0" style="font-size: 20px">FORM <small style="font-size: 18px">{{ $state }}</small></h1>
                            </div>
                            <div class="card-body pb-1">
                                <div class="form-group">
                                    <label for="tags">Tags</label>
                                    <input class="form-control" type="text" name="tags" id="tags" placeholder="" value="{{ old('tags')!=''?old('tags'):$data->name }}" required autofocus>
                                    @if( $errors->first('tags') )
                                        <small class="text-red">{{ $errors->first('tags') }}</small>
                                    @else
                                        <small class="text-muted">Masukkan nama tags</small>
                                    @endif
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="form-group mt-2 mb-2" style="text-align: right">
                                    <a href="{{ route('admin.experience-tags.index') }}" class="btn btn-warning text-white"><i class="fa fa-reply"></i>&nbsp; Kembali</a>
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