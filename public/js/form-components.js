// Form Components JavaScript Helper Functions

// File Upload Handler
function handleFileUpload(input, fieldId) {
    const files = input.files;
    const nameSpan = document.getElementById(fieldId + '_name');
    const previewContainer = document.getElementById(fieldId + '_preview');
    
    if (files.length > 0) {
        let fileNames = [];
        for (let i = 0; i < files.length; i++) {
            fileNames.push(files[i].name);
            
            // Preview images
            if (previewContainer && files[i].type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.maxWidth = '200px';
                    img.style.maxHeight = '200px';
                    img.style.margin = '5px';
                    img.className = 'img-thumbnail';
                    previewContainer.appendChild(img);
                };
                reader.readAsDataURL(files[i]);
            }
        }
        nameSpan.textContent = fileNames.join(', ');
    } else {
        nameSpan.textContent = 'No file chosen';
        if (previewContainer) {
            previewContainer.innerHTML = '';
        }
    }
}

// Camera Capture
function openCamera(fieldId) {
    const input = document.getElementById(fieldId);
    input.click();
    input.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById(fieldId + '_preview');
                if (preview) {
                    preview.innerHTML = '<img src="' + e.target.result + '" class="img-thumbnail" style="max-width: 300px;">';
                }
            };
            reader.readAsDataURL(e.target.files[0]);
        }
    });
}

// Signature Pad
let signaturePads = {};

function initSignaturePad(fieldId) {
    const canvas = document.getElementById(fieldId + '_canvas');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    let isDrawing = false;
    let lastX = 0;
    let lastY = 0;
    
    canvas.addEventListener('mousedown', (e) => {
        isDrawing = true;
        const rect = canvas.getBoundingClientRect();
        lastX = e.clientX - rect.left;
        lastY = e.clientY - rect.top;
    });
    
    canvas.addEventListener('mousemove', (e) => {
        if (!isDrawing) return;
        const rect = canvas.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        ctx.beginPath();
        ctx.moveTo(lastX, lastY);
        ctx.lineTo(x, y);
        ctx.strokeStyle = '#000';
        ctx.lineWidth = 2;
        ctx.stroke();
        
        lastX = x;
        lastY = y;
        
        // Save to hidden input
        document.getElementById(fieldId).value = canvas.toDataURL();
    });
    
    canvas.addEventListener('mouseup', () => {
        isDrawing = false;
    });
    
    canvas.addEventListener('mouseleave', () => {
        isDrawing = false;
    });
}

function clearSignature(fieldId) {
    const canvas = document.getElementById(fieldId + '_canvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        document.getElementById(fieldId).value = '';
    }
}

// Rating Stars
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.rating-stars').forEach(rating => {
        const stars = rating.querySelectorAll('input[type="radio"]');
        stars.forEach(star => {
            star.addEventListener('change', function() {
                const hiddenInput = rating.closest('.rating-wrapper').querySelector('input[type="hidden"]');
                if (hiddenInput) {
                    hiddenInput.value = this.value;
                }
            });
        });
    });
});

// Tags Input
function handleTagInput(event, fieldId) {
    if (event.key === 'Enter') {
        event.preventDefault();
        const input = event.target;
        const tag = input.value.trim();
        if (tag) {
            addTag(tag, fieldId);
            input.value = '';
        }
    }
}

function addTag(tag, fieldId) {
    const tagsContainer = document.getElementById(fieldId + '_tags');
    const hiddenInput = document.getElementById(fieldId);
    
    const tagElement = document.createElement('span');
    tagElement.className = 'badge bg-primary tag-item me-1 mb-1';
    tagElement.innerHTML = tag + ' <button type="button" class="btn-close btn-close-white ms-1" onclick="removeTag(this, \'' + fieldId + '\')"></button>';
    tagsContainer.appendChild(tagElement);
    
    // Update hidden input
    const tags = Array.from(tagsContainer.querySelectorAll('.tag-item')).map(t => t.textContent.trim().replace('×', ''));
    hiddenInput.value = tags.join(',');
}

