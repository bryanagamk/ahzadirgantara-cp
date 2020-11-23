@extends('front.layouts.app')

@section('title', $title)

@section('content')
<section class="services-main-section flex flex-col bg-white bg-center bg-cover" id="top">
    <div class="container mx-auto h-full">
        <div class="flex flex-col w-1/2 h-full justify-end pb-10">
            <h1 class="text-7xl font-bold leading-loose">Licenses</h1>
        </div>
    </div>
</section>
<section class="services-subtitle">
    <div class="container mx-auto">
        <p class="px-24 py-16 text-center font-bold text-2xl">
            Registration & Licenses
        </p>
    </div>
</section>
<section class="services-service">
    <div class="container mx-auto">
        @foreach ($licenses as $item)
            <div class="px-40 pb-20">
                <h1 class="font-bold text-2xl text-center py-5">{{ $item->name }}</h1>
                <iframe src="/storage/files/approval/{{ $item->file }}" width="100%" height="800"></iframe>
            </div>
        @endforeach
    </div>
</section>
@endsection