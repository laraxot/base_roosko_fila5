# domain-03

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-funzionalita-parte-c.md`

---
title: "Gdpr · Funzionalita parte c"
type: reference
qmd: "Gdpr Funzionalita parte c indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Funzionalita parte c

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [register page typography](#register-page-typography-a83c5b523f) · `register-page-typography.md`
- [register page wcag](#register-page-wcag-8f3fa73681) · `register-page-wcag.md`
- [repo](#repo-3efbeeee5b) · `repo.md`
- [rules index](#rules-index-f0aca9f681) · `rules-index.md`
- [Module Schema](#schema-f52e28bb16) · `schema.md`
- [second brain](#second-brain-b687e71ed3) · `second-brain.md`
- [strategy](#strategy-1c10ef2578) · `strategy.md`
- [structure](#structure-762facfb81) · `structure.md`
- [Sostenibilità — responsabilità Gdpr](#sustainability-and-funding-df458da2ac) · `sustainability-and-funding.md`
- [task consolidare documentazione](#task-consolidare-documentazione-1646e9da81) · `task-consolidare-documentazione.md`
- [task export dati utente](#task-export-dati-utente-715bd0da31) · `task-export-dati-utente.md`
- [terms conditions 1](#terms-conditions-collegamenti-versioni-5dd7281e3a) · `terms-conditions-collegamenti-versioni.md`
- [Condizioni d'uso](#terms-conditions-b5d5a1ce19) · `terms-conditions.md`
- [translations](#translations-103e91a802) · `translations.md`
- [user interface](#user-interface-b674bf1314) · `user-interface.md`
- [user registration integration](#user-registration-integration-4d40dbccc0) · `user-registration-integration.md`
- [user research](#user-research-5e269cacf7) · `user-research.md`

<a id="register-page-typography-a83c5b523f"></a>

## register page typography

Fonte `register-page-typography.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page typography"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page typography"
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page Typography System

## Overview
Typography system for the registration page optimized for readability, accessibility, and mobile-first experience.

## Font Family

### Primary Font
```css
/* Inter - Modern sans-serif */
font-family: 'Inter', system-ui, -apple-system, sans-serif;

/* Fallback stack */
system-ui → -apple-system → BlinkMacSystemFont → 'Segoe UI' → Roboto → sans-serif
```

### Font Loading
```html
<!-- Preload Inter font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
```

### Font Weights
```css
--font-weight-normal: 400;
--font-weight-medium: 500;
--font-weight-semibold: 600;
--font-weight-bold: 700;
--font-weight-extrabold: 800;
```

## Typography Scale

### Font Size Scale (Responsive)
| Scale | Mobile | Tablet | Desktop | Use Case |
|-------|--------|--------|---------|----------|
| text-xs | 12px | 13px | 14px | Captions, metadata |
| text-sm | 14px | 15px | 16px | Body text |
| text-base | 16px | 17px | 18px | Standard text |
| text-lg | 18px | 20px | 22px | Subheadings |
| text-xl | 20px | 24px | 30px | Section titles |
| text-2xl | 24px | 28px | 36px | Page headings |
| text-3xl | 30px | 36px | 45px | Hero titles |

### Line Height Scale
```css
--leading-tight: 1.25;    /* Headings */
--leading-snug: 1.375;   /* Subheadings */
--leading-normal: 1.5;   /* Body text */
--leading-relaxed: 1.625; /* Long-form text */
--leading-loose: 2;      /* Loose text */
```

## Typography Hierarchy

### H1 - Page Title
```css
.h1 {
  font-size: text-xl md:text-2xl lg:text-3xl;
  font-weight: font-extrabold;
  line-height: leading-tight;
  color: text-white;
  letter-spacing: -0.025em;
}
```

### H2 - Section Heading
```css
.h2 {
  font-size: text-lg md:text-xl lg:text-2xl;
  font-weight: font-bold;
  line-height: leading-tight;
  color: text-white;
  letter-spacing: -0.025em;
}
```

### H3 - Subheading
```css
.h3 {
  font-size: text-base md:text-lg lg:text-xl;
  font-weight: font-semibold;
  line-height: leading-tight;
  color: text-white;
}
```

### Body Text
```css
.body {
  font-size: text-sm md:text-base lg:text-lg;
  font-weight: font-normal;
  line-height: leading-relaxed;
  color: text-slate-300;
}
```

### Caption
```css
.caption {
  font-size: text-xs md:text-sm lg:text-base;
  font-weight: font-normal;
  line-height: leading-relaxed;
  color: text-slate-500;
}
```

## Letter Spacing

### Spacing Scale
```css
--tracking-tighter: -0.05em;  /* Display text */
--tracking-tight: -0.025em;   /* Headings */
--tracking-normal: 0em;       /* Body text */
--tracking-wide: 0.025em;     /* Uppercase text */
--tracking-wider: 0.05em;     /* Labels */
--tracking-widest: 0.1em;     /* Navigation */
```

### Use Cases
```css
/* Uppercase labels */
.uppercase-label {
  text-transform: uppercase;
  letter-spacing: tracking-wider;
  font-weight: font-semibold;
}

/* Form labels */
.form-label {
  letter-spacing: tracking-normal;
  font-weight: font-medium;
}
```

## Responsive Typography

### Mobile-First Approach
```css
/* Base styles (mobile) */
.title {
  font-size: 20px;
  line-height: 1.25;
}

/* Tablet (768px+) */
@media (min-width: 768px) {
  .title {
    font-size: 24px;
    line-height: 1.25;
  }
}

/* Desktop (1024px+) */
@media (min-width: 1024px) {
  .title {
    font-size: 30px;
    line-height: 1.25;
  }
}
```

### Fluid Typography (Optional)
```css
/* Fluid font sizing between breakpoints */
.fluid-text {
  font-size: clamp(1.25rem, 2.5vw, 1.875rem);
  line-height: clamp(1.5rem, 3vw, 2.25rem);
}
```

## Text Alignment

### Alignment Rules
```css
/* Left alignment (default) */
.text-left {
  text-align: left;
}

/* Center alignment */
.text-center {
  text-align: center;
}

/* Right alignment (RTL support) */
.text-right {
  text-align: right;
}

/* Justified text */
.text-justify {
  text-align: justify;
  hyphens: auto;
}
```

### Use Cases
- **Headings**: Center alignment (visual hierarchy)
- **Body text**: Left alignment (readability)
- **Labels**: Left alignment (form fields)
- **Captions**: Left alignment (metadata)

## Text Transform

### Transform Cases
```css
/* Uppercase */
.uppercase {
  text-transform: uppercase;
  letter-spacing: tracking-wider;
}

/* Capitalize */
.capitalize {
  text-transform: capitalize;
}

/* Sentence case */
.sentence {
  text-transform: none;
}
```

### Use Cases
- **Labels**: Uppercase for emphasis
- **Buttons**: Uppercase for consistency
- **Headings**: Sentence case for readability
- **Captions**: Capitalize for titles

## Text Decoration

### Decoration Styles
```css
/* Underline */
.underline {
  text-decoration: underline;
  text-underline-offset: 4px;
}

/* Hover underline */
.hover-underline {
  text-decoration: none;
}

.hover-underline:hover {
  text-decoration: underline;
  text-underline-offset: 4px;
}

/* Line through */
.line-through {
  text-decoration: line-through;
}
```

### Use Cases
- **Links**: Hover underline
- **Deleted text**: Line through
- **Navigation**: Hover underline
- **Form errors**: Red underline

## Text Color Variants

### Color Palette
```css
/* Primary text */
.text-white { color: #ffffff; }
.text-slate-100 { color: #f1f5f9; }
.text-slate-200 { color: #e2e8f0; }

/* Secondary text */
.text-slate-300 { color: #cbd5e1; }
.text-slate-400 { color: #94a3b8; }
.text-slate-500 { color: #64748b; }

/* Muted text */
.text-slate-600 { color: #475569; }
.text-slate-700 { color: #334155; }
```

### Text Gradient
```css
.text-gradient {
  background: linear-gradient(to right, #ef4444, #f97316);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}
```

## Typography Utilities

### Text Overflow
```css
/* Truncate single line */
.truncate {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

/* Truncate multiple lines */
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
```

### Word Break
```css
/* Break long words */
.break-words {
  overflow-wrap: break-word;
  word-wrap: break-word;
}

/* Break all words */
.break-all {
  word-break: break-all;
}

/* Don't break words */
.whitespace-nowrap {
  white-space: nowrap;
}
```

## Accessibility Considerations

### Font Size
- Minimum font size: 14px (text-sm)
- Target font size: 16px (text-base)
- Maximum font size: 32px (text-3xl)

### Line Height
- Minimum line height: 1.25 (leading-tight)
- Target line height: 1.625 (leading-relaxed)
- Spacing between paragraphs: 1.5em

### Color Contrast
- Text on dark background: 7:1 contrast (WCAG AAA)
- Text on light background: 4.5:1 contrast (WCAG AA)

### Screen Reader Support
```html
<!-- Screen reader only text -->
<span class="sr-only">Required field</span>

<!-- Visual only text -->
<span aria-hidden="true">Visual decoration</span>
```

## RTL (Right-to-Left) Support

### RTL Typography
```css
[dir="rtl"] {
  direction: rtl;
  text-align: right;
}

/* Flip logical properties */
[dir="rtl"] .margin-left {
  margin-left: 0;
  margin-right: var(--spacing);
}
```

## Typography Best Practices

### Dos
- ✅ Use relative units (rem, em, %) for font sizes
- ✅ Maintain consistent line heights
- ✅ Use appropriate letter spacing for uppercase text
- ✅ Provide sufficient contrast for readability
- ✅ Test typography across all breakpoints
- ✅ Consider accessibility (color blind, low vision)
- ✅ Support dark mode consistently

### Don'ts
- ❌ Don't use pixel values for responsive fonts
- ❌ Don't use too many font families (max 2-3)
- ❌ Don't use tight letter spacing on lowercase text
- ❌ Don't use font sizes below 14px for body text
- ❌ Don't use color alone to convey meaning
- ❌ Don't justify text on narrow columns
- ❌ Don't use all uppercase for long text blocks

## Typography Testing Checklist

- [ ] Font loads correctly across all browsers
- [ ] Font sizes scale appropriately on all devices
- [ ] Line heights provide good readability
- [ ] Letter spacing is appropriate for each text style
- [ ] Text contrast meets WCAG AA (4.5:1)
- [ ] Text aligns correctly in RTL languages
- [ ] Text wraps correctly on all screen sizes
- [ ] Long text truncates appropriately
- [ ] Focus indicators are visible around text
- [ ] Typography works with screen readers

## References
- [Inter Font](https://rsms.me/inter/)
- [Typography in CSS](https://web.dev/typography/)
- [WCAG 2.1 Visual Presentation](https://www.w3.org/WAI/WCAG21/Understanding/visual-presentation)
- [Responsive Typography](https://www.smashingmagazine.com/2016/05/fluid-typography/)


<a id="register-page-wcag-8f3fa73681"></a>

## register page wcag

Fonte `register-page-wcag.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page wcag"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page wcag"
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page WCAG Compliance

## Overview
WCAG 2.1 compliance for the registration page ensuring accessibility for all users.

## WCAG 2.1 Principles

### POUR Principles
- **Perceivable**: Information must be presentable in ways users can perceive
- **Operable**: Interface components must be operable
- **Understandable**: Information and operation must be understandable
- **Robust**: Content must be robust enough to be interpreted by assistive technologies

## Perceivable

### 1.1 Text Alternatives (Level A)

#### Images
```html
<!-- Decorative images -->
<img src="decoration.svg" alt="" aria-hidden="true">

<!-- Informative images -->
<img src="pizza-icon.svg" alt="{{ __('gdpr::register.a11y.pizza_icon') }}">

<!-- Complex images -->
<img src="diagram.svg" alt="{{ __('gdpr::register.a11y.diagram') }}" longdesc="#diagram-desc">
```

#### Icons
```html
<!-- Icon with text -->
<button type="submit">
  <span aria-hidden="true">🍕</span>
  <span>{{ __('gdpr::register.button.submit') }}</span>
</button>

<!-- Standalone icon with aria-label -->
<button type="submit" aria-label="{{ __('gdpr::register.button.submit') }}">
  <span aria-hidden="true">🍕</span>
</button>
```

### 1.2 Time-Based Media (Level A)

#### Captions for Videos
```html
<video controls>
  <source src="intro.mp4" type="video/mp4">
  <track src="captions.vtt" kind="captions" srclang="it" label="Italiano">
  {{ __('gdpr::register.a11y.video_not_supported') }}
</video>
```

### 1.3 Adaptable (Level A)

#### Semantic HTML
```html
<!-- Use semantic elements instead of divs -->
<main role="main">
  <h1>{{ __('gdpr::register.title') }}</h1>
  <section aria-labelledby="form-heading">
    <h2 id="form-heading">{{ __('gdpr::register.sections.registration_form') }}</h2>
    <!-- Form content -->
  </section>
</main>
```

### 1.4 Distinguishable (Level A)

#### Color Contrast (WCAG AA)
```css
/* Minimum contrast ratios */
/* Large text (18px+): 3:1 */
/* Normal text: 4.5:1 */
/* UI components: 3:1 */

/* Good examples */
text-white on bg-slate-900: 12.6:1 (AAA)
text-slate-300 on bg-slate-900: 7.2:1 (AAA)
text-red-400 on bg-slate-900: 5.9:1 (AA)

/* Bad examples */
text-slate-400 on bg-slate-700: 2.8:1 (FAIL)
text-red-300 on bg-slate-800: 3.8:1 (FAIL)
```

#### Focus Indicators (WCAG 2.1 AAA)
```css
/* Clear focus indicators */
:focus-visible {
  outline: 3px solid #ef4444;
  outline-offset: 3px;
  box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.2);
}

/* Ensure focus is visible on all interactive elements */
button:focus-visible,
input:focus-visible,
a:focus-visible {
  outline: 3px solid #ef4444;
  outline-offset: 3px;
}
```

## Operable

### 2.1 Keyboard Accessible (Level A)

#### Keyboard Navigation
```html
<!-- Skip navigation link -->
<a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:bg-white focus:text-black focus:p-4 focus:rounded">
  {{ __('gdpr::register.a11y.skip_content') }}
</a>

<!-- Tab order -->
<input type="text" tabindex="1">
<input type="email" tabindex="2">
<input type="password" tabindex="3">
<button type="submit" tabindex="4">{{ __('gdpr::register.button.submit') }}</button>
```

#### Keyboard Shortcuts
```html
<!-- Document keyboard shortcuts -->
<div role="note" aria-label="{{ __('gdpr::register.a11y.keyboard_shortcuts') }}">
  <p>{{ __('gdpr::register.a11y.shortcuts_desc') }}</p>
  <ul>
    <li><kbd>Tab</kbd>: {{ __('gdpr::register.a11y.next_field') }}</li>
    <li><kbd>Shift + Tab</kbd>: {{ __('gdpr::register.a11y.prev_field') }}</li>
    <li><kbd>Enter</kbd>: {{ __('gdpr::register.a11y.submit') }}</li>
    <li><kbd>Esc</kbd>: {{ __('gdpr::register.a11y.cancel') }}</li>
  </ul>
</div>
```

### 2.2 Enough Time (Level A)

#### No Time Limits
```html
<!-- No automatic timeouts or redirects -->
<!-- If timeouts are necessary, provide warning and extend option -->
<div id="timeout-warning" role="alert" aria-live="polite">
  <p>{{ __('gdpr::register.a11y.timeout_warning') }}</p>
  <button type="button" onclick="extendSession()">
    {{ __('gdpr::register.button.extend_session') }}
  </button>
</div>
```

### 2.3 Seizures and Physical Reactions (Level A)

#### No Flashing Content
```css
/* Limit flashing to 3 times per second */
/* General flash threshold: 3 flashes/second */
/* Red flash threshold: 3 flashes/second */

/* Avoid flashing animations */
.no-flash {
  animation: none;
}

/* Reduced motion support */
@media (prefers-reduced-motion: reduce) {
  *,
  *::before,
  *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
  }
}
```

### 2.4 Navigable (Level A)

#### Breadcrumbs
```html
<nav aria-label="{{ __('gdpr::register.a11y.breadcrumb') }}">
  <ol class="flex items-center space-x-2">
    <li>
      <a href="{{ LaravelLocalization::getLocalizedURL($locale, '/') }}" aria-current="page">
        {{ __('gdpr::register.breadcrumb.home') }}
      </a>
    </li>
    <li aria-hidden="true">/</li>
    <li>
      <span aria-current="page">{{ __('gdpr::register.breadcrumb.register') }}</span>
    </li>
  </ol>
</nav>
```

#### Page Titles
```html
<!-- Unique and descriptive page titles -->
<title>{{ __('gdpr::register.meta.title') }} - <nome progetto></title>
```

## Understandable

### 3.1 Readable (Level A)

#### Language Declaration
```html
<html lang="{{ app()->getLocale() }}" dir="ltr">
```

#### Text Readability
```css
/* Font size: minimum 16px for body text */
body {
  font-size: 16px;
  line-height: 1.625;
}

/* Line height: minimum 1.5 for body text */
p {
  line-height: 1.625;
}

/* Paragraph spacing: minimum 2x font size */
p + p {
  margin-top: 1.5em;
}
```

### 3.2 <nome progetto>able (Level A)

#### Consistent Navigation
```html
<!-- Consistent navigation across pages -->
<nav role="navigation" aria-label="{{ __('gdpr::register.a11y.main_nav') }}">
  <!-- Navigation links -->
</nav>
```

#### Focus Management
```html
<!-- Maintain focus on form errors -->
<div id="error-message" role="alert" aria-live="assertive" tabindex="-1">
  <p>{{ __('gdpr::register.error.generic') }}</p>
</div>

<!-- Focus on first error field -->
<script>
document.getElementById('error-message').focus();
</script>
```

### 3.3 Input Assistance (Level A)

#### Form Labels
```html
<!-- Explicit labels for form fields -->
<label for="email">
  {{ __('gdpr::register.fields.email.label') }}
  <span class="text-red-500" aria-hidden="true">*</span>
</label>
<input
  type="email"
  id="email"
  name="email"
  required
  aria-required="true"
  aria-invalid="false"
  aria-describedby="email-help"
>
<span id="email-help" class="text-sm text-slate-400">
  {{ __('gdpr::register.fields.email.help_text') }}
</span>
```

#### Error Messages
```html
<!-- Visible and accessible error messages -->
<div id="email-error" class="text-red-400" role="alert" aria-live="assertive">
  {{ __('gdpr::register.error.email_invalid') }}
</div>

<!-- Associate error with input -->
<input
  type="email"
  id="email"
  aria-invalid="true"
  aria-describedby="email-error"
>
```

#### Instructions
```html
<!-- Clear instructions for form completion -->
<div class="mb-4" role="note">
  <p>{{ __('gdpr::register.form.instructions') }}</p>
  <ul>
    <li>{{ __('gdpr::register.form.instruction_1') }}</li>
    <li>{{ __('gdpr::register.form.instruction_2') }}</li>
    <li>{{ __('gdpr::register.form.instruction_3') }}</li>
  </ul>
</div>
```

## Robust

### 4.1 Compatible (Level A)

#### Valid HTML
```html
<!-- Use valid HTML5 -->
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ __('gdpr::register.meta.title') }}</title>
</head>
<body>
  <!-- Content -->
</body>
</html>
```

#### ARIA Attributes
```html
<!-- Use ARIA attributes for dynamic content -->
<div
  role="status"
  aria-live="polite"
  aria-atomic="true"
  id="form-status"
>
  <!-- Status messages -->
</div>

<!-- Use aria-expanded for collapsible content -->
<button
  type="button"
  aria-expanded="false"
  aria-controls="faq-content"
>
  {{ __('gdpr::register.faq.title') }}
</button>
<div id="faq-content" hidden>
  <!-- FAQ content -->
