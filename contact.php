<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="bg-[var(--cream)] pt-24 pb-16 min-h-screen">
    <div class="container mx-auto px-4 md:px-6">
        
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-heading font-bold text-[var(--deep-green)] mb-4">Get in Touch</h1>
            <p class="text-gray-500 font-light max-w-xl mx-auto">Whether you have a question about a bespoke arrangement, an existing order, or just want to say hello, our team is ready to assist you.</p>
        </div>
        
        <div class="flex flex-col lg:flex-row gap-10 max-w-6xl mx-auto">
            <!-- Contact Info -->
            <div class="w-full lg:w-1/3 space-y-6">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center">
                    <div class="w-16 h-16 bg-[var(--blush)]/30 rounded-full flex items-center justify-center text-[var(--rose-gold)] text-2xl mx-auto mb-4">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3 class="font-heading font-bold text-xl text-[var(--deep-green)] mb-2">Our Boutique</h3>
                    <p class="text-gray-500 font-light text-sm">
                        123 Flower Street<br>
                        Rue de Flore<br>
                        75001 Paris, France
                    </p>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center">
                    <div class="w-16 h-16 bg-[var(--blush)]/30 rounded-full flex items-center justify-center text-[var(--rose-gold)] text-2xl mx-auto mb-4">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h3 class="font-heading font-bold text-xl text-[var(--deep-green)] mb-2">Call Us</h3>
                    <p class="text-gray-500 font-light text-sm mb-1">+33 1 23 45 67 89</p>
                    <p class="text-xs text-gray-400">Mon-Sat: 9am - 6pm</p>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center">
                    <div class="w-16 h-16 bg-[var(--blush)]/30 rounded-full flex items-center justify-center text-[var(--rose-gold)] text-2xl mx-auto mb-4">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3 class="font-heading font-bold text-xl text-[var(--deep-green)] mb-2">Email Us</h3>
                    <p class="text-gray-500 font-light text-sm">hello@bloomgrace.com</p>
                    <p class="text-xs text-gray-400 mt-1">We aim to reply within 24 hours</p>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="w-full lg:w-2/3">
                <div class="bg-white p-8 md:p-12 rounded-2xl shadow-sm border border-gray-100 h-full">
                    <h2 class="text-2xl font-heading font-bold text-[var(--deep-green)] mb-6">Send us a Message</h2>
                    
                    <form onsubmit="event.preventDefault(); showToast('Thank you for reaching out! Your message has been sent successfully.', 'success'); this.reset();" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="form-label">First Name</label>
                                <input type="text" required class="input-minimal">
                            </div>
                            <div>
                                <label class="form-label">Last Name</label>
                                <input type="text" required class="input-minimal">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="form-label">Email Address</label>
                                <input type="email" required class="input-minimal">
                            </div>
                            <div>
                                <label class="form-label">Phone Number (Optional)</label>
                                <input type="tel" class="input-minimal">
                            </div>
                        </div>
                        
                        <div>
                            <label class="form-label">Subject</label>
                            <input type="text" required class="input-minimal" placeholder="e.g. Question about an order">
                        </div>
                        
                        <div>
                            <label class="form-label">Message</label>
                            <textarea required rows="5" class="w-full border border-gray-200 rounded-lg p-3 mt-1 text-sm focus:outline-none focus:border-[var(--deep-green)] resize-none"></textarea>
                        </div>
                        
                        <button type="submit" class="btn-primary w-full md:w-auto px-10 py-3 text-lg mt-4">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
