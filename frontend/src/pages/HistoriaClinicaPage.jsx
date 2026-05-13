import { useMemo, useState } from 'react';
import PageHeader from '../components/common/PageHeader.jsx';
import Pagination from '../components/common/Pagination.jsx';
import SearchBox from '../components/common/SearchBox.jsx';
import PacienteForm from '../components/pacientes/PacienteForm.jsx';
import PacientesTable from '../components/pacientes/PacientesTable.jsx';
import { mockPacientes } from '../data/mockPacientes.js';

const pageSize = 5;

function matchesSearch(record, search) {
  return Object.values(record).join(' ').toLowerCase().includes(search.toLowerCase());
}

export default function HistoriaClinicaPage() {
  const [pacientes, setPacientes] = useState(mockPacientes);
  const [editing, setEditing] = useState(null);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const filteredPacientes = useMemo(
    () => pacientes.filter((paciente) => matchesSearch(paciente, search)),
    [pacientes, search],
  );
  const visiblePacientes = filteredPacientes.slice((page - 1) * pageSize, page * pageSize);

  const handleSave = (paciente, shouldPersist) => {
    setEditing(paciente);
    if (!shouldPersist) return;

    if (paciente.id) {
      setPacientes((current) => current.map((item) => (item.id === paciente.id ? paciente : item)));
    } else {
      setPacientes((current) => [...current, { ...paciente, id: Date.now() }]);
    }

    setEditing(null);
  };

  const handleDelete = (id) => {
    if (window.confirm('¿Eliminar este paciente?')) {
      setPacientes((current) => current.filter((paciente) => paciente.id !== id));
    }
  };

  return (
    <section className="page">
      <PageHeader
        title="Historia Clínica / Pacientes"
        description="ABM simulado inspirado en la tabla HCBasica."
        actionLabel="Nuevo paciente"
        onAction={() => setEditing({})}
      />
      {editing ? <PacienteForm selected={editing} onSave={handleSave} onCancel={() => setEditing(null)} /> : null}
      <SearchBox value={search} onChange={(value) => { setSearch(value); setPage(1); }} placeholder="Buscar DNI, apellido o domicilio" />
      <PacientesTable pacientes={visiblePacientes} onEdit={setEditing} onDelete={handleDelete} />
      <Pagination currentPage={page} totalRecords={filteredPacientes.length} pageSize={pageSize} onPageChange={setPage} />
    </section>
  );
}
