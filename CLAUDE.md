# SkilledBusiness.AI — Claude Code Build Instructions

## Project overview

You are building a Laravel website for SkilledBusiness.AI. The site is a pre-launch lead capture site with three pages: Home, About, and Contact. The primary goal is to capture email addresses in exchange for a free guide that will be sent when ready.

All tests are written using PEST. Follow a TDD approach: write the test first, confirm it fails, then build the implementation.

---

## Brand

**Colours**
- Deep slate: `#1E2A38` — primary backgrounds, headings, nav
- Mid blue: `#3D5A73` — body text, secondary elements
- Sage accent: `#7AA08A` — CTAs, highlights, .AI in logo
- Soft sage: `#C8D8CC` — borders, dividers, subtle backgrounds
- Off white: `#F4F6F4` — light backgrounds, cards

**Typography**
- Font: Inter (Google Fonts)
- Weights: 400 regular and 500 medium only. Never use 600 or 700.
- Sentence case always.
- Body: 15px / 400 / line-height 1.7
- Headings: 500 weight

**Voice**
- Calm, direct, human. Short sentences. No jargon.
- No AI clichés: no "unlock", "supercharge", "revolutionise", "game-changing".
- Lead with the outcome, not the process.

---

## Site structure

Three pages, multi-page Laravel app (not single page).

### Home (`/`)
- Nav: logo left, About and Contact links right
- Hero: dark background (`#1E2A38`), eyebrow "Coming soon", H1 "Stop doing the work AI should be doing for you", subheading, email capture box
- Email capture box: label "Get the free guide", supporting line, email input, submit button ("Send me the guide")
- What we do section: white background, H2, two body paragraphs, three numbered steps
- Footer: dark background, copyright line

### About (`/about`)
- Nav
- Eyebrow "About"
- Photo placeholder (circular, 80px, `#C8D8CC` background) with name and one-liner beside it
- Two body paragraphs
- Divider
- Philosophy section: H2 and two paragraphs
- Footer

### Contact (`/contact`)
- Nav
- Eyebrow "Contact"
- H2 "Get in touch"
- Brief intro line
- Contact form: Name, Email, Message fields, Send message button
- Footer

---

## Copy

### Home — Hero
**Eyebrow:** Coming soon
**H1:** Stop doing the work AI should be doing for you
**Subheading:** We build and train AI skills inside your business so you can spend more time on the work only you can do.

**Capture box label:** Get the free guide
**Capture box supporting line:** We are putting together a practical guide for solopreneurs. Enter your email and we will send it to you when it is ready.
**Button:** Send me the guide

### Home — What we do section
**H2:** AI that works the way your business works

**Para 1:** Most business owners can see the value in AI but struggle to get it working properly. The tools are powerful but complicated, and figuring it all out takes time you do not have.

**Para 2:** We do the setup for you. You end up with AI skills that are built and trained around your business, your voice, and the way you actually work. Simple to use from day one.

**Step 1:** Choose your skills. Pick from our library of ready-built skills across admin, marketing, sales, and more.
**Step 2:** We build and train them. Everything is set up inside your own Claude project across a few short sessions.
**Step 3:** You get time back. Most clients save five or more hours every week once their skills are running.

### About page
**Eyebrow:** About
**Name:** Hi, I'm Brad
**One-liner:** I help coaches and consultants set up AI properly so it actually saves them time.

**Para 1:** For the last two years I have been building businesses like Sunburnt Space Co using AI and the right tools to free up my time. That experience showed me how much is possible when things are set up properly, and how much time gets wasted when they are not.

**Para 2:** SkilledBusiness.AI came out of that. The idea is simple: pick the skills that will save you the most time, and we build and train them in your business for you. No figuring it out. No wasted hours. Just AI that works.

**Philosophy H2:** The philosophy

**Para 3:** Great AI is not about the tools. It is about how they are set up, trained, and fitted to your business. A well-configured AI skill built around the way you work is worth more than any feature list.

**Para 4:** We keep things simple. No overcomplicated systems. No jargon. Just practical skills that do the work you do not want to do.

### Contact page
**Eyebrow:** Contact
**H2:** Get in touch
**Intro:** Have a question or want to find out more? Send a message and we will get back to you.

---

## Database

### Table: `early_access_subscribers`

| Column | Type | Notes |
|---|---|---|
| id | bigIncrements | |
| email | string | unique |
| ip_address | string | nullable |
| created_at / updated_at | timestamps | |

### Table: `contact_submissions`

| Column | Type | Notes |
|---|---|---|
| id | bigIncrements | |
| name | string | |
| email | string | |
| message | text | |
| ip_address | string | nullable |
| created_at / updated_at | timestamps | |

---

## Models

- `EarlyAccessSubscriber` — fillable: email, ip_address
- `ContactSubmission` — fillable: name, email, message, ip_address

