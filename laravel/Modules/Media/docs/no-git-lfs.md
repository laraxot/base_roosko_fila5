---
tags: [documentation]
created: 2026-09-26
issues: ["quaeris-tv/base_quaeris_fila5#1288"]
discussions: []
title: "Git LFS vietato: linea guida e prototipo .gitattributes"
type: guideline
module: Media
updated: 2026-12-23
qmd: "git lfs vietato gitattributes prototipo binari blob normali media puntatori immagini"
---

# Git LFS non si usa in questo progetto

Vale anche per il modulo Media: i binari (immagini, font, PDF, archivi) sono blob git
normali, il `.gitattributes` del modulo e' la copia del prototipo e non si modifica a mano.

Regola completa, perche', prototipo, verifica e bonifica:
[docs/rules/no-git-lfs-rule.md](../../../../docs/rules/no-git-lfs-rule.md).
