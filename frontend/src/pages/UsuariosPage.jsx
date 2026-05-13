import { useMemo, useState } from 'react';
import PageHeader from '../components/common/PageHeader.jsx';
import Pagination from '../components/common/Pagination.jsx';
import SearchBox from '../components/common/SearchBox.jsx';
import UsuarioForm from '../components/usuarios/UsuarioForm.jsx';
import UsuariosTable from '../components/usuarios/UsuariosTable.jsx';
import { mockUsuarios } from '../data/mockUsuarios.js';

const pageSize = 5;

function matchesSearch(record, search) {
  return Object.values(record).join(' ').toLowerCase().includes(search.toLowerCase());
}

export default function UsuariosPage() {
  const [usuarios, setUsuarios] = useState(mockUsuarios);
  const [editing, setEditing] = useState(null);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const filteredUsuarios = useMemo(
    () => usuarios.filter((usuario) => matchesSearch(usuario, search)),
    [usuarios, search],
  );
  const visibleUsuarios = filteredUsuarios.slice((page - 1) * pageSize, page * pageSize);

  const handleSave = (usuario, shouldPersist) => {
    setEditing(usuario);

    if (!shouldPersist) {
      return;
    }

    if (usuario.id) {
      setUsuarios((current) => current.map((item) => (item.id === usuario.id ? usuario : item)));
    } else {
      setUsuarios((current) => [...current, { ...usuario, id: Date.now() }]);
    }

    setEditing(null);
  };

  const handleDelete = (id) => {
    if (window.confirm('¿Eliminar este usuario?')) {
      setUsuarios((current) => current.filter((usuario) => usuario.id !== id));
    }
  };

  return (
    <section className="page">
      <PageHeader
        title="Gestión de usuarios"
        description="ABM simulado inspirado en la tabla usuario del sistema actual."
        actionLabel="Nuevo usuario"
        onAction={() => setEditing({})}
      />
      {editing ? <UsuarioForm selected={editing} onSave={handleSave} onCancel={() => setEditing(null)} /> : null}
      <SearchBox value={search} onChange={(value) => { setSearch(value); setPage(1); }} placeholder="Buscar usuario, nombre o rol" />
      <UsuariosTable usuarios={visibleUsuarios} onEdit={setEditing} onDelete={handleDelete} />
      <Pagination currentPage={page} totalRecords={filteredUsuarios.length} pageSize={pageSize} onPageChange={setPage} />
    </section>
  );
}
