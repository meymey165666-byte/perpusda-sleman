<article class="group relative flex h-full min-h-64 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-900/5 transition duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-xl hover:shadow-red-900/5">
    <div aria-hidden="true" class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-red-400/70 to-transparent opacity-60 transition-opacity duration-300 group-hover:opacity-100"></div>

    {{-- Cover --}}
    @if ($buku->gambar_cover)
        <img src="{{ Storage::disk('public')->url($buku->gambar_cover) }}" alt="Cover {{ $buku->judul }}"
            class="mb-5 aspect-[3/4] w-full rounded-xl border border-slate-200 object-cover">
    @else
        <div class="mb-5 flex aspect-[3/4] w-full items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-100 text-sm text-slate-500">
            Belum ada cover
        </div>
    @endif

    <div class="flex items-center gap-4">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-red-100 bg-red-50 text-red-600 transition duration-300 group-hover:border-red-200 group-hover:bg-red-100">
            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3.5 4.5A.5.5 0 0 1 4 4h16a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5H4a.5.5 0 0 1-.5-.5v-1ZM2 8a1 1 0 0 1 1-1h18a1 1 0 0 1 1 1v11a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8Zm7.5 2.5a.5.5 0 0 0-.8.4v6.2a.5.5 0 0 0 .8.4l4.5-3.1a.5.5 0 0 0 0-.8L9.5 10.5Z" />
            </svg>
        </div>
        <h2 class="pt-1 text-lg font-semibold leading-6 tracking-tight text-slate-900 transition-colors duration-200 group-hover:text-red-700">
            {{ $buku->judul }}
        </h2>
        <a href="{{ route('buku.edit', $buku->id) }}"
            class="bg-amber-300 text-white px-3 py-2 font-bold rounded-lg">Edit</a>

        <form action="{{ route('buku.destroy', $buku->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 text-white px-3 py-2 font-bold rounded-lg">Hapus</button>
        </form>
    </div>

    <div aria-hidden="true" class="my-5 h-px bg-gradient-to-r from-red-200 via-slate-200 to-transparent"></div>

    <p class="text-red-500 font-bold">{{ $buku->genre?->name ?? 'Tanpa genre' }}</p>

    <p class="text-sm leading-7 text-slate-600">
        {{ $buku->deskripsi }}
    </p>

    {{-- Tombol unduh --}}
    @if ($buku->gambar_cover)
        <a href="{{ route('buku.cover.download', $buku) }}"
            class="mt-auto inline-flex min-h-10 items-center self-start rounded-lg border border-red-200 bg-white px-3.5 py-2 text-sm font-medium text-red-700 hover:bg-red-50">
            Unduh Cover
        </a>
    @endif
</article>