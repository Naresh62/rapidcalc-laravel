@foreach($definition['fields'] as $field)
<div class="calculator-field" data-field="{{ $field['name'] }}" data-field-type="{{ $field['type'] ?? 'number' }}" @if(isset($field['show_when'])) data-when-name="{{ $field['show_when']['name'] }}" data-when-values="{{ implode(',',$field['show_when']['values']) }}" @endif @if(isset($field['show_when_2'])) data-second-name="{{ $field['show_when_2']['name'] }}" data-second-values="{{ implode(',',$field['show_when_2']['values']) }}" @endif>
@if(($field['type'] ?? 'number')==='repeatable')
<fieldset class="calc-repeatable" data-repeatable data-name="{{ $field['name'] }}" data-max="{{ $field['max_rows'] }}" data-columns="{{ json_encode($field['columns']) }}" data-defaults="{{ json_encode($field['default']) }}">
 <legend>{{ $field['label'] }}</legend><p class="field-note">{{ $field['hint'] }}</p><div data-rows></div><div class="calc-repeat-actions"><button type="button" class="subtle-button" data-add-row>Add coursework row</button><span class="field-note" data-row-count role="status"></span></div>
</fieldset>
@else
<label for="calc-{{ $field['name'] }}">{{ $field['label'] }}</label>
@if(($field['type'] ?? 'number')==='select')
<select id="calc-{{ $field['name'] }}" name="{{ $field['name'] }}">@foreach($field['options'] as $value=>$label)<option value="{{ $value }}" @selected((string)$value === (string)$field['default'])>{{ $label }}</option>@endforeach</select>
@elseif(($field['type'] ?? 'number')==='date')
<input id="calc-{{ $field['name'] }}" name="{{ $field['name'] }}" type="date" min="0001-01-01" max="9999-12-31" value="{{ $field['default']==='today' ? '' : $field['default'] }}" @if($field['default']==='today') data-default-today @endif required>
@else
<input id="calc-{{ $field['name'] }}" name="{{ $field['name'] }}" type="number" step="any" inputmode="decimal" value="{{ $field['default'] }}" @if(isset($field['min'])) min="{{ $field['min'] }}" @endif @if(isset($field['max'])) max="{{ $field['max'] }}" @endif @if(!($field['optional'] ?? false)) required @endif>
@endif
@endif
</div>
@endforeach
