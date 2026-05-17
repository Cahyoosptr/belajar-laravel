<x-layout>

    <x-slot:judul>
        {{ $title }}
    </x-slot:judul>

    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="space-y-4 text-lg text-gray-700">

                <p>
                    <span class="font-semibold">Nama :</span>
                    {{ $nama }}
                </p>

                <p>
                    <span class="font-semibold">NIM :</span>
                    {{ $nim }}
                </p>

                <p>
                    <span class="font-semibold">Program Studi :</span>
                    {{ $prodi }}
                </p>

                <p>
                    <span class="font-semibold">Mata Kuliah :</span>
                    {{ $matakuliah }}
                </p>

                 <p>
                    <span class="font-semibold">Kontak :</span>
                    {{$kontak}}
                </p>

                <p>
                    <span class="font-semibold">Email :</span>
                    {{$email}}
                </p>

            </div>

        </div>

    </div>

</x-layout>