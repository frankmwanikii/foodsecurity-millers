@extends('layouts.site')

@section('title', 'Terms and conditions | Food Security Millers')
@section('description', 'Terms and conditions for FoodSecurityMillers.com.')

@section('content')
<section class="page-hero">
    <div class="wrap">
        <h1>Terms and conditions</h1>
        <p>Last updated: 5 December 2025</p>
    </div>
</section>
<section class="section section-white">
    <div class="wrap legal">
        <p>Welcome to FoodSecurityMillers.com. These Terms and Conditions govern your access to and use of this website and any services, communication channels, or digital tools offered by Food Security Millers Ltd. By accessing the website, you confirm that you have read, understood, and agreed to be bound by these Terms. If you do not agree, you must discontinue use immediately.</p>

        <h2>1. Definitions</h2>
        <ul>
            <li>“Website”: FoodSecurityMillers.com and all associated pages.</li>
            <li>“User” or “You”: any person accessing or interacting with the website.</li>
            <li>“Content”: text, images, graphics, documents, data, and digital materials on the website.</li>
            <li>“Products”: maize flour and other food products manufactured or marketed by Food Security Millers Ltd.</li>
            <li>“Services”: any inquiry forms, communication channels, downloadable resources, or informational materials provided through the website.</li>
        </ul>

        <h2>2. Use of the website</h2>
        <p>You may use this website solely for lawful, personal, non-commercial purposes. You agree not to interfere with the operation or security of the website, attempt to access restricted areas, copy or exploit website content without written permission, use the website for fraudulent activities, or upload malicious software, bots, or automated scraping tools. We reserve the right to suspend or block users who violate these Terms.</p>

        <h2>3. Information accuracy and disclaimers</h2>
        <p>We strive to provide accurate product and company information. Content is provided as is without warranties of accuracy, completeness, or reliability. Product descriptions, nutritional details, and packaging information may change without notice. We are not liable for decisions made based on website information. For verified product specifications, refer to product packaging or contact our office.</p>

        <h2>4. Intellectual property rights</h2>
        <p>All content on this website is the exclusive property of Food Security Millers Ltd, including logos, branding, product names such as Manna Gold, Manna Premium, and Manna Mifugo, photographs, website layout, and text. You may not copy, reproduce, distribute, modify, or republish any content without our prior written consent.</p>

        <h2>5. Communication, forms and user submissions</h2>
        <p>By submitting a message, inquiry, or form, you agree that the information you provide is true and accurate, and you grant us a non-exclusive right to store, review, and respond to your submission. We may contact you using the details you provided. We do not allow abusive messages, spam, automated submissions, or false claims.</p>

        <h2>6. Product sales, availability and pricing</h2>
        <p>Product availability may vary by region. Prices shown, if any, are subject to change without notice. We reserve the right to decline or cancel orders due to stock issues, errors, or suspected fraud.</p>

        <h2>7. Third-party links</h2>
        <p>The website may include links to third-party services such as delivery partners, distributors, social media platforms, and partner organizations. We do not control these external sites and are not responsible for their content, privacy practices, or losses resulting from their use.</p>

        <h2>8. Limitation of liability</h2>
        <p>To the maximum extent permitted by Kenyan law, Food Security Millers Ltd is not liable for direct, indirect, incidental, consequential, or punitive damages arising from use of the website. We do not guarantee uninterrupted access, error-free content, or virus-free servers. If you are dissatisfied with any part of the website, your sole remedy is to discontinue use.</p>

        <h2>9. Indemnification</h2>
        <p>You agree to indemnify and hold harmless Food Security Millers Ltd, its directors, employees, and affiliates from claims arising from misuse of the website, violation of these Terms, infringement of intellectual property rights, or submission of false or harmful information.</p>

        <h2>10. Data protection and privacy</h2>
        <p>Your privacy is governed by our <a href="{{ route('privacy') }}">Privacy Policy</a>. By using the website, you consent to the processing of your data as described there.</p>

        <h2>11. Cookies</h2>
        <p>The website may use cookies for analytics, security, performance tracking, and user preferences. You can disable cookies in your browser, but some features may not function correctly.</p>

        <h2>12. Age restrictions</h2>
        <p>You must be at least 18 years old to submit forms or communicate with us through the website. Minors may browse the website under parental guidance.</p>

        <h2>13. Website modifications</h2>
        <p>We may update website content, modify or discontinue features, remove or edit product information, and change these Terms at any time. Updates take effect immediately upon posting. Continued use means you accept the revised Terms.</p>

        <h2>14. Termination of access</h2>
        <p>We may suspend or block your access without notice if we believe you violated these Terms, attempted to compromise the website, or engaged in fraudulent or harmful activity.</p>

        <h2>15. Governing law and jurisdiction</h2>
        <p>These Terms are governed by the laws of the Republic of Kenya. Any disputes shall be resolved exclusively by Kenyan courts.</p>

        <h2>16. Contact information</h2>
        <p>For support, inquiries, or legal notices: Food Security Millers Ltd, {{ $site['address'] }}. Phone: {{ $site['phone_display'] }}. Email: {{ $site['email'] }}.</p>
    </div>
</section>
@endsection
