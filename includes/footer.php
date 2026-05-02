</main>

<!-- Footer -->
<footer class="bg-[var(--deep-green)] text-white pt-16 pb-8 mt-12">
    <div class="container mx-auto px-4 md:px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
            <!-- Brand -->
            <div>
                <h3 class="text-2xl font-heading font-bold mb-6">Bloom & Grace</h3>
                <p class="text-sm text-gray-300 font-light mb-6 leading-relaxed">
                    Where every bloom tells a story. We deliver freshly cut, premium flowers curated with love and arranged with elegance.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-white hover:text-[var(--rose-gold)] transition text-xl"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white hover:text-[var(--rose-gold)] transition text-xl"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-white hover:text-[var(--rose-gold)] transition text-xl"><i class="fab fa-pinterest-p"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-heading mb-6 border-b border-gray-600 inline-block pb-1">Quick Links</h4>
                <ul class="space-y-3 text-sm text-gray-300 font-light">
                    <li><a href="index.php" class="hover:text-[var(--rose-gold)] transition">Home</a></li>
                    <li><a href="shop.php" class="hover:text-[var(--rose-gold)] transition">Shop Collection</a></li>
                    <li><a href="about.php" class="hover:text-[var(--rose-gold)] transition">Our Story</a></li>
                    <li><a href="contact.php" class="hover:text-[var(--rose-gold)] transition">Contact Us</a></li>
                </ul>
            </div>
            
            <!-- Customer Service -->
            <div>
                <h4 class="text-lg font-heading mb-6 border-b border-gray-600 inline-block pb-1">Customer Service</h4>
                <ul class="space-y-3 text-sm text-gray-300 font-light">
                    <li><a href="#" class="hover:text-[var(--rose-gold)] transition">FAQ</a></li>
                    <li><a href="#" class="hover:text-[var(--rose-gold)] transition">Delivery Information</a></li>
                    <li><a href="#" class="hover:text-[var(--rose-gold)] transition">Returns Policy</a></li>
                    <li><a href="#" class="hover:text-[var(--rose-gold)] transition">Track Order</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-heading mb-6 border-b border-gray-600 inline-block pb-1">Contact Us</h4>
                <ul class="space-y-4 text-sm text-gray-300 font-light">
                    <li class="flex items-start">
                        <i class="fas fa-map-marker-alt mt-1 mr-3 text-[var(--rose-gold)]"></i>
                        <span>123 Flower Street, Rue de Flore<br>Paris, France</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-phone-alt mr-3 text-[var(--rose-gold)]"></i>
                        <span>+33 1 23 45 67 89</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-envelope mr-3 text-[var(--rose-gold)]"></i>
                        <span>hello@bloomgrace.com</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="border-t border-gray-700 pt-8 flex border-t-solid flex-col md:flex-row justify-between items-center text-xs text-gray-400 font-light">
            <p>&copy; <?php echo date('Y'); ?> Bloom & Grace. All rights reserved.</p>
            <div class="mt-4 md:mt-0 space-x-4">
                <a href="#" class="hover:text-white transition">Privacy Policy</a>
                <a href="#" class="hover:text-white transition">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<!-- Toast Container (Bottom Right Fixed) -->
<div id="toast-container" class="fixed bottom-4 right-4 z-50 flex flex-col gap-2"></div>

<!-- Custom JS -->
<script src="assets/js/main.js"></script>
</body>
</html>
