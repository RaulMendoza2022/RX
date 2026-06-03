export default function PrestacionesTable({ prestaciones, onEdit, onDelete }) {
  return (
    <div className="table-panel table-responsive">
      <table className="data-table table table-dark table-hover mb-0">
        <thead>
          <tr>
            <th>Fecha</th>
            <th>DNI</th>
            <th>Paciente</th>
            <th>Práctica</th>
            <th>Médico</th>
            <th>Radiólogo</th>
            <th>Tipo</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          {prestaciones.map((prestacion) => (
            <tr key={prestacion.id}>
              <td>{prestacion.fecha}</td>
              <td>{prestacion.dniPaciente}</td>
              <td>{prestacion.paciente}</td>
              <td>{prestacion.practica}</td>
              <td>{prestacion.medico}</td>
              <td>{prestacion.radiologo}</td>
              <td>{prestacion.tipo}</td>
              <td>
                <span className="status">
                  {prestacion.estado}
                </span>
              </td>
              <td className="table-actions">
                <button type="button" className="btn btn-sm table-button-edit" onClick={() => onEdit(prestacion)}>
                  <i className="bi bi-pencil-square" aria-hidden="true" />
                  Editar
                </button>
                <button
                  type="button"
                  className="button-danger btn btn-sm"
                  onClick={() => onDelete(prestacion)}
                >
                  <i className="bi bi-trash3" aria-hidden="true" />
                  Eliminar
                </button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
      {prestaciones.length === 0 ? <p className="empty-state">No hay registros para mostrar.</p> : null}
    </div>
  );
}
