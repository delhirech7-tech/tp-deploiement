<?php

// Ce modèle représente une demande d'achat dans l'application.

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User; // Added for requester relation
use App\Models\Product; // Added for product relation
use App\Models\PurchaseOrder; // Added for purchaseOrder relation

class PurchaseRequest extends Model
{
    /** @use HasFactory<\Database\Factories\PurchaseRequestFactory> */
    use HasFactory;

    protected $fillable = [
        'reference',
        'requester_id',
        'product_id',
        'quantity',
        'justification',
        'attachment',
        'status',
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function purchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::class);
    }
}