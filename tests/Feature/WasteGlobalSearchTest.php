<?php

declare(strict_types=1);

use Illuminate\Support\Str;
use Modules\Waste\Enums\FirStatusEnum;
use Modules\Waste\Filament\Resources\FirResource;
use Modules\Waste\Filament\Resources\OperatorResource;
use Modules\Waste\Filament\Resources\OperatorSiteResource;
use Modules\Waste\Filament\Resources\RegisterEntryResource;
use Modules\Waste\Models\Fir;
use Modules\Waste\Models\Operator;
use Modules\Waste\Models\OperatorSite;
use Modules\Waste\Models\RegisterEntry;
use Modules\Waste\Tests\TestCase;
use Modules\Xot\Tests\Support\GlobalSearchProbe;

uses(TestCase::class);

/*
 * Ricerca globale delle risorse Waste: formulari per numero e targhe, scritture per numero o FIR, soggetti per
 * ragione sociale e codici, unità locali per nome, numero RENTRI o soggetto.
 * Vedi Modules/Xot/docs/wiki/filament-panel-features.md (Ricerca globale).
 */

beforeEach(function (): void {
    app()->setLocale('it');
});

it('finds a FIR by number and by vehicle or trailer plate', function (): void {
    $suffix = Str::upper(Str::random(6));
    $fir = Fir::factory()->create([
        'number' => 'FIR-TEST-'.$suffix,
        'vehicle_plate' => 'AB'.$suffix,
        'trailer_plate' => 'RM'.$suffix,
    ]);
    Fir::factory()->create();

    foreach (['FIR-TEST-'.$suffix, 'AB'.$suffix, 'RM'.$suffix] as $term) {
        $results = GlobalSearchProbe::search(FirResource::class, 'waste::admin', $term);

        expect($results)->toHaveCount(1)
            ->and($results[0]->title)->toBe('FIR-TEST-'.$suffix)
            ->and($results[0]->url)->toContain('/firs/'.$fir->id)
            ->and($results[0]->details)->toMatchArray([
                'Produttore / detentore' => $fir->producer->business_name,
                'Codice EER' => $fir->ewcCode->display_code,
                'Stato' => FirStatusEnum::DRAFT->getLabel(),
            ]);
    }
});

it('finds a register entry by its FIR number and titles it with number and year', function (): void {
    $fir = Fir::factory()->create(['number' => 'FIR-REG-'.Str::upper(Str::random(6))]);
    $entry = RegisterEntry::factory()->create(['fir_id' => $fir->getKey(), 'number' => 424242, 'year' => 2026]);

    $results = GlobalSearchProbe::search(RegisterEntryResource::class, 'waste::admin', (string) $fir->number);

    expect($results)->toHaveCount(1)
        ->and($results[0]->title)->toBe('Scrittura n. 424242/2026')
        ->and($results[0]->url)->toContain('/register-entries/'.$entry->id)
        ->and($results[0]->details)->toHaveKeys(['Registro', 'Tipo', 'Codice EER']);
});

it('finds an operator by business name, fiscal code or VAT number', function (): void {
    $suffix = Str::upper(Str::random(8));
    $operator = Operator::factory()->create([
        'business_name' => 'Ricerca '.$suffix.' S.r.l.',
        'fiscal_code' => 'CF'.$suffix,
        'vat_number' => 'IT'.$suffix,
    ]);

    foreach (['Ricerca '.$suffix, 'CF'.$suffix, 'IT'.$suffix] as $term) {
        $results = GlobalSearchProbe::search(OperatorResource::class, 'waste::admin', $term);

        expect($results)->toHaveCount(1)
            ->and($results[0]->title)->toBe($operator->business_name)
            ->and($results[0]->details)->toBe(['Codice fiscale' => 'CF'.$suffix, 'Partita IVA' => 'IT'.$suffix]);
    }
});

it('finds an operator site by name, RENTRI number or operator name', function (): void {
    $suffix = Str::upper(Str::random(8));
    $operator = Operator::factory()->create(['business_name' => 'Titolare '.$suffix]);
    $site = OperatorSite::factory()->create([
        'operator_id' => $operator->getKey(),
        'name' => 'Cantiere '.$suffix,
        'rentri_site_number' => 'UL'.$suffix,
    ]);

    foreach (['Cantiere '.$suffix, 'UL'.$suffix, 'Titolare '.$suffix] as $term) {
        $results = GlobalSearchProbe::search(OperatorSiteResource::class, 'waste::admin', $term);

        expect($results)->toHaveCount(1)
            ->and($results[0]->title)->toBe($site->name)
            ->and($results[0]->details)->toBe(['Soggetto' => 'Titolare '.$suffix, 'Numero iscrizione unità locale RENTRI' => 'UL'.$suffix]);
    }
});

it('does not search FIRs for a user who cannot list them', function (): void {
    $fir = Fir::factory()->create();

    expect(GlobalSearchProbe::search(FirResource::class, 'waste::admin', (string) $fir->number, ['view']))->toBe([]);
});
