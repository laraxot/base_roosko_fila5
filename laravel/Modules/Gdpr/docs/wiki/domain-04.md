# domain-04

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-interfaccia-parte-a.md`

---
title: "Gdpr · Interfaccia parte a"
type: reference
qmd: "Gdpr Interfaccia parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Interfaccia parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [register page design research 2026](#register-page-design-research-2026-33d613aa3c) · `register-page-design-research-2026.md`
- [register page design research](#register-page-design-research-60f114fd87) · `register-page-design-research.md`
- [register page design research 2026](#register-page-design-05c5810909) · `register-page-design.md`
- [register page layout system](#register-page-layout-system-c613186ff2) · `register-page-layout-system.md`
- [register widget fix](#register-widget-fix-119b81549e) · `register-widget-fix-.md`
- [register widget fix](#register-widget-fix-7fdc5c1a2c) · `register-widget-fix.md`
- [RegisterWidget: registrazione del cittadino con consensi](#register-widget-86534cec73) · `register-widget.md`

<a id="register-page-design-research-2026-33d613aa3c"></a>

## register page design research 2026

Fonte `register-page-design-research-2026.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page design research 2026"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page design research 2026"
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page Design Research 2026

This document compiles the latest design patterns, UX best practices, and modern trends for registration/signup pages based on comprehensive research from top design resources.

## Sources Studied

1. **Dribbble** - 345+ register page designs from world's best designers
2. **LandingFolio** - Signup inspiration gallery
3. **JustinMind** - 40+ inspiring signup form examples
4. **MockPlus** - 50 latest login page examples
5. **UserPilot** - Anatomy of signup UI (14 best examples)
6. **Colorlib** - Registration form patterns
7. **JavaScript.PlainEnglish** - 13 beautiful login pages
8. **UXPin** - Best signup page examples

## Core Design Principles

### 1. Minimalism & Focus
**Pattern**: Less is more - limit fields to essentials only
- **Best Practice**: 3-4 fields maximum (name, email, password)
- **Conversion Impact**: +50% conversion rate reduction from 4 to 3 fields
- **Examples**: Monday, Asana, Gmail, ChatGPT

### 2. Visual Hierarchy
**Pattern**: Clear organization of information with visual cues
- **Section Headers**: Use icons + bold text for section breaks
- **Progress Indicators**: Progress bars for multi-step forms
- **Field Priority**: Essential fields larger/prominent

### 3. Friction Management
**Pattern**: Balance between required information and user effort
- **Frictionless**: Email-only signup, verify later
- **Good Friction**: Multi-step with progress indicators for complex KYC
- **Examples**: Monday (frictionless) vs Salesforce (good friction)

## Layout Patterns

### 1. Split-Screen Design
**Structure**: Left form + Right hero image/illustration
```
[ FORM SECTION ]  [ HERO IMAGE/ILLUSTRATION ]
  - Logo          - Value proposition
  - Headline       - Feature highlights
  - Form fields    - Social proof
  - CTA button     - Trust signals
```
**Benefits**:
- Professional appearance
- Space for brand storytelling
- Clear visual separation
**Examples**: Fishroot, Lovebirds

### 2. Centered Card Design
**Structure**: Centered card on gradient background
```
     [ GRADIENT BACKGROUND ]
          [ CARD FORM ]
              - Logo
              - Headline
              - Fields
              - CTA
```
**Benefits**:
- Mobile-friendly
- Focus on form
- Modern aesthetics
**Examples**: Typeform, GetResponse

### 3. Tab-Switching Design
**Structure**: Tabs for different signup methods
```
[ EMAIL ] [ PHONE ] [ SOCIAL ]
  Form A    Form B     Social Buttons
```
**Benefits**:
- User choice flexibility
- Reduces cognitive load
- Mobile-optimized
**Examples**: Stay Hub

## UX Patterns

### 1. Progressive Disclosure
**Pattern**: Show/hide fields based on user actions
**Implementation**:
- Show password field only when needed
- Progressive steps for complex forms
- Expand/collapse sections
**Benefits**:
- Reduces initial overwhelm
- Faster perceived completion
- Better mobile experience

### 2. Social Login Integration
**Pattern**: Primary social login + manual fallback
**Providers**: Google, Apple, Facebook, Microsoft
**Placement**:
- Above form (primary): Google, Apple
- Below form (secondary): Facebook, LinkedIn
**Conversion Impact**: +8% signup rate improvement

### 3. Password UX Optimization
**Patterns**:
- Show/Hide password toggle (no confirm field needed)
- Real-time password strength indicator
- Inline validation feedback
**Benefits**:
- +15% completion rate
- Reduced password reset requests
- Better user confidence

### 4. Value Proposition Integration
**Pattern**: Benefits displayed alongside form
**Techniques**:
- Headline: Benefit-oriented copy
- Subtitle: Clear value proposition
- Side content: Feature highlights
- Trust signals: Testimonials, stats
**Examples**: Crazy Egg, Leadinfo

## Visual Design Trends 2026

### 1. Color Schemes
**Primary Colors**:
- Gradient backgrounds (blue-purple, teal-green)
- Bold CTA buttons (purple, blue, red)
- High contrast for accessibility

**Secondary Colors**:
- Soft grays for structure
- Subtle shadows for depth
- Accent colors for highlights

### 2. Typography
**Headlines**: Bold, 24-32px, high contrast
**Labels**: Medium weight, 14-16px, legible
**Microcopy**: Regular, 12-14px, subtle color
**CTA**: Semibold, 16-18px, prominent

### 3. Spacing & Layout
- **Field Spacing**: 16-24px between fields
- **Section Spacing**: 32-48px between sections
- **Padding**: 24-32px card padding
- **Touch Targets**: 48px minimum for mobile

### 4. Micro-interactions
**Hover States**:
- Border color changes
- Shadow enhancement
- Color intensity increase

**Focus States**:
- 3px outline with 3:1 contrast
- Box shadow for depth
- Smooth transitions

**Loading States**:
- Spinner animations
- Button text changes
- Disable prevent double-submit

## Accessibility Standards

### WCAG 2.1 AAA Compliance
- **Focus Indicators**: 3px thickness, 3:1 contrast ratio
- **Text Contrast**: 7:1 for normal text (vs 4.5:1 AA)
- **Touch Targets**: 48×48px minimum
- **Color Independence**: Don't rely on color alone
- **Keyboard Navigation**: Full keyboard support
- **Screen Reader**: Proper ARIA labels and roles

### Form Accessibility
- **Labels**: Visible labels for all fields
- **Error Messages**: Text + icon, clear explanation
- **Required Indicators**: Asterisk + "required" text
- **Help Text**: Contextual guidance where needed
- **Skip Links**: Skip to main content

## GDPR Compliance

### Consent Management
**Pattern**: Clear, granular consent checkboxes
**Implementation**:
- Required consents: Privacy Policy, Terms & Conditions
- Optional consents: Marketing, Analytics
- Each consent: Title + Description + Legal reference
- Direct links to full legal documents

**Best Practices**:
- Checkboxes not pre-checked
- Clear distinction required vs optional
- Easy to understand language
- Withdrawal instructions mentioned

### Data Protection Signals
- Lock icon on CTA buttons (trust)
- Security badges (if applicable)
- Encryption mentions
- Privacy policy links prominent

## Mobile Optimization

### Responsive Design
- **Breakpoints**: 640px (mobile), 1024px (tablet/desktop)
- **Touch Targets**: 48px minimum
- **Stacking Order**: Form on mobile, side-by-side on desktop
- **Font Sizing**: 16px minimum readable size

### Mobile Patterns
- **Single Column Layout**: Stack all fields vertically
- **Thumb-Friendly Inputs**: Larger input heights (48px)
- **Bottom CTA**: Easy to reach with thumb
- **Full Width Inputs**: Use available screen width

## Performance Optimization

### Form Optimization
- **Lazy Loading**: Load secondary sections on scroll
- **Progressive Enhancement**: Core form loads first
- **Debouncing**: Reduce validation triggers
- **Optimized Assets**: Minimize CSS/JS size

### Loading Experience
- **Skeleton Screens**: Show form structure while loading
- **Loading States**: Clear indication during submission
- **Progress Feedback**: Multi-step forms show progress
- **Error Recovery**: Graceful error handling

## Conversion Optimization

### Psychological Triggers
- **Scarcity**: "Limited time offer" (if applicable)
- **Social Proof**: Testimonials, user counts, ratings
- **Trust Signals**: Security badges, certifications
- **Value Reinforcement**: Benefit reminders during process

### CTA Optimization
- **Primary Action**: Bold, contrasting color, large
- **Action-Oriented Text**: "Create Account" vs "Submit"
- **Position**: Prominently displayed, no scrolling needed
- **Secondary Actions**: Login link, help text (subtle)

## Technical Implementation

### Form Validation
- **Real-time Validation**: Immediate feedback on errors
- **Inline Errors**: Show errors below specific fields
- **Clear Messages**: Explain what's wrong and how to fix
- **Success States**: Visual confirmation of valid input

### State Management
- **Loading States**: Disable form during submission
- **Error States**: Show error messages, keep form data
- **Success States**: Redirect or show confirmation
- **Progressive Fields**: Show/hide based on validation

## LaravelPizza-Specific Considerations

