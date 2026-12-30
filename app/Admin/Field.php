<?php

namespace App\Admin;

use Closure;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

/**
 * Describes one form field of an admin resource. Build with the static constructors, chain the modifiers:
 *
 *   Field::text('title')->required()->help('Shown as the page heading')
 *   Field::belongsTo('destination_id', 'Destination', Destination::class)->width('half')
 */
class Field
{
    public ?string $label = null;

    public bool $required = false;

    public array|string $extraRules = [];

    public mixed $options = [];

    public mixed $default = null;

    public ?string $help = null;

    public ?string $placeholder = null;

    /** full | half | third */
    public string $width = 'full';

    /** Render in the right-hand "Publishing" column. */
    public bool $aside = false;

    public ?string $section = null;

    /** Virtual fields are validated/rendered but not written to the model's own columns (handled in Resource::saved). */
    public bool $virtual = false;

    public ?string $relatedModel = null;

    public string $relatedLabel = 'name';

    public string $dir = 'uploads';

    public int $rows = 4;

    public string $step = '1';

    public function __construct(public string $type, public string $name, ?string $label = null)
    {
        $this->label = $label ?? str($name)->replace('_', ' ')->title()->toString();
    }

    public static function make(string $type, string $name, ?string $label = null): static
    {
        return new static($type, $name, $label);
    }

    public static function text(string $name, ?string $label = null): static { return new static('text', $name, $label); }

    public static function email(string $name = 'email', ?string $label = null): static { return new static('email', $name, $label); }

    public static function url(string $name, ?string $label = null): static { return new static('url', $name, $label); }

    public static function password(string $name = 'password', ?string $label = null): static { return (new static('password', $name, $label))->virtual(); }

    public static function slug(string $name = 'slug', ?string $label = 'Slug (URL)'): static
    {
        return (new static('slug', $name, $label))->help('Leave blank to generate automatically from the title.');
    }

    public static function textarea(string $name, ?string $label = null, int $rows = 4): static
    {
        $f = new static('textarea', $name, $label);
        $f->rows = $rows;

        return $f;
    }

    public static function markdown(string $name, ?string $label = null, int $rows = 10): static
    {
        $f = new static('markdown', $name, $label);
        $f->rows = $rows;

        return $f;
    }

    public static function lines(string $name, ?string $label = null, int $rows = 5): static
    {
        $f = new static('lines', $name, $label);
        $f->rows = $rows;

        return $f->help('One item per line.');
    }

    public static function number(string $name, ?string $label = null, string $step = '1'): static
    {
        $f = new static('number', $name, $label);
        $f->step = $step;

        return $f;
    }

    public static function money(string $name, ?string $label = null): static
    {
        $f = new static('money', $name, $label);
        $f->step = '0.01';

        return $f;
    }

    public static function select(string $name, ?string $label, array|Closure $options): static
    {
        $f = new static('select', $name, $label);
        $f->options = $options;

        return $f;
    }

    public static function currency(string $name = 'currency', ?string $label = 'Currency'): static
    {
        return static::select($name, $label, fn () => collect(array_keys(config('borderless.currencies')))->mapWithKeys(fn ($c) => [$c => $c])->all())->default('USD');
    }

    public static function toggle(string $name, ?string $label = null): static { return new static('toggle', $name, $label); }

    public static function date(string $name, ?string $label = null): static { return new static('date', $name, $label); }

    public static function datetime(string $name, ?string $label = null): static { return new static('datetime', $name, $label); }

    public static function image(string $name, ?string $label = null, string $dir = 'uploads'): static
    {
        $f = new static('image', $name, $label);
        $f->dir = $dir;

        return $f;
    }

    public static function gallery(string $name, ?string $label = null, string $dir = 'uploads'): static
    {
        $f = new static('gallery', $name, $label);
        $f->dir = $dir;

        return $f;
    }

    public static function faqs(string $name = 'faqs', ?string $label = 'Frequently asked questions'): static { return new static('faqs', $name, $label); }

    public static function belongsTo(string $name, ?string $label, string $model, string $labelColumn = 'name'): static
    {
        $f = new static('belongsTo', $name, $label);
        $f->relatedModel = $model;
        $f->relatedLabel = $labelColumn;

        return $f;
    }

