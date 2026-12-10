<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $table        =   'tetsd_activity_events';
    protected $primaryKey   =   'id';
    public $timestamps      =   false;

    protected $guarded = [];

    public function activitydetails()
    {
        return $this->belongsTo(ActivityDetails::class, 'activity_id', 'id');
    }
}
