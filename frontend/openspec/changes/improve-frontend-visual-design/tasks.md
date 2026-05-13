# Tasks

## 1. Visual Audit

- [ ] Revisar la UI actual en login, dashboard y cada módulo CRUD para identificar inconsistencias de espaciado, jerarquía, contraste, tablas, formularios y responsive.
- [ ] Registrar qué estilos compartidos deben cambiarse en CSS global, layout, forms y tables antes de tocar componentes.

## 2. Design Tokens and Global Styles

- [ ] Ajustar variables CSS globales para una paleta hospitalaria sobria, con neutros claros, acento teal y colores secundarios controlados.
- [ ] Normalizar sombras, bordes, radios, estados hover/focus y estilos base de botones.
- [ ] Revisar fondo general para reducir carga decorativa y mejorar lectura en pantallas de trabajo.

## 3. Layout and Navigation

- [ ] Refinar `AppLayout`, sidebar y navbar para mejorar jerarquía, alineación, estados activos y comportamiento responsive.
- [ ] Mantener el colapso del sidebar y asegurar que el layout no genere solapamientos en pantallas angostas.
- [ ] Mejorar la presentación de la marca hospitalaria sin convertir la app en una landing page.

## 4. Dashboard

- [ ] Mejorar la grilla de tarjetas de resumen para que escale correctamente en desktop, tablet y móvil.
- [ ] Ajustar iconos, tonos, números y espaciado para escaneo rápido.
- [ ] Mantener el contenido actual y los conteos derivados de datos mockeados.

## 5. Forms and Search

- [ ] Refinar paneles de formulario, campos, labels, errores, checkbox groups y acciones.
- [ ] Mejorar `SearchBox` para que se integre visualmente con páginas CRUD y mantenga foco accesible.
- [ ] Verificar que los formularios inline sigan funcionando para creación y edición.

## 6. Tables and Pagination

- [ ] Refinar tablas para mejorar densidad, encabezados, zebra/hover si corresponde, bordes y legibilidad.
- [ ] Mejorar acciones de tabla, badges de estado, empty states y paginación.
- [ ] Preservar scroll horizontal y evitar pérdida de información en pantallas móviles.

## 7. Login

- [ ] Actualizar la pantalla de login para que comparta identidad visual con el sistema administrativo.
- [ ] Mantener credenciales simuladas, comportamiento de sesión y mensajes existentes.
- [ ] Verificar que el formulario sea legible y usable en móvil.

## 8. Verification

- [ ] Ejecutar `npm run build`.
- [ ] Probar manualmente login, navegación entre módulos, búsqueda, paginación, creación, edición y eliminación.
- [ ] Revisar visualmente desktop y móvil para confirmar que no hay texto cortado, elementos solapados ni controles fuera de contenedor.
