<nav class="bg-green-900 shadow-lg">

    <div class="container mx-auto flex justify-between items-center p-4">

        <h1 class="text-2xl font-bold text-white">
            Websiteku
        </h1>

        <div class="flex space-x-4">

            <x-nav-link
                href="/"
                :active="request()->is('/')">
                Home
            </x-nav-link>

            <x-nav-link
                href="/portfolio"
                :active="request()->is('portfolio')">
                Portfolio
            </x-nav-link>

            <x-nav-link
                href="/about"
                :active="request()->is('about')">
                About
            </x-nav-link>

        </div>

    </div>

</nav>