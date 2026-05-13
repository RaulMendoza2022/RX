import Icon from '../components/common/Icon.jsx';

export default function Navbar({ title, session, onLogout }) {
  return (
    <header className="navbar">
      <div>
        <p className="navbar__eyebrow">Módulo RX</p>
        <h1>{title}</h1>
      </div>
      <div className="navbar__user">
        <span className="navbar__avatar">{session?.displayName?.charAt(0) ?? 'U'}</span>
        <div className="navbar__user-text">
          <strong>{session?.displayName ?? 'Usuario demo'}</strong>
          <small>{session?.role ?? 'Sesión simulada'}</small>
        </div>
        <button type="button" className="button-secondary btn btn-outline-light btn-sm" onClick={onLogout}>
          <Icon name="logOut" size={17} />
          Cerrar sesión
        </button>
      </div>
    </header>
  );
}
