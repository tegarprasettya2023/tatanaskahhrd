<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepartmentTemplateAccess extends Model
{
    protected $table = 'department_template_access';

    protected $fillable = [
        'departemen',
        'template_key',
    ];

    public function scopeForDepartemen($query, $departemen)
    {
        return $query->where('departemen', $departemen);
    }
}