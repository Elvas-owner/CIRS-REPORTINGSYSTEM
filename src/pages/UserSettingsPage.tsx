import React, { useState } from 'react';
import { useApp } from '../context/AppContext';
import { Settings, Bell, Shield, Eye, Smartphone, Save } from 'lucide-react';

export const UserSettingsPage: React.FC = () => {
  const { showToast } = useApp();

  const [emailAlerts, setEmailAlerts] = useState(true);
  const [smsAlerts, setSmsAlerts] = useState(false);
  const [communityDigest, setCommunityDigest] = useState(true);
  const [publicProfile, setPublicProfile] = useState(false);

  const handleSaveSettings = (e: React.FormEvent) => {
    e.preventDefault();
    showToast('Preferences saved successfully.', 'success');
  };

  return (
    <div className="min-h-screen bg-slate-50 py-10">
      <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div>
          <h1 className="text-2xl font-extrabold text-[#1B1931] tracking-tight">Account Preferences & Settings</h1>
          <p className="text-xs text-slate-500 mt-1">Configure incident notifications, privacy, and dispatch updates</p>
        </div>

        <form onSubmit={handleSaveSettings} className="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
          
          {/* Notifications Section */}
          <div className="space-y-4">
            <h2 className="text-sm font-bold uppercase tracking-wider text-slate-400 flex items-center gap-2">
              <Bell className="w-4 h-4 text-amber-500" />
              Notifications & Alerts
            </h2>

            <div className="divide-y divide-slate-100">
              <div className="py-3 flex items-center justify-between">
                <div>
                  <p className="text-sm font-semibold text-slate-800">Email Status Alerts</p>
                  <p className="text-xs text-slate-500">Receive email whenever municipal dispatch updates your report status</p>
                </div>
                <input
                  type="checkbox"
                  checked={emailAlerts}
                  onChange={(e) => setEmailAlerts(e.target.checked)}
                  className="w-4 h-4 text-amber-500 rounded focus:ring-amber-400"
                />
              </div>

              <div className="py-3 flex items-center justify-between">
                <div>
                  <p className="text-sm font-semibold text-slate-800">SMS Urgent Advisories</p>
                  <p className="text-xs text-slate-500">Receive text notifications for high-priority road closures nearby</p>
                </div>
                <input
                  type="checkbox"
                  checked={smsAlerts}
                  onChange={(e) => setSmsAlerts(e.target.checked)}
                  className="w-4 h-4 text-amber-500 rounded focus:ring-amber-400"
                />
              </div>

              <div className="py-3 flex items-center justify-between">
                <div>
                  <p className="text-sm font-semibold text-slate-800">Weekly Community Infrastructure Digest</p>
                  <p className="text-xs text-slate-500">Summary of resolved repairs and ongoing civil engineering works</p>
                </div>
                <input
                  type="checkbox"
                  checked={communityDigest}
                  onChange={(e) => setCommunityDigest(e.target.checked)}
                  className="w-4 h-4 text-amber-500 rounded focus:ring-amber-400"
                />
              </div>
            </div>
          </div>

          {/* Privacy Section */}
          <div className="space-y-4 pt-4 border-t border-slate-100">
            <h2 className="text-sm font-bold uppercase tracking-wider text-slate-400 flex items-center gap-2">
              <Eye className="w-4 h-4 text-blue-500" />
              Privacy & Attribution
            </h2>

            <div className="py-3 flex items-center justify-between">
              <div>
                <p className="text-sm font-semibold text-slate-800">Display Name on Public Incident Board</p>
                <p className="text-xs text-slate-500">When disabled, your submitted reports will appear as Anonymous Citizen</p>
              </div>
              <input
                type="checkbox"
                checked={publicProfile}
                onChange={(e) => setPublicProfile(e.target.checked)}
                className="w-4 h-4 text-amber-500 rounded focus:ring-amber-400"
              />
            </div>
          </div>

          <div className="pt-4 border-t border-slate-100 flex justify-end">
            <button
              type="submit"
              className="bg-[#1B1931] hover:bg-slate-900 text-white font-bold px-6 py-2.5 rounded-xl text-xs flex items-center gap-2 shadow-md transition-colors"
            >
              <Save className="w-4 h-4 text-amber-400" />
              <span>Save Preferences</span>
            </button>
          </div>

        </form>

      </div>
    </div>
  );
};
