@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="max-w-3xl">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Discover</h1>
        <p class="text-xl text-gray-600 mb-12">Browse digital asset investment opportunities across multiple categories.</p>
    </div>
    
    <div class="grid md:grid-cols-3 gap-6">
        <div class="border border-gray-200 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Crypto Funds</h3>
            <p class="text-gray-600 text-sm mb-4">Professionally managed digital asset portfolios</p>
        </div>
        <div class="border border-gray-200 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">DeFi Strategies</h3>
            <p class="text-gray-600 text-sm mb-4">Yield-focused opportunities in decentralized finance</p>
        </div>
        <div class="border border-gray-200 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Web3 Ventures</h3>
            <p class="text-gray-600 text-sm mb-4">Early-stage blockchain technology investments</p>
        </div>
    </div>
</div>
@endsection