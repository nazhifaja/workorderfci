<?php

namespace App\Console\Commands;

use App\Models\History;
use Illuminate\Console\Command;

class ClearTransactionHistory extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'history:clear {--force : Skip confirmation}';

    /**
     * The command description.
     *
     * @var string
     */
    protected $description = 'Hapus semua data history transaksi';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('force') && !$this->confirm('Apakah Anda yakin ingin menghapus SEMUA data history? Ini tidak dapat dibatalkan!')) {
            $this->info('Dibatalkan.');
            return;
        }

        $count = History::count();
        History::truncate();

        $this->info("✓ Berhasil menghapus $count records dari tabel history");
    }
}
