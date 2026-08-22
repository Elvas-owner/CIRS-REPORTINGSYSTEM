import React, { useState } from 'react';
import { useApp } from '../context/AppContext';
import { Report, ReportStatus, ReportCategory, ReportPriority } from '../types';
import { StatusBadge } from '../components/StatusBadge';
import { PriorityBadge } from '../components/PriorityBadge';
import { ReportDetailModal } from '../components/ReportDetailModal';
import { 
  Search, 
  Filter, 
  FileDown, 
  PlusCircle, 
  MapPin, 
  Calendar, 
  ExternalLink, 
  Trash2, 
  Eye, 
  ShieldCheck,
  CheckCircle,
  Clock,
  ArrowUpDown
} from 'lucide-react';

export const AdminReportsPage: React.FC = () => {
  const { reports, updateReportStatus, deleteReport, exportReportsPDF, showToast } = useApp();

  const [search, setSearch] = useState('');
  const [statusFilter, setStatusFilter] = useState<string>('all');
  const [categoryFilter, setCategoryFilter] = useState<string>('all');
  const [priorityFilter, setPriorityFilter] = useState<string>('all');
  const [selectedReport, setSelectedReport] = useState<Report | null>(null);

  const filteredReports = reports.filter(r => {
    const matchesSearch = 
      r.title.toLowerCase().includes(search.toLowerCase()) ||
      r.location.toLowerCase().includes(search.toLowerCase()) ||
      r.id.toLowerCase().includes(search.toLowerCase()) ||
      (r.reporter_name && r.reporter_name.toLowerCase().includes(search.toLowerCase()));

    const matchesStatus = statusFilter === 'all' || r.status === statusFilter;
    const matchesCategory = categoryFilter === 'all' || r.category === categoryFilter;
    const matchesPriority = priorityFilter === 'all' || r.priority === priorityFilter;

    return matchesSearch && matchesStatus && matchesCategory && matchesPriority;
  });

  const handleStatusSelect = (id: string, newStatus: ReportStatus) => {
    updateReportStatus(id, newStatus, `Status updated to ${newStatus} by Admin.`);
  };

  const handleDelete = (id: string) => {
    if (window.confirm(`Are you sure you want to permanently delete report #${id}?`)) {
      deleteReport(id);
    }
  };

  return (
    <div className="min-h-screen bg-slate-50 py-8">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        {/* Page Header */}
        <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
          <div>
            <div className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-900 text-xs font-bold mb-1">
              <ShieldCheck className="w-3.5 h-3.5" />
              <span>Municipal Incident Registry</span>
            </div>
            <h1 className="text-2xl font-extrabold text-[#1B1931] tracking-tight">
              Manage Infrastructure Reports
            </h1>
            <p className="text-xs text-slate-500 mt-0.5">
              Review, update statuses, dispatch repair crews, and export municipal reports.
            </p>
          </div>

          <div className="flex items-center gap-2">
            <button
              onClick={() => exportReportsPDF(filteredReports)}
              className="bg-white hover:bg-slate-50 text-slate-700 font-bold px-4 py-2.5 rounded-xl border border-slate-300 text-xs flex items-center gap-1.5 transition-colors shadow-2xs"
            >
              <FileDown className="w-4 h-4 text-slate-500" />
              <span>Export Filtered ({filteredReports.length}) to PDF</span>
            </button>
          </div>
        </div>

        {/* Filters Bar */}
        <div className="bg-white rounded-xl border border-slate-200 p-4 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
          
          {/* Search input */}
          <div className="relative">
            <Search className="w-4 h-4 text-slate-400 absolute left-3 top-3" />
            <input
              type="text"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              placeholder="Search ID, title, reporter, location..."
              className="w-full pl-9 pr-3 py-2 text-xs rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-amber-400"
            />
          </div>

          {/* Status filter */}
          <select
            value={statusFilter}
            onChange={(e) => setStatusFilter(e.target.value)}
            className="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white"
          >
            <option value="all">All Statuses</option>
            <option value="pending">Pending</option>
            <option value="in_progress">In Progress</option>
            <option value="resolved">Resolved</option>
          </select>

          {/* Category filter */}
          <select
            value={categoryFilter}
            onChange={(e) => setCategoryFilter(e.target.value)}
            className="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white"
          >
            <option value="all">All Categories</option>
            <option value="Road & Pavement">Road & Pavement</option>
            <option value="Streetlights & Electrical">Streetlights & Electrical</option>
            <option value="Water & Drainage">Water & Drainage</option>
            <option value="Waste & Sanitation">Waste & Sanitation</option>
            <option value="Public Safety & Traffic">Public Safety & Traffic</option>
            <option value="Parks & Recreation">Parks & Recreation</option>
          </select>

          {/* Priority filter */}
          <select
            value={priorityFilter}
            onChange={(e) => setPriorityFilter(e.target.value)}
            className="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white"
          >
            <option value="all">All Priorities</option>
            <option value="Low">Low Priority</option>
            <option value="Medium">Medium Priority</option>
            <option value="High">High Priority</option>
            <option value="Urgent">Urgent Priority</option>
          </select>

        </div>

        {/* Reports Table */}
        <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
          <div className="overflow-x-auto">
            <table className="w-full text-left text-xs sm:text-sm text-slate-700">
              <thead className="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                  <th className="px-6 py-4">Report Details</th>
                  <th className="px-6 py-4">Category</th>
                  <th className="px-6 py-4">Priority</th>
                  <th className="px-6 py-4">Reporter</th>
                  <th className="px-6 py-4">Status & Dispatch</th>
                  <th className="px-6 py-4 text-right">Actions</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                {filteredReports.map((report) => (
                  <tr key={report.id} className="hover:bg-slate-50/80 transition-colors">
                    
                    {/* Report info */}
                    <td className="px-6 py-4">
                      <div className="space-y-1">
                        <span className="font-mono text-xs font-bold text-slate-400 block">
                          #{report.id}
                        </span>
                        <span 
                          onClick={() => setSelectedReport(report)}
                          className="font-bold text-slate-900 line-clamp-1 hover:text-amber-600 cursor-pointer"
                        >
                          {report.title}
                        </span>
                        <div className="flex items-center gap-1 text-xs text-slate-500">
                          <MapPin className="w-3 h-3 text-rose-500 shrink-0" />
                          <span className="truncate max-w-xs">{report.location}</span>
                        </div>
                      </div>
                    </td>

                    {/* Category */}
                    <td className="px-6 py-4 whitespace-nowrap">
                      <span className="text-xs font-medium bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md">
                        {report.category}
                      </span>
                    </td>

                    {/* Priority */}
                    <td className="px-6 py-4 whitespace-nowrap">
                      <PriorityBadge priority={report.priority} />
                    </td>

                    {/* Reporter */}
                    <td className="px-6 py-4 whitespace-nowrap">
                      <div>
                        <p className="font-semibold text-slate-800 text-xs">
                          {report.reporter_name || 'Anonymous Guest'}
                        </p>
                        <p className="text-[11px] text-slate-400">
                          {new Date(report.created_at).toLocaleDateString()}
                        </p>
                      </div>
                    </td>

                    {/* Inline Status Dropdown */}
                    <td className="px-6 py-4 whitespace-nowrap">
                      <select
                        value={report.status}
                        onChange={(e) => handleStatusSelect(report.id, e.target.value as ReportStatus)}
                        className={`text-xs font-bold rounded-lg px-2.5 py-1.5 border focus:outline-none focus:ring-2 focus:ring-amber-400 ${
                          report.status === 'pending'
                            ? 'bg-amber-50 text-amber-900 border-amber-300'
                            : report.status === 'in_progress'
                            ? 'bg-blue-50 text-blue-900 border-blue-300'
                            : 'bg-emerald-50 text-emerald-900 border-emerald-300'
                        }`}
                      >
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="resolved">Resolved</option>
                      </select>
                    </td>

                    {/* Actions */}
                    <td className="px-6 py-4 whitespace-nowrap text-right space-x-2">
                      <button
                        onClick={() => setSelectedReport(report)}
                        className="p-1.5 text-indigo-600 hover:text-indigo-800 rounded-lg hover:bg-indigo-50 transition-colors inline-block"
                        title="View Incident Details"
                      >
                        <Eye className="w-4 h-4" />
                      </button>
                      <button
                        onClick={() => handleDelete(report.id)}
                        className="p-1.5 text-rose-500 hover:text-rose-700 rounded-lg hover:bg-rose-50 transition-colors inline-block"
                        title="Delete Report"
                      >
                        <Trash2 className="w-4 h-4" />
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
