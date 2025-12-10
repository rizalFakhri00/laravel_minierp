<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    /** @use HasFactory<\Database\Factories\InvoiceFactory> */
    use HasFactory;

    protected $guarded = [];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public static function generateInvoiceNumber()
    {
        $year = date('Y');

        // Cari PO terakhir tahun ini
        $lastInvoice = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        // Jika belum ada → mulai dari 1
        if (!$lastInvoice) {
            $nextNumber = 1;
        } else {
            // Ambil nomor terakhir → "PO-2025-003" → ekstrak bagian angka
            $lastNumber = (int) substr($lastInvoice->order_number, -3);
            $nextNumber = $lastNumber + 1;
        }

        // Format 3 digit
        $formatted = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return "INVOICE-$year-$formatted";
    }
}
