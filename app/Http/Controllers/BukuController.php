<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BukuController extends Controller
{
    public function index(Request $request): View
    {
        $rules = [
            'q'         => ['nullable', 'string', 'max:100'],
            'genre_id'  => ['nullable', 'integer', 'exists:genres,id'],
            'harga_min' => ['nullable', 'integer', 'min:0'],
            'harga_max' => ['nullable', 'integer', 'min:0'],
        ];

    
        if ($request->filled('harga_min')) {
            $rules['harga_max'][] = 'gte:harga_min';
        }

        $filters = $request->validate($rules, [
            'q.max'             => 'Kata kunci maksimal 100 karakter.',
            'genre_id.exists'   => 'Genre yang dipilih tidak ditemukan.',
            'genre_id.integer'  => 'Genre yang dipilih tidak valid.',
            'harga_min.integer' => 'Harga minimum harus berupa bilangan bulat.',
            'harga_min.min'     => 'Harga minimum tidak boleh negatif.',
            'harga_max.integer' => 'Harga maksimum harus berupa bilangan bulat.',
            'harga_max.min'     => 'Harga maksimum tidak boleh negatif.',
            'harga_max.gte'     => 'Harga maksimum tidak boleh lebih kecil dari harga minimum.',
        ]);

        $search   = trim($filters['q'] ?? '');
        $genreId  = $filters['genre_id'] ?? null;
        $hargaMin = $filters['harga_min'] ?? null;
        $hargaMax = $filters['harga_max'] ?? null;

        $bukuQuery = Buku::query()
            ->with('genre')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('judul', 'like', '%'.$search.'%')
                        ->orWhere('deskripsi', 'like', '%'.$search.'%');
                });
            })
            ->when($genreId !== null, fn (Builder $query) => $query->where('genre_id', $genreId))
            ->when($hargaMin !== null, fn (Builder $query) => $query->where('harga', '>=', $hargaMin))
            ->when($hargaMax !== null, fn (Builder $query) => $query->where('harga', '<=', $hargaMax));

        return view('buku.index', [
            'bukuList'  => $bukuQuery->latest()->latest('id')->paginate(9)->withQueryString(),
            'genreList' => Genre::query()->orderBy('name')->get(),
            'filters'   => [
                'q'         => $search,
                'genre_id'  => $genreId,
                'harga_min' => $hargaMin,
                'harga_max' => $hargaMax,
            ],
            'hasFilters' => $search !== '' || $genreId !== null || $hargaMin !== null || $hargaMax !== null,
        ]);
    }

    public function buku(Request $request): View
    {
        return $this->index($request);
    }

    public function create(): View
    {
        return view('buku.create', [
            'genres' => Genre::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'numeric'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'gambar_cover' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['gambar_cover'] = $request->file('gambar_cover')->store('buku/cover', 'public');

        Buku::create($data);

        return redirect()->route('buku');
    }

    public function edit(Buku $buku): View
    {
        return view('buku.edit', [
            'buku' => $buku,
            'genres' => Genre::all(),
        ]);
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'numeric'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'gambar_cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $coverLama = $buku->gambar_cover;

        if ($request->hasFile('gambar_cover')) {
            $data['gambar_cover'] = $request->file('gambar_cover')->store('buku/cover', 'public');
        } else {
            unset($data['gambar_cover']);
        }

        $buku->update($data);

        if ($request->hasFile('gambar_cover') && $coverLama) {
            Storage::disk('public')->delete($coverLama);
        }

        return redirect()->route('buku');
    }

    public function destroy(Buku $buku)
    {
        $cover = $buku->gambar_cover;

        $buku->delete();

        if ($cover) {
            Storage::disk('public')->delete($cover);
        }

        return redirect()->route('buku');
    }

    public function downloadCover(Buku $buku)
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $storage */
        $storage = Storage::disk('public');

        abort_unless($buku->gambar_cover && $storage->exists($buku->gambar_cover), 404);

        $nama = Str::slug($buku->judul) ?: 'buku-'.$buku->id;
        $ekstensi = pathinfo($buku->gambar_cover, PATHINFO_EXTENSION);

        return $storage->download($buku->gambar_cover, $nama.'.'.$ekstensi);
    }
}