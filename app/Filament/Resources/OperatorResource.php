<?php

declare(strict_types=1);

namespace Modules\Waste\Filament\Resources;

use Filament\Resources\RelationManagers\RelationManager;
use Illuminate\Database\Eloquent\Model;
use Modules\Waste\Filament\Resources\OperatorResource\Pages\CreateOperator;
use Modules\Waste\Filament\Resources\OperatorResource\Pages\EditOperator;
use Modules\Waste\Filament\Resources\OperatorResource\Pages\ListOperators;
use Modules\Waste\Filament\Resources\OperatorResource\Pages\ViewOperator;
use Modules\Waste\Filament\Resources\OperatorResource\RelationManagers\OperatorSitesRelationManager;
use Modules\Waste\Models\Operator;
use Modules\Xot\Filament\Resources\XotBaseResource;

class OperatorResource extends XotBaseResource
{
    protected static ?string $model = Operator::class;

    /**
     * Ricerca globale per ragione sociale, codice fiscale, partita IVA o numero di iscrizione RENTRI.
     */
    protected static ?string $recordTitleAttribute = 'business_name';

    /**
     * @return list<string>
     */
    #[\Override]
    public static function getGloballySearchableAttributes(): array
    {
        return ['business_name', 'fiscal_code', 'vat_number', 'rentri_registration_number'];
    }

    /**
     * @return array<string, string>
     */
    #[\Override]
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        if (! $record instanceof Operator) {
            return [];
        }

        return static::globalSearchDetails([
            'fiscal_code' => $record->fiscal_code,
            'vat_number' => $record->vat_number !== $record->fiscal_code ? $record->vat_number : null,
        ]);
    }

    /**
     * @return array<int, class-string<RelationManager>>
     */
    #[\Override]
    public static function getRelations(): array
    {
        return [
            OperatorSitesRelationManager::class,
        ];
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListOperators::route('/'),
            'create' => CreateOperator::route('/create'),
            'view' => ViewOperator::route('/{record}'),
            'edit' => EditOperator::route('/{record}/edit'),
        ];
    }
}
