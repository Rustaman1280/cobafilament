<?php

namespace App\Filament\Resources\CompetencySkillResource\Pages;

use App\Filament\Resources\CompetencySkillResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCompetencySkills extends ListRecords
{
    protected static string $resource = CompetencySkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
