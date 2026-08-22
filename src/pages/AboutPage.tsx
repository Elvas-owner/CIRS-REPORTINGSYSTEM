import React from 'react';
import { useApp } from '../context/AppContext';
import { Building2, Shield, Heart, Target, Award, Users, CheckCircle } from 'lucide-react';

export const AboutPage: React.FC = () => {
  const { navigateTo } = useApp();

  return (
    <div className="min-h-screen bg-slate-50 py-12">
      <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        {/* Header Title */}
        <div className="text-center space-y-3">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-bold">
            <Building2 className="w-4 h-4 text-amber-600" />
            <span>About CIRS Platform</span>
          </div>
          <h1 className="text-3xl sm:text-4xl font-extrabold text-[#1B1931]">
            Community Infrastructure Reporting System
          </h1>
          <p className="text-slate-600 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
            Bridging civic responsibility with municipal rapid response through transparent, real-time public incident reporting.
          </p>
        </div>

        {/* Mission & Vision Cards */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div className="bg-white p-8 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div className="w-12 h-12 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center">
              <Target className="w-6 h-6" />
            </div>
            <h2 className="text-xl font-bold text-[#1B1931]">Our Mission</h2>
            <p className="text-slate-600 text-sm leading-relaxed">
              To provide every community member with an accessible, barrier-free platform to report hazardous road conditions, broken utilities, and municipal maintenance issues, ensuring that public works departments can prioritize resources transparently and effectively.
            </p>
          </div>

          <div className="bg-white p-8 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div className="w-12 h-12 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center">
              <Shield className="w-6 h-6" />
            </div>
            <h2 className="text-xl font-bold text-[#1B1931]">Our Vision</h2>
            <p className="text-slate-600 text-sm leading-relaxed">
              A responsive, technology-enabled civic ecosystem where infrastructure hazards are resolved rapidly, public funds are allocated based on verified data, and citizens and city administrators collaborate seamlessly for safer streets.
            </p>
          </div>
        </div>

        {/* Core Pillars */}
        <div className="bg-white p-8 rounded-2xl border border-slate-200 shadow-xs space-y-6">
          <h2 className="text-2xl font-bold text-[#1B1931] text-center">Core Pillars of CIRS</h2>
          
          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div className="space-y-2">
              <div className="flex items-center gap-2 text-amber-600 font-bold text-sm">
                <CheckCircle className="w-4 h-4" />
                <span>Zero-Barrier Access</span>
              </div>
              <p className="text-xs text-slate-600 leading-relaxed">
                Guests can report urgent public safety threats without creating passwords or logins. Reports are secured via private session tracking tokens.
              </p>
            </div>

            <div className="space-y-2">
              <div className="flex items-center gap-2 text-blue-600 font-bold text-sm">
                <CheckCircle className="w-4 h-4" />
                <span>Real-Time Triage</span>
              </div>
              <p className="text-xs text-slate-600 leading-relaxed">
                Admins receive geo-tagged notifications, allowing immediate dispatch of engineering crews with precise GPS and visual photographic evidence.
              </p>
            </div>

            <div className="space-y-2">
              <div className="flex items-center gap-2 text-emerald-600 font-bold text-sm">
                <CheckCircle className="w-4 h-4" />
                <span>Full Auditability</span>
              </div>
              <p className="text-xs text-slate-600 leading-relaxed">
                Every status modification, assignment, and resolution note is permanently logged for Super Admin review and public service accountability.
              </p>
            </div>
          </div>
        </div>

        {/* Call to action */}
        <div className="text-center pt-4">
          <button
            onClick={() => navigateTo('guest_submit')}
            className="bg-[#1B1931] hover:bg-slate-900 text-white font-bold px-8 py-3.5 rounded-xl shadow-md text-sm transition-colors"
          >
            Submit an Infrastructure Report Now
          </button>
        </div>

      </div>
    </div>
  );
};
