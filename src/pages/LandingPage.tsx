import React from 'react';
import { useApp } from '../context/AppContext';
import { 
  Building2, 
  ArrowRight, 
  ShieldCheck, 
  Clock, 
  MapPin, 
  BarChart3, 
  CheckCircle2, 
  FileText, 
  Camera, 
  Users, 
  Search,
  Sparkles
} from 'lucide-react';

export const LandingPage: React.FC = () => {
  const { navigateTo, reports } = useApp();

  const totalReportsCount = reports.length;
  const resolvedCount = reports.filter(r => r.status === 'resolved' || r.status === 'completed').length;

  return (
    <div className="min-h-screen bg-white">
      
      {/* Hero Section */}
      <section className="relative overflow-hidden bg-gradient-to-b from-slate-50 via-white to-slate-50 py-16 lg:py-24 border-b border-slate-200/80">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            {/* Left Column: Heading & CTAs */}
            <div className="lg:col-span-7 space-y-6">
              <div className="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-amber-100/80 border border-amber-300/80 text-[#1B1931] text-xs font-bold">
                <Sparkles className="w-3.5 h-3.5 text-amber-600" />
                <span>Municipal Infrastructure Intelligence & Public Reporting</span>
              </div>

              <h1 className="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-[#1B1931] tracking-tight leading-[1.15]">
                Empower Your <span className="text-amber-500 underline decoration-amber-300 decoration-wavy underline-offset-8">Community</span>
              </h1>

              <p className="text-lg text-slate-600 max-w-2xl leading-relaxed">
                Report potholes, broken streetlights, water pipeline bursts, and sanitation hazards directly to municipal response teams in real-time.
              </p>

              <div className="pt-2 flex flex-wrap items-center gap-4">
                <button
                  onClick={() => navigateTo('guest_submit')}
                  className="bg-[#1B1931] hover:bg-[#121024] text-white font-bold px-6 py-3.5 rounded-xl shadow-lg shadow-[#1B1931]/15 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 text-base"
                >
                  <span>Submit Incident Now</span>
                  <ArrowRight className="w-4 h-4 text-amber-400" />
                </button>

                <button
                  onClick={() => navigateTo('guest_track')}
                  className="bg-white hover:bg-slate-50 text-[#1B1931] font-bold px-6 py-3.5 rounded-xl border-2 border-slate-300 hover:border-[#1B1931] transition-all flex items-center gap-2 text-base"
                >
                  <Search className="w-4 h-4 text-amber-500" />
                  <span>Track Existing Report</span>
                </button>

                <button
                  onClick={() => navigateTo('register')}
                  className="text-sm font-semibold text-slate-600 hover:text-[#1B1931] underline underline-offset-4 px-2"
                >
                  Create Citizen Account →
                </button>
              </div>

              {/* Trust Indicators */}
              <div className="pt-6 grid grid-cols-3 gap-4 border-t border-slate-200/80 text-slate-700">
                <div>
                  <p className="text-2xl font-extrabold text-[#1B1931]">10,000+</p>
                  <p className="text-xs text-slate-500 font-medium">Reports Resolved</p>
                </div>
                <div>
                  <p className="text-2xl font-extrabold text-[#1B1931]">500+</p>
                  <p className="text-xs text-slate-500 font-medium">Barangays Served</p>
                </div>
                <div>
                  <p className="text-2xl font-extrabold text-[#1B1931]">98.4%</p>
                  <p className="text-xs text-slate-500 font-medium">Citizen Satisfaction</p>
                </div>
              </div>
            </div>

            {/* Right Column: Interactive Visual Showcase */}
            <div className="lg:col-span-5">
              <div className="relative mx-auto max-w-md bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                <div className="bg-[#1B1931] px-5 py-4 flex items-center justify-between text-white">
                  <div className="flex items-center gap-2">
                    <span className="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>
                    <span className="w-3 h-3 rounded-full bg-amber-500 inline-block"></span>
                    <span className="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>
                    <span className="text-xs font-mono text-slate-300 ml-2">Live Incident Dispatch</span>
                  </div>
                  <span className="text-[10px] bg-amber-400 text-slate-950 font-bold px-2 py-0.5 rounded">Active</span>
                </div>

                <div className="p-5 space-y-4">
                  <div className="p-3 bg-amber-50 rounded-xl border border-amber-200 flex items-start gap-3">
                    <div className="p-2 rounded-lg bg-amber-200/80 text-amber-900 shrink-0">
                      <Camera className="w-5 h-5" />
                    </div>
                    <div>
                      <p className="text-xs font-bold text-amber-950">Photo & GPS Detection</p>
                      <p className="text-xs text-amber-800">Automatic geo-tagging pinpoints road hazards instantly</p>
                    </div>
                  </div>

                  <div className="p-3 bg-blue-50 rounded-xl border border-blue-200 flex items-start gap-3">
                    <div className="p-2 rounded-lg bg-blue-200/80 text-blue-900 shrink-0">
                      <Clock className="w-5 h-5" />
                    </div>
                    <div>
                      <p className="text-xs font-bold text-blue-950">Real-Time Status Updates</p>
                      <p className="text-xs text-blue-800">Track triage from Pending to Crew Dispatched & Resolved</p>
                    </div>
                  </div>

                  <div className="p-3 bg-emerald-50 rounded-xl border border-emerald-200 flex items-start gap-3">
                    <div className="p-2 rounded-lg bg-emerald-200/80 text-emerald-900 shrink-0">
                      <ShieldCheck className="w-5 h-5" />
                    </div>
                    <div>
                      <p className="text-xs font-bold text-emerald-950">Direct Municipal Dispatch</p>
                      <p className="text-xs text-emerald-800">Public Works & Electrical Units assigned immediately</p>
                    </div>
                  </div>

                  <button
                    onClick={() => navigateTo('guest_submit')}
                    className="w-full py-3 bg-[#1B1931] hover:bg-slate-900 text-white font-bold text-sm rounded-xl text-center shadow-md transition-colors"
                  >
                    Quick Incident Report (No Login Needed)
                  </button>
                </div>
              </div>
            </div>

          </div>
        </div>
      </section>

      {/* Why Choose CIRS Section */}
      <section className="py-16 bg-[#1B1931] text-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h2 className="text-3xl font-extrabold tracking-tight mb-4">
            Why Communities Rely on CIRS
          </h2>
          <p className="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base mb-12">
            A unified municipal technology stack bridging everyday citizens with city engineering and emergency crews.
          </p>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
            <div className="bg-white/5 border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-colors">
              <div className="w-12 h-12 rounded-xl bg-amber-400 text-slate-950 flex items-center justify-center font-bold mb-4">
                <FileText className="w-6 h-6" />
              </div>
              <h3 className="text-lg font-bold text-white mb-2">Easy Reporting</h3>
              <p className="text-slate-300 text-xs leading-relaxed">
                Submit incidents in seconds with photo proof, automatic GPS coordinate fetching, and priority classification.
              </p>
            </div>

            <div className="bg-white/5 border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-colors">
              <div className="w-12 h-12 rounded-xl bg-blue-400 text-slate-950 flex items-center justify-center font-bold mb-4">
                <Search className="w-6 h-6" />
              </div>
              <h3 className="text-lg font-bold text-white mb-2">Real-Time Tracking</h3>
              <p className="text-slate-300 text-xs leading-relaxed">
                Follow your report from initial intake to field crew assignment, live timeline changes, and resolution notes.
              </p>
            </div>

            <div className="bg-white/5 border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-colors">
              <div className="w-12 h-12 rounded-xl bg-emerald-400 text-slate-950 flex items-center justify-center font-bold mb-4">
                <ShieldCheck className="w-6 h-6" />
              </div>
              <h3 className="text-lg font-bold text-white mb-2">Admin Triage</h3>
              <p className="text-slate-300 text-xs leading-relaxed">
                Empowers municipal staff with role-based routing, instant status updating, and field team dispatch logs.
              </p>
            </div>

            <div className="bg-white/5 border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-colors">
              <div className="w-12 h-12 rounded-xl bg-purple-400 text-slate-950 flex items-center justify-center font-bold mb-4">
                <BarChart3 className="w-6 h-6" />
              </div>
              <h3 className="text-lg font-bold text-white mb-2">Data & Analytics</h3>
              <p className="text-slate-300 text-xs leading-relaxed">
                Comprehensive heatmaps and audit logs allow city planners to optimize maintenance budgets and response times.
              </p>
            </div>
          </div>
        </div>
      </section>

      {/* How CIRS Works Section */}
      <section className="py-16 bg-slate-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center max-w-2xl mx-auto mb-12">
            <h2 className="text-3xl font-extrabold text-[#1B1931] tracking-tight">How CIRS Works</h2>
            <p className="text-slate-600 text-sm mt-2">
              Simple 4-step workflow connecting citizens directly to local government responders.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs relative">
              <span className="text-3xl font-extrabold text-amber-500/30 absolute top-4 right-4">01</span>
              <div className="w-10 h-10 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center font-bold mb-3">
                <Camera className="w-5 h-5" />
              </div>
              <h4 className="font-bold text-[#1B1931] mb-1.5">1. Report Issue</h4>
              <p className="text-xs text-slate-500 leading-relaxed">
                Upload a photo, capture GPS location, and describe the road or infrastructure defect.
              </p>
            </div>

            <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs relative">
              <span className="text-3xl font-extrabold text-blue-500/30 absolute top-4 right-4">02</span>
              <div className="w-10 h-10 rounded-lg bg-blue-100 text-blue-800 flex items-center justify-center font-bold mb-3">
                <CheckCircle2 className="w-5 h-5" />
              </div>
              <h4 className="font-bold text-[#1B1931] mb-1.5">2. Verify & Triage</h4>
              <p className="text-xs text-slate-500 leading-relaxed">
                City operations staff inspects the report, assigns priority, and alerts the relevant field department.
              </p>
            </div>

            <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs relative">
              <span className="text-3xl font-extrabold text-purple-500/30 absolute top-4 right-4">03</span>
              <div className="w-10 h-10 rounded-lg bg-purple-100 text-purple-800 flex items-center justify-center font-bold mb-3">
                <Clock className="w-5 h-5" />
              </div>
              <h4 className="font-bold text-[#1B1931] mb-1.5">3. Field Crew Dispatch</h4>
              <p className="text-xs text-slate-500 leading-relaxed">
                Work crews execute the repair (asphalt paving, pipeline sealing, electrical re-wiring).
              </p>
            </div>

            <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs relative">
              <span className="text-3xl font-extrabold text-emerald-500/30 absolute top-4 right-4">04</span>
              <div className="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold mb-3">
                <Users className="w-5 h-5" />
              </div>
              <h4 className="font-bold text-[#1B1931] mb-1.5">4. Safe Community</h4>
              <p className="text-xs text-slate-500 leading-relaxed">
                Incident marked as Resolved, public tracker updated, and resolution photo logged into system history.
              </p>
            </div>
          </div>
        </div>
      </section>

      {/* Call to Action Banner */}
      <section className="bg-gradient-to-r from-[#1B1931] to-[#252244] py-14 text-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
          <h3 className="text-2xl sm:text-3xl font-bold tracking-tight">
            Ready to make your neighborhood safer and cleaner?
          </h3>
          <p className="text-slate-300 max-w-xl mx-auto text-sm">
            Join thousands of active citizens and municipal teams working hand-in-hand.
          </p>
          <div className="flex flex-wrap items-center justify-center gap-4 pt-2">
            <button
              onClick={() => navigateTo('guest_submit')}
              className="bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold px-6 py-3 rounded-xl transition-all shadow-md text-sm"
            >
              Submit an Incident Report
            </button>
            <button
              onClick={() => navigateTo('register')}
              className="bg-white/10 hover:bg-white/20 text-white font-semibold px-6 py-3 rounded-xl border border-white/20 transition-all text-sm"
            >
              Create Free Account
            </button>
          </div>
        </div>
      </section>

    </div>
  );
};
