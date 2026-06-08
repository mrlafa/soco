import { BarChart3, Bot, CalendarClock, Contact, CreditCard, Headphones, History, Home, Megaphone, MessageSquare, Network, PhoneForwarded, Settings, ShieldCheck, Users } from "lucide-react";

export const navItems = [
  { href: "/dashboard", label: "Dashboard", icon: Home },
  { href: "/cloud-telephony", label: "Cloud Telephony", icon: Network },
  { href: "/ivr", label: "IVR Builder", icon: PhoneForwarded },
  { href: "/campaigns", label: "Campaigns", icon: Megaphone },
  { href: "/contacts", label: "Customers", icon: Contact },
  { href: "/call-analytics", label: "Call Analytics", icon: BarChart3 },
  { href: "/call-history", label: "Call History", icon: History },
  { href: "/receptionist-settings", label: "Receptionist", icon: Bot },
  { href: "/schedule", label: "Scheduling", icon: CalendarClock },
  { href: "/website-chat", label: "Website Chat", icon: MessageSquare },
  { href: "/billing", label: "Billing", icon: CreditCard },
  { href: "/privacy", label: "Privacy", icon: ShieldCheck },
  { href: "/telephony-settings", label: "Telephony Settings", icon: Settings },
  { href: "/admin", label: "Admin", icon: Users }
];

export const telephonyProducts = [
  {
    key: "ivr",
    name: "IVR Solution",
    description: "Custom voice menus, departments, extensions, voicemail, transfers, and after-hours routing.",
    features: ["Extensions", "Voicemail", "3 Way Calling", "Call Transfers", "Notifications", "Personalized Messages"]
  },
  {
    key: "bulk_voice",
    name: "Bulk Voice Calling",
    description: "Smart outbound campaigns for announcements, reminders, promotions, and follow-ups.",
    features: ["Campaigns", "Smart Dialer", "Voice Broadcasting", "Click-to-Call", "Customer Details", "Call Notes", "Call Tagging"]
  },
  {
    key: "on_prem_ivr",
    name: "On-Premises Office IVR",
    description: "Office-grade call routing and extension workflows for teams that need local control.",
    features: ["Extensions", "Call Transfers", "Call Notes", "Customer Details", "Unlimited Concurrent Calls"]
  },
  {
    key: "bulk_sms",
    name: "Bulk SMS & SMS API",
    description: "Personalized SMS campaigns and transactional notifications for customers and leads.",
    features: ["Campaigns", "Personalized Messages", "Notifications", "Customer Details"]
  },
  {
    key: "whatsapp",
    name: "WhatsApp Business API Gateway",
    description: "Template-driven WhatsApp outreach with lead capture and customer conversation history.",
    features: ["Personalized Messages", "Notifications", "Customer Details", "Campaigns"]
  },
  {
    key: "analytics",
    name: "Call Reporting and Analytics",
    description: "Track campaigns, transfers, missed calls, notes, tags, and team performance.",
    features: ["Notifications", "Customer Details", "Call Transfers", "Call Tagging", "Call Notes"]
  }
];

export const plans = [
  { name: "Starter", price: "$49", minutes: "300 min", receptionists: 1, sms: "100 SMS", features: ["Phone number included", "Email summaries", "Website chat"] },
  { name: "Growth", price: "$99", minutes: "900 min", receptionists: 2, sms: "500 SMS", features: ["Appointment scheduling", "Call forwarding", "Multilingual"] },
  { name: "Pro", price: "$199", minutes: "2,500 min", receptionists: 5, sms: "2,000 SMS", features: ["Outbound calls", "Team members", "Advanced analytics"] },
  { name: "Agency", price: "$499", minutes: "8,000 min", receptionists: 20, sms: "10,000 SMS", features: ["Client workspaces", "Admin controls", "Priority support"] }
];

export const demoCalls = [
  { id: 1, caller: "+1 415 555 0198", name: "Maya Chen", intent: "appointment", status: "completed", score: 91, duration: "4m 12s", summary: "New patient requested a consultation next Tuesday and asked about insurance coverage.", sentiment: "positive" },
  { id: 2, caller: "+1 646 555 0142", name: "Avery Brooks", intent: "pricing", status: "completed", score: 76, duration: "2m 44s", summary: "Asked for package pricing and requested an email follow-up with next steps.", sentiment: "neutral" },
  { id: 3, caller: "+1 310 555 0175", name: "Unknown", intent: "urgent", status: "transferred", score: 88, duration: "1m 35s", summary: "Urgent plumbing leak. AI transferred to the emergency line and sent SMS alert.", sentiment: "stressed" }
];

export const stats = [
  { label: "Total calls", value: "1,248", icon: Headphones },
  { label: "Missed calls prevented", value: "327", icon: PhoneForwarded },
  { label: "New leads captured", value: "186", icon: BarChart3 },
  { label: "Appointments booked", value: "74", icon: CalendarClock }
];
