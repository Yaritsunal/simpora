
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Edit Mahasiswa
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">

                <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    @include('mahasiswa._form')
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
