<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Tambah Destinasi Wisata Baru</span>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="rubick-card p-6 md:p-8">
            <div class="mb-6 pb-4 border-b border-slate-100">
                <h2 class="font-brand text-xl font-bold text-slate-800">Formulir Destinasi Wisata Baru</h2>
                <p class="text-xs text-slate-500 mt-1">Lengkapi informasi destinasi, metode pembayaran, dan titik lokasi pada peta.</p>
            </div>
            <form action="{{ route('wisata.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('wisata.form')
            </form>
        </div>
    </div>
</x-app-layout>
