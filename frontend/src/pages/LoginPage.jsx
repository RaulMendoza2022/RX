import { useState } from 'react';
import Icon from '../components/common/Icon.jsx';
import { login } from '../services/authService.js';

export default function LoginPage({ onLogin }) {
  const [credentials, setCredentials] = useState({ username: '', password: '' });
  const [error, setError] = useState('');

  const handleChange = (event) => {
    const { name, value } = event.target;
    setCredentials((current) => ({ ...current, [name]: value }));
  };

  const handleSubmit = (event) => {
    event.preventDefault();
    const result = login(credentials.username, credentials.password);

    if (result.ok) {
      onLogin('/dashboard');
      return;
    }

    setError(result.message);
  };

  return (
    <main className="login-page">
      <form className="login-card" onSubmit={handleSubmit}>
        <div className="login-card__brand">
          <span>
            <Icon name="shield" size={25} />
          </span>
          <div>
            <h1>Sistema Rayos X</h1>
            <p>Hospital Nuestra Señora del Rosario</p>
          </div>
        </div>

        <label className="form-field">
          <span>Usuario</span>
          <input
            name="username"
            value={credentials.username}
            onChange={handleChange}
            autoComplete="username"
            required
          />
        </label>

        <label className="form-field">
          <span>Contraseña</span>
          <input
            type="password"
            name="password"
            value={credentials.password}
            onChange={handleChange}
            autoComplete="current-password"
            required
          />
        </label>

        {error ? <p className="form-error">{error}</p> : null}

        <button type="submit" className="button-primary login-card__button">
          <Icon name="logOut" size={17} />
          Ingresar
        </button>

        <p className="login-card__hint">Usuario demo: admin / admin123</p>
      </form>
    </main>
  );
}
