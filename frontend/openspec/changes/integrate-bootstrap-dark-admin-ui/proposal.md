# Integrate Bootstrap Dark Admin UI

## Summary

Mejorar la interfaz visual del frontend React/Vite del sistema Rayos X integrando Bootstrap y aplicando una estética oscura, moderna, sobria e institucional para una herramienta administrativa hospitalaria.

El cambio debe concentrarse en presentación y experiencia CRUD: layout, sidebar, header, tablas, botones, formularios, modales y CSS. Antes de implementar, se debe relevar la aplicación vieja ubicada una carpeta hacia atrás (`../`) como referencia funcional del sistema actualmente usado en producción.

La referencia vieja debe usarse para conservar comportamientos operativos útiles, campos importantes, acciones y flujos diarios. No se debe copiar código PHP/HTML/CSS/JavaScript heredado ni trasladar desorden estructural a React.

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
- Conservación del comportamiento funcional que el hospital ya usa en producción, especialmente en Prácticas como pantalla piloto.

## Goals

- Instalar Bootstrap si no está instalado e importarlo correctamente en el frontend.
- Instalar Bootstrap Icons si no está instalado e importarlo correctamente en el frontend.
- Mantener React + Vite + JavaScript, sin TypeScript ni React Router.
- Reforzar un dashboard oscuro, sobrio y consistente.
- Mejorar `AppLayout`, sidebar y header sin cambiar rutas existentes.
- Mejorar tablas y acciones CRUD desde lo visual.
- Mejorar formularios, campos, search box, paginación y modales desde CSS y clases compatibles.
- Mantener la pantalla de prácticas como piloto inicial.
- Comparar la pantalla nueva de Prácticas contra la funcionalidad vieja antes de implementar cambios.
- Documentar brevemente campos, acciones y flujos principales del sistema viejo antes de implementar UI.
- Mantener el código claro y didáctico para estudiantes de Programación Visual.

## Non-Goals

- No modificar lógica funcional.
- No cambiar rutas existentes.
- No cambiar estructura de datos ni datos mockeados salvo que el relevamiento funcional demuestre que un nombre de campo importante no coincide con el uso operativo real y se acuerde corregirlo en una propuesta posterior.
- No eliminar componentes.
- No conectar con backend.
- No agregar librerías extra aparte de Bootstrap y Bootstrap Icons.
- No usar datos reales.
- No exponer ni copiar datos reales de pacientes en código, documentación, fixtures, capturas ni respuestas.
- No modificar la aplicación vieja, archivos de base de datos, migraciones ni datos.
- No tocar módulos no relacionados con UI.

## Scope

Archivos y áreas permitidas:

- `package.json` y `package-lock.json` solo para agregar Bootstrap si falta.
- `package.json` y `package-lock.json` solo para agregar Bootstrap Icons si falta.
- `src/main.jsx` para importar Bootstrap, Bootstrap Icons y mantener los imports CSS existentes en orden claro.
- `src/styles/*.css` para adaptar tokens, layout, tablas, formularios, botones y responsive.
- Componentes de layout y comunes cuando sea necesario agregar clases Bootstrap o clases propias.
- Componentes de tablas y formularios cuando sea necesario ajustar clases visuales, tamaños de botón o estructura presentacional.
- `openspec/changes/integrate-bootstrap-dark-admin-ui/*.md` para capturar el relevamiento funcional previo.

Áreas fuera de alcance:

- Servicios, datos mockeados y reglas de CRUD.
- Navegación manual existente.
- Contratos de props entre páginas, formularios y tablas.
- Nombres visibles de campos y labels funcionales.
- Código, datos y archivos de la aplicación vieja ubicada en `../`.
- Archivos SQL, migraciones y cualquier archivo relacionado con base de datos.

## Acceptance Criteria

- El proyecto sigue funcionando con `npm run dev`.
- Antes de implementar UI, existe un breve relevamiento funcional del sistema viejo usado como referencia.
- La pantalla de prácticas conserva datos, búsqueda, paginación y acciones.
- La pantalla de Prácticas nueva conserva el comportamiento necesario del sistema viejo.
- Crear, editar y eliminar respetan el flujo funcional actual, adaptado a modales.
- Los nombres de campos importantes coinciden con el uso operativo real observado.
- No se pierde funcionalidad existente usada en producción.
- No se incorporan datos reales en código ni documentación.
- La interfaz se ve más moderna, ordenada y consistente.
- Sidebar, header y tablas mantienen una estética oscura.
- Los botones de editar y eliminar son pequeños y claros.
- El botón principal para crear registros queda visible y jerárquicamente destacado.
- Los formularios se ven más prolijos sin cambiar validaciones ni flujo.
- El diseño responde correctamente en desktop y mobile.
- No se agregan librerías extra aparte de Bootstrap y Bootstrap Icons.

## Risks

- Bootstrap puede cambiar estilos base de botones, tablas y formularios; se debe controlar la cascada con CSS propio.
- Bootstrap Icons requiere revisar tamaños, contraste y labels accesibles en botones de acción.
- El sidebar fijo puede requerir ajustes responsive para no ocultar contenido.
- Las tablas oscuras deben conservar contraste suficiente y scroll horizontal cuando sea necesario.
- Los cambios visuales compartidos pueden afectar varios módulos CRUD; se debe validar cada pantalla.
- La aplicación vieja contiene inconsistencias y enlaces heredados; se debe copiar comportamiento funcional útil, no errores ni estructura desordenada.
- El relevamiento puede encontrar campos operativos que no están alineados con los mocks actuales; esos ajustes deben documentarse antes de tocar datos o contratos.
