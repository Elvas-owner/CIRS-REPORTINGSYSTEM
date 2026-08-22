import React, { useState } from 'react';
import { useApp } from '../context/AppContext';
import { ReportCategory, ReportPriority } from '../types';
import { 
  Building2, 
  MapPin, 
  Camera, 
  Upload, 
  Send, 
  Navigation, 
  AlertCircle, 
  CheckCircle, 
  Sparkles,
  ArrowLeft,
  X,
  Image as ImageIcon
} from 'lucide-react';

const SAMPLE_PHOTOS = [
  { label: 'Pothole', url: 'https://images.unsplash.com/photo-1515162816999-a0c47dc192f7?auto=format&fit=crop&w=800&q=80' },
  { label: 'Streetlight', url: 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=800&q=80' },
  { label: 'Water Leak', url: 'https://images.unsplash.com/photo-1584467735871-8e85353a8413?auto=format&fit=crop&w=800&q=80' },
  { label: 'Sanitation', url: 'https://images.unsplash.com/photo-1530587191325-3db32d826c18?auto=format&fit=crop&w=800&q=80' },
];

export const SubmitReportPage: React.FC<{ isGuestFlow?: boolean }> = ({ isGuestFlow = false }) => {
  const { createReport, currentUser, navigateTo, showToast } = useApp();

  const [title, setTitle] = useState('');
  const [category, setCategory] = useState<ReportCategory>('Road & Pavement');
  const [priority, setPriority] = useState<ReportPriority>('Medium');
  const [description, setDescription] = useState('');
  const [location, setLocation] = useState('');
  const [latitude, setLatitude] = useState<number | undefined>(10.3157);
  const [longitude, setLongitude] = useState<number | undefined>(123.8854);
  const [image, setImage] = useState<string | null>(SAMPLE_PHOTOS[0].url);
  const [isDetectingLocation, setIsDetectingLocation] = useState(false);
  const [isSubmitting, setIsSubmitting] = useState(false);

  // GPS detection handler
  const handleDetectLocation = () => {
    setIsDetectingLocation(true);
    if ('geolocation' in navigator) {
      navigator.geolocation.getCurrentPosition(
        (position) => {
          setLatitude(position.coords.latitude);
          setLongitude(position.coords.longitude);
          setLocation(`Near Lat: ${position.coords.latitude.toFixed(4)}, Long: ${position.coords.longitude.toFixed(4)}, Cebu City`);
          setIsDetectingLocation(false);
          showToast('GPS Coordinates detected successfully!', 'success');
        },
        (error) => {
          console.warn('Geolocation error:', error);
          // Fallback realistic location
          setLatitude(10.3157);
          setLongitude(123.8854);
          setLocation('Gorordo Ave / Escario Intersection, Cebu City');
          setIsDetectingLocation(false);
          showToast('Location coordinates set to municipal district.', 'info');
        },
        { timeout: 8000 }
      );
    } else {
      setLocation('Cebu City Center, Cebu');
      setIsDetectingLocation(false);
    }
  };

  // Image upload handler
  const handleImageFile = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (file) {
      const reader = new FileReader();
      reader.onloadend = () => {
        setImage(reader.result as string);
        showToast('Photo attached.', 'info');
      };
      reader.readAsDataURL(file);
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!title || !description || !location) {
      showToast('Please fill in title, description, and location.', 'error');
      return;
    }

    setIsSubmitting(true);
    createReport({
      title,
      category,
      priority,
      description,
      location,
      latitude,
      longitude,
      image,
    });
    setIsSubmitting(false);

    if (currentUser) {
      navigateTo('track_reports');
    } else {
      navigateTo('guest_track');
    }
  };

  return (
    <div className="min-h-screen bg-slate-50 py-10">
      <div className="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        {/* Header Navigation */}
        <div className="flex items-center justify-between">
          <button
            onClick={() => {
              if (currentUser) navigateTo('user_dashboard');
              else navigateTo('guest_dashboard');
            }}
            className="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 bg-white px-3 py-1.5 rounded-lg border border-slate-200 shadow-2xs"
          >
            <ArrowLeft className="w-4 h-4" />
            <span>Back to Dashboard</span>
          </button>

          <span className="text-xs font-semibold text-slate-500">
            {currentUser ? `Reporting as: ${currentUser.name}` : 'Anonymous Guest Session'}
          </span>
        </div>

        {/* Form Card */}
        <div className="bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
          
          <div className="bg-[#1B1931] p-6 text-white flex items-start justify-between">
            <div>
              <div className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-400/20 text-amber-300 text-xs font-bold mb-2">
                <Sparkles className="w-3.5 h-3.5" />
                <span>Rapid Incident Submission</span>
              </div>
              <h1 className="text-2xl font-bold tracking-tight text-white">
                Submit Public Infrastructure Issue
              </h1>
              <p className="text-xs text-slate-300 mt-1">
                Provide accurate incident details to expedite municipal dispatch.
              </p>
            </div>
          </div>

          <form onSubmit={handleSubmit} className="p-6 sm:p-8 space-y-6">
            
            {/* Title */}
            <div>
              <label className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                Incident Title *
              </label>
              <input
                type="text"
                required
                value={title}
                onChange={(e) => setTitle(e.target.value)}
                placeholder="e.g. Deep Pothole on Osmeña Boulevard"
                className="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-amber-400 focus:outline-none"
              />
            </div>

            {/* Category & Priority Grid */}
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                  Category *
                </label>
                <select
                  value={category}
                  onChange={(e) => setCategory(e.target.value as ReportCategory)}
                  className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-amber-400 focus:outline-none bg-white"
                >
                  <option value="Road & Pavement">Road & Pavement (Potholes, Cracks)</option>
                  <option value="Streetlights & Electrical">Streetlights & Electrical Outage</option>
                  <option value="Water & Drainage">Water Leak / Drainage Clog</option>
                  <option value="Waste & Sanitation">Waste & Sanitation Hazard</option>
                  <option value="Public Safety & Traffic">Public Safety & Traffic Signals</option>
                  <option value="Parks & Recreation">Parks & Public Facilities</option>
                  <option value="Other">Other Community Hazard</option>
                </select>
              </div>

              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                  Priority Urgency *
                </label>
                <select
                  value={priority}
                  onChange={(e) => setPriority(e.target.value as ReportPriority)}
                  className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-amber-400 focus:outline-none bg-white"
                >
                  <option value="Low">Low - Cosmetic / Non-urgent</option>
                  <option value="Medium">Medium - Standard Maintenance</option>
                  <option value="High">High - Impeding Traffic / Safety</option>
                  <option value="Urgent">Urgent - Immediate Danger / Hazard</option>
                </select>
              </div>
            </div>

            {/* Description */}
            <div>
              <label className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                Detailed Description *
              </label>
              <textarea
                required
                rows={4}
                value={description}
                onChange={(e) => setDescription(e.target.value)}
                placeholder="Describe the severity, exact landmark, size of damage, or hazard to pedestrian/vehicular traffic..."
                className="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-amber-400 focus:outline-none resize-none"
              />
            </div>

            {/* Location with GPS */}
            <div>
              <div className="flex items-center justify-between mb-1.5">
                <label className="block text-xs font-bold uppercase tracking-wider text-slate-700">
                  Location & Landmarks *
                </label>
                <button
                  type="button"
                  onClick={handleDetectLocation}
                  disabled={isDetectingLocation}
                  className="inline-flex items-center gap-1.5 text-xs font-bold text-amber-700 hover:text-amber-800 bg-amber-50 hover:bg-amber-100 px-2.5 py-1 rounded-lg border border-amber-200 transition-colors"
                >
                  <Navigation className={`w-3.5 h-3.5 ${isDetectingLocation ? 'animate-spin' : ''}`} />
                  <span>{isDetectingLocation ? 'Detecting...' : 'Auto-Detect Live GPS'}</span>
                </button>
              </div>
              <div className="relative">
                <div className="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-rose-500">
                  <MapPin className="w-4 h-4" />
                </div>
                <input
                  type="text"
                  required
                  value={location}
                  onChange={(e) => setLocation(e.target.value)}
                  placeholder="e.g. In front of Cebu Doctor's Hospital, Osmeña Blvd"
                  className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-amber-400 focus:outline-none"
                />
              </div>
              {latitude && longitude && (
                <p className="text-[11px] text-slate-400 mt-1 pl-1">
                  Geo Coordinates: {latitude.toFixed(4)}, {longitude.toFixed(4)}
                </p>
              )}
            </div>

            {/* Photo Attachment & Presets */}
            <div>
              <label className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                Attach Photographic Proof
              </label>

              <div className="space-y-3">
                {image ? (
                  <div className="relative rounded-xl overflow-hidden border border-slate-300 max-h-56 bg-slate-100 flex items-center justify-center">
                    <img src={image} alt="Report Attachment" className="w-full h-full object-cover max-h-56" referrerPolicy="no-referrer" />
                    <button
                      type="button"
                      onClick={() => setImage(null)}
                      className="absolute top-2 right-2 p-1.5 rounded-full bg-slate-900/80 text-white hover:bg-rose-600 transition-colors"
                    >
                      <X className="w-4 h-4" />
                    </button>
                  </div>
                ) : (
                  <label className="border-2 border-dashed border-slate-300 hover:border-amber-500 rounded-2xl p-6 flex flex-col items-center justify-center text-center cursor-pointer bg-slate-50/50 hover:bg-amber-50/20 transition-all">
                    <Upload className="w-8 h-8 text-slate-400 mb-2" />
                    <p className="text-xs font-semibold text-slate-700">Click to upload photo or drag and drop</p>
                    <p className="text-[11px] text-slate-400 mt-0.5">PNG, JPG up to 10MB</p>
                    <input type="file" accept="image/*" onChange={handleImageFile} className="hidden" />
                  </label>
                )}

                {/* Preset sample images */}
                <div>
                  <p className="text-[11px] text-slate-500 font-semibold mb-1.5">Or choose sample incident image:</p>
                  <div className="grid grid-cols-4 gap-2">
                    {SAMPLE_PHOTOS.map((preset, idx) => (
                      <button
                        key={idx}
                        type="button"
                        onClick={() => setImage(preset.url)}
                        className={`text-xs p-1.5 rounded-lg border text-center font-medium transition-all ${
                          image === preset.url
                            ? 'border-amber-500 bg-amber-50 text-amber-900 font-bold'
                            : 'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'
                        }`}
                      >
                        {preset.label}
                      </button>
                    ))}
                  </div>
                </div>
              </div>
            </div>

            {/* Submit Action */}
            <div className="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
              <button
                type="button"
                onClick={() => {
                  if (currentUser) navigateTo('user_dashboard');
                  else navigateTo('guest_dashboard');
                }}
                className="px-5 py-2.5 text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors"
              >
                Cancel
              </button>

              <button
                type="submit"
                disabled={isSubmitting}
                className="bg-[#1B1931] hover:bg-slate-900 text-white font-bold px-6 py-2.5 rounded-xl transition-colors flex items-center gap-2 text-sm shadow-md"
              >
                <Send className="w-4 h-4 text-amber-400" />
                <span>Submit Incident Report</span>
              </button>
            </div>

          </form>

        </div>

      </div>
    </div>
  );
};
