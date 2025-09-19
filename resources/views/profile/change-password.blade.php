@extends('layouts.app')

@section('title', 'Change Password')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Change Password</h1>
        <p class="text-gray-600">Update your account password for better security</p>
    </div>

    <div class="max-w-md mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6">
            <form action="{{ route('profile.change-password') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Current Password -->
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Current Password *</label>
                    <input type="password" name="current_password" id="current_password" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter your current password">
                    @error('current_password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- New Password -->
                <div>
                    <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">New Password *</label>
                    <input type="password" name="new_password" id="new_password" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter your new password">
                    <div class="mt-2">
                        <div class="flex items-center space-x-2 text-xs text-gray-500">
                            <span>Password must contain:</span>
                        </div>
                        <div class="mt-1 space-y-1">
                            <div class="flex items-center space-x-2 text-xs">
                                <span id="length-check" class="text-gray-400">●</span>
                                <span class="text-gray-500">At least 8 characters</span>
                            </div>
                            <div class="flex items-center space-x-2 text-xs">
                                <span id="uppercase-check" class="text-gray-400">●</span>
                                <span class="text-gray-500">One uppercase letter</span>
                            </div>
                            <div class="flex items-center space-x-2 text-xs">
                                <span id="lowercase-check" class="text-gray-400">●</span>
                                <span class="text-gray-500">One lowercase letter</span>
                            </div>
                            <div class="flex items-center space-x-2 text-xs">
                                <span id="number-check" class="text-gray-400">●</span>
                                <span class="text-gray-500">One number</span>
                            </div>
                            <div class="flex items-center space-x-2 text-xs">
                                <span id="special-check" class="text-gray-400">●</span>
                                <span class="text-gray-500">One special character</span>
                            </div>
                        </div>
                    </div>
                    @error('new_password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Confirm New Password -->
                <div>
                    <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password *</label>
                    <input type="password" name="new_password_confirmation" id="new_password_confirmation" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Confirm your new password">
                    <div id="password-match" class="mt-1 text-xs text-gray-500 hidden">
                        <span class="text-green-600">✓ Passwords match</span>
                    </div>
                    <div id="password-mismatch" class="mt-1 text-xs text-gray-500 hidden">
                        <span class="text-red-600">✗ Passwords do not match</span>
                    </div>
                </div>
                
                <!-- Security Notice -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <i class="fas fa-shield-alt text-blue-600 mr-2 mt-1"></i>
                        <div>
                            <h4 class="text-sm font-medium text-blue-900 mb-1">Security Notice</h4>
                            <ul class="text-xs text-blue-700 space-y-1">
                                <li>• Your password will be securely encrypted</li>
                                <li>• You'll be logged out after changing your password</li>
                                <li>• Use a strong, unique password for better security</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('dashboard') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        Cancel
                    </a>
                    <button type="submit" id="submit-btn" disabled
                            class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-key mr-2"></i>Change Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const newPasswordInput = document.getElementById('new_password');
const confirmPasswordInput = document.getElementById('new_password_confirmation');
const submitBtn = document.getElementById('submit-btn');

// Password strength validation
function validatePassword(password) {
    const checks = {
        length: password.length >= 8,
        uppercase: /[A-Z]/.test(password),
        lowercase: /[a-z]/.test(password),
        number: /[0-9]/.test(password),
        special: /[!@#$%^&*(),.?":{}|<>]/.test(password)
    };
    
    // Update check indicators
    document.getElementById('length-check').textContent = checks.length ? '✓' : '●';
    document.getElementById('length-check').className = checks.length ? 'text-green-600' : 'text-gray-400';
    
    document.getElementById('uppercase-check').textContent = checks.uppercase ? '✓' : '●';
    document.getElementById('uppercase-check').className = checks.uppercase ? 'text-green-600' : 'text-gray-400';
    
    document.getElementById('lowercase-check').textContent = checks.lowercase ? '✓' : '●';
    document.getElementById('lowercase-check').className = checks.lowercase ? 'text-green-600' : 'text-gray-400';
    
    document.getElementById('number-check').textContent = checks.number ? '✓' : '●';
    document.getElementById('number-check').className = checks.number ? 'text-green-600' : 'text-gray-400';
    
    document.getElementById('special-check').textContent = checks.special ? '✓' : '●';
    document.getElementById('special-check').className = checks.special ? 'text-green-600' : 'text-gray-400';
    
    return Object.values(checks).every(check => check);
}

// Password confirmation validation
function validatePasswordConfirmation() {
    const newPassword = newPasswordInput.value;
    const confirmPassword = confirmPasswordInput.value;
    
    if (confirmPassword === '') {
        document.getElementById('password-match').classList.add('hidden');
        document.getElementById('password-mismatch').classList.add('hidden');
        return false;
    }
    
    if (newPassword === confirmPassword) {
        document.getElementById('password-match').classList.remove('hidden');
        document.getElementById('password-mismatch').classList.add('hidden');
        return true;
    } else {
        document.getElementById('password-match').classList.add('hidden');
        document.getElementById('password-mismatch').classList.remove('hidden');
        return false;
    }
}

// Update submit button state
function updateSubmitButton() {
    const isPasswordValid = validatePassword(newPasswordInput.value);
    const isPasswordConfirmed = validatePasswordConfirmation();
    const hasCurrentPassword = document.getElementById('current_password').value.length > 0;
    
    submitBtn.disabled = !(isPasswordValid && isPasswordConfirmed && hasCurrentPassword);
}

// Event listeners
newPasswordInput.addEventListener('input', updateSubmitButton);
confirmPasswordInput.addEventListener('input', updateSubmitButton);
document.getElementById('current_password').addEventListener('input', updateSubmitButton);

// Initial validation
updateSubmitButton();
</script>
@endsection 