<flux:table.row>
    <flux:table.cell>{{ $result->results['item']['name'] }}</flux:table.cell>
    @foreach ($months as $month)
    <flux:table.cell>
        <div class="flex justify-center">
            
        </div>
    </flux:table.cell>
    @endforeach
</flux:table.row>