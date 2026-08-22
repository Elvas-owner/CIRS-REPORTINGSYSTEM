import React from 'react';
import { ReportStatus } from '../types';
import { Clock, Loader2, CheckCircle2 } from 'lucide-react';

interface StatusBadgeProps {
  status: ReportStatus;
  size?: 'sm' | 'md' | 'lg';
}

export const StatusBadge: React.FC<StatusBadgeProps> = ({ status, size = 'md' }) => {
  const config = {
    pending: {
      label: 'Pending',
      bg: 'bg-amber-100 text-amber-800 border-amber-300',
      icon: Clock,
    },
    in_progress: {
      label: 'In Progress',
      bg: 'bg-blue-100 text-blue-800 border-blue-300',
      icon: Loader2,
    },
    completed: {
      label: 'Resolved',
      bg: 'bg-emerald-100 text-emerald-800 border-emerald-300',
      icon: CheckCircle2,
    },
    resolved: {
      label: 'Resolved',
      bg: 'bg-emerald-100 text-emerald-800 border-emerald-300',
      icon: CheckCircle2,
    },
  }[status] || {
    label: status,
    bg: 'bg-gray-100 text-gray-800 border-gray-300',
    icon: Clock,
  };

  const sizeClasses = {
    sm: 'px-2 py-0.5 text-xs gap-1',
    md: 'px-2.5 py-1 text-xs font-semibold gap-1.5',
    lg: 'px-3 py-1.5 text-sm font-semibold gap-2',
  }[size];

  const IconComponent = config.icon;

  return (
    <span className={`inline-flex items-center rounded-full border ${config.bg} ${sizeClasses} whitespace-nowrap`}>
      <IconComponent className={`w-3.5 h-3.5 ${status === 'in_progress' ? 'animate-spin' : ''}`} />
      <span>{config.label}</span>
    </span>
  );
};
