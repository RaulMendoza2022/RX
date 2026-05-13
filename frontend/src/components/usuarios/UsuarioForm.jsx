const initialForm = {
  nombre: '',
  correo: '',
  usuario: '',
  rol: 'Operador',
  estado: 'Activo',
};

export default function UsuarioForm({ selected, onSave, onCancel }) {
  const form = { ...initialForm, ...selected };

  const handleChange = (event) => {
    const { name, value } = event.target;
    onSave({ ...form, [name]: value }, false);
  };

  const handleSubmit = (event) => {
    event.preventDefault();
    onSave(form, true);
  };

  return (
    <form className="form-panel" onSubmit={handleSubmit}>
      <div className="form-grid">
        <label className="form-field">
          <span>Nombre</span>
          <input name="nombre" value={form.nombre} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Correo</span>
          <input type="email" name="correo" value={form.correo} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Usuario</span>
          <input name="usuario" value={form.usuario} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Rol</span>
          <select name="rol" value={form.rol} onChange={handleChange}>
            <option>Administrador</option>
            <option>Operador</option>
            <option>Consulta</option>
          </select>
        </label>
        <label className="form-field">
          <span>Estado</span>
          <select name="estado" value={form.estado} onChange={handleChange}>
            <option>Activo</option>
            <option>Inactivo</option>
          </select>
        </label>
      </div>
      <div className="form-actions">
        <button type="button" className="button-secondary" onClick={onCancel}>
          Cancelar
        </button>
        <button type="submit" className="button-primary">
          Guardar
        </button>
      </div>
    </form>
  );
}
