@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="max-w-3xl">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Learn</h1>
        <p class="text-xl text-gray-600 mb-12">Resources to help you understand digital asset investing.</p>
    </div>
    
    <div class="grid md:grid-cols-2 gap-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Getting Started</h2>
            <ul class="space-y-3">
                <li><a href="#" class="text-gray-900 hover:underline">Introduction to Digital Assets</a></li>
                <li><a href="#" class="text-gray-900 hover:underline">Understanding Crypto Funds</a></li>
                <li><a href="#" class="text-gray-900 hover:underline">Accreditation Requirements</a></li>
            </ul>
        </div>
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Investment Strategy</h2>
            <ul class="space-y-3">
                <li><a href="#" class="text-gray-900 hover:underline">Portfolio Diversification with Digital Assets</a></li>
                <li><a href="#" class="text-gray-900 hover:underline">Risk Management in Crypto Markets</a></li>
                <li><a href="#" class="text-gray-900 hover:underline">Long-term Outlook on Blockchain</a></li>
            </ul>
        </div>
    </div>
</div>
@endsection