</div>
```

## WCAG Level Checklist

### Level A (Must have)
- [ ] Non-text content has alt text
- [ ] Captions for videos
- [ ] Semantic HTML
- [ ] Color contrast minimum 4.5:1
- [ ] Keyboard accessible
- [ ] No time limits
- [ ] No flashing content
- [ ] Navigable with breadcrumbs
- [ ] Page titles
- [ ] Language declaration
- [ ] Readable text
- [ ] Consistent navigation
- [ ] Form labels
- [ ] Error messages
- [ ] Valid HTML

### Level AA (Should have)
- [ ] Color contrast minimum 4.5:1 (3:1 for large text)
- [ ] Resizing content up to 200%
- [ ] Text contrast minimum 3:1 for UI components
- [ ] No keyboard traps
- [ ] Focus indicators (3:1 contrast)
- [ ] Error suggestions
- [ ] Labels or instructions
- [ ] Error prevention

### Level AAA (Nice to have)
- [ ] Color contrast minimum 7:1
- [ ] No background audio
- [ ] Text spacing
- [ ] No cancellation buttons
- [ ] Re-authentication after expiration
- [ ] Help text
- [ ] Error identification and description

## Accessibility Testing

### Automated Testing
```bash
# Lighthouse accessibility audit
npx lighthouse https://127.0.0.1:8000/it/auth/register --view --only-categories=accessibility

# axe DevTools
npm install -g @axe-core/cli
axe https://127.0.0.1:8000/it/auth/register --tags wcag2a,wcag2aa,wcag2.1a,wcag2.1aa
```

### Manual Testing

#### Keyboard Navigation
- [ ] Tab through all interactive elements
- [ ] Shift+Tab to navigate backwards
- [ ] Enter to activate buttons
- [ ] Space to toggle checkboxes
- [ ] Arrow keys for radio buttons
- [ ] Escape to close modals

#### Screen Reader Testing
- [ ] Test with NVDA (Windows)
- [ ] Test with VoiceOver (macOS)
- [ ] Test with TalkBack (Android)
- [ ] Test with JAWS (Windows)
- [ ] Verify all content is announced
- [ ] Verify form fields are properly labeled

#### Color Contrast Testing
- [ ] Use WebAIM Contrast Checker
- [ ] Test with color blindness simulators
- [ ] Test in high contrast mode
- [ ] Test with inverted colors

#### Screen Magnification Testing
- [ ] Test at 200% zoom
- [ ] Test at 400% zoom
- [ ] Verify content is still readable
- [ ] Verify horizontal scrolling is minimal

## Accessibility Resources

### Documentation
- [WCAG 2.1 Guidelines](https://www.w3.org/WAI/WCAG21/quickref/)
- [ARIA Authoring Practices](https://www.w3.org/WAI/ARIA/apg/)
- [WebAIM WCAG Checklist](https://webaim.org/standards/wcag/checklist)

### Testing Tools
- [WAVE Web Accessibility Evaluator](https://wave.webaim.org/)
- [axe DevTools](https://www.deque.com/axe/)
- [Lighthouse](https://developers.google.com/web/tools/lighthouse)
- [A11Y Testing Checklist](https://www.a11yproject.com/checklist/)

### Screen Readers
- [NVDA (Windows)](https://www.nvaccess.org/)
- [VoiceOver (macOS)](https://www.apple.com/accessibility/voiceover/)
- [TalkBack (Android)](https://support.google.com/accessibility/android/answer/6283677)
- [JAWS (Windows)](https://www.freedomscientific.com/products/software/jaws/)

## References
- [WCAG 2.1 Guidelines](https://www.w3.org/WAI/WCAG21/quickref/)
- [WebAIM WCAG Checklist](https://webaim.org/standards/wcag/checklist)
- [A11Y Project](https://www.a11yproject.com/)
- [ARIA Authoring Practices](https://www.w3.org/WAI/ARIA/apg/)


<a id="repo-3efbeeee5b"></a>

## repo

Fonte `repo.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "repo"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "repo"
issues: []
discussions: []
status: draft
~~~

</details>

https://github.com/aymanalhattami/filament-page-with-sidebar


<a id="rules-index-f0aca9f681"></a>

## rules index

Fonte `rules-index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "rules index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "rules index"
issues: []
discussions: []
module: theme
topic: rules-index
canonical: ../../../Themes/docs/shared-components/rules-index.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/rules-index.md


<a id="schema-f52e28bb16"></a>

## Module Schema

Fonte `schema.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
updated: 2026-09-26
qmd: "schema"
issues: []
discussions: []
title: "Module Schema"
module: "Gdpr"
created: "2026-04-15T08:28:42Z"
status: draft
~~~

</details>

# Gdpr Module Schema

> **Purpose:** Defines folder rules, frontmatter standards, and workflows for AI agents.

## Module Identity

- **Name:** Gdpr
- **Type:** Laravel Module (Laraxot)
- **Location:** `laravel/Modules/Gdpr/`
- **Docs:** `laravel/Modules/Gdpr/docs/`

## Wiki Rules

### raw/ Rules
- ✅ Immutable — AI reads but never modifies or deletes
- ✅ Drop liberally — articles, code snippets, decisions
- ✅ Subdivide by type: `articles/`, `papers/`, `code-examples/`, `decisions/`

### wiki/ Rules
- ✅ AI-owned — synthesizes raw documents into structured knowledge
- ✅ Every page MUST have YAML frontmatter
- ✅ Link related pages via `related:` in frontmatter
- ✅ Update `index.md` and `log.md` after each operation

### YAML Frontmatter Standard

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison
sources:
  - ../raw/articles/filename.md
related:
  - concepts/related-concept.md
  - entities/related-entity.md
created: 2026-04-15T10:00:00Z
updated: 2026-04-15T14:30:00Z
confidence: high|medium|low
---
```

## Workflows

### Ingest Workflow

1. Human drops file in `raw/`
2. AI reads raw file
3. AI creates/updates wiki pages in `concepts/`, `entities/`, `sources/`
4. AI updates `index.md` with new entries
5. AI appends to `log.md` with timestamp
6. AI commits changes

### Query Workflow

1. AI reads `wiki/index.md` to find relevant pages
2. AI reads linked `wiki/concepts/` and `wiki/entities/` files
3. AI synthesizes answer with file citations
4. If high-value insight, AI suggests filing as `wiki/comparisons/new-page.md`

### Lint Workflow

1. AI scans all wiki pages for broken links
2. AI flags pages with no `related:` links (orphans)
3. AI detects contradictions across pages
4. AI suggests missing concepts based on uningested `raw/` files
5. AI updates `log.md` with lint results

---

**Maintained By:** All AI agents working on Gdpr
**Last Updated:** 2026-04-15T08:28:42Z


<a id="second-brain-b687e71ed3"></a>

## second brain

Fonte `second-brain.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "second brain"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "second brain"
issues: []
discussions: []
module: theme
topic: second-brain
canonical: ../../../Themes/docs/shared-components/second-brain.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/second-brain.md


<a id="strategy-1c10ef2578"></a>

## strategy

Fonte `strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "strategy"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "strategy"
issues: []
discussions: []
status: draft
~~~

</details>

# Product Strategy: Gdpr Module

## 🌍 Market Context
Specialized requirement for Gdpr within the Public Administration sector.

## 💎 Unique Value Proposition
Agnostic, modular, and type-safe implementation of Gdpr logic.


<a id="structure-762facfb81"></a>

## structure

Fonte `structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "structure"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "structure"
issues: []
discussions: []
status: draft
~~~

</details>

# Modulo Gdpr

Data: [DATE] 19:09:55

## Informazioni generali

- **Namespace principale**: Modules\\Gdpr
Modules\\Gdpr\\Database\\Factories
Modules\\Gdpr\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_gdpr_fila5
Marco Sottana
- **Dipendenze**: statikbe/laravel-cookie-consent * repositories type path url ../Xot type path url ../Tenant type path url ../UI scripts post-autoload-dump1 @php artisan vendor:publish --provider='Statikbe\\CookieConsent\\CookieConsentServiceProvider' --tag='cookie-public'
- **Totale file PHP**: 68
- **Totale classi/interfacce**: 43

## Struttura delle directory

```

.git
.git/branches
.git/hooks
.git/info
.git/logs
.git/logs/refs
.git/logs/refs/heads
.git/logs/refs/remotes
.git/logs/refs/remotes/aurmich
.git/objects
.git/objects/01
.git/objects/04
.git/objects/05
.git/objects/06
.git/objects/07
.git/objects/08
.git/objects/09
.git/objects/0b
.git/objects/0c
.git/objects/0d
.git/objects/0e
.git/objects/0f
.git/objects/10
.git/objects/11
.git/objects/12
.git/objects/13
.git/objects/14
.git/objects/15
.git/objects/16
.git/objects/17
.git/objects/18
.git/objects/19
.git/objects/1b
.git/objects/1c
.git/objects/1d
.git/objects/21
.git/objects/23
.git/objects/24
.git/objects/26
.git/objects/27
.git/objects/29
.git/objects/2a
.git/objects/2b
.git/objects/2c
.git/objects/2e
.git/objects/2f
.git/objects/30
.git/objects/32
.git/objects/33
.git/objects/34
.git/objects/35
.git/objects/36
.git/objects/37
.git/objects/38
.git/objects/39
.git/objects/3a
.git/objects/3b
.git/objects/3d
.git/objects/3e
.git/objects/3f
.git/objects/40
.git/objects/41
.git/objects/42
.git/objects/43
.git/objects/45
.git/objects/48
.git/objects/4a
.git/objects/4b
.git/objects/4c
.git/objects/4d
.git/objects/4e
.git/objects/4f
.git/objects/50
.git/objects/51
.git/objects/52
.git/objects/54
.git/objects/55
.git/objects/56
.git/objects/57
.git/objects/59
.git/objects/5a
.git/objects/5d
.git/objects/5e
.git/objects/5f
.git/objects/60
.git/objects/61
.git/objects/66
.git/objects/69
.git/objects/6b
.git/objects/6c
.git/objects/6f
.git/objects/71
.git/objects/72
.git/objects/74
.git/objects/75
.git/objects/76
.git/objects/77
.git/objects/78
.git/objects/7a
.git/objects/7b
.git/objects/7c
.git/objects/7d
.git/objects/7f
.git/objects/80
.git/objects/81
.git/objects/82
.git/objects/84
.git/objects/85
.git/objects/86
.git/objects/87
.git/objects/88
.git/objects/89
.git/objects/8a
.git/objects/8b
.git/objects/8c
.git/objects/8e
.git/objects/8f
.git/objects/91
.git/objects/92
.git/objects/93
.git/objects/96
.git/objects/97
.git/objects/98
.git/objects/9a
.git/objects/9b
.git/objects/9c
.git/objects/9d
.git/objects/9e
.git/objects/a1
.git/objects/a2
.git/objects/a4
.git/objects/a5
.git/objects/a6
.git/objects/a7
.git/objects/a8
.git/objects/a9
.git/objects/ab
.git/objects/ac
.git/objects/ae
.git/objects/b1
.git/objects/b2
.git/objects/b4
.git/objects/b6
.git/objects/b8
.git/objects/b9
.git/objects/bb
.git/objects/bc
.git/objects/bf
.git/objects/c1
.git/objects/c2
.git/objects/c4
.git/objects/c7
.git/objects/c8
.git/objects/c9
.git/objects/cb
.git/objects/cc
.git/objects/cd
.git/objects/d0
.git/objects/d1
.git/objects/d3
.git/objects/d4
.git/objects/d5
.git/objects/d6
.git/objects/d8
.git/objects/d9
.git/objects/da
.git/objects/db
.git/objects/df
.git/objects/e1
.git/objects/e3
.git/objects/e4
.git/objects/e6
.git/objects/e7
.git/objects/e8
.git/objects/e9
.git/objects/ed
.git/objects/ee
.git/objects/ef
.git/objects/f0
.git/objects/f1
.git/objects/f2
.git/objects/f4
.git/objects/f5
.git/objects/f6
.git/objects/f9
.git/objects/fa
.git/objects/fb
.git/objects/fd
.git/objects/fe
.git/objects/info
.git/objects/pack
.git/refs
.git/refs/heads
.git/refs/remotes
.git/refs/remotes/aurmich
.git/refs/tags
.github
.github/ISSUE_TEMPLATE
.github/workflows
.vscode
_docs
app
app/Console
app/Console/Commands
app/Enums
app/Filament
app/Filament/Clusters
app/Filament/Clusters/Profile
app/Filament/Clusters/Profile/Resources
app/Filament/Clusters/Profile/Resources/ConsentResource
app/Filament/Clusters/Profile/Resources/ConsentResource/Pages
app/Filament/Clusters/Profile/Resources/ProfileResource
app/Filament/Clusters/Profile/Resources/ProfileResource/Pages
app/Filament/Forms
app/Filament/Forms/Components
app/Filament/Pages
app/Filament/Resources
app/Filament/Resources/ConsentResource
app/Filament/Resources/ConsentResource/Pages
app/Filament/Resources/EventResource
app/Filament/Resources/EventResource/Pages
app/Filament/Resources/ProfileResource
app/Filament/Resources/ProfileResource/Pages
app/Filament/Resources/TreatmentResource
app/Filament/Resources/TreatmentResource/Pages
app/Http
app/Http/Controllers
app/Http/Livewire
app/Http/Middleware
app/Http/Requests
app/Models
app/Providers
app/Providers/Filament
app/View
app/View/Components
config
database
database/factories
database/migrations
database/seeders
docs
docs/PHPStan
docs/packages
docs/performance
docs/phpstan
docs/roadmap
lang
lang/en
lang/it
resources
resources/assets
resources/assets/js
resources/assets/sass
resources/img
resources/lang
resources/lang/it
resources/svg
resources/svg/navigation
resources/views
resources/views/components
resources/views/filament
resources/views/filament/pages
resources/views/layouts
routes
tests
tests/Feature
tests/Unit
```

## Namespace e autoload

```json
    "autoload": {
        "psr-4": {
            "Modules\\Gdpr\\": "app/",
            "Modules\\Gdpr\\Database\\Factories\\": "database/factories/",
            "Modules\\Gdpr\\Database\\Seeders\\": "database/seeders/"
        }
    },
    "require": {
        "statikbe/laravel-cookie-consent": "*"
    },
    "require-dev": {},
    "repositories": [
        {
            "type": "path",
            "url": "../Xot"
        },
--
        "post-autoload-dump1": [
            "@php artisan vendor:publish --provider='Statikbe\\CookieConsent\\CookieConsentServiceProvider' --tag='cookie-public'"
        ],
        "post-update-cmd": [
            "Illuminate\\Foundation\\ComposerScripts::postUpdate"
        ],
        "analyse": "vendor/bin/phpstan analyse",
        "test": "./vendor/bin/pest --no-coverage",
        "test-coverage": "vendor/bin/pest --coverage-html coverage",
        "format": "vendor/bin/php-cs-fixer fix --allow-risky=yes"
    },
    "config": {
        "sort-packages": true,
        "allow-plugins": {
            "pestphp/pest-plugin": true,
            "dealerdirect/phpcodesniffer-composer-installer": true,
```

## Dipendenze da altri moduli

-       6 Modules\Xot\Filament\Resources\XotBaseResource;
-       4 Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
-       3 Modules\Xot\Traits\Updater;
-       3 Modules\Xot\Database\Migrations\XotBaseMigration;
-       3 Modules\Xot\Contracts\ProfileContract;
-       2 Modules\User\Filament\Resources\BaseProfileResource\Pages\ListProfiles as UserListProfiles;
-       1 Modules\Xot\Providers\XotBaseServiceProvider;
-       1 Modules\Xot\Providers\XotBaseRouteServiceProvider;
-       1 Modules\Xot\Providers\Filament\XotBasePanelProvider;
-       1 Modules\Xot\Actions\Module\GetModulePathByGeneratorAction;

## Collegamenti alla documentazione generale

- [Analisi strutturale complessiva](/docs/phpstan/modules_structure_analysis.md)
- [Report PHPStan](/docs/phpstan/)

## Collegamenti tra versioni di structure.md
* [structure.md](bashscripts/docs/structure.md)
* [structure.md](laravel/modules/gdpr/docs/structure.md)
* [structure.md](laravel/modules/notify/docs/structure.md)
* [structure.md](laravel/modules/xot/docs/structure.md)
* [structure.md](laravel/modules/xot/docs/base/structure.md)
* [structure.md](laravel/modules/xot/docs/config/structure.md)
* [structure.md](laravel/modules/user/docs/structure.md)
* [structure.md](laravel/modules/ui/docs/structure.md)
* [structure.md](laravel/modules/lang/docs/structure.md)
* [structure.md](laravel/modules/job/docs/structure.md)
* [structure.md](laravel/modules/media/docs/structure.md)
* [structure.md](laravel/modules/tenant/docs/structure.md)
* [structure.md](laravel/modules/activity/docs/structure.md)
* [structure.md](laravel/modules/cms/docs/structure.md)
* [structure.md](laravel/modules/cms/docs/themes/structure.md)
* [structure.md](laravel/modules/cms/docs/components/structure.md)


<a id="sustainability-and-funding-df458da2ac"></a>

## Sostenibilità — responsabilità Gdpr

Fonte `sustainability-and-funding.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sostenibilità — responsabilità Gdpr"
type: bmad-reference
status: decision-input
updated: 2026-10-15
tags: [gdpr, sustainability, bmad, privacy]
qmd: "confine gdpr gdpr"
~~~

</details>

<!--
gateguard: supersedes thin pointer of same path; linked from how-to-sustain.md;
user verbatim: "studia come potremmo sostenere il progetto e documenta tutto dentro le cartelle docs dentro i moduli e dentro i temi , fa tutto con bmad + second brain"
-->

# Confine Gdpr

Qualsiasi canale di sostegno che tratti dati (donazione, iscrizione evento,
newsletter «sostieni») passa da privacy by design. Il primo pilota di
recognition partner deve funzionare **senza** cookie advertising, pixel o
profilazione.

## Checklist discovery (pre-GO)

- [ ] Titolare e finalità per CTA monetaria o lead form
- [ ] Base giuridica (contratto, legittimo interesse documentato, o consenso)
- [ ] Minimizzazione: niente tracking sponsor
- [ ] Conservazione e diritti dell’interessato
- [ ] Informativa aggiornata se si raccolgono nuovi dati
- [ ] Divieto ad-tech di terze parti nel chrome civico

## Non responsabilità

Scelta del modello economico, design footer, CMS content, diritti logo.

## SSoT

- [how-to-sustain.md](../../../../bmad-output/footer-sponsorship/how-to-sustain.md)
- [research-report.md](../../../../bmad-output/footer-sponsorship/research-report.md) (sezione privacy/WCAG)
- [inbound-marketing.md](../../../../bmad-output/footer-sponsorship/inbound-marketing.md)

## Dossier sostenibilità (SSoT)

- [project-sustainability](../../../../bmad-output/project-sustainability/README.md)
- Dettaglio ownership: [project-sustainability-privacy.md](domain-04.md#project-sustainability-privacy-fdb0cbb5b2)


<a id="task-consolidare-documentazione-1646e9da81"></a>

## task consolidare documentazione

Fonte `task-consolidare-documentazione.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "task consolidare documentazione"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "task consolidare documentazione"
issues: []
discussions: []
status: draft
~~~

</details>

# Task: Consolidare Documentazione - Gdpr

**Modulo**: Gdpr
**Priorita'**: Bassa
**Completamento**: 30%

---
## Criteri di Completamento

- [ ] Rimossi duplicati da 101 docs
- [ ] README.md aggiornato


<a id="task-export-dati-utente-715bd0da31"></a>

## task export dati utente

Fonte `task-export-dati-utente.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "task export dati utente"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "task export dati utente"
issues: []
discussions: []
status: stale
~~~

</details>

> Nota 2026-10-14 (docs-audit): Segna come fatti (50%) 'Action base per export dati' e 'Integrazione Spatie personal-data-export'; in Modules/Gdpr/app non esiste alcuna Action di export ne' l'uso del pacchetto (verificato 2026-10-14). Vedi DCP-140. Contenuto non riscritto, verificare prima di usarlo.

# Task: Completare Export Dati Utente - Gdpr

**Modulo**: Gdpr
**Priorita'**: Media
**Completamento**: 50%

---
## Funzionalita'

- [x] Action base per export dati
- [x] Integrazione Spatie personal-data-export
- [ ] Inclusione dati da tutti i moduli (User, Activity, Meetup)
- [ ] Formato ZIP con struttura organizzata
- [ ] Email notifica quando export pronto
- [ ] Scadenza download (7 giorni)

## Criteri di Completamento

- [ ] Export include dati da tutti i moduli rilevanti
- [ ] ZIP generato con struttura chiara
- [ ] Notifica email funzionante


<a id="terms-conditions-collegamenti-versioni-5dd7281e3a"></a>

## terms conditions 1

Fonte `terms-conditions-collegamenti-versioni.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "terms conditions 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "terms conditions 1"
issues: []
discussions: []
status: draft
~~~

