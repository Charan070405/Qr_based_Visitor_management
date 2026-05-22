<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScanLog extends Model
{
    protected $table = TBL_SCAN_LOGS;

    protected $fillable = ['uuid', 'scanner_id', 'result', 'scanned_at'];

    public function pass()
    {
        return $this->belongsTo(VisitorPass::class, 'uuid', 'uuid');
    }

    // Relationship: log entry belongs to the security user who scanned
    public function scanner()
    {
        return $this->belongsTo(User::class, 'scanner_id');
    }
}