<?php
/**
 * Home Page — Maruhubi Villas
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Maruhubi Villas | Luxury Ocean Villas, Zanzibar';
$pageDesc  = 'Experience paradise at Maruhubi Villas — luxury ocean-side villas in Zanzibar, Tanzania. Book your dream getaway today.';
$base      = '';

$rooms        = getFeaturedRooms($pdo, 4);
$testimonials = getFeaturedTestimonials($pdo, 4);
$settings     = getAllSettings($pdo);

require_once __DIR__ . '/includes/header.php';
?>

<!-- ============================================================
     HERO SLIDER
     ============================================================ -->
<section class="hero-slider swiper">
    <div class="swiper-wrapper">
        <!-- Slide 1 -->
        <div class="swiper-slide">
            <div class="slide-bg" style="background-image:url('assets/images/hero1.jpg')"></div>
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <p class="slide-eyebrow">Welcome to Paradise</p>
                <h1 class="slide-title">Experience Luxury<br><em>Near the Ocean</em></h1>
                <p class="slide-subtitle">Nestled on the edge of the Indian Ocean, Maruhubi Villas is your sanctuary of elegance and timeless luxury in Zanzibar.</p>
                <div class="slide-buttons">
                    <a href="pages/rooms.php" class="btn btn-primary btn-lg"><i class="fas fa-bed"></i> Explore Rooms</a>
                    <a href="pages/booking.php" class="btn btn-glass btn-lg"><i class="fas fa-calendar-check"></i> Book Now</a>
                </div>
            </div>
        </div>
        <!-- Slide 2 -->
        <div class="swiper-slide">
            <div class="slide-bg" style="background-image:url('assets/images/hero2.jpg')"></div>
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <p class="slide-eyebrow">Infinity Bliss</p>
                <h2 class="slide-title">Relax by Our<br><em>Infinity Pool</em></h2>
                <p class="slide-subtitle">Where the pool meets the horizon — let the warm Zanzibar sun melt your worries as ocean breezes carry them away.</p>
                <div class="slide-buttons">
                    <a href="pages/facilities.php" class="btn btn-primary btn-lg"><i class="fas fa-swimming-pool"></i> View Facilities</a>
                    <a href="pages/gallery.php" class="btn btn-glass btn-lg"><i class="fas fa-images"></i> View Gallery</a>
                </div>
            </div>
        </div>
        <!-- Slide 3 -->
        <div class="swiper-slide">
            <div class="slide-bg" style="background-image:url('assets/images/hero3.jpg')"></div>
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <p class="slide-eyebrow">Refined Elegance</p>
                <h2 class="slide-title">Comfortable &amp;<br><em>Elegant Rooms</em></h2>
                <p class="slide-subtitle">Every detail of our suites and villas whispers luxury — from handcrafted furnishings to panoramic ocean views at sunrise.</p>
                <div class="slide-buttons">
                    <a href="pages/booking.php" class="btn btn-primary btn-lg"><i class="fas fa-calendar-check"></i> Reserve Now</a>
                    <a href="pages/about.php" class="btn btn-glass btn-lg"><i class="fas fa-info-circle"></i> Our Story</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <div class="hero-btn-prev"><i class="fas fa-chevron-left"></i></div>
    <div class="hero-btn-next"><i class="fas fa-chevron-right"></i></div>
    <div class="swiper-pagination hero-pagination"></div>

    <!-- Quick Booking Bar -->
    <div class="hero-booking-bar">
        <form class="booking-bar-form" action="pages/booking.php" method="GET">
            <div class="booking-bar-field">
                <label for="hb-checkin"><i class="fas fa-calendar"></i> Check-In</label>
                <input type="date" id="hb-checkin" name="checkin" placeholder="Check-in">
            </div>
            <div class="booking-bar-field">
                <label for="hb-checkout"><i class="fas fa-calendar"></i> Check-Out</label>
                <input type="date" id="hb-checkout" name="checkout" placeholder="Check-out">
            </div>
            <div class="booking-bar-field">
                <label for="hb-guests"><i class="fas fa-users"></i> Guests</label>
                <select id="hb-guests" name="guests">
                    <?php for ($i=1; $i<=10; $i++): ?>
                    <option value="<?= $i ?>"><?= $i ?> Guest<?= $i>1?'s':'' ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="booking-bar-field">
                <label for="hb-room"><i class="fas fa-bed"></i> Room Type</label>
                <select id="hb-room" name="room_type">
                    <option value="">Any Room</option>
                    <option value="deluxe">Ocean View Deluxe</option>
                    <option value="suite">Presidential Suite</option>
                    <option value="villa">Garden Villa</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="align-self:flex-end">
                <i class="fas fa-search"></i> Check Availability
            </button>
        </form>
    </div>
</section>

<!-- ============================================================
     STATS SECTION
     ============================================================ -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item" data-aos="fade-up" data-aos-delay="0">
                <div class="stat-number" data-target="<?= e($settings['rooms_count'] ?? '24') ?>" data-suffix="">0</div>
                <div class="stat-label">Luxury Rooms &amp; Villas</div>
            </div>
            <div class="stat-item" data-aos="fade-up" data-aos-delay="150">
                <div class="stat-number" data-target="<?= e($settings['guests_served'] ?? '5000') ?>" data-suffix="+">0</div>
                <div class="stat-label">Happy Guests Served</div>
            </div>
            <div class="stat-item" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-number" data-target="<?= e($settings['years_excellence'] ?? '15') ?>" data-suffix="">0</div>
                <div class="stat-label">Years of Excellence</div>
            </div>
            <div class="stat-item" data-aos="fade-up" data-aos-delay="450">
                <div class="stat-number" data-target="<?= e($settings['awards_won'] ?? '12') ?>" data-suffix="">0</div>
                <div class="stat-label">International Awards</div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     STORY SECTION 1: Ocean Experience
     ============================================================ -->
<section class="story-section">
    <div class="story-image-wrap" data-aos="fade-right">
        <img src="assets/images/ocean.jpg" alt="Ocean view from Maruhubi Villas" class="story-image" loading="lazy">
        <div class="story-image-badge"><i class="fas fa-water"></i> Indian Ocean</div>
    </div>
    <div class="story-content" data-aos="fade-left">
        <span class="section-eyebrow">Our Location</span>
        <h2 class="section-title">Experience Luxury<br>Near the <span class="text-gold">Ocean</span></h2>
        <p style="color:var(--text-muted);line-height:1.8;margin-bottom:24px">
            Maruhubi Villas sits directly on the shores of the Indian Ocean in historic Zanzibar. 
            The rhythmic sound of waves, the smell of salt air, and the sight of turquoise waters 
            stretching to the horizon — this is your daily backdrop.
        </p>
        <div class="story-features">
            <div class="story-feature">
                <div class="story-feature-icon"><i class="fas fa-umbrella-beach"></i></div>
                <div class="story-feature-text">
                    <h4>Private Beach Access</h4>
                    <p>Step from your villa directly onto soft white sand and warm Indian Ocean waters.</p>
                </div>
            </div>
            <div class="story-feature">
                <div class="story-feature-icon"><i class="fas fa-ship"></i></div>
                <div class="story-feature-text">
                    <h4>Ocean Activities</h4>
                    <p>Snorkeling, sunset dhow cruises, deep-sea fishing — adventure awaits just beyond your door.</p>
                </div>
            </div>
            <div class="story-feature">
                <div class="story-feature-icon"><i class="fas fa-sun"></i></div>
                <div class="story-feature-text">
                    <h4>Sunrise Views</h4>
                    <p>Wake to breathtaking ocean sunrises from the comfort of your private balcony.</p>
                </div>
            </div>
        </div>
        <div style="display:flex;gap:16px;flex-wrap:wrap">
            <a href="pages/facilities.php" class="btn btn-primary"><i class="fas fa-map-marker-alt"></i> Our Location</a>
            <a href="pages/gallery.php" class="btn btn-outline"><i class="fas fa-images"></i> See Gallery</a>
        </div>
    </div>
</section>

<!-- ============================================================
     STORY SECTION 2: Pool
     ============================================================ -->
<section class="story-section reverse">
    <div class="story-image-wrap" data-aos="fade-left">
        <img src="assets/images/pool.jpg" alt="Infinity Pool at Maruhubi Villas" class="story-image" loading="lazy">
        <div class="story-image-badge" style="right:0;border-radius:var(--radius-md) 0 0 var(--radius-md)"><i class="fas fa-swimming-pool"></i> Infinity Pool</div>
    </div>
    <div class="story-content" data-aos="fade-right">
        <span class="section-eyebrow">Facilities</span>
        <h2 class="section-title">Relax by Our<br><span class="text-gold">Swimming Pool</span></h2>
        <p style="color:var(--text-muted);line-height:1.8;margin-bottom:24px">
            Our spectacular infinity pool appears to merge seamlessly with the Indian Ocean, 
            creating an illusion that defies the boundary between pool and sea. 
            Lounge on premium sun beds, sip tropical cocktails, and let the world slow down.
        </p>
        <div class="story-features">
            <div class="story-feature">
                <div class="story-feature-icon"><i class="fas fa-infinity"></i></div>
                <div class="story-feature-text">
                    <h4>Infinity Design</h4>
                    <p>Our pool edge perfectly aligns with the ocean horizon for a stunning visual illusion.</p>
                </div>
            </div>
            <div class="story-feature">
                <div class="story-feature-icon"><i class="fas fa-cocktail"></i></div>
                <div class="story-feature-text">
                    <h4>Pool Bar Service</h4>
                    <p>Enjoy handcrafted cocktails and fresh juices delivered directly to your sun lounger.</p>
                </div>
            </div>
        </div>
        <a href="pages/facilities.php" class="btn btn-primary"><i class="fas fa-swimmer"></i> View All Facilities</a>
    </div>
</section>

<!-- ============================================================
     FEATURED ROOMS
     ============================================================ -->
<section class="section" style="background:var(--bg-mid)">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-eyebrow">Accommodations</span>
            <h2 class="section-title">Comfortable &amp; <span class="text-gold">Elegant Rooms</span></h2>
            <p class="section-subtitle">Each room and villa at Maruhubi is a carefully curated sanctuary — designed to immerse you in Zanzibar's natural beauty.</p>
        </div>

        <div class="rooms-grid">
            <?php foreach ($rooms as $i => $room): ?>
            <div class="room-card" data-tilt data-aos="fade-up" data-aos-delay="<?= $i * 120 ?>">
                <div class="room-card-image">
                    <img src="<?= e($room['image'] ?? 'assets/images/room1.jpg') ?>" 
                         alt="<?= e($room['name']) ?>" loading="lazy">
                    <span class="room-card-badge"><?= e(ucfirst($room['type'])) ?></span>
                    <div class="room-card-price">
                        <?= formatPrice($room['price']) ?><span>/night</span>
                    </div>
                </div>
                <div class="room-card-body">
                    <div class="room-card-meta">
                        <span><i class="fas fa-users"></i> Max <?= e($room['max_guests']) ?> guests</span>
                        <span><i class="fas fa-bed"></i> <?= e($room['bed_type']) ?></span>
                        <span><i class="fas fa-expand-arrows-alt"></i> <?= e($room['size_sqm']) ?> m²</span>
                    </div>
                    <h3><?= e($room['name']) ?></h3>
                    <p><?= e($room['description']) ?></p>
                    <?php $amenities = parseAmenities($room['amenities'] ?? '[]'); ?>
                    <div class="room-amenities">
                        <?php foreach (array_slice($amenities, 0, 4) as $am): ?>
                        <span class="amenity-tag"><?= e($am) ?></span>
                        <?php endforeach; ?>
                        <?php if (count($amenities) > 4): ?>
                        <span class="amenity-tag">+<?= count($amenities)-4 ?> more</span>
                        <?php endif; ?>
                    </div>
                    <div class="room-card-footer">
                        <a href="pages/rooms.php" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> View Details</a>
                        <a href="pages/booking.php?room_id=<?= e($room['id']) ?>" class="btn btn-primary btn-sm"><i class="fas fa-calendar-check"></i> Book Now</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center;margin-top:48px" data-aos="fade-up">
            <a href="pages/rooms.php" class="btn btn-outline btn-lg">
                <i class="fas fa-th-large"></i> View All Rooms &amp; Villas
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     PARALLAX CTA: Zanzibar Experience
     ============================================================ -->
<section class="parallax-section">
    <div class="parallax-bg" style="background-image:url('assets/images/beach.jpg')"></div>
    <div class="parallax-content" data-aos="fade-up">
        <span class="section-eyebrow" style="color:var(--gold-light);justify-content:center">The Zanzibar Experience</span>
        <h2 style="font-size:clamp(2.2rem,5vw,3.8rem);margin-bottom:20px;font-family:var(--font-serif)">
            A Peaceful, Premium<br><em>Ocean-Side Escape</em>
        </h2>
        <p style="color:rgba(255,255,255,0.8);margin-bottom:36px;font-size:1.1rem;line-height:1.8">
            Close your eyes and feel the warm breeze, hear the gentle waves, smell the 
            frangipani in bloom. At Maruhubi Villas, every moment is a memory made.
        </p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
            <a href="pages/booking.php" class="btn btn-primary btn-lg"><i class="fas fa-calendar-check"></i> Book Your Stay</a>
            <a href="https://wa.me/255655310166" class="btn btn-glass btn-lg" target="_blank"><i class="fab fa-whatsapp"></i> Chat With Us</a>
        </div>
    </div>
</section>

<!-- ============================================================
     TESTIMONIALS
     ============================================================ -->
<section class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-eyebrow">Guest Reviews</span>
            <h2 class="section-title">What Our Guests <span class="text-gold">Say</span></h2>
            <p class="section-subtitle">Every stay at Maruhubi Villas leaves our guests with stories worth telling and memories worth keeping.</p>
        </div>

        <div class="swiper testimonials-swiper">
            <div class="swiper-wrapper">
                <?php foreach ($testimonials as $t): ?>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-quote">"</div>
                        <div class="testimonial-stars">
                            <?= renderStars($t['rating']) ?>
                        </div>
                        <p class="testimonial-text">"<?= e($t['review']) ?>"</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar-placeholder">
                                <?= strtoupper(substr($t['guest_name'], 0, 1)) ?>
                            </div>
                            <div class="testimonial-info">
                                <h4><?= e($t['guest_name']) ?></h4>
                                <p><i class="fas fa-map-marker-alt"></i> <?= e($t['country'] ?? 'International Guest') ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination testimonials-pagination" style="margin-top:32px;position:relative;bottom:0"></div>
        </div>

        <div style="text-align:center;margin-top:40px" data-aos="fade-up">
            <a href="pages/testimonials.php" class="btn btn-outline"><i class="fas fa-star"></i> Read All Reviews</a>
        </div>
    </div>
</section>

<!-- ============================================================
     GALLERY PREVIEW
     ============================================================ -->
<section class="section" style="background:var(--bg-mid)">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-eyebrow">Photo Gallery</span>
            <h2 class="section-title">A Glimpse of <span class="text-gold">Paradise</span></h2>
        </div>
        <div class="gallery-grid">
            <?php
            $previewGallery = getGallery($pdo);
            $previewGallery = array_slice($previewGallery, 0, 6);
            foreach ($previewGallery as $i => $g):
            ?>
            <div class="gallery-item" data-aos="zoom-in" data-aos-delay="<?= $i * 80 ?>">
                <a href="<?= e($g['image']) ?>" class="glightbox" data-gallery="gallery1" data-title="<?= e($g['caption'] ?? '') ?>">
                    <img src="<?= e($g['image']) ?>" alt="<?= e($g['caption'] ?? 'Maruhubi Villas') ?>" loading="lazy">
                    <div class="gallery-item-overlay">
                        <i class="fas fa-search-plus gallery-item-icon"></i>
                        <p class="gallery-item-caption"><?= e($g['caption'] ?? 'Maruhubi Villas') ?></p>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:40px" data-aos="fade-up">
            <a href="pages/gallery.php" class="btn btn-primary btn-lg"><i class="fas fa-images"></i> View Full Gallery</a>
        </div>
    </div>
</section>

<!-- ============================================================
     CTA STRIP
     ============================================================ -->
<section class="cta-strip">
    <div class="container">
        <span class="section-eyebrow" style="justify-content:center" data-aos="fade-up">Reserve Your Stay</span>
        <h2 data-aos="fade-up" data-aos-delay="100">Ready for Your Dream Vacation?</h2>
        <p data-aos="fade-up" data-aos-delay="200">Book directly with us for the best rates and exclusive perks. Your paradise awaits.</p>
        <div class="btn-row" data-aos="fade-up" data-aos-delay="300">
            <a href="pages/booking.php" class="btn btn-primary btn-lg"><i class="fas fa-calendar-check"></i> Book Now</a>
            <a href="pages/contact.php" class="btn btn-outline btn-lg"><i class="fas fa-envelope"></i> Contact Us</a>
            <a href="https://wa.me/255655310166?text=I'd like to book a room at Maruhubi Villas" 
               class="btn btn-glass btn-lg" target="_blank" rel="noopener">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
