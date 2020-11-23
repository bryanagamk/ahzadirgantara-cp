<!-- Navigation Content -->
<nav class="fixed w-full transition duration-75 px-4 py-8 bg-white">
    <div class="container mx-auto flex flex-col lg:flex-row items-center justify-between">
        <ul class="flex items-center">
            <li>
                <a href="{{ route('front.index') }}">
                    <img class="w-32" src="{{ frontend('images/logo.png') }}" alt="{{ config('app.name') }}">
                </a>
            </li>
        </ul>
        <ul class="flex items-center mt-4 md:mt-0 font-medium tracking-wide">
            <li class="px-6"><a href="{{ route('front.about.index') }}" id="top-link" class="nav-link py-4 block border-primary text-sm {{ $idh=='about'?'border-b-2':'' }}">ABOUT</a></li>
            <li class="px-6"><a href="{{ route('front.licenses.index') }}" id="about-link" class="nav-link py-4 block border-primary text-sm {{ $idh=='licenses'?'border-b-2':'' }}">LICENSES</a></li>
            <li class="px-6"><a href="{{ route('front.services.index') }}" id="work-link" class="nav-link py-4 block border-primary text-sm {{ $idh=='services'?'border-b-2':'' }}">SERVICES</a></li>
            <li class="px-6"><a href="{{ route('front.facilities.index') }}" id="contact-link" class="nav-link py-4 block border-primary text-sm {{ $idh=='facilities'?'border-b-2':'' }}">FACILITIES</a></li>
            <li class="px-6"><a href="{{ route('front.customer.index') }}" id="team-link" class="nav-link py-4 block border-primary text-sm {{ $idh=='customers'?'border-b-2':'' }}">CUSTOMERS</a></li>
            <li class="px-6"><a href="{{ route('front.contact.index') }}" id="team-link" class="nav-link py-4 block border-primary text-sm {{ $idh=='contact'?'border-b-2':'' }}">CONTACT</a></li>
        </ul>
    </div>
</nav>