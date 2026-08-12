<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'job_posts';

    protected $fillable = [
        'title',
        'description',
        'required_skills',
        'category',
        'location',
        'work_type',
        'salary',
        'application_deadline',
    ];

    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class);
    }
}