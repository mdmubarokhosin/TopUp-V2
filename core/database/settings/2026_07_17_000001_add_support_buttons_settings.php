<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.enable_support_buttons', 1);
        $this->migrator->add('general.enable_support_telegram', 1);
        $this->migrator->add('general.enable_support_group', 1);
        $this->migrator->add('general.enable_support_whatsapp', 1);
    }

    public function down(): void
    {
        $this->migrator->delete('general.enable_support_buttons');
        $this->migrator->delete('general.enable_support_telegram');
        $this->migrator->delete('general.enable_support_group');
        $this->migrator->delete('general.enable_support_whatsapp');
    }
};
