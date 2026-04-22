<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AssetMode extends Command
{
    protected $signature = 'asset:mode {mode : online or offline}';
    protected $description = 'Switch asset loading mode (online/offline)';

    public function handle(): int
    {
        $mode = $this->argument('mode');

        if (!in_array($mode, ['online', 'offline'])) {
            $this->error('Mode must be either "online" or "offline"');
            return self::FAILURE;
        }

        $envPath = base_path('.env');
        $envContent = file_get_contents($envPath);

        if (preg_match('/^ASSET_MODE=.*$/m', $envContent)) {
            $envContent = preg_replace('/^ASSET_MODE=.*$/m', "ASSET_MODE={$mode}", $envContent);
        } else {
            $envContent .= "\nASSET_MODE={$mode}";
        }

        file_put_contents($envPath, $envContent);

        $this->info("Asset mode switched to: {$mode}");
        $this->info('Current assets:');

        if ($mode === 'offline') {
            $this->line('  - Chart.js: public/build/assets/chart.umd.min.js');
            $this->line('  - Alpine.js: public/build/assets/alpinejs.min.js');
            $this->line('  - Tailwind CSS: CDN (requires build)');
            $this->line('  - Fonts: CDN (requires download)');
            $this->line('');
            $this->warn('Run "npm run build:offline" to build all assets locally.');
        } else {
            $this->line('  - All assets loaded from CDN');
        }

        return self::SUCCESS;
    }
}
