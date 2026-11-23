@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-md p-4 sm:p-6">
    <div class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xl">
        @include('dining.partials._table-form')
    </div>
</div>
@endsection