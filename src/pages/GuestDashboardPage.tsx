import React, { useState } from 'react';
import { useApp } from '../context/AppContext';
import { StatCard } from '../components/StatCard';
import { StatusBadge } from '../components/StatusBadge';
import { PriorityBadge } from '../components/PriorityBadge';
import { ReportDetailModal } from '../components/ReportDetailModal';
import { Report } from '../types';
import { 
  FileText, 
  Clock, 
  CheckCircle2, 
  AlertCircle, 
  PlusCircle, 
  Search, 
  MapPin, 
  ArrowRight, 
  ExternalLink,
  ShieldCheck,
  User
} from 'lucide-react';

export const GuestDashboardPage: React.FC = () => {
  const { reports, guestToken, navigateTo } = useApp();
  const [selectedReport, setSelectedReport] = useState<Report | null>(null);

  const total = reports.length;
  const pending = reports.filter(r => r.status === 'pending').length;
  const inProgress = reports.filter(r => r.status === 'in_progress').length;
  const resolved = reports.filter(r => r.status === 'resolved' || r.status === 'completed').length;

  const myGuestReports = reports.filter(r => r.guest_token === guestToken);
  const recentReports = reports.slice(0, 8);

  return (
    <div className="min-h-screen bg-slate-50 py-8">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        {/* Top Banner */}
        <div className="bg-gradient-to-r from-[#1B1931] to-[#2B274F] rounded-2xl p-6 sm:p-8 text-white shadow-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
          <div className="space-y-2">
            <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/20 text-amber-300 text-xs font-bold border border-amber-400/30">
              <User className="w-3.5 h-3.5" />
              <span>Guest Incident Portal</span>
            </div>
            <h1 className="text-2xl sm:text-3xl font-extrabold tracking-tight">
              Community Incident Dashboard
            </h1>
            <p className="text-xs sm:text-sm text-slate-300 max-w-xl">
              View live municipal repair statuses or report new infrastructure defects directly without needing an account.
            </p>
          </div>

          <div className="flex flex-wrap items-center gap-3">
            <button
              onClick={() => navigateTo('guest_submit')}
              className="bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold px-5 py-3 rounded-xl shadow-md transition-all flex items-center gap-2 text-sm"
            >
              <PlusCircle className="w-4 h-4" />
              <span>Report Infrastructure Issue</span>
            </button>
            <button
              onClick={() => navigateTo('guest_track')}
              className="bg-white/10 hover:bg-white/20 text-white font-semibold px-4 py-3 rounded-xl border border-white/20 transition-all flex items-center gap-2 text-sm"
            >
              <Search className="w-4 h-4 text-amber-400" />
              <span>My Submissions ({myGuestReports.length})</span>
            </button>
          </div>
        </div>

        {/* Metric Cards */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <StatCard
            title="Total Reports"
            value={total}
            subtitle="Municipal wide submissions"
            icon={FileText}
            colorVariant="navy"
          />
          <StatCard
            title="Pending Review"
            value={pending}
            subtitle="Awaiting dispatch inspection"
            icon={Clock}
            colorVariant="amber"
          />
          <StatCard
            title="In Progress"
            value={inProgress}
            subtitle="Field crew assigned"
            icon={AlertCircle}
            colorVariant="blue"
          />
          <StatCard
            title="Resolved"
            value={resolved}
            subtitle="Repaired & verified"
            icon={CheckCircle2}
            colorVariant="emerald"
          />
        </div>

        {/* Recent Community Incidents Feed */}
        <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
          <div className="p-5 sm:p-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h2 className="text-lg font-bold text-[#1B1931]">Recent Community Incident Feed</h2>
              <p className="text-xs text-slate-500">Live stream of verified road, electrical, and water reports</p>
            </div>
            <button
              onClick={() => navigateTo('guest_track')}
              className="text-xs font-bold text-amber-600 hover:text-amber-700 flex items-center gap-1 self-start sm:self-auto"
            >
              <span>Track My Guest Token Reports</span>
              <ArrowRight className="w-3.5 h-3.5" />
            </button>
          </div>

          <div className="overflow-x-auto">
            <table className="w-full text-left text-sm text-slate-700">
              <thead className="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                  <th className="px-6 py-3.5">Incident</th>
                  <th className="px-6 py-3.5">Category</th>
                  <th className="px-6 py-3.5">Priority</th>
                  <th className="px-6 py-3.5">Location</th>
                  <th className="px-6 py-3.5">Status</th>
                  <th className="px-6 py-3.5 text-right">Action</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                {recentReports.map((report) => (
                  <tr key={report.id} className="hover:bg-slate-50/80 transition-colors">
                    <td className="px-6 py-4">
                      <div>
                        <span className="font-mono text-[11px] font-bold text-slate-400 block">
                          #{report.id}
                        </span>
                        <span className="font-semibold text-slate-900 line-clamp-1">
                          {report.title}
                        </span>
                      </div>
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap">
                      <span className="text-xs font-medium bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md">
                        {report.category}
                      </span>
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap">
                      <PriorityBadge priority={report.priority} />
                    </td>
                    <td className="px-6 py-4">
                      <div className="flex items-center gap-1.5 text-xs text-slate-600 max-w-xs truncate">
                        <MapPin className="w-3.5 h-3.5 text-rose-500 shrink-0" />
                        <span className="truncate">{report.location}</span>
                      </div>
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap">
                      <StatusBadge status={report.status} size="sm" />
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-right">
                      <button
                        onClick={() => setSelectedReport(report)}
                        className="text-xs font-bold text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition-colors inline-flex items-center gap-1"
                      >
                        <span>View</span>
                        <ExternalLink className="w-3 h-3" />
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>

        {/* Modal */}
        {selectedReport && (
          <ReportDetailModal
            report={selectedReport}
            onClose={() => setSelectedReport(null)}
          />
        )}

      </div>
    </div>
  );
};
