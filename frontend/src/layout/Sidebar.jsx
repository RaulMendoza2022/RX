import Icon from '../components/common/Icon.jsx';

export default function Sidebar({ routes, activeRoute, collapsed, onNavigate, onToggle }) {
  return (
    <aside className={collapsed ? 'sidebar sidebar--collapsed' : 'sidebar'}>
      <div className="sidebar__brand">
        <span className="sidebar__brand-mark">
          <Icon name="image" size={23} />
        </span>
        <div className="sidebar__brand-text">
          <strong>Rayos X</strong>
          <small>Hospital Ntra. Sra. del Rosario</small>
        </div>
      </div>

      <button type="button" className="sidebar__toggle" onClick={onToggle}>
        <Icon name={collapsed ? 'arrowRight' : 'arrowLeft'} size={18} />
        <span className="sidebar__toggle-text">{collapsed ? 'Expandir' : 'Contraer'}</span>
      </button>

      <nav className="sidebar__nav" aria-label="Navegacion principal">
        {routes.map((route) => (
          <button
            key={route.path}
            type="button"
            className={route.path === activeRoute ? 'sidebar__link is-active' : 'sidebar__link'}
            onClick={() => onNavigate(route.path)}
            title={route.label}
          >
            <span className="sidebar__icon">
              <Icon name={route.icon} size={18} />
            </span>
            <span className="sidebar__label">{route.label}</span>
          </button>
        ))}
      </nav>
    </aside>
  );
}
