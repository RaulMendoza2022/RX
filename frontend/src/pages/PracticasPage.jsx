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
  const [modalState, setModalState] = useState({ type: null, practica: null });
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const filteredPracticas = useMemo(
    () => [...practicas]
      .sort((first, second) => second.id - first.id)
      .filter((practica) => matchesSearch(practica, search)),
    [practicas, search],
  );
  const visiblePracticas = filteredPracticas.slice((page - 1) * pageSize, page * pageSize);

  const closeModal = () => {
    setModalState({ type: null, practica: null });
  };

  const handleSave = (practica) => {
    if (practica.id) {
      setPracticas((current) => current.map((item) => (item.id === practica.id ? practica : item)));
    } else {
      setPracticas((current) => [{ ...practica, id: Date.now() }, ...current]);
      setPage(1);
    }

    closeModal();
  };

  const confirmDelete = () => {
    setPracticas((current) => current.filter((practica) => practica.id !== modalState.practica?.id));
    closeModal();
  };

  return (
    <section className="page">
      <PageHeader
        title="Prácticas"
        description="ABM simulado inspirado en la tabla PRACTICAS: ID y DESCRIPCION."
        actionLabel="Nueva práctica"
        onAction={() => setModalState({ type: 'create', practica: {} })}
      />
      <SearchBox value={search} onChange={(value) => { setSearch(value); setPage(1); }} placeholder="Buscar práctica o región" />
      <PracticasTable
        practicas={visiblePracticas}
        onEdit={(practica) => setModalState({ type: 'edit', practica })}
        onDelete={(practica) => setModalState({ type: 'delete', practica })}
      />
      <Pagination currentPage={page} totalRecords={filteredPracticas.length} pageSize={pageSize} onPageChange={setPage} />

      {modalState.type === 'create' || modalState.type === 'edit' ? (
        <PracticaForm
          mode={modalState.type}
          selected={modalState.practica}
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
                <p>¿Eliminar la práctica seleccionada?</p>
                <strong>{modalState.practica?.descripcion}</strong>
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