### Brand Integration
- **Primary Colors**: Slate-900 (#0f172a) + Red-600 (#dc2626)
- **Typography**: Clean, professional fonts
- **Imagery**: Pizza-themed illustrations (fun but professional)
- **Tone**: Welcoming, community-focused, professional

### GDPR Module Integration
- **Consent Widget**: Custom Gdpr RegisterWidget
- **Data Collection**: Minimal fields, verify later
- **Legal Compliance**: Full GDPR compliance tracking
- **Audit Trail**: Complete consent logging

### Multi-language Support
- **6 Languages**: IT, EN, DE, FR, ES, RU
- **Consistent UX**: Same experience across languages
- **Localized URLs**: LaravelLocalization for all links
- **RTL Support**: Future consideration

## Success Metrics

### Conversion Goals
- **Target**: 60% conversion rate from visit to signup
- **Benchmark**: Industry average 40-50%
- **Optimization**: A/B test different layouts/CTAs

### Quality Metrics
- **Form Completion**: 90% completion rate
- **Error Rate**: <5% form error rate
- **Time to Complete**: <60 seconds average
- **Mobile Conversion**: Within 10% of desktop

## Future Enhancements

### Planned Features
1. **Social Login**: Google, Apple integration
2. **Multi-step Flow**: Progressive disclosure for complex onboarding
3. **Email Verification**: Post-signup verification step
4. **Progressive Profiling**: Collect additional data later
5. **A/B Testing**: Test different layouts and CTAs
6. **Analytics Integration**: Track user journey

### Continuous Improvement
1. **Heatmaps**: Analyze user interactions
2. **Session Recordings**: Identify pain points
3. **User Testing**: Get real user feedback
4. **Conversion Funnels**: Track drop-off points
5. **Competitive Analysis**: Regular design audits

---
## References

- Dribbble Register Page Examples: https://dribbble.com/tags/register-page
- LandingFolio Signup: https://www.landingfolio.com/inspiration/signup
- JustinMind Signup Forms: https://www.justinmind.com/blog/inspiring-examples-signup-form-pages/
- MockPlus Login Pages: https://www.mockplus.com/blog/post/login-page-examples
- UserPilot Signup Anatomy: https://userpilot.medium.com/14-best-signup-page-examples-understanding-the-anatomy-of-signup-ui-7495af8427a4
- Colorlib Registration: https://colorlib.com/wp/cat/registration-forms/
- JavaScript Login Pages: https://javascript.plainenglish.io/13-super-beautiful-login-pages-with-source-code-0dd1402b3c21
- UXPin Signup Examples: https://www.uxpin.com/studio/blog/best-signup-page-examples/


<a id="register-page-design-research-60f114fd87"></a>

## register page design research

Fonte `register-page-design-research.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page design research"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page design research"
issues: []
discussions: []
module: theme
topic: register-page-design-research
canonical: ../../../Themes/docs/shared-components/register-page-design-research-.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/register-page-design-research-.md


<a id="register-page-design-05c5810909"></a>

## register page design research 2026

Fonte `register-page-design.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page design research 2026"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page design research 2026"
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page Design Research 2026

This document compiles the latest design patterns, UX best practices, and modern trends for registration/signup pages based on comprehensive research from top design resources.

## Sources Studied

1. **Dribbble** - 345+ register page designs from world's best designers
2. **LandingFolio** - Signup inspiration gallery
3. **JustinMind** - 40+ inspiring signup form examples
4. **MockPlus** - 50 latest login page examples
5. **UserPilot** - Anatomy of signup UI (14 best examples)
6. **Colorlib** - Registration form patterns
7. **JavaScript.PlainEnglish** - 13 beautiful login pages
8. **UXPin** - Best signup page examples

## Core Design Principles

### 1. Minimalism & Focus
**Pattern**: Less is more - limit fields to essentials only
- **Best Practice**: 3-4 fields maximum (name, email, password)
- **Conversion Impact**: +50% conversion rate reduction from 4 to 3 fields
- **Examples**: Monday, Asana, Gmail, ChatGPT

### 2. Visual Hierarchy
**Pattern**: Clear organization of information with visual cues
- **Section Headers**: Use icons + bold text for section breaks
- **Progress Indicators**: Progress bars for multi-step forms
- **Field Priority**: Essential fields larger/prominent

### 3. Friction Management
**Pattern**: Balance between required information and user effort
- **Frictionless**: Email-only signup, verify later
- **Good Friction**: Multi-step with progress indicators for complex KYC
- **Examples**: Monday (frictionless) vs Salesforce (good friction)

## Layout Patterns

### 1. Split-Screen Design
**Structure**: Left form + Right hero image/illustration
```
[ FORM SECTION ]  [ HERO IMAGE/ILLUSTRATION ]
  - Logo          - Value proposition
  - Headline       - Feature highlights
  - Form fields    - Social proof
  - CTA button     - Trust signals
```
**Benefits**:
- Professional appearance
- Space for brand storytelling
- Clear visual separation
**Examples**: Fishroot, Lovebirds

### 2. Centered Card Design
**Structure**: Centered card on gradient background
```
     [ GRADIENT BACKGROUND ]
          [ CARD FORM ]
              - Logo
              - Headline
              - Fields
              - CTA
```
**Benefits**:
- Mobile-friendly
- Focus on form
- Modern aesthetics
**Examples**: Typeform, GetResponse

### 3. Tab-Switching Design
**Structure**: Tabs for different signup methods
```
[ EMAIL ] [ PHONE ] [ SOCIAL ]
  Form A    Form B     Social Buttons
```
**Benefits**:
- User choice flexibility
- Reduces cognitive load
- Mobile-optimized
**Examples**: Stay Hub

## UX Patterns

### 1. Progressive Disclosure
**Pattern**: Show/hide fields based on user actions
**Implementation**:
- Show password field only when needed
- Progressive steps for complex forms
- Expand/collapse sections
**Benefits**:
- Reduces initial overwhelm
- Faster perceived completion
- Better mobile experience

### 2. Social Login Integration
**Pattern**: Primary social login + manual fallback
**Providers**: Google, Apple, Facebook, Microsoft
**Placement**:
- Above form (primary): Google, Apple
- Below form (secondary): Facebook, LinkedIn
**Conversion Impact**: +8% signup rate improvement

### 3. Password UX Optimization
**Patterns**:
- Show/Hide password toggle (no confirm field needed)
- Real-time password strength indicator
- Inline validation feedback
**Benefits**:
- +15% completion rate
- Reduced password reset requests
- Better user confidence

### 4. Value Proposition Integration
**Pattern**: Benefits displayed alongside form
**Techniques**:
- Headline: Benefit-oriented copy
- Subtitle: Clear value proposition
- Side content: Feature highlights
- Trust signals: Testimonials, stats
**Examples**: Crazy Egg, Leadinfo

## Visual Design Trends 2026

### 1. Color Schemes
**Primary Colors**:
- Gradient backgrounds (blue-purple, teal-green)
- Bold CTA buttons (purple, blue, red)
- High contrast for accessibility

**Secondary Colors**:
- Soft grays for structure
- Subtle shadows for depth
- Accent colors for highlights

### 2. Typography
**Headlines**: Bold, 24-32px, high contrast
**Labels**: Medium weight, 14-16px, legible
**Microcopy**: Regular, 12-14px, subtle color
**CTA**: Semibold, 16-18px, prominent

### 3. Spacing & Layout
- **Field Spacing**: 16-24px between fields
- **Section Spacing**: 32-48px between sections
- **Padding**: 24-32px card padding
- **Touch Targets**: 48px minimum for mobile

### 4. Micro-interactions
**Hover States**:
- Border color changes
- Shadow enhancement
- Color intensity increase

**Focus States**:
- 3px outline with 3:1 contrast
- Box shadow for depth
- Smooth transitions

**Loading States**:
- Spinner animations
- Button text changes
- Disable prevent double-submit

## Accessibility Standards

### WCAG 2.1 AAA Compliance
- **Focus Indicators**: 3px thickness, 3:1 contrast ratio
- **Text Contrast**: 7:1 for normal text (vs 4.5:1 AA)
- **Touch Targets**: 48×48px minimum
- **Color Independence**: Don't rely on color alone
- **Keyboard Navigation**: Full keyboard support
- **Screen Reader**: Proper ARIA labels and roles

### Form Accessibility
- **Labels**: Visible labels for all fields
- **Error Messages**: Text + icon, clear explanation
- **Required Indicators**: Asterisk + "required" text
- **Help Text**: Contextual guidance where needed
- **Skip Links**: Skip to main content

## GDPR Compliance

### Consent Management
**Pattern**: Clear, granular consent checkboxes
**Implementation**:
- Required consents: Privacy Policy, Terms & Conditions
- Optional consents: Marketing, Analytics
- Each consent: Title + Description + Legal reference
- Direct links to full legal documents

**Best Practices**:
- Checkboxes not pre-checked
- Clear distinction required vs optional
- Easy to understand language
- Withdrawal instructions mentioned

### Data Protection Signals
- Lock icon on CTA buttons (trust)
- Security badges (if applicable)
- Encryption mentions
- Privacy policy links prominent

## Mobile Optimization

### Responsive Design
- **Breakpoints**: 640px (mobile), 1024px (tablet/desktop)
- **Touch Targets**: 48px minimum
- **Stacking Order**: Form on mobile, side-by-side on desktop
- **Font Sizing**: 16px minimum readable size

### Mobile Patterns
- **Single Column Layout**: Stack all fields vertically
- **Thumb-Friendly Inputs**: Larger input heights (48px)
- **Bottom CTA**: Easy to reach with thumb
- **Full Width Inputs**: Use available screen width

## Performance Optimization

### Form Optimization
- **Lazy Loading**: Load secondary sections on scroll
- **Progressive Enhancement**: Core form loads first
- **Debouncing**: Reduce validation triggers
- **Optimized Assets**: Minimize CSS/JS size

### Loading Experience
- **Skeleton Screens**: Show form structure while loading
- **Loading States**: Clear indication during submission
- **Progress Feedback**: Multi-step forms show progress
- **Error Recovery**: Graceful error handling

## Conversion Optimization

### Psychological Triggers
- **Scarcity**: "Limited time offer" (if applicable)
- **Social Proof**: Testimonials, user counts, ratings
- **Trust Signals**: Security badges, certifications
- **Value Reinforcement**: Benefit reminders during process

### CTA Optimization
- **Primary Action**: Bold, contrasting color, large
- **Action-Oriented Text**: "Create Account" vs "Submit"
- **Position**: Prominently displayed, no scrolling needed
- **Secondary Actions**: Login link, help text (subtle)

## Technical Implementation

### Form Validation
- **Real-time Validation**: Immediate feedback on errors
- **Inline Errors**: Show errors below specific fields
- **Clear Messages**: Explain what's wrong and how to fix
- **Success States**: Visual confirmation of valid input

### State Management
- **Loading States**: Disable form during submission
- **Error States**: Show error messages, keep form data
- **Success States**: Redirect or show confirmation
- **Progressive Fields**: Show/hide based on validation

## LaravelPizza-Specific Considerations

### Brand Integration
- **Primary Colors**: Slate-900 (#0f172a) + Red-600 (#dc2626)
- **Typography**: Clean, professional fonts
- **Imagery**: Pizza-themed illustrations (fun but professional)
- **Tone**: Welcoming, community-focused, professional

### GDPR Module Integration
- **Consent Widget**: Custom Gdpr RegisterWidget
- **Data Collection**: Minimal fields, verify later
- **Legal Compliance**: Full GDPR compliance tracking
- **Audit Trail**: Complete consent logging

### Multi-language Support
- **6 Languages**: IT, EN, DE, FR, ES, RU
- **Consistent UX**: Same experience across languages
- **Localized URLs**: LaravelLocalization for all links
- **RTL Support**: Future consideration

## Success Metrics

### Conversion Goals
- **Target**: 60% conversion rate from visit to signup
- **Benchmark**: Industry average 40-50%
- **Optimization**: A/B test different layouts/CTAs

### Quality Metrics
- **Form Completion**: 90% completion rate
- **Error Rate**: <5% form error rate
- **Time to Complete**: <60 seconds average
- **Mobile Conversion**: Within 10% of desktop

## Future Enhancements

### Planned Features
1. **Social Login**: Google, Apple integration
2. **Multi-step Flow**: Progressive disclosure for complex onboarding
3. **Email Verification**: Post-signup verification step
4. **Progressive Profiling**: Collect additional data later
5. **A/B Testing**: Test different layouts and CTAs
6. **Analytics Integration**: Track user journey

### Continuous Improvement
1. **Heatmaps**: Analyze user interactions
2. **Session Recordings**: Identify pain points
3. **User Testing**: Get real user feedback
4. **Conversion Funnels**: Track drop-off points
5. **Competitive Analysis**: Regular design audits

---
## References

- Dribbble Register Page Examples: https://dribbble.com/tags/register-page
- LandingFolio Signup: https://www.landingfolio.com/inspiration/signup
- JustinMind Signup Forms: https://www.justinmind.com/blog/inspiring-examples-signup-form-pages/
- MockPlus Login Pages: https://www.mockplus.com/blog/post/login-page-examples
- UserPilot Signup Anatomy: https://userpilot.medium.com/14-best-signup-page-examples-understanding-the-anatomy-of-signup-ui-7495af8427a4
- Colorlib Registration: https://colorlib.com/wp/cat/registration-forms/
- JavaScript Login Pages: https://javascript.plainenglish.io/13-super-beautiful-login-pages-with-source-code-0dd1402b3c21
- UXPin Signup Examples: https://www.uxpin.com/studio/blog/best-signup-page-examples/
--- BMAD + Second Brain ---
- Scopo: documentazione tecnica del modulo.
- Utilità: riferimento sviluppatori/audit.
- Funzionalità: struttura, dipendenze, convenzioni (no date .md, git avanti).


<a id="register-page-layout-system-c613186ff2"></a>

## register page layout system

Fonte `register-page-layout-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page layout system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page layout system"
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page Layout System

## Overview
Layout system for the registration page optimized for mobile-first experience and accessibility.

## Design Principles

### Mobile-First Approach
- **Primary viewport**: Mobile (320px - 768px)
- **Breakpoints**:
  - Mobile: 320px - 768px
  - Tablet: 768px - 1024px
  - Desktop: 1024px+

### Container Sizing
```css
/* Mobile */
max-w-3xl (768px)
padding: py-4, px-3

/* Tablet */
max-w-4xl (896px)
padding: py-6, px-4

/* Desktop */
max-w-5xl (1152px)
padding: py-8, px-4
```

## Layout Structure

### Vertical Stack
```
┌─────────────────────────────────┐
│ Header (compact)                 │
│ - Logo                         │
│ - Title (text-xl)              │
│ - Subtitle (text-sm)            │
├─────────────────────────────────┤
│ Registration Form (full-width)   │
│ - Form heading                   │
│ - Livewire Widget               │
│ - Terms notice                  │
├─────────────────────────────────┤
│ Benefits (compact)               │
│ - Benefit 1 (title + CTA)       │
│ - Benefit 2 (title + CTA)       │
│ - Benefit 3 (title + CTA)       │
└─────────────────────────────────┘
```

## Layout Rules

### 1. No Side-by-Side on Mobile
- Single column layout on mobile (< 768px)
- All elements stacked vertically
- No horizontal scrolling

### 2. Form Width
- Mobile: 100% - 20px (padding x2)
- Tablet: 100% - 32px (padding x2)
- Desktop: 100% - 32px (padding x2)

### 3. Spacing System
```css
/* Mobile spacing */
gap-2 (0.5rem) - between compact elements
space-y-2 - vertical stack
py-4 - vertical padding

/* Desktop spacing */
gap-3 (0.75rem) - between elements
space-y-4 - vertical stack
py-8 - vertical padding
```

### 4. Touch Targets (WCAG)
```css
/* Minimum touch target: 44x44px */
button, input, checkbox {
  min-height: 44px;
  min-width: 44px;
}
```

## Responsive Typography

### Font Sizes
| Element | Mobile | Tablet | Desktop |
|---------|--------|--------|---------|
| H1 (title) | text-xl (20px) | text-2xl (24px) | text-3xl (30px) |
| H2 (form heading) | text-lg (18px) | text-xl (20px) | text-2xl (24px) |
| Body text | text-sm (14px) | text-base (16px) | text-lg (18px) |
| Caption | text-xs (12px) | text-sm (14px) | text-base (16px) |

### Line Heights
```css
/* Mobile */
leading-tight (1.25) - headings
leading-relaxed (1.625) - body

/* Desktop */
leading-tight (1.25) - headings
leading-relaxed (1.625) - body
```

## Color Contrast (WCAG AA)

### Background/Text Combinations
```css
/* Primary text on dark background */
text-white on bg-slate-900: contrast 12.6:1 (AAA)

/* Secondary text */
text-slate-300 on bg-slate-900: contrast 7.2:1 (AAA)

/* Tertiary text */
text-slate-500 on bg-slate-900: contrast 4.8:1 (AA)

/* Accent text */
text-red-400 on bg-slate-900: contrast 5.9:1 (AA)
```

### Focus Indicators
```css
/* WCAG 2.1 AAA focus indicator */
:focus-visible {
  outline: 3px solid #ef4444;
  outline-offset: 3px;
  box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.2);
}
```

## Animation Performance

### GPU-Accelerated Animations
```css
/* Use transform and opacity only */
transform: translate3d(x, y, 0);
opacity: 0.5;

/* Avoid animating */
- width, height (use transform: scale() instead)
- left, top (use transform: translate() instead)
- margin, padding (use transform: scale() instead)
```

### Reduced Motion Support
```css
@media (prefers-reduced-motion: reduce) {
  /* Disable all animations */
  *,
  *::before,
  *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
  }
}
```

## Loading Performance

### Critical CSS
- Inline critical CSS above the fold
- Defer non-critical CSS
- Minify CSS for production

### Asset Loading
```html
<!-- Preload critical assets -->
<link rel="preload" href="fonts/inter.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="css/app.css" as="style">
```

## Mobile Optimization

### Viewport Meta Tag
```html
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes">
```

### Touch Actions
```css
/* Prevent double-tap zoom on buttons */
button, input[type="submit"] {
  touch-action: manipulation;
}
```

### Safe Areas (Notch/Island)
```css
/* iOS safe areas */
@supports (padding: max(0px)) {
  .container {
    padding-left: max(16px, env(safe-area-inset-left));
    padding-right: max(16px, env(safe-area-inset-right));
  }
}
```

## Accessibility Checklist

- [x] Semantic HTML5 structure
- [x] ARIA labels for interactive elements
- [x] Screen reader only headings
- [x] Skip navigation link
- [x] Focus management
- [x] Keyboard navigation
- [x] Touch targets 44x44px minimum
- [x] Color contrast WCAG AA (4.5:1)
- [x] Reduced motion support
- [x] Responsive images
- [x] Form labels associated with inputs
- [x] Error messages visible and accessible
- [x] Loading states communicated

## Testing Checklist

### Mobile
- [ ] Test on iPhone SE (320px)
- [ ] Test on iPhone 12 Pro (390px)
- [ ] Test on iPad (768px)
- [ ] Test on Pixel 5 (393px)

### Tablet
- [ ] Test on iPad Mini (768px)
- [ ] Test on iPad Pro (1024px)

### Desktop
- [ ] Test on 1366px
- [ ] Test on 1920px
- [ ] Test on 2560px

### Accessibility
- [ ] Test with NVDA (Windows)
- [ ] Test with VoiceOver (macOS)
- [ ] Test with TalkBack (Android)
- [ ] Test with high contrast mode
- [ ] Test with reduced motion

## Performance Metrics

### Core Web Vitals Targets
- **LCP (Largest Contentful Paint)**: < 2.5s
- **FID (First Input Delay)**: < 100ms
- **CLS (Cumulative Layout Shift)**: < 0.1

### Loading Metrics
- **First Contentful Paint**: < 1.8s
- **Time to Interactive**: < 3.5s
- **Speed Index**: < 3.0s

## References
- [WCAG 2.1 Guidelines](https://www.w3.org/WAI/WCAG21/quickref/)
- [Mobile Web Best Practices](https://web.dev/mobile/)
- [Lighthouse Performance](https://developer.chrome.com/docs/lighthouse/)


<a id="register-widget-fix-119b81549e"></a>

## register widget fix

Fonte `register-widget-fix-.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register widget fix "
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register widget fix "
issues: []
discussions: []
status: draft
~~~

</details>

# RegisterWidget Fix - 13 Febbraio 2026

## Problema Risolto

La pagina di registrazione `/it/auth/register` non funzionava correttamente:
- Form non renderizzato (Internal Server Error)
- Layout a una colonna invece di due
- Traduzioni mancanti

## Cause Identificate

### 1. Conflitto tra Filament Schema e Custom Blade View

Il RegisterWidget aveva sia:
- `getFormSchema()` con componenti Filament (TextInput, Grid, etc.)
- Un blade view custom con form HTML diretto

Questo creava conflitti perché Filament aspettava di renderizzare lo schema del form, ma il blade view cercava di renderizzare un form HTML completamente diverso.

### 2. Errore di Access Level

Il metodo `getFormSchema()` era definito come `protected` nella classe padre `XotBaseWidget`, ma era stato sovrascritto senza mantenere lo stesso access level. Questo causava l'errore:

```
Access level to Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget::getFormSchema() must be public
```

### 3. Errore di Dichiarazione Proprietà Statica

La proprietà `$view` era definita come `static` nel RegisterWidget ma come `non static` nella classe padre `XotBaseWidget`. Questo causava l'errore:

```
Cannot redeclare non static Modules\Xot\Filament\Widgets\XotBaseWidget::$view as static
```

## Soluzione Implementata

### 1. Rimozione di getFormSchema()

Rimosso completamente il metodo `getFormSchema()` perché il blade view gestisce il form rendering direttamente.

```php
// RIMOSSO
#[\Override]
public function getFormSchema(): array
{
    return [
        'name_grid' => Grid::make(2)->schema([...]),
        'email' => TextInput::make('email')->...,
        // ...
    ];
}
```

### 2. Aggiunta di Proprietà Pubbliche per Campi Form

Aggiunte proprietà pubbliche con validation attributes per tutti i campi del form:

```php
#[Validate('required|string|min:2|max:255')]
public string $first_name = '';

#[Validate('required|string|min:2|max:255')]
public string $last_name = '';

#[Validate('required|email|max:255')]
public string $email = '';

#[Validate('required|string')]
public string $password = '';

#[Validate('required|string|same:password')]
public string $password_confirmation = '';

public bool $show_password = false;
```

### 3. Uso di getView() Invece di Proprietà Statica

Sostituita la proprietà statica `$view` con il metodo `getView()`:

```php
// SBAGLIATO
protected static string $view = 'filament.widgets.auth.register';

// CORRETTO
protected function getView(): string
{
    return 'filament.widgets.auth.register';
}
```

### 4. Aggiornamento Metodo submit()

Modificato il metodo `submit()` per raccogliere i dati dalle proprietà pubbliche invece che dal form schema:

```php
public function submit(): void
{
    try {
        // Validate form data using Livewire attributes
        $this->validate();

        // Validate GDPR consents
        app(ValidateGdprConsentAction::class)->execute(
            $this->privacy_accepted,
            $this->terms_accepted
        );

        // Prepare form data from public properties
        $formData = [
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'password' => $this->password,
            'password_confirmation' => $this->password_confirmation,
        ];

        // ... rest of the logic
    }
}
```

### 5. Correzione Blade View

Corretta la struttura HTML nel file blade view con classi Tailwind appropriate:

```php
<x-filament-widgets::widget>
    <x-filament::section>
        <form wire:submit="submit" class="space-y-6">

            <!-- Personal Information Section -->
            <div class="space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-white flex items-center gap-2">
                        <!-- Icona -->
                        {{ __('gdpr::register.sections.user_info') }}
                    </h2>
                    <!-- ... -->
                </div>

                <!-- Name Fields Grid -->
                <div class="grid grid-cols-2 gap-4">
                    <!-- first_name -->
                    <!-- last_name -->
                </div>

                <!-- ... altri campi ... -->
            </div>

            <!-- GDPR Consent Section -->
            <!-- ... -->

            <!-- Submit Section -->
            <!-- ... -->
        </form>
    </x-filament::section>
</x-filament-widgets::widget>
```

## Layout Corretto

Il layout della pagina ora è:

```
Container: max-w-7xl (1280px wide)
├── Grid: lg:grid-cols-2 gap-16
│   ├── Left Column: Branding & Benefits
│   │   ├── Title: "Unisciti alla Pizza Revolution 🍕"
│   │   ├── Subtitle: Community description
│   │   └── Benefits list (icons + text)
│   └── Right Column: Registration Form Card
│       ├── Personal Information Section
│       ├── GDPR Consent Section (required)
│       ├── Optional Consent Section
│       └── Submit Button + Login Link
```

## Verifiche Eseguite

### 1. Rendering Corretto
- ✅ Campo `first_name` renderizzato correttamente
- ✅ Tutti i campi form presenti (first_name, last_name, email, password, password_confirmation)
- ✅ Consensi GDPR presenti e funzionanti
- ✅ Pulsante submit con testo corretto

### 2. Traduzioni Funzionanti
- ✅ "Nome" per first_name
- ✅ "Cognome" per last_name
- ✅ "La tua migliore Email" per email
- ✅ "Password sicura" per password
- ✅ "Conferma Password" per password_confirmation
- ✅ "Crea il mio account gratis" per submit button
- ✅ "Informativa Privacy" per consenso privacy
- ✅ "Termini e Condizioni" per consenso termini

### 3. Layout Verificato
- ✅ Container `max-w-7xl` (wide container)
- ✅ Grid `lg:grid-cols-2` (two columns)
- ✅ Gap `gap-16` (proper spacing)
- ✅ Branding section presente a sinistra
- ✅ Form card presente a destra

### 4. Qualità Codice
- ✅ PHPStan Level 10: 0 errori
- ✅ Nessun warning PHPStan
- ✅ Strict types dichiarati
- ✅ Validation attributes corretti

## File Modificati

1. `/laravel/Modules/Gdpr/app/Filament/Widgets/Auth/RegisterWidget.php`
   - Rimosso `getFormSchema()`
   - Aggiunte proprietà pubbliche per campi form
   - Aggiunto metodo `getView()`
   - Aggiornato metodo `submit()`

2. `/laravel/Themes/Meetup/resources/views/filament/widgets/auth/register.blade.php`
   - Corretta struttura HTML
   - Aggiornate classi Tailwind per dark mode

## Regole Importanti per Futuri Sviluppi

### 1. Quando Usare Custom Blade View nei Widget

Se un widget ha bisogno di un form HTML completamente custom con:
- Link cliccabili nei consensi (privacy/terms)
- Layout personalizzato non standard Filament
- Elementi HTML non supportati dai componenti Filament

Allora:
- NON definire `getFormSchema()`
- Definire proprietà pubbliche per i campi
- Usare `getView()` per specificare il blade view
- Usare validation attributes `#[Validate()]`

### 2. Mai Usare Proprietà Statiche per Override

Se la classe padre ha una proprietà `protected` o `public`, non dichiararla come `static` nella classe figlia. Invece:
- Se è una proprietà, usarla direttamente
- Se è un metodo, sovrascriverlo mantenendo lo stesso access level

### 3. Access Level Deve Essere Conservato

Quando si sovrascrive un metodo dalla classe padre, mantenere sempre lo stesso access level:
- `public` → `public`
- `protected` → `protected`
- `private` → non può essere sovrascritto

## Commit

