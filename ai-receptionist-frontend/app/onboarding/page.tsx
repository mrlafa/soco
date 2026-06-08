import { OnboardingForm } from "@/components/forms/onboarding-form";

export default function OnboardingPage() {
  return (
    <main className="min-h-screen bg-slate-50 px-4 py-10">
      <div className="mx-auto mb-8 max-w-4xl">
        <h1 className="text-3xl font-bold">Set up your AI Receptionist</h1>
        <p className="mt-2 text-slate-600">Business profile, voice, rules, knowledge, phone setup, and billing in one guided flow.</p>
      </div>
      <OnboardingForm />
    </main>
  );
}
