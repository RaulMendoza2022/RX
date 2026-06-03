import { useMemo, useState } from 'react';
import PageHeader from '../components/common/PageHeader.jsx';
import Pagination from '../components/common/Pagination.jsx';
import SearchBox from '../components/common/SearchBox.jsx';
import PacienteForm from '../components/pacientes/PacienteForm.jsx';
import PacientesTable from '../components/pacientes/PacientesTable.jsx';
import { mockPacientes } from '../data/mockPacientes.js';

const pageSize = 5;

function matchesSearch(record, search) {
  return Object.values(record).join(' ').toLowerCase().includes(search.toLowerCase());
}

export default function HistoriaClinicaPage() {
  const [pacientes, setPacientes] = useState(mockPacientes);
  const [modalState, setModalState] = useState({ type: null, paciente: null });
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const filteredPacientes = useMemo(
    () => pacientes.filter((paciente) => matchesSearch(paciente, search)),
    [pacientes, search],
  );
  const visiblePacientes = filteredPacientes.slice((page - 1) * pageSize, page * pageSize);

  const closeModal = () => {
    setModalState({ type: null, paciente: null });
  };

  const handleSave = (paciente) => {
    if (paciente.id) {
      setPacientes((current) => current.map((item) => (item.id === paciente.id ? paciente : item)));
    } else {
      setPacientes((current) => [...current, { ...paciente, id: Date.now() }]);
    }

    closeModal();
  };

  const confirmDelete = () => {
    setPacientes((current) => current.filter((paciente) => paciente.id !== modalState.paciente?.id));
    closeModal();
  };

  return (
    <section className="page">
      <PageHeader
        title="Historia Clínica / Pacientes"
        description="ABM simulado inspirado en la tabla HCBasica."
        actionLabel="Nuevo paciente"
        onAction={() => setModalState({ type: 'create', paciente: {} })}
      />
      <SearchBox value={search} onChange={(value) => { setSearch(value); setPage(1); }} placeholder="Buscar DNI, apellido o domicilio" />
      <PacientesTable
        pacientes={visiblePacientes}
        onEdit={(paciente) => setModalState({ type: 'edit', paciente })}
        onDelete={(paciente) => setModalState({ type: 'delete', paciente })}
      />
      <Pagination currentPage={page} totalRecords={filteredPacientes.length} pageSize={pageSize} onPageChange={setPage} />

      {modalState.type === 'create' || modalState.type === 'edit' ? (
        <PacienteForm
          mode={modalState.type}
          selected={modalState.paciente}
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
                <p>¿Eliminar el paciente seleccionado?</p>
                <strong>{modalState.paciente?.apellido}, {modalState.paciente?.nombre}</strong>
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
