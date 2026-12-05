@extends('layouts.app')

@section('title', 'Direktori Biodata | Portal Biodata Mahasiswa')

@section('content')
    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="relative isolate overflow-hidden bg-slate-950 px-6 py-9 text-white sm:px-10 sm:py-11">
            <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_15%_20%,_rgba(37,99,235,0.55),_transparent_34%),radial-gradient(circle_at_85%_100%,_rgba(99,102,241,0.5),_transparent_38%)]"></div>
            <div class="absolute inset-0 -z-10 opacity-[0.07] [background-image:linear-gradient(rgba(255,255,255,.55)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,.55)_1px,transparent_1px)] [background-size:42px_42px]"></div>

            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-blue-100 backdrop-blur">
                        <span class="size-1.5 rounded-full bg-emerald-400"></span>
                        Direktori mahasiswa
                    </span>
                    <h1 class="mt-5 text-3xl font-bold tracking-tight sm:text-4xl">Biodata Mahasiswa Diploma III</h1>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300 sm:text-base">
                        Lihat informasi profil mahasiswa. Kelola biodata Anda sendiri dengan aman melalui tombol yang tersedia.
                    </p>
                </div>

                <div class="flex shrink-0 flex-wrap items-center gap-3">
                    @if (! $biodataSaya)
                        <a href="{{ route('biodata.create') }}" class="inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-sm font-bold text-slate-900 shadow-xl shadow-black/20 transition hover:bg-blue-50">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Tambah Biodata
                        </a>
                    @else
                        <a href="{{ route('biodata.show', $biodataSaya) }}" class="inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-sm font-bold text-slate-900 shadow-xl shadow-black/20 transition hover:bg-blue-50">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            Biodata Saya
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid divide-y divide-slate-200 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="px-6 py-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Biodata</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $biodataList->count() }}</p>
            </div>
            <div class="px-6 py-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Teknik Informatika</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $biodataList->where('program_studi', 'TI')->count() }}</p>
            </div>
            <div class="px-6 py-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sistem Informasi & Manajemen Informatika</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $biodataList->whereIn('program_studi', ['SI', 'MI'])->count() }}</p>
            </div>
        </div>
    </section>

    <div class="mt-8 flex items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold tracking-tight text-slate-900">Daftar Biodata</h2>
            <p class="mt-1 text-sm text-slate-500">Klik detail untuk melihat informasi lengkap mahasiswa.</p>
        </div>
        <span class="hidden rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 sm:inline-flex">
            {{ $biodataList->count() }} mahasiswa
        </span>
    </div>

    @if ($biodataList->isEmpty())
        <div class="mt-5 rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <span class="mx-auto grid size-16 place-items-center rounded-3xl bg-blue-50 text-blue-600">
                <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5A3.375 3.375 0 0 0 10.125 2.25H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
            </span>
            <h3 class="mt-5 text-lg font-bold text-slate-900">Belum ada biodata</h3>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">Mulai dengan menambahkan biodata pertama. Informasi profil akan tampil di halaman ini.</p>
            <a href="{{ route('biodata.create') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Biodata
            </a>
        </div>
    @else
        <div class="mt-5 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($biodataList as $item)
                <article class="group flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-xl hover:shadow-slate-200/70">
                    <div class="h-24 bg-gradient-to-r from-blue-600 via-indigo-600 to-violet-600"></div>

                    <div class="flex flex-1 flex-col px-5 pb-5">
                        <div class="-mt-10 flex items-end justify-between gap-3">
                            @if ($item->foto)
                                <img src="{{ Storage::disk('public')->url($item->foto) }}" alt="Foto {{ $item->nama_lengkap }}" class="size-20 rounded-2xl border-4 border-white object-cover shadow-lg">
                            @else
                                <span class="grid size-20 place-items-center rounded-2xl border-4 border-white bg-gradient-to-br from-slate-800 to-slate-950 text-xl font-bold text-white shadow-lg">
                                    {{ $item->inisial() }}
                                </span>
                            @endif

                            @if ($item->user_id === auth()->id())
                                <span class="mb-1 inline-flex items-center gap-1 rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-bold text-blue-700 ring-1 ring-blue-200">
                                    <span class="size-1.5 rounded-full bg-blue-500"></span>
                                    Biodata Saya
                                </span>
                            @endif
                        </div>

                        <div class="mt-4 min-w-0">
                            <h3 class="truncate text-base font-bold text-slate-900">{{ $item->nama_lengkap }}</h3>
                            <p class="mt-0.5 text-xs font-medium text-slate-500">NIM {{ $item->nim }}</p>
                            <span class="mt-2 inline-flex rounded-lg bg-indigo-50 px-2.5 py-1 text-[11px] font-bold text-indigo-700 ring-1 ring-indigo-100">
                                {{ $item->programStudiLabel() }}
                            </span>
                        </div>

                        <dl class="mt-4 space-y-2 text-xs text-slate-600">
                            <div class="flex items-center gap-2">
                                <svg class="size-4 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                </svg>
                                <span>{{ $item->no_hp }}</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <svg class="mt-0.5 size-4 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                                <span class="line-clamp-2">{{ $item->alamat }}</span>
                            </div>
                        </dl>

                        <div class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4">
                            <a href="{{ route('biodata.show', $item) }}" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-slate-900 px-3 py-2.5 text-xs font-bold text-white transition hover:bg-slate-800">
                                Lihat Detail
                            </a>

                            @can('update', $item)
                                <a href="{{ route('biodata.edit', $item) }}" aria-label="Edit biodata {{ $item->nama_lengkap }}" class="grid size-10 place-items-center rounded-xl border border-slate-200 text-slate-500 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                </a>

                                <form method="POST" action="{{ route('biodata.destroy', $item) }}" data-confirm="Hapus biodata {{ $item->nama_lengkap }}? Data dan foto profil akan dihapus permanen.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Hapus biodata {{ $item->nama_lengkap }}" class="grid size-10 place-items-center rounded-xl border border-slate-200 text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