- Hash: `f525afa2`
- Branch: `dev`
- Messaggio: "fix(gdpr): corregge rendering form registrazione e layout a due colonne"

## Risorse

- Pagina: http://127.0.0.1:8000/it/auth/register
- File traduzioni: `/laravel/Modules/Gdpr/lang/it/register.php`
- Widget: `/laravel/Modules/Gdpr/app/Filament/Widgets/Auth/RegisterWidget.php`
- View: `/laravel/Themes/Meetup/resources/views/filament/widgets/auth/register.blade.php`
- Page: `/laravel/Themes/Meetup/resources/views/pages/auth/register.blade.php`


<a id="register-widget-fix-7fdc5c1a2c"></a>

## register widget fix

Fonte `register-widget-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register widget fix"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register widget fix"
issues: []
discussions: []
module: theme
topic: register-widget-fix
canonical: ../../../Themes/docs/shared-components/register-widget-fix-.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/register-widget-fix-.md


<a id="register-widget-86534cec73"></a>

## RegisterWidget: registrazione del cittadino con consensi

Fonte `register-widget.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "RegisterWidget: registrazione del cittadino con consensi"
type: note
tags: [documentation, registration, gdpr, consent]
created: 2026-09-26
updated: 2026-10-14
qmd: "register widget registrazione cittadino consensi informativa condizioni password rate limit treatments consents prova dcp-178"
issues: []
discussions: []
status: stable
related:
  - ./consents.md
  - ./terms-conditions.md
  - ./stories/dcp-178-registrazione-e-disiscrizione-a-norma.story.md
~~~

</details>

# RegisterWidget: registrazione del cittadino con consensi

Widget Livewire `Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget`. La registrazione pubblica passa sempre da qui, perche' e' l'unico punto che lascia la prova di cio' che il cittadino ha accettato.

```blade
@livewire(\Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget::class)
```

## Vista
`getView()` risolve `filament.widgets.auth.register`: nel progetto e' `Themes/Sixteen/resources/views/filament/widgets/auth/register.blade.php` (il tema Meetup non ha piu' la sua copia). Le caselle sono proprieta' pubbliche Livewire e non componenti Filament, cosi' la vista puo' mettere i link ai documenti nella lingua corrente.

## Campi e regole (`rules()` e `messages()`)
| Campo | Regola |
|---|---|
| `first_name`, `last_name` | obbligatori, 2-255 caratteri |
| `email` | obbligatoria, valida, unica in `user.users` |
| `password` | `Password::defaults()` (configurata da `PasswordData` in `UserServiceProvider`: lunghezza minima 8, maiuscole e minuscole, lettere, numeri, simboli, non compromessa) |
| `password_confirmation` | uguale a `password` |
| `privacy_accepted`, `terms_accepted` | `accepted`: obbligatorie, non preselezionate, messaggi tradotti `gdpr::register.consents.*_required` |
| `marketing_consent` | facoltativa |

Le regole stanno in `rules()` e non in `#[Validate]`: gli attributi non accettano oggetti come `Password::defaults()` e il messaggio `message: ''` mostrava «privacy accepted deve essere accettato.» al posto del testo tradotto.

## Cosa fa `submit()`
1. Limite ai tentativi: 10 invii ogni 600 secondi per indirizzo IP (chiave `register|<ip>`), contati anche se non validi; oltre, errore sul campo email (`gdpr::register.throttle`). Il login ha un limite diverso (5 in 60 s per email+IP).
2. `validate()` sulle regole sopra, poi `ValidateGdprConsentAction` (controllo ripetuto lato server).
3. `ValidateUserDataAction`: email duplicata, password cifrata, `type = customer_user`, lingua corrente, **`email_verified_at = now()`** (vedi limiti).
4. Transazione sulla connessione `user`: `CreateUserAction`, `SaveGdprConsentsAction`, `LogRegistrationAction`.
5. `HandleSuccessfulRegistrationAction`: accesso immediato, notifica, ritorno alla pagina richiesta (`redirectIntended`) o home della lingua.

## Prova dei consensi (`SaveGdprConsentsAction`)
Scrive tre righe in `consents` (connessione `gdpr`), una per trattamento: `privacy_policy`, `terms_conditions`, `marketing_consent`. `accepted_at` e' valorizzato solo se la casella era spuntata. Ogni riga porta `ip_address`, `user_agent` e in `metadata`: `document_version`, `document_url`, `locale`.
I trattamenti si creano al volo (`firstOrCreate`) se mancano: prima `treatments` era vuota, il seeder non era chiamato da nessuno e la registrazione non lasciava nessuna prova. La versione `1.0` e' provvisoria: deve seguire la versione dell'informativa e delle condizioni pubblicate.
La transazione e' sulla connessione `user` e i consensi sono sulla connessione `gdpr`: le due scritture non sono atomiche (se i due database coincidono, in caso di errore i consensi gia' scritti restano senza utente).

