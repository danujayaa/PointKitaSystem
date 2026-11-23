@extends('layouts.app')
@section('content')
<div class="mx-auto p-4 sm:p-6">
    <div class="rounded-xl border border-surface-border bg-white shadow-sm">
        @include('product.partials._category-manager')
    </div>
</div>
@endsection