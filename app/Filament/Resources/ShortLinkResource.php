<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShortLinkResource\Pages;
use App\Filament\Resources\ShortLinkResource\RelationManagers;
use App\Models\ShortLink;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ShortLinkResource extends Resource
{
    protected static ?string $model = ShortLink::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';


    protected static ?string $navigationLabel = 'Мои ссылки';

    protected static ?string $modelLabel = 'ссылка';

    protected static ?string $pluralModelLabel = 'ссылки';

    protected static ?string $recordTitleAttribute = 'code';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Forms\Components\TextInput::make('original_url')
                ->label('Оригинальный URL')

                // Поле обязательно.
                ->required()

                // Допускаем только http и https.
                ->rules(['url:http,https'])

                // Соответствует длине колонки в базе.
                ->maxLength(2048)

                // Растягиваем поле на всю ширину формы.
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([

            Tables\Columns\TextColumn::make('original_url')
                ->label('Оригинальный URL')
                ->limit(45)
                ->searchable()
                ->url(fn (ShortLink $record): string => $record->original_url)
                ->openUrlInNewTab(),

            Tables\Columns\TextColumn::make('short_url')
                ->label('Короткая ссылка')
                ->getStateUsing(
                    fn (ShortLink $record): string => $record->short_url
                )
                ->copyable()
                ->url(fn (ShortLink $record): string => $record->short_url)
                ->openUrlInNewTab(),

            Tables\Columns\TextColumn::make('visits_count')
                ->label('Переходы')
                ->sortable(),

            Tables\Columns\TextColumn::make('created_at')
                ->label('Создана')
                ->dateTime('d.m.Y H:i')
                ->sortable(),
        ])
        ->defaultSort('created_at', 'desc')
        ->actions([
            Tables\Actions\ViewAction::make()
                ->label('Статистика'),

            Tables\Actions\DeleteAction::make()
                ->label('Удалить'),
        ])
        ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\VisitsRelationManager::class,
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            // Пользователь получает только свои ссылки.
            ->where('user_id', auth()->id())

            // Добавляет вычисляемое поле visits_count.
            ->withCount('visits');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListShortLinks::route('/'),
            'create' => Pages\CreateShortLink::route('/create'),
            'view' => Pages\ViewShortLink::route('/{record}'),
            // 'edit' => Pages\EditShortLink::route('/{record}/edit'),
        ];
    }
}
