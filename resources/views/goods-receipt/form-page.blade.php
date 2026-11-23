@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-2xl p-4 sm:p-6">
    <div class="rounded-xl border border-surface-border bg-white shadow-sm">
        @include('goods-receipt.partials._form')
    </div>
</div>
@endsection