const emptyRadiologo = {
  mp: '',
  apellido: '',
  nombre: '',
};

export default function RadiologoForm({ selected, onSave, onCancel }) {
  const form = { ...emptyRadiologo, ...selected };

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
          <span>Matrícula</span>
          <input name="mp" value={form.mp} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Apellido</span>
          <input name="apellido" value={form.apellido} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Nombre</span>
          <input name="nombre" value={form.nombre} onChange={handleChange} required />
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
