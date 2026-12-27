<?php

declare(strict_types=1);

namespace Modules\Waste\Filament\Resources;

use Filament\Resources\RelationManagers\RelationManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Waste\Filament\Resources\OperatorSiteResource\Pages\CreateOperatorSite;
use Modules\Waste\Filament\Resources\OperatorSiteResource\Pages\EditOperatorSite;
use Modules\Waste\Filament\Resources\OperatorSiteResource\Pages\ListOperatorSites;
use Modules\Waste\Filament\Resources\OperatorSiteResource\Pages\ViewOperatorSite;
use Modules\Waste\Models\OperatorSite;
use Modules\Xot\Filament\Resources\XotBaseResource;

class OperatorSiteResource extends XotBaseResource
{
    protected static ?string $model = OperatorSite::class;

    /**
     * Ricerca globale per denominazione, numero di iscrizione RENTRI dell'unità locale o ragione sociale del soggetto.
     */
    protected static ?string $recordTitleAttribute = 'name';

    /**
     * @return list<string>
     */
    #[\Override]
    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'rentri_site_number', 'operator.business_name'];
    }

    /**
     * @return Builder<Model>
     */
    #[\Override]
    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with(['operator']);
    }

    /**
     * @return array<string, string>
     */
    #[\Override]
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        if (! $record instanceof OperatorSite) {
            return [];
        }

        return static::globalSearchDetails([
            'operator.business_name' => $record->operator->business_name,
            'rentri_site_number' => $record->rentri_site_number,
        ]);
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
            'index' => ListOperatorSites::route('/'),
            'create' => CreateOperatorSite::route('/create'),
            'view' => ViewOperatorSite::route('/{record}'),
            'edit' => EditOperatorSite::route('/{record}/edit'),
        ];
    }
}
