
@extends('template.layout')

@section('title') Getting Started - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }}  @endsection
@section('metadata')
<style>
    /* Base styles (desktop-first, adapt downwards) */
    .nav-link {
        color: white;
    }

   .nav-links {
        color: black;
    } 
  .nav-links.active {
        background: #d2aaaa !important;
    }


    .navbar.scrolled {
        background-color: #03222D !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1) !important;
    }

    @media (max-width: 480px) {
        .navbar-collapse {
            background: #063446;
            padding-bottom: 20px;
        }
    }

    /* Form validation styles */
    .is-invalid {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
    }
    
    .validation-error {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    
    .btn:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }
</style>

@endsection
@section('main')

<section class="space-section"></section>

 <!-- form Section -->

 <section class="d-flex bg-light" style="min-height: 600px;"> 
<form method="post" enctype="multipart/formdata" action="{{route('register')}}" style="width: -webkit-fill-available;">
    @csrf
    <div class="card p-3 shadow" style="min-width: -webkit-fill-available;">
        <h2 class="text-center p-3">Getting Started</h2>
            @if($errors->any())
            <div style="color: red;text-align: center;">
                <ul style="list-style-type: none; padding: 0; margin: 0;"">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <nav>
            <div class="nav nav-tabs mb-3 text-dark" id="nav-tab" role="tablist" style="background: #e5dada;">
               
                <button class="nav-link nav-links active" id="basic-info-tab" data-bs-toggle="tab" data-bs-target="#basic-info" type="button" role="tab" aria-controls="basic-info" aria-selected="true">Basic Information</button>
              
                <button class="nav-link nav-links" id="contact-info-tab" data-bs-toggle="tab" data-bs-target="#contact-info" type="button" role="tab" aria-controls="contact-info" aria-selected="false">Contact Information</button>
               
                <button class="nav-link nav-links" id="professional-info-tab" data-bs-toggle="tab" data-bs-target="#professional-info" type="button" role="tab" aria-controls="professional-info" aria-selected="false">Professional Details</button>  

                <button class="nav-link nav-links" id="session-info-tab" data-bs-toggle="tab" data-bs-target="#session-info" type="button" role="tab" aria-controls="session-info" aria-selected="false">Session Details</button> 

                 <button class="nav-link nav-links" id="additional-info-tab" data-bs-toggle="tab" data-bs-target="#additional-info" type="button" role="tab" aria-controls="additional-info" aria-selected="false">Additional Information</button> 


            </div>
        </nav>
        <div class="tab-content p-3 border bg-light" id="nav-tabContent">
            @include('getting_started.basic')
            @include('getting_started.contact')
            @include('getting_started.professional')
            @include('getting_started.other')
          
        </div>
    </div>
  </form>
 </section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action="{{route('register')}}"]');
    
    // Handle form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent default form submission
        
        // Create FormData object
        const formData = new FormData(form);
        
        // Add CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                         document.querySelector('input[name="_token"]')?.value;
        if (csrfToken) {
            formData.append('_token', csrfToken);
        }
        
        // Show loading state
        const submitButton = form.querySelector('button[type="submit"]');
        const originalButtonText = submitButton ? submitButton.textContent : '';
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Saving...';
        }
        
        // Send data to backend
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            // Handle success response
            if (data.success) {
                // Show success message
                showAlert('success', data.message || 'Profile saved successfully!');
                
                // Reset form if needed
                if (data.reset_form) {
                    form.reset();
                }
                
                // Redirect if provided
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            } else {
                // Handle validation errors
                if (data.errors) {
                    displayValidationErrors(data.errors);
                } else {
                    showAlert('error', data.message || 'An error occurred while saving your profile.');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', 'An error occurred while saving your profile. Please try again.');
        })
        .finally(() => {
            // Reset button state
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            }
        });
    });
    
    // Function to display validation errors
    function displayValidationErrors(errors) {
        // Clear existing error messages
        const existingErrors = document.querySelectorAll('.validation-error');
        existingErrors.forEach(error => error.remove());
        
        // Display new errors
        Object.keys(errors).forEach(fieldName => {
            const field = form.querySelector(`[name="${fieldName}"]`);
            if (field) {
                // Add error class to field
                field.classList.add('is-invalid');
                
                // Create error message element
                const errorDiv = document.createElement('div');
                errorDiv.className = 'validation-error text-danger small mt-1';
                errorDiv.textContent = errors[fieldName][0];
                
                // Insert error message after field
                field.parentNode.insertBefore(errorDiv, field.nextSibling);
            }
        });
        
        // Show general error message
        showAlert('error', 'Please correct the errors below and try again.');
    }
    
    // Function to show alert messages
    function showAlert(type, message) {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.alert');
        existingAlerts.forEach(alert => alert.remove());
        
        // Create alert element
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        // Insert alert at the top of the form
        const formCard = document.querySelector('.card');
        formCard.insertBefore(alertDiv, formCard.firstChild);
        
        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }
    
    // Clear validation errors when user starts typing
    const formInputs = form.querySelectorAll('input, select, textarea');
    formInputs.forEach(input => {
        input.addEventListener('input', function() {
            this.classList.remove('is-invalid');
            const errorDiv = this.parentNode.querySelector('.validation-error');
            if (errorDiv) {
                errorDiv.remove();
            }
        });
    });
});
</script>

@endsection