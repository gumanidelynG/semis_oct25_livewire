<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class Create extends Component
{
    public $title;
    public $content;
    public $status = 'Active';
    public $author; 

    protected $rules = [
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'author' => 'required|string|max:100',
    ];

    public function save()
    {
        $this->validate();

        Post::create([
            'title' => $this->title,
            'content' => $this->content,
            'status' => $this->status,
            'author' => $this->author,
        ]);

        session()->flash('message', 'Post created successfully.');

        //redirect to the posts table after saving
        return redirect()->to('/posts');
    }

    public function render()
    {
        return view('livewire.posts.create');
    }
}
