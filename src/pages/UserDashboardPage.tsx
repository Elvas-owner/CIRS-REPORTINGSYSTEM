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
  ExternalLink,
  Sparkles,
  ArrowRight,
  TrendingUp,
  UserCheck
} from 'lucide-react';

export const UserDashboardPage: React.FC = () => {
  const { currentUser, reports, navigateTo } = useApp();
  const [selectedReport, setSelectedReport] = useState<Report | null>(null);

  // Filter user's specific reports
  const userReports = reports.filter(r => r.user_id === currentUser?.id);
  const total = userReports.length;
  const pending = userReports.filter(r => r.status === 'pending').length;
  const inProgress = userReports.filter(r => r.status === 'in_progress').length;
  const resolved = userReports.filter(r => r.status === 'resolved' || r.status === 'completed').length;

  return (
    <div className="min-h-screen bg-slate-50 py-8">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        {/* Welcome Banner */}
        <div className="bg-gradient-to-r from-[#1B1931] to-[#2B2654] rounded-2xl p-6 sm:p-8 text-white shadow-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
          <div className="space-y-2">
            <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/20 text-amber-300 text-xs font-bold border border-amber-400/30">
              <UserCheck className="w-3.5 h-3.5" />
              <span>Verified Citizen Portal</span>
            </div>
            <h1 className="text-2xl sm:text-3xl font-extrabold tracking-tight">
              Welcome back, {currentUser?.first_name}!
            </h1>
            <p className="text-xs sm:text-sm text-slate-300 max-w-xl">
              Thank you for keeping our barangay infrastructure safe. Here is the current status of your submitted incidents.
            </p>
          </div>

          <div className="flex flex-wrap items-center gap-3">
            <button
              onClick={() => navigateTo('submit_report')}
              className="bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold px-5 py-3 rounded-xl shadow-md transition-all flex items-center gap-2 text-sm"
            >
              <PlusCircle className="w-4 h-4" />
              <span>Report New Incident</span>
            </button>
            <button
              onClick={() => navigateTo('track_reports')}
              className="bg-white/10 hover:bg-white/20 text-white font-semibold px-4 py-3 rounded-xl border border-white/20 transition-all flex items-center gap-2 text-sm"
            >
              <Search className="w-4 h-4 text-amber-400" />
              <span>Track All My Reports</span>
            </button>
          </div>
        </div>

        {/* Metric Cards */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <StatCard
            title="My Submissions"
            value={total}
            subtitle="Total registered reports"
            icon={FileText}
            colorVariant="navy"
          />
          <StatCard
            title="Pending Review"
            value={pending}
            subtitle="Queued for triage"
            icon={Clock}
            colorVariant="amber"
          />
          <StatCard
            title="In Progress"
            value={inProgress}
            subtitle="Crew dispatched"
            icon={AlertCircle}
            colorVariant="blue"
          />
          <StatCard
            title="Resolved"
            value={resolved}
            subtitle="Fixed & verified"
            icon={CheckCircle2}
            colorVariant="emerald"
          />
        </div>

        {/* My Recent Reports */}
        <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
          <div className="p-5 sm:p-6 border-b border-slate-200 flex items-center justify-between">
            <div>
              <h2 className="text-lg font-bold text-[#1B1931]">My Recent Submissions</h2>
              <p className="text-xs text-slate-500">Track current status and municipal responses</p>
            </div>
            <button
              onClick={() => navigateTo('track_reports')}
              className="text-xs font-bold text-amber-600 hover:text-amber-700 flex items-center gap-1"
            >
              <span>View All</span>
              <ArrowRight className="w-3.5 h-3.5" />
            </button>
          </div>

          {userReports.length === 0 ? (
            <div className="p-8 text-center space-y-3">
              <p className="text-sm text-slate-500">You have no active reports yet.</p>
              <button
                onClick={() => navigateTo('submit_report')}
                className="bg-[#1B1931] text-white font-bold text-xs px-4 py-2 rounded-lg"
              >
                Submit Incident Report
              </button>
            </div>
          ) : (
            <div className="overflow-x-auto">
              <table className="w-full text-left text-sm text-slate-700">
                <thead className="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                  <tr>
                    <th className="px-6 py-3.5">Incident ID</th>
                    <th className="px-6 py-3.5">Title</th>
                    <th className="px-6 py-3.5">Category</th>
                    <th className="px-6 py-3.5">Priority</th>
                    <th className="px-6 py-3.5">Status</th>
                    <th className="px-6 py-3.5 text-right">Action</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100">
                  {userReports.slice(0, 5).map((report) => (
                    <tr key={report.id} className="hover:bg-slate-50 transition-colors">
                      <td className="px-6 py-4 font-mono font-bold text-xs text-slate-500">
                        #{report.id}
                      </td>
                      <td className="px-6 py-4">
                        <span className="font-semibold text-slate-900 block line-clamp-1">
                          {report.title}
                        </span>
                        <span className="text-xs text-slate-400 flex items-center gap-1 mt-0.5">
                          <MapPin className="w-3 h-3 text-rose-500" />
                          {report.location}
                        </span>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <span className="text-xs bg-slate-100 px-2 py-0.5 rounded font-medium text-slate-700">
                          {report.category}
                        </span>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <PriorityBadge priority={report.priority} />
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <StatusBadge status={report.status} size="sm" />
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap text-right">
                        <button
                          onClick={() => setSelectedReport(report)}
                          className="text-xs font-bold text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition-colors inline-flex items-center gap-1"
                        >
                          <span>Details</span>
                          <ExternalLink className="w-3 h-3" />
                        </button>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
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
