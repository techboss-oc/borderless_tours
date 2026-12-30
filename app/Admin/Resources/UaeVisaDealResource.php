<?php

namespace App\Admin\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class UaeVisaDealResource extends VisaServiceResource
{
    public function key(): string { return 'uae-visa-deals'; }
    public function label(): string { return 'UAE Visa Deals'; }
    public function singular(): string { return 'UAE Visa Deal'; }
    public function icon(): string { return 'sparkles'; }
    public function subtitle(): ?string { return 'Dedicated UAE tourist visas, express packages and in-country extensions.'; }

    public function notice(): ?string
    {
        return 'UAE Visa Compliance Reminder: Do not state or imply guaranteed visa approval or guaranteed embassy turnaround times. Clearly note that visa issuance and processing rest solely with UAE immigration authorities.';
    }

    public function baseQuery(): Builder
    {
        return parent::baseQuery()->where('is_uae_deal', true);
    }

    public function filters(): array
    {
        return [
            'is_published' => [
                'label' => 'All Statuses',
                'options' => ['1' => 'Published', '0' => 'Draft'],
            ],
        ];
    }

    public function fields(?Model $record = null): array
    {
        $fields = parent::fields($record);
        foreach ($fields as $field) {
            if ($field->name === 'is_uae_deal') {
                $field->default(true);
            }
            if ($field->name === 'country') {
                $field->default('United Arab Emirates');
            }
        }

        return $fields;
    }

    public function beforeSave(Model $record, Request $request, array &$validated): void
    {
        if (! $record->exists && ! $request->has('is_uae_deal')) {
            $record->is_uae_deal = true;
        }
        if (! $record->exists && empty($validated['country'])) {
            $validated['country'] = 'United Arab Emirates';
        }
    }
}
