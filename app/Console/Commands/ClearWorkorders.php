<?php

namespace App\Console\Commands;

use App\Models\Workorder;
use App\Models\WorkorderItem;
use App\Models\WarehouseTransfer;
use App\Models\WarehouseTransferItem;
use App\Models\Release;
use App\Models\Result;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ClearWorkorders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'workorder:clear {--force : Skip confirmation}';

    /**
     * The command description.
     *
     * @var string
     */
    protected $description = 'Hapus semua workorder dan data relatednya';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('force') && !$this->confirm('Apakah Anda yakin ingin menghapus SEMUA workorder dan data relatednya? Ini tidak dapat dibatalkan!')) {
            $this->info('Dibatalkan.');
            return;
        }

        try {
            // Disable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            // Count before deletion
            $workorderCount = Workorder::count();
            $itemCount = WorkorderItem::count();
            $transferCount = WarehouseTransfer::count();
            $transferItemCount = WarehouseTransferItem::count();
            $releaseCount = Release::count();
            $resultCount = Result::count();

            // Delete in order of dependencies
            WarehouseTransferItem::truncate();
            WarehouseTransfer::truncate();
            WorkorderItem::truncate();
            Release::truncate();
            Result::truncate();
            Workorder::truncate();

            // Enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1');

            $this->info('✓ Data berhasil dihapus:');
            $this->line("  - Workorders: $workorderCount");
            $this->line("  - Workorder Items: $itemCount");
            $this->line("  - Warehouse Transfers: $transferCount");
            $this->line("  - Transfer Items: $transferItemCount");
            $this->line("  - Releases: $releaseCount");
            $this->line("  - Results: $resultCount");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('❌ Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
