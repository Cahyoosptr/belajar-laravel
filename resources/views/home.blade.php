<x-layout>

    <x-slot:judul>
        {{ $title }}
    </x-slot:judul>

    <div class="grid md:grid-cols-2 gap-10 items-center mt-10">

        <div>

            <h2 class="text-5xl font-bold text-green-900 mb-6">
                Hello, I'm Cahyo Saputra
            </h2>

            <p class="text-lg text-gray-700 leading-relaxed mb-6">
                Saya adalah Cahyo Saputra, biasa dipanggil Cahyo, mahasiswa semester 4 Program Studi Teknik Informatika di Universitas Islam Balitar Blitar. Saya lahir di Blitar pada tanggal 29 Juni 2005 dan saat ini tinggal di Kanigoro, Kabupaten Blitar. Saat ini saya sedang mempelajari bidang pemrograman web sebagai bagian dari pengembangan kemampuan di dunia teknologi informasi, khususnya HTML, PHP, dan framework Laravel untuk membangun website yang dinamis dan modern.
            </p>

            <p class="text-lg text-gray-700 leading-relaxed">
                Selain memiliki minat di bidang teknologi, saya juga memiliki keahlian dalam bidang fotografi. Saya senang mengabadikan berbagai momen melalui kamera serta mempelajari teknik pengambilan gambar, komposisi, dan editing foto agar menghasilkan karya visual yang menarik dan berkualitas.
            </p>

        </div>

        <div class="flex justify-center">

            <img
                src="{{ asset('images/cahyo.png') }}"
                alt="Foto Profil"
                class="w-80 h-80 object-cover rounded-3xl shadow-2xl"
            >

        </div>

    </div>

</x-layout>