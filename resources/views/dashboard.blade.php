<x-app-layout>
    @push('styles')
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
    @endpush

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    {{-- Navigation Bar (Optional: Move this to layout if shared) --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('portfolio.home') }}">Portfolio</a>
            <!-- Navigation items -->
        </div>
    </nav>

    {{-- Main Dashboard Content --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>

    {{-- Footer (Optional: Move to layout if shared across pages) --}}
    <footer class="text-center py-4">
        <div class="container">
            <p>© {{ date('Y') }} Portfolio. Built with Laravel {{ app()->version() }}</p>
        </div>
    </footer>

</x-app-layout>
