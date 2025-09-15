<?php

namespace App\Livewire;

use Livewire\Component;

class Students extends Component
{
    public $students = ['aaa','bbb','ccc'];

    public function render()
    {
        return view('livewire.students');
    }
}
