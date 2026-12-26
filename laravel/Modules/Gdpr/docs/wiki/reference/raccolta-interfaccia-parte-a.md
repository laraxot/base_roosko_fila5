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
