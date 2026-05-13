import { useEffect } from 'react';
import { isAuthenticated } from '../services/authService.js';

export default function ProtectedRoute({ children, onRedirect }) {
  const authenticated = isAuthenticated();

  useEffect(() => {
    if (!authenticated) {
      onRedirect('/login');
    }
  }, [authenticated, onRedirect]);

  if (!authenticated) {
    return null;
  }

  return children;
}
