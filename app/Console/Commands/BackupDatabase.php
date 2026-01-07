<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;

class BackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:backup {--path= : Path to store the SQL dump}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dump the MySQL database to storage/backups using mysqldump';

    public function handle(): int
    {
        $db = env('DB_DATABASE');
        $host = env('DB_HOST', '127.0.0.1');
        $port = env('DB_PORT', '3306');
        $user = env('DB_USERNAME');
        $pass = env('DB_PASSWORD');

        $path = $this->option('path') ?? storage_path('backups');
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }

        $file = $path . DIRECTORY_SEPARATOR . $db . '_' . date('Ymd_His') . '.sql';

        // build command (assumes mysqldump is in PATH)
        $cmd = sprintf('mysqldump --host=%s --port=%s --user=%s --password=%s %s > "%s"',
            escapeshellarg($host), escapeshellarg($port), escapeshellarg($user), escapeshellarg($pass), escapeshellarg($db), $file
        );

        $this->info('Running backup...');
        exec($cmd, $output, $ret);

        if ($ret !== 0) {
            $this->error('Backup failed. Ensure mysqldump is available and credentials are correct.');
            return 1;
        }

        $this->info('Backup saved to: ' . $file);
        return 0;
    }
}
