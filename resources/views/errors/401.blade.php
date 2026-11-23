@extends('errors.layout')

@section('title', 'Tidak Terautentikasi')

@section('status', 'HTTP ERROR 401 · UNAUTHORIZED')

@section('status_extra', 'AUTH-SYNC: DENIED')

@section('code', '401')

@section('meta_left', 'POS*ERR*401*AUTH')

@section('meta_right', 'CHECKSUM: 0xA401')

@section('page_title', 'Akses Tidak Terautentikasi')

@section('description')
    Anda belum terautentikasi untuk mengakses halaman ini.
    Silakan masuk terlebih dahulu untuk melanjutkan.
@endsection
