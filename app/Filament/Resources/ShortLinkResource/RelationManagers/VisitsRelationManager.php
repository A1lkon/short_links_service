<?php

namespace App\Filament\Resources\ShortLinkResource\RelationManagers;

use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class VisitsRelationManager extends RelationManager
{
    /**
     * Название метода visits() в модели ShortLink.
     */
    protected static string $relationship = 'visits';

    protected static ?string $title = 'История переходов';

    /**
     * Переходы создаются автоматически контроллером,
     * поэтому ручная форма здесь не нужна.
     */
    public function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('ip_address')
            ->columns([
                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP-адрес')
                    ->searchable(),

                Tables\Columns\TextColumn::make('visited_at')
                    ->label('Дата и время')
                    ->dateTime('d.m.Y H:i:s')
                    ->sortable(),
            ])
            ->defaultSort('visited_at', 'desc')

            // Запрещаем ручное управление переходами.
            ->headerActions([])
            ->actions([])
            ->bulkActions([]);
    }
}