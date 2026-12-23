@extends('layouts.site')

@section('title', 'Privacy Policy | Food Security Millers')
@section('description', 'Privacy Policy for Food Security Millers Ltd.')

@section('content')
<section class="page-hero">
    <div class="wrap">
        <h1>Privacy Policy</h1>
        <p>Last updated: 2 December 2025</p>
    </div>
</section>
<section class="section section-white">
    <div class="wrap legal">
        <h2>1. Introduction</h2>
        <p>Food Security Millers Ltd (“we”, “us”, “our”) respects your privacy. This Privacy Policy explains how we collect, store, use, and share information when you visit our website and use our services.</p>

        <h2>2. Information we collect</h2>
        <p>Depending on how you interact with us, we may collect:</p>
        <ul>
            <li>Personal information: name, email address, phone number, for example when you contact us, place an order, or sign up for our newsletter.</li>
            <li>Usage data: IP address, browser type, device information, pages visited, time and date of access, collected automatically when you browse our site via cookies or similar technologies.</li>
            <li>Other data: any information you voluntarily provide, such as feedback, messages, and forms.</li>
        </ul>

        <h2>3. How we use information</h2>
        <ul>
            <li>Respond to your inquiries, process orders, and provide customer service.</li>
            <li>Send you updates, newsletters, or marketing communications, only if you give consent.</li>
            <li>Improve our website by analyzing how you use it to optimize performance, content, and user experience.</li>
            <li>Comply with legal obligations, prevent fraud, or protect our rights.</li>
        </ul>

        <h2>4. Data sharing and disclosure</h2>
        <p>We will not share your personal information with third parties except:</p>
        <ul>
            <li>With service providers who help us operate the website, such as hosting and email providers, and only to the extent necessary.</li>
            <li>If required by law, regulation, or governmental request.</li>
            <li>With your consent, for example in a partnership, marketing campaign, or referral service.</li>
        </ul>

        <h2>5. Data security and retention</h2>
        <p>We implement reasonable technical and organizational measures to protect your data against unauthorized access, disclosure, or misuse. We store personal data only as long as necessary to fulfil the purposes described above, or as required by law.</p>

        <h2>6. Your rights</h2>
        <p>Depending on your jurisdiction, you may have rights to request access to the personal data we hold about you, request correction or deletion, withdraw consent to marketing communications, and opt out of cookies or tracking where applicable. To exercise these rights, contact us at {{ $site['email'] }} or call {{ $site['phone_display'] }}.</p>

        <h2>7. Cookies and tracking technologies</h2>
        <p>We may use cookies or similar technologies to collect usage data, customise content, and improve your experience. You may manage your cookie preferences through your browser settings.</p>

        <h2>8. Changes to this Privacy Policy</h2>
        <p>We may update this policy periodically. The “Last updated” date at the top will indicate the revision date. Continued use of our website after changes constitutes your acceptance of the updated policy.</p>

        <h2>9. Contact information</h2>
        <p>If you have questions or concerns about this Privacy Policy, please contact us:</p>
        <ul>
            <li>Email: {{ $site['email'] }}</li>
            <li>Phone: {{ $site['phone_display'] }}</li>
            <li>Address: {{ $site['address'] }}</li>
        </ul>
    </div>
</section>
@endsection
