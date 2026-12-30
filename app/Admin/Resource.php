<?php

namespace App\Admin;

use App\Admin\Resources\BannerResource;
use App\Admin\Resources\BlogCategoryResource;
use App\Admin\Resources\BlogPostResource;
use App\Admin\Resources\BlogTagResource;
use App\Admin\Resources\DestinationResource;
use App\Admin\Resources\GalleryResource;
use App\Admin\Resources\LegalPageResource;
use App\Admin\Resources\PrivateTransferResource;
use App\Admin\Resources\RegionResource;
use App\Admin\Resources\StatResource;
use App\Admin\Resources\TestimonialResource;
use App\Admin\Resources\TourCategoryResource;
use App\Admin\Resources\UaeVisaDealResource;
use App\Admin\Resources\UserResource;
use App\Admin\Resources\VisaServiceResource;
use App\Services\ImageService;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

abstract class Resource
{
    /** @return array<string, class-string<self>> */
    public static function registry(): array
    {
        return [
            'tour-categories' => TourCategoryResource::class,
            'destinations' => DestinationResource::class,
            'regions' => RegionResource::class,
            'visa-services' => VisaServiceResource::class,
            'uae-visa-deals' => UaeVisaDealResource::class,
            'private-transfers' => PrivateTransferResource::class,
            'testimonials' => TestimonialResource::class,
            'gallery' => GalleryResource::class,
            'blog-posts' => BlogPostResource::class,
            'blog-categories' => BlogCategoryResource::class,
            'blog-tags' => BlogTagResource::class,
            'legal-pages' => LegalPageResource::class,
            'stats' => StatResource::class,
            'banners' => BannerResource::class,
            'users' => UserResource::class,
        ];
    }

    public static function resolve(string $key): ?self
    {
        $map = static::registry();

        return isset($map[$key]) ? app($map[$key]) : null;
    }

    abstract public function key(): string;

    /** @return class-string<Model> */
    abstract public function model(): string;

    abstract public function permission(): string;

    abstract public function label(): string;

    abstract public function singular(): string;

    public function icon(): string
    {
        return 'folder';
    }

    public function subtitle(): ?string
    {
        return null;
    }

    /** Optional compliance or editorial warning banner displayed on list and form views. */
    public function notice(): ?string
    {
        return null;
    }

    /** @return array<int, string> */
    public function searchable(): array
    {
        return ['title'];
    }

    /** @return array<int, string> */
    public function with(): array
    {
        return [];
    }

    /** @return array<int, string> */
    public function withCount(): array
    {
        return [];
    }

    /** @return array{0: string, 1: string} */
    public function defaultSort(): array
    {
        return ['id', 'desc'];
    }

    public function perPage(): int
    {
        return 20;
    }

    /**
     * Filter definitions keyed by query parameter:
     * ['region_id' => ['label' => 'All Regions', 'options' => [id => name], 'apply' => optional fn($q, $v)]]
     *
     * @return array<string, array{label:string, options:array<string|int,string>, apply?:\Closure}>
     */
    public function filters(): array
    {
        return [];
    }

    /** @return array<int, Col> */
    abstract public function columns(): array;

    /** @return array<int, Field> */
    abstract public function fields(?Model $record = null): array;

    public function canCreate(): bool
    {
        return true;
    }

    public function canDelete(Model $record): bool
    {
        return true;
    }

    public function authorizeRecord(Model $record): void
    {
        // Override in subclasses (e.g. UserResource) for record-level authorization.
    }

    public function publicUrl(Model $record): ?string
    {
        return null;
    }

    public function newModel(): Model
    {
        $class = $this->model();

        return new $class;
    }

    public function baseQuery(): Builder
    {
        $class = $this->model();

        return $class::query();
    }

    public function findRecord(int|string $id): Model
    {
        $query = $this->baseQuery();
        if (ctype_digit((string) $id)) {
            $found = (clone $query)->whereKey($id)->first();
            if ($found) {
                return $found;
            }
        }

        $table = $this->newModel()->getTable();
        if (Schema::hasColumn($table, 'slug')) {
            $found = (clone $query)->where('slug', (string) $id)->first();
            if ($found) {
                return $found;
            }
        }

        abort(404);
    }

    public function recordTitle(Model $record): string
    {
        foreach (['title', 'name', 'label', 'email'] as $attr) {
            if (! empty($record->{$attr})) {
                return (string) $record->{$attr};
            }
        }

        return '#'.$record->getKey();
    }

    public function prepareRequest(Request $request, ?Model $record = null): void
    {
        foreach ($this->fields($record) as $field) {
            if ($field->type === 'lines' && is_array($request->input($field->name))) {
                $request->merge([$field->name => implode("\n", $request->input($field->name))]);
            }
        }
    }

    /** @return array<string, mixed> */
    public function rules(Request $request, ?Model $record = null): array
    {
        $table = $this->newModel()->getTable();
        $ignoreId = $record?->exists ? $record->getKey() : null;
        $rules = [];

        foreach ($this->fields($record) as $field) {
            $fieldRules = $field->validation($table, $ignoreId);

            // Allow updating a record that already has a stored required image without re-uploading it.
            if (
                $field->type === 'image'
                && $field->required
                && $record?->exists
                && filled($record->{$field->name})
                && ! $request->boolean('remove_'.$field->name)
            ) {
                $fieldRules[$field->name] = array_map(
                    fn ($r) => $r === 'required' ? 'nullable' : $r,
                    $fieldRules[$field->name]
                );
            }

            foreach ($fieldRules as $key => $ruleList) {
                $rules[$key] = $ruleList;
            }
        }

        return $rules;
    }

