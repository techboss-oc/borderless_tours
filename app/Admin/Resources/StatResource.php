<?php

namespace App\Admin\Resources;

use App\Admin\Col;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Stat;
use Illuminate\Database\Eloquent\Model;

class StatResource extends Resource
{
    public function key(): string { return 'stats'; }
    public function model(): string { return Stat::class; }
    public function permission(): string { return 'homepage'; }
    public function label(): string { return 'Homepage Statistics'; }
    public function singular(): string { return 'Statistic'; }
    public function icon(): string { return 'bar-chart-3'; }
    public function subtitle(): ?string { return 'Animated counter figures displayed on the homepage statistics showcase.'; }
    public function searchable(): array { return ['label']; }
    public function defaultSort(): array { return ['sort_order', 'asc']; }

    public function notice(): ?string
    {
        return 'Accuracy Note: Ensure every displayed figure reflects real company records, or switch "Visible on Homepage" OFF to hide individual counters.';
    }

    public function columns(): array
    {
        return [
            Col::text('label', 'Metric Label')->primary(),
            Col::computed('Displayed Figure', fn (Stat $s) => ($s->prefix ?? '').number_format((int) $s->value).($s->suffix ?? '')),
            Col::text('icon', 'Icon'),
            Col::toggle('is_visible', 'Visible'),
            Col::text('sort_order', 'Order'),
        ];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('label', 'Label')->required()->placeholder('Happy Travellers')->width('half')->section('Counter Configuration'),
            Field::number('value', 'Numeric Value')->required()->default(0)->width('half')->section('Counter Configuration'),
            Field::text('prefix', 'Prefix')->placeholder('$')->rules('max:10')->width('third')->section('Counter Configuration'),
            Field::text('suffix', 'Suffix')->placeholder('+ or %')->rules('max:10')->width('third')->section('Counter Configuration'),
            Field::text('icon', 'Lucide Icon Name')->placeholder('globe')->rules('max:40')->width('third')->section('Counter Configuration'),

            Field::toggle('is_visible', 'Visible on Homepage')->default(true)->aside(),
            Field::number('sort_order', 'Sort Order')->default(0)->aside(),
        ];
    }
}
