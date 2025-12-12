<?php
session_start();
require_once '../includes/functions.php';

$csrf_token = generate_csrf_token();

include '../includes/header.php';
?>

<main class="contact-page">
    <div class="container">
        <header class="page-header">
            <h1>Get In Touch</h1>
            <p>Have a question or want to work together? Send me a message!</p>
        </header>

        <div class="contact-wrapper">
            <div class="contact-form-container">
                <form id="contactForm" class="contact-form">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    
                    <div class="form-group">
                        <label for="name">Your Name *</label>
                        <input type="text" id="name" name="name" required>
                        <span class="error-message" id="nameError"></span>
                    </div>

                    <div class="form-group">
                        <label for="email">Your Email *</label>
                        <input type="email" id="email" name="email" required>
                        <span class="error-message" id="emailError"></span>
                    </div>

                    <div class="form-group">
                        <label for="message">Your Message *</label>
                        <textarea id="message" name="message" rows="6" required></textarea>
                        <span class="error-message" id="messageError"></span>
                    </div>

                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <span id="btnText">Send Message</span>
                        <span id="btnLoader" class="btn-loader" style="display: none;">
                            <i class="fas fa-spinner fa-spin"></i> Sending...
                        </span>
                    </button>
                </form>

                <div id="successMessage" class="alert alert-success" style="display: none;">
                    <i class="fas fa-check-circle"></i>
                    <p>Thank you! Your message has been sent successfully.</p>
                </div>

                <div id="errorMessage" class="alert alert-error" style="display: none;">
                    <i class="fas fa-exclamation-circle"></i>
                    <p id="errorText"></p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
