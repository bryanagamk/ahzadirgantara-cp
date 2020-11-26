<!-- Navigation Content -->
<nav class="fixed w-full transition duration-300 px-4 py-8">
    <div class="container px-8 mx-auto flex flex-row lg:items-center justify-between">
        <ul class="flex items-center">
            <li>
                <a href="{{ route('front.index') }}">
                    <img class="w-32" src="{{ frontend('images/logo.png') }}" alt="{{ config('app.name') }}">
                </a>
            </li>
        </ul>
        <ul class="hidden lg:flex flex-col lg:flex-row items-center mt-4 md:mt-0 font-medium tracking-wide">
            <li class="px-6 nav-dropdown relative">
                <a href="{{ route('front.about.index') }}" id="top-link" class="nav-link py-6 block border-gray-800 text-sm font-semibold {{ $idh=='about'?'border-b-3':'' }} flex items-center">ABOUT <i class="fa fa-chevron-down ml-2"></i></a>
                <ul class="transition-all duration-500 absolute nav-dropdown-child p-5 bg-white w-64 shadow-2xl border-t-4 border-gray-800 invisible">
                    <li class="py-2"><a href="{{ route('front.about.index') }}?section=about">About Us</a></li>
                    <li class="py-2"><a href="{{ route('front.about.index') }}?section=vission-and-mission">Vission & Mission</a></li>
                    <li class="py-2"><a href="{{ route('front.about.index') }}?section=objective">Objective</a></li>
                    <li class="py-2"><a href="{{ route('front.about.index') }}?section=values">Values</a></li>
                    <li class="py-2"><a href="{{ route('front.about.index') }}?section=structure">Structure Organization</a></li>
                </ul>
            </li>
            <li class="px-6"><a href="{{ route('front.licenses.index') }}" id="" class="nav-link py-6 block border-gray-800 text-sm font-semibold {{ $idh=='licenses'?'border-b-3':'' }}">LICENSES</a></li>
            <li class="px-6"><a href="{{ route('front.services.index') }}" id="" class="nav-link py-6 block border-gray-800 text-sm font-semibold {{ $idh=='services'?'border-b-3':'' }}">SERVICES</a></li>
            <li class="px-6 nav-dropdown relative">
                <a href="{{ route('front.facilities.index') }}" id="" class="nav-link py-6 block border-gray-800 text-sm font-semibold {{ $idh=='facilities'?'border-b-3':'' }} flex items-center">FACILITIES <i class="fa fa-chevron-down ml-2"></i></a>
                <ul class="transition-all duration-500 absolute nav-dropdown-child p-5 bg-white w-64 shadow-2xl border-t-4 border-gray-800 invisible">
                    <li class="py-2"><a href="{{ route('front.facilities.index') }}?section=tools">Tools</a></li>
                    <li class="py-2"><a href="{{ route('front.facilities.index') }}?section=office-and-workshop">Office & Workshop</a></li>
                </ul>
            </li>
            <li class="px-6"><a href="{{ route('front.customer.index') }}" id="" class="nav-link py-6 block border-gray-800 text-sm font-semibold {{ $idh=='customers'?'border-b-3':'' }}">CUSTOMERS</a></li>
            <li class="px-6"><a href="{{ route('front.contact.index') }}" id="" class="nav-link py-6 block border-gray-800 text-sm font-semibold {{ $idh=='contact'?'border-b-3':'' }}">CONTACT</a></li>
        </ul>
        <ul class="flex lg:hidden">
            <li class="py-10">
                <button type="button" class="btn-mobile-menu"><i class="fa fa-bars" style="font-size: 30px"></i></button>
            </li>
        </ul>
    </div>
    <div class="mobile-menu container px-8 mx-auto hidden flex-row items-center justify-center transition duration-200 animate__animated animate__fadeInDown">
        <ul class="flex flex-col lg:flex-row items-center mt-4 md:mt-0 font-medium tracking-wide">
            <li class="px-6 nav-dropdown relative">
                <a href="{{ route('front.about.index') }}" id="top-link" class="nav-link py-4 block border-gray-800 text-sm font-semibold {{ $idh=='about'?'border-b-3':'' }} flex items-center">ABOUT <i class="fa fa-chevron-down ml-2"></i></a>
                <ul class="transition-all duration-500 absolute nav-dropdown-child p-5 bg-white w-64 shadow-2xl border-t-4 border-gray-800 invisible" style="z-index: 999999; left: -65px;">
                    <li class="py-2"><a href="{{ route('front.about.index') }}?section=about">About Us</a></li>
                    <li class="py-2"><a href="{{ route('front.about.index') }}?section=vission-and-mission">Vission & Mission</a></li>
                    <li class="py-2"><a href="{{ route('front.about.index') }}?section=objective">Objective</a></li>
                    <li class="py-2"><a href="{{ route('front.about.index') }}?section=values">Values</a></li>
                    <li class="py-2"><a href="{{ route('front.about.index') }}?section=structure">Structure Organization</a></li>
                </ul>
            </li>
            <li class="px-6"><a href="{{ route('front.licenses.index') }}" id="" class="nav-link py-4 block border-gray-800 text-sm font-semibold {{ $idh=='licenses'?'border-b-3':'' }}">LICENSES</a></li>
            <li class="px-6"><a href="{{ route('front.services.index') }}" id="" class="nav-link py-4 block border-gray-800 text-sm font-semibold {{ $idh=='services'?'border-b-3':'' }}">SERVICES</a></li>
            <li class="px-6 nav-dropdown relative">
                <a href="{{ route('front.facilities.index') }}" id="" class="nav-link py-4 block border-gray-800 text-sm font-semibold {{ $idh=='facilities'?'border-b-3':'' }} flex items-center">FACILITIES <i class="fa fa-chevron-down ml-2"></i></a>
                <ul class="transition-all duration-500 absolute nav-dropdown-child p-5 bg-white w-64 shadow-2xl border-t-4 border-gray-800 invisible" style="z-index: 99999; left: -55px;">
                    <li class="py-2"><a href="{{ route('front.facilities.index') }}#tools">Tools</a></li>
                    <li class="py-2"><a href="{{ route('front.facilities.index') }}#office-and-workshop">Office & Workshop</a></li>
                </ul>
            </li>
            <li class="px-6"><a href="{{ route('front.customer.index') }}" id="" class="nav-link py-4 block border-gray-800 text-sm font-semibold {{ $idh=='customers'?'border-b-3':'' }}">CUSTOMERS</a></li>
            <li class="px-6"><a href="{{ route('front.contact.index') }}" id="" class="nav-link py-4 block border-gray-800 text-sm font-semibold {{ $idh=='contact'?'border-b-3':'' }}">CONTACT</a></li>
        </ul>
    </div>
</nav>

<script>
    let btn = document.querySelector('.btn-mobile-menu')
    let menu = document.querySelector('.mobile-menu')
    let nav = document.querySelector('nav')

    btn.addEventListener('click', function(el, evt){
        if (menu.classList.contains('hidden')){
            menu.classList.remove('hidden')
            menu.classList.add('flex')
            nav.classList.add("bg-white")
            nav.classList.add("shadow-lg")
        } else {
            menu.classList.remove('flex')
            menu.classList.add('hidden')
            nav.classList.remove("bg-white")
            nav.classList.remove("shadow-lg")
        }
    })
</script>