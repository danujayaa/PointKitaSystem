@extends('layouts.app')
@section('title', isset($promotion) ? 'Edit Promo' : 'Tambah Promo')

@section('content')
<div class="mx-auto max-w-lg p-4 sm:p-6">
    <div class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xl">
        @include('marketing.partials._form')
    </div>
</div>
@endsection