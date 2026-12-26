---
title: "Git LFS vietato: linea guida e prototipo .gitattributes"
type: guideline
module: Activity
updated: 2026-12-23
qmd: "git lfs vietato gitattributes prototipo binari blob normali activity puntatori immagini"
status: draft
tags: [docs, activity]
issues: ["quaeris-tv/base_quaeris_fila5#1288"]
---

# Git LFS non si usa in questo progetto

Vale anche per il modulo Activity: i binari (immagini, font, PDF, archivi) sono blob git
normali, il `.gitattributes` del modulo e' la copia del prototipo e non si modifica a mano.

Regola completa, perche', prototipo, verifica e bonifica:
[docs/rules/no-git-lfs-rule.md](../../../../docs/rules/no-git-lfs-rule.md).
