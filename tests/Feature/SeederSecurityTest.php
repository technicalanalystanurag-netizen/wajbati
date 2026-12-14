<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\MealSeeder;
use Illuminate\Support\Facades\App;

test('meal seeder does not create users when run alone', function () {
    $initialUserCount = User::count();

    $seeder = new MealSeeder;
    $seeder->run();

    expect(User::count())->toBe($initialUserCount);
});

test('database seeder in production never creates demo users', function () {
    App::detectEnvironment(fn () => 'production');

    $originalAdminEmail = $_ENV['ADMIN_EMAIL'] ?? null;
    $originalAdminPassword = $_ENV['ADMIN_PASSWORD'] ?? null;

    // env() reads $_SERVER first, so putenv() alone is not enough to override .env.
    foreach (['ADMIN_EMAIL' => 'prod-admin@wajbati.com', 'ADMIN_PASSWORD' => 'SuperSecretProdPassword123!'] as $key => $value) {
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }

    $seeder = new DatabaseSeeder;
    $seeder->run();

    // Verify only the specified admin was created and no demo chef exists
    expect(User::where('email', 'chef@gmail.com')->exists())->toBeFalse()
        ->and(User::where('email', 'chef@example.com')->exists())->toBeFalse()
        ->and(User::where('email', 'prod-admin@wajbati.com')->exists())->toBeTrue()
        ->and(User::where('role', 'chef')->count())->toBe(0);

    // Reset environment
    foreach (['ADMIN_EMAIL' => $originalAdminEmail, 'ADMIN_PASSWORD' => $originalAdminPassword] as $key => $value) {
        if ($value === null) {
            putenv($key);
            unset($_ENV[$key], $_SERVER[$key]);

            continue;
        }
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }

    App::detectEnvironment(fn () => 'testing');
});
