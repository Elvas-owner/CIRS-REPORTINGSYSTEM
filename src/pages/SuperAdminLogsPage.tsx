import React, { useState } from 'react';
import { useApp } from '../context/AppContext';
import { 
  Activity, 
  Key, 
  Edit3, 
  ShieldAlert, 
  Search, 
  Calendar, 
  User, 
  Clock, 
  CheckCircle, 
  AlertCircle 
} from 'lucide-react';

export const SuperAdminLogsPage: React.FC = () => {
  const { loginLogs, editLogs, actionLogs } = useApp();
  const [activeTab, setActiveTab] = useState<'login' | 'edit' | 'action'>('login');
  const [search, setSearch] = useState('');

  return (
    <div className="min-h-screen bg-slate-50 py-8">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        {/* Header */}
        <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
          <div>
            <div className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-900 text-xs font-bold mb-1">
              <Activity className="w-3.5 h-3.5" />
              <span>Immutable Audit Logs</span>
            </div>
            <h1 className="text-2xl font-extrabold text-[#1B1931] tracking-tight">
              System Audit & Security Logs
            </h1>
            <p className="text-xs text-slate-500 mt-0.5">
              Comprehensive tamper-evident event streams for authentication, report edits, and admin interventions.
            </p>
          </div>
        </div>

        {/* Tab Controls & Search */}
        <div className="bg-white rounded-xl border border-slate-200 p-4 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
          <div className="flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl">
            <button
              onClick={() => setActiveTab('login')}
              className={`px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 ${
                activeTab === 'login' ? 'bg-white text-[#1B1931] shadow-xs' : 'text-slate-500 hover:text-slate-900'
              }`}
            >
              <Key className="w-3.5 h-3.5" />
              <span>Login Logs ({loginLogs.length})</span>
            </button>
            <button
              onClick={() => setActiveTab('edit')}
              className={`px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 ${
                activeTab === 'edit' ? 'bg-white text-[#1B1931] shadow-xs' : 'text-slate-500 hover:text-slate-900'
              }`}
            >
              <Edit3 className="w-3.5 h-3.5" />
              <span>Report Edit Logs ({editLogs.length})</span>
            </button>
            <button
              onClick={() => setActiveTab('action')}
              className={`px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 ${
                activeTab === 'action' ? 'bg-white text-[#1B1931] shadow-xs' : 'text-slate-500 hover:text-slate-900'
              }`}
            >
              <ShieldAlert className="w-3.5 h-3.5" />
              <span>Admin Action Logs ({actionLogs.length})</span>
            </button>
          </div>

          <div className="relative w-full sm:w-64">
            <Search className="w-4 h-4 text-slate-400 absolute left-3 top-2.5" />
            <input
              type="text"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              placeholder="Search logs..."
              className="w-full pl-9 pr-3 py-1.5 text-xs rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-amber-400"
            />
          </div>
        </div>

        {/* Tab 1: Login Logs */}
        {activeTab === 'login' && (
          <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div className="overflow-x-auto">
              <table className="w-full text-left text-xs text-slate-700">
                <thead className="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                  <tr>
                    <th className="px-6 py-3.5">Log ID</th>
                    <th className="px-6 py-3.5">User Identity</th>
                    <th className="px-6 py-3.5">Email</th>
                    <th className="px-6 py-3.5">IP Address</th>
                    <th className="px-6 py-3.5">Auth Status</th>
                    <th className="px-6 py-3.5 text-right">Timestamp</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100 font-mono">
                  {loginLogs
                    .filter(l => l.user_name.toLowerCase().includes(search.toLowerCase()) || l.user_email.toLowerCase().includes(search.toLowerCase()))
                    .map((log) => (
                      <tr key={log.id} className="hover:bg-slate-50">
                        <td className="px-6 py-3 text-slate-400">#{log.id}</td>
                        <td className="px-6 py-3 font-sans font-semibold text-slate-900">{log.user_name}</td>
                        <td className="px-6 py-3 font-sans text-slate-600">{log.user_email}</td>
                        <td className="px-6 py-3 text-slate-500">{log.ip_address}</td>
                        <td className="px-6 py-3 font-sans">
                          <span className={`inline-flex items-center gap-1 text-[11px] font-bold px-2 py-0.5 rounded-full ${
                            log.status === 'success' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'
                          }`}>
                            {log.status === 'success' ? <CheckCircle className="w-3 h-3" /> : <AlertCircle className="w-3 h-3" />}
                            {log.status}
                          </span>
                        </td>
                        <td className="px-6 py-3 font-sans text-right text-slate-400">
                          {new Date(log.created_at).toLocaleString()}
                        </td>
                      </tr>
                    ))}
                </tbody>
              </table>
            </div>
          </div>
        )}

        {/* Tab 2: Report Edit Logs */}
        {activeTab === 'edit' && (
          <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div className="overflow-x-auto">
              <table className="w-full text-left text-xs text-slate-700">
                <thead className="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                  <tr>
                    <th className="px-6 py-3.5">Log ID</th>
                    <th className="px-6 py-3.5">Report ID</th>
                    <th className="px-6 py-3.5">Editor</th>
                    <th className="px-6 py-3.5">Field Changed</th>
                    <th className="px-6 py-3.5">Previous Value</th>
                    <th className="px-6 py-3.5">Updated Value</th>
                    <th className="px-6 py-3.5 text-right">Timestamp</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100 font-mono">
                  {editLogs
                    .filter(l => l.report_id.toLowerCase().includes(search.toLowerCase()) || l.user_name.toLowerCase().includes(search.toLowerCase()))
                    .map((log) => (
                      <tr key={log.id} className="hover:bg-slate-50">
                        <td className="px-6 py-3 text-slate-400">#{log.id}</td>
                        <td className="px-6 py-3 font-bold text-amber-600">#{log.report_id}</td>
                        <td className="px-6 py-3 font-sans font-semibold text-slate-900">{log.user_name}</td>
                        <td className="px-6 py-3 font-sans font-medium text-slate-700 capitalize">{log.field_changed}</td>
                        <td className="px-6 py-3 text-rose-600 max-w-xs truncate">{log.old_value || 'None'}</td>
                        <td className="px-6 py-3 text-emerald-600 max-w-xs truncate font-bold">{log.new_value}</td>
                        <td className="px-6 py-3 font-sans text-right text-slate-400">
                          {new Date(log.created_at).toLocaleString()}
                        </td>
                      </tr>
                    ))}
                </tbody>
              </table>
            </div>
          </div>
        )}

        {/* Tab 3: Admin Action Logs */}
        {activeTab === 'action' && (
          <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div className="overflow-x-auto">
              <table className="w-full text-left text-xs text-slate-700">
                <thead className="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                  <tr>
                    <th className="px-6 py-3.5">Log ID</th>
                    <th className="px-6 py-3.5">Admin Operator</th>
                    <th className="px-6 py-3.5">Action Executed</th>
                    <th className="px-6 py-3.5">Target Details</th>
                    <th className="px-6 py-3.5 text-right">Timestamp</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100 font-mono">
                  {actionLogs
                    .filter(l => l.admin_name.toLowerCase().includes(search.toLowerCase()) || l.action.toLowerCase().includes(search.toLowerCase()))
                    .map((log) => (
                      <tr key={log.id} className="hover:bg-slate-50">
                        <td className="px-6 py-3 text-slate-400">#{log.id}</td>
                        <td className="px-6 py-3 font-sans font-semibold text-slate-900">{log.admin_name}</td>
                        <td className="px-6 py-3 font-sans font-bold text-purple-700">{log.action}</td>
                        <td className="px-6 py-3 font-sans text-slate-600 max-w-md">{log.details}</td>
                        <td className="px-6 py-3 font-sans text-right text-slate-400">
                          {new Date(log.created_at).toLocaleString()}
                        </td>
                      </tr>
                    ))}
                </tbody>
              </table>
            </div>
          </div>
        )}

      </div>
    </div>
  );
};
