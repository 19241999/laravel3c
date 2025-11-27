<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\View\View;

use Illuminate\Http\RedirectResponse;

use App\Models\Product;



class ProductController extends Controller
{
    public function index() 
    {
        // Mengambil data produk dari model Product dengan urutan terbaru,
        // lalu membaginya menjadi 10 data per halaman (pagination)
        $products = Product::latest()->paginate(10);

        // Mengirim data produk ke view 'tampilan.index'
        // agar bisa ditampilkan di halaman melalui variabel $products
        return view('tampilan.index', compact('products'));
    }

        public function create()
    {
    // Akses ke view tanpa data (dari folder tampilan dengan nama file tambahproduk
        return view('tampilan.tambahproduk');
    }
    // Membuat variabel untuk menerima data dari form tambahproduk 
    public function store(Request $request): RedirectResponse
    {
    // Memvalidasi variabel dibawah ini:
     $request->validate([ // menjalankan fungsi validasi
      'txtnama'=> 'required',
      'txtdeskripsi'=> 'required|min:5', 
      'txtharga'=> 'required|numeric', 
      'txtstok'=> 'required|numeric'
      ]);

    // Mengoper data ke model lalu disimpan ke database
     Product::create([ // panggil model product lalu menyuruh model product menjalankankan query simpan
        'title' => $request->txtnama, // format untuk simpan (panggil) field yang ada di database kemudian tempat asal datanya
        'description' => $request->txtdeskripsi,
        'price' => $request->txtharga,
        'stock' => $request->txtstok
     ]);

     return redirect()->route('products.index');

    }

    public function edit(string $id): View
    {
      // Mengambil data produk berdasarkan id
      $products = Product::FindOrFail($id);

      // Akses view bersama data yang sudah didapat berdasarkan id
       return view('tampilan.editproduk', compact('products'));
    }

    public function update (Request $request, $id): RedirectResponse
    {
    // Memvalidasi variabel dibawah ini:
     $request->validate([ // menjalankan fungsi validasi
      'txtnama'=> 'required',
      'txtdeskripsi'=> 'required|min:5', 
      'txtharga'=> 'required|numeric', 
      'txtstok'=> 'required|numeric'
      ]);

      // Mencari data yang ingin diupdate berdeasarkan (id)
      $products = Product::FindOrFail($id);

    // Mengoper data ke model lalu disimpan ke database
     $products->update([ // panggil model product lalu menyuruh model product menjalankankan query simpan
        'title' => $request->txtnama, // format untuk simpan (panggil) field yang ada di database kemudian tempat asal datanya
        'description' => $request->txtdeskripsi,
        'price' => $request->txtharga,
        'stock' => $request->txtstok
     ]);

     return redirect()->route('products.index');
    }

    public function destroy(string $id): RedirectResponse
    {
        $products = Product::FindOrFail($id);

        $products->delete();

        return redirect()->route('products.index');

    }
}
