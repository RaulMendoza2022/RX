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

export default function PrestacionForm({ selected, onSave, onCancel }) {
  const form = { ...emptyPrestacion, ...selected };

  const handleChange = (event) => {
    const { checked, name, type, value } = event.target;
    onSave({ ...form, [name]: type === 'checkbox' ? checked : value }, false);
  };

  const handleSubmit = (event) => {
    event.preventDefault();
    onSave(form, true);
  };

  return (
    <form className="form-panel" onSubmit={handleSubmit}>
      <div className="form-grid">
        <label className="form-field">
          <span>DNI paciente</span>
          <input name="dniPaciente" value={form.dniPaciente} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Paciente</span>
          <input name="paciente" value={form.paciente} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Fecha</span>
          <input type="date" name="fecha" value={form.fecha} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Tipo</span>
          <select name="tipo" value={form.tipo} onChange={handleChange}>
            <option>Guardia</option>
            <option>Consultorio</option>
            <option>Sala</option>
            <option>C.Privado</option>
          </select>
        </label>
        <label className="form-field">
          <span>Médico solicitante</span>
          <input name="medico" value={form.medico} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Radiólogo</span>
          <input name="radiologo" value={form.radiologo} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Práctica</span>
          <input name="practica" value={form.practica} onChange={handleChange} required />
        </label>
        <label className="form-field">
          <span>Estado</span>
          <select name="estado" value={form.estado} onChange={handleChange}>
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
