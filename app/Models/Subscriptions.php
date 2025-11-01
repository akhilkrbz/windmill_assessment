<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscriptions extends Model
{
    protected $table = 'subscription';

    public $timestamps = true;

    public $fillable = [
        'user_id',
        'plan_id',
        'status',
        'type',
        'trial_end_at',
        'started_at',
        'ended_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function plan()
    {
        return $this->belongsTo(Plans::class, 'plan_id', 'id');
    }




}
