import { useState } from 'react';

const initialForm = {
  nombre: '',
  correo: '',
  usuario: '',
  rol: 'Operador',
  estado: 'Activo',
};

export default function UsuarioForm({ mode, selected, onSave, onCancel }) {
  const [form, setForm] = useState({ ...initialForm, ...selected });
  const title = mode === 'edit' ? 'Editar usuario' : 'Nuevo usuario';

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
                <span>Nombre</span>
                <input className="form-control" name="nombre" value={form.nombre} onChange={handleChange} required />
              </label>
              <label className="form-field">
                <span>Correo</span>
                <input
                  className="form-control"
                  type="email"
                  name="correo"
                  value={form.correo}
                  onChange={handleChange}
                  required
                />
              </label>
              <label className="form-field">
                <span>Usuario</span>
                <input className="form-control" name="usuario" value={form.usuario} onChange={handleChange} required />
              </label>
              <label className="form-field">
                <span>Rol</span>
                <select className="form-select" name="rol" value={form.rol} onChange={handleChange}>
                  <option>Administrador</option>
                  <option>Operador</option>
                  <option>Consulta</option>
                </select>
              </label>
              <label className="form-field">
                <span>Estado</span>
                <select className="form-select" name="estado" value={form.estado} onChange={handleChange}>
                  <option>Activo</option>
                  <option>Inactivo</option>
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
