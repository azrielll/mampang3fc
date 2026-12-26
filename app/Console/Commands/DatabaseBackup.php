<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

#[Signature('db:backup')]
#[Description('Backup database to storage/backups')]
class DatabaseBackup extends Command
{
    public function handle()
    {
        $this->info('Starting database backup...');
        
        $database = config('database.default');
        $connection = config("database.connections.{$database}");
        
        $backupPath = storage_path('app/backups');
        
        if (!file_exists($backupPath)) {
            mkdir($backupPath, 0755, true);
        }
        
        $filename = 'backup_' . date('Y-m-d_His') . '.sql';
        $fullPath = $backupPath . '/' . $filename;
        
        if ($connection['driver'] === 'mysql') {
            $command = sprintf(
                'mysqldump --user=%s --password=%s --host=%s --port=%s %s > %s',
                escapeshellarg($connection['username']),
                escapeshellarg($connection['password']),
                escapeshellarg($connection['host']),
                escapeshellarg($connection['port']),
                escapeshellarg($connection['database']),
                escapeshellarg($fullPath)
            );
            
            exec($command, $output, $returnVar);
            
            if ($returnVar === 0 && file_exists($fullPath)) {
                $size = round(filesize($fullPath) / 1024 / 1024, 2);
                $this->info("✓ Database backup berhasil!");
                $this->info("  File: {$filename}");
                $this->info("  Size: {$size} MB");
                $this->info("  Path: {$fullPath}");
                
                $this->cleanOldBackups($backupPath);
                
                return Command::SUCCESS;
            } else {
                $this->error('✗ Database backup gagal!');
                return Command::FAILURE;
            }
        } elseif ($connection['driver'] === 'sqlite') {
            $dbPath = $connection['database'];
            
            if (copy($dbPath, $fullPath)) {
                $size = round(filesize($fullPath) / 1024 / 1024, 2);
                $this->info("✓ Database backup berhasil!");
                $this->info("  File: {$filename}");
                $this->info("  Size: {$size} MB");
                $this->info("  Path: {$fullPath}");
                
                $this->cleanOldBackups($backupPath);
                
                return Command::SUCCESS;
            } else {
                $this->error('✗ Database backup gagal!');
                return Command::FAILURE;
            }
        } else {
            $this->error("Database driver '{$connection['driver']}' tidak didukung.");
            return Command::FAILURE;
        }
    }
    
    protected function cleanOldBackups(string $backupPath): void
    {
        $files = glob($backupPath . '/backup_*.sql');
        
        if (count($files) > 7) {
            usort($files, function($a, $b) {
                return filemtime($a) - filemtime($b);
            });
            
            $filesToDelete = array_slice($files, 0, count($files) - 7);
            
            foreach ($filesToDelete as $file) {
                unlink($file);
                $this->info("  Deleted old backup: " . basename($file));
            }
        }
    }
}
