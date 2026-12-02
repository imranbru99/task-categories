<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaggedTask extends Model
{
    protected $table = 'tagged_tasks';

    protected $fillable = ['task', 'category', 'color_word', 'default_cat', 'rule'];

    protected $casts = ['default_cat' => 'boolean'];
}
