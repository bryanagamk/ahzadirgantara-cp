@extends('front.layouts.app')

@section('title', $title)

@section('content')
<section class="services-main-section flex flex-col bg-white bg-center bg-cover" id="top">
    <div class="container px-8 mx-auto h-full">
        <div class="flex flex-col w-full md:w-1/2 h-full justify-end pb-10">
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-loose">Licenses</h1>
        </div>
    </div>
</section>
<section class="services-subtitle">
    <div class="container mx-auto">
        <p class="px-10 md:px-24 py-16 text-center font-bold text-2xl">
            Registration & Licenses
        </p>
    </div>
</section>
<section class="services-service">
    <div class="container mx-auto">
        @foreach ($licenses as $item)
            <div class="px-5 md:px-10 xl:px-40 pb-20">
                <h1 class="font-bold text-2xl text-center py-5">{{ $item->name }}</h1>
                <div class="w-full" style="max-height: 1000px; overflow-y: auto">
                    @foreach ($item->detail as $detail)
                        <img src="{{ asset('storage/images/approval/' . $detail->image) }}" alt="{{ $item->name }}" class="w-full object-contain">
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection

@section('js')
    <script>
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
    </script>
@endsection