    public static function tags(string $name = 'tags', ?string $label = 'Tags'): static
    {
        return (new static('tags', $name, $label))->virtual()->help('Comma separated – new tags are created automatically.');
    }

    // ---- modifiers -------------------------------------------------------------------------------------------

    public function required(bool $v = true): static { $this->required = $v; return $this; }

    public function rules(array|string $rules): static { $this->extraRules = $rules; return $this; }

    public function help(?string $v): static { $this->help = $v; return $this; }

    public function placeholder(?string $v): static { $this->placeholder = $v; return $this; }

    public function width(string $w): static { $this->width = $w; return $this; }

    public function aside(bool $v = true): static { $this->aside = $v; return $this; }

    public function section(?string $s): static { $this->section = $s; return $this; }

    public function virtual(bool $v = true): static { $this->virtual = $v; return $this; }

    public function default(mixed $v): static { $this->default = $v; return $this; }

    public function dir(string $d): static { $this->dir = $d; return $this; }

    public function rowsCount(int $n): static { $this->rows = $n; return $this; }

    // ---- helpers ---------------------------------------------------------------------------------------------

    public function isFile(): bool
    {
        return in_array($this->type, ['image', 'gallery'], true);
    }

    /** @return array<string,string> value => label */
    public function optionList(): array
    {
        if ($this->type === 'belongsTo') {
            return ($this->relatedModel)::query()->orderBy($this->relatedLabel)->pluck($this->relatedLabel, 'id')->all();
        }
        $o = $this->options instanceof Closure ? ($this->options)() : $this->options;

        return (array) $o;
    }

    /** Laravel validation rules for this field. @return array<string,mixed> keyed by input name */
    public function validation(string $table, mixed $ignoreId = null): array
    {
        $base = $this->required ? ['required'] : ['nullable'];
        $name = $this->name;
        $extra = is_string($this->extraRules) ? ($this->extraRules === '' ? [] : explode('|', $this->extraRules)) : $this->extraRules;

        switch ($this->type) {
            case 'text':
                $rules = [...$base, 'string', 'max:255'];
                break;
            case 'email':
                $rules = [...$base, 'email:rfc', 'max:255'];
                break;
            case 'url':
                $rules = [...$base, 'url', 'max:500'];
                break;
            case 'password':
                $rules = [...$base, 'string', 'min:10', 'max:100'];
                break;
            case 'slug':
                $rules = ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique($table, $name)->ignore($ignoreId)];
                break;
            case 'textarea':
            case 'markdown':
            case 'lines':
                $rules = [...$base, 'string', 'max:65000'];
                break;
            case 'number':
                $rules = [...$base, 'numeric', 'min:0', 'max:4294967295'];
                break;
            case 'money':
                $rules = [...$base, 'numeric', 'min:0', 'max:9999999999'];
                break;
            case 'select':
                $rules = [...$base, Rule::in(array_map('strval', array_keys($this->optionList())))];
                break;
            case 'toggle':
                $rules = ['nullable', 'boolean'];
                break;
            case 'date':
                $rules = [...$base, 'date'];
                break;
            case 'datetime':
                $rules = [...$base, 'date'];
                break;
            case 'belongsTo':
                $related = new ($this->relatedModel);
                $rules = [...$base, 'integer', Rule::exists($related->getTable(), $related->getKeyName())];
                break;
            case 'tags':
                $rules = ['nullable', 'string', 'max:1000'];
                break;
            case 'image':
                return [
                    $name => [...$base, 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144', ...$extra],
                    'remove_'.$name => ['nullable', 'boolean'],
                ];
            case 'gallery':
                return [
                    $name.'_new' => ['nullable', 'array', 'max:30'],
                    $name.'_new.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
                    $name.'_keep' => ['nullable', 'array'],
                    $name.'_keep.*' => ['string', 'max:500'],
                ];
            case 'faqs':
                return [
                    $name => ['nullable', 'array', 'max:50'],
                    $name.'.*.question' => ['nullable', 'string', 'max:500'],
                    $name.'.*.answer' => ['nullable', 'string', 'max:5000'],
                ];
            default:
                $rules = [...$base, 'string'];
        }

        return [$name => [...$rules, ...$extra]];
    }

    public function isColumnBacked(string $table): bool
    {
        return ! $this->virtual && Schema::hasColumn($table, $this->name);
    }
}
