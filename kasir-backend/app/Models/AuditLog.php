<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'actor_id',
        'action',
        'changes'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'actor_id');
    }
}
