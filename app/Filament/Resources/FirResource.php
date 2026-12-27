<?php

declare(strict_types=1);

namespace Modules\Waste\Filament\Resources;

use Filament\Resources\RelationManagers\RelationManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Waste\Enums\FirStatusEnum;
use Modules\Waste\Filament\Resources\FirResource\Pages\CreateFir;
use Modules\Waste\Filament\Resources\FirResource\Pages\EditFir;
use Modules\Waste\Filament\Resources\FirResource\Pages\ListFirs;
use Modules\Waste\Filament\Resources\FirResource\Pages\ViewFir;
use Modules\Waste\Models\Fir;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Un FIR si modifica a mano solo in bozza, anche per il super-admin (che salta le policy):
 * la pagina di modifica e il bottone "modifica" spariscono dopo l'emissione. La stessa regola è
 * garantita dal modello (Fir::booted()).
 */
class FirResource extends XotBaseResource
{
    protected static ?string $model = Fir::class;

    /**
     * Ricerca globale per numero del formulario o per targa di automezzo e rimorchio (chi chiama dalla pesa ha la
     * targa sotto gli occhi). Un FIR digitale in bozza non ha ancora un numero: il titolo ricade sul nome del modello.
     */
    protected static ?string $recordTitleAttribute = 'number';

    /**
     * @return list<string>
     */
    #[\Override]
    public static function getGloballySearchableAttributes(): array
    {
        return ['number', 'vehicle_plate', 'trailer_plate'];
    }

    /**
     * @return Builder<Model>
     */
    #[\Override]
    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with(['producer', 'ewcCode']);
    }

    /**
     * @return array<string, string>
     */
    #[\Override]
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        if (! $record instanceof Fir) {
            return [];
        }

        return static::globalSearchDetails([
            'producer.business_name' => $record->producer->business_name,
            'ewcCode.display_code' => $record->ewcCode->display_code,
            'status' => $record->status,
        ]);
    }

    #[\Override]
    public static function canEdit(Model $record): bool
    {
        return $record instanceof Fir
            && $record->status === FirStatusEnum::DRAFT
            && parent::canEdit($record);
    }

    /**
     * @return array<string, class-string<RelationManager>>
     */
    #[\Override]
    public static function getRelations(): array
    {
        return [];
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListFirs::route('/'),
            'create' => CreateFir::route('/create'),
            'view' => ViewFir::route('/{record}'),
            'edit' => EditFir::route('/{record}/edit'),
        ];
    }
}
