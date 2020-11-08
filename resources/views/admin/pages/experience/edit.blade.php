@extends('admin.layouts.app')

@section('title', $state.' | '.$title)

@section('content')
    <!-- MK Drawer Layout -->
    <div class="mdk-drawer-layout__content page">

        <x-admin.breadcrumb :title="$title" :subtitle="$subtitle" items="Master Data,{{ $title }},Pengalaman,{{ $state }}"/>

        <div class="container-fluid page__container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <form action="{{ route('admin.experience.update', ['id' => $data->guid_experience]) }}" class="form-insert" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-header card-header-large bg-white">
                                <h1 class="text-center mb-0" style="font-size: 20px">FORM <small style="font-size: 18px">{{ $state }}</small></h1>
                            </div>
                            <div class="card-body pb-1">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="subtitle">Klien</label>
                                            <input class="form-control" type="text" name="subtitle" id="subtitle" placeholder="" value="{{ old('subtitle')!=''?old('subtitle'):$data->subtitle }}" required autofocus>
                                            @if( $errors->first('subtitle') )
                                                <small class="text-red">{{ $errors->first('subtitle') }}</small>
                                            @else
                                                <small class="text-muted">Masukkan nama klien</small>
                                            @endif
                                        </div>
                                        <div class="form-group">
                                            <label for="title">Kategori</label>
                                            <input class="form-control" type="text" name="title" id="title" placeholder="" value="{{ old('title')!=''?old('title'):$data->title }}" required autofocus>
                                            @if( $errors->first('title') )
                                                <small class="text-red">{{ $errors->first('title') }}</small>
                                            @else
                                                <small class="text-muted">Masukkan kategori pengalaman</small>
                                            @endif
                                        </div>
                                        <div class="form-group">
                                            <label for="content">Konten</label>
                                            <textarea class="" name="content" id="content">{!! old('content')!=''?old('content'):$data->content !!}</textarea>
                                            @if( $errors->first('content') )
                                                <small class="text-red">{{ $errors->first('content') }}</small>
                                            @else
                                                <small class="text-muted">Masukkan konten pengalaman</small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="tags">Tags</label>
                                            <input class="form-control" type="text" name="tags" id="tags" placeholder="" value="{{ old('tags')!=''?old('tags'):(count($data->tags)!=0?$data->tags->map(function($d){return $d->name;})->implode(','):'') }}" data-role="tagsinput">
                                            @if( $errors->first('tags') )
                                                <small class="text-red">{{ $errors->first('tags') }}</small>
                                            @else
                                            <small class="text-muted">Masukkan tags, tekan <b>enter</b> untuk menambahkan labih dari satu tags</small>
                                            @endif
                                        </div>
                                        <div class="form-group">
                                            <label for="thumbnail">Thumbnail</label>
                                            <input type="file" class="dropify" name="thumbnail" id="thumbnail" data-height="200" data-max-file-size="2M" data-show-remove="false" data-allowed-file-extensions="png jpg jpeg" data-default-file="/storage/images/experience/{{ $data->thumbnail }}">
                                            @if( $errors->first('thumbnail') )
                                                <small class="text-red">{{ $errors->first('thumbnail') }}</small>
                                            @else
                                                <small class="text-muted">Masukkan thumbnail pengelaman</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="form-group mt-2 mb-2" style="text-align: right">
                                    <a href="{{ route('admin.experience.index') }}" class="btn btn-warning text-white"><i class="fa fa-reply"></i>&nbsp; Kembali</a>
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
    <link rel="stylesheet" href="{{ backend('css/bootstrap-tagsinput.css') }}">
@endsection

@section('js')
    <script src="{{ backend('vendor/summernote/summernote-lite.min.js') }}"></script>
    <script src="{{ backend('js/bootstrap-tagsinput.js') }}"></script>
    <script>
        let lfm = function(options, cb) {
            let route_prefix = (options && options.prefix) ? options.prefix : '/admin-lokatara/filemanager';
            window.open(route_prefix + '?type=' + options.type || 'file', 'FileManager', 'width=900,height=600');
            window.SetUrl = cb;
        };

        // Define LFM summernote button
        let LFMButton = function(context) {
            let ui = $.summernote.ui;
            let button = ui.button({
                contents: '<i class="note-icon-picture"></i> ',
                tooltip: 'Insert image with filemanager',
                click: function() {
                    lfm({type: 'image', prefix: '/admin-lokatara/filemanager'}, function(lfmItems, path) {
                        lfmItems.forEach(function (lfmItem) {
                            context.invoke('insertImage', lfmItem.url);
                        });
                    });

                }
            });
            return button.render();
        };

        // Initialize summernote with LFM button in the popover button group
        // Please note that you can add this button to any other button group you'd like
        $('#content').summernote({
            minHeight: 400,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'video']],
                ['view', ['fullscreen']],
                ['popovers', ['lfm']],
            ],
            buttons: {
                lfm: LFMButton
            },
            focus: false,
            dialogsInBody: true,
        })
    </script>
@endsection