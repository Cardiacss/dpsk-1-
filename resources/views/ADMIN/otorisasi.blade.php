@extends('ADMIN.layouts.main')

@section('title', 'Otorisasi')

@section('breadcrumb')
<p class="text-muted mb-3" style="font-size: 14px;">
    <a href="{{ route('admin.menu') }}" style="text-decoration:none; color:#555;">Home</a> /
    <span style="color:#2994A4;">Otorisasi</span>
</p>
@endsection

@section('artikel')
<div class="container-fluid px-4">

    <h5 class="mb-4" style="color:#555;">Pengaturan Otorisasi Dokumen</h5>

    @include('ADMIN.partials.otorisasi_form')

    @if (session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

</div>
@endsection