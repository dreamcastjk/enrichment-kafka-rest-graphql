<?php

declare(strict_types=1);

namespace App\Console\Commands\Custom;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Attributes\Description;

#[Signature('make:integration-test {name}')]
#[Description('Create a new integration test in the tests/Integration folder')]
class MakeIntegrationTest extends Command
{
    public function handle(): void
    {
        $name = $this->argument(key: 'name');

        Artisan::call(command: 'make:test', parameters: ['name' => "../Integration/$name"]);

        $this->info("Integration test [tests/Integration/{$name}.php] created successfully.");

        $this->comment("Note: Remember to update the namespace inside the file to 'Tests\Integration' if necessary.");
    }
}
