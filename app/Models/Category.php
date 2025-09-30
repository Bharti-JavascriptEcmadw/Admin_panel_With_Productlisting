<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model {
 protected $table = 'categories';
    protected $primaryKey = 'id';

    public function section() {
        return $this->belongsTo(Section::class);
    }
    public function subcategories() {
        return $this->hasMany(Subcategory::class);
    }
}
