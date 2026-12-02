<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContributionTheoryData extends Model
{
    protected $table = 'contribution_theory_data';

    protected $primaryKey = 'contribution_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'proposed_title',
        'proposed_summary',
        'proposed_body',
    ];

    public function contribution(): BelongsTo
    {
        return $this->belongsTo(
            Contribution::class,
            'contribution_id'
        );
    }
}