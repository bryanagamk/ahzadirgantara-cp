@extends('admin.layouts.app')

@section('title', $state.' | '.$title)

@section('content')
    <!-- MK Drawer Layout -->
    <div class="mdk-drawer-layout__content page">

        <x-admin.breadcrumb :title="$title" :subtitle="$subtitle" items="Master Data,{{ $title }},Isi Gambar"/>

        <div class="container-fluid page__container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <form action="{{ route('admin.approval.image.post', ['id' => $data->guid_approval]) }}" class="form-insert" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-header card-header-large bg-white">
                                <h1 class="text-center mb-0" style="font-size: 20px">FORM <small style="font-size: 18px">Tambah Gambar</small></h1>
                            </div>
                            <div class="card-body pb-1">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="image">Gambar</label>
                                            <input type="file" class="dropify" name="image" id="image" data-height="200" data-max-file-size="10M" data-show-remove="false" data-allowed-file-extensions="jpg jpeg png JPG JPEG PNG" required>
                                            @if( $errors->first('image') )
                                                <small class="text-red">{{ $errors->first('image') }}</small>
                                            @else
                                                <small class="text-muted">Masukkan gambar persetujuan</small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="index">Urutan</label>
                                            <input class="form-control" type="number" name="index" id="index" placeholder="" value="{{ old('index')!=''?old('index'):$data->index }}" required>
                                            @if( $errors->first('index') )
                                                <small class="text-red">{{ $errors->first('index') }}</small>
                                            @else
                                                <small class="text-muted">Masukkan urutan gambar persetujuan</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="form-group mt-2 mb-2" style="text-align: right">
                                    <a href="{{ route('admin.approval.index') }}" class="btn btn-warning text-white"><i class="fa fa-reply"></i>&nbsp; Kembali</a>
                                    <button type="submit" name="submit" id="btnSubmit" class="btn btn-success" value="submit"><i class="fa fa-save"></i>&nbsp; Simpan perubahan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header card-header-large bg-white">
                            <h1 class="text-center mb-0" style="font-size: 20px">DAFTAR <small style="font-size: 18px">Gambar</small></h1>
                        </div>
                        <div class="card-body pb-1">
                            <div class="row">
                                <div class="col-md-12">
                                    @if (count($images) == 0)
                                        <div class="form-group">
                                            <p class="text-center">Belum ada data gambar.</p>
                                        </div>
                                    @else
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Image</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($images as $item)
                                                    <tr>
                                                        <td>
                                                            <div class="mb-2">Urutan</div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <input type="number" class="form-control index-approval mb-3 mr-2 float-left" data-guid="{{ $item->guid_detail_approval }}" value="{{ $item->index }}" style="width: 30%">
                                                                    <button type="button" class="btn btn-primary float-left btn-update">Update <i class="fa fa-save ml-1"></i></button>
                                                                    <button type="button" class="btn btn-danger float-left btn-delete ml-2">Delete <i class="fa fa-trash ml-1"></i></button>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <img src="/storage/images/approval/{{ $item->image }}" alt="{{ $data->name }}" style="width: 100%; max-height: 400px; object-fit: contain; overflow-y: scroll;">
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).on('click', '.btn-update', function(evt){
            let dis = $(evt.target)
            let idxApp = dis.parent().find('.index-approval')

            $.ajax({
                type: "POST",
                url: "{{ url()->current().'/update' }}/"+idxApp.attr('data-guid'),
                dataType: "JSON",
                data: {
                    'index': idxApp.val()
                },
                success: function ( res ) {
                    if ( res.status == 200 ) {
                        alert('Update Berhasil')
                    }
                },
                error: function(xhr, options, err){
                    alert('Update Gagal')
                }
            });
        })

        $(document).on('click', '.btn-delete', function(evt){
            let dis = $(evt.target)
            let idxApp = dis.parent().find('.index-approval')

            $.ajax({
                type: "POST",
                url: "{{ url()->current().'/delete' }}/"+idxApp.attr('data-guid'),
                dataType: "JSON",
                data: {
                    'index': idxApp.val()
                },
                success: function ( res ) {
                    if ( res.status == 200 ) {
                        alert('Hapus Gambar Berhasil')
                        idxApp.parent().parent().parent().parent().remove()
                    }
                },
                error: function(xhr, options, err){
                    alert('Hapus Gambar Gagal')
                }
            });
        })
    </script>
@endsection