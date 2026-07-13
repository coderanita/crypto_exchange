<?php

namespace App\Services;

use App\Models\Config;

class CompanySettings
{
    private bool $loaded = false;

    private ?Config $settings = null;

    public function get(): ?Config
    {
        if (! $this->loaded) {
            $this->settings = Config::first();
            $this->loaded = true;
        }

        return $this->settings;
    }

    public function forget(): void
    {
        $this->loaded = false;
        $this->settings = null;
    }
}
