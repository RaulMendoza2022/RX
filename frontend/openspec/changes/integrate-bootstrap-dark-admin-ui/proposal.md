# Integrate Bootstrap Dark Admin UI

## Summary

Mejorar la interfaz visual del frontend React/Vite del sistema Rayos X integrando Bootstrap y aplicando una estética oscura, moderna, sobria e institucional para una herramienta administrativa hospitalaria.

El cambio debe concentrarse en presentación: layout, sidebar, header, tablas, botones, formularios y CSS. No debe alterar lógica funcional, rutas, datos mockeados, nombres de campos ni estructura de módulos.

## Motivation

El sistema ya cuenta con módulos administrativos para prácticas, prestaciones, médicos, radiólogos, pacientes, usuarios y dashboard. La interfaz actual funciona, pero puede ganar consistencia visual y claridad operativa mediante:

- Un layout oscuro más profesional para uso administrativo.
- Sidebar lateral izquierdo fijo y header superior oscuro.
- Contenido principal más ordenado y separado por secciones.
- Tablas oscuras, limpias y legibles.
- Botones de acción compactos para editar y eliminar.
- Botón principal visible para crear nuevos registros.
- Formularios visualmente más claros sin cambiar su comportamiento.
- Responsive más cuidado para pantallas pequeñas.

## Goals

- Instalar Bootstrap si no está instalado e importarlo correctamente en el frontend.
- Mantener React + Vite + JavaScript, sin TypeScript ni React Router.
- Reforzar un dashboard oscuro, sobrio y consistente.
- Mejorar `AppLayout`, sidebar y header sin cambiar rutas existentes.
- Mejorar tablas y acciones CRUD desde lo visual.
- Mejorar formularios, campos, search box y paginación desde CSS y clases compatibles.
- Mantener la pantalla de prácticas con sus datos y acciones actuales.
- Mantener el código claro y didáctico para estudiantes de Programación Visual.

## Non-Goals

- No modificar lógica funcional.
- No cambiar rutas existentes.
- No cambiar estructura de datos ni datos mockeados.
- No eliminar componentes.
- No conectar con backend.
- No agregar librerías extra aparte de Bootstrap.
- No usar datos reales.
- No cambiar nombres de campos.
- No tocar módulos no relacionados con UI.

## Scope

Archivos y áreas permitidas:

- `package.json` y `package-lock.json` solo para agregar Bootstrap si falta.
- `src/main.jsx` para importar Bootstrap y mantener los imports CSS existentes en orden claro.
- `src/styles/*.css` para adaptar tokens, layout, tablas, formularios, botones y responsive.
- Componentes de layout y comunes cuando sea necesario agregar clases Bootstrap o clases propias.
- Componentes de tablas y formularios cuando sea necesario ajustar clases visuales, tamaños de botón o estructura presentacional.

Áreas fuera de alcance:

- Servicios, datos mockeados y reglas de CRUD.
- Navegación manual existente.
- Contratos de props entre páginas, formularios y tablas.
- Nombres visibles de campos y labels funcionales.

## Acceptance Criteria

- El proyecto sigue funcionando con `npm run dev`.
- La pantalla de prácticas conserva datos, búsqueda, paginación y acciones.
- La interfaz se ve más moderna, ordenada y consistente.
- Sidebar, header y tablas mantienen una estética oscura.
- Los botones de editar y eliminar son pequeños y claros.
- El botón principal para crear registros queda visible y jerárquicamente destacado.
- Los formularios se ven más prolijos sin cambiar validaciones ni flujo.
- El diseño responde correctamente en desktop y mobile.
- No se agregan librerías extra aparte de Bootstrap.

## Risks

- Bootstrap puede cambiar estilos base de botones, tablas y formularios; se debe controlar la cascada con CSS propio.
- El sidebar fijo puede requerir ajustes responsive para no ocultar contenido.
- Las tablas oscuras deben conservar contraste suficiente y scroll horizontal cuando sea necesario.
- Los cambios visuales compartidos pueden afectar varios módulos CRUD; se debe validar cada pantalla.
