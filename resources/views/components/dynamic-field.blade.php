@php
    $value = old($field->field_key, $field->default_value);
    $required = $field->is_required ? 'required' : '';
    $options = $field->options ?? [];
    $fieldId = 'field_' . $field->id;
    $conditionalLogic = $field->conditional_logic ?? null;
    $componentConfig = $field->component_config ?? [];
    $allowMultiple = $field->allow_multiple ?? false;
@endphp

@if($conditionalLogic)
    @php
        $showField = true;
        // Simple conditional logic: if field X has value Y, show this field
        if (isset($conditionalLogic['field']) && isset($conditionalLogic['value'])) {
            $depFieldValue = old($conditionalLogic['field']);
            $showField = ($depFieldValue == $conditionalLogic['value']);
        }
    @endphp
    @if(!$showField)
        @return
    @endif
@endif

<div class="col-md-6 mb-3 dynamic-field-wrapper" 
     data-field-key="{{ $field->field_key }}"
     @if($conditionalLogic) data-conditional-logic="{{ json_encode($conditionalLogic) }}" @endif>
    <label class="form-label">
        @if($field->icon)
            <i class="{{ $field->icon }}"></i>
        @endif
        {{ $field->field_label }}
        @if($field->is_required) <span class="text-danger">*</span> @endif
    </label>
    
    @switch($field->field_type)
        @case('text')
        @case('email')
        @case('tel')
        @case('password')
            <input type="{{ $field->field_type }}" 
                   name="{{ $field->field_key }}"
                   id="{{ $fieldId }}"
                   class="form-control @error($field->field_key) is-invalid @enderror"
                   value="{{ $value }}"
                   placeholder="{{ $field->placeholder }}"
                   {{ $required }}
                   @if($field->field_type === 'tel' && isset($componentConfig['mask'])) data-mask="{{ $componentConfig['mask'] }}" @endif>
            @break

        @case('number')
            <input type="number" 
                   name="{{ $field->field_key }}"
                   id="{{ $fieldId }}"
                   class="form-control @error($field->field_key) is-invalid @enderror"
                   value="{{ $value }}"
                   placeholder="{{ $field->placeholder }}"
                   {{ $required }}
                   @if($field->min_value !== null) min="{{ $field->min_value }}" @endif
                   @if($field->max_value !== null) max="{{ $field->max_value }}" @endif
                   step="{{ $field->step_value ?? 1 }}">
            @break

        @case('textarea')
            <textarea name="{{ $field->field_key }}" 
                      id="{{ $fieldId }}"
                      class="form-control @error($field->field_key) is-invalid @enderror"
                      placeholder="{{ $field->placeholder }}"
                      rows="{{ $componentConfig['rows'] ?? 4 }}"
                      {{ $required }}>{{ $value }}</textarea>
            @break

        @case('select')
            <select name="{{ $field->field_key }}" 
                    id="{{ $fieldId }}"
                    class="form-select @error($field->field_key) is-invalid @enderror" 
                    {{ $required }}
                    @if($allowMultiple) multiple @endif
                    @if($field->field_key === 'registration_type') onchange="toggleEmployeeSelection()" @endif
                    @if($field->field_key === 'broker_id') onchange="loadEmployeesForBroker()" @endif>
                <option value="">Select</option>
                @if(is_array($options))
                    @foreach($options as $option)
                        <option value="{{ $option['value'] ?? $option }}" 
                                {{ $value == ($option['value'] ?? $option) ? 'selected' : '' }}>
                            {{ $option['label'] ?? $option }}
                        </option>
                    @endforeach
                @endif
            </select>
            @break

        @case('multiselect')
            <select name="{{ $field->field_key }}[]" 
                    id="{{ $fieldId }}"
                    class="form-select @error($field->field_key) is-invalid @enderror" 
                    multiple
                    {{ $required }}>
                @if(is_array($options))
                    @foreach($options as $option)
                        <option value="{{ $option['value'] ?? $option }}"
                                {{ in_array($option['value'] ?? $option, (array)$value) ? 'selected' : '' }}>
                            {{ $option['label'] ?? $option }}
                        </option>
                    @endforeach
                @endif
            </select>
            <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
            @break

        @case('checkbox')
            <div class="form-check">
                <input type="checkbox" 
                       name="{{ $field->field_key }}"
                       id="{{ $fieldId }}"
                       class="form-check-input @error($field->field_key) is-invalid @enderror"
                       value="1"
                       {{ $value ? 'checked' : '' }}
                       {{ $required }}>
                <label class="form-check-label" for="{{ $fieldId }}">
                    {{ $field->placeholder ?? 'Yes' }}
                </label>
            </div>
            @break

        @case('checkbox_group')
            <div class="checkbox-group">
                @if(is_array($options))
                    @foreach($options as $index => $option)
                        <div class="form-check">
                            <input type="checkbox" 
                                   name="{{ $field->field_key }}[]"
                                   id="{{ $fieldId }}_{{ $index }}"
                                   class="form-check-input"
                                   value="{{ $option['value'] ?? $option }}"
                                   {{ in_array($option['value'] ?? $option, (array)$value) ? 'checked' : '' }}>
                            <label class="form-check-label" for="{{ $fieldId }}_{{ $index }}">
                                {{ $option['label'] ?? $option }}
                            </label>
                        </div>
                    @endforeach
                @endif
            </div>
            @break

        @case('radio')
            <div class="radio-group">
                @if(is_array($options))
                    @foreach($options as $index => $option)
                        <div class="form-check">
                            <input type="radio" 
                                   name="{{ $field->field_key }}"
                                   id="{{ $fieldId }}_{{ $index }}"
                                   class="form-check-input @error($field->field_key) is-invalid @enderror"
                                   value="{{ $option['value'] ?? $option }}"
                                   {{ $value == ($option['value'] ?? $option) ? 'checked' : '' }}
                                   {{ $required }}>
                            <label class="form-check-label" for="{{ $fieldId }}_{{ $index }}">
                                {{ $option['label'] ?? $option }}
                            </label>
                        </div>
                    @endforeach
                @endif
            </div>
            @break

        @case('switch')
            <div class="form-check form-switch">
                <input type="checkbox" 
                       name="{{ $field->field_key }}"
                       id="{{ $fieldId }}"
                       class="form-check-input @error($field->field_key) is-invalid @enderror"
                       role="switch"
                       value="1"
                       {{ $value ? 'checked' : '' }}
                       {{ $required }}>
                <label class="form-check-label" for="{{ $fieldId }}">
                    {{ $field->placeholder ?? ($value ? 'ON' : 'OFF') }}
                </label>
            </div>
            @break

        @case('date')
            <input type="date" 
                   name="{{ $field->field_key }}"
                   id="{{ $fieldId }}"
                   class="form-control @error($field->field_key) is-invalid @enderror"
                   value="{{ $value ?: '' }}"
                   @if($field->field_key === 'visit_date') readonly style="background-color: #e9ecef; cursor: not-allowed;" @endif
                   {{ $required }}>
            @if($field->field_key === 'visit_date')
                <script>
                (function() {
                    function setTodayDate() {
                        var visitDateInput = document.getElementById('{{ $fieldId }}');
                        if (visitDateInput) {
                            var today = new Date();
                            var year = today.getFullYear();
                            var month = String(today.getMonth() + 1).padStart(2, '0');
                            var day = String(today.getDate()).padStart(2, '0');
                            visitDateInput.value = year + '-' + month + '-' + day;
                        }
                    }
                    if (document.readyState === 'loading') {
                        document.addEventListener('DOMContentLoaded', setTodayDate);
                    } else {
                        setTodayDate();
                    }
                })();
                </script>
            @endif
            @break

        @case('time')
            <input type="time" 
                   name="{{ $field->field_key }}"
                   id="{{ $fieldId }}"
                   class="form-control @error($field->field_key) is-invalid @enderror"
                   value="{{ $value }}"
                   {{ $required }}>
            @break

        @case('datetime')
            <input type="datetime-local" 
                   name="{{ $field->field_key }}"
                   id="{{ $fieldId }}"
                   class="form-control @error($field->field_key) is-invalid @enderror"
                   value="{{ $value }}"
                   {{ $required }}>
            @break

        @case('daterange')
            <div class="input-group">
                <input type="date" 
                       name="{{ $field->field_key }}_start"
                       id="{{ $fieldId }}_start"
                       class="form-control @error($field->field_key.'_start') is-invalid @enderror"
                       value="{{ old($field->field_key.'_start', $componentConfig['start_date'] ?? '') }}"
                       placeholder="Start Date"
                       {{ $required }}>
                <span class="input-group-text">to</span>
                <input type="date" 
                       name="{{ $field->field_key }}_end"
                       id="{{ $fieldId }}_end"
                       class="form-control @error($field->field_key.'_end') is-invalid @enderror"
                       value="{{ old($field->field_key.'_end', $componentConfig['end_date'] ?? '') }}"
                       placeholder="End Date"
                       {{ $required }}>
            </div>
            @break

        @case('slider')
            <div class="slider-wrapper">
                <input type="range" 
                       name="{{ $field->field_key }}"
                       id="{{ $fieldId }}"
                       class="form-range @error($field->field_key) is-invalid @enderror"
                       min="{{ $field->min_value ?? 0 }}"
                       max="{{ $field->max_value ?? 100 }}"
                       step="{{ $field->step_value ?? 1 }}"
                       value="{{ $value ?? ($field->min_value ?? 0) }}"
                       oninput="document.getElementById('{{ $fieldId }}_value').textContent = this.value">
                <div class="d-flex justify-content-between">
                    <small>{{ $field->min_value ?? 0 }}</small>
                    <strong id="{{ $fieldId }}_value">{{ $value ?? ($field->min_value ?? 0) }}</strong>
                    <small>{{ $field->max_value ?? 100 }}</small>
                </div>
            </div>
            @break

        @case('file')
        @case('image')
            <div class="file-upload-wrapper">
                <input type="file" 
                       name="{{ $field->field_key }}{{ $allowMultiple ? '[]' : '' }}"
                       id="{{ $fieldId }}"
                       class="form-control d-none @error($field->field_key) is-invalid @enderror"
                       accept="{{ $field->accept_file_types ?? ($field->field_type === 'image' ? 'image/*' : '*/*') }}"
                       @if($allowMultiple) multiple @endif
                       @if($field->max_file_size) data-max-size="{{ $field->max_file_size }}" @endif
                       onchange="handleFileUpload(this, '{{ $fieldId }}')"
                       {{ $required }}>
                <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('{{ $fieldId }}').click()">
                    <i class="bi bi-upload"></i> Choose File{{ $allowMultiple ? 's' : '' }}
                </button>
                <span class="file-name ms-2" id="{{ $fieldId }}_name">No file chosen</span>
                @if($field->max_file_size)
                    <small class="text-muted d-block">Max size: {{ $field->max_file_size }} KB</small>
                @endif
            </div>
            @if($field->field_type === 'image')
                <div id="{{ $fieldId }}_preview" class="mt-2 image-preview-container"></div>
            @endif
            @break

        @case('camera')
            <div class="camera-capture-wrapper">
                <button type="button" class="btn btn-outline-primary" onclick="openCamera('{{ $fieldId }}')">
                    <i class="bi bi-camera"></i> Capture Photo
                </button>
                <input type="file" 
                       name="{{ $field->field_key }}"
                       id="{{ $fieldId }}"
                       accept="image/*"
                       capture="environment"
                       class="d-none"
                       {{ $required }}>
                <div id="{{ $fieldId }}_preview" class="mt-2 image-preview-container"></div>
            </div>
            @break

        @case('signature')
            <div class="signature-pad-wrapper">
                <canvas id="{{ $fieldId }}_canvas" width="400" height="200" style="border: 1px solid #ddd; cursor: crosshair;"></canvas>
                <input type="hidden" name="{{ $field->field_key }}" id="{{ $fieldId }}" {{ $required }}>
                <div class="mt-2">
                    <button type="button" class="btn btn-sm btn-secondary" onclick="clearSignature('{{ $fieldId }}')">Clear</button>
                </div>
            </div>
            @break

        @case('rating')
            <div class="rating-wrapper">
                <div class="rating-stars" data-field-id="{{ $fieldId }}">
                    @for($i = 5; $i >= 1; $i--)
                        <input type="radio" name="{{ $field->field_key }}" id="{{ $fieldId }}_{{ $i }}" value="{{ $i }}" {{ $value == $i ? 'checked' : '' }} {{ $required }}>
                        <label for="{{ $fieldId }}_{{ $i }}" class="star">★</label>
                    @endfor
                </div>
                <input type="hidden" name="{{ $field->field_key }}" value="{{ $value }}">
            </div>
            @break

        @case('tags')
            <div class="tags-input-wrapper">
                <input type="text" 
                       id="{{ $fieldId }}_input"
                       class="form-control"
                       placeholder="Type and press Enter to add tag"
                       onkeypress="handleTagInput(event, '{{ $fieldId }}')">
                <div id="{{ $fieldId }}_tags" class="tags-container mt-2">
                    @if($value)
                        @foreach(explode(',', $value) as $tag)
                            <span class="badge bg-primary tag-item">
                                {{ trim($tag) }}
                                <button type="button" class="btn-close btn-close-white ms-1" onclick="removeTag(this, '{{ $fieldId }}')"></button>
                            </span>
                        @endforeach
                    @endif
                </div>
                <input type="hidden" name="{{ $field->field_key }}" id="{{ $fieldId }}" value="{{ $value }}">
            </div>
            @break

        @case('autocomplete')
            <input type="text" 
                   name="{{ $field->field_key }}"
                   id="{{ $fieldId }}"
                   class="form-control autocomplete-input @error($field->field_key) is-invalid @enderror"
                   value="{{ $value }}"
                   placeholder="{{ $field->placeholder }}"
                   autocomplete="off"
                   data-source="{{ json_encode($options) }}"
                   {{ $required }}>
            <div id="{{ $fieldId }}_suggestions" class="autocomplete-suggestions"></div>
            @break

        @case('pincode')
            <div class="pincode-wrapper">
                <input type="text" 
                       name="{{ $field->field_key }}"
                       id="{{ $fieldId }}"
                       class="form-control @error($field->field_key) is-invalid @enderror"
                       value="{{ $value }}"
                       placeholder="Enter 6-digit pincode"
                       maxlength="6"
                       pattern="[0-9]{6}"
                       oninput="fetchPincodeData(this.value, '{{ $fieldId }}')"
                       {{ $required }}>
                <div id="{{ $fieldId }}_details" class="pincode-details mt-2"></div>
            </div>
            @break

        @case('location')
            <div class="location-wrapper">
                <button type="button" class="btn btn-outline-primary mb-2" onclick="getCurrentLocation('{{ $fieldId }}')">
                    <i class="bi bi-geo-alt"></i> Use Current Location
                </button>
                <input type="text" 
                       name="{{ $field->field_key }}"
                       id="{{ $fieldId }}"
                       class="form-control @error($field->field_key) is-invalid @enderror"
                       value="{{ $value }}"
                       placeholder="Enter location or click button above"
                       {{ $required }}>
                <input type="hidden" name="{{ $field->field_key }}_lat" id="{{ $fieldId }}_lat">
                <input type="hidden" name="{{ $field->field_key }}_lng" id="{{ $fieldId }}_lng">
                <div id="{{ $fieldId }}_map" class="mt-2" style="height: 200px; border: 1px solid #ddd; display: none;"></div>
            </div>
            @break

        @case('repeater')
            <div class="repeater-wrapper" data-field-key="{{ $field->field_key }}">
                <div class="repeater-items" id="{{ $fieldId }}_items">
                    <!-- Repeater items will be added here -->
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addRepeaterItem('{{ $fieldId }}', {{ json_encode($componentConfig) }})">
                    <i class="bi bi-plus-circle"></i> Add More
                </button>
            </div>
            @break

        @case('otp')
            <div class="otp-wrapper">
                <div class="otp-inputs d-flex gap-2">
                    @for($i = 1; $i <= ($componentConfig['length'] ?? 6); $i++)
                        <input type="text" 
                               name="{{ $field->field_key }}[]"
                               id="{{ $fieldId }}_{{ $i }}"
                               class="form-control text-center otp-digit"
                               maxlength="1"
                               pattern="[0-9]"
                               oninput="moveToNextOtp(this, '{{ $fieldId }}')"
                               {{ $required }}>
                    @endfor
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="resendOTP('{{ $fieldId }}')">
                    Resend OTP
                </button>
            </div>
            @break

        @default
            <!-- Fallback to text input -->
            <input type="text" 
                   name="{{ $field->field_key }}"
                   id="{{ $fieldId }}"
                   class="form-control @error($field->field_key) is-invalid @enderror"
                   value="{{ $value }}"
                   placeholder="{{ $field->placeholder }}"
                   {{ $required }}>
    @endswitch
    
    @error($field->field_key)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    
    @if($field->help_text)
        <small class="form-text text-muted">{{ $field->help_text }}</small>
    @endif
</div>
