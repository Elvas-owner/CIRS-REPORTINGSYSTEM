export type UserRole = 'superadmin' | 'admin' | 'user' | 'guest';

export type UserStatus = 'active' | 'suspended';

export interface User {
  id: string;
  name: string;
  first_name: string;
  last_name: string;
  middle_name?: string | null;
  email: string;
  username: string;
  role: UserRole;
  status: UserStatus;
  phone?: string;
  address?: string;
  created_at: string;
  last_login_at?: string;
}

export type ReportCategory = 
  | 'Road & Pavement'
  | 'Streetlights & Electrical'
  | 'Water & Drainage'
  | 'Waste & Sanitation'
  | 'Public Safety & Traffic'
  | 'Parks & Recreation'
  | 'Other';

export type ReportPriority = 'Low' | 'Medium' | 'High' | 'Urgent';

export type ReportStatus = 'pending' | 'in_progress' | 'completed' | 'resolved';

export interface Report {
  id: string;
  user_id?: string | null;
  guest_token?: string | null;
  reporter_name?: string;
  reporter_email?: string;
  reporter_phone?: string;
  title: string;
  category: ReportCategory;
  priority: ReportPriority;
  description: string;
  location: string;
  latitude?: number;
  longitude?: number;
  image?: string | null;
  status: ReportStatus;
  admin_notes?: string;
  assigned_to?: string;
  created_at: string;
  updated_at: string;
}

export interface LoginLog {
  id: string;
  user_id: string;
  user_name: string;
  email: string;
  role: UserRole;
  ip_address: string;
  device: string;
  status: 'Success' | 'Failed';
  timestamp: string;
}

export interface ReportEditLog {
  id: string;
  report_id: string;
  report_title: string;
  editor_name: string;
  editor_role: UserRole;
  action: string;
  changes: string;
  timestamp: string;
}

export interface AdminActionLog {
  id: string;
  admin_id: string;
  admin_name: string;
  action: string;
  target: string;
  timestamp: string;
}

export interface UserSettings {
  emailNotifications: boolean;
  smsAlerts: boolean;
  statusChangeUpdates: boolean;
  weeklyDigest: boolean;
  theme: 'light' | 'dark' | 'system';
  language: string;
}
