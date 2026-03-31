<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Validation\Rule;

class UserTable extends Component
{
    use WithPagination;

    public $search = '';

    public $userId;
    public $name;
    public $email;
    public $isEditModalOpen = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        
        $this->isEditModalOpen = true;
    }

    public function closeModal()
    {
        $this->isEditModalOpen = false;
        $this->reset(['userId', 'name', 'email']);
        $this->resetValidation();
    }

    public function updateUser()
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($this->userId),
            ],
        ], [
            'name.required' => 'Nama tidak boleh kosong.',
            'name.max' => 'Nama tidak boleh lebih dari 100 karakter.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'email.max' => 'Email tidak boleh lebih dari 100 karakter.',
        ]);

        $user = User::findOrFail($this->userId);
        $user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        $this->closeModal();
        
        session()->flash('success_message', 'Data pengguna berhasil diperbarui.');
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.user-table', [
            'users' => $users
        ]);
    }
}
