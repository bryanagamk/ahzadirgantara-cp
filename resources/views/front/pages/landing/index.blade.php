@extends('front.layouts.app')

@section('title', $title)

@section('content')
<!-- Main Content -->
<section class="main-section flex flex-col bg-white bg-center bg-cover" id="top">
    <div class="container mx-auto h-full">
        <div class="flex flex-col w-1/2 h-full justify-center">
            <h1 class="text-7xl font-bold leading-tight mb-8">More than just maintenance</h1>
            <p class="text-xl font-medium">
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
        <p class="mb-16">
            Although our headquarters located in Sidoarjo, our technicians will travel all over Indonesia, there is also the possibility of our technicians are traveling out of the country if there is a demand for inspection, service and maintanance. As for specialist technicians include
        </p>
        <div id="splide-service" class="splide container relative">
            <div class="splide__track">
                <ul class="splide__list">
                    @foreach ($service as $item)
                        <li class="splide__slide">
                            <a href="javascript:void(0)" onclick="showModal('{{ $item->guid_service }}')">
                                <div class="text-center block relative item-portfolio overflow-hidden">
                                    <img data-splide-lazy="/storage/images/service/{{ $item->image }}" alt="{{ $item->service }}" class="duration-300 w-full h-140 object-cover mx-auto">
                                    <div class="absolute flex flex-col items-center justify-center top-0 left-0 w-full h-full px-3 transsition duration-300 detail-portfolio">
                                        <h1 class="text-xl text-white tracking-wide">{{ $item->service }}</h1>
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
<section class="bg-secondary-1 pt-16 pb-8 container mx-auto text-center">
    <h1 class="text-3xl font-bold mb-4">Why Ahza Dirgantara?</h1>
    <p class="mb-5 font-light">
        We are a sustainable solution for all engineering services covering the entire range of maintenance activities.
    </p>
    <div class="grid grid-cols-3 gap-10">
        @foreach ($why as $item)
            <div class="p-10">
                <img src="/storage/images/why/{{ $item->icon }}" alt="{{ $item->why }}" class="w-32 h-32 mx-auto mb-6">
                <h2 class="font-bold text-xl mb-4">{{ $item->why }}</h2>
                <p class="text-light">{{ $item->desc }}</p>
            </div>
        @endforeach
    </div>
</section>
<section class="py-16 customer-section">
    <div class="container mx-auto text-center">
        <h1 class="text-3xl font-bold mb-10">Customers</h1>
        <div class="grid grid-cols-8">
            @foreach ($customer as $item)
                <div class="h-40 p-1 item-customer overflow-hidden">
                    <img src="/storage/images/customer/{{ $item->logo }}" alt="{{ $item->name }}" class="duration-300 h-full w-full object-cover">
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@section('js')
    <script>
        function skrolto(el) {
            const element = document.querySelector(el);
            const offset = 90;
            const bodyRect = document.body.getBoundingClientRect().top;
            const elementRect = element.getBoundingClientRect().top;
            const elementPosition = elementRect - bodyRect;
            const offsetPosition = elementPosition - offset;
            window.scrollTo({
                top: offsetPosition,
                behavior: 'smooth'
            });
            document.querySelectorAll('.nav-link').forEach(el => {
                el.classList.remove("border-b")
            })
        }

        function scrollToTop(){
            skrolto('.main-section')
            document.querySelector('#top-link').classList.add("border-b")
        }
        function scrollToAbout(){
            skrolto('.about-section')
            document.querySelector('#about-link').classList.add("border-b")
        }
        function scrollToWork(){
            skrolto('.portfolio-section')
            document.querySelector('#work-link').classList.add("border-b")
        }
        function scrollToTeam(){
            skrolto('.team-section')
            document.querySelector('#team-link').classList.add("border-b")
        }
        function scrollToContact(){
            skrolto('.contact-section')
            document.querySelector('#contact-link').classList.add("border-b")
        }

        let last_known_scroll_position = 0;
        let ticking = false;
        let topPage = document.querySelector('#top')
        let about = document.querySelector('#about')
        let work = document.querySelector('#service')
        let contact = document.querySelector('#contact')
        let team = document.querySelector('#team')

        function doSomething(scroll_pos) {
            if (scroll_pos>500){
                document.querySelector('.btn-totop').style.transform = 'translateY(0px)'
            } else {
                document.querySelector('.btn-totop').style.transform = 'translateY(80px)'
            }
            if (scroll_pos>50){
                document.querySelector('.main-section > nav').classList.add("bg-white")
                document.querySelector('.main-section > nav').classList.add("shadow-md")
            } else {
                document.querySelector('.main-section > nav').classList.remove("bg-white")
                document.querySelector('.main-section > nav').classList.remove("shadow-md")
            }
            // Auto change navigation underline
            if (topPage.getBoundingClientRect().top < 95 && topPage.getBoundingClientRect().top > (topPage.getBoundingClientRect().height-400)*-1){
                document.querySelectorAll('.nav-link').forEach(el => {
                    el.classList.remove("border-b")
                })
                document.querySelector('#top-link').classList.add("border-b")
            }
            if (about.getBoundingClientRect().top < 95 && about.getBoundingClientRect().top > 0){
                document.querySelectorAll('.nav-link').forEach(el => {
                    el.classList.remove("border-b")
                })
                document.querySelector('#about-link').classList.add("border-b")
            }
            if (work.getBoundingClientRect().top < 95 && work.getBoundingClientRect().top > 0){
                document.querySelectorAll('.nav-link').forEach(el => {
                    el.classList.remove("border-b")
                })
                document.querySelector('#work-link').classList.add("border-b")
            }
            if (contact.getBoundingClientRect().top < 95 && contact.getBoundingClientRect().top > 0){
                document.querySelectorAll('.nav-link').forEach(el => {
                    el.classList.remove("border-b")
                })
                document.querySelector('#contact-link').classList.add("border-b")
            }
            if (team.getBoundingClientRect().top < 300 && team.getBoundingClientRect().top > 0){
                document.querySelectorAll('.nav-link').forEach(el => {
                    el.classList.remove("border-b")
                })
                document.querySelector('#team-link').classList.add("border-b")
            }
        }

        // window.addEventListener('scroll', function(e) {
        //     last_known_scroll_position = window.scrollY;
        //     if (!ticking) {
        //         window.requestAnimationFrame(function() {
        //             doSomething(last_known_scroll_position);
        //             ticking = false;
        //         });
        //         ticking = true;
        //     }
        // });

        // setTimeout(() => {
        //     if (document.getElementById('info-modal')){
        //         document.getElementById('info-modal').remove()
        //     }
        // }, 3000);

        // if (document.body.getBoundingClientRect().top < -85){
        //     document.querySelector('.main-section > nav').classList.add("bg-white")
        //     document.querySelector('.main-section > nav').classList.add("shadow-md")
        // }

        new Splide('#splide-service', {
            autoplay: true,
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

        // new Splide('#splide-team', {
        //     arrows: false,
        //     autoplay: true,
        //     breakpoints: {
        //         1280: {
        //             perPage: 4,
        //         },
        //         1024: {
        //             perPage: 3,
        //         },
        //         768: {
        //             perPage: 2,
        //         },
        //         640: {
        //             perPage: 1,
        //         }
        //     },
        //     gap: '10px',
        //     interval: 5000,
        //     lazyLoad: 'nearby',
        //     pagination: false,
        //     perPage: 4,
        //     rewind: true,
        // }).mount();
    </script>
@endsection