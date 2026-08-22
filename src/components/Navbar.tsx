import React, { useState } from 'react';
import { useApp } from '../context/AppContext';
import { 
  Building2, 
  Menu, 
  X, 
  PlusCircle, 
  Search, 
  LayoutDashboard, 
  FileText, 
  User as UserIcon, 
  Settings, 
  LogOut, 
  ShieldCheck, 
  ShieldAlert,
  Users,
  Activity,
  ChevronDown
} from 'lucide-react';

export const Navbar: React.FC = () => {
  const { currentUser, isGuest, currentPage, navigateTo, logout } = useApp();
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const [userDropdownOpen, setUserDropdownOpen] = useState(false);

  const isActive = (page: string) => currentPage === page;

  return (
    <nav className="bg-[#1B1931] text-white sticky top-0 z-40 shadow-md">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex items-center justify-between h-20">
          
          {/* Brand Logo & Name */}
          <div 
            onClick={() => {
              if (currentUser?.role === 'superadmin') navigateTo('superadmin_dashboard');
              else if (currentUser?.role === 'admin') navigateTo('admin_dashboard');
              else if (currentUser?.role === 'user') navigateTo('user_dashboard');
              else navigateTo('landing');
            }}
            className="flex items-center gap-3 cursor-pointer group"
          >
            <div className="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center shadow-md group-hover:scale-105 transition-transform">
              <Building2 className="w-7 h-7 text-[#1B1931]" />
            </div>
            <div>
              <span className="font-extrabold text-lg sm:text-xl tracking-tight text-white flex items-center gap-1.5">
                CIRS
                <span className="text-amber-400 text-xs px-2 py-0.5 rounded-full bg-amber-400/10 font-bold border border-amber-400/30">
                  v2.0
                </span>
              </span>
              <p className="text-[11px] text-slate-300 font-medium hidden md:block tracking-wide">
                Community Infrastructure Reporting System
              </p>
            </div>
          </div>

          {/* Desktop Navigation Links */}
          <div className="hidden lg:flex items-center gap-1">
            {/* Public/Guest Navigation */}
            {isGuest && (
              <>
                <button
                  onClick={() => navigateTo('landing')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors ${
                    isActive('landing') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  Home
                </button>
                <button
                  onClick={() => navigateTo('about')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors ${
                    isActive('about') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  About
                </button>
                <button
                  onClick={() => navigateTo('contact')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors ${
                    isActive('contact') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  Contact
                </button>
                <button
                  onClick={() => navigateTo('guest_dashboard')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors ${
                    isActive('guest_dashboard') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  Guest Dashboard
                </button>
                <button
                  onClick={() => navigateTo('guest_track')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors flex items-center gap-1.5 ${
                    isActive('guest_track') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  <Search className="w-4 h-4" />
                  Track Reports
                </button>
              </>
            )}

            {/* Citizen User Navigation */}
            {currentUser?.role === 'user' && (
              <>
                <button
                  onClick={() => navigateTo('user_dashboard')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors flex items-center gap-1.5 ${
                    isActive('user_dashboard') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  <LayoutDashboard className="w-4 h-4" />
                  Dashboard
                </button>
                <button
                  onClick={() => navigateTo('submit_report')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors flex items-center gap-1.5 ${
                    isActive('submit_report') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  <PlusCircle className="w-4 h-4 text-amber-400" />
                  Submit Incident
                </button>
                <button
                  onClick={() => navigateTo('track_reports')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors flex items-center gap-1.5 ${
                    isActive('track_reports') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  <FileText className="w-4 h-4" />
                  My Reports
                </button>
              </>
            )}

            {/* Admin Navigation */}
            {currentUser?.role === 'admin' && (
              <>
                <button
                  onClick={() => navigateTo('admin_dashboard')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors flex items-center gap-1.5 ${
                    isActive('admin_dashboard') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  <LayoutDashboard className="w-4 h-4" />
                  Admin Overview
                </button>
                <button
                  onClick={() => navigateTo('admin_reports')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors flex items-center gap-1.5 ${
                    isActive('admin_reports') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  <FileText className="w-4 h-4" />
                  Manage Reports
                </button>
                <button
                  onClick={() => navigateTo('admin_users')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors flex items-center gap-1.5 ${
                    isActive('admin_users') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  <Users className="w-4 h-4" />
                  Citizen Registry
                </button>
              </>
            )}

            {/* Super Admin Navigation */}
            {currentUser?.role === 'superadmin' && (
              <>
                <button
                  onClick={() => navigateTo('superadmin_dashboard')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors flex items-center gap-1.5 ${
                    isActive('superadmin_dashboard') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  <LayoutDashboard className="w-4 h-4" />
                  Super Dashboard
                </button>
                <button
                  onClick={() => navigateTo('superadmin_accounts')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors flex items-center gap-1.5 ${
                    isActive('superadmin_accounts') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  <ShieldCheck className="w-4 h-4" />
                  Admin Accounts
                </button>
                <button
                  onClick={() => navigateTo('superadmin_logs')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors flex items-center gap-1.5 ${
                    isActive('superadmin_logs') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  <Activity className="w-4 h-4" />
                  System Logs
                </button>
                <button
                  onClick={() => navigateTo('superadmin_settings')}
                  className={`px-3 py-2 text-sm font-medium rounded-lg transition-colors flex items-center gap-1.5 ${
                    isActive('superadmin_settings') ? 'text-amber-400 bg-white/10' : 'text-slate-200 hover:text-white hover:bg-white/5'
                  }`}
                >
                  <Settings className="w-4 h-4" />
                  Settings
                </button>
              </>
            )}
          </div>

          {/* Right Action Area */}
          <div className="hidden lg:flex items-center gap-3">
            {isGuest ? (
              <>
                <button
                  onClick={() => navigateTo('guest_submit')}
                  className="bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold px-4 py-2 rounded-lg text-sm shadow-sm transition-all flex items-center gap-1.5"
                >
                  <PlusCircle className="w-4 h-4" />
                  Submit as Guest
                </button>
                <button
                  onClick={() => navigateTo('login')}
                  className="bg-white/10 hover:bg-white/20 text-white font-medium px-4 py-2 rounded-lg text-sm transition-colors border border-white/20"
                >
                  Sign In
                </button>
                <button
                  onClick={() => navigateTo('register')}
                  className="bg-white hover:bg-slate-100 text-[#1B1931] font-bold px-4 py-2 rounded-lg text-sm transition-colors"
                >
                  Register
                </button>
              </>
            ) : (
              <div className="relative">
                <button
                  onClick={() => setUserDropdownOpen(!userDropdownOpen)}
                  className="flex items-center gap-3 bg-white/10 hover:bg-white/15 px-3.5 py-2 rounded-xl border border-white/20 transition-all text-left"
                >
                  <div className="w-8 h-8 rounded-lg bg-amber-400 text-slate-950 flex items-center justify-center font-bold text-sm">
                    {currentUser?.first_name[0]}
                  </div>
                  <div>
                    <p className="text-xs font-bold leading-tight">{currentUser?.name}</p>
                    <p className="text-[10px] text-amber-400 uppercase tracking-wider font-semibold">{currentUser?.role}</p>
                  </div>
                  <ChevronDown className="w-4 h-4 text-slate-400 ml-1" />
                </button>

                {userDropdownOpen && (
                  <div className="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-slate-200 py-2 text-slate-800 z-50 fade-in">
                    <div className="px-4 py-2 border-b border-slate-100">
                      <p className="text-xs text-slate-500">Signed in as</p>
                      <p className="text-sm font-bold text-slate-900 truncate">{currentUser?.email}</p>
                    </div>

                    {currentUser?.role === 'user' && (
                      <>
                        <button
                          onClick={() => { navigateTo('user_profile'); setUserDropdownOpen(false); }}
                          className="w-full px-4 py-2 text-left text-sm hover:bg-slate-50 flex items-center gap-2"
                        >
                          <UserIcon className="w-4 h-4 text-slate-500" />
                          My Profile
                        </button>
                        <button
                          onClick={() => { navigateTo('user_settings'); setUserDropdownOpen(false); }}
                          className="w-full px-4 py-2 text-left text-sm hover:bg-slate-50 flex items-center gap-2"
                        >
                          <Settings className="w-4 h-4 text-slate-500" />
                          Account Settings
                        </button>
                      </>
                    )}

                    {currentUser?.role === 'admin' && (
                      <button
                        onClick={() => { navigateTo('admin_profile'); setUserDropdownOpen(false); }}
                        className="w-full px-4 py-2 text-left text-sm hover:bg-slate-50 flex items-center gap-2"
                      >
                        <UserIcon className="w-4 h-4 text-slate-500" />
                        Admin Profile
                      </button>
                    )}

                    {currentUser?.role === 'superadmin' && (
                      <button
                        onClick={() => { navigateTo('superadmin_settings'); setUserDropdownOpen(false); }}
                        className="w-full px-4 py-2 text-left text-sm hover:bg-slate-50 flex items-center gap-2"
                      >
                        <Settings className="w-4 h-4 text-slate-500" />
                        System Configurations
                      </button>
                    )}

                    <div className="border-t border-slate-100 my-1"></div>

                    <button
                      onClick={() => { logout(); setUserDropdownOpen(false); }}
                      className="w-full px-4 py-2 text-left text-sm text-rose-600 hover:bg-rose-50 flex items-center gap-2 font-medium"
                    >
                      <LogOut className="w-4 h-4" />
                      Sign Out
                    </button>
                  </div>
                )}
              </div>
            )}
          </div>

          {/* Mobile menu toggle button */}
          <div className="flex lg:hidden items-center gap-2">
            <button
              onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
              className="p-2 rounded-lg bg-white/10 text-white hover:bg-white/20"
            >
              {mobileMenuOpen ? <X className="w-6 h-6" /> : <Menu className="w-6 h-6" />}
            </button>
          </div>

        </div>
      </div>

      {/* Mobile dropdown menu */}
      {mobileMenuOpen && (
        <div className="lg:hidden bg-[#16142a] border-t border-white/10 px-4 pt-3 pb-6 space-y-2 fade-in">
          {isGuest ? (
            <>
              <button
                onClick={() => { navigateTo('landing'); setMobileMenuOpen(false); }}
                className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
              >
                Home
              </button>
              <button
                onClick={() => { navigateTo('about'); setMobileMenuOpen(false); }}
                className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
              >
                About
              </button>
              <button
                onClick={() => { navigateTo('contact'); setMobileMenuOpen(false); }}
                className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
              >
                Contact
              </button>
              <button
                onClick={() => { navigateTo('guest_dashboard'); setMobileMenuOpen(false); }}
                className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
              >
                Guest Dashboard
              </button>
              <button
                onClick={() => { navigateTo('guest_track'); setMobileMenuOpen(false); }}
                className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
              >
                Track Reports
              </button>
              <div className="pt-2 flex flex-col gap-2">
                <button
                  onClick={() => { navigateTo('guest_submit'); setMobileMenuOpen(false); }}
                  className="w-full bg-amber-400 text-slate-950 font-bold py-2.5 rounded-lg text-sm text-center"
                >
                  Submit Issue as Guest
                </button>
                <div className="grid grid-cols-2 gap-2">
                  <button
                    onClick={() => { navigateTo('login'); setMobileMenuOpen(false); }}
                    className="w-full bg-white/10 text-white font-medium py-2 rounded-lg text-sm border border-white/20"
                  >
                    Sign In
                  </button>
                  <button
                    onClick={() => { navigateTo('register'); setMobileMenuOpen(false); }}
                    className="w-full bg-white text-[#1B1931] font-bold py-2 rounded-lg text-sm"
                  >
                    Register
                  </button>
                </div>
              </div>
            </>
          ) : (
            <>
              <div className="px-3 py-2 bg-white/5 rounded-lg mb-2 flex items-center gap-3">
                <div className="w-9 h-9 rounded-lg bg-amber-400 text-slate-950 flex items-center justify-center font-bold">
                  {currentUser?.first_name[0]}
                </div>
                <div>
                  <p className="text-sm font-bold">{currentUser?.name}</p>
                  <p className="text-xs text-amber-400 capitalize">{currentUser?.role}</p>
                </div>
              </div>

              {currentUser?.role === 'user' && (
                <>
                  <button
                    onClick={() => { navigateTo('user_dashboard'); setMobileMenuOpen(false); }}
                    className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
                  >
                    Dashboard
                  </button>
                  <button
                    onClick={() => { navigateTo('submit_report'); setMobileMenuOpen(false); }}
                    className="w-full text-left px-3 py-2 rounded-lg text-amber-400 hover:bg-white/10 text-sm font-medium"
                  >
                    Submit Report
                  </button>
                  <button
                    onClick={() => { navigateTo('track_reports'); setMobileMenuOpen(false); }}
                    className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
                  >
                    My Tracked Reports
                  </button>
                  <button
                    onClick={() => { navigateTo('user_profile'); setMobileMenuOpen(false); }}
                    className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
                  >
                    My Profile
                  </button>
                </>
              )}

              {currentUser?.role === 'admin' && (
                <>
                  <button
                    onClick={() => { navigateTo('admin_dashboard'); setMobileMenuOpen(false); }}
                    className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
                  >
                    Admin Dashboard
                  </button>
                  <button
                    onClick={() => { navigateTo('admin_reports'); setMobileMenuOpen(false); }}
                    className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
                  >
                    Manage Reports
                  </button>
                  <button
                    onClick={() => { navigateTo('admin_users'); setMobileMenuOpen(false); }}
                    className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
                  >
                    User Registry
                  </button>
                  <button
                    onClick={() => { navigateTo('admin_profile'); setMobileMenuOpen(false); }}
                    className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
                  >
                    Admin Profile
                  </button>
                </>
              )}

              {currentUser?.role === 'superadmin' && (
                <>
                  <button
                    onClick={() => { navigateTo('superadmin_dashboard'); setMobileMenuOpen(false); }}
                    className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
                  >
                    Super Admin Dashboard
                  </button>
                  <button
                    onClick={() => { navigateTo('superadmin_accounts'); setMobileMenuOpen(false); }}
                    className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
                  >
                    Admin Accounts
                  </button>
                  <button
                    onClick={() => { navigateTo('superadmin_logs'); setMobileMenuOpen(false); }}
                    className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
                  >
                    System Logs
                  </button>
                  <button
                    onClick={() => { navigateTo('superadmin_settings'); setMobileMenuOpen(false); }}
                    className="w-full text-left px-3 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm font-medium"
                  >
                    Settings & Permissions
                  </button>
                </>
              )}

              <button
                onClick={() => { logout(); setMobileMenuOpen(false); }}
                className="w-full mt-2 text-left px-3 py-2 rounded-lg text-rose-400 hover:bg-rose-950/40 text-sm font-medium flex items-center gap-2"
              >
                <LogOut className="w-4 h-4" />
                Sign Out
              </button>
            </>
          )}
        </div>
      )}
    </nav>
  );
};
