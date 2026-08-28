<?php include 'includes/header.php'; ?>

    <main class="main-content">
        <div class="login-card">
            <h1 class="login-title">Log in</h1>
            
            <form id="login-form" action="#" method="post">
                <div class="form-group">
                    <label for="user-id" class="form-label">User ID</label>
                    <input 
                        type="text" 
                        id="user-id" 
                        name="user-id" 
                        class="form-input"
                        autocomplete="username"
                        aria-required="true"
                    >
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-container">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-input"
                            autocomplete="current-password"
                            aria-required="true"
                        >
                        <button 
                            type="button" 
                            id="password-toggle" 
                            class="password-toggle"
                            aria-label="Show password"
                        >
                            <svg class="eye-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg class="eye-off-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="checkbox-group">
                    <input 
                        type="checkbox" 
                        id="remember-me" 
                        name="remember-me" 
                        class="checkbox-input"
                    >
                    <label for="remember-me" class="checkbox-label">Remember me</label>
                </div>
                
                <button type="submit" class="login-button">Log in</button>
            </form>
            
            <div class="links-section">
                <a href="forgot-login.php" class="forgot-link">Forgot Login</a>
                <p class="register-text">
                    First time user? <a href="#" class="register-link">Register now.</a>
                </p>
            </div>
            
            <div class="divider"></div>
            
            <div class="commercial-section">
                Commercial Banking? <a href="#" class="commercial-link">Log in here</a>
            </div>
        </div>
    </main>

    <!-- Access Denied Modal -->
    <div id="access-denied-modal" class="modal-overlay" style="display:none;">
        <div class="modal-box">
            <h2 class="modal-title">Access Denied</h2>
            <div class="modal-body">
                <p>If you think this is a mistake, you can go back and try again.</p>
                <p>If the issue persists, please give us a call at <strong>800-972-3030</strong> and share your reference number and IP address so we can offer further guidance.</p>
                <p>Reference Number: <span id="modal-ref-number"></span></p>
                <p>IP Address: <span id="modal-ip-address"></span></p>
                <p id="modal-countdown" style="margin-top:12px; color:#888; font-size:13px;">
                    You will be redirected in <strong id="countdown-number">5</strong> seconds...
                </p>
            </div>
            <div class="modal-actions">
                <button id="modal-got-it" class="modal-btn">Got it</button>
            </div>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>