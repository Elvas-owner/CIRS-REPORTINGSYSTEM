import React, { useState } from 'react';
import { Report, ReportStatus } from '../types';
import { useApp } from '../context/AppContext';
import { StatusBadge } from './StatusBadge';
import { PriorityBadge } from './PriorityBadge';
import { 
  X, 
  MapPin, 
  Calendar, 
  User, 
  Mail, 
  ShieldCheck, 
  FileText, 
  Edit3, 
  Trash2, 
  ExternalLink,
  CheckCircle,
  Clock,
  Send
} from 'lucide-react';

interface ReportDetailModalProps {
  report: Report | null;
  onClose: () => void;
  onEdit?: (report: Report) => void;
}

export const ReportDetailModal: React.FC<ReportDetailModalProps> = ({ report, onClose, onEdit }) => {
  const { currentUser, updateReportStatus, deleteReport } = useApp();
  const [selectedStatus, setSelectedStatus] = useState<ReportStatus>(report?.status || 'pending');
  const [adminNote, setAdminNote] = useState(report?.admin_notes || '');
  const [isUpdating, setIsUpdating] = useState(false);

  if (!report) return null;

  const isAdminOrSuper = currentUser?.role === 'admin' || currentUser?.role === 'superadmin';
  const isOwner = currentUser?.id === report.user_id;

  const handleStatusChange = (e: React.FormEvent) => {
    e.preventDefault();
    setIsUpdating(true);
    updateReportStatus(report.id, selectedStatus, adminNote);
    setIsUpdating(false);
    onClose();
  };

  const handleDelete = () => {
    if (window.confirm(`Are you sure you want to delete report #${report.id}?`)) {
      deleteReport(report.id);
      onClose();
    }
  };

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs overflow-y-auto">
      <div className="bg-white rounded-2xl max-w-3xl w-full shadow-2xl overflow-hidden my-8 fade-in border border-slate-200">
        
        {/* Header */}
        <div className="bg-[#1B1931] text-white p-6 flex items-start justify-between">
          <div>
            <div className="flex items-center gap-2 mb-2">
              <span className="bg-amber-400 text-slate-950 font-mono text-xs font-bold px-2 py-0.5 rounded">
                #{report.id}
              </span>
              <StatusBadge status={report.status} />
              <PriorityBadge priority={report.priority} />
            </div>
            <h2 className="text-xl font-bold text-white tracking-tight">{report.title}</h2>
          </div>
          <button
            onClick={onClose}
            className="text-slate-400 hover:text-white p-1 rounded-lg bg-white/5 hover:bg-white/10 transition-colors"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Content Body */}
        <div className="p-6 space-y-6 max-h-[75vh] overflow-y-auto">
          
          {/* Main Image if available */}
          {report.image && (
            <div className="rounded-xl overflow-hidden border border-slate-200 bg-slate-100 max-h-80 flex items-center justify-center">
              <img
                src={report.image}
                alt={report.title}
                className="w-full h-full object-cover max-h-80"
                referrerPolicy="no-referrer"
              />
            </div>
          )}

          {/* Incident Description */}
          <div>
            <h3 className="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2 flex items-center gap-1.5">
              <FileText className="w-4 h-4 text-slate-500" />
              Incident Details
            </h3>
            <div className="p-4 bg-slate-50 rounded-xl border border-slate-200 text-slate-800 text-sm leading-relaxed whitespace-pre-wrap">
              {report.description}
            </div>
          </div>

          {/* Location & Metadata Grid */}
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            
            {/* Location Box */}
            <div className="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
              <div className="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500">
                <MapPin className="w-4 h-4 text-rose-500" />
                Reported Location
              </div>
              <p className="text-sm font-semibold text-slate-800">{report.location}</p>
              {report.latitude && report.longitude && (
                <div className="pt-2 flex items-center justify-between text-xs text-slate-500 border-t border-slate-200">
                  <span>GPS: {report.latitude.toFixed(4)}, {report.longitude.toFixed(4)}</span>
                  <a
                    href={`https://maps.google.com/?q=${report.latitude},${report.longitude}`}
                    target="_blank"
                    rel="noreferrer"
                    className="text-amber-600 hover:text-amber-700 font-semibold flex items-center gap-1"
                  >
                    Open in Maps <ExternalLink className="w-3 h-3" />
                  </a>
                </div>
              )}
            </div>

            {/* Reporter / Category Box */}
            <div className="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
              <div className="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500">
                <User className="w-4 h-4 text-sky-500" />
                Reporter Information
              </div>
              <p className="text-sm font-semibold text-slate-800">
                {report.reporter_name || 'Anonymous Citizen'}
              </p>
              <div className="text-xs text-slate-500 space-y-1">
                {report.reporter_email && (
                  <p className="flex items-center gap-1.5">
                    <Mail className="w-3 h-3 text-slate-400" /> {report.reporter_email}
                  </p>
                )}
                <p className="flex items-center gap-1.5">
                  <Calendar className="w-3 h-3 text-slate-400" />
                  Submitted: {new Date(report.created_at).toLocaleDateString()} at {new Date(report.created_at).toLocaleTimeString()}
                </p>
              </div>
            </div>

          </div>

          {/* Admin Notes / Assignment Section */}
          {(report.admin_notes || report.assigned_to) && (
            <div className="p-4 bg-amber-50/60 rounded-xl border border-amber-200 space-y-2">
              <div className="flex items-center justify-between">
                <span className="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-amber-900">
                  <ShieldCheck className="w-4 h-4 text-amber-600" />
                  Municipal Dispatch & Resolution
                </span>
                {report.assigned_to && (
                  <span className="text-xs bg-amber-200/70 text-amber-900 px-2 py-0.5 rounded font-medium">
                    Assigned: {report.assigned_to}
                  </span>
                )}
              </div>
              {report.admin_notes && (
                <p className="text-sm text-amber-950 font-medium">{report.admin_notes}</p>
              )}
            </div>
          )}

          {/* Admin Status Triage Box */}
          {isAdminOrSuper && (
            <form onSubmit={handleStatusChange} className="p-5 bg-slate-900 text-white rounded-xl space-y-4">
              <h4 className="text-sm font-bold text-amber-400 flex items-center gap-2">
                <ShieldCheck className="w-4 h-4" />
                Admin Incident Triage & Resolution Control
              </h4>
              
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-semibold text-slate-300 mb-1.5">Change Status</label>
                  <select
                    value={selectedStatus}
                    onChange={(e) => setSelectedStatus(e.target.value as ReportStatus)}
                    className="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-sm text-white focus:ring-2 focus:ring-amber-400 focus:outline-none"
                  >
                    <option value="pending">Pending Review</option>
                    <option value="in_progress">In Progress (Crew Dispatched)</option>
                    <option value="resolved">Resolved / Completed</option>
                  </select>
                </div>

                <div>
                  <label className="block text-xs font-semibold text-slate-300 mb-1.5">Action Notes / Crew Updates</label>
                  <input
                    type="text"
                    value={adminNote}
                    onChange={(e) => setAdminNote(e.target.value)}
                    placeholder="e.g. Dispatched asphalt patch team..."
                    className="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-sm text-white focus:ring-2 focus:ring-amber-400 focus:outline-none"
                  />
                </div>
              </div>

              <div className="flex justify-end gap-2 pt-2">
                <button
                  type="submit"
                  disabled={isUpdating}
                  className="bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold px-4 py-2 rounded-lg text-sm transition-colors flex items-center gap-1.5"
                >
                  <Send className="w-4 h-4" />
                  Save Status & Log Action
                </button>
              </div>
            </form>
          )}

        </div>

        {/* Modal Footer Actions */}
        <div className="bg-slate-50 border-t border-slate-200 px-6 py-4 flex flex-wrap items-center justify-between gap-3">
          <div className="flex items-center gap-2">
            {(isOwner || isAdminOrSuper) && onEdit && (
              <button
                onClick={() => {
                  onEdit(report);
                  onClose();
                }}
                className="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-100 transition-colors"
              >
                <Edit3 className="w-3.5 h-3.5" />
                Edit Report
              </button>
            )}

            {(isOwner || isAdminOrSuper) && (
              <button
                onClick={handleDelete}
                className="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-rose-600 bg-white border border-rose-200 rounded-lg hover:bg-rose-50 transition-colors"
              >
                <Trash2 className="w-3.5 h-3.5" />
                Delete
              </button>
            )}
          </div>

          <button
            onClick={onClose}
            className="px-4 py-2 text-sm font-semibold text-slate-700 bg-slate-200 hover:bg-slate-300 rounded-lg transition-colors"
          >
            Close
          </button>
        </div>

      </div>
    </div>
  );
};
