import { useMemo, useState } from 'react';
import PageHeader from '../components/common/PageHeader.jsx';
import Pagination from '../components/common/Pagination.jsx';
import SearchBox from '../components/common/SearchBox.jsx';
import PracticaForm from '../components/practicas/PracticaForm.jsx';
import PracticasTable from '../components/practicas/PracticasTable.jsx';
import { mockPracticas } from '../data/mockPracticas.js';

const pageSize = 5;

function matchesSearch(record, search) {
  return Object.values(record).join(' ').toLowerCase().includes(search.toLowerCase());
}

export default function PracticasPage() {
  const [practicas, setPracticas] = useState(mockPracticas);
  const [editing, setEditing] = useState(null);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const filteredPracticas = useMemo(
    () => practicas.filter((practica) => matchesSearch(practica, search)),
    [practicas, search],
  );
  const visiblePracticas = filteredPracticas.slice((page - 1) * pageSize, page * pageSize);

  const handleSave = (practica, shouldPersist) => {
    setEditing(practica);
    if (!shouldPersist) return;

    if (practica.id) {
      setPracticas((current) => current.map((item) => (item.id === practica.id ? practica : item)));
    } else {
      setPracticas((current) => [...current, { ...practica, id: Date.now() }]);
    }

    setEditing(null);
  };

  const handleDelete = (id) => {
    if (window.confirm('¿Eliminar esta práctica?')) {
      setPracticas((current) => current.filter((practica) => practica.id !== id));
    }
  };

  return (
    <section className="page">
      <PageHeader
        title="Prácticas"
        description="ABM simulado inspirado en la tabla PRACTICAS."
        actionLabel="Nueva práctica"
        onAction={() => setEditing({})}
      />
      {editing ? <PracticaForm selected={editing} onSave={handleSave} onCancel={() => setEditing(null)} /> : null}
      <SearchBox value={search} onChange={(value) => { setSearch(value); setPage(1); }} placeholder="Buscar práctica o región" />
      <PracticasTable practicas={visiblePracticas} onEdit={setEditing} onDelete={handleDelete} />
      <Pagination currentPage={page} totalRecords={filteredPracticas.length} pageSize={pageSize} onPageChange={setPage} />
    </section>
  );
}
