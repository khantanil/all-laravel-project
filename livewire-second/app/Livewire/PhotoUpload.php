<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Photo;

class PhotoUpload extends Component
{
    use WithFileUploads;

    public $photo;

    public function updatedPhoto(){
        $this->validate([
            'photo' => 'required|image|max:2048', // max 2MB
        ]);
    }

    public function save()
    {
        $this->validate([
            'photo' => 'required|image|max:2048', // max 2MB
        ]);

        $path = $this->photo->store('photos', 'public');

        Photo::create([
            'name' => $this->photo->getClientOriginalName(),
            'path' => $path,
        ]);

        session()->flash('message', 'Photo uploaded successfully!');

        $this->reset('photo');
    }

    public function render()
    {
        $photos = Photo::latest()->get();

        return view('livewire.photo-upload', ['photos' => $photos]);
    }
}

?>