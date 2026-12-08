@extends('master.layout')

@section('title', 'Master Data Lokasi - Tambah Data')

@section('page-title', 'Master Data Lokasi')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-lg font-semibold text-blue-700 mb-4 border-b pb-2">Form Tambah Data</h2>

    <form action="{{ route('lokasi.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Area</label>
                <input type="text" name="area" value="Kota Bandung" class="w-full px-3 py-2 border border-blue-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Jalan</label>
                <input type="text" name="nama_jalan" value="Jl. Rancabolang" class="w-full px-3 py-2 border border-blue-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Titik Lokasi</label>
            <input type="text" name="titik_lokasi" value="Terminal Margahayu, Pasar Rancabolang, Ahass Rancabolang - Soekarno Hatta" class="w-full px-3 py-2 border border-blue-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="button" class="mt-2 text-sm text-blue-600 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Add New
            </button>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
