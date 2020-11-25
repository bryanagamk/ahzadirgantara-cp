@extends('front.layouts.app')

@section('title', $title)

@section('content')
<section class="services-main-section flex flex-col bg-white bg-center bg-cover" id="top">
    <div class="container px-8 mx-auto h-full">
        <div class="flex flex-col w-full md:w-1/2 h-full justify-end pb-10">
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-loose">Facilitites</h1>
        </div>
    </div>
</section>
<section class="services-subtitle" id="tools">
    <div class="container mx-auto">
        <p class="px-10 md:px-24 py-16 text-center font-bold text-2xl">
            Tools
        </p>
    </div>
</section>
<section class="services-service">
    <div class="container mx-auto">
        <div class="grid grid-cols-2 md:grid-cols-3 px-10 lg:px-20 xl:px-40 pb-20">
            @foreach ($tools as $item)
                <div class="text-center block relative item-service overflow-hidden">
                    <img src="/storage/images/tools/{{ $item->image }}" alt="{{ $item->name }}" class="duration-300 w-full h-48 md:h-56 lg:h-64 object-cover mx-auto">
                    <div class="absolute flex flex-col items-center justify-center top-0 left-0 w-full h-full px-3 bg-secondary-1 bg-opacity-80 transsition duration-300 detail-service">
                        <h1 class="text-xl font-semibold tracking-wide">{{ $item->name }}</h1>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="px-40">
            <hr class="border-t-2">
        </div>
    </div>
</section>
<section class="services-subtitle" id="office-and-workshop">
    <div class="container mx-auto">
        <p class="px-24 py-16 text-center font-bold text-2xl">
            Office & Workshop
        </p>
    </div>
</section>
<section class="services-service">
    <div class="container mx-auto">
        <div class="grid grid-cols-2 md:grid-cols-3 px-10 lg:px-20 xl:px-40 pb-20">
            @foreach ($facilities as $item)
                <div class="text-center block relative item-service overflow-hidden">
                    <img src="/storage/images/facility/{{ $item->image }}" alt="{{ $item->name }}" class="duration-300 w-full h-48 md:h-56 lg:h-64 object-cover mx-auto">
                    <div class="absolute flex flex-col items-center justify-center top-0 left-0 w-full h-full px-3 bg-secondary-1 bg-opacity-80 transsition duration-300 detail-service">
                        <h1 class="text-xl font-semibold tracking-wide">{{ $item->name }}</h1>
                    </div>
                </div>
            @endforeach
        </div>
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