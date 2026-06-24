<?php

namespace App\Console\Commands;

use App\Models\Borrowing;
use Illuminate\Console\Command;

class CheckOverdueBorrowings extends Command
{
    protected $signature = 'library:check-overdue';
    protected $description = 'Tandai peminjaman yang sudah melewati jatuh tempo sebagai overdue';

    public function handle(): int
    {
        $updated = Borrowing::where('status', 'borrowed')
            ->where('due_date', '<', today())
            ->update(['status' => 'overdue']);

        $this->info("Selesai: {$updated} peminjaman ditandai overdue.");
        return Command::SUCCESS;
    }
}
