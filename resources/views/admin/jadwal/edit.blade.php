@extends('layouts.app')

@section('content')
<div class="p-6 max-w-3xl mx-auto bg-white shadow rounded-lg">
    <h2 class="text-lg font-semibold mb-4 text-gray-800">✏️ Edit Jadwal</h2>
    <form action="{{ route('jadwal.update', $jadwal->id_jadwal) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm text-gray-600">Kode MK</label>
            <input type="text" name="kode_mk" value="{{ $jadwal->kode_mk }}" class="w-full p-2 border rounded focus:ring focus:ring-green-200" required>
        </div>
        <div>
            <label class="block text-sm text-gray-600">Nama Kelas</label>
            <input type="text" name="nama_kelas" value="{{ $jadwal->nama_kelas }}" class="w-full p-2 border rounded focus:ring focus:ring-green-200" required>
        </div>
        <div>
            <label class="block text-sm text-gray-600">Kelas Mahasiswa</label>
            <input type="text" name="kelas_mahasiswa" value="{{ $jadwal->kelas_mahasiswa }}" class="w-full p-2 border rounded focus:ring focus:ring-green-200" required>
        </div>
        <div>
            <label class="block text-sm text-gray-600">Sebaran Mahasiswa</label>
            <input type="number" name="sebaran_mahasiswa" value="{{ $jadwal->sebaran_mahasiswa }}" class="w-full p-2 border rounded focus:ring focus:ring-green-200" required>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-gray-600">Hari</label>
                <input type="text" name="hari" value="{{ $jadwal->hari }}" class="w-full p-2 border rounded focus:ring focus:ring-green-200" required>
            </div>
            <div>
                <label class="block text-sm text-gray-600">Ruangan</label>
                <input type="text" name="ruangan" value="{{ $jadwal->ruangan }}" class="w-full p-2 border rounded focus:ring focus:ring-green-200" required>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-gray-600">Jam Mulai</label>
                <input type="time" name="jam_mulai" value="{{ $jadwal->jam_mulai }}" class="w-full p-2 border rounded focus:ring focus:ring-green-200" required>
            </div>
            <div>
                <label class="block text-sm text-gray-600">Jam Selesai</label>
                <input type="time" name="jam_selesai" value="{{ $jadwal->jam_selesai }}" class="w-full p-2 border rounded focus:ring focus:ring-green-200" required>
            </div>
        </div>
        <div>
            <label class="block text-sm text-gray-600">Daya Tampung</label>
            <input type="number" name="daya_tampung" value="{{ $jadwal->daya_tampung }}" class="w-full p-2 border rounded focus:ring focus:ring-green-200" required>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Update</button>
            <a href="{{ route('jadwal.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">Kembali</a>
        </div>
    </form>
</div>
@endsection
