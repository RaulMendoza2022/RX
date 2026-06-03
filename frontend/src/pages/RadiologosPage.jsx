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
  const [modalState, setModalState] = useState({ type: null, radiologo: null });
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const filteredRadiologos = useMemo(
    () => radiologos.filter((radiologo) => matchesSearch(radiologo, search)),
    [radiologos, search],
  );
  const visibleRadiologos = filteredRadiologos.slice((page - 1) * pageSize, page * pageSize);

  const closeModal = () => {
    setModalState({ type: null, radiologo: null });
  };

  const handleSave = (radiologo) => {
    if (radiologo.id) {
      setRadiologos((current) => current.map((item) => (item.id === radiologo.id ? radiologo : item)));
    } else {
      setRadiologos((current) => [...current, { ...radiologo, id: Date.now() }]);
    }

    closeModal();
  };

  const confirmDelete = () => {
    setRadiologos((current) => current.filter((radiologo) => radiologo.id !== modalState.radiologo?.id));
    closeModal();
  };

  return (
    <section className="page">
      <PageHeader
        title="Radiólogos"
        description="ABM simulado inspirado en la tabla RADIOLOGOS."
        actionLabel="Nuevo radiólogo"
        onAction={() => setModalState({ type: 'create', radiologo: {} })}
      />
      <SearchBox value={search} onChange={(value) => { setSearch(value); setPage(1); }} placeholder="Buscar por apellido, nombre o matrícula" />
      <RadiologosTable
        radiologos={visibleRadiologos}
        onEdit={(radiologo) => setModalState({ type: 'edit', radiologo })}
        onDelete={(radiologo) => setModalState({ type: 'delete', radiologo })}
      />
      <Pagination currentPage={page} totalRecords={filteredRadiologos.length} pageSize={pageSize} onPageChange={setPage} />

      {modalState.type === 'create' || modalState.type === 'edit' ? (
        <RadiologoForm
          mode={modalState.type}
          selected={modalState.radiologo}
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
                <p>¿Eliminar el radiólogo seleccionado?</p>
                <strong>{modalState.radiologo?.apellido}, {modalState.radiologo?.nombre}</strong>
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
