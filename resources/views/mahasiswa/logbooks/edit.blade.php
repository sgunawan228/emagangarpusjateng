@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Edit Logbook</h1>

    @if(session('error'))
    <div class="bg-red-100 text-red-700 p-3 mb-4 rounded border border-red-300">
        {{ session('error') }}
    </div>
    @endif

    <form action="{{ route('logbooks.update', $logbook->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', $logbook->tanggal->format('Y-m-d')) }}" class="border rounded w-full p-2" required>
            @error('tanggal')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block font-medium">Aktivitas</label>
            <textarea name="aktivitas" class="border rounded w-full p-2 h-32" required>{{ old('aktivitas', $logbook->aktivitas) }}</textarea>
            @error('aktivitas')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block font-medium">Bukti Aktivitas (Opsional)</label>
            @if($logbook->bukti_aktivitas)
                <p class="mb-2 text-sm text-gray-600">File saat ini: <a href="{{ asset('storage/'.$logbook->bukti_aktivitas) }}" target="_blank" class="text-blue-500 hover:underline">Lihat</a></p>
            @endif
            <input type="file" name="bukti_aktivitas" accept=".jpg,.jpeg,.png,.pdf" class="border rounded w-full p-2">
            <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG, PDF (Max: 2MB)</p>
            @error('bukti_aktivitas')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update</button>
            <a href="{{ route('logbooks.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
        </div>
    </form>
</div>
@endsection
