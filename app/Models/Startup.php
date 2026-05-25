<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Startup extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const STATUSES = [
        'Draft',
        'Under Review',
        'Pending',
        'Approved',
        'Rejected',
    ];

    protected $fillable = [
        'name',
        'founder_name',
        'contact_email',
        'recognition_id',
        'sector',
        'state',
        'city',
        'funding_amount',
        'minimum_investment',
        'equity_offered',
        'pitch_summary',
        'use_of_funds',
        'status',
        'application_date',
        'approval_date',
        'notes',
        'founder_user_id',
    ];

    protected function casts(): array
    {
        return [
            'funding_amount' => 'decimal:2',
            'minimum_investment' => 'decimal:2',
            'equity_offered' => 'decimal:2',
            'application_date' => 'date',
            'approval_date' => 'date',
        ];
    }

    public function founder()
    {
        return $this->belongsTo(User::class, 'founder_user_id');
    }

    public function investorInterests()
    {
        return $this->hasMany(InvestorInterest::class);
    }

    public function committedFunding(): float
    {
        return (float) $this->investorInterests()
            ->whereIn('status', ['pledged', 'accepted'])
            ->sum('committed_amount');
    }

    public function remainingFunding(): float
    {
        return max(0, (float) $this->funding_amount - $this->committedFunding());
    }
}