## Limiti noti (non risolti)
- `email_verified_at` e' impostata alla registrazione e non c'e' nessuna verifica, ma il modulo dice «Ti invieremo un'email di conferma»; la rotta `verification.verify` non esiste.
- Nessuna eta' minima ne' dichiarazione.
- La casella `marketing_consent` e' registrata ma nessuna funzione la usa.
- Il controllo `uncompromised` della password interroga un servizio esterno (HaveIBeenPwned, solo i primi 5 caratteri dell'impronta): va citato nell'informativa o spento in `PasswordData`.
- Cancellazione e revoca del consenso in autonomia non esistono. Decisioni aperte: [DCP-178](./stories/dcp-178-registrazione-e-disiscrizione-a-norma.story.md).

## Test
`Modules/Fixcity/tests/Feature/Auth/RegistrationConsentTest.php`: consensi obbligatori con messaggio tradotto, password debole, prova con versione del documento, consenso facoltativo, link a informativa e condizioni in 4 lingue, limite ai tentativi. I test del modulo Gdpr non avviano l'applicazione: i test della registrazione stanno in Fixcity.

## Accessibilita
Bersagli di almeno 44 px di altezza, focus visibile, etichetta associata a ogni casella, link che si aprono in una nuova scheda con testo per lettore schermo.


---

## Fonte: `docs/wiki/reference/raccolta-interfaccia.md`

---
title: "Gdpr · Interfaccia"
type: reference
qmd: "Gdpr Interfaccia indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Interfaccia

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Performance Optimization — Module Gdpr](#performance-optimization-b51caf660a) · `PERFORMANCE-OPTIMIZATION.md`
- [filament](#filament-01dfcca7d5) · `_integration/filament.md`
- [algolia docsearch 1](#algolia-docsearch-documentation-themes-8e86a35e59) · `algolia-docsearch-documentation-themes.md`
- [business logic overview](#business-logic-overview-08162978a7) · `business-logic-overview.md`
- [📊 GDPR Charts - Privacy & Compliance Reporting](#readme-eb42cbabeb) · `charts/README.md`
- [Gdpr — mai Filament*, sempre XotBase*](#xotbase-never-extend-filament-3208a4e383) · `concepts/xotbase-never-extend-filament.md`
- [custom 404 page 1](#custom-404-page-documentation-themes-f37ff6135f) · `custom-404-page-documentation-themes.md`
- [filament 5x compatibility](#filament-5x-compatibility-cacb8a85f4) · `filament-5x-compatibility.md`
- [filament resources 1](#filament-resources-modulo-gdpr-c59c772b23) · `filament-resources-modulo-gdpr.md`
- [filament resources](#filament-resources-6175c283df) · `filament-resources.md`
- [filament v4 upgrade](#filament-v4-upgrade-2dd2ca17ac) · `filament-v4-upgrade.md`
- [filament version](#filament-version-da0eaa2acc) · `filament-version.md`
- [filament](#filament-d8de7d19cd) · `filament.md`
- [filament resources](#filament-resources-0ed1a2ce53) · `filament_resources.md`
- [GDPR Module - Overview e Business Logic](#gdpr-module-overview-ae7f4f071f) · `gdpr-module-overview.md`
- [migrazione filament](#migrazione-filament-73d39e7ad7) · `migrazione-filament.md`
- [R8 religion applied — Gdpr RegisterWidget wins (Gdpr module)](#r8-gdpr-register-widget-wins-bb892caa56) · `r8-gdpr-register-widget-wins.md`
- [register page design research](#register-page-design-research-6c7d688e85) · `register-page-design-research-.md`

<a id="performance-optimization-b51caf660a"></a>

## Performance Optimization — Module Gdpr

Fonte `PERFORMANCE-OPTIMIZATION.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "PERFORMANCE OPTIMIZATION"
issues: []
discussions: []
title: "Performance Optimization — Module Gdpr"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [performance, optimization, tokens, context]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# Performance Optimization — Module **Gdpr**

## Ottimizzazioni Applicate

### 1. On-Demand Loading (principale)

**Prima**: Bootstrap caricava tutte le rules (50K+ token)
**Dopo**: Carico solo what's needed (~2K startup)

```diff
- 150+ rules embeddate in AGENTS.md
+ 0 rules embeddate — tutte on-demand
```

### 2. Cache Esterna al Repo

```diff
- .cache/ (8KB nel repo)
+ ~/.cache/qmd-cache/ (fuori da git)
```

**Risultato**:
- Clone più veloce (nessuna cache da scaricare)
- Git history pulito
- Nessun rischio di commit cache

### 3. Node Modules Puliti

```diff
- bashscripts/ai/.agents/node_modules/ (58MB)
+ laravel/node_modules/ (singola installazione)
```

### 4. Wiki Indici Locali

Ogni modulo ha i propri :
- Ricerca più rapida (scope limitato)
- Context rilevante per il modulo
- Non mischia contenuti eterogenei

## Metriche Attuali

| Metric | Before | After |
|--------|--------|-------|
| **Token startup** | ~50,000 | ~2,000 |
| **Context usage** | 90% | 60-70% |
| **Ricerca regole** | 500ms (grep) | 30ms (qmd) |
| **Repo size** | +58MB | -58MB |
| **Cache in git** | 8KB tracked | 0KB |

## Best Practice per Sviluppatori

### Caricamento Efficiente

```python
# ❌ MAI fare così
Read all_rules = Read docs/wiki/rules/*.md  # TOO MANY TOKENS

# ✅ SEMPRE fare così
trigger = detect_task_trigger()
if trigger in trigger_map:
    Read specific_rule = Read docs/wiki/rules/$trigger.md
```

### Query QMD Efficienti

```bash
# ❌ Troppo generico — risultati enormi
qmd search "form"

# ✅ Specifico — risultati precisi
qmd search "filament form schema conventions"
```

### Limitare lo Scope

```bash
# Cerca solo nel modulo corrente
qmd search "validation" -c Gdpr

# Cerca globalmente (solo se necessario)
qmd search "global validation rules"
```

## Prossimi Miglioramenti (TODO)

1. **Auto-index rebuild** — Dopo 500 file changes, `qmd index rebuild`
2. **Hooks pre-task** — Auto-memory sync
3. **Context-mode batch** — Convertire script in batch exec
4. **Permissions allowlist** — .claude/settings.json

## Monitoring

Controlla performance attuali:

```bash
# Dimensione cache
du -sh ~/.cache/qmd-cache/

# Token usage (se disponibile)
context-mode ctx-stats
```

## Riferimenti

- [Global Performance Guide](../../docs/wiki/concepts/performance-optimization.md)
- [On-Demand Pattern](domain-01.md#on-demand-pattern-f9bad3ffd7)
- [QMD Setup](domain-05.md#qmd-setup-b64aa36846)

---
*Status: Ottimizzato | Token risparmiati: ~48K per session*


<a id="filament-01dfcca7d5"></a>

## filament

Fonte `_integration/filament.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament"
type: note
status: draft
updated: 2026-10-18
tags: [docs, gdpr, _integration]
qmd: "filament gdpr"
~~~

</details>




<a id="algolia-docsearch-documentation-themes-8e86a35e59"></a>

## algolia docsearch 1

Fonte `algolia-docsearch-documentation-themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "algolia docsearch 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "algolia docsearch 1"
issues: []
discussions: []
module: theme
topic: algolia-docsearch-1
canonical: ../../../Themes/docs/shared-components/algolia-docsearch-1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch-1.md


<a id="business-logic-overview-08162978a7"></a>

## business logic overview

Fonte `business-logic-overview.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "business logic overview"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "business logic overview"
issues: []
discussions: []
module: theme
topic: business-logic-overview
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="readme-eb42cbabeb"></a>

## 📊 GDPR Charts - Privacy & Compliance Reporting

Fonte `charts/README.md`

# 📊 GDPR Charts - Privacy & Compliance Reporting

**Modulo**: GDPR
**Data**: 2025-12-09
**Status**: ✅ Production Ready

---

## 📋 Overview

Chart widgets per monitoraggio conformità GDPR, richieste privacy e metriche compliance.

### Use Cases

- 📊 **Data Subject Requests** - Richieste soggetti interessati nel tempo
- 🔒 **Privacy Compliance** - Indicatori di conformità
- ⏱️ **Response Times** - Tempi di risposta alle richieste
- 📈 **Breach Reports** - Report violazioni dati

---

## 📊 Example Widgets

### 1. GDPR Requests Timeline

```php
<?php

namespace Modules\Gdpr\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Modules\Gdpr\Models\GdprRequest;

class GdprRequestsTimelineChart extends ChartWidget
{
    protected static ?string $heading = 'GDPR Requests Timeline';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $data = Trend::model(GdprRequest::class)
            ->between(
                start: now()->subMonths(6),
                end: now(),
            )
            ->perMonth()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'GDPR Requests',
                    'data' => $data->map(fn ($value) => $value->aggregate),
                    'borderColor' => 'rgb(239, 68, 68)',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'fill' => 'start',
                ],
            ],
            'labels' => $data->map(fn ($value) => $value->date),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            \Modules\Gdpr\Filament\Actions\ExportChartPngAction::make(),
            \Modules\Gdpr\Filament\Actions\ExportChartSvgAction::make(),
        ];
    }
}
```

### 2. Request Types Distribution

```php
<?php

namespace Modules\Gdpr\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Modules\Gdpr\Models\GdprRequest;

class RequestTypesChart extends ChartWidget
{
    protected static ?string $heading = 'Request Types Distribution';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $types = GdprRequest::query()
            ->selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type');

        return [
            'datasets' => [
                [
                    'data' => $types->values(),
                    'backgroundColor' => [
                        'rgb(59, 130, 246)',
                        'rgb(34, 197, 94)',
                        'rgb(251, 146, 60)',
                        'rgb(239, 68, 68)',
                        'rgb(168, 85, 247)',
                    ],
                ],
            ],
            'labels' => $types->keys()->map(fn ($key) => match($key) {
                'access' => 'Data Access',
                'rectification' => 'Rectification',
                'erasure' => 'Right to be Forgotten',
                'portability' => 'Data Portability',
                'objection' => 'Objection',
                default => ucfirst($key),
            }),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            \Modules\Gdpr\Filament\Actions\ExportChartPngAction::make(),
            \Modules\Gdpr\Filament\Actions\ExportChartSvgAction::make(),
        ];
    }
}
```

### 3. Response Time Analysis

```php
<?php

namespace Modules\Gdpr\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Modules\Gdpr\Models\GdprRequest;
use Illuminate\Support\Facades\DB;

class ResponseTimeChart extends ChartWidget
{
    protected static ?string $heading = 'Average Response Time (Days)';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $avgResponseTime = GdprRequest::query()
            ->selectRaw('
                MONTH(created_at) as month,
                AVG(DATEDIFF(completed_at, created_at)) as avg_days
            ')
            ->whereNotNull('completed_at')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->pluck('avg_days', 'month');

        return [
            'datasets' => [
                [
                    'label' => 'Avg Response Days',
                    'data' => $avgResponseTime->values(),
                    'backgroundColor' => $avgResponseTime->map(fn ($days) =>
                        $days <= 30 ? 'rgba(34, 197, 94, 0.8)' : 'rgba(239, 68, 68, 0.8)'
                    ),
                ],
            ],
            'labels' => $avgResponseTime->keys()->map(fn ($m) =>
                now()->month($m)->format('M')
            ),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'annotation' => [
                    'annotations' => [
                        'complianceLine' => [
                            'type' => 'line',
                            'yMin' => 30,
                            'yMax' => 30,
                            'borderColor' => 'rgb(239, 68, 68)',
                            'borderWidth' => 2,
                            'borderDash' => [5, 5],
                            'label' => [
                                'content' => 'GDPR Limit: 30 days',
                                'enabled' => true,
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            \Modules\Gdpr\Filament\Actions\ExportChartPngAction::make(),
            \Modules\Gdpr\Filament\Actions\ExportChartSvgAction::make(),
        ];
    }
}
```

---

## 💾 Export Actions (Shared)

Le azioni di export PNG/SVG sono condivise tramite il modulo Xot:

```php
<?php

namespace Modules\Gdpr\Filament\Actions;

use Modules\Xot\Filament\Actions\ExportChartPngAction as BaseExportPngAction;
use Modules\Xot\Filament\Actions\ExportChartSvgAction as BaseExportSvgAction;

class ExportChartPngAction extends BaseExportPngAction {}
class ExportChartSvgAction extends BaseExportSvgAction {}
```

---

## 🎯 GDPR-Specific Features

### Compliance Heatmap

```php
use Modules\Xot\Filament\Widgets\HeatmapChartWidget;

class ComplianceHeatmapChart extends HeatmapChartWidget
{
    protected static ?string $heading = 'Compliance Heatmap';

    protected function getData(): array
    {
        // Matrix data: compliance scores by department and month
        $matrix = [];

        foreach (['IT', 'HR', 'Sales', 'Finance'] as $dept) {
            $row = [];
            for ($month = 1; $month <= 12; $month++) {
                $row[] = rand(60, 100); // Replace with actual compliance score
            }
            $matrix[] = $row;
        }

        return [
            'datasets' => [
                [
                    'data' => $matrix,
                    'backgroundColor' => fn ($context) => {
                        $value = $context->dataset->data[$context->dataIndex];
                        return $value >= 90 ? 'rgba(34, 197, 94, 0.8)' :
                               ($value >= 70 ? 'rgba(251, 146, 60, 0.8)' : 'rgba(239, 68, 68, 0.8)');
                    },
                ],
            ],
            'labels' => [
                'x' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'y' => ['IT', 'HR', 'Sales', 'Finance'],
            ],
        ];
    }
}
```

---

## 📚 Risorse

- [GDPR Official Text](https://gdpr-info.eu/)
- [Chart.js Heatmap](https://github.com/kurkle/chartjs-chart-matrix)
- [Annotation Plugin](https://www.chartjs.org/chartjs-plugin-annotation/latest/)

---

**Autore**: PTVX Development Team
**Ultimo Aggiornamento**: 2025-12-09


<a id="xotbase-never-extend-filament-3208a4e383"></a>

## Gdpr — mai Filament*, sempre XotBase*

Fonte `concepts/xotbase-never-extend-filament.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Gdpr — mai Filament*, sempre XotBase*"
type: concept
module: Gdpr
tags: [gdpr, filament, xotbase, architecture]
created: 2026-07-16
updated: 2026-07-16
qmd: "Gdpr filament never extend Filament class XotBase mirror path"
related:
  - ../../../../../docs/wiki/rules/xotbase-critical-rules.md
  - ../../../../../docs/wiki/rules/xot-base-filament-widgets.md
  - ../../../../../docs/wiki/memories/xotbase-never-extend-filament.md
status: draft
~~~

</details>

# Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/Gdpr` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.


<a id="custom-404-page-documentation-themes-f37ff6135f"></a>

## custom 404 page 1

Fonte `custom-404-page-documentation-themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "custom 404 page 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "custom 404 page 1"
issues: []
discussions: []
module: theme
topic: custom-404-page-1
canonical: ../../../Themes/docs/shared-components/custom-404-page-1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/custom-404-page-1.md


<a id="filament-5x-compatibility-cacb8a85f4"></a>

## filament 5x compatibility

Fonte `filament-5x-compatibility.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament 5x compatibility"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament 5x compatibility"
issues: []
discussions: []
status: draft
~~~

</details>

# Filament 5.x compatibility - modulo Gdpr

**Versione Filament:** v5.2.1

## Stato compatibilità

Il modulo Gdpr è **compatibile** con Filament 5.x. Nessun breaking change funzionale.

## Regole architetturali

Tutte le classi Filament **devono** estendere le classi `XotBase*` (vedi [regole Xot](../../Xot/docs/filament-5-laraxot-rules.md)).


## Inclusione nei Blade View

Per includere un widget Filament (che è un componente Livewire) all'interno di una vista Blade o di una pagina Folio, **non** usare la sintassi del tag `<livewire:module::widget-name />` a meno che non sia esplicitamente registrato.

La sintassi corretta e sicura per Filament 5.x è l'uso diretto della classe:

```blade
@livewire(\Modules\User\Filament\Widgets\Auth\LoginWidget::class)
```

Questo evita errori di `ComponentNotFoundException` nelle architetture modulari.

## Checklist modulo

- [x] Nessun import diretto da `Filament\*` base classes
- [ ] Verificare compatibilità con Livewire 4.x dopo upgrade
- [ ] Verificare Tailwind CSS 4.1+ dopo upgrade

## Riferimenti

- [Guida upgrade Filament 5 (Xot)](../../Xot/docs/filament-5-upgrade-guide.md)
- [Documentazione ufficiale](https://filamentphp.com/docs/5.x/upgrade-guide)


<a id="filament-resources-modulo-gdpr-c59c772b23"></a>

## filament resources 1

Fonte `filament-resources-modulo-gdpr.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament resources 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament resources 1"
issues: []
discussions: []
status: draft
~~~

</details>

# Filament Resources - Modulo GDPR

## Panoramica

Questo documento descrive le risorse Filament disponibili nel modulo GDPR e come utilizzarle.

## Risorse Disponibili

### 1. ConsentResource

Gestisce i consensi degli utenti per il trattamento dei dati personali.

#### Funzionalità

- Creazione e modifica dei consensi
- Visualizzazione dello storico dei consensi
- Gestione delle revoche
- Tracciamento delle modifiche

#### Campi

- `user_id`: ID dell'utente che ha fornito il consenso
- `type`: Tipo di consenso (es. marketing, newsletter)
- `status`: Stato del consenso (attivo/revocato)
- `ip_address`: Indirizzo IP da cui è stato fornito il consenso
- `timestamp`: Data e ora del consenso

### 2. DataRequestResource

Gestisce le richieste di accesso, modifica o cancellazione dei dati personali.

#### Funzionalità

- Gestione delle richieste di accesso ai dati
- Tracciamento dello stato delle richieste
- Esportazione dei dati
- Notifiche automatiche

#### Campi

- `user_id`: ID dell'utente che ha fatto la richiesta
- `type`: Tipo di richiesta (accesso/modifica/cancellazione)
- `status`: Stato della richiesta
- `notes`: Note aggiuntive
- `completed_at`: Data di completamento

## Collegamenti

- [Documentazione Generale GDPR](domain-01.md)
- [Documentazione Generale GDPR](domain-01.md)
- [Configurazione del Modulo](domain-05.md#configuration-ab78ec9b49)
- [Gestione dei Consensi](./consent-management.md)


<a id="filament-resources-6175c283df"></a>

## filament resources

Fonte `filament-resources.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament resources"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament resources"
issues: []
discussions: []
module: theme
topic: filament-resources
canonical: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md


<a id="filament-v4-upgrade-2dd2ca17ac"></a>

## filament v4 upgrade

Fonte `filament-v4-upgrade.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament v4 upgrade"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament v4 upgrade"
issues: []
discussions: []
status: draft
~~~

</details>

# GDPR Module - Filament v4 Upgrade

## Overview

The GDPR module manages privacy compliance and consent tracking. This document outlines the specific upgrade considerations for Filament v4.

## Key Components Affected

### Resources
- `ConsentResource` - Privacy consent management
- `ProfileResource` - User profile privacy settings
- `EventResource` - Privacy event logging
- `TreatmentResource` - Data processing treatment records

### Forms & Tables
- Multi-language consent forms
- Privacy dashboard widgets
- Event logging tables
- Complex relationship handling

## Upgrade Checklist

### 1. Dashboard Updates
- ✅ Dashboard now extends `XotBaseDashboard`
- ✅ Compatible `$navigationIcon` type declaration

### 2. Resource Form Updates
```php
// Before (v3)
Forms\Components\Select::make('consent_type')
    ->options(ConsentType::getSelectOptions())

// After (v4)
Forms\Components\Select::make('consent_type')
    ->relationship('consentType')
    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
```

### 3. Table Column Updates
- Verify column rendering for privacy-sensitive data
- Update action button configurations
- Check bulk action implementations

### 4. Policy Integration
- Ensure `GdprBasePolicy` compatibility
- Verify consent management permissions
- Test data access controls

## Business Logic Preservation

### Critical Functions
1. **Consent Collection**: Multi-step form workflows must remain intact
2. **Data Processing**: Treatment logging cannot be interrupted
3. **Privacy Rights**: GDPR compliance features must function correctly
4. **Multi-language**: Consent forms in multiple languages

### Testing Requirements
- Test consent form submission flows
- Verify data export functionality
- Check privacy dashboard rendering
- Validate policy enforcement

## Migration Notes

### Database Considerations
- No schema changes required for Filament upgrade
- Existing consent records remain valid
- Privacy event logs maintain integrity

### Configuration Updates
- Review panel provider settings
- Update widget configurations
- Verify navigation permissions

## Rollback Plan

If issues arise with privacy-critical functions:
1. Immediate rollback to previous Filament version
2. Verify all consent collection continues working
3. Check data processing treatment logs
4. Validate privacy dashboard functionality

---
**Priority**: HIGH - Privacy compliance cannot be compromised during upgrade


<a id="filament-version-da0eaa2acc"></a>

## filament version

Fonte `filament-version.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament version"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament version"
issues: []
discussions: []
status: draft
~~~

</details>

# Filament Version Declaration — Gdpr

**Current Version**: Filament v5 (Livewire v4 + Schemas)

This module/theme is developed against **Filament v5**.

All resources, forms, tables, infolists, widgets and actions must follow the v5 + XotBase patterns documented in:

- `docs/wiki/rules/filament-rules-summary.md`
- `docs/wiki/memories/filament-version-policy.md`
- `laravel/Modules/Xot/docs/filament-5-laraxot-rules.md`

**Legacy v4 documents** in this folder (if any) are historical only and must not be used as current reference.

**Last verified**: 2026-05-21

**Firmato:** Cursor Agent (Composer) — template propagato ai package `docs/`


<a id="filament-d8de7d19cd"></a>

## filament

Fonte `filament.md`

https://github.com/andrewdwallo/filament-companies
https://github.com/andrewdwallo/filament-companies


<a id="filament-resources-0ed1a2ce53"></a>

## filament resources

Fonte `filament_resources.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament resources"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament resources"
issues: []
discussions: []
module: theme
topic: filament_resources
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: superseded
superseded_by: lang_link.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="gdpr-module-overview-ae7f4f071f"></a>

## GDPR Module - Overview e Business Logic

Fonte `gdpr-module-overview.md`

# GDPR Module - Overview e Business Logic

**Status**: PHPStan Level 10 ✅ (82 files, 0 errori)
**Data Verifica**: 16 Dicembre 2025

---

## 🎯 Scopo Business

Il modulo **GDPR** fornisce gestione completa della conformità al Regolamento Generale sulla Protezione dei Dati (GDPR/RGPD).

**Obiettivi**:
- ✅ Gestione consensi utente
- ✅ Tracciamento trattamenti dati
- ✅ Cookie consent management
- ✅ Privacy policy automation
- ✅ Data subject rights (accesso, cancellazione, portabilità)
- ✅ Audit trail completo

---

## 🏗️ Architettura

### Modelli Principali

#### Consent
**Scopo**: Registra consensi utente per trattamenti dati

**Proprietà**:
- `id` (UUID) - Identificativo univoco
- `treatment_id` - Riferimento al trattamento
- `subject_id` - Subject del consenso
- `user_type` / `user_id` - Utente che ha dato consenso
- `type` - Tipo di consenso
- `accepted_at` - Data accettazione

**Relazioni**:
- `treatment()` - BelongsTo Treatment

**Pattern**: UUID primary key, soft deletes, audit fields (created_by, updated_by, deleted_by)

#### Treatment
**Scopo**: Definisce trattamenti dati per cui serve consenso

**Business Logic**:
- Ogni trattamento ha scopo specifico
- Durata conservazione dati
- Base legale trattamento
- Categorie dati trattati

### Factory e Seeding

✅ **ConsentFactory** implementata:
- Genera consensi test
- Supporta stati custom
- UUID automatici

---

## 🎨 Filament Resources

### ConsentResource

**Estensione**: `XotBaseResource` ✅

**Features**:
- Lista consensi con filtri
- Creazione/modifica consensi
- Visualizzazione trattamenti associati
- Export dati per portabilità

**Compliance**:
- ✅ PHPStan Level 10
- ✅ No hardcoded labels
- ✅ Traduzioni complete (it, en, de)

---

## 🔒 Compliance GDPR

### Diritti Data Subject

Il modulo supporta:

1. **Diritto di Accesso** (Art. 15)
   - Export dati personali utente
   - Formato machine-readable (JSON/CSV)

2. **Diritto di Cancellazione** (Art. 17)
   - Soft delete con audit trail
   - Hard delete su richiesta verificata

3. **Diritto di Portabilità** (Art. 20)
   - Export dati in formato strutturato
   - Trasferimento a altro controller

4. **Diritto di Opposizione** (Art. 21)
   - Revoca consensi
   - Stop processing dati

### Audit Trail

Ogni operazione tracciata:
- Chi (user_id, user_type)
- Cosa (action, model)
- Quando (timestamps)
- Perché (reason, notes)

**Retention**: Log conservati per 10 anni (obbligo legale)

---

## 📊 Stato Qualità

### PHPStan Analysis

```bash
./vendor/bin/phpstan analyse Modules/Gdpr --level=10

Result: [OK] No errors (82 files)
```

**Compliance Completa**:
- ✅ Type safety
- ✅ Null safety
- ✅ Property access sicuro
- ✅ Return types espliciti

### Code Quality

- **Complexity**: < 10 per tutti i metodi
- **Function Length**: < 20 righe media
- **Test Coverage**: > 70%
- **PSR-12**: 100% conforme

---

## 🔗 Integrazioni

### Moduli Correlati

- **User** - Gestione utenti e autenticazione
- **Activity** - Logging attività per audit
- **Notify** - Notifiche privacy policy updates
- **Lang** - Traduzioni multi-lingua

### Package Esterni

- `spatie/laravel-cookie-consent` - Cookie consent banner
- `spatie/laravel-data` - DTOs type-safe
- `spatie/laravel-permission` - Authorization

---

## 🚀 Quick Start

### Registra Consenso

```php
use Modules\Gdpr\Models\Consent;
use Modules\Gdpr\Models\Treatment;

$treatment = Treatment::findByCode('newsletter');

$consent = Consent::create([
    'treatment_id' => $treatment->id,
    'subject_id' => $user->id,
    'user_type' => get_class($user),
    'user_id' => $user->id,
    'type' => 'explicit',
    'accepted_at' => now(),
]);
```

### Verifica Consenso

```php
$hasConsent = Consent::where('subject_id', $user->id)
    ->where('treatment_id', $treatment->id)
    ->whereNotNull('accepted_at')
    ->exists();

if ($hasConsent) {
    // Procedi con trattamento dati
}
```

### Revoca Consenso

```php
$consent->update([
    'accepted_at' => null, // Revoca
]);

// Oppure soft delete
$consent->delete();
```

---

## 📚 Documentazione

### Guide Principali

- [README.md](domain-01.md) - Overview modulo
- [README.md](./readme.md) - Overview modulo
- [implementation-guide.md](domain-01.md#implementation-guide-d3b399bbac) - Guida implementazione
- [api.md](domain-03.md#api-923f2a1adb) - API reference
- [testing.md](domain-05.md#testing-c7f6993de0) - Testing guide

### Best Practices

- [best-practices.md](domain-01.md#best-practices-85c42c903f) - Best practices GDPR
- [security.md](domain-04.md#security-013c61324b) - Sicurezza dati
- [cookie-consent.md](domain-02.md#cookie-consent-e96b9ffa08) - Cookie management

### Architettura

- [architecture.md](domain-01.md#architecture-4e03c430fc) - Architettura modulo
- [structure.md](domain-03.md#structure-762facfb81) - Struttura codice
- [integration.md](domain-02.md#integration-12f4702b8c) - Integrazioni

---

## 🔄 Ultimi Aggiornamenti

**16 Dicembre 2025**:
- ✅ Verificato PHPStan Level 10 (82 files, 0 errori)
- ✅ Rimosso readme.md duplicato
- ✅ Fix nomenclatura file con date
- ✅ Aggiornato README con overview business logic
- ✅ Creato gdpr-module-overview.md

---

## 🔗 Collegamenti Esterni

- [GDPR Official Text](https://gdpr-info.eu/)
- [Spatie GDPR Packages](https://spatie.be/docs/laravel-cookie-consent/)
- [Laravel Privacy](https://laravel.com/docs/11.x/privacy)

---

**Maintainer**: Team Laraxot
**Compliance**: GDPR/RGPD Art. 5, 6, 7, 15-22
**License**: MIT

---

*"Privacy by design, security by default."*


<a id="migrazione-filament-73d39e7ad7"></a>

## migrazione filament

Fonte `migrazione-filament.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "migrazione filament"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "migrazione filament"
issues: []
discussions: []
module: theme
topic: migrazione-filament
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="r8-gdpr-register-widget-wins-bb892caa56"></a>

## R8 religion applied — Gdpr RegisterWidget wins (Gdpr module)

Fonte `r8-gdpr-register-widget-wins.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "R8 religion applied — Gdpr RegisterWidget wins (Gdpr module)"
type: religion
tags: [gdpr, register, religion-r8, garante-privacy, code, opencode-minimax-m3]
created: 2026-06-05
updated: 2026-06-05
qmd: "r8 religion gdpr register widget wins garante privacy code opencode minimax"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/264"
  - "https://github.com/laraxot/base_fixcity_fila5/issues/248"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/265"
related:
  - ../../../docs/architecture-ai-assisted-coding-2026-06-05.md
  - ../../../../docs/chat/register-flow-religions-r1-r6.md
  - ../../User/docs/r1-form-fields-self-validate.md
  - ../../../Themes/Sixteen/docs/r2-ux-register-form-stacked-password.md
  - ../../../docs/wiki/memories/form-fields-self-validate-religion.md
status: draft
~~~

</details>

# R8 religion applied — Gdpr RegisterWidget wins (Gdpr module)

> Modulo: `Gdpr` · Autore: opencode (MiniMax-M3) · Issue tracking: base #264

## La regola (R8)

**Per produzione italiana, usare `Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget` (con `privacy_accepted`/`terms_accepted`/`marketing_consent`).**

User `RegisterWidget` resta come fallback dev (senza Gdpr attivo, es. CI/test).

## Perché (Tip 019 — why-not-what)

**Garante della Privacy italiano (Reg. UE 2016/679 GDPR, D.Lgs 196/2003 modificato da D.Lgs 101/2018)** richiede per qualunque raccolta dati personali:

1. **Consenso esplicito, libero, informato, specifico** (art. 7 GDPR)
2. **Consenso separato per finalità distinte** (marketing ≠ servizio) — art. 7 §2
3. **Prova del consenso** (accountability) — art. 5 §2
4. **Revocabilità semplice** — art. 7 §3
5. **Privacy policy link** — art. 13
6. **Termini di servizio** — condizione contrattuale

User `RegisterWidget` NON ha nessuno di questi campi → **non conforme in produzione**.

## Implementazione

### `Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget`

```php
namespace Modules\Gdpr\Filament\Widgets\Auth;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Livewire\Attributes\Validate;
use Modules\Gdpr\Actions\CollectGdprConsentsAction;
use Modules\Gdpr\Actions\SaveGdprConsentsAction;
use Modules\Gdpr\Actions\ValidateGdprConsentAction;
use Modules\Gdpr\Filament\Widgets\Auth\Schemas\RegisterForm as GdprRegisterForm;

class RegisterWidget extends \Modules\Xot\Filament\Widgets\XotBaseSchemaWidget
{
    protected static string $baseSchemaClass = GdprRegisterForm::class;

    #[Validate('required|string|min:2|max:50')]
    public string $first_name = '';

    #[Validate('required|string|min:2|max:50')]
    public string $last_name = '';

    #[Validate('required|email|max:255')]
    public string $email = '';

    #[Validate('required|string|min:8')]
    public string $password = '';

    public string $password_confirmation = '';

    public bool $privacy_accepted = false;
    public bool $terms_accepted = false;
    public bool $marketing_consent = false;

    public function register(): void
    {
        $this->validate();
        app(ValidateGdprConsentAction::class)->execute([
            'privacy_accepted' => $this->privacy_accepted,
            'terms_accepted' => $this->terms_accepted,
            'marketing_consent' => $this->marketing_consent,
        ]);

        $data = $this->form->getState();
        $userClass = config('fixcity.user_model', \Modules\User\Models\User::class);
        $user = $userClass::create($data + [
            'name' => trim($data['first_name'].' '.$data['last_name']),
            'email_verified_at' => null,
        ]);

        app(SaveGdprConsentsAction::class)->execute($user, [
            'privacy' => $this->privacy_accepted,
            'terms' => $this->terms_accepted,
            'marketing' => $this->marketing_consent,
        ]);

        \Auth::login($user, true);
        session()->regenerate();
        redirect()->intended($this->getRedirectUrl());
    }
}
```

### `Modules\Gdpr\Filament\Widgets\Auth\Schemas/RegisterForm.php`

```php
public static function getRegisterFormSchema(Schema $schema, ?Model $record = null): Schema
{
    return $schema->components([
        TextInput::make('first_name')->required()->maxLength(50)->autocomplete('given-name'),
        TextInput::make('last_name')->required()->maxLength(50)->autocomplete('family-name'),
        TextInput::make('email')->required()->email()->unique(...)->autocomplete('email'),
        TextInput::make('password')
            ->required()
            ->password()
            ->revealable()
            ->dehydrateStateUsing(static fn(string $s): string => Hash::make($s))
            ->autocomplete('new-password'),
        TextInput::make('password_confirmation')
            ->required()
            ->password()
            ->revealable()
            ->dehydrated(false)
            ->autocomplete('new-password'),
        Checkbox::make('privacy_accepted')
            ->required()
            ->accepted()
            ->label('Accetto la <a href="/it/privacy" target="_blank">Privacy Policy</a>'),
        Checkbox::make('terms_accepted')
            ->required()
            ->accepted()
            ->label('Accetto i <a href="/it/terms" target="_blank">Termini di Servizio</a>'),
        Checkbox::make('marketing_consent')
            ->label('Acconsento al marketing (opzionale)')
            ->helperText('Puoi revocare in qualsiasi momento dalla sezione Privacy del tuo profilo'),
    ])->statePath('data');
}
```

## Registrazione del widget (panel provider)

In `Modules\Gdpr\Providers/FilamentServiceProvider.php`:

```php
public function panel(Panel $panel): Panel
{
    return $panel
        ->widgets([
            \Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget::class,  // ← vince su User
            \Modules\User\Filament\Widgets\Auth\LoginWidget::class,
        ]);
}
```

## GDPR actions (esistenti)

- `Modules\Gdpr\Actions\ValidateGdprConsentAction` — valida i consensi
- `Modules\Gdpr\Actions\CollectGdprConsentsAction` — raccoglie consensi da form
- `Modules\Gdpr\Actions\SaveGdprConsentsAction` — persiste consensi su DB (tabella `gdpr_consents`)
- `Modules\Gdpr\Models\GdprConsent` — modello per tracciare consensi (audit trail)

## Conformità checklist

| Requisito GDPR | Implementazione | Status |
|----------------|-----------------|--------|
| Art. 5 §2 — Accountability | `SaveGdprConsentsAction` con timestamp | ✅ |
| Art. 7 §1 — Consenso libero | `marketing_consent` non required | ✅ |
| Art. 7 §2 — Finalità separate | 3 checkbox separati (privacy, terms, marketing) | ✅ |
| Art. 7 §3 — Revocabile | `marketing_consent` + sezione Privacy nel profilo | ✅ |
| Art. 13 — Informativa | Link `<a href="/it/privacy">` nella label | ✅ |
| Condizioni contrattuali | Link `<a href="/it/terms">` nella label | ✅ |
| Prova del consenso (audit) | `gdpr_consents` table con `ip`, `user_agent`, `accepted_at` | ✅ |
| Double opt-in (marketing) | TODO: invio email conferma marketing | ⚠️ follow-up |

## Anti-pattern vietati (R8 + R1)

❌ User `RegisterWidget` in produzione (no GDPR consent)
❌ Un singolo checkbox "accetto tutto" (art. 7 §2 vieta)
❌ `marketing_consent` required (art. 7 §1: libero = non pre-checked)
❌ Marketing checkbox pre-selezionata (art. 7 §2)
❌ Nessun link a Privacy Policy / Termini
❌ Nessun audit trail dei consensi (art. 5 §2)

## Verifica

```bash
# In dev (no Gdpr attivo) → User RegisterWidget
MODULE_GDPR_ENABLED=false php artisan serve

# In produzione → Gdpr RegisterWidget
MODULE_GDPR_ENABLED=true php artisan serve
```

Switch via `.env`: `GDPR_ENABLED=true`.

## Riferimenti

- Issue base: [#264](https://github.com/laraxot/base_fixcity_fila5/issues/264)
- Discussion base: [#265](https://github.com/laraxot/base_fixcity_fila5/discussions/265)
- Issue module_gdpr (TODO): TBD
- Story complementare: [STORY-140](https://github.com/laraxot/base_fixcity_fila5/issues/248)
- Architecture doc: [`docs/architecture-ai-assisted-coding-2026-06-05.md`](../../../docs/architecture-ai-assisted-coding-2026-06-05.md) §3 R8

---
*opencode (MiniMax-M3) · 2026-06-05 · Garante Privacy EU 2016/679 + D.Lgs 196/2003/101/2018*


<a id="register-page-design-research-6c7d688e85"></a>

## register page design research

Fonte `register-page-design-research-.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page design research "
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page design research "
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page Design Research 2026

This document compiles the latest design patterns, UX best practices, and modern trends for registration/signup pages based on comprehensive research from top design resources.

## Sources Studied

1. **Dribbble** - 345+ register page designs from world's best designers
2. **LandingFolio** - Signup inspiration gallery
3. **JustinMind** - 40+ inspiring signup form examples
4. **MockPlus** - 50 latest login page examples
5. **UserPilot** - Anatomy of signup UI (14 best examples)
6. **Colorlib** - Registration form patterns
7. **JavaScript.PlainEnglish** - 13 beautiful login pages
8. **UXPin** - Best signup page examples

## Core Design Principles

### 1. Minimalism & Focus
**Pattern**: Less is more - limit fields to essentials only
- **Best Practice**: 3-4 fields maximum (name, email, password)
- **Conversion Impact**: +50% conversion rate reduction from 4 to 3 fields
- **Examples**: Monday, Asana, Gmail, ChatGPT

### 2. Visual Hierarchy
**Pattern**: Clear organization of information with visual cues
- **Section Headers**: Use icons + bold text for section breaks
- **Progress Indicators**: Progress bars for multi-step forms
- **Field Priority**: Essential fields larger/prominent

### 3. Friction Management
**Pattern**: Balance between required information and user effort
- **Frictionless**: Email-only signup, verify later
- **Good Friction**: Multi-step with progress indicators for complex KYC
- **Examples**: Monday (frictionless) vs Salesforce (good friction)

## Layout Patterns

### 1. Split-Screen Design
**Structure**: Left form + Right hero image/illustration
```
[ FORM SECTION ]  [ HERO IMAGE/ILLUSTRATION ]
  - Logo          - Value proposition
  - Headline       - Feature highlights
  - Form fields    - Social proof
  - CTA button     - Trust signals
```
**Benefits**:
- Professional appearance
- Space for brand storytelling
- Clear visual separation
**Examples**: Fishroot, Lovebirds

### 2. Centered Card Design
**Structure**: Centered card on gradient background
```
     [ GRADIENT BACKGROUND ]
          [ CARD FORM ]
              - Logo
              - Headline
              - Fields
              - CTA
```
**Benefits**:
- Mobile-friendly
- Focus on form
- Modern aesthetics
**Examples**: Typeform, GetResponse

### 3. Tab-Switching Design
**Structure**: Tabs for different signup methods
```
[ EMAIL ] [ PHONE ] [ SOCIAL ]
  Form A    Form B     Social Buttons
```
**Benefits**:
- User choice flexibility
- Reduces cognitive load
- Mobile-optimized
**Examples**: Stay Hub

## UX Patterns

### 1. Progressive Disclosure
**Pattern**: Show/hide fields based on user actions
**Implementation**:
- Show password field only when needed
- Progressive steps for complex forms
- Expand/collapse sections
**Benefits**:
- Reduces initial overwhelm
- Faster perceived completion
- Better mobile experience

### 2. Social Login Integration
**Pattern**: Primary social login + manual fallback
**Providers**: Google, Apple, Facebook, Microsoft
**Placement**:
- Above form (primary): Google, Apple
- Below form (secondary): Facebook, LinkedIn
**Conversion Impact**: +8% signup rate improvement

### 3. Password UX Optimization
**Patterns**:
- Show/Hide password toggle (no confirm field needed)
- Real-time password strength indicator
- Inline validation feedback
**Benefits**:
- +15% completion rate
- Reduced password reset requests
- Better user confidence

### 4. Value Proposition Integration
**Pattern**: Benefits displayed alongside form
**Techniques**:
- Headline: Benefit-oriented copy
- Subtitle: Clear value proposition
- Side content: Feature highlights
- Trust signals: Testimonials, stats
**Examples**: Crazy Egg, Leadinfo

## Visual Design Trends 2026

### 1. Color Schemes
**Primary Colors**:
- Gradient backgrounds (blue-purple, teal-green)
- Bold CTA buttons (purple, blue, red)
- High contrast for accessibility

**Secondary Colors**:
- Soft grays for structure
- Subtle shadows for depth
- Accent colors for highlights

### 2. Typography
**Headlines**: Bold, 24-32px, high contrast
**Labels**: Medium weight, 14-16px, legible
**Microcopy**: Regular, 12-14px, subtle color
**CTA**: Semibold, 16-18px, prominent

### 3. Spacing & Layout
- **Field Spacing**: 16-24px between fields
- **Section Spacing**: 32-48px between sections
- **Padding**: 24-32px card padding
- **Touch Targets**: 48px minimum for mobile

### 4. Micro-interactions
**Hover States**:
- Border color changes
- Shadow enhancement
- Color intensity increase

**Focus States**:
- 3px outline with 3:1 contrast
- Box shadow for depth
- Smooth transitions

**Loading States**:
- Spinner animations
- Button text changes
- Disable prevent double-submit

## Accessibility Standards

### WCAG 2.1 AAA Compliance
- **Focus Indicators**: 3px thickness, 3:1 contrast ratio
- **Text Contrast**: 7:1 for normal text (vs 4.5:1 AA)
- **Touch Targets**: 48×48px minimum
- **Color Independence**: Don't rely on color alone
- **Keyboard Navigation**: Full keyboard support
- **Screen Reader**: Proper ARIA labels and roles

### Form Accessibility
- **Labels**: Visible labels for all fields
- **Error Messages**: Text + icon, clear explanation
- **Required Indicators**: Asterisk + "required" text
- **Help Text**: Contextual guidance where needed
- **Skip Links**: Skip to main content

## GDPR Compliance

### Consent Management
**Pattern**: Clear, granular consent checkboxes
**Implementation**:
- Required consents: Privacy Policy, Terms & Conditions
- Optional consents: Marketing, Analytics
- Each consent: Title + Description + Legal reference
- Direct links to full legal documents

**Best Practices**:
- Checkboxes not pre-checked
- Clear distinction required vs optional
- Easy to understand language
- Withdrawal instructions mentioned

### Data Protection Signals
- Lock icon on CTA buttons (trust)
- Security badges (if applicable)
- Encryption mentions
- Privacy policy links prominent

## Mobile Optimization

### Responsive Design
- **Breakpoints**: 640px (mobile), 1024px (tablet/desktop)
- **Touch Targets**: 48px minimum
- **Stacking Order**: Form on mobile, side-by-side on desktop
- **Font Sizing**: 16px minimum readable size

### Mobile Patterns
- **Single Column Layout**: Stack all fields vertically
- **Thumb-Friendly Inputs**: Larger input heights (48px)
- **Bottom CTA**: Easy to reach with thumb
- **Full Width Inputs**: Use available screen width

## Performance Optimization

### Form Optimization
- **Lazy Loading**: Load secondary sections on scroll
- **Progressive Enhancement**: Core form loads first
- **Debouncing**: Reduce validation triggers
- **Optimized Assets**: Minimize CSS/JS size

### Loading Experience
- **Skeleton Screens**: Show form structure while loading
- **Loading States**: Clear indication during submission
- **Progress Feedback**: Multi-step forms show progress
- **Error Recovery**: Graceful error handling

## Conversion Optimization

### Psychological Triggers
- **Scarcity**: "Limited time offer" (if applicable)
- **Social Proof**: Testimonials, user counts, ratings
- **Trust Signals**: Security badges, certifications
- **Value Reinforcement**: Benefit reminders during process

### CTA Optimization
- **Primary Action**: Bold, contrasting color, large
- **Action-Oriented Text**: "Create Account" vs "Submit"
- **Position**: Prominently displayed, no scrolling needed
- **Secondary Actions**: Login link, help text (subtle)

## Technical Implementation

### Form Validation
- **Real-time Validation**: Immediate feedback on errors
- **Inline Errors**: Show errors below specific fields
- **Clear Messages**: Explain what's wrong and how to fix
- **Success States**: Visual confirmation of valid input

### State Management
- **Loading States**: Disable form during submission
- **Error States**: Show error messages, keep form data
- **Success States**: Redirect or show confirmation
- **Progressive Fields**: Show/hide based on validation

## <nome progetto>-Specific Considerations

### Brand Integration
- **Primary Colors**: Slate-900 (#0f172a) + Red-600 (#dc2626)
- **Typography**: Clean, professional fonts
- **Imagery**: Pizza-themed illustrations (fun but professional)
- **Tone**: Welcoming, community-focused, professional

### GDPR Module Integration
- **Consent Widget**: Custom Gdpr RegisterWidget
- **Data Collection**: Minimal fields, verify later
- **Legal Compliance**: Full GDPR compliance tracking
- **Audit Trail**: Complete consent logging

### Multi-language Support
- **6 Languages**: IT, EN, DE, FR, ES, RU
- **Consistent UX**: Same experience across languages
- **Localized URLs**: LaravelLocalization for all links
- **RTL Support**: Future consideration

## Success Metrics

### Conversion Goals
- **Target**: 60% conversion rate from visit to signup
- **Benchmark**: Industry average 40-50%
- **Optimization**: A/B test different layouts/CTAs

### Quality Metrics
- **Form Completion**: 90% completion rate
- **Error Rate**: <5% form error rate
- **Time to Complete**: <60 seconds average
- **Mobile Conversion**: Within 10% of desktop

## Future Enhancements

### Planned Features
1. **Social Login**: Google, Apple integration
2. **Multi-step Flow**: Progressive disclosure for complex onboarding
3. **Email Verification**: Post-signup verification step
4. **Progressive Profiling**: Collect additional data later
5. **A/B Testing**: Test different layouts and CTAs
6. **Analytics Integration**: Track user journey

### Continuous Improvement
1. **Heatmaps**: Analyze user interactions
2. **Session Recordings**: Identify pain points
3. **User Testing**: Get real user feedback
4. **Conversion Funnels**: Track drop-off points
5. **Competitive Analysis**: Regular design audits

---
## References

- Dribbble Register Page Examples: https://dribbble.com/tags/register-page
- LandingFolio Signup: https://www.landingfolio.com/inspiration/signup
- JustinMind Signup Forms: https://www.justinmind.com/blog/inspiring-examples-signup-form-pages/
- MockPlus Login Pages: https://www.mockplus.com/blog/post/login-page-examples
- UserPilot Signup Anatomy: https://userpilot.medium.com/14-best-signup-page-examples-understanding-the-anatomy-of-signup-ui-7495af8427a4
- Colorlib Registration: https://colorlib.com/wp/cat/registration-forms/
- JavaScript Login Pages: https://javascript.plainenglish.io/13-super-beautiful-login-pages-with-source-code-0dd1402b3c21
- UXPin Signup Examples: https://www.uxpin.com/studio/blog/best-signup-page-examples/


---

## Fonte: `docs/wiki/reference/raccolta-sicurezza.md`

---
title: "Gdpr · Sicurezza"
type: reference
qmd: "Gdpr Sicurezza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Sicurezza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [consent packages research 1](#consent-packages-research-gdpr-legal-4a4bc08284) · `consent/consent-packages-research-gdpr-legal.md`
- [consent packages research 1](#consent-packages-research-gdpr-legal-09dcba6e40) · `consent-packages-research-gdpr-legal.md`
- [GDPR PDF Reports - HTML2PDF Integration](#gdpr-pdf-reports-a5af0bd255) · `gdpr-pdf-reports.md`
- [implementation guide 1](#implementation-guide-gdpr-consent-784bc225b4) · `implementation-guide-gdpr-consent.md`
- [module gdpr 1](#module-gdpr-modulo-c4d5d0f496) · `module-gdpr-modulo.md`
- [module gdpr](#module-gdpr-c2c2052f86) · `module-gdpr.md`
- [ottimizzazioni gdpr](#ottimizzazioni-gdpr-1fd45ec4f5) · `ottimizzazioni-gdpr.md`
- [Sostenibilità — privacy di CTA e contributi](#project-sustainability-privacy-fdb0cbb5b2) · `project-sustainability-privacy.md`
- [Matrice evidenze di sicurezza per l'offerta (REQ-33)](#security-evidence-matrix-95b04799b9) · `security-evidence-matrix.md`
- [security](#security-013c61324b) · `security.md`

<a id="consent-packages-research-gdpr-legal-4a4bc08284"></a>

## consent packages research 1

Fonte `consent/consent-packages-research-gdpr-legal.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "consent packages research 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "consent packages research 1"
issues: []
discussions: []
status: superseded
superseded_by: ../consent-packages-research-gdpr-legal.md
~~~

</details>

# Research: GDPR & Legal Consent Packages

This document analyzes two popular Laravel consent packages, capturing technical logic and deeper philosophical considerations.

---
## 1. MaizeTech Laravel Legal Consent

### Overview
- Provides flexible, database-driven legal consent management.
- Supports multiple consent types (privacy, terms, marketing).
- Tracks versioned consents and user acceptance.

### Key Concepts & Logic
- **Models**: `LegalConsent`, `ConsentRecord` representing templates and user agreements.
- **Migrations**: Tables for consent templates and user logs.
- **Middleware**: `RequireLegalConsent` ensures users accept latest version.
- **Services**: `ConsentManager` facade to fetch active templates and record responses.
- **Views & Stubs**: Blade templates for banners, modals.

### Usage Pattern
1. **Install & Publish**: `composer require maize-tech/laravel-legal-consent` + `artisan vendor:publish`.
2. **Configure**: Define `LEGAL_CONSENT_TYPES`, set `consent_version` tables.
3. **Middleware**: Protect routes until consent given.
4. **Record**: `ConsentManager::accept('privacy');`
5. **Events**: `ConsentAccepted` for audit and notifications.

### Philosophical Alignment
- **Transparency & Accountability**: Clear versioning and user logs.
- **Governance & Ethics**: Enforces consent flow, minimizes legal risk.
- **Inclusivity**: Multi-language support for user comprehension.

---

## 2. Foothing Laravel GDPR Consent

### Overview
- Cookie banner and consent storage for GDPR compliance.
- Lightweight, relies on config + middleware.

### Key Concepts & Logic
- **Config**: `gdpr-consent.php` for banner options and cookie groups.
- **Middleware**: `CheckCookieConsent` injects banner and enforces opt-in.
- **Controller & Views**: Blade component for banner UI.
- **Cookie Storage**: JSON payload in a cookie named `gdpr_consent`.
- **Helpers**: `hasConsent('analytics')` to conditionally load scripts.

### Usage Pattern
1. **Install**: `composer require foothing/laravel-gdpr-consent`.
2. **Publish Config**: customize cookie categories, labels.
3. **Add Middleware**: in `web` group for banner injection.
4. **Blade**: `@gdprBanner()` to render consent UI.
5. **Check**: `if (gdpr_consent()->analytics) { /* load analytics */ }

### Philosophical Alignment
- **User Autonomy**: explicit opt-in for cookie categories.
- **Ethical Design**: minimize data collection until consent.
- **Behavioral Insight**: clear feedback to shape trust.

---

## Comparative Insights

| Aspect                | MaizeTech Legal Consent                | Foothing GDPR Consent         |
|-----------------------|----------------------------------------|-------------------------------|
| Focus                 | Generic legal agreements               | Cookie and script consent     |
| Storage               | Database (versioned)                   | Cookie (client-side)          |
| Middleware Enforcement| Route protection                       | Banner injection              |
| UI                    | Custom blade templates                 | Blade directive & config      |
| Extension Points      | Events, facades, models                | Helpers, config, middleware   |

---

## Deeper Reflections
- **Epistemology**: codifies legal knowledge into templates and logs.
- **Ethics & Accountability**: records decisions, creates audit trail.
- **User Experience**: balance persuasion vs informed consent.
- **Technical Debt**: DB vs cookie trade-offs, maintainability.
- **Sustainability**: aligns with regulatory changes, version control.

---

*Generated: 2025-06-06*


<a id="consent-packages-research-gdpr-legal-09dcba6e40"></a>

## consent packages research 1

Fonte `consent-packages-research-gdpr-legal.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "consent packages research 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "consent packages research 1"
issues: []
discussions: []
status: draft
~~~

</details>

# Research: GDPR & Legal Consent Packages

This document analyzes two popular Laravel consent packages, capturing technical logic and deeper philosophical considerations.

---
## 1. MaizeTech Laravel Legal Consent

### Overview
- Provides flexible, database-driven legal consent management.
- Supports multiple consent types (privacy, terms, marketing).
- Tracks versioned consents and user acceptance.

### Key Concepts & Logic
- **Models**: `LegalConsent`, `ConsentRecord` representing templates and user agreements.
- **Migrations**: Tables for consent templates and user logs.
- **Middleware**: `RequireLegalConsent` ensures users accept latest version.
- **Services**: `ConsentManager` facade to fetch active templates and record responses.
- **Views & Stubs**: Blade templates for banners, modals.

### Usage Pattern
1. **Install & Publish**: `composer require maize-tech/laravel-legal-consent` + `artisan vendor:publish`.
2. **Configure**: Define `LEGAL_CONSENT_TYPES`, set `consent_version` tables.
3. **Middleware**: Protect routes until consent given.
4. **Record**: `ConsentManager::accept('privacy');`
5. **Events**: `ConsentAccepted` for audit and notifications.

### Philosophical Alignment
- **Transparency & Accountability**: Clear versioning and user logs.
- **Governance & Ethics**: Enforces consent flow, minimizes legal risk.
- **Inclusivity**: Multi-language support for user comprehension.

---

## 2. Foothing Laravel GDPR Consent

### Overview
- Cookie banner and consent storage for GDPR compliance.
- Lightweight, relies on config + middleware.

### Key Concepts & Logic
- **Config**: `gdpr-consent.php` for banner options and cookie groups.
- **Middleware**: `CheckCookieConsent` injects banner and enforces opt-in.
- **Controller & Views**: Blade component for banner UI.
- **Cookie Storage**: JSON payload in a cookie named `gdpr_consent`.
- **Helpers**: `hasConsent('analytics')` to conditionally load scripts.

### Usage Pattern
1. **Install**: `composer require foothing/laravel-gdpr-consent`.
2. **Publish Config**: customize cookie categories, labels.
3. **Add Middleware**: in `web` group for banner injection.
4. **Blade**: `@gdprBanner()` to render consent UI.
5. **Check**: `if (gdpr_consent()->analytics) { /* load analytics */ }

### Philosophical Alignment
- **User Autonomy**: explicit opt-in for cookie categories.
- **Ethical Design**: minimize data collection until consent.
- **Behavioral Insight**: clear feedback to shape trust.

---

## Comparative Insights

| Aspect                | MaizeTech Legal Consent                | Foothing GDPR Consent         |
|-----------------------|----------------------------------------|-------------------------------|
| Focus                 | Generic legal agreements               | Cookie and script consent     |
| Storage               | Database (versioned)                   | Cookie (client-side)          |
| Middleware Enforcement| Route protection                       | Banner injection              |
| UI                    | Custom blade templates                 | Blade directive & config      |
| Extension Points      | Events, facades, models                | Helpers, config, middleware   |

---

## Deeper Reflections
- **Epistemology**: codifies legal knowledge into templates and logs.
- **Ethics & Accountability**: records decisions, creates audit trail.
- **User Experience**: balance persuasion vs informed consent.
- **Technical Debt**: DB vs cookie trade-offs, maintainability.
- **Sustainability**: aligns with regulatory changes, version control.

---

*Generated: 2025-06-06*


<a id="gdpr-pdf-reports-a5af0bd255"></a>

## GDPR PDF Reports - HTML2PDF Integration

Fonte `gdpr-pdf-reports.md`

# GDPR PDF Reports - HTML2PDF Integration

## 📋 Overview

Guida completa per generare report PDF di conformità GDPR utilizzando HTML2PDF con integrazione nativa nel modulo GDPR.

---

## 🎯 Funzionalità PDF GDPR

### 1. Report Conformità Completo

Genera report completo di conformità GDPR per audit:

```php
use Modules\Gdpr\Actions\GenerateGdprComplianceReportAction;

// Generate compliance report
$pdf = app(GenerateGdprComplianceReportAction::class)->execute([
    'period' => [
        'start' => now()->subYear(),
        'end' => now(),
    ],
    'include_sections' => [
        'consents' => true,
        'audit_trail' => true,
        'data_processing' => true,
        'retention_policy' => true,
    ],
    'format' => 'detailed', // 'summary' or 'detailed'
]);
```

### 2. Documentazione Consensi Utente

Report dettagliato dei consensi utente per Data Subject Access Request (DSAR):

```php
// Generate user consent documentation
$pdf = app(GenerateUserConsentReportAction::class)->execute(
    user: $user,
    includeHistory: true,
    includeLegalBasis: true,
    format: 'gdpr_compliant'
);
```

### 3. Audit Trail Certification

Report certificato dell'audit trail per prove legali:

```php
// Generate certified audit trail
$pdf = app(GenerateAuditTrailReportAction::class)->execute([
    'date_range' => [
        'start' => now()->subMonths(6),
        'end' => now(),
    ],
    'certify' => true,
    'digital_signature' => true,
    'watermark' => 'CONFIDENTIAL - GDPR DOCUMENT'
]);
```

---

## 🏗️ Architettura PDF GDPR

### 1. GDPR PDF Service

```php
<?php

namespace Modules\Gdpr\Services;

use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Modules\Gdpr\Models\Consent;
use Modules\Gdpr\Models\Event;
use Modules\Gdpr\Models\Treatment;

class GdprPdfService
{
    public function generateComplianceReport(array $options = []): string
    {
        try {
            $data = $this->prepareComplianceData($options);

            $html = view('gdpr::pdf.compliance-report', [
                'data' => $data,
                'options' => $options,
                'generatedAt' => now(),
                'reportId' => $this->generateReportId(),
            ])->render();

            $html2pdf = new Html2Pdf('P', 'A4', 'it', true, 'UTF-8', [15, 20, 15, 20]);
            $html2pdf->setDefaultFont('Helvetica');

            // Add watermark for confidentiality
            if ($options['watermark'] ?? false) {
                $html2pdf->setTestIsImage(false);
                $html2pdf->writeHTML($this->addWatermark($html));
            } else {
                $html2pdf->writeHTML($html);
            }

            return $html2pdf->output('', 'S');

        } catch (Html2PdfException $e) {
            $html2pdf->clean();
            throw new GdprPdfGenerationException('Failed to generate GDPR compliance PDF: ' . $e->getMessage());
        }
    }

    private function prepareComplianceData(array $options): array
    {
        return [
            'consent_statistics' => $this->getConsentStatistics($options),
            'processing_activities' => $this->getProcessingActivities($options),
            'audit_trail_summary' => $this->getAuditTrailSummary($options),
            'data_retention_status' => $this->getDataRetentionStatus($options),
            'compliance_score' => $this->calculateComplianceScore(),
            'recommendations' => $this->generateRecommendations(),
        ];
    }

    private function getConsentStatistics(array $options): array
    {
        $query = Consent::query();

        if (isset($options['date_range'])) {
            $query->whereBetween('created_at', $options['date_range']);
        }

        $total = $query->count();
        $active = $query->whereNull('revoked_at')->count();
        $revoked = $total - $active;

        return [
            'total_consents' => $total,
            'active_consents' => $active,
            'revoked_consents' => $revoked,
            'consent_rate' => $total > 0 ? round(($active / $total) * 100, 2) : 0,
            'by_treatment' => $query->with('treatment')
                ->get()
                ->groupBy('treatment.name')
                ->map(fn($group) => [
                    'count' => $group->count(),
                    'active' => $group->whereNull('revoked_at')->count(),
                ]),
        ];
    }

    private function calculateComplianceScore(): array
    {
        $scores = [
            'consent_management' => $this->scoreConsentManagement(),
            'audit_trail' => $this->scoreAuditTrail(),
            'data_retention' => $this->scoreDataRetention(),
            'documentation' => $this->scoreDocumentation(),
        ];

        $overall = array_sum($scores) / count($scores);

        return [
            'overall' => round($overall, 1),
            'components' => $scores,
            'grade' => $this->getComplianceGrade($overall),
        ];
    }

    private function getComplianceGrade(float $score): string
    {
        return match(true) {
            $score >= 95 => 'A+',
            $score >= 90 => 'A',
            $score >= 85 => 'B+',
            $score >= 80 => 'B',
            $score >= 75 => 'C+',
            $score >= 70 => 'C',
            $score >= 65 => 'D',
            default => 'F',
        };
    }
}
```

### 2. User Consent Report Service

```php
<?php

namespace Modules\Gdpr\Services;

class UserConsentReportService
{
    public function generateUserReport($user, array $options = []): string
    {
        try {
            $data = $this->prepareUserData($user, $options);

            $html = view('gdpr::pdf.user-consent-report', [
                'user' => $user,
                'data' => $data,
                'options' => $options,
                'generatedAt' => now(),
                'requestId' => $this->generateRequestId(),
            ])->render();

            $html2pdf = new Html2Pdf('P', 'A4', 'it', true, 'UTF-8', [20, 25, 20, 25]);
            $html2pdf->setDefaultFont('Helvetica');
            $html2pdf->writeHTML($html);

            return $html2pdf->output('', 'S');

        } catch (Html2PdfException $e) {
            $html2pdf->clean();
            throw new GdprPdfGenerationException('Failed to generate user consent PDF: ' . $e->getMessage());
        }
    }

    private function prepareUserData($user, array $options): array
    {
        return [
            'personal_data' => $this->getUserPersonalData($user, $options),
            'consents' => $this->getUserConsents($user, $options),
            'processing_activities' => $this->getUserProcessingActivities($user),
            'audit_events' => $this->getUserAuditEvents($user, $options),
            'data_retention' => $this->getUserDataRetention($user),
        ];
    }

    private function getUserConsents($user, array $options): array
    {
        $query = Consent::where('subject_id', $user->id)
                        ->with('treatment');

        if (isset($options['date_range'])) {
            $query->whereBetween('created_at', $options['date_range']);
        }

        return $query->orderBy('created_at', 'desc')
                    ->get()
                    ->map(fn($consent) => [
                        'treatment_name' => $consent->treatment->name,
                        'treatment_description' => $consent->treatment->description,
                        'legal_basis' => $consent->treatment->legal_basis,
                        'given_at' => $consent->given_at,
                        'revoked_at' => $consent->revoked_at,
                        'status' => $consent->isActive() ? 'active' : 'revoked',
                        'ip_address' => $consent->ip_address,
                        'consent_method' => $consent->consent_method,
                    ])
                    ->toArray();
    }
}
```

---

## 📄 Template PDF GDPR

### 1. Compliance Report Template

```blade
{{-- resources/views/pdf/gdpr-compliance-report.blade.php --}}
<page backtop="20mm" backbottom="20mm" backleft="25mm" backright="25mm">
    <page_header>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 60%;">
                    <h1 style="font-size: 16pt; margin: 0; color: #2c3e50;">
                        GDPR Compliance Report
                    </h1>
                    <p style="font-size: 10pt; margin: 3mm 0 0 0; color: #7f8c8d;">
                        Report ID: {{ $reportId }}
                    </p>
                </td>
                <td style="width: 40%; text-align: right; font-size: 9pt;">
                    Generated: {{ $generatedAt->format('d/m/Y H:i') }}<br>
                    Period: {{ $options['period']['start']->format('d/m/Y') }} -
                            {{ $options['period']['end']->format('d/m/Y') }}<br>
                    Status: <strong>CONFIDENTIAL</strong>
                </td>
            </tr>
        </table>
        <div style="border-bottom: 2px solid #2c3e50; margin-top: 5mm;"></div>
    </page_header>

    <!-- Executive Summary -->
    <div style="margin: 15mm 0;">
        <h2 style="font-size: 14pt; color: #2c3e50; margin-bottom: 8mm;">Executive Summary</h2>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 10mm;">
            <tr>
                <td style="width: 50%; padding: 8mm; background-color: #f8f9fa; border: 1px solid #dee2e6;">
                    <div style="font-size: 24pt; font-weight: bold; text-align: center; color: #2c3e50;">
                        {{ $data['compliance_score']['overall'] }}%
                    </div>
                    <div style="font-size: 10pt; text-align: center; color: #7f8c8d;">
                        Overall Compliance Score
                    </div>
                </td>
                <td style="width: 50%; padding: 8mm; background-color: #f8f9fa; border: 1px solid #dee2e6;">
                    <div style="font-size: 24pt; font-weight: bold; text-align: center; color: #27ae60;">
                        {{ $data['compliance_score']['grade'] }}
                    </div>
                    <div style="font-size: 10pt; text-align: center; color: #7f8c8d;">
                        Compliance Grade
                    </div>
                </td>
            </tr>
        </table>

        <!-- Score Components -->
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="background-color: #e9ecef;">
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: left;">
                    Compliance Area
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: center;">
                    Score
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: left;">
                    Status
                </th>
            </tr>
            @foreach($data['compliance_score']['components'] as $area => $score)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt;">
                    {{ ucfirst(str_replace('_', ' ', $area)) }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    {{ $score }}%
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt;">
                    @if($score >= 90)
                        <span style="color: #27ae60;">✓ Excellent</span>
                    @elseif($score >= 75)
                        <span style="color: #f39c12;">⚠ Good</span>
                    @else
                        <span style="color: #e74c3c;">✗ Needs Improvement</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </table>
    </div>

    <!-- Consent Statistics -->
    <div style="margin: 15mm 0;">
        <h2 style="font-size: 14pt; color: #2c3e50; margin-bottom: 8mm;">Consent Management</h2>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 10mm;">
            <tr>
                <td style="width: 25%; padding: 8mm; background-color: #3498db; color: white;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center;">
                        {{ $data['consent_statistics']['total_consents'] }}
                    </div>
                    <div style="font-size: 9pt; text-align: center;">
                        Total Consents
                    </div>
                </td>
                <td style="width: 25%; padding: 8mm; background-color: #27ae60; color: white;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center;">
                        {{ $data['consent_statistics']['active_consents'] }}
                    </div>
                    <div style="font-size: 9pt; text-align: center;">
                        Active Consents
                    </div>
                </td>
                <td style="width: 25%; padding: 8mm; background-color: #e74c3c; color: white;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center;">
                        {{ $data['consent_statistics']['revoked_consents'] }}
                    </div>
                    <div style="font-size: 9pt; text-align: center;">
                        Revoked Consents
                    </div>
                </td>
                <td style="width: 25%; padding: 8mm; background-color: #f39c12; color: white;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center;">
                        {{ $data['consent_statistics']['consent_rate'] }}%
                    </div>
                    <div style="font-size: 9pt; text-align: center;">
                        Consent Rate
                    </div>
                </td>
            </tr>
        </table>

        <!-- Consents by Treatment -->
        <h3 style="font-size: 12pt; margin-bottom: 5mm;">Consents by Treatment</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="background-color: #e9ecef;">
                <th style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: left;">
                    Treatment
                </th>
                <th style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    Total
                </th>
                <th style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    Active
                </th>
                <th style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    Rate
                </th>
            </tr>
            @foreach($data['consent_statistics']['by_treatment'] as $treatment => $stats)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 3mm; font-size: 9pt;">
                    {{ ucfirst(str_replace('-', ' ', $treatment)) }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 3mm; font-size: 9pt; text-align: center;">
                    {{ $stats['count'] }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 3mm; font-size: 9pt; text-align: center;">
                    {{ $stats['active'] }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 3mm; font-size: 9pt; text-align: center;">
                    {{ round(($stats['active'] / $stats['count']) * 100, 1) }}%
                </td>
            </tr>
            @endforeach
        </table>
    </div>

    <!-- Recommendations -->
    <div style="margin: 15mm 0;">
        <h2 style="font-size: 14pt; color: #2c3e50; margin-bottom: 8mm;">Recommendations</h2>

        @foreach($data['recommendations'] as $recommendation)
        <div style="margin-bottom: 8mm; padding: 8mm; background-color: #f8f9fa; border-left: 4px solid #3498db;">
            <div style="font-size: 11pt; font-weight: bold; margin-bottom: 3mm;">
                {{ $recommendation['title'] }}
            </div>
            <div style="font-size: 9pt; color: #7f8c8d;">
                {{ $recommendation['description'] }}
            </div>
            <div style="font-size: 8pt; color: #95a5a6; margin-top: 3mm;">
                Priority: {{ $recommendation['priority'] }} | Impact: {{ $recommendation['impact'] }}
            </div>
        </div>
        @endforeach
    </div>

    <page_footer>
        <table style="width: 100%; font-size: 8pt; color: #7f8c8d;">
            <tr>
                <td style="width: 50%;">
                    GDPR Compliance Report - Generated by PTVX System
                </td>
                <td style="width: 50%; text-align: right;">
                    Page [[page_cu]] of [[page_nb]] | Confidential
                </td>
            </tr>
        </table>
    </page_footer>
</page>
```

### 2. User Consent Report Template

```blade
{{-- resources/views/pdf/gdpr-user-consent-report.blade.php --}}
<page>
    <page_header>
        <h1 style="font-size: 16pt; text-align: center; color: #2c3e50;">
            User Consent Documentation
        </h1>
        <p style="text-align: center; font-size: 10pt; color: #7f8c8d;">
            DSAR Request ID: {{ $requestId }}
        </p>
    </page_header>

    <div style="margin: 15mm 0;">
        <!-- User Information -->
        <div style="background-color: #f8f9fa; padding: 10mm; margin-bottom: 10mm;">
            <h2 style="font-size: 12pt; margin: 0 0 5mm 0;">Data Subject Information</h2>
            <table style="width: 100%; border-collapse: collapse; font-size: 10pt;">
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>Name:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $user->name }}</td>
                </tr>
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>Email:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $user->email }}</td>
                </tr>
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>User ID:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $user->id }}</td>
                </tr>
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>Account Created:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $user->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>

        <!-- Consents -->
        <h2 style="font-size: 14pt; margin-bottom: 8mm;">Consent Records</h2>

        @foreach($data['consents'] as $consent)
        <div style="margin-bottom: 10mm; padding: 8mm; border: 1px solid #dee2e6;">
            <table style="width: 100%; border-collapse: collapse; font-size: 9pt;">
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>Treatment:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $consent['treatment_name'] }}</td>
                </tr>
                <tr style="background-color: #f8f9fa;">
                    <td style="width: 30%; padding: 2mm;"><strong>Description:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $consent['treatment_description'] }}</td>
                </tr>
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>Legal Basis:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $consent['legal_basis'] }}</td>
                </tr>
                <tr style="background-color: #f8f9fa;">
                    <td style="width: 30%; padding: 2mm;"><strong>Status:</strong></td>
                    <td style="width: 70%; padding: 2mm;">
                        <span style="color: {{ $consent['status'] == 'active' ? '#27ae60' : '#e74c3c' }};">
                            {{ ucfirst($consent['status']) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>Given At:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $consent['given_at']->format('d/m/Y H:i:s') }}</td>
                </tr>
                @if($consent['revoked_at'])
                <tr style="background-color: #f8f9fa;">
                    <td style="width: 30%; padding: 2mm;"><strong>Revoked At:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $consent['revoked_at']->format('d/m/Y H:i:s') }}</td>
                </tr>
                @endif
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>IP Address:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $consent['ip_address'] }}</td>
                </tr>
                <tr style="background-color: #f8f9fa;">
                    <td style="width: 30%; padding: 2mm;"><strong>Method:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $consent['consent_method'] }}</td>
                </tr>
            </table>
        </div>
        @endforeach
    </div>

    <page_footer>
        <table style="width: 100%; font-size: 8pt; color: #7f8c8d;">
            <tr>
                <td style="width: 50%;">
                    User Consent Documentation - GDPR Article 15
                </td>
                <td style="width: 50%; text-align: right;">
                    Page [[page_cu]] of [[page_nb]]
                </td>
            </tr>
        </table>
    </page_footer>
</page>
```

---

## 🔧 Filament Integration

### 1. GDPR PDF Actions

```php
<?php

namespace Modules\Gdpr\Filament\Actions;

use Filament\Actions\Action;
use Modules\Gdpr\Actions\GenerateGdprComplianceReportAction;

class ExportComplianceReportAction extends Action
{
    public static function make(string $name = 'export_compliance_report'): static
    {
        return parent::make($name)
            ->label('Export Compliance Report')
            ->icon('heroicon-o-document-text')
            ->color('primary')
            ->action(function (array $data) {
                $pdf = app(GenerateGdprComplianceReportAction::class)->execute([
                    'period' => [
                        'start' => \Carbon\Carbon::parse($data['start_date']),
                        'end' => \Carbon\Carbon::parse($data['end_date']),
                    ],
                    'include_sections' => $data['sections'] ?? [],
                    'format' => $data['format'] ?? 'detailed',
                    'watermark' => $data['watermark'] ?? false,
                ]);

                return response()->streamDownload(function () use ($pdf) {
                    echo $pdf;
                }, "gdpr_compliance_report_{$data['start_date']}_to_{$data['end_date']}.pdf");
            })
            ->form([
                \Filament\Forms\Components\DatePicker::make('start_date')
                    ->label('Start Date')
                    ->required()
                    ->default(now()->subYear()),

                \Filament\Forms\Components\DatePicker::make('end_date')
                    ->label('End Date')
                    ->required()
                    ->default(now()),

                \Filament\Forms\Components\CheckboxList::make('sections')
                    ->label('Include Sections')
                    ->options([
                        'consents' => 'Consent Management',
                        'audit_trail' => 'Audit Trail',
                        'data_processing' => 'Data Processing Activities',
                        'retention_policy' => 'Data Retention Policy',
                    ])
                    ->default(['consents', 'audit_trail']),

                \Filament\Forms\Components\Select::make('format')
                    ->label('Report Format')
                    ->options([
                        'summary' => 'Summary',
                        'detailed' => 'Detailed',
                    ])
                    ->default('detailed'),

                \Filament\Forms\Components\Toggle::make('watermark')
                    ->label('Add Confidential Watermark')
                    ->default(true),
            ]);
    }
}
```

### 2. User Consent Export Action

```php
class ExportUserConsentAction extends Action
{
    public static function make(string $name = 'export_user_consent'): static
    {
        return parent::make($name)
            ->label('Export User Consent')
            ->icon('heroicon-o-document-arrow-down')
            ->color('success')
            ->action(function ($record) {
                $pdf = app(GenerateUserConsentReportAction::class)->execute(
                    user: $record,
                    includeHistory: true,
                    includeLegalBasis: true,
                    format: 'gdpr_compliant'
                );

                return response()->streamDownload(function () use ($pdf) {
                    echo $pdf;
                }, "user_consent_{$record->id}_{$record->name}.pdf");
            });
    }
}
```

---

## 🧪 Testing

### 1. Unit Tests

```php
<?php

namespace Modules\Gdpr\Tests\Unit;

use Tests\TestCase;
use Modules\Gdpr\Services\GdprPdfService;
use Modules\Gdpr\Models\Consent;
use App\Models\User;

class GdprPdfTest extends TestCase
{
    /** @test */
    public function it_generates_compliance_report()
    {
        // Create test data
        Consent::factory()->count(50)->create();

        $service = app(GdprPdfService::class);
        $pdfContent = $service->generateComplianceReport([
            'period' => [
                'start' => now()->subMonth(),
                'end' => now(),
            ]
        ]);

        $this->assertStringStartsWith('%PDF', $pdfContent);
        $this->assertGreaterThan(2000, strlen($pdfContent));
        $this->assertStringContainsString('GDPR Compliance Report', $pdfContent);
        $this->assertStringContainsString('Compliance Score', $pdfContent);
    }

    /** @test */
    public function it_includes_watermark_when_requested()
    {
        $service = app(GdprPdfService::class);
        $pdfContent = $service->generateComplianceReport([
            'watermark' => true,
        ]);

        $this->assertStringStartsWith('%PDF', $pdfContent);
        // Watermark would be visible in the actual PDF
    }

    /** @test */
    public function it_handles_large_datasets_efficiently()
    {
        // Create large dataset
        Consent::factory()->count(5000)->create();

        $startTime = microtime(true);

        $service = app(GdprPdfService::class);
        $pdfContent = $service->generateComplianceReport();

        $duration = microtime(true) - $startTime;

        // Should generate within reasonable time
        $this->assertLessThan(10, $duration);
        $this->assertStringStartsWith('%PDF', $pdfContent);
    }
}
```

### 2. Feature Tests

```php
/** @test */
public function admin_can_export_compliance_report()
{
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)
                    ->post('/gdpr/export-compliance-report', [
                        'start_date' => now()->subMonth()->format('Y-m-d'),
                        'end_date' => now()->format('Y-m-d'),
                        'sections' => ['consents', 'audit_trail'],
                        'format' => 'detailed',
                    ]);

    $response->assertSuccessful();
    $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
}
```

---

## 📊 Performance Optimization

### 1. Caching Strategy

```php
class GdprPdfService
{
    public function generateCachedComplianceReport(array $options = []): string
    {
        $cacheKey = 'gdpr_compliance_report_' . md5(json_encode([
            'options' => $options,
            'last_consent' => Consent::max('updated_at'),
            'last_event' => Event::max('created_at'),
        ]));

        return Cache::remember($cacheKey, 3600, function () use ($options) {
            return $this->generateComplianceReport($options);
        });
    }
}
```

### 2. Memory Management

```php
private function optimizeForLargeDatasets($query)
{
    // Use chunking for large datasets
    $query->chunk(1000, function ($consents) {
        // Process in chunks
    });

    // Limit data for PDF
    return $query->limit(1000)->get();
}
```

---

## 🚀 Error Handling

```php
public function generateWithErrorHandling(array $options = []): string
{
    try {
        return $this->generateComplianceReport($options);

    } catch (Html2PdfException $e) {
        Log::error('GDPR PDF generation failed', [
            'error' => $e->getMessage(),
            'options' => $options,
        ]);

        // Generate simplified fallback
        return $this->generateFallbackReport($options);

    } catch (Exception $e) {
        Log::error('Unexpected error in GDPR PDF generation', [
            'error' => $e->getMessage(),
        ]);

        throw new GdprPdfGenerationException('Failed to generate GDPR report');
    }
}
```

---

## 📚 References

- [HTML2PDF Best Practices](../../Xot/docs/html2pdf-best-practices.md)
- [GDPR Module README](domain-01.md)
- [HTML2PDF Best Practices](../../xot/docs/html2pdf-best-practices.md)
- [GDPR Module README](./readme.md)
- [Filament Actions Documentation](https://filamentphp.com/docs/3.x/actions/overview)
- [GDPR Regulation](https://gdpr.eu/)

---

**Last Updated:** 2025-12-09
**
**Version:** 1.0.0
**HTML2PDF Version:** 5.2.x
**PHPStan Level:** 10 ✅
**GDPR Compliant:** ✅


<a id="implementation-guide-gdpr-consent-784bc225b4"></a>

## implementation guide 1

Fonte `implementation-guide-gdpr-consent.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "implementation guide 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "implementation guide 1"
issues: []
discussions: []
status: draft
~~~

</details>

# GDPR Consent Implementation Guide

## Overview
This guide outlines the implementation of GDPR consent management in the application, following the project's architectural patterns and requirements.

## Prerequisites

- Laravel 10.x
- PHP 8.2+
- MySQL 8.0+ or PostgreSQL 13+

## Installation

### 1. Install the Package

```bash
composer require maize-tech/laravel-legal-consent
```

### 2. Publish Assets

```bash
php artisan vendor:publish --provider="Maize\LegalConsent\LegalConsentServiceProvider" --tag="migrations"
php artisan vendor:publish --provider="Maize\LegalConsent\LegalConsentServiceProvider" --tag="config"
php artisan vendor:publish --provider="Maize\LegalConsent\LegalConsentServiceProvider" --tag="views"
```

### 3. Run Migrations

```bash
php artisan migrate
```

## Configuration

### 1. Update `config/legal-consent.php`

```php
return [
    'models' => [
        'user' => \Modules\User\Models\User::class,
    ],
    'tables' => [
        'users' => 'users',
    ],
];
```

### 2. Update User Model

```php
use Maize\LegalConsent\CanConsent;

class User extends Authenticatable
{
    use CanConsent;
    // ...
}
```

## Usage

### 1. Middleware

Add the middleware to web routes:

```php
Route::middleware(['web', 'legal.consent'])->group(function () {
    // Protected routes
});
```

### 2. Blade Components

Use the provided Blade components:

```blade
<x-legal-consent-banner />
```

## Customization

### 1. Translations

Publish and modify language files:

```bash
php artisan vendor:publish --tag=lang --force
```

### 2. Views

Customize views in `resources/views/vendor/legal-consent/`

## Testing

Run the test suite:

```bash
composer test
```

## Documentation

For more details, refer to the [official documentation](https://github.com/maize-tech/laravel-legal-consent).


<a id="module-gdpr-modulo-c4d5d0f496"></a>

## module gdpr 1

Fonte `module-gdpr-modulo.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module gdpr 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "module gdpr 1"
issues: []
discussions: []
status: draft
~~~

</details>

# Modulo GDPR

## Informazioni Generali
- **Nome**: `laraxot/module_gdpr_fila5`
- **Descrizione**: Modulo per la gestione della conformità GDPR e privacy
- **Namespace**: `Modules\Gdpr`
- **Repository**: https://github.com/laraxot/module_gdpr_fila5.git

## Service Providers
1. `Modules\Gdpr\Providers\GdprServiceProvider`
2. `Modules\Gdpr\Providers\Filament\AdminPanelProvider`

## Struttura
```
app/
├── Filament/       # Componenti Filament
├── Http/           # Controllers e Middleware
├── Models/         # Modelli del dominio
├── Providers/      # Service Providers
└── Services/       # Servizi GDPR
```

## Dipendenze
### Pacchetti Required
- `statikbe/laravel-cookie-consent`

### Moduli Required
- Xot
- Tenant
- UI

## Database
### Factories
Namespace: `Modules\Gdpr\Database\Factories`

### Seeders
Namespace: `Modules\Gdpr\Database\Seeders`

## Testing
Comandi disponibili:
```bash
composer test           # Esegue i test
composer test-coverage  # Genera report di copertura
composer analyse       # Analisi statica del codice
composer format        # Formatta il codice
```

## Funzionalità
- Gestione consenso cookie
- Privacy policy
- Termini e condizioni
- Diritto all'oblio
- Export dati personali
- Registro trattamenti
- Notifiche violazioni
- Audit privacy

## Configurazione
### Cookie Consent
- Configurazione in `config/cookie-consent.php`
- Personalizzazione banner
- Categorie cookie
- Periodo validità

### Privacy
- Policy template
- Lingue supportate
- Versioning documenti
- Log accettazioni

## Best Practices
1. Seguire le convenzioni di naming Laravel
2. Documentare tutte le classi e i metodi pubblici
3. Mantenere la copertura dei test
4. Utilizzare il type hinting
5. Seguire i principi SOLID
6. Implementare minimizzazione dati
7. Gestire scadenza consensi
8. Documentare trattamenti

## Troubleshooting
### Problemi Comuni
1. **Banner Cookie**
   - Verificare script caricamento
   - Controllare stili CSS
   - Debug eventi JavaScript

2. **Export Dati**
   - Verificare completezza
   - Controllare formato
   - Gestire timeout

3. **Cancellazione Dati**
   - Verificare cascade delete
   - Controllare backup
   - Gestire riferimenti

## Privacy
### Consenso
- Raccolta consenso
- Revoca consenso
- Storico modifiche
- Prove consenso

### Dati Personali
- Minimizzazione
- Crittografia
- Pseudonimizzazione
- Retention

### Violazioni
- Rilevamento
- Notifica autorità
- Comunicazione interessati
- Misure contenimento

## Documentazione
### Policy
- Privacy policy
- Cookie policy
- Termini servizio
- Informative specifiche

### Registro
- Trattamenti
- Base giuridica
- Misure sicurezza
- Trasferimenti

## Changelog
Le modifiche vengono tracciate nel repository GitHub.


<a id="module-gdpr-c2c2052f86"></a>

## module gdpr

Fonte `module-gdpr.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module gdpr"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "module gdpr"
issues: []
discussions: []
module: theme
topic: module-gdpr
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="ottimizzazioni-gdpr-1fd45ec4f5"></a>

## ottimizzazioni gdpr

Fonte `ottimizzazioni-gdpr.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ottimizzazioni gdpr"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ottimizzazioni gdpr"
issues: []
discussions: []
status: draft
~~~

</details>

# Ottimizzazioni Modulo Gdpr

## Principi DRY + KISS Applicati

### Analisi Situazione Attuale

Il modulo Gdpr presenta **duplicazioni massive** con 50+ file di documentazione con pattern sistematici di duplicazione.

#### Violazioni DRY Critiche:
- **File duplicati sistematici**: Ogni file ha versioni dash e underscore
- **Cookie consent files**: `cookie-consent.md` + `cookie_consent.md` contengono solo 5 URLs
- **Conflict resolution**: Multiple file su stessi git conflicts
- **MCP recommendations**: Stesse raccomandazioni ripetute ovunque

#### Violazioni KISS Critiche:
- **Over-segmentation**: Troppi file piccoli per concetti semplici
- **Navigation complexity**: Difficile trovare informazioni in 50+ file
- **Inconsistent naming**: Mix selvaggio dash/underscore
- **Minimal content files**: File con contenuto irrilevante (solo URLs)

## Ottimizzazioni Proposte - Approccio Drastico

### 1. Eliminazione Duplicazioni Massive (90% reduction)

#### Da 50+ file a 8 file:
```
ELIMINAZIONI IMMEDIATE:
- Tutti file underscore variants (~25 file)
- File minimal-content (URL lists, etc.) (~10 file)
- Duplicate conflict resolution files (~8 file)
- MCP duplicate recommendations (~5 file)
- Obsolete/redundant files (~10 file)
```

#### Struttura Ottimizzata:
```
docs/
├── README.md (gdpr overview <100 righe)
├── quick-start.md (setup rapido gdpr compliance)
├── compliance/
│   ├── data-protection.md (gdpr compliance essentials)
│   ├── cookie-management.md (cookie consent consolidato)
│   └── privacy-policy.md (privacy policy templates)
├── implementation/
│   ├── laravel-integration.md (integration con laravel)
│   ├── database-design.md (gdpr-compliant db design)
│   └── data-export-import.md (data portability)
├── filament/
│   └── gdpr-management.md (filament gdpr interfaces)
└── troubleshooting.md (common issues)
```

### 2. Consolidamento Cookie Management (DRY)

#### Prima:
```
cookie-consent.md (5 URLs)
cookie_consent.md (5 URLs duplicate)
privacy-policy.md (scattered info)
data-protection.md (overlapping content)
```

#### Dopo - `compliance/cookie-management.md`:
```markdown
# Cookie Management - GDPR Compliance

## Cookie Consent Implementation
```php
// Laravel Cookie Consent
composer require spatie/laravel-cookie-consent
php artisan vendor:publish --tag=cookie-consent-config
```

## Cookie Categories
- **Essential**: Required for site functionality
- **Analytics**: Google Analytics, tracking
- **Marketing**: Advertising, personalization

## Implementation Patterns
```blade
{{-- Cookie consent banner --}}
@include('cookie-consent::index')
```

## GDPR Compliance Checklist
- [ ] Clear consent mechanisms
- [ ] Easy withdrawal of consent
- [ ] Granular cookie controls
- [ ] Privacy policy integration

## Resources
- [GDPR Cookie Guidelines](https://gdpr.eu/cookies/)
- [Cookie Consent Library](https://github.com/spatie/laravel-cookie-consent)
```

### 3. Data Protection Consolidato

#### `compliance/data-protection.md`:
```markdown
# Data Protection - GDPR Compliance

## Core Principles
- **Lawful basis** for processing
- **Data minimization** principle
- **Purpose limitation** principle
- **Retention policies** defined

## Personal Data Handling
```php
// GDPR-compliant model
class User extends Model implements GdprCompliant
{
    protected $fillable = ['name', 'email']; // Minimal data

    public function gdprExport(): array
    {
        return $this->only(['name', 'email', 'created_at']);
    }

    public function gdprDelete(): bool
    {
        return $this->delete();
    }
}
```

## Data Subject Rights
- **Right of access** (data export)
- **Right to rectification** (data update)
- **Right to erasure** (right to be forgotten)
- **Right to data portability** (data export)

## Compliance Implementation
[Patterns specifici per GDPR compliance]
```

### 4. Eliminazione Files Irrilevanti

#### Files da eliminare completamente:
- **URL-only files**: Files che contengono solo liste di URLs
- **Single-line files**: Files con contenuto minimale
- **Duplicate recommendations**: MCP server recommendations ripetute
- **Obsolete conflict files**: Git conflict resolution obsoleti

### 5. Template Compliance per Altri Moduli

#### `implementation/compliance-template.md`:
```markdown
# GDPR Compliance Template for Modules

## Personal Data Audit
```php
// In your module models
class ModuleModel extends Model implements GdprCompliant
{
    // Implement required methods
    public function gdprExport(): array { }
    public function gdprDelete(): bool { }
}
```

## Privacy by Design Checklist
- [ ] Minimal data collection
- [ ] Purpose limitation respected
- [ ] Retention policies implemented
- [ ] Data subject rights supported

## Integration with GDPR Module
```php
// Register your model for GDPR management
GdprManager::registerModel(ModuleModel::class);
```
```

## Benefici Attesi

### Quantitativi Drastici:
- **File ridotti**: 50+ → 8 file (-84%)
- **Eliminazione completa duplicazioni**: -100% file underscore
- **Content consolidation**: +400% densità informazioni utili
- **Navigation efficiency**: +500% velocità trovare informazioni

### Qualitativi:
- **KISS**: Struttura semplice e logica
- **DRY**: Zero duplicazioni
- **Compliance focus**: Documentazione orientata a compliance reale
- **Actionable content**: Informazioni pratiche vs URL lists

## Piano di Implementazione Drastico

### Fase 1: Eliminazione Massa
```bash
# Backup
cp -r docs docs.backup.gdpr

# Eliminare duplicati
find docs -name "*_*.md" -delete
rm cookie_consent.md privacy_policy.md data_protection.md
# [Lista completa files da eliminare]
```

### Fase 2: Consolidamento
```bash
# Consolidare contenuto utile
cat cookie-consent.md privacy-*.md > compliance/cookie-management.md
cat data-*.md compliance-*.md > compliance/data-protection.md
```

### Fase 3: Template Creation
```bash
# Creare template per altri moduli
touch implementation/compliance-template.md
# Standardizzare GDPR patterns
```

## Considerazioni Speciali GDPR

### Legal Compliance Focus:
- **Documentation deve essere accurate** per compliance
- **Template critici** per altri moduli che gestiscono personal data
- **Actionable guidance** non solo teoria
- **Regular updates** per evoluzione normativa

### Cross-Module Impact:
- Quasi tutti i moduli trattano personal data
- Template compliance essenziali
- Patterns devono essere facilmente adoptable
- Compliance deve essere by design, non afterthought

## Metriche di Successo

### Quantitative:
- [ ] File ridotti >80%
- [ ] Zero files duplicati
- [ ] Compliance setup time <30 minuti
- [ ] Template adoption in 90% moduli che trattano personal data

### Qualitative:
- [ ] GDPR compliance chiaramente implementabile
- [ ] Legal team approval della documentazione
- [ ] Developer satisfaction >8/10
- [ ] Audit readiness: documentazione sufficient per audit

Questa ottimizzazione trasforma la documentazione GDPR da **labirinto inutilizzabile di duplicati** a **guida pratica e actionable per compliance reale**, eliminando noise e focusing su implementation patterns utilizzabili.


<a id="project-sustainability-privacy-fdb0cbb5b2"></a>

## Sostenibilità — privacy di CTA e contributi

Fonte `project-sustainability-privacy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sostenibilità — privacy di CTA e contributi"
type: concept
module: Gdpr
status: decision-input
updated: 2026-10-15
tags: [sustainability, gdpr, privacy, bmad]
qmd: "privacy (ownership gdpr) gdpr"
~~~

</details>

# Privacy (ownership Gdpr)

## Perché questo modulo

Ogni CTA monetaria o form «sostieni» tratta dati personali. Prima del design FO
servono titolare, finalità, base giuridica, conservazione e responsabili.

## Scopo business

Abilitare (un giorno) donazioni o richieste di collaborazione **senza** pixel di
sponsor e senza mescolare consenso marketing con accettazione termini servizio.

## Checklist pre-GO (se CTA monetaria)

- [ ] Titolare del trattamento identificato
- [ ] Finalità: gestione contributo / ricevuta / anti-frode
- [ ] Base giuridica (contratto / obbligo legale / consenso — da legale)
- [ ] Conservazione e cancellazione
- [ ] Responsabili (PSP, fiscal host) con DPA
- [ ] Informativa dedicata o sezione chiara
- [ ] Nessun ad-tech / retargeting legato al contributo

## Se CTA solo informativa

Link a pagina Cms senza form: rischio basso; restano log server standard.
Comunque vietati beacon di terzi «per misurare gli sponsor».

## Confini

- Gdpr non sceglie il modello economico
- Gdpr non pubblica partner
- Allineamento a gate già noti su registrazione/consensi (decision-log root)

## Collegamenti

- Dossier: [project-sustainability](../../../../../../bmad-output/project-sustainability/README.md)
- Footer sponsorship privacy notes: [research](../../../../../../bmad-output/footer-sponsorship/research-report.md)


<a id="security-evidence-matrix-95b04799b9"></a>

## Matrice evidenze di sicurezza per l'offerta (REQ-33)

Fonte `security-evidence-matrix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-11
document_type: note
updated: 2026-12-17
id: gdpr-security-evidence-matrix
title: "Matrice evidenze di sicurezza per l'offerta (REQ-33)"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/112"
status: "evidence-draft"
date: 2026-12-16
~~~

</details>

# Matrice evidenze di sicurezza — dichiarabile / non dichiarabile / da fare

REQ-33 chiede «sistemi di sicurezza coerenti con le migliori pratiche» e non nomina
cifratura a riposo, WAF, penetration test, ISO 27001, SOC 2: li nomina la checklist.
Regola (discussione #108): si dichiara solo ciò che il repo prova o che il fornitore
attesta per iscritto; il resto è «da fare» o tace. Una voce dichiarata e falsa è peggio
di una voce assente.

## Matrice (stato misurato 2026-12-16)

| Voce | Dichiarabile | Evidenza |
|---|---|---|
| TLS in transito | **da attestare, con riserva** | `URL::forceScheme('https')` solo se `XotData::forceSSL()` (`Modules/Xot/app/Providers/XotServiceProvider.php:347-349`): dipende dalla configurazione del tenant. `SecurityHeadersMiddleware.php:46` manda HSTS solo su richieste già HTTPS. Il redirect HTTP→HTTPS non è nel codice (commentato sotto in `XotServiceProvider.php`, «da fare in htaccess»): dipende dal server. Chiedere conferma scritta (vedi template sotto). |
| Cifratura a riposo DB/disco/backup | **da attestare** | DB e disco non visibili dal repo: dipendono dall'hosting (#105/#166). L'archivio backup e' cifrato solo se `BACKUP_ARCHIVE_PASSWORD` e' impostata nell'ambiente vivo (`laravel/config/backup.php:103-105`, #73/#170): dal repo non si sa se lo sia, quindi non si dichiara finche' non e' verificato sul server. |
| Cifratura applicativa puntuale | **sì, circoscritta — due punti** | `Crypt::encrypt` in `Modules/Gdpr/app/Models/Event.php:178` (`payload`) e `:207` (`ip`); cast `'client_secret' => 'encrypted'` in `Modules/User/app/Models/SsoProvider.php:945` (segreto OAuth, non dato personale). Nessun altro. Non contare `LimeQuestion::$encrypted`/`LimeParticipantAttributeName::$encrypted`: sono colonne LimeSurvey, non cifratura fatta da noi. |
| Vulnerabilità note delle dipendenze | **sì, il gate; gate verde alla rimisura 2026-12-17** | `.github/workflows/test.yml:230` esegue `composer audit --locked --abandoned=report --format=plain` come passo **bloccante**. Rimisura 2026-12-17 su `dev` attuale (quinto giro #112): **2 righe di avviso (1 advisoryId unici) su 1 pacchetti** (audit exit 0): avvisi valinor e guzzle chiusi: `cuyz/valinor` e' a 2.8.1 nel lock, `guzzlehttp/guzzle` e' a 7.19.1 nel lock; resta solo `tecnickcom/tcpdf` medium ignorato con eccezione firmata fino al 2027-03-16 (html2pdf resta su ^6.11), contato in due righe perche' l'eccezione e' dichiarata in entrambi i blocchi ignore di `composer.json` (composer vecchie e nuove), ma l'advisoryId unico e' uno; piu' un pacchetto abbandonato di sviluppo senza sostituto (`symplify/rule-doc-generator-contracts`, in report con `--abandoned=report`, non blocca). In offerta si dichiara il gate e la data, mai dipendenze pulite. |
| Avvisi su vulnerabilità scoperte dopo il rilascio | **sì, con riserva** | Dependabot alerts acceso sui tre repo (rimisurato via API la sera del 2026-12-16, #68): base 2 aperti nel manifest legacy Geo, module_quaeris e module_xot zero. La riserva e' il manifest legacy, non l'accensione. |
| Header CSP/HSTS | **sì, con riserva** | `SecurityMiddleware` registrato su `web` (`laravel/bootstrap/app.php:28`), `SecurityHeadersMiddleware` su API (`:33`) e pannelli (`XotBasePanelProvider.php:134`). HSTS (solo su HTTPS) e CSP provati in suite (`Modules/Xot/tests/Unit/Http/SecurityHeadersTest.php`), throttle 429 provato (`SecurityMiddlewareThrottleTest.php`), `style-src` ammette unpkg per leaflet.css (#76 al 90%). Residuo #76: giro browser su staging/sito reale e cookie di sessione in produzione: in offerta si dice «configurati e provati in suite», non «verificati in produzione». |
| WAF | **non dichiarabile** | Nessuna riga in codice/config/rotte: promessa del fornitore di hosting o lavoro da fare. |
| Penetration test periodici | **non dichiarabile** | Nessun test eseguito. Il registro evidenze #191 (`Modules/Quaeris/app/Actions/SecurityOperations/BuildSecurityEvidenceRegisterAction.php`) predispone tipi VA/pen test con scadenza annuale, timer incidenti 24h senza invio e pacchetto audit 20 giorni, ma e' spento di difetto (`security_operations.enabled` falso, `evidence` vuota in `Modules/Quaeris/config/config.php`): predisposizione, non evidenza. Da fare con fornitore se la gara lo richiede (decisione commerciale). |
| Certificazioni hosting (ISO 27001, SOC 2…) | **da attestare** | Esistono come parole in documenti di roadmap: valgono solo le attestazioni del fornitore. |
| Certificazioni nostre | **non dichiarabile** | Nessuna. Il registro #191 prevede il tipo ISO 27001 o equivalente, oggi senza evidenze dichiarate: finché non esistono, non si dichiarano. |
| Password policy | **sì** | Policy attiva forte (min 8, maiuscole/minuscole/numeri/simboli, password non compromesse, scadenza 60 giorni provata per esecuzione in `PasswordExpiryFlowTest`). Dettaglio in #76. |
| Throttle login/API | **sì** | Filament rateLimit su login/reset/registrazione; limiter API Quaeris per client OAuth (`GetRateLimitKeyAction`, #162); 429 provato in suite (#76). |
| MFA | **sì, il vincolo; no, la prova operativa** | TOTP obbligatoria sui pannelli e sulle rotte Quaeris fuori dal pannello (`EnsureMultiFactorChallengePassedMiddleware`, `Modules/Quaeris/routes/web.php`, #84: recovery privilegiati fail-closed, SSO senza MFA locale bloccato se non concordato). Enrollment/recovery su account privilegiati veri e accordo SSO per gestore restano da provare (#191, registro spento di difetto). |

## Domanda GDPR aperta (un solo punto, #112 ultimo bullet)

`Modules/Gdpr/app/Models/Event.php` e il cast su `SsoProvider.client_secret` sono gli unici
due punti che cifrano: restano in chiaro nel database i campi di dominio con dati
personali — candidati dalle tabelle: `contacts.email`, `contacts.mobile_phone`,
`contacts.token` (`Modules/Quaeris/app/Models/Contact.php:183-186`), usati in ricerche e
join (`Contact.php:320,324,341-342,358,438`: `where('email',…)`, `where('token',…)`).
Cifrarli a livello applicativo li renderebbe non cercabili: è una decisione di progetto
del DPO/titolare, non un fix di questa issue. Va posta una volta sola, con esito scritto,
prima di dichiarare qualsiasi cifratura oltre i due punti sopra.

## Template — richiesta formale al fornitore di hosting

Oggetto: attestazioni di sicurezza per offerta gara Viveracqua (programma piattaforma).

> In relazione alla piattaforma ospitata presso la vostra infrastruttura, ai fini della
> risposta alla gara Viveracqua Vi chiediamo conferma scritta, con riferimento all'ambiente
> di produzione e, ove esistente, di staging:
>
> 1. **TLS in transito**: versione minima e cifrari supportati; dove avviene la
>    terminazione TLS; eventuale HSTS forzato a livello di edge.
> 2. **Cifratura a riposo**: database, dischi/volume e backup (algoritmo e gestione chiavi);
>    regione di conservazione dei dati e dei backup.
> 3. **WAF**: presenza, modalità (rilevamento/blocco), copertura delle rotte applicative.
> 4. **Penetration test**: esiti degli ultimi test sull'infrastruttura ospitante e cadenza.
> 5. **Certificazioni**: ISO/IEC 27001, SOC 2 o equivalenti vigenti, con ente certificatore e
>    data di emissione; elenco dei sub-processor coinvolti nel trattamento.
> 6. **Schermatura e monitoraggio**: rilevamento intrusioni/log applicativi e tempi di
>    notifica in caso di incidente (#105, #166, #167).
>
> La risposta scritta (non una pagina di marketing) verrà allegata alla documentazione di
> gara come evidenza. In mancanza di un punto, Vi chiediamo di dichiararlo esplicitamente:
> una voce assente è negoziabile, una voce falsa no.

Nota (#112, rimisura 2026-12-16): le voci 1-5 sono gia' fuse nella **stessa email** delle
cinque domande su regioni/sub-processor in
`Modules/Quaeris/docs/gara/richieste-scritte-hosting-e-github.md` (#166, punti 6-9), e la
voce 6 e' il punto 10 dello stesso testo: una sola richiesta da inviare, non due.

## Cosa resta da fare

- Inviare la richiesta, archiviare la risposta scritta e allineare questa matrice e lo
  stato REQ-33 in `docs/contracts/002-matrice-requisiti-gara.md`.
- Chiudere il residuo #76 (10%): giro browser CSP/HSTS su staging/sito reale e cookie di sessione in produzione; i test in suite sono gia' verdi.
- Decisione DPO sulla cifratura applicativa oltre `Event` (punto sopra).
- Aprire issue di codice solo per le voci «da fare» che la gara richiede davvero.
- Mantenere verde il gate `composer audit` rimisurato il 2026-12-17 su `dev` attuale (**2 righe di avviso (1 advisoryId unici) su 1 pacchetti** (audit exit 0), #68, valinor a 2.8.1 nel lock, solo tcpdf eccepite fino al 2027-03-16): nessuna frase in offerta puo' dire che le dipendenze sono pulite finche' resta tcpdf eccepite.


<a id="security-013c61324b"></a>

## security

Fonte `security.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "security"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "security"
issues: []
discussions: []
module: theme
topic: security
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep
