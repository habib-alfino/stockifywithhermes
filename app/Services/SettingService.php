<?php

namespace App\Services;

use App\Repositories\SettingRepository;

class SettingService
{
    public function __construct(private SettingRepository $settings) {}

    public function all(): array
    {
        return $this->settings->allAsArray();
    }

    public function update(array $data): void
    {
        $this->settings->upsertMany($data);
    }
}
