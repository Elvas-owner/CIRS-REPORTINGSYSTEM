import React, { createContext, useContext, useState, useEffect } from 'react';
import { User, Report, UserRole, LoginLog, ReportEditLog, AdminActionLog, UserSettings, ReportStatus, ReportCategory, ReportPriority } from '../types';
import { INITIAL_USERS, INITIAL_REPORTS, INITIAL_LOGIN_LOGS, INITIAL_REPORT_LOGS, INITIAL_ADMIN_LOGS } from '../data/initialData';
import jsPDF from 'jspdf';

export type PageView = 
  | 'landing'
  | 'about'
  | 'contact'
  | 'login'
  | 'register'
  | 'guest_dashboard'
  | 'guest_submit'
  | 'guest_track'
  | 'guest_edit'
  | 'user_dashboard'
  | 'submit_report'
  | 'track_reports'
  | 'edit_report'
  | 'user_profile'
  | 'user_settings'
  | 'admin_dashboard'
  | 'admin_reports'
  | 'admin_report_detail'
  | 'admin_users'
  | 'admin_user_detail'
  | 'admin_profile'
  | 'superadmin_dashboard'
  | 'superadmin_accounts'
  | 'superadmin_admin_view'
  | 'superadmin_logs'
  | 'superadmin_settings';

export interface ToastMessage {
  id: string;
  type: 'success' | 'error' | 'info';
  message: string;
}

interface AppContextType {
  currentUser: User | null;
  guestToken: string;
  isGuest: boolean;
  currentPage: PageView;
  pageParams: Record<string, any>;
  users: User[];
  reports: Report[];
  loginLogs: LoginLog[];
  reportLogs: ReportEditLog[];
  adminLogs: AdminActionLog[];
  userSettings: UserSettings;
  toasts: ToastMessage[];
  
  // Navigation
  navigateTo: (page: PageView, params?: Record<string, any>) => void;
  showToast: (message: string, type?: 'success' | 'error' | 'info') => void;
  removeToast: (id: string) => void;

  // Auth & Roles
  login: (emailOrUsername: string, password?: string) => boolean;
  loginAsGuest: () => void;
  register: (data: { first_name: string; last_name: string; email: string; username: string; phone?: string; address?: string }) => boolean;
  logout: () => void;
  switchRoleDirectly: (role: UserRole) => void;
  
  // Report CRUD
  createReport: (reportData: {
    title: string;
    category: ReportCategory;
    priority: ReportPriority;
    description: string;
    location: string;
    latitude?: number;
    longitude?: number;
    image?: string | null;
  }) => Report;
  updateReport: (id: string, updates: Partial<Report>) => boolean;
  deleteReport: (id: string) => boolean;
  updateReportStatus: (id: string, newStatus: ReportStatus, note?: string) => boolean;
  
  // SuperAdmin Operations
  toggleAdminStatus: (adminId: string, status: 'active' | 'suspended') => void;
  createAdminAccount: (data: { first_name: string; last_name: string; email: string; username: string; phone?: string; address?: string }) => void;
  
  // Profile & Settings
  updateUserProfile: (updates: Partial<User>) => void;
  updateSettings: (updates: Partial<UserSettings>) => void;

  // PDF Export
  exportReportsPDF: (filterReports?: Report[]) => void;
}

const AppContext = createContext<AppContextType | undefined>(undefined);

