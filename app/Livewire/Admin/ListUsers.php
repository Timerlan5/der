<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class ListUsers extends Component
{
    use WithPagination;

    public string $limit = '10';

    public array $limits = [15,25,50];

    public string $search = '';

    public string $sort = 'Avatar';

    public string $direction = 'desc';
    

    public array $sorts = ['Avatar','Name','Email'];

    public function deleteUser(User $user)
    {
        Storage::disk('public')->delete($user->avatar);
        $user->delete();
        session()->flash('ok', 'User deleted successfully');
    }
      public function changeSort($sort)
    {
        if( $this->sort == $sort)
        {
            $this->direction = $this->direction === 'asc' ? 'desc' : 'asc';
            return;
        }
        $this->sort = $sort;

    }
     public function paginate()
    {
        $this->resetPage();
    } 

    public function render()
    {

        $users = User::query()
        ->where('name', 'like', '%'.$this->search.'%')
        ->orWhere('email', 'like', '%'.$this->search.'%')
        ->orderBy($this->sort, $this->direction)
        ->paginate($this->limit);

        return view('livewire.admin.list-users', compact('users'));
    }
}
