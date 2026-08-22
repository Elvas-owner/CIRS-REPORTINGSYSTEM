import React from 'react';
import { useApp } from '../context/AppContext';
import { ShieldAlert, ShieldCheck, User as UserIcon, UserCheck, Sparkles } from 'lucide-react';
import { UserRole } from '../types';

export const QuickRoleSwitcher: React.FC = () => {
  const { currentUser, switchRoleDirectly, navigateTo } = useApp();

  const currentRole: UserRole = currentUser ? currentUser.role : 'guest';

  return (
    <div className="bg-[#121024] text-white border-b border-slate-700/60 px-4 py-2 text-xs">
      <div className="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
        <div className="flex items-center gap-2">
          <span className="flex items-center gap-1 font-semibold text-amber-400">
            <Sparkles className="w-3.5 h-3.5" />
            <span>Role Preview:</span>
          </span>
          <span className="text-slate-300 hidden sm:inline">
            Active: <strong className="text-white capitalize">{currentRole}</strong> {currentUser ? `(${currentUser.name})` : '(Anonymous session)'}
          </span>
        </div>

        <div className="flex items-center gap-1.5 flex-wrap">
          <button
            onClick={() => switchRoleDirectly('guest')}
            className={`px-2.5 py-1 rounded transition-colors flex items-center gap-1 font-medium ${
              currentRole === 'guest'
                ? 'bg-amber-400 text-slate-950 font-bold shadow-xs'
                : 'bg-slate-800 text-slate-300 hover:bg-slate-700 hover:text-white'
            }`}
          >
            <UserIcon className="w-3 h-3" />
            <span>Guest</span>
          </button>

          <button
            onClick={() => switchRoleDirectly('user')}
            className={`px-2.5 py-1 rounded transition-colors flex items-center gap-1 font-medium ${
              currentRole === 'user'
                ? 'bg-amber-400 text-slate-950 font-bold shadow-xs'
                : 'bg-slate-800 text-slate-300 hover:bg-slate-700 hover:text-white'
            }`}
          >
            <UserCheck className="w-3 h-3" />
            <span>Citizen User</span>
          </button>

          <button
            onClick={() => switchRoleDirectly('admin')}
            className={`px-2.5 py-1 rounded transition-colors flex items-center gap-1 font-medium ${
              currentRole === 'admin'
                ? 'bg-amber-400 text-slate-950 font-bold shadow-xs'
                : 'bg-slate-800 text-slate-300 hover:bg-slate-700 hover:text-white'
            }`}
          >
            <ShieldCheck className="w-3 h-3" />
            <span>Admin</span>
          </button>

          <button
            onClick={() => switchRoleDirectly('superadmin')}
            className={`px-2.5 py-1 rounded transition-colors flex items-center gap-1 font-medium ${
              currentRole === 'superadmin'
                ? 'bg-amber-400 text-slate-950 font-bold shadow-xs'
                : 'bg-slate-800 text-slate-300 hover:bg-slate-700 hover:text-white'
            }`}
          >
            <ShieldAlert className="w-3 h-3" />
            <span>Super Admin</span>
          </button>

          <button
            onClick={() => navigateTo('landing')}
            className="ml-2 px-2 py-1 text-slate-400 hover:text-white underline"
          >
            Home
          </button>
        </div>
      </div>
    </div>
  );
};
