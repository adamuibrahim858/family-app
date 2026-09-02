<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">{{ $isEdit ? 'Edit Person Record' : 'Add New Person' }}</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Enter complete lineage, demographics, and contact details.</p>
        </div>
        <a href="{{ route('admin.family.persons.index') }}" wire:navigate class="px-4 py-2 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
            Back to List
        </a>
    </div>

    <form wire:submit="save" class="space-y-6">
        <!-- Personal Identity Card -->
        <x-card title="1. Personal Identity & Demographics">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-form.input label="Title" name="title" wire:model="title" placeholder="e.g. Chief, Dr, Mr" />
                <x-form.input label="First Name *" name="first_name" wire:model="first_name" placeholder="First Name" />
                <x-form.input label="Middle Name" name="middle_name" wire:model="middle_name" placeholder="Middle Name" />
                <x-form.input label="Last Name / Surname *" name="last_name" wire:model="last_name" placeholder="Surname" />
                
                <x-form.select label="Gender *" name="gender" wire:model="gender">
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </x-form.select>

                <x-form.select label="Life Status *" name="status" wire:model="status">
                    <option value="alive">Living</option>
                    <option value="dead">Deceased</option>
                    <option value="unknown">Unknown</option>
                </x-form.select>

                <x-form.input type="date" label="Date of Birth" name="date_of_birth" wire:model="date_of_birth" />
                <x-form.input type="date" label="Date of Death" name="date_of_death" wire:model="date_of_death" />
                <x-form.input label="Place of Birth" name="place_of_birth" wire:model="place_of_birth" placeholder="City / Town" />
            </div>
        </x-card>

        <!-- Ancestry & Biological Parents -->
        <x-card title="2. Ancestry & Parentage Linkage">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form.select label="Father" name="father_id" wire:model="father_id">
                    <option value="">Select Father (Optional)</option>
                    @foreach($fathers as $father)
                        <option value="{{ $father->id }}">{{ $father->full_name }} (#{{ $father->id }})</option>
                    @endforeach
                </x-form.select>

                <x-form.select label="Mother" name="mother_id" wire:model="mother_id">
                    <option value="">Select Mother (Optional)</option>
                    @foreach($mothers as $mother)
                        <option value="{{ $mother->id }}">{{ $mother->full_name }} (#{{ $mother->id }})</option>
                    @endforeach
                </x-form.select>
            </div>
        </x-card>

        <!-- Contact & Origin Details -->
        <x-card title="3. Origin & Contact Information">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-form.input label="Nationality" name="nationality" wire:model="nationality" />
                <x-form.input label="State of Origin" name="state" wire:model="state" placeholder="State" />
                <x-form.input label="LGA" name="lga" wire:model="lga" placeholder="Local Govt Area" />
                <x-form.input label="Ancestral Village" name="village" wire:model="village" placeholder="Village / Compound" />
                <x-form.input label="Phone Number" name="phone" wire:model="phone" placeholder="+234..." />
                <x-form.input type="email" label="Email Address" name="email" wire:model="email" placeholder="email@domain.com" />
                <x-form.input label="Occupation" name="occupation" wire:model="occupation" placeholder="Profession" />
                <x-form.input label="Company / Employer" name="company" wire:model="company" placeholder="Company Name" />
                <x-form.select label="Marital Status" name="marital_status" wire:model="marital_status">
                    <option value="single">Single</option>
                    <option value="married">Married</option>
                    <option value="divorced">Divorced</option>
                    <option value="widowed">Widowed</option>
                    <option value="separated">Separated</option>
                </x-form.select>
            </div>
        </x-card>

        <!-- Media & Biography -->
        <x-card title="4. Passport Photograph & Biography">
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5 uppercase tracking-wider">Passport Image Upload</label>
                    <input type="file" wire:model="passport" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    @if ($passport)
                        <img src="{{ $passport->temporaryUrl() }}" class="mt-3 w-20 h-20 rounded-full object-cover border-2 border-indigo-500">
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5 uppercase tracking-wider">Biography / Historical Notes</label>
                    <textarea wire:model="biography" rows="4" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Write oral history, achievements, and family legacy..."></textarea>
                </div>
            </div>
        </x-card>

        <!-- Form Submit Bar -->
        <div class="flex items-center justify-end space-x-4 pt-4">
            <a href="{{ route('admin.family.persons.index') }}" wire:navigate class="px-5 py-2.5 bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-xs rounded-xl hover:bg-slate-300 transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs rounded-xl shadow-lg shadow-indigo-500/20 transition flex items-center space-x-2">
                <span wire:loading.remove>Save Record</span>
                <span wire:loading class="animate-spin text-white">⌛ Processing...</span>
            </button>
        </div>
    </form>
</div>
