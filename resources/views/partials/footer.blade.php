<footer class="site-footer">
    <div class="wrap footer-grid">
        <div class="footer-brand">
            <img src="{{ asset('images/logo-footer-clear.png') }}?v=3" alt="Food Security Millers" width="1378" height="670">
            <p>{!! str_replace(' and ', '<br>and ', e($site['tagline'])) !!}</p>
            <p class="footer-follow">Follow us</p>
            <div class="social-row">
                @foreach ($site['social'] as $social)
                    @if ($social['href'] !== '')
                        <a href="{{ $social['href'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['name'] }}">
                            <span class="icon icon-{{ $social['icon'] }}" aria-hidden="true"></span>
                        </a>
                    @else
                        <span class="social-pending" role="img" aria-label="{{ $social['name'] }}">
                            <span class="icon icon-{{ $social['icon'] }}" aria-hidden="true"></span>
                        </span>
                    @endif
                @endforeach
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
                <ul class="footer-contact">
                    <li><a href="tel:{{ $site['phone_tel'] }}"><span class="icon icon-phone-call" aria-hidden="true"></span><span>{{ $site['phone_display'] }}</span></a></li>
                    <li><a href="mailto:{{ $site['email'] }}"><span class="icon icon-footer-email" aria-hidden="true"></span><span>info@<wbr>foodsecuritymillers.com</span></a></li>
                    <li><span><span class="icon icon-footer-location" aria-hidden="true"></span><span>{{ $site['address_short'] }}</span></span></li>
                </ul>
            </div>
        </div>
        <div class="footer-social">
            <div class="social-row">
                @foreach ($site['social'] as $social)
                    @if ($social['href'] !== '')
                        <a href="{{ $social['href'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['name'] }}">
                            <span class="icon icon-{{ $social['icon'] }}" aria-hidden="true"></span>
                        </a>
                    @else
                        <span class="social-pending" role="img" aria-label="{{ $social['name'] }}">
                            <span class="icon icon-{{ $social['icon'] }}" aria-hidden="true"></span>
                        </span>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
    <div class="wrap footer-bottom">
        <p>Copyright &copy; {{ date('Y') }} Food Security Millers. All Rights Reserved.</p>
        <p class="footer-legal">
            <a href="{{ route('terms') }}">Terms and conditions</a>
            <a class="footer-divided" href="{{ route('privacy') }}">Privacy Policy</a>
            <span class="footer-credit">Designed by <a href="{{ $site['powered_by'] }}">Fraittech</a></span>
        </p>
    </div>
</footer>
