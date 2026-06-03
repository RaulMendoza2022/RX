# Tasks

## 0. Functional Discovery From Legacy App

- [x] Revisar la aplicación vieja ubicada en `../` sin modificar archivos.
- [x] Identificar módulos existentes y pantallas de uso diario: Prácticas, Prestaciones, Médicos, Pacientes/H. Clínica, Radiólogos, Usuarios, Reportes y Dashboard.
- [x] Documentar campos principales por módulo sin incluir datos reales.
- [x] Documentar flujos de crear, editar y eliminar, incluyendo confirmaciones, mensajes y validaciones observadas.
- [x] Documentar búsquedas, filtros, paginación y contadores observados.
- [x] Separar comportamiento funcional útil de inconsistencias o errores heredados.

## 1. Practices Pilot Alignment

- [x] Comparar la pantalla nueva de Prácticas con la funcionalidad vieja antes de implementar UI.
- [x] Confirmar campos importantes de Prácticas, especialmente `ID_PRACTICA`/ID y `DESCRIPCION`.
- [x] Confirmar listado descendente, paginación, contador de registros, crear, editar si aplica y eliminar.
- [x] Confirmar que crear, editar y eliminar se adapten a modales Bootstrap en React.
- [x] Confirmar que no se usan datos reales ni información sensible en mocks, documentación o capturas.

## 2. Bootstrap Setup

- [x] Verificar si Bootstrap ya está instalado.
- [x] Instalar `bootstrap` si falta.
- [x] Verificar si Bootstrap Icons ya está instalado.
- [x] Instalar `bootstrap-icons` si falta.
- [x] Importar `bootstrap/dist/css/bootstrap.min.css` en `src/main.jsx`.
- [x] Importar `bootstrap-icons/font/bootstrap-icons.css` en `src/main.jsx`.
- [x] Mantener los CSS propios después de Bootstrap para conservar overrides del sistema.

## 3. Global Dark Theme

- [x] Ajustar variables globales para fondo oscuro, superficies dark, bordes suaves, texto claro y acento teal/cyan.
- [x] Revisar estilos base de botones, focus, sombras, radios y estados disabled.
- [x] Asegurar contraste suficiente para textos, labels, botones y estados.

## 4. Layout, Sidebar and Header

- [x] Mejorar `AppLayout` para sidebar izquierdo fijo en desktop y contenido principal ordenado.
- [x] Refinar sidebar oscuro, marca institucional, navegación y estado activo.
- [x] Refinar header superior oscuro con jerarquía clara y buen espaciado.
- [x] Verificar comportamiento responsive sin solapamientos.

## 5. Dashboard

- [x] Adaptar el dashboard a estética oscura.
- [x] Mejorar tarjetas de resumen con bordes suaves, acentos sobrios e iconos legibles.
- [x] Verificar grilla responsive en desktop, tablet y mobile.
- [x] Mantener como referencia funcional las tarjetas/resúmenes observados en la app vieja sin copiar datos reales.

## 6. Tables

- [x] Aplicar estilo oscuro y limpio a tablas CRUD.
- [x] Usar clases Bootstrap de tabla cuando sea conveniente sin romper clases existentes.
- [x] Ajustar encabezados, filas, hover, empty states y scroll horizontal.
- [x] Convertir acciones de editar y eliminar a botones pequeños, legibles y con Bootstrap Icons.
- [x] Mantener comportamiento funcional relevante de tablas viejas: acciones visibles, paginación y contador cuando aplique.

## 7. Forms, Search, Pagination and Modals

- [x] Mejorar paneles de formulario, inputs, selects, textareas, checkbox groups y errores.
- [x] Mejorar `SearchBox` visualmente con estética dark y foco claro.
- [x] Mejorar paginación con botones compactos y estados claros.
- [x] Confirmar que creación y edición siguen usando los mismos campos y flujo.
- [x] Implementar o adaptar modales CRUD para crear, editar y confirmar eliminación.
- [x] Mantener mensajes de validación/resultado sin copiar textos heredados confusos ni datos reales.

## 8. Primary Create Actions

- [x] Revisar botones principales de creación en páginas CRUD.
- [x] Asegurar que sean visibles, consistentes y jerárquicamente claros.
- [x] Mantener textos y acciones existentes.

## 9. Practices Screen Verification

- [x] Verificar que la pantalla de prácticas conserva datos mockeados.
- [x] Verificar búsqueda si existe en React, paginación, contador, crear, editar y eliminar en prácticas.
- [x] Confirmar que los nombres importantes de campos coinciden con el uso operativo real observado.
- [x] Confirmar que la pantalla nueva conserva el comportamiento necesario del sistema viejo.

## 10. Functional Regression Review

- [x] Revisar que no se pierda funcionalidad usada en producción para Prácticas.
- [x] Revisar que los demás módulos CRUD mantengan campos, acciones y flujos principales documentados.
- [x] Confirmar que no se modificó la app vieja, archivos SQL, migraciones ni datos.
- [x] Confirmar que no se incorporaron datos reales en código ni documentación.

## 11. Final Verification

- [x] Ejecutar `npm run build`.
- [ ] Verificar que `npm run dev` arranca correctamente.
- [ ] Revisar login, dashboard y módulos CRUD en desktop.
- [ ] Revisar responsive en pantalla angosta.
- [x] Confirmar que no se agregaron librerías extra aparte de Bootstrap y Bootstrap Icons.
