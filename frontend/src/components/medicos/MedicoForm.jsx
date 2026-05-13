const emptyMedico = {
  mp: '',
  apellido: '',
  nombre: '',
  dni: '',
  celular: '',
  especialidad: '',
};

export default function MedicoForm({ selected, onSave, onCancel }) {
  const form = { ...emptyMedico, ...selected };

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
          <span>Matrícula profesional</span>
          <input name="mp" value={form.mp} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>DNI</span>
          <input name="dni" value={form.dni} onChange={handleChange} />
        </label>
        <label className="form-field">
          <span>Apellido</span>
          <input name="apellido" value={form.apellido} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Nombre</span>
          <input name="nombre" value={form.nombre} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Celular</span>
          <input name="celular" value={form.celular} onChange={handleChange} />
        </label>
        <label className="form-field">
          <span>Especialidad</span>
          <input name="especialidad" value={form.especialidad} onChange={handleChange} />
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
