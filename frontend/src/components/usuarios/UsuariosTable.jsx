export default function UsuariosTable({ usuarios, onEdit, onDelete }) {
  return (
    <div className="table-panel table-responsive">
      <table className="data-table table table-dark table-hover mb-0">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Usuario</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          {usuarios.map((usuario) => (
            <tr key={usuario.id}>
              <td>{usuario.nombre}</td>
              <td>{usuario.correo}</td>
              <td>{usuario.usuario}</td>
              <td>{usuario.rol}</td>
              <td>
                <span className={`status status--${usuario.estado.toLowerCase()}`}>
                  {usuario.estado}
                </span>
              </td>
              <td className="table-actions">
                <button type="button" className="btn btn-sm table-button-edit" onClick={() => onEdit(usuario)}>
                  <i className="bi bi-pencil-square" aria-hidden="true" />
                  Editar
                </button>
                <button type="button" className="button-danger btn btn-sm" onClick={() => onDelete(usuario)}>
                  <i className="bi bi-trash3" aria-hidden="true" />
                  Eliminar
                </button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
      {usuarios.length === 0 ? <p className="empty-state">No hay registros para mostrar.</p> : null}
    </div>
  );
}
