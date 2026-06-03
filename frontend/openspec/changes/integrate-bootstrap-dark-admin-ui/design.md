# Design

## Approach

Integrar Bootstrap como base visual utilitaria y mantener una capa CSS propia para la identidad del sistema RX. Bootstrap debe ayudar con consistencia de botones, formularios, tablas, grillas y spacing, pero la estética final debe estar controlada por los estilos del proyecto.

La implementación posterior debe evitar reescribir la app. Se deben hacer ajustes pequeños y didácticos sobre los componentes existentes.

Antes de tocar React, se debe revisar la aplicación vieja ubicada en `../` como referencia funcional. El resultado debe ser un relevamiento breve de módulos, campos, acciones, validaciones y flujos principales, sin copiar datos reales ni código heredado.

## Functional Reference

La app vieja es referencia de comportamiento, no de arquitectura ni estilo de código.

Decisiones:

- Usar `../ESTADISTICA/` y sus subcarpetas por módulo como fuente principal para entender producción.
- Priorizar los módulos Prácticas, Prestaciones, Médicos, Pacientes/H. Clínica, Radiólogos, Usuarios, Reportes y Dashboard.
- Capturar nombres de campos operativos importantes tal como se usan en pantalla y formularios.
- Identificar alta, edición, eliminación, confirmaciones, mensajes, permisos, búsqueda y paginación antes de implementar.
- No copiar código PHP, HTML, JavaScript, SQL ni estilos heredados.
- No abrir, copiar ni documentar datos reales de pacientes; sólo describir nombres de campos y comportamiento.
- Si la app vieja tiene inconsistencias, conservar la intención funcional y corregir la experiencia en React con una UI moderna.

Relevamiento funcional inicial observado:

- Prácticas: tabla de `PRACTICAS` ordenada descendente por `ID_PRACTICA`, 10 registros por página, columnas `ID` y `PRACTICA`/`DESCRIPCION`, alta por modal con campo `DESCRIPCION`, eliminación por modal de confirmación, mensajes de éxito/error y recarga AJAX de la tabla.
- Prestaciones: flujo diario de registrar trámite RX con `DNI`, `FECHA`, paciente resuelto por búsqueda, `MEDICO`, `RADIOLOGO` y `ORIGEN` (`Consultorio`, `Sala`, `Guardia`, `C.Privado`); listado paginado con detalle, edición y eliminación.
- Médicos: alta/listado con `MP`, `DNI`, `APELLIDO`, `NOMBRE`, `CELULAR` y `ESPECIALIDAD`; listado paginado y acciones editar/eliminar.
- Radiólogos: alta/listado con `MP`, `APELLIDO` y `NOMBRE`; listado paginado y acciones editar/eliminar.
- Pacientes/H. Clínica: listado desde `HCBasica` con identificador, `DNI`, `Apellido` y `Nombre`; la pantalla vieja tiene mezcla con campos genéricos de cliente, por lo que React debe conservar el uso operativo de paciente/H. Clínica y no la nomenclatura confusa.
- Usuarios: alta con `Nombre`, `Correo`, `Usuario`, `Contraseña`, validación de campos obligatorios y correo duplicado; listado con estado activo/inactivo, acción de rol/permisos, editar y baja lógica de usuario.
- Reportes: filtros por fecha desde/hasta y generación/consulta de reporte; abre detalle en ventana secundaria.
- Dashboard: tarjetas de resumen para Usuarios, HCBasica/Pacientes, Prestaciones y Prácticas, más gráficos heredados.

## Visual System

La dirección visual será un panel administrativo oscuro:

- Fondo principal en tonos slate/near-black.
- Superficies de contenido en gris oscuro con bordes suaves.
- Sidebar fijo oscuro con estado activo visible.
- Header superior oscuro con separación clara del contenido.
- Acento principal teal/cyan institucional para botones primarios, foco y navegación activa.
- Colores de peligro y estado con contraste suficiente.
- Bordes de 8px o similares, consistentes con la app actual.

## Bootstrap Integration

Bootstrap debe instalarse solo si no está presente.

Import recomendado:

