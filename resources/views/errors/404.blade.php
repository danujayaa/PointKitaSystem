@extends('errors.layout')

@section('title', 'Halaman Tidak Ditemukan')

@section('status', 'HTTP ERROR 404 · ROUTE NOT FOUND')

@section('status_extra', 'TERM-SYNC: HALTED')

@section('code', '404')

@section('meta_left', 'POS*ERR*404*NULL')

@section('meta_right', 'CHECKSUM: 0x9B81')

@section('page_title', 'Halaman Tidak Ditemukan')

@section('description')
    URL yang Anda tuju mungkin telah dipindahkan,
    dinonaktifkan, atau Anda belum memiliki izin rute ini.
@endsection
