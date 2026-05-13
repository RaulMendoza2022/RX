import { useEffect, useMemo, useState } from 'react';
import AppLayout from '../layout/AppLayout.jsx';
import DashboardPage from '../pages/DashboardPage.jsx';
import HistoriaClinicaPage from '../pages/HistoriaClinicaPage.jsx';
import LoginPage from '../pages/LoginPage.jsx';
import MedicosPage from '../pages/MedicosPage.jsx';
import PracticasPage from '../pages/PracticasPage.jsx';
import PrestacionesRayosXPage from '../pages/PrestacionesRayosXPage.jsx';
import RadiologosPage from '../pages/RadiologosPage.jsx';
import UsuariosPage from '../pages/UsuariosPage.jsx';
import ProtectedRoute from './ProtectedRoute.jsx';
import { getSession, isAuthenticated, logout } from '../services/authService.js';

const routes = [
  { path: '/dashboard', label: 'Dashboard', icon: 'chart', component: DashboardPage },
  { path: '/usuarios', label: 'Usuarios', icon: 'users', component: UsuariosPage },
  { path: '/prestaciones-rayos-x', label: 'Prestaciones RX', icon: 'image', component: PrestacionesRayosXPage },
  { path: '/medicos', label: 'Médicos', icon: 'stethoscope', component: MedicosPage },
  { path: '/radiologos', label: 'Radiólogos', icon: 'badge', component: RadiologosPage },
  { path: '/practicas', label: 'Prácticas', icon: 'clipboard', component: PracticasPage },
  { path: '/historia-clinica', label: 'Historia Clínica', icon: 'activity', component: HistoriaClinicaPage },
];

export default function AppRouter() {
  const [path, setPath] = useState(window.location.pathname === '/' ? '/dashboard' : window.location.pathname);
  const [session, setSession] = useState(getSession());

  const navigate = (nextPath) => {
    window.history.pushState({}, '', nextPath);
    setPath(nextPath);
  };

  useEffect(() => {
    const handlePopState = () => {
      setPath(window.location.pathname === '/' ? '/dashboard' : window.location.pathname);
    };

    window.addEventListener('popstate', handlePopState);
    return () => window.removeEventListener('popstate', handlePopState);
  }, []);

  useEffect(() => {
    if (!isAuthenticated() && path !== '/login') {
      navigate('/login');
    }
  }, [path]);

  const currentRoute = useMemo(
    () => routes.find((route) => route.path === path) ?? routes[0],
    [path],
  );

  if (path === '/login') {
    return (
      <LoginPage
        onLogin={(nextPath) => {
          setSession(getSession());
          navigate(nextPath);
        }}
      />
    );
  }

  const Page = currentRoute.component;

  return (
    <ProtectedRoute onRedirect={navigate}>
      <AppLayout
        routes={routes}
        activeRoute={currentRoute.path}
        currentTitle={currentRoute.label}
        session={session}
        onNavigate={navigate}
        onLogout={() => {
          logout();
          setSession(null);
          navigate('/login');
        }}
      >
        <Page />
      </AppLayout>
    </ProtectedRoute>
  );
}
