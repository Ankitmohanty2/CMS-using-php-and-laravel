<div {{ $attributes->merge(['class' => 'table-panel']) }}>
    <div class="table-responsive">
        {{ $slot }}
    </div>
    @isset($footer)
        <div class="px-3 py-3 border-top">{{ $footer }}</div>
    @endisset
</div>
