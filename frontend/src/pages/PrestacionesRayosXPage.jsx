import { useMemo, useState } from 'react';
import PageHeader from '../components/common/PageHeader.jsx';
import Pagination from '../components/common/Pagination.jsx';
import SearchBox from '../components/common/SearchBox.jsx';
import PrestacionForm from '../components/prestaciones/PrestacionForm.jsx';
import PrestacionesTable from '../components/prestaciones/PrestacionesTable.jsx';
import { mockPrestaciones } from '../data/mockPrestaciones.js';

const pageSize = 5;

function matchesSearch(record, search) {
  return Object.values(record).join(' ').toLowerCase().includes(search.toLowerCase());
}

export default function PrestacionesRayosXPage() {
  const [prestaciones, setPrestaciones] = useState(mockPrestaciones);
  const [editing, setEditing] = useState(null);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const filteredPrestaciones = useMemo(
    () => prestaciones.filter((prestacion) => matchesSearch(prestacion, search)),
    [prestaciones, search],
  );
  const visiblePrestaciones = filteredPrestaciones.slice((page - 1) * pageSize, page * pageSize);

  const handleSave = (prestacion, shouldPersist) => {
    setEditing(prestacion);
    if (!shouldPersist) return;

    if (prestacion.id) {
      setPrestaciones((current) => current.map((item) => (item.id === prestacion.id ? prestacion : item)));
    } else {
      setPrestaciones((current) => [...current, { ...prestacion, id: Date.now() }]);
    }

    setEditing(null);
  };

  const handleDelete = (id) => {
    if (window.confirm('¿Eliminar esta prestación?')) {
      setPrestaciones((current) => current.filter((prestacion) => prestacion.id !== id));
    }
  };

  return (
    <section className="page">
      <PageHeader
        title="Prestaciones Rayos X"
        description="ABM simulado inspirado en VENTAS y DETALLE del sistema RX."
        actionLabel="Nueva prestación"
        onAction={() => setEditing({})}
      />
      {editing ? <PrestacionForm selected={editing} onSave={handleSave} onCancel={() => setEditing(null)} /> : null}
      <SearchBox value={search} onChange={(value) => { setSearch(value); setPage(1); }} placeholder="Buscar paciente, práctica, médico o estado" />
      <PrestacionesTable prestaciones={visiblePrestaciones} onEdit={setEditing} onDelete={handleDelete} />
      <Pagination currentPage={page} totalRecords={filteredPrestaciones.length} pageSize={pageSize} onPageChange={setPage} />
    </section>
  );
}
