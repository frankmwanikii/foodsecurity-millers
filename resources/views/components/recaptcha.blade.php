<div class="recaptcha-field">
    <div data-recaptcha data-sitekey="{{ $siteKey }}" role="group" aria-label="Security check"></div>
    @error('g-recaptcha-response')
        <p class="field-error" id="recaptcha_error">{{ $message }}</p>
    @enderror
</div>
@once
    <script>
        function fitFoodSecurityRecaptcha(element) {
            var field = element.closest('.recaptcha-field');
            var available = field ? field.clientWidth : 304;
            var scale = Math.min(1, available / 304);
            element.style.width = '304px';
            element.style.height = '78px';
            element.style.transformOrigin = 'left top';
            element.style.transform = scale < 1 ? 'scale(' + scale + ')' : 'none';
            element.style.marginRight = scale < 1 ? ((304 * scale) - 304) + 'px' : '';
            element.style.marginBottom = scale < 1 ? ((78 * scale) - 78) + 'px' : '';
        }

        window.onFoodSecurityRecaptchaLoad = function () {
            document.querySelectorAll('[data-recaptcha]').forEach(function (element) {
                grecaptcha.render(element, {
                    sitekey: element.getAttribute('data-sitekey'),
                    size: 'normal'
                });
                fitFoodSecurityRecaptcha(element);
            });
        };

        window.addEventListener('resize', function () {
            document.querySelectorAll('[data-recaptcha]').forEach(fitFoodSecurityRecaptcha);
        });
    </script>
    <script src="https://www.google.com/recaptcha/api.js?onload=onFoodSecurityRecaptchaLoad&render=explicit" async defer></script>
@endonce
