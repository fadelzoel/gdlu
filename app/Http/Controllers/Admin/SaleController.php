<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::query()
            ->when($request->search, function ($q, $s) {
                $q->where(function ($q) use ($s) {
                    $q->where('invoice_no', 'like', "%{$s}%")
                      ->orWhere('customer_name', 'like', "%{$s}%")
                      ->orWhere('product_name', 'like', "%{$s}%");
                });
            })
            ->when($request->from, fn ($q, $d) => $q->whereDate('sold_at', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('sold_at', '<=', $d));

        $totals = [
            'transactions' => (clone $query)->count(),
            'items'        => (clone $query)->sum('quantity'),
            'revenue'      => (clone $query)->sum('total_price'),
        ];

        $sales = $query->latest('sold_at')->paginate(10)->withQueryString();

        return view('admin.sales.index', compact('sales', 'totals') + [
            'products' => Product::where('quantity', '>', 0)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id'    => ['required', 'exists:products,id'],
            'quantity'      => ['required', 'integer', 'min:1'],
            'customer_name' => ['required', 'string', 'max:255'],
        ]);

        // sale and stock change succeed or fail together
        DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            // conditional update, so stock never goes below zero
            $updated = Product::whereKey($product->id)
                ->where('quantity', '>=', $data['quantity'])
                ->decrement('quantity', $data['quantity']);

            if (! $updated) {
                throw ValidationException::withMessages(['quantity' => 'Stok tidak cukup.']);
            }

            Sale::create($data + [
                'invoice_no'   => 'INV-' . now()->format('ymd') . '-' . Str::upper(Str::random(6)),
                'product_name' => $product->name,
                'size'         => $product->size,
                'color'        => $product->color,
                'unit_price'   => $product->price,
                'total_price'  => $product->price * $data['quantity'],
                'sold_at'      => now(),
            ]);
        });

        return back()->with('success', 'Penjualan dicatat dan stok dikurangi.');
    }
}
