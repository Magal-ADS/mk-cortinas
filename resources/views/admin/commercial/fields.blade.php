@php
    $useOld = old('form_record') === $formKey;
@endphp
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($definition['fields'] as $name => $field)
        @php
            $savedValue = $field['type'] === 'money' && $record
                ? number_format($record->{$name === 'price_per_meter' ? 'price_per_meter_cents' : 'price_cents'} / 100, 2, '.', '')
                : ($record?->{$name} ?? '');
            $value = $useOld ? old($name) : $savedValue;
        @endphp
        @if ($field['type'] === 'checkbox')
            <label class="flex items-center gap-3 rounded-lg border border-zinc-200 px-3 py-3 text-sm font-medium">
                <input type="checkbox" name="{{ $name }}" value="1" @checked($useOld ? old($name) : ($record?->{$name} ?? in_array($name, ['is_active', 'is_selectable'], true))) class="h-5 w-5 accent-brand">
                {{ $field['label'] }}
            </label>
        @else
            <label class="flex min-w-0 flex-col gap-2 text-sm font-medium">{{ $field['label'] }}
                @if ($field['type'] === 'select')
                    <select name="{{ $name }}" @if ($name !== 'lining_id') required @endif class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-3 text-base">
                        <option value="">{{ $name === 'lining_id' ? 'Sem forro' : 'Selecione' }}</option>
                        @foreach ($options[$field['source']] as $optionId => $optionName)
                            <option value="{{ $optionId }}" @selected((string) $value === (string) $optionId)>{{ $optionName }}</option>
                        @endforeach
                    </select>
                @else
                    <input name="{{ $name }}" type="{{ $field['type'] === 'text' ? 'text' : 'number' }}" value="{{ $value }}" required @if ($field['type'] === 'money') inputmode="decimal" min="0" step="0.01" @elseif ($field['type'] === 'number') min="0" max="10000" step="1" @else maxlength="255" @endif class="w-full rounded-lg border border-zinc-300 px-3 py-3 text-base">
                @endif
            </label>
        @endif
    @endforeach
</div>
