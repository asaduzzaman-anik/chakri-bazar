@props([
    'label',
    'value',
    'iconBg' => 'bg-blue-100',
])

<div {{ $attributes->merge(['class' => 'card' . (isset($icon) ? ' overflow-hidden' : '')]) }}>
    @isset($icon)
        <div class="-m-6 flex min-h-[7.5rem] overflow-hidden">
            <div class="flex w-24 shrink-0 items-center justify-center {{ $iconBg }} [&_svg]:h-10 [&_svg]:w-10">
                {{ $icon }}
            </div>

            <div class="flex flex-1 flex-col justify-center p-6">
                <p class="text-sm font-medium text-slate-500">
                    {{ $label }}
                </p>

                <h3 class="mt-3 text-3xl font-bold text-slate-900">
                    {{ $value }}
                </h3>
            </div>
        </div>
    @else
        <p class="text-sm font-medium text-slate-500">
            {{ $label }}
        </p>

        <h3 class="mt-3 text-3xl font-bold text-slate-900">
            {{ $value }}
        </h3>
    @endisset
</div>
