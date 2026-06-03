export default function MedicosTable({ medicos, onEdit, onDelete }) {
  return (
    <div className="table-panel table-responsive">
      <table className="data-table table table-dark table-hover mb-0">
        <thead>
          <tr>
            <th>MP</th>
            <th>Apellido</th>
            <th>Nombre</th>
            <th>DNI</th>
            <th>Celular</th>
            <th>Especialidad</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          {medicos.map((medico) => (
            <tr key={medico.id}>
              <td>{medico.mp}</td>
              <td>{medico.apellido}</td>
              <td>{medico.nombre}</td>
              <td>{medico.dni}</td>
              <td>{medico.celular}</td>
              <td>{medico.especialidad}</td>
              <td className="table-actions">
                <button type="button" className="btn btn-sm table-button-edit" onClick={() => onEdit(medico)}>
                  <i className="bi bi-pencil-square" aria-hidden="true" />
                  Editar
                </button>
                <button type="button" className="button-danger btn btn-sm" onClick={() => onDelete(medico)}>
                  <i className="bi bi-trash3" aria-hidden="true" />
                  Eliminar
                </button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
      {medicos.length === 0 ? <p className="empty-state">No hay registros para mostrar.</p> : null}
    </div>
  );
}
