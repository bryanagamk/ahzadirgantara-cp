@extends('front.layouts.app')

@section('title', $title)

@section('content')
<section class="services-main-section flex flex-col bg-white bg-center bg-cover" id="top">
    <div class="container px-8 mx-auto h-full">
        <div class="flex flex-col w-full md:w-1/2 h-full justify-end pb-10">
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-loose">Services</h1>
        </div>
    </div>
</section>
<section class="services-subtitle">
    <div class="container mx-auto">
        <p class="px-10 lg:px-24 py-20 text-center">
            Although our headquarters located in Sidoarjo, our technicians will travel all over Indonesia, there is also the possibility of our technicians are traveling out of the country if there is a demand for inspection, service and maintanance. As for specialist technicians include
        </p>
    </div>
</section>
<section class="services-service">
    <div class="container mx-auto">
        @foreach ($service as $item)
            <div class="service-item p-10 md:p-16 lg:p-20" id="service-{{ Str::slug($item->service) }}">
                <div class="flex flex-col lg:flex-row">
                    <div class="w-full lg:w-6/12 p-5">
                        <img src="/storage/images/service/{{ $item->image }}" alt="{{ $item->service }}">
                    </div>
                    <div class="w-full lg:w-6/12 p-5 flex flex-col justify-center">
                        <div class="relative mb-6">
                            <div class="absolute border-primary border-b-2 w-16 h-5"></div>
                            <h1 class="font-bold text-2xl md:text-2-3xl pl-16 ml-4">{{ $item->service }}</h1>
                        </div>
                        <p class="leading-loose text-lg">
                            {!! nl2br($item->desc) !!}
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection

@section('js')
    <script>
        let selected = '{{ $selected }}'

        function scrollToTop(){
            skrolto('.services-main-section')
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

        if (selected != '-'){
            setTimeout(() => {
                let node = document.querySelector('#'+selected)
                skrol(node.offsetTop - 160)
            }, 500);
        }
    </script>
@endsection