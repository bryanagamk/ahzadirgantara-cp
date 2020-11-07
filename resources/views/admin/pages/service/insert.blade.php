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
                        <form action="{{ route('admin.service.store') }}" class="form-insert" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-header card-header-large bg-white">
                                <h1 class="text-center mb-0" style="font-size: 20px">FORM <small style="font-size: 18px">{{ $state }}</small></h1>
                            </div>
                            <div class="card-body pb-1">
                                <div class="form-group">
                                    <label for="service">Layanan</label>
                                    <input class="form-control" type="text" name="service" id="service" placeholder="" value="{{ old('service') }}" required autofocus>
                                    @if( $errors->first('service') )
                                        <small class="text-red">{{ $errors->first('service') }}</small>
                                    @else
                                        <small class="text-muted">Masukkan nama layanan</small>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="desc">Deskripsi</label>
                                    {{-- <textarea class="form-control" name="desc" id="desc" rows="5" required>{{ old('desc') }}</textarea> --}}
                                    <textarea class="" name="desc" id="desc">{!! old('desc') !!}</textarea>
                                    @if( $errors->first('desc') )
                                        <small class="text-red">{{ $errors->first('desc') }}</small>
                                    @else
                                        <small class="text-muted">Masukkan deskripsi layanan</small>
                                    @endif
                                </div>
                                {{-- <div class="form-group">
                                    <label for="icon">Icon</label>
                                    <input type="file" class="dropify" name="icon" id="icon" data-height="200" data-max-file-size="2M" data-show-remove="false" data-allowed-file-extensions="png jpg jpeg">
                                    @if( $errors->first('icon') )
                                        <small class="text-red">{{ $errors->first('icon') }}</small>
                                    @else
                                        <small class="text-muted">Masukkan icon layanan</small>
                                    @endif
                                </div> --}}
                            </div>
                            <div class="card-footer">
                                <div class="form-group mt-2 mb-2" style="text-align: right">
                                    <a href="{{ route('admin.service.index') }}" class="btn btn-warning text-white"><i class="fa fa-reply"></i>&nbsp; Kembali</a>
                                    <button type="submit" name="submit" id="btnSubmit" class="btn btn-success" value="submit"><i class="fa fa-save"></i>&nbsp; Simpan</button>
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
            ],
            focus: false,
            dialogsInBody: true,
        })
    </script>
@endsection