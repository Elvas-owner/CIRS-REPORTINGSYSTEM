import React from 'react';
import { LucideIcon } from 'lucide-react';

interface StatCardProps {
  title: string;
  value: number | string;
  subtitle?: string;
  icon: LucideIcon;
  colorVariant?: 'navy' | 'amber' | 'blue' | 'emerald' | 'rose' | 'purple';
  onClick?: () => void;
}

export const StatCard: React.FC<StatCardProps> = ({
  title,
  value,
  subtitle,
  icon: Icon,
  colorVariant = 'navy',
  onClick,
}) => {
  const styles = {
    navy: {
      bg: 'bg-white',
      border: 'border-slate-200 hover:border-slate-400',
      iconBg: 'bg-[#1B1931]/10 text-[#1B1931]',
      text: 'text-[#1B1931]',
    },
    amber: {
      bg: 'bg-amber-50/50',
      border: 'border-amber-200 hover:border-amber-400',
      iconBg: 'bg-amber-100 text-amber-700',
      text: 'text-amber-900',
    },
    blue: {
      bg: 'bg-blue-50/50',
      border: 'border-blue-200 hover:border-blue-400',
      iconBg: 'bg-blue-100 text-blue-700',
      text: 'text-blue-900',
    },
    emerald: {
      bg: 'bg-emerald-50/50',
      border: 'border-emerald-200 hover:border-emerald-400',
      iconBg: 'bg-emerald-100 text-emerald-700',
      text: 'text-emerald-900',
    },
    rose: {
      bg: 'bg-rose-50/50',
      border: 'border-rose-200 hover:border-rose-400',
      iconBg: 'bg-rose-100 text-rose-700',
      text: 'text-rose-900',
    },
    purple: {
      bg: 'bg-purple-50/50',
      border: 'border-purple-200 hover:border-purple-400',
      iconBg: 'bg-purple-100 text-purple-700',
      text: 'text-purple-900',
    },
  }[colorVariant];

  return (
    <div
      onClick={onClick}
      className={`${styles.bg} ${styles.border} border rounded-xl p-5 shadow-xs transition-all ${
        onClick ? 'cursor-pointer hover:shadow-md' : ''
      }`}
    >
      <div className="flex items-center justify-between">
        <div>
          <p className="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">{title}</p>
          <h3 className={`text-2xl font-bold ${styles.text}`}>{value}</h3>
          {subtitle && <p className="text-xs text-slate-400 mt-1">{subtitle}</p>}
        </div>
        <div className={`p-3 rounded-lg ${styles.iconBg}`}>
          <Icon className="w-6 h-6" />
        </div>
      </div>
    </div>
  );
};
