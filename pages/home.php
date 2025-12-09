<?php 
include '../includes/db.php';
include '../includes/header.php'; 

// Fetch 3 random available rooms for the featured section
$stmt = $pdo->query("SELECT * FROM rooms WHERE status = 'available' ORDER BY RAND() LIMIT 3");
$featured_rooms = $stmt->fetchAll();
?>

<!-- Hero Section -->
<section class="hero">
    <h1 class="animate-fade-up">Experience Luxury & Comfort</h1>
    <p class="animate-fade-up delay-100">Your perfect getaway awaits at LuxeStay Hotel. Immerse yourself in elegance and relaxation.</p>
    <div class="animate-fade-up delay-200">
        <a href="rooms.php" class="btn">Book Your Stay</a>
        <a href="#featured" class="btn btn-secondary">Explore Rooms</a>
    </div>
</section>

<!-- Why Choose Us Section -->
<section id="about">
    <div class="section-title animate-fade-up">
        <h2>Why Choose LuxeStay</h2>
        <p>We redefine hospitality with our world-class amenities and exceptional service.</p>
    </div>
    
    <div class="features-grid">
        <div class="feature-card animate-fade-up delay-100">
            <i class="fas fa-spa feature-icon"></i>
            <h3>Luxury Spa</h3>
            <p>Indulge in our premium spa treatments designed to rejuvenate your mind and body.</p>
        </div>
        <div class="feature-card animate-fade-up delay-200">
            <i class="fas fa-utensils feature-icon"></i>
            <h3>Gourmet Dining</h3>
            <p>Savor exquisite dishes prepared by our award-winning chefs in a stunning setting.</p>
        </div>
        <div class="feature-card animate-fade-up delay-300">
            <i class="fas fa-swimming-pool feature-icon"></i>
            <h3>Infinity Pool</h3>
            <p>Relax by our rooftop infinity pool with breathtaking views of the city skyline.</p>
        </div>
        <div class="feature-card animate-fade-up delay-300">
            <i class="fas fa-concierge-bell feature-icon"></i>
            <h3>24/7 Concierge</h3>
            <p>Our dedicated team is available around the clock to fulfill your every request.</p>
        </div>
    </div>
</section>

<!-- Featured Rooms Section -->
<section id="featured" style="background-color: #f0f0f0; padding: 4rem 2rem; margin: 0 -2rem; border-radius: 12px;">
    <div class="section-title">
        <h2>Featured Rooms</h2>
        <p>Discover our most popular accommodations, tailored for your comfort.</p>
    </div>

    <div class="rooms-grid">
        <?php foreach ($featured_rooms as $room): ?>
            <div class="room-card">
                <div class="room-image" style="background-image: url('<?php echo $room['image_path'] ? $room['image_path'] : 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'; ?>'); position: relative;">
                    <div style="position: absolute; top: 1rem; right: 1rem; background: rgba(0,0,0,0.7); color: white; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.85rem;">
                        <i class="fas fa-user-friends"></i> <?php echo $room['capacity']; ?> Guests
                    </div>
                </div>
                <div class="room-details">
                    <div class="room-type"><?php echo htmlspecialchars($room['type']); ?></div>
                    <div class="room-price">$<?php echo number_format($room['price'], 2); ?> <span style="font-size: 0.8rem; font-weight: 400; color: #666;">/ night</span></div>
                    <div class="room-desc" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;"><?php echo htmlspecialchars($room['description']); ?></div>
                    <a href="reservation.php?room_id=<?php echo $room['id']; ?>" class="btn" style="text-align: center; margin-top: auto;">Book Now</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div style="text-align: center; margin-top: 3rem;">
        <a href="rooms.php" class="btn btn-secondary" style="border-color: var(--primary-color); color: var(--primary-color);">View All Rooms</a>
    </div>
</section>

<!-- Testimonials Section -->
<section>
    <div class="section-title">
        <h2>Guest Experiences</h2>
        <p>Read what our valued guests have to say about their stay with us.</p>
    </div>

    <div class="testimonials-grid">
        <div class="testimonial-card">
            <div class="testimonial-content">
                "An absolute gem! The service was impeccable, and the room view was simply stunning. I haven't felt this relaxed in years. Highly recommended!"
            </div>
            <div class="testimonial-author">
                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sarah J." class="author-avatar">
                <div class="author-info">
                    <h4>Sarah Jenkins</h4>
                    <span>Business Traveler</span>
                </div>
            </div>
        </div>
        <div class="testimonial-card">
            <div class="testimonial-content">
                "The attention to detail at LuxeStay is unmatched. From the welcome drink to the personalized concierge service, everything was perfect."
            </div>
            <div class="testimonial-author">
                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Michael R." class="author-avatar">
                <div class="author-info">
                    <h4>Michael Ross</h4>
                    <span>Vacationer</span>
                </div>
            </div>
        </div>
        <div class="testimonial-card">
            <div class="testimonial-content">
                "We celebrated our anniversary here and it was magical. The spa is a must-visit, and the dining experience was world-class. We'll be back!"
            </div>
            <div class="testimonial-author">
                <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Emily D." class="author-avatar">
                <div class="author-info">
                    <h4>Emily Davis</h4>
                    <span>Couple</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <h2>Ready for an Unforgettable Stay?</h2>
    <p>Book your room now and get exclusive access to our premium amenities.</p>
    <a href="rooms.php" class="btn" style="font-size: 1.2rem; padding: 1rem 3rem;">Start Your Journey</a>
</section>

<?php include '../includes/footer.php'; ?>
