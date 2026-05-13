import { useMemo, useState } from 'react';
import PageHeader from '../components/common/PageHeader.jsx';
import Pagination from '../components/common/Pagination.jsx';
import SearchBox from '../components/common/SearchBox.jsx';
import MedicoForm from '../components/medicos/MedicoForm.jsx';
import MedicosTable from '../components/medicos/MedicosTable.jsx';
import { mockMedicos } from '../data/mockMedicos.js';

const pageSize = 5;

function matchesSearch(record, search) {
  return Object.values(record).join(' ').toLowerCase().includes(search.toLowerCase());
}

export default function MedicosPage() {
  const [medicos, setMedicos] = useState(mockMedicos);
  const [editing, setEditing] = useState(null);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const filteredMedicos = useMemo(
    () => medicos.filter((medico) => matchesSearch(medico, search)),
    [medicos, search],
  );
  const visibleMedicos = filteredMedicos.slice((page - 1) * pageSize, page * pageSize);

  const handleSave = (medico, shouldPersist) => {
    setEditing(medico);
    if (!shouldPersist) return;

    if (medico.id) {
      setMedicos((current) => current.map((item) => (item.id === medico.id ? medico : item)));
    } else {
      setMedicos((current) => [...current, { ...medico, id: Date.now() }]);
    }

    setEditing(null);
  };

  const handleDelete = (id) => {
    if (window.confirm('¿Eliminar este médico?')) {
      setMedicos((current) => current.filter((medico) => medico.id !== id));
    }
  };

  return (
    <section className="page">
      <PageHeader
        title="Médicos"
        description="ABM simulado inspirado en la tabla MEDICOS."
        actionLabel="Nuevo médico"
        onAction={() => setEditing({})}
      />
      {editing ? <MedicoForm selected={editing} onSave={handleSave} onCancel={() => setEditing(null)} /> : null}
      <SearchBox value={search} onChange={(value) => { setSearch(value); setPage(1); }} placeholder="Buscar por apellido, matrícula o especialidad" />
      <MedicosTable medicos={visibleMedicos} onEdit={setEditing} onDelete={handleDelete} />
      <Pagination currentPage={page} totalRecords={filteredMedicos.length} pageSize={pageSize} onPageChange={setPage} />
    </section>
  );
}
