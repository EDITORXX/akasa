@extends('layouts.app')

@section('title', 'Create Report')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">
                <i class="bi bi-file-earmark-plus"></i> Create New Report
            </h1>
        </div>
    </div>

    <form action="{{ route('reports.store') }}" method="POST" id="reportForm">
        @csrf
        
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
                            <input type="text" class="form-control" id="template_name" name="template_name" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                        </div>

                        <!-- Selected Columns -->
                        <div class="mb-3">
                            <label class="form-label">Selected Columns <span class="text-danger">*</span></label>
                            <div id="selectedColumns" class="border p-3" style="min-height: 200px; background: #f8f9fa;">
                                <p class="text-muted text-center">Drag fields from left panel or check them</p>
                            </div>
                            <input type="hidden" name="selected_columns" id="selectedColumnsInput" value="[]" required>
                        </div>

                        <!-- Filters -->
                        <div class="mb-3">
                            <label class="form-label">Filters (Optional)</label>
                            <div id="filtersContainer">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addFilter()">
                                    <i class="bi bi-plus"></i> Add Filter
                                </button>
                            </div>
                            <input type="hidden" name="filters" id="filtersInput" value="[]">
                        </div>

                        <!-- Sorting -->
                        <div class="mb-3">
                            <label class="form-label">Sorting (Optional)</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <select class="form-select" id="sortField">
                                        <option value="">Select Field</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" id="sortDirection">
                                        <option value="asc">Ascending</option>
                                        <option value="desc">Descending</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-sm btn-primary" onclick="addSort()">Add</button>
                                </div>
                            </div>
                            <div id="sortList" class="mt-2"></div>
                            <input type="hidden" name="sorting" id="sortingInput" value="[]">
                        </div>

                        <!-- Export Settings -->
                        <div class="mb-3">
                            <label for="default_format" class="form-label">Default Export Format</label>
                            <select class="form-select" id="default_format" name="default_format" required>
                                <option value="csv">CSV</option>
                                <option value="xlsx">Excel (XLSX)</option>
                                <option value="pdf">PDF</option>
                                <option value="print">Print View</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="include_photos" name="include_photos" value="1">
                                <label class="form-check-label" for="include_photos">
                                    Include Photos
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="include_full_notes" name="include_full_notes" value="1">
                                <label class="form-check-label" for="include_full_notes">
                                    Include Full Notes (not truncated)
                                </label>
                            </div>
                        </div>

                        <!-- Visibility -->
                        <div class="mb-3">
                            <label for="visibility" class="form-label">Visibility</label>
                            <select class="form-select" id="visibility" name="visibility" required>
                                <option value="private">Private (Only Me)</option>
                                <option value="team">Team (Same Role)</option>
                                <option value="global">Global (All Users)</option>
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
                        <button type="button" class="btn btn-sm btn-outline-primary w-100 mb-2" onclick="previewReport()">
                            <i class="bi bi-eye"></i> Preview (10 rows)
                        </button>
                        <div id="previewContainer" class="small">
                            <p class="text-muted">Select columns to see preview</p>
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
                        <i class="bi bi-save"></i> Save Template
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
let selectedColumns = [];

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
    
    let html = '<div class="d-flex flex-wrap gap-2">';
    selectedColumns.forEach((key, index) => {
        const columnInfo = @json($availableColumns);
        const label = columnInfo[key]?.label || key;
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

// Add filter
function addFilter() {
    // Simple filter UI - can be enhanced
    alert('Filter builder coming soon! For now, you can add filters after creating the report.');
}

// Add sort
function addSort() {
    const field = document.getElementById('sortField').value;
    const direction = document.getElementById('sortDirection').value;
    
    if (!field) return;
    
    // Add to sort list
    const sortList = document.getElementById('sortList');
    const sortItem = document.createElement('div');
    sortItem.className = 'badge bg-secondary me-2 mb-2';
    sortItem.innerHTML = `${field} (${direction}) <button type="button" class="btn-close btn-close-white" onclick="this.parentElement.remove(); updateSortInput()"></button>`;
    sortList.appendChild(sortItem);
    
    updateSortInput();
}

// Update sort input
function updateSortInput() {
    const sorts = [];
    document.querySelectorAll('#sortList .badge').forEach(badge => {
        const text = badge.textContent.trim();
        const match = text.match(/(\w+)\s*\((\w+)\)/);
        if (match) {
            sorts.push({ field: match[1], direction: match[2] });
        }
    });
    document.getElementById('sortingInput').value = JSON.stringify(sorts);
}

// Preview report
function previewReport() {
    if (selectedColumns.length === 0) {
        alert('Please select at least one column');
        return;
    }
    
    // Show loading
    document.getElementById('previewContainer').innerHTML = '<p>Loading preview...</p>';
    
    // In real implementation, make AJAX call to preview endpoint
    document.getElementById('previewContainer').innerHTML = '<p class="text-muted">Preview will show first 10 rows of data</p>';
}

// Populate sort field dropdown
document.addEventListener('DOMContentLoaded', function() {
    const sortField = document.getElementById('sortField');
    const columns = @json($availableColumns);
    
    Object.keys(columns).forEach(key => {
        const option = document.createElement('option');
        option.value = key;
        option.textContent = columns[key].label;
        sortField.appendChild(option);
    });
});
</script>
@endpush
@endsection

