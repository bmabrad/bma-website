# SkilledBusiness.AI — Update 1

The base site is already built. This instruction covers the additions only: legal pages, updated footer, updated nav, and favicon.

---

## 1. Legal pages

### Routes

Add to `routes/web.php`:

```php
Route::get('/privacy', [LegalController::class, 'privacy'])->name('privacy');
Route::get('/terms', [LegalController::class, 'terms'])->name('terms');
```

### Controller

Create `app/Http/Controllers/LegalController.php`:

- `privacy()` — returns the privacy policy view
- `terms()` — returns the terms of use view

### Views

Create `resources/views/privacy.blade.php` and `resources/views/terms.blade.php` using the existing layout.

Both pages use the same structure:
- Nav: logo left, Home and About links right
- Eyebrow "Legal" in sage accent (`#7AA08A`)
- H2 with page title
- Last updated line in sage accent, 12px
- Content sections with H3 subheadings
- Footer

#### Privacy policy copy

**H2:** Privacy policy
**Last updated:** January 2025

**Intro:** SkilledBusiness.AI is operated by Brad [Last name] (ABN: [ABN]). This policy explains how we handle personal information collected through this website, in accordance with the Australian Privacy Act 1988 and the Australian Privacy Principles.

**What we collect:** When you sign up to receive our guide, we collect your email address. When you use the contact form, we collect your name, email address, and message. We also record your IP address when you submit either form.

**How we use it:** We use your email address to send you the guide you requested and occasional updates about SkilledBusiness.AI. We use contact form submissions to respond to your enquiry. We do not sell or share your personal information with third parties for marketing purposes.

**Storage and security:** Your information is stored securely on Australian or international servers. We take reasonable steps to protect it from misuse, loss, and unauthorised access.

**Unsubscribing:** You can unsubscribe from our emails at any time by replying with "unsubscribe" or by contacting us directly. We will remove your details promptly.

**Access and corrections:** You have the right to access the personal information we hold about you and to request corrections. To do so, use the <a href="{{ route('contact') }}">contact form</a> on this site.

**Questions:** If you have questions about this policy or a privacy concern, use the <a href="{{ route('contact') }}">contact form</a> on this site.

#### Terms of use copy

**H2:** Terms of use
**Last updated:** January 2025

**Intro:** By using this website you agree to these terms. Please read them before signing up or making contact.

**Who we are:** SkilledBusiness.AI is operated by Brad [Last name] (ABN: [ABN]), based in Australia.

**Use of this site:** This site is for informational purposes and to allow you to register interest in our services. You agree not to misuse the site, submit false information, or attempt to interfere with its operation.

**Early access sign-up:** By submitting your email address you are expressing interest in receiving our free guide and updates. You are not entering into a contract for services. No payment is required.

**Intellectual property:** All content on this site, including copy and design, is owned by SkilledBusiness.AI. You may not reproduce or republish it without written permission.

**Limitation of liability:** We provide this site in good faith. To the extent permitted by Australian law, we are not liable for any loss or damage arising from your use of it.

**Governing law:** These terms are governed by the laws of Australia. Any disputes will be subject to the jurisdiction of Australian courts.

**Changes:** We may update these terms from time to time. The current version will always be available on this page.

**Questions:** Questions about these terms? Use the <a href="{{ route('contact') }}">contact form</a> on this site.

---

## 2. Footer update

Update the `x-footer` component. The footer should now have two columns:
- Left: copyright line — "SkilledBusiness.AI — © 2025"
- Right: links to Privacy policy (`/privacy`) and Terms of use (`/terms`)

Apply this updated footer to all pages.

---

## 3. Nav update

The home page capture box already has a legal consent line below the submit button. If it is not already there, add it now:

```html
<p>By signing up you agree to our <a href="{{ route('privacy') }}">Privacy policy</a> and <a href="{{ route('terms') }}">Terms of use</a>.</p>
```

Style this line at 11px, centred, mid blue, with sage accent links.

---

## 4. Favicon

Create `public/favicon.svg` with the following spec:
- Viewbox: `0 0 32 32`
- Background: rounded rectangle, fill `#1E2A38`, rx 6, full 32x32
- Three bars, fill `#7AA08A`, horizontally centred:
  - Bar 1 (top): width 18px, height 3px, opacity 1.0
  - Bar 2 (middle): width 13px, height 3px, opacity 0.75
  - Bar 3 (bottom): width 8px, height 3px, opacity 0.5
- Bars are vertically centred as a group with even spacing between them

Install sharp and generate PNG/ICO versions:

```bash
npm install sharp --save-dev
```

Create `scripts/generate-favicons.js` that reads `public/favicon.svg` and outputs:
- `public/favicon-16x16.png`
- `public/favicon-32x32.png`
- `public/apple-touch-icon.png` (180x180)
- `public/favicon.ico` (32x32)

Run it:

```bash
node scripts/generate-favicons.js
```

Add to the `<head>` in `resources/views/layouts/app.blade.php`:

```html
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="icon" type="image/x-icon" href="/favicon.ico">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
```

---

## 5. PEST tests

### Page rendering tests

Add to `tests/Feature/PageTest.php`:

- Privacy policy page returns 200
- Terms of use page returns 200
- Privacy policy page contains the text "Privacy policy"
- Privacy policy page contains the text "Australian Privacy Act 1988"
- Terms of use page contains the text "Terms of use"
- Terms of use page contains the text "governed by the laws of Australia"
- Home page contains a link to `/privacy`
- Home page contains a link to `/terms`

---

## Build order

1. Create `LegalController` with `privacy()` and `terms()` methods
2. Add routes for `/privacy` and `/terms`
3. Write page rendering tests for the legal pages — confirm they fail
4. Create `privacy.blade.php` and `terms.blade.php` with copy above
5. Update `x-footer` component with two-column layout
6. Add legal consent line to home page capture box if not already present
7. Run page tests — all should pass
8. Create `public/favicon.svg`
9. Run `npm install sharp --save-dev`
10. Create and run `scripts/generate-favicons.js`
11. Add favicon link tags to `layouts/app.blade.php`
12. Run full test suite — all tests should pass
