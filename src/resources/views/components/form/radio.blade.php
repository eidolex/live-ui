@props(['label'])

@php
    $labelAttributes = '';

    $defaultClass =
        'flex items-center gap-2 text-sm leading-none font-medium select-none group-data-[disabled=true]:pointer-events-none group-data-[disabled=true]:opacity-50 group-has-disabled:cursor-not-allowed group-has-disabled:opacity-50 select-none cursor-pointer';

    if (is_string($label)) {
        $labelAttributes = 'class="' . $defaultClass . '"';
    } else {
        $labelAttributes = $label->attributes->merge([
            'class' => $defaultClass,
        ]);
    }

@endphp

<label class="flex items-center gap-3 group">
    <input type="radio" {{ $attributes->merge(['class' => 'sr-only peer']) }} />

    <div role="radio"
        class="border-input text-primary peer-focus-visible:border-ring peer-focus-visible:ring-ring/50 aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive dark:bg-input/30 aspect-square size-4 shrink-0 rounded-full border shadow-xs transition-[color,box-shadow] outline-none peer-focus-visible:ring-[3px] cursor-pointer peer-disabled:cursor-not-allowed peer-disabled:opacity-50 flex items-center justify-center">
        <div class="relative items-center justify-center hidden group-has-checked:flex">
            <x-live-ui::icons.circle
                class="fill-primary absolute top-1/2 left-1/2 size-2 -translate-x-1/2 -translate-y-1/2" />
        </div>
    </div>

    <span {!! $labelAttributes !!}>{{ $label }}</span>
</label>
