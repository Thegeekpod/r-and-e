<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class LegalContentController extends Controller
{
    public static function defaultPrivacyContent(): string
    {
        return <<<'HTML'
<h2>1. Information We Collect</h2>
<p>Roy Infinity Edge Consulting collects information that you voluntarily provide when submitting consultation requests, job applications, contact forms, or EDGE Accounts Network inquiries. This may include your name, email address, phone number, city, resume/CV, and business or academic details.</p>

<h2>2. How We Use Your Information</h2>
<ul>
    <li>To respond to your inquiries and provide financial, taxation, education, or job placement consulting services.</li>
    <li>To evaluate job applications and connect candidates with relevant employers.</li>
    <li>To improve website performance, user experience, and customer support.</li>
    <li>To comply with applicable legal, tax, and regulatory obligations.</li>
</ul>

<h2>3. Data Security &amp; Confidentiality</h2>
<p>We implement reasonable administrative, technical, and physical safeguards to protect your personal and financial data from unauthorized access, disclosure, or misuse.</p>

<h2>4. Cookies &amp; Analytics</h2>
<p>Our website may use essential cookies and analytics tools to understand visitor traffic and improve our digital services. You may control cookie preferences through your browser settings.</p>

<h2>5. Contact Us</h2>
<p>If you have any questions about this Privacy Policy or wish to request updates or deletion of your personal data, please contact us through our Contact Us page or official email address.</p>
HTML;
    }

    public static function defaultCopyrightContent(): string
    {
        $year = date('Y');
        return <<<HTML
<h2>1. Copyright Notice</h2>
<p>&copy; {$year} Roy Infinity Edge Consulting. All rights reserved. All content, text, graphics, logos, icons, images, and software on this website are the property of Roy Infinity Edge Consulting or its content suppliers and are protected by applicable copyright and intellectual property laws.</p>

<h2>2. Permitted Use</h2>
<p>You may view, download, and print materials from this website solely for your personal, non-commercial informational use, provided that you do not modify any copyright, trademark, or other proprietary notices.</p>

<h2>3. Restrictions</h2>
<ul>
    <li>You may not reproduce, republish, distribute, sell, or commercially exploit any content from this website without prior written permission from Roy Infinity Edge Consulting.</li>
    <li>Unauthorized scraping, framing, or mirroring of any portion of this website is strictly prohibited.</li>
</ul>

<h2>4. Trademarks &amp; Third-Party Marks</h2>
<p>All brand names, service marks, and client logos displayed on this website belong to their respective owners and are used strictly for identification and portfolio reference purposes.</p>

<h2>5. Copyright Inquiries</h2>
<p>For licensing permissions or intellectual property inquiries, please contact Roy Infinity Edge Consulting via our official email address or Contact Us page.</p>
HTML;
    }

    public function index()
    {
        $settings = SiteSetting::where('group', 'legal')->pluck('value', 'key');

        $defaults = [
            'legal_privacy_title'      => 'Privacy Policy',
            'legal_privacy_subtitle'   => 'How Roy Infinity Edge Consulting collects, uses, and protects your personal information.',
            'legal_privacy_updated'    => 'December 2026',
            'legal_privacy_content'    => self::defaultPrivacyContent(),
            'legal_copyright_title'    => 'Copyright & Intellectual Property',
            'legal_copyright_subtitle' => 'Ownership, permitted use, and intellectual property notices for Roy Infinity Edge Consulting.',
            'legal_copyright_updated'  => 'December 2026',
            'legal_copyright_content'  => self::defaultCopyrightContent(),
        ];

        return view('admin.legal-content', compact('settings', 'defaults'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'legal_privacy_title'      => ['required', 'string', 'max:255'],
            'legal_privacy_subtitle'   => ['nullable', 'string', 'max:500'],
            'legal_privacy_updated'    => ['nullable', 'string', 'max:100'],
            'legal_privacy_content'    => ['required', 'string'],
            'legal_copyright_title'    => ['required', 'string', 'max:255'],
            'legal_copyright_subtitle' => ['nullable', 'string', 'max:500'],
            'legal_copyright_updated'  => ['nullable', 'string', 'max:100'],
            'legal_copyright_content'  => ['required', 'string'],
        ]);

        foreach ($validated as $key => $value) {
            $type = str_contains($key, 'content') || str_contains($key, 'subtitle') ? 'textarea' : 'text';
            SiteSetting::set($key, (string) ($value ?? ''), $type, 'legal');
        }

        return redirect()->back()->with('success', 'Privacy Policy & Copyright pages updated successfully!');
    }
}
