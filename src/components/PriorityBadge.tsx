import React from 'react';
import { ReportPriority } from '../types';
import { AlertCircle, AlertTriangle, Flame, Info } from 'lucide-react';

interface PriorityBadgeProps {
  priority: ReportPriority;
  size?: 'sm' | 'md';
}

export const PriorityBadge: React.FC<PriorityBadgeProps> = ({ priority, size = 'sm' }) => {
  const config = {
    Low: {
      bg: 'bg-slate-100 text-slate-700 border-slate-300',
      icon: Info,
    },
    Medium: {
      bg: 'bg-sky-50 text-sky-700 border-sky-300',
      icon: AlertCircle,
    },
    High: {
      bg: 'bg-orange-100 text-orange-800 border-orange-300',
      icon: AlertTriangle,
    },
    Urgent: {
      bg: 'bg-rose-100 text-rose-800 border-rose-300 font-bold',
      icon: Flame,
    },
  }[priority] || {
    bg: 'bg-gray-100 text-gray-700 border-gray-300',
    icon: Info,
  };

  const IconComp = config.icon;
  const sizeClasses = size === 'sm' ? 'px-2 py-0.5 text-xs' : 'px-2.5 py-1 text-xs font-semibold';

  return (
    <span className={`inline-flex items-center gap-1 rounded border ${config.bg} ${sizeClasses} whitespace-nowrap`}>
      <IconComp className="w-3 h-3" />
      {priority}
    </span>
  );
};
