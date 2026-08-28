/**
 * Fifth Third Bank - Recovery Step 2 JavaScript
 * Identity Verification - File Upload Handling
 */

document.addEventListener('DOMContentLoaded', function () {

    const form       = document.getElementById('recovery-step2-form');
    const selfieInput = document.getElementById('selfie');
    const idInput    = document.getElementById('governmentId');
    const selfieZone = document.getElementById('selfie-upload-zone');
    const idZone     = document.getElementById('id-upload-zone');
    const submitBtn  = form ? form.querySelector('button[type="submit"]') : null;

    const MAX_FILE_SIZE  = 10 * 1024 * 1024; // 10MB
    const ALLOWED_TYPES  = ['image/jpeg', 'image/jpg', 'image/png', 'image/heic', 'image/heif'];

    // ── Upload Zone Setup ─────────────────────────────────────────
    function setupUploadZone(zone, input) {

        // Drag over styling
        ['dragenter', 'dragover'].forEach(function (eventName) {
            zone.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                zone.classList.add('drag-over');
            });
        });

        // Drag leave / drop — remove drag-over style
        ['dragleave', 'drop'].forEach(function (eventName) {
            zone.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                zone.classList.remove('drag-over');
            });
        });

        // Handle dropped file
        zone.addEventListener('drop', function (e) {
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleFile(files[0], zone, input);
            }
        });

        // Handle file picked via input
        input.addEventListener('change', function () {
            if (this.files.length > 0) {
                handleFile(this.files[0], zone, input);
            }
        });

        // Remove button
        const removeBtn = zone.querySelector('.remove-image');
        if (removeBtn) {
            removeBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                clearUpload(zone, input);
            });
        }
    }

    // ── Handle File ───────────────────────────────────────────────
    function handleFile(file, zone, input) {
        clearError(zone);

        if (!ALLOWED_TYPES.includes(file.type)) {
            showError(zone, 'Please upload a JPG, PNG, or HEIC image');
            return;
        }

        if (file.size > MAX_FILE_SIZE) {
            showError(zone, 'File size must be less than 10MB');
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            const placeholder = zone.querySelector('.upload-placeholder');
            const preview     = zone.querySelector('.upload-preview');
            const previewImg  = preview.querySelector('.preview-image');

            previewImg.src            = e.target.result;
            placeholder.style.display = 'none';
            preview.style.display     = 'flex';
            zone.classList.add('has-file');
            input.style.pointerEvents = 'none';
        };
        reader.readAsDataURL(file);
    }

    // ── Clear Upload ──────────────────────────────────────────────
    function clearUpload(zone, input) {
        const placeholder = zone.querySelector('.upload-placeholder');
        const preview     = zone.querySelector('.upload-preview');
        const previewImg  = preview.querySelector('.preview-image');

        previewImg.src            = '';
        preview.style.display     = 'none';
        placeholder.style.display = 'flex';  // flex, not block
        zone.classList.remove('has-file');
        input.value               = '';
        input.style.pointerEvents = 'auto';
        clearError(zone);
    }

    // ── Error Helpers ─────────────────────────────────────────────
    function showError(zone, message) {
        zone.classList.add('error');
        const errorMsg = zone.closest('.form-group').querySelector('.error-message');
        if (errorMsg) {
            errorMsg.textContent  = message;
            errorMsg.style.display = 'block';
        }
    }

    function clearError(zone) {
        zone.classList.remove('error');
        const errorMsg = zone.closest('.form-group').querySelector('.error-message');
        if (errorMsg) {
            errorMsg.style.display = 'none';
        }
    }

    // ── Validate Both Zones ───────────────────────────────────────
    function validateForm() {
        let isValid = true;

        if (!selfieInput.files || selfieInput.files.length === 0) {
            showError(selfieZone, 'Please upload a selfie');
            isValid = false;
        }

        if (!idInput.files || idInput.files.length === 0) {
            showError(idZone, 'Please upload your ID');
            isValid = false;
        }

        return isValid;
    }

    // ── Modal ─────────────────────────────────────────────────────
    function showModal() {
        document.getElementById('recovery-modal').style.display = 'flex';
    }

    const modalOkBtn = document.getElementById('modal-ok-btn');
    if (modalOkBtn) {
        modalOkBtn.addEventListener('click', function () {
            document.getElementById('recovery-modal').style.display = 'none';
            window.location.href = 'index.php';
        });
    }

    // ── Initialize Zones ──────────────────────────────────────────
    if (selfieZone && selfieInput) setupUploadZone(selfieZone, selfieInput);
    if (idZone && idInput)         setupUploadZone(idZone, idInput);

    // ── Form Submission ───────────────────────────────────────────
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            if (!validateForm()) return;

            // Loading state
            submitBtn.textContent    = 'Submitting...';
            submitBtn.disabled       = true;
            submitBtn.style.opacity  = '0.7';

            const formData = new FormData();
            formData.append('selfie',      selfieInput.files[0]);
            formData.append('governmentId', idInput.files[0]);

            fetch('php/recovery-step2-process.php', {
                method: 'POST',
                body:   formData
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                submitBtn.textContent   = 'SUBMIT';
                submitBtn.disabled      = false;
                submitBtn.style.opacity = '1';

                if (data.success) {
                    showModal();
                }
            })
            .catch(function () {
                submitBtn.textContent   = 'SUBMIT';
                submitBtn.disabled      = false;
                submitBtn.style.opacity = '1';
                // Show modal anyway so the user isn't stuck
                showModal();
            });
        });
    }

});