import { z } from "zod";

export const businessSchema = z.object({
  name: z.string().min(2).max(160),
  industry: z.string().min(2).max(120),
  website: z.string().url().optional().or(z.literal("")),
  email: z.string().email(),
  phone_number: z.string().min(7).max(40),
  timezone: z.string().min(2)
});

export const receptionistSchema = z.object({
  business_id: z.number(),
  name: z.string().min(2).max(80),
  voice: z.string().min(2),
  language: z.string().min(2),
  greeting_message: z.string().min(10).max(1000),
  tone_style: z.enum(["professional", "friendly", "luxury", "casual", "medical", "real_estate", "ecommerce", "service_business"]),
  after_hours_behavior: z.string().min(2),
  transfer_enabled: z.boolean(),
  call_transfer_number: z.string().optional(),
  sms_notifications_enabled: z.boolean(),
  sms_notification_number: z.string().optional(),
  appointment_scheduling_enabled: z.boolean(),
  call_recording_enabled: z.boolean(),
  data_retention_days: z.number().min(1).max(2555)
});

export const appointmentSchema = z.object({
  business_id: z.number(),
  customer_name: z.string().min(2),
  customer_phone: z.string().min(7),
  customer_email: z.string().email().optional().or(z.literal("")),
  service: z.string().optional(),
  starts_at: z.string().min(10),
  duration_minutes: z.number().min(10).max(240),
  buffer_minutes: z.number().min(0).max(120)
});
