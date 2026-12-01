{{-- Form bersama untuk tambah dan edit anime rekomendasi. Variabel: $item, $categories, $action, $method --}}
@php
    $pickerInit = [
        'id'     => old('kitsu_anime_id', $item->kitsu_anime_id),
        'title'  => old('title', $item->title),
        'poster' => old('poster_url', $item->poster_url),
        'url'    => route('admin.recommended.search'),
    ];
@endphp

<form method="POST" action="{{ $action }}" class="space-y-6" x-data="kitsuPicker(@js($pickerInit))">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    {{-- PENCARIAN KITSU --}}
    <div class="rounded-xl border border-line bg-card p-4">
        <p class="text-sm font-semibold">Cari anime di Kitsu</p>
        <p class="mb-3 text-xs text-muted">Pilih salah satu hasil untuk mengisi ID, judul, dan poster secara otomatis.</p>

        <div class="flex gap-2">
            <input type="search" x-model="q" @keydown.enter.prevent="search()" maxlength="100" placeholder="Contoh: naruto"
                   class="min-w-0 flex-1 rounded-xl border border-line bg-base px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
            <button type="button" @click="search()" :disabled="loading"
                    class="inline-flex items-center gap-2 rounded-xl border border-primary/50 bg-primary/10 px-4 py-2.5 text-sm font-semibold text-primary transition hover:bg-primary/20 disabled:opacity-60">
                <x-heroicon-o-magnifying-glass class="h-4 w-4" />
                <span x-text="loading ? 'Mencari...' : 'Cari'"></span>
            </button>
        </div>

        <p x-show="message" x-cloak x-text="message" class="mt-3 text-sm text-red-400"></p>
        <p x-show="searched && results.length === 0" x-cloak class="mt-3 text-sm text-muted">Tidak ada hasil. Coba kata kunci lain.</p>

        <ul x-show="results.length > 0" x-cloak class="mt-3 grid gap-2 sm:grid-cols-2">
            <template x-for="r in results" :key="r.id">
                <li>
                    <button type="button" @click="pick(r)"
                            class="flex w-full items-center gap-3 rounded-xl border border-line bg-base p-2 text-left transition hover:border-primary/60">
                        <img :src="r.poster" alt="" class="h-14 w-10 shrink-0 rounded-lg bg-card object-cover" onerror="this.style.visibility='hidden'">
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-semibold" x-text="r.title"></span>
                            <span class="block text-xs text-muted" x-text="(r.subtype || 'Anime') + ' · ID ' + r.id"></span>
                        </span>
                    </button>
                </li>
            </template>
        </ul>
    </div>

    <div class="grid gap-6 md:grid-cols-[1fr_9rem]">
        <div class="space-y-5">
            <x-admin.field label="ID Kitsu" name="kitsu_anime_id" type="number" :value="$item->kitsu_anime_id"
                           x-model="id" min="1" required hint="Nomor anime di Kitsu. Terisi otomatis jika memilih dari hasil pencarian." />

            <x-admin.field label="Judul" name="title" :value="$item->title" x-model="title" maxlength="150" required />

            <x-admin.field label="URL poster (opsional)" name="poster_url" type="url" :value="$item->poster_url"
                           x-model="poster" maxlength="500" placeholder="https://..." />
        </div>

        {{-- Pratinjau poster --}}
        <div>
            <p class="mb-1 text-sm text-muted">Pratinjau</p>
            <div class="relative aspect-[2/3] overflow-hidden rounded-xl border border-line bg-card">
                <div class="absolute inset-0 flex items-center justify-center px-2 text-center text-xs text-muted">Belum ada poster</div>
                <img x-show="poster" x-cloak :src="poster" alt="Pratinjau poster" class="absolute inset-0 h-full w-full object-cover"
                     onerror="this.style.visibility='hidden'" onload="this.style.visibility='visible'">
            </div>
        </div>
    </div>

    <div>
        <label for="category_id" class="mb-1 block text-sm text-muted">Kategori (opsional)</label>
        <select id="category_id" name="category_id"
                class="w-full rounded-xl border border-line bg-card px-4 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
            <option value="">— Tanpa kategori —</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $item->category_id) === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        @if ($categories->isEmpty())
            <p class="mt-1 text-xs text-muted">Belum ada kategori. <a href="{{ route('admin.categories.create') }}" class="text-accent hover:underline">Buat kategori</a></p>
        @endif
    </div>

    <div>
        <label for="note" class="mb-1 block text-sm text-muted">Catatan admin (opsional)</label>
        <textarea id="note" name="note" rows="3" maxlength="500" placeholder="Alasan anime ini direkomendasikan"
                  class="w-full rounded-xl border border-line bg-card px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">{{ old('note', $item->note) }}</textarea>
        @error('note') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
    </div>

    <label class="flex items-center gap-3 text-sm">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))
               class="h-4 w-4 rounded border-line bg-card accent-primary">
        <span>Tampilkan di beranda <span class="text-muted">(aktif)</span></span>
    </label>

    <div class="flex items-center justify-end gap-3 border-t border-line pt-5">
        <a href="{{ route('admin.recommended.index') }}" class="rounded-xl border border-line px-5 py-2.5 text-sm text-muted transition hover:text-ink">Batal</a>
        <button type="submit"
                class="rounded-xl bg-linear-to-r from-primary to-secondary px-5 py-2.5 text-sm font-semibold transition hover:brightness-110">
            Simpan
        </button>
    </div>
</form>

@push('scripts')
    <script>
        // Komponen Alpine untuk pencarian Kitsu. Didaftarkan sebelum Alpine dijalankan.
        document.addEventListener('alpine:init', () => {
            Alpine.data('kitsuPicker', (initial) => ({
                id: initial.id ?? '',
                title: initial.title ?? '',
                poster: initial.poster ?? '',
                q: '',
                results: [],
                loading: false,
                searched: false,
                message: '',

                async search() {
                    const keyword = this.q.trim();
                    this.message = '';
                    this.searched = false;

                    if (keyword.length < 2) {
                        this.results = [];
                        this.message = 'Ketik minimal 2 karakter.';
                        return;
                    }

                    this.loading = true;
                    try {
                        const res  = await fetch(initial.url + '?q=' + encodeURIComponent(keyword), {
                            headers: { 'Accept': 'application/json' },
                        });
                        const data = await res.json();

                        if (!res.ok || !data.ok) {
                            this.results = [];
                            this.message = data.message || 'Pencarian gagal. Coba lagi.';
                        } else {
                            this.results  = data.items;
                            this.searched = true;
                        }
                    } catch (e) {
                        this.results = [];
                        this.message = 'Tidak dapat menghubungi server. Coba lagi.';
                    } finally {
                        this.loading = false;
                    }
                },

                pick(item) {
                    this.id     = item.id;
                    this.title  = item.title;
                    this.poster = item.poster ?? '';
                    this.results  = [];
                    this.searched = false;
                    this.q = '';
                },
            }));
        });
    </script>
@endpush
