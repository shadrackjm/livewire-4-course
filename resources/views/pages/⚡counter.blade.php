<?php

use Livewire\Component;

new class extends Component
{
    public int $count = 0;

    public function increment(){
        $this->count++;
    }

    public function decrement(){
        if ($this->count > 0) {
            $this->count--;
        }
    }
};
?>

<div>
    <h1>Counter: {{ $count }}</h1>
    <button wire:click="increment">Increment</button>
    <button wire:click="decrement">Decrement</button>
</div>