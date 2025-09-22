<?php

namespace Tests\Feature;

use Tests\TestCase;

class EnvironmentTest extends TestCase
{
    public function test_environment_variables()
    {
        // Expected values from .env.testing
        $expectedValues = [
            'APP_NAME' => 'DevZone',
            'DB_HOST' => 'db-tcc-cola-tests',
            'DB_DATABASE' => 'tccdb',
            'APP_URL' => 'localhost:9000'
        ];
        
        $actualValues = [
            'APP_NAME' => env('APP_NAME'),
            'DB_HOST' => env('DB_HOST'),
            'DB_DATABASE' => env('DB_DATABASE'),
            'APP_URL' => env('APP_URL')
        ];
        
        dump('Expected (from .env.testing):', $expectedValues);
        dump('Actual (currently loaded):', $actualValues);
        dump('Values match .env.testing?', $expectedValues === $actualValues);
        
        // If they don't match, it's likely using .env instead
        if ($expectedValues !== $actualValues) {
            dump('⚠️  Likely using .env instead of .env.testing');
        } else {
            dump('✅  Using .env.testing correctly');
        }
    }
}