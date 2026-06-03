export default function PracticasTable({ practicas, onEdit, onDelete }) {
  return (
    <div className="table-panel table-responsive">
      <table className="data-table table table-dark table-hover mb-0">
        <thead>
          <tr>
            <th>ID</th>
            <th>Descripción</th>
            <th>Región</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          {practicas.map((practica) => (
            <tr key={practica.id}>
              <td className="practice-table__id">{practica.id}</td>
              <td>{practica.descripcion}</td>
              <td>{practica.region}</td>
              <td>
                <span className={`status status--${practica.estado.toLowerCase()}`}>
                  {practica.estado}
                </span>
              </td>
              <td className="table-actions">
                <button type="button" className="btn btn-sm table-button-edit" onClick={() => onEdit(practica)}>
                  <i className="bi bi-pencil-square" aria-hidden="true" />
                  Editar
                </button>
                <button type="button" className="button-danger btn btn-sm" onClick={() => onDelete(practica)}>
                  <i className="bi bi-trash3" aria-hidden="true" />
                  Eliminar
                </button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
      {practicas.length === 0 ? <p className="empty-state">No hay registros para mostrar.</p> : null}
    </div>
  );
}
