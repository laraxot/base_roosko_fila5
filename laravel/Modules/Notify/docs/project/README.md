---
title: "📁 Project Documentation Index"
type: index
tags: [notify, docs, project]
module: Notify
created: 2026-07-20
updated: 2026-07-20
qmd: "notify documentazione project readme 📁 project documentation index index readme frontmatter qmd search"
issues:
  - "https://github.com/laraxot/module_notify_fila5/issues/56"
discussions:
  - "https://github.com/laraxot/module_notify_fila5/discussions/57"
related:
  - ../README.md
  - ../wiki/index.md
  - ../notifications/README.md
  - ../integrations/README.md
  - ../templates/README.md
---
# 📁 Project Documentation Index

> **Last Updated**: 2026-03-31  
> **Status**: ✅ Active

---

## 📋 Overview

This directory contains project-wide configuration and setup documentation for the Notify platform.

---

## 📁 Documentation Files

### Configuration

| File | Description | Category |
|------|-------------|----------|
| [`configuration.md`](../wiki/reference/raccolta-strumenti.md#configuration-f42403b296) | General project configuration | Setup |
| [`kilo-configuration.md`](../wiki/reference/raccolta-strumenti.md#kilo-configuration-f974f9636c) | KILO tool configuration | Tools |
| [`kilo-configuration.md`](../wiki/reference/raccolta-strumenti.md#kilo-configuration-f974f9636c) | KILO configuration complete | Tools |

### Development

| File | Description | Category |
|------|-------------|----------|
| [`AGENTS.md`](AGENTS.md) | AI agents configuration | AI |
| [`AI_AGENT_LESSONS_LEARNED.md`](../wiki/reference/raccolta-strumenti.md#ai-agent-lessons-learned-b46c854589) | AI agent learnings | AI |
| [`AI_SKILLS_AND_PLUGINS_COMPLETE.md`](../wiki/reference/raccolta-funzionalita.md#ai-skills-and-plugins-complete-9bc294a09e) | AI skills setup | AI |
| [`COMMIT_MESSAGE.md`](../wiki/reference/raccolta-funzionalita.md#commit-message-8dffe6465d) | Commit message guidelines | Git |
| [`VITE_FIX_AND_EXECUTION_PLAN.md`](../wiki/reference/raccolta-interfaccia.md#vite-fix-and-execution-plan-36dbb5f33d) | Vite build fixes | Build |

### Infrastructure

| File | Description | Category |
|------|-------------|----------|
| [`vhost-configuration.md`](../wiki/reference/raccolta-strumenti.md#vhost-configuration-b9f01f8225) | **Apache vhost for laraxot.local** | 🌐 **VHost** |

### Planning

| File | Description | Category |
|------|-------------|----------|
| [`2-1-1-PLAN.md`](../wiki/reference/raccolta-funzionalita.md#2-1-1-plan-329ae1a49a) | Sprint planning | Planning |
| [`2-1-CONTEXT.md`](../wiki/reference/raccolta-funzionalita.md#2-1-context-bffb7f4435) | Project context | Planning |
| [`PROJECT.md`](project.md) | Project overview | Planning |
| [`REQUIREMENTS.md`](requirements.md) | Requirements | Planning |
| [`roadmap.md`](roadmap.md) | Project roadmap | Planning |
| [`STATE.md`](state.md) | Current state | Planning |

### Philosophy

| File | Description | Category |
|------|-------------|----------|
| [`philosophy.md`](philosophy.md) | Project philosophy | Guidelines |
| [`NOTIFY_IMPROVEMENT_PLAN.md`](NOTIFY_IMPROVEMENT_PLAN.md) | Improvement plan | Planning |
| [`NOTIFY_IMPROVEMENT_START_HERE.md`](NOTIFY_IMPROVEMENT_START_HERE.md) | Where to start | Planning |

### Integrations

| File | Description | Category |
|------|-------------|----------|
| [`NOTEBOOKLM_SETUP_COMPLETE.md`](../wiki/reference/raccolta-strumenti.md#notebooklm-setup-complete-eb1434e5ab) | NotebookLM setup | AI |
| [`notebooklm-integration.md`](notebooklm-integration.md) | NotebookLM integration | AI |

---

## 🌐 VHost Configuration

### Quick Reference

**Domain**: `laraxot.local`  
**Document Root**: `public_html/`  
**Configuration File**: [`../../laravel/config/vhost/laraxot.local.conf`](../../laravel/config/vhost/laraxot.local.conf)

### Setup Steps

```bash
# 1. Copy vhost config to Apache
sudo cp laravel/config/vhost/laraxot.local.conf /etc/apache2/sites-available/

# 2. Enable site
sudo a2ensite laraxot.local.conf

# 3. Reload Apache
sudo systemctl reload apache2

# 4. Update /etc/hosts
echo "127.0.0.1 laraxot.local" | sudo tee -a /etc/hosts
```

### Full Documentation

- [Complete VHost Guide](../wiki/reference/raccolta-strumenti.md#vhost-configuration-b9f01f8225) - Detailed setup and troubleshooting
- [Modules VHost Docs](../../Modules/docs/vhost-configuration.md) - Module-specific
- [Themes VHost Docs](../../Themes/docs/vhost-configuration.md) - Theme-specific

---

## 🔗 Related Documentation

### Internal

- [Main Index](../index.md) - Master documentation index
- [Modules Docs](../../Modules/docs/) - Module documentation
- [Themes Docs](../../Themes/docs/) - Theme documentation
- [Bash Scripts](../../../../bashscripts/docs/) - Script documentation

### External

- [Apache VirtualHost Docs](https://httpd.apache.org/docs/2.4/vhosts/)
- [Laravel Deployment](https://laravel.com/docs/deployment)

---

## 📊 File Categories

### By Topic

**Infrastructure:**
- [`vhost-configuration.md`](../wiki/reference/raccolta-strumenti.md#vhost-configuration-b9f01f8225) - Apache vhost setup

**AI & Agents:**
- [`AGENTS.md`](AGENTS.md)
- [`AI_AGENT_LESSONS_LEARNED.md`](../wiki/reference/raccolta-strumenti.md#ai-agent-lessons-learned-b46c854589)
- [`AI_SKILLS_AND_PLUGINS_COMPLETE.md`](../wiki/reference/raccolta-funzionalita.md#ai-skills-and-plugins-complete-9bc294a09e)
- [`NOTEBOOKLM_SETUP_COMPLETE.md`](../wiki/reference/raccolta-strumenti.md#notebooklm-setup-complete-eb1434e5ab)
- [`notebooklm-integration.md`](notebooklm-integration.md)

**Configuration:**
- [`configuration.md`](../wiki/reference/raccolta-strumenti.md#configuration-f42403b296)
- [`kilo-configuration.md`](../wiki/reference/raccolta-strumenti.md#kilo-configuration-f974f9636c)

**Planning:**
- [`PROJECT.md`](project.md)
- [`REQUIREMENTS.md`](requirements.md)
- [`roadmap.md`](roadmap.md)
- [`STATE.md`](state.md)
- [`2-1-1-PLAN.md`](../wiki/reference/raccolta-funzionalita.md#2-1-1-plan-329ae1a49a)
- [`2-1-CONTEXT.md`](../wiki/reference/raccolta-funzionalita.md#2-1-context-bffb7f4435)

**Development:**
- [`COMMIT_MESSAGE.md`](../wiki/reference/raccolta-funzionalita.md#commit-message-8dffe6465d)
- [`VITE_FIX_AND_EXECUTION_PLAN.md`](../wiki/reference/raccolta-interfaccia.md#vite-fix-and-execution-plan-36dbb5f33d)

**Philosophy:**
- [`philosophy.md`](philosophy.md)
- [`NOTIFY_IMPROVEMENT_PLAN.md`](NOTIFY_IMPROVEMENT_PLAN.md)
- [`NOTIFY_IMPROVEMENT_START_HERE.md`](NOTIFY_IMPROVEMENT_START_HERE.md)

---

## 📝 Maintenance

### Adding New Documentation

1. Create markdown file in this directory
2. Add to this index under appropriate category
3. Update main index: [`../index.md`](../index.md)
4. Update modules index: [`../../Modules/docs/DOCUMENTATION_INDEX.md`](../../Modules/docs/DOCUMENTATION_INDEX.md)
5. Update themes index: [`../../Themes/docs/DOCUMENTATION_INDEX.md`](../../Themes/docs/DOCUMENTATION_INDEX.md)

### Review Schedule

- **Monthly**: Check for broken links
- **Quarterly**: Update configuration examples
- **Annually**: Full documentation audit

---

**Maintainer**: Project Team  
**Last Review**: 2026-03-31  
**Next Review**: 2026-06-30  
**Status**: ✅ Active
