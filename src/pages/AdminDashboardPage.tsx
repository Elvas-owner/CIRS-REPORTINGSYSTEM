import React, { useState } from 'react';
import { useApp } from '../context/AppContext';
import { StatCard } from '../components/StatCard';
import { StatusBadge } from '../components/StatusBadge';
import { PriorityBadge } from '../components/PriorityBadge';
import { ReportDetailModal } from '../components/ReportDetailModal';
import { Report, ReportStatus } from '../types';
import { 
  FileText, 
  Clock, 
  CheckCircle2, 
  AlertCircle, 
  Users, 
  TrendingUp, 
  ArrowRight, 
  ExternalLink,
  ShieldCheck,
  Search,
  Filter,
  Flame,
  FileDown
} from 'lucide-react';

export const AdminDashboardPage: React.FC = () => {
  const { reports, users, navigateTo, updateReportStatus, exportReportsPDF } = useApp();
  const [selectedReport, setSelectedReport] = useState<Report | null>(null);

  const totalReports = reports.length;
  const pendingReports = reports.filter(r => r.status === 'pending');
  const inProgressReports = reports.filter(r => r.status === 'in_progress');
  const resolvedReports = reports.filter(r => r.status === 'resolved' || r.status === 'completed');
  const urgentCount = reports.filter(r => r.priority === 'Urgent').length;

  const citizenUsers = users.filter(u => u.role === 'user');

  // Categories distribution
  const categories = ['Road & Pavement', 'Streetlights & Electrical', 'Water & Drainage', 'Waste & Sanitation', 'Public Safety & Traffic'];
  const categoryCounts = categories.map(cat => ({
    name: cat,
    count: reports.filter(r => r.category === cat).length,
  }));

  const handleQuickStatus = (id: string, newStatus: ReportStatus) => {
    updateReportStatus(id, newStatus, `Status updated to ${newStatus} via Admin Fast-Triage.`);
  };

  return (
    <div className="min-h-screen bg-slate-50 py-8">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        {/* Top Header */}
        <div className="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
          <div>
            <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-100 text-blue-900 text-xs font-bold mb-1">
              <ShieldCheck className="w-3.5 h-3.5 text-blue-600" />
              <span>Municipal Operations Center</span>
            </div>
            <h1 className="text-2xl sm:text-3xl font-extrabold text-[#1B1931] tracking-tight">
              Admin Triage Dashboard
            </h1>
            <p className="text-xs text-slate-500 mt-0.5">
              Live monitoring, incident routing, and dispatch orchestration across all barangays.
            </p>
          </div>

          <div className="flex items-center gap-2.5 flex-wrap">
            <button
              onClick={() => exportReportsPDF(reports)}
              className="bg-white hover:bg-slate-50 text-slate-700 font-bold px-4 py-2 rounded-xl border border-slate-300 text-xs flex items-center gap-1.5 transition-colors shadow-2xs"
            >
              <FileDown className="w-4 h-4 text-slate-500" />
              <span>Export Incident Log PDF</span>
            </button>
            <button
              onClick={() => navigateTo('admin_reports')}
              className="bg-[#1B1931] hover:bg-slate-900 text-white font-bold px-4 py-2 rounded-xl text-xs flex items-center gap-1.5 transition-colors shadow-xs"
            >
              <FileText className="w-4 h-4 text-amber-400" />
              <span>Manage All Reports ({totalReports})</span>
            </button>
          </div>
        </div>

        {/* Primary Metric Grid */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <StatCard
            title="Total Submissions"
            value={totalReports}
            subtitle={`${urgentCount} Marked as Urgent`}
            icon={FileText}
            colorVariant="navy"
            onClick={() => navigateTo('admin_reports')}
          />
          <StatCard
            title="Pending Review"
            value={pendingReports.length}
            subtitle="Requires dispatch evaluation"
            icon={Clock}
            colorVariant="amber"
            onClick={() => navigateTo('admin_reports')}
          />
          <StatCard
            title="Crew Dispatched"
            value={inProgressReports.length}
            subtitle="Field repair underway"
            icon={AlertCircle}
            colorVariant="blue"
            onClick={() => navigateTo('admin_reports')}
          />
          <StatCard
            title="Resolved Incidents"
            value={resolvedReports.length}
            subtitle={`${Math.round((resolvedReports.length / (totalReports || 1)) * 100)}% Resolution rate`}
            icon={CheckCircle2}
            colorVariant="emerald"
            onClick={() => navigateTo('admin_reports')}
          />
        </div>

        {/* Category Breakdown & Quick Actions */}
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
          
          {/* Category Distribution Card */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 className="text-base font-bold text-[#1B1931] flex items-center justify-between">
              <span>Incident Categories</span>
              <span className="text-xs text-slate-400 font-normal">Volume</span>
            </h2>

            <div className="space-y-3 pt-1">
              {categoryCounts.map((cat, idx) => {
                const pct = totalReports > 0 ? Math.round((cat.count / totalReports) * 100) : 0;
                return (
                  <div key={idx} className="space-y-1">
                    <div className="flex items-center justify-between text-xs">
                      <span className="font-semibold text-slate-700">{cat.name}</span>
                      <span className="font-bold text-slate-900">{cat.count} ({pct}%)</span>
                    </div>
                    <div className="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                      <div
                        className="bg-amber-400 h-full rounded-full transition-all"
                        style={{ width: `${pct}%` }}
                      ></div>
                    </div>
                  </div>
                );
              })}
            </div>
          </div>

          {/* Urgent / Priority Focus */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4 lg:col-span-2">
            <div className="flex items-center justify-between">
              <div>
                <h2 className="text-base font-bold text-[#1B1931] flex items-center gap-2">
                  <Flame className="w-5 h-5 text-rose-500" />
                  <span>High Priority / Fast-Triage Incident Queue</span>
                </h2>
                <p className="text-xs text-slate-500">Immediate action needed on active hazards</p>
              </div>
              <button
                onClick={() => navigateTo('admin_reports')}
                className="text-xs font-bold text-amber-600 hover:text-amber-700 flex items-center gap-1"
              >
                <span>All Queue</span>
                <ArrowRight className="w-3.5 h-3.5" />
              </button>
            </div>

            <div className="divide-y divide-slate-100">
              {reports.filter(r => r.status !== 'resolved' && r.status !== 'completed').slice(0, 5).map((report) => (
                <div key={report.id} className="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/80 p-2 rounded-xl transition-colors">
                  <div className="space-y-1">
                    <div className="flex items-center gap-2">
                      <span className="font-mono text-xs font-bold text-slate-500">#{report.id}</span>
                      <PriorityBadge priority={report.priority} size="sm" />
                      <StatusBadge status={report.status} size="sm" />
                    </div>
                    <p 
                      onClick={() => setSelectedReport(report)}
                      className="text-sm font-bold text-slate-900 hover:text-amber-600 cursor-pointer line-clamp-1"
                    >
                      {report.title}
                    </p>
                    <p className="text-xs text-slate-500 line-clamp-1">{report.location}</p>
                  </div>

                  {/* Fast Action Buttons */}
                  <div className="flex items-center gap-1.5 shrink-0 self-end sm:self-center">
                    {report.status === 'pending' && (
                      <button
                        onClick={() => handleQuickStatus(report.id, 'in_progress')}
                        className="text-xs font-bold bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 px-2.5 py-1.5 rounded-lg transition-colors"
                      >
                        Dispatch Crew
                      </button>
                    )}
                    {report.status === 'in_progress' && (
                      <button
                        onClick={() => handleQuickStatus(report.id, 'resolved')}
                        className="text-xs font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 px-2.5 py-1.5 rounded-lg transition-colors"
                      >
                        Mark Resolved
                      </button>
                    )}
                    <button
                      onClick={() => setSelectedReport(report)}
                      className="text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 px-2.5 py-1.5 rounded-lg transition-colors"
                    >
                      Details
                    </button>
                  </div>
                </div>
              ))}
            </div>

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
