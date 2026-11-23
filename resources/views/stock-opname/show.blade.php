@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-lg p-4 sm:p-6">
    <div class="rounded-xl border border-surface-border bg-white shadow-sm">
        @include('stock-opname._detail')
    </div>
</div>
@endsection