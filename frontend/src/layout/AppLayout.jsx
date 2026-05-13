import { useState } from 'react';
import Navbar from './Navbar.jsx';
import Sidebar from './Sidebar.jsx';

export default function AppLayout({
  children,
  routes,
  activeRoute,
  currentTitle,
  session,
  onNavigate,
  onLogout,
}) {
  const [collapsed, setCollapsed] = useState(false);

  return (
    <div className={collapsed ? 'app-shell app-shell--collapsed' : 'app-shell'}>
      <Sidebar
        routes={routes}
        activeRoute={activeRoute}
        collapsed={collapsed}
        onNavigate={onNavigate}
        onToggle={() => setCollapsed((current) => !current)}
      />
      <div className="app-main">
        <Navbar title={currentTitle} session={session} onLogout={onLogout} />
        <main className="page-content">{children}</main>
      </div>
    </div>
  );
}
