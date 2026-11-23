@extends('errors.layout')

@section('title', 'Kesalahan Server')

@section('status', 'HTTP ERROR 500 · INTERNAL SERVER ERROR')

@section('status_extra', 'CORE-SYNC: CRITICAL')

@section('code', '500')

@section('meta_left', 'POS*ERR*500*CORE')

@section('meta_right', 'CHECKSUM: 0xC500')

@section('page_title', 'Terjadi Kesalahan Server')

@section('description')
    Terjadi kesalahan internal pada server saat memproses permintaan Anda.
    Silakan coba kembali beberapa saat lagi.
@endsection
