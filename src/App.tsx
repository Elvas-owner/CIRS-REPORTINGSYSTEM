import React from 'react';
import { useApp } from './context/AppContext';
import { Navbar } from './components/Navbar';
import { Footer } from './components/Footer';
import { QuickRoleSwitcher } from './components/QuickRoleSwitcher';
import { ToastContainer } from './components/ToastContainer';

// Public Pages
import { LandingPage } from './pages/LandingPage';
import { AboutPage } from './pages/AboutPage';
import { ContactPage } from './pages/ContactPage';
import { AuthPage } from './pages/AuthPage';

// Guest Pages
import { GuestDashboardPage } from './pages/GuestDashboardPage';

// Citizen User Pages
import { UserDashboardPage } from './pages/UserDashboardPage';
import { SubmitReportPage } from './pages/SubmitReportPage';
import { TrackReportsPage } from './pages/TrackReportsPage';
import { UserProfilePage } from './pages/UserProfilePage';
import { UserSettingsPage } from './pages/UserSettingsPage';

// Admin Pages
import { AdminDashboardPage } from './pages/AdminDashboardPage';
import { AdminReportsPage } from './pages/AdminReportsPage';
import { AdminUsersPage } from './pages/AdminUsersPage';
import { AdminProfilePage } from './pages/AdminProfilePage';

// Super Admin Pages
import { SuperAdminDashboardPage } from './pages/SuperAdminDashboardPage';
import { SuperAdminAccountsPage } from './pages/SuperAdminAccountsPage';
import { SuperAdminLogsPage } from './pages/SuperAdminLogsPage';
import { SuperAdminSettingsPage } from './pages/SuperAdminSettingsPage';

export const App: React.FC = () => {
  const { currentPage } = useApp();

  const renderPage = () => {
    switch (currentPage) {
      // Public / General
      case 'landing':
        return <LandingPage />;
      case 'about':
        return <AboutPage />;
      case 'contact':
        return <ContactPage />;
      case 'login':
        return <AuthPage initialMode="login" />;
      case 'register':
        return <AuthPage initialMode="register" />;

      // Guest Flow
      case 'guest_dashboard':
        return <GuestDashboardPage />;
      case 'guest_submit':
        return <SubmitReportPage isGuestFlow={true} />;
      case 'guest_track':
        return <TrackReportsPage isGuestTrack={true} />;

      // Citizen User Flow
      case 'user_dashboard':
        return <UserDashboardPage />;
      case 'submit_report':
        return <SubmitReportPage isGuestFlow={false} />;
      case 'track_reports':
        return <TrackReportsPage isGuestTrack={false} />;
      case 'user_profile':
        return <UserProfilePage />;
      case 'user_settings':
        return <UserSettingsPage />;

      // Admin Flow
      case 'admin_dashboard':
        return <AdminDashboardPage />;
      case 'admin_reports':
        return <AdminReportsPage />;
      case 'admin_users':
        return <AdminUsersPage />;
      case 'admin_profile':
        return <AdminProfilePage />;

      // Super Admin Flow
      case 'superadmin_dashboard':
        return <SuperAdminDashboardPage />;
      case 'superadmin_accounts':
        return <SuperAdminAccountsPage />;
      case 'superadmin_logs':
        return <SuperAdminLogsPage />;
      case 'superadmin_settings':
        return <SuperAdminSettingsPage />;

      default:
        return <LandingPage />;
    }
  };

  return (
    <div className="min-h-screen flex flex-col bg-slate-50 font-sans text-slate-900 selection:bg-amber-400 selection:text-slate-950">
      {/* Interactive Role Switcher toolbar on top for evaluation & testing */}
      <QuickRoleSwitcher />

      {/* Main Navigation Bar */}
      <Navbar />

      {/* Active Page View */}
      <main className="flex-grow">
        {renderPage()}
      </main>

      {/* Footer */}
      <Footer />

      {/* Global Toast Container */}
      <ToastContainer />
    </div>
  );
};

export default App;
