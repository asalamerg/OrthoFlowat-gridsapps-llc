<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Board extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static $rules = [
        'name' => 'required|string|max:191',
        'project_id' => 'required|integer|exists:projects,id',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function lists()
    {
        return $this->hasMany(ListColumn::class);
    }
    public function columns()
    {
        return $this->hasMany(ListColumn::class);
    }
}
