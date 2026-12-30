@props([
    'name',
    'value' => '',
    'rows' => 10,
    'required' => false,
    'placeholder' => '',
])
<div
    x-data="{
        wrap(before, after = '', sample = 'text') {
            const el = this.$refs.textarea;
            if (!el) return;
            const s = el.selectionStart ?? 0;
            const e = el.selectionEnd ?? 0;
            const v = el.value;
            const sel = v.slice(s, e) || sample;
            el.value = v.slice(0, s) + before + sel + after + v.slice(e);
            el.focus();
            el.setSelectionRange(s + before.length, s + before.length + sel.length);
        },
        prefix(pre, sample = 'Heading') {
            const el = this.$refs.textarea;
            if (!el) return;
            const s = el.selectionStart ?? 0;
            const e = el.selectionEnd ?? 0;
            const v = el.value;
            const sel = v.slice(s, e) || sample;
            const nl = s > 0 && v[s - 1] !== '\n' ? '\n' : '';
            const out = sel.split('\n').map(l => pre + l).join('\n');
            el.value = v.slice(0, s) + nl + out + v.slice(e);
            el.focus();
        },
        link() {
            const el = this.$refs.textarea;
            if (!el) return;
            const s = el.selectionStart ?? 0;
            const e = el.selectionEnd ?? 0;
            const v = el.value;
            const label = v.slice(s, e) || 'link text';
            el.value = v.slice(0, s) + '[' + label + '](https://)' + v.slice(e);
            el.focus();
        }
    }"
    class="rounded-xl border border-slate-300 bg-white overflow-hidden focus-within:ring-2 focus-within:ring-royal-500/30 focus-within:border-royal-500 transition-all"
>
    <div class="flex flex-wrap items-center justify-between gap-2 px-3 py-1.5 bg-slate-50 border-b border-slate-200 text-xs">
        <div class="flex items-center gap-1">
            <button type="button" @click="wrap('**', '**', 'bold text')" title="Bold" class="px-2 py-1 rounded-md font-bold text-slate-700 hover:bg-slate-200/80 transition-colors cursor-pointer">
                <i data-lucide="bold" class="w-3.5 h-3.5"></i>
            </button>
            <button type="button" @click="wrap('*', '*', 'italic text')" title="Italic" class="px-2 py-1 rounded-md italic text-slate-700 hover:bg-slate-200/80 transition-colors cursor-pointer">
                <i data-lucide="italic" class="w-3.5 h-3.5"></i>
            </button>
            <button type="button" @click="prefix('## ', 'Section Heading')" title="Heading 2" class="px-2 py-1 rounded-md font-semibold text-slate-700 hover:bg-slate-200/80 transition-colors cursor-pointer">
                H2
            </button>
            <button type="button" @click="prefix('### ', 'Subheading')" title="Heading 3" class="px-2 py-1 rounded-md font-semibold text-slate-700 hover:bg-slate-200/80 transition-colors cursor-pointer">
                H3
            </button>
            <button type="button" @click="prefix('- ', 'List item')" title="Bullet list" class="px-2 py-1 rounded-md text-slate-700 hover:bg-slate-200/80 transition-colors cursor-pointer">
                <i data-lucide="list" class="w-3.5 h-3.5"></i>
            </button>
            <button type="button" @click="link()" title="Insert Link" class="px-2 py-1 rounded-md text-slate-700 hover:bg-slate-200/80 transition-colors cursor-pointer">
                <i data-lucide="link" class="w-3.5 h-3.5"></i>
            </button>
        </div>
        <span class="text-[11px] font-medium text-slate-500">Markdown supported</span>
    </div>

    <textarea
        x-ref="textarea"
        id="field-{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if($required) required @endif
        placeholder="{{ $placeholder }}"
        class="w-full px-3.5 py-2.5 text-sm text-navy-950 border-0 focus:outline-none focus:ring-0 resize-y font-mono leading-relaxed"
    >{{ old($name, $value) }}</textarea>
</div>
