<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Pool;

class TestFlashSale extends Command
{
    protected $signature = 'test:flash-sale';
    protected $description = 'Functional test for race condition during flash sale';

    public function handle()
    {
        
        $product = Product::updateOrCreate(
            ['id' => 1],
            ['name' => 'Flash Sale Item', 'price' => 50000, 'stock' => 5]
        );

        $this->info("Stok Awal: {$product->stock}");
        $this->info("Menembakkan 10 request secara bersamaan...");

       
        $responses = Http::pool(fn (Pool $pool) => collect(range(1, 10))->map(fn () => 
            $pool->post(url('/api/checkout'), [
                'product_id' => 1, 
                'quantity' => 1
            ])
        ));

      
        $success = collect($responses)->filter->successful()->count();
        $failed = collect($responses)->filter->failed()->count();
        
        $this->info("Sukses: {$success} Order");
        $this->info("Gagal (Kehabisan Stok): {$failed} Order");
        $this->info("Stok Akhir: " . Product::find(1)->stock);
        
        
        if ($success === 5 && Product::find(1)->stock === 0) {
            $this->info("BERHASIL: Race condition dicegah. Tidak ada inventaris negatif.");
        } else {
            $this->error("GAGAL: Terjadi kebocoran stok.");
        }
    }
}