<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Buku</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 p-10">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4 text-gray-800">Edit Data Buku</h2>
        
        <form action="{{ route('buku.update', $buku->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Judul Buku</label>
                <input type="text" name="judul" class="w-full border p-2 rounded focus:outline-none focus:ring focus:border-blue-300" value="{{ old('judul', $buku->judul) }}">
                @error('judul') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Penulis</label>
                <input type="text" name="penulis" class="w-full border p-2 rounded focus:outline-none focus:ring focus:border-blue-300" value="{{ old('penulis', $buku->penulis) }}">
                @error('penulis') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Penerbit</label>
                <input type="text" name="penerbit" class="w-full border p-2 rounded focus:outline-none focus:ring focus:border-blue-300" value="{{ old('penerbit', $buku->penerbit) }}">
                @error('penerbit') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" class="w-full border p-2 rounded focus:outline-none focus:ring focus:border-blue-300" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}">
                @error('tahun_terbit') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>
            
            <div class="flex items-center">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Update Data</button>
                <a href="{{ route('buku.index') }}" class="ml-4 text-gray-500 hover:text-gray-700">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>