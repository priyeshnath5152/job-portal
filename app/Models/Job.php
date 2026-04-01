<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'job_posts';
    
    protected $fillable = [
        'user_id',
        'title',
        'company_name',
        'location',
        'salary',
        'job_type',
        'description',
    ];

    public function employer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

}
