<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;

class CreateDeploymentZip extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'deploy:create-zip';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a deployment-ready ZIP file with all necessary files including vendor';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating deployment ZIP file...');

        $basePath = base_path();
        $zipName = 'akasha-crm-deployment-' . date('Y-m-d-His') . '.zip';
        $zipPath = $basePath . '/' . $zipName;

        // Check if ZipArchive is available
        if (!class_exists('ZipArchive')) {
            $this->error('ZipArchive class not found. Please enable php_zip extension.');
            $this->info('Alternative: Use PowerShell script (create-deployment-zip.ps1)');
            return 1;
        }

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== TRUE) {
            $this->error("Cannot create ZIP file: {$zipPath}");
            return 1;
        }

        // Directories to include
        $directoriesToInclude = [
            'app',
            'bootstrap',
            'config',
            'database',
            'public',
            'resources',
            'routes',
            'storage',
            'vendor',
        ];

        // Files to include (root level)
        $filesToInclude = [
            'artisan',
            'composer.json',
            'composer.lock',
            '.env.example',
        ];

        // Exclude patterns
        $excludePatterns = [
            '.git',
            '.gitignore',
            '.gitattributes',
            'node_modules',
            '.idea',
            '.vscode',
            'tests',
            'phpunit.xml',
            'bootstrap/cache/*.php',
            'storage/app/*',
            'storage/framework/cache/*',
            'storage/framework/sessions/*',
            'storage/framework/views/*',
            'storage/logs/*.log',
            'create-deployment-zip.php',
            'create-deployment-zip.ps1',
            'install.php',
            '*.zip',
            '.DS_Store',
            'Thumbs.db',
        ];

        $this->info('Adding directories...');
        foreach ($directoriesToInclude as $dir) {
            $fullPath = $basePath . '/' . $dir;
            if (is_dir($fullPath)) {
                $this->addDirectoryToZip($zip, $fullPath, $basePath, $excludePatterns);
                $this->line("  ✓ {$dir}");
            }
        }

        $this->info('Adding root files...');
        foreach ($filesToInclude as $file) {
            $fullPath = $basePath . '/' . $file;
            if (file_exists($fullPath)) {
                $zip->addFile($fullPath, $file);
                $this->line("  ✓ {$file}");
            }
        }

        // Ensure storage structure exists
        $this->info('Creating storage structure...');
        $storageDirs = [
            'storage/app/public',
            'storage/framework/cache',
            'storage/framework/sessions',
            'storage/framework/views',
            'storage/logs',
        ];

        foreach ($storageDirs as $dir) {
            $zip->addEmptyDir($dir);
            $gitkeep = $basePath . '/' . $dir . '/.gitkeep';
            if (file_exists($gitkeep)) {
                $zip->addFile($gitkeep, $dir . '/.gitkeep');
            } else {
                // Create .gitkeep content
                $zip->addFromString($dir . '/.gitkeep', '');
            }
        }

        $zip->addEmptyDir('bootstrap/cache');

        $zip->close();

        $fileSize = filesize($zipPath);
        $fileSizeMB = round($fileSize / 1024 / 1024, 2);

        $this->newLine();
        $this->info('========================================');
        $this->info('Deployment ZIP created successfully!');
        $this->info('========================================');
        $this->line("File: {$zipName}");
        $this->line("Size: {$fileSizeMB} MB");
        $this->line("Location: {$zipPath}");
        $this->newLine();
        $this->info('Next steps:');
        $this->line('1. Upload this ZIP file to your server');
        $this->line('2. Extract it to your web root directory');
        $this->line('3. Set proper permissions:');
        $this->line('   chmod -R 755 storage bootstrap/cache');
        $this->line('4. Visit https://yourdomain.com/install');
        $this->line('5. Follow the installation wizard');

        return 0;
    }

    /**
     * Add directory to ZIP
     */
    protected function addDirectoryToZip($zip, $dir, $basePath, $excludePatterns)
    {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = str_replace($basePath . DIRECTORY_SEPARATOR, '', $filePath);
                $relativePath = str_replace('\\', '/', $relativePath);

                // Skip if should be excluded
                if ($this->shouldExclude($relativePath, $excludePatterns)) {
                    continue;
                }

                // Skip empty files (except .gitkeep)
                if (filesize($filePath) === 0 && basename($filePath) !== '.gitkeep') {
                    continue;
                }

                $zip->addFile($filePath, $relativePath);
            }
        }
    }

    /**
     * Check if path should be excluded
     */
    protected function shouldExclude($path, $excludePatterns)
    {
        $path = str_replace('\\', '/', $path);

        foreach ($excludePatterns as $pattern) {
            $pattern = str_replace('\\', '/', $pattern);
            $pattern = preg_quote($pattern, '/');
            $pattern = str_replace('\*', '.*', $pattern);

            if (preg_match('/' . $pattern . '/i', $path)) {
                return true;
            }

            $basename = basename($path);
            if (fnmatch($pattern, $basename)) {
                return true;
            }
        }

        return false;
    }
}
