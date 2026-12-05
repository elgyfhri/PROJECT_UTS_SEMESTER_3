@extends('layouts.app')

@section('title', $biodata->nama_lengkap.' | Portal Biodata Mahasiswa')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <nav class="flex items-center gap-2 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('biodata.index') }}" class="transition hover:text-blue-600">Biodata</a>
                <svg class="size-3.5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
                <span class="max-w-52 truncate text-slate-900">{{ $biodata->nama_lengkap }}</span>
            </nav>
            <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Detail Biodata</h1>
            <p class="mt-2 text-sm text-slate-500">Informasi profil lengkap mahasiswa pada portal.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('biodata.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                </svg>
                Kembali
            </a>

            @can('update', $biodata)
                <a href="{{ route('biodata.edit', $biodata) }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                    Edit
                </a>

                <form method="POST" action="{{ route('biodata.destroy', $biodata) }}" data-confirm="Hapus biodata {{ $biodata->nama_lengkap }}? Data dan foto profil akan dihapus permanen.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        Hapus
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="relative isolate overflow-hidden bg-slate-950 px-6 py-8 text-white sm:px-10 sm:py-10">
            <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_10%_30%,_rgba(37,99,235,0.5),_transparent_38%),radial-gradient(circle_at_90%_100%,_rgba(124,58,237,0.38),_transparent_40%)]"></div>
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                <div class="shrink-0">
                    @if ($biodata->foto)
                        <img src="{{ Storage::disk('public')->url($biodata->foto) }}" alt="Foto {{ $biodata->nama_lengkap }}" class="size-28 rounded-3xl border-4 border-white/15 object-cover shadow-2xl sm:size-32">
                    @else
                        <span class="grid size-28 place-items-center rounded-3xl border-4 border-white/15 bg-white/10 text-3xl font-bold shadow-2xl backdrop-blur sm:size-32">
                            {{ $biodata->inisial() }}
                        </span>
                    @endif
                </div>

                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-blue-100 ring-1 ring-white/15">
                            {{ $biodata->programStudiLabel() }}
                        </span>
                        @if ($biodata->user_id === auth()->id())
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-semibold text-emerald-200 ring-1 ring-emerald-300/20">
                                <span class="size-1.5 rounded-full bg-emerald-400"></span>
                                Biodata Saya
                            </span>
                        @endif
                    </div>
                    <h2 class="mt-3 break-words text-3xl font-bold tracking-tight sm:text-4xl">{{ $biodata->nama_lengkap }}</h2>
                    <p class="mt-2 text-sm font-medium text-slate-300">NIM {{ $biodata->nim }}</p>
                    <p class="mt-1 text-sm text-slate-400">{{ $biodata->user?->email }}</p>
                </div>
            </div>
        </div>

        <div class="grid gap-px bg-slate-100 sm:grid-cols-2">
            <div class="bg-white px-6 py-5 sm:px-8">
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">NIM</dt>
                <dd class="mt-1.5 text-sm font-semibold text-slate-900">{{ $biodata->nim }}</dd>
            </div>
            <div class="bg-white px-6 py-5 sm:px-8">
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Program Studi</dt>
                <dd class="mt-1.5 text-sm font-semibold text-slate-900">{{ $biodata->programStudiLabel() }}</dd>
            </div>
            <div class="bg-white px-6 py-5 sm:px-8">
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jenis Kelamin</dt>
                <dd class="mt-1.5 text-sm font-semibold text-slate-900">{{ $biodata->jenisKelaminLabel() }}</dd>
            </div>
            <div class="bg-white px-6 py-5 sm:px-8">
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal Lahir</dt>
                <dd class="mt-1.5 text-sm font-semibold text-slate-900">{{ $biodata->tanggal_lahir->format('d/m/Y') }}</dd>
            </div>
            <div class="bg-white px-6 py-5 sm:px-8">
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">No. HP / WhatsApp</dt>
                <dd class="mt-1.5 text-sm font-semibold text-slate-900">{{ $biodata->no_hp }}</dd>
            </div>
            <div class="bg-white px-6 py-5 sm:px-8">
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Terakhir Diperbarui</dt>
                <dd class="mt-1.5 text-sm font-semibold text-slate-900">{{ $biodata->updated_at?->format('d/m/Y H:i') }} WIB</dd>
            </div>
            <div class="bg-white px-6 py-5 sm:col-span-2 sm:px-8">
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Alamat Lengkap</dt>
                <dd class="mt-1.5 whitespace-pre-line text-sm leading-7 text-slate-700">{{ $biodata->alamat }}</dd>
            </div>
        </div>
    </article>
@endsection
