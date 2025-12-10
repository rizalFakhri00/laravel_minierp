<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderItem extends Model
{
    /** @use HasFactory<\Database\Factories\PurchaseOrderItemFactory> */
    use HasFactory;
    protected $guarded = [];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function prItem()
    {
        return $this->belongsTo(PurchaseRequestItem::class, 'purchase_request_item_id', 'id');
    }
    
    public function grItems()
    {
        // return $this->hasMany(PurchaseOrderItem::class, 'item_id', 'id');
        return $this->hasMany(GoodsReceiptItem::class, 'purchase_order_item_id', 'id');
    }


    
}
