<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class WilayahIndonesiaSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            'provinces' => ['id', 'name'],
            'regencies' => ['id', 'province_id', 'name'],
            'districts' => ['id', 'regency_id', 'name'],
            'villages' => ['id', 'district_id', 'name'],
        ];

        foreach ($tables as $table => $columns) {
            $this->importCsv($table, $columns);
        }

        $this->command->info(
            'Master Wilayah Indonesia berhasil diimpor.'
        );
    }

    private function importCsv(
        string $table,
        array $columns
    ): void {
        $path = database_path(
            "data/wilayah/{$table}.csv"
        );

        if (!is_file($path)) {
            throw new RuntimeException(
                "File tidak ditemukan: {$path}"
            );
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException(
                "Gagal membuka file: {$path}"
            );
        }

        try {
            $headerLine = fgets($handle);

            if ($headerLine === false) {
                throw new RuntimeException(
                    "File kosong: {$path}"
                );
            }

            // Deteksi CSV koma, titik koma, atau tab.
            $delimiters = [',', ';', "\t"];

            $delimiter = ',';
            $highestCount = -1;

            foreach ($delimiters as $candidate) {
                $count = count(
                    str_getcsv($headerLine, $candidate)
                );

                if ($count > $highestCount) {
                    $highestCount = $count;
                    $delimiter = $candidate;
                }
            }

            $header = str_getcsv(
                preg_replace('/^\xEF\xBB\xBF/', '', $headerLine),
                $delimiter
            );

            $header = array_map('trim', $header);

            if ($header !== $columns) {
                throw new RuntimeException(
                    "Kolom CSV {$table} tidak sesuai. " .
                    "Ditemukan: " . implode(', ', $header)
                );
            }

            $batch = [];
            $total = 0;
            $now = now();

            DB::beginTransaction();

            try {
                while (
                    ($data = fgetcsv(
                        $handle,
                        0,
                        $delimiter,
                        '"',
                        ''
                    )) !== false
                ) {
                    if ($data === [null]) {
                        continue;
                    }

                    if (count($data) !== count($columns)) {
                        throw new RuntimeException(
                            "Jumlah kolom tidak sesuai pada " .
                            "{$table}, baris " . ($total + 2)
                        );
                    }

                    $row = array_combine(
                        $columns,
                        array_map('trim', $data)
                    );

                    if ($row['id'] === '') {
                        throw new RuntimeException(
                            "ID kosong pada tabel {$table}"
                        );
                    }

                    $row['created_at'] = $now;
                    $row['updated_at'] = $now;

                    $batch[] = $row;
                    $total++;

                    if (count($batch) >= 500) {
                        DB::table($table)->upsert(
                            $batch,
                            ['id'],
                            array_merge(
                                array_diff($columns, ['id']),
                                ['updated_at']
                            )
                        );

                        $batch = [];
                    }
                }

                if (!empty($batch)) {
                    DB::table($table)->upsert(
                        $batch,
                        ['id'],
                        array_merge(
                            array_diff($columns, ['id']),
                            ['updated_at']
                        )
                    );
                }

                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();
                throw $e;
            }

            $this->command->info(
                "{$table}: {$total} baris diproses."
            );
        } finally {
            fclose($handle);
        }
    }
}