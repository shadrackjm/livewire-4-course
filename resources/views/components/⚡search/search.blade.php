<div>
    <input wire:model.live="query" type="text">

    @if ($results)
        <ul>
            @foreach ($results as $result)
                <li>{{ $result }}</li>
            @endforeach
        </ul>
    @endif
</div>