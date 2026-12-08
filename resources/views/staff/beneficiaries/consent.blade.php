@extends('staff.layouts.app')
@section('title', 'Beneficiary Consent')

@push('styles')
<style>
.consent-container {
    max-width: 800px;
    margin: 2rem auto;
    background: white;
    border-radius: 12px;
    padding: 2.5rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.consent-header {
    text-align: center;
    margin-bottom: 2rem;
}

.consent-header h1 {
    color: #1a3d1f;
    margin: 0 0 0.5rem 0;
    font-size: 2rem;
}

.consent-header p {
    color: #6b7280;
    margin: 0;
    font-size: 1.1rem;
}

.consent-text {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    max-height: 400px;
    overflow-y: auto;
}

.consent-text p {
    margin: 0 0 1rem 0;
    line-height: 1.6;
    color: #374151;
}

.consent-text p:last-child {
    margin-bottom: 0;
}

.consent-text strong {
    color: #1a3d1f;
}

.consent-checkbox-wrapper {
    display: flex;
    justify-content: center;
    margin-bottom: 2rem;
}

.consent-checkbox-wrapper label {
    display: flex;
    align-items: center;
    cursor: pointer;
    font-size: 1.1rem;
    color: #374151;
}

.consent-checkbox-wrapper input[type="checkbox"] {
    width: 24px;
    height: 24px;
    margin-right: 0.75rem;
    accent-color: #1a3d1f;
    cursor: pointer;
}

.consent-actions {
    display: flex;
    justify-content: center;
    gap: 1rem;
}

.btn-consent {
    padding: 0.875rem 2rem;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-primary {
    background: #1a3d1f;
    color: white;
    border: none;
}

.btn-primary:hover {
    background: #14521a;
}

.btn-primary:disabled {
    background: #9ca3af;
    cursor: not-allowed;
}

.btn-secondary {
    background: #e5e7eb;
    color: #374151;
    border: none;
}

.btn-secondary:hover {
    background: #d1d5db;
}
</style>
@endpush

@section('content')
<div class="dash-header">
    <div class="dash-header-content">
        <h1>Beneficiary Interview Consent</h1>
        <p class="page-description">Please review and agree to the consent terms before proceeding.</p>
    </div>
    <x-back-button href="{{ route('staff.beneficiaries.index') }}" label="Back" />
</div>

<div class="consent-container">
    <div class="consent-header">
        <h1>Consent Required</h1>
        <p>Please read and understand the following information before proceeding with the beneficiary interview.</p>
    </div>

    <div class="consent-text">
        <p><strong>1. Purpose of Interview:</strong> This interview is conducted to collect information for disaster relief beneficiary verification and assistance purposes. The data will be used to determine eligibility for relief programs and to ensure fair distribution of aid.</p>
        
        <p><strong>2. Data Collection:</strong> Personal information including name, age, family details, contact information, and socio-economic status will be collected. This information is necessary to assess vulnerability and eligibility for assistance.</p>
        
        <p><strong>3. Confidentiality:</strong> All information collected will be kept confidential and used only for relief distribution purposes. Your personal data will not be shared with third parties without your explicit consent, except as required by law.</p>
        
        <p><strong>4. Voluntary Participation:</strong> Participation in this interview is voluntary. You may choose not to answer any question. However, incomplete information may affect eligibility for certain relief programs.</p>
        
        <p><strong>5. Data Accuracy:</strong> By proceeding, you confirm that the information provided is accurate and complete to the best of your knowledge. Providing false information may result in disqualification from relief programs.</p>
        
        <p><strong>6. Data Retention:</strong> Your information will be retained for as long as necessary for relief program administration and compliance with legal requirements. You may request the deletion of your personal data at any time.</p>
        
        <p><strong>7. Rights:</strong> You have the right to access, correct, or delete your personal information. You may withdraw consent at any time, which may affect your continued participation in relief programs.</p>
    </div>

    <div class="consent-checkbox-wrapper">
        <label>
            <input type="checkbox" id="consent-checkbox" onchange="toggleProceedButton()">
            <span>I have read and understand the above information. I consent to proceed with the beneficiary interview.</span>
        </label>
    </div>

    <div class="consent-actions">
        <a href="{{ route('staff.beneficiaries.index') }}" class="btn-consent btn-secondary">
            <i class="fas fa-times"></i> Cancel
        </a>
        <button type="button" id="proceed-button" class="btn-consent btn-primary" disabled onclick="proceedToInterview()" data-recommended-id="{{ $recommended_id ?? '' }}">
            <i class="fas fa-check"></i> I Agree, Proceed to Interview
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleProceedButton() {
    const checkbox = document.getElementById('consent-checkbox');
    const proceedButton = document.getElementById('proceed-button');

    if (checkbox.checked) {
        proceedButton.disabled = false;
    } else {
        proceedButton.disabled = true;
    }
}

function proceedToInterview() {
    const proceedButton = document.getElementById('proceed-button');
    const recommendedId = proceedButton.getAttribute('data-recommended-id');
    let url = '{{ route('staff.beneficiaries.create') }}?consent=1';
    if (recommendedId) {
        url += '&recommended_id=' + recommendedId;
    }
    window.location.href = url;
}
</script>
@endpush
