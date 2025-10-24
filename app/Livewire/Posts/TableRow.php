<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class TableRow extends Component
{
    public Post $post;

    public function archive()
    {
        $this->post->update(['is_archived' => true]);
    }

        public function unarchive()
    {
        $this->post->update(['is_archived' => false]);
    }

    public function render()
    {
        return view('livewire.posts.table-row');
    }
}
