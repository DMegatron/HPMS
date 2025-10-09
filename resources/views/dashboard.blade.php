@extends('layouts.app')


@section('content')
<div class="min-h-screen w-full">
    <div class="w-full px-4 sm:px-6 lg:px-8 xl:px-12 2xl:px-16">
        @include('user.dashboard')
    </div>
</div>
@endsection