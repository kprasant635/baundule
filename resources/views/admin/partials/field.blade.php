{{-- Renders one admin form field. Expects: $f (definition), $value (current value) --}}
@php
    $name = $f['name'];
    $type = $f['type'] ?? 'text';
    $label = $f['label'] ?? \Illuminate\Support\Str::headline($name);
    $col = $f['col'] ?? 12;
    $options = isset($f['options']) ? collect(value($f['options']))->all() : [];
    $err = $errors->first($name) ?: $errors->first($name.'_file') ?: $errors->first($name.'_files.*');
    $id = 'f_'.$name;
@endphp
<div class="f {{ $err ? 'has-err' : '' }}" style="grid-column: span {{ $col }}">
    @if ($type === 'checkbox')
        <input type="hidden" name="{{ $name }}" value="0">
        <label class="checkline"><input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $value))> {{ $label }}</label>
    @else
        <label class="l" for="{{ $id }}">{{ $label }}</label>

        @switch($type)
            @case('textarea')
                <textarea class="input" id="{{ $id }}" name="{{ $name }}">{{ old($name, $value) }}</textarea>
                @break

            @case('editor')
                <input type="hidden" id="{{ $id }}" name="{{ $name }}" value="{{ old($name, $value) }}">
                <trix-editor input="{{ $id }}" class="trix-content"></trix-editor>
                @once
                    @push('head')<link rel="stylesheet" href="https://unpkg.com/trix@2.1.8/dist/trix.css">@endpush
                    @push('scripts')<script src="https://unpkg.com/trix@2.1.8/dist/trix.umd.min.js"></script>@endpush
                @endonce
                @break

            @case('select')
                <select class="input" id="{{ $id }}" name="{{ $name }}">
                    <option value="">—</option>
                    @foreach ($options as $k => $v)
                        <option value="{{ $k }}" @selected((string) old($name, $value) === (string) $k)>{{ $v }}</option>
                    @endforeach
                </select>
                @break

            @case('belongsToMany')
                @php $selected = collect(old($name, $value instanceof \Illuminate\Database\Eloquent\Collection ? $value->modelKeys() : collect($value)->all()))->map(fn ($v) => (int) $v)->all(); @endphp
                <input type="hidden" name="{{ $name }}[]" value="">
                <div class="chips">
                    @foreach ($options as $k => $v)
                        <label><input type="checkbox" name="{{ $name }}[]" value="{{ $k }}" @checked(in_array((int) $k, $selected, true))> {{ $v }}</label>
                    @endforeach
                </div>
                @break

            @case('lines')
                <textarea class="input" id="{{ $id }}" name="{{ $name }}" rows="5">{{ old($name, is_array($value) ? implode("\n", $value) : $value) }}</textarea>
                @break

            @case('image')
                <div class="img-field">
                    <div class="prev" data-preview style="background-image:url('{{ $value ? media($value) : '' }}')"></div>
                    <div class="ctrls">
                        <input class="input" type="file" name="{{ $name }}_file" accept="image/*" data-preview-input>
                        <input class="input" type="url" name="{{ $name }}_url" placeholder="…or paste an image URL">
                        @if ($value)
                            <label style="display:flex;gap:6px;align-items:center"><input type="checkbox" name="{{ $name }}_remove" value="1"> <small>Remove current image</small></label>
                        @endif
                    </div>
                </div>
                @break

            @case('gallery')
                <div class="gallery" data-gallery>
                    @foreach ((array) $value as $img)
                        <div class="g">
                            <img src="{{ media($img) }}" alt="">
                            <input type="hidden" name="{{ $name }}_keep[]" value="{{ $img }}">
                            <button type="button" data-remove title="Remove"><x-icon name="x" size="12" /></button>
                        </div>
                    @endforeach
                </div>
                <input type="hidden" name="{{ $name }}_keep[]" value="">
                <input class="input" type="file" name="{{ $name }}_files[]" accept="image/*" multiple>
                <textarea class="input" name="{{ $name }}_urls" rows="2" style="min-height:0;margin-top:6px" placeholder="…or paste image URLs, one per line"></textarea>
                @break

            @case('repeater')
                @php
                    $cols = $f['columns'];
                    $rows = old($name, $value ?: []);
                    $two = count($cols) === 2 && ! str_contains(implode(' ', array_keys($cols)), 'description');
                @endphp
                <div class="repeater" data-repeater data-name="{{ $name }}">
                    <div data-rows>
                        @foreach ($rows as $i => $row)
                            <div class="row {{ $two ? 'two' : '' }}">
                                @foreach ($cols as $ck => $cl)
                                    @if ($ck === 'description')
                                        <textarea class="input" name="{{ $name }}[{{ $i }}][{{ $ck }}]" placeholder="{{ $cl }}">{{ $row[$ck] ?? '' }}</textarea>
                                    @else
                                        <input class="input" name="{{ $name }}[{{ $i }}][{{ $ck }}]" value="{{ $row[$ck] ?? '' }}" placeholder="{{ $cl }}">
                                    @endif
                                @endforeach
                                <button type="button" class="btn btn-danger btn-sm" data-remove-row title="Remove"><x-icon name="trash" size="14" /></button>
                            </div>
                        @endforeach
                    </div>
                    <template>
                        <div class="row {{ $two ? 'two' : '' }}">
                            @foreach ($cols as $ck => $cl)
                                @if ($ck === 'description')
                                    <textarea class="input" name="{{ $name }}[__i__][{{ $ck }}]" placeholder="{{ $cl }}"></textarea>
                                @else
                                    <input class="input" name="{{ $name }}[__i__][{{ $ck }}]" placeholder="{{ $cl }}">
                                @endif
                            @endforeach
                            <button type="button" class="btn btn-danger btn-sm" data-remove-row title="Remove"><x-icon name="trash" size="14" /></button>
                        </div>
                    </template>
                    <button type="button" class="btn btn-light btn-sm" data-add-row><x-icon name="plus" size="14" /> Add row</button>
                </div>
                @break

            @case('readonly')
                <div class="readonly">{{ $value instanceof \DateTimeInterface ? $value->format('Y-m-d H:i') : $value }}</div>
                @break

            @case('password')
                <input class="input" type="password" id="{{ $id }}" name="{{ $name }}" autocomplete="new-password">
                @break

            @case('color')
                <div style="display:flex;gap:8px"><input type="color" value="{{ old($name, $value) }}" oninput="this.nextElementSibling.value=this.value" style="width:46px;height:38px;border:1px solid var(--line);border-radius:6px;padding:2px"><input class="input" id="{{ $id }}" name="{{ $name }}" value="{{ old($name, $value) }}" oninput="this.previousElementSibling.value=this.value"></div>
                @break

            @default
                @php
                    $htmlType = match ($type) { 'number' => 'number', 'email' => 'email', 'url' => 'url', 'date' => 'date', 'datetime' => 'datetime-local', default => 'text' };
                    $v = old($name, $value);
                    if ($v instanceof \DateTimeInterface) { $v = $type === 'date' ? $v->format('Y-m-d') : $v->format('Y-m-d\TH:i'); }
                @endphp
                <input class="input" type="{{ $htmlType }}" id="{{ $id }}" name="{{ $name }}" value="{{ $v }}" @if($type === 'number') step="any" @endif @if($type === 'slug') placeholder="Leave blank to generate from {{ $f['from'] ?? 'name' }}" @endif>
        @endswitch
    @endif
    @if (! empty($f['help']))<div class="help">{{ $f['help'] }}</div>@endif
    @if ($err)<div class="err">{{ $err }}</div>@endif
</div>
