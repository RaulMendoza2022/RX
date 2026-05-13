export default function RadiologosTable({ radiologos, onEdit, onDelete }) {
  return (
    <div className="table-panel table-responsive">
      <table className="data-table table table-dark table-hover mb-0">
        <thead>
          <tr>
            <th>MP</th>
            <th>Apellido</th>
            <th>Nombre</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          {radiologos.map((radiologo) => (
            <tr key={radiologo.id}>
              <td>{radiologo.mp}</td>
              <td>{radiologo.apellido}</td>
              <td>{radiologo.nombre}</td>
              <td className="table-actions">
                <button type="button" className="btn btn-sm table-button-edit" onClick={() => onEdit(radiologo)}>
                  Editar
                </button>
                <button type="button" className="button-danger btn btn-sm" onClick={() => onDelete(radiologo.id)}>
                  Eliminar
                </button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
      {radiologos.length === 0 ? <p className="empty-state">No hay registros para mostrar.</p> : null}
    </div>
  );
}
