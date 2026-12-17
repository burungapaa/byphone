<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class StockReportCommand extends Command
{
    protected $signature = 'byphone:stock-report {--threshold=5 : Batas maksimal stok yang dianggap menipis}';

    protected $description = 'Menampilkan daftar produk BY Phone dengan stok menipis (< 5) dalam format tabel';

    public function handle(): int
    {
        $threshold = (int) $this->option('threshold');

        if ($threshold < 1) {
            $this->error('Nilai --threshold harus minimal 1.');

            return self::FAILURE;
        }

        $products = Product::query()
            ->with('category')
            ->where('stock', '<', $threshold)
            ->orderBy('stock', 'asc')
            ->get();

        if ($products->isEmpty()) {
            $this->info("Seluruh produk memiliki stok >= {$threshold} unit.");

            return self::SUCCESS;
        }

        $this->info("Laporan Produk Stok Menipis (< {$threshold} unit):");

        $rows = $products->map(fn (Product $product): array => [
            $product->id,
            $product->name,
            $product->category?->name ?? '-',
            $product->formattedPrice(),
            $product->stock,
            $product->is_active ? 'Aktif' : 'Nonaktif',
        ])->all();

        $this->table(
            ['ID', 'Nama Produk', 'Kategori', 'Harga', 'Stok', 'Status'],
            $rows
        );

        $this->info("Total ditemukan: {$products->count()} produk perlu restock.");

        return self::SUCCESS;
    }
}
