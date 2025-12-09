<?php include '../includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero" style="height: 40vh; background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');">
    <h1 class="animate-fade-up">Contact Us</h1>
    <p class="animate-fade-up delay-100">We are here to assist you. Reach out for any inquiries or special requests.</p>
</section>

<section class="contact-section" style="padding: 4rem 2rem;">
    <div style="max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1.5fr; gap: 4rem; align-items: start;">
        
        <!-- Contact Info -->
        <div class="animate-fade-up delay-200">
            <h2 style="color: var(--primary-color); margin-bottom: 1.5rem; font-size: 2rem;">Get in Touch</h2>
            <p style="color: #666; margin-bottom: 2rem;">
                Have a question about your reservation or our amenities? Our dedicated team is ready to help you plan your perfect stay.
            </p>

            <div style="margin-bottom: 2.5rem;">
                <div style="display: flex; align-items: flex-start; margin-bottom: 1.5rem;">
                    <div style="background: rgba(201, 166, 107, 0.1); padding: 1rem; border-radius: 50%; margin-right: 1rem;">
                        <i class="fas fa-map-marker-alt" style="color: var(--accent-color); font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 0.2rem; color: var(--primary-color);">Address</h4>
                        <span style="color: #666;">123 Luxury Avenue, Paradise City, PC 12345</span>
                    </div>
                </div>
                
                <div style="display: flex; align-items: flex-start; margin-bottom: 1.5rem;">
                    <div style="background: rgba(201, 166, 107, 0.1); padding: 1rem; border-radius: 50%; margin-right: 1rem;">
                        <i class="fas fa-phone" style="color: var(--accent-color); font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 0.2rem; color: var(--primary-color);">Phone</h4>
                        <span style="color: #666;">+1 (555) 123-4567</span>
                    </div>
                </div>

                <div style="display: flex; align-items: flex-start; margin-bottom: 1.5rem;">
                    <div style="background: rgba(201, 166, 107, 0.1); padding: 1rem; border-radius: 50%; margin-right: 1rem;">
                        <i class="fas fa-envelope" style="color: var(--accent-color); font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 0.2rem; color: var(--primary-color);">Email</h4>
                        <span style="color: #666;">info@luxestay.com</span>
                    </div>
                </div>
            </div>

            <h3 style="margin-bottom: 1rem; color: var(--primary-color);">Follow Us</h3>
            <div style="display: flex; gap: 1rem;">
                <a href="#" class="social-icon" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd; border-radius: 50%; color: var(--primary-color); transition: var(--transition);"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-icon" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd; border-radius: 50%; color: var(--primary-color); transition: var(--transition);"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-icon" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd; border-radius: 50%; color: var(--primary-color); transition: var(--transition);"><i class="fab fa-twitter"></i></a>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="form-container animate-fade-up delay-300" style="max-width: 100%; padding: 3rem; margin: 0;">
            <h3 style="margin-bottom: 1.5rem; color: var(--primary-color); font-size: 1.5rem;">Send a Message</h3>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_GET['success']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <form action="../actions/contact_action.php" method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" class="form-control" required placeholder="John Doe">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" required placeholder="john@example.com">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" class="form-control" required placeholder="Reservation Inquiry">
                </div>
                
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" class="form-control" rows="5" required placeholder="How can we help you?"></textarea>
                </div>
                
                <button type="submit" class="btn" style="width: 100%; padding: 1rem;">Send Message</button>
            </form>
        </div>

    </div>
</section>

<div style="height: 400px; width: 100%; filter: grayscale(100%);">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.1422937950147!2d-73.98731968459391!3d40.75889497932681!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25855c6480299%3A0x55194ec5a1ae072e!2sTimes%20Square!5e0!3m2!1sen!2sus!4v1623163723556!5m2!1sen!2sus" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</div>

<style>
    .social-icon:hover {
        background-color: var(--accent-color);
        color: white !important;
        border-color: var(--accent-color) !important;
    }
</style>

<?php include '../includes/footer.php'; ?>