- `bootstrap/dist/css/bootstrap.min.css` en `src/main.jsx`.
- `bootstrap-icons/font/bootstrap-icons.css` en `src/main.jsx`.
- CSS propios después de Bootstrap para permitir overrides controlados.

No se deben agregar dependencias como React Bootstrap, Sass ni librerías extra fuera de Bootstrap y Bootstrap Icons.

## Layout

El shell autenticado debe conservar `AppLayout`, `Sidebar` y `Navbar`.

Decisiones:

- Sidebar lateral izquierdo fijo en desktop.
- Header superior oscuro dentro del área principal.
- Contenido principal con padding consistente y ancho flexible.
- En mobile, el sidebar debe adaptarse sin tapar el contenido ni romper navegación.
- La marca hospitalaria debe estar presente sin aspecto de landing page.

## Tables

Las tablas CRUD deben verse oscuras, limpias y legibles.

Decisiones:

- Usar clases compatibles con Bootstrap cuando aporte claridad, como `table`, `table-dark`, `table-hover`, `table-responsive`, `btn`, `btn-sm`.
- Mantener o adaptar clases propias existentes para no romper todos los componentes.
- Encabezados con contraste claro.
- Filas con hover sutil.
- Acciones compactas: editar y eliminar como botones pequeños.
- Iconos de acción con Bootstrap Icons, tooltip o texto accesible cuando el icono no sea autoexplicativo.
- Preservar scroll horizontal para tablas con muchas columnas.
- Conservar el patrón funcional observado de tablas paginadas con contador de registros cuando aplique, especialmente en Prácticas.

## Buttons

El botón principal de creación debe tener alta visibilidad y consistencia en todas las páginas CRUD.

Decisiones:

- Botón primario con acento teal/cyan.
- Botones de editar y eliminar pequeños.
- Acciones secundarias con estilos sobrios.
- Estados hover, disabled y focus claros.

## Forms

Los formularios deben mejorar visualmente sin cambiar datos ni lógica.

Decisiones:

- Paneles oscuros con bordes suaves.
- Inputs y selects oscuros o neutral-dark, legibles.
- Labels claros y compactos.
- Estados focus visibles.
- Mensajes de error con contraste adecuado.
- Acciones alineadas y consistentes.
- Altas, ediciones y eliminaciones CRUD deben usar modales Bootstrap en la nueva UI cuando el flujo viejo ya opera con modal o confirmación.
- Prácticas debe empezar como piloto: modal de alta con `DESCRIPCION`, modal de confirmación de eliminación y edición modal si la pantalla nueva ofrece editar.
- Los mensajes de éxito/error deben conservar la intención funcional sin copiar textos heredados si son confusos.

## Dashboard

El dashboard debe funcionar como primera pantalla administrativa oscura.

Decisiones:

- Tarjetas de resumen oscuras con acentos por módulo.
- Números destacados, iconos sobrios y separación clara.
- Grilla responsive sin solapamientos.

## Daily Flows

Los flujos de mayor uso deben quedar visibles y rápidos:

- Registrar una prestación RX desde DNI, fecha, médico, origen y radiólogo.
- Consultar y mantener Prácticas.
- Consultar y mantener Médicos y Radiólogos para alimentar selects operativos.
- Consultar pacientes/H. Clínica por los identificadores usados en producción.
- Revisar reportes por rango de fechas.
- Administrar usuarios, roles/permisos y estado activo/inactivo cuando esa funcionalidad exista en React.

## Teaching Constraint

El código debe quedar entendible para estudiantes:

- Preferir clases CSS descriptivas y cambios pequeños.
- Evitar abstracciones nuevas innecesarias.
- Evitar patrones avanzados que oculten la relación entre JSX, clases Bootstrap y CSS.
- Mantener comentarios solo si aclaran una decisión visual no obvia.

## Validation Plan

- Ejecutar `npm run dev` para verificar arranque.
- Ejecutar `npm run build`.
- Probar visualmente login, dashboard y módulos CRUD.
- Verificar especialmente la pantalla de Prácticas contra el relevamiento funcional viejo.
- Confirmar que no se expone ni se incorpora información sensible o datos reales.
- Revisar desktop y mobile.
