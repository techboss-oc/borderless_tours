<?php

namespace App\Admin;

use Closure;

/** A list-table column of an admin resource. */
class Col
{
    public ?Closure $fn = null;

    public bool $primary = false;

    public array $map = [];

    public string $class = '';

    public function __construct(public string $type, public string $key, public string $label) {}

    /** Bold first column that links to the edit screen. */
    public static function text(string $key, string $label): static { return new static('text', $key, $label); }

    public static function image(string $key, string $label = ''): static { return new static('image', $key, $label); }

    /** Related value via dot path (e.g. destination.name). */
    public static function relation(string $path, string $label): static { return new static('relation', $path, $label); }

    public static function date(string $key, string $label, bool $time = false): static
    {
        $c = new static('date', $key, $label);
        $c->map = ['time' => $time];

        return $c;
    }

    public static function money(string $key, string $label, string $currencyKey = 'currency'): static
    {
        $c = new static('money', $key, $label);
        $c->map = ['currency' => $currencyKey];

        return $c;
    }

    public static function count(string $key, string $label): static { return new static('count', $key, $label); }

    /** Read-only yes/no dot. */
    public static function bool(string $key, string $label): static { return new static('bool', $key, $label); }

    /** Clickable on/off switch that posts to the toggle route. Boolean column required. */
    public static function toggle(string $key, string $label): static { return new static('toggle', $key, $label); }

    /** Badge mapped from the column value: ['value' => ['Label', 'green']]. */
    public static function badge(string $key, string $label, array $map): static
    {
        $c = new static('badge', $key, $label);
        $c->map = $map;

        return $c;
    }

    /** Computed plain text (escaped on output). */
    public static function computed(string $label, Closure $fn): static
    {
        $c = new static('computed', '_computed_'.md5($label), $label);
        $c->fn = $fn;

        return $c;
    }

    /** Computed badge: closure returns [label, colour]. */
    public static function badgeFn(string $label, Closure $fn): static
    {
        $c = new static('badgefn', '_badge_'.md5($label), $label);
        $c->fn = $fn;

        return $c;
    }

    public function primary(): static { $this->primary = true; return $this; }

    public function css(string $class): static { $this->class = $class; return $this; }
}
