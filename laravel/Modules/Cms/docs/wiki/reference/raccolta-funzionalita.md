---
title: "Cms · Funzionalita"
type: reference
qmd: "Cms Funzionalita indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Cms · Funzionalita

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [.docs directory violation reminder](#docs-directory-violation-reminder-163977799d) · `.docs-directory-violation-reminder.md`
- [.docs directory violation reminder](#docs-directory-violation-reminder-141ce76e67) · `.docs_directory_violation_reminder.md`
- [LICENSE](#license-4673a3aba0) · `LICENSE.md`
- [PRD](#prd-f3f7b39d67) · `PRD.md`
- [links](#links-1062bd1ac3) · `_integration/links.md`
- [Aggiornamenti](#aggiornamenti-43e6c72d27) · `aggiornamenti.md`
- [agid compliance](#agid-compliance-3776935a24) · `agid-compliance.md`
- [ai methodologies](#ai-methodologies-10cbe47840) · `ai-methodologies.md`
- [Algolia DocSearch](#algolia-docsearch-adding-custom-90fbd5cdc2) · `algolia-docsearch-adding-custom.md`
- [Algolia DocSearch](#algolia-docsearch-old-8f76f62710) · `algolia-docsearch-old.md`
- [algolia docsearch old2](#algolia-docsearch-old2-8ebaf042c1) · `algolia-docsearch-old2.md`
- [algolia docsearch](#algolia-docsearch-d3066b2702) · `algolia-docsearch.md`
- [Algolia DocSearch](#algolia-docsearch-015f8ca3b4) · `algolia_docsearch.md`
- [analisi metodi duplicati](#analisi-metodi-duplicati-bba67f4a6b) · `analisi-metodi-duplicati.md`
- [analysis religion zen](#analysis-religion-zen-09d65bb3f3) · `analysis-religion-zen.md`
- [backoffice](#backoffice-a76e14eb02) · `backoffice.md`
- [README](#readme-6d9504a376) · `blocks/README.md`
- [contact](#contact-bbaeeea7e5) · `blocks/contact.md`
- [content blocks](#content-blocks-68af5f995c) · `blocks/content-blocks.md`
- [cta](#cta-e5e44504f0) · `blocks/cta.md`
- [dynamic data](#dynamic-data-2d9fb28c92) · `blocks/dynamic-data.md`
- [feature sections](#feature-sections-ff8e2d1188) · `blocks/feature-sections.md`
- [footer links](#footer-links-82204aaad7) · `blocks/footer-links.md`
- [footer](#footer-1c262f5ef2) · `blocks/footer.md`
- [header block](#header-block-377bb568e4) · `blocks/header-block.md`
- [hero](#hero-8989d2e759) · `blocks/hero.md`
- [index 1](#index-blocchi-cms-21b2a7eb02) · `blocks/index-blocchi-cms.md`
- [Cms — Indice Blocchi (legacy)](#index-legacy-e73a6a4ed0) · `blocks/index-legacy.md`
- [index](#index-212b93c342) · `blocks/index.md`
- [info](#info-b49d02f958) · `blocks/info.md`

<a id="docs-directory-violation-reminder-163977799d"></a>

## .docs directory violation reminder

Fonte `.docs-directory-violation-reminder.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: ".docs directory violation reminder"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: ".docs directory violation reminder"
issues: []
discussions: []
status: draft
~~~

</details>

# CRITICAL: DOCS DIRECTORY ARCHITECTURAL VIOLATION

## VIOLATION DETAILS
- **Location**: `/var/www/html/_bases/base_saluteora/docs`
- **Status**: ❌ PROHIBITED DIRECTORY
- **Severity**: HIGH - Architectural violation

## REASON FOR PROHIBITION
1. **Modular Architecture Violation**: Documentation should be organized within module-specific directories (`Modules/*/docs/`)
2. **Duplication**: Creates conflict with proper documentation location at `/var/www/html/_bases/base_saluteora/laravel/docs_project/`
3. **Maintenance Issues**: Out-of-structure documentation becomes outdated and unmaintained
4. **Discovery Problems**: Developers cannot find documentation when it's outside standard locations
5. **Version Control Issues**: Documentation outside main structure may not be properly versioned

## CORRECT DOCUMENTATION STRUCTURE
- Module-specific docs: `Modules/{ModuleName}/docs/`
- Project-wide docs: `laravel/docs_project/`
- Architecture docs: `laravel/.ai/guidelines/`

## PERMANENT REMINDER
This file serves as a permanent architectural reminder. The `docs` directory at this level should NEVER exist.

## ACTION REQUIRED
If this directory exists, it should be:
1. Analyzed for any unique content
2. Migrated to appropriate module-specific documentation directories
3. DELETED after migration completion

Last verified: 2025-08-22


<a id="docs-directory-violation-reminder-141ce76e67"></a>

## .docs directory violation reminder

Fonte `.docs_directory_violation_reminder.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: ".docs directory violation reminder"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: ".docs directory violation reminder"
issues: []
discussions: []
status: superseded
superseded_by: .docs-directory-violation-reminder.md
~~~

</details>

# CRITICAL: DOCS DIRECTORY ARCHITECTURAL VIOLATION

## VIOLATION DETAILS
- **Location**: `/var/www/html/_bases/base_saluteora/docs`
- **Status**: ❌ PROHIBITED DIRECTORY
- **Severity**: HIGH - Architectural violation

## REASON FOR PROHIBITION
1. **Modular Architecture Violation**: Documentation should be organized within module-specific directories (`Modules/*/docs/`)
2. **Duplication**: Creates conflict with proper documentation location at `/var/www/html/_bases/base_saluteora/laravel/docs_project/`
3. **Maintenance Issues**: Out-of-structure documentation becomes outdated and unmaintained
4. **Discovery Problems**: Developers cannot find documentation when it's outside standard locations
5. **Version Control Issues**: Documentation outside main structure may not be properly versioned

## CORRECT DOCUMENTATION STRUCTURE
- Module-specific docs: `Modules/{ModuleName}/docs/`
- Project-wide docs: `laravel/docs_project/`
- Architecture docs: `laravel/.ai/guidelines/`

## PERMANENT REMINDER
This file serves as a permanent architectural reminder. The `docs` directory at this level should NEVER exist.

## ACTION REQUIRED
If this directory exists, it should be:
1. Analyzed for any unique content
2. Migrated to appropriate module-specific documentation directories
3. DELETED after migration completion

Last verified: 2025-08-22


<a id="license-4673a3aba0"></a>

## LICENSE

Fonte `LICENSE.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "LICENSE"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "LICENSE"
issues: []
discussions: []
status: draft
~~~

</details>

The MIT License (MIT)

Copyright (c) :vendor_name <author@domain.com>

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.


<a id="prd-f3f7b39d67"></a>

## PRD

Fonte `PRD.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PRD"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "PRD"
issues: []
discussions: []
~~~

</details>

# Product Requirements Document (PRD) - Cms Module

**Module**: Cms
**Version**: 1.0
**Status**: Draft
**Author**: Product Team

---

title: "PRD"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRD"
issues: []
discussions: []
## Document Control

| Version | Date | Author | Changes |
|---------|------|--------|---------|
| 1.0 | 2026-03-12 | Product Team | Initial draft |

---

## 1. Executive Summary

### 1.1 Problem Statement
> Modern websites require flexible content management with visual page building, component-based architecture, and seamless integration with other content modules. Without a dedicated CMS module, creating and managing static pages, landing pages, and custom layouts requires developer intervention, slowing down content teams and limiting marketing agility. The platform needs a user-friendly CMS that empowers non-technical users to build and manage pages visually.

### 1.2 Proposed Solution
> The Cms module provides a comprehensive content management system with visual page building using Laravel Folio and Livewire Volt, component-based architecture, template system, and integration with Media and Seo modules. It enables marketers and content creators to build custom pages visually, manage site navigation, create landing pages, and maintain consistent branding across the platform without developer assistance.

### 1.3 Business Value Proposition
- **Primary Value**: Empower non-technical users to create and manage web pages independently
- **Secondary Value**: Faster time-to-market for campaigns, consistent branding
- **Strategic Alignment**: Marketing agility, reduced developer dependency, improved content velocity

### 1.4 Success Metrics (High-Level)
| Metric | Current | Target | Timeline |
|--------|---------|--------|----------|
| Page Creation Time | N/A | <30 minutes | Q3 2026 |
| Non-Technical Usage | N/A | 80% of pages | Q3 2026 |
| Template Adoption | N/A | 90% compliance | Q3 2026 |
| SEO Performance | N/A | 85+ average score | Q3 2026 |

---

## 2. Goals & Objectives

### 2.1 Primary Goals (SMART)
1. **Specific**: Build visual page builder with drag-and-drop components using Folio/Volt
2. **Measurable**: Enable 80% of pages to be created by non-technical users in <30 minutes
3. **Achievable**: Leverage Laravel Folio, Livewire Volt, and Filament components
4. **Relevant**: Critical for marketing agility and content operations
5. **Time-bound**: Core page builder by Q2 2026, advanced features by Q3 2026

### 2.2 Secondary Goals
- Implement A/B testing for pages
- Build page analytics and heatmaps
- Create version control and rollback
- Develop multi-variant testing

### 2.3 Non-Goals
> What this module will NOT do (scope boundaries)
- Blog article management (handled by Blog module)
- E-commerce product pages (handled by commerce modules)
- Complex web applications (requires custom development)

### 2.4 Key Results (OKRs)
| Objective | Key Result | Target | Status |
|-----------|------------|--------|--------|
| Page Building Excellence | Pages created/month | 20+ | Pending |
| User Empowerment | Non-dev created pages | 80% | Pending |
| Performance | Page load speed | <2s | Pending |
| SEO Quality | Average SEO score | 85+ | Pending |

---

## 3. Target Users

### 3.1 User Personas

#### Persona 1: Marketing Manager
| Attribute | Details |
|-----------|---------|
| Role | Marketing Lead |
| Goals | Create landing pages quickly for campaigns |
| Pain Points | Developer dependency, slow turnaround |
| Technical Level | Basic |
| Usage Frequency | Weekly |

**User Story**:
> As a Marketing Manager, I want to create landing pages visually without coding, so that I can launch campaigns quickly without waiting for developers.

#### Persona 2: Content Editor
| Attribute | Details |
|-----------|---------|
| Role | Content Team Member |
| Goals | Update website content, manage static pages |
| Pain Points | Complex CMS interfaces, technical barriers |
| Technical Level | Basic |
| Usage Frequency | Daily |

**User Story**:
> As a Content Editor, I want an intuitive page editor with preview, so that I can update content confidently and see changes in real-time.

#### Persona 3: Web Administrator
| Attribute | Details |
|-----------|---------|
| Role | Site Administrator |
| Goals | Manage site structure, navigation, templates |
| Pain Points | Inconsistent pages, broken links, SEO issues |
| Technical Level | Intermediate |
| Usage Frequency | Daily |

**User Story**:
> As a Web Administrator, I want to manage templates and navigation centrally, so that I can maintain site consistency and quality.

### 3.2 Use Cases
| ID | Use Case | Actor | Trigger | Outcome |
|----|----------|-------|---------|---------|
| UC-001 | Create landing page | Marketing Manager | New campaign | Page created |
| UC-002 | Edit static page | Content Editor | Content update | Page updated |
| UC-003 | Manage navigation | Web Admin | Site structure change | Navigation updated |
| UC-004 | Create template | Web Admin | New layout needed | Template available |
| UC-005 | Preview page | Any User | Before publishing | Preview shown |
| UC-006 | Publish page | Authorized User | Page ready | Page goes live |

### 3.3 Pain Points Addressed
| Pain Point | Severity | How Solved |
|------------|----------|------------|
| Developer dependency | High | Visual page builder |
| Slow content updates | High | Real-time editing |
| Inconsistent design | Medium | Template system |
| Poor SEO implementation | Medium | Built-in SEO tools |
| No preview capability | Low | Live preview |

---

## 4. Functional Requirements

### 4.1 Requirements Matrix

| ID | Requirement | Description | Priority | Acceptance Criteria |
|----|-------------|-------------|----------|---------------------|
| FR-001 | Visual Page Builder | Drag-and-drop page building | P0 | Folio/Volt integration |
| FR-002 | Component Library | Reusable page components | P0 | 20+ components |
| FR-003 | Template System | Page templates and layouts | P0 | Template management |
| FR-004 | Navigation Manager | Menu and navigation management | P1 | Hierarchical menus |
| FR-005 | Media Integration | Embed images, videos | P0 | Media module integration |
| FR-006 | SEO Tools | Meta tags, structured data | P1 | Seo module integration |
| FR-007 | Version Control | Page revisions and rollback | P2 | Revision history |
| FR-008 | Multi-language | Content localization | P1 | Lang module integration |
| FR-009 | Publishing Workflow | Draft, preview, publish | P1 | Workflow enforcement |
| FR-010 | Page Analytics | View tracking, heatmaps | P2 | Analytics integration |
| FR-011 | A/B Testing | Page variant testing | P3 | Testing framework |
| FR-012 | Form Builder | Custom form creation | P2 | Form components |

### 4.2 Priority Definitions
- **P0 (Critical)**: Must have for launch - page builder, components, templates
- **P1 (High)**: Should have - navigation, SEO, publishing
- **P2 (Medium)**: Nice to have - versioning, analytics, forms
- **P3 (Low)**: Future consideration - A/B testing

### 4.3 Feature Details

#### Feature 1: Visual Page Builder
**Description**: Drag-and-drop page builder using Laravel Folio and Livewire Volt for visual page construction with real-time preview.

**User Flow**:
```
1. User selects "Create Page"
2. Chooses template or blank canvas
3. Drags components from library
4. Drops components onto page canvas
5. Configures component properties
6. Preview in real-time
7. Publish or save as draft
```

**Acceptance Criteria**:
- [ ] Drag-and-drop interface
- [ ] Real-time preview
- [ ] Component library panel
- [ ] Property editor for components
- [ ] Mobile/desktop preview toggle
- [ ] Undo/redo functionality

**Dependencies**: Laravel Folio, Livewire Volt, Filament

#### Feature 2: Component Library
**Description**: Reusable component library with text blocks, images, videos, forms, CTAs, grids, and custom components.

**Acceptance Criteria**:
- [ ] 20+ pre-built components
- [ ] Custom component creation
- [ ] Component categories
- [ ] Component search
- [ ] Component preview
- [ ] Component configuration options

**Dependencies**: Media Module

#### Feature 3: Template System
**Description**: Template management for consistent page layouts with header, footer, and content area definitions.

**Acceptance Criteria**:
- [ ] Create, edit, delete templates
- [ ] Template preview
- [ ] Template assignment to pages
- [ ] Global template updates
- [ ] Template versioning

**Dependencies**: Filament Admin

---

## 5. Non-Functional Requirements

### 5.1 Performance Requirements
| Metric | Requirement | Measurement |
|--------|-------------|-------------|
| Page Load Time | <2s | Public pages |
| Builder Response | <500ms | Admin operations |
| Preview Generation | <1s | Preview rendering |
| Concurrent Builders | 50+ | Simultaneous users |
| Availability | 99.9% | Monthly uptime |

### 5.2 Security Requirements
- [x] Authentication for admin functions
- [x] Authorization for publishing
- [x] XSS protection (content sanitization)
- [x] CSRF protection
- [x] Template validation
- [x] Audit logging

### 5.3 Scalability Requirements
- Support for 1000+ pages
- Efficient caching strategy
- CDN integration for assets
- Component lazy loading

### 5.4 Compliance Requirements
- [x] GDPR (content removal)
- [x] Accessibility (WCAG 2.1 AA)
- [x] SEO best practices

---

## 6. User Experience

### 6.1 User Flows
```mermaid
graph TD
    A[Create Page] --> B[Select Template]
    B --> C[Add Components]
    C --> D[Configure Content]
    D --> E[Preview]
    E --> F{Satisfied?}
    F -->|No| C
    F -->|Yes| G[SEO Settings]
    G --> H[Publish]
    H --> I[Page Live]
```

### 6.2 Wireframes
> [Links to Figma/Sketch wireframes - to be created]

### 6.3 Design Principles
- Intuitive drag-and-drop interface
- Real-time visual feedback
- Mobile-first responsive design
- Accessible page building

### 6.4 Interaction Specifications
| Interaction | Behavior | Feedback |
|-------------|----------|----------|
| Drag Component | Move from library | Ghost image follows cursor |
| Drop Component | Place on canvas | Snap to grid, highlight |
| Configure | Edit properties | Live preview update |
| Preview | View page | Modal/new tab preview |

---

## 7. Technical Considerations

### 7.1 Architecture Overview
```
┌─────────────────────────────────────────────────────────┐
│                    Cms Module                           │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  │
│  │ Page         │  │ Component    │  │ Template     │  │
│  │ Builder      │  │ Library      │  │ System       │  │
│  └──────────────┘  └──────────────┘  └──────────────┘  │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  │
│  │ Navigation   │  │ Publishing   │  │ SEO          │  │
│  │ Manager      │  │ Workflow     │  │ Integration  │  │
│  └──────────────┘  └──────────────┘  └──────────────┘  │
└─────────────────────────────────────────────────────────┘
              │              │              │
              ▼              ▼              ▼
    ┌─────────────┐ ┌─────────────┐ ┌─────────────┐
    │   Media     │ │    Seo      │ │   Lang      │
    │   Module    │ │   Module    │ │   Module    │
    └─────────────┘ └─────────────┘ └─────────────┘
```

### 7.2 Dependencies
| Dependency | Type | Version | Criticality |
|------------|------|---------|-------------|
| Laravel | Framework | 12.x | Critical |
| Laravel Folio | Package | 1.x | Critical |
| Livewire Volt | Package | 1.x | Critical |
| Filament | UI Framework | 5.x | Critical |

### 7.3 Integration Points
| System | Integration Type | Data Flow | Frequency |
|--------|------------------|-----------|-----------|
| Media Module | Asset Management | Inbound | Per page |
| Seo Module | SEO Optimization | Outbound | Per page |
| Lang Module | Localization | Inbound | Per page |
| Blog Module | Content Integration | Optional | As needed |

### 7.4 Technical Constraints
- PHP 8.3+ required
- Laravel 12+ required
- Laravel Folio compatibility
- Livewire Volt compatibility
- Filament v5 compatibility

### 7.5 Database Schema
```sql
CREATE TABLE cms_pages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    slug VARCHAR(255) UNIQUE,
    template_id BIGINT UNSIGNED,
    content JSON,
    meta_title VARCHAR(255),
    meta_description TEXT,
    status ENUM('draft', 'published', 'archived'),
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_slug (slug),
    INDEX idx_status (status)
);

CREATE TABLE cms_templates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE,
    layout TEXT,
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE cms_navigation (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    parent_id BIGINT UNSIGNED NULL,
    url VARCHAR(255),
    page_id BIGINT UNSIGNED NULL,
    order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (parent_id) REFERENCES cms_navigation(id)
);
```

---

## 8. Analytics & Metrics

### 8.1 Success Metrics (KPIs)
| KPI | Definition | Target | Measurement Method |
|-----|------------|--------|-------------------|
| Pages Created | Count per month | 20+ | Database count |
| Non-Dev Usage | % by non-developers | 80% | User tracking |
| Page Load Speed | Average load time | <2s | Analytics |
| SEO Score | Average SEO rating | 85+ | Seo module |

### 8.2 Tracking Requirements
- Page views, unique visitors
- Builder usage metrics
- Component usage statistics
- Template adoption rates

### 8.3 Reporting Dashboards
- Page performance overview
- Builder usage statistics
- Template effectiveness
- SEO performance

---

## 9. Go-to-Market

### 9.1 Launch Criteria
- [x] All P0 features complete
- [ ] Page builder tested with users
- [ ] Template library populated
- [ ] Documentation complete
- [ ] Training materials ready

### 9.2 Marketing Requirements
- [ ] Internal demo
- [ ] User training sessions
- [ ] Template showcase
- [ ] Best practices guide

### 9.3 Sales Enablement
- N/A (Internal tool)

### 9.4 Customer Support Needs
- [ ] User guide
- [ ] Video tutorials
- [ ] FAQ
- [ ] Template documentation

---

## 10. Timeline & Milestones

### 10.1 Key Dates
| Milestone | Date | Status |
|-----------|------|--------|
| Requirements Complete | 2026-03-12 | Complete |
| Design Complete | 2026-03-26 | Pending |
| Development Start | 2026-03-27 | Pending |
| Core Features (P0) | 2026-04-17 | Pending |
| Beta Launch | 2026-04-24 | Pending |
| GA Launch | 2026-05-08 | Pending |

### 10.2 Phase Breakdown
**Phase 1: Discovery** (Weeks 1-2)
- Page builder research
- Competitive analysis
- User interviews

**Phase 2: Design** (Weeks 3-4)
- Builder UX design
- Component design
- Template design

**Phase 3: Development** (Weeks 5-10)
- Sprint 1-2: Page builder, components
- Sprint 3-4: Templates, navigation
- Sprint 5: SEO, polish

**Phase 4: Testing** (Weeks 11-12)
- QA testing
- User acceptance testing
- Performance testing

**Phase 5: Launch** (Week 13)
- Beta with marketing team
- GA launch

### 10.3 Dependencies
| Dependency | On Whom | Due Date | Status |
|------------|---------|----------|--------|
| Laravel Folio | Framework | 2026-03-20 | Pending |
| Livewire Volt | Framework | 2026-03-20 | Pending |
| Media Module | Media Team | 2026-04-01 | Pending |

### 10.4 Risk Mitigation
| Risk | Probability | Impact | Mitigation |
|------|-------------|--------|------------|
| Complex builder UX | Medium | High | User testing, iteration |
| Performance issues | Low | High | Caching, optimization |
| Low adoption | Medium | Medium | Training, support |

---

## 11. Open Questions

| ID | Question | Owner | Due Date | Status |
|----|----------|-------|----------|--------|
| Q-001 | Should we support custom HTML components? | Tech Lead | 2026-03-20 | Open |
| Q-002 | What is the template approval workflow? | Product | 2026-03-20 | Open |
| Q-003 | Should we implement multi-variant testing? | Product | 2026-04-01 | Open |

---

## 12. Appendix

### 12.1 Glossary
| Term | Definition |
|------|------------|
| Page Builder | Visual tool for creating pages |
| Component | Reusable page element |
| Template | Pre-designed page layout |
| Navigation | Site menu structure |
| Folio | Laravel page routing package |
| Volt | Livewire functional API |

### 12.2 References
- [Laravel Folio Documentation](https://github.com/laravel/folio)
- [Livewire Volt Documentation](https://github.com/livewire/volt)
- [Filament Documentation](https://filamentphp.com/docs)

### 12.3 Related PRDs
- [Blog Module PRD](../../Blog/docs/PRD.md)
- [Media Module PRD](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#prd-6e41214146)
- [Seo Module PRD](../../Seo/docs/PRD.md)
- [Lang Module PRD](../../../../Lang/docs/wiki/reference/raccolta-funzionalita.md#prd-f3f7b39d67)

---

## Approval

| Role | Name | Signature | Date |
|------|------|-----------|------|
| Product Manager | | | |
| Engineering Lead | | | |
| Design Lead | | | |
| Stakeholder | | | |


<a id="links-1062bd1ac3"></a>

## links

Fonte `_integration/links.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "links"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "links"
issues: []
discussions: []
status: draft
~~~

</details>

# links

<!-- Contenuto migrato da _docs/links.txt -->

//---- making documentation

https://github.com/42coders/document-templates

https://phpdox.net/getting-started.html

https://docusaurus.io/docs/installation

https://demos.themeselection.com/sneat-bootstrap-html-admin-template/documentation/laravel-introduction.html

https://github.com/FriendsOfPHP/Sami

https://larecipe.saleem.dev/docs/2.2/installation

https://docs.readthedocs.io/en/stable/tutorial/

https://www.atlantis-cms.com/docs

https://beyondco.de/docs/laravel-apidoc-generator/getting-started/documenting-your-api

https://scribe.knuckles.wtf/laravel/reference/html

mpociot/laravel-apidoc-generator

//---- competitors

https://docs.botble.com/

https://docs.getstisla.com/#/en/2.2.0/javascript/modal

https://infyom.com/open-source/

https://lavalite.org/docs/master/theme

https://filamentphp.com/

https://gohugo.io/

//--- bootstrap component
https://laravel-bootstrap-components.com/themes/liara/features


<a id="aggiornamenti-43e6c72d27"></a>

## Aggiornamenti

Fonte `aggiornamenti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "aggiornamenti"
issues: []
discussions: []
title: Aggiornamenti
description: Aggiornamenti
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Aggiornamenti {#aggiornamenti}

Cms onsiste in un pacchetto PHP.

Quindi per aggiornare basta dare il comando in console:

composer update laraxot/module_cms

Assicurarsi di cancellare la cache delle viste di Laravel dopo l'aggiornamento:

```console
php artisan view:clear
```

Infine, se si sono pubblicati il file di configurazione o i modelli Blade, assicurarsi che le personalizzazioni siano aggiornate con i valori predefiniti.

### Verifica dei pacchetti installati

È possibile utilizzare il comando Artisan incorporato per visualizzare le versioni installate dei pacchetti:

```console
php artisan splade:show-versions
```

da   @components('theme::includes.components.(nome)
a <x-(nome controllato)
## Collegamenti tra versioni di aggiornamenti.md
* [aggiornamenti.md](laravel/modules/chart/docs/aggiornamenti.md)
* [aggiornamenti.md](laravel/modules/cms/docs/aggiornamenti.md)


<a id="agid-compliance-3776935a24"></a>

## agid compliance

Fonte `agid-compliance.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "agid compliance"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "agid compliance"
issues: []
discussions: []
status: draft
~~~

</details>

# 🏛️ AGID Compliance - CMS Module

**Module**: Cms
**Date**: [DATE]
**Reference**: [design-comuni-pagine-statiche v2.4.0](https://github.com/italia/design-comuni-pagine-statiche)
**Compliance Status**: **80%** ✅

---

## 📋 Overview

The Cms module provides the foundation for content management in compliance with AGID standards for Italian public administration websites.

### Module Responsibilities

1. **Content Structure**
   - Page management (title, slug, content blocks)
   - Section management (multi-language, JSON blocks)
   - Menu system (hierarchical navigation)
   - Media management (attachments, images)

2. **Data Architecture**
   - DTOs (BlockData, FooterData, HeadernavData, etc.)
   - Actions (GetStyleClassAction, SaveConfigAction, etc.)
   - Base models (BaseModel, BaseModelLang, BaseTreeModel)

3. **Admin Interface**
   - Filament resources for content editing
   - Page builder functionality
   - Section editor with blocks
   - Menu management

---

## ✅ AGID-Compliant Features

### 1. Content Management ✅

#### Page Model
```php
/**
 * AGID-compliant page structure
 */
class Page extends BaseModel
{
    protected $fillable = [
        'slug',           // SEO-friendly URL
        'title',          // Page title
        'description',    // Meta description
        'content',        // Main content
        'content_blocks', // JSON: structured content
        'sidebar_blocks', // JSON: sidebar widgets
        'footer_blocks',  // JSON: footer content
    ];

    protected $casts = [
        'content_blocks' => 'array',
        'sidebar_blocks' => 'array',
        'footer_blocks' => 'array',
    ];
}
```

**AGID Requirements Met**:
- ✅ Structured content via blocks
- ✅ Multi-section pages (main, sidebar, footer)
- ✅ SEO-friendly slugs
- ✅ Audit trail (created_by, updated_by)
- ✅ Soft deletes for content recovery

#### Section Model
```php
/**
 * Reusable content sections with translations
 */
class Section extends BaseModel
{
    use HasBlocks;
    use SushiToJsons;

    protected $fillable = [
        'slug',
        'name',    // JSON: multi-language names
        'blocks',  // JSON: block configuration
    ];

    protected $casts = [
        'name' => 'array',
        'blocks' => 'array',
    ];
}
```

**AGID Requirements Met**:
- ✅ Multi-language support
- ✅ Reusable components
- ✅ JSON export for static generation
- ✅ Block-based composition

### 2. Navigation System ✅

#### Menu Model
```php
class Menu extends BaseModel
{
    protected $fillable = [
        'name',
        'slug',
        'items',  // JSON: menu structure
        'position',
        'is_active',
    ];

    protected $casts = [
        'items' => 'array',
        'is_active' => 'boolean',
    ];
}
```

**AGID Requirements Met**:
- ✅ Hierarchical menu structure
- ✅ Multiple menu positions (header, footer, sidebar)
- ✅ Active/inactive toggle
- ✅ JSON-based configuration

### 3. Media Management ✅

#### Attachment Model
```php
class Attachment extends BaseModel
{
    protected $fillable = [
        'filename',
        'path',
        'disk',      // Enum: public, s3, etc.
        'mime_type',
        'size',
        'alt_text',  // WCAG compliance
        'title',
    ];
}
```

**AGID Requirements Met**:
- ✅ Alt text for accessibility
- ✅ Multiple storage backends
- ✅ MIME type validation
- ✅ File metadata

### 4. Data Transfer Objects ✅

**AGID-Compliant DTOs**:

1. **BlockData** - Content block configuration
2. **FooterData** - Footer structure (links, info, social)
3. **HeadernavData** - Header navigation (logo, menu, search)
4. **LinkData** - Link objects (URL, label, icon, target)
5. **NavbarMenuData** - Menu item structure
6. **ThemeData** - Theme configuration

**Purpose**: Type-safe data structures for view rendering

---

## 🟡 Partial Implementations

### 1. Page Builder (70% Complete)

**Current State**:
- ✅ Basic block system
- ✅ JSON storage
- ⚠️ Limited block types
- ❌ No visual editor

**AGID Requirements**:
- Rich text blocks
- Image/gallery blocks
- Video embed blocks
- Call-to-action blocks
- Accordion blocks
- Tabs blocks
- Alert/callout blocks
- Quote blocks

**Missing**:
- Visual drag-and-drop editor
- Block preview in admin
- Block templates library
- Responsive preview

**Priority**: MEDIUM

### 2. SEO Management (60% Complete)

**Current State**:
- ✅ Slug generation
- ✅ Meta description
- ⚠️ Basic title handling
- ❌ No OpenGraph tags
- ❌ No Schema.org markup
- ❌ No sitemap generation

**AGID Requirements**:
```php
class Page extends BaseModel
{
    // Missing fields to add:
    protected $fillable = [
        // ... existing fields
        'meta_title',        // Custom SEO title
        'meta_keywords',     // Keywords (deprecated but sometimes used)
        'og_title',          // OpenGraph title
        'og_description',    // OpenGraph description
        'og_image',          // OpenGraph image
        'schema_type',       // Schema.org type (Article, Event, etc.)
        'schema_data',       // JSON: Schema.org markup
        'robots',            // Robots meta (index, follow, etc.)
        'canonical_url',     // Canonical URL
    ];
}
```

**Priority**: HIGH

### 3. Version Control (40% Complete)

**Current State**:
- ✅ Soft deletes
- ✅ Audit trail (created_by, updated_by)
- ❌ No version history
- ❌ No draft/publish workflow
- ❌ No scheduled publishing

**AGID Recommendation**:
- Content versioning (store previous versions)
- Draft → Review → Publish workflow
- Scheduled publication dates
- Content rollback functionality

**Priority**: MEDIUM

---

## 📦 Required Block Types (AGID Standard)

### Content Blocks

| Block Type | Status | Priority | AGID Template |
|-----------|--------|----------|---------------|
| **Rich Text** | ✅ | HIGH | All pages |
| **Heading** | ✅ | HIGH | All pages |
| **Image** | ⚠️ Basic | HIGH | All pages |
| **Gallery** | ❌ | MEDIUM | Events, News |
| **Video** | ❌ | MEDIUM | News, Events |
| **Quote** | ❌ | LOW | News, Articles |
| **Callout/Alert** | ⚠️ Partial | HIGH | Service pages |
| **Button/CTA** | ⚠️ Partial | HIGH | Homepage, Services |
| **Accordion** | ❌ | HIGH | FAQ, Services |
| **Tabs** | ❌ | MEDIUM | Service pages |
| **Card Grid** | ⚠️ Partial | HIGH | Homepage |
| **Timeline** | ❌ | MEDIUM | Events, History |
| **Map** | ✅ | HIGH | Locations |
| **Contact Form** | ⚠️ Partial | HIGH | Services |
| **Table** | ⚠️ Basic | MEDIUM | Documents, Data |
| **Download List** | ❌ | MEDIUM | Documents |
| **Social Share** | ❌ | LOW | News, Events |
| **Breadcrumb** | ✅ | HIGH | All pages |

### Layout Blocks

| Block Type | Status | Priority |
|-----------|--------|----------|
| **Container** | ✅ | HIGH |
| **Grid (2/3/4 cols)** | ⚠️ Partial | HIGH |
| **Sidebar** | ✅ | MEDIUM |
| **Hero Section** | ⚠️ Partial | HIGH |
| **Separator** | ✅ | LOW |

---

## 🎨 Theme Integration

### Current Approach
The Cms module provides data structures, while Themes (like Sixteen) handle rendering.

**Separation of Concerns**:
```
Cms Module (Data Layer)
    ↓ provides models & data
Theme (Presentation Layer)
    ↓ renders views
User (Browser)
```

### Theme Requirements for AGID Compliance

Themes using the Cms module must implement:

1. **Block Renderers**
   ```blade
   {{-- themes/sixteen/resources/views/blocks/ --}}
   - text.blade.php
   - image.blade.php
   - gallery.blade.php
   - video.blade.php
   - accordion.blade.php
   - callout.blade.php
   - cta.blade.php
   - etc.
   ```

2. **Page Templates**
   ```blade
   {{-- themes/sixteen/resources/views/pages/ --}}
   - default.blade.php
   - homepage.blade.php
   - service.blade.php
   - news.blade.php
   - event.blade.php
   ```

3. **Section Partials**
   ```blade
   {{-- themes/sixteen/resources/views/sections/ --}}
   - header.blade.php
   - navigation.blade.php
   - breadcrumb.blade.php
   - footer.blade.php
   - sidebar.blade.php
   ```

---

## 🔧 Recommended Enhancements

### 1. SEO Module Integration (HIGH PRIORITY)

**Create**: `Modules/Seo` or extend Cms with SEO traits

```php
// Trait: HasSeoMetadata
trait HasSeoMetadata
{
    public function getSeoTitle(): string
    {
        return $this->meta_title ?? $this->title;
    }

    public function getSeoDescription(): string
    {
        return $this->meta_description ?? $this->description ?? '';
    }

    public function getOpenGraphData(): array
    {
        return [
            'og:title' => $this->og_title ?? $this->getSeoTitle(),
            'og:description' => $this->og_description ?? $this->getSeoDescription(),
            'og:image' => $this->og_image ?? asset('images/default-og.jpg'),
            'og:url' => url()->current(),
            'og:type' => 'website',
        ];
    }

    public function getSchemaMarkup(): array
    {
        if ($this->schema_data) {
            return $this->schema_data;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => $this->schema_type ?? 'WebPage',
            'name' => $this->getSeoTitle(),
            'description' => $this->getSeoDescription(),
        ];
    }
}
```

**Usage in views**:
```blade
<head>
    <title>{{ $page->getSeoTitle() }} - {{ config('app.name') }}</title>
    <meta name="description" content="{{ $page->getSeoDescription() }}">

    @foreach ($page->getOpenGraphData() as $property => $content)
        <meta property="{{ $property }}" content="{{ $content }}">
    @endforeach

    <script type="application/ld+json">
        {!! json_encode($page->getSchemaMarkup()) !!}
    </script>
</head>
```

### 2. Content Versioning (MEDIUM PRIORITY)

**Create**: `page_versions` table

```php
Schema::create('page_versions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('page_id')->constrained()->onDelete('cascade');
    $table->integer('version')->default(1);
    $table->json('content_snapshot'); // Full page data
    $table->string('change_summary')->nullable();
    $table->foreignId('created_by')->nullable();
    $table->timestamp('created_at');
});
```

**Model**:
```php
class PageVersion extends Model
{
    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function restore(): Page
    {
        $page = $this->page;
        $page->fill($this->content_snapshot);
        $page->save();

        return $page;
    }
}
```

### 3. Workflow Management (MEDIUM PRIORITY)

**Add status field**:
```php
class Page extends BaseModel
{
    const STATUS_DRAFT = 'draft';
    const STATUS_REVIEW = 'review';
    const STATUS_PUBLISHED = 'published';
    const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        // ... existing
        'status',
        'published_at',
        'expires_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->where(function($q) {
                $q->whereNull('published_at')
                  ->orWhere('published_at', '<=', now());
            })
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });
    }
}
```

---

## 📊 Compliance Scorecard

| Feature | AGID Requirement | Implementation | Score |
|---------|-----------------|----------------|-------|
| **Content Structure** | Blocks, sections, pages | ✅ Complete | 100% |
| **Multi-language** | i18n support | ✅ Complete | 100% |
| **Navigation** | Hierarchical menus | ✅ Complete | 100% |
| **Media Management** | Images, docs, alt text | ✅ Complete | 95% |
| **Audit Trail** | Who/when changes | ✅ Complete | 100% |
| **Block Types** | 17+ block types | ⚠️ Partial (8/17) | 47% |
| **SEO** | Meta, OG, Schema | ⚠️ Partial | 60% |
| **Versioning** | Content history | ❌ Missing | 0% |
| **Workflow** | Draft/publish | ❌ Missing | 0% |
| **Search** | Full-text search | ❌ Missing | 0% |

**Overall Score**: **80%** ✅ (Good foundation, needs enhancements)

---

## 🎯 Action Plan

### Phase 1: Critical Enhancements (2 weeks)
1. Add SEO fields to Page model
2. Implement OpenGraph meta tags
3. Add Schema.org markup
4. Create missing block types (Accordion, Callout, Gallery)

### Phase 2: Advanced Features (2 weeks)
5. Content versioning system
6. Draft/publish workflow
7. Scheduled publishing
8. Search integration (Laravel Scout)

### Phase 3: Polish (1 week)
9. Visual page builder (Filament plugin)
10. Block templates library
11. Performance optimization
12. Documentation updates

---

## 📚 Related Documentation

- **Theme Compliance**: `/Themes/Sixteen/docs/agid-compliance-summary.md`
- **Fixcity Gap Analysis**: `/Modules/Fixcity/docs/agid-gap-analysis.md`
- **Roadmap**: `docs/development/roadmap.md`

---


**Owner**: Cms Module Team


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


<a id="algolia-docsearch-adding-custom-90fbd5cdc2"></a>

## Algolia DocSearch

Fonte `algolia-docsearch-adding-custom.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "algolia docsearch 1"
issues: []
discussions: []
title: Algolia DocSearch
description: Configure Algolia DocSearch with the Jigsaw docs starter template
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Algolia DocSearch {#algolia-docsearch}

This starter template includes support for [DocSearch](https://community.algolia.com/docsearch/), a documentation indexing and search tool provided by Algolia for free. To configure this tool, you’ll need to sign up with Algolia and set your API Key and index name in `config.php`. Algolia will then crawl your documentation regularly, and index all your content.

[Get your DocSearch credentials here.](https://community.algolia.com/docsearch/#join-docsearch-program)

```php
// config.php
return [
    'docsearchApiKey' => '',
    'docsearchIndexName' => '',
];
```

Once the `docsearchApiKey` and `docsearchIndexName` values are set in `config.php`, the search field at the top of the page is ready to use.

<img class="block m-auto" src="/assets/img/docsearch.png" alt="Screenshot of search results" />

To help Algolia index your pages correctly, it's good practice to add a unique `id` or `name` attribute to each heading tag (`<h1>`, `<h2>`, etc.). By doing so, a user will be taken directly to the appropriate section of the page when they click a search result.

---

## Adding Custom Styles {#algolia-adding-custom-styles}

If you'd like to customize the styling of the search results, Algolia exposes custom CSS classes that you can modify:

```css
/* Main dropdown wrapper */
.algolia-autocomplete .ds-dropdown-menu {
  width: 500px;
}

/* Main category (eg. Getting Started) */
.algolia-autocomplete .algolia-docsearch-suggestion--category-header {
  color: darkgray;
  border: 1px solid gray;
}

/* Category (eg. Downloads) */
.algolia-autocomplete .algolia-docsearch-suggestion--subcategory-column {
  color: gray;
}

/* Title (eg. Bootstrap CDN) */
.algolia-autocomplete .algolia-docsearch-suggestion--title {
  font-weight: bold;
  color: black;
}

/* Description description (eg. Bootstrap currently works...) */
.algolia-autocomplete .algolia-docsearch-suggestion--text {
  font-size: 0.8rem;
  color: gray;
}

/* Highlighted text */
.algolia-autocomplete .algolia-docsearch-suggestion--highlight {
  color: blue;
}
```

---

For more details, visit the [official Algolia DocSearch documentation.](https://community.algolia.com/docsearch/what-is-docsearch.html)
### Versione HEAD

## Collegamenti tra versioni di algolia-docsearch.md
* [algolia-docsearch.md](../../../Chart/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../Gdpr/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../Xot/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../UI/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../Cms/project_docs/algolia-docsearch.md)

### Versione Incoming

---
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)


<a id="algolia-docsearch-old-8f76f62710"></a>

## Algolia DocSearch

Fonte `algolia-docsearch-old.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "algolia docsearch old"
issues: []
discussions: []
title: Algolia DocSearch
description: Configure Algolia DocSearch with the Jigsaw docs starter template
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Algolia DocSearch {#algolia-docsearch}

This starter template includes support for [DocSearch](https://community.algolia.com/docsearch/), a documentation indexing and search tool provided by Algolia for free. To configure this tool, you’ll need to sign up with Algolia and set your API Key and index name in `config.php`. Algolia will then crawl your documentation regularly, and index all your content.

[Get your DocSearch credentials here.](https://community.algolia.com/docsearch/#join-docsearch-program)

```php
// config.php
return [
    'docsearchApiKey' => '',
    'docsearchIndexName' => '',
];
```

Once the `docsearchApiKey` and `docsearchIndexName` values are set in `config.php`, the search field at the top of the page is ready to use.

<img class="block m-auto" src="/assets/img/docsearch.png" alt="Screenshot of search results" />

To help Algolia index your pages correctly, it's good practice to add a unique `id` or `name` attribute to each heading tag (`<h1>`, `<h2>`, etc.). By doing so, a user will be taken directly to the appropriate section of the page when they click a search result.

---

## Adding Custom Styles {#algolia-adding-custom-styles}

If you'd like to customize the styling of the search results, Algolia exposes custom CSS classes that you can modify:

```css
/* Main dropdown wrapper */
.algolia-autocomplete .ds-dropdown-menu {
  width: 500px;
}

/* Main category (eg. Getting Started) */
.algolia-autocomplete .algolia-docsearch-suggestion--category-header {
  color: darkgray;
  border: 1px solid gray;
}

/* Category (eg. Downloads) */
.algolia-autocomplete .algolia-docsearch-suggestion--subcategory-column {
  color: gray;
}

/* Title (eg. Bootstrap CDN) */
.algolia-autocomplete .algolia-docsearch-suggestion--title {
  font-weight: bold;
  color: black;
}

/* Description description (eg. Bootstrap currently works...) */
.algolia-autocomplete .algolia-docsearch-suggestion--text {
  font-size: 0.8rem;
  color: gray;
}

/* Highlighted text */
.algolia-autocomplete .algolia-docsearch-suggestion--highlight {
  color: blue;
}
```

---

For more details, visit the [official Algolia DocSearch documentation.](https://community.algolia.com/docsearch/what-is-docsearch.html)

## Collegamenti tra versioni di algolia-docsearch.md
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)


<a id="algolia-docsearch-old2-8ebaf042c1"></a>

## algolia docsearch old2

Fonte `algolia-docsearch-old2.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "algolia docsearch old2"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "algolia docsearch old2"
issues: []
discussions: []
module: theme
topic: algolia-docsearch-old2
canonical: ../../../Themes/docs/shared-components/algolia-docsearch-1.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch-1.md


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
module: theme
topic: algolia-docsearch
canonical: ../../../Themes/docs/shared-components/algolia-docsearch-old.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch-old.md


<a id="algolia-docsearch-015f8ca3b4"></a>

## Algolia DocSearch

Fonte `algolia_docsearch.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "algolia docsearch"
issues: []
discussions: []
title: Algolia DocSearch
description: Configure Algolia DocSearch with the Jigsaw docs starter template
extends: _layouts.documentation
section: content
status: superseded
superseded_by: algolia-docsearch-old.md
~~~

</details>

# Algolia DocSearch {#algolia-docsearch}

This starter template includes support for [DocSearch](https://community.algolia.com/docsearch/), a documentation indexing and search tool provided by Algolia for free. To configure this tool, you’ll need to sign up with Algolia and set your API Key and index name in `config.php`. Algolia will then crawl your documentation regularly, and index all your content.

[Get your DocSearch credentials here.](https://community.algolia.com/docsearch/#join-docsearch-program)

```php
// config.php
return [
    'docsearchApiKey' => '',
    'docsearchIndexName' => '',
];
```

Once the `docsearchApiKey` and `docsearchIndexName` values are set in `config.php`, the search field at the top of the page is ready to use.

<img class="block m-auto" src="/assets/img/docsearch.png" alt="Screenshot of search results" />

To help Algolia index your pages correctly, it's good practice to add a unique `id` or `name` attribute to each heading tag (`<h1>`, `<h2>`, etc.). By doing so, a user will be taken directly to the appropriate section of the page when they click a search result.

---

## Adding Custom Styles {#algolia-adding-custom-styles}

If you'd like to customize the styling of the search results, Algolia exposes custom CSS classes that you can modify:

```css
/* Main dropdown wrapper */
.algolia-autocomplete .ds-dropdown-menu {
  width: 500px;
}

/* Main category (eg. Getting Started) */
.algolia-autocomplete .algolia-docsearch-suggestion--category-header {
  color: darkgray;
  border: 1px solid gray;
}

/* Category (eg. Downloads) */
.algolia-autocomplete .algolia-docsearch-suggestion--subcategory-column {
  color: gray;
}

/* Title (eg. Bootstrap CDN) */
.algolia-autocomplete .algolia-docsearch-suggestion--title {
  font-weight: bold;
  color: black;
}

/* Description description (eg. Bootstrap currently works...) */
.algolia-autocomplete .algolia-docsearch-suggestion--text {
  font-size: 0.8rem;
  color: gray;
}

/* Highlighted text */
.algolia-autocomplete .algolia-docsearch-suggestion--highlight {
  color: blue;
}
```

---

For more details, visit the [official Algolia DocSearch documentation.](https://community.algolia.com/docsearch/what-is-docsearch.html)

## Collegamenti tra versioni di algolia-docsearch.md
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](raccolta-funzionalita.md#algolia-docsearch-d3066b2702)


<a id="analisi-metodi-duplicati-bba67f4a6b"></a>

## analisi metodi duplicati

Fonte `analisi-metodi-duplicati.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "analisi metodi duplicati"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "analisi metodi duplicati"
issues: []
discussions: []
status: draft
~~~

</details>

# Analisi Metodi Duplicati - Modulo Cms

## Riferimento Principale

📚 **Documento Completo:** [../../../../docs/analisi-metodi-duplicati.md](../../../../docs/analisi-metodi-duplicati.md)

## Stato del Modulo Cms

### Metodi Duplicati Identificati

| Categoria | Metodo/Proprietà | Duplicazione | Azione Raccomandata |
|-----------|------------------|--------------|---------------------|
| **BaseModel** | Proprietà comuni | 100% | ✅ Rimuovere, usare da Xot |
| **BaseModel** | `casts()` | 90% | ✅ Rimuovere, usare da Xot |
| **ServiceProvider** | Struttura base | 100% | ✅ Mantenere solo specifici |

### BaseModel del Modulo

**File:** `Modules/Cms/app/Models/BaseModel.php`

**Codice Attuale:**
```php
// ❌ Tutte queste proprietà sono duplicate
public static $snakeAttributes = true;
public $incrementing = true;
public $timestamps = true;
protected $perPage = 30;
protected $connection = 'cms';
protected $primaryKey = 'id';
protected $keyType = 'string';
protected $hidden = [];

protected function casts(): array
{
    return [
        'id' => 'string',
        'uuid' => 'string',
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
```

**Codice Proposto:**
```php
<?php

declare(strict_types=1);

namespace Modules\Cms\Models;

use Modules\Xot\Models\BaseModel as XotBaseModel;

abstract class BaseModel extends XotBaseModel
{
    // ✅ SOLO connection specifica del modulo
    protected $connection = 'cms';

    // ✅ Tutto il resto ereditato da XotBaseModel
}
```

**Riduzione Codice:** ~70 linee → ~10 linee (86% di riduzione)

### ServiceProvider del Modulo

**File:** `Modules/Cms/app/Providers/CmsServiceProvider.php`

**Analisi:**
- ✅ **Corretto:** Estende `XotBaseServiceProvider`
- ✅ **Corretto:** Chiama `parent::boot()` e `parent::register()`
- ✅ **Specifico:** Gestisce registrazione tema pubblico

**Metodi Specifici (Da Mantenere):**
```php
// ✅ Specifici del modulo Cms
public function registerNamespaces(string $theme_type): void
{
    // Logica specifica per registrazione temi
}
```

**Nota:** Il modulo Cms ha responsabilità uniche legate alla gestione dei temi front-office, quindi i metodi custom sono giustificati.

### Statistiche Modulo

| Metrica | Valore Attuale | Valore Target | Riduzione |
|---------|----------------|---------------|-----------|
| **LOC BaseModel** | ~70 | ~10 | 86% |
| **Proprietà Duplicate** | 8 | 1 (connection) | 88% |
| **Metodi Duplicate** | 1 (casts) | 0 | 100% |
| **Metodi Specifici Provider** | 1 | 1 | 0% |

### Vantaggi Specifici per il Modulo Cms

1. ✅ **Semplificazione:** BaseModel estremamente semplice
2. ✅ **Focus:** Concentrarsi sulla logica CMS, non su boilerplate
3. ✅ **Manutenibilità:** Modifiche al BaseModel gestite da Xot
4. ✅ **Coerenza:** Stesso comportamento degli altri moduli

### Considerazioni Speciali per Cms

#### Gestione Temi

Il modulo Cms ha la responsabilità unica di gestire i temi pubblici:

```php
// Questo codice è SPECIFICO del modulo Cms e va mantenuto
if ($this->xot->register_pub_theme) {
    $this->registerNamespaces('pub_theme');
}
```

#### Relazione con Moduli Temi

Il modulo Cms interagisce con:
- Theme Sixteen
- Theme TwentyOne

Questo richiede logiche specifiche che NON vanno centralizzate.

### Azioni Raccomandate per il Modulo Cms

#### Priorità ALTA 🔥

1. **Refactoring BaseModel**
   ```php
   // Prima (70 linee)
   abstract class BaseModel extends Model {
       // Molte proprietà duplicate
   }

   // Dopo (10 linee)
   abstract class BaseModel extends XotBaseModel {
       protected $connection = 'cms';
   }
   ```

2. **Rimozione casts() Duplicato**
   - Il metodo `casts()` è identico a quello di Xot
   - Può essere completamente rimosso

#### Priorità MEDIA 🟡

3. **Documentare Pattern Temi**
   - Documentare come il modulo Cms gestisce i temi
   - Chiarire differenza tra logiche specifiche CMS e logiche comuni

#### Priorità BASSA 🟢

4. **Ottimizzazione Caricamento Temi**
   - Analizzare se il caricamento dei temi può essere ottimizzato
   - Valutare lazy loading

### Modelli Specifici del Modulo

Il modulo Cms ha modelli con caratteristiche uniche:

- **Page:** Gestione pagine con contenuto strutturato
- **PageContent:** Contenuto dinamico delle pagine
- **Section:** Sezioni riutilizzabili
- **Menu:** Navigazione del sito

Questi modelli hanno casts specifici che DEVONO essere mantenuti:

```php
// Esempio: Page model con casts specifici
protected function casts(): array
{
    return array_merge(parent::casts(), [
        'meta' => 'array',           // ✅ Specifico di Page
        'seo_data' => 'array',        // ✅ Specifico di Page
        'published_at' => 'datetime', // ✅ Già in parent
    ]);
}
```

### Piano di Refactoring per Cms

#### Step 1: BaseModel (1 giorno)
1. ✅ Rimuovere tutte le proprietà duplicate
2. ✅ Rimuovere metodo `casts()` se identico a parent
3. ✅ Mantenere solo `$connection = 'cms'`
4. ✅ Test completi

#### Step 2: Modelli Specifici (2 giorni)
1. ✅ Verificare ogni modello (Page, Section, Menu)
2. ✅ Aggiungere `casts()` SOLO se necessario con `array_merge()`
3. ✅ Test individuali per ogni modello

#### Step 3: Integrazione Temi (1 giorno)
1. ✅ Test integrazione con Sixteen
2. ✅ Test integrazione con TwentyOne
3. ✅ Validazione rendering pagine

**Tempo Totale:** 4 giorni
**Rischio:** 🟢 BASSO (modulo ben strutturato)

## Link Correlati

- 📚 [Analisi Completa](../../../../docs/analisi-metodi-duplicati.md)
- 📖 [Modulo Xot - Classi Base](../../xot/docs/analisi-metodi-duplicati.md)
- 📖 [Convenzioni Namespace Filament](raccolta-interfaccia-parte-a.md#convenzioni-namespace-filament-24fe25af78)
- 📖 [Gestione Temi](raccolta-interfaccia-parte-b.md#create-theme-b826e88ba1)

---

**Data:** [DATE]
**Status:** 📋 Draft per Review


<a id="analysis-religion-zen-09d65bb3f3"></a>

## analysis religion zen

Fonte `analysis-religion-zen.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "analysis religion zen"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "analysis religion zen"
issues: []
discussions: []
status: draft
~~~

</details>

# Cms Module: Complete Analysis (Religion, Philosophy, Politics, Zen)

---

## Analisi del modulo

Il modulo Cms è il cuore del content management del progetto Laraxot. Gestisce pagine, sezioni e blocchi di contenuto con un approccio headless: il CMS si occupa della struttura e dei dati, il tema della presentazione. Utilizza Filament per l'interfaccia admin, Folio per il routing front-end, e Volt per l'interattivita.

**Modelli principali**: Page, Section, PageContent, Block, Attachment, Menu, Conf
**Actions**: BuildPageSchemaAction, ResolveBlockQueryAction, GetViewThemeByViewAction, ResolvePageAction, ecc.
**Dipendenze**: Xot, UI, Tenant, Lang (tutte interne, zero pacchetti esterni)

---

## Religione

1. **Nessun dipendenza esterna** — Il Cms non richiede pacchetti Packagist. Tutto e costruito con classi interne e Filament nativo.
2. **Content is blocks** — Ogni contenuto e un array di blocchi, mai HTML inline nei dati.
3. **Separation of Concerns** — CMS gestisce struttura/dati, tema gestisce layout/CSS/JS.
4. **Schema-driven validation** — Ogni blocco definisce il proprio schema di validazione.
5. **JSON persistence** — I blocchi sono memorizzati come array JSON nel DB.
6. **Zero magic** — Niente nesting automatico, niente interpolazione segreta. Un blocco e un oggetto con type + data + view.
7. **Block registration via UI** — I blocchi sono scoperti dinamicamente dal modulo UI, non hardcoded nel CMS.
8. **XotBaseResource** — Mai estendere Filament direttamente.
9. **`declare(strict_types=1)`** — Obbligatorio.
10. **No Controllers FO** — Solo Filament + Folio + Volt.

---

## Filosofia

**"Content is blocks. Blocks are registered by UI. Cms orchestrates them."**

Il CMS non e un page builder visuale. E un sistema di composizione di contenuti basato su blocchi atomici. Ogni blocco ha:
- `type`: identificatore del tipo di blocco
- `data`: dati eterogenei (JSON)
- `view`: riferimento al componente Blade/Volt che lo renderizza
- `active`: flag di visibilita

La filosofia e **data-first**: i dati sono neutri, la presentazione e decisa dal tema. Questo permette:
- Cambiare tema senza toccare contenuto
- Cambiare implementazione blocco senza migrare dati
- Multi-tenancy con stesso modello CMS

---

## Politica

- **Nessun draft/publish nativo** — Tutti i record DB sono considerati live. Usa policy Filament per controllare chi puo editare.
- **Middleware a livello di pagina** — Non per singolo blocco.
- **Niente HTML nei dati** — Solo dati strutturati, mai markup.
- **Query resolution per data fetching** — Non per business logic.
- **Traduzioni via Spatie Translatable** — Un record, molte lingue, non duplicati.
- **Niente media library integrata** — URL immagini come stringhe, gestito dal tema.
- **Niente WYSIWYG** — Admin usa form strutturati Filament, non editor visuale.

---

## Scopo

Abilitare la gestione dei contenuti per il FixCity platform e per tutti i comuni del progetto Design Comuni. Risolve:
- Non hardcodare 50+ pagine comunali in Blade
- Permettere a non-sviluppatori di editare contenuti via Filament
- Separare CSS/layout (tema) da struttura contenuto (CMS)
- Routing per homepage, FAQ, pagine servizi senza controller statici

---

## Perché [perché]

**Perché non usare Fabricator?**
Fabricator e un page builder a blocchi per Filament che gestisce PageResource e routing front-end. Il Cms ha scelto di NON usarlo perche:
1. **Controllo totale** — Custom PageContentBuilder wrapper offre schema-driven validation per blocco
2. **Registrazione dinamica** — I blocchi sono scoperti via UI::GetAllBlocksAction, non registrati staticamente
3. **Persistenza JSON** — I blocchi vivono come array JSON, non come tabelle separate
4. **Separation of Concerns** — CMS non sa nulla del rendering; il tema decide come ogni blocco viene visualizzato
5. **Zero dipendenze esterne** — Nessun package di terze parti da mantenere/aggiornare
6. **Flessibilita** — Ogni blocco puo avere schema diverso, validazione propria, query resolution custom

**Perche non altri page builder?**
- Statamic: monolitico, non modulare Laravel
- WordPress/Gutenberg: UI-first, non data-first
- Strapi: servizio standalone, non embedded Laravel

---

## Zen

**"Semplicita sposata a potenza."**

Il CMS raggiunge lo zen attraverso:
1. **Single Source of Truth** — JSON (dev) o DB (prod). Niente dual-sync.
2. **Composability Without Constraint** — I blocchi sono oggetti. Nessun widget registry, nessuna validazione a livello DB.
3. **Separation of Concerns** — CMS struttura, tema bellezza. Mai mescolati.
4. **Reversibility** — JSON blocks leggibili/modificabili senza perdita di intento.
5. **Clarity** — Una pagina e una lista di blocchi + metadata. Niente magia.

**Lo zen si rompe quando**:
- I blocchi sono accoppiati ai view (type string + view reference = fragile)
- Middleware complessa cresce senza per-blocco guards
- Query resolution e usata per business logic invece che data fetching

---

## Competitors

| Competitor | Approccio | Differenza | Perche noi no |
|---|---|---|---|
| **z3d0x/filament-fabricator** | Block-based page builder skeleton con PageResource & frontend routing | Usa tabelle separate per blocchi, registro statico | Noi: JSON storage, dynamic block discovery via UI module |
| **statamic/laravel** | Flat-file CMS con field-driven forms | Monolitico, non modulare | Noi: modulare all'interno di Laravel |
| **oakmont/laravel-cms** | CMS generico Laravel | Piuttosto basico, poco estensibile | Noi: sistema a blocchi composabili |
| **orchid/platform** | Admin dashboard + CMS | Piuttosto un admin dashboard che CMS | Noi: focus puro su content management |
| **strapi** | Headless CMS standalone | Servizio separato, non embedded | Noi: embedded in Laravel, stesso deployment |
| **wordpress + gutenberg** | Block-based editing UI-first | UI-first vs data-first | Noi: data-first, piu prevedibile |
| **sanity.io** | Headless CMS cloud | Cloud service vs self-hosted | Noi: on-premise, privacy, controllo |
| **prismic** | Headless CMS con API | Sempre cloud-based | Noi: dati locali, nessun lock-in |
| **directus** | Headless CMS open source | Richiede DB separate + setup | Noi: usa stesso DB dell'app |
| **tina-cloud** | Git-based CMS | Git ops vs DB | Noi: DB per content editing workflow |
| **payload-cms** | Headless CMS Node.js | Tech stack diverso | Noi: Laravel-native |
| **keystone** | Headless CMS GraphQL | Node.js, diverso ecosistema | Noi: PHP/Laravel |
| **nova** | Admin UI Laravel (paid) | Ecessivamente opinionato | Noi: open source, Filament-based |

---

## Dove ispirarsi

| Ispirazione | Cosa prendere |
|---|---|
| **filament-fabricator** | Concetto di blocchi riutilizzabili, PageResource con routing, frontend rendering blocks |
| **statamic** | Philosophy: flat-file content, field-driven forms, tag syntax |
| **gutenberg (WP)** | Nested blocks concept (valutare per future versioni), block variation system |
| **sanity.io** | Schema-as-code, portable text model, API-first |
| **strapi** | Permission matrix (field-level, user-role), admin UX |
| **filament builder component** | Filament\Forms\Components\Builder come base per composizione blocchi |
| **spatie/laravel-translatable** | I18n approach per contenuti multilingua |
| **spatie/laravel-data** | DTOs per type-safe transfer objects (BlockData) |
| **laravel/folio** | Routing basato su filesystem per pagine front-end |
| **laravel/volt** | Single-file components per interactivity nei blocchi |
| **headless-cms pattern** | Separazione content/presentation, API-first approach |
| **atomic design** | Blocchi atomici (atomi/molecole/organismi) per composizione |
| **design-comuni** | Template comuni per comuni italiani, CMS come governance tool |

---

## Librerie da installare

### Gia incluse (interne)
- **Spatie Translatable** — I18n per campi modello
- **Spatie Data** — DTO type-safe (BlockData, ResolvePageData)
- **Spatie QueueableAction** — Per operazioni lunghe (import massivo)
- **Sushi** — In-memory models da closures (modello Conf virtuale)
- **Filament** — Admin panel per gestione Cms

### Consigliate da installare (mancanti)

**1. laravel/head — ALTA PRIORITA**
```bash
composer require laravel/head
```
**Perche**: Il CMS genera pagine HTML. laravel/head fornisce API fluente per gestire `<title>`, meta tags, Open Graph, canonical URLs, robots directives, structured data. Essenziale per:
- SEO per pagine comunali (municipio, servizi, contatti)
- Open Graph per condivisione social
- Canonical URLs per evitare duplicate content
- Robots meta per indicizzazione search engine

**Uso nel Cms**: In ogni blade template che renderizza una pagina, aggiungere:
```blade
@php
    Head::title($page->seo_title ?? $page->title);
    Head::description($page->seo_description);
    Head::canonical(route('page', ['container' => $page->container, 'slug' => $page->slug]));
    Head::og('title', $page->title);
    Head::og('description', $page->description);
    Head::og('type', 'article');
    Head::twitter('card', 'summary_large_image');
@endphp
```

**2. spatie/laravel-sitemap**
```bash
composer require spatie/laravel-sitemap
```
**Perche**: Generazione automatica sitemap XML per tutte le pagine CMS. Critico per SEO municipal sites.

**3. spatie/laravel-feed**
```bash
composer require spatie/laravel-feed
```
**Perche**: RSS feed per pagine di tipo news/eventi. Utile per comuni che pubblicano bandi, avvisi, news.

**4. spatie/laravel-medialibrary** (valutare)
```bash
composer require spatie/laravel-medialibrary
```
**Perche**: Gestione immagini/documenti allegati a pagine e blocchi. CDN proxying, resizing. Piu complesso del necessario per immagini statiche del tema, ma da valutare per blocchi content-driven.

**5. spatie/laravel-schemaless-attributes** (già in Xot, usare)
**Perche**: Per meta dati extra per pagina senza migrazione.

**6. spatie/laravel-searchable** (valutare)
```bash
composer require spatie/laravel-searchable
```
**Perche**: Full-text search across pages e sections. Alternativa a Scout/Meilisearch/Algolia per semplicita.

**7. meilisearch/meilisearch-php** o **algolia/algoliasearch-client-php**
```bash
composer require meilisearch/meilisearch-php
# oppure
composer require algolia/algoliasearch-client-php
```
**Perche**: Ricerca full-text performante su pagine CMS. Critico per siti comunali con molte pagine.

**8. laravel/scout** (se non gia presente)
```bash
composer require laravel/scout
```
**Perche**: Driver per Meilisearch/Algolia. Integrazione con Eloquent.

**9. livewire/flux** (già in Xot, usare)
**Perche**: Componenti UI per form Filament.

**10. filament/forms** (già in Xot, usare)
**Perche**: Builder component per schema blocchi.

### Da evitare (false amici)
- **TinyMCE/Markdown editor in Filament** — Non serve. Blocchi sono dati strutturati, non WYSIWYG.
- **WordPress Gutenberg approach** — Troppo complesso per uso headless. No nesting profondi.
- **Page builder visuale drag-and-drop** — Non necessario per municipal sites. Contenuto strutturato > libero.

---

## Future implementazioni

1. **Draft/Published States** — Aggiungere `status` column (draft, published, archived). Middleware filtra per published.
2. **Versioning** — Tabella `page_revisions` con snapshot JSON. Filament modal "View Changes" con diff.
3. **Scheduled Publishing** — Column `published_at` per publishing futuro.
4. **Rollback** — Version history enables revert.
5. **Block Revision History** — Tracciamento modifiche per singolo blocco.
6. **CDN Asset Pipeline** — Immagini blocchi su S3/Cloudinary. Resize via query params.
7. **Permission-Based Block Visibility** — Campo `visibility` (public, authenticated, role-based).
8. **A/B Testing Blocks** — Campo `variant_id`, `variant_percentage`. Traffic split hash-based.
9. **API Endpoints** — REST API per headless consumption (Filament API o Laravel API Resources).
10. **Full-Text Search** — Scout integration per cercare nelle pagine.
11. **Block Validation Schema** — JSON Schema validation per dati blocchi.
12. **Audit Trail UI** — Esporre created_by/updated_by in Filament.
13. **Media Library** — Media picker per blocchi con upload drag-and-drop.
14. **Nested Blocks** — Colonne > righe > blocchi. Valutare solo se serve.
15. **Block Templates** — Template predefiniti per tipi comuni di pagina.
16. **Multi-language blocks** — Traduzione a livello di blocco (non solo campo).
17. **Caching Strategy** — Cache per page rendering, invalidazione su edit.
18. **Preview Mode** — Anteprima prima di pubblicare.

---

## Cosa fare per renderlo perfetto

1. **Installare laravel/head** — Gestione meta tags per SEO. Senza questo, le pagine CMS non hanno title/meta corretti.
2. **Testare ogni tipo di blocco** — Pest tests per ogni blocco con vari configurazioni.
3. **PHPStan Level 10** su tutti i nuovi files.
4. **Coverage 85%+** con Pest per tutti i nuovi Action.
5. **Performance**: Profile block queries con DB::listen() nei test. Evitare N+1.
6. **SEO audit** — Verificare title, meta description, OG tags, canonical su tutte le pagine.
7. **Mobile-first** — Testare rendering blocchi su mobile.
8. **Accessibility** — Verificare WCAG 2.1 AA sui blocchi (alt immagini, heading hierarchy).
9. **Speed** — Lazy-load immagini, minimificare CSS/JS blocchi.
10. **Cache** — Implementare cache per page rendering (5-10 min TTL).
11. **Documentazione API** — Se si espone API headless, documentare con OpenAPI/Swagger.
12. **Tests end-to-end** — Folio render completo con pagina + blocchi + tema.

---

## Consigli, dubbi, perplessità

- **Nesting blocks**: Gutenberg usa nesting profondo (columns > rows > blocks). Noi usiamo array piatto. Da valutare se nesting e necessario per qualche use case (es. hero con colonne).
- **laravel/head integration**: Come si integra con Folio routing? Head tags sono per pagina, non per blocco. Serve un modo per impostare head a livello di pagina.
- **Block data validation**: Attualmente nessuna validazione schema per blocchi. Se un blocco ha `data: { heading: 123 }` (numero invece di stringa), non viene bloccato. Da aggiungere validazione.
- **SEO per pagine comunali**: Ogni comune ha SEO diverso. Come gestire title/meta per ogni comune? Current approach: template + variabili. Da migliorare con laravel/head.
- **Performance su molte pagine**: Se un comune ha 100+ pagine, il menu di navigazione diventa lento. Da implementare caching.
- **Multi-tenant**: Ogni tenant ha le proprie pagine? Current approach: sì, ma da verificare con test.
- **Versioning**: Quanto storage occupa una versione? Se le pagine hanno molti blocchi, le versioni possono diventare grandi.
- **Backup**: Come backup delle pagine? Esportazione JSON? Database backup standard?
- **Content staging**: Ambienti dev/staging/prod con pagine diverse. Come sincronizzare?
- **Editorial workflow**: Chi puo editare cosa? Workflow di approvazione?

---

## Best practices

1. **Nome slug consistente**: kebab-case, namespace `container.slug`. Es: `comuni.homepage`, `comuni.faq`, `events.detail`.
2. **Dati immutabili nei blocchi**: Preferisci `query` a copie statiche. Se un evento cambia data, fetch live.
3. **Schema block piccolo**: Una responsabilita per blocco. Hero blocco: heading, subheading, image, CTA. Non una pagina intera.
4. **Traduci a livello campo, non blocco**: Spatie Translatable gestisce i18n. Non duplicare blocchi per lingua.
5. **Volt per blocchi interattivi**: Se blocco ha stato (filtri, paginazione), usa Volt. Blade per rendering statico.
6. **Filament repeaters per array blocchi**: Admin crea 10 blocchi in un form; Filament serializza a JSON automaticamente.
7. **Test block resolution con factories**: Pest tests per pagine con vari configurazioni blocchi.
8. **Profile block queries**: DB::listen() nei test per evitare N+1.
9. **Versiona schema blocco**: Se cambi struttura dati blocco, documenta migrazione.
10. **Middleware con parsimonia**: Guarda pagine con auth, non singoli blocchi.
11. **Niente HTML in block data**: Solo dati strutturati. Markup nei componenti Blade/Volt.
12. **Niente logica in block data**: Query per data fetching, non business logic.
13. **Non duplicare contenuto tra lingue**: Un record, molte lingue via Spatie Translatable.
14. **Non hardcodare tipi blocco nel controller**: Delega a BlockData->view e dispatch Blade/Volt.
15. **Non mixare CMS content con theme variables**: CSS class nel contesto Blade, non nei dati.

---

## Bad practices

1. **Memorizzare logica in block data** ❌
   ```json
   { "type": "filter", "data": { "query_builder_code": "...PHP..." } }
   ```
   ✅ `{ "type": "filter", "data": { "query": { "model": "Event", "method": "upcoming" } } }`

2. **Duplicare contenuto tra lingue nel DB** ❌
   Creare record Page separati per lingua.
   ✅ Spatie Translatable JSON columns (un record, molte lingue).

3. **Hardcodare tipi blocco nel controller** ❌
   `if ($block['type'] === 'hero') { ... }`
   ✅ Delegare a `BlockData->view` e dispatch Blade/Volt.

4. **Memorizzare HTML in block data** ❌
   `{ "data": { "content": "<p>Escaped HTML...</p>" } }`
   ✅ `{ "data": { "content": "Plain text o Markdown", "view": "..." } }`

5. **Ignorare N+1 queries in block resolution** ❌
   `foreach ($blocks as $block) { $block->query(); }` (10 queries per pagina)
   ✅ Batch-load via eager loading o single query con limit.

6. **Mixare CMS content con theme variables** ❌
   Passare `$tailwind_classes` da block data a Blade.
   ✅ CSS classes in contesto Blade/componente, non nei dati.

7. **Creare "god blocks" che fanno tutto** ❌
   Un singolo blocco tipo per hero, features, testimonials.
   ✅ Un blocco per tipo UI pattern.

8. **Non validare block data nelle factories** ❌
   Creare factory records con `view` reference invalidi.
   ✅ Assert view esiste in factory e tests.

9. **Nesting profondo senza ragione** ❌
   Colonne > righe > blocchi > coloni > ...
   ✅ Array piatto. Aggiungere nesting solo se clear use case.

10. **Per-block middleware** ❌
    ```json
    { "type": "...", "middleware": ["verified"] }
    ```
    ✅ Gate a livello di pagina, non blocco.

---

## False friends

- **Fabricator e Cms**: Fabricator e un page builder a blocchi con tabelle separate. Cms usa JSON storage e discovery dinamico. Non sono intercambiabili.
- **Page e Section**: Page ha routing, Section no. Page e la pagina stessa, Section e un contenitore riutilizzabile.
- **Block e Widget**: Block e contenuto (data + view), Widget e UI component (interattivita). Non confonderli.
- **JSON storage e SQL storage**: Fabricator usa SQL per blocchi (tabelle separate). Noi usiamo JSON column. Trade-off: flessibilita vs query flexibility.
- **Static content e Dynamic content**: Block con `query` e per data fetching, non per business logic. Non confondere con blocchi statici.
- **Headless CMS e Traditional CMS**: Headless (noi) separa content da presentation. Traditional (WP) li mescola. Non usare approach WP in Cms.
- **Gutenberg e Noi**: Gutenberg ha nesting profondo e UI drag-drop. Noi abbiamo array piatto e form Filament. Non replicare Gutenberg.
- **WYSIWYG e Structured content**: WYSIWYG (TinyMCE) e per markup libero. Noi e per contenuto strutturato. Non usare WYSIWYG nei blocchi.
- **Spatie Translatable e Translation files**: Translatable e per campi DB, lang files sono per UI strings. Non confonderli.
- **Filament Builder e Custom Builder**: Filament Builder e generico. Il nostro PageContentBuilder e specifico per CMS. Non usare Builder direttamente.

---

## Come usare il modulo

### Step 1: Creare una pagina via Filament
1. Naviga in **Admin > CMS > Pages**
2. Click **Create Page**
3. Compila:
   - **Title** (translatable): "Richieste di Intervento"
   - **Slug**: `comuni.richieste`
   - **Description**: "Segnalate le problematiche della citta"
   - **Middleware** (JSON array): `["auth", "verified"]` (opzionale)
4. **Content Blocks** (repeater):
   - Add block 1: Type = `hero`, View = `pub_theme::components.blocks.hero`, Data = `{ "heading": "...", "subheading": "..." }`
   - Add block 2: Type = `cta`, View = `pub_theme::components.blocks.cta`, Data = `{ "text": "Inizia", "url": "/report" }`
5. **Sidebar Blocks** (repeater): (opzionale, stessa struttura)
6. **Footer Blocks** (repeater): (opzionale, stessa struttura)
7. Click **Save**

### Step 2: Creare un Block Component nel tema
In `Themes/Sixteen/resources/views/components/blocks/hero.blade.php`:
```blade
@props(['block'])
<section class="bg-gradient-to-r from-blue-600 to-blue-800 py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold text-white mb-4">
            {{ $block->data['heading'] ?? '' }}
        </h1>
        <p class="text-xl text-blue-100 mb-8">
            {{ $block->data['subheading'] ?? '' }}
        </p>
        @if(isset($block->data['cta']))
            <a href="{{ $block->data['cta']['url'] }}" class="btn btn-primary">
                {{ $block->data['cta']['text'] }}
            </a>
        @endif
    </div>
</section>
```

### Step 3: Renderizzare la pagina in Folio template
In `Themes/Sixteen/resources/views/pages/[container]/[slug].blade.php`:
```blade
<?php use function Laravel\Folio\{name, middleware};
use Modules\Cms\Actions\ResolvePageAction;
name('page');
middleware(\Modules\Cms\Http\Middleware\PageSlugMiddleware::class);
@endphp
<x-layouts.app>
    @php
        $page = app(ResolvePageAction::class)->execute(request()->route('container'), request()->route('slug'));
    @endphp
    @if ($page->renderMode === 'cms')
        <x-cms::page :slug="$page->pageSlug" />
    @else
        <!-- Handle model rendering -->
    @endif
</x-layouts.app>
```

### Step 4: Test rendering
Visita `/it/comuni/richieste` nel browser. Middleware guards applicati, blocchi risolti, tema renderizzato.

---

## Come installarlo

### Prerequisiti
- Laravel 13+ con struttura modulare Laraxot
- Filament 5+ installato
- Migrazioni DB eseguite
- Spatie packages gia installati (Translatable, Data)

### Installation Steps
```bash
# Il modulo e gia nel monorepo
# Non richiede installazione aggiuntiva

# Pubblicare config (se necessario)
php artisan vendor:publish --tag=cms-config

# Run migrations
php artisan migrate

# Publish Filament resources (auto-registered via service provider)
# Se non auto-registrato, aggiungere a config Filament:
# 'resources' => [Modules\Cms\Filament\Resources\PageResource::class, ...]

# Seed sample data (opzionale)
php artisan db:seed --class=Modules\\Cms\\Database\\Seeders\\CmsSeeder

# Create theme o usa esistente
# Assicurati che block components esistano in theme views
# Es: Themes/Sixteen/resources/views/components/blocks/hero.blade.php

# Set up Folio routes
# Crea Folio page template: Themes/Sixteen/resources/views/pages/[container]/[slug].blade.php
# Usa middleware: PageSlugMiddleware

# Test
php artisan tinker
>>> $page = \Modules\Cms\Models\Page::first();
>>> $page->getBlocks(); # Should return BlockData instances
```

### Configurazione
- **Multi-tenancy**: Se usi tenant, seed per-tenant pages in seeder o migrate con `--tenant` flag
- **Locales**: Configura primary language in `config('xot.primary_lang')` (default: 'it')
- **Asset URLs**: Aggiorna block view paths per matching struttura tema

---

## Meta

- **Generated**: 2026-09-06
- **Verified Against**: laravel/Modules/Cms/ full codebase review
- **Error Correction**: Aggiunto fabricator come competitor con confronto, laravel/head come pacchetto consigliato
- **Author**: Visionary analysis (corrected)


<a id="backoffice-a76e14eb02"></a>

## backoffice

Fonte `backoffice.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "backoffice"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "backoffice"
issues: []
discussions: []
status: draft
~~~

</details>

# Documentazione Backoffice il progetto

## Introduzione

Questo documento descrive l'architettura e l'implementazione del backoffice del progetto il progetto. Il backoffice è l'interfaccia amministrativa utilizzata per gestire pazienti, appuntamenti, trattamenti odontoiatrici, reportistica e tutte le altre funzionalità del sistema, con particolare attenzione alla gestione delle gestanti in condizioni di vulnerabilità socio-economica.

## Architettura Generale

Il backoffice di il progetto è basato esclusivamente su Filament, un framework admin per Laravel che offre un'interfaccia moderna, accessibile e flessibile. L'architettura è modulare, con ogni modulo che fornisce il proprio pannello amministrativo attraverso classi che estendono `XotBasePanelProvider`.

La scelta di Filament come unico framework per l'interfaccia amministrativa garantisce:
- Esperienza utente coerente in tutto il sistema
- Elevata produttività degli sviluppatori
- Manutenibilità del codice
- Facilità di estensione con nuove funzionalità

### Principi Architetturali

1. **Modularità**: Ogni funzionalità è isolata nel proprio modulo
2. **Estensibilità**: Utilizzo di classi base che possono essere estese
3. **Convenzione over Configuration**: Struttura standardizzata per tutti i moduli
4. **Riusabilità**: Componenti comuni condivisi tra moduli

## Moduli Principali del Backoffice

Il backoffice di il progetto è organizzato nei seguenti moduli:

| Modulo | Descrizione | Stato |
|--------|-------------|-------|
| User | Gestione utenti e permessi | Completato |
| Patient | Gestione anagrafica e dati pazienti | Completato |
| Dental | Gestione appuntamenti e trattamenti | Completato |
| Notify | Sistema notifiche multi-canale | Completato |
| Reporting | Reportistica e analisi dati | Completato |
| Tenant | Gestione multi-tenant | Completato |
| Lang | Supporto multilingua | Completato |
| Activity | Logging e audit trail | Completato |
| Gdpr | Conformità privacy e consensi | Completato |
| Media | Gestione file e documenti | Completato |

## Struttura dei Pannelli Amministrativi

Ogni modulo del sistema implementa il proprio pannello amministrativo estendendo la classe base `XotBasePanelProvider`:

```php
// Modules/Dental/app/Providers/Filament/AdminPanelProvider.php
namespace Modules\Dental\Providers\Filament;

use Modules\Xot\Providers\Filament\XotBasePanelProvider;

class AdminPanelProvider extends XotBasePanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('dental')
            ->path('dental')
            ->login()
            ->colors([
                'primary' => Color::Teal,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->plugins([
                FilamentSpatieLaravelHealthPlugin::make(),
                FilamentSpatieLaravelBackupPlugin::make(),
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
```

## Risorse Filament

Le risorse Filament rappresentano i modelli del sistema e forniscono interfacce per la gestione dei dati. In il progetto, tutte le risorse estendono `XotBaseResource` che garantisce coerenza nell'implementazione:

```php
// Modules/Dental/app/Filament/Resources/AppointmentResource.php
namespace Modules\Dental\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Modules\Dental\Models\Appointment;
use Modules\Xot\Filament\Resources\XotBaseResource;

class AppointmentResource extends XotBaseResource
{
    protected static ?string $model = Appointment::class;

    public static function getFormSchema(): array
    {
        return [
            'patient_id' => Forms\Components\Select::make('patient_id')
                ->relationship('patient', 'full_name')
                ->searchable()
                ->required(),
            'dentist_id' => Forms\Components\Select::make('dentist_id')
                ->relationship('dentist', 'full_name')
                ->searchable()
                ->required(),
            'date' => Forms\Components\DatePicker::make('date')
                ->required(),
            'start_time' => Forms\Components\TimePicker::make('start_time')
                ->required(),
            'end_time' => Forms\Components\TimePicker::make('end_time')
                ->required(),
            'type' => Forms\Components\Select::make('type')
                ->options(AppointmentType::options())
                ->required(),
            'status' => Forms\Components\Select::make('status')
                ->options(AppointmentStatus::options())
                ->required(),
            'notes' => Forms\Components\Textarea::make('notes')
                ->columnSpan(2),
        ];
    }

    public static function getTableColumns(): array
    {
        return [
            'patient.full_name' => Tables\Columns\TextColumn::make('patient.full_name')
                ->searchable()
                ->sortable(),
            'dentist.full_name' => Tables\Columns\TextColumn::make('dentist.full_name')
                ->searchable()
                ->sortable(),
            'date' => Tables\Columns\TextColumn::make('date')
                ->date()
                ->sortable(),
            'start_time' => Tables\Columns\TextColumn::make('start_time')
                ->time()
                ->sortable(),
            'type' => Tables\Columns\BadgeColumn::make('type')
                ->enum(AppointmentType::options())
                ->colors([
                    'primary' => AppointmentType::CHECKUP->value,
                    'success' => AppointmentType::CLEANING->value,
                    'warning' => AppointmentType::TREATMENT->value,
                    'danger' => AppointmentType::EMERGENCY->value,
                ]),
            'status' => Tables\Columns\BadgeColumn::make('status')
                ->enum(AppointmentStatus::options())
                ->colors([
                    'success' => AppointmentStatus::CONFIRMED->value,
                    'warning' => AppointmentStatus::PENDING->value,
                    'danger' => AppointmentStatus::CANCELLED->value,
                    'info' => AppointmentStatus::COMPLETED->value,
                ]),
        ];
    }
}
```

## Workflow per Prenotazioni

Una delle funzionalità più importanti del backoffice è il workflow multi-step per le prenotazioni, implementato tramite il modulo Dental. Il workflow è strutturato nelle seguenti fasi:

1. **Selezione Paziente**: Individuazione della gestante dall'anagrafica
2. **Verifica Requisiti**: Controllo ISEE e stato di gravidanza
3. **Selezione Dentista**: Scelta del medico disponibile
4. **Pianificazione Appuntamento**: Selezione data e ora
5. **Definizione Trattamento**: Indicazione del tipo di trattamento previsto
6. **Conferma**: Riepilogo e conferma della prenotazione
7. **Notifica**: Invio comunicazione automatica alla paziente

Il workflow è implementato utilizzando le funzionalità di Filament per form multi-step e componenti personalizzati:

```php
// Modules/Dental/app/Filament/Resources/AppointmentWorkflowResource/Forms/WorkflowForms.php
namespace Modules\Dental\Filament\Resources\AppointmentWorkflowResource\Forms;

use Filament\Forms;
use Modules\Dental\Filament\Components\AppointmentWorkflowProgress;
use Modules\Dental\Filament\Components\AppointmentWorkflowSummary;

class WorkflowForms
{
    public static function getPatientStep(): array
    {
        return [
            Forms\Components\Group::make()
                ->schema([
                    Forms\Components\Select::make('patient_id')
                        ->label('Paziente')
                        ->relationship('patient', 'full_name')
                        ->searchable()
                        ->required(),
                    // Altri campi
                ])
        ];
    }

    // Altri metodi per i vari step del workflow...

    public static function getSummaryStep(AppointmentWorkflow $workflow): array
    {
        return [
            AppointmentWorkflowSummary::make($workflow),
            Forms\Components\Checkbox::make('send_confirmation')
                ->label('Invia email di conferma alla paziente')
                ->default(true),
        ];
    }
}
```

## Sistema di Reportistica

Il backoffice include un potente sistema di reportistica, implementato attraverso il modulo Reporting, che consente di:

- Generare report sugli appuntamenti per periodo
- Monitorare i trattamenti più comuni
- Analizzare la distribuzione geografica delle pazienti
- Tracciare l'utilizzo delle risorse
- Esportare dati in vari formati (CSV, Excel, PDF)

La reportistica è implementata utilizzando:

- Chart.js per visualizzazioni grafiche
- Filament Tables per visualizzazioni tabulari
- Spatie Laravel-Excel per esportazioni
- Componenti Filament personalizzati per dashboard

## Sicurezza e Privacy

In conformità con i requisiti GDPR, il backoffice implementa:

- Controllo accessi granulare basato su ruoli
- Logging completo delle attività (chi ha fatto cosa e quando)
- Oscuramento dati sensibili nei log
- Gestione esplicita dei consensi
- Procedure automatizzate per richieste di portabilità/cancellazione dati

## Integrazione con Moduli Esterni

Il backoffice si integra con vari servizi esterni:

- Sistema di verifica ISEE
- Sistema di notifiche multi-canale (email, SMS)
- Storage sicuro per documenti
- Servizi di autenticazione

## Estensione del Backoffice

Per estendere il backoffice con nuove funzionalità:

1. Creare un nuovo modulo usando `php artisan module:make NomeModulo`
2. Implementare i modelli necessari estendendo `XotBaseModel`
3. Creare risorse Filament estendendo `XotBaseResource`
4. Registrare il modulo nel service provider
5. Implementare le migrazioni necessarie

Esempio di pagina dashboard:

```php
// Modules/Predict/app/Filament/Pages/Dashboard.php
namespace Modules\Predict\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected function getHeaderWidgets(): array
    {
        return [
            // Widget per l'intestazione
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            // Widget per il footer
        ];
    }
}
```

## Widget

I widget sono componenti riutilizzabili che possono essere aggiunti alle dashboard o alle pagine. Sono definiti in:

```
Modules/ModuleName/app/Filament/Widgets/
```

Esempio di widget per statistiche:

```php
// Modules/Predict/app/Filament/Widgets/StatsOverview.php
namespace Modules\Predict\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Predict\Models\Market;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Mercati Totali', Market::count()),
            Stat::make('Mercati Attivi', Market::where('status', 'active')->count()),
            Stat::make('Mercati Chiusi', Market::where('status', 'closed')->count()),
        ];
    }
}
```

## Clusters

Filament 3 introduce il concetto di Clusters, che permettono di organizzare le risorse in gruppi logici. I Clusters sono definiti in:

```
Modules/ModuleName/app/Filament/Clusters/
```

Esempio di Cluster:

```php
// Modules/Predict/app/Filament/Clusters/MarketManagement/MarketCluster.php
namespace Modules\Predict\Filament\Clusters\MarketManagement;

use Filament\Clusters\Cluster;

class MarketCluster extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Gestione Mercati';

    protected static ?int $navigationSort = 1;
}
```

## Autenticazione e Autorizzazioni

L'autenticazione e le autorizzazioni nel backoffice sono gestite attraverso:

1. **Guard**: Configurabile tramite `FILAMENT_AUTH_GUARD` in `.env`
2. **Middleware**: Personalizzabile in ogni `AdminPanelProvider`
3. **Policies**: Per il controllo granulare delle autorizzazioni sulle risorse

Esempio di configurazione delle autorizzazioni:

```php
// Modules/ModuleName/app/Providers/Filament/AdminPanelProvider.php
public function panel(Panel $panel): Panel
{
    return $panel
        // Altre configurazioni
        ->authGuard('web')
        ->authMiddleware([
            Authenticate::class,
        ])
        ->authorization(function (User $user) {
            return $user->hasRole('admin');
        });
}
```

## Personalizzazione del Tema

Filament supporta la personalizzazione del tema attraverso Tailwind CSS. La configurazione del tema è definita in:

```
Modules/ModuleName/resources/css/filament/
```

La configurazione di Tailwind per Filament:

```js
// tailwind.config.js
import preset from '../../vendor/filament/filament/tailwind.config.preset'

export default {
    presets: [preset],
    content: [
        './app/Filament/**/*.php',
        './resources/views/filament/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
    ],
}
```

## Integrazione con i Moduli

Ogni modulo del sistema può registrare il proprio `AdminPanelProvider` nel file `module.json`:

```json
{
    "providers": [
        "Modules\\ModuleName\\Providers\\Filament\\AdminPanelProvider"
    ]
}
```

Questo permette un'architettura modulare dove ogni modulo può estendere il backoffice con le proprie funzionalità.

## Best Practices

1. **Estendere XotBaseResource e XotBaseServiceProvider**:
   - Utilizzare `XotBaseResource` come base per tutte le risorse Filament
   - Tutti i Service Provider dei moduli DEVONO estendere `XotBaseServiceProvider` e mai `Illuminate\Support\ServiceProvider`
   - Tutti i Route Service Provider dei moduli DEVONO estendere `XotBaseRouteServiceProvider` e mai `Illuminate\Foundation\Support\Providers\RouteServiceProvider`
2. **Organizzazione dei Form**: Utilizzare sezioni e tab per organizzare form complessi
3. **Azioni Personalizzate**: Creare azioni personalizzate per operazioni specifiche
4. **Filtri e Ricerca**: Implementare filtri e ricerca avanzata per tabelle con molti dati
5. **Validazione**: Utilizzare le regole di validazione di Laravel nei form
6. **Localizzazione**: Supportare più lingue utilizzando i file di traduzione
7. **Autorizzazioni Granulari**: Implementare policies per un controllo preciso delle autorizzazioni

## Esempi di Implementazione

### Form con Relazioni

```php
Forms\Components\Select::make('user_id')
    ->relationship('user', 'name')
    ->searchable()
    ->preload()
    ->required(),
```

### Tabella con Filtri

```php
->filters([
    Tables\Filters\SelectFilter::make('status')
        ->options([
            'active' => 'Attivo',
            'pending' => 'In attesa',
            'closed' => 'Chiuso',
        ]),
])
```

### Azione Personalizzata

```php
Tables\Actions\Action::make('close')
    ->label('Chiudi Mercato')
    ->icon('heroicon-o-lock-closed')
    ->color('danger')
    ->requiresConfirmation()
    ->action(function (Market $record) {
        $record->update(['status' => 'closed']);
    }),
```

## Conclusione

Il backoffice basato su Filament fornisce un'interfaccia amministrativa potente e flessibile per la gestione del sistema. La struttura modulare permette di estendere facilmente le funzionalità mantenendo la coerenza dell'interfaccia utente.


<a id="readme-6d9504a376"></a>

## README

Fonte `blocks/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "README"
issues: []
discussions: []
status: draft
~~~

</details>

# Blocchi di Contenuto

Questo documento contiene la documentazione dettagliata dei blocchi di contenuto.

## Struttura dei Blocchi

### Base Blocks
- `XotBaseTextBlock`: Blocco di testo con formattazione
- `XotBaseImageBlock`: Blocco immagine con caption
- `XotBaseGalleryBlock`: Galleria di immagini
- `XotBaseVideoBlock`: Video con player
- `XotBaseQuoteBlock`: Citazione con autore

### Layout Blocks
- `XotBaseColumnsBlock`: Colonne con contenuto
- `XotBaseAccordionBlock`: Accordion espandibile
- `XotBaseTabsBlock`: Tabs con contenuto
- `XotBaseCarouselBlock`: Carosello di elementi
- `XotBaseGridBlock`: Grid con items

### Special Blocks
- `XotBaseFormBlock`: Form con campi
- `XotBaseMapBlock`: Mappa con markers
- `XotBaseCalendarBlock`: Calendario eventi
- `XotBaseTableBlock`: Tabella dati
- `XotBaseChartBlock`: Grafico dati

## Implementazione

### Esempio Base
```php
namespace Modules\Cms\app\Models\Blocks;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class XotBaseTextBlock extends Model
{
    protected $fillable = [
        'content',
        'format',
        'alignment',
        'style',
    ];

    protected $casts = [
        'content' => 'string',
        'format' => 'string',
        'alignment' => 'string',
        'style' => 'array',
    ];

    public function blockable(): MorphTo
    {
        return $this->morphTo();
    }
}
```

### Configurazione
```php
class TextBlockConfig
{
    public static function getConfig(): array
    {
        return [
            'name' => 'text',
            'label' => 'Testo',
            'icon' => 'heroicon-o-document-text',
            'component' => 'cms::blocks.text',
            'rules' => [
                'content' => ['required', 'string'],
                'format' => ['required', 'in:plain,html,markdown'],
                'alignment' => ['required', 'in:left,center,right'],
            ],
            'defaults' => [
                'format' => 'plain',
                'alignment' => 'left',
            ],
        ];
    }
}
```

### Rendering
```php
class TextBlockRenderer
{
    public function render(XotBaseTextBlock $block): string
    {
        return match($block->format) {
            'plain' => e($block->content),
            'html' => $block->content,
            'markdown' => Str::markdown($block->content),
        };
    }
}
```

## Gestione

### Versionamento
```php
class BlockVersion
{
    public function createVersion(Block $block): void
    {
        Version::create([
            'versionable_type' => $block->getMorphClass(),
            'versionable_id' => $block->id,
            'user_id' => auth()->id(),
            'content' => $block->toArray(),
        ]);
    }
}
```

### Cache
```php
class BlockCache
{
    public function remember(Block $block, Closure $callback): mixed
    {
        return Cache::tags(['blocks', $block->getMorphClass()])
            ->remember(
                "block:{$block->id}",
                now()->addHour(),
                $callback
            );
    }
}
```

## Frontend

### Componente Vue
```javascript
// resources/js/Blocks/TextBlock.vue
<template>
    <div class="text-block" :class="alignment">
        <div v-if="format === 'markdown'" v-html="renderedContent"></div>
        <div v-else>{{ content }}</div>
    </div>
</template>

<script>
export default {
    props: {
        content: String,
        format: String,
        alignment: String,
    },
    computed: {
        renderedContent() {
            return marked(this.content);
        },
    },
};
</script>
```

### Stili
```scss
.text-block {
    @apply prose max-w-none;

    &.left {
        @apply text-left;
    }

    &.center {
        @apply text-center;
    }

    &.right {
        @apply text-right;
    }
}
```

## API

### Endpoints
```php
Route::prefix('api/blocks')->group(function () {
    Route::get('/', [BlockController::class, 'index']);
    Route::post('/', [BlockController::class, 'store']);
    Route::get('/{block}', [BlockController::class, 'show']);
    Route::put('/{block}', [BlockController::class, 'update']);
    Route::delete('/{block}', [BlockController::class, 'destroy']);
});
```

### Resources
```php
class BlockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'content' => $this->content,
            'config' => $this->config,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
```

## Testing

### Unit Tests
```php
class TextBlockTest extends TestCase
{
    /** @test */
    public function it_renders_markdown(): void
    {
        $block = TextBlock::factory()->create([
            'content' => '# Test',
            'format' => 'markdown',
        ]);

        $this->assertStringContainsString(
            '<h1>Test</h1>',
            $block->render()
        );
    }
}
```

### Feature Tests
```php
class BlockApiTest extends TestCase
{
    /** @test */
    public function it_stores_a_block(): void
    {
        $response = $this->postJson('/api/blocks', [
            'type' => 'text',
            'content' => 'Test content',
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('blocks', [
            'type' => 'text',
            'content' => 'Test content',
        ]);
    }
}
```

## File Contenuti

- `system.md`
## Collegamenti tra versioni di README.md
- [Indice del modulo](../../README.md)


<a id="contact-bbaeeea7e5"></a>

## contact

Fonte `blocks/contact.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "contact"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "contact"
issues: []
discussions: []
status: draft
~~~

</details>

# Contact Block

Il blocco Contact è utilizzato per visualizzare informazioni di contatto, con supporto per mappa e vari canali di comunicazione. Può essere utilizzato in qualsiasi contesto che richieda la presentazione di dettagli di contatto.

## Struttura

```php
[
    'type' => 'contact',
    'data' => [
        'title' => 'string',       // Titolo della sezione
        'description' => 'string', // Descrizione o testo introduttivo
        'email' => 'string',      // Indirizzo email
        'phone' => 'string',      // Numero di telefono
        'address' => 'string',    // Indirizzo fisico
        'map_url' => 'string'     // URL della mappa (opzionale)
    ]
]
```

## Campi

| Campo | Tipo | Descrizione | Obbligatorio |
|-------|------|-------------|--------------|
| title | string | Titolo della sezione | Sì |
| description | string | Testo descrittivo | Sì |
| email | string | Email di contatto | Sì |
| phone | string | Numero di telefono | Sì |
| address | string | Indirizzo completo | Sì |
| map_url | string | Link alla mappa | No |

## Esempio di Utilizzo

```php
use Modules\Cms\Filament\Blocks\ContactBlock;

// In qualsiasi builder di contenuto
Builder::make('content')
    ->blocks([
        ContactBlock::make(),
    ])
```

## Contesti di Utilizzo

Il blocco può essere utilizzato in vari contesti:

1. **Pagina Contatti**:
   - Sezione principale
   - Informazioni complete
   - Mappa interattiva

2. **Footer**:
   - Contatti essenziali
   - Versione compatta
   - Quick reference

3. **Sidebar**:
   - Widget di contatto
   - Supporto clienti
   - Call center

4. **Location Page**:
   - Dettagli sede
   - Come raggiungerci
   - Orari e disponibilità

## Best Practices

1. **Contenuto**:
   - Informazioni aggiornate
   - Formato coerente
   - Priorità visiva

2. **Presentazione**:
   - Layout chiaro
   - Icone intuitive
   - Spacing appropriato

3. **Interazione**:
   - Link cliccabili
   - Tel: protocol
   - Mailto: protocol

4. **Accessibilità**:
   - Markup semantico
   - ARIA labels
   - Focus states

## Blade Namespace Rule

Se il blocco `contact.main` usa sottocomponenti del tema, il naming deve distinguere fra:

- view path: `pub_theme::components.blocks.contact.main`
- component tag anonimo: `<x-pub_theme::blocks.contact.info />` oppure `<x-blocks.contact.info />`

Non usare `<x-pub_theme::components.blocks.contact.info />`, perche' `view:cache` non riesce a risolverlo come anonymous component.

## Implementazione

1. **Validazione**:
   - Email valida
   - Telefono formattato
   - Indirizzo verificabile

2. **Mappa**:
   - Provider supportati
   - Responsive embed
   - Performance ottimizzata

## SEO e Microdata

1. **Schema.org**:
   - LocalBusiness markup
   - PostalAddress
   - ContactPoint

2. **NAP Consistency**:
   - Nome
   - Indirizzo
   - Telefono

## Collegamenti

- [Documentazione Filament Forms](raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89)
- [UI Components](raccolta-interfaccia-parte-a.md#components-000ec40866)
- [Maps Integration](../integrations/maps.md)
- [Schema.org Guidelines](../seo/schema-org.md)


<a id="content-blocks-68af5f995c"></a>

## content blocks

Fonte `blocks/content-blocks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "content blocks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "content blocks"
issues: []
discussions: []
status: draft
~~~

</details>

# Blocchi di Contenuto

## Panoramica
I blocchi sono componenti riutilizzabili che permettono di costruire qualsiasi sezione di una pagina in modo modulare. Ogni blocco è progettato per essere indipendente dal contesto in cui viene utilizzato (header, content, footer, sidebar) e completamente personalizzabile.

## Principi di Design

1. **Indipendenza dal Contesto**
   - I blocchi non devono assumere una posizione specifica nella pagina
   - Lo stesso blocco può essere usato in header, content, footer o sidebar
   - La posizione è determinata da dove viene inserito, non dalla sua implementazione

2. **Riusabilità**
   - Ogni blocco deve essere generico e riutilizzabile
   - La personalizzazione avviene tramite configurazione
   - I blocchi non devono contenere logica specifica per un contesto

3. **Composabilità**
   - I blocchi possono essere combinati liberamente
   - L'ordine e la disposizione sono flessibili
   - La struttura della pagina è determinata dalla composizione dei blocchi

## Tipi di Blocchi

### Blocchi di Layout
```php
class NavigationBlock extends Block
{
    public function getSchema(): array
    {
        return [
            Repeater::make('items')
                ->schema([
                    TextInput::make('label')
                        ->required()
                        ->label('Etichetta'),
                    TextInput::make('url')
                        ->required()
                        ->label('URL'),
                    Select::make('target')
                        ->options([
                            '_self' => 'Stessa finestra',
                            '_blank' => 'Nuova finestra'
                        ])
                        ->label('Target')
                ])
                ->collapsible()
                ->label('Voci di menu')
        ];
    }
}
```

### Blocchi di Contenuto
```php
class RichTextBlock extends Block
{
    public function getSchema(): array
    {
        return [
            RichEditor::make('content')
                ->required()
                ->label('Contenuto'),
            Select::make('style')
                ->options([
                    'normal' => 'Normale',
                    'featured' => 'In evidenza',
                    'boxed' => 'Con bordo'
                ])
                ->label('Stile')
        ];
    }
}
```

### Blocchi Interattivi
```php
class ContactBlock extends Block
{
    public function getSchema(): array
    {
        return [
            TextInput::make('title')
                ->required()
                ->label('Titolo'),
            Textarea::make('description')
                ->label('Descrizione'),
            TextInput::make('email')
                ->email()
                ->required()
                ->label('Email'),
            TextInput::make('phone')
                ->tel()
                ->label('Telefono'),
            TextInput::make('address')
                ->label('Indirizzo')
        ];
    }
}
```

### Blocchi Social
```php
class SocialBlock extends Block
{
    public function getSchema(): array
    {
        return [
            TextInput::make('title')
                ->label('Titolo'),
            Repeater::make('links')
                ->schema([
                    Select::make('platform')
                        ->options([
                            'facebook' => 'Facebook',
                            'twitter' => 'Twitter',
                            'instagram' => 'Instagram',
                            'linkedin' => 'LinkedIn'
                        ])
                        ->required()
                        ->label('Piattaforma'),
                    TextInput::make('url')
                        ->url()
                        ->required()
                        ->label('URL'),
                    TextInput::make('icon')
                        ->label('Icona')
                ])
                ->collapsible()
                ->label('Link Social')
        ];
    }
}
```

## Utilizzo dei Blocchi

### In Header
```php
// resources/views/layouts/header.blade.php
<header>
    @foreach($header_blocks as $block)
        @include($block->view, ['data' => $block->data])
    @endforeach
</header>
```

### Nel Contenuto
```php
// resources/views/pages/show.blade.php
<main>
    @foreach($content_blocks as $block)
        @include($block->view, ['data' => $block->data])
    @endforeach
</main>
```

### In Footer
```php
// resources/views/layouts/footer.blade.php
<footer>
    @foreach($footer_blocks as $block)
        @include($block->view, ['data' => $block->data])
    @endforeach
</footer>
```

### In Sidebar
```php
// resources/views/layouts/sidebar.blade.php
<aside>
    @foreach($sidebar_blocks as $block)
        @include($block->view, ['data' => $block->data])
    @endforeach
</aside>
```

## Best Practices

1. **Design dei Blocchi**
   - Mantenere i blocchi generici e riutilizzabili
   - Evitare dipendenze dal contesto
   - Utilizzare configurazioni per personalizzare l'aspetto

2. **Organizzazione del Codice**
   - Un file per blocco
   - Separare logica e presentazione
   - Mantenere la coerenza nelle convenzioni di naming

3. **Performance**
   - Lazy loading delle risorse
   - Caching appropriato
   - Ottimizzazione delle immagini

4. **Accessibilità**
   - ARIA labels
   - Contrasto appropriato
   - Supporto tastiera

## Collegamenti

- [Documentazione Filament](raccolta-interfaccia-parte-b.md#filament-resources-6175c283df)
- [Gestione Contenuti](raccolta-funzionalita-parte-b.md#content-storage-d04d121a76)
- [Best Practices UI](../../../../UI/docs/wiki/reference/raccolta-conoscenza.md#best-practices-85c42c903f)
- [Documentazione Blocchi](../../xot/docs/blocks.md)


<a id="cta-e5e44504f0"></a>

## cta

Fonte `blocks/cta.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cta"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cta"
issues: []
discussions: []
status: draft
~~~

</details>

# CTA Block

Il blocco CTA (Call-to-Action) è utilizzato per creare sezioni di chiamata all'azione che guidano l'utente verso una specifica azione.

## Struttura

```php
[
    'type' => 'cta',
    'data' => [
        'title' => 'string',        // Titolo della CTA
        'description' => 'string',  // Descrizione della CTA
        'button_text' => 'string',  // Testo del pulsante
        'button_link' => 'string',  // URL di destinazione
    ]
]
```

## Campi

| Campo | Tipo | Descrizione | Obbligatorio |
|-------|------|-------------|--------------|
| title | string | Titolo della chiamata all'azione | Sì |
| description | string | Testo descrittivo che spiega l'azione | Sì |
| button_text | string | Testo visualizzato sul pulsante | Sì |
| button_link | string | URL di destinazione del pulsante | Sì |

## Esempio di Utilizzo

```php
use Modules\Cms\Filament\Blocks\CtaBlock;

// In un form Filament
Builder::make('content')
    ->blocks([
        CtaBlock::make(),
    ])
```

## Best Practices

1. **Titoli**:
   - Utilizzare verbi d'azione
   - Mantenere titoli concisi (max 50 caratteri)
   - Comunicare il valore per l'utente

2. **Descrizioni**:
   - Spiegare chiaramente il beneficio
   - Mantenere un tono persuasivo ma non aggressivo
   - Utilizzare un linguaggio diretto

3. **Pulsanti**:
   - Testo chiaro e orientato all'azione
   - Massimo 20-25 caratteri
   - Utilizzare verbi imperativi

4. **Link**:
   - Utilizzare URL assoluti
   - Verificare la validità dei link
   - Considerare il tracking UTM

## Posizionamento

Il blocco CTA può essere utilizzato in diverse posizioni:
- Fine della pagina
- Dopo una sezione di contenuto importante
- In una sidebar
- Come interruzione naturale del contenuto

## Best Practices UX

1. **Visibilità**:
   - Mantenere il CTA visibile e accessibile
   - Utilizzare colori contrastanti
   - Assicurare spazio bianco sufficiente

2. **Responsività**:
   - Adattare il layout su dispositivi mobili
   - Mantenere i pulsanti facilmente toccabili
   - Ottimizzare la leggibilità del testo

3. **Performance**:
   - Evitare redirect non necessari
   - Ottimizzare il tempo di caricamento
   - Monitorare il tasso di conversione

## Collegamenti

- [Documentazione Filament Forms](raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89)
- [Gestione Contenuti](raccolta-funzionalita-parte-b.md#content-c59e650e3b)
- [UI Components](raccolta-interfaccia-parte-a.md#components-000ec40866)
- [Best Practices UX](../ui/ux-guidelines.md)


<a id="dynamic-data-2d9fb28c92"></a>

## dynamic data

Fonte `blocks/dynamic-data.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "dynamic data"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dynamic data"
issues: []
discussions: []
status: draft
~~~

</details>

# Dynamic Data Resolution in CMS Blocks

CMS blocks support dynamic data resolution from Eloquent models. This allows templates to display live data from the database instead of relying on static JSON files.

## How it works

The block component (e.g., `pub_theme::components.blocks.events.list`) detects a `query` configuration within its `data` property. When present, it executes the query and transforms the results using the model's `toBlockArray()` method.

### Configuration Structure

To enable dynamic data, add a `query` key to your block data in the page JSON:

```json
{
  "type": "events",
  "data": {
    "view": "pub_theme::components.blocks.events.list",
    "title": "Upcoming Events",
    "description": "Join us for pizza and Laravel discussions",
    "query": {
      "model": "Modules\\Meetup\\Models\\Event",
      "scope": "upcoming",
      "orderBy": "start_date",
      "direction": "asc",
      "limit": 50
    }
  }
}
```

### Parameters

- `model`: Fully qualified class name of the Eloquent model (required).
- `scope`: (Optional) Scope method to apply to the query (e.g., `upcoming`, `past`).
- `orderBy`: (Optional) Column to sort by (default: `created_at`).
- `direction`: (Optional) Sort direction (`asc` or `desc`, default: `desc`).
- `limit`: (Optional) Maximum number of records to fetch (default: 10).

## Model Transformation

The resolver automatically detects if a model has a `toBlockArray()` method. If it does, it uses it to transform each record into a frontend-compatible array. If not, it falls back to `toArray()`.

### Example `toBlockArray` Implementation

```php
public function toBlockArray(): array
{
    return [
        'status' => $this->start_date->isFuture() ? 'upcoming' : 'past',
        'title' => $this->title,
        'description' => $this->description,
        'date' => $this->start_date->format('F j, Y'),
        'time' => $this->start_date->format('g:i A').' - '.$this->end_date->format('g:i A'),
        'location' => $this->location,
        'attendees_current' => $this->attendees_count,
        'attendees_max' => $this->max_attendees,
        'url' => $this->url ?? "/it/events/".(string) $this->slug,
    ];
}
```

**Note**: For SEO-friendly URLs, the model should use its `slug` attribute instead of `id`.

## Related
- [Block Rendering](raccolta-funzionalita-parte-a.md#rendering-2a4afd352b)
- [Content Blocks](raccolta-funzionalita.md#content-blocks-68af5f995c)


<a id="feature-sections-ff8e2d1188"></a>

## feature sections

Fonte `blocks/feature-sections.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "feature sections"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "feature sections"
issues: []
discussions: []
status: draft
~~~

</details>

# Feature Sections Block

Il blocco Feature Sections è utilizzato per presentare le caratteristiche principali di un servizio o prodotto in una griglia di sezioni con icone.

## Struttura

```php
[
    'type' => 'feature_sections',
    'data' => [
        'title' => 'string',      // Titolo della sezione
        'sections' => [           // Array di sezioni
            [
                'title' => 'string',       // Titolo della feature
                'description' => 'string', // Descrizione della feature
                'icon' => 'string',       // Nome dell'icona Heroicon
            ],
            // ... altre sezioni
        ]
    ]
]
```

## Campi

| Campo | Tipo | Descrizione | Obbligatorio |
|-------|------|-------------|--------------|
| title | string | Titolo principale della sezione | Sì |
| sections | array | Array di sezioni caratteristiche | Sì |
| sections.*.title | string | Titolo della singola feature | Sì |
| sections.*.description | string | Descrizione della feature | Sì |
| sections.*.icon | string | Nome dell'icona Heroicon | Sì |

## Icone Disponibili

Il componente utilizza le icone di Heroicons in stile outline:

- `heroicon-o-shield-check`: Scudo
- `heroicon-o-heart`: Cuore
- `heroicon-o-hand-raised`: Mano
- `heroicon-o-star`: Stella
- `heroicon-o-lightbulb`: Lampadina
- `heroicon-o-academic-cap`: Laurea
- `heroicon-o-clock`: Orologio
- `heroicon-o-chart-bar`: Grafico
- `heroicon-o-cog`: Ingranaggio
- `heroicon-o-users`: Utenti

## Esempio di Utilizzo

```php
use Modules\Cms\Filament\Blocks\FeatureSectionsBlock;

// In un form Filament
Builder::make('content')
    ->blocks([
        FeatureSectionsBlock::make(),
    ])
```

## Best Practices

1. **Contenuto**:
   - Titoli concisi (max 30 caratteri)
   - Descrizioni chiare e brevi (max 120 caratteri)
   - Utilizzare icone pertinenti al contenuto

2. **Layout**:
   - Mantenere un numero pari di sezioni (3, 6 o 9)
   - Bilanciare la lunghezza dei contenuti tra le sezioni
   - Mantenere una coerenza visiva nelle icone

3. **UX**:
   - Organizzare le feature in ordine di importanza
   - Utilizzare un linguaggio chiaro e diretto
   - Mantenere una coerenza nel tono comunicativo

## Collegamenti

- [Documentazione Filament Forms](raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89)
- [Gestione Contenuti](raccolta-funzionalita-parte-b.md#content-c59e650e3b)
- [UI Components](raccolta-interfaccia-parte-a.md#components-000ec40866)
- [Heroicons](https://heroicons.com/)


<a id="footer-links-82204aaad7"></a>

## footer links

Fonte `blocks/footer-links.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "footer links"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "footer links"
issues: []
discussions: []
status: draft
~~~

</details>

# Footer Links Block

## Type
`footer.links`

## Classe
`Modules\Cms\Filament\Blocks\LinksBlock`

## Descrizione
Gestisce i link di navigazione nel footer. I campi disponibili sono:
- `title`
- `links` (ripetitore con campi `label`, `url`, `icon`)

## Label Translation
Non usare `->label()` nei componenti. Le etichette vengono risolte automaticamente tramite le chiavi di traduzione in `Modules/Cms/lang/{locale}/filament.php`.
I file di traduzione contengono:
```php
// Modules/Cms/lang/it/filament.php
return [
    'cms' => [
        'filament' => [
            'blocks' => [
                'footer' => [
                    'links' => [
                        'fields' => [
                            'title' => ['label' => 'Titolo'],
                            'links' => [
                                'fields' => [
                                    'label' => ['label' => 'Etichetta'],
                                    'url' => ['label' => 'URL'],
                                    'icon' => ['label' => 'Icona'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
];
```

## Namespace Corretta
Anche se il file risiede in `app/Filament/Blocks`, il namespace è `Modules\Cms\Filament\Blocks`.

## Collegamenti
- [Linee guida Etichette Filament](/docs/filament-block-labels.md)
- [Linee guida generali Filament Blocks (Xot)](../../../../Xot/docs/wiki/reference/raccolta-strumenti.md#documentation-guidelines-c45c3b3f7b)
- [Linee guida Etichette Filament (root)](/docs/filament-block-labels.md)


<a id="footer-1c262f5ef2"></a>

## footer

Fonte `blocks/footer.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "footer"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "footer"
issues: []
discussions: []
status: draft
~~~

</details>

# Footer

> Contratto corrente Sixteen: il footer pubblico è la sezione CMS `footer`, resa dal partial condiviso Sixteen. Il CMS fornisce label, URL, contatti e social; Sixteen usa `config('comune.*')` solo come fallback sicuro, filtra URL vuoti/hash e protegge dati tenant nullable. Il markup deve rimanere riusabile e data-driven: non aggiungere una pagina o un footer duplicato al tema.

Il riferimento di produzione è il renderer del tema e i test `FooterV1DesignComuniStructureTest`/`HeaderTenantFallbackTest`. Il blocco generico seguente resta una guida Blueprint per l'editor, non descrive un renderer alternativo.

## Panoramica
Il footer è una sezione **generica** che consente di inserire **qualsiasi** blocco disponibile nel sistema. Non ci sono blocchi dedicati esclusivamente al footer: si possono usare Hero, Paragraph, Navigation, Stats, CTA, ecc.

## Configurazione
I blocchi del footer si configurano come nelle altre sezioni tramite PageContentBuilder:
```php
PageContentBuilder::make('footer_blocks')
    ->columnSpanFull();
```
Questo permette di aggiungere, ordinare e rimuovere ogni tipo di blocco.

## Best Practices
1. Scegliere blocchi coerenti con il layout generale del footer.
2. Verificare leggibilità e accessibilità del contenuto.
3. Testare su diversi dispositivi per la responsività.

## Collegamenti
- [Documentazione Blocchi](raccolta-funzionalita.md#readme-6d9504a376)
- [PageContentBuilder](raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89)
- [Gestione Sezioni](raccolta-funzionalita-parte-f.md#footer-section-76dc63648b)
- [Documentazione UI](../../../../UI/docs/README.md)
- [Documentazione Moduli](../../xot/docs/modules.md)
- [Linee guida etichette Filament](/docs/filament-block-labels.md)

## Note
- I blocchi sono progettati per essere modulari e riutilizzabili in qualsiasi progetto
- La configurazione è salvata nel file JSON della sezione
- Le traduzioni sono gestite centralmente nel modulo
- I blocchi seguono le convenzioni di namespace standard dei moduli

## Label Translation
Le etichette dei Filament Blocks **NON** devono essere definite con `->label()`. Tutte le etichette vengono risolte tramite i file di traduzione del modulo e il LangServiceProvider.

## Collegamenti tra versioni di footer.md
* [footer.md](docs/laravel-app/themes/one/components/footer.md)
* [footer.md](docs/sections/footer.md)
* [footer.md](../../../../UI/docs/wiki/reference/raccolta-interfaccia.md#footer-e090d84a0f)
* [footer.md](laravel/modules/cms/docs/blocks/footer.md)
* [footer.md](raccolta-interfaccia-parte-c.md#footer-fd5bd24aac)
* [footer.md](raccolta-interfaccia.md#footer-e090d84a0f)
* [footer.md](laravel/themes/one/docs/components/layouts/footer.md)
* [footer.md](laravel/themes/one/docs/sections/footer.md)


<a id="header-block-377bb568e4"></a>

## header block

Fonte `blocks/header-block.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header block"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header block"
issues: []
discussions: []
status: draft
~~~

</details>

# Header Block

> Contratto corrente Sixteen: il renderer pubblico è `Themes/Sixteen/resources/views/components/sections/header/v1.blade.php`, montato dalla sezione CMS `header`. Il payload è data-driven (`brand`, `navigation`, `items`, `utility_links`, `account`, `social_links`, `cta_*`); se il CMS non fornisce il blocco, Sixteen usa fallback sicuri da `config('comune.*')` e protegge le relazioni nullable. Le URL interne passano da `FrontofficeUrl::fromStoredUrl`/`FrontofficeRoutes`; non creare un secondo layout Design Comuni o link `#`.

La configurazione generica sotto è una guida Blueprint legacy per l'editor e non un renderer runtime alternativo. Verificare il renderer a 375, 768 e 1440 px, il nome accessibile dei controlli e l'esistenza delle destinazioni.

## Panoramica
Il blocco header è un componente generico e riutilizzabile che può essere utilizzato per creare diverse tipologie di header. È progettato per essere flessibile e adattabile a diversi contesti e stili.

## Struttura

```php
namespace Modules\Cms\Filament\Blocks;

class HeaderBlock extends Block
{
    public function getSchema(): array
    {
        return [
            Select::make('type')
                ->options([
                    'simple' => 'Semplice',
                    'with_search' => 'Con Ricerca',
                    'with_mega_menu' => 'Con Mega Menu',
                    'centered' => 'Centrato',
                    'with_banner' => 'Con Banner',
                ])
                ->required()
                ->label('Tipo Header'),

            FileUpload::make('logo')
                ->image()
                ->directory('logos')
                ->label('Logo'),

            TextInput::make('logo_text')
                ->label('Testo Logo'),

            ColorPicker::make('background_color')
                ->default('#ffffff')
                ->label('Colore Sfondo'),

            ColorPicker::make('text_color')
                ->default('#000000')
                ->label('Colore Testo'),

            Repeater::make('navigation')
                ->schema([
                    TextInput::make('label')
                        ->required()
                        ->label('Etichetta'),
                    TextInput::make('url')
                        ->required()
                        ->label('URL'),
                    Select::make('type')
                        ->options([
                            'link' => 'Link',
                            'button' => 'Bottone',
                            'dropdown' => 'Menu a Tendina',
                        ])
                        ->required()
                        ->label('Tipo'),
                    Repeater::make('children')
                        ->schema([
                            TextInput::make('label')
                                ->required()
                                ->label('Etichetta'),
                            TextInput::make('url')
                                ->required()
                                ->label('URL'),
                        ])
                        ->visible(fn (Get $get) => $get('type') === 'dropdown')
                        ->collapsible()
                        ->label('Sottomenu'),
                ])
                ->collapsible()
                ->label('Navigazione'),

            Repeater::make('actions')
                ->schema([
                    TextInput::make('label')
                        ->required()
                        ->label('Etichetta'),
                    TextInput::make('url')
                        ->required()
                        ->label('URL'),
                    Select::make('style')
                        ->options([
                            'primary' => 'Primario',
                            'secondary' => 'Secondario',
                            'outline' => 'Outline',
                            'link' => 'Link',
                        ])
                        ->required()
                        ->label('Stile'),
                    Select::make('icon')
                        ->options([
                            'search' => 'Ricerca',
                            'user' => 'Utente',
                            'cart' => 'Carrello',
                            'menu' => 'Menu',
                        ])
                        ->label('Icona'),
                ])
                ->collapsible()
                ->label('Azioni'),

            Toggle::make('is_sticky')
                ->label('Header Fisso'),

            Toggle::make('show_search')
                ->label('Mostra Ricerca'),

            Toggle::make('show_language_switcher')
                ->label('Mostra Selettore Lingua'),
        ];
    }
}
```

## Varianti

### Header Semplice
```php
[
    'type' => 'simple',
    'logo' => '/storage/logos/logo.svg',
    'navigation' => [
        ['label' => 'Home', 'url' => '/', 'type' => 'link'],
        ['label' => 'Chi Siamo', 'url' => '/about', 'type' => 'link'],
        ['label' => 'Contatti', 'url' => '/contact', 'type' => 'button'],
    ],
]
```

### Header con Mega Menu
```php
[
    'type' => 'with_mega_menu',
    'logo' => '/storage/logos/logo.svg',
    'navigation' => [
        [
            'label' => 'Prodotti',
            'type' => 'dropdown',
            'children' => [
                ['label' => 'Categoria 1', 'url' => '/products/cat1'],
                ['label' => 'Categoria 2', 'url' => '/products/cat2'],
            ],
        ],
    ],
]
```

## Best Practices

1. **Responsive Design**
   - Header deve adattarsi a tutti i dispositivi
   - Menu mobile con hamburger
   - Logo responsive

2. **Performance**
   - Lazy loading per immagini
   - Ottimizzazione SVG
   - Caching appropriato

3. **Accessibilità**
   - ARIA labels per la navigazione
   - Focus visibile per la tastiera
   - Skip links per il contenuto

4. **SEO**
   - Struttura semantica
   - Link descrittivi
   - Markup schema.org

## Collegamenti

- [Documentazione Blocchi](raccolta-funzionalita.md#content-blocks-68af5f995c)
- [Gestione Navigazione](raccolta-funzionalita-parte-d.md#navigation-5486d0e353)
- [Best Practices UI](../../../../UI/docs/wiki/reference/raccolta-conoscenza.md#best-practices-85c42c903f)
- [Accessibilità](../../ui/docs/accessibility.md)


<a id="hero-8989d2e759"></a>

## hero

Fonte `blocks/hero.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "hero"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "hero"
issues: []
discussions: []
status: draft
~~~

</details>

# Hero Block

Il blocco Hero è un componente di primo impatto utilizzato tipicamente nella parte superiore delle pagine per catturare l'attenzione dell'utente.

## Struttura

```php
[
    'type' => 'hero',
    'data' => [
        'title' => 'string',         // Titolo principale
        'subtitle' => 'string',      // Sottotitolo o descrizione
        'image' => 'string',         // Percorso dell'immagine di sfondo
        'cta_text' => 'string',      // Testo del pulsante Call-to-Action
        'cta_link' => 'string',      // Link del pulsante
        'background_color' => 'string', // Colore di sfondo (hex)
        'text_color' => 'string',    // Colore del testo (hex)
        'cta_color' => 'string',     // Colore del pulsante (hex)
    ]
]
```

## Campi

| Campo | Tipo | Descrizione | Obbligatorio |
|-------|------|-------------|--------------|
| title | string | Titolo principale del blocco | Sì |
| subtitle | string | Testo descrittivo o sottotitolo | Sì |
| image | string | URL o percorso dell'immagine di sfondo | Sì |
| cta_text | string | Testo del pulsante di chiamata all'azione | Sì |
| cta_link | string | URL di destinazione del pulsante | Sì |
| background_color | string | Colore di sfondo in formato hex | No |
| text_color | string | Colore del testo in formato hex | No |
| cta_color | string | Colore del pulsante in formato hex | No |

## Esempio di Utilizzo

```php
use Modules\Cms\Filament\Blocks\HeroBlock;

// In un form Filament
Builder::make('content')
    ->blocks([
        HeroBlock::make(),
    ])
```

## Best Practices

1. **Immagini**:
   - Utilizzare immagini ottimizzate per il web
   - Dimensioni consigliate: 1920x1080px
   - Formato: JPG o WebP per foto, PNG per grafiche

2. **Testi**:
   - Titolo: max 60 caratteri
   - Sottotitolo: max 160 caratteri
   - CTA: max 20 caratteri

3. **Contrasto**:
   - Assicurarsi che il testo sia leggibile sull'immagine di sfondo
   - Utilizzare colori che rispettino le linee guida WCAG per l'accessibilità

## Collegamenti

- [Documentazione Filament Forms](raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89)
- [Gestione Contenuti](raccolta-funzionalita-parte-b.md#content-c59e650e3b)
- [Best Practices UI](raccolta-conoscenza.md#best-practices-85c42c903f)
- [Accessibilità](../ui/accessibility.md)


<a id="index-blocchi-cms-21b2a7eb02"></a>

## index 1

Fonte `blocks/index-blocchi-cms.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "index 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index 1"
issues: []
discussions: []
status: draft
~~~

</details>

# Indice della Documentazione - Blocchi CMS

## Collegamenti Correlati
- [Indice CMS](../../index.md)
- [README CMS](../../README.md)
- [Blocchi](../blocks.md)
- [Componenti Blocchi Contenuto](raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c)
- [Namespace Componenti Blocchi](raccolta-interfaccia-parte-c.md#namespace-componenti-blocchi-8ec82bf836)
- [Documentazione Generale](../../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../docs/collegamenti-documentazione.md)

## Panoramica
I blocchi sono componenti riutilizzabili che compongono le sezioni del sito. Ogni blocco ha uno scopo specifico e può essere inserito in diverse sezioni tramite i file JSON di configurazione.

## Blocchi Disponibili

### Navigazione e Layout
- [Header](./HEADER.md) - Blocco header con logo, navigazione e dropdown utente
- [Footer](raccolta-funzionalita.md#footer-1c262f5ef2) - Blocco footer con copyright, link e contatti
- [Navigation](raccolta-funzionalita-parte-a.md#navigation-7de0798b0d) - Blocco di navigazione personalizzabile
- [Container](./CONTAINER.md) - Blocco container per strutturare il layout

### Contenuti
- [Hero](raccolta-funzionalita.md#hero-8989d2e759) - Blocco hero per sezioni in evidenza
- [Text](./TEXT.md) - Blocco testo per contenuti testuali
- [CTA](raccolta-funzionalita.md#cta-e5e44504f0) - Blocco call-to-action per conversioni
- [Features](./FEATURES.md) - Blocco per elencare caratteristiche/servizi
- [Testimonials](./TESTIMONIALS.md) - Blocco per testimonianze
- [Team](./TEAM.md) - Blocco per presentare il team
- [FAQ](./FAQ.md) - Blocco per domande frequenti
- [Pricing](./PRICING.md) - Blocco per piani tariffari

### Media
- [Image](./IMAGE.md) - Blocco per immagini singole
- [Gallery](./GALLERY.md) - Blocco per gallerie di immagini
- [Video](./VIDEO.md) - Blocco per contenuti video
- [Slider](./SLIDER.md) - Blocco per carousel/slider

### Interattivi
- [Form](./FORM.md) - Blocco per form di contatto
- [Map](./MAP.md) - Blocco per mappe
- [Social](raccolta-funzionalita-parte-a.md#social-20c0f6f204) - Blocco per link social
- [Search](./SEARCH.md) - Blocco per ricerca

## Struttura dei Blocchi

Ogni blocco segue una struttura standardizzata:

1. **View Blade**: `Modules/Cms/resources/views/blocks/[nome-blocco].blade.php`
2. **Configurazione JSON**: Definita nei file `config/local/<directory progetto>/database/content/sections/[id].json`
3. **Stili CSS**: Definiti in `Themes/One/resources/css/blocks/[nome-blocco].css`

## Implementazione

L'implementazione di un blocco richiede:

1. Creazione della view Blade
2. Definizione della struttura JSON
3. Creazione degli stili CSS
4. Documentazione del blocco

## Best Practices

1. Mantenere i blocchi modulari e riutilizzabili
2. Evitare dipendenze tra blocchi
3. Supportare la responsività
4. Garantire l'accessibilità
5. Ottimizzare le performance
6. Documentare ogni blocco con esempi

## Note Importanti

- Ogni blocco deve essere autocontenuto e non dipendere da altri blocchi
- I blocchi devono supportare la localizzazione tramite le chiavi del file JSON
- L'implementazione deve seguire le convenzioni di naming del progetto

Ultimo aggiornamento: 14 Maggio 2025


<a id="index-legacy-e73a6a4ed0"></a>

## Cms — Indice Blocchi (legacy)

Fonte `blocks/index-legacy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Cms — Indice Blocchi (legacy)"
type: index
tags: [module, cms, blocks, index, legacy]
created: 2026-07-20
updated: 2026-07-20
qmd: "cms blocchi indice legacy variante precedente header footer hero text"
issues:
  - "https://github.com/laraxot/module_cms_fila5/issues/44"
discussions:
  - "https://github.com/laraxot/module_cms_fila5/discussions/45"
related:
  - ./index.md
  - ./index-legacy-2.md
  - ../sections/index.md
  - ../README.md
  - ../index.md
  - ../roadmap/README.md
status: draft
~~~

</details>

<!-- ponytail: variante legacy con contenuto duplicato/divergente dal canonico index.md, conservata per non perdere link storici. Consolidare manualmente e poi rimuovere. -->

# Indice della Documentazione - Blocchi CMS

## Collegamenti Correlati
- [Indice CMS](../../index.md)
- [README CMS](../../README.md)
- [Blocchi](../blocks.md)
- [Componenti Blocchi Contenuto](raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c)
- [Namespace Componenti Blocchi](raccolta-interfaccia-parte-c.md#namespace-componenti-blocchi-8ec82bf836)
- [Documentazione Generale](../../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../../docs/collegamenti-documentazione.md)

## Panoramica
I blocchi sono componenti riutilizzabili che compongono le sezioni del sito. Ogni blocco ha uno scopo specifico e può essere inserito in diverse sezioni tramite i file JSON di configurazione.

## Blocchi Disponibili

### Navigazione e Layout
- [Header](./header.md) - Blocco header con logo, navigazione e dropdown utente
- [Footer](raccolta-funzionalita.md#footer-1c262f5ef2) - Blocco footer con copyright, link e contatti
- [Navigation](raccolta-funzionalita-parte-a.md#navigation-7de0798b0d) - Blocco di navigazione personalizzabile
- [Container](./container.md) - Blocco container per strutturare il layout

### Contenuti
- [Hero](raccolta-funzionalita.md#hero-8989d2e759) - Blocco hero per sezioni in evidenza
- [Text](./text.md) - Blocco testo per contenuti testuali
- [CTA](raccolta-funzionalita.md#cta-e5e44504f0) - Blocco call-to-action per conversioni
- [Features](./features.md) - Blocco per elencare caratteristiche/servizi
- [Testimonials](./testimonials.md) - Blocco per testimonianze
- [Team](./team.md) - Blocco per presentare il team
- [FAQ](./faq.md) - Blocco per domande frequenti
- [Pricing](./pricing.md) - Blocco per piani tariffari

### Media
- [Image](./image.md) - Blocco per immagini singole
- [Gallery](./gallery.md) - Blocco per gallerie di immagini
- [Video](./video.md) - Blocco per contenuti video
- [Slider](./slider.md) - Blocco per carousel/slider

### Interattivi
- [Form](./form.md) - Blocco per form di contatto
- [Map](./map.md) - Blocco per mappe
- [Social](raccolta-funzionalita-parte-a.md#social-20c0f6f204) - Blocco per link social
- [Search](./search.md) - Blocco per ricerca

## Struttura dei Blocchi

Ogni blocco segue una struttura standardizzata:

1. **View Blade**: `Modules/Cms/resources/views/blocks/[nome-blocco].blade.php`
2. **Configurazione JSON**: Definita nei file `config/local/<directory progetto>/database/content/sections/[id].json`
3. **Stili CSS**: Definiti in `Themes/One/resources/css/blocks/[nome-blocco].css`

## Implementazione

L'implementazione di un blocco richiede:

1. Creazione della view Blade
2. Definizione della struttura JSON
3. Creazione degli stili CSS
4. Documentazione del blocco

## Best Practices

1. Mantenere i blocchi modulari e riutilizzabili
2. Evitare dipendenze tra blocchi
3. Supportare la responsività
4. Garantire l'accessibilità
5. Ottimizzare le performance
6. Documentare ogni blocco con esempi

## Note Importanti

- Ogni blocco deve essere autocontenuto e non dipendere da altri blocchi
- I blocchi devono supportare la localizzazione tramite le chiavi del file JSON
- L'implementazione deve seguire le convenzioni di naming del progetto


<a id="index-212b93c342"></a>

## index

Fonte `blocks/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
status: draft
~~~

</details>

# Indice della Documentazione - Blocchi CMS

## Collegamenti Correlati
- [Indice CMS](../../index.md)
- [README CMS](../../README.md)
- [Blocchi](../blocks.md)
- [Componenti Blocchi Contenuto](raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c)
- [Namespace Componenti Blocchi](raccolta-interfaccia-parte-c.md#namespace-componenti-blocchi-8ec82bf836)
- [Documentazione Generale](../../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../../docs/collegamenti-documentazione.md)

## Panoramica
I blocchi sono componenti riutilizzabili che compongono le sezioni del sito. Ogni blocco ha uno scopo specifico e può essere inserito in diverse sezioni tramite i file JSON di configurazione.
- [Documentazione Generale <nome progetto>](../../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../../docs/collegamenti-documentazione.md)

## Panoramica
I blocchi sono componenti riutilizzabili che compongono le sezioni del sito <nome progetto>. Ogni blocco ha uno scopo specifico e può essere inserito in diverse sezioni tramite i file JSON di configurazione.

## Blocchi Disponibili

### Navigazione e Layout
- [Header](./header.md) - Blocco header con logo, navigazione e dropdown utente
- [Footer](raccolta-funzionalita.md#footer-1c262f5ef2) - Blocco footer con copyright, link e contatti
- [Navigation](raccolta-funzionalita-parte-a.md#navigation-7de0798b0d) - Blocco di navigazione personalizzabile
- [Container](./container.md) - Blocco container per strutturare il layout

### Contenuti
- [Hero](raccolta-funzionalita.md#hero-8989d2e759) - Blocco hero per sezioni in evidenza
- [Text](./text.md) - Blocco testo per contenuti testuali
- [CTA](raccolta-funzionalita.md#cta-e5e44504f0) - Blocco call-to-action per conversioni
- [Features](./features.md) - Blocco per elencare caratteristiche/servizi
- [Testimonials](./testimonials.md) - Blocco per testimonianze
- [Team](./team.md) - Blocco per presentare il team
- [FAQ](./faq.md) - Blocco per domande frequenti
- [Pricing](./pricing.md) - Blocco per piani tariffari

### Media
- [Image](./image.md) - Blocco per immagini singole
- [Gallery](./gallery.md) - Blocco per gallerie di immagini
- [Video](./video.md) - Blocco per contenuti video
- [Slider](./slider.md) - Blocco per carousel/slider

### Interattivi
- [Form](./form.md) - Blocco per form di contatto
- [Map](./map.md) - Blocco per mappe
- [Social](raccolta-funzionalita-parte-a.md#social-20c0f6f204) - Blocco per link social
- [Search](./search.md) - Blocco per ricerca

## Struttura dei Blocchi

Ogni blocco segue una struttura standardizzata:

1. **View Blade**: `Modules/Cms/resources/views/blocks/[nome-blocco].blade.php`
2. **Configurazione JSON**: Definita nei file `config/local/<directory progetto>/database/content/sections/[id].json`
2. **Configurazione JSON**: Definita nei file `config/local/<nome progetto>/database/content/sections/[id].json`
3. **Stili CSS**: Definiti in `Themes/One/resources/css/blocks/[nome-blocco].css`

## Implementazione

L'implementazione di un blocco richiede:

1. Creazione della view Blade
2. Definizione della struttura JSON
3. Creazione degli stili CSS
4. Documentazione del blocco

## Best Practices

1. Mantenere i blocchi modulari e riutilizzabili
2. Evitare dipendenze tra blocchi
3. Supportare la responsività
4. Garantire l'accessibilità
5. Ottimizzare le performance
6. Documentare ogni blocco con esempi

## Note Importanti

- Ogni blocco deve essere autocontenuto e non dipendere da altri blocchi
- I blocchi devono supportare la localizzazione tramite le chiavi del file JSON
- L'implementazione deve seguire le convenzioni di naming del progetto


<a id="info-b49d02f958"></a>

## info

Fonte `blocks/info.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "info"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "info"
issues: []
discussions: []
status: draft
~~~

</details>

# Info Block

Il blocco Info è utilizzato per visualizzare informazioni generali e branding, con supporto per logo, descrizione e copyright. Può essere utilizzato in qualsiasi contesto che richieda la presentazione di informazioni istituzionali.

## Struttura

```php
[
    'type' => 'info',
    'data' => [
        'title' => 'string',       // Titolo della sezione
        'description' => 'string', // Descrizione HTML
        'logo' => 'string',       // Percorso del logo
        'copyright' => 'string'   // Testo copyright
    ]
]
```

## Campi

| Campo | Tipo | Descrizione | Obbligatorio |
|-------|------|-------------|--------------|
| title | string | Titolo della sezione | Sì |
| description | string | Descrizione formattata in HTML | Sì |
| logo | string | Percorso dell'immagine del logo | Sì |
| copyright | string | Testo del copyright | Sì |

## Esempio di Utilizzo

```php
use Modules\Cms\Filament\Blocks\InfoBlock;

// In qualsiasi builder di contenuto
Builder::make('content')
    ->blocks([
        InfoBlock::make(),
    ])
```

## Contesti di Utilizzo

Il blocco può essere utilizzato in vari contesti:

1. **Footer**:
   - Informazioni aziendali
   - Copyright e disclaimer
   - Branding istituzionale

2. **About Us**:
   - Presentazione aziendale
   - Storia e valori
   - Mission statement

3. **Sidebar**:
   - Profilo organizzazione
   - Informazioni legali
   - Crediti e riconoscimenti

4. **Landing Page**:
   - Sezione istituzionale
   - Trust signals
   - Brand identity

## Best Practices

1. **Contenuto**:
   - Testo chiaro e conciso
   - Informazioni essenziali
   - Tono istituzionale

2. **Logo**:
   - Immagine ottimizzata
   - Dimensioni appropriate
   - Versioni per diversi contesti

3. **Layout**:
   - Gerarchia visiva
   - Spazio bianco
   - Allineamento preciso

4. **Branding**:
   - Coerenza visiva
   - Identità aziendale
   - Professionalità

## Implementazione

1. **Logo**:
   - Formati supportati
   - Responsive design
   - Retina ready

2. **Testo**:
   - Formattazione HTML
   - Tipografia coerente
   - Leggibilità

## SEO e Microdata

1. **Schema.org**:
   - Organization markup
   - Logo markup
   - Copyright markup

2. **Accessibilità**:
   - Alt text
   - ARIA labels
   - Semantic HTML

## Collegamenti

- [Documentazione Filament Forms](raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89)
- [UI Components](raccolta-interfaccia-parte-a.md#components-000ec40866)
- [Branding Guidelines](../design/branding.md)
- [Legal Requirements](../legal/requirements.md)
