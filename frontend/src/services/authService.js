const AUTH_KEY = 'rx_auth_session';

export function login(username, password) {
  if (username === 'admin' && password === 'admin123') {
    const session = {
      username: 'admin',
      displayName: 'Administrador RX',
      role: 'Administrador',
      loggedAt: new Date().toISOString(),
    };

    localStorage.setItem(AUTH_KEY, JSON.stringify(session));
    return { ok: true, session };
  }

  return { ok: false, message: 'Usuario o contraseña incorrectos.' };
}

export function logout() {
  localStorage.removeItem(AUTH_KEY);
}

export function getSession() {
  const rawSession = localStorage.getItem(AUTH_KEY);

  if (!rawSession) {
    return null;
  }

  try {
    return JSON.parse(rawSession);
  } catch {
    localStorage.removeItem(AUTH_KEY);
    return null;
  }
}

export function isAuthenticated() {
  return Boolean(getSession());
}
