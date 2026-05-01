@extends('layouts.app')

@section('content')
<div class="bg-white p-8 rounded-xl shadow-lg">
    <div class="flex justify-between mb-6">
        <h2 class="text-2xl font-bold">Riwayat Pemeriksaan</h2>
        <a href="{{ route('medical-records.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700">Periksa Pasien</a>
    </div>

    <div class="space-y-4">
        @foreach($records as $record)
        <div class="border rounded-lg p-4 bg-gray-50 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-lg">{{ $record->patient->name }}</h3>
                <p class="text-sm text-gray-600 italic">Diagnosa: {{ $record->diagnosis }}</p>
                <p class="text-xs text-gray-500 mt-1">Dokter: {{ $record->doctor->name }}</p>
            </div>
            <a href="{{ route('medical-records.pdf', $record->id) }}" class="bg-red-500 text-white px-3 py-2 rounded text-sm flex items-center hover:bg-red-600">
                Cetak PDF
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection