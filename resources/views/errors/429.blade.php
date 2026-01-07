@extends('errors.layout')

@section('title', 'Terlalu Banyak Permintaan')

@section('code', '429')

@section('message', 'Terlalu Banyak Permintaan')

@section('description', 'Maaf, Anda telah mengirimkan terlalu banyak permintaan ke server kami. Silakan tunggu beberapa saat sebelum mencoba lagi.')

@section('illustration')
<div class="text-red-500 error-illustration">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-40 w-40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
</div>
@endsection

