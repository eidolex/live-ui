@props(['label'])

@php
    $labelAttributes = '';

    $defaultClass =
        'flex items-center gap-2 text-sm leading-none font-medium select-none group-data-[disabled=true]:pointer-events-none group-data-[disabled=true]:opacity-50 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 select-none cursor-pointer';

    if (is_string($label)) {
        $labelAttributes = 'class="' . $defaultClass . '"';
    } else {
        $labelAttributes = $label->attributes->merge([
            'class' => $defaultClass,
        ]);
    }

@endphp

<label class="flex items-center gap-3 group">
    <input type="checkbox" {{ $attributes->merge(['class' => 'sr-only peer']) }} />

    <div data-role="checkbox"
        class="border-input dark:bg-input/30 peer-checked:bg-primary peer-checked:text-primary-foreground dark:peer-checked:bg-primary peer-checked:border-primary peer-focus-visible:border-ring peer-focus-visible:ring-ring/50 aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive size-4 shrink-0 rounded-[4px] border shadow-xs transition-shadow outline-none peer-focus-visible:ring-[3px] cursor-pointer peer-disabled:cursor-not-allowed peer-disabled:opacity-50">
        <span class="place-content-center text-current transition-none hidden group-has-checked:grid">
            <x-live-ui::icons.check class="size-3.5" />
        </span>
    </div>

    <span {!! $labelAttributes !!}>{{ $label }}</span>
</label>
