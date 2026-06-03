import { useState } from 'react';

const emptyPractica = {
  descripcion: '',
  region: '',
  estado: 'Activa',
};

export default function PracticaForm({ mode, selected, onSave, onCancel }) {
  const [form, setForm] = useState({ ...emptyPractica, ...selected });
  const title = mode === 'edit' ? 'Editar práctica' : 'Nueva práctica';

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
                <span>Descripción</span>
                <input
                  className="form-control"
                  name="descripcion"
                  value={form.descripcion}
                  onChange={handleChange}
                  required
                />
              </label>
              <label className="form-field">
                <span>Región</span>
                <input
                  className="form-control"
                  name="region"
                  value={form.region}
                  onChange={handleChange}
                  required
                />
              </label>
              <label className="form-field">
                <span>Estado</span>
                <select className="form-select" name="estado" value={form.estado} onChange={handleChange}>
                  <option>Activa</option>
                  <option>Inactiva</option>
                </select>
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
