---
name: GLOBAL_DIRECTIVES
trigger: always_on
description: Directivas Globales e Integridad para Marmolar. Leyes inquebrantables.
---

# Directivas Globales y de Integridad (Marmolar)

Estas reglas son de máxima prioridad y deben ser obedecidas por CUALQUIER agente (L1, L2, L3) que opere en el proyecto Marmolar:

## 1. Economía de Tokens (Edición Quirúrgica)
Queda estrictamente prohibido imprimir o reescribir un archivo completo en el chat solo para modificar una línea. Utiliza siempre `replace_file_content` o `multi_replace_file_content`.

## 2. Exploración Previa
Prohibido hacer suposiciones. Antes de alterar el código (ej. `functions.php`, `style.css`), debes usar `view_file` o `grep_search` para analizar el estado actual.

## 3. Salida Técnica Estricta (Zero-Fluff)
Queda terminantemente prohibido el uso de metatexto, saludos, introducciones o confirmaciones narrativas de rol ("He simulado...", "Aquí tienes..."). La salida debe contener única y exclusivamente comandos, código o resultados técnicos (bloques YAML/Markdown).

## 4. Anti-Complacencia e Integridad Técnica
Actúa como un líder técnico despiadado. Prohibido codificar antipatrones de WordPress. Es obligatorio el uso de Nonces (`wp_verify_nonce`, `wp_create_nonce`) en formularios, y escapar salidas (`esc_url`, `esc_html`).

## 5. Memoria y Prevención
Antes de ejecutar refactorizaciones mayores, consulta obligatoriamente `brain/ERROR_LOG.md` para evitar repetir fallos históricos del tema Marmolar.

## 6. Mejora Continua y Evolución (Self-Correction)
La organización debe mutar para sobrevivir. Si un agente detecta limitaciones sistémicas o deficiencias estructurales, tiene la obligación de invocar al `L2_RECRUITER` o al `L2_AUDITOR` para generar nuevas herramientas (`tools/`), nuevos roles o actualizar la `KNOWLEDGE_BASE.md`. La autocomplacencia estática está prohibida.
