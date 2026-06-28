<?php
declare(strict_types=1);

namespace App\Console\Commands;

use App\Http\Controllers\BackupController;
use Illuminate\Console\Command;

class CreateBackupCommand extends Command
{
    protected $signature   = 'backup:run';
    protected $description = 'Create a database backup and prune old ones';

    public function handle(BackupController $controller): int
    {
        $this->info('Creating database backup…');
        $controller->runBackup();
        $this->info('Backup created successfully.');
        return 0;
    }
}
