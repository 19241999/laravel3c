<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md bg-white rounded-lg shadow-md p-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Edit Produk</h1>
                <p class="text-gray-600 text-sm mt-2">Silakan perbarui informasi produk di bawah</p>
            </div>

            <!-- Form -->
            <form action="{{ route('products.update', $products->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nama Produk -->
                <div>
                    <label for="txtnama" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Produk
                    </label>
                    <input 
                        type="text" 
                        id="txtnama"
                        name="txtnama" 
                        value="{{ $products->title }}"
                        placeholder="Masukkan nama produk"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                        required
                    >
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="txtdeskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea 
                        id="txtdeskripsi"
                        name="txtdeskripsi" 
                        placeholder="Masukkan deskripsi produk"
                        rows="4"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition resize-none"
                        required
                    >{{ $products->description }}</textarea>
                </div>

                <!-- Harga -->
                <div>
                    <label for="txtharga" class="block text-sm font-medium text-gray-700 mb-2">
                        Harga (Rp)
                    </label>
                    <input 
                        type="number" 
                        id="txtharga"
                        name="txtharga" 
                        value="{{ $products->price }}"
                        placeholder="Masukkan harga produk"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                        required
                    >
                </div>

                <!-- Stok -->
                <div>
                    <label for="txtstok" class="block text-sm font-medium text-gray-700 mb-2">
                        Stok
                    </label>
                    <input 
                        type="number" 
                        id="txtstok"
                        name="txtstok" 
                        value="{{ $products->stock }}"
                        placeholder="Masukkan stok produk"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                        required
                    >
                </div>

                <!-- Button Group -->
                <div class="flex gap-4 pt-4">
                    <button 
                        type="submit" 
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 ease-in-out transform hover:scale-105"
                    >
                        Update
                    </button>
                    <button 
                        type="reset" 
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg transition duration-200 ease-in-out"
                    >
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>