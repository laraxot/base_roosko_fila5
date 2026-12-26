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
- Dettaglio ownership: [project-sustainability-privacy.md](raccolta-sicurezza.md#project-sustainability-privacy-fdb0cbb5b2)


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
- [README Modulo Gdpr](../../README.md)
- [Consent Management System](raccolta-funzionalita-parte-a.md#consents-4dfe1a24ec)
- [GDPR Compliance Guide](./gdpr-compliance.md)
- [Testing Guidelines](raccolta-verifiche-parte-a.md#testing-guidelines-5909fc696e)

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
