@extends('admin.layouts.app')

@section('title', $state.' | '.$title)

@section('content')
    <!-- MK Drawer Layout -->
    <div class="mdk-drawer-layout__content page">

        <x-admin.breadcrumb :title="$title" :subtitle="$subtitle" items="Master Data,{{ $title }},Lapisan Bisnis,{{ $state }}"/>

        <div class="container-fluid page__container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <form action="{{ route('admin.about-lining.update', ['id' => $data->guid_lining]) }}" class="form-insert" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-header card-header-large bg-white">
                                <h1 class="text-center mb-0" style="font-size: 20px">FORM <small style="font-size: 18px">{{ $state }}</small></h1>
                            </div>
                            <div class="card-body pb-1">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="lining">Lapisan Bisnis</label>
                                            <textarea class="" name="lining" id="lining">{!! old('lining')!=''?old('lining'):$data->lining !!}</textarea>
                                            @if( $errors->first('lining') )
                                                <small class="text-red">{{ $errors->first('lining') }}</small>
                                            @else
                                                <small class="text-muted">Masukkan konten tentang lapisan bisnis perusahaan</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="form-group mt-2 mb-2" style="text-align: right">
                                    <a href="{{ route('admin.about-lining.index') }}" class="btn btn-warning text-white"><i class="fa fa-reply"></i>&nbsp; Kembali</a>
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
        let lfm = function(options, cb) {
            let route_prefix = (options && options.prefix) ? options.prefix : '/admin-lokatara/filemanager';
            window.open(route_prefix + '?type=' + options.type || 'file', 'FileManager', 'width=900,height=600');
            window.SetUrl = cb;
        };

        // Define LFM summernote button
        let LFMButton = function(context) {
            let ui = $.summernote.ui;
            let pref = '/' + window.location.href.split('/')[3] + '/filemanager'
            let button = ui.button({
                contents: '<i class="note-icon-picture"></i> ',
                tooltip: 'Insert image with filemanager',
                click: function() {
                    lfm({type: 'image', prefix: pref}, function(lfmItems, path) {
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
        $('#lining').summernote({
            minHeight: 400,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'video']],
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