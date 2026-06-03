import { useState } from 'react';

const emptyPrestacion = {
  dniPaciente: '',
  paciente: '',
  fecha: '',
  medico: '',
  radiologo: '',
  tipo: 'Guardia',
  practica: '',
  frente: true,
  perfil: false,
  izquierda: false,
  derecha: false,
  estado: 'Pendiente',
};

export default function PrestacionForm({ mode, selected, onSave, onCancel }) {
  const [form, setForm] = useState({ ...emptyPrestacion, ...selected });
  const title = mode === 'edit' ? 'Editar prestación' : 'Nueva prestación';

  const handleChange = (event) => {
    const { checked, name, type, value } = event.target;
    setForm((current) => ({ ...current, [name]: type === 'checkbox' ? checked : value }));
  };

  const handleSubmit = (event) => {
    event.preventDefault();
    onSave(form);
  };

  return (
    <div className="modal practice-modal show d-block" tabIndex="-1" role="dialog" aria-modal="true">
      <div className="modal-dialog modal-dialog-centered modal-lg">
        <form className="modal-content practice-modal__content" onSubmit={handleSubmit}>
          <div className="modal-header practice-modal__header">
            <h3 className="modal-title">
              <i className={mode === 'edit' ? 'bi bi-pencil-square' : 'bi bi-plus-circle'} aria-hidden="true" />
              {title}
            </h3>
            <button type="button" className="btn-close btn-close-white" aria-label="Cerrar" onClick={onCancel} />
          </div>
          <div className="modal-body practice-modal__body">
            <div className="form-grid">
              <label className="form-field">
                <span>DNI paciente</span>
                <input
                  className="form-control"
                  name="dniPaciente"
                  value={form.dniPaciente}
                  onChange={handleChange}
                  required
                />
              </label>
              <label className="form-field">
                <span>Paciente</span>
                <input
                  className="form-control"
                  name="paciente"
                  value={form.paciente}
                  onChange={handleChange}
                  required
                />
              </label>
              <label className="form-field">
                <span>Fecha</span>
                <input
                  className="form-control"
                  type="date"
                  name="fecha"
                  value={form.fecha}
                  onChange={handleChange}
                  required
                />
              </label>
              <label className="form-field">
                <span>Tipo</span>
                <select className="form-select" name="tipo" value={form.tipo} onChange={handleChange}>
                  <option>Guardia</option>
                  <option>Consultorio</option>
                  <option>Sala</option>
                  <option>C.Privado</option>
                </select>
              </label>
              <label className="form-field">
                <span>Médico solicitante</span>
                <input
                  className="form-control"
                  name="medico"
                  value={form.medico}
                  onChange={handleChange}
                  required
                />
              </label>
              <label className="form-field">
                <span>Radiólogo</span>
                <input
                  className="form-control"
                  name="radiologo"
                  value={form.radiologo}
                  onChange={handleChange}
                  required
                />
              </label>
              <label className="form-field">
                <span>Práctica</span>
                <input
                  className="form-control"
                  name="practica"
                  value={form.practica}
                  onChange={handleChange}
                  required
                />
              </label>
              <label className="form-field">
                <span>Estado</span>
                <select className="form-select" name="estado" value={form.estado} onChange={handleChange}>
                  <option>Pendiente</option>
                  <option>En estudio</option>
                  <option>Informada</option>
                </select>
              </label>
              <fieldset className="form-field form-field--full checkbox-group">
                <legend>Posiciones</legend>
                <label>
                  <input type="checkbox" name="frente" checked={form.frente} onChange={handleChange} />
                  Frente
                </label>
                <label>
                  <input type="checkbox" name="perfil" checked={form.perfil} onChange={handleChange} />
                  Perfil
                </label>
                <label>
                  <input
                    type="checkbox"
                    name="izquierda"
                    checked={form.izquierda}
                    onChange={handleChange}
                  />
                  Izquierda
                </label>
                <label>
                  <input type="checkbox" name="derecha" checked={form.derecha} onChange={handleChange} />
                  Derecha
                </label>
              </fieldset>
            </div>
          </div>
          <div className="modal-footer practice-modal__footer">
            <button type="button" className="button-secondary btn btn-sm" onClick={onCancel}>
              Cancelar
            </button>
            <button type="submit" className="button-primary btn btn-primary btn-sm">
              <i className="bi bi-check2-circle" aria-hidden="true" />
              Guardar
            </button>
          </div>
        </form>
      </div>
      <div className="modal-backdrop practice-modal__backdrop show" onClick={onCancel} />
    </div>
  );
}
