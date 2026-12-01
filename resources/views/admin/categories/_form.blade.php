{{-- Form bersama untuk tambah dan edit kategori. Variabel: $category, $action, $method --}}
<form method="POST" action="{{ $action }}" class="space-y-5">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <x-admin.field label="Nama kategori" name="name" :value="$category->name" maxlength="60" required
                   placeholder="Contoh: Aksi" hint="Slug (alamat singkat) dibuat otomatis dari nama." />

    <div>
        <label for="description" class="mb-1 block text-sm text-muted">Deskripsi (opsional)</label>
        <textarea id="description" name="description" rows="3" maxlength="255"
                  class="w-full rounded-xl border border-line bg-card px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                  placeholder="Penjelasan singkat tentang kategori ini">{{ old('description', $category->description) }}</textarea>
        @error('description') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        @error('slug') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ route('admin.categories.index') }}" class="rounded-xl border border-line px-5 py-2.5 text-sm text-muted transition hover:text-ink">Batal</a>
        <button type="submit"
                class="rounded-xl bg-linear-to-r from-primary to-secondary px-5 py-2.5 text-sm font-semibold transition hover:brightness-110">
            Simpan
        </button>
    </div>
</form>
