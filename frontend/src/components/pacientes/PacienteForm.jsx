const emptyPaciente = {
  dni: '',
  apellido: '',
  nombre: '',
  fechaNacimiento: '',
  sexo: 'F',
  domicilio: '',
  estadoCivil: '',
  profesion: '',
};

export default function PacienteForm({ selected, onSave, onCancel }) {
  const form = { ...emptyPaciente, ...selected };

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
          <span>DNI</span>
          <input name="dni" value={form.dni} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Fecha de nacimiento</span>
          <input
            type="date"
            name="fechaNacimiento"
            value={form.fechaNacimiento}
            onChange={handleChange}
            required
          />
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
          <span>Sexo</span>
          <select name="sexo" value={form.sexo} onChange={handleChange}>
            <option>F</option>
            <option>M</option>
            <option>X</option>
          </select>
        </label>
        <label className="form-field">
          <span>Estado civil</span>
          <input name="estadoCivil" value={form.estadoCivil} onChange={handleChange} />
        </label>
        <label className="form-field">
          <span>Profesión</span>
          <input name="profesion" value={form.profesion} onChange={handleChange} />
        </label>
        <label className="form-field form-field--full">
          <span>Domicilio</span>
          <input name="domicilio" value={form.domicilio} onChange={handleChange} required />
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
