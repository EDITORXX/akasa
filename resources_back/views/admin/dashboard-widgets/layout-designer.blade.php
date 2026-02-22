@extends('layouts.app')

@section('title', 'Dashboard Layout Designer - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Dashboard Layout Designer</h2>
                <div>
                    <button type="button" class="btn btn-success" id="saveTemplateBtn">
                        <i class="bi bi-save"></i> Save as Template
                    </button>
                    <button type="button" class="btn btn-primary" id="savePositionsBtn">
                        <i class="bi bi-floppy"></i> Save Positions Only
                    </button>
                    <a href="{{ route('admin.widgets.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> <strong>Drag and Drop:</strong> Drag widgets (cards, charts, graphs) to position them on the canvas. 
                Click "Save as Template" to save the layout as a template. Templates can be assigned to roles/users.
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Template Name</label>
                            <input type="text" class="form-control" id="templateName" placeholder="e.g., Manager Dashboard Layout">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Description</label>
                            <input type="text" class="form-control" id="templateDescription" placeholder="Optional description">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Drag-and-Drop Canvas -->
            <div class="card">
                <div class="card-body">
                    <div id="layoutCanvas" style="position: relative; min-height: 1200px; background: #f8f9fa; border: 2px dashed #dee2e6; border-radius: 8px; padding: 20px;">
                        @forelse($widgets as $widget)
                                    @php
                                        $widgetWidth = $widget->chart_config['width'] ?? ($widget->widget_type === 'card' ? 300 : 350);
                                        $widgetHeight = $widget->chart_config['height'] ?? ($widget->widget_type === 'card' ? 150 : 250);
                                        $bgColor = $widget->chart_config['background_color'] ?? ($widget->widget_type === 'card' ? '#dc3545' : '#ffffff');
                                        $textColor = $widget->chart_config['text_color'] ?? ($widget->widget_type === 'card' ? '#ffffff' : '#333333');
                                    @endphp
                                    <div class="draggable-widget" 
                                         data-widget-id="{{ $widget->id }}"
                                         data-widget-type="{{ $widget->widget_type }}"
                                         data-width="{{ $widgetWidth }}"
                                         data-height="{{ $widgetHeight }}"
                                         style="position: absolute;
                                                left: {{ $widget->position_x ?? ($loop->index % 3) * 380 }}px;
                                                top: {{ $widget->position_y ?? floor($loop->index / 3) * 280 }}px;
                                                width: {{ $widgetWidth }}px;
                                                height: {{ $widgetHeight }}px;
                                                cursor: move;
                                                z-index: 10;
                                                user-select: none;">
                                <!-- Resize handles -->
                                <div class="resize-handle nw"></div>
                                <div class="resize-handle ne"></div>
                                <div class="resize-handle sw"></div>
                                <div class="resize-handle se"></div>
                                <div class="resize-handle n"></div>
                                <div class="resize-handle s"></div>
                                <div class="resize-handle w"></div>
                                <div class="resize-handle e"></div>
                                <div class="card shadow-sm widget-card" style="background: {{ $bgColor }}; color: {{ $textColor }}; border: 2px solid {{ $widget->widget_type === 'card' ? 'transparent' : '#dee2e6' }}; height: 100%;">
                                    <div class="card-body p-3" style="height: 100%; display: flex; flex-direction: column;">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="card-title mb-0" style="color: {{ $textColor }};">
                                                @if($widget->icon)
                                                    <i class="{{ $widget->icon }}"></i>
                                                @endif
                                                {{ $widget->widget_title }}
                                            </h6>
                                            <div>
                                                <span class="badge bg-info">{{ ucfirst($widget->widget_type) }}</span>
                                                <span class="badge bg-secondary">#{{ $widget->id }}</span>
                                            </div>
                                        </div>
                                        <div style="flex: 1; display: flex; align-items: center; justify-content: center;">
                                            @if($widget->widget_type === 'card')
                                                <div class="text-center">
                                                    <h2 class="mb-0" style="color: {{ $textColor }};">-</h2>
                                                </div>
                                            @else
                                                <div class="text-center" style="width: 100%; height: 100%; background: rgba(0,0,0,0.05); border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                                    <div>
                                                        @if(in_array($widget->widget_type, ['pie', 'doughnut']))
                                                            <i class="bi bi-pie-chart" style="font-size: 48px; color: {{ $textColor }}; opacity: 0.5;"></i>
                                                        @elseif(in_array($widget->widget_type, ['bar', 'line']))
                                                            <i class="bi bi-bar-chart" style="font-size: 48px; color: {{ $textColor }}; opacity: 0.5;"></i>
                                                        @else
                                                            <i class="bi bi-graph-up" style="font-size: 48px; color: {{ $textColor }}; opacity: 0.5;"></i>
                                                        @endif
                                                        <p class="mb-0 mt-2" style="color: {{ $textColor }}; opacity: 0.7; font-size: 12px;">{{ ucfirst(str_replace('_', ' ', $widget->widget_type)) }} Chart</p>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        <small class="text-muted d-block mt-2" style="color: {{ $textColor }}; opacity: 0.7; font-size: 10px;">
                                            <i class="bi bi-arrows-move"></i> Drag to move | <i class="bi bi-arrows-angle-expand"></i> Drag corners to resize
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-5">
                                <i class="bi bi-inbox" style="font-size: 48px;"></i>
                                <p class="mt-3">No widgets available. <a href="{{ route('admin.widgets.create') }}">Create a widget</a> first.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .draggable-widget {
        transition: box-shadow 0.3s ease;
    }
    
    .draggable-widget:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.2) !important;
        z-index: 1000 !important;
    }
    
    .draggable-widget.dragging {
        opacity: 0.8;
        z-index: 1000 !important;
        box-shadow: 0 8px 16px rgba(0,0,0,0.4) !important;
    }
    
    .draggable-widget.resizing {
        opacity: 0.9;
        z-index: 1000 !important;
        box-shadow: 0 8px 16px rgba(0,0,0,0.5) !important;
    }
    
    .draggable-widget::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border: 2px dashed transparent;
        pointer-events: none;
        transition: border-color 0.2s;
        z-index: -1;
    }
    
    .draggable-widget:hover::before {
        border-color: #007bff;
    }
    
    /* Resize handles - Interact.js will handle these automatically */
    .draggable-widget .resize-handle {
        display: none; /* Hide manual handles - Interact.js handles resize */
    }
    
    /* Make card body draggable */
    .draggable-widget {
        cursor: move !important;
        touch-action: none; /* Prevent touch scrolling on mobile */
    }
    
    /* Allow all pointer events on the widget container */
    .draggable-widget,
    .draggable-widget * {
        pointer-events: auto;
    }
    
    /* Prevent text selection while dragging */
    .draggable-widget.dragging * {
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
    }
    
    #layoutCanvas {
        position: relative;
        background-image: 
            linear-gradient(rgba(0,0,0,0.05) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0,0,0,0.05) 1px, transparent 1px);
        background-size: 20px 20px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/interactjs@1.10.24/dist/interact.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if interact is loaded
    if (typeof interact === 'undefined') {
        console.error('Interact.js library not loaded!');
        alert('Error: Interact.js library failed to load. Please refresh the page.');
        return;
    }
    
    const canvas = document.getElementById('layoutCanvas');
    const saveBtn = document.getElementById('savePositionsBtn');
    
    // Get all draggable widgets
    const widgets = document.querySelectorAll('.draggable-widget');
    
    // Check if layout is locked (default: locked = false means unlocked)
    let isLayoutLocked = false;
    
    // Initialize drag and drop immediately (layout is unlocked by default)
    isLayoutLocked = false;
    
    function initializeDragAndDrop() {
        // First, unset any existing interact instances to prevent duplicates
        widgets.forEach(function(widget) {
            interact(widget).unset();
        });
        
        widgets.forEach(function(widget) {
            // Skip if layout is locked
            if (isLayoutLocked) {
                return;
            }
            
            // Get initial position from style
            let currentX = parseFloat(widget.style.left) || 0;
            let currentY = parseFloat(widget.style.top) || 0;
            
            // Make the widget container draggable
            interact(widget)
            .draggable({
                allowFrom: null, // Allow dragging from anywhere on the widget
                ignoreFrom: '.resize-handle', // Don't allow drag from resize handles
                listeners: {
                    start(event) {
                        widget.classList.add('dragging');
                        // Get current position at start (before any transform)
                        const rect = widget.getBoundingClientRect();
                        const canvasRect = canvas.getBoundingClientRect();
                        currentX = rect.left - canvasRect.left;
                        currentY = rect.top - canvasRect.top;
                        
                        // Store initial transform offset
                        widget.setAttribute('data-start-x', currentX);
                        widget.setAttribute('data-start-y', currentY);
                    },
                    move(event) {
                        // Update position during drag
                        const newX = currentX + event.dx;
                        const newY = currentY + event.dy;
                        
                        // Apply transform for smooth dragging
                        widget.style.transform = `translate(${event.dx}px, ${event.dy}px)`;
                    },
                    end(event) {
                        widget.classList.remove('dragging');
                        
                        // Finalize position - update left/top with new position
                        const finalX = Math.max(0, currentX + event.dx);
                        const finalY = Math.max(0, currentY + event.dy);
                        
                        widget.style.left = finalX + 'px';
                        widget.style.top = finalY + 'px';
                        widget.style.transform = '';
                        
                        // Update current position for next drag
                        currentX = finalX;
                        currentY = finalY;
                    }
                },
                modifiers: [
                    interact.modifiers.restrictRect({
                        restriction: canvas,
                        endOnly: true
                    })
                ]
            })
            // Make resizable - allow resize from all edges
            .resizable({
                edges: { left: true, right: true, bottom: true, top: true },
                allowFrom: null, // Allow resize from anywhere (will be handled by edges)
                listeners: {
                    start(event) {
                        widget.classList.add('resizing');
                    },
                    move(event) {
                        // Get current dimensions
                        const rect = event.rect;
                        
                        // Enforce minimum size
                        const newWidth = Math.max(200, rect.width);
                        const newHeight = Math.max(150, rect.height);
                        
                        // Update element size
                        widget.style.width = newWidth + 'px';
                        widget.style.height = newHeight + 'px';
                        
                        // Update position if resizing from top or left
                        if (event.deltaRect.left !== 0 || event.deltaRect.top !== 0) {
                            const currentLeft = parseFloat(widget.style.left) || 0;
                            const currentTop = parseFloat(widget.style.top) || 0;
                            currentX = currentLeft + event.deltaRect.left;
                            currentY = currentTop + event.deltaRect.top;
                            widget.style.left = Math.max(0, currentX) + 'px';
                            widget.style.top = Math.max(0, currentY) + 'px';
                        }
                        
                        // Store new dimensions
                        widget.setAttribute('data-width', newWidth);
                        widget.setAttribute('data-height', newHeight);
                    },
                    end(event) {
                        widget.classList.remove('resizing');
                    }
                },
                modifiers: [
                    interact.modifiers.restrictSize({
                        min: { width: 200, height: 150 }
                    }),
                    interact.modifiers.restrictEdges({
                        outer: canvas
                    })
                ]
            });
        });
    }
    
    // Initialize drag and drop on page load
    initializeDragAndDrop();
    
    // Save positions
    if (saveBtn) {
        saveBtn.addEventListener('click', function() {
            const positions = [];
            
            widgets.forEach(function(widget) {
                const widgetId = widget.getAttribute('data-widget-id');
                // Get final position (left/top after any transforms)
                let x = parseFloat(widget.style.left) || 0;
                let y = parseFloat(widget.style.top) || 0;
                
                // If there's a transform, add it to position
                const transform = widget.style.transform;
                if (transform && transform !== 'none' && transform !== '') {
                    const match = transform.match(/translate\(([-\d.]+)px,\s*([-\d.]+)px\)/);
                    if (match) {
                        x += parseFloat(match[1]) || 0;
                        y += parseFloat(match[2]) || 0;
                    }
                }
                
                const width = parseFloat(widget.style.width) || parseFloat(widget.getAttribute('data-width')) || 300;
                const height = parseFloat(widget.style.height) || parseFloat(widget.getAttribute('data-height')) || 150;
                
                positions.push({
                    id: parseInt(widgetId),
                    position_x: Math.max(0, Math.round(x)),
                    position_y: Math.max(0, Math.round(y)),
                    width: Math.round(width),
                    height: Math.round(height)
                });
            });
        
        // Send AJAX request to save positions
        fetch('{{ route("admin.widgets.update-positions") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ positions: positions })
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => Promise.reject(err));
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Reset transform attributes and update left/top
                widgets.forEach(function(widget) {
                    const x = parseFloat(widget.style.left) + (parseFloat(widget.getAttribute('data-x')) || 0);
                    const y = parseFloat(widget.style.top) + (parseFloat(widget.getAttribute('data-y')) || 0);
                    
                    widget.style.left = Math.max(0, Math.round(x)) + 'px';
                    widget.style.top = Math.max(0, Math.round(y)) + 'px';
                    widget.style.transform = '';
                    widget.setAttribute('data-x', 0);
                    widget.setAttribute('data-y', 0);
                });
                
                // Show success message
                const alert = document.createElement('div');
                alert.className = 'alert alert-success alert-dismissible fade show';
                alert.innerHTML = `
                    ${data.message || 'Positions saved successfully!'}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.querySelector('.container-fluid').insertBefore(alert, document.querySelector('.alert-info'));
                
                // Auto-dismiss after 3 seconds
                setTimeout(() => {
                    alert.remove();
                }, 3000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            const errorMsg = error.message || (error.errors ? JSON.stringify(error.errors) : 'Failed to save positions. Please try again.');
            alert('Error: ' + errorMsg);
        });
    });

    // Save as template
    const saveTemplateBtn = document.getElementById('saveTemplateBtn');
    if (saveTemplateBtn) {
        saveTemplateBtn.addEventListener('click', function() {
            const templateName = document.getElementById('templateName').value.trim();
            const templateDescription = document.getElementById('templateDescription').value.trim();
            
            if (!templateName) {
                alert('Please enter a template name.');
                return;
            }
            
            const positions = [];
            widgets.forEach(function(widget) {
                const widgetId = widget.getAttribute('data-widget-id');
                const x = parseFloat(widget.style.left) + (parseFloat(widget.getAttribute('data-x')) || 0);
                const y = parseFloat(widget.style.top) + (parseFloat(widget.getAttribute('data-y')) || 0);
                
                positions.push({
                    id: parseInt(widgetId),
                    position_x: Math.max(0, Math.round(x)),
                    position_y: Math.max(0, Math.round(y))
                });
            });
            
            fetch('{{ route("admin.widgets.save-template") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    template_name: templateName,
                    description: templateDescription,
                    widget_positions: positions
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => Promise.reject(err));
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Reset transform attributes
                    widgets.forEach(function(widget) {
                        const x = parseFloat(widget.style.left) + (parseFloat(widget.getAttribute('data-x')) || 0);
                        const y = parseFloat(widget.style.top) + (parseFloat(widget.getAttribute('data-y")) || 0);
                        
                        widget.style.left = Math.max(0, Math.round(x)) + 'px';
                        widget.style.top = Math.max(0, Math.round(y)) + 'px';
                        widget.style.transform = '';
                        widget.setAttribute('data-x', 0);
                        widget.setAttribute('data-y', 0);
                    });
                    
                    // Show success message
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-success alert-dismissible fade show';
                    alert.innerHTML = `
                        ${data.message || 'Template saved successfully!'}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    const container = document.querySelector('.container-fluid');
                    const existingAlert = container.querySelector('.alert-info');
                    if (existingAlert) {
                        container.insertBefore(alert, existingAlert.nextSibling);
                    } else {
                        container.insertBefore(alert, container.firstChild);
                    }
                    
                    setTimeout(() => {
                        alert.remove();
                    }, 3000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const errorMsg = error.message || (error.errors ? JSON.stringify(error.errors) : 'Failed to save template. Please try again.');
                alert('Error: ' + errorMsg);
            });
        });
    }
});
</script>
@endpush
@endsection

