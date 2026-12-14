<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DeletedItem extends Model
{
    public $timestamps = false;

    protected $fillable = ['item_type', 'original_id', 'name', 'data', 'deleted_by', 'deleted_at'];

    protected $casts = [
        'data' => 'array',
        'deleted_at' => 'datetime',
    ];

    // Copy the row into deleted_items, then remove it from its own table.
    // The transaction makes sure both happen, or neither does.
    public static function archive(Model $model, array $extra = []): void
    {
        DB::transaction(function () use ($model, $extra) {
            static::create([
                'item_type'   => $model->getTable(),
                'original_id' => $model->getKey(),
                'name'        => $model->name,
                'data'        => array_merge($model->getAttributes(), $extra),
                'deleted_by'  => auth()->id(),
                'deleted_at'  => now(),
            ]);

            $model->delete();
        });
    }
}
