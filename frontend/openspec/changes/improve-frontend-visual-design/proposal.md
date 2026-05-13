# Improve Frontend Visual Design

## Summary

Refinar el diseño visual del frontend del sistema Rayos X para que la interfaz administrativa se perciba más clara, consistente y profesional, manteniendo la arquitectura actual de React + CSS plano y sin modificar flujos funcionales, datos mockeados ni navegación.

## Motivation

La aplicación ya cubre los módulos principales del circuito de Rayos X: dashboard, usuarios, prestaciones, médicos, radiólogos, prácticas e historia clínica/pacientes. Sin embargo, la experiencia visual todavía puede ganar coherencia operativa:

- Mejor jerarquía entre navegación, encabezados, contenido, formularios, tablas y acciones.
- Menor sensación decorativa en pantallas de trabajo repetitivo.
- Estados visuales más consistentes para botones, campos, tablas, tarjetas, paginación y mensajes vacíos.
- Mejor adaptación en pantallas angostas sin perder legibilidad.
- Apariencia más alineada con un sistema hospitalario interno: sobria, clara, escaneable y confiable.

## Goals

- Consolidar un sistema visual reutilizable basado en las variables CSS existentes.
- Mejorar la composición general de `AppLayout`, `Sidebar`, `Navbar`, dashboard, login y páginas CRUD.
- Hacer que tablas y formularios sean más legibles y previsibles para carga y consulta administrativa.
- Reforzar estados interactivos y de foco para accesibilidad básica.
- Mantener textos en español y conservar la identidad del Hospital Nuestra Señora del Rosario.
- Preservar radios cercanos a 8px, CSS plano y componentes existentes.

## Non-Goals

- No cambiar reglas de negocio, datos mockeados, autenticación simulada ni persistencia.
- No introducir React Router, TypeScript, frameworks UI ni librerías de iconos.
- No rediseñar la navegación funcional ni agregar nuevos módulos.
- No implementar integración backend.
- No modificar código en esta propuesta.

## Proposed Scope

El cambio deberá enfocarse en las capas visuales y en ajustes mínimos de JSX cuando sean necesarios para soportar una mejor presentación:

- `src/styles/globals.css`: tokens visuales, botones, tarjetas, estados globales y base responsive.
- `src/styles/layout.css`: shell principal, sidebar, navbar, login y composición general.
- `src/styles/forms.css`: formularios, inputs, search box, errores y acciones.
- `src/styles/tables.css`: tablas, acciones, paginación, estados y empty states.
- Componentes comunes y páginas solo cuando se necesiten clases, agrupaciones o microcopy visualmente consistente.

## Design Direction

La interfaz debe sentirse como una herramienta administrativa hospitalaria:

- Paleta clara con base neutra, teal como acento principal y acentos secundarios controlados por módulo.
- Superficies blancas o muy claras, bordes definidos y sombras sutiles, evitando fondos visualmente cargados.
- Tipografía compacta y legible, con jerarquías moderadas para pantallas operativas.
- Navegación lateral más ordenada, con marca hospitalaria clara y estados activos distinguibles.
- Dashboard más útil para escaneo rápido, con tarjetas consistentes y buena distribución responsive.
- Formularios y tablas con separación clara, alineación consistente y acciones fáciles de identificar.

## Risks and Considerations

- La mejora visual puede tocar estilos compartidos; se debe revisar cada módulo CRUD para evitar regresiones.
- Las tablas tienen `min-width` y scroll horizontal; cualquier ajuste responsive debe preservar datos legibles.
- Hay estilos globales en varios archivos CSS; se debe evitar duplicación y mantener la cascada entendible.
- El login y el layout autenticado tienen contextos visuales distintos, pero deben compartir identidad.

## Validation

- Ejecutar build de Vite.
- Revisar visualmente login, dashboard y todos los módulos CRUD.
- Verificar al menos un viewport desktop y uno móvil.
- Confirmar que no cambian los flujos existentes: iniciar sesión, navegar, buscar, paginar, crear, editar y eliminar registros mockeados.
