<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Console\Command;

class SalesSummaryCommand extends Command
{
    protected $signature = 'byphone:sales-summary {--days=7 : Rentang hari terakhir yang dihitung}';

    protected $description = 'Menampilkan ringkasan jumlah order dan total pendapatan dalam N hari terakhir';

    public function handle(): int
    {
        $days = (int) $this->option('days');

        if ($days < 1) {
            $this->error('Nilai opsi --days harus lebih besar dari 0.');

            return self::FAILURE;
        }

        $since = now()->subDays($days);

        $orders = Order::query()
            ->where('created_at', '>=', $since)
            ->get();

        if ($orders->isEmpty()) {
            $this->info("Tidak ada transaksi pada {$days} hari terakhir.");

            return self::SUCCESS;
        }

        $totalOrders = $orders->count();
        $validOrders = $orders->where('status', '!=', Order::STATUS_CANCELLED);
        $totalRevenue = (int) $validOrders->sum('total_price');

        $this->info("Ringkasan Penjualan BY Phone ({$days} hari terakhir, sejak {$since->format('d M Y')}):");

        $statusRows = [];
        foreach (Order::STATUSES as $key => $label) {
            $subset = $orders->where('status', $key);
            $statusRows[] = [
                $label,
                $subset->count(),
                Product::formatRupiah((int) $subset->sum('total_price')),
            ];
        }

        $this->table(['Status Pesanan', 'Jumlah Order', 'Nilai Transaksi'], $statusRows);

        $this->info("Total Semua Order : {$totalOrders}");
        $this->info('Total Pendapatan  : '.Product::formatRupiah($totalRevenue).' (tidak termasuk pesanan dibatalkan)');

        return self::SUCCESS;
    }
}
