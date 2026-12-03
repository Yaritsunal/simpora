
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Tambah Mahasiswa
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">

                <form action="{{ route('mahasiswa.store') }}" method="POST">
                    @csrf

                    @include('mahasiswa._form')
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
