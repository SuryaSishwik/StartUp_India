<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestorInterest extends Model
{
    use HasFactory;

    public const STATUS_PLEDGED = 'pledged';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_DECLINED = 'declined';

    protected $fillable = [
        'user_id',
        'startup_id',
        'committed_amount',
        'status',
        'message',
    ];

    public function investor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function startup()
    {
        return $this->belongsTo(Startup::class);
    }

    protected function casts(): array
    {
        return [
            'committed_amount' => 'decimal:2',
        ];
    }
}
