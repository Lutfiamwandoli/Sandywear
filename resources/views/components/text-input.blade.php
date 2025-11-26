@props(['disabled' => false, 'icon' => null])

<div class="auth-form-group">
    <input @disabled($disabled) {{ $attributes->merge(['class' => 'auth-input']) }}>
    @if($icon)
        <i class="auth-input-icon {{ $icon }}"></i>
    @endif
</div>
