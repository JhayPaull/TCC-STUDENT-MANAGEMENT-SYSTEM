@if(session('generated_credentials'))
    @php $credentials = session('generated_credentials'); @endphp
    <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
        <div class="flex items-center mb-4">
            <i class="bi bi-check-circle-fill text-green-600 text-2xl mr-3"></i>
            <div>
                <h3 class="text-lg font-semibold text-green-800">Account Created Successfully!</h3>
                <p class="text-green-700">The following credentials have been generated:</p>
            </div>
        </div>
        
        <div class="bg-white rounded-lg p-4 border border-green-300">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @if(isset($credentials['student_id']))
                    <div class="bg-blue-50 p-3 rounded">
                        <label class="block text-sm font-medium text-blue-800 mb-1">Student ID</label>
                        <div class="text-lg font-mono font-bold text-blue-900" id="student-id">{{ $credentials['student_id'] }}</div>
                        <button onclick="copyToClipboard('student-id')" class="text-xs text-blue-600 hover:text-blue-800 mt-1">
                            <i class="bi bi-clipboard"></i> Copy
                        </button>
                    </div>
                @endif
                
                @if(isset($credentials['faculty_id']))
                    <div class="bg-purple-50 p-3 rounded">
                        <label class="block text-sm font-medium text-purple-800 mb-1">Faculty ID</label>
                        <div class="text-lg font-mono font-bold text-purple-900" id="faculty-id">{{ $credentials['faculty_id'] }}</div>
                        <button onclick="copyToClipboard('faculty-id')" class="text-xs text-purple-600 hover:text-purple-800 mt-1">
                            <i class="bi bi-clipboard"></i> Copy
                        </button>
                    </div>
                @endif
                
                <div class="bg-gray-50 p-3 rounded">
                    <label class="block text-sm font-medium text-gray-800 mb-1">Email</label>
                    <div class="text-lg font-mono font-bold text-gray-900" id="email">{{ $credentials['email'] }}</div>
                    <button onclick="copyToClipboard('email')" class="text-xs text-gray-600 hover:text-gray-800 mt-1">
                        <i class="bi bi-clipboard"></i> Copy
                    </button>
                </div>
                
                <div class="bg-red-50 p-3 rounded">
                    <label class="block text-sm font-medium text-red-800 mb-1">Generated Password</label>
                    <div class="flex items-center">
                        <div class="text-lg font-mono font-bold text-red-900 mr-2" id="password">{{ $credentials['password'] }}</div>
                        <button onclick="togglePassword()" class="text-red-600 hover:text-red-800">
                            <i class="bi bi-eye" id="password-toggle"></i>
                        </button>
                    </div>
                    <button onclick="copyToClipboard('password')" class="text-xs text-red-600 hover:text-red-800 mt-1">
                        <i class="bi bi-clipboard"></i> Copy
                    </button>
                </div>
            </div>
            
            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded">
                <div class="flex items-start">
                    <i class="bi bi-exclamation-triangle-fill text-yellow-600 mr-2 mt-1"></i>
                    <div class="text-sm text-yellow-800">
                        <strong>Important:</strong> Please share these credentials securely with the user. 
                        The user can change their password after first login.
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function copyToClipboard(elementId) {
            const element = document.getElementById(elementId);
            const text = element.textContent || element.innerText;
            
            navigator.clipboard.writeText(text).then(function() {
                // Visual feedback
                const button = element.nextElementSibling;
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="bi bi-check"></i> Copied!';
                setTimeout(() => {
                    button.innerHTML = originalText;
                }, 2000);
            });
        }
        
        function togglePassword() {
            const passwordElement = document.getElementById('password');
            const toggleIcon = document.getElementById('password-toggle');
            
            if (passwordElement.style.filter === 'blur(5px)') {
                passwordElement.style.filter = 'none';
                toggleIcon.className = 'bi bi-eye-slash';
            } else {
                passwordElement.style.filter = 'blur(5px)';
                toggleIcon.className = 'bi bi-eye';
            }
        }
        
        // Initially blur the password
        document.addEventListener('DOMContentLoaded', function() {
            const passwordElement = document.getElementById('password');
            if (passwordElement) {
                passwordElement.style.filter = 'blur(5px)';
            }
        });
    </script>
@endif