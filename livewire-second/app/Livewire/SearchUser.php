<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;

class SearchUser extends Component
{

    public $search;
    protected $queryString = ['search'];

    public function render()
    {
        return view('livewire.search-user',['users'=> User::where('name','like','%'.$this->search.'%')->get()]);
    }
}
