<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\UserFile;
use Livewire\Component;
use Livewire\WithFileUploads; 

class Registration extends Component
{
    use WithFileUploads; 

    // Data Binding in blade file
    public $name;
    public $email;
    public $files = []; // ⬅️ array for multiple uploads

    public function render()
    {
        
        return view('livewire.registration');
    }

    public function submit()
    {
        $this->validate([
            'name'         => 'required|min:5',
            'email'        => 'required|email',
            'files'        => 'nullable|array|max:10',  // allow up to 10 files
            'files.*'      => 'file|mimes:jpg,jpeg,png,pdf,doc,docx,txt|max:5000', // max 5MB each
        ]);

        // Create the user first
        $user = User::create([
            'name'  => $this->name,
            'email' => $this->email,
        ]);

        // Store each file on the public disk
        foreach ($this->files as $upload) {
            // store to: storage/app/public/user-files/{user_id}/
            // e.g. user-files/1/abc.pdf
            $storedPath = $upload->store("user-files/{$user->id}", 'public');

            UserFile::create([
                'user_id'       => $user->id,
                'path'          => $storedPath,                   
                'original_name' => $upload->getClientOriginalName(),
                'mime_type'     => $upload->getMimeType(),
                'size'          => $upload->getSize(),
            ]);
        }

        // Reset form
        $this->reset(['name', 'email', 'files']);

       return back()->with('success', 'Registration successful!');

    }
}
