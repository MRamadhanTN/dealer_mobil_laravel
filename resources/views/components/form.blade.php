@props(['label', 'name', 'value', 'placeholder' => '', 'type'=> 'text', 'class', 'readonly' => false, 'uppercase' => false , 'wraperattribute' => true])

<div
    @if ($wraperattribute)
        class="mb-3 w-100"
    @endif
    >
  <label for="defaultFormControlInput" class="form-label">{{ $label }}</label>
  <input
    {{ $attributes }}
    class="form-control w-100 @error($name)
      is-invalid
    @enderror"
    id="floatingInput{{ $name }}"
    type={{ $type }}
    placeholder="{{ $placeholder }}"
    value="{{ old($name, $value ?? null) }}"
    name="{{ $name }}"
    {{ $readonly ? 'readonly' : '' }}
    style="{{ $uppercase ? 'text-transform: uppercase' : '' }}"
  />

  @error($name)
    <div id="floatingInput{{ $name }}Help" class="form-text text-danger">
      {{ $message }}
    </div>
  @enderror
</div>
