<?php

namespace App\Livewire\Admin\Concerns;

use App\Support\ActivityLogger;
use Illuminate\Auth\Access\AuthorizationException;

/**
 * On/off switches in tables. The component declares:
 *   protected string $model = Faq::class;
 *   protected array $toggleable = ['is_active', ...];
 *   protected string $permission = 'faqs.manage';
 */
trait TogglesFields
{
    use AuthorizesPermission, WithToast;

    public function toggle(int $id, string $field): void
    {
        if (! in_array($field, $this->toggleable ?? [], true)) {
            throw new AuthorizationException(__('admin.toast.forbidden'));
        }
        $this->ensureCan($this->permission ?? null);

        $record = ($this->model)::findOrFail($id);
        $record->{$field} = ! $record->{$field};
        $record->save();

        ActivityLogger::log('toggle', $record, [$field => ['from' => ! $record->{$field}, 'to' => $record->{$field}]]);
        $this->toast('success', $record->{$field} ? __('admin.toast.turned_on') : __('admin.toast.turned_off'));
    }
}
