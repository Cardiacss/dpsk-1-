@extends('ADMIN.layouts.main')

@section('title', 'Dashboard '.Auth::user()->jabatan)

@section('breadcrumb')
    <p class="text-muted" style="font-size: 14px;">
        <a href="{{ route('operator1.menu') }}" style="text-decoration:none; color:#2994A4;">Home</a> 
    </p>
@endsection


@section('artikel')
    <div class="flex items-center justify-center h-full">
        <div class="text-center">
            <h1 class="text-2xl font-bold mb-4">SELAMAT DATANG</h1>
            <p class="text-lg">Anda Masuk Sebagai {{Auth::user()->jabatan}}</p>
        </div>
    </div>
@endsection
