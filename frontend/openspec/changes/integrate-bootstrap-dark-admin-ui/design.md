# Design

## Approach

Integrar Bootstrap como base visual utilitaria y mantener una capa CSS propia para la identidad del sistema RX. Bootstrap debe ayudar con consistencia de botones, formularios, tablas, grillas y spacing, pero la estética final debe estar controlada por los estilos del proyecto.

La implementación posterior debe evitar reescribir la app. Se deben hacer ajustes pequeños y didácticos sobre los componentes existentes.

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
- CSS propios después de Bootstrap para permitir overrides controlados.

No se deben agregar dependencias como Bootstrap Icons, React Bootstrap, Sass ni librerías extra.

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
- Preservar scroll horizontal para tablas con muchas columnas.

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

## Dashboard

El dashboard debe funcionar como primera pantalla administrativa oscura.

Decisiones:

- Tarjetas de resumen oscuras con acentos por módulo.
- Números destacados, iconos sobrios y separación clara.
- Grilla responsive sin solapamientos.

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
- Verificar especialmente la pantalla de prácticas.
- Revisar desktop y mobile.
