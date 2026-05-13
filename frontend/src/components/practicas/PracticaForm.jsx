const emptyPractica = {
  descripcion: '',
  region: '',
  estado: 'Activa',
};

export default function PracticaForm({ selected, onSave, onCancel }) {
  const form = { ...emptyPractica, ...selected };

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
          <span>Descripción</span>
          <input name="descripcion" value={form.descripcion} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Región</span>
          <input name="region" value={form.region} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Estado</span>
          <select name="estado" value={form.estado} onChange={handleChange}>
            <option>Activa</option>
            <option>Inactiva</option>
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
