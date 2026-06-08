<?php

namespace App\Console\Commands;

use App\Services\WooCommerce\WooCommerceImporter;
use Illuminate\Console\Command;
use Throwable;

class WooCommerceImportCommand extends Command
{
    protected $signature = 'woocommerce:import {--quiet-progress : Hide per-stage progress messages}';

    protected $description = 'Import the legacy WordPress/WooCommerce catalog, customers, historical orders, images, and redirects.';

    public function handle(WooCommerceImporter $importer): int
    {
        $this->info('Starting WooCommerce import...');

        try {
            $batch = $importer->import(function (string $message): void {
                if (! $this->option('quiet-progress')) {
                    $this->line($message);
                }
            });
        } catch (Throwable $exception) {
            $this->error('WooCommerce import failed: '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info("WooCommerce import completed. Batch #{$batch->id}");
        $this->line('Report: '.base_path('IMPORT_COMPARISON_REPORT.md'));
        $this->line("Error CSV: ".base_path("IMPORT_ERRORS_BATCH_{$batch->id}.csv"));

        return self::SUCCESS;
    }
}
