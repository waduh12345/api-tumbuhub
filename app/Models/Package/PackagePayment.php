<?php

namespace App\Models\Package;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class PackagePayment extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'package_registration_id',
        'amount',
        'payment_method',
        'proof_file',
        'status',
        'notes',
        'paid_at',
        'approved_at',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'paid_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function packageRegistration()
    {
        return $this->belongsTo(PackageRegistration::class, 'package_registration_id');
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }
}
