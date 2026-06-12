<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku - Praktikum 7</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    <nav class="bg-blue-600 p-4 text-white flex justify-between items-center shadow-md">
        <h1 class="text-xl font-bold">Aplikasi CRUD Buku</h1>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="bg-red-500 px-4 py-2 rounded hover:bg-red-700 transition">Logout</button>
        </form>
    </nav>

    <div class="container mx-auto mt-8 p-4 bg-white rounded shadow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Buku</h2>
            <a href="{{ route('buku.create') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">+ Tambah Buku</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead class="bg-gray-200 text-gray-600">
                    <tr>
                        <th class="py-2 px-4 border">ID</th>
                        <th class="py-2 px-4 border">Judul</th>
                        <th class="py-2 px-4 border">Penulis</th>
                        <th class="py-2 px-4 border">Penerbit</th>
                        <th class="py-2 px-4 border">Tahun Terbit</th>
                        <th class="py-2 px-4 border">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bukus as $buku)
                    <tr class="text-center hover:bg-gray-50">
                        <td class="py-2 px-4 border">{{ $buku->id }}</td>
                        <td class="py-2 px-4 border">{{ $buku->judul }}</td>
                        <td class="py-2 px-4 border">{{ $buku->penulis }}</td>
                        <td class="py-2 px-4 border">{{ $buku->penerbit }}</td>
                        <td class="py-2 px-4 border">{{ $buku->tahun_terbit }}</td>
                        <td class="py-2 px-4 border flex justify-center space-x-2">
                            <a href="{{ route('buku.edit', $buku->id) }}" class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">Edit</a>
                            
                            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-4 text-center text-gray-500">Belum ada data buku.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>