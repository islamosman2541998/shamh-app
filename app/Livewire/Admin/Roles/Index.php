<?php

namespace App\Livewire\Admin\Roles;

use App\Livewire\Admin\Concerns\AuthorizesPermission;
use App\Livewire\Admin\Concerns\WithToast;
use App\Support\ActivityLogger;
use Database\Seeders\RolesSeeder;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use AuthorizesPermission, WithToast;

    public bool $showForm = false;

    public ?int $editingId = null;

    public array $form = ['name' => '', 'permissions' => []];

    public function mount(): void
    {
        $this->ensureCan('roles.manage');
    }

    public function create(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->form = ['name' => '', 'permissions' => ['dashboard.view']];
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $role = Role::findOrFail($id);
        if ($role->name === 'super-admin') {
            $this->toast('error', __('admin.roles.locked'));

            return;
        }
        $this->resetValidation();
        $this->editingId = $role->id;
        $this->form = ['name' => $role->name, 'permissions' => $role->permissions->pluck('name')->all()];
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->ensureCan('roles.manage');
        $all = collect(RolesSeeder::PERMISSIONS)->flatten()->all();
        $this->form['name'] = strtolower(trim($this->form['name']));
        $this->validate([
            'form.name' => ['required', 'string', 'max:40', 'regex:/^[a-z0-9\-]+$/', Rule::notIn(['super-admin']), Rule::unique('roles', 'name')->ignore($this->editingId)],
            'form.permissions' => ['array'],
            'form.permissions.*' => [Rule::in($all)],
        ], [], ['form.name' => __('admin.roles.f.name')]);

        // Nobody can hand out a permission they don't hold themselves.
        $actor = auth()->user();
        if (! $actor->hasRole('super-admin') && collect($this->form['permissions'])->contains(fn ($p) => ! $actor->hasPermissionTo($p))) {
            $this->addError('form.permissions', __('admin.roles.cannot_grant'));

            return;
        }

        $role = $this->editingId ? Role::findOrFail($this->editingId) : Role::create(['name' => $this->form['name'], 'guard_name' => 'web']);
        if ($role->name === 'super-admin') {
            return;
        }
        if (in_array($role->name, array_keys(RolesSeeder::ROLES), true) === false) {
            $role->update(['name' => $this->form['name']]);
        }
        $perms = array_values(array_unique(array_merge(['dashboard.view'], $this->form['permissions'])));
        foreach ($perms as $p) {
            Permission::findOrCreate($p, 'web');
        }
        $role->syncPermissions($perms);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        ActivityLogger::log($this->editingId ? 'update' : 'create', $role, ['permissions' => $perms]);

        $this->showForm = false;
        $this->toast('success', __('admin.toast.saved'));
    }

    public function delete(int $id): void
    {
        $this->ensureCan('roles.manage');
        $role = Role::withCount('users')->findOrFail($id);
        if (array_key_exists($role->name, RolesSeeder::ROLES)) {
            $this->toast('error', __('admin.roles.builtin'));

            return;
        }
        if ($role->users_count > 0) {
            $this->toast('error', __('admin.roles.has_users'));

            return;
        }
        $role->delete();
        ActivityLogger::log('delete', $role);
        $this->toast('success', __('admin.toast.deleted'));
    }

    public function render(): View
    {
        return view('livewire.admin.roles.index', [
            'roles' => Role::withCount(['users', 'permissions'])->orderBy('id')->get(),
            'groups' => RolesSeeder::PERMISSIONS,
        ])->title(__('admin.nav.roles'));
    }
}
