<?php

namespace App\Repositories;

use App\Models\Setting;

class SettingRepository
{
    public function allAsArray(): array
    {
        return Setting::query()->pluck('value', 'key')->toArray();
    }

    public function upsertMany(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
