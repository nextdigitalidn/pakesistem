@extends('errors.layout')

@section('title', 'Sesi Kedaluwarsa')

@section('code', '419')

@section('message', 'Sesi Kedaluwarsa')

@section('description', 'Maaf, sesi Anda telah berakhir karena tidak ada aktivitas. Silakan muat ulang halaman dan coba lagi.')

@section('illustration')
<div class="text-red-500 error-illustration">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-40 w-40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
</div>
@endsection

@section('actions')
    <a href="{{ url()->current() }}" class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-full shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200">
        <i class="fas fa-sync-alt mr-2"></i> Refresh Halaman
    </a>
@endsection

