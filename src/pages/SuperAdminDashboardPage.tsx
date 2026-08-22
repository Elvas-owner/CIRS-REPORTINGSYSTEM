import React from 'react';
import { useApp } from '../context/AppContext';
import { StatCard } from '../components/StatCard';
import { 
  ShieldAlert, 
  ShieldCheck, 
  Users, 
  Activity, 
  FileText, 
  Server, 
  CheckCircle2, 
  ArrowRight,
  Database,
  Lock,
  FileDown
} from 'lucide-react';

export const SuperAdminDashboardPage: React.FC = () => {
  const { reports, users, loginLogs, editLogs, actionLogs, navigateTo, exportReportsPDF } = useApp();

  const totalReports = reports.length;
  const adminUsers = users.filter(u => u.role === 'admin' || u.role === 'superadmin');
  const citizenUsers = users.filter(u => u.role === 'user');
  const totalLogs = loginLogs.length + editLogs.length + actionLogs.length;

  return (
    <div className="min-h-screen bg-slate-50 py-8">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        {/* Header */}
        <div className="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
          <div>
            <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-purple-100 text-purple-900 text-xs font-bold mb-1">
              <ShieldAlert className="w-3.5 h-3.5 text-purple-600" />
              <span>Super Administrator Root Console</span>
            </div>
            <h1 className="text-2xl sm:text-3xl font-extrabold text-[#1B1931] tracking-tight">
              System Administration & Security
            </h1>
            <p className="text-xs text-slate-500 mt-0.5">
              High-level municipal overview, administrator provisioning, audit logs, and security controls.
            </p>
          </div>

          <div className="flex items-center gap-2 flex-wrap">
            <button
              onClick={() => exportReportsPDF(reports)}
              className="bg-white hover:bg-slate-50 text-slate-700 font-bold px-4 py-2 rounded-xl border border-slate-300 text-xs flex items-center gap-1.5 transition-colors shadow-2xs"
            >
              <FileDown className="w-4 h-4 text-slate-500" />
              <span>Export System Data</span>
            </button>
            <button
              onClick={() => navigateTo('superadmin_accounts')}
              className="bg-[#1B1931] hover:bg-slate-900 text-white font-bold px-4 py-2 rounded-xl text-xs flex items-center gap-1.5 transition-colors shadow-xs"
            >
              <ShieldCheck className="w-4 h-4 text-amber-400" />
              <span>Admin Accounts ({adminUsers.length})</span>
            </button>
          </div>
        </div>

        {/* Primary KPI Grid */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <StatCard
            title="Total Incidents"
            value={totalReports}
            subtitle="All municipal submissions"
            icon={FileText}
            colorVariant="navy"
            onClick={() => navigateTo('admin_reports')}
          />
          <StatCard
            title="Staff Administrators"
            value={adminUsers.length}
            subtitle="Active triage officers"
            icon={ShieldCheck}
            colorVariant="purple"
            onClick={() => navigateTo('superadmin_accounts')}
          />
          <StatCard
            title="Registered Citizens"
            value={citizenUsers.length}
            subtitle="Verified community reporters"
            icon={Users}
            colorVariant="blue"
            onClick={() => navigateTo('admin_users')}
          />
          <StatCard
            title="Audit Security Logs"
            value={totalLogs}
            subtitle="Logged transactions & edits"
            icon={Activity}
            colorVariant="emerald"
            onClick={() => navigateTo('superadmin_logs')}
          />
        </div>

        {/* Health & Quick Navigation Grid */}
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
          
          {/* System Health Widget */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 className="text-base font-bold text-[#1B1931] flex items-center gap-2">
              <Server className="w-5 h-5 text-emerald-600" />
              <span>CIRS Engine Health</span>
            </h2>

            <div className="space-y-3 pt-2">
              <div className="flex items-center justify-between text-xs p-2.5 bg-slate-50 rounded-xl">
                <span className="font-semibold text-slate-700">Port & Reverse Proxy:</span>
                <span className="font-bold text-emerald-600 flex items-center gap-1">
                  <span className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                  0.0.0.0:3000 Active
                </span>
              </div>

              <div className="flex items-center justify-between text-xs p-2.5 bg-slate-50 rounded-xl">
                <span className="font-semibold text-slate-700">Database Layer:</span>
                <span className="font-bold text-emerald-600">In-Memory LocalStore Synchronized</span>
              </div>

              <div className="flex items-center justify-between text-xs p-2.5 bg-slate-50 rounded-xl">
                <span className="font-semibold text-slate-700">Session Auth Engine:</span>
                <span className="font-bold text-emerald-600">RBAC Token Guards Active</span>
              </div>

              <div className="flex items-center justify-between text-xs p-2.5 bg-slate-50 rounded-xl">
                <span className="font-semibold text-slate-700">Incident Triage Queue:</span>
                <span className="font-bold text-amber-600">{reports.filter(r => r.status === 'pending').length} In Queue</span>
              </div>
            </div>
          </div>

          {/* Quick Management Shortcuts */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4 lg:col-span-2">
            <h2 className="text-base font-bold text-[#1B1931]">Super Administrative Controls</h2>

            <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
              <div 
                onClick={() => navigateTo('superadmin_accounts')}
                className="p-4 bg-purple-50 hover:bg-purple-100/80 border border-purple-200 rounded-xl cursor-pointer transition-colors space-y-2"
              >
                <ShieldCheck className="w-6 h-6 text-purple-700" />
                <h3 className="font-bold text-purple-950 text-sm">Admin Accounts</h3>
                <p className="text-xs text-purple-800">Create, assign stations, and manage triage permissions.</p>
              </div>

              <div 
                onClick={() => navigateTo('superadmin_logs')}
                className="p-4 bg-emerald-50 hover:bg-emerald-100/80 border border-emerald-200 rounded-xl cursor-pointer transition-colors space-y-2"
              >
                <Activity className="w-6 h-6 text-emerald-700" />
                <h3 className="font-bold text-emerald-950 text-sm">System Logs</h3>
                <p className="text-xs text-emerald-800">Review authentication events, report edits, and security logs.</p>
              </div>

              <div 
                onClick={() => navigateTo('superadmin_settings')}
                className="p-4 bg-amber-50 hover:bg-amber-100/80 border border-amber-200 rounded-xl cursor-pointer transition-colors space-y-2"
              >
                <Lock className="w-6 h-6 text-amber-700" />
                <h3 className="font-bold text-amber-950 text-sm">Role & Permissions</h3>
                <p className="text-xs text-amber-800">Configure RBAC matrices, platform flags, and maintenance.</p>
              </div>
            </div>

            {/* Recent Action Log snippet */}
            <div className="pt-4 border-t border-slate-100">
              <div className="flex items-center justify-between mb-2">
                <span className="text-xs font-bold text-slate-700 uppercase tracking-wider">Latest Super Admin Events</span>
                <button onClick={() => navigateTo('superadmin_logs')} className="text-xs text-amber-600 hover:text-amber-700 font-semibold">
                  View All Logs →
                </button>
              </div>

              <div className="space-y-2">
                {actionLogs.slice(0, 3).map((log) => (
                  <div key={log.id} className="text-xs p-2.5 bg-slate-50 rounded-lg flex items-center justify-between">
                    <div>
                      <span className="font-bold text-slate-900">{log.action}: </span>
                      <span className="text-slate-600">{log.details}</span>
                    </div>
                    <span className="text-slate-400 shrink-0 ml-2">{new Date(log.created_at).toLocaleTimeString()}</span>
                  </div>
                ))}
              </div>
            </div>

          </div>

        </div>

      </div>
    </div>
  );
};
