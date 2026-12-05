<?php

namespace App\Livewire\Admin\Users;

use App\Livewire\Admin\Concerns\AuthorizesPermission;
use App\Livewire\Admin\Concerns\WithTable;
use App\Livewire\Admin\Concerns\WithToast;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Spatie\Permission\Models\Role;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use AuthorizesPermission, WithTable, WithToast;

    public bool $showForm = false;

    public ?int $editingId = null;

    public array $form = ['name' => '', 'email' => '', 'password' => '', 'role' => 'editor', 'is_active' => true];

    protected array $sortable = ['name', 'last_login_at', 'created_at'];

    public function mount(): void
    {
        $this->ensureCan('users.manage');
    }

    protected function isLastSuperAdmin(User $u): bool
    {
        return $u->hasRole('super-admin') && User::role('super-admin')->where('is_active', true)->count() <= 1;
    }

    public function create(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->form = ['name' => '', 'email' => '', 'password' => '', 'role' => 'editor', 'is_active' => true];
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $u = User::findOrFail($id);
        $this->resetValidation();
        $this->editingId = $u->id;
        $this->form = ['name' => $u->name, 'email' => $u->email, 'password' => '', 'role' => $u->getRoleNames()->first() ?? 'editor', 'is_active' => $u->is_active];
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->ensureCan('users.manage');
        $this->form['email'] = strtolower(trim($this->form['email']));
        $this->validate([
            'form.name' => ['required', 'string', 'max:80'],
            'form.email' => ['required', 'email:rfc', 'max:190', Rule::unique('users', 'email')->ignore($this->editingId)],
            'form.password' => [$this->editingId ? 'nullable' : 'required', 'string', Password::min(8)->letters()->numbers()],
            'form.role' => ['required', Rule::exists('roles', 'name')],
        ], [], ['form.name' => __('admin.users.f.name'), 'form.email' => __('admin.users.f.email'), 'form.password' => __('admin.users.f.password'), 'form.role' => __('admin.users.f.role')]);

        $user = $this->editingId ? User::findOrFail($this->editingId) : new User;
        $actor = auth()->user();

        // Only a super admin can create, promote or edit super admins, or change their own role.
        if (! $actor->hasRole('super-admin')) {
            if ($user->exists && $user->hasRole('super-admin')) {
                $this->addError('form.email', __('admin.users.super_only'));

                return;
            }
            if ($this->form['role'] === 'super-admin') {
                $this->addError('form.role', __('admin.users.super_only'));

                return;
            }
            if ($user->exists && $user->id === $actor->id && $this->form['role'] !== $user->getRoleNames()->first()) {
                $this->addError('form.role', __('admin.users.own_role'));

                return;
            }
        }

        if ($user->exists && $this->form['role'] !== 'super-admin' && $this->isLastSuperAdmin($user)) {
            $this->addError('form.role', __('admin.users.last_super_admin'));

            return;
        }

        $before = $user->exists ? ['name' => $user->name, 'email' => $user->email, 'role' => $user->getRoleNames()->first()] : [];
        $user->fill(['name' => $this->form['name'], 'email' => $this->form['email']]);
        $passwordChanged = (bool) $this->form['password'];
        if ($passwordChanged) {
            $user->password = $this->form['password'];
        }
        if (! $user->exists) {
            $user->is_active = true;
            $user->locale = 'ar';
        }
        $user->save();
        $user->syncRoles([$this->form['role']]);
        if ($passwordChanged && $before) {
            \App\Support\Sessions::endFor($user->id, $user->id === auth()->id() ? session()->getId() : null);
        }

        $after = ['name' => $user->name, 'email' => $user->email, 'role' => $this->form['role']];
        $changes = collect($after)->filter(fn ($v, $k) => ($before[$k] ?? null) !== $v)
            ->map(fn ($v, $k) => ['from' => $before[$k] ?? null, 'to' => $v])->all();
        ActivityLogger::log($before ? 'update' : 'create', $user, $changes);

        $this->showForm = false;
        $this->toast('success', $before ? __('admin.toast.saved') : __('admin.users.created'));
    }

    public function toggleActive(int $id): void
    {
        $this->ensureCan('users.manage');
        $u = User::findOrFail($id);
        if ($u->id === auth()->id()) {
            $this->toast('error', __('admin.users.not_self'));

            return;
        }
        if ($u->is_active && $this->isLastSuperAdmin($u)) {
            $this->toast('error', __('admin.users.last_super_admin'));

            return;
        }
        $u->update(['is_active' => ! $u->is_active]);
        ActivityLogger::log('toggle', $u, ['is_active' => ['from' => ! $u->is_active, 'to' => $u->is_active]]);
        $this->toast('success', $u->is_active ? __('admin.users.activated') : __('admin.users.deactivated'));
    }

    public function delete(int $id): void
    {
        $this->ensureCan('users.manage');
        $u = User::findOrFail($id);
        if ($u->id === auth()->id()) {
            $this->toast('error', __('admin.users.not_self'));

            return;
        }
        if ($this->isLastSuperAdmin($u)) {
            $this->toast('error', __('admin.users.last_super_admin'));

            return;
        }
        $u->delete();
        ActivityLogger::log('delete', $u);
        $this->toast('success', __('admin.users.deleted'));
    }

    public function render(): View
    {
        return view('livewire.admin.users.index', [
            'users' => $this->applyTable(User::with('roles:id,name')->orderBy('name'), ['name', 'email']),
            'roles' => Role::orderBy('id')->pluck('name'),
        ])->title(__('admin.nav.users'));
    }
}
