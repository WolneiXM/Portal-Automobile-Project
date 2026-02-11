<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'address',
        'project_status_id',
        'country_id',
        'pattern_image_path',
        'pattern_settings',
    ];


    protected $casts = [
        'pattern_settings' => 'array',
    ];
    public function projectStatus()
    {
        return $this->belongsTo(ProjectStatus::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
    public function patternParts()
    {
        return $this->hasMany(PatternPart::class);
    }

    public function patternPartVersions()
    {
        return $this->hasMany(PatternPartVersion::class);
    }

}

