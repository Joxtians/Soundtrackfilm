<?php

namespace App\Database\Seeds;

class ScrapeLogSeeder extends BaseSoundtrackSeeder
{
    public function run()
    {
        $daftarKolom = [
            'log_id',
            'source_name',
            'target_category',
            'records_fetched',
            'status',
            'notes',
            'scraped_at',
        ];

        $this->imporDariGzipJson('scrape_logs.json.gz', 'scrape_logs', $daftarKolom, 'log_id');
        $this->sinkronkanSequence('scrape_logs', 'log_id', 'scrape_logs_log_id_seq');
    }
}
