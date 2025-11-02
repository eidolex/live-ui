@use(TailwindMerge\Laravel\Facades\TailwindMerge)
@props(['label', 'description', 'name', 'id', 'containerClass', 'type'])

@php
    $id = $id ?? "id_{$name}";
    $hasError = $errors->has($name);

    $type = $type ?? 'text';

    $disabled = $attributes->get('disabled', false);
@endphp

<div class="{{ TailwindMerge::merge('grid gap-2', $containerClass ?? '') }}" {{ $disabled ? 'disabled' : '' }}>
    @isset($label)
        @if ($type === 'radio' || $type === 'checkbox')
            @if (is_string($label))
                <x-live-ui::form.legend
                    @if ($hasError) data-error="true" @endif>{{ $label }}</x-live-ui::form.legend>
            @else
                @include('live-ui::components.form.legend', [
                    'attributes' => $label->attributes->merge(['data-error' => $hasError]),
                    'slot' => (string) $label,
                ])
            @endif
        @else
            @if (is_string($label))
                <x-live-ui::form.label
                    @if ($hasError) data-error="true" @endif>{{ $label }}</x-live-ui::form.label>
            @else
                @include('live-ui::components.form.label', [
                    'attributes' => $label->attributes->merge(['data-error' => $hasError]),
                    'slot' => (string) $label,
                ])
            @endif
        @endif
    @endisset

    @isset($description)
        @if (is_string($description))
            <x-live-ui::form.description
                @if ($hasError) data-error="true" @endif>{{ $description }}</x-live-ui::form.description>
        @else
            @include('live-ui::components.form.description', [
                'attributes' => $description->attributes->merge(['data-error' => $hasError]),
                'slot' => (string) $description,
            ])
        @endif
    @endisset

    @if ($slot->isEmpty() && $type !== 'radio' && $type !== 'checkbox' && $type !== 'select')
        @include('live-ui::components.form.input', [
            'attributes' => $attributes->merge([
                'data-error' => $hasError,
                'type' => $type,
                'name' => $name,
                'value' => old($name),
                'id' => $id,
            ]),
        ])
    @else
        {{ $slot }}
    @endif

    @error($name)
        <x-live-ui::form.message>{{ $message }}</x-live-ui::form.message>
    @enderror
</div>
