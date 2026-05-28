<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5 rounded border border-slate-200 bg-white p-6">
@csrf @if($method !== 'POST') @method($method) @endif
@if ($errors->any())<div class="rounded bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
<div class="grid gap-4 md:grid-cols-2">
<label class="block text-sm font-medium">Name<input name="name" value="{{ old('name', $brand->name) }}" required class="mt-1 w-full rounded border-slate-300"></label>
<label class="block text-sm font-medium">Industry<input name="industry" value="{{ old('industry', $brand->industry) }}" required class="mt-1 w-full rounded border-slate-300"></label>
<label class="block text-sm font-medium md:col-span-2">Description<textarea name="description" class="mt-1 w-full rounded border-slate-300">{{ old('description', $brand->description) }}</textarea></label>
<label class="block text-sm font-medium">Target Audience<textarea name="target_audience" class="mt-1 w-full rounded border-slate-300">{{ old('target_audience', $brand->target_audience) }}</textarea></label>
<label class="block text-sm font-medium">Services<textarea name="services" class="mt-1 w-full rounded border-slate-300">{{ old('services', $brand->services) }}</textarea></label>
<label class="block text-sm font-medium">Brand Tone<input name="brand_tone" value="{{ old('brand_tone', $brand->brand_tone) }}" class="mt-1 w-full rounded border-slate-300"></label>
<label class="block text-sm font-medium">Website<input name="website" value="{{ old('website', $brand->website) }}" class="mt-1 w-full rounded border-slate-300"></label>
<label class="block text-sm font-medium">Facebook<input name="facebook_url" value="{{ old('facebook_url', $brand->facebook_url) }}" class="mt-1 w-full rounded border-slate-300"></label>
<label class="block text-sm font-medium">Instagram<input name="instagram_url" value="{{ old('instagram_url', $brand->instagram_url) }}" class="mt-1 w-full rounded border-slate-300"></label>
<label class="block text-sm font-medium">LinkedIn<input name="linkedin_url" value="{{ old('linkedin_url', $brand->linkedin_url) }}" class="mt-1 w-full rounded border-slate-300"></label>
<label class="block text-sm font-medium">Primary Color<input name="primary_color" value="{{ old('primary_color', $brand->primary_color) }}" placeholder="#111827" class="mt-1 w-full rounded border-slate-300"></label>
<label class="block text-sm font-medium">Secondary Color<input name="secondary_color" value="{{ old('secondary_color', $brand->secondary_color) }}" placeholder="#2563eb" class="mt-1 w-full rounded border-slate-300"></label>
<label class="block text-sm font-medium">Logo<input name="logo" type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml" class="mt-1 w-full rounded border-slate-300"></label>
</div><button class="rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Save</button></form>
