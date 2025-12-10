<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    /** @use HasFactory<\Database\Factories\PurchaseOrderFactory> */
    use HasFactory;

    protected $guarded = [];

    public function purchaseRequest()
    {
        return $this->belongsTo(PurchaseRequest::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function goodsReceipts()
    {
        return $this->hasMany(GoodsReceipt::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public static function generateOrderNumber()
    {
        $year = date('Y');

        // Cari PO terakhir tahun ini
        $lastPO = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        // Jika belum ada → mulai dari 1
        if (!$lastPO) {
            $nextNumber = 1;
        } else {
            // Ambil nomor terakhir → "PO-2025-003" → ekstrak bagian angka
            $lastNumber = (int) substr($lastPO->order_number, -3);
            $nextNumber = $lastNumber + 1;
        }

        // Format 3 digit
        $formatted = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return "PO-$year-$formatted";
    }

}
