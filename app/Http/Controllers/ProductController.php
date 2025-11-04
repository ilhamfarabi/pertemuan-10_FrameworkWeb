<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\ProductsExport;
use Spatie\Browsershot\Browsershot;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Membuat query builder baru untuk model Product
        $query = Product::query();

        // Cek apakah ada parameter 'search' di request
        if ($request->has('search') && $request->search != '') {
            // Melakukan pencarian berdasarkan nama produk atau informasi
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', '%' . $search . '%');
            });
        }

        // Jika tidak ada parameter 'search', langsung ambil produk dengan paginasi
        // $products = $query->paginate(2);
        if ($request->has('sort') && $request->has('direction')) {
            $query->orderBy($request->sort, $request->direction);
        }
        $products = $query->paginate(5)->appends($request->all());


        return view("master-data.product-master.index-product", compact('products'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("master-data.product-master.create-product");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input data
        $validasi_data = $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'type' => 'required|string|max:50',
            'information' => 'nullable|string',
            'qty' => 'required|integer',
            'producer' => 'required|string|max:255',
        ]);

        try {
            Product::create($validasi_data);
            return redirect()->route('product-create')->with('success', 'Product created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to create product! Please try again.')->withInput();
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view("master-data.product-master.detail-product", compact('product'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.edit-product', compact('product'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'unit'         => 'required|string|max:255',
            'type'         => 'required|string|max:255',
            'information'  => 'nullable|string',
            'qty'          => 'required|integer|min:1',
            'producer'     => 'required|string|max:255',
        ]);

        try {
            $product = Product::findOrFail($id);
            $product->update([
                'product_name' => $request->product_name,
                'unit'         => $request->unit,
                'type'         => $request->type,
                'information'  => $request->information,
                'qty'          => $request->qty,
                'producer'     => $request->producer,
            ]);

            return redirect()->route('product-edit', $id)->with('success', 'Product updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update product! Please try again.')->withInput();
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
        {
        $product = Product::find($id);
        if ($product) {
            $product->delete();
            return redirect()->back()->with('success', 'Product berhasil dihapus.');
        }
        return redirect()->back()->with('error', 'Product tidak ditemukan.');
    }

    public function exportExcel(){
        return Excel::download(new ProductsExport, 'product.xlsx');
    }

    
    private function logoDataUri(): ?string
    {
        // Jangan pakai backslash; pakai helper ini
        $logoPath = resource_path('assets/1731418169261.jpg');

        if (!file_exists($logoPath)) {
            return null; // biar Blade bisa fallback tanpa error
        }

        $type = pathinfo($logoPath, PATHINFO_EXTENSION);
        $data = file_get_contents($logoPath);
        return 'data:image/'.$type.';base64,'.base64_encode($data);
    }

    public function exportPdf()
    {
        $products = Product::select('product_name','unit','type','information','qty','producer','created_at')->get();
        $date = now()->format('d-m-Y');
        $logoDataUri = $this->logoDataUri();

        $pdf = Pdf::loadView('exports.products-pdf', compact('products','date','logoDataUri'))
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'defaultFont' => 'DejaVu Sans',
                'dpi'         => 96,
            ]);

        return $pdf->download('products_'.now()->format('YmdHis').'.pdf');
    }

    public function exportJpg()
    {
        $products = Product::select('product_name','unit','type','information','qty','producer','created_at')->get();
        $date = now()->format('d-m-Y');
        $logoDataUri = $this->logoDataUri();

        $html = view('exports.products-pdf', compact('products','date','logoDataUri'))->render();

        $path = storage_path('app/public/products-'.now()->format('YmdHis').'.jpg');

        Browsershot::html($html)
            ->windowSize(1600, 1100)
            ->deviceScaleFactor(2)
            ->save($path);

        return response()->download($path);
    }
}
