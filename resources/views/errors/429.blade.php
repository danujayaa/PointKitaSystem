@extends('errors.layout')

@section('title', 'Terlalu Banyak Permintaan')

@section('status', 'HTTP ERROR 429 · TOO MANY REQUESTS')

@section('status_extra', 'REQUEST-SYNC: THROTTLED')

@section('code', '429')

@section('meta_left', 'POS*ERR*429*LIMIT')

@section('meta_right', 'CHECKSUM: 0xB429')

@section('page_title', 'Terlalu Banyak Permintaan')

@section('description')
    Terlalu banyak permintaan telah dikirim dalam waktu singkat.
    Silakan tunggu beberapa saat sebelum mencoba kembali.
@endsection
