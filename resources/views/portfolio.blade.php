<x-layout>

    
    <x-slot:judul>
        {{ $title }}
    </x-slot:judul>

    <div class="grid md:grid-cols-3 gap-8">

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            <img
                src="{{ asset('images/mountain.png') }}"
                alt="Gunung Bromo"
                class="w-full h-60 object-cover"
            >

            <div class="p-5">

                <h2 class="text-2xl font-bold text-green-900 mb-3">
                    Bromo
                </h2>

                <p class="text-gray-700">
                    Foto Gunung Bromo ini diambil menggunakan Apple iPhone XR dengan memanfaatkan momen golden hour serta beberapa proses editing pada saturasi dan efek warna untuk menghasilkan tampilan yang lebih estetik dan menarik.
                </p>

            </div>

        </div>

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            <img
                src="{{ asset('images/city.png') }}"
                alt="Tunjungan Plaza"
                class="w-full h-60 object-cover"
            >

            <div class="p-5">

                <h2 class="text-2xl font-bold text-green-900 mb-3">
                    Tunjungan Plaza
                </h2>

                <p class="text-gray-700">
                    Foto city light di Tunjungan Plaza ini diambil menggunakan Apple iPhone 14 Pro dengan menampilkan suasana malam perkotaan serta sedikit proses editing pada efek warna agar hasil foto terlihat lebih menarik dan modern.
                </p>

            </div>

        </div>

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            <img
                src="{{ asset('images/food.png') }}"
                alt="Japanese Food"
                class="w-full h-60 object-cover"
            >

            <div class="p-5">

                <h2 class="text-2xl font-bold text-green-900 mb-3">
                    Japanese Food
                </h2>

                <p class="text-gray-700">
                    Foto objek Japanese food ini diambil menggunakan Apple iPhone 14 Pro dengan mode potret untuk menonjolkan detail makanan. Proses editing dilakukan dengan mengatur ketajaman, saturasi, dan efek warna agar menghasilkan tampilan yang lebih dramatis dan menarik.
                </p>

            </div>

        </div>

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            <img
                src="{{ asset('images/lake.png') }}"
                alt="Telaga Sarangan"
                class="w-full h-60 object-cover"
            >

            <div class="p-5">

                <h2 class="text-2xl font-bold text-green-900 mb-3">
                    Telaga Sarangan
                </h2>

                <p class="text-gray-700">
                    Foto Telaga Sarangan dengan latar view Gunung Kawi ini diambil saat sunrise menggunakan Apple iPhone XR, kemudian dipoles dengan efek dramatis untuk memperkuat suasana alam yang tenang dan memukau.
                </p>

            </div>

        </div>

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            <img
                src="{{ asset('images/bike.png') }}"
                alt="Motor"
                class="w-full h-60 object-cover"
            >

            <div class="p-5">

                <h2 class="text-2xl font-bold text-green-900 mb-3">
                    Motor
                </h2>

                <p class="text-gray-700">
                    Foto dengan objek motor ini diambil pada sore hari menggunakan Apple iPhone 14 Pro dengan fitur telefoto 3x zoom dan pencahayaan natural. Hasil foto kemudian dipoles menggunakan efek dramatis untuk memberikan kesan yang lebih cinematic dan menarik.
                </p>

            </div>

        </div>

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            <img
                src="{{ asset('images/me.png') }}"
                alt="Model"
                class="w-full h-60 object-cover"
            >

            <div class="p-5">

                <h2 class="text-2xl font-bold text-green-900 mb-3">
                    Model
                </h2>

                <p class="text-gray-700">
                    Foto portrait ini menampilkan seseorang yang menghadap ke Gunung Bromo dengan latar megahnya gunung dan hamparan lautan pasir yang luas. Diambil menggunakan Canon EOS 1500D, foto ini menghadirkan suasana tenang dan penuh makna, seolah menggambarkan kebebasan, perjalanan, dan keindahan alam yang tak terlupakan.
                </p>

            </div>

        </div>

    </div>

</x-layout>