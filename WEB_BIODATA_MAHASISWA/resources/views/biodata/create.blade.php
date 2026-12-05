@extends('layouts.app')

@section('title', 'Tambah Biodata | Portal Biodata Mahasiswa')

@section('content')
    <div class="mb-6">
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('biodata.index') }}" class="transition hover:text-blue-600">Biodata</a>
            <svg class="size-3.5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            </svg>
            <span class="text-slate-900">Tambah</span>
        </nav>
        <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Tambah Biodata Mahasiswa</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Lengkapi informasi berikut dengan benar. Biodata akan terhubung otomatis dengan akun yang sedang aktif.</p>
    </div>

    @include('biodata._form')
@endsection
