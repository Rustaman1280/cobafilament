<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExtracurricularResource\Pages;
use App\Models\Extracurricular;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExtracurricularResource extends Resource
{
    protected static ?string $model = Extracurricular::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama Ekstrakurikuler')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('coach_name')
                    ->label('Nama Pembina')
                    ->maxLength(255),

                Forms\Components\TextInput::make('leader_name')
                    ->label('Nama Ketua')
                    ->maxLength(255),

                Forms\Components\TextInput::make('founded_year')
                    ->label('Tahun Berdiri')
                    ->numeric(),

                Forms\Components\TextInput::make('location')
                    ->label('Lokasi Ekstrakurikuler')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Ekstrakurikuler')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('coach_name')
                    ->label('Nama Pembina')
                    ->sortable(),

                Tables\Columns\TextColumn::make('leader_name')
                    ->label('Nama Ketua')
                    ->sortable(),

                Tables\Columns\TextColumn::make('founded_year')
                    ->label('Tahun Berdiri')
                    ->sortable(),

                Tables\Columns\TextColumn::make('location')
                    ->label('Lokasi Ekstrakurikuler')
                    ->wrap(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExtracurriculars::route('/'),
            'create' => Pages\CreateExtracurricular::route('/create'),
            'edit' => Pages\EditExtracurricular::route('/{record}/edit'),
        ];
    }
}
