<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeletedItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:255'],
            'category'       => ['required', 'in:' . implode(',', array_keys(Product::CATEGORIES))],
            'quantity'       => ['required', 'integer', 'min:0'],
            'price'          => ['required', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'gt:price'],
            'size'           => ['required', 'in:' . implode(',', Product::SIZES)],
            'color'          => ['nullable', 'string', 'max:50'],
            'image'          => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product added.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        // The image file is kept so the product can be recovered later.
        // sale_ids remembers which sales belonged to it (the database clears that link).
        DeletedItem::archive($product, ['sale_ids' => $product->sales()->pluck('id')->all()]);

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }
}
