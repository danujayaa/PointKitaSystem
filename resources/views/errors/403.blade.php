@extends('errors.layout')

@section('title', 'Akses Ditolak')

@section('status', 'HTTP ERROR 403 · FORBIDDEN')

@section('status_extra', 'ACCESS-SYNC: BLOCKED')

@section('code', '403')

@section('meta_left', 'POS*ERR*403*DENY')

@section('meta_right', 'CHECKSUM: 0xF403')

@section('page_title', 'Akses Ditolak')

@section('description')
    Anda tidak memiliki izin untuk mengakses halaman ini.
    Hubungi administrator jika Anda merasa seharusnya memiliki akses.
@endsection
