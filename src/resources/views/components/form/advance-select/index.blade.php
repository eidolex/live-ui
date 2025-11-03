@props(['name', 'value', 'placeholder' => 'Select an option', 'searchPlaceholder' => 'Search'])

<div x-data="{
    open: false,
    search: '',
    selected: '{{ $value ?? '' }}',
    selectedText: '',
    currentHighlightIndex: 0,
    popoverPosition: 'bottom',
    toggle() { this.open = !this.open },
    selectOption(data) {
        this.selected = data.value;
        this.selectedText = data.label;
        this.open = false;
        $dispatch('selected', data);
    },
    moveHighlight(direction) {
        const length = this.$refs.select.children.length;

        if (length === 0) return;

        const currentIndex = this.currentHighlightIndex;
        const newIndex = this.popoverPosition == 'top' ? currentIndex - direction : currentIndex + direction;

        if (newIndex < 0) {
            this.currentHighlightIndex = 0
        } else if (newIndex >= length) {
            this.currentHighlightIndex = length - 1;
        } else {
            this.currentHighlightIndex = newIndex;
        }

        this.$refs.select.children[currentIndex].dataset.selected = false;
        this.$refs.select.children[this.currentHighlightIndex].dataset.selected = true;

        this.$refs.select.children[this.currentHighlightIndex].scrollIntoView({
            behavior: 'smooth',
            block: 'nearest',
        });
    },
    selectHighlight() {
        const selected = this.$refs.select.children[this.currentHighlightIndex];
        selected.click();
    },
    popoverPositionCalculate() {
        if (window.innerHeight * 0.75 < (this.$refs.popoverButton.getBoundingClientRect().top + this.$refs.popoverButton.offsetHeight)) {
            this.popoverPosition = 'top';
        } else {
            this.popoverPosition = 'bottom';
        }
    },
    init() {
        this.$watch('open', value => {
            if (value) {
                this.popoverPositionCalculate();
            }
        });
    },
}" class="relative" x-modelable="selceted" {{ $attributes->only('x-model') }}>
    <!-- Hidden input(s) -->
    <input type="hidden" name="{{ $name }}" x-bind:value="selected" {{ $attributes->only('wire:model') }}>
    <!-- Button -->

    @php
        $buttonAttributes = $attributes
            ->filter(fn($value, $key) => !in_array($key, ['wire:model', 'x-model', 'x-on:click', 'x-ref', 'type']))
            ->twMerge(
                "border-input data-[placeholder]:text-muted-foreground [&_svg:not([class*='text-'])]:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive dark:bg-input/30 dark:hover:bg-input/50 flex items-center justify-between gap-2 rounded-md border bg-transparent px-3 py-2 text-sm whitespace-nowrap shadow-xs transition-[color,box-shadow] outline-none focus-visible:ring-[3px] disabled:cursor-not-allowed disabled:opacity-50 data-[size=default]:h-9 data-[size=sm]:h-8 *:data-[slot=select-value]:line-clamp-1 *:data-[slot=select-value]:flex *:data-[slot=select-value]:items-center *:data-[slot=select-value]:gap-2 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*='size-'])]:size-4 w-full",
            );
    @endphp
    <button type="button" x-on:click="toggle" x-ref="popoverButton" {{ $buttonAttributes }}>
        <template x-if="!selected">
            <span x-text="'{{ $placeholder }}'" class="text-muted-foreground truncate"></span>
        </template>
        <template x-if="selected">
            <span x-text="selectedText" class="text-gray-700 truncate"></span>
        </template>

        <x-live-ui::icons.chevron-down class="w-4 h-4 text-gray-400" aria-hidden="true"
            data-slot="native-select-icon" />
    </button>
    <!-- Dropdown -->
    <div x-cloak x-show="open" x-trap.inert="open" x-on:click.away="open = false"
        x-bind:class="{
            'bottom-full mb-2 flex-col-reverse': popoverPosition == 'top',
            'top-full flex-col mt-2': popoverPosition ==
                'bottom'
        }"
        class="absolute w-full bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-auto z-50 flex">
        <!-- Search -->
        <div class="flex h-9 items-center gap-2 px-3">
            <x-live-ui::icons.search class="size-4 shrink-0 opacity-50" />
            <input x-ref="input" type="text" placeholder="{{ $searchPlaceholder }}"
                @input.debounce.300ms="$dispatch('search', $event.target.value)" @keydown.esc.prevent="open = false"
                @keydown.arrow-down.prevent="moveHighlight(1)" @keydown.arrow-up.prevent="moveHighlight(-1)"
                @keydown.enter.prevent="selectHighlight()"
                class="placeholder:text-muted-foreground flex h-10 w-full rounded-md bg-transparent py-3 text-sm outline-hidden disabled:cursor-not-allowed disabled:opacity-50">
        </div>
        <!-- User-defined options -->
        <ul x-ref="select" class="max-h-48 overflow-auto divide-y divide-gray-100 flex"
            :class="{ 'flex-col-reverse': popoverPosition == 'top', 'flex-col': popoverPosition == 'bottom' }">
            {{ $slot }}
        </ul>
    </div>
</div>
