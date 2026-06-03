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
  const [modalState, setModalState] = useState({ type: null, prestacion: null });
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const filteredPrestaciones = useMemo(
    () => prestaciones.filter((prestacion) => matchesSearch(prestacion, search)),
    [prestaciones, search],
  );
  const visiblePrestaciones = filteredPrestaciones.slice((page - 1) * pageSize, page * pageSize);

  const closeModal = () => {
    setModalState({ type: null, prestacion: null });
  };

  const handleSave = (prestacion) => {
    if (prestacion.id) {
      setPrestaciones((current) => current.map((item) => (item.id === prestacion.id ? prestacion : item)));
    } else {
      setPrestaciones((current) => [...current, { ...prestacion, id: Date.now() }]);
    }

    closeModal();
  };

  const confirmDelete = () => {
    setPrestaciones((current) => current.filter((prestacion) => prestacion.id !== modalState.prestacion?.id));
    closeModal();
  };

  return (
    <section className="page">
      <PageHeader
        title="Prestaciones Rayos X"
        description="ABM simulado inspirado en VENTAS y DETALLE del sistema RX."
        actionLabel="Nueva prestación"
        onAction={() => setModalState({ type: 'create', prestacion: {} })}
      />
      <SearchBox value={search} onChange={(value) => { setSearch(value); setPage(1); }} placeholder="Buscar paciente, práctica, médico o estado" />
      <PrestacionesTable
        prestaciones={visiblePrestaciones}
        onEdit={(prestacion) => setModalState({ type: 'edit', prestacion })}
        onDelete={(prestacion) => setModalState({ type: 'delete', prestacion })}
      />
      <Pagination currentPage={page} totalRecords={filteredPrestaciones.length} pageSize={pageSize} onPageChange={setPage} />

      {modalState.type === 'create' || modalState.type === 'edit' ? (
        <PrestacionForm
          mode={modalState.type}
          selected={modalState.prestacion}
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
                <p>¿Eliminar la prestación seleccionada?</p>
                <strong>{modalState.prestacion?.paciente} - {modalState.prestacion?.practica}</strong>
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