    public function beforeSave(Model $record, Request $request, array &$validated): void
    {
        // Hook for subclasses before filling/saving.
    }

    public function saved(Model $record, Request $request, array $validated): void
    {
        // Hook for subclasses after saving (e.g. syncing pivot tags or hashed passwords).
    }

    public function fillAndSave(Model $record, Request $request, array $validated): Model
    {
        $this->beforeSave($record, $request, $validated);

        $table = $record->getTable();
        $images = app(ImageService::class);
        $isNew = ! $record->exists;

        foreach ($this->fields($record) as $field) {
            if ($field->virtual) {
                continue;
            }

            if (! Schema::hasColumn($table, $field->name)) {
                continue;
            }

            switch ($field->type) {
                case 'toggle':
                    if ($request->has($field->name)) {
                        $record->{$field->name} = $request->boolean($field->name);
                    } elseif ($isNew) {
                        $record->{$field->name} = (bool) ($field->default ?? false);
                    }
                    break;

                case 'lines':
                    if ($request->exists($field->name)) {
                        $record->{$field->name} = lines($request->input($field->name));
                    } elseif ($isNew) {
                        $record->{$field->name} = [];
                    }
                    break;

                case 'faqs':
                    if ($request->exists($field->name)) {
                        $raw = (array) $request->input($field->name, []);
                        $clean = [];
                        foreach ($raw as $item) {
                            $q = trim((string) ($item['question'] ?? ''));
                            $a = trim((string) ($item['answer'] ?? ''));
                            if ($q !== '' || $a !== '') {
                                $clean[] = ['question' => $q, 'answer' => $a];
                            }
                        }
                        $record->{$field->name} = $clean;
                    } elseif ($isNew) {
                        $record->{$field->name} = [];
                    }
                    break;

                case 'image':
                    if ($request->boolean('remove_'.$field->name) && $record->{$field->name}) {
                        $images->delete($record->{$field->name});
                        $record->{$field->name} = null;
                    }
                    if ($request->hasFile($field->name)) {
                        if ($record->{$field->name}) {
                            $images->delete($record->{$field->name});
                        }
                        $record->{$field->name} = $images->store($request->file($field->name), $field->dir);
                    }
                    break;

                case 'gallery':
                    $existing = array_values(array_filter((array) ($record->{$field->name} ?? [])));
                    if ($request->has($field->name.'_present') || $request->has($field->name.'_keep')) {
                        $keep = array_values(array_filter((array) $request->input($field->name.'_keep', [])));
                        foreach (array_diff($existing, $keep) as $removed) {
                            $images->delete($removed);
                        }
                        $existing = array_values(array_intersect($existing, $keep));
                    }
                    if ($request->hasFile($field->name.'_new')) {
                        foreach ((array) $request->file($field->name.'_new') as $file) {
                            if ($file) {
                                $existing[] = $images->store($file, $field->dir);
                            }
                        }
                    }
                    $record->{$field->name} = $existing;
                    break;

                default:
                    if (array_key_exists($field->name, $validated)) {
                        $val = $validated[$field->name];
                        if (in_array($field->type, ['number', 'money'], true) && ($val === '' || $val === null) && ! $field->required) {
                            // Preserve non-nullable integer defaults such as sort_order = 0 when left empty.
                            if ($field->default !== null) {
                                $val = $field->default;
                            }
                        }
                        $record->{$field->name} = $val;
                    } elseif ($isNew && $field->default !== null) {
                        $record->{$field->name} = $field->default;
                    }
                    break;
            }
        }

        $record->save();

        $this->saved($record, $request, $validated);

        return $record;
    }

    public function deleteRecord(Model $record): void
    {
        $this->authorizeRecord($record);

        if (! $this->canDelete($record)) {
            abort(422, 'This record cannot be deleted.');
        }

        $usesSoftDeletes = in_array(SoftDeletes::class, class_uses_recursive($record::class), true);
        if (! $usesSoftDeletes) {
            $images = app(ImageService::class);
            foreach ($this->fields($record) as $field) {
                if ($field->type === 'image' && ! empty($record->{$field->name})) {
                    $images->delete($record->{$field->name});
                } elseif ($field->type === 'gallery' && is_array($record->{$field->name})) {
                    foreach ($record->{$field->name} as $path) {
                        $images->delete($path);
                    }
                }
            }
        }

        $record->delete();
    }

    /** @return array<int, string> */
    public function toggleableColumns(): array
    {
        $cols = [];
        foreach ($this->columns() as $col) {
            if ($col->type === 'toggle') {
                $cols[] = $col->key;
            }
        }
        foreach ($this->fields() as $field) {
            if ($field->type === 'toggle') {
                $cols[] = $field->name;
            }
        }

        return array_values(array_unique($cols));
    }

    public function fieldValue(Field $field, ?Model $record): mixed
    {
        if (! $record || ! $record->exists) {
            return $field->default;
        }

        $val = $record->{$field->name} ?? null;

        if ($field->type === 'lines') {
            return is_array($val) ? implode("\n", $val) : (string) ($val ?? '');
        }
        if ($field->type === 'date' && $val instanceof CarbonInterface) {
            return $val->format('Y-m-d');
        }
        if ($field->type === 'datetime' && $val instanceof CarbonInterface) {
            return $val->format('Y-m-d\TH:i');
        }

        return $val;
    }
}
