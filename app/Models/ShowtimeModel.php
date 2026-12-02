<?php

namespace App\Models;

use CodeIgniter\Model;

class ShowtimeModel extends Model
{
    protected $DBGroup          = 'bioskop';
    protected $table            = 'showtimes';
    protected $primaryKey       = 'showtime_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'showtime_id',
        'movie_id',
        'studio_id',
        'show_date',
        'start_time',
        'ticket_price',
    ];
    protected $useTimestamps = false;

    /**
     * Mengambil jadwal penayangan lengkap dengan informasi studio dan film
     *
     * @return array
     */
    public function getDetailedShowtimes(): array
    {
        $builder = $this->builder();
        $builder->select('showtimes.*, m.title as movie_title, m.age_rating, st.cinema_name, st.studio_name, st.studio_type, st.capacity');
        $builder->join('movies m', 'm.id = showtimes.movie_id');
        $builder->join('studios st', 'st.studio_id = showtimes.studio_id');
        $builder->orderBy('showtimes.show_date', 'ASC');
        $builder->orderBy('showtimes.start_time', 'ASC');

        return $builder->get()->getResultArray();
    }
}
