<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.enable_orders_banner', 0);
        $this->migrator->add('general.orders_banner_image');
        $this->migrator->add('general.orders_banner_link');
    }

    public function down(): void
    {
        $this->migrator->delete('general.enable_orders_banner');
        $this->migrator->delete('general.orders_banner_image');
        $this->migrator->delete('general.orders_banner_link');
    }
};
