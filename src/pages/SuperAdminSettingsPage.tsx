import React, { useState } from 'react';
import { useApp } from '../context/AppContext';
import { 
  Settings, 
  ShieldCheck, 
  Lock, 
  AlertTriangle, 
  RefreshCw, 
  Save, 
  Check, 
  Sliders,
  Database
} from 'lucide-react';

export const SuperAdminSettingsPage: React.FC = () => {
  const { showToast } = useApp();

  const [guestSubmissionsEnabled, setGuestSubmissionsEnabled] = useState(true);
  const [autoSmsDispatch, setAutoSmsDispatch] = useState(true);
  const [photoProofMandatory, setPhotoProofMandatory] = useState(false);
  const [maintenanceMode, setMaintenanceMode] = useState(false);
  const [slaHoursUrgent, setSlaHoursUrgent] = useState(4);
  const [slaHoursHigh, setSlaHoursHigh] = useState(24);
  const [slaHoursStandard, setSlaHoursStandard] = useState(72);

  const handleSaveSettings = (e: React.FormEvent) => {
    e.preventDefault();
    showToast('System configuration & SLA thresholds updated successfully.', 'success');
  };

  const handleResetData = () => {
    if (window.confirm('Reset all demo incidents, logs, and mock data back to factory defaults?')) {
      localStorage.clear();
      window.location.reload();
    }
  };

  return (
    <div className="min-h-screen bg-slate-50 py-8">
      <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        {/* Header */}
        <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <div>
            <div className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-900 text-xs font-bold mb-1">
              <Sliders className="w-3.5 h-3.5" />
              <span>Platform Engine Settings</span>
            </div>
            <h1 className="text-2xl sm:text-3xl font-extrabold text-[#1B1931] tracking-tight">
              System Parameters & RBAC Matrix
            </h1>
            <p className="text-xs text-slate-500 mt-0.5">
              Control platform policies, response SLA targets, and role access permissions.
            </p>
          </div>
        </div>

        <form onSubmit={handleSaveSettings} className="space-y-6">
          
          {/* Section 1: Municipal Dispatch Policies */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <h2 className="text-base font-bold text-[#1B1931] flex items-center gap-2">
              <Settings className="w-5 h-5 text-amber-500" />
              <span>Incident Ingestion & Dispatch Policies</span>
            </h2>

            <div className="divide-y divide-slate-100">
              <div className="py-3.5 flex items-center justify-between">
                <div>
                  <p className="text-sm font-semibold text-slate-800">Allow Anonymous Guest Reporting</p>
                  <p className="text-xs text-slate-500">Permit citizens to lodge emergency reports without creating accounts</p>
                </div>
                <input
                  type="checkbox"
                  checked={guestSubmissionsEnabled}
                  onChange={(e) => setGuestSubmissionsEnabled(e.target.checked)}
                  className="w-4 h-4 text-amber-500 rounded focus:ring-amber-400"
                />
              </div>

              <div className="py-3.5 flex items-center justify-between">
                <div>
                  <p className="text-sm font-semibold text-slate-800">Auto-Alert Emergency Work Crew on Urgent Incidents</p>
                  <p className="text-xs text-slate-500">Instantly trigger SMS and digital radio notifications to Public Works field units</p>
                </div>
                <input
                  type="checkbox"
                  checked={autoSmsDispatch}
                  onChange={(e) => setAutoSmsDispatch(e.target.checked)}
                  className="w-4 h-4 text-amber-500 rounded focus:ring-amber-400"
                />
              </div>

              <div className="py-3.5 flex items-center justify-between">
                <div>
                  <p className="text-sm font-semibold text-slate-800">Mandatory Photo Attachment</p>
                  <p className="text-xs text-slate-500">Require photographic verification before allowing incident ticket submission</p>
                </div>
                <input
                  type="checkbox"
                  checked={photoProofMandatory}
                  onChange={(e) => setPhotoProofMandatory(e.target.checked)}
                  className="w-4 h-4 text-amber-500 rounded focus:ring-amber-400"
                />
              </div>

              <div className="py-3.5 flex items-center justify-between">
                <div>
                  <p className="text-sm font-semibold text-rose-700">Platform Maintenance Mode</p>
                  <p className="text-xs text-slate-500">Restrict public portal access to administrators only during system updates</p>
                </div>
                <input
                  type="checkbox"
                  checked={maintenanceMode}
                  onChange={(e) => setMaintenanceMode(e.target.checked)}
                  className="w-4 h-4 text-rose-600 rounded focus:ring-rose-400"
                />
              </div>
            </div>
          </div>

          {/* Section 2: SLA Response Time Targets */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <h2 className="text-base font-bold text-[#1B1931]">Target Resolution SLA Thresholds (Hours)</h2>

            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-1">
              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-rose-700 mb-1">
                  Urgent Priority SLA
                </label>
                <input
                  type="number"
                  value={slaHoursUrgent}
                  onChange={(e) => setSlaHoursUrgent(Number(e.target.value))}
                  className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-bold"
                />
                <p className="text-[11px] text-slate-400 mt-1">Hazard response limit (e.g. 4 hours)</p>
              </div>

              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-orange-700 mb-1">
                  High Priority SLA
                </label>
                <input
                  type="number"
                  value={slaHoursHigh}
                  onChange={(e) => setSlaHoursHigh(Number(e.target.value))}
                  className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-bold"
                />
                <p className="text-[11px] text-slate-400 mt-1">Impeding traffic / utilities (e.g. 24 hours)</p>
              </div>

              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                  Standard Priority SLA
                </label>
                <input
                  type="number"
                  value={slaHoursStandard}
                  onChange={(e) => setSlaHoursStandard(Number(e.target.value))}
                  className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-bold"
                />
                <p className="text-[11px] text-slate-400 mt-1">Routine maintenance (e.g. 72 hours)</p>
              </div>
            </div>
          </div>

          {/* Section 3: RBAC Matrix */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <h2 className="text-base font-bold text-[#1B1931] flex items-center gap-2">
              <ShieldCheck className="w-5 h-5 text-purple-600" />
              <span>Role-Based Access Control (RBAC) Permission Matrix</span>
            </h2>

            <div className="overflow-x-auto pt-2">
              <table className="w-full text-left text-xs text-slate-700">
                <thead className="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200">
                  <tr>
                    <th className="px-4 py-3">Permission Capability</th>
                    <th className="px-4 py-3 text-center">Guest</th>
                    <th className="px-4 py-3 text-center">Citizen</th>
                    <th className="px-4 py-3 text-center">Admin</th>
                    <th className="px-4 py-3 text-center">Super Admin</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100 font-medium">
                  <tr>
                    <td className="px-4 py-2.5">Submit Infrastructure Incident</td>
                    <td className="px-4 py-2.5 text-center text-emerald-600 font-bold"><Check className="w-4 h-4 mx-auto" /></td>
                    <td className="px-4 py-2.5 text-center text-emerald-600 font-bold"><Check className="w-4 h-4 mx-auto" /></td>
                    <td className="px-4 py-2.5 text-center text-emerald-600 font-bold"><Check className="w-4 h-4 mx-auto" /></td>
                    <td className="px-4 py-2.5 text-center text-emerald-600 font-bold"><Check className="w-4 h-4 mx-auto" /></td>
                  </tr>
                  <tr>
                    <td className="px-4 py-2.5">Track Own Incidents with Token / Profile</td>
                    <td className="px-4 py-2.5 text-center text-emerald-600 font-bold"><Check className="w-4 h-4 mx-auto" /></td>
                    <td className="px-4 py-2.5 text-center text-emerald-600 font-bold"><Check className="w-4 h-4 mx-auto" /></td>
                    <td className="px-4 py-2.5 text-center text-emerald-600 font-bold"><Check className="w-4 h-4 mx-auto" /></td>
                    <td className="px-4 py-2.5 text-center text-emerald-600 font-bold"><Check className="w-4 h-4 mx-auto" /></td>
                  </tr>
                  <tr>
                    <td className="px-4 py-2.5">Change Incident Status (Triage / Dispatch)</td>
                    <td className="px-4 py-2.5 text-center text-slate-300">—</td>
                    <td className="px-4 py-2.5 text-center text-slate-300">—</td>
                    <td className="px-4 py-2.5 text-center text-emerald-600 font-bold"><Check className="w-4 h-4 mx-auto" /></td>
                    <td className="px-4 py-2.5 text-center text-emerald-600 font-bold"><Check className="w-4 h-4 mx-auto" /></td>
                  </tr>
                  <tr>
                    <td className="px-4 py-2.5">Manage Citizen User Accounts</td>
                    <td className="px-4 py-2.5 text-center text-slate-300">—</td>
                    <td className="px-4 py-2.5 text-center text-slate-300">—</td>
                    <td className="px-4 py-2.5 text-center text-emerald-600 font-bold"><Check className="w-4 h-4 mx-auto" /></td>
                    <td className="px-4 py-2.5 text-center text-emerald-600 font-bold"><Check className="w-4 h-4 mx-auto" /></td>
                  </tr>
                  <tr>
                    <td className="px-4 py-2.5">Create & Provision Admin Accounts</td>
                    <td className="px-4 py-2.5 text-center text-slate-300">—</td>
                    <td className="px-4 py-2.5 text-center text-slate-300">—</td>
                    <td className="px-4 py-2.5 text-center text-slate-300">—</td>
                    <td className="px-4 py-2.5 text-center text-emerald-600 font-bold"><Check className="w-4 h-4 mx-auto" /></td>
                  </tr>
                  <tr>
                    <td className="px-4 py-2.5">Inspect Full System & Security Audit Logs</td>
                    <td className="px-4 py-2.5 text-center text-slate-300">—</td>
                    <td className="px-4 py-2.5 text-center text-slate-300">—</td>
                    <td className="px-4 py-2.5 text-center text-slate-300">—</td>
                    <td className="px-4 py-2.5 text-center text-emerald-600 font-bold"><Check className="w-4 h-4 mx-auto" /></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          {/* Action Buttons */}
          <div className="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
            <button
              type="button"
              onClick={handleResetData}
              className="text-xs font-bold text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 border border-rose-200 px-4 py-2.5 rounded-xl transition-colors flex items-center gap-1.5"
            >
              <RefreshCw className="w-3.5 h-3.5" />
              <span>Reset Factory Sample Data</span>
            </button>

            <button
              type="submit"
              className="bg-[#1B1931] hover:bg-slate-900 text-white font-bold px-6 py-2.5 rounded-xl text-xs flex items-center gap-2 shadow-md transition-colors"
            >
              <Save className="w-4 h-4 text-amber-400" />
              <span>Save System Settings</span>
            </button>
          </div>

        </form>

      </div>
    </div>
  );
};
