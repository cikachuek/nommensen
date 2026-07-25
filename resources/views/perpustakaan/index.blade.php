<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital Yesika</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-serif-custom { font-family: 'Merriweather', serif; }
    </style>
</head>
<body class="bg-[#FBF7F0]">

    {{-- Header --}}
    <header class="relative bg-[#7B3F1D] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10"
             style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 24px 24px;"></div>
        <div class="relative max-w-7xl mx-auto px-6 py-14 text-center">
            <span class="inline-block text-4xl mb-3">📖</span>
            <h1 class="font-serif-custom text-3xl md:text-4xl">Perpustakaan Digital Yesika</h1>
            <p class="mt-3 text-amber-100/90 text-sm md:text-base">Membaca adalah jendela dunia — {{ $books->count() }} koleksi buku menanti Anda</p>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-6 bg-[#FBF7F0]" style="clip-path: polygon(0 100%, 100% 100%, 100% 0);"></div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-12">

        @if ($books->isEmpty())
            <div class="text-center py-20">
                <div class="text-6xl mb-4">🕮</div>
                <p class="text-[#7B3F1D]/60 text-lg font-serif-custom">Rak buku masih kosong.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-7">
                @foreach ($books as $book)
                    <div class="group bg-white rounded-lg shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-t-4 border-[#C88B3D]">

                        {{-- Sampul --}}
                        <div class="relative h-60 bg-[#EFE6D8] overflow-hidden">
                            @if ($book->cover)
                                <img src="{{ Storage::url($book->cover) }}"
                                     alt="{{ $book->title }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-[#7B3F1D]/40">
                                    <svg class="w-14 h-14 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                    <span class="text-xs font-medium">Sampul belum tersedia</span>
                                </div>
                            @endif

                            {{-- Pita kategori --}}
                            <span class="absolute top-0 right-4 bg-[#C88B3D] text-white text-[11px] font-semibold px-3 py-1 shadow-md"
                                  style="clip-path: polygon(0 0, 100% 0, 100% 85%, 50% 100%, 0 85%);">
                                {{ $book->category }}
                            </span>
                        </div>

                        {{-- Konten --}}
                        <div class="p-4">
                            <h2 class="font-serif-custom text-[15px] text-[#3B2417] leading-snug line-clamp-2 min-h-[2.6rem]">
                                {{ $book->title }}
                            </h2>
                            <p class="text-sm text-[#7B3F1D]/70 mt-1 italic">oleh {{ $book->author }}</p>

                            <div class="flex items-center justify-between mt-4 pt-3 border-t border-dashed border-[#EFE6D8]">
                                <span class="text-xs text-[#7B3F1D]/50">Terbit {{ $book->publication_year }}</span>

                                @if ($book->stock > 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold bg-green-50 text-green-700 rounded-full ring-1 ring-green-200">
                                        ✓ Tersedia · {{ $book->stock }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold bg-red-50 text-red-700 rounded-full ring-1 ring-red-200">
                                        ✕ Habis
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </main>

    <footer class="text-center text-[#7B3F1D]/50 text-sm py-8 border-t border-[#EFE6D8]">
        &copy; {{ date('Y') }} Perpustakaan Digital Yesika — Dikelola dengan ❤️
    </footer>

</body>
</html>