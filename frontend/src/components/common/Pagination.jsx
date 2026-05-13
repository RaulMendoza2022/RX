export default function Pagination({ currentPage, totalRecords, pageSize, onPageChange }) {
  const totalPages = Math.max(1, Math.ceil(totalRecords / pageSize));
  const firstRecord = totalRecords === 0 ? 0 : (currentPage - 1) * pageSize + 1;
  const lastRecord = Math.min(currentPage * pageSize, totalRecords);

  const goToPrevious = () => {
    if (currentPage > 1) {
      onPageChange(currentPage - 1);
    }
  };

  const goToNext = () => {
    if (currentPage < totalPages) {
      onPageChange(currentPage + 1);
    }
  };

  return (
    <div className="pagination">
      <span>
        Mostrando {firstRecord}-{lastRecord} de {totalRecords}
      </span>
      <div className="pagination__actions">
        <button type="button" className="btn btn-sm" onClick={goToPrevious} disabled={currentPage === 1}>
          Anterior
        </button>
        <strong>
          {currentPage} / {totalPages}
        </strong>
        <button type="button" className="btn btn-sm" onClick={goToNext} disabled={currentPage === totalPages}>
          Siguiente
        </button>
      </div>
    </div>
  );
}
