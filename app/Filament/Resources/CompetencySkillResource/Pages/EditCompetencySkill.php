<?php

namespace App\Filament\Resources\CompetencySkillResource\Pages;

use App\Filament\Resources\CompetencySkillResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompetencySkill extends EditRecord
{
    protected static string $resource = CompetencySkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
