@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mdk-drawer-layout__content page pb-0">
        <div class="container-fluid page__heading-container">
            <div class="page__heading d-flex align-items-center pb-3">
                <div class="flex">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                        </ol>
                    </nav>
                    <h1 class="mt-2">Dashboard</h1>
                </div>
            </div>
        </div>
        <div class="container-fluid page__container">
            <div class="row card-group-row">
                {{-- <div class="col-lg-4 col-md-6 card-group-row__col">
                    <div class="card card-group-row__card card-body card-body-x-lg flex-row align-items-center">
                        <div class="flex">
                            <div class="card-header__title text-muted mb-2">Jumlah Layanan</div>
                            <div class="text-amount" id="online">{{ $count['service'] }} <span style="letter-spacing: 0">layanan</span></div>
                            <div class="text-stats text-success" id="label-acara"></div>
                        </div>
                        <div><i class="material-icons icon-muted icon-40pt ml-3">business_center</i></div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 card-group-row__col">
                    <div class="card card-group-row__card card-body card-body-x-lg flex-row align-items-center">
                        <div class="flex">
                            <div class="card-header__title text-muted mb-2">Jumlah Portfolio</div>
                            <div class="text-amount" id="penjualan">{{ $count['portfolio'] }} <span style="letter-spacing: 0">portfolio</span></div>
                            <div class="text-stats text-success" id="label-penjualan"></div>
                        </div>
                        <div><i class="material-icons icon-muted icon-40pt ml-3">assignment</i></div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 card-group-row__col">
                    <div class="card card-group-row__card card-body card-body-x-lg flex-row align-items-center">
                        <div class="flex">
                            <div class="card-header__title text-muted mb-2">Jumlah Tim</div>
                            <div class="text-amount" id="trafik">{{ $count['team'] }} <span style="letter-spacing: 0">orang</span></div>
                            <div class="text-stats text-success" id="label-trafik"></div>
                        </div>
                        <div><i class="material-icons icon-muted icon-40pt ml-3">contacts</i></div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 card-group-row__col">
                    <div class="card card-group-row__card card-body card-body-x-lg flex-row align-items-center">
                        <div class="flex">
                            <div class="card-header__title text-muted mb-2">Jumlah Pesan</div>
                            <div class="text-amount" id="trafik">{{ $count['message'] }} <span style="letter-spacing: 0">pesan</span></div>
                            <div class="text-stats text-success" id="label-trafik"></div>
                        </div>
                        <div><i class="material-icons icon-muted icon-40pt ml-3">mail</i></div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 card-group-row__col">
                    <div class="card card-group-row__card card-body card-body-x-lg flex-row align-items-center">
                        <div class="flex">
                            <div class="card-header__title text-muted mb-2">Jumlah Penerima Email</div>
                            <div class="text-amount" id="trafik">{{ $count['recipient'] }} <span style="letter-spacing: 0">orang</span></div>
                            <div class="text-stats text-success" id="label-trafik"></div>
                        </div>
                        <div><i class="material-icons icon-muted icon-40pt ml-3">forward</i></div>
                    </div>
                </div> --}}
            </div>

            <div class="row card-group-row">
                <div class="col-lg">
                    <div class="card">
                        <div class="card-header card-header-large bg-white d-flex align-items-center">
                            <h4 class="card-header__title flex m-0">Statistik Website</h4>
                        </div>
                        <div class="card-body">
                            <a href="https://analytics.google.com/analytics/web" target="_blank" class="btn btn-primary">Buka Google Analytics Console &nbsp; <i class="fa fa-external-link-alt" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg">
                    <div class="card">
                        <div class="card-header card-header-large bg-white d-flex align-items-center">
                            <h4 class="card-header__title flex m-0">Statistik SEO</h4>
                        </div>
                        <div class="card-body">
                            <a href="https://search.google.com/search-console?resource_id=sc-domain:lokatarastudio.id" target="_blank" class="btn btn-primary">Buka Google Search Console &nbsp; <i class="fa fa-external-link-alt" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row card-group-row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header card-header-large bg-white d-flex align-items-center">
                            <h4 class="card-header__title flex m-0">Statistik Penggunaan Disk</h4>
                        </div>
                        <div class="card-body">
                            <canvas id="disk-info" width="100%" height="75"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- <div class="row card-group-row">
                <div class="col-lg">
                    <div class="card">
                        <div class="card-header card-header-large bg-white d-flex align-items-center">
                            <h4 class="card-header__title flex m-0">Pending List</h4>
                        </div>
                        <div class="card-header card-header-tabs-basic nav" role="tablist">
                            <a href="#activity_penjualan" class="active" data-toggle="tab" role="tab" aria-controls="activity_penjualan" aria-selected="true">Penjualan</a>
                            <a href="#activity_event" data-toggle="tab" role="tab" aria-controls="activity_event" aria-selected="false">Event</a>
                            <a href="#activity_pp" data-toggle="tab" role="tab" aria-controls="activity_pp" aria-selected="false">Paid Promote</a>
                            <a href="#activity_artikel" data-toggle="tab" role="tab" aria-controls="activity_artikel" aria-selected="false">Artikel</a>
                            <a href="#activity_ep_event" data-toggle="tab" role="tab" aria-controls="activity_artikel" aria-selected="false">EP Event</a>
                        </div>
                        <div class="list-group tab-content list-group-flush" style="height: 370px; overflow-y: scroll">
                            <div class="tab-pane active show fade" id="activity_penjualan">
                                @foreach ($penjualan as $dt)
                                <a href="{{ route('admin.penjualan.detail', ['id' => $dt->id_penjualan.'--'.$dt->faktur]) }}" class="list-group-item list-group-item-action d-flex align-items-center ">
                                    <div class="avatar avatar-xs mr-3">
                                        <span class="avatar-title rounded-circle {{ $dt->status==1?'bg-warning':'bg-success' }}">
                                            <i class="material-icons">{{ $dt->status==1?'error_outline':'monetization_on' }}</i>
                                        </span>
                                    </div>
                                    <div class="flex">
                                        <div class="d-flex align-items-middle">
                                            <strong class="text-15pt mr-1">{{ $dt->nama }}</strong>
                                        </div>
                                        <small class="text-muted">{{ $dt->faktur }} | <b>{{ $dt->status==1?'Belum Bayar':'Sudah Bayar' }}</small>
                                    </div>
                                    <div>{{ FileHelper::toRupiah($dt->total) }}</b></div>
                                    <i class="material-icons icon-muted ml-3">arrow_forward</i>
                                </a>
                                @endforeach
                                @if (count($penjualan) == 0)
                                <div class="card-footer text-center border-0">
                                    <p class="text-muted mb-0">Belum ada pembelian baru.</p>
                                </div>
                                @endif
                            </div>
                            <div class="tab-pane" id="activity_event">
                                @foreach ($event as $dt)
                                <a href="{{ route('admin.event.detail', ['id' => $dt->id_event]) }}" class="list-group-item list-group-item-action d-flex align-items-center ">
                                    <div class="avatar avatar-xs mr-3">
                                        <span class="avatar-title rounded-circle {{ $dt->flag_event==0?'bg-warning':'bg-success' }}">
                                            <i class="material-icons">{{ $dt->flag_event==0?'error_outline':'monetization_on' }}</i>
                                        </span>
                                    </div>
                                    <div class="flex">
                                        <div class="d-flex align-items-middle">
                                            <strong class="text-15pt mr-1">{{ $dt->nama_event }}</strong>
                                        </div>
                                        <small class="text-muted">{{ $dt->tgl_event_from }} | <b>{{ $dt->flag_event==0?'Belum Bayar':'Sudah Bayar' }}</small>
                                    </div>
                                    <div>{{ FileHelper::toRupiah($dt->harga_paket) }}</b></div>
                                    <i class="material-icons icon-muted ml-3">arrow_forward</i>
                                </a>
                                @endforeach
                                @if (count($event) == 0)
                                <div class="card-footer text-center border-0">
                                    <p class="text-muted mb-0">Belum ada pengajuan event baru.</p>
                                </div>
                                @endif
                            </div>
                            <div class="tab-pane" id="activity_pp">
                                @foreach ($pp as $dt)
                                <a href="{{ route('admin.paid-promote.detail', ['id' => $dt->id_paid_promote]) }}" class="list-group-item list-group-item-action d-flex align-items-center ">
                                    <div class="avatar avatar-xs mr-3">
                                        <span class="avatar-title rounded-circle {{ $dt->flag==0?'bg-warning':'bg-success' }}">
                                            <i class="material-icons">{{ $dt->flag==0?'error_outline':'monetization_on' }}</i>
                                        </span>
                                    </div>
                                    <div class="flex">
                                        <div class="d-flex align-items-middle">
                                            <strong class="text-15pt mr-1">{{ $dt->nama }}</strong>
                                        </div>
                                        <small class="text-muted">{{ $dt->nama_user }} | <b>{{ $dt->flag==0?'Belum Bayar':'Sudah Bayar' }}</small>
                                    </div>
                                    <div>{{ FileHelper::toRupiah($dt->harga) }}</b></div>
                                    <i class="material-icons icon-muted ml-3">arrow_forward</i>
                                </a>
                                @endforeach
                                @if (count($pp) == 0)
                                <div class="card-footer text-center border-0">
                                    <p class="text-muted mb-0">Belum ada pengajuan paid promote baru.</p>
                                </div>
                                @endif
                            </div>
                            <div class="tab-pane" id="activity_artikel">
                                @foreach ($artikel as $dt)
                                <a href="{{ route('admin.artikel.edit', ['id' => $dt->id_artikel]) }}" class="list-group-item list-group-item-action d-flex align-items-center ">
                                    <div class="avatar avatar-xs mr-3">
                                        <span class="avatar-title rounded-circle bg-info">
                                            <i class="material-icons">{{ $dt->flag==0?'error_outline':'monetization_on' }}</i>
                                        </span>
                                    </div>
                                    <div class="flex">
                                        <div class="d-flex align-items-middle">
                                            <strong class="text-15pt mr-1">{{ $dt->judul }}</strong>
                                        </div>
                                        <small class="text-muted">{{ $dt->nama }} | <b>{{ $dt->kategori }}</b></small>
                                    </div>
                                    <div></div>
                                    <i class="material-icons icon-muted ml-3">arrow_forward</i>
                                </a>
                                @endforeach
                                @if (count($artikel) == 0)
                                <div class="card-footer text-center border-0">
                                    <p class="text-muted mb-0">Belum ada artikel baru.</p>
                                </div>
                                @endif
                            </div>
                            <div class="tab-pane" id="activity_ep_event">
                                @foreach ($ep_event as $dt)
                                <a href="{{ route('admin.pendaftaran-ep-event.detail', ['id' => $dt->id_tim.'--'.$dt->id_ep_event]) }}" class="list-group-item list-group-item-action d-flex align-items-center ">
                                    <div class="avatar avatar-xs mr-3">
                                        <span class="avatar-title rounded-circle {{ $dt->flag_bayar==0?'bg-warning':'bg-success' }}">
                                            <i class="material-icons">{{ $dt->flag_bayar==0?'error_outline':'monetization_on' }}</i>
                                        </span>
                                    </div>
                                    <div class="flex">
                                        <div class="d-flex align-items-middle">
                                            <strong class="text-15pt mr-1">{{ $dt->nama }}</strong>
                                        </div>
                                        <small class="text-muted">{{ $dt->nama_event }} | <b>{{ $dt->flag_bayar==0?'Belum Bayar':'Sudah Bayar' }}</small>
                                    </div>
                                    <div>{{ FileHelper::toRupiah(250000) }}</b></div>
                                    <i class="material-icons icon-muted ml-3">arrow_forward</i>
                                </a>
                                @endforeach
                                @if (count($ep_event) == 0)
                                <div class="card-footer text-center border-0">
                                    <p class="text-muted mb-0">Belum ada pendaftaran event baru.</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg">
                    <div class="card">
                        <div class="card-header card-header-large bg-white d-flex align-items-center">
                            <h4 class="card-header__title flex m-0">Halaman Teratas</h4>
                        </div>
                        <div class="card-header card-header-tabs-basic nav" role="tablist">
                            <a href="#activity_topbarang" class="active" data-toggle="tab" role="tab" aria-controls="activity_topbarang" aria-selected="true">Barang</a>
                            <a href="#activity_topevent" data-toggle="tab" role="tab" aria-controls="activity_topevent" aria-selected="false">Event</a>
                            <a href="#activity_topartikel" data-toggle="tab" role="tab" aria-controls="activity_topartikel" aria-selected="false">Artikel</a>
                        </div>
                        <div class="list-group tab-content list-group-flush" style="height: 370px; overflow-y: scroll">
                            <div class="tab-pane active show fade" id="activity_topbarang">
                                @foreach ($topBarang as $dt)
                                <a href="{{ route('admin.barang.edit', ['id' => $dt->id_barang]) }}" class="list-group-item list-group-item-action d-flex align-items-center">
                                    <div class="avatar avatar-xs mr-3">
                                        <img src="/uploads/images/barang/{{ $dt->gambar }}" alt="{{ $dt->barang }}" class="avatar-img rounded-circle">
                                    </div>
                                    <div class="flex">
                                        <div class="d-flex align-items-middle">
                                            <strong class="text-15pt mr-1">{{ $dt->barang }}</strong>
                                        </div>
                                    </div>
                                    <div>{{ $dt->page_hits }} Hits</b></div>
                                    <i class="material-icons icon-muted ml-3">arrow_forward</i>
                                </a>
                                @endforeach
                            </div>
                            <div class="tab-pane" id="activity_topevent">
                                @foreach ($topEvent as $dt)
                                <a href="{{ route('admin.event.edit', ['id' => $dt->id_event]) }}" class="list-group-item list-group-item-action d-flex align-items-center">
                                    <div class="avatar avatar-xs mr-3">
                                        <img src="/uploads/images/event/{{ $dt->cover_event }}" alt="{{ $dt->nama_event }}" class="avatar-img rounded-circle">
                                    </div>
                                    <div class="flex">
                                        <div class="d-flex align-items-middle">
                                            <strong class="text-15pt mr-1">{{ $dt->nama_event }}</strong>
                                        </div>
                                    </div>
                                    <div>{{ $dt->page_hits }} Hits</b></div>
                                    <i class="material-icons icon-muted ml-3">arrow_forward</i>
                                </a>
                                @endforeach
                            </div>
                            <div class="tab-pane" id="activity_topartikel">
                                @foreach ($topArtikel as $dt)
                                <a href="{{ route('admin.artikel.edit', ['id' => $dt->id_artikel]) }}" class="list-group-item list-group-item-action d-flex align-items-center">
                                    <div class="avatar avatar-xs mr-3">
                                        <img src="/uploads/images/artikel/{{ $dt->gambar }}" alt="{{ $dt->judul }}" class="avatar-img rounded-circle">
                                    </div>
                                    <div class="flex">
                                        <div class="d-flex align-items-middle">
                                            <strong class="text-15pt mr-1">{{ $dt->judul }}</strong>
                                        </div>
                                    </div>
                                    <div>{{ $dt->page_hits }} Hits</b></div>
                                    <i class="material-icons icon-muted ml-3">arrow_forward</i>
                                </a>
                                @endforeach
                            </div>
                            <div class="tab-pane" id="activity_quotes"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row card-group-row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header card-header-large bg-white d-flex align-items-center">
                            <h4 class="card-header__title flex m-0">Informasi Disk Server</h4>
                        </div>
                        <div class="card-body">
                            <canvas id="disk-info" width="100%" height="75"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <div class=" col-md-6 card-group-row__col">
                            <a href="{{ route('admin.kategori.index') }}" class="card card-group-row__card card-body card-body-x-lg flex-row align-items-center plain-a">
                                <div class="flex">
                                    <div class="card-header__title text-muted mb-2">Kategori Barang</div>
                                    <div class="text-amount" id="kategori-barang">0</div>
                                </div>
                                <div><i class="material-icons icon-muted icon-40pt ml-3">view_list</i></div>
                            </a>
                        </div>
                        <div class=" col-md-6 card-group-row__col">
                            <a href="{{ route('admin.barang.index') }}" class="card card-group-row__card card-body card-body-x-lg flex-row align-items-center plain-a">
                                <div class="flex">
                                    <div class="card-header__title text-muted mb-2">Barang</div>
                                    <div class="text-amount" id="barang">0</div>
                                </div>
                                <div><i class="material-icons icon-muted icon-40pt ml-3">local_mall</i></div>
                            </a>
                        </div>
                        <div class=" col-md-6 card-group-row__col">
                            <a href="{{ route('admin.kategori-artikel.index') }}" class="card card-group-row__card card-body card-body-x-lg flex-row align-items-center plain-a">
                                <div class="flex">
                                    <div class="card-header__title text-muted mb-2">Kategori Artikel</div>
                                    <div class="text-amount" id="kategori-artikel">0</div>
                                </div>
                                <div><i class="material-icons icon-muted icon-40pt ml-3">view_list</i></div>
                            </a>
                        </div>
                        <div class=" col-md-6 card-group-row__col">
                            <a href="{{ route('admin.event.index') }}" class="card card-group-row__card card-body card-body-x-lg flex-row align-items-center plain-a">
                                <div class="flex">
                                    <div class="card-header__title text-muted mb-2">Event</div>
                                    <div class="text-amount" id="event">0</div>
                                </div>
                                <div><i class="material-icons icon-muted icon-40pt ml-3">live_tv</i></div>
                            </a>
                        </div>
                        <div class=" col-md-6 card-group-row__col">
                            <a href="{{ route('admin.galeri.index') }}" class="card card-group-row__card card-body card-body-x-lg flex-row align-items-center plain-a">
                                <div class="flex">
                                    <div class="card-header__title text-muted mb-2">Galeri</div>
                                    <div class="text-amount" id="galeri">0</div>
                                </div>
                                <div><i class="material-icons icon-muted icon-40pt ml-3">image</i></div>
                            </a>
                        </div>
                        <div class=" col-md-6 card-group-row__col">
                            <a href="{{ route('admin.artikel.index') }}" class="card card-group-row__card card-body card-body-x-lg flex-row align-items-center plain-a">
                                <div class="flex">
                                    <div class="card-header__title text-muted mb-2">Artikel</div>
                                    <div class="text-amount" id="artikel">0</div>
                                </div>
                                <div><i class="material-icons icon-muted icon-40pt ml-3">art_track</i></div>
                            </a>
                        </div>
                        <div class=" col-md-6 card-group-row__col">
                            <a href="{{ route('admin.bank.index') }}" class="card card-group-row__card card-body card-body-x-lg flex-row align-items-center plain-a">
                                <div class="flex">
                                    <div class="card-header__title text-muted mb-2">Bank</div>
                                    <div class="text-amount" id="bank">0</div>
                                </div>
                                <div><i class="material-icons icon-muted icon-40pt ml-3">account_balance</i></div>
                            </a>
                        </div>
                        <div class=" col-md-6 card-group-row__col">
                            <a href="{{ route('admin.subscriber.index') }}" class="card card-group-row__card card-body card-body-x-lg flex-row align-items-center plain-a">
                                <div class="flex">
                                    <div class="card-header__title text-muted mb-2">Subscriber Web</div>
                                    <div class="text-amount" id="subscriber-web">0</div>
                                </div>
                                <div><i class="material-icons icon-muted icon-40pt ml-3">folder_special</i></div>
                            </a>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
