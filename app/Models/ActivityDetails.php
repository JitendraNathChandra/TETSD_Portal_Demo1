<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityDetails extends Model
{
    protected $table        =   'tetsd_activity_details';
    protected $primaryKey   =   'id';
    public $timestamps      =   false;

    protected $guarded = [];

    public function activities()
    {
        return $this->hasMany(Activity::class, 'activity_id', 'id')->where('is_deleted', 0)->where('status', 1);
    }
}
