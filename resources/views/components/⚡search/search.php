<?php

use Livewire\Component;

new class extends Component
{
    public string $query = '';
    public array $results = [];

    public function updatedQuery(){
        //search logic
    }
};
