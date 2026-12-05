<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\WithToast;
use App\Support\ActivityLogger;
use App\Support\ImageStore;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('admin.layouts.app')]
class Profile extends Component
{
    use WithFileUploads, WithToast;

    public array $form = [];

    public array $pw = ['current' => '', 'password' => '', 'password_confirmation' => ''];

    public $avatar = null;

    public function mount(): void
    {
        $u = auth()->user();
        $this->form = ['name' => $u->name, 'email' => $u->email, 'locale' => $u->locale ?: 'ar', 'theme' => $u->theme ?: 'system'];
    }

    public function save(): mixed
    {
        $u = auth()->user();
        $this->form['email'] = strtolower(trim($this->form['email']));
        $this->validate([
            'form.name' => ['required', 'string', 'max:80'],
            'form.email' => ['required', 'email:rfc', 'max:190', Rule::unique('users', 'email')->ignore($u->id)],
            'form.locale' => ['required', Rule::in(['ar', 'en'])],
            'form.theme' => ['required', Rule::in(['light', 'dark', 'system'])],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [], ['form.name' => __('admin.users.f.name'), 'form.email' => __('admin.users.f.email')]);

        $localeChanged = $u->locale !== $this->form['locale'];
        // Only the fields this screen edits; never trust the whole client-side array.
        $data = \Illuminate\Support\Arr::only($this->form, ['name', 'email', 'locale', 'theme']);
        if ($this->avatar) {
            $data['avatar'] = ImageStore::store($this->avatar, 'avatars');
            ImageStore::delete($u->avatar);
        }
        $u->update($data);
        ActivityLogger::log('update', $u, ['profile' => true]);
        $this->avatar = null;

        if ($localeChanged) {
            session()->flash('success', __('admin.toast.saved', [], $this->form['locale']));

            return $this->redirect(route('admin.profile'));
        }
        $this->toast('success', __('admin.toast.saved'));

        return null;
    }

    public function changePassword(): void
    {
        $this->validate([
            'pw.current' => ['required', 'current_password'],
            'pw.password' => ['required', 'confirmed:pw.password_confirmation', Password::min(8)->letters()->numbers(), 'different:pw.current'],
        ], [], ['pw.current' => __('admin.profile.current_password'), 'pw.password' => __('admin.profile.new_password')]);

        auth()->user()->update(['password' => $this->pw['password']]);
        \App\Support\Sessions::endFor(auth()->id(), session()->getId());
        ActivityLogger::log('update', auth()->user(), ['password' => 'changed']);
        $this->pw = ['current' => '', 'password' => '', 'password_confirmation' => ''];
        $this->toast('success', __('admin.profile.password_changed'));
    }

    public function render(): View
    {
        return view('livewire.admin.profile')->title(__('admin.nav.profile'));
    }
}