function removeTag(button, fieldId) {
    button.closest('.tag-item').remove();
    const tagsContainer = document.getElementById(fieldId + '_tags');
    const hiddenInput = document.getElementById(fieldId);
    const tags = Array.from(tagsContainer.querySelectorAll('.tag-item')).map(t => t.textContent.trim().replace('×', ''));
    hiddenInput.value = tags.join(',');
}

// Auto-complete
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.autocomplete-input').forEach(input => {
        const suggestions = document.getElementById(input.id + '_suggestions');
        const source = JSON.parse(input.getAttribute('data-source') || '[]');
        
        input.addEventListener('input', function() {
            const value = this.value.toLowerCase();
            suggestions.innerHTML = '';
            
            if (value.length > 0) {
                source.forEach(item => {
                    const label = (item.label || item).toLowerCase();
                    if (label.includes(value)) {
                        const div = document.createElement('div');
                        div.className = 'autocomplete-suggestion';
                        div.textContent = item.label || item;
                        div.onclick = function() {
                            input.value = item.label || item;
                            suggestions.innerHTML = '';
                        };
                        suggestions.appendChild(div);
                    }
                });
            }
        });
    });
});

// Pincode Auto-fill
function fetchPincodeData(pincode, fieldId) {
    if (pincode.length === 6) {
        // Using India Post API (free)
        fetch(`https://api.postalpincode.in/pincode/${pincode}`)
            .then(response => response.json())
            .then(data => {
                const detailsDiv = document.getElementById(fieldId + '_details');
                if (data[0] && data[0].Status === 'Success' && data[0].PostOffice) {
                    const postOffice = data[0].PostOffice[0];
                    detailsDiv.innerHTML = `
                        <div class="alert alert-info">
                            <strong>${postOffice.Name}</strong><br>
                            ${postOffice.District}, ${postOffice.State}
                        </div>
                    `;
                } else {
                    detailsDiv.innerHTML = '<div class="alert alert-warning">Invalid pincode</div>';
                }
            })
            .catch(err => {
                console.error('Pincode API error:', err);
            });
    }
}

// GPS Location
function getCurrentLocation(fieldId) {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                document.getElementById(fieldId + '_lat').value = lat;
                document.getElementById(fieldId + '_lng').value = lng;
                
                // Reverse geocoding (using Nominatim - free)
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById(fieldId).value = data.display_name || `${lat}, ${lng}`;
                    });
            },
            function(error) {
                alert('Error getting location: ' + error.message);
            }
        );
    } else {
        alert('Geolocation is not supported by this browser.');
    }
}

// Repeater
function addRepeaterItem(fieldId, config) {
    const itemsContainer = document.getElementById(fieldId + '_items');
    const itemIndex = itemsContainer.children.length;
    
    const itemDiv = document.createElement('div');
    itemDiv.className = 'repeater-item border p-3 mb-2';
    itemDiv.innerHTML = `
        <div class="d-flex justify-content-between mb-2">
            <strong>Item ${itemIndex + 1}</strong>
            <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.repeater-item').remove()">Remove</button>
        </div>
        ${generateRepeaterFields(config, fieldId, itemIndex)}
    `;
    
    itemsContainer.appendChild(itemDiv);
}

function generateRepeaterFields(config, fieldId, index) {
    // This would generate fields based on config
    // For now, return a simple text input
    return `<input type="text" name="${fieldId}[${index}][value]" class="form-control" placeholder="Enter value">`;
}

// OTP Input
function moveToNextOtp(input, fieldId) {
    if (input.value.length === 1) {
        const nextInput = input.nextElementSibling;
        if (nextInput && nextInput.classList.contains('otp-digit')) {
            nextInput.focus();
        }
    }
}

function resendOTP(fieldId) {
    alert('OTP resent! (This would trigger backend API call)');
    // Clear all OTP inputs
    document.querySelectorAll(`[id^="${fieldId}_"]`).forEach(input => {
        if (input.classList.contains('otp-digit')) {
            input.value = '';
        }
    });
    // Focus first input
    document.getElementById(fieldId + '_1').focus();
}

// Initialize signature pads on page load
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[id$="_canvas"]').forEach(canvas => {
        const fieldId = canvas.id.replace('_canvas', '');
        initSignaturePad(fieldId);
    });
});

