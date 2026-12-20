<article class="group relative flex h-full min-h-64 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-900/5 transition duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-xl hover:shadow-sky-900/5">
    <div aria-hidden="true" class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-sky-400/70 to-transparent opacity-60 transition-opacity duration-300 group-hover:opacity-100"></div>

    @if ($buku->gambar_cover)
        <img src="{{ Storage::disk('public')->url($buku->gambar_cover) }}" alt="Cover {{ $buku->judul }}"
            class="mb-5 aspect-[3/4] w-full rounded-xl border border-slate-200 object-cover">
@else
    <div class="mb-5 flex aspect-[3/4] w-full flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-sky-200 bg-gradient-to-br from-sky-50 via-white to-slate-100 p-6 text-sky-700">
        <svg class="h-32 w-32 text-sky-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>
        <span class="text-sm font-semibold">Cover belum tersedia</span>
    </div>
@endif

    <div class="flex items-center gap-4">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sky-100 bg-sky-50 text-sky-700 transition duration-300 group-hover:border-sky-200 group-hover:bg-sky-100">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
        </div>
        <h2 class="min-w-0 flex-1 pt-1 text-lg font-semibold leading-6 tracking-tight text-slate-900 transition-colors duration-200 group-hover:text-sky-800">
            {{ $buku->judul }}
        </h2>
        <a href="{{ route('buku.edit', $buku->id) }}"
            class="rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 font-bold text-sky-800 transition hover:bg-sky-100">Edit</a>

        <form action="{{ route('buku.destroy', $buku->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-lg bg-sky-700 px-3 py-2 font-bold text-white transition hover:bg-sky-800">Hapus</button>
        </form>
    </div>

    <div aria-hidden="true" class="my-5 h-px bg-gradient-to-r from-sky-200 via-slate-200 to-transparent"></div>

    <div class="mb-3 flex items-center justify-between gap-3">
        <span class="inline-flex items-center rounded-lg border border-sky-100 bg-sky-50 px-2.5 py-1 text-xs font-medium text-sky-800">
            {{ $buku->genre?->name ?? 'Tanpa genre' }}
        </span>
        <span class="shrink-0 rounded-lg border border-sky-100 bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-800">
            Rp {{ number_format($buku->harga, 0, ',', '.') }}
        </span>
    </div>

    <p class="text-sm leading-7 text-slate-600">
        {{ $buku->deskripsi }}
    </p>

    @if ($buku->gambar_cover)
        <a href="{{ route('buku.cover.download', $buku) }}"
            class="mt-auto inline-flex min-h-10 items-center self-start rounded-lg border border-sky-200 bg-white px-3.5 py-2 text-sm font-medium text-sky-800 hover:bg-sky-50">
            Unduh Cover
        </a>
    @endif
</article>