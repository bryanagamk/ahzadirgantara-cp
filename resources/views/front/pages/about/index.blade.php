@extends('front.layouts.app')

@section('title', $title)

@section('content')
<section class="about-main-section flex flex-col bg-white bg-center bg-cover" id="top">
    <div class="container px-8 mx-auto h-full">
        <div class="flex flex-col w-full md:w-1/2 h-full justify-end pb-10">
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-loose">About</h1>
        </div>
    </div>
</section>
<section class="about-about">
    <div class="container mx-auto py-16">
        <div class="bg-secondary-1 px-10 md:px-16 lg:px-20 xl:px-40 py-16 text-center">
            <h1 class="text-2-3xl font-bold mb-10">Ahza Dirgantara</h1>
            <p class="text-justify text-center leading-extra-relaxed" style="text-align-last: center">PT Ahza Dirgantara (AD) was established in Surabaya based on Deed Donna Cyntia Dewi, S.H., M.Kn, No.02 26 juni 2013. The Company commenced commercial operations in Juli 2013. Because it is a new company, PT Ahza Dirgantara is growing aggressively with continue to make important break throughs that deliver company as a key player who is taken into account competitors in the business Maintenance and Supporting Services Provider. Now, through one (1) head office is located in Sidoarjo PT Ahza Dirgantara ready Maintenance Services and Supporting serve thoroughly Provider (one stop services) and satisfactory, including the best services that alert to establish of company operation, PT Ahza Dirgantara has been proceed goverment legal aspect</p>
            <ul class="my-8 about-list">
                <li class="text-secondary">Kementrian Hukum dan Hak Asasi Manusia Republik Indonesia No. AHU-40559.AH.01.01</li>
                <li class="text-secondary">Surat Keterangan Domisili Perusahaan No. 503/074/DP-SKJ/IX/2015</li>
                <li class="text-secondary">Surat Izin Usaha Perdagangan (SIUP) Menengah No. 510/368/404.6.2/2013</li>
                <li class="text-secondary">Tanda Daftar Perusahaan No. 13.11.1.33 .05022</li>
                <li class="text-secondary">NPWP No. 31.795.038.4-643.000</li>
                <li class="text-secondary">Surat Keterangan Pengusaha Kena Pajak No. PEM-02732/WPJ.24/KP.1103/2013</li>
            </ul>
            <p class="text-justify leading-extra-relaxed" style="text-align-last: center">To make a high quality and customer satisfactory, PT Ahza Dirgantara growing up and prepares the qualified personnel required by CASR Part 145 AMO. To achieve the high of product quality. To full fill the facility involve the tools and documents as well as supporting materials as The requirements of Aircraft Maintenance Organization. We hopefully that all of our effort will be accepted and make customer satisfied.</p>
        </div>
    </div>
