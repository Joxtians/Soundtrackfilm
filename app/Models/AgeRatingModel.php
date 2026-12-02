<?php

namespace App\Models;

use CodeIgniter\Model;

class AgeRatingModel extends Model
{
    protected $DBGroup          = 'anitrack';
    protected $table            = 'age_rating';
    protected $primaryKey       = 'rating_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['rating_code', 'description'];
    protected $useTimestamps    = false;
}
