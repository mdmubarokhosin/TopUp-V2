<x-dynamic-component
    :component="static::isSimple() ? 'filament-panels::page.simple' : 'filament-panels::page'"
>
    <!-- প্রোফাইল হেডার (164811.png এর স্টাইলে) -->
    <div style="background: white; border-radius: 15px; overflow: hidden; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: center;">
        <div style="background: #00008b; height: 100px;"></div>
        <div style="margin-top: -40px; padding-bottom: 20px;">
            <div style="width: 80px; height: 80px; background: #ff5f5f; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; font-size: 30px; border: 4px solid white;">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <h3 style="margin: 10px 0 5px 0;">{{ auth()->user()->name }}</h3>
            <p style="color: #666; font-size: 14px; margin: 0;">{{ auth()->user()->email }}</p>
        </div>
    </div>

    <!-- স্ট্যাটাস কার্ডস (164813.png এর স্টাইলে) -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px;">
        <div style="background: white; padding: 15px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
            <div style="color: #666; font-size: 12px;">Balance</div>
            <div style="font-weight: bold; font-size: 18px;">৳{{ auth()->user()->balance ?? 0 }}</div>
        </div>
        <div style="background: white; padding: 15px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
            <div style="color: #666; font-size: 12px;">Total Order</div>
            <div style="font-weight: bold; font-size: 18px;">🛒 {{ auth()->user()->orders_count ?? 0 }}</div>
        </div>
    </div>

    <!-- ফর্ম সেকশন (164812.png এর স্টাইলে) -->
    <div style="background: white; padding: 20px; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <x-filament-panels::form id="form" wire:submit="save">
            {{ $this->form }}

            <x-filament-panels::form.actions
                :actions="$this->getCachedFormActions()"
                :full-width="$this->hasFullWidthFormActions()"
            />
        </x-filament-panels::form>
    </div>
</x-dynamic-component>
