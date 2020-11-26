@extends('front.layouts.app')

@section('title', $title)

@section('content')
<!-- Main Content -->
<section class="main-section flex flex-col bg-white bg-center overflow-hidden bg-cover" id="top">
    <div class="container px-8 mx-auto h-full">
        <div class="flex flex-col w-full lg:w-2/3 h-full justify-center">
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-tight mb-8 animate__animated animate__bounceInLeft">More than just maintenance</h1>
            <p class="text-md md:text-lg lg:text-xl font-medium animate__animated animate__bounceInUp">
                <span class="mr-3">Propeller</span>
                <span class="mr-3">|</span>
                <span class="mr-3">Non-destructive Inspection Testing & Processing</span>
                <span class="mr-3">|</span>
                <span class="mr-3">Boroscope</span>
            </p>
        </div>
    </div>
</section>
<section class="flex flex-col text-center service-section">
    <div class="container mx-auto py-20">
        <h1 class="text-3xl font-bold mb-4">Our Service</h1>
        <p class="px-8 mb-16">
            Although our headquarters located in Sidoarjo, our technicians will travel all over Indonesia, there is also the possibility of our technicians are traveling out of the country if there is a demand for inspection, service and maintanance. As for specialist technicians include
        </p>
        <div id="splide-service" class="splide container relative px-8 lg:px-0">
            <div class="splide__track">
                <ul class="splide__list">
                    @foreach ($service as $item)
                        <li class="splide__slide">
                            <a href="{{ route('front.services.index') }}?section=service-{{ Str::slug($item->service) }}">
                                <div class="text-center block relative item-portfolio overflow-hidden">
                                    <img data-splide-lazy="/storage/images/service/{{ $item->image }}" alt="{{ $item->service }}" class="duration-300 w-full h-100 xl:h-140 object-cover mx-auto">
                                    <div class="absolute flex flex-col items-center justify-center top-0 left-0 w-full h-full px-3 transsition duration-300">
                                        <h1 class="text-lg lg:text-xl text-white tracking-wide font-semibold">{{ $item->service }}</h1>
                                    </div>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
<section class="why-section bg-secondary-1 pt-16 pb-8 container mx-auto text-center">
    <h1 class="text-3xl font-bold mb-4">Why Ahza Dirgantara?</h1>
    <p class="mb-5 font-light">
        We are a sustainable solution for all engineering services covering the entire range of maintenance activities.
    </p>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 xl:gap-10">
        @foreach ($why as $item)
            <div class="p-5 xl:p-10">
                <img src="/storage/images/why/{{ $item->icon }}" alt="{{ $item->why }}" class="h-20 lg:w-32 h-20 lg:h-32 mx-auto mb-6 why-images animate__animated">
                <h2 class="font-bold text-lg lg:text-xl mb-4">{{ $item->why }}</h2>
                <p class="text-light">{{ $item->desc }}</p>
            </div>
        @endforeach
    </div>
</section>
<section class="py-16 customer-section">
    <div class="container mx-auto text-center">
        <h1 class="text-3xl font-bold mb-10">Customers</h1>
        <div id="splide-customer" class="splide container relative px-8 lg:px-0">
            <div class="splide__track">
                <ul class="splide__list">
                    @foreach ($customer as $item)
                        <li class="splide__slide">
                            <div class="h-40 p-1 item-customer overflow-hidden">
                                <img src="/storage/images/customer/{{ $item->logo }}" alt="{{ $item->name }}" class="duration-300 h-full w-full object-cover">
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection

@section('js')
    <script>
        function scrollToTop(){
            skrolto('.main-section')
        }

        let topPage = document.querySelector('#top')
        let topWhy = document.querySelector('.why-section').offsetTop-1100
        let whyImage = document.querySelectorAll('.why-images')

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
            if (scroll_pos>topWhy){
                if (!whyImage[0].classList.contains('animate__zoomIn')){
                    document.querySelectorAll('.why-images').forEach(el => {
                        el.classList.add('animate__zoomIn')
                    })
                }
            }
        }

        new Splide('#splide-service', {
            autoplay: false,
            breakpoints: {
                1280: {
                    perPage: 3,
                },
                768: {
                    perPage: 2,
                },
                640: {
                    perPage: 1,
                }
            },
            gap: '10px',
            interval: 5000,
            lazyLoad: 'nearby',
            perPage: 3,
            arrows: false,
            pagination: false,
            rewind: true,
        }).mount();

        new Splide('#splide-customer', {
            autoplay: true,
            breakpoints: {
                1280: {
                    perPage: 8,
                },
                768: {
                    perPage: 6,
                },
                640: {
                    perPage: 4,
                },
                425: {
                    perPage: 3,
                },
                375: {
                    perPage: 2,
                }
            },
            gap: '0px',
            interval: 2000,
            lazyLoad: 'nearby',
            perPage: 8,
            arrows: false,
            pagination: false,
            rewind: true,
        }).mount();
    </script>
@endsection