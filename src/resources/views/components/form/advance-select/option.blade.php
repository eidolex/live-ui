@props(['value', 'label'])

<li
    {{ $attributes->merge([
            'x-on:click' => 'selectOption($event.currentTarget.dataset)',
            'x-bind:data-checked' => "selected === '{$value}'",
            'data-value' => $value,
            'data-label' => $label,
        ])->twMerge(
            "group/item data-[selected=true]:bg-accent data-[selected=true]:text-accent-foreground [&_svg:not([class*='text-'])]:text-muted-foreground relative flex cursor-default items-center gap-2 rounded-sm px-2 py-1.5 text-sm outline-hidden select-none data-[disabled=true]:pointer-events-none data-[disabled=true]:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*='size-'])]:size-4",
        ) }}>
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
        class="lucide lucide-check mr-2 size-4 opacity-0 group-data-[checked=true]/item:opacity-100" aria-hidden="true">
        <path d="M20 6 9 17l-5-5"></path>
    </svg>
    {{ $slot }}
</li>
