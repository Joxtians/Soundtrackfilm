<?php

namespace App\Models;

use CodeIgniter\Model;

class GenreModel extends Model
{
    protected $DBGroup          = 'anitrack';
    protected $table            = 'genre';
    protected $primaryKey       = 'genre_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['genre_name'];
    protected $useTimestamps    = false;
}