</section>
<section class="about-vms" id="vission-and-mission">
    <div class="container mx-auto py-10">
        <div class="flex flex-col lg:flex-row">
            <div class="w-full lg:w-6/12 h-80 lg:h-160">
                <img src="{{ frontend('images/about/1.jpg') }}" alt="Vission & Mission" class="h-full w-full object-cover">
            </div>
            <div class="w-full lg:w-6/12 flex flex-col justify-center p-10 lg:pt-0 md:pl-20">
                <div class="relative">
                    <div class="absolute border-primary border-b-2 w-16 h-5"></div>
                    <h1 class="font-bold text-2-3xl pl-16 ml-4">Vission & Mission</h1>
                </div>
                <div class="my-4 leading-extra-relaxed">
                    <h3 class="font-bold mb-1">Vission</h3>
                    <p>To be a preferrence repair facility in Indonesia.</p>
                </div>
                <div class="my-4 leading-extra-relaxed">
                    <h3 class="font-bold mb-1">Mission</h3>
                    <ul class="disc-jumbo text-justify">
                        <li class="pl-3 ml-4">We continually improve our commitment to our customers by providing extraordinary expections, developing our team professionalism and giving back to our employees as one of most important assets.</li>
                        <li class="pl-3 ml-4">We continually improve safety, security, efficiency, and responsibility for the community and environtment.</li>
                        <li class="pl-3 ml-4">We continually improve the quality and the competency of company team members, facilities and other resorces.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="about-vms" id="objective">
    <div class="container mx-auto py-10">
        <div class="flex flex-col lg:flex-row">
            <div class="block lg:hidden w-full lg:w-6/12 h-80 lg:h-160">
                <img src="{{ frontend('images/about/2.jpg') }}" alt="Vission & Mission" class="h-full w-full object-cover">
            </div>
            <div class="w-full lg:w-6/12 flex flex-col justify-center p-10 lg:pt-0 md:pl-20">
                <div class="relative">
                    <div class="absolute border-primary border-b-2 w-16 h-5"></div>
                    <h1 class="font-bold text-2-3xl pl-16 ml-4">Objective</h1>
                </div>
                <div class="my-4 leading-extra-relaxed">
                    <ul class="disc-jumbo text-justify">
                        <li class="pl-3 ml-4">We continually acquaint our staff members with knowledge of the legal and regulatory responsibilities they will confront ini a repidly changing aviation industry.</li>
                        <li class="pl-3 ml-4">We assist the goverment in fulfilling the national aviation industry growth by creating a repair station.</li>
                    </ul>
                </div>
            </div>
            <div class="hidden lg:block w-full lg:w-6/12 h-160">
                <img src="{{ frontend('images/about/2.jpg') }}" alt="Vission & Mission" class="h-full w-full object-cover">
            </div>
        </div>
    </div>
</section>
<section class="about-vms" id="values">
    <div class="container mx-auto py-10">
        <div class="flex flex-col lg:flex-row">
            <div class="w-full lg:w-6/12 h-80 lg:h-160">
                <img src="{{ frontend('images/about/3.jpg') }}" alt="Vission & Mission" class="h-full w-full object-cover">
            </div>
            <div class="w-full lg:w-6/12 flex flex-col justify-center p-10 lg:pt-0 md:pl-20">
                <div class="relative">
                    <div class="absolute border-primary border-b-2 w-16 h-5"></div>
                    <h1 class="font-bold text-2-3xl pl-16 ml-4">Values</h1>
                </div>
                <div class="my-4 leading-extra-relaxed">
                    <ul class="disc-jumbo text-justify">
                        @foreach ($values as $item)
                            <li class="pl-3 ml-4">
                                {{ $item->name }} <br>
                                {{ $item->content }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="about-vms">
    <div class="container mx-auto py-10 text-center">
        <h1 class="text-2-3xl font-bold mb-5">Structure Organization</h1>
        <div class="h-40 sm:h-80 md:h-100 lg:h-160 mb-10">
            <img src="{{ frontend('images/about/structure-1.jpg') }}" alt="Structure Organization" class="h-full w-full object-cover">
        </div>
        <div class="mb-10">
            <img src="{{ frontend('images/about/structure-2.jpg') }}" alt="Structure Organization" class="h-auto w-full object-cover">
        </div>
    </div>
</section>
@endsection

@section('css')
    <style>
        ul.about-list li {
            font-weight: 700;
            line-height: 30px;
        }
        ul.disc-jumbo {
            list-style-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='-1 -1 2 2'><circle r='1' /></svg>");
        }
    </style>
@endsection

@section('js')
    <script>
        function scrollToTop(){
            skrolto('.about-main-section')
        }

        function doSomething(scroll_pos) {
            if (scroll_pos>500){
                document.querySelector('.btn-totop').style.transform = 'translateY(0px)'
            } else {
                document.querySelector('.btn-totop').style.transform = 'translateY(80px)'
            }
            if (scroll_pos>50){
                document.querySelector('nav').classList.add("bg-white")
                document.querySelector('nav').classList.add("shadow-lg")
            } else {
                document.querySelector('nav').classList.remove("bg-white")
                document.querySelector('nav').classList.remove("shadow-lg")
            }
        }
    </script>
@endsection