<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class OptimizeImages extends Command
{
    /**
     * The console command description.
     *
     * @var string
     */
    protected $signature = 'app:optimize-images {--width=1200 : Target maximum width} {--quality=80 : WebP quality (1-100)}';

    protected $description = 'Optimize all existing images in storage/app/public/images/lapangans using native PHP GD';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $targetWidth = (int) $this->option('width');
        $quality = (int) $this->option('quality');
        
        $directory = storage_path('app/public/images/lapangans');
        
        if (!is_dir($directory)) {
            $this->error("Directory not found: $directory");
            return;
        }

        $files = glob($directory . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
        
        if (empty($files)) {
            $this->info("No images found to optimize.");
            return;
        }

        $this->info("Found " . count($files) . " images. Starting optimization...");
        $bar = $this->output->createProgressBar(count($files));
        $bar->start();

        foreach ($files as $filePath) {
            $this->optimizeImage($filePath, $targetWidth, $quality);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Optimization complete!");
    }

    private function optimizeImage($filePath, $maxWidth, $quality)
    {
        try {
            $info = getimagesize($filePath);
            if (!$info) return;

            $mime = $info['mime'];
            $width = $info[0];
            $height = $info[1];

            // Load source image
            $src = match($mime) {
                'image/jpeg' => imagecreatefromjpeg($filePath),
                'image/png' => imagecreatefrompng($filePath),
                'image/webp' => imagecreatefromwebp($filePath),
                default => null,
            };

            if (!$src) return;

            // Calculate new dimensions
            $newWidth = $width;
            $newHeight = $height;

            if ($width > $maxWidth) {
                $newWidth = $maxWidth;
                $newHeight = (int) ($height * ($maxWidth / $width));
            }

            // Create canvas
            $dst = imagecreatetruecolor($newWidth, $newHeight);

            // Handle transparency for PNG
            if ($mime == 'image/png') {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
                imagefilledrectangle($dst, 0, 0, $newWidth, $newHeight, $transparent);
            }

            // Resize
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            // Prepare WebP path
            $pathInfo = pathinfo($filePath);
            $webpPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.webp';

            // Save as WebP
            imagewebp($dst, $webpPath, $quality);

            // Clean up resources
            imagedestroy($src);
            imagedestroy($dst);

            // If it was already a webp and we optimized it, keep the same name
            // If it was jpg/png, we could delete the old one or leave it (we'll leave it for safety for now, or update DB)
            // But usually in Laravel, we just want to replace it if possible.
            // For now, let's just make sure we have the webp version.
            
        } catch (\Exception $e) {
            $this->error("\nFailed to optimize " . basename($filePath) . ": " . $e->getMessage());
        }
    }
}