@endsection

@section('modal')
    <div id="loading-dashboard" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modal-center-title" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-center-title">Loading Data</h5>
                </div> <!-- // END .modal-header -->
                <div class="modal-body">
                    <p class="mb-0">Sedang memuat data statistis web</p>
                </div> <!-- // END .modal-body -->
            </div> <!-- // END .modal-content -->
        </div> <!-- // END .modal-dialog -->
    </div>
@endsection

@section('js')
    <script>
        let stat, bagi
        // let ctx = document.getElementById('graphic').getContext('2d');
        let ctxDisk = document.getElementById('disk-info').getContext('2d');
        // let chart = new Chart(ctx, {
        //     type: 'line',
        //     data: {
        //         labels: [ ],
        //         datasets: [ ]
        //     },
        //     options: {
        //         scales: {
        //             yAxes: [{
        //                 ticks: {
        //                     beginAtZero: true
        //                 }
        //             }]
        //         }
        //     }
        // });
        let chartDisk = new Chart(ctxDisk, {
            type: 'pie',
            data: {
                datasets: [ ],
                labels: [ ],
            }
        });

        $(function(){
            // getDashboardInfo()
            // getStoreInformation()
            // getChartInfo()
            getDiskInfo()
        })

        function getDashboardInfo() {
            $('#loading-dashboard').modal('show')
            $.ajax({
                type: "POST",
                url: "{{ admin('get-analytics') }}",
                dataType: "JSON",
                success: function (res) {
                    bagi = res.penjualan.yesterday
                    if ( res.penjualan.yesterday == 0 || res.penjualan.today == 0 ){ bagi = 1 }
                    stat = ((res.penjualan.today-res.penjualan.yesterday)/bagi)*100
                    if ( stat < 0 ){
                        $('#label-penjualan').html(stat + '% <i class="material-icons">arrow_downward</i>')
                        $('#label-penjualan').removeClass('text-success').addClass('text-danger')
                    } else {
                        $('#label-penjualan').html(stat + '% <i class="material-icons">arrow_upward</i>')
                    }

                    bagi = res.yesterday.pageviews
                    if ( res.today.pageviews == 0 || res.yesterday.pageviews == 0 ){ bagi = 1 }
                    stat = parseFloat(((res.today.pageviews-res.yesterday.pageviews)/bagi)*100).toFixed(2)
                    if ( stat < 0 ){
                        $('#label-trafik').html(stat + '% <i class="material-icons">arrow_downward</i>')
                        $('#label-trafik').removeClass('text-success').addClass('text-danger')
                    } else {
                        $('#label-trafik').html(stat + '% <i class="material-icons">arrow_upward</i>')
                    }

                    $('#online').text(res.today.visitors)
                    $('#label-online').text(res.online + ' Online')
                    $('#penjualan').text(res.penjualan.today)
                    $('#trafik').text(res.today.pageviews)
                    $('#loading-dashboard').modal('hide')
                }
            });
        }

        function getStoreInformation() {
            $.ajax({
                type: "POST",
                url: "{{ admin('get-store-information') }}",
                dataType: "JSON",
                success: function (res) {
                    $('#kategori-barang').text(res.kategori_barang)
                    $('#barang').text(res.barang)
                    $('#kategori-artikel').text(res.kategori_artikel)
                    $('#event').text(res.event)
                    $('#artikel').text(res.artikel)
                    $('#galeri').text(res.galeri)
                    $('#bank').text(res.bank)
                    $('#subscriber-web').text(res.subscriber)
                }
            });
        }

        function getChartInfo() {
            $.ajax({
                type: "POST",
                url: "{{ admin('get-chart') }}",
                dataType: "JSON",
                success: function (res) {
                    console.log(res)

                    let localDataset = {
                        user: [],
                        barang_terjual: [],
                        transaksi_sukses: [],
                        transaksi_gagal: [],
                    }

                    $.each(res.last_week, (idx, el) => {
                        // Add last 7 days
                        chart.data.labels.push(el.format)
                        // populate customer data from response
                        let data = res.user.find( data => data.date === el.date )
                        if ( data ){
                            localDataset.user.push(parseInt(data.count))
                        } else {
                            localDataset.user.push(0)
                        }

                        // populate product data from response
                        data = res.barang_terjual.find( data => data.date === el.date )
                        if ( data ){
                            localDataset.barang_terjual.push(parseInt(data.count))
                        } else {
                            localDataset.barang_terjual.push(0)
                        }

                        // populate transaction success data from response
                        data = res.transaksi_sukses.find( data => data.date === el.date )
                        if ( data ){
                            localDataset.transaksi_sukses.push(parseInt(data.count))
                        } else {
                            localDataset.transaksi_sukses.push(0)
                        }

                        // populate transaction fail data from response
                        data = res.transaksi_gagal.find( data => data.date === el.date )
                        if ( data ){
                            localDataset.transaksi_gagal.push(parseInt(data.count))
                        } else {
                            localDataset.transaksi_gagal.push(0)
                        }
                    })

                    chart.data.datasets.push({
                        label: 'User Baru',
                        data: localDataset.user,
                        backgroundColor: 'rgba(255, 206, 86, 0.4)',
                        borderColor: 'rgba(255, 206, 86, 0.4)',
                        borderWidth: 1
                    })
                    chart.data.datasets.push({
                        label: 'Barang Terjual',
                        data: localDataset.barang_terjual,
                        backgroundColor: 'rgba(54, 162, 235, 0.4)',
                        borderColor: 'rgba(54, 162, 235, 0.4)',
                        borderWidth: 1
                    })
                    chart.data.datasets.push({
                        label: 'Transaksi Berhasil',
                        data: localDataset.transaksi_sukses,
                        backgroundColor: 'rgba(75, 192, 192, 0.4)',
                        borderColor: 'rgba(75, 192, 192, 0.4)',
                        borderWidth: 1
                    })
                    chart.data.datasets.push({
                        label: 'Transaksi Gagal',
                        data: localDataset.transaksi_gagal,
                        backgroundColor: 'rgba(255, 64, 64, 0.4)',
                        borderColor: 'rgba(255, 64, 64, 0.4)',
                        borderWidth: 1
                    })
                    chart.update()
                }
            });
        }

        function getDiskInfo(){
            $.ajax({
                type: "GET",
                url: "{{ admin('util/disk-info') }}",
                dataType: "JSON",
                success: function (res) {
                    console.log(res)
                    chartDisk.data.labels.push("Dipakai ("+ res.dipakai +" MB)")
                    chartDisk.data.labels.push("Tersisa ("+ res.sisa +" MB)")
                    chartDisk.data.datasets.push({
                        data: [res.raw.dipakai, res.raw.sisa],
                        backgroundColor: [
                            'rgba(255, 206, 86, 0.5)',
                            'rgba(86, 165, 255, 0.5)'
                        ]
                    })
                    chartDisk.update()
                }
            });
        }
    </script>
@endsection