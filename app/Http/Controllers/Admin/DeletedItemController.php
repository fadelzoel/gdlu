<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeletedItem;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

// View and restore only: archived items can't be created, edited or removed by hand.
class DeletedItemController extends Controller
{
    public function index()
    {
        $items = DeletedItem::query()
            // only the superadmin may see deleted admin accounts
            ->when(!Gate::allows('superadmin'), fn ($q) => $q->where('item_type', '!=', 'users'))
            ->latest('deleted_at')
            ->paginate(10);

        $deleters = User::whereIn('id', $items->pluck('deleted_by')->filter())->pluck('name', 'id');

        return view('admin.deleted.index', compact('items', 'deleters'));
    }

    public function restore(DeletedItem $deletedItem)
    {
        if ($deletedItem->item_type === 'users') {
            Gate::authorize('superadmin');
        }

        $data = $deletedItem->data;
        $saleIds = $data['sale_ids'] ?? [];
        unset($data['sale_ids']);

        if ($deletedItem->item_type === 'users' && User::where('email', $data['email'])->exists()) {
            return back()->with('error', "Can't restore: the email {$data['email']} is already used by another account.");
        }

        DB::transaction(function () use ($deletedItem, $data, $saleIds) {
            // lock the archive row so a double click can't restore it twice
            DeletedItem::lockForUpdate()->findOrFail($deletedItem->id);

            $table = $deletedItem->item_type;

            // keep the old ID unless something else has taken it since
            if (DB::table($table)->where('id', $data['id'])->exists()) {
                unset($data['id']);
            }
            $id = DB::table($table)->insertGetId($data);

            if ($table === 'products' && $saleIds) {
                Sale::whereIn('id', $saleIds)->whereNull('product_id')->update(['product_id' => $id]);
            }

            $deletedItem->delete();
        });

        return redirect()->route('admin.deleted.index')->with('success', "{$deletedItem->name} restored.");
    }
}
