<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ExecutiveCommittee extends Model
{
    public $timestamps = true;
    protected $table = 'executive_committees';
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
