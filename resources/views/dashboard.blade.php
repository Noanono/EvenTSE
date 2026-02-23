<x-layouts::app :title="__('Dashboard')">
    <div class="grid grid-cols-12 gap-4">
        @for ($i = 0; $i < 12; $i++)
            <div class="col-span-12 md:col-span-4 lg:col-span-3">
                <flux:card>
                    <flux:heading>
                        Card {{ $i + 1 }}
                    </flux:heading>
                    <flux:text>
                        This is the body of card {{ $i + 1 }}.
                    </flux:text>
                </flux:card>
            </div>
        @endfor
    </div>
</x-layouts::app>
