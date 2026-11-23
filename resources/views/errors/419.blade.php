@extends('errors.layout')

@section('title', 'Halaman Kedaluwarsa')

@section('status', 'HTTP ERROR 419 · PAGE EXPIRED')

@section('status_extra', 'SESSION-SYNC: EXPIRED')

@section('code', '419')

@section('meta_left', 'POS*ERR*419*EXPIRE')

@section('meta_right', 'CHECKSUM: 0xE419')

@section('page_title', 'Sesi Telah Kedaluwarsa')

@section('description')
    Sesi Anda telah kedaluwarsa atau permintaan tidak lagi valid.
    Silakan muat ulang halaman dan coba kembali.
@endsection
