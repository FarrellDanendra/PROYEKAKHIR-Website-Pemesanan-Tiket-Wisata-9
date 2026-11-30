<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Edit Destinasi Wisata: {{ $wisata->nama }}</span>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="rubick-card p-6 md:p-8">
            <div class="mb-6 pb-4 border-b border-slate-100">
                <h2 class="font-brand text-xl font-bold text-slate-800">Edit Destinasi: {{ $wisata->nama }}</h2>
                <p class="text-xs text-slate-500 mt-1">Perbarui informasi operasional, harga tiket, atau metode pembayaran destinasi.</p>
            </div>
            <form action="{{ route('wisata.update', $wisata) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('wisata.form', ['wisata' => $wisata])
            </form>
        </div>
    </div>
</x-app-layout>