export const AppProvider: React.FC<{ children: React.ReactNode }> = ({ children }) => {
  // Initialize state from localStorage or initial sample data
  const [users, setUsers] = useState<User[]>(() => {
    const saved = localStorage.getItem('cirs_users');
    return saved ? JSON.parse(saved) : INITIAL_USERS;
  });

  const [reports, setReports] = useState<Report[]>(() => {
    const saved = localStorage.getItem('cirs_reports');
    return saved ? JSON.parse(saved) : INITIAL_REPORTS;
  });

  const [loginLogs, setLoginLogs] = useState<LoginLog[]>(() => {
    const saved = localStorage.getItem('cirs_login_logs');
    return saved ? JSON.parse(saved) : INITIAL_LOGIN_LOGS;
  });

  const [reportLogs, setReportLogs] = useState<ReportEditLog[]>(() => {
    const saved = localStorage.getItem('cirs_report_logs');
    return saved ? JSON.parse(saved) : INITIAL_REPORT_LOGS;
  });

  const [adminLogs, setAdminLogs] = useState<AdminActionLog[]>(() => {
    const saved = localStorage.getItem('cirs_admin_logs');
    return saved ? JSON.parse(saved) : INITIAL_ADMIN_LOGS;
  });

  const [currentUser, setCurrentUser] = useState<User | null>(() => {
    const saved = localStorage.getItem('cirs_current_user');
    return saved ? JSON.parse(saved) : null;
  });

  const [guestToken, setGuestToken] = useState<string>(() => {
    let token = localStorage.getItem('cirs_guest_token');
    if (!token) {
      token = 'gst_' + Math.random().toString(36).substring(2, 11) + Date.now().toString(36);
      localStorage.setItem('cirs_guest_token', token);
    }
    return token;
  });

  const [currentPage, setCurrentPage] = useState<PageView>('landing');
  const [pageParams, setPageParams] = useState<Record<string, any>>({});
  const [toasts, setToasts] = useState<ToastMessage[]>([]);

  const [userSettings, setUserSettings] = useState<UserSettings>(() => {
    const saved = localStorage.getItem('cirs_user_settings');
    return saved ? JSON.parse(saved) : {
      emailNotifications: true,
      smsAlerts: true,
      statusChangeUpdates: true,
      weeklyDigest: false,
      theme: 'light',
      language: 'English',
    };
  });

  // Sync state to localStorage
  useEffect(() => {
    localStorage.setItem('cirs_users', JSON.stringify(users));
  }, [users]);

  useEffect(() => {
    localStorage.setItem('cirs_reports', JSON.stringify(reports));
  }, [reports]);

  useEffect(() => {
    localStorage.setItem('cirs_login_logs', JSON.stringify(loginLogs));
  }, [loginLogs]);

  useEffect(() => {
    localStorage.setItem('cirs_report_logs', JSON.stringify(reportLogs));
  }, [reportLogs]);

  useEffect(() => {
    localStorage.setItem('cirs_admin_logs', JSON.stringify(adminLogs));
  }, [adminLogs]);

  useEffect(() => {
    localStorage.setItem('cirs_current_user', JSON.stringify(currentUser));
  }, [currentUser]);

  useEffect(() => {
    localStorage.setItem('cirs_user_settings', JSON.stringify(userSettings));
  }, [userSettings]);

  const showToast = (message: string, type: 'success' | 'error' | 'info' = 'info') => {
    const id = Math.random().toString(36).substring(2, 9);
    setToasts(prev => [...prev, { id, message, type }]);
    setTimeout(() => {
      removeToast(id);
    }, 4000);
  };

  const removeToast = (id: string) => {
    setToasts(prev => prev.filter(t => t.id !== id));
  };

  const navigateTo = (page: PageView, params: Record<string, any> = {}) => {
    setCurrentPage(page);
    setPageParams(params);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const login = (emailOrUsername: string, _password?: string): boolean => {
    const term = emailOrUsername.trim().toLowerCase();
    const user = users.find(u => u.email.toLowerCase() === term || u.username.toLowerCase() === term);

    if (!user) {
      showToast('Account not found. Please check credentials or register.', 'error');
      return false;
    }

    if (user.status === 'suspended') {
      showToast('This account has been suspended. Please contact Super Admin.', 'error');
      // log failed login
      const failLog: LoginLog = {
        id: 'log_' + Date.now(),
        user_id: user.id,
        user_name: user.name,
        email: user.email,
        role: user.role,
        ip_address: '127.0.0.1',
        device: 'Web Client',
        status: 'Failed',
        timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19),
      };
      setLoginLogs(prev => [failLog, ...prev]);
      return false;
    }

    const updatedUser = {
      ...user,
      last_login_at: new Date().toISOString(),
    };

    setUsers(prev => prev.map(u => u.id === user.id ? updatedUser : u));
    setCurrentUser(updatedUser);

    // Record login log
    const successLog: LoginLog = {
      id: 'log_' + Date.now(),
      user_id: user.id,
      user_name: user.name,
      email: user.email,
      role: user.role,
      ip_address: '127.0.0.1',
      device: 'Web Client / Chrome',
      status: 'Success',
      timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19),
    };
    setLoginLogs(prev => [successLog, ...prev]);

    showToast(`Welcome back, ${user.first_name}!`, 'success');

    // Route according to role
    if (user.role === 'superadmin') {
      navigateTo('superadmin_dashboard');
    } else if (user.role === 'admin') {
      navigateTo('admin_dashboard');
    } else {
      navigateTo('user_dashboard');
    }

    return true;
  };

  const loginAsGuest = () => {
    setCurrentUser(null);
    showToast('Browsing in Guest Mode (No Account Required)', 'info');
    navigateTo('guest_dashboard');
  };

  const register = (data: { first_name: string; last_name: string; email: string; username: string; phone?: string; address?: string }): boolean => {
    const existing = users.find(u => u.email.toLowerCase() === data.email.toLowerCase() || u.username.toLowerCase() === data.username.toLowerCase());
    if (existing) {
      showToast('Email or Username is already registered.', 'error');
      return false;
    }

    const newUser: User = {
      id: 'usr_' + Date.now().toString(36),
      name: `${data.first_name} ${data.last_name}`,
      first_name: data.first_name,
      last_name: data.last_name,
      email: data.email,
      username: data.username,
      role: 'user',
      status: 'active',
      phone: data.phone || '',
      address: data.address || '',
      created_at: new Date().toISOString(),
      last_login_at: new Date().toISOString(),
    };

    setUsers(prev => [...prev, newUser]);
    setCurrentUser(newUser);

    const log: LoginLog = {
      id: 'log_' + Date.now(),
      user_id: newUser.id,
      user_name: newUser.name,
      email: newUser.email,
      role: 'user',
      ip_address: '127.0.0.1',
      device: 'Web Client / Registration',
      status: 'Success',
      timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19),
    };
    setLoginLogs(prev => [log, ...prev]);

    showToast('Registration successful! Welcome to CIRS.', 'success');
    navigateTo('user_dashboard');
    return true;
  };

  const logout = () => {
    setCurrentUser(null);
    showToast('You have been logged out.', 'info');
    navigateTo('landing');
  };

  const switchRoleDirectly = (role: UserRole) => {
    if (role === 'guest') {
      setCurrentUser(null);
      showToast('Switched to Guest View', 'info');
      navigateTo('guest_dashboard');
      return;
    }

    const targetUser = users.find(u => u.role === role && u.status === 'active');
    if (targetUser) {
      setCurrentUser(targetUser);
      showToast(`Switched profile to: ${targetUser.name} (${role.toUpperCase()})`, 'success');
      if (role === 'superadmin') navigateTo('superadmin_dashboard');
      else if (role === 'admin') navigateTo('admin_dashboard');
      else navigateTo('user_dashboard');
    }
  };

  const createReport = (data: {
    title: string;
    category: ReportCategory;
    priority: ReportPriority;
    description: string;
    location: string;
    latitude?: number;
    longitude?: number;
    image?: string | null;
  }): Report => {
    const reportNum = Math.floor(1000 + Math.random() * 9000);
    const newReport: Report = {
      id: `REP-2026-${reportNum}`,
      user_id: currentUser ? currentUser.id : null,
      guest_token: currentUser ? null : guestToken,
      reporter_name: currentUser ? currentUser.name : 'Guest Reporter',
      reporter_email: currentUser ? currentUser.email : 'guest@cirs.community',
      reporter_phone: currentUser ? currentUser.phone : undefined,
      title: data.title,
      category: data.category,
      priority: data.priority,
      description: data.description,
      location: data.location,
      latitude: data.latitude,
      longitude: data.longitude,
      image: data.image || null,
      status: 'pending',
      created_at: new Date().toISOString(),
      updated_at: new Date().toISOString(),
    };

    setReports(prev => [newReport, ...prev]);

    // Add report log
    const log: ReportEditLog = {
      id: 'rel_' + Date.now(),
      report_id: newReport.id,
      report_title: newReport.title,
      editor_name: currentUser ? currentUser.name : 'Guest User',
      editor_role: currentUser ? currentUser.role : 'guest',
      action: 'Report Submitted',
      changes: `Initial submission in category: ${newReport.category}, priority: ${newReport.priority}`,
      timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19),
    };
    setReportLogs(prev => [log, ...prev]);

    showToast(`Report #${newReport.id} submitted successfully!`, 'success');
    return newReport;
  };

  const updateReport = (id: string, updates: Partial<Report>): boolean => {
    const report = reports.find(r => r.id === id);
    if (!report) return false;

    const updated: Report = {
      ...report,
      ...updates,
      updated_at: new Date().toISOString(),
    };

    setReports(prev => prev.map(r => r.id === id ? updated : r));

    const log: ReportEditLog = {
      id: 'rel_' + Date.now(),
      report_id: id,
      report_title: updated.title,
      editor_name: currentUser ? currentUser.name : 'Guest User',
      editor_role: currentUser ? currentUser.role : 'guest',
      action: 'Report Edited',
      changes: Object.keys(updates).map(k => `${k} updated`).join(', '),
      timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19),
    };
    setReportLogs(prev => [log, ...prev]);

    showToast('Report updated successfully.', 'success');
    return true;
  };

  const deleteReport = (id: string): boolean => {
    const report = reports.find(r => r.id === id);
    if (!report) return false;

    setReports(prev => prev.filter(r => r.id !== id));

    if (currentUser && (currentUser.role === 'admin' || currentUser.role === 'superadmin')) {
      const aLog: AdminActionLog = {
        id: 'aal_' + Date.now(),
        admin_id: currentUser.id,
        admin_name: currentUser.name,
        action: 'Deleted Report',
        target: `Report #${id} (${report.title})`,
        timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19),
      };
      setAdminLogs(prev => [aLog, ...prev]);
    }

    showToast(`Report #${id} deleted.`, 'info');
    return true;
  };

  const updateReportStatus = (id: string, newStatus: ReportStatus, note?: string): boolean => {
    const report = reports.find(r => r.id === id);
    if (!report) return false;

    const oldStatus = report.status;
    const updated: Report = {
      ...report,
      status: newStatus,
      admin_notes: note !== undefined ? note : report.admin_notes,
      assigned_to: currentUser ? currentUser.name : report.assigned_to,
      updated_at: new Date().toISOString(),
    };

    setReports(prev => prev.map(r => r.id === id ? updated : r));

    // Log admin action
    if (currentUser) {
      const aLog: AdminActionLog = {
        id: 'aal_' + Date.now(),
        admin_id: currentUser.id,
        admin_name: currentUser.name,
        action: `Changed Status (${oldStatus} -> ${newStatus})`,
        target: `Report #${id}`,
        timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19),
      };
      setAdminLogs(prev => [aLog, ...prev]);

      const rLog: ReportEditLog = {
        id: 'rel_' + Date.now(),
        report_id: id,
        report_title: report.title,
        editor_name: currentUser.name,
        editor_role: currentUser.role,
        action: 'Status Updated',
        changes: `Status changed from ${oldStatus} to ${newStatus}${note ? ` (Note: ${note})` : ''}`,
        timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19),
      };
      setReportLogs(prev => [rLog, ...prev]);
    }

    showToast(`Report #${id} status updated to ${newStatus.toUpperCase()}`, 'success');
    return true;
  };

  const toggleAdminStatus = (adminId: string, status: 'active' | 'suspended') => {
    const adminUser = users.find(u => u.id === adminId);
    if (!adminUser) return;

    setUsers(prev => prev.map(u => u.id === adminId ? { ...u, status } : u));

    if (currentUser) {
      const aLog: AdminActionLog = {
        id: 'aal_' + Date.now(),
        admin_id: currentUser.id,
        admin_name: currentUser.name,
        action: status === 'suspended' ? 'Suspended Admin' : 'Activated Admin',
        target: `Admin: ${adminUser.name} (${adminUser.username})`,
        timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19),
      };
      setAdminLogs(prev => [aLog, ...prev]);
    }

    showToast(`Admin ${adminUser.name} is now ${status}.`, 'info');
  };

  const createAdminAccount = (data: { first_name: string; last_name: string; email: string; username: string; phone?: string; address?: string }) => {
    const newAdmin: User = {
      id: 'usr_admin_' + Date.now().toString(36),
      name: `${data.first_name} ${data.last_name}`,
      first_name: data.first_name,
      last_name: data.last_name,
      email: data.email,
      username: data.username,
      role: 'admin',
      status: 'active',
      phone: data.phone || '+63 900 000 0000',
      address: data.address || 'Public Infrastructure Center',
      created_at: new Date().toISOString(),
      last_login_at: undefined,
    };

    setUsers(prev => [...prev, newAdmin]);

    if (currentUser) {
      const aLog: AdminActionLog = {
        id: 'aal_' + Date.now(),
        admin_id: currentUser.id,
        admin_name: currentUser.name,
        action: 'Created New Admin',
        target: `Admin: ${newAdmin.name} (${newAdmin.email})`,
        timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19),
      };
      setAdminLogs(prev => [aLog, ...prev]);
    }

    showToast(`Admin account created for ${newAdmin.name}`, 'success');
  };

  const updateUserProfile = (updates: Partial<User>) => {
    if (!currentUser) return;
    const updated = {
      ...currentUser,
      ...updates,
      name: updates.first_name && updates.last_name ? `${updates.first_name} ${updates.last_name}` : currentUser.name,
    };
    setCurrentUser(updated);
    setUsers(prev => prev.map(u => u.id === currentUser.id ? updated : u));
    showToast('Profile information saved successfully.', 'success');
  };

  const updateSettings = (updates: Partial<UserSettings>) => {
    setUserSettings(prev => ({ ...prev, ...updates }));
    showToast('Preferences updated.', 'success');
  };

  const exportReportsPDF = (filtered?: Report[]) => {
    const list = filtered || reports;
    const doc = new jsPDF();
    
    // Header
    doc.setFillColor(27, 25, 49); // CIRS dark navy
    doc.rect(0, 0, 210, 32, 'F');

    doc.setTextColor(255, 255, 255);
    doc.setFontSize(16);
    doc.setFont('helvetica', 'bold');
    doc.text('CIRS - Community Infrastructure Reporting System', 14, 15);
    
    doc.setFontSize(10);
    doc.setFont('helvetica', 'normal');
    doc.text(`Official System Incident Export — Generated on ${new Date().toLocaleDateString()} at ${new Date().toLocaleTimeString()}`, 14, 24);

    let y = 42;

    doc.setTextColor(40, 40, 40);
    doc.setFontSize(12);
    doc.setFont('helvetica', 'bold');
    doc.text(`Total Records: ${list.length}`, 14, y);
    y += 8;

    list.slice(0, 25).forEach((rep, index) => {
      if (y > 270) {
        doc.addPage();
        y = 20;
      }

      doc.setFillColor(index % 2 === 0 ? 245 : 255, index % 2 === 0 ? 245 : 255, index % 2 === 0 ? 250 : 255);
      doc.rect(14, y, 182, 16, 'F');
      doc.setDrawColor(220, 220, 225);
      doc.rect(14, y, 182, 16, 'S');

      doc.setFontSize(9);
      doc.setFont('helvetica', 'bold');
      doc.setTextColor(27, 25, 49);
      doc.text(`#${rep.id} - ${rep.title.substring(0, 45)}`, 16, y + 6);

      doc.setFontSize(8);
      doc.setFont('helvetica', 'normal');
      doc.setTextColor(100, 100, 100);
      doc.text(`Cat: ${rep.category} | Priority: ${rep.priority} | Status: [${rep.status.toUpperCase()}]`, 16, y + 12);
      doc.text(`Loc: ${rep.location.substring(0, 40)}`, 115, y + 12);

      y += 18;
    });

    doc.save(`CIRS_Reports_${new Date().toISOString().substring(0, 10)}.pdf`);
    showToast('Exported PDF report file successfully!', 'success');
  };

  return (
    <AppContext.Provider value={{
      currentUser,
      guestToken,
      isGuest: !currentUser,
      currentPage,
      pageParams,
      users,
      reports,
      loginLogs,
      reportLogs,
      adminLogs,
      userSettings,
      toasts,
      navigateTo,
      showToast,
      removeToast,
      login,
      loginAsGuest,
      register,
      logout,
      switchRoleDirectly,
      createReport,
      updateReport,
      deleteReport,
      updateReportStatus,
      toggleAdminStatus,
      createAdminAccount,
      updateUserProfile,
      updateSettings,
      exportReportsPDF,
    }}>
      {children}
    </AppContext.Provider>
  );
};

export const useApp = () => {
  const context = useContext(AppContext);
  if (!context) {
    throw new Error('useApp must be used within an AppProvider');
  }
  return context;
};
