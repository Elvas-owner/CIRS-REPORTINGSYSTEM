import React from 'react';
import { useApp } from '../context/AppContext';
import { Building2, MapPin, Mail, Phone, Heart } from 'lucide-react';

export const Footer: React.FC = () => {
  const { navigateTo } = useApp();

  return (
    <footer className="bg-[#1B1931] text-slate-300 pt-12 border-t border-slate-800">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          
          {/* Brand Info */}
          <div>
            <div className="flex items-center gap-2.5 mb-4">
              <div className="w-10 h-10 rounded-lg bg-amber-400 flex items-center justify-center">
                <Building2 className="w-6 h-6 text-[#1B1931]" />
              </div>
              <span className="font-extrabold text-xl text-white">CIRS</span>
            </div>
            <p className="text-sm text-slate-300 leading-relaxed mb-4">
              Empowering citizens and municipal teams to report, triage, and resolve local infrastructure issues in real-time.
            </p>
            <div className="flex items-center gap-2 text-xs text-amber-400 font-semibold">
              <span className="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
              CIRS Municipal Service Portal Live
            </div>
          </div>

          {/* Quick Links */}
          <div>
            <h4 className="text-white font-bold text-sm uppercase tracking-wider mb-4">Quick Links</h4>
            <ul className="space-y-2.5 text-sm">
              <li>
                <button onClick={() => navigateTo('landing')} className="hover:text-amber-400 transition-colors">
                  Home
                </button>
              </li>
              <li>
                <button onClick={() => navigateTo('about')} className="hover:text-amber-400 transition-colors">
                  About the Platform
                </button>
              </li>
              <li>
                <button onClick={() => navigateTo('contact')} className="hover:text-amber-400 transition-colors">
                  Contact & Hotlines
                </button>
              </li>
              <li>
                <button onClick={() => navigateTo('guest_dashboard')} className="hover:text-amber-400 transition-colors">
                  Guest Incident Portal
                </button>
              </li>
              <li>
                <button onClick={() => navigateTo('login')} className="hover:text-amber-400 transition-colors">
                  Staff & Citizen Login
                </button>
              </li>
            </ul>
          </div>

          {/* Infrastructure Categories */}
          <div>
            <h4 className="text-white font-bold text-sm uppercase tracking-wider mb-4">Categories</h4>
            <ul className="space-y-2 text-xs text-slate-400">
              <li className="flex items-center gap-1.5">• Road Potholes & Pavement</li>
              <li className="flex items-center gap-1.5">• Streetlight & Electrical Outage</li>
              <li className="flex items-center gap-1.5">• Main Water Leaks & Drainage</li>
              <li className="flex items-center gap-1.5">• Illegal Waste Dumping</li>
              <li className="flex items-center gap-1.5">• Traffic Signals & Public Safety</li>
            </ul>
          </div>

          {/* Contact Details */}
          <div>
            <h4 className="text-white font-bold text-sm uppercase tracking-wider mb-4">Municipal Office</h4>
            <div className="space-y-3 text-sm text-slate-300">
              <div className="flex items-start gap-2.5">
                <MapPin className="w-4 h-4 text-amber-400 shrink-0 mt-0.5" />
                <span>Cebu City Hall Complex, Cebu City, Philippines</span>
              </div>
              <div className="flex items-center gap-2.5">
                <Mail className="w-4 h-4 text-amber-400 shrink-0" />
                <span>contact@cirs.community</span>
              </div>
              <div className="flex items-center gap-2.5">
                <Phone className="w-4 h-4 text-amber-400 shrink-0" />
                <span>+63 966 315 9555 / 24/7 Hotline: 911</span>
              </div>
            </div>
          </div>

        </div>
      </div>

      {/* Bottom Bar */}
      <div className="bg-[#121024] py-4 border-t border-white/5 text-center text-xs text-slate-400">
        <div className="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
          <p>© 2026 Community Infrastructure Reporting System (CIRS). All rights reserved.</p>
          <p className="flex items-center gap-1">
            Built with <Heart className="w-3 h-3 text-rose-500 fill-rose-500" /> for responsive community governance
          </p>
        </div>
      </div>
    </footer>
  );
};
