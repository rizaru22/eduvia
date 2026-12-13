@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'help' => null])

<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }} @if($required)<span class="text-danger">*</span>@endif</label>
    @if($type === 'password')
        <div class="input-group{{ $errors->has($name) ? ' has-validation' : '' }}">
            <input id="{{ $name }}" name="{{ $name }}" type="password" value="" {{ $required ? 'required' : '' }} {{ $attributes->merge(['class' => 'form-control'.($errors->has($name) ? ' is-invalid' : '')]) }}>
            <button class="btn btn-outline-secondary password-toggle-button" type="button" data-password-toggle aria-controls="{{ $name }}" aria-label="Lihat kata sandi" title="Lihat kata sandi">
                <x-ui.icon name="eye" class="password-toggle-icon" data-eye-show />
                <x-ui.icon name="eye-off" class="password-toggle-icon" data-eye-hide hidden />
            </button>
            @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" {{ $required ? 'required' : '' }} {{ $attributes->merge(['class' => 'form-control'.($errors->has($name) ? ' is-invalid' : '')]) }}>
        @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @endif
    @if($help)<div class="form-text">{{ $help }}</div>@endif
</div>
