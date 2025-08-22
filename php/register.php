

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | AgroTrust</title>
    <link rel="stylesheet" href="../css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-logo">
            <img src="../assets/logob.png" alt="AgroTrust Logo">
            <h1>AgroTrust</h1>
            <p>Blockchain-Powered Organic Certification</p>
        </div>

        <div class="auth-card">
            <h2>Create Your Account</h2>
            
            <form id="registerForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="firstName">First Name</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" id="firstName" name="firstName" placeholder="John" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="lastName">Last Name</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" id="lastName" name="lastName" placeholder="Doe" required>
                        </div>
                    </div>
                </div>


                <div class="form-group">
                    <label for="registerEmail">Email Address</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="registerEmail" name="email" placeholder="your@email.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="phoneNumber">Phone Number</label>
                    <div class="input-with-icon">
                        <i class="fas fa-phone"></i>
                        <input type="tel" id="phoneNumber" name="phone" placeholder="+880 1XXX-XXXXXX" required>
                    </div>
                </div>


                <div class="form-group">
                    <label for="nidNumber">National ID Number (NID) *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-id-card"></i>
                        <input type="text" id="nidNumber" name="nid" placeholder="Enter 10 digit NID" 
                               pattern="\d{10}" title="10digit NID number" required>
                        <button type="button" id="verifyNidBtn" class="btn-verify">Verify NID</button>
                    </div>
                    <div id="nidStatus" class="verification-status"></div>
                </div>

                <div class="form-group">
                    <label for="farmName">Farm Name (Optional)</label>
                    <input type="text" id="farmName" name="farmName" placeholder="Your farm name">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="farmSize">Farm Size (acres, Optional)</label>
                        <input type="number" id="farmSize" name="farmSize" placeholder="0.0" step="0.1" min="0.1">
                    </div>

                    <div class="form-group">
                        <label for="farmingMethod">Farming Method (Optional)</label>
                        <select id="farmingMethod" name="farmingMethod">
                            <option value="">Select Method</option>
                            <option value="organic">Organic</option>
                            <option value="permaculture">Permaculture</option>
                            <option value="biodynamic">Biodynamic</option>
                            <option value="traditional">Traditional</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="registerPassword">Password *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="registerPassword" name="password" placeholder="••••••••" 
                               minlength="8" required>
                        <button type="button" class="toggle-password" aria-label="Show password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="password-strength">
                        <span class="strength-bar"></span>
                        <span class="strength-bar"></span>
                        <span class="strength-bar"></span>
                        <span class="strength-text">Password strength</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirm Password *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="••••••••" required>
                    </div>
                    <div id="passwordMatch" class="verification-status"></div>
                </div>

                <div class="form-group checkbox-group">
                    <input type="checkbox" id="agreeTerms" name="agreeTerms" required>
                    <label for="agreeTerms">I agree to the <a href="terms.php">Terms of Service</a> and <a href="privacy.php">Privacy Policy</a></label>
                </div>

                <button type="submit" class="btn-auth" id="registerBtn">
                    <span>Create Account</span>
                    <i class="fas fa-spinner fa-spin" id="registerSpinner"></i>
                </button>

                <div class="auth-footer">
                    Already have an account? <a href="login.php">Login here</a>
                </div>
            </form>
        </div>

        <div class="auth-background">
            <div class="background-image"></div>
            <div class="background-overlay"></div>
        </div>
    </div>
        <script>
        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const passwordInput = this.previousElementSibling;
                const icon = this.querySelector('i');
                
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            });
        });

        // Password strength indicator
        document.getElementById('registerPassword').addEventListener('input', function() {
            const password = this.value;
            const strengthBars = document.querySelectorAll('.strength-bar');
            const strengthText = document.querySelector('.strength-text');
            
            let strength = 0;
            if (password.length >= 8) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            strengthBars.forEach((bar, index) => {
                bar.style.backgroundColor = index < strength ? 
                    (strength === 1 ? '#ff4757' : strength === 2 ? '#ffa502' : strength === 3 ? '#2ed573' : '#2ed573') : 
                    '#ddd';
            });
            
            const strengthLabels = ['Weak', 'Fair', 'Good', 'Strong'];
            strengthText.textContent = strengthLabels[strength - 1] || 'Password strength';
            strengthText.style.color = strength === 1 ? '#ff4757' : strength === 2 ? '#ffa502' : strength === 3 ? '#2ed573' : '#2ed573';
        });

        // Password confirmation check
        document.getElementById('confirmPassword').addEventListener('input', function() {
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = this.value;
            const matchStatus = document.getElementById('passwordMatch');
            
            if (confirmPassword === '') {
                matchStatus.textContent = '';
                matchStatus.className = 'verification-status';
            } else if (password === confirmPassword) {
                matchStatus.textContent = '✓ Passwords match';
                matchStatus.className = 'verification-status success';
            } else {
                matchStatus.textContent = '✗ Passwords do not match';
                matchStatus.className = 'verification-status error';
            }
        });

        // NID Verification
        document.getElementById('verifyNidBtn').addEventListener('click', async function() {
            const nid = document.getElementById('nidNumber').value;
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const statusDiv = document.getElementById('nidStatus');
            
            if (!nid || !firstName || !lastName) {
                alert('Please fill in first name, last name, and NID number first');
                return;
            }
            
            if (!/^\d{10,17}$/.test(nid)) {
                alert('Please enter a valid 10-17 digit NID number');
                return;
            }
            
            this.disabled = true;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';
            statusDiv.textContent = 'Verifying with government database...';
            statusDiv.className = 'verification-status processing';
            
            try {
                const response = await fetch('api/auth/verify_nid.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        nid: nid,
                        firstName: firstName,
                        lastName: lastName
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    statusDiv.textContent = '✓ NID verification successful';
                    statusDiv.className = 'verification-status success';
                    alert('NID verified successfully! You can now complete registration.');
                } else {
                    statusDiv.textContent = '✗ ' + data.message;
                    statusDiv.className = 'verification-status error';
                    alert('NID verification failed: ' + data.message);
                }
            } catch (error) {
                statusDiv.textContent = '✗ Verification error';
                statusDiv.className = 'verification-status error';
                console.error('Verification error:', error);
                alert('Verification service temporarily unavailable. Please try again later.');
            } finally {
                this.disabled = false;
                this.innerHTML = 'Verify NID';
            }
        });

        // Form submission
        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                firstName: document.getElementById('firstName').value,
                lastName: document.getElementById('lastName').value,
                email: document.getElementById('registerEmail').value,
                phone: document.getElementById('phoneNumber').value,
                nid: document.getElementById('nidNumber').value,
                password: document.getElementById('registerPassword').value,
                confirmPassword: document.getElementById('confirmPassword').value,
                agreeTerms: document.getElementById('agreeTerms').checked,
                farmName: document.getElementById('farmName').value,
                farmSize: document.getElementById('farmSize').value,
                farmingMethod: document.getElementById('farmingMethod').value
            };
            
            // Basic validation
            if (formData.password !== formData.confirmPassword) {
                alert('Passwords do not match');
                return;
            }
            
            if (!formData.agreeTerms) {
                alert('You must agree to the terms and conditions');
                return;
            }
            
            // Show loading
            document.getElementById('registerSpinner').style.display = 'inline-block';
            document.getElementById('registerBtn').disabled = true;
            
            try {
                const response = await fetch('api/auth/register.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Registration successful! You can now login.');
                    window.location.href = 'login.php';
                } else {
                    alert('Registration failed: ' + data.message);
                }
            } catch (error) {
                console.error('Registration error:', error);
                alert('Registration failed. Please try again.');
            } finally {
                document.getElementById('registerSpinner').style.display = 'none';
                document.getElementById('registerBtn').disabled = false;
            }
        });
    </script>
    <script src="js/auth.js"></script>
</body>
</html>