<?php

use App\Models\User;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Users')] class extends Component
{
    public bool $showFormModal = false;

    public bool $showDeleteModal = false;

    public ?int $editingId = null;

    public ?int $deletingId = null;

    public string $deletingName = '';

    public string $name = '';

    public string $username = '';

    public string $mobile = '';

    public string $email = '';

    public string $password = '';

    public string $pin = '';

    public string $user_type = 'admin';

    public bool $is_active = true;

    #[Computed]
    public function users()
    {
        return User::query()->orderByDesc('id')->get();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function edit(int $userId): void
    {
        $user = User::query()->findOrFail($userId);
        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->username = (string) $user->username;
        $this->mobile = (string) $user->mobile;
        $this->email = $user->email;
        $this->password = '';
        $this->pin = '';
        $this->user_type = $user->user_type;
        $this->is_active = (bool) $user->is_active;
        $this->resetErrorBag();
        $this->showFormModal = true;
    }

    public function save(): void
    {
        $editing = $this->editingId ? User::query()->findOrFail($this->editingId) : null;

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:255', Rule::unique('users', 'username')->ignore($editing?->id)],
            'mobile' => ['required', 'string', 'max:30', Rule::unique('users', 'mobile')->ignore($editing?->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($editing?->id)],
            'user_type' => ['required', 'string', Rule::in(array_keys(User::userTypeOptions()))],
            'is_active' => ['boolean'],
            'password' => [$editing ? 'nullable' : 'required', 'string', Password::defaults()],
            'pin' => ['nullable', 'digits:6'],
        ];

        $validated = $this->validate($rules);

        $payload = [
            'name' => $validated['name'],
            'username' => $validated['username'] ?: null,
            'mobile' => $validated['mobile'],
            'email' => $validated['email'],
            'user_type' => $validated['user_type'],
            'is_active' => $validated['is_active'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        if (! empty($validated['pin'])) {
            $payload['pin'] = $validated['pin'];
        }

        if ($editing) {
            $editing->update($payload);
            Flux::toast(variant: 'success', text: __('User updated.'));
        } else {
            $payload['email_verified_at'] = now();
            User::query()->create($payload);
            Flux::toast(variant: 'success', text: __('User created.'));
        }

        $this->showFormModal = false;
        $this->resetForm();
    }

    public function confirmDelete(int $userId): void
    {
        $user = User::query()->findOrFail($userId);
        $this->deletingId = $user->id;
        $this->deletingName = $user->name;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        if (! $this->deletingId) {
            return;
        }

        $user = User::query()->findOrFail($this->deletingId);

        if (Auth::id() === $user->id) {
            Flux::toast(variant: 'danger', text: __('You cannot delete your own account.'));
            $this->showDeleteModal = false;

            return;
        }

        try {
            $user->delete();
            Flux::toast(variant: 'success', text: __('User deleted.'));
        } catch (\Illuminate\Validation\ValidationException $e) {
            Flux::toast(variant: 'danger', text: collect($e->errors())->flatten()->first() ?: __('Unable to delete user.'));
        }

        $this->showDeleteModal = false;
        $this->deletingId = null;
        $this->deletingName = '';
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'username', 'mobile', 'email', 'password', 'pin']);
        $this->user_type = 'admin';
        $this->is_active = true;
        $this->resetErrorBag();
    }
}; ?>

<section class="w-full">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        <div class="flex items-start justify-between gap-4">
            <div class="space-y-1">
                <flux:heading size="xl" level="1">{{ __('Users') }}</flux:heading>
                <flux:text>{{ __('Manage user accounts (create, edit, delete).') }}</flux:text>
            </div>
            <flux:button variant="primary" icon="plus" wire:click="create">{{ __('Add user') }}</flux:button>
        </div>

        <flux:card class="overflow-x-auto">
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('Name') }}</flux:table.column>
                    <flux:table.column>{{ __('Mobile / Username') }}</flux:table.column>
                    <flux:table.column>{{ __('Email') }}</flux:table.column>
                    <flux:table.column>{{ __('Type') }}</flux:table.column>
                    <flux:table.column>{{ __('Status') }}</flux:table.column>
                    <flux:table.column align="end">{{ __('Actions') }}</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($this->users as $user)
                        <flux:table.row :key="$user->id">
                            <flux:table.cell variant="strong">{{ $user->name }}</flux:table.cell>
                            <flux:table.cell>
                                <div class="flex flex-col">
                                    <span>{{ $user->mobile }}</span>
                                    <span class="text-xs text-zinc-500">{{ $user->username ?: '-' }}</span>
                                </div>
                            </flux:table.cell>
                            <flux:table.cell>{{ $user->email }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge size="sm" :color="$user->userTypeColor()">{{ $user->userTypeLabel() }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>
                                <flux:badge size="sm" :color="$user->is_active ? 'green' : 'zinc'">{{ $user->is_active ? __('Active') : __('Inactive') }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell align="end">
                                <flux:dropdown position="bottom" align="end">
                                    <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" />
                                    <flux:menu>
                                        <flux:menu.item icon="pencil-square" wire:click="edit({{ $user->id }})">
                                            {{ __('Edit') }}
                                        </flux:menu.item>
                                        <flux:menu.separator />
                                        <flux:menu.item icon="trash" variant="danger" wire:click="confirmDelete({{ $user->id }})">
                                            {{ __('Delete') }}
                                        </flux:menu.item>
                                    </flux:menu>
                                </flux:dropdown>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="6">
                                <div class="py-8 text-center text-sm text-zinc-500">{{ __('No users found.') }}</div>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </flux:card>
    </div>

    <flux:modal wire:model="showFormModal" class="max-w-2xl md:min-w-2xl" @close="closeFormModal">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ $editingId ? __('Edit user') : __('Add user') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Set login credentials and user details.') }}</flux:text>
            </div>

            <form wire:submit="save" class="space-y-4">
                <div class="grid gap-4 md:grid-cols-2">
                    <flux:input wire:model="name" :label="__('Name')" required />
                    <flux:input wire:model="mobile" :label="__('Mobile (login)')" required />
                    <flux:input wire:model="username" :label="__('Username (optional)')" />
                    <flux:input wire:model="email" type="email" :label="__('Email')" required />
                    <flux:select wire:model="user_type" :label="__('User type')">
                        @foreach (\App\Models\User::userTypeOptions() as $value => $label)
                            <flux:select.option :value="$value">{{ $label }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    <div class="flex items-end pb-2">
                        <flux:switch wire:model="is_active" :label="__('Active')" />
                    </div>
                    <flux:input wire:model="password" type="password" :label="$editingId ? __('New password (optional)') : __('Password')" :required="!$editingId" viewable />
                    <flux:input wire:model="pin" :label="$editingId ? __('New 6-digit PIN (optional)') : __('6-digit PIN (optional)')" maxlength="6" />
                </div>

                <div class="flex justify-end gap-2">
                    <flux:button type="button" variant="ghost" wire:click="closeFormModal">{{ __('Cancel') }}</flux:button>
                    <flux:button type="submit" variant="primary">{{ $editingId ? __('Update user') : __('Create user') }}</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    <flux:modal wire:model="showDeleteModal" class="max-w-md md:min-w-md">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Delete user') }}</flux:heading>
                <flux:text class="mt-2">{{ __('Are you sure you want to delete ":name"?', ['name' => $deletingName]) }}</flux:text>
            </div>
            <div class="flex justify-end gap-2">
                <flux:button variant="ghost" wire:click="$set('showDeleteModal', false)">{{ __('Cancel') }}</flux:button>
                <flux:button variant="danger" wire:click="delete">{{ __('Delete') }}</flux:button>
            </div>
        </div>
    </flux:modal>
</section>
