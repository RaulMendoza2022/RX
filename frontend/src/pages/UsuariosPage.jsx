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
  const [modalState, setModalState] = useState({ type: null, usuario: null });
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const filteredUsuarios = useMemo(
    () => usuarios.filter((usuario) => matchesSearch(usuario, search)),
    [usuarios, search],
  );
  const visibleUsuarios = filteredUsuarios.slice((page - 1) * pageSize, page * pageSize);

  const closeModal = () => {
    setModalState({ type: null, usuario: null });
  };

  const handleSave = (usuario) => {
    if (usuario.id) {
      setUsuarios((current) => current.map((item) => (item.id === usuario.id ? usuario : item)));
    } else {
      setUsuarios((current) => [...current, { ...usuario, id: Date.now() }]);
    }

    closeModal();
  };

  const confirmDelete = () => {
    setUsuarios((current) => current.filter((usuario) => usuario.id !== modalState.usuario?.id));
    closeModal();
  };

  return (
    <section className="page">
      <PageHeader
        title="Gestión de usuarios"
        description="ABM simulado inspirado en la tabla usuario del sistema actual."
        actionLabel="Nuevo usuario"
        onAction={() => setModalState({ type: 'create', usuario: {} })}
      />
      <SearchBox value={search} onChange={(value) => { setSearch(value); setPage(1); }} placeholder="Buscar usuario, nombre o rol" />
      <UsuariosTable
        usuarios={visibleUsuarios}
        onEdit={(usuario) => setModalState({ type: 'edit', usuario })}
        onDelete={(usuario) => setModalState({ type: 'delete', usuario })}
      />
      <Pagination currentPage={page} totalRecords={filteredUsuarios.length} pageSize={pageSize} onPageChange={setPage} />

      {modalState.type === 'create' || modalState.type === 'edit' ? (
        <UsuarioForm
          mode={modalState.type}
          selected={modalState.usuario}
          onSave={handleSave}
          onCancel={closeModal}
        />
      ) : null}

      {modalState.type === 'delete' ? (
        <div className="modal practice-modal show d-block" tabIndex="-1" role="dialog" aria-modal="true">
          <div className="modal-dialog modal-dialog-centered">
            <div className="modal-content practice-modal__content">
              <div className="modal-header practice-modal__header">
                <h3 className="modal-title">
                  <i className="bi bi-exclamation-triangle" aria-hidden="true" />
                  Confirmar eliminación
                </h3>
                <button type="button" className="btn-close btn-close-white" aria-label="Cerrar" onClick={closeModal} />
              </div>
              <div className="modal-body practice-modal__body">
                <p>¿Eliminar el usuario seleccionado?</p>
                <strong>{modalState.usuario?.usuario}</strong>
              </div>
              <div className="modal-footer practice-modal__footer">
                <button type="button" className="button-secondary btn btn-sm" onClick={closeModal}>
                  Cancelar
                </button>
                <button type="button" className="button-danger btn btn-sm" onClick={confirmDelete}>
                  <i className="bi bi-trash3" aria-hidden="true" />
                  Eliminar
                </button>
              </div>
            </div>
          </div>
          <div className="modal-backdrop practice-modal__backdrop show" onClick={closeModal} />
        </div>
      ) : null}
    </section>
  );
}
