<?php

namespace App\Models;

use CodeIgniter\Model;

class MovieModel extends Model
{
    protected $DBGroup          = 'bioskop';
    protected $table            = 'movies';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id',
        'title',
        'original_title',
        'release_date',
        'original_language',
        'duration_minutes',
        'age_rating',
        'vote_average',
        'vote_count',
        'popularity',
        'poster_path',
        'backdrop_path',
        'overview',
    ];
    protected $useTimestamps = false;
}
