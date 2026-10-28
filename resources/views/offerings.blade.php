@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="max-w-3xl">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Current Offerings</h1>
        <p class="text-xl text-gray-600 mb-12">Discover curated digital asset investment opportunities.</p>
    </div>
    
    <div class="border border-gray-200 rounded-lg p-8 text-center">
        <p class="text-gray-600">No current offerings available. New opportunities are added regularly.</p>
        <a href="/invest" class="inline-block mt-4 text-gray-900 font-medium underline hover:no-underline">Browse all opportunities</a>
    </div>
</div>
@endsection