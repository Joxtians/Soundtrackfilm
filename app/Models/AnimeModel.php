<?php

namespace App\Models;

use CodeIgniter\Model;

class AnimeModel extends Model
{
    protected $DBGroup          = 'anitrack';
    protected $table            = 'anime';
    protected $primaryKey       = 'anime_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'title',
        'title_english',
        'title_japanese',
        'image_url',
        'type_id',
        'source',
        'episodes',
        'status',
        'aired_from',
        'aired_to',
        'duration_min',
        'rating_id',
        'score',
        'scored_by',
        'score_rank',
        'popularity',
        'members',
        'favorites',
        'background',
        'premiered_season',
        'premiered_year',
        'broadcast',
    ];
    protected $useTimestamps = false;

    /**
     * Mengambil daftar film anime layar lebar (type_id = 2) dengan informasi rating usia
     *
     * @param int $limit
     * @param float|null $minScore
     * @return array
     */
    public function getMovies(int $limit = 20, ?float $minScore = null): array
    {
        $builder = $this->builder();
        $builder->select('anime.anime_id, anime.title, anime.title_english, anime.image_url, anime.score, anime.popularity, anime.members, anime.duration_min, ar.rating_code, ar.description as rating_desc');
        $builder->join('age_rating ar', 'ar.rating_id = anime.rating_id', 'left');
        $builder->where('anime.type_id', 2); // 2 = Movie

        if ($minScore !== null) {
            $builder->where('anime.score >=', $minScore);
        }

        $builder->orderBy('anime.score', 'DESC');
        $builder->limit($limit);

        return $builder->get()->getResultArray();
    }

    /**
     * Mengambil detail anime lengkap beserta genre dan rating umur
     *
     * @param int $animeId
     * @return array|null
     */
    public function getAnimeDetail(int $animeId): ?array
    {
        $builder = $this->builder();
        $builder->select('anime.*, ar.rating_code, ar.description as rating_desc, mt.type_name');
        $builder->join('age_rating ar', 'ar.rating_id = anime.rating_id', 'left');
        $builder->join('media_type mt', 'mt.type_id = anime.type_id', 'left');
        $builder->where('anime.anime_id', $animeId);

        $anime = $builder->get()->getRowArray();
        if (! $anime) {
            return null;
        }

        // Ambil genre anime
        $genreBuilder = $this->db->table('anime_genre ag');
        $genreBuilder->select('g.genre_id, g.genre_name');
        $genreBuilder->join('genre g', 'g.genre_id = ag.genre_id');
        $genreBuilder->where('ag.anime_id', $animeId);
        $anime['genres'] = $genreBuilder->get()->getResultArray();

        return $anime;
    }
}
