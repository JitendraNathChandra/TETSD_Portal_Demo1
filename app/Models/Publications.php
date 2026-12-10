<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publications extends Model
{
    protected $table        =   'tetsd_documents_publications';
    protected $primaryKey   =   'id';
    public $timestamps      =   false;

    protected $guarded = [];
}
