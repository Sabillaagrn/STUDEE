@extends('layouts.app')

@section('title', 'STUDEE')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center text-center text-white px-6">
    <h1 class="text-4xl font-bold mb-4">STUDEE</h1>
    <p class="opacity-80 mb-8">
        Smart Task & Focus Manager
    </p>

    <a href="{{ route('login') }}"
       class="bg-[#FAEAB1] text-[#334443] px-6 py-3 rounded-xl font-semibold shadow-lg">
        Login to Continue
    </a>
</div>
@endsection
