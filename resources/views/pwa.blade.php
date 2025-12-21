@extends('layouts.app')

@section('title', 'STUDEE')

@section('content')
<div class="min-h-screen bg-[#E7EFC7] flex flex-col items-center justify-center text-center text-white px-6">
    <h1 class="text-4xl text-[#3B3B1A] font-bold mb-4">STUDEE</h1>
    <p class="opacity-80 mb-8 text-[#3B3B1A]">
        Smart Task & Focus Manager
    </p>

    <a href="{{ route('login') }}"
       class="bg-[#8A784E] text-[#E7EFC7] px-6 py-3 rounded-xl font-semibold shadow-lg">
        Login to Continue
    </a>
</div>
@endsection
