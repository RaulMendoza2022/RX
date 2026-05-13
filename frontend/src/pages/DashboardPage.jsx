import { mockMedicos } from '../data/mockMedicos.js';
import { mockPacientes } from '../data/mockPacientes.js';
import { mockPracticas } from '../data/mockPracticas.js';
import { mockPrestaciones } from '../data/mockPrestaciones.js';
import { mockRadiologos } from '../data/mockRadiologos.js';
import { mockUsuarios } from '../data/mockUsuarios.js';
import Icon from '../components/common/Icon.jsx';

const cards = [
  { label: 'Prestaciones', value: mockPrestaciones.length, icon: 'image', tone: 'teal' },
  { label: 'Médicos', value: mockMedicos.length, icon: 'stethoscope', tone: 'blue' },
  { label: 'Radiólogos', value: mockRadiologos.length, icon: 'badge', tone: 'violet' },
  { label: 'Prácticas', value: mockPracticas.length, icon: 'clipboard', tone: 'amber' },
  { label: 'Pacientes', value: mockPacientes.length, icon: 'user', tone: 'rose' },
  { label: 'Usuarios', value: mockUsuarios.length, icon: 'users', tone: 'indigo' },
];

export default function DashboardPage() {
  return (
    <section className="page">
      <div className="page-header">
        <h2>Panel de administración</h2>
        <p>Resumen inicial con datos ficticios para la migración del frontend RX.</p>
      </div>

      <div className="summary-grid">
        {cards.map((card) => (
          <article className={`summary-card summary-card--${card.tone}`} key={card.label}>
            <span className="summary-card__icon">
              <Icon name={card.icon} size={22} />
            </span>
            <div>
              <span>{card.label}</span>
              <strong>{card.value}</strong>
            </div>
          </article>
        ))}
      </div>
    </section>
  );
}
