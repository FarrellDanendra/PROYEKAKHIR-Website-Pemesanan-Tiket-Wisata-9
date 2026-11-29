@props([
    'nama',
    'kategori' => 'Umum',
    'harga' => 0,
    'statusBuka' => true,
    'gambar' => null,
    'highlight' => '',
])

@php
    $safeNama = e($nama);
    if (filled($highlight)) {
        $pattern = '/' . preg_quote(e($highlight), '/') . '/i';
        $safeNama = preg_replace($pattern, '<mark class="bg-yellow-300 text-gray-900 px-0.5 rounded">$0</mark>', $safeNama);
    }

    $gambarSrc = null;
    if ($gambar) {
        $gambarSrc = \Illuminate\Support\Str::startsWith($gambar, ['http://', 'https://'])
            ? $gambar
            : asset('storage/' . $gambar);
    }
@endphp

<div {{ $attributes->merge(['class' => 'group flex flex-col bg-white border border-gray-100 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden h-full']) }}>
    <!-- Image Box -->
    <div class="relative w-full h-52 bg-slate-100 overflow-hidden">
        @if ($gambarSrc)
            <img src="{{ $gambarSrc }}" alt="{{ $nama }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 bg-slate-100">
                <span class="text-xs uppercase tracking-wider font-medium">Foto Belum Tersedia</span>
            </div>
        @endif

        <!-- Category Badge -->
        <div class="absolute top-4 left-4">
            <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-blue-700 text-white shadow-md">
                {{ $kategori }}
            </span>
        </div>

        <!-- Status Operasional -->
        <div class="absolute top-4 right-4">
            @if ($statusBuka)
                <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-emerald-500 text-white shadow-md">
                    Buka
                </span>
            @else
                <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-rose-500 text-white shadow-md">
                    Tutup
                </span>
            @endif
        </div>
    </div>

    <!-- Content Box -->
    <div class="p-6 flex-1 flex flex-col justify-between">
        <div>
            <h3 class="text-lg font-bold text-gray-900 font-brand group-hover:text-blue-700 transition leading-snug">
                {!! $safeNama !!}
            </h3>

            <div class="mt-2 text-xs text-gray-500">
                {{ $slot }}
            </div>
        </div>

        <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider block">Harga Tiket Masuk</span>
                <span class="text-base font-extrabold text-emerald-600 font-brand">
                    Rp {{ number_format($harga, 0, ',', '.') }}
                </span>
            </div>

            @if (isset($footer))
                {{ $footer }}
            @endif
        </div>
    </div>
</div>