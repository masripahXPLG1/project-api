<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator; //panggil validator untuk memvalidasi inputan
use App\Models\Product; //panggil model Product.php

class ProductController extends Controller
{
    //menambahkan data ke database
    public function store(Request $request) {
        //memvalidasi inputan
        $validator = Validator::make($request->all(),[
            'product_name' => 'required|max:50',
            'product_type' => 'required|in:snack,drink,fruit,drug,groceries,cigarette,make-up,cigarette',
            'product_price' => 'required|numeric',
            'expired_at' => 'required|date'
        ]);

        //kondisi apabila inputan yang diinginkan tidak sesuai
        if($validator->fails()) {
            //response json akan dikirim jika ada inputan yang salah
            return response()->json($validator->messages())->setStatusCode(422);
        }

        $payload = $validator->validated();
        //masukkan inputan yang benar ke database (table product)
        Product::create([
            'product_name' => $payload['product_name'],
            'product_type' => $payload['product_type'],
            'product_price' => $payload['product_price'],
            'expired_at' => $payload['expired_at']
        ]);

        //response json akan dikirim jika inputan benar
        return response()->json([
            'msg' => 'Data produk berhasil disimpan'
        ],201);
    }
    function showAll(){
    $products = Product::all();

    return response()->json([
        'msg' => 'data produk keseluruhan',
        'data' => $products
    ], 200);
}

function showById($id){
        $product = Product::where('id', $id)->first();

        if($product) {
            return response()->json([
                'msg' => 'Data produk dengan ID: '.$id,
                'data' => $product
            ], 200);
        }

        return response()->json([
            'msg' => 'Data produk dengan ID: '.$id.' tidak ditemukan',
        ], 404);
    }


    // 4. READ: Mencari data berdasarkan kemiripan nama
    public function showByName($product_name){
        $product = Product::where('product_name', 'LIKE', '%'.$product_name.'%')->get();

        if($product->count() > 0) {
            return response()->json([
                'msg' => 'Data produk dengan nama yang mirip: '.$product_name,
                'data' => $product
            ], 200);
        }

        return response()->json([
            'msg' => 'Data produk dengan nama yang mirip: '.$product_name.' tidak ditemukan',
        ], 404);
    }

    public function update(Request $request, $id)
{
    // Validasi input
    $validator = Validator::make($request->all(), [
        'product_name'   => 'required|max:50',
        'product_type'   => 'required|in:snack,drink,fruit,drug,groceries,cigarette,make-up',
        'product_price'  => 'required|numeric',
        'expired_at'     => 'required|date'
    ]);

    // Jika validasi gagal
    if ($validator->fails()) {
        return response()->json($validator->messages(), 422);
    }

    // Ambil data yang sudah tervalidasi
    $payload = $validator->validated();

    // Update data produk
    Product::where('id', $id)->update([
        'product_name'  => $payload['product_name'],
        'product_type'  => $payload['product_type'],
        'product_price' => $payload['product_price'],
        'expired_at'    => $payload['expired_at']
    ]);

    // Response jika berhasil
    return response()->json([
        'msg' => 'Data produk berhasil diubah'
    ], 200);
}

public function delete($id)
{
    // Cari data produk berdasarkan ID
    $product = Product::where('id', $id)->first();

    // Jika data ditemukan
    if ($product) {
        $product->delete();

        return response()->json([
            'msg' => 'Data produk dengan ID: ' . $id . ' berhasil dihapus'
        ], 200);
    }

    // Jika data tidak ditemukan
    return response()->json([
        'msg' => 'Data produk dengan ID: ' . $id . ' tidak ditemukan'
    ], 404);
}

}


    
