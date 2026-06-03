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
  const [modalState, setModalState] = useState({ type: null, medico: null });
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const filteredMedicos = useMemo(
    () => medicos.filter((medico) => matchesSearch(medico, search)),
    [medicos, search],
  );
  const visibleMedicos = filteredMedicos.slice((page - 1) * pageSize, page * pageSize);

  const closeModal = () => {
    setModalState({ type: null, medico: null });
  };

  const handleSave = (medico) => {
    if (medico.id) {
      setMedicos((current) => current.map((item) => (item.id === medico.id ? medico : item)));
    } else {
      setMedicos((current) => [...current, { ...medico, id: Date.now() }]);
    }

    closeModal();
  };

  const confirmDelete = () => {
    setMedicos((current) => current.filter((medico) => medico.id !== modalState.medico?.id));
    closeModal();
  };

  return (
    <section className="page">
      <PageHeader
        title="Médicos"
        description="ABM simulado inspirado en la tabla MEDICOS."
        actionLabel="Nuevo médico"
        onAction={() => setModalState({ type: 'create', medico: {} })}
      />
      <SearchBox value={search} onChange={(value) => { setSearch(value); setPage(1); }} placeholder="Buscar por apellido, matrícula o especialidad" />
      <MedicosTable
        medicos={visibleMedicos}
        onEdit={(medico) => setModalState({ type: 'edit', medico })}
        onDelete={(medico) => setModalState({ type: 'delete', medico })}
      />
      <Pagination currentPage={page} totalRecords={filteredMedicos.length} pageSize={pageSize} onPageChange={setPage} />

      {modalState.type === 'create' || modalState.type === 'edit' ? (
        <MedicoForm
          mode={modalState.type}
          selected={modalState.medico}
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
                <p>¿Eliminar el médico seleccionado?</p>
                <strong>{modalState.medico?.apellido}, {modalState.medico?.nombre}</strong>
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
