<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Buku</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 p-10">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Tambah Data Buku</h2>
        
        <form action="{{ route('buku.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label>Judul Buku</label>
                <input type="text" name="judul" class="w-full border p-2" value="{{ old('judul') }}">
                @error('judul') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="mb-4">
                <label>Penulis</label>
                <input type="text" name="penulis" class="w-full border p-2" value="{{ old('penulis') }}">
                @error('penulis') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="mb-4">
                <label>Penerbit</label>
                <input type="text" name="penerbit" class="w-full border p-2" value="{{ old('penerbit') }}">
                @error('penerbit') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="mb-4">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit" class="w-full border p-2" value="{{ old('tahun_terbit') }}">
                @error('tahun_terbit') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
            <a href="{{ route('buku.index') }}" class="ml-2 text-gray-500">Batal</a>
        </form>
    </div>
</body>
</html>