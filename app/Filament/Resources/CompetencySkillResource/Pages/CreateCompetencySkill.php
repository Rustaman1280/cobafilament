<?php

namespace App\Filament\Resources\CompetencySkillResource\Pages;

use App\Filament\Resources\CompetencySkillResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCompetencySkill extends CreateRecord
{
    protected static string $resource = CompetencySkillResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
