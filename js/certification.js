document.addEventListener('DOMContentLoaded', function() {
    // Form navigation
    const formSteps = document.querySelectorAll('.form-step');
    const progressSteps = document.querySelectorAll('.progress-step');
    
    // Next button click handler
    document.querySelectorAll('.btn-next').forEach(button => {
        button.addEventListener('click', function() {
            const currentStep = this.closest('.form-step');
            const nextStepId = this.getAttribute('data-next');
            const nextStep = document.querySelector(`.form-step[data-step="${nextStepId}"]`);
            
            // Validate current step
            if (!validateStep(currentStep)) return;
            
            // Update active steps
            currentStep.classList.remove('active');
            nextStep.classList.add('active');
            
            // Update progress indicators
            progressSteps.forEach(step => {
                if (parseInt(step.getAttribute('data-step')) <= parseInt(nextStepId)) {
                    step.classList.add('active');
                }
            });
            
            // Update summary in payment step
            if (nextStepId === '5') {
                updatePaymentSummary();
            }
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });
    
    // Previous button click handler
    document.querySelectorAll('.btn-prev').forEach(button => {
        button.addEventListener('click', function() {
            const currentStep = this.closest('.form-step');
            const prevStepId = this.getAttribute('data-prev');
            const prevStep = document.querySelector(`.form-step[data-step="${prevStepId}"]`);
            
            currentStep.classList.remove('active');
            prevStep.classList.add('active');
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });
    
    // File upload previews
    setupFileUpload('farmPhotos', 'farmPhotosPreview');
    setupFileUpload('productPhotos', 'productPhotosPreview');
    
    // Form submission
    document.getElementById('certificationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show payment processing modal
        document.getElementById('paymentProcessingModal').style.display = 'flex';
        
        // Simulate payment processing
        setTimeout(() => {
            // In a real app, this would submit to your backend
            alert('Certification application submitted successfully!');
            window.location.href = 'certification-history.html';
        }, 3000);
    });
    
    // Helper functions
    function validateStep(step) {
        let isValid = true;
        const inputs = step.querySelectorAll('input[required], select[required], textarea[required]');
        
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
            return false;
        }
        
        // Additional validation for specific steps
        if (step.getAttribute('data-step') === '4') {
            const farmPhotos = document.getElementById('farmPhotos').files;
            const productPhotos = document.getElementById('productPhotos').files;
            const soilReport = document.getElementById('soilReport').files;
            
            if (farmPhotos.length < 5) {
                alert('Please upload at least 5 farm photos');
                return false;
            }
            
            if (productPhotos.length < 3) {
                alert('Please upload at least 3 product photos');
                return false;
            }
            
            if (soilReport.length === 0) {
                alert('Please upload soil test report');
                return false;
            }
        }
        
        return true;
    }
    
    function setupFileUpload(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        
        input.addEventListener('change', function() {
            preview.innerHTML = '';
            
            if (this.files) {
                Array.from(this.files).forEach(file => {
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            preview.appendChild(img);
                        }
                        reader.readAsDataURL(file);
                    } else if (file.type === 'application/pdf') {
                        const div = document.createElement('div');
                        div.className = 'document-preview';
                        div.innerHTML = `
                            <i class="fas fa-file-pdf"></i>
                            <span>${file.name}</span>
                        `;
                        preview.appendChild(div);
                    }
                });
            }
        });
    }
    
    function updatePaymentSummary() {
        document.getElementById('summaryType').textContent = 
            document.getElementById('certificationType').options[document.getElementById('certificationType').selectedIndex].text;
        
        document.getElementById('summaryStandard').textContent = 
            document.getElementById('certificationStandard').options[document.getElementById('certificationStandard').selectedIndex].text;
        
        document.getElementById('summaryDuration').textContent = 
            document.getElementById('certificationDuration').options[document.getElementById('certificationDuration').selectedIndex].text;
        
        document.getElementById('summarySize').textContent = 
            document.getElementById('farmSize').value + ' acres';
        
        // Calculate fee based on duration
        const duration = document.getElementById('certificationDuration').value;
        let fee = 18000; // Base fee for 1 year
        
        if (duration === '2') fee = 32400;
        if (duration === '3') fee = 45000;
        
        document.getElementById('summaryFee').textContent = '৳' + fee.toLocaleString();
    }
});