</details>

https://julienboyer.re/en/posts/how-to-add-terms-and-conditions-checkbox-on-filament-registration-page

https://julienboyer.re/en/posts/how-to-generate-terms-and-conditions-pdf-and-send-it-to-user-after-consent

https://julienboyer.re/plugins/filament-terms-guard/readme

## Collegamenti tra versioni di terms_conditions.md
* [terms_conditions.md](laravel/modules/gdpr/docs/terms_conditions.md)
* [terms_conditions.md](laravel/modules/user/docs/terms_conditions.md)


<a id="terms-conditions-b5d5a1ce19"></a>

## Condizioni d'uso

Fonte `terms-conditions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Condizioni d'uso"
type: note
tags: [documentation, legal, terms, registration]
created: 2026-09-26
updated: 2026-10-14
qmd: "condizioni d'uso termini e condizioni terms.md terms.index legal-document registrazione gate LEG-04"
issues: []
discussions: []
status: draft
related:
  - ./register-widget.md
  - ./stories/dcp-178-registrazione-e-disiscrizione-a-norma.story.md
~~~

</details>

# Condizioni d'uso

La registrazione fa accettare le condizioni d'uso (`terms_accepted`, trattamento `terms_conditions`) e rimanda a `/{lang}/terms`. Il testo e' dell'ente, non del codice.

## Dove vive il testo
- Tenant: `laravel/config/<tenant>/terms.md` e `lang/<lingua>/terms.md` (per FixCity locale `config/local/fixcity`). Oggi contengono il segnaposto di 88 byte «Edit this file to define the terms of service for your application».
- Pagina: JSON `terms.index.json` con un blocco `legal_document` (`document: terms_disclaimer`, `markdown: terms.md`), reso da `pub_theme::components.blocks.legal-document.design-comuni`.
- Se il testo manca o e' incompleto la pagina mostra l'avviso «Testo non ancora completo» (`data-element="legal-incomplete"`) invece di inventare un contenuto.

## Stato
`/it/terms`, `/en/terms`, `/de/terms`, `/es/terms` rispondono 200 con l'avviso: la registrazione fa accettare un testo che non esiste ancora. Il gate `bashscripts/tools/release/go-live-gate.py` lo segnala con `LEG-04` (bloccante). Non c'e' ancora una guardia Pest come per informativa, accessibilita' e note legali.

## Da fornire dall'ente
Titolare, oggetto del servizio, regole di uso e contenuti inviati (cfr. note legali, DCP-162), limiti di responsabilita', legge applicabile e foro, modifiche, contatti. La formula con cui il cittadino accetta (presa visione dell'informativa piu' accettazione delle condizioni, senza consenso al trattamento come base giuridica) e' una decisione del DPO: vedi la story DCP-178.


<a id="translations-103e91a802"></a>

## translations

Fonte `translations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "translations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "translations"
issues: []
discussions: []
status: draft
~~~

</details>

# Traduzioni del Modulo Gdpr

## Collegamenti

