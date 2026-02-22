<div class="form-section">
    <h3 class="section-title">Customer Details</h3>
    
    <div class="row form-row">
        <div class="col-md-6">
            <label class="form-label">Client Name <span class="text-danger">*</span></label>
            <input type="text" 
                   class="form-control @error('client_name') is-invalid @enderror" 
                   name="client_name" 
                   value="{{ old('client_name') }}" 
                   placeholder="Enter client name"
                   required>
            @error('client_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="col-md-6">
            <label class="form-label">Client Contact Number <span class="text-danger">*</span></label>
            <input type="tel" 
                   class="form-control @error('client_contact_number') is-invalid @enderror" 
                   name="client_contact_number" 
                   value="{{ old('client_contact_number') }}" 
                   placeholder="Enter contact number"
                   required>
            @error('client_contact_number')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row form-row">
        <div class="col-md-6">
            <label class="form-label">Occupation</label>
            <input type="text" 
                   class="form-control @error('occupation') is-invalid @enderror" 
                   name="occupation" 
                   value="{{ old('occupation') }}" 
                   placeholder="Enter occupation">
            @error('occupation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Current Living City</label>
            <input type="text" 
                   class="form-control @error('current_living_city') is-invalid @enderror" 
                   name="current_living_city" 
                   value="{{ old('current_living_city') }}" 
                   placeholder="Enter city">
            @error('current_living_city')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row form-row">
        <div class="col-md-6">
            <label class="form-label">Visit Date</label>
            <div class="date-input-wrapper">
                <input type="date" 
                       class="form-control @error('visit_date') is-invalid @enderror" 
                       name="visit_date" 
                       id="visit_date"
                       value="{{ old('visit_date', '') }}"
                       readonly
                       style="background-color: #e9ecef; cursor: not-allowed;">
                <i class="bi bi-calendar"></i>
            </div>
            @error('visit_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                var visitDateInput = document.getElementById('visit_date');
                if (visitDateInput && !visitDateInput.value) {
                    var today = new Date();
                    var year = today.getFullYear();
                    var month = String(today.getMonth() + 1).padStart(2, '0');
                    var day = String(today.getDate()).padStart(2, '0');
                    visitDateInput.value = year + '-' + month + '-' + day;
                }
            });
            </script>
        </div>

        <div class="col-md-6">
            <label class="form-label">Preferred Size</label>
            <input type="text" 
                   class="form-control @error('preferred_size') is-invalid @enderror" 
                   name="preferred_size" 
                   value="{{ old('preferred_size') }}" 
                   placeholder="e.g., 2BHK, 3BHK, Villa">
            @error('preferred_size')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row form-row">
        <div class="col-md-6">
            <label class="form-label">Client Budget</label>
            <div class="budget-group">
                <input type="number" 
                       class="form-control @error('client_budget') is-invalid @enderror" 
                       name="client_budget" 
                       value="{{ old('client_budget') }}" 
                       placeholder="Enter amount"
                       min="0" 
                       step="0.01">
                <select class="form-select" name="budget_currency">
                    <option value="lakhs" {{ old('budget_currency', 'lakhs') === 'lakhs' ? 'selected' : '' }}>Lakhs</option>
                    <option value="cr" {{ old('budget_currency') === 'cr' ? 'selected' : '' }}>CR</option>
                </select>
            </div>
            @error('client_budget')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Finalize Time Period</label>
            <select class="form-select @error('finalize_time_period') is-invalid @enderror" name="finalize_time_period">
                <option value="">Select</option>
                <option value="Immediate" {{ old('finalize_time_period') === 'Immediate' ? 'selected' : '' }}>Immediate</option>
                <option value="1 month" {{ old('finalize_time_period') === '1 month' ? 'selected' : '' }}>1 Month</option>
                <option value="3 months" {{ old('finalize_time_period') === '3 months' ? 'selected' : '' }}>3 Months</option>
                <option value="6 months" {{ old('finalize_time_period') === '6 months' ? 'selected' : '' }}>6 Months</option>
                <option value="1 year" {{ old('finalize_time_period') === '1 year' ? 'selected' : '' }}>1 Year</option>
            </select>
            @error('finalize_time_period')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row form-row">
        <div class="col-md-6">
            <label class="form-label">Purpose</label>
            <select class="form-select @error('purpose') is-invalid @enderror" name="purpose">
                <option value="">Select</option>
                <option value="Investment" {{ old('purpose') === 'Investment' ? 'selected' : '' }}>Investment</option>
                <option value="Self Use" {{ old('purpose') === 'Self Use' ? 'selected' : '' }}>Self Use</option>
                <option value="Both" {{ old('purpose') === 'Both' ? 'selected' : '' }}>Both</option>
            </select>
            @error('purpose')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Image Upload <span class="text-danger">*</span></label>
            <div class="file-upload-wrapper">
                <input type="file" 
                       class="form-control d-none" 
                       id="image_upload" 
                       name="image" 
                       accept="image/*"
                       required
                       onchange="document.getElementById('file_name').textContent = this.files[0] ? this.files[0].name : 'No file chosen'">
                <button type="button" class="btn-file" onclick="document.getElementById('image_upload').click()">Choose File</button>
                <span class="file-name" id="file_name">No file chosen</span>
            </div>
            @error('image')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row form-row">
        <div class="col-12">
            <label class="form-label">Remark</label>
            <textarea class="form-control @error('remark') is-invalid @enderror" 
                      name="remark" 
                      rows="4"
                      placeholder="Additional notes or remarks">{{ old('remark') }}</textarea>
            @error('remark')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

