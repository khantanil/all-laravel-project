<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UserList extends Component
{
    public $s_id;
    public $name;
    public $email;

    use WithPagination;
    protected $paginationTheme = 'bootstrap'; 

     public function mount()
    {
        // $this->users = User::all();
    }

    public function render()
    {
        return view('livewire.user-list',[
            'users'=> User::paginate(5)
        ]);
    }

   public function deleteUser($id)
{
    $user = User::find($id);
    // If already deleted or not found, just exit gracefully
    if (!$user) {
        return;
    }
    $user->delete();
    // reset pagination if page becomes empty
    $this->resetPage();
    session()->flash('success', 'User deleted successfully!');
}

    public function editUser($id)
    {
        $user = User::find($id);
        $this->s_id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateUser()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
        ]);

        $user = User::find($this->s_id);
        $user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        // Refresh user list
        $this->mount();

        // Close modal via JS event
        $this->dispatch('close-modal');

        session()->flash('success', 'User updated successfully!');
    }
}
