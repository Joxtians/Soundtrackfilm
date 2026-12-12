<?php

namespace App\Models;

use CodeIgniter\Model;

class TrackCreditModel extends Model
{
    protected $table            = 'track_credits';
    protected $primaryKey       = 'credit_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'track_id',
        'artist_id',
        'credit_role',
    ];
    protected $useTimestamps = false;
}
