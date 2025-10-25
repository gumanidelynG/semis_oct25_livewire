<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    public $title;
    public $content;
    public $status = 'Active';

    protected $rules = [
        'title' => 'required|string|max:255',
        'content' => 'required|string',
    ];

    public function save()
    {
        if (!Auth::check()) {
            session()->flash('error', 'You must be logged in to create a post.');
            return redirect()->route('login');
        }

        $this->validate();

        Post::create([
            'title' => $this->title,
            'content' => $this->content,
            'status' => $this->status,
            'user_id' => auth()->id(),
        ]);

        session()->flash('message', 'Post created successfully.');

        return redirect()->route('posts.index');
    }

    public function render()
    {
        return view('livewire.posts.create');
    }
}
