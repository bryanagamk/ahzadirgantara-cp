@extends('front.layouts.app')

@section('title', $title)

@section('content')
<section class="contact-main-section flex flex-col bg-white bg-center bg-cover" id="top">
    <div class="container px-8 mx-auto h-full">
        <div class="flex flex-col w-full md:w-1/2 h-full justify-end pb-10">
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-loose">Contact</h1>
        </div>
    </div>
</section>
<section class="about-about">
    <div class="container mx-auto py-16">
        <div class="text-center">
            <h1 class="text-2-3xl font-bold mb-16">Contact</h1>
        </div>
        <div class="px-5 lg:px-12 flex flex-col lg:flex-row">
            <div class="w-full lg:w-7/12 px-5 lg:px-10">
                <form class="mb-10" method="POST" action="{{ url()->current() }}">
                    @csrf
                    <div class="mb-4 flex">
                        <div class="w-6/12 px-2">
                            <input class="appearance-none border w-full py-5 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="name" name="name" type="text" placeholder="Full Name" value="{{ old('name') }}" required>
                        </div>
                        <div class="w-6/12 px-2">
                            <input class="appearance-none border w-full py-5 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="company" name="company" type="text" placeholder="Company" value="{{ old('company') }}" required>
                        </div>
                    </div>
                    <div class=" mb-4 flex">
                        <div class="w-full px-2">
                            <input class="appearance-none border w-full py-5 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="email" name="email" type="email" placeholder="Email" value="{{ old('email') }}" required>
                        </div>
                    </div>
                    <div class="mb-4 flex">
                        <div class="w-full px-2">
                            <textarea class="appearance-none border w-full py-5 px-4 h-80 min-h-full max-h-full text-gray-700 focus:outline-none focus:shadow-outline" name="message" id="message" rows="12" placeholder="Message" required>{{ old('message') }}</textarea>
                        </div>
                    </div>
                    <div class="mb-4 flex flex-col xl:flex-row justify-between px-2">
                        <div class="recaptcha">
                            @if( $errors->first('g-recaptcha-response') )
                                <p class="text-primary font-medium mb-2">{{ $errors->first('g-recaptcha-response') }}</p>
                            @endif
                            {!! NoCaptcha::display() !!}
                        </div>
                        <button type="submit" class="appearance-none border w-full mt-3 xl:mt-0 xl:w-64 py-5 px-4">CONTACT US <span class="fa fa-long-arrow-right ml-3"></span></button>
                    </div>
                </form>
            </div>
            <div class="w-full lg:w-5/12 px-5 lg:px-10">
                <div class="mb-20">
                    <div class="relative">
                        <div class="absolute border-primary border-b-2 w-16 h-5"></div>
                        <h1 class="font-bold text-2-3xl pl-16 ml-4">Office</h1>
                    </div>
                    <div class="my-4 leading-extra-relaxed">
                        Puri Surya Jaya, Taman Nagoya E1 No.16, Gedangan, Sidoarjo 61254 <br>
                        +62 31 8011 785
                    </div>
                </div>
                <div class="mb-20">
                    <div class="relative">
                        <div class="absolute border-primary border-b-2 w-16 h-5"></div>
                        <h1 class="font-bold text-2-3xl pl-16 ml-4">Workshop</h1>
                    </div>
                    <div class="my-4 leading-extra-relaxed">
                        Puri Surya Jaya, Ruko Taman Nagoya G9 No.09, Gedangan, Sidoarjo 61254 <br>
                        +62 31 8915715 | +62 31 9960 3172
                    </div>
                </div>
                <div class="mb-20">
                    <div class="relative">
                        <div class="absolute border-primary border-b-2 w-16 h-5"></div>
                        <h1 class="font-bold text-2-3xl pl-16 ml-4">Contact Person</h1>
                    </div>
                    <div class="my-4 leading-extra-relaxed">
                        @foreach ($cp as $item)
                            <div class="cp-item mb-4">
                                <div class="font-medium">{{ $item->name }}</div>
                                <div><a href="mailto:{{ $item->email }}">{{ $item->email }}</a></div>
                                <div><a href="tel:{{ $item->phone }}">{{ $item->phone }}</a></div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="mb-16">
                    <div id="gmaps"></div>
                </div>
            </div>
        </div>
    </div>
</section>

@if(session('status')=='success')
    <script>
        alert('Thanks for contacting us, wait for further information from us.')
    </script>
@endif

@if(count($errors)>0)
    <script>
        alert('An error occurred while processing your request.')
    </script>
@endif

@endsection

@section('css')
    <style>
        #gmaps {
            height: 300px;
            width: 100%;
        }
    </style>
@endsection

@section('js')
    {!! NoCaptcha::renderJs() !!}
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB2tIPFaRVvWncS_W7jNkNQ1Mvgvk4sPs0&callback=initMap&libraries=&v=weekly" defer></script>
    <script>
        function scrollToTop(){
            skrolto('.contact-main-section')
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

        function initMap() {
            // The location of Ahza Dirgantara
            const ahza = { lat: -7.386977197543988, lng: 112.73869357847123 };
            // The map, centered at Ahza Dirgantara
            const map = new google.maps.Map(document.getElementById("gmaps"), {
                zoom: 12,
                center: ahza,
            });
            // The marker, positioned at Ahza Dirgantara
            const marker = new google.maps.Marker({
                position: ahza,
                map: map,
            });
        }
    </script>
@endsection