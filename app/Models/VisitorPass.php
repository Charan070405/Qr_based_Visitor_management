<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class VisitorPass extends Model
{
    protected $table = TBL_VISITOR_PASSES;

    protected $fillable = [
        'uuid',
        'user_id',
        'visitor_name',
        'purpose',
        'valid_from',
        'valid_to',
        'status',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('not_deleted', function (Builder $builder) {
            $builder->where('is_delete', 0);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}