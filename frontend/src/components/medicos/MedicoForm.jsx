import { useState } from 'react';

const emptyMedico = {
  mp: '',
  apellido: '',
  nombre: '',
  dni: '',
  celular: '',
  especialidad: '',
};

export default function MedicoForm({ mode, selected, onSave, onCancel }) {
  const [form, setForm] = useState({ ...emptyMedico, ...selected });
  const title = mode === 'edit' ? 'Editar médico' : 'Nuevo médico';

  const handleChange = (event) => {
    const { name, value } = event.target;
    setForm((current) => ({ ...current, [name]: value }));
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
                <span>Matrícula profesional</span>
                <input className="form-control" name="mp" value={form.mp} onChange={handleChange} required />
              </label>
              <label className="form-field">
                <span>DNI</span>
                <input className="form-control" name="dni" value={form.dni} onChange={handleChange} />
              </label>
              <label className="form-field">
                <span>Apellido</span>
                <input className="form-control" name="apellido" value={form.apellido} onChange={handleChange} required />
              </label>
              <label className="form-field">
                <span>Nombre</span>
                <input className="form-control" name="nombre" value={form.nombre} onChange={handleChange} required />
              </label>
              <label className="form-field">
                <span>Celular</span>
                <input className="form-control" name="celular" value={form.celular} onChange={handleChange} />
              </label>
              <label className="form-field">
                <span>Especialidad</span>
                <input className="form-control" name="especialidad" value={form.especialidad} onChange={handleChange} />
              </label>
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