- [Modulo Lang](../../lang/docs/module_lang.md) - Documentazione principale sulle traduzioni
- [Regole Generali Traduzioni](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#translations-103e91a802)

## Struttura

```
Modules/Gdpr/
└── lang/
    ├── it/
    │   └── gdpr.php
    └── en/
        └── gdpr.php
```

## Contenuto

Il file `gdpr.php` contiene le traduzioni per:
- Privacy policy
- Cookie policy
- Consensi
- Diritti utente
- Gestione dati
- Esportazione dati
- Cancellazione dati
- Notifiche privacy
- Configurazione GDPR
- Report conformità

## Esempi

```php
return [
    'privacy' => [
        'label' => 'Privacy Policy',
        'tooltip' => 'Visualizza la privacy policy'
    ],
    'cookies' => [
        'label' => 'Cookie Policy',
        'tooltip' => 'Gestisci le preferenze cookie'
    ],
    'consents' => [
        'label' => 'Consensi',
        'tooltip' => 'Gestisci i consensi degli utenti'
    ],
    'rights' => [
        'label' => 'Diritti Utente',
        'tooltip' => 'Gestisci i diritti degli utenti'
    ]
];
```
## Collegamenti tra versioni di translations.md
* [translations.md](laravel/modules/chart/docs/translations.md)
* [translations.md](laravel/modules/reporting/docs/translations.md)
* [translations.md](laravel/modules/gdpr/docs/translations.md)
* [translations.md](laravel/modules/notify/docs/translations.md)
* [translations.md](laravel/modules/xot/docs/roadmap/lang/translations.md)
* [translations.md](laravel/modules/xot/docs/translations.md)
* [translations.md](laravel/modules/dental/docs/translations.md)
* [translations.md](laravel/modules/user/docs/translations.md)
* [translations.md](laravel/modules/ui/docs/translations.md)
* [translations.md](laravel/modules/lang/docs/packages/translations.md)
* [translations.md](laravel/modules/lang/docs/translations.md)
* [translations.md](laravel/modules/job/docs/translations.md)
* [translations.md](laravel/modules/media/docs/translations.md)
* [translations.md](laravel/modules/tenant/docs/translations.md)
* [translations.md](laravel/modules/activity/docs/translations.md)
* [translations.md](laravel/modules/patient/docs/translations.md)
* [translations.md](laravel/modules/cms/docs/translations.md)


<a id="user-interface-b674bf1314"></a>

## user interface

Fonte `user-interface.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "user interface"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "user interface"
issues: []
discussions: []
module: theme
topic: user-interface
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="user-registration-integration-4d40dbccc0"></a>

## user registration integration

Fonte `user-registration-integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "user registration integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "user registration integration"
issues: []
discussions: []
status: stale
~~~

</details>

> Nota 2026-10-14 (docs-audit): Descrive il RegisterWidget di Modules/User che dispatcha UserRegistered e un GdprRegistrationListener registrato in User; nel codice la registrazione e' gestita da Modules/Gdpr/app/Filament/Widgets/Auth/RegisterWidget.php, che chiama direttamente le Actions; nessun codice dispatcha UserRegistered e GdprRegistrationListener non esiste (verificato 2026-10-14). Contenuto non riscritto, verificare prima di usarlo.

# Integrazione con Registrazione Utenti (User Module)

## Panoramica

Il modulo Gdpr è integrato con il modulo User per la gestione completa dei consensi GDPR durante la registrazione utenti. Questa integrazione segue un pattern event-driven che garantisce separation of concerns e compliance GDPR completa.

## Architettura dell'Integrazione

```
┌─────────────────────────────────────────────────────────────┐
│                    REGISTERWIDGET                              │
│             (Modules/User/Filament/Widgets/Auth/)              │
│                                                              │
│  1. Raccoglie dati utente (nome, email, password)              │
│  2. Raccoglie consensi GDPR (checkbox)                       │
│  3. Valida consensi obbligatori                              │
│  4. Crea utente nel database                                  │
│  5. Dispaccia evento UserRegistered                         │
└─────────────────────┬───────────────────────────────────────┘
                      │
                      ▼
┌─────────────────────────────────────────────────────────────┐
│                EVENTO UserRegistered                         │
│            (Modules/User/Events/UserRegistered.php)           │
│                                                              │
│  Properties:                                                   │
│  - public User $user                                          │
│  - public array $formData (inclusi consensi GDPR)           │
│  - public string $ipAddress                                   │
│  - public string $userAgent                                   │
│                                                              │
│  Method:                                                      │
│  - public function getGdprConsents(): array                  │
└─────────────────────┬───────────────────────────────────────┘
                      │
                      ▼
┌─────────────────────────────────────────────────────────────┐
│            EVENT SERVICE PROVIDER                             │
│     (Modules/User/Providers/EventServiceProvider.php)            │
│                                                              │
│  protected $listen = [                                         │
│      UserRegistered::class => [                              │
│          GdprRegistrationListener::class,                   │
│      ],                                                        │
│  ];                                                          │
└─────────────────────┬───────────────────────────────────────┘
                      │
                      ▼
┌─────────────────────────────────────────────────────────────┐
│            GDPRREGISTRATIONLISTENER                          │
│          (Modules/Gdpr/Listeners/GdprRegistrationListener.php) │
│                                                              │
│  public function handle(UserRegistered $event): void         │
│  1. Estrae consensi: $event->getGdprConsents()              │
│  2. Mappa form field names → ConsentType enum values         │
│  3. Per ogni consenso accettato:                              │
│     - $user->giveConsent($consentType, $metadata)           │
│     - Salva record nella tabella 'consents'                  │
│  4. Log dell'operazione                                      │
└─────────────────────┬───────────────────────────────────────┘
                      │
                      ▼
┌──────────────────────────────────────────────┐   ┌─────────────────────────────────────┐
│        USER MODEL (HasGdpr Trait)          │   │      CONSENT MODEL                  │
│  (Modules/User/Models/User.php)              │   │ (Modules/Gdpr/Models/Consent.php)  │
│                                           │   │                                      │
│  use Modules\Gdpr\Models\Traits\HasGdpr;   │   │  id: UUID                           │
│  use HasGdpr;                             │   │  user_id: string (morphMany)      │
│                                           │   │  user_type: string (morphMany)    │
│  // Metodi forniti dal trait:            │   │  type: string (ConsentType)       │
│  // giveConsent()                        │   │  accepted_at: Carbon               │
│  // hasGivenConsent()                     │   │  revoked_at: Carbon?              │
│  // revokeConsent()                      │   │  metadata: JSON                    │
│  // consents()                           │   │  ip_address: string                 │
│  // activeConsents()                    │   │  user_agent: string                │
│                                           │   │  ...                              │
└──────────────────────────────────────────────┘   └─────────────────────────────────┘
```

## Mapping Form Fields → ConsentType

### Tabella di Mapping

Il RegisterWidget usa questi field names nel form:

| Field nel Form | ConsentType Enum | Required | Metodo HasGdpr | Descrizione |
|----------------|------------------|----------|----------------|-------------|
| `privacy_policy_accepted` | `PRIVACY_POLICY` | ✅ Sì | `giveConsent('privacy_policy')` | Accettazione privacy policy |
| `terms_accepted` | `TERMS_AND_CONDITIONS` | ✅ Sì | `giveConsent('terms_and_conditions')` | Accettazione termini e condizioni |
| `data_processing_accepted` | `PERSONALIZATION` | ✅ Sì | `giveConsent('personalization')` | Consenso trattamento dati personali |
| `marketing_consent` | `MARKETING_EMAIL` | ❌ No | `giveConsent('marketing_email')` | Consenso comunicazioni marketing |
| `profiling_consent` | `PROFILING` | ❌ No | `giveConsent('profiling')` | Consenso profilazione |
| `analytics_consent` | `ANALYTICS` | ❌ No | `giveConsent('analytics')` | Consenso analisi |
| `third_party_consent` | `THIRD_PARTY_SHARING` | ❌ No | `giveConsent('third_party_sharing')` | Condivisione con terze parti |

### Mapping nel Listener

```php
// GdprRegistrationListener.php
private const CONSENT_MAPPING = [
    'privacy_policy_accepted' => ConsentType::PRIVACY_POLICY->value,
    'terms_accepted' => ConsentType::TERMS_AND_CONDITIONS->value,
    'data_processing_accepted' => ConsentType::PERSONALIZATION->value,
    'marketing_consent' => ConsentType::MARKETING_EMAIL->value,
    'profiling_consent' => ConsentType::PROFILING->value,
    'analytics_consent' => ConsentType::ANALYTICS->value,
    'third_party_consent' => ConsentType::THIRD_PARTY_SHARING->value,
];
```

## Flusso di Dati Completo

### 1. Utente compila il form di registrazione

```php
// RegisterWidget.php
public function submit(): void
{
    $formData = $this->form->getState();

    // $formData contiene:
    [
        'first_name' => 'Mario',
        'last_name' => 'Rossi',
        'email' => 'mario.rossi@example.com',
        'password' => '********',
        'password_confirmation' => '********',
        'privacy_policy_accepted' => true,
        'terms_accepted' => true,
        'data_processing_accepted' => true,
        'marketing_consent' => false,
        'profiling_consent' => false,
        'analytics_consent' => false,
        'third_party_consent' => false,
    ]

    // Valida consensi obbligatori
    $this->validateGDPRConsent($formData);

    // Crea l'utente
    $user = User::create($validatedData);

    // Dispaccia l'evento
    UserRegistered::dispatch(
        user: $user,
        formData: $formData,
        ipAddress: request()->ip(),
        userAgent: request()->userAgent(),
    );
}
```

### 2. Evento UserRegistered viene dispacciato

```php
// UserRegistered.php
namespace Modules\User\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\User\Models\User;

class UserRegistered
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public User $user,
        public array $formData,
        public string $ipAddress,
        public string $userAgent,
    ) {}

    public function getGdprConsents(): array
    {
        return [
            'privacy_policy_accepted' => (bool) ($this->formData['privacy_policy_accepted'] ?? false),
            'terms_accepted' => (bool) ($this->formData['terms_accepted'] ?? false),
            'data_processing_accepted' => (bool) ($this->formData['data_processing_accepted'] ?? false),
            'marketing_consent' => (bool) ($this->formData['marketing_consent'] ?? false),
            'profiling_consent' => (bool) ($this->formData['profiling_consent'] ?? false),
            'analytics_consent' => (bool) ($this->formData['analytics_consent'] ?? false),
            'third_party_consent' => (bool) ($this->formData['third_party_consent'] ?? false),
        ];
    }
}
```

### 3. GdprRegistrationListener riceve l'evento

```php
// GdprRegistrationListener.php
namespace Modules\Gdpr\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Gdpr\app\Enums\ConsentType;
use Modules\User\Events\UserRegistered;
use Illuminate\Support\Facades\Log;

class GdprRegistrationListener implements ShouldQueue
{
    private const CONSENT_MAPPING = [
        'privacy_policy_accepted' => ConsentType::PRIVACY_POLICY->value,
        'terms_accepted' => ConsentType::TERMS_AND_CONDITIONS->value,
        'data_processing_accepted' => ConsentType::PERSONALIZATION->value,
        'marketing_consent' => ConsentType::MARKETING_EMAIL->value,
        'profiling_consent' => ConsentType::PROFILING->value,
        'analytics_consent' => ConsentType::ANALYTICS->value,
        'third_party_consent' => ConsentType::THIRD_PARTY_SHARING->value,
    ];

    public function handle(UserRegistered $event): void
    {
        $gdprConsents = $event->getGdprConsents();
        $user = $event->user;

        foreach ($gdprConsents as $field => $accepted) {
            if ($accepted && isset(self::CONSENT_MAPPING[$field])) {
                $this->saveConsent($user, self::CONSENT_MAPPING[$field], $event);
            }
        }

        Log::info('GDPR consents saved for user', [
            'user_id' => $user->id,
            'consents' => array_keys(array_filter($gdprConsents)),
        ]);
    }

    private function saveConsent($user, string $consentType, UserRegistered $event): void
    {
        $metadata = [
            'registration_source' => 'register_widget',
            'ip_address' => $event->ipAddress,
            'user_agent' => $event->userAgent,
            'registered_at' => now()->toIso8601String(),
        ];

        $user->giveConsent($consentType, $metadata);
    }
}
```

### 4. Trait HasGdpr salva il consenso nel database

```php
// HasGdpr.php (Modules/Gdpr/Models/Traits/HasGdpr.php)
namespace Modules\Gdpr\Models\Traits;

use Modules\Gdpr\Models\Consent;
use Modules\Gdpr\app\Enums\ConsentType;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasGdpr
{
    public function consents(): MorphMany
    {
        return $this->morphMany(Consent::class, 'user');
    }

    public function activeConsents(): MorphMany
    {
        return $this->consents()->whereNull('revoked_at');
    }

    public function giveConsent(ConsentType|string $type, array $metadata = []): Consent
    {
        $type = $type instanceof ConsentType ? $type->value : $type;

        /** @var Consent $consent */
        $consent = $this->consents()->create([
            'type' => $type,
            'metadata' => $metadata,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'accepted_at' => now(),
        ]);

        $this->clearConsentCache($type);

        return $consent;
    }

    public function hasGivenConsent(ConsentType|string $type): bool
    {
        $type = $type instanceof ConsentType ? $type->value : $type;

        return $this->activeConsents()
            ->where('type', $type)
            ->exists();
    }

    public function revokeConsent(ConsentType|string $type): void
    {
        $type = $type instanceof ConsentType ? $type->value : $type;

        $this->activeConsents()
            ->where('type', $type)
            ->update(['revoked_at' => now()]);

        $this->clearConsentCache($type);
    }

    private function clearConsentCache(string $type): void
    {
        cache()->forget("consents_{$this->id}_{$type}");
    }
}
```

### 5. Record salvato nella tabella `consents`

```sql
INSERT INTO consents (
    id,
    user_id,
    user_type,
    type,
    metadata,
    ip_address,
    user_agent,
    accepted_at,
    revoked_at,
    created_at,
    updated_at
) VALUES (
    '550e8400-e29b-41d4-a716-446655440000',
    '550e8400-e29b-41d4-a716-446655440000',
    'Modules\User\Models\User',
    'privacy_policy',
    '{"registration_source":"register_widget","ip_address":"192.168.1.1","user_agent":"Mozilla/5.0...","registered_at":"[DATE]T10:30:00.000000Z"}',
    '192.168.1.1',
    'Mozilla/5.0...',
    '[DATE] 10:30:00',
    NULL,
    '[DATE] 10:30:00',
    '[DATE] 10:30:00'
);
```

## Configurazione EventServiceProvider

Il modulo User deve registrare il listener per l'evento UserRegistered:

```php
// EventServiceProvider.php
namespace Modules\User\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\Gdpr\Listeners\GdprRegistrationListener;
use Modules\User\Events\UserRegistered;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        UserRegistered::class => [
            GdprRegistrationListener::class,
        ],
    ];

    public function boot(): void
    {
        parent::boot();
    }
}
```

## Verifica dell'Integrazione

### 1. Test Registrazione

```bash
# Registra un nuovo utente con tutti i consensi
curl -X POST http://127.0.0.1:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "first_name": "Mario",
    "last_name": "Rossi",
    "email": "mario.rossi@example.com",
    "password": "SecurePassword123!",
    "password_confirmation": "SecurePassword123!",
    "privacy_policy_accepted": true,
    "terms_accepted": true,
    "data_processing_accepted": true,
    "marketing_consent": false,
    "profiling_consent": false,
    "analytics_consent": false,
    "third_party_consent": false
  }'
```

### 2. Verifica Database

```sql
-- Controlla i consensi salvati
SELECT * FROM consents
WHERE user_id = 'user-uuid'
ORDER BY created_at;

-- Output atteso:
-- id | user_id | user_type | type | accepted_at | revoked_at
-- ... | ... | ... | privacy_policy | [DATE] 10:30:00 | NULL
-- ... | ... | ... | terms_and_conditions | [DATE] 10:30:00 | NULL
-- ... | ... | ... | personalization | [DATE] 10:30:00 | NULL
```

### 3. Verifica nel Codice

```php
// Verifica i consensi nel codice
$user = User::find('user-uuid');

// Verifica consenso specifico
$hasPrivacyConsent = $user->hasGivenConsent(ConsentType::PRIVACY_POLICY); // true
$hasMarketingConsent = $user->hasGivenConsent(ConsentType::MARKETING_EMAIL); // false

// Ottieni tutti i consensi attivi
$allConsents = $user->activeConsents()->pluck('type')->toArray();
// ['privacy_policy', 'terms_and_conditions', 'personalization']

// Ottieni dettagli completi
$consents = $user->consents()->with('user')->get();
foreach ($consents as $consent) {
    echo $consent->type . ': ' . $consent->accepted_at . "\n";
}
```

### 4. Verifica Log

```bash
# Controlla i log per conferma
tail -f storage/logs/laravel.log | grep "GDPR consents saved"

# Output atteso:
# [[DATE] 10:30:00] local.INFO: GDPR consents saved for user {"user_id":"550e8400-e29b-41d4-a716-446655440000","consents":["privacy_policy_accepted","terms_accepted","data_processing_accepted"]}
```

## Vantaggi dell'Integrazione

### 1. Separazione delle Responsabilità
- **Modulo User**: gestisce registrazione, UI, validazione dati
- **Modulo Gdpr**: gestisce consensi, compliance, audit trail

### 2. Architettura Pulita
- **Event-driven**: UserRegistered → GdprRegistrationListener
- **Trait-based**: HasGdpr trait riutilizzabile
- **Queue-ready**: ShouldQueue per processing asincrono

### 3. Estensibilità Facile
- **Aggiungere nuovi consensi**: Aggiungere a ConsentType enum
- **Modificare logica salvataggio**: Modificare solo GdprRegistrationListener
- **Aggiungere nuovi listener**: Aggiungere a EventServiceProvider

### 4. Compliance GDPR Completa
- **Timestamp**: Ogni consenso ha accepted_at e revoked_at
- **Audit trail**: IP address e user agent registrati
- **Metadata flessibile**: Possibilità di aggiungere informazioni
- **Revoca supportata**: Metodo revokeConsent() disponibile

## Prossimi Miglioramenti

### 1. Consenso Email Specifico
```php
// Aggiungere campo nel RegisterWidget
'email_consent' => Checkbox::make('email_consent')
    ->label('Acconsento a ricevere comunicazioni via email')
    ->required(false),

// Aggiungere mapping in GdprRegistrationListener
'email_consent' => ConsentType::EMAIL_COMMUNICATIONS->value,
```

### 2. Dashboard Privacy per Utenti
```php
// Creare endpoint per gestione privacy
Route::middleware(['auth'])->group(function () {
    Route::get('/account/privacy', [PrivacyController::class, 'index']);
    Route::post('/account/privacy/revoke/{type}', [PrivacyController::class, 'revoke']);
    Route::get('/account/privacy/export', [PrivacyController::class, 'export']);
});
```

### 3. Notifiche Privacy
```php
// Aggiungere listener per notifiche
class ConsentRevokedNotificationListener
{
    public function handle(ConsentRevoked $event): void
    {
        $event->user->notify(new ConsentRevokedNotification($event->consentType));
    }
}
```

### 4. Export Dati Personali (Diritto alla Portabilità)
```php
// Creare action per export dati
class ExportUserDataAction
{
    public function execute(User $user): array
    {
        return [
            'personal_data' => [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'created_at' => $user->created_at,
            ],
            'consents' => $user->consents->toArray(),
            'activities' => $user->activities->toArray(),
        ];
    }
}
```

## Testing

### Unit Tests
```php
test('user can give consent', function () {
    $user = User::factory()->create();

    $consent = $user->giveConsent(ConsentType::PRIVACY_POLICY, [
        'source' => 'test',
    ]);

    expect($user->hasGivenConsent(ConsentType::PRIVACY_POLICY))->toBeTrue();
    expect($consent->type)->toBe('privacy_policy');
});

test('user can revoke consent', function () {
    $user = User::factory()->create();
    $user->giveConsent(ConsentType::MARKETING_EMAIL);

    $user->revokeConsent(ConsentType::MARKETING_EMAIL);

    expect($user->hasGivenConsent(ConsentType::MARKETING_EMAIL))->toBeFalse();
});
```

### Feature Tests
```php
test('user registration saves gdpr consents', function () {
    Event::fake();

    $response = $this->post('/register', [
        'first_name' => 'Mario',
        'last_name' => 'Rossi',
        'email' => 'mario.rossi@example.com',
        'password' => 'SecurePassword123!',
        'password_confirmation' => 'SecurePassword123!',
        'privacy_policy_accepted' => true,
        'terms_accepted' => true,
        'data_processing_accepted' => true,
    ]);

    $response->assertRedirect('/dashboard');

    Event::assertDispatched(UserRegistered::class);

    $user = User::where('email', 'mario.rossi@example.com')->first();
    expect($user->hasGivenConsent(ConsentType::PRIVACY_POLICY))->toBeTrue();
});
```

## Collegamenti

### Documentazione Intera
- [README Modulo Gdpr](domain-01.md)
- [Consent Management System](domain-02.md#consents-4dfe1a24ec)
- [GDPR Compliance Guide](./gdpr-compliance.md)
- [Testing Guidelines](domain-05.md#testing-guidelines-5909fc696e)

### Documentazione Moduli Correlati
- [User Module - GDPR Compliance](../../../../User/docs/wiki/reference/raccolta-strumenti.md#gdpr-compliance-complete-c1d62dd8f6)
- [User Module - Events](../../user/docs/events.md)
- [Xot Module - Traits](../../xot/docs/traits.md)

---
**Document Version**: 1.0.0

**Responsible**: GDPR Compliance Team
**Approved by**: Legal Department


<a id="user-research-5e269cacf7"></a>

## user research

Fonte `user-research.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "user research"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "user research"
issues: []
discussions: []
status: draft
~~~

</details>

# User Research: Gdpr Module

## 🔬 Research Goals
Identify user needs for Gdpr functionality.


---

## Fonte: `docs/wiki/reference/raccolta-funzionalita.md`

---
title: "Gdpr · Funzionalita"
type: reference
qmd: "Gdpr Funzionalita indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Funzionalita

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [PRODUCT LAUNCH PLAN](#product-launch-plan-6cdedae209) · `PRODUCT_LAUNCH_PLAN.md`
- [PRODUCT STRATEGY](#product-strategy-a97632f58f) · `PRODUCT_STRATEGY.md`
- [Project Structure — Module Gdpr](#project-structure-0bdeee35a5) · `PROJECT-STRUCTURE.md`
- [REDUNDANCY ANALYSIS](#redundancy-analysis-2c2f4dd79f) · `REDUNDANCY_ANALYSIS.md`
- [USER RESEARCH](#user-research-dd82419ae9) · `USER_RESEARCH.md`
- [cloudflare](#cloudflare-067d5daffd) · `_integration/cloudflare.md`
- [consents](#consents-eb28c38203) · `_integration/consents.md`
- [cookie consent](#cookie-consent-ee10f26822) · `_integration/cookie_consent.md`
- [links](#links-1062bd1ac3) · `_integration/links.md`
- [repo](#repo-96e3d0d151) · `_integration/repo.md`
- [ai methodologies](#ai-methodologies-10cbe47840) · `ai-methodologies.md`
- [algolia docsearch duplicate](#algolia-docsearch-duplicate-2ff223edb9) · `algolia-docsearch-duplicate.md`
- [algolia docsearch](#algolia-docsearch-d3066b2702) · `algolia-docsearch.md`
- [algolia docsearch](#algolia-docsearch-015f8ca3b4) · `algolia_docsearch.md`
- [analysis](#analysis-756b62d41e) · `analysis/analysis.md`
- [cyclomatic complexity report](#cyclomatic-complexity-report-a8f9b3b91f) · `analysis/cyclomatic-complexity-report.md`
- [dry kiss analysis conflict](#dry-kiss-analysis-conflict-9760eb43be) · `analysis/dry-kiss-analysis-conflict.md`
- [dry kiss analysis](#dry-kiss-analysis-0c21a2e743) · `analysis/dry-kiss-analysis.md`
- [duplicate files to remove](#duplicate-files-to-remove-145b83afda) · `analysis/duplicate-files-to-remove.md`
- [duplicate methods analysis](#duplicate-methods-analysis-4392610414) · `analysis/duplicate-methods-analysis.md`
- [analysis](#analysis-431b190096) · `analysis.md`
- [api integration](#api-integration-65a7e64e8a) · `api-integration.md`
- [api](#api-923f2a1adb) · `api.md`
- [best practices](#best-practices-10fe161b5a) · `best_practices.md`
- [Blueprint: registro delle richieste dell'interessato (GDPR artt. 15-22)](#registro-richieste-interessato-0634c1f278) · `blueprints/registro-richieste-interessato.md`

<a id="product-launch-plan-6cdedae209"></a>

## PRODUCT LAUNCH PLAN

Fonte `PRODUCT_LAUNCH_PLAN.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PRODUCT LAUNCH PLAN"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRODUCT LAUNCH PLAN"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr Module - Product Launch Plan

**Module:** Gdpr
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---
## Launch Objectives

1. **Product:** Deploy consent management system
2. **Compliance:** Meet core GDPR requirements
3. **User:** Enable data subject rights
4. **Business:** Reduce compliance risk

---

## Pre-Launch Checklist

### T-8 Weeks
- [ ] Legal requirements documented
- [ ] Data inventory started
- [ ] Privacy policy drafted

### T-6 Weeks
- [ ] Consent system implemented
- [ ] Cookie banner working
- [ ] DSAR workflow created

### T-4 Weeks
- [ ] Legal review complete
- [ ] Staff training conducted
- [ ] Documentation finalized

### T-2 Weeks
- [ ] Go/No-Go decision
- [ ] Support team trained
- [ ] Communication prepared

### T-1 Week
- [ ] Production deployment verified
- [ ] Compliance checks passed

---

## Launch Day Activities

| Time | Activity |
|------|----------|
| 9:00 AM | Enable consent tracking |
| 10:00 AM | Activate cookie banner |
| 2:00 PM | DSAR system live |
| 4:00 PM | Compliance verification |

---

## Post-Launch Activities

### T+1 Week
- [ ] Review consent rates
- [ ] Process initial DSARs
- [ ] Address issues

### T+4 Weeks
- [ ] Month 1 compliance review
- [ ] Legal assessment
- [ ] Optimization planning

---

## Success Criteria

| Metric | Target |
|--------|--------|
| **Consent Capture** | 95%+ users |
| **DSAR Processing** | <30 days |
| **Compliance Score** | 90%+ |
| **Legal Review** | Passed |

---

*Last Updated: March 12, 2026*


<a id="product-strategy-a97632f58f"></a>

## PRODUCT STRATEGY

Fonte `PRODUCT_STRATEGY.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PRODUCT STRATEGY"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRODUCT STRATEGY"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr Module - Product Strategy

**Module:** Gdpr
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---
## Executive Summary

The GDPR module ensures compliance with EU data protection regulations, protecting user privacy while enabling compliant business operations across global markets.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |
|---------|-----|-----|------------|
| **Privacy Compliance** | $20B | $2B | $100M |
| **Consent Management** | $5B | $500M | $25M |
| **Total** | $25B | $2.5B | $125M |

---

## Strategic Pillars

### Pillar 1: Full Compliance
Meet all GDPR requirements.

### Pillar 2: User Empowerment
Make privacy rights easy to exercise.

### Pillar 3: Operational Efficiency
Automate compliance processes.

### Pillar 4: Trust Building
Transparent privacy practices.

---

## Go-to-Market Strategy

### Phase 1: Core Compliance (Q1-Q2 2026)
- Consent management
- Basic data rights
- Privacy documentation

### Phase 2: Advanced Features (Q3-Q4 2026)
- Automated compliance
- Privacy dashboard
- Audit readiness

---

## Financial Projections

| Year | Compliance Value | Risk Reduction | Total |
|------|------------------|----------------|-------|
| 2026 | $500K | $2M | $2.5M |
| 2027 | $1M | $5M | $6M |
| 2028 | $2M | $10M | $12M |

---

## Risks and Mitigation

| Risk | Probability | Impact | Mitigation |
|------|-------------|--------|------------|
| **Regulatory changes** | Medium | High | Monitor, adapt quickly |
| **Non-compliance** | Low | Critical | Regular audits, legal review |
| **User complaints** | Medium | Medium | Responsive processes |

---

## Success Criteria

| Metric | 12-Month Target |
|--------|-----------------|
| **Compliance Score** | 100% |
| **DSAR Fulfillment** | <7 days |
| **Consent Coverage** | 100% |
| **Audit Results** | No findings |

---

*Last Updated: March 12, 2026*


<a id="project-structure-0bdeee35a5"></a>

## Project Structure — Module Gdpr

Fonte `PROJECT-STRUCTURE.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "PROJECT STRUCTURE"
issues: []
discussions: []
title: "Project Structure — Module Gdpr"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [structure, architecture, module]
status: draft
~~~

</details>

# Project Structure — Module **Gdpr**

## Directory Structure

```
./laravel/Modules/Gdpr/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-INDEX.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── INDEX.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali
│   │   ├── INDEX.md
│   │   └── *.md
│   ├── memories/                 # Memorie progettuali
│   │   ├── INDEX.md
│   │   └── *.md
│   ├── decisions/                # Architecture decision records
│   └── troubleshooting/          # Bug fixes, error resolutions
├── ON-DEMAND-PATTERN.md          # 🌟 QUESTO FILE — Pattern on-demand
├── QMD-SETUP.md                  # Configurazione QMD
├── PERFORMANCE-OPTIMIZATION.md    # Metriche e best practice
├── ARCHITECTURE.md               # (opzionale) Architettura modulo
└── README.md                     # (opzionale) Overview modulo
```

## File Chiave

| File | Purpose |
|------|---------|
|  | Catalogo di tutto il sapere del modulo |
|  | Storico attività (ingest/query/lint) |
|  | Regole + trigger map locale |
|  | Concetti specifici del modulo |
|  | **Leggi prima** — pattern da seguire |

## Convenzioni

### Naming

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

### Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: []  # Solo per raw sources
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - ../concepts/related.md
---
```

### Link Rules

- **Interno modulo**: `[[concepts/page]]` o `[link](./concepts/page.md)`
- **Modulo altro**: `[[../../OtherModule/docs/wiki/concepts/page]]`
- **Project wiki**: `[Global rule](../../docs/wiki/rules/rule.md)`

## Workflow con On-Demand Pattern

```mermaid
graph TD
    A[Task Received] --> B{Has trigger?}
    B -->|Yes| C[Read trigger_map]
    C --> D[Load specific file]
    B -->|No| E[qmd search]
    E --> D
    D --> F[Apply knowledge]
    F --> G[Update wiki/log]
```

## Riferimenti Globali

- [Project Wiki Root](../../docs/wiki/)
- [Global Rules](../rules)
- [Global Skills](../skills)
- [Global Commands](../commands)
- [Global Memories](../memories)

## Setup Initiale (per nuovi moduli)

```bash
# 1. Crea struttura wiki
mkdir -p docs/wiki/{rules,skills,commands,memories,concepts,entities,decisions,troubleshooting}

# 2. Crea INDEX files
cp docs/wiki/rules/INDEX.md docs/wiki/rules/
cp docs/wiki/skills/INDEX.md docs/wiki/skills/
# ... etc

# 3. Aggiungi a QMD collection (opzionale, già incluso global)
# Il .qmd/index.yml include automaticamente docs/**/wiki/

# 4. Committa
git add docs/
git commit -m "docs: add wiki structure for Gdpr"
```

---
*Pattern: On-Demand | Source: docs/wiki/*


<a id="redundancy-analysis-2c2f4dd79f"></a>

## REDUNDANCY ANALYSIS

Fonte `REDUNDANCY_ANALYSIS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "REDUNDANCY ANALYSIS"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "REDUNDANCY ANALYSIS"
issues: []
discussions: []
module: theme
topic: REDUNDANCY_ANALYSIS
canonical: ../../../Themes/docs/shared-components/REDUNDANCY_ANALYSIS.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/REDUNDANCY_ANALYSIS.md


<a id="user-research-dd82419ae9"></a>

## USER RESEARCH

Fonte `USER_RESEARCH.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "USER RESEARCH"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "USER RESEARCH"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr Module - User Research

**Module:** Gdpr
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---
## Research Goals

1. Understand privacy concerns
2. Validate consent UX
3. Assess data rights awareness
4. Determine trust factors

---

## Research Questions

| ID | Question | Priority |
|----|----------|----------|
| RQ1 | What are user privacy concerns? | P0 |
| RQ2 | How do users prefer to manage consent? | P0 |
| RQ3 | Are users aware of data rights? | P1 |
| RQ4 | What builds privacy trust? | P1 |

---

## Methodology

- **Surveys:** 500+ users on privacy attitudes
- **Interviews:** 20 users on consent experience
- **Usability Testing:** DSAR flow testing
- **Analytics:** Consent rate analysis

---

## Participant Profiles

### Privacy-Conscious User
- **Characteristics:** Careful about data sharing
- **Behavior:** Reads policies, selective consent
- **Needs:** Control, transparency

### Pragmatic User
- **Characteristics:** Balances convenience and privacy
- **Behavior:** Accepts most consents
- **Needs:** Simple choices, clear info

### Rights-Active User
- **Characteristics:** Exercises data rights
- **Behavior:** Makes DSARs, deletion requests
- **Needs:** Easy processes, quick response

---

## Key Findings

### Finding 1: Transparency Builds Trust
Clear explanations increase consent rates.

### Finding 2: Control Important
Users want to modify consent choices.

### Finding 3: Complexity Deters
Long policies reduce engagement.

### Finding 4: Rights Awareness Growing
More users know about data rights.

---

## Recommendations

### Immediate
- Simplify consent language
- Add granular consent options
- Create privacy dashboard

### Long-Term
- Build consent analytics
- Implement privacy notifications
- Develop trust indicators

---

*Last Updated: March 12, 2026*


<a id="cloudflare-067d5daffd"></a>

## cloudflare

Fonte `_integration/cloudflare.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cloudflare"
type: note
status: draft
updated: 2026-10-18
tags: [docs, gdpr, _integration]
qmd: "cloudflare gdpr"
~~~

</details>




<a id="consents-eb28c38203"></a>

## consents

Fonte `_integration/consents.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "consents"
type: note
status: draft
updated: 2026-10-18
tags: [docs, gdpr, _integration]
qmd: "consents gdpr"
~~~

</details>




<a id="cookie-consent-ee10f26822"></a>

## cookie consent

Fonte `_integration/cookie_consent.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cookie consent"
type: note
status: draft
updated: 2026-10-18
tags: [docs, gdpr, _integration]
qmd: "cookie consent gdpr"
~~~

</details>




<a id="links-1062bd1ac3"></a>

## links

Fonte `_integration/links.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "links"
type: note
status: draft
updated: 2026-10-18
tags: [docs, gdpr, _integration]
qmd: "links gdpr"
~~~

</details>




<a id="repo-96e3d0d151"></a>

## repo

Fonte `_integration/repo.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "repo"
type: note
status: draft
updated: 2026-10-18
tags: [docs, gdpr, _integration]
qmd: "repo gdpr"
~~~

</details>




<a id="ai-methodologies-10cbe47840"></a>

## ai methodologies

Fonte `ai-methodologies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ai methodologies"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ai methodologies"
issues: []
discussions: []
module: theme
topic: ai-methodologies
canonical: ../../../Themes/docs/shared-components/ai-methodologies.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/ai-methodologies.md


<a id="algolia-docsearch-duplicate-2ff223edb9"></a>

## algolia docsearch duplicate

Fonte `algolia-docsearch-duplicate.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "algolia docsearch duplicate"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "algolia docsearch duplicate"
issues: []
discussions: []
module: theme
topic: algolia-docsearch-duplicate
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="algolia-docsearch-d3066b2702"></a>

## algolia docsearch

Fonte `algolia-docsearch.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "algolia docsearch"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "algolia docsearch"
issues: []
discussions: []
status: draft
~~~

</details>




<a id="algolia-docsearch-015f8ca3b4"></a>

## algolia docsearch

Fonte `algolia_docsearch.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "algolia docsearch"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "algolia docsearch"
issues: []
discussions: []
module: theme
topic: algolia_docsearch
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: superseded
superseded_by: lang_link.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="analysis-756b62d41e"></a>

## analysis

Fonte `analysis/analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "analysis"
issues: []
discussions: []
status: superseded
superseded_by: ../analysis.md
~~~

</details>

# Gdpr Module Analysis

## Overview
The Gdpr module provides specialized functionality within the Laravel application.

## Directory Structure
```
Modules/Gdpr/
├── app/
│   ├── Models/
│   ├── Http/
│   └── Providers/
├── config/
├── database/
├── resources/
└── routes/
```

## Key Components

### Models
- Must extend BaseModel from the module's namespace
- Follow Laravel Model Array Properties Rules
- PHPStan Level 7 compliance required

### Features
1. Core Gdpr Management
2. Integration with Related Modules
3. Data Processing and Validation

## Dependencies
- Laravel Framework
- Xot Module: Core functionality
- User Module: Authentication and authorization

## Integration Points
- Xot Module: Base functionality and core services
- User Module: User management and permissions
- Activity Module: Action logging
- Media Module: File handling (if applicable)

## Security Considerations
- Access control via policies
- Input validation and sanitization
- CSRF protection
- XSS prevention
- SQL injection prevention

## Performance Considerations
- Database query optimization
- Eager loading relationships
- Caching implementation
- Resource optimization

## Testing Strategy
- Unit tests for models and services
- Feature tests for controllers
- Integration tests with dependent modules
- Security testing
- Performance testing


<a id="cyclomatic-complexity-report-a8f9b3b91f"></a>

## cyclomatic complexity report

Fonte `analysis/cyclomatic-complexity-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cyclomatic complexity report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cyclomatic complexity report"
issues: []
discussions: []
status: superseded
superseded_by: ../cyclomatic-complexity-report.md
~~~

</details>

# Cyclomatic Complexity Report - Module: Gdpr

**Analyzer:** Super Mucca 🐮

---
## 📊 Summary Statistics

| Metric | Value |
|--------|-------|
| Total PHP Files | 98 |
| Total Lines of Code | 4886 |
| Total Classes/Traits/Interfaces | 67 |
| Total Methods | 143 |
| High Complexity Methods (>10) | 0 |

---

## 🎯 Cyclomatic Complexity Overview

### What is Cyclomatic Complexity?

La complessità ciclomatica è una metrica del software che misura la complessità di un programma.
Viene calcolata contando il numero di percorsi di esecuzione indipendenti attraverso il codice sorgente.

### Interpretation Guidelines

| Complexity | Risk Level | Recommendation |
|------------|------------|----------------|
| 1-10 | ✅ Low | Simple method, low risk |
| 11-20 | ⚠️ Moderate | Consider refactoring |
| 21-50 | 🔴 High | Should refactor |
| >50 | 💀 Very High | Must refactor immediately |

---

## ✅ Excellent!

No methods with high complexity found. All methods have complexity ≤ 10.

---

## 📈 Complexity Distribution

| Risk Level | Count | Percentage |
|------------|-------|------------|
| ✅ Low (1-10) | 122 | 100.0% |
| ⚠️ Moderate (11-20) | 0 | 0.0% |
| 🔴 High (21-50) | 0 | 0.0% |
| 💀 Very High (>50) | 0 | 0.0% |

---

## 📐 Statistical Analysis

| Metric | Value |
|--------|-------|
| Average Complexity | 1.11 |
| Median Complexity | 1 |
| Maximum Complexity | 5 |

---

## 💡 Recommendations

✅ **Great job!** This module has excellent code quality with no high-complexity methods.

Continue following best practices:
- Keep methods focused on a single responsibility
- Extract complex logic into separate methods
- Use early returns to reduce nesting

---

## 📚 References

- [Cyclomatic Complexity - Wikipedia](https://en.wikipedia.org/wiki/Cyclomatic_complexity)
- [Refactoring Guru - Code Smells](https://refactoring.guru/refactoring/smells)
- [Martin Fowler - Refactoring](https://refactoring.com/)

---

*Report generated by Super Mucca Analyzer 🐮*


<a id="dry-kiss-analysis-conflict-9760eb43be"></a>

## dry kiss analysis conflict

Fonte `analysis/dry-kiss-analysis-conflict.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "dry kiss analysis conflict"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dry kiss analysis conflict"
issues: []
discussions: []
status: superseded
superseded_by: ../dry-kiss-analysis-conflict.md
~~~

</details>

# 🐄✨ DRY & KISS Analysis - Modulo Gdpr

**Data Analisi:** [DATE]
**Status:** ✅ REFACTORING COMPLETATO (Parziale)

---
## 📊 Struttura Modulo

| Categoria | Quantità | Note |
|-----------|----------|------|
| **Models** | 13 | Base models refactorati |
| **Resources** | 4 | - |
| **Docs** | 78+ | In aggiornamento |

---

## 🎯 VALUTAZIONE COMPLESSIVA

| Principio | Score | Stato |
|-----------|-------|-------|
| **DRY** | 9/10 | 🟢 Ottimo (dopo refactoring) |
| **KISS** | 9/10 | 🟢 Ottimo |
| **SOLID** | 8/10 | 🟢 Buono |
| **Laraxot** | 10/10 | 🟢 Compliant |

---

## ✅ AZIONI COMPLETATE ([DATE])

### 1. Refactoring Base Models
I seguenti file sono stati refactorati per estendere le classi base di `Modules\Xot` e rimuovere codice duplicato (~150 LOC rimosse):

*   `Modules/Gdpr/app/Models/BaseMorphPivot.php`:
    *   Estende `Modules\Xot\Models\XotBaseMorphPivot`
    *   Rimosso duplicati (traits, properties)
    *   Impostato `$connection = 'gdpr'`

*   `Modules/Gdpr/app/Models/BasePivot.php`:
    *   Estende `Modules\Xot\Models\XotBasePivot`
    *   Rimosso duplicati
    *   Impostato `$connection = 'gdpr'`

*   `Modules/Gdpr/app/Models/BaseModel.php`:
    *   Impostato `$connection = 'gdpr'` (era 'user')

---

## ⚠️ PROSSIMI PASSI

1.  **Verifica Risorse**: Controllare che le Resources estendano `XotBaseResource` e non abbiano `getTableColumns`.
2.  **Verifica Pagine**: Controllare che le Pages estendano `XotBasePage` e non abbiano proprietà di navigazione.
3.  **Docs Cleanup**: Consolidare la documentazione esistente.

---

## 📋 CHECKLIST

- [x] BaseMorphPivot refactoring
- [x] BasePivot refactoring
- [x] BaseModel connection fix
- [ ] Resources audit
- [ ] Pages audit


<a id="dry-kiss-analysis-0c21a2e743"></a>

## dry kiss analysis

Fonte `analysis/dry-kiss-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "dry kiss analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dry kiss analysis"
issues: []
discussions: []
status: superseded
superseded_by: ../dry-kiss-analysis.md
~~~

</details>

# DRY & KISS Analysis - Modulo Gdpr

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 94%
**KISS Score:** ✅ 90%

## ✅ Stato Attuale

### BaseModel
```php
abstract class BaseModel extends \Modules\Xot\Models\XotBaseModel
{
    protected $connection = 'user';  // Condivide DB con User

    protected function casts(): array {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime',
        ]);
    }
}
```

**Righe:** 13
**DRY Level:** ✅ 94%
**Nota:** Usa connection 'user' (condiviso)

## 🎯 Raccomandazioni
- ✅ Connection 'user': Corretto (dati GDPR con utenti)
- ⏸️ verified_at: Valutare se necessario
- 🔄 ServiceProvider: Auto-detect nome

---
[DRY/KISS Global](../../docs/DRY_KISS_ANALYSIS_2025-10-15.md)


<a id="duplicate-files-to-remove-145b83afda"></a>

## duplicate files to remove

Fonte `analysis/duplicate-files-to-remove.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "duplicate files to remove"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "duplicate files to remove"
issues: []
discussions: []
status: superseded
superseded_by: ../duplicate-files-to-remove.md
~~~

</details>

# File Duplicati da Eliminare - Modulo Gdpr

## 🗑️ File da Eliminare (Case Sensitivity)

```bash
# Elimina file lowercase (duplicati)
rm Modules/Gdpr/tests/Feature/conflictresolutiontest.php
```

## ✅ File da Mantenere

```bash
# Mantieni file UpperCamelCase (corretto PSR-4)
Modules/Gdpr/tests/Feature/ConflictResolutionTest.php
```

## 📜 Regola

**File PHP con classi DEVONO usare UpperCamelCase (PascalCase) identico al nome della classe (PSR-4).**

Vedi documentazione completa: [Xot/docs/file-naming-case-sensitivity.md](../../xot/docs/file-naming-case-sensitivity.md)

## ⚠️ Problema

Su Linux (production): due file diversi
Su Windows/macOS (dev): stesso file → **conflitti Git**

## 🔧 Comando Cleanup

### Manuale
```bash
cd laravel
rm Modules/Gdpr/tests/Feature/conflictresolutiontest.php
git add -A
git commit -m "fix: remove lowercase duplicate test file (PSR-4 compliance)"
```

### Automatico (Tutti i Moduli)
```bash
# Script automatico (include anche altri moduli)
bashscripts/fix/cleanup-case-duplicates.sh
```

---
**Riferimenti**:
- [Xot File Naming Rules](../../xot/docs/file-naming-case-sensitivity.md)
- [Bashscripts Location Policy](../../xot/docs/bashscripts-location-policy.md)


<a id="duplicate-methods-analysis-4392610414"></a>

## duplicate methods analysis

Fonte `analysis/duplicate-methods-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "duplicate methods analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "duplicate methods analysis"
issues: []
discussions: []
status: superseded
superseded_by: ../duplicate-methods-analysis.md
~~~

</details>

# Analisi Metodi Duplicati - Modulo Gdpr

**Totale Gruppi di Duplicati**:

## Sommario Esecutivo

Questo documento identifica i metodi duplicati nel modulo **Gdpr** che potrebbero beneficiare di refactoring.

### Statistiche

| Tipo Refactoring | Conteggio |
|------------------|----------:|
| **Trait** | 0 |
| **Base Class** | 0 |
| **Interface** | 1 |
| **Altro** | 0 |

## Dettaglio Metodi Duplicati

### 1. Metodo: `casts`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 33%

**Trovato in  file105 file**:

- `BaseModel::casts` - [Modules/Activity/app/Models/BaseModel.php:56](Modules/Activity/app/Models/BaseModel.php) (Modulo: Activity)
- `Article::casts` - [Modules/Blog/app/Models/Article.php:273](Modules/Blog/app/Models/Article.php) (Modulo: Blog)
- `Banner::casts` - [Modules/Blog/app/Models/Banner.php:196](Modules/Blog/app/Models/Banner.php) (Modulo: Blog)
- `BaseModel::casts` - [Modules/Blog/app/Models/BaseModel.php:65](Modules/Blog/app/Models/BaseModel.php) (Modulo: Blog)
- `BaseMorphPivot::casts` - [Modules/Blog/app/Models/BaseMorphPivot.php:57](Modules/Blog/app/Models/BaseMorphPivot.php) (Modulo: Blog)
- `BasePivot::casts` - [Modules/Blog/app/Models/BasePivot.php:51](Modules/Blog/app/Models/BasePivot.php) (Modulo: Blog)
- `BaseTreeModel::casts` - [Modules/Blog/app/Models/BaseTreeModel.php:55](Modules/Blog/app/Models/BaseTreeModel.php) (Modulo: Blog)
- `Category::casts` - [Modules/Blog/app/Models/Category.php:200](Modules/Blog/app/Models/Category.php) (Modulo: Blog)
- `Menu::casts` - [Modules/Blog/app/Models/Menu.php:148](Modules/Blog/app/Models/Menu.php) (Modulo: Blog)
- `Taggable::casts` - [Modules/Blog/app/Models/Taggable.php:135](Modules/Blog/app/Models/Taggable.php) (Modulo: Blog)
- `Attachment::casts` - [Modules/Cms/app/Models/Attachment.php:144](Modules/Cms/app/Models/Attachment.php) (Modulo: Cms)
- `BaseModel::casts` - [Modules/Cms/app/Models/BaseModel.php:60](Modules/Cms/app/Models/BaseModel.php) (Modulo: Cms)
- `BaseModelLang::casts` - [Modules/Cms/app/Models/BaseModelLang.php:58](Modules/Cms/app/Models/BaseModelLang.php) (Modulo: Cms)
- `BaseMorphPivot::casts` - [Modules/Cms/app/Models/BaseMorphPivot.php:56](Modules/Cms/app/Models/BaseMorphPivot.php) (Modulo: Cms)
- `BasePivot::casts` - [Modules/Cms/app/Models/BasePivot.php:52](Modules/Cms/app/Models/BasePivot.php) (Modulo: Cms)
- `BaseTreeModel::casts` - [Modules/Cms/app/Models/BaseTreeModel.php:163](Modules/Cms/app/Models/BaseTreeModel.php) (Modulo: Cms)
- `Menu::casts` - [Modules/Cms/app/Models/Menu.php:190](Modules/Cms/app/Models/Menu.php) (Modulo: Cms)
- `Page::casts` - [Modules/Cms/app/Models/Page.php:123](Modules/Cms/app/Models/Page.php) (Modulo: Cms)
- `PageContent::casts` - [Modules/Cms/app/Models/PageContent.php:104](Modules/Cms/app/Models/PageContent.php) (Modulo: Cms)
- `Section::casts` - [Modules/Cms/app/Models/Section.php:84](Modules/Cms/app/Models/Section.php) (Modulo: Cms)
- `BaseModel::casts` - [Modules/Comment/app/Models/BaseModel.php:44](Modules/Comment/app/Models/BaseModel.php) (Modulo: Comment)
- `BaseMorphPivot::casts` - [Modules/Comment/app/Models/BaseMorphPivot.php:54](Modules/Comment/app/Models/BaseMorphPivot.php) (Modulo: Comment)
- `BasePivot::casts` - [Modules/Comment/app/Models/BasePivot.php:41](Modules/Comment/app/Models/BasePivot.php) (Modulo: Comment)
- `Activity::casts` - [Modules/Fixcity/app/Models/Activity.php:50](Modules/Fixcity/app/Models/Activity.php) (Modulo: Fixcity)
- `BaseModel::casts` - [Modules/Fixcity/app/Models/BaseModel.php:47](Modules/Fixcity/app/Models/BaseModel.php) (Modulo: Fixcity)
- `BasePivot::casts` - [Modules/Fixcity/app/Models/BasePivot.php:49](Modules/Fixcity/app/Models/BasePivot.php) (Modulo: Fixcity)
- `Category::casts` - [Modules/Fixcity/app/Models/Category.php:117](Modules/Fixcity/app/Models/Category.php) (Modulo: Fixcity)
- `Faq::casts` - [Modules/Fixcity/app/Models/Faq.php:63](Modules/Fixcity/app/Models/Faq.php) (Modulo: Fixcity)
- `FaqCategory::casts` - [Modules/Fixcity/app/Models/FaqCategory.php:67](Modules/Fixcity/app/Models/FaqCategory.php) (Modulo: Fixcity)
- `PushSubscription::casts` - [Modules/Fixcity/app/Models/PushSubscription.php:58](Modules/Fixcity/app/Models/PushSubscription.php) (Modulo: Fixcity)
- `Ticket::casts` - [Modules/Fixcity/app/Models/Ticket.php:188](Modules/Fixcity/app/Models/Ticket.php) (Modulo: Fixcity)
- `TicketCategory::casts` - [Modules/Fixcity/app/Models/TicketCategory.php:51](Modules/Fixcity/app/Models/TicketCategory.php) (Modulo: Fixcity)
- `BaseModel::casts` - [Modules/Gdpr/app/Models/BaseModel.php:58](Modules/Gdpr/app/Models/BaseModel.php)
- `BaseMorphPivot::casts` - [Modules/Gdpr/app/Models/BaseMorphPivot.php:67](Modules/Gdpr/app/Models/BaseMorphPivot.php)
- `BasePivot::casts` - [Modules/Gdpr/app/Models/BasePivot.php:47](Modules/Gdpr/app/Models/BasePivot.php)
- `Address::casts` - [Modules/Geo/app/Models/Address.php:190](Modules/Geo/app/Models/Address.php) (Modulo: Geo)
- `BaseModel::casts` - [Modules/Geo/app/Models/BaseModel.php:59](Modules/Geo/app/Models/BaseModel.php) (Modulo: Geo)
- `BaseMorphPivot::casts` - [Modules/Geo/app/Models/BaseMorphPivot.php:59](Modules/Geo/app/Models/BaseMorphPivot.php) (Modulo: Geo)
- `BasePivot::casts` - [Modules/Geo/app/Models/BasePivot.php:45](Modules/Geo/app/Models/BasePivot.php) (Modulo: Geo)
- `Comune::casts` - [Modules/Geo/app/Models/Comune.php:131](Modules/Geo/app/Models/Comune.php) (Modulo: Geo)
- `Locality::casts` - [Modules/Geo/app/Models/Locality.php:53](Modules/Geo/app/Models/Locality.php) (Modulo: Geo)
- `Location::casts` - [Modules/Geo/app/Models/Location.php:89](Modules/Geo/app/Models/Location.php) (Modulo: Geo)
- `Place::casts` - [Modules/Geo/app/Models/Place.php:117](Modules/Geo/app/Models/Place.php) (Modulo: Geo)
- `BaseModel::casts` - [Modules/Job/app/Models/BaseModel.php:74](Modules/Job/app/Models/BaseModel.php) (Modulo: Job)
- `BaseMorphPivot::casts` - [Modules/Job/app/Models/BaseMorphPivot.php:56](Modules/Job/app/Models/BaseMorphPivot.php) (Modulo: Job)
- `Export::casts` - [Modules/Job/app/Models/Export.php:77](Modules/Job/app/Models/Export.php) (Modulo: Job)
- `FailedImportRow::casts` - [Modules/Job/app/Models/FailedImportRow.php:81](Modules/Job/app/Models/FailedImportRow.php) (Modulo: Job)
- `FailedJob::casts` - [Modules/Job/app/Models/FailedJob.php:81](Modules/Job/app/Models/FailedJob.php) (Modulo: Job)
- `Import::casts` - [Modules/Job/app/Models/Import.php:120](Modules/Job/app/Models/Import.php) (Modulo: Job)
- `Job::casts` - [Modules/Job/app/Models/Job.php:134](Modules/Job/app/Models/Job.php) (Modulo: Job)
- `JobBatch::casts` - [Modules/Job/app/Models/JobBatch.php:182](Modules/Job/app/Models/JobBatch.php) (Modulo: Job)
- `JobManager::casts` - [Modules/Job/app/Models/JobManager.php:163](Modules/Job/app/Models/JobManager.php) (Modulo: Job)
- `Result::casts` - [Modules/Job/app/Models/Result.php:111](Modules/Job/app/Models/Result.php) (Modulo: Job)
- `Schedule::casts` - [Modules/Job/app/Models/Schedule.php:209](Modules/Job/app/Models/Schedule.php) (Modulo: Job)
- `ScheduleHistory::casts` - [Modules/Job/app/Models/ScheduleHistory.php:129](Modules/Job/app/Models/ScheduleHistory.php) (Modulo: Job)
- `Task::casts` - [Modules/Job/app/Models/Task.php:355](Modules/Job/app/Models/Task.php) (Modulo: Job)
- `TaskComment::casts` - [Modules/Job/app/Models/TaskComment.php:57](Modules/Job/app/Models/TaskComment.php) (Modulo: Job)
- `BaseModel::casts` - [Modules/Lang/app/Models/BaseModel.php:63](Modules/Lang/app/Models/BaseModel.php) (Modulo: Lang)
- `BaseModelLang::casts` - [Modules/Lang/app/Models/BaseModelLang.php:71](Modules/Lang/app/Models/BaseModelLang.php) (Modulo: Lang)
- `BaseMorphPivot::casts` - [Modules/Lang/app/Models/BaseMorphPivot.php:55](Modules/Lang/app/Models/BaseMorphPivot.php) (Modulo: Lang)
- `Post::casts` - [Modules/Lang/app/Models/Post.php:292](Modules/Lang/app/Models/Post.php) (Modulo: Lang)
- `TranslationFile::casts` - [Modules/Lang/app/Models/TranslationFile.php:90](Modules/Lang/app/Models/TranslationFile.php) (Modulo: Lang)
- `BaseModel::casts` - [Modules/Media/app/Models/BaseModel.php:61](Modules/Media/app/Models/BaseModel.php) (Modulo: Media)
- `Media::casts` - [Modules/Media/app/Models/Media.php:340](Modules/Media/app/Models/Media.php) (Modulo: Media)
- `BaseModel::casts` - [Modules/Notify/app/Models/BaseModel.php:60](Modules/Notify/app/Models/BaseModel.php) (Modulo: Notify)
- `BaseMorphPivot::casts` - [Modules/Notify/app/Models/BaseMorphPivot.php:56](Modules/Notify/app/Models/BaseMorphPivot.php) (Modulo: Notify)
- `BasePivot::casts` - [Modules/Notify/app/Models/BasePivot.php:52](Modules/Notify/app/Models/BasePivot.php) (Modulo: Notify)
- `Contact::casts` - [Modules/Notify/app/Models/Contact.php:179](Modules/Notify/app/Models/Contact.php) (Modulo: Notify)
- `MailTemplate::casts` - [Modules/Notify/app/Models/MailTemplate.php:100](Modules/Notify/app/Models/MailTemplate.php) (Modulo: Notify)
- `MailTemplateLog::casts` - [Modules/Notify/app/Models/MailTemplateLog.php:68](Modules/Notify/app/Models/MailTemplateLog.php) (Modulo: Notify)
- `MailTemplateVersion::casts` - [Modules/Notify/app/Models/MailTemplateVersion.php:132](Modules/Notify/app/Models/MailTemplateVersion.php) (Modulo: Notify)
- `Notification::casts` - [Modules/Notify/app/Models/Notification.php:114](Modules/Notify/app/Models/Notification.php) (Modulo: Notify)
- `NotificationLog::casts` - [Modules/Notify/app/Models/NotificationLog.php:83](Modules/Notify/app/Models/NotificationLog.php) (Modulo: Notify)
- `NotificationTemplate::casts` - [Modules/Notify/app/Models/NotificationTemplate.php:120](Modules/Notify/app/Models/NotificationTemplate.php) (Modulo: Notify)
- `NotificationTemplateVersion::casts` - [Modules/Notify/app/Models/NotificationTemplateVersion.php:67](Modules/Notify/app/Models/NotificationTemplateVersion.php) (Modulo: Notify)
- `NotifyTheme::casts` - [Modules/Notify/app/Models/NotifyTheme.php:186](Modules/Notify/app/Models/NotifyTheme.php) (Modulo: Notify)
- `BaseModel::casts` - [Modules/Rating/app/Models/BaseModel.php:55](Modules/Rating/app/Models/BaseModel.php) (Modulo: Rating)
- `BaseMorphPivot::casts` - [Modules/Rating/app/Models/BaseMorphPivot.php:59](Modules/Rating/app/Models/BaseMorphPivot.php) (Modulo: Rating)
- `Rating::casts` - [Modules/Rating/app/Models/Rating.php:132](Modules/Rating/app/Models/Rating.php) (Modulo: Rating)
- `BaseModel::casts` - [Modules/Tenant/app/Models/BaseModel.php:61](Modules/Tenant/app/Models/BaseModel.php) (Modulo: Tenant)
- `Tenant::casts` - [Modules/Tenant/app/Models/Tenant.php:93](Modules/Tenant/app/Models/Tenant.php) (Modulo: Tenant)
- `TestSushiModel::casts` - [Modules/Tenant/app/Models/TestSushiModel.php:127](Modules/Tenant/app/Models/TestSushiModel.php) (Modulo: Tenant)
- `name::casts` - [Modules/User/app/Models/Authentication.php:74](Modules/User/app/Models/Authentication.php) (Modulo: User)
- `AuthenticationLog::casts` - [Modules/User/app/Models/AuthenticationLog.php:62](Modules/User/app/Models/AuthenticationLog.php) (Modulo: User)
- `BaseModel::casts` - [Modules/User/app/Models/BaseModel.php:58](Modules/User/app/Models/BaseModel.php) (Modulo: User)
- `BaseMorphPivot::casts` - [Modules/User/app/Models/BaseMorphPivot.php:65](Modules/User/app/Models/BaseMorphPivot.php) (Modulo: User)
- `BasePivot::casts` - [Modules/User/app/Models/BasePivot.php:49](Modules/User/app/Models/BasePivot.php) (Modulo: User)
- `BaseProfile::casts` - [Modules/User/app/Models/BaseProfile.php:169](Modules/User/app/Models/BaseProfile.php) (Modulo: User)
- `BaseUser::casts` - [Modules/User/app/Models/BaseUser.php:85](Modules/User/app/Models/BaseUser.php) (Modulo: User)
- `BaseUuidModel::casts` - [Modules/User/app/Models/BaseUuidModel.php:59](Modules/User/app/Models/BaseUuidModel.php) (Modulo: User)
- `Device::casts` - [Modules/User/app/Models/Device.php:60](Modules/User/app/Models/Device.php) (Modulo: User)
- `DeviceUser::casts` - [Modules/User/app/Models/DeviceUser.php:100](Modules/User/app/Models/DeviceUser.php) (Modulo: User)
- `ModelHasRole::casts` - [Modules/User/app/Models/ModelHasRole.php:75](Modules/User/app/Models/ModelHasRole.php) (Modulo: User)
- `Notification::casts` - [Modules/User/app/Models/Notification.php:80](Modules/User/app/Models/Notification.php) (Modulo: User)
- `OauthAccessToken::casts` - [Modules/User/app/Models/OauthAccessToken.php:57](Modules/User/app/Models/OauthAccessToken.php) (Modulo: User)
- `OauthClient::casts` - [Modules/User/app/Models/OauthClient.php:62](Modules/User/app/Models/OauthClient.php) (Modulo: User)
- `PermissionRole::casts` - [Modules/User/app/Models/PermissionRole.php:53](Modules/User/app/Models/PermissionRole.php) (Modulo: User)
- `SocialProvider::casts` - [Modules/User/app/Models/SocialProvider.php:105](Modules/User/app/Models/SocialProvider.php) (Modulo: User)
- `Team::casts` - [Modules/User/app/Models/Team.php:34](Modules/User/app/Models/Team.php) (Modulo: User)
- `Tenant::casts` - [Modules/User/app/Models/Tenant.php:45](Modules/User/app/Models/Tenant.php) (Modulo: User)
- `BaseExtra::casts` - [Modules/Xot/app/Models/BaseExtra.php:80](Modules/Xot/app/Models/BaseExtra.php) (Modulo: Xot)
- `BaseModel::casts` - [Modules/Xot/app/Models/BaseModel.php:55](Modules/Xot/app/Models/BaseModel.php) (Modulo: Xot)
- `BaseMorphPivot::casts` - [Modules/Xot/app/Models/BaseMorphPivot.php:99](Modules/Xot/app/Models/BaseMorphPivot.php) (Modulo: Xot)
- `Log::casts` - [Modules/Xot/app/Models/Log.php:91](Modules/Xot/app/Models/Log.php) (Modulo: Xot)
- `Module::casts` - [Modules/Xot/app/Models/Module.php:81](Modules/Xot/app/Models/Module.php) (Modulo: Xot)

**Signature**:
```php
protected function casts(): array
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (105 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

## Legenda

### Tipo di Refactoring

- **Trait**: Metodi con implementazione identica o molto simile
- **Base Class**: Metodi con logica comune ma implementazioni variabili
- **Interface**: Metodi con stessa signature ma implementazioni diverse
- **Pattern**: Metodi che seguono pattern simili ma richiedono analisi più approfondita

### Complessità di Refactoring

- **Low**: Refactoring semplice, basso rischio
- **Medium**: Refactoring moderato, richiede test accurati
- **High**: Refactoring complesso, richiede analisi approfondita

### Percentuale di Confidenza

Indica quanto è probabile che il refactoring sia vantaggioso:
- **90-100%**: Altamente raccomandato
- **70-89%**: Raccomandato
- **50-69%**: Valutare caso per caso
- **< 50%**: Richiede analisi dettagliata


<a id="analysis-431b190096"></a>

## analysis

Fonte `analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "analysis"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr Module Analysis

## Overview
The Gdpr module provides specialized functionality within the Laravel application.

## Directory Structure
```
Modules/Gdpr/
├── app/
│   ├── Models/
│   ├── Http/
│   └── Providers/
├── config/
├── database/
├── resources/
└── routes/
```

## Key Components

### Models
- Must extend BaseModel from the module's namespace
- Follow Laravel Model Array Properties Rules
- PHPStan Level 7 compliance required

### Features
1. Core Gdpr Management
2. Integration with Related Modules
3. Data Processing and Validation

## Dependencies
- Laravel Framework
- Xot Module: Core functionality
- User Module: Authentication and authorization

## Integration Points
- Xot Module: Base functionality and core services
- User Module: User management and permissions
- Activity Module: Action logging
- Media Module: File handling (if applicable)

## Security Considerations
- Access control via policies
- Input validation and sanitization
- CSRF protection
- XSS prevention
- SQL injection prevention

## Performance Considerations
- Database query optimization
- Eager loading relationships
- Caching implementation
- Resource optimization

## Testing Strategy
- Unit tests for models and services
- Feature tests for controllers
- Integration tests with dependent modules
- Security testing
- Performance testing


<a id="api-integration-65a7e64e8a"></a>

## api integration

Fonte `api-integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "api integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "api integration"
issues: []
discussions: []
module: theme
topic: api-integration
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="api-923f2a1adb"></a>

## api

Fonte `api.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "api"
type: note
status: draft
updated: 2026-10-18
tags: [docs, gdpr]
qmd: "api gdpr"
~~~

</details>




<a id="best-practices-10fe161b5a"></a>

## best practices

Fonte `best_practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "best practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "best practices"
issues: []
discussions: []
module: theme
topic: best_practices
canonical: ../../../Themes/docs/shared-components/best-practices.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/best-practices.md


<a id="registro-richieste-interessato-0634c1f278"></a>

## Blueprint: registro delle richieste dell'interessato (GDPR artt. 15-22)

Fonte `blueprints/registro-richieste-interessato.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Blueprint: registro delle richieste dell'interessato (GDPR artt. 15-22)"
type: blueprint
status: draft
created: 2026-10-14
updated: 2026-10-15
module: Gdpr
tags: [blueprint, filament, gdpr, diritti-interessato, dcp-140, dcp-178, dcp-254]
qmd: "blueprint filament registro richieste interessato data subject request accesso cancellazione portabilita scadenza un mese art 12 gdpr dpo gdpr::admin"
issues: []
discussions: []
related:
  - ../stories/dcp-140-diritti-dellinteressato-procedura-e-strumenti.story.md
  - ../stories/dcp-178-registrazione-e-disiscrizione-a-norma.story.md
  - ../stories/dcp-254-revisione-blueprint-registro-richieste-interessato.story.md
  - ../register-widget.md
~~~

</details>

# Blueprint: registro delle richieste dell'interessato

Prodotto con la skill `planning-filament` di `filament/blueprint` 2.4.0 (Filament 5.10.1, Livewire 4.4.7, Laravel 13). E' una specifica per chi implementa: non contiene codice applicativo. **Revisione del 2026-10-15 (DCP-254): vedi la sezione 7; le correzioni puntuali nel testo sono marcate `[rev]`.** **Stato: bozza con decisioni aperte.** La skill vieta di presentare come definitive le scelte su dati, conservazione e azioni distruttive: sono nella sezione 0 con un default proposto, non ancora approvato dal DPO.

## 0. Decisioni aperte (da chiudere prima di implementare)
| # | Domanda | Default proposto in questo piano | Cosa cambia se la risposta e' diversa |
|---|---|---|---|
| D1 | Chi gestisce le richieste? | Chi ha il permesso `data_subject_request.*` (**[rev]** assegnato al ruolo esistente `gdpr::admin`, necessario per entrare nel pannello; il ruolo `dpo` della bozza e' rimandabile) | permessi e seeder |
| D2 | Chi registra una richiesta? | Solo il personale, da PEC, email, sportello o posta | con un modulo per il cittadino servono una pagina del front office e un limite ai tentativi (fase successiva, DCP-140) |
| D3 | La verifica dell'identita' e' obbligatoria per evadere? | Si: senza `identity_verified_at` non si puo' passare a `fulfilled` | regola R3 e relativo test |
| D4 | Proroga (art. 12 par. 3) | Ammessa fino a 3 mesi dal ricevimento, con motivazione obbligatoria (**[rev]** e registrabile solo entro il primo mese, come dice la nota di DCP-140: da confermare) | colonne `extended_until` e `extension_reason` |
| D5 | Per quanto tempo si conserva il registro? | Non si cancella mai nulla finche' il DPO non decide (DCP-141) | nessuna eliminazione prevista; se serve, un comando pianificato |
| D6 | Si registrano nome ed email del richiedente? | Si, come testo; `user_id` facoltativo | il registro contiene dati personali: va dichiarato nell'informativa |
| D7 | **Esecuzione** della cancellazione/anonimizzazione e destino delle segnalazioni | **Fuori da questo piano.** Il registro traccia e scadenza le richieste; non cancella nulla | vedi DCP-178, punto 4: `tickets.owner_id` e' NOT NULL e senza chiave esterna |

## 1. Commands
Eseguire dalla cartella `laravel/`, in quest'ordine. Il pannello e' `gdpr::admin` (path `gdpr/admin`). Verificato con `--help` il 2026-10-14: `module:make-model` accetta `--migration --policy --factory`, `make:filament-resource` accetta `--panel --soft-deletes --view`.
```bash
php artisan module:make-enum DataSubjectRequestType Gdpr --no-interaction
php artisan module:make-enum DataSubjectRequestStatus Gdpr --no-interaction
php artisan module:make-enum DataSubjectRequestChannel Gdpr --no-interaction
php artisan module:make-model DataSubjectRequest Gdpr --migration --factory --no-interaction
# [rev] NON lanciare module:make-policy: scrive in app/Policies, la policy va a mano in app/Models/Policies
php artisan module:make-policy DataSubjectRequestPolicy Gdpr --no-interaction
# [rev] facoltativo: ogni file generato va riscritto (vedi sotto)
php artisan make:filament-resource DataSubjectRequest --model-namespace='Modules\Gdpr\Models' --panel=gdpr::admin --view --no-interaction
```
**[rev]** Il pannello `gdpr::admin` ha un solo percorso di scoperta (`Modules\Gdpr\Filament\Resources`, letto a runtime), quindi `--panel=gdpr::admin` scrive dentro il modulo e non in `app/Filament` (sorgente: `vendor/filament/support/src/Commands/Concerns/HasResourcesLocation.php` righe 46-51). Ma il generatore usa la cartella `Resources/DataSubjectRequests/` (plurale) e classi che estendono Filament, non Xot: **ogni file generato va riscritto** nella struttura di `ConsentResource`: `Modules/Gdpr/app/Filament/Resources/DataSubjectRequestResource.php` e `.../DataSubjectRequestResource/{Pages,Schemas,Tables}/`, namespace `Modules\Gdpr\Filament\Resources\...`. Per ponytail e' piu' corto scrivere i file a mano dallo stampo di `ConsentResource` e non lanciare il generatore (comando sopra: facoltativo).
**[rev]** Classi base obbligatorie (altrimenti `Assert::subclassOf` fallisce in `XotBaseResource::getFormClass()/getTableClass()/getInfolistClass()`): la risorsa estende `Modules\Xot\Filament\Resources\XotBaseResource`; `Schemas\DataSubjectRequestForm` estende `Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm` (metodo `getFormSchema(): array`); `Schemas\DataSubjectRequestInfolist` estende `XotBaseResourceInfolist` (`getInfolistSchema()`); `Tables\DataSubjectRequestsTable` estende `Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable` (`getTableColumns(): array` chiavato per nome: il divieto di `getTableColumns()` vale per la *Resource*, non per la classe Table); le pagine estendono `XotBaseListRecords`, `XotBaseCreateRecord`, `XotBaseEditRecord`, `XotBaseViewRecord` (`Modules\Xot\Filament\Resources\Pages\`). `XotBaseResource::getPages()` registra da solo list/create/edit e `view` se la classe esiste.
**[rev]** `module:make-policy` e `module:make-model --policy` scrivono in `app/Policies` (`config/modules.php:132`), non in `app/Models/Policies` dove stanno le 5 policy del modulo: **non lanciarli**, creare il file a mano dallo stampo di `ConsentPolicy`. `module:make-model --migration --factory` produce una migrazione Laravel semplice: va riscritta come sotto. Verificato con `--help` il 2026-10-15: `module:make-enum <name> [<module>]`, `module:make-model <model> [<module>]` con `--migration --factory --policy`, `make:filament-resource` con `--panel --model-namespace --view --soft-deletes` esistono; nessun comando e' stato eseguito.

## 2. Models
### Enum `Modules\Gdpr\Enums\DataSubjectRequestType` (string, implementa `Filament\Support\Contracts\HasLabel`)
`access` (art. 15), `rectification` (16), `erasure` (17), `restriction` (18), `portability` (20), `objection` (21). **[rev]** Gli enum del modulo usano `Modules\Xot\Traits\EnumTrait` (come `ConsentType`): `getLabel()/getColor()/getIcon()` leggono `gdpr::<enum_snake>.values.<valore>.label|color|icon` (`EnumTrait.php` righe 16-28, `TransTrait::getKeyTransClass()` righe 54-70). Quindi **un file lang per enum** in `Modules/Gdpr/lang/{it,en,de,es}/`: `data_subject_request_type.php`, `data_subject_request_status.php`, `data_subject_request_channel.php`, chiavi `values.<valore>.label` (e `.color` per Status, es. `gray`, `warning`); NON `type.<valore>` in `data_subject_request.php`. Le etichette dei campi stanno in `data_subject_request.php` con `fields.<campo>.label` e `navigation.*` (stampo: `lang/it/consent.php`). Precedente di errore: per `ConsentType` non esiste nessun `consent_type.php` in nessuna lingua (L: `find`), quindi le sue etichette non hanno traduzione (dedotto dal sorgente, non renderizzato). Nessuna etichetta scritta nel codice (regola "translation first"): "Richiedente", "Richiesta", "In ritardo" sotto sono chiavi, non testi.
### Enum `DataSubjectRequestStatus` (string, `HasLabel`, `HasColor`)
`received` (gray), `identity_check` (warning), `in_progress` (info), `fulfilled` (success), `refused` (danger), `withdrawn` (gray). Stati terminali: `fulfilled`, `refused`, `withdrawn`. Metodo `isTerminal(): bool`. Transizioni ammesse (metodo `canTransitionTo(self $to): bool`): `received` -> `identity_check`, `in_progress`, `refused`, `withdrawn`; `identity_check` -> `in_progress`, `refused`, `withdrawn`; `in_progress` -> `fulfilled`, `refused`, `withdrawn`; i terminali non cambiano.
### Enum `DataSubjectRequestChannel` (string, `HasLabel`)
`pec`, `email`, `in_person`, `postal`, `phone`.

### Model `Modules\Gdpr\Models\DataSubjectRequest`
Estende `Modules\Gdpr\Models\BaseModel` (connessione `gdpr`, database `fixcity_data`, MariaDB; verificato con `config:show` e `db:table`), `use HasUuids` e `public $incrementing = false;` come `Consent`; `casts()` come metodo (non `$casts`), niente `SoftDeletes`. **[rev]** `$fillable` esplicito e minimo, solo i campi del form: `type, channel, requester_name, requester_email, user_id, received_at, assigned_to, extended_until, extension_reason, notes`. Mai in `$fillable`: `status, due_at, completed_at, identity_verified_at, identity_verification_method, outcome, refusal_basis, created_by, updated_by` (le scrive solo l'Action, per assegnazione esplicita; `XotBaseModel` non ha ne' `$fillable` ne' `$guarded` e non c'e' `unguard()` globale; `Consent` mette invece `created_by`/`updated_by` in `$fillable`: non imitare). **Nessuna chiave esterna verso `users`**: `users` sta nel database `fixcity_user` (connessione `user`), una FK tra database diversi non e' applicabile.
| Attributo | Tipo colonna | Cast / note |
|---|---|---|
| `id` | uuid | `HasUuids` |
| `type` | string(20) | cast `DataSubjectRequestType` |
| `status` | string(20), default `received`, indice | cast `DataSubjectRequestStatus` |
| `channel` | string(20) | cast `DataSubjectRequestChannel` |
| `requester_name` | string(255) | |
| `requester_email` | string(191), nullable, indice | |
| `user_id` | string(36), nullable, indice | `users.id` e' `varchar(36)`; nessun vincolo |
| `received_at` | timestamp | cast `datetime` |
| `due_at` | **[rev] date**, indice | cast `date`; calcolato, mai da form. Era `timestamp`: con l'ora, una richiesta ricevuta il 15/05 alle 10:00 risultava "in ritardo" il 15/06 alle 10:01, cioe' l'ultimo giorno utile. Il termine e' un giorno di calendario: si confronta per data (vedi R1) |
| `extended_until` | **[rev] date**, nullable | cast `date` |
| `extension_reason` | text, nullable | |
| `identity_verified_at` | timestamp, nullable | cast `datetime` |
| `identity_verification_method` | string(255), nullable | |
| `assigned_to` | string(36), nullable | id utente |
| `completed_at` | timestamp, nullable | cast `datetime` |
| `outcome` | text, nullable | |
| `refusal_basis` | text, nullable | obbligatoria se `refused` |
| `notes` | text, nullable | |
**[rev] Colonne di audit** (`created_at`, `updated_at`, `created_by`, `updated_by`): NON le aggiunge `tableCreate()` (`Modules/Xot/app/Database/Migrations/XotBaseMigration.php` riga 294: crea solo cio' che dice la closure). Le aggiunge `updateTimestamps()` (riga 351; `created_by`/`updated_by` con `foreignIdFor` righe 366-372, tipo `uuid` nullable perche' `users.id` e' stringa, senza vincolo) **solo se la migrazione la chiama**, dentro `tableUpdate()`, come in `2024_01_01_000001_create_treatments_table.php`. Per un registro che non si cancella la chiamata e' `$this->updateTimestamps(table: $table)` **senza** `hasSoftDeletes: true`: niente `deleted_at` ne' `deleted_by` (due colonne in meno rispetto alla bozza). La bozza diceva "le aggiunge XotBaseMigration, da non dichiarare a mano": falso, senza la chiamata la tabella non ha audit e il test 10 non puo' passare.
**[rev] Migrazione:** un solo file `create_data_subject_requests_table.php` (regola `docs/wiki/rules/one-migration-per-model.md`: una sola `create_*` per tabella, le evoluzioni si fanno nello stesso file con `hasColumn()` e bump del timestamp), `return new class extends XotBaseMigration { protected ?string $model_class = DataSubjectRequest::class; ... }` con `tableCreate()` (colonne) + `tableUpdate()` (`updateTimestamps`). Lo stampo da seguire e' `create_treatments_table`, **non** `2024_01_01_000006_create_consents_table.php` come scriveva la bozza: quel file e' una sola `tableUpdate` che aggiunge 3 colonne, e `consents` ha 4 file `create_consents_table` (000001, 000002, 000005, 000006), cioe' il contrario della regola. **Non eseguirla sul database di sviluppo** finche' l'utente non approva (DCP-204, DEC-09).
**[rev] `created_by`:** `Updater` (`Modules/Xot/app/Traits/Updater.php` righe 76-86) valorizza `created_by` in `creating` solo se la chiave e' gia' tra gli attributi, e la creazione da Filament non la porta: il registro avrebbe `created_by` nullo. Valorizzarlo nel `booted()` del model (`creating`: `created_by ??= authId()`), stesso punto in cui si calcola `due_at`. `updated_by` invece funziona in `updating` (righe 88-94).
Relazioni: nessuna Eloquent verso `User` (database diverso); un accessor `getRequesterAttribute()` puo' fare `User::find($this->user_id)` se serve; non e' richiesto.

**Regola R1 (scadenza), unica fonte:** `due_at = received_at->copy()->addMonthNoOverflow()`. Termine effettivo: `extended_until ?? due_at`, esposto come attributo `effective_deadline` sul model. Un termine non si calcola mai altrove (tabella, filtro, widget, azioni usano questo attributo o l'espressione SQL `COALESCE(extended_until, due_at)`). **Perche' `addMonthNoOverflow()`** (provato con Carbon in questo progetto il 2026-10-14): `2026-01-31` con `addMonth()` da' `2026-03-03`, con `addMonthNoOverflow()` `2026-02-28`; `2026-03-31` da' `2026-05-01` contro `2026-04-30`; `2026-05-15` da' `2026-06-15` in entrambi i casi. Il termine di un mese non deve slittare oltre la fine del mese. Per la proroga massima: `2026-01-31` + 3 mesi con `addMonthsNoOverflow(3)` = `2026-04-30`. `due_at` si imposta nel metodo `booted()` (`saving`) quando `received_at` e' modificato. **[rev]** Riprovato il 2026-10-15 con Carbon 3.14.2 (`composer.lock`): stessi risultati. `due_at` e' una **data** (`->toDateString()`), non un istante: una richiesta e' in ritardo solo se `effective_deadline < oggi` (l'ultimo giorno utile non e' in ritardo). Che il termine sia un giorno di calendario che include l'ultimo giorno e che a fine mese valga l'ultimo giorno del mese e' una lettura della norma da far confermare al DPO (non ho letto qui il testo del Reg. 1182/71 ne' le linee guida EDPB).
**Regola R5 (proroga):** `extended_until` (data) non oltre `received_at->copy()->addMonthsNoOverflow(3)->toDateString()`, e non prima di `due_at`; `extension_reason` obbligatoria quando `extended_until` e' valorizzato. **[rev]** La nota di DCP-140 (DCP-176) dice che la proroga va comunicata con avviso motivato **entro il primo mese**: la bozza non lo impone (si potrebbe registrare una proroga dopo la scadenza). Se D4 e' si, aggiungere la regola `extended_until` registrabile solo se oggi <= `due_at` (domanda a D4).

## 3. Resources
### `Modules\Gdpr\Filament\Resources\DataSubjectRequestResource`
- Command: vedi sezione 1. Location: `laravel/Modules/Gdpr/app/Filament/Resources/DataSubjectRequestResource.php`. Docs: https://filamentphp.com/docs/5.x/resources/overview
- `protected static ?string $model = DataSubjectRequest::class;`
- Pagine: `ListDataSubjectRequests` (`/`), `CreateDataSubjectRequest` (`/create`), `ViewDataSubjectRequest` (`/{record}`), `EditDataSubjectRequest` (`/{record}/edit`). Niente azione di eliminazione in nessuna pagina (nemmeno `DeleteAction`/`DeleteBulkAction`): il registro e' una prova. **[rev]** Le classi base di Xot le aggiungono da sole, quindi vanno disattivate esplicitamente: `XotBaseEditRecord::getHeaderActions()` ritorna `DeleteAction` (righe 71-76) -> la pagina Edit la sovrascrive con `[]`; `HasXotTable::getTableActions()` aggiunge `DeleteAction` per riga (righe 356-361) e `getTableBulkActions()` aggiunge `DeleteBulkAction` (righe 405-413) -> `DataSubjectRequestsTable` le sovrascrive (azioni di riga: solo `view`/`edit` e le transizioni; bulk: `[]`). Senza questo il test 8 (`assertActionDoesNotExist`) fallisce: la `DeleteAction` esiste, e' solo nascosta dalla policy.
- Etichette: navigation group `GDPR`, icona `heroicon-o-inbox-arrow-down`, label singolare/plurale da `lang`.

### Form (creazione e modifica) - `DataSubjectRequestResource\Schemas\DataSubjectRequestForm`
Colonne del form: 1 (**[rev]** gia' il default di `XotBaseResource::getFormColumns()`, riga 213: non serve `$schema->columns(1)`), con due `Section` a `columnSpanFull()`. Titoli delle `Section` e helper text sono chiavi lang, non testi.
**Section "Richiedente"** (`Filament\Schemas\Components\Section`, https://filamentphp.com/docs/5.x/schemas/sections)
- `requester_name`: `Filament\Forms\Components\TextInput`, Docs https://filamentphp.com/docs/5.x/forms/text-input, Validation `required, string, max:255`, Config `->required()->maxLength(255)`.
- `requester_email`: `Filament\Forms\Components\TextInput`, Validation `nullable, email, max:191`, Config `->email()->maxLength(191)`.
- `user_id`: `Filament\Forms\Components\TextInput`, Validation `nullable, string, size:36`, Config `->maxLength(36)->helperText(...)` (id dell'account, se noto).
**Section "Richiesta"**
- `type`: `Filament\Forms\Components\Select`, Docs https://filamentphp.com/docs/5.x/forms/select, Validation `required, Rule::enum(DataSubjectRequestType::class)`, Config `->options(DataSubjectRequestType::class)->required()`.
- `channel`: `Filament\Forms\Components\Select`, Validation `required, Rule::enum(DataSubjectRequestChannel::class)`, Config `->options(DataSubjectRequestChannel::class)->required()`.
- `received_at`: `Filament\Forms\Components\DateTimePicker`, Docs https://filamentphp.com/docs/5.x/forms/date-time-picker, Validation `required, date, before_or_equal:now`, Config `->required()->default(now())->maxDate(now())->seconds(false)`. **Modificabile solo in creazione.** **[rev]** `->disabled(...)` da solo NON basta: in Filament 5.10.1 un campo disabilitato resta salvato (`HasState::isDehydrated()` righe 782-791 usa `isSaved()`, `true` di default; `CanBeDisabled` non lo toglie), quindi una richiesta Livewire manomessa con `data.received_at` sposterebbe il termine tramite il hook `saving`. Config corretta: `->disabled(fn (string $operation): bool => $operation === 'edit')->dehydrated(fn (string $operation): bool => $operation === 'create')`, **piu'** una guardia nel model (`updating`: se `received_at` e' sporco, ripristina `getOriginal('received_at')`), perche' la garanzia vera sta sul server. Test aggiuntivo: su Edit, `fillForm(['received_at' => ...])` e salvataggio non cambiano `received_at` ne' `due_at`.
- `assigned_to`: `Filament\Forms\Components\TextInput`, Validation `nullable, string, size:36`.
- `extended_until` e `extension_reason`: visibili solo in modifica. `extended_until`: **[rev]** `Filament\Forms\Components\DatePicker` (Docs https://filamentphp.com/docs/5.x/forms/date-picker; la colonna e' `date`), Validation `nullable, date, after_or_equal:<due_at>, before_or_equal:<received_at + 3 mesi NoOverflow>` (regola R5 calcolata dal record, non dal client); `extension_reason`: `Filament\Forms\Components\Textarea`, Validation `required_with:extended_until, nullable, string, max:2000`.
- `notes`: `Filament\Forms\Components\Textarea`, Validation `nullable, string, max:5000`, Config `->rows(4)`.
**Il form NON contiene** `status`, `due_at`, `completed_at`, `identity_verified_at`, `identity_verification_method`, `outcome`, `refusal_basis`: si scrivono solo dalle azioni della sezione "Actions". I campi nascosti o disabilitati di Filament sono controllati dal client e non proteggono nulla: l'unico punto che scrive lo stato e' la `Action`, che autorizza e verifica la transizione sul server.

### Table - `DataSubjectRequestResource\Tables\DataSubjectRequestsTable`
Ordinamento predefinito: scadenza crescente. **[rev]** Non si chiama `->defaultSort()` nella classe Table: `HasXotTable::table()` applica `getDefaultTableSortColumn()` (righe 615-631, default `<tabella>.id`, per un UUID senza significato) e `getDefaultTableSortDirection()` (default `desc`) in coda (righe 278-282). Sovrascrivere i due metodi `protected`: colonna `due_at` (colonna reale; l'espressione `COALESCE(extended_until, due_at)` resta nella colonna `effective_deadline`), direzione `asc`. Filtri: si sovrascrive `getTableFilters()` (public, `HasXotTable` riga 303), non `$table->filters()`. Docs: https://filamentphp.com/docs/5.x/tables/overview
| Colonna | Componente | Config |
|---|---|---|
| `requester_name` | `Filament\Tables\Columns\TextColumn` | `->searchable()->sortable()` |
| `type` | `Filament\Tables\Columns\TextColumn` | `->badge()->sortable()` |
| `status` | `Filament\Tables\Columns\TextColumn` | `->badge()->sortable()` |
| `received_at` | `Filament\Tables\Columns\TextColumn` | `->dateTime('d/m/Y')->sortable()` |
| `effective_deadline` | `Filament\Tables\Columns\TextColumn` | `->state(fn (DataSubjectRequest $r) => $r->effective_deadline)->dateTime('d/m/Y')->color(fn (DataSubjectRequest $r): string => $r->isOverdue() ? 'danger' : 'gray')->sortable(query: fn (Builder $q, string $direction) => $q->orderByRaw('COALESCE(extended_until, due_at) '.$direction))` |
| `assigned_to` | `Filament\Tables\Columns\TextColumn` | `->toggleable(isToggledHiddenByDefault: true)` |
| `channel` | `Filament\Tables\Columns\TextColumn` | `->badge()->toggleable(isToggledHiddenByDefault: true)` |
Filtri (`Filament\Tables\Filters`):
- `status`: `SelectFilter`, `->options(DataSubjectRequestStatus::class)->multiple()`.
- `type`: `SelectFilter`, `->options(DataSubjectRequestType::class)`.
- `overdue`: `Filter`, label da lang (`In ritardo`), `->query(fn (Builder $q): Builder => $q->whereNotIn('status', [terminali])->whereRaw('COALESCE(extended_until, due_at) < ?', [today()->toDateString()]))` (**[rev]** data, non `now()`: vedi R1). Solo colonne fisse nell'SQL, nessun input dell'utente. **[rev]** Anche `orderByRaw('COALESCE(extended_until, due_at) '.$direction)` della colonna `effective_deadline` e' sicuro in Filament 5.10.1: `$direction` e' normalizzato a `asc`/`desc` prima di arrivare alla closure (`vendor/filament/tables/src/Concerns/CanSortRecords.php` riga 94); nessuna modifica necessaria.
`isOverdue()` sul model = non terminale e `effective_deadline` **precedente a oggi** (**[rev]** non `isPast()` sull'istante): stessa definizione del filtro (test di coerenza, sezione 6).

### Infolist (pagina View) - `Schemas\DataSubjectRequestInfolist`
`Filament\Schemas\Components\Section` "Richiedente" (`TextEntry` per `requester_name`, `requester_email`, `user_id`), "Termini" (`TextEntry` per `received_at`, `due_at`, `extended_until`, `extension_reason`, `effective_deadline`), "Esito" (`TextEntry` per `status` come badge, `identity_verified_at`, `identity_verification_method`, `completed_at`, `outcome`, `refusal_basis`, `notes`). Namespace `Filament\Infolists\Components\TextEntry`, Docs https://filamentphp.com/docs/5.x/infolists/text-entry.

### Actions (sulla pagina View e nella riga della tabella), namespace `Filament\Actions\Action`
Docs https://filamentphp.com/docs/5.x/actions/overview. Ogni azione: `->authorize('update')` (policy), visibile solo se la transizione e' ammessa (`->visible(fn (DataSubjectRequest $r): bool => $r->status->canTransitionTo(...))`), e il metodo che scrive rilegge il record e **rifiuta se la transizione non e' ammessa** (difesa lato server, non solo `visible`). Tutte chiamano un'unica `Spatie\QueueableAction` per non duplicare regole: `Modules\Gdpr\Actions\Request\TransitionDataSubjectRequestAction::execute(DataSubjectRequest $request, DataSubjectRequestStatus $to, array $data): DataSubjectRequest` (niente classi `*Service`).
1. **Verifica identita'** (`verify_identity`), Location: header della View + riga. Form: `identity_verification_method` `Select`/`TextInput` obbligatorio (max 255). Behavior: imposta `identity_verified_at = now()`; se lo stato e' `received` passa a `identity_check`, altrimenti lo stato non cambia. **[rev]** Visibilita': stato non terminale **e** `identity_verified_at` nullo (la bozza diceva solo `received`). Motivo: con `take_in_charge` ammesso da `received`, un record poteva arrivare a `in_progress` senza verifica; `verify_identity` spariva (visibile solo in `received`) e `fulfil` restava bloccata da R3 per sempre, a parte rifiuto o ritiro. Sequenza che lo mostra: `received` -> `take_in_charge` -> `in_progress` con `identity_verified_at` nullo -> nessuna via a `fulfilled`. Lo stato `identity_check` e' derivabile da `identity_verified_at`: rimandabile (vedi sezione 7).
2. **Prendi in carico** (`take_in_charge`), Behavior: `-> in_progress`, `assigned_to = auth()->id()`. Visibilita': `received` o `identity_check`.
3. **Evadi** (`fulfil`), `->requiresConfirmation()`. Form: `outcome` `Textarea` `required|string|max:5000`. Behavior: **blocca** (notifica di errore, nessuna scrittura, azione "halted") se `identity_verified_at` e' nullo (R3, D3); altrimenti `-> fulfilled`, `completed_at = now()`, `outcome`. Visibilita': `in_progress`.
4. **Rifiuta** (`refuse`), `->requiresConfirmation()`, `color('danger')`. Form: `refusal_basis` `Textarea` `required|string|max:5000` (art. 12 par. 4: motivi, diritto di reclamo al Garante e di ricorso giurisdizionale: testo di aiuto fisso). Behavior: `-> refused`, `completed_at = now()`.
5. **Ritirata dal richiedente** (`withdraw`), `->requiresConfirmation()`. Behavior: `-> withdrawn`, `completed_at = now()`.
Tutte le scritture avvengono in una transazione sulla connessione `gdpr`. Ogni transizione scrive una riga di attivita' (modulo `Activity`) con vecchio e nuovo stato. **[rev]** Il modulo Activity e' attivo (`modules_statuses.json`); si usa `Modules\Activity\Actions\LogActivityAction` (argomenti nel costruttore: `type`, `user`, `subject`, `properties`, `description`). `properties` contiene **solo** id del record e stati (`from`, `to`), mai nome, email, `outcome` o `refusal_basis`: sono dati personali o testo libero che finirebbero in un log con altra conservazione. La riga di attivita' e' consigliata ma non necessaria all'art. 12 (vedi sezione 7). La classe `TransitionDataSubjectRequestAction` va in `Modules/Gdpr/app/Actions/` (cartelle esistenti: Account, Consent, Cookie, Registration, Validation); la sottocartella `Request` della bozza puo' confondersi con le HTTP Request: usare `DataSubjectRequest/`.

## 4. Authorization
Policy `Modules\Gdpr\Models\Policies\DataSubjectRequestPolicy extends GdprBasePolicy` (cartella e stile di `ConsentPolicy`: `hasPermissionTo('<modello>.<abilita>')`).
- `viewAny`, `view`: permesso `data_subject_request.viewAny` / `.view`.
- `create`: `data_subject_request.create`. `update` (modifica e tutte le azioni): `data_subject_request.update`.
- `delete`, `deleteAny`, `forceDelete`, `forceDeleteAny`, `restore`, `restoreAny`: **sempre `false`**. **[rev]** Aggiungere `replicate` e `reorder` (sempre `false`) e definire **tutti** i metodi, non solo quelli usati: nella modalita' non strict di Filament, se il metodo manca nella policy l'accesso e' **consentito** (`vendor/filament/filament/src/helpers.php` righe 58-95: senza metodo e senza callback `Gate::before` che neghi, `Response::allow()`), e `before()` della policy non viene consultato in quel ramo. `ConsentPolicy` oggi non ha `deleteAny`, `restoreAny`, `forceDeleteAny`, `replicate`, `reorder`: non e' lo stampo da copiare per questo. `GdprBasePolicy::before()` restituisce `true` al super admin per qualsiasi abilita' (confronto con `XotData::make()->super_admin`): la policy deve **sovrascrivere `before()`** e restituire `false` per queste abilita' prima di delegare a `parent::before()`, altrimenti il super admin potrebbe cancellare il registro.
- Permessi da creare (seeder del modulo): `data_subject_request.viewAny`, `.view`, `.create`, `.update` (righe nella tabella `permissions` del database `fixcity_user`, guard `web`: dati, non schema). **[rev]** (a) `hasPermissionTo('nome')` di Spatie lancia `PermissionDoesNotExist` se la riga non esiste (le policy esistenti fanno lo stesso; nel database di sviluppo `permissions` ha **0 righe**, misurato con tinker in sola lettura il 2026-10-15): i permessi vanno seminati prima del primo accesso e i test devono creare la riga anche per i casi di diniego, altrimenti il diniego e' un'eccezione e non un 403. (b) Per aprire `gdpr/admin` serve il ruolo `gdpr::admin` (`BaseUser::canAccessPanel()`, `Modules/User/app/Models/BaseUser.php` righe 319-335: `hasRole($panel->getId())`); un ruolo `dpo` da solo non basta. Default proposto: dare i 4 permessi al ruolo **esistente** `gdpr::admin` (nel database di sviluppo c'e'), senza creare il ruolo `dpo` (rimandabile; se D1 lo vuole, l'utente deve avere entrambi i ruoli).
- Pannello: `->strictAuthorization()` nel provider `Modules/Gdpr/app/Providers/Filament/AdminPanelProvider.php` (oggi non impostato) fa lanciare un errore se manca un metodo di policy invece di aprire l'accesso; da valutare perche' cambia il comportamento delle risorse gia' presenti. **[rev]** Sconsigliato qui: con `strictAuthorization()` le quattro risorse esistenti (policy senza `deleteAny` ecc.) lancerebbero `LogicException` (`helpers.php` righe 66-80). Rimandabile a una story che completi prima le policy esistenti; per il registro basta la policy completa.

## 5. Widgets
**[rev] Rimandabile** (ponytail): il filtro "In ritardo" e l'ordinamento per scadenza gia' mostrano le richieste a rischio; il widget non serve all'art. 12. Se si fa: estende `Modules\Xot\Filament\Widgets\XotBaseStatsOverviewWidget` (esiste), non `Filament\Widgets\StatsOverviewWidget` come scriveva la bozza (regola: mai estendere classi Filament direttamente). `Modules\Gdpr\Filament\Widgets\DataSubjectRequestsOverview` (namespace `Filament\Widgets\StatsOverviewWidget\Stat`), Docs https://filamentphp.com/docs/5.x/widgets/stats-overview. Tre `Stat`: "Aperte" (non terminali), "In scadenza entro 7 giorni", "In ritardo" (colore `danger` se > 0). Stesse definizioni di R1 e di `isOverdue()`. `canView()` rispetta `viewAny` della policy.

## 6. Tests
Pest, con gli helper di Filament verificati nel sorgente installato (`vendor/filament/actions/src/Testing/TestsActions.php`, `tables/src/Testing/*`): `callAction`, `assertActionHidden`, `assertActionVisible`, `assertActionHalted`, `assertActionDoesNotExist`, `filterTable`. **Scrivere in `Modules/Fixcity/tests/Feature/Gdpr/DataSubjectRequestTest.php`** e usare `bash bashscripts/tools/pest-scratch-db.sh` (DB di prova, mai quello di sviluppo). **[rev]** Il motivo della bozza ("i test di `Modules/Gdpr/tests` non avviano l'applicazione") non e' provato; quello verificato: `Modules/Gdpr/tests/TestCase.php` lavora su SQLite condiviso con `DatabaseTransactions` sulla connessione `sqlite`, mentre i test del repo girano su MariaDB (`pest-scratch-db.sh`, intestazione), e i test di pannello Filament esistenti stanno in `Modules/Fixcity/tests/Feature/Filament/` con `Modules\Fixcity\Tests\TestCase` (`Filament::setCurrentPanel('...')` + `actingAs`). **Trappola:** `pest-scratch-db.sh` clona solo le tabelle che esistono gia' nei database di sviluppo (righe 37-43 dello script): `data_subject_requests` non ci sara' finche' la migrazione non e' approvata ed eseguita. Il test deve quindi eseguire la migrazione sul database scratch (`(require $path)->up()` in un helper del file di test, mai sullo sviluppo). Non provato: va verificato alla prima esecuzione. Il test imposta `Filament::setCurrentPanel('gdpr::admin')`, assegna all'utente il ruolo `gdpr::admin` e crea le righe `permissions` necessarie.
Casi con ingressi che discriminano (valori attesi derivati dalla norma, non dal codice):
1. **R1, fine mese:** `received_at = 2026-01-31` -> `due_at = 2026-02-28`; `2026-03-31` -> `2026-04-30`; `2026-05-15` -> `2026-06-15`. Con `addMonth()` i primi due casi darebbero `2026-03-03` e `2026-05-01`: il test deve fallire in quel caso.
2. **R1, salvataggio invariato:** aprire e salvare il form senza modifiche non cambia `due_at`; cambiare `received_at` (solo in creazione) lo ricalcola.
3. **R5:** `extended_until` oltre `received_at + 3 mesi` rifiutata; prima di `due_at` rifiutata; senza `extension_reason` rifiutata; valida -> `effective_deadline = extended_until`.
4. **Transizioni (asimmetrico):** da `fulfilled` nessuna azione e' visibile (`assertActionHidden` per le cinque); da `received` solo "Verifica identita'", "Prendi in carico", "Rifiuta", "Ritirata". **[rev]** Da `in_progress` con `identity_verified_at` nullo "Verifica identita'" e' visibile; con `identity_verified_at` valorizzato e' nascosta.
5. **R3:** "Evadi" con `identity_verified_at` nullo e' `assertActionHalted`, lo stato resta `in_progress`; dopo "Verifica identita'" riesce. **[rev]** Percorso completo che la bozza non permetteva: `received` -> "Prendi in carico" -> "Verifica identita'" (stato resta `in_progress`) -> "Evadi" riesce.
6. **Rifiuto:** senza `refusal_basis` errore di validazione sul campo; con il testo `status = refused` e `completed_at` valorizzato.
7. **Manomissione:** il form di modifica non ha il campo `status` (`assertFormFieldDoesNotExist('status')`) e una richiesta Livewire che prova a impostare `data.status` non cambia il record.
8. **Autorizzazione (asimmetrica):** senza permesso `viewAny` la lista risponde 403; con `data_subject_request.viewAny` ma senza `.update` le azioni sono nascoste; **il super admin non puo' eliminare** (`Gate::forUser($superAdmin)->denies('delete', $record)`, e lo stesso per `deleteAny`, `restore`, `forceDelete`, `replicate`, `reorder`), e nel registro non esiste nessuna azione di eliminazione (riga, testata Edit, bulk: vedi sezione 3). **[rev]** Per i casi di diniego la riga `permissions` esiste ma non e' assegnata: altrimenti `PermissionDoesNotExist` darebbe un'eccezione che un test sbagliato scambia per un diniego.
9. **Coerenza filtro/colonna/widget:** su un insieme con una richiesta `fulfilled` scaduta, una `in_progress` scaduta e una `in_progress` nel termine, il filtro "In ritardo", `isOverdue()` e la statistica "In ritardo" (se il widget si fa) danno lo stesso insieme (1 elemento). **[rev]** Confine sul giorno: con `due_at = oggi` la richiesta `in_progress` NON e' in ritardo; con `due_at = ieri` lo e' (orario del test diverso da mezzanotte, per escludere il confronto sull'istante).
10. **Audit:** una transizione lascia `updated_by` e una riga di attivita' (se il modulo Activity e' attivo). **[rev]** Una creazione da Filament lascia `created_by` valorizzato (la bozza non lo copriva e `Updater` non lo fa); la riga di attivita' non contiene nome, email, `outcome` ne' `refusal_basis`.
11. **[rev] Campo disabilitato:** su Edit, un valore manomesso per `data.received_at` non cambia `received_at` ne' `due_at` (vedi sezione 3, Form).
12. **[rev] Mass assignment:** `DataSubjectRequest::create([... 'status' => 'fulfilled', 'due_at' => ..., 'created_by' => ...])` non imposta quei campi (restano default/calcolati).

## Verifiche fatte e non fatte
Fatte: esistenza e namespace dei componenti `Action`, `Select`, `TextInput`, `Textarea`, `DateTimePicker`, `TextColumn`, `SelectFilter`, `Filter`, `Section`, `TextEntry`, `StatsOverviewWidget`, `Stat`, contratti `HasLabel`, `HasColor`, `HasIcon` e helper di test nel sorgente installato (`vendor/filament/*`); opzioni dei comandi `module:make-model` e `make:filament-resource`; pannello `gdpr::admin`; tipi delle colonne `users.id` (`varchar(36)`), `consents.id` (`uuid`); comportamento di `GdprBasePolicy::before()`.
**Non fatte:** la ricerca nella documentazione (`search-docs` di Boost) non era raggiungibile in questa sessione (server MCP non connesso): gli URL `filamentphp.com/docs/5.x/...` seguono lo schema usato dalla skill e non sono stati aperti uno per uno. **[rev]** I due punti che la bozza lasciava aperti sono ora verificati sul sorgente installato: `->options(Enum::class)` (`forms/src/Components/Concerns/HasOptions.php` righe 20-45, richiede `HasLabel`) e `Action::authorize()` (`actions/src/Concerns/CanBeAuthorized.php` riga 34, usa il record da solo, righe 82-84). Il comportamento di `XotBaseResource` con risorse che usano `Schemas/` e `Tables/` e' stato dedotto da `ConsentResource`. Nessun codice e' stato scritto o eseguito per questo piano.

## 7. Revisione del 2026-10-15 (DCP-254, skill `reviewing-filament-plans` applicata al piano contro il repo)
Metodo: il piano e' stato confrontato con il codice e con il database di oggi, non con se stesso. Nessun codice e' stato scritto, nessuna migrazione creata o eseguita, nessun comando che scrive. Livello di prova di ogni riga: **sorgente letto** (S), **comando di sola lettura eseguito** (L: `route:list`, `config:show`, `db:table`, `--help`, tinker con sole letture), **non eseguito** (N). Story con l'elenco completo, le domande e l'esito di DCP-180/181: [`dcp-254`](../stories/dcp-254-revisione-blueprint-registro-richieste-interessato.story.md).

### 7.1 Errori trovati nella bozza e dove sono corretti
| ID | Errore nella bozza | Prova | Corretto in |
|---|---|---|---|
| RV-01 | "Il generatore scrive in `app/Filament`" | Il pannello ha un solo percorso di scoperta (L: tinker `getResourceNamespaces()` = `Modules\Gdpr\Filament\Resources`); `HasResourcesLocation.php` righe 46-51 (S) | sez. 1 |
| RV-02 | `module:make-policy` come passo del piano | scrive in `app/Policies` (`config/modules.php:132`, S), le policy del modulo stanno in `app/Models/Policies` (L: `ls`) | sez. 1 |
| RV-03 | "Le colonne di audit le aggiunge XotBaseMigration" | `tableCreate()` riga 294 non le aggiunge; `updateTimestamps()` riga 351 solo se chiamata (S); `create_treatments_table` la chiama | sez. 2 |
| RV-04 | Stampo migrazione `000006_create_consents_table` | e' solo `tableUpdate`; `consents` ha 4 file `create_*` (L: `ls`), contro `one-migration-per-model.md` | sez. 2 |
| RV-05 | `created_by` dato per scontato | `Updater.php` righe 76-86: lo imposta solo se la chiave e' gia' tra gli attributi (S) | sez. 2 |
| RV-06 | Nessun `$fillable` | `XotBaseModel` senza `$fillable`/`$guarded`, nessun `unguard()` (S); `Consent` mette `created_by` in `$fillable` | sez. 2 |
| RV-07 | `due_at`/`extended_until` timestamp, "in ritardo" con `< now()` | richiesta del 15/05 10:00: in ritardo il 15/06 10:01, cioe' l'ultimo giorno utile (ragionamento, N); Carbon 3.14.2 riprova `addMonthNoOverflow` (L: `php -r`) | sez. 2, R1, R5, filtro, `isOverdue()` |
| RV-08 | `verify_identity` visibile solo in `received`: vicolo cieco | `received` -> `take_in_charge` -> `in_progress` senza verifica; `fulfil` bloccata da R3 (ragionamento sul testo del piano, N) | sez. 3 Actions, test 4-5 |
| RV-09 | `received_at` protetto con `->disabled()` | `disabled()` non toglie la dehydration: `HasState.php` righe 782-791, `isSaved` vero di default (S); contraddice la frase finale della stessa sezione | sez. 3 Form, test 11 |
| RV-10 | "Niente DeleteAction" senza sovrascrivere le classi base | `XotBaseEditRecord` righe 71-76, `HasXotTable` righe 356-361 e 405-413 (S): il test 8 sulla non esistenza fallirebbe | sez. 3, pagine e Table |
| RV-11 | Classi base non indicate; `->defaultSort('due_at')` nella Table | `Assert::subclassOf` in `XotBaseResource` righe 157, 187 e 231 (inizio dei tre metodi); `HasXotTable::table()` righe 278-282 e 615-640 (S) | sez. 1, 3 Table |
| RV-12 | Policy senza `replicate`/`reorder`; `strictAuthorization` "da valutare" | `helpers.php` righe 58-95: metodo mancante = accesso consentito in modo non strict; con strict le 4 risorse esistenti lancerebbero `LogicException` (S) | sez. 4 |
| RV-13 | Permessi/ruolo `dpo` | `permissions` ha 0 righe in sviluppo, Spatie lancia `PermissionDoesNotExist` (L: tinker in lettura); `canAccessPanel` richiede il ruolo `gdpr::admin` (`BaseUser.php` 319-335, S); il ruolo `dpo` non esiste (L) | sez. 4, D1 |
| RV-14 | Etichette enum in `data_subject_request.php` chiave `type.<valore>` | `EnumTrait.php` righe 16-28 + `TransTrait::getKeyTransClass()` righe 54-70 (S): un file per enum, chiavi `values.<valore>.label` | sez. 2 |
| RV-15 | Widget che estende `Filament\Widgets\StatsOverviewWidget` | esiste `XotBaseStatsOverviewWidget` (L: `ls`); regola "mai estendere Filament direttamente" | sez. 5 |
| RV-16 | Motivo del luogo dei test non provato; tabella nel DB scratch | `pest-scratch-db.sh` righe 37-43 clona solo tabelle esistenti in sviluppo (S); `Gdpr/tests/TestCase.php` usa SQLite | sez. 6 |
| RV-17 | Riga di attivita' senza limite sui dati | `LogActivityAction` salva `properties` cosi' come arrivano (S): nome/email/`outcome` finirebbero nel log | sez. 3 Actions, test 10 |
| RV-18 | Proroga "entro il primo mese" non imposta | nota DCP-176 in `dcp-140` vs R5 | sez. 2 R5, D4 |

### 7.2 Confermato vero (non toccato)
Pannello `gdpr::admin`, path `gdpr/admin` (L: `route:list` e tinker). Versioni Filament 5.10.1, Livewire 4.4.7, Laravel 13.35.0, blueprint 2.4.0 (S: `composer.lock`). Connessione `gdpr` -> database `fixcity_data`, MariaDB 11.8.6 (L). `users.id` `varchar(36)` in `fixcity_user`, `consents.id` `uuid` (L). Righe di `XotBaseMigration` 294, 320 e 366-385 (S). `GdprBasePolicy::before()` restituisce `true` al super admin e va sovrascritta (S). Helper di test `assertActionHidden/Visible/Halted/DoesNotExist`, `assertFormFieldDoesNotExist`, `filterTable`, `assertTableBulkActionHidden` (S). Date di R1 (L: Carbon). `->options(Enum::class)` e `Action::authorize()` esistono (S). `orderByRaw(... $direction)` della colonna e' sicuro: direzione normalizzata in `CanSortRecords.php` riga 94 (S).

### 7.3 Parti speculative: rimandabili (non cancellate)
Il minimo per l'art. 12 e': registrare (tipo, canale, richiedente, data di ricevimento), scadenzare (R1, proroga se D4), tracciare l'esito (stato, `completed_at`, `outcome`, `refusal_basis`), con audit. Sono **rimandabili**: widget di sezione 5; stato `identity_check` (derivabile da `identity_verified_at`); riga di attivita' per transizione (consigliata, non richiesta); ruolo `dpo` e seeder dedicato (basta `gdpr::admin`); `strictAuthorization()`; colonne `assigned_to`, `identity_verification_method`, `notes`; indici su `status`, `requester_email`, `user_id` (poche righe: un ordinamento senza indice basta; resta l'indice su `due_at`); modulo pubblico per il cittadino (D2, gia' fase successiva).

### 7.4 Elenco esatto di cio' che richiede l'approvazione dell'utente
Nuova tabella `data_subject_requests`, connessione `gdpr`, database `fixcity_data` (MariaDB), un solo file `Modules/Gdpr/database/migrations/<timestamp>_create_data_subject_requests_table.php` (XotBaseMigration), **scritto ma non eseguito** sul database di sviluppo prima del si.
| Colonna | Tipo | Null / default | Indice | Note |
|---|---|---|---|---|
| `id` | uuid | PK | primaria | `HasUuids` |
| `type` | string(20) | no | no | enum a 6 valori |
| `status` | string(20) | no, `received` | `status` (rimandabile) | enum a 6 valori |
| `channel` | string(20) | no | no | enum a 5 valori |
| `requester_name` | string(255) | no | no | D6 |
| `requester_email` | string(191) | si | `requester_email` (rimandabile) | D6 |
| `user_id` | string(36) | si | `user_id` (rimandabile) | senza chiave esterna (altro database) |
| `received_at` | timestamp | no | no | |
| `due_at` | date | no | `due_at` | calcolata (R1) |
| `extended_until` | date | si | no | D4 |
| `extension_reason` | text | si | no | D4 |
| `identity_verified_at` | timestamp | si | no | D3 |
| `identity_verification_method` | string(255) | si | no | D3 (rimandabile) |
| `assigned_to` | string(36) | si | no | D1 (rimandabile) |
| `completed_at` | timestamp | si | no | |
| `outcome` | text | si | no | |
| `refusal_basis` | text | si | no | obbligatoria se rifiutata (art. 12 par. 4) |
| `notes` | text | si | no | (rimandabile) |
| `created_at`, `updated_at` | timestamp | si | no | `updateTimestamps()` |
| `created_by`, `updated_by` | uuid | si | no | `updateTimestamps()`, senza vincolo |
In tutto 22 colonne (18 proprie + 4 di audit; nessuna `deleted_at`/`deleted_by`). Se si tolgono le colonne e gli indici rimandabili restano 19 colonne e un solo indice oltre alla chiave. **Dati (non schema):** 4 righe in `fixcity_user.permissions` (`data_subject_request.viewAny|view|create|update`, guard `web`) assegnate al ruolo esistente `gdpr::admin`; nessun ruolo nuovo salvo D1. **Menu:** una voce, gruppo `GDPR`, icona `heroicon-o-inbox-arrow-down`, ordine da fissare con `lang` (`consent` usa 62); pannello e rotte non cambiano (`gdpr/admin/data-subject-requests`). **File lang** (non schema): 4 (resource) + 12 (3 enum) = 16 file in it, en, de, es.

### 7.5 D1-D7: domanda per l'utente (una riga)
| # | Default proposto | Domanda |
|---|---|---|
| D1 | permessi `data_subject_request.*` al ruolo `gdpr::admin` | Chi (ruolo e persone) vede e gestisce il registro, e c'e' gia' un DPO nominato (DEC-06)? |
| D2 | solo il personale registra (PEC, email, sportello, posta) | Le richieste le registra solo il personale o serve anche un modulo per il cittadino? |
| D3 | senza `identity_verified_at` non si evade | Per evadere serve sempre la verifica dell'identita', e con quale metodo ammesso? |
| D4 | proroga fino a 3 mesi totali con motivazione, registrabile solo entro il primo mese | Si usa la proroga dell'art. 12 par. 3 e chi la puo' registrare? |
| D5 | nessuna cancellazione del registro | Per quanto tempo si conserva il registro (nessun valore proposto, lo decide il DPO, DCP-141)? |
| D6 | nome ed email come testo, `user_id` facoltativo | Si possono registrare nome ed email del richiedente (va detto nell'informativa)? |
| D7 | cancellazione/anonimizzazione fuori dal registro | Confermi che l'esecuzione della cancellazione e il destino dei ticket restano fuori (DEC-10)? |

### 7.6 Non verificato
Il parere del DPO o di un legale su tutte le D e sul modo di contare il mese (R1). Il testo del Reg. 1182/71 e delle linee guida EDPB (non letti). Gli URL `filamentphp.com/docs/5.x` (non aperti, `search-docs` non raggiungibile). Il comportamento a runtime di RV-08, RV-09 e RV-10 (ricavato dal sorgente, nessun test eseguito). Che `(require $path)->up()` funzioni sul database scratch (RV-16). Il layout esatto prodotto dal generatore con `--no-interaction` (non lanciato). Che `LogActivityAction` accetti un `subject` di un'altra connessione senza problemi. Nessuna verifica nel browser.
