<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PlayHiddenItem extends Command
{
    protected $signature = 'game:hidden-item';
    protected $description = 'Find probable hidden items in a grid';

    public function handle()
    {
        $grid = [
            str_split('########'),
            str_split('#......#'),
            str_split('#.###..#'),
            str_split('#...#.##'),
            str_split('#X#....#'),
            str_split('########'),
        ];

        $startX = 1; 
        $startY = 4;
        $probablePoints = [];

        $batasBawah = count($grid);
        $batasKanan = count($grid[0]);

        for ($langkahAtas = 1; $langkahAtas < $startY; $langkahAtas++) {
            if (!$this->ruteAman($grid, $startX, $startY, 'atas', $langkahAtas)) {
                continue;
            }
            
            $posisiAtasX = $startX;
            $posisiAtasY = $startY - $langkahAtas;

            for ($langkahKanan = 1; $langkahKanan < $batasKanan; $langkahKanan++) {
                if (!$this->ruteAman($grid, $posisiAtasX, $posisiAtasY, 'kanan', $langkahKanan)) {
                    continue; 
                }

                $posisiKananX = $posisiAtasX + $langkahKanan;
                $posisiKananY = $posisiAtasY;

                for ($langkahBawah = 1; $langkahBawah < $batasBawah; $langkahBawah++) {
                    if (!$this->ruteAman($grid, $posisiKananX, $posisiKananY, 'bawah', $langkahBawah)) {
                        continue;
                    }

                    $posisiAkhirX = $posisiKananX;
                    $posisiAkhirY = $posisiKananY + $langkahBawah;

                    $probablePoints[] = [
                        'x' => $posisiAkhirX, 
                        'y' => $posisiAkhirY
                    ];
                }
            }
        }

        $this->info("Kemungkinan Titik Koordinat Barang (x, y):");
        foreach ($probablePoints as $titik) {
            $this->line("- ({$titik['x']}, {$titik['y']})");
            $grid[$titik['y']][$titik['x']] = '$';
        }

        $this->newLine();
        $this->info("Visualisasi Grid (Poin Bonus):");
        foreach ($grid as $baris) {
            $this->line(implode('', $baris));
        }
    }

    private function ruteAman($grid, $posisiAwalX, $posisiAwalY, $arah, $jumlahLangkah) 
    {
        $x = $posisiAwalX;
        $y = $posisiAwalY;

        for ($i = 0; $i < $jumlahLangkah; $i++) {
            if ($arah === 'atas') $y--;
            if ($arah === 'bawah') $y++;
            if ($arah === 'kanan') $x++;

            if (!isset($grid[$y][$x]) || $grid[$y][$x] === '#') {
                return false; 
            }
        }

        return true;
    }
}