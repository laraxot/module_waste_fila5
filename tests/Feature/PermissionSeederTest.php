<?php

declare(strict_types=1);

use Modules\Waste\Database\Seeders\WastePermissionSeeder;
use Modules\Waste\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_match_all;

uses(TestCase::class);

/*
 * Ogni permesso controllato da una policy del modulo deve essere creato dal seeder (audit sicurezza M4):
 * altrimenti spatie lancia PermissionDoesNotExist e la pagina va in errore 500.
 */
test('the permission seeder covers every permission checked by the policies', function (): void {
    $checked = [];
    foreach (glob(dirname(__DIR__, 2).'/app/Models/Policies/*.php') as $file) {
        preg_match_all("/hasPermissionTo\\('([^']+)'\\)/", file_get_contents($file), $matches);
        $checked = [...$checked, ...$matches[1]];
    }

    Assert::assertNotEmpty($checked);
    Assert::assertSame([], array_values(array_diff(array_unique($checked), WastePermissionSeeder::names())));
});

test('the module database seeder calls the permission seeder', function (): void {
    $source = file_get_contents(dirname(__DIR__, 2).'/database/seeders/WasteDatabaseSeeder.php');

    Assert::assertStringContainsString('WastePermissionSeeder::class', $source);
});
