<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatternPart extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'name',
        'quantity',
        'double',
        'hollow',
        'scratch_detail',
        'mirror',
        'version',
        'metadata',
    ];

    protected $casts = [
        'double' => 'boolean',
        'hollow' => 'boolean',
        'scratch_detail' => 'boolean',
        'mirror' => 'boolean',
        'metadata' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
