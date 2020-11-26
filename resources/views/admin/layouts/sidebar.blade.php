<div class="mdk-drawer js-mdk-drawer" id="default-drawer" data-align="start">
    <div class="mdk-drawer__content">
        <div class="d-flex align-items-center sidebar-p-a border-bottom sidebar-account">
            <a href="{{ admin('') }}" class="flex d-flex align-items-center text-underline-0 text-body">
                <span class="avatar mr-3">
                    <img src="<?= "https://www.gravatar.com/avatar/" . md5(strtolower(trim(Auth::user()->email))) . "&s=40"; ?>" alt="avatar" class="avatar-img rounded-circle">
                </span>
                <span class="flex d-flex flex-column">
                    <strong>{{ Auth::user()->nama }}</strong>
                    <small class="text-muted text-uppercase">Admin</small>
                </span>
            </a>
        </div>
        <div class="sidebar sidebar-light sidebar-left simplebar" data-simplebar>
            <div class="sidebar-heading sidebar-m-t" id="sidebar-dashboard">Dashboard</div>
            <ul class="sidebar-menu" id="components_menu">
                <li class="sidebar-menu-item {{ $idh=='dashboard'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.dashboard.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">dashboard</i>
                        <span class="sidebar-menu-text">Dashboard</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-heading sidebar-m-t" id="sidebar-master">Home</div>
            <ul class="sidebar-menu">
                <li class="sidebar-menu-item {{ $idh=='data-banner'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.banner.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">photo_library</i>
                        <span class="sidebar-menu-text">Banner</span>
                    </a>
                </li>
                <li class="sidebar-menu-item {{ $idh=='data-layanan'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.service.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">card_membership</i>
                        <span class="sidebar-menu-text">Layanan</span>
                    </a>
                </li>
                <li class="sidebar-menu-item {{ $idh=='data-kenapa-memilih'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.why.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">event_seat</i>
                        <span class="sidebar-menu-text">Kenapa Memilih</span>
                    </a>
                </li>
                <li class="sidebar-menu-item {{ $idh=='data-pelanggan'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.customer.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">account_box</i>
                        <span class="sidebar-menu-text">Pelanggan</span>
                    </a>
                </li>
                <li class="sidebar-menu-item {{ strpos($idh, 'data-pengalaman')!==false?'active open':'' }}">
                    <a class="sidebar-menu-button" data-toggle="collapse" href="#pengalaman_menu">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">assessment</i>
                        <span class="sidebar-menu-text">Pengalaman</span>
                        <span class="ml-auto sidebar-menu-toggle-icon"></span>
                    </a>
                    <ul class="sidebar-submenu collapse" id="pengalaman_menu">
                        <li class="sidebar-menu-item {{ $idh=='data-pengalaman/tags'?'active':'' }}">
                            <a class="sidebar-menu-button" href="{{ route('admin.experience-tags.index') }}">
                                <span class="sidebar-menu-text">Tags</span>
                            </a>
                        </li>
                        <li class="sidebar-menu-item {{ $idh=='data-pengalaman/pengalaman'?'active':'' }}">
                            <a class="sidebar-menu-button" href="{{ route('admin.experience.index') }}">
                                <span class="sidebar-menu-text">Pengalaman</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>

            <div class="sidebar-heading sidebar-m-t" id="sidebar-about">About</div>
            <ul class="sidebar-menu">
                <li class="sidebar-menu-item {{ $idh=='tentang-kami/tentang'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.about.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">info</i>
                        <span class="sidebar-menu-text">Tentang Kami</span>
                    </a>
                </li>
                <li class="sidebar-menu-item {{ $idh=='tentang-kami/visi-misi'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.about-vms.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">adjust</i>
                        <span class="sidebar-menu-text">Visi & Misi</span>
                    </a>
                </li>
                <li class="sidebar-menu-item {{ $idh=='tentang-kami/tujuan'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.objective.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">beenhere</i>
                        <span class="sidebar-menu-text">Tujuan</span>
                    </a>
                </li>
                <li class="sidebar-menu-item {{ $idh=='tentang-kami/nilai-perusahaan'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.about-value.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">data_usage</i>
                        <span class="sidebar-menu-text">Nilai Perusahaan</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-heading sidebar-m-t" id="sidebar-license">License</div>
            <ul class="sidebar-menu">
                <li class="sidebar-menu-item {{ $idh=='data-persetujuan'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.approval.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">check_box</i>
                        <span class="sidebar-menu-text">Persetujuan</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-heading sidebar-m-t" id="sidebar-facilities">Facilities</div>
            <ul class="sidebar-menu">
                <li class="sidebar-menu-item {{ $idh=='data-peralatan'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.tools.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">build</i>
                        <span class="sidebar-menu-text">Peralatan</span>
                    </a>
                </li>
                <li class="sidebar-menu-item {{ $idh=='data-fasilitas'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.facility.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">desktop_mac</i>
                        <span class="sidebar-menu-text">Fasilitas</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-heading sidebar-m-t" id="sidebar-contact">Contact</div>
            <ul class="sidebar-menu" id="components_menu">
                <li class="sidebar-menu-item {{ $idh=='data-pesan'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.message.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">email</i>
                        <span class="sidebar-menu-text">Pesan</span>
                    </a>
                </li>
                <li class="sidebar-menu-item {{ $idh=='data-contact-person'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.cp.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">contact_phone</i>
                        <span class="sidebar-menu-text">Contact Person</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-heading sidebar-m-t" id="sidebar-utilitas">Utilitas</div>
            <ul class="sidebar-menu" id="utilitas_menu">
                <li class="sidebar-menu-item {{ $idh=='data-admin'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.admin.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">lock</i>
                        <span class="sidebar-menu-text">Admin</span>
                    </a>
                </li>
                <li class="sidebar-menu-item {{ $idh=='cache-manager'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.cache.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">save</i>
                        <span class="sidebar-menu-text">Cache Manager</span>
                    </a>
                </li>
                <li class="sidebar-menu-item {{ $idh=='konfigurasi'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.config.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">build</i>
                        <span class="sidebar-menu-text">Konfigurasi</span>
                    </a>
                </li>
                <li class="sidebar-menu-item {{ $idh=='setup'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.setup.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">blur_circular</i>
                        <span class="sidebar-menu-text">Setup</span>
                    </a>
                </li>
                <li class="sidebar-menu-item {{ $idh=='data-penerima'?'active open':'' }}">
                    <a class="sidebar-menu-button" href="{{ route('admin.recipient.index') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">class</i>
                        <span class="sidebar-menu-text">Penerima Email</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a class="sidebar-menu-button" href="{{ route('admin.logout') }}">
                        <i class="sidebar-menu-icon sidebar-menu-icon--left material-icons">close</i>
                        <span class="sidebar-menu-text">Logout</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-heading" style="padding-top: 50px">&nbsp;</div>
        </div>
    </div>
</div>
