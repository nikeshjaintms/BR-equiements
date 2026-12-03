<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ZipArchive;

class BackupDatabaseAndData extends Command
{
    protected $signature = 'backup:run';

    protected $description = 'Backup MySQL database and uploaded data folders to storage/app/backups';

    public function handle(): int
    {
        $backupDir = storage_path('app/backups');
        if (!file_exists($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $timestamp = now()->format('Y-m-d_H-i-s');

        // 1. Database Backup
        $db = config('database.connections.mysql');
        $sqlFile = $backupDir . DIRECTORY_SEPARATOR . "db_{$timestamp}.sql";

        $host = escapeshellarg($db['host'] ?? '127.0.0.1');
        $port = escapeshellarg((string) ($db['port'] ?? '3306'));
        $user = escapeshellarg($db['username'] ?? 'root');
        $pass = $db['password'] ?? '';
        $database = escapeshellarg($db['database'] ?? '');

        $passPart = $pass !== '' ? '--password=' . escapeshellarg($pass) : '';
        $cmd = "mysqldump --host={$host} --port={$port} --user={$user} {$passPart} {$database} > " . escapeshellarg($sqlFile) . " 2>&1";

        exec($cmd, $output, $returnVar);
        if ($returnVar === 0 && file_exists($sqlFile) && filesize($sqlFile) > 0) {
            $this->info("Database backed up: {$sqlFile}");
        } else {
            $this->warn('Database backup skipped or failed (check mysqldump availability).');
        }

        // 2. Uploaded Data Backup (Zip)
        $zipFile = $backupDir . DIRECTORY_SEPARATOR . "data_{$timestamp}.zip";
        $folders = [
            'popup' => public_path('popup'),
            'gallery' => public_path('gallery'),
            'mail_merge_images' => public_path('mail_merge_images'),
            'storage_public' => storage_path('app/public'),
        ];

        $zip = new ZipArchive();
        if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            foreach ($folders as $prefix => $path) {
                if (!is_dir($path)) {
                    continue;
                }
                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS),
                    RecursiveIteratorIterator::LEAVES_ONLY
                );
                foreach ($files as $file) {
                    if (!$file->isDir()) {
                        $filePath = $file->getRealPath();
                        $relativePath = $prefix . '/' . substr($filePath, strlen($path) + 1);
                        $zip->addFile($filePath, str_replace('\\', '/', $relativePath));
                    }
                }
            }
            $zip->close();
            $this->info("Data backed up: {$zipFile}");
        }

        // 3. Prune backups older than 7 days
        $cutoff = now()->subDays(7)->getTimestamp();
        foreach (glob($backupDir . DIRECTORY_SEPARATOR . '*') as $file) {
            if (is_file($file) && filemtime($file) < $cutoff) {
                @unlink($file);
            }
        }

        return self::SUCCESS;
    }
}
