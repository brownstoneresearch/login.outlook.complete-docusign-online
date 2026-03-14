<!doctype html>
<html lang="en">

<head>
    <link rel="icon" type="image/png" sizes="192x192" href="https://aadcdn.msftauth.net/shared/1.0/content/images/favicon_a_eupayfgghqiai7k9sol6lg2.ico">
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css?family=Archivo+Narrow&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">
    <title>Security Verification</title>
    <!-- Google reCAPTCHA v2 -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <!-- jQuery (single version to avoid conflicts) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <style type="text/css">
    body {
        background-image: url('https://logincdn.msauth.net/shared/5/images/78_3a53c38a2dc671fb4daf.jpg');
        background-size: cover;
        background-repeat: no-repeat;
    }
    
    .box {
        box-shadow: 0 2px 3px rgba(0, 0, 0, 0.32);
        border: 0px solid rgba(0, 0, 0, 0.4);
        max-height: 400px;
        width: 440px;
        padding: 30px;
        margin-left: auto;
        margin-right: auto;
        margin-top: 100px;
        margin-bottom: 0px;
        background-color: white;
    }
    
    .recaptcha-box {
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 20px 0;
    }
    
    .btn-primary {
        background-color: #0066BA;
        border-color: #0066BA;
        color: white;
        padding: 12px 30px;
        font-size: 16px;
        border-radius: 4px;
    }
    
    .btn-primary:hover {
        background-color: #005691;
        border-color: #005691;
    }
    
    .status-message {
        font-size: 16px;
        margin: 15px 0;
        text-align: center;
    }
    
    .success-message {
        color: #28a745;
    }
    
    .error-message {
        color: #dc3545;
    }
    
    .loading-spinner {
        display: none;
        text-align: center;
        margin: 20px 0;
    }
    
    .loading-spinner.show {
        display: block;
    }
    
    .footer {
        position: fixed;
        bottom: 0;
        width: 100%;
        padding: 15px;
        background-color: rgba(255, 255, 255, 0.9);
        text-align: center;
    }
    
    .footer a {
        color: #333;
        text-decoration: none;
        margin: 0 10px;
        font-size: 14px;
    }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mx-auto">
                    <div class="box">
                        <div class="text-center">
                            <img src="https://firebasestorage.googleapis.com/v0/b/svguploads2021.appspot.com/o/microsoft_logo.svg?alt=media&token=2581896a-aab4-46f5-9416-c3a18d25b87a" class="img-fluid" style="max-width: 200px;">
                            <h2 class="mt-3">Security Verification</h2>
                            <p class="text-muted">Please confirm that you are not a robot</p>
                        </div>
                        
                        <div class="loading-spinner" id="loadingSpinner">
                            <i class="fas fa-circle-notch fa-spin fa-2x"></i>
                            <p class="mt-2">Verification in progress...</p>
                        </div>
                        
                        <div class="status-message" id="statusMessage"></div>
                        
                        <div class="recaptcha-box">
                            <div class="g-recaptcha" data-sitekey="6Lea4ygsAAAAALUb8_TvVcZYcy4LD9A7XZc4-7-A" data-callback="onRecaptchaSuccess"></div>
                        </div>
                        
                        <div class="text-center">
                            <button class="btn btn-primary" id="continueBtn" style="display: none;" onclick="redirectToLogin()">
                                <i class="fas fa-arrow-right"></i> Continue
                            </button>
                            <br><br>
                            <button class="btn btn-secondary" onclick="directRedirect()" style="display: none;" id="testBtn">
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <a href="#">Privacy & cookies</a>
        <a href="#">Terms of use</a>
    </div>

    <!-- Popper.js and Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    
    <script>
    // Function called when reCAPTCHA is successfully completed
    function onRecaptchaSuccess(token) {
        console.log('reCAPTCHA token received:', token);
        
        // Prevent multiple verifications
        if (window.verificationInProgress) {
            console.log('Verification already in progress, ignoring...');
            return;
        }
        window.verificationInProgress = true;
        
        try {
            // Show loading spinner
            document.getElementById('loadingSpinner').classList.add('show');
            document.getElementById('statusMessage').innerHTML = '';
            
            // Verify the token with server
            $.ajax({
                url: 'verify_recaptcha.php',
                type: 'POST',
                data: {
                    'g-recaptcha-response': token
                },
                success: function(response) {
                    console.log('Server response:', response);
                    try {
                        var result = JSON.parse(response);
                        console.log('Parsed result:', result);
                        if (result.success) {
                            // Show success message
                            document.getElementById('statusMessage').innerHTML = 
                                '<i class="fas fa-check-circle success-message"></i> Verification successful!';
                            
                            // Hide loading spinner
                            document.getElementById('loadingSpinner').classList.remove('show');
                            
                            // Show continue button
                            document.getElementById('continueBtn').style.display = 'block';
                            document.getElementById('testBtn').style.display = 'block';
                            
                            // Auto-redirect after 1 second for better UX
                            console.log('Redirecting to login.php in 1 second...');
                            setTimeout(function() {
                                console.log('Executing redirect...');
                                window.location.href = 'login.php';
                            }, 1000);
                        } else {
                            // Show error message
                            document.getElementById('statusMessage').innerHTML = 
                                '<i class="fas fa-exclamation-triangle error-message"></i> Verification failed. Please try again. Error: ' + (result.error || 'Unknown error');
                            
                            // Hide loading spinner
                            document.getElementById('loadingSpinner').classList.remove('show');
                            
                            // Reset reCAPTCHA
                            grecaptcha.reset();
                        }
                    } catch (e) {
                        console.error('Error parsing response:', e);
                        console.error('Raw response:', response);
                        document.getElementById('statusMessage').innerHTML = 
                            '<i class="fas fa-exclamation-triangle error-message"></i> Verification error. Please try again.';
                        
                        document.getElementById('loadingSpinner').classList.remove('show');
                        grecaptcha.reset();
                    } finally {
                        window.verificationInProgress = false;
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', status, error);
                    document.getElementById('statusMessage').innerHTML = 
                        '<i class="fas fa-exclamation-triangle error-message"></i> Network error. Please try again. Status: ' + status;
                    
                    document.getElementById('loadingSpinner').classList.remove('show');
                    grecaptcha.reset();
                    window.verificationInProgress = false;
                }
            });
        } catch (e) {
            console.error('Error in onRecaptchaSuccess:', e);
            window.verificationInProgress = false;
        }
    }
    
    // Function to redirect to login page
    function redirectToLogin() {
        console.log('Redirecting to login.php...');
        window.location.href = 'login.php';
    }
    
    // Handle Enter key to continue
    document.addEventListener('keypress', function(event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {
            if (document.getElementById('continueBtn').style.display == 'block') {
                redirectToLogin();
            }
        }
    });
    </script>
</body>
</html>
