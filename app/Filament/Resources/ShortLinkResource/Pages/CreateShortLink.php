<?php

namespace App\Filament\Resources\ShortLinkResource\Pages;

use App\Filament\Resources\ShortLinkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Log;

class CreateShortLink extends CreateRecord
{
    protected static string $resource = ShortLinkResource::class;

    /**
 * Выполняется после проверки формы, но до создания записи.
 */
protected function mutateFormDataBeforeCreate(array $data): array
{
    /**
     * auth()->id() возвращает ID вошедшего пользователя.
     * Пользователь не сможет подставить чужой user_id через форму.
     */
    $data['user_id'] = auth()->id();

    return $data;
}

protected function afterCreate(): void
{
    Log::channel('short_links')->info('Short link created.', [
        'short_link_id' => $this->record->id,
        'user_id' => $this->record->user_id,
        'code' => $this->record->code,
        'original_url' => $this->record->original_url,
    ]);
}
}
