<?php

namespace App\Console\Commands;

use App\Models\Airport;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SyncAirportsCommand extends Command
{
    protected $signature = 'fbo:sync-airports';
    protected $description = 'Sync airports from OurAirports CSV data';

    public function handle(): int
    {
        $this->info('Fetching airport data...');

        $csvUrl = 'https://ourairports.com/data/airports.csv';
        $response = Http::withoutVerifying()->get($csvUrl);;

        if (!$response->ok()) {
            $this->error('Failed to download airports.csv');
            return 1;
        }

        $lines = explode("\n", $response->body());
        $header = str_getcsv(array_shift($lines));
        $count = 0;

        foreach ($lines as $line) {
            $values = str_getcsv($line);

            if (count($values) !== count($header)) {
                // Optional: log, skip, or dump the row
                continue;
            }

            $data = array_combine($header, $values);

            if (!$data || ($data['iso_country'] ?? '') !== 'US' || ($data['type'] ?? '') === 'closed') {
                continue;
            }

            Airport::updateOrCreate(
                ['icao_code' => $data['ident']],
                [
                    'faa_code'     => $data['local_code'] ?? null,
                    'name'         => $data['name'] ?? 'Unknown',
                    'city'         => $data['municipality'] ?? null,
                    'state' => preg_match('/^US-[A-Z]{2}$/', $data['iso_region'] ?? '') 
                        ? substr($data['iso_region'], 3) 
                        : null,
                    'latitude'     => is_numeric($data['latitude_deg'] ?? null) ? (float) $data['latitude_deg'] : null,
                    'longitude'    => is_numeric($data['longitude_deg'] ?? null) ? (float) $data['longitude_deg'] : null,
                    'elevation_ft' => is_numeric($data['elevation_ft'] ?? null) ? (int) $data['elevation_ft'] : null,
                    'towered' => in_array($data['type'], ['medium_airport', 'large_airport']),
                    'public_use'   => in_array($data['type'], ['large_airport', 'medium_airport', 'small_airport']),
                ]
            );

            $count++;
        }

        $this->info("Imported or updated {$count} US airports.");
        return 0;
    }
}