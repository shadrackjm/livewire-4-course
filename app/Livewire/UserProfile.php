<?php

namespace App\Livewire;

use Livewire\Component;

class UserProfile extends Component
{
    public string $title = '';
    public function mount($title){
        $this->title = $title;
    }
    public function render()
    {
        return view('livewire.user-profile');
    }
}
