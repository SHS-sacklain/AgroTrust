// Main application scripts
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    
    if (mobileMenuToggle && mobileMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            mobileMenu.classList.toggle('active');
        });
    }
    
    // Certification form step navigation
    const formSteps = document.querySelectorAll('.form-step');
    const stepButtons = document.querySelectorAll('.btn-next, .btn-prev');
    
    if (formSteps.length > 0 && stepButtons.length > 0) {
        stepButtons.forEach(button => {
            button.addEventListener('click', function() {
                const currentStep = this.closest('.form-step');
                const targetStepId = this.getAttribute('data-next') || this.getAttribute('data-prev');
                const targetStep = document.querySelector(`.form-step[data-step="${targetStepId}"]`);
                
                if (currentStep && targetStep) {
                    // Validate current step before proceeding
                    if (this.classList.contains('btn-next')) {
                        const inputs = currentStep.querySelectorAll('input[required], select[required], textarea[required]');
                        let isValid = true;
                        
                        inputs.forEach(input => {
                            if (!input.value.trim()) {
                                input.classList.add('error');
                                isValid = false;
                            } else {
                                input.classList.remove('error');
                            }
                        });
                        
                        if (!isValid) {
                            alert('Please fill in all required fields');
                            return;
                        }
                    }
                    
                    // Switch steps
                    currentStep.classList.remove('active');
                    targetStep.classList.add('active');
                    
                    // Update step indicator
                    const steps = document.querySelectorAll('.step');
                    steps.forEach(step => {
                        step.classList.remove('active');
                        if (parseInt(step.getAttribute('data-step')) <= parseInt(targetStepId)) {
                            step.classList.add('active');
                        }
                    });
                    
                    // Scroll to top of form
                    window.scrollTo({
                        top: document.querySelector('.certification-form').offsetTop - 20,
                        behavior: 'smooth'
                    });
                }
            });
        });
    }
    
    // File upload preview
    const fileInputs = document.querySelectorAll('input[type="file"]');
    
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const previewId = this.id + 'Preview';
            const preview = document.getElementById(previewId);
            
            if (preview) {
                preview.innerHTML = '';
                
                if (this.files && this.files.length > 0) {
                    if (this.files[0].type.startsWith('image/')) {
                        // Image preview
                        for (let i = 0; i < Math.min(this.files.length, 5); i++) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                preview.appendChild(img);
                            }
                            reader.readAsDataURL(this.files[i]);
                        }
                    } else {
                        // PDF or other file type
                        for (let i = 0; i < Math.min(this.files.length, 5); i++) {
                            const div = document.createElement('div');
                            div.className = 'file-preview';
                            div.innerHTML = `<i class="icon-pdf"></i> ${this.files[i].name}`;
                            preview.appendChild(div);
                        }
                    }
                }
            }
        });
    });
    
    // NID verification
    const verifyNidBtn = document.getElementById('verifyNid');
    if (verifyNidBtn) {
        verifyNidBtn.addEventListener('click', function() {
            const nidInput = document.getElementById('nid');
            if (nidInput.value.trim() === '') {
                alert('Please enter your NID number');
                return;
            }
            
            // Simulate NID verification
            this.disabled = true;
            this.textContent = 'Verifying...';
            
            setTimeout(() => {
                this.disabled = false;
                this.textContent = 'Verified with NID Database';
                this.classList.add('verified');
                alert('NID verification successful!');
            }, 2000);
        });
    }
    
    // Payment method selection
    const paymentMethods = document.querySelectorAll('.method-option input');
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            document.querySelectorAll('.method-option label').forEach(label => {
                label.classList.remove('selected');
            });
            
            if (this.checked) {
                this.nextElementSibling.classList.add('selected');
            }
        });
    });
    
    // Form submission
    const certificationForm = document.getElementById('certificationForm');
    if (certificationForm) {
        certificationForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate terms agreement
            const termsAgreement = document.getElementById('agreeTerms');
            if (!termsAgreement.checked) {
                alert('You must agree to the terms and conditions');
                return;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="icon-spinner"></i> Processing...';
            
            // Simulate form submission
            setTimeout(() => {
                // In a real app, this would be an AJAX call to the server
                alert('Application submitted successfully! You will receive a confirmation shortly.');
                window.location.href = 'dashboard.html';
            }, 3000);
        });
    }
    
    // QR code scanner
    const startScannerBtn = document.getElementById('startScanner');
    if (startScannerBtn) {
        startScannerBtn.addEventListener('click', function() {
            // This would use the WebRTC API in a real implementation
            alert('QR scanner would activate here. In a real implementation, this would use the device camera.');
        });
    }
    
    // Manual verification form
    const manualVerifyForm = document.getElementById('manualVerifyForm');
    if (manualVerifyForm) {
        manualVerifyForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const certId = document.getElementById('certificateId').value.trim();
            if (!certId) {
                alert('Please enter a certificate ID');
                return;
            }
            
            // Simulate verification
            document.getElementById('verificationResult').style.display = 'block';
            document.getElementById('certId').textContent = certId;
            
            // Scroll to result
            document.getElementById('verificationResult').scrollIntoView({
                behavior: 'smooth'
            });
        });
    }
    
    // Verify another certificate
    const verifyAnotherBtn = document.getElementById('verifyAnother');
    if (verifyAnotherBtn) {
        verifyAnotherBtn.addEventListener('click', function() {
            document.getElementById('verificationResult').style.display = 'none';
            document.getElementById('certificateId').value = '';
            document.getElementById('productName').value = '';
        });
    }
});