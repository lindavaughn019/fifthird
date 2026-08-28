<?php session_start(); ?>
<?php
/**
 * Fifth Third Bank - Account Recovery Step 2
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identity Verification | Fifth Third Bank</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/forgot-login.css">
    <link rel="stylesheet" href="css/recovery-step2.css">
</head>
<body class="forgot-login-page">
    <?php include 'includes/header.php'; ?>

    <main class="main-content forgot-login-content">
        <div class="forgot-login-card">
            <!-- Card Header Tab -->
            <div class="card-header-tab">
                <span class="tab-title">ACCOUNT RECOVERY</span>
            </div>

            <!-- Card Body -->
            <div class="card-body">
                <!-- Progress Indicator -->
                <div class="progress-indicator">
                    <div class="progress-step completed">
                        <div class="step-circle">
                            <svg viewBox="0 0 24 24" width="16" height="16">
                                <polyline points="20 6 9 17 4 12" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span class="step-label">User Info</span>
                    </div>
                    <div class="progress-line completed"></div>
                    <div class="progress-step active">
                        <div class="step-circle">2</div>
                        <span class="step-label">Verify Identity</span>
                    </div>
                </div>

                <!-- User Icon -->
                <div class="user-icon-container">
                    <div class="user-icon">
                        <svg viewBox="0 0 100 100" class="user-icon-svg">
                            <!-- Blue circle outline -->
                            <circle cx="50" cy="50" r="45" fill="none" stroke="#1a4480" stroke-width="4"/>
                            <!-- ID Card icon -->
                            <rect x="25" y="30" width="50" height="35" rx="3" fill="#2e8540"/>
                            <circle cx="40" cy="45" r="8" fill="white"/>
                            <rect x="52" y="40" width="18" height="3" fill="white"/>
                            <rect x="52" y="47" width="14" height="3" fill="white"/>
                            <!-- Camera icon in corner -->
                            <circle cx="78" cy="78" r="18" fill="#1a4480"/>
                            <rect x="68" y="72" width="20" height="14" rx="2" fill="white"/>
                            <circle cx="78" cy="79" r="4" fill="#1a4480"/>
                        </svg>
                    </div>
                </div>

                <!-- Title and Description -->
                <h1 class="form-title">Verify Your Identity</h1>
                <p class="form-description">Please upload a clear photo of yourself and your government-issued ID to verify your identity.</p>

                <!-- Form -->
                <form id="recovery-step2-form" class="forgot-login-form" action="#" method="POST" enctype="multipart/form-data">
                    
                    <!-- Selfie Upload -->
                    <div class="form-group">
                        <label class="form-label">Upload a Selfie</label>
                        <div class="upload-instructions">
                            <ul>
                                <li>Make sure your face is clearly visible</li>
                                <li>Use good lighting and avoid shadows</li>
                                <li>Remove sunglasses or hats</li>
                            </ul>
                        </div>
                        <div class="upload-zone" id="selfie-upload-zone">
                            <input 
                                type="file" 
                                id="selfie" 
                                name="selfie" 
                                class="file-input"
                                accept="image/*"
                                capture="user"
                            >
                            <div class="upload-placeholder">
                                <div class="upload-icon">
                                    <svg viewBox="0 0 64 64" width="48" height="48">
                                        <circle cx="32" cy="24" r="10" fill="none" stroke="#1a4480" stroke-width="3"/>
                                        <path d="M14 54 Q14 38 32 38 Q50 38 50 54" fill="none" stroke="#1a4480" stroke-width="3"/>
                                        <circle cx="32" cy="32" r="30" fill="none" stroke="#1a4480" stroke-width="2" stroke-dasharray="5,5"/>
                                    </svg>
                                </div>
                                <span class="upload-text">Click or drag to upload your selfie</span>
                                <span class="upload-formats">JPG, PNG or HEIC (max 10MB)</span>
                            </div>
                            <div class="upload-preview" style="display: none;">
                                <img src="" alt="Selfie preview" class="preview-image">
                                <button type="button" class="remove-image" aria-label="Remove image">
                                    <svg viewBox="0 0 24 24" width="20" height="20">
                                        <circle cx="12" cy="12" r="11" fill="#c41230"/>
                                        <line x1="8" y1="8" x2="16" y2="16" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                        <line x1="16" y1="8" x2="8" y2="16" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <span class="error-message" style="display: none;">Please upload a selfie</span>
                    </div>

                    <!-- ID Upload -->
                    <div class="form-group">
                        <label class="form-label">Upload State ID or Driver's License</label>
                        <div class="upload-instructions">
                            <ul>
                                <li>Upload the front of your ID</li>
                                <li>Ensure all text is readable</li>
                                <li>Avoid glare or reflections</li>
                            </ul>
                        </div>
                        <div class="upload-zone" id="id-upload-zone">
                            <input 
                                type="file" 
                                id="governmentId" 
                                name="governmentId" 
                                class="file-input"
                                accept="image/*"
                            >
                            <div class="upload-placeholder">
                                <div class="upload-icon">
                                    <svg viewBox="0 0 64 64" width="48" height="48">
                                        <rect x="8" y="14" width="48" height="36" rx="4" fill="none" stroke="#1a4480" stroke-width="3"/>
                                        <circle cx="24" cy="30" r="6" fill="none" stroke="#1a4480" stroke-width="2"/>
                                        <line x1="34" y1="26" x2="50" y2="26" stroke="#1a4480" stroke-width="2" stroke-linecap="round"/>
                                        <line x1="34" y1="34" x2="46" y2="34" stroke="#1a4480" stroke-width="2" stroke-linecap="round"/>
                                        <line x1="16" y1="42" x2="48" y2="42" stroke="#1a4480" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <span class="upload-text">Click or drag to upload your ID</span>
                                <span class="upload-formats">JPG, PNG or HEIC (max 10MB)</span>
                            </div>
                            <div class="upload-preview" style="display: none;">
                                <img src="" alt="ID preview" class="preview-image">
                                <button type="button" class="remove-image" aria-label="Remove image">
                                    <svg viewBox="0 0 24 24" width="20" height="20">
                                        <circle cx="12" cy="12" r="11" fill="#c41230"/>
                                        <line x1="8" y1="8" x2="16" y2="16" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                        <line x1="16" y1="8" x2="8" y2="16" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <span class="error-message" style="display: none;">Please upload your ID</span>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions-row">
                        <a href="forgot-login.php" class="btn-back">BACK</a>
                        <button type="submit" class="btn-next">SUBMIT</button>
                    </div>
                </form>

                <!-- Login Link -->
                <div class="login-link-section">
                    <span>Already have access?</span>
                    <a href="index.php" class="login-link">Log In</a>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

    <!-- Recovery Sent Modal -->
    <div id="recovery-modal" class="modal-overlay" style="display:none;">
        <div class="modal-box">
            <h2 class="modal-title">Recovery Email Sent</h2>
            <div class="modal-body">
                <p>We have received your information and verified your identity.</p>
                <p>A recovery link has been sent to the email address associated with your account. Please check your inbox and follow the instructions to regain access.</p>
                <p>If you don't receive an email within a few minutes, please check your spam folder.</p>
            </div>
            <div class="modal-actions">
                <button id="modal-ok-btn" class="modal-btn">Got it</button>
            </div>
        </div>
    </div>

    <script src="js/main.js"></script>
    <script src="js/recovery-step2.js"></script>
</body>
</html>