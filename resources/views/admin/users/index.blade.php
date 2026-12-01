@extends('layouts.admin')

@section('title', 'Pengguna')
@section('heading', 'Pengguna Terdaftar')

@section('content')
    <div class="mb-5">
        <form method="GET" action="{{ route('admin.users.index') }}" class="relative w-full sm:max-w-xs">
            <x-heroicon-o-magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-muted" />
            <input type="search" name="q" value="{{ $keyword }}" maxlength="100" placeholder="Cari nama atau email..."
                   class="w-full rounded-xl border border-line bg-card py-2.5 pl-10 pr-4 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
        </form>
    </div>

    @error('role')
        <div class="mb-5 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">{{ $message }}</div>
    @enderror

    <div class="overflow-hidden rounded-2xl border border-line bg-surface">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[44rem] text-left text-sm">
                <thead class="border-b border-line text-xs uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Pengguna</th>
                        <th class="px-5 py-3 font-semibold">Role</th>
                        <th class="px-5 py-3 text-center font-semibold">Favorit</th>
                        <th class="px-5 py-3 font-semibold">Terdaftar</th>
                        <th class="px-5 py-3 font-semibold">Ubah role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($users as $user)
                        @php $isMe = $user->is(auth()->user()); @endphp
                        <tr class="transition hover:bg-white/[0.02]">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-linear-to-br from-primary to-secondary text-sm font-bold">
                                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold">{{ $user->name }} @if ($isMe)<span class="text-xs font-normal text-muted">(Anda)</span>@endif</p>
                                        <p class="truncate text-xs text-muted">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                @if ($user->hasRole('admin'))
                                    <span class="rounded-full bg-accent/15 px-2.5 py-1 text-xs font-medium text-accent">admin</span>
                                @else
                                    <span class="rounded-full bg-white/5 px-2.5 py-1 text-xs font-medium text-muted">user</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-center">{{ $user->favorites_count }}</td>
                            <td class="px-5 py-3 text-muted">{{ $user->created_at?->format('d M Y') }}</td>
                            <td class="px-5 py-3">
                                @if ($isMe)
                                    <span class="text-xs text-muted">Tidak dapat diubah</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.role', $user) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" aria-label="Role untuk {{ $user->name }}"
                                                class="rounded-lg border border-line bg-card px-2 py-1.5 text-xs text-ink focus:border-primary focus:outline-none">
                                            <option value="user" @selected(! $user->hasRole('admin'))>user</option>
                                            <option value="admin" @selected($user->hasRole('admin'))>admin</option>
                                        </select>
                                        <button type="submit"
                                                class="rounded-lg border border-primary/50 bg-primary/10 px-3 py-1.5 text-xs font-semibold text-primary transition hover:bg-primary/20">
                                            Simpan
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-muted">
                                @if ($keyword !== '')
                                    Tidak ada pengguna yang cocok dengan "{{ $keyword }}".
                                @else
                                    Belum ada pengguna.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $users->links('vendor.pagination.admin') }}</div>
@endsection
