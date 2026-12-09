<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BoardDirector extends Model
{
    public $timestamps = true;
    protected $table = 'board_of_directors';
    protected $fillable = [
        'first_name',
        'last_name',
        'job_title',
        'first_name_th',
        'last_name_th',
        'job_title_th',
        'priority',
        'display',
        'image_id',
    ];

    public function image()
    {
        return $this->belongsTo(Image::class, 'image_id');
    }
}
