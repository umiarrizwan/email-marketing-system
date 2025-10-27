<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
    'name',
    'template_id',
    'subject',
    'content',
    'recipients',
    'status',
    'scheduled_at',
];
    protected $casts = [
        'recipients' => 'array',
        'scheduled_at' => 'datetime',
    ];

    public function recipients()
{
    return $this->belongsToMany(User::class, 'campaign_user', 'campaign_id', 'user_id');
}
}