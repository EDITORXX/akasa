@extends('layouts.app')

@section('title', 'Edit Report')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">
                <i class="bi bi-pencil"></i> Edit Report: {{ $report->template_name }}
            </h1>
        </div>
    </div>

    <form action="{{ route('reports.update', $report->id) }}" method="POST" id="reportForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Left Panel: Available Columns -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Available Fields</h5>
                        <input type="text" class="form-control form-control-sm mt-2" id="searchFields" placeholder="Search fields...">
                    </div>
                    <div class="card-body" style="max-height: 600px; overflow-y: auto;">
                        @php
                            $groupedColumns = collect($availableColumns)->groupBy('category');
                        @endphp
                        
                        @foreach($groupedColumns as $category => $columns)
                            <div class="mb-3">
                                <h6 class="text-muted small">{{ ucfirst($category) }}</h6>
                                @foreach($columns as $key => $column)
                                    <div class="form-check field-item" data-category="{{ $category }}" data-field="{{ $key }}">
                                        <input class="form-check-input" type="checkbox" 
                                               value="{{ $key }}" 
                                               id="field_{{ $key }}"
                                               {{ in_array($key, $report->selected_columns ?? []) ? 'checked' : '' }}
                                               onchange="toggleColumn('{{ $key }}', this.checked)">
                                        <label class="form-check-label" for="field_{{ $key }}">
                                            {{ $column['label'] }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Center Panel: Selected Columns -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Report Configuration</h5>
                    </div>
                    <div class="card-body">
                        <!-- Basic Info -->
                        <div class="mb-3">
                            <label for="template_name" class="form-label">Template Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="template_name" name="template_name" value="{{ $report->template_name }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="2">{{ $report->description }}</textarea>
                        </div>

                        <!-- Selected Columns -->
                        <div class="mb-3">
                            <label class="form-label">Selected Columns <span class="text-danger">*</span></label>
                            <div id="selectedColumns" class="border p-3" style="min-height: 200px; background: #f8f9fa;">
                                @if(!empty($report->selected_columns))
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($report->selected_columns as $key)
                                            @php
                                                $columnInfo = $availableColumns[$key] ?? null;
                                                $label = $columnInfo['label'] ?? $key;
                                            @endphp
                                            <div class="badge bg-primary d-flex align-items-center gap-1">
                                                {{ $label }}
                                                <button type="button" class="btn-close btn-close-white" style="font-size: 0.7em;" onclick="removeColumn('{{ $key }}')"></button>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted text-center">Drag fields from left panel or check them</p>
                                @endif
                            </div>
                            <input type="hidden" name="selected_columns" id="selectedColumnsInput" value="{{ json_encode($report->selected_columns ?? []) }}" required>
                        </div>

                        <!-- Export Settings -->
                        <div class="mb-3">
                            <label for="default_format" class="form-label">Default Export Format</label>
                            <select class="form-select" id="default_format" name="default_format" required>
                                <option value="csv" {{ $report->default_format === 'csv' ? 'selected' : '' }}>CSV</option>
                                <option value="xlsx" {{ $report->default_format === 'xlsx' ? 'selected' : '' }}>Excel (XLSX)</option>
                                <option value="pdf" {{ $report->default_format === 'pdf' ? 'selected' : '' }}>PDF</option>
                                <option value="print" {{ $report->default_format === 'print' ? 'selected' : '' }}>Print View</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="include_photos" name="include_photos" value="1" {{ $report->include_photos ? 'checked' : '' }}>
                                <label class="form-check-label" for="include_photos">
                                    Include Photos
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="include_full_notes" name="include_full_notes" value="1" {{ $report->include_full_notes ? 'checked' : '' }}>
                                <label class="form-check-label" for="include_full_notes">
                                    Include Full Notes (not truncated)
                                </label>
                            </div>
                        </div>

                        <!-- Visibility -->
                        <div class="mb-3">
                            <label for="visibility" class="form-label">Visibility</label>
                            <select class="form-select" id="visibility" name="visibility" required>
                                <option value="private" {{ $report->visibility === 'private' ? 'selected' : '' }}>Private (Only Me)</option>
                                <option value="team" {{ $report->visibility === 'team' ? 'selected' : '' }}>Team (Same Role)</option>
                                <option value="global" {{ $report->visibility === 'global' ? 'selected' : '' }}>Global (All Users)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Preview -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Preview</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('reports.run', $report->id) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" name="format" value="csv" class="btn btn-sm btn-outline-primary w-100 mb-1">
                                <i class="bi bi-filetype-csv"></i> Test CSV
                            </button>
                        </form>
                        <div id="previewContainer" class="small">
                            <p class="text-muted">Click "Test CSV" to preview</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('reports.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Template
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
let selectedColumns = @json($report->selected_columns ?? []);

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateSelectedColumnsDisplay();
});

// Search fields
document.getElementById('searchFields').addEventListener('input', function(e) {
    const search = e.target.value.toLowerCase();
    document.querySelectorAll('.field-item').forEach(item => {
        const label = item.querySelector('label').textContent.toLowerCase();
        item.style.display = label.includes(search) ? 'block' : 'none';
    });
});

// Toggle column selection
function toggleColumn(key, checked) {
    if (checked) {
        if (!selectedColumns.includes(key)) {
            selectedColumns.push(key);
        }
    } else {
        selectedColumns = selectedColumns.filter(c => c !== key);
    }
    updateSelectedColumnsDisplay();
}

// Update selected columns display
function updateSelectedColumnsDisplay() {
    const container = document.getElementById('selectedColumns');
    const input = document.getElementById('selectedColumnsInput');
    
    input.value = JSON.stringify(selectedColumns);
    
    if (selectedColumns.length === 0) {
        container.innerHTML = '<p class="text-muted text-center">Drag fields from left panel or check them</p>';
        return;
    }
    
    const columns = @json($availableColumns);
    let html = '<div class="d-flex flex-wrap gap-2">';
    selectedColumns.forEach((key) => {
        const label = columns[key]?.label || key;
        html += `
            <div class="badge bg-primary d-flex align-items-center gap-1" style="cursor: move;">
                ${label}
                <button type="button" class="btn-close btn-close-white" style="font-size: 0.7em;" onclick="removeColumn('${key}')"></button>
            </div>
        `;
    });
    html += '</div>';
    container.innerHTML = html;
}

// Remove column
function removeColumn(key) {
    selectedColumns = selectedColumns.filter(c => c !== key);
    document.getElementById('field_' + key).checked = false;
    updateSelectedColumnsDisplay();
}
</script>
@endpush
@endsection

