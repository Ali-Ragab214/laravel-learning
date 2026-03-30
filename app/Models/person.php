<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class person extends Model
{
    use HasFactory;
    protected $table = 'people';
    protected $primaryKey = 'person_id';
  //fillable properties
    protected $fillable = [
        'name',
        'age',
        'salary',
        'adress',
        'email',
        'password'
    ];}
