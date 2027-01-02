<!-- Footer -->
    <section class="footer-wrapper">
        <footer>
            <div class="footer-main">
                <div class="footer-column footer-brand">
                    <h2>Address</h2>
                    <address>
                        Store No. 8,<br>
                        Hawa Sarak Civil Lines Bais Godam,<br>
                        Jaipur, Rajasthan 302018, India
                    </address>
                    <a href="tel:+919587777677">9587777677</a>
                    <a href="mailto:vasuhJewelscrafts@gmail.com">vasuhJewelscrafts@gmail.com</a>

                    <div class="newsletter-form">
                        <input type="email" name="contact[email]" class="newsletter-input" value=""
                            placeholder="Your Email Address" required="" aria-label="Email address">
                        <button type="submit" class="newsletter-btn" aria-label="Subscribe">
                            Subscribe
                        </button>
                    </div>
                </div>

                <nav class="footer-column" aria-label="Quick links">
                    <h2>Quick Links</h2>
                    <a href="https://vasuhjewels.com/">Quality Jewellery</a>
                    <a href="{{ route('customer.cart') }}">Easy Checkout</a>
                    <a href="https://vasuhjewels.com/contact">Contact Us</a>
                </nav>

                <nav class="footer-column" aria-label="Shopping links">
                    <h2>Quick Links</h2>
                    <a href="https://vasuhjewels.com/account">Order Tracking</a>
                    <a href="https://vasuhjewels.com/account">Wishlist</a>
                    <a href="https://vasuhjewels.com/">Secure Shopping</a>
                </nav>

                <nav class="footer-column" aria-label="Categories">
                    <h2>Categories</h2>
                    <a href="https://vasuhjewels.com/bangles">Bangles</a>
                    <a href="https://vasuhjewels.com/bracelet">Bracelet</a>
                    <a href="https://vasuhjewels.com/earrings">Earrings</a>
                    <a href="https://vasuhjewels.com/necklace">Necklace</a>
                    <a href="https://vasuhjewels.com/pendent">Pendent</a>
                </nav>

                <nav class="footer-column" aria-label="Information">
                    <h2>Information</h2>
                    <a href="https://vasuhjewels.com/terms-of-use">Terms of Use</a>
                    <a href="https://vasuhjewels.com/cookies-policy">Cookies Policy</a>
                    <a href="https://vasuhjewels.com/privacy-policy">Privacy Policy</a>
                    <a href="https://vasuhjewels.com/shipping-returns">Shipping &amp; Return Policies</a>
                </nav>
            </div>

            <div class="copy-right text-center">
                &copy; 2026, VasuhJewels. All Rights Reserved.
            </div>

            <div class="footer-tag-line">
                <span> <img src="{{ asset('frontend/images/v-logo-icon.png') }}" alt="" loading="lazy" decoding="async" ></span>
                <div class="text">Vasuh Jewels</div>
                <span><img src="{{ asset('frontend/images/v-logo-icon.png') }}" alt="" loading="lazy" decoding="async" ></span>
            </div>
        </footer>
    </section>
