import { useMemo, useState } from 'react';
import PageHeader from '../components/common/PageHeader.jsx';
import Pagination from '../components/common/Pagination.jsx';
import SearchBox from '../components/common/SearchBox.jsx';
import RadiologoForm from '../components/radiologos/RadiologoForm.jsx';
import RadiologosTable from '../components/radiologos/RadiologosTable.jsx';
import { mockRadiologos } from '../data/mockRadiologos.js';

const pageSize = 5;

function matchesSearch(record, search) {
  return Object.values(record).join(' ').toLowerCase().includes(search.toLowerCase());
}

export default function RadiologosPage() {
  const [radiologos, setRadiologos] = useState(mockRadiologos);
  const [editing, setEditing] = useState(null);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const filteredRadiologos = useMemo(
    () => radiologos.filter((radiologo) => matchesSearch(radiologo, search)),
    [radiologos, search],
  );
  const visibleRadiologos = filteredRadiologos.slice((page - 1) * pageSize, page * pageSize);

  const handleSave = (radiologo, shouldPersist) => {
    setEditing(radiologo);
    if (!shouldPersist) return;

    if (radiologo.id) {
      setRadiologos((current) => current.map((item) => (item.id === radiologo.id ? radiologo : item)));
    } else {
      setRadiologos((current) => [...current, { ...radiologo, id: Date.now() }]);
    }

    setEditing(null);
  };

  const handleDelete = (id) => {
    if (window.confirm('¿Eliminar este radiólogo?')) {
      setRadiologos((current) => current.filter((radiologo) => radiologo.id !== id));
    }
  };

  return (
    <section className="page">
      <PageHeader
        title="Radiólogos"
        description="ABM simulado inspirado en la tabla RADIOLOGOS."
        actionLabel="Nuevo radiólogo"
        onAction={() => setEditing({})}
      />
      {editing ? <RadiologoForm selected={editing} onSave={handleSave} onCancel={() => setEditing(null)} /> : null}
      <SearchBox value={search} onChange={(value) => { setSearch(value); setPage(1); }} placeholder="Buscar por apellido, nombre o matrícula" />
      <RadiologosTable radiologos={visibleRadiologos} onEdit={setEditing} onDelete={handleDelete} />
      <Pagination currentPage={page} totalRecords={filteredRadiologos.length} pageSize={pageSize} onPageChange={setPage} />
    </section>
  );
}
