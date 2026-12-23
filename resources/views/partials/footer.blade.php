<footer class="site-footer">
    <div class="wrap footer-grid">
        <div class="footer-brand">
            <img src="{{ asset('images/logo-footer-clear.png') }}?v=3" alt="Food Security Millers" width="1378" height="670">
            <p>{{ $site['tagline'] }}</p>
        </div>
        <div class="footer-group">
            <button type="button" data-footer-toggle aria-expanded="false" aria-controls="footer-follow">Follow us</button>
            <div id="footer-follow" data-footer-panel hidden>
                <div class="social-row">
                    @foreach ($site['social'] as $social)
                        <a href="{{ $social['href'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['name'] }}">
                            <span class="icon icon-{{ $social['icon'] }}" aria-hidden="true"></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="footer-group">
            <button type="button" data-footer-toggle aria-expanded="false" aria-controls="footer-links">Quick links</button>
            <div id="footer-links" data-footer-panel hidden>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('partnership') }}">Partnership</a></li>
                    <li><a href="{{ route('vacancies') }}">Vacancies</a></li>
                    <li><a href="{{ route('outlets') }}">Outlets</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-group">
            <button type="button" data-footer-toggle aria-expanded="false" aria-controls="footer-brands">Our Brands</button>
            <div id="footer-brands" data-footer-panel hidden>
                <ul>
                    <li><a href="{{ route('maize') }}#manna-premium">Manna Premium</a></li>
                    <li><a href="{{ route('maize') }}#manna-gold">Manna Gold</a></li>
                    <li><a href="{{ route('feeds') }}">Manna Mifugo</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-group">
            <button type="button" data-footer-toggle aria-expanded="false" aria-controls="footer-contact">Contact us</button>
            <div id="footer-contact" data-footer-panel hidden>
                <ul>
                    <li><a href="tel:{{ $site['phone_tel'] }}">{{ $site['phone_display'] }}</a></li>
                    <li><a href="mailto:{{ $site['email'] }}">info@<wbr>foodsecuritymillers.com</a></li>
                    <li>{{ $site['address_short'] }}</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="wrap footer-bottom">
        <p>Copyright {{ date('Y') }} Food Security Millers. All Rights Reserved.</p>
        <p class="footer-legal">
            <a href="{{ route('terms') }}">Terms and conditions</a>
            <a href="{{ route('privacy') }}">Privacy Policy</a>
            <a href="{{ $site['staff_login'] }}">Staff Login</a>
            <a href="{{ $site['powered_by'] }}">powered by fraittech.co.ke</a>
        </p>
    </div>
</footer>
