<?php

namespace App\Console\Commands;

use App\Services\ThemeService;
use Illuminate\Console\Command;

class GenerateThemeCss extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'themes:generate-css 
                            {--dry-run : Show the generated CSS without writing to file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate themes.css from config/themes.php';

    /**
     * Execute the console command.
     */
    public function handle(ThemeService $themeService): int
    {
        $css = $themeService->generateCss();
        $outputPath = resource_path('css/themes.css');

        if ($this->option('dry-run')) {
            $this->info('Generated CSS (dry run):');
            $this->line($css);
            return Command::SUCCESS;
        }

        file_put_contents($outputPath, $css);

        $themeCount = count(config('themes.themes', []));
        $this->info("✓ Generated themes.css with {$themeCount} themes");
        $this->line("  → {$outputPath}");

        return Command::SUCCESS;
    }
}
