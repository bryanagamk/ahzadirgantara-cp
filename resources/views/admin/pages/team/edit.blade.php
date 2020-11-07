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
                        <form action="{{ route('admin.team.update', ['id' => $data->guid_team]) }}" class="form-insert" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-header card-header-large bg-white">
                                <h1 class="text-center mb-0" style="font-size: 20px">FORM <small style="font-size: 18px">{{ $state }}</small></h1>
                            </div>
                            <div class="card-body pb-1">
                                <div class="form-group">
                                    <label for="name">Nama</label>
                                    <input class="form-control" type="text" name="name" id="name" placeholder="" value="{{ old('name')!=''?old('name'):$data->name }}" required autofocus>
                                    @if( $errors->first('name') )
                                        <small class="text-red">{{ $errors->first('name') }}</small>
                                    @else
                                        <small class="text-muted">Masukkan nama anggota tim</small>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="position">Posisi</label>
                                    <input class="form-control" type="text" name="position" id="position" placeholder="" value="{{ old('position')!=''?old('position'):$data->position }}" required autofocus>
                                    @if( $errors->first('position') )
                                        <small class="text-red">{{ $errors->first('position') }}</small>
                                    @else
                                        <small class="text-muted">Masukkan posisi anggota tim</small>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="desc">Deskripsi</label>
                                    <textarea class="" name="desc" id="desc">{!! old('desc')!=''?old('desc'):$data->desc !!}</textarea>
                                    @if( $errors->first('desc') )
                                        <small class="text-red">{{ $errors->first('desc') }}</small>
                                    @else
                                        <small class="text-muted">Masukkan biodata anggota tim</small>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="photo">Foto</label>
                                    <input type="file" class="dropify" name="photo" id="photo" data-height="200" data-max-file-size="2M" data-show-remove="false" data-allowed-file-extensions="png jpg jpeg" data-default-file="/storage/images/team/{{ $data->photo }}">
                                    @if( $errors->first('photo') )
                                        <small class="text-red">{{ $errors->first('photo') }}</small>
                                    @else
                                        <small class="text-muted">Masukkan foto anggota tim</small>
                                    @endif
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="form-group mt-2 mb-2" style="text-align: right">
                                    <a href="{{ route('admin.team.index') }}" class="btn btn-warning text-white"><i class="fa fa-reply"></i>&nbsp; Kembali</a>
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

@section('css')
    <link rel="stylesheet" href="{{ backend('vendor/summernote/summernote-lite.min.css') }}">
@endsection

@section('js')
    <script src="{{ backend('vendor/summernote/summernote-lite.min.js') }}"></script>
    <script>
        $('#desc').summernote({
            minHeight: 400,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'video']],
                ['view', ['fullscreen']],
            ],
            focus: false,
            dialogsInBody: true,
        })
    </script>
@endsection