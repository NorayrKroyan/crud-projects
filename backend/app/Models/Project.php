<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';
    protected $primaryKey = 'idprojects';
    public $timestamps = false;

    protected $fillable = [
        'projectname',
        'orderby',
        'defaultopen',
        'drive_url',
    ];
}
