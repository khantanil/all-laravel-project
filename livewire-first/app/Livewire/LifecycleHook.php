<?php

namespace App\Livewire;

use Livewire\Component;

class LifecycleHook extends Component
{
    public $mobile = "1234567890";

    public function mount(){
        $this->mobile = "1122334455";
    }

    public function render()
    {
        return view('livewire.lifecycle-hook');
    }
}