---

## Routes

```php
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/subscribe', [SubscribeController::class, 'store'])->name('subscribe');

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
```

---

## Controllers

### HomeController
- `index()` — returns the home view

### AboutController
- `index()` — returns the about view

### ContactController
- `index()` — returns the contact view
- `store()` — validates and saves a ContactSubmission, redirects back with success message

### SubscribeController
- `store()` — validates email, checks for duplicate, saves EarlyAccessSubscriber with ip_address, redirects back with success or duplicate message

---

## Validation rules

### Subscribe
- `email` — required, valid email, max 255, unique in early_access_subscribers table

### Contact
- `name` — required, string, max 255
- `email` — required, valid email, max 255
- `message` — required, string, max 5000

---

## Views

Use a shared layout file (`layouts/app.blade.php`) that includes:
- Google Fonts (Inter 400, 500)
- The nav component
- `@yield('content')`
- The footer component

Create Blade components for:
- `x-nav` — logo and nav links
- `x-footer` — footer bar

Pages:
- `home.blade.php`
- `about.blade.php`
- `contact.blade.php`

Flash messages: use `session('success')` and `session('error')` to display feedback after form submissions. Show these at the top of the relevant section.

---

## CSS

Write all styles in `resources/css/app.css`. Use the brand colour variables defined above. Do not use a CSS framework. Keep it clean and consistent with the brand guide.

Key CSS variables to define:
```css
:root {
  --color-slate: #1E2A38;
  --color-mid-blue: #3D5A73;
  --color-sage: #7AA08A;
  --color-soft-sage: #C8D8CC;
  --color-off-white: #F4F6F4;
}
```

---

## PEST tests — TDD approach

Write tests before implementation. Each section below describes what to test and which file to create.

### 1. Page rendering tests
**File:** `tests/Feature/PageTest.php`

Tests to write:
- Home page returns 200
- About page returns 200
- Contact page returns 200
- Home page contains the text "Stop doing the work AI should be doing for you"
- Home page contains the text "Get the free guide"
- About page contains the text "Hi, I'm Brad"
- About page contains the text "The philosophy"
- Contact page contains the text "Get in touch"

### 2. Subscribe tests
**File:** `tests/Feature/SubscribeTest.php`

Tests to write:
- Valid email submission stores a record and redirects with success message
- Duplicate email submission does not create a second record and returns with an appropriate message
- Invalid email (not a valid email format) returns a validation error
- Empty email returns a validation error
- Submission stores the ip_address on the record

### 3. Contact form tests
**File:** `tests/Feature/ContactTest.php`

Tests to write:
- Valid submission stores a ContactSubmission record and redirects with success message
- Missing name returns a validation error
- Missing email returns a validation error
- Invalid email format returns a validation error
- Missing message returns a validation error
- Message over 5000 characters returns a validation error
- Submission stores name, email, and message correctly on the record
- Submission stores the ip_address on the record

### 4. Model tests
**File:** `tests/Unit/EarlyAccessSubscriberTest.php`

Tests to write:
- Model has expected fillable attributes (email, ip_address)
- Model uses the correct table name

**File:** `tests/Unit/ContactSubmissionTest.php`

Tests to write:
- Model has expected fillable attributes (name, email, message, ip_address)
- Model uses the correct table name

---

## Build order

Follow this sequence:

1. Run `php artisan make:migration create_early_access_subscribers_table`
2. Run `php artisan make:migration create_contact_submissions_table`
3. Write migrations using the schema above
4. Run `php artisan migrate`
5. Create models: `EarlyAccessSubscriber`, `ContactSubmission`
6. Write unit tests for models — confirm they fail
7. Implement models to pass unit tests
8. Create controllers: `HomeController`, `AboutController`, `ContactController`, `SubscribeController`
9. Define routes
10. Write feature tests for pages — confirm they fail
11. Create layout, nav component, footer component
12. Create views with copy from this document
13. Write feature tests for subscribe — confirm they fail
14. Implement `SubscribeController@store`
15. Write feature tests for contact — confirm they fail
16. Implement `ContactController@store`
17. Write CSS in `resources/css/app.css`
18. Run full test suite — all tests should pass

---

## Notes

- Use `RefreshDatabase` trait in all feature and unit tests that interact with the database.
- Store ip_address using `$request->ip()`.
- On duplicate email in subscribe, redirect back with `error` session message: "That email is already on the list."
- On successful subscribe, redirect back with `success` session message: "You are on the list. We will be in touch."
- On successful contact submission, redirect back with `success` session message: "Your message has been sent. We will get back to you shortly."
- Photo on About page: use a circular div placeholder with initials "B" until a real photo is added. Add a comment in the Blade file marking where to swap in an `<img>` tag.
- Do not add any JavaScript beyond what is needed for basic form behaviour. The site should work without JS.
