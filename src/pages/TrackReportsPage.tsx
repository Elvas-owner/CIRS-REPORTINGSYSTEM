import React, { useState } from 'react';
import { useApp } from '../context/AppContext';
import { Report, ReportStatus, ReportCategory } from '../types';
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
  Edit3, 
  Trash2, 
  ExternalLink,
  Clock, 
  CheckCircle, 
  AlertTriangle,
  ArrowRight,
  User,
  Sparkles,
  X
} from 'lucide-react';

export const TrackReportsPage: React.FC<{ isGuestTrack?: boolean }> = ({ isGuestTrack = false }) => {
  const { reports, currentUser, guestToken, navigateTo, updateReport, deleteReport, exportReportsPDF, showToast } = useApp();

  const [searchQuery, setSearchQuery] = useState('');
  const [statusFilter, setStatusFilter] = useState<string>('all');
  const [categoryFilter, setCategoryFilter] = useState<string>('all');
  const [selectedReport, setSelectedReport] = useState<Report | null>(null);
  const [editingReport, setEditingReport] = useState<Report | null>(null);

  // Edit form state
  const [editTitle, setEditTitle] = useState('');
  const [editCategory, setEditCategory] = useState<ReportCategory>('Road & Pavement');
  const [editLocation, setEditLocation] = useState('');
  const [editDescription, setEditDescription] = useState('');

  // Filter pool based on user context
  const pool = isGuestTrack || !currentUser
    ? reports.filter(r => r.guest_token === guestToken)
    : reports.filter(r => r.user_id === currentUser.id);

  const filteredReports = pool.filter(report => {
    const matchesSearch = 
      report.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
      report.location.toLowerCase().includes(searchQuery.toLowerCase()) ||
      report.id.toLowerCase().includes(searchQuery.toLowerCase());

    const matchesStatus = statusFilter === 'all' || report.status === statusFilter;
    const matchesCategory = categoryFilter === 'all' || report.category === categoryFilter;

    return matchesSearch && matchesStatus && matchesCategory;
  });

  const handleStartEdit = (rep: Report) => {
    setEditingReport(rep);
    setEditTitle(rep.title);
    setEditCategory(rep.category);
    setEditLocation(rep.location);
    setEditDescription(rep.description);
  };

  const handleSaveEdit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!editingReport) return;
    updateReport(editingReport.id, {
      title: editTitle,
      category: editCategory,
      location: editLocation,
      description: editDescription,
    });
    setEditingReport(null);
  };

  const handleDelete = (id: string) => {
    if (window.confirm(`Are you sure you want to delete report #${id}?`)) {
      deleteReport(id);
    }
  };

  return (
    <div className="min-h-screen bg-slate-50 py-8">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        {/* Header Bar */}
        <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
          <div>
            <div className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 text-xs font-bold mb-1">
              <Clock className="w-3.5 h-3.5" />
              <span>{isGuestTrack ? 'Guest Session Tracker' : 'My Citizen Reports'}</span>
            </div>
            <h1 className="text-2xl font-extrabold text-[#1B1931] tracking-tight">
              Track Infrastructure Incidents
            </h1>
            <p className="text-xs text-slate-500 mt-0.5">
              {isGuestTrack 
                ? `Tracking all incidents submitted in this browser session (Token: ${guestToken.substring(0, 10)}...)`
                : `Logged as ${currentUser?.name}. Showing your personal submission history.`}
            </p>
          </div>

          <div className="flex items-center gap-2 flex-wrap">
            <button
              onClick={() => exportReportsPDF(filteredReports)}
              className="bg-white hover:bg-slate-50 text-slate-700 font-bold px-4 py-2 rounded-xl border border-slate-300 text-xs flex items-center gap-1.5 transition-colors shadow-2xs"
            >
              <FileDown className="w-4 h-4 text-slate-500" />
              <span>Export PDF Summary</span>
            </button>

            <button
              onClick={() => {
                if (currentUser) navigateTo('submit_report');
                else navigateTo('guest_submit');
              }}
              className="bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold px-4 py-2 rounded-xl text-xs flex items-center gap-1.5 transition-colors shadow-xs"
            >
              <PlusCircle className="w-4 h-4" />
              <span>New Incident</span>
            </button>
          </div>
        </div>

        {/* Filter Controls Bar */}
        <div className="bg-white rounded-xl border border-slate-200 p-4 shadow-xs grid grid-cols-1 sm:grid-cols-3 gap-3">
          {/* Search Box */}
          <div className="relative">
            <Search className="w-4 h-4 text-slate-400 absolute left-3 top-3" />
            <input
              type="text"
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              placeholder="Search by ID, title, or location..."
              className="w-full pl-9 pr-3 py-2 text-xs rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-amber-400"
            />
          </div>

          {/* Status Filter */}
          <select
            value={statusFilter}
            onChange={(e) => setStatusFilter(e.target.value)}
            className="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white"
          >
            <option value="all">All Statuses</option>
            <option value="pending">Pending Review</option>
            <option value="in_progress">In Progress</option>
            <option value="resolved">Resolved / Completed</option>
          </select>

          {/* Category Filter */}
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
        </div>

        {/* Reports List */}
        {filteredReports.length === 0 ? (
          <div className="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-4">
            <div className="w-14 h-14 rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center mx-auto">
              <AlertTriangle className="w-7 h-7" />
            </div>
            <h3 className="text-lg font-bold text-slate-800">No Reports Found</h3>
            <p className="text-xs text-slate-500 max-w-sm mx-auto">
              {pool.length === 0 
                ? "You haven't submitted any infrastructure incident reports yet in this session."
                : "No reports matched your active filter or search query."}
            </p>
            <button
              onClick={() => {
                if (currentUser) navigateTo('submit_report');
                else navigateTo('guest_submit');
              }}
              className="inline-flex items-center gap-1.5 bg-[#1B1931] text-white font-bold px-5 py-2.5 rounded-xl text-xs shadow-sm hover:bg-slate-900 transition-colors"
            >
              <PlusCircle className="w-4 h-4 text-amber-400" />
              <span>Submit Your First Report</span>
            </button>
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            {filteredReports.map((report) => (
              <div
                key={report.id}
                className="bg-white rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition-all overflow-hidden flex flex-col justify-between"
              >
                <div>
                  {/* Card Header */}
                  <div className="p-5 border-b border-slate-100 flex items-start justify-between gap-3">
                    <div>
                      <div className="flex items-center gap-2 mb-1.5">
                        <span className="font-mono text-xs font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                          #{report.id}
                        </span>
                        <StatusBadge status={report.status} size="sm" />
                        <PriorityBadge priority={report.priority} size="sm" />
                      </div>
                      <h3 
                        onClick={() => setSelectedReport(report)}
                        className="font-bold text-slate-900 text-base line-clamp-1 hover:text-amber-600 cursor-pointer transition-colors"
                      >
                        {report.title}
                      </h3>
                    </div>

                    {report.image && (
                      <img
                        src={report.image}
                        alt=""
                        className="w-14 h-14 rounded-lg object-cover border border-slate-200 shrink-0"
                        referrerPolicy="no-referrer"
                      />
                    )}
                  </div>

                  {/* Card Body */}
                  <div className="p-5 space-y-3">
                    <p className="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                      {report.description}
                    </p>

                    <div className="space-y-1.5 text-xs text-slate-500 pt-1">
                      <div className="flex items-center gap-1.5">
                        <MapPin className="w-3.5 h-3.5 text-rose-500 shrink-0" />
                        <span className="truncate">{report.location}</span>
                      </div>
                      <div className="flex items-center gap-1.5">
                        <Calendar className="w-3.5 h-3.5 text-slate-400 shrink-0" />
                        <span>Submitted {new Date(report.created_at).toLocaleDateString()}</span>
                      </div>
                    </div>

                    {/* Timeline Tracker Pill */}
                    <div className="pt-2">
                      <div className="flex items-center justify-between text-[10px] font-bold text-slate-400 mb-1">
                        <span className={report.status !== 'pending' ? 'text-emerald-600' : 'text-amber-600'}>Received</span>
                        <span className={report.status === 'in_progress' || report.status === 'resolved' || report.status === 'completed' ? 'text-emerald-600' : ''}>Triage & Dispatch</span>
                        <span className={report.status === 'resolved' || report.status === 'completed' ? 'text-emerald-600' : ''}>Resolved</span>
                      </div>
                      <div className="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden flex">
                        <div className={`h-full ${report.status === 'pending' ? 'w-1/3 bg-amber-400' : report.status === 'in_progress' ? 'w-2/3 bg-blue-500' : 'w-full bg-emerald-500'}`}></div>
                      </div>
                    </div>
                  </div>
                </div>

                {/* Card Actions */}
                <div className="bg-slate-50 px-5 py-3 border-t border-slate-100 flex items-center justify-between">
                  <button
                    onClick={() => setSelectedReport(report)}
                    className="text-xs font-bold text-[#1B1931] hover:text-amber-600 flex items-center gap-1 transition-colors"
                  >
                    <span>View Full Details</span>
                    <ExternalLink className="w-3.5 h-3.5" />
                  </button>

                  <div className="flex items-center gap-2">
                    <button
                      onClick={() => handleStartEdit(report)}
                      className="p-1.5 text-slate-500 hover:text-slate-900 rounded-lg hover:bg-slate-200 transition-colors"
                      title="Edit Report"
                    >
                      <Edit3 className="w-4 h-4" />
                    </button>
                    <button
                      onClick={() => handleDelete(report.id)}
                      className="p-1.5 text-rose-500 hover:text-rose-700 rounded-lg hover:bg-rose-100 transition-colors"
                      title="Delete Report"
                    >
                      <Trash2 className="w-4 h-4" />
                    </button>
                  </div>
                </div>

              </div>
            ))}
          </div>
        )}

        {/* Edit Modal */}
        {editingReport && (
          <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs">
            <div className="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4 fade-in border border-slate-200">
              <div className="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 className="font-bold text-[#1B1931] text-base">Edit Report #{editingReport.id}</h3>
                <button onClick={() => setEditingReport(null)} className="text-slate-400 hover:text-slate-700">
                  <X className="w-5 h-5" />
                </button>
              </div>

              <form onSubmit={handleSaveEdit} className="space-y-3.5">
                <div>
                  <label className="block text-xs font-bold text-slate-700 mb-1">Title</label>
                  <input
                    type="text"
                    required
                    value={editTitle}
                    onChange={(e) => setEditTitle(e.target.value)}
                    className="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-400 focus:outline-none"
                  />
                </div>

                <div>
                  <label className="block text-xs font-bold text-slate-700 mb-1">Category</label>
                  <select
                    value={editCategory}
                    onChange={(e) => setEditCategory(e.target.value as ReportCategory)}
                    className="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-400 focus:outline-none bg-white"
                  >
                    <option value="Road & Pavement">Road & Pavement</option>
                    <option value="Streetlights & Electrical">Streetlights & Electrical</option>
                    <option value="Water & Drainage">Water & Drainage</option>
                    <option value="Waste & Sanitation">Waste & Sanitation</option>
                    <option value="Public Safety & Traffic">Public Safety & Traffic</option>
                    <option value="Parks & Recreation">Parks & Recreation</option>
                    <option value="Other">Other</option>
                  </select>
                </div>

                <div>
                  <label className="block text-xs font-bold text-slate-700 mb-1">Location / Landmarks</label>
                  <input
                    type="text"
                    required
                    value={editLocation}
                    onChange={(e) => setEditLocation(e.target.value)}
                    className="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-400 focus:outline-none"
                  />
                </div>

                <div>
                  <label className="block text-xs font-bold text-slate-700 mb-1">Description</label>
                  <textarea
                    required
                    rows={3}
                    value={editDescription}
                    onChange={(e) => setEditDescription(e.target.value)}
                    className="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-400 focus:outline-none resize-none"
                  />
                </div>

                <div className="pt-3 flex justify-end gap-2 border-t border-slate-100">
                  <button
                    type="button"
                    onClick={() => setEditingReport(null)}
                    className="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-lg"
                  >
                    Cancel
                  </button>
                  <button
                    type="submit"
                    className="px-5 py-2 text-xs font-bold text-slate-950 bg-amber-400 hover:bg-amber-500 rounded-lg shadow-xs"
                  >
                    Save Changes
                  </button>
                </div>
              </form>
            </div>
          </div>
        )}

        {/* Details Modal */}
        {selectedReport && (
          <ReportDetailModal
            report={selectedReport}
            onClose={() => setSelectedReport(null)}
            onEdit={handleStartEdit}
          />
        )}

      </div>
    </div>
  );
};
