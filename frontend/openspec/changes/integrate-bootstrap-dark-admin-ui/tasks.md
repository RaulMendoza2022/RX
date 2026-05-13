# Tasks

## 1. Bootstrap Setup

- [ ] Verificar si Bootstrap ya está instalado.
- [ ] Instalar `bootstrap` si falta.
- [ ] Importar `bootstrap/dist/css/bootstrap.min.css` en `src/main.jsx`.
- [ ] Mantener los CSS propios después de Bootstrap para conservar overrides del sistema.

## 2. Global Dark Theme

- [ ] Ajustar variables globales para fondo oscuro, superficies dark, bordes suaves, texto claro y acento teal/cyan.
- [ ] Revisar estilos base de botones, focus, sombras, radios y estados disabled.
- [ ] Asegurar contraste suficiente para textos, labels, botones y estados.

## 3. Layout, Sidebar and Header

- [ ] Mejorar `AppLayout` para sidebar izquierdo fijo en desktop y contenido principal ordenado.
- [ ] Refinar sidebar oscuro, marca institucional, navegación y estado activo.
- [ ] Refinar header superior oscuro con jerarquía clara y buen espaciado.
- [ ] Verificar comportamiento responsive sin solapamientos.

## 4. Dashboard

- [ ] Adaptar el dashboard a estética oscura.
- [ ] Mejorar tarjetas de resumen con bordes suaves, acentos sobrios e iconos legibles.
- [ ] Verificar grilla responsive en desktop, tablet y mobile.

## 5. Tables

- [ ] Aplicar estilo oscuro y limpio a tablas CRUD.
- [ ] Usar clases Bootstrap de tabla cuando sea conveniente sin romper clases existentes.
- [ ] Ajustar encabezados, filas, hover, empty states y scroll horizontal.
- [ ] Convertir acciones de editar y eliminar a botones pequeños y legibles.

## 6. Forms, Search and Pagination

- [ ] Mejorar paneles de formulario, inputs, selects, textareas, checkbox groups y errores.
- [ ] Mejorar `SearchBox` visualmente con estética dark y foco claro.
- [ ] Mejorar paginación con botones compactos y estados claros.
- [ ] Confirmar que creación y edición siguen usando los mismos campos y flujo.

## 7. Primary Create Actions

- [ ] Revisar botones principales de creación en páginas CRUD.
- [ ] Asegurar que sean visibles, consistentes y jerárquicamente claros.
- [ ] Mantener textos y acciones existentes.

## 8. Practices Screen Verification

- [ ] Verificar que la pantalla de prácticas conserva datos mockeados.
- [ ] Verificar búsqueda, paginación, crear, editar y eliminar en prácticas.
- [ ] Confirmar que no cambian nombres de campos ni estructura de datos.

## 9. Final Verification

- [ ] Ejecutar `npm run build`.
- [ ] Verificar que `npm run dev` arranca correctamente.
- [ ] Revisar login, dashboard y módulos CRUD en desktop.
- [ ] Revisar responsive en pantalla angosta.
- [ ] Confirmar que no se agregaron librerías extra aparte de Bootstrap.
