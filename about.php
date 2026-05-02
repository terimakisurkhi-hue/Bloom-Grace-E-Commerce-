<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="bg-[var(--cream)] pt-24 pb-16 min-h-screen">
    <div class="container mx-auto px-4 md:px-6">
        
        <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
            <!-- Hero Image -->
            <div class="h-64 md:h-96 w-full relative">
                <img src="https://images.unsplash.com/photo-1542385151-efd9000785a0?q=80&w=2000&auto=format&fit=crop" alt="Flower arrange shop" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/30"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <h1 class="text-4xl md:text-5xl font-heading font-bold text-white tracking-widest text-center shadow-sm uppercase">Our Story</h1>
                </div>
            </div>
            
            <!-- Content -->
            <div class="p-8 md:p-16">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-heading text-[var(--deep-green)] font-bold mb-4">Born from a Passion for Petals</h2>
                    <div class="w-16 h-1 bg-[var(--rose-gold)] mx-auto"></div>
                </div>
                
                <div class="prose max-w-none text-gray-600 font-light leading-relaxed space-y-6">
                    <p class="text-lg">
                        Bloom & Grace was founded in the heart of Paris with a simple but profound mission: to elevate the everyday through the timeless beauty of fresh flowers. We believe that every bloom tells a story, and the right arrangement can transform a room, lift a spirit, and bridge distances between loved ones.
                    </p>
                    
                    <p>
                        What began as a small boutique corner shop has blossomed into a premier floral destination. Despite our growth, our core philosophy remains unchanged. We source only the finest, freshest flowers directly from sustainable farms and local growers who share our commitment to quality and ethical practices.
                    </p>
                    
                    <div class="grid md:grid-cols-2 gap-8 my-10">
                        <div class="bg-[var(--blush)]/20 p-6 rounded-xl border border-[var(--blush)]/40 text-center">
                            <i class="fas fa-heart text-3xl text-[var(--rose-gold)] mb-4"></i>
                            <h3 class="text-xl font-heading font-bold text-[var(--deep-green)] mb-2">Crafted with Love</h3>
                            <p class="text-sm">Every bouquet goes through the hands of our expert florists, arranged precisely to highlight the natural form and texture of each stem.</p>
                        </div>
                        <div class="bg-[var(--blush)]/20 p-6 rounded-xl border border-[var(--blush)]/40 text-center">
                            <i class="fas fa-seedling text-3xl text-[var(--rose-gold)] mb-4"></i>
                            <h3 class="text-xl font-heading font-bold text-[var(--deep-green)] mb-2">Sustainable Sourcing</h3>
                            <p class="text-sm">We're proud to work closely with fair-trade farms and local horticulturists to ensure our environmental footprint remains as delicately small as possible.</p>
                        </div>
                    </div>
                    
                    <p>
                        Whether you are celebrating a milestone, expressing sympathy, declaring love, or simply treating yourself, our dedicated team is here to help you find the perfect floral expression. At Bloom & Grace, we don't just sell flowers; we deliver emotions wrapped in elegance.
                    </p>
                </div>
                
                <div class="mt-12 text-center pt-8 border-t border-gray-100">
                    <p class="font-heading text-2xl text-[var(--deep-green)] italic mb-4">"Flowers are the music of the ground. From earth's lips spoken without sound."</p>
                    <a href="shop.php" class="btn-primary inline-flex items-center gap-2">
                        Explore Our Collection <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
