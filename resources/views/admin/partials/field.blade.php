@php
    /** @var \App\Admin\Field $field */
    /** @var \App\Admin\Resource $resource */
    /** @var \Illuminate\Database\Eloquent\Model $record */
    $val = old($field->name, $resource->fieldValue($field, $record));
    $colSpan = match ($field->width) {
        'half' => 'sm:col-span-3',
        'third' => 'sm:col-span-2',
        default => 'sm:col-span-6',
    };
@endphp

<div class="{{ $field->aside ? '' : $colSpan }}">
    @if($field->type === 'toggle')
        <label class="flex items-start gap-3 cursor-pointer select-none p-3 rounded-xl border border-slate-200/80 bg-slate-50/70 hover:bg-slate-50 transition-colors">
            <input type="hidden" name="{{ $field->name }}" value="0">
            <input
                type="checkbox"
                name="{{ $field->name }}"
                value="1"
                @checked((bool) $val)
                class="mt-0.5 h-4 w-4 rounded border-slate-300 text-royal-600 focus:ring-royal-500"
            >
            <span class="text-sm">
                <span class="font-semibold text-navy-900 block">{{ $field->label }}</span>
                @if($field->help)
                    <span class="text-xs text-slate-500 block mt-0.5">{{ $field->help }}</span>
                @endif
            </span>
        </label>
    @elseif($field->type === 'image')
        <div>
            <label for="field-{{ $field->name }}" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                {{ $field->label }}
                @if($field->required && empty($record->{$field->name}))
                    <span class="text-rose-500">*</span>
                @endif
            </label>

            @if(!empty($record->{$field->name}))
                <div class="mb-3 rounded-xl overflow-hidden border border-slate-200 bg-slate-100">
                    <img src="{{ media_url($record->{$field->name}) }}" alt="{{ $field->label }}" class="w-full h-36 object-cover">
                    <label class="flex items-center gap-2 px-3 py-2 bg-white border-t border-slate-200 text-xs text-rose-600 font-medium cursor-pointer">
                        <input type="checkbox" name="remove_{{ $field->name }}" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                        <span>Remove current image</span>
                    </label>
                </div>
            @endif

            <input
                id="field-{{ $field->name }}"
                type="file"
                name="{{ $field->name }}"
                accept="image/jpeg,image/png,image/webp"
                class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-royal-50 file:text-royal-700 hover:file:bg-royal-100 cursor-pointer"
            >
            <p class="mt-1 text-[11px] text-slate-500">{{ $field->help ?? 'JPG, PNG or WebP (max 6 MB). Auto-converted & resized.' }}</p>
        </div>
    @elseif($field->type === 'gallery')
        @php
            $existingGallery = is_array($record->{$field->name} ?? null) ? $record->{$field->name} : [];
        @endphp
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-2">{{ $field->label }}</label>
            <input type="hidden" name="{{ $field->name }}_present" value="1">

            @if(count($existingGallery))
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-3">
                    @foreach($existingGallery as $gPath)
                        <label class="relative group rounded-xl overflow-hidden border border-slate-200 bg-slate-50 block cursor-pointer">
                            <img src="{{ media_url($gPath) }}" alt="Gallery item" class="w-full h-24 object-cover">
                            <div class="px-2.5 py-1.5 bg-white border-t border-slate-200 flex items-center gap-1.5 text-xs text-slate-700">
                                <input type="checkbox" name="{{ $field->name }}_keep[]" value="{{ $gPath }}" checked class="rounded border-slate-300 text-royal-600">
                                <span>Keep</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            @endif

            <input
                type="file"
                name="{{ $field->name }}_new[]"
                multiple
                accept="image/jpeg,image/png,image/webp"
                class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-royal-50 file:text-royal-700 hover:file:bg-royal-100 cursor-pointer"
            >
            <p class="mt-1 text-[11px] text-slate-500">Select one or multiple photos (JPG, PNG, WebP). Uncheck "Keep" above to remove existing photos.</p>
        </div>
    @elseif($field->type === 'faqs')
        @php
            $faqItems = old($field->name, is_array($record->{$field->name} ?? null) ? $record->{$field->name} : []);
            $faqJson = json_encode(array_values($faqItems ?: [['question' => '', 'answer' => '']]));
        @endphp
        <div x-data="{ items: {{ $faqJson }} }">
            <div class="flex items-center justify-between mb-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600">{{ $field->label }}</label>
                <button
                    type="button"
                    @click="items.push({ question: '', answer: '' })"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-royal-50 text-royal-700 hover:bg-royal-100 cursor-pointer"
                >
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Add Question</span>
                </button>
            </div>
            <div class="space-y-3">
                <template x-for="(faq, idx) in items" :key="idx">
                    <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-slate-500" x-text="'Q&A #' + (idx + 1)"></span>
                            <button type="button" @click="items.splice(idx, 1)" class="text-xs text-rose-600 hover:text-rose-700 font-medium cursor-pointer">
                                Remove
                            </button>
                        </div>
                        <input
                            type="text"
                            :name="'{{ $field->name }}[' + idx + '][question]'"
                            x-model="faq.question"
                            placeholder="Question"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500"
                        >
                        <textarea
                            rows="2"
                            :name="'{{ $field->name }}[' + idx + '][answer]'"
                            x-model="faq.answer"
                            placeholder="Answer"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500"
                        ></textarea>
                    </div>
                </template>
            </div>
        </div>
    @elseif($field->type === 'markdown')
        <div>
            <label for="field-{{ $field->name }}" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                {{ $field->label }}
                @if($field->required) <span class="text-rose-500">*</span> @endif
            </label>
            @include('admin.partials.markdown-editor', [
                'name' => $field->name,
                'value' => $val,
                'rows' => $field->rows,
                'required' => $field->required,
                'placeholder' => $field->placeholder ?? '',
            ])
            @if($field->help)
                <p class="mt-1 text-xs text-slate-500">{{ $field->help }}</p>
            @endif
        </div>
    @elseif(in_array($field->type, ['textarea', 'lines'], true))
        <div>
            <label for="field-{{ $field->name }}" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                {{ $field->label }}
                @if($field->required) <span class="text-rose-500">*</span> @endif
            </label>
            <textarea
                id="field-{{ $field->name }}"
                name="{{ $field->name }}"
                rows="{{ $field->rows }}"
                @if($field->required) required @endif
                placeholder="{{ $field->placeholder }}"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500"
            >{{ $val }}</textarea>
            @if($field->help)
                <p class="mt-1 text-xs text-slate-500">{{ $field->help }}</p>
            @endif
        </div>
    @elseif(in_array($field->type, ['select', 'belongsTo'], true))
        @php $opts = $field->optionList(); @endphp
        <div>
            <label for="field-{{ $field->name }}" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                {{ $field->label }}
                @if($field->required) <span class="text-rose-500">*</span> @endif
            </label>
            <select
                id="field-{{ $field->name }}"
                name="{{ $field->name }}"
                @if($field->required) required @endif
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500"
            >
                @if(!$field->required || $field->type === 'belongsTo')
                    <option value="">— Select —</option>
                @endif
                @foreach($opts as $optVal => $optLabel)
                    <option value="{{ $optVal }}" @selected((string) $val === (string) $optVal)>{{ $optLabel }}</option>
                @endforeach
            </select>
            @if($field->help)
                <p class="mt-1 text-xs text-slate-500">{{ $field->help }}</p>
            @endif
        </div>
    @else
        @php
            $htmlType = match ($field->type) {
                'email' => 'email',
                'url' => 'url',
                'password' => 'password',
                'number', 'money' => 'number',
                'date' => 'date',
                'datetime' => 'datetime-local',
                default => 'text',
            };
        @endphp
        <div>
            <label for="field-{{ $field->name }}" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                {{ $field->label }}
                @if($field->required) <span class="text-rose-500">*</span> @endif
            </label>
            <input
                id="field-{{ $field->name }}"
                type="{{ $htmlType }}"
                name="{{ $field->name }}"
                value="{{ $field->type === 'password' ? '' : $val }}"
                @if(in_array($field->type, ['number', 'money'], true)) step="{{ $field->step }}" min="0" @endif
                @if($field->required) required @endif
                placeholder="{{ $field->placeholder }}"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500"
            >
            @if($field->help)
                <p class="mt-1 text-xs text-slate-500">{{ $field->help }}</p>
            @endif
        </div>
    @endif

    @error($field->name)
        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
    @enderror
</div>
