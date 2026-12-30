<?php

namespace App\Admin\Resources;

use App\Admin\Col;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserResource extends Resource
{
    public function key(): string { return 'users'; }
    public function model(): string { return User::class; }
    public function permission(): string { return 'users'; }
    public function label(): string { return 'Admin Users'; }
    public function singular(): string { return 'Admin User'; }
    public function icon(): string { return 'users'; }
    public function subtitle(): ?string { return 'Manage staff accounts, role assignments and administrative access.'; }
    public function searchable(): array { return ['name', 'email', 'phone']; }
    public function with(): array { return ['role']; }
    public function defaultSort(): array { return ['id', 'asc']; }

    public function canDelete(Model $record): bool
    {
        /** @var User $record */
        $actor = auth()->user();
        if (! $actor || $record->is($actor)) {
            return false;
        }
        if ($record->isSuperAdmin() && ! $actor->isSuperAdmin()) {
            return false;
        }

        return true;
    }

    public function authorizeRecord(Model $record): void
    {
        /** @var User $record */
        $actor = auth()->user();
        if ($record->isSuperAdmin() && (! $actor || ! $actor->isSuperAdmin())) {
            abort(403, 'Only a Super Administrator can modify a Super Administrator account.');
        }
    }

    public function filters(): array
    {
        return [
            'role_id' => [
                'label' => 'All Roles',
                'options' => Role::query()->orderBy('id')->pluck('name', 'id')->all(),
            ],
            'is_active' => [
                'label' => 'All Statuses',
                'options' => ['1' => 'Active', '0' => 'Deactivated'],
            ],
        ];
    }

    public function columns(): array
    {
        return [
            Col::text('name', 'Name')->primary(),
            Col::text('email', 'Email'),
            Col::badgeFn('Role', function (User $u) {
                return match ($u->role?->slug) {
                    Role::SUPER_ADMIN => [$u->role->name, 'amber'],
                    Role::ADMIN => [$u->role->name, 'blue'],
                    Role::CONTENT_MANAGER => [$u->role->name, 'emerald'],
                    default => ['No Role', 'slate'],
                };
            }),
            Col::toggle('is_active', 'Active'),
            Col::date('last_login_at', 'Last Sign-In', true),
        ];
    }

    public function fields(?Model $record = null): array
    {
        $isEdit = $record && $record->exists;
        $actor = auth()->user();

        $roleQuery = Role::query()->orderBy('id');
        if (! $actor?->isSuperAdmin()) {
            $roleQuery->where('slug', '!=', Role::SUPER_ADMIN);
        }
        $roleOptions = $roleQuery->pluck('name', 'id')->all();

        $passwordField = Field::password('password', $isEdit ? 'New Password (optional)' : 'Password')
            ->help($isEdit ? 'Minimum 10 characters. Leave blank to keep existing password.' : 'Minimum 10 characters required.')
            ->section('Security & Credentials');

        if (! $isEdit) {
            $passwordField->required();
        }

        return [
            Field::text('name', 'Full Name')->required()->width('half')->section('Account Details'),
            Field::email('email', 'Email Address')
                ->required()
                ->rules([Rule::unique('users', 'email')->ignore($record?->getKey())])
                ->width('half')
                ->section('Account Details'),
            Field::text('phone', 'Phone Number')->rules('max:40')->width('half')->section('Account Details'),

            $passwordField,

            Field::select('role_id', 'Administrative Role', $roleOptions)->required()->aside(),
            Field::toggle('is_active', 'Account Active')->default(true)->aside(),
        ];
    }

    public function beforeSave(Model $record, Request $request, array &$validated): void
    {
        /** @var User $record */
        $actor = auth()->user();
        $this->authorizeRecord($record);

        if (! empty($validated['role_id'])) {
            $targetRole = Role::query()->find($validated['role_id']);
            if ($targetRole?->slug === Role::SUPER_ADMIN && (! $actor || ! $actor->isSuperAdmin())) {
                abort(403, 'Only a Super Administrator can assign the Super Administrator role.');
            }
        }

        if ($record->exists && $actor && $record->is($actor)) {
            if ($request->has('is_active') && ! $request->boolean('is_active')) {
                throw ValidationException::withMessages([
                    'is_active' => 'You cannot deactivate your own active session account.',
                ]);
            }
            if (isset($validated['role_id']) && (int) $validated['role_id'] !== (int) $record->role_id) {
                throw ValidationException::withMessages([
                    'role_id' => 'You cannot demote or reassign your own role.',
                ]);
            }
        }
    }

    public function saved(Model $record, Request $request, array $validated): void
    {
        if (! empty($validated['password'])) {
            $record->forceFill(['password' => Hash::make($validated['password'])])->save();
        }
    }
}
