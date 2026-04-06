<template>
    <Modal v-model:show="isEditProfileModalVisible" dialogClass="max-w-6xl transition-all duration-300 ease-in-out flex flex-col max-h-[calc(100vh-2rem)] md:max-h-[calc(100vh-4rem)]">
        <div class="shrink-0 px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50 z-20 backdrop-blur-md">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                    <i class="fa fa-pencil-alt text-cyan-600 dark:text-cyan-400"></i>
                </div>
                Edit Employee Profile
            </h3>
            <button type="button" @click="isEditProfileModalVisible = false" class="text-slate-400 hover:text-slate-600 hover:rotate-90 transition-all duration-300">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <!-- Tab Navigation -->
        <div class="shrink-0 px-4 md:px-8 border-b border-slate-100 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 backdrop-blur-sm z-20">
            <div class="flex items-center gap-4 md:gap-8 overflow-x-auto hide-scrollbar">
                <button v-for="tab in [
                    { id: 'personal', label: 'Personal', icon: 'fa-user' },
                    { id: 'contact', label: 'Contact', icon: 'fa-phone' },
                    { id: 'employment', label: 'Employment', icon: 'fa-briefcase' },
                    { id: 'id', label: 'Identification', icon: 'fa-id-card' }
                ]" :key="tab.id" @click="editModalTab = tab.id" 
                :class="[
                    'py-4 text-xs font-bold uppercase tracking-widest border-b-2 transition-all flex items-center gap-2 whitespace-nowrap shrink-0',
                    editModalTab === tab.id 
                        ? 'text-cyan-600 border-cyan-600' 
                        : 'text-slate-400 border-transparent hover:text-slate-600 hover:border-slate-200'
                ]">
                    <i :class="['fa', tab.icon, 'text-lg']"></i>
                    {{ tab.label }}
                </button>
            </div>
        </div>

        <div class="flex-1 min-h-0 px-4 md:px-8 py-6 md:py-8 overflow-y-auto space-y-8 md:space-y-10 custom-scrollbar scroll-smooth">
            <!-- Section 1: Personal Details -->
            <div v-show="editModalTab === 'personal'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-900/20 flex items-center justify-center text-cyan-600 dark:text-cyan-400 text-sm font-bold shadow-sm">01</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Personal Information</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Salutation</label>
                        <select v-model="editForm.salutation" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                            <option v-for="s in ['Mr.', 'Ms.', 'Mrs.', 'Dr.']" :key="s" :value="s">{{ s }}</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nickname</label>
                        <input v-model="editForm.nickname" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Gender</label>
                        <select v-model="editForm.gender" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Birth Date</label>
                        <input v-model="editForm.bdate" type="date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">First Name</label>
                        <input v-model="editForm.fname" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all underline-offset-4">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Middle Name</label>
                        <input v-model="editForm.mname" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Last Name</label>
                        <input v-model="editForm.lname" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Civil Status</label>
                        <select v-model="editForm.civil_status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                            <option v-for="c in ['Single', 'Married', 'Widowed', 'Separated']" :key="c" :value="c">{{ c }}</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nationality</label>
                        <select v-model="editForm.nationality" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                            <option v-for="n in data.options?.nationality" :key="n.id" :value="n.id">{{ n.text }}</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Religion</label>
                        <input v-model="editForm.religion" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Blood Type</label>
                        <select v-model="editForm.bloodtype" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                            <option v-for="b in ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']" :key="b" :value="b">{{ b }}</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Height (cm)</label>
                        <InputNumber v-model="editForm.height_ft" :unstyled="true" inputClass="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all" />
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Weight (kg)</label>
                        <InputNumber v-model="editForm.weight" :unstyled="true" inputClass="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all" />
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Place of Birth</label>
                        <input v-model="editForm.birth_place" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Section 2: Contact Details -->
            <div v-show="editModalTab === 'contact'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400 text-sm font-bold shadow-sm">02</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Contact Information</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Email Address</label>
                        <div class="relative">
                            <i class="fa fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input v-model="editForm.email" type="email" class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Mobile Number</label>
                        <div class="relative">
                            <i class="fa fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input v-model="editForm.contact_number" type="tel" class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Residential Address</label>
                    <div class="relative">
                        <i class="fa fa-map-marker-alt absolute left-4 top-3 text-slate-400"></i>
                        <textarea v-model="editForm.address" rows="2" class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"></textarea>
                    </div>
                </div>
            </div>

            <!-- Section 3: Emergency Contact -->
            <div v-show="editModalTab === 'contact'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-900/20 flex items-center justify-center text-rose-600 dark:text-rose-400 text-sm font-bold shadow-sm">03</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Emergency Contact</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Contact Name</label>
                        <input v-model="editForm.emergency_name" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Relationship</label>
                        <input v-model="editForm.emergencyRelation" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Contact Number</label>
                        <input v-model="editForm.emergency_number" type="tel" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Section 4: Employment Information -->
            <div v-show="editModalTab === 'employment'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center text-indigo-600 dark:text-indigo-400 text-sm font-bold shadow-sm">04</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Employment Details</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Position</label>
                        <select v-model="editForm.pos_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option v-for="p in data.options?.position" :key="p.id" :value="p.id">{{ p.text }}</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Department</label>
                        <select v-model="editForm.unit_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option v-for="u in data.options?.classification" :key="u.id" :value="u.id">{{ u.text }}</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Employment Type</label>
                        <select v-model="editForm.emptype_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option v-for="e in data.options?.empstat" :key="e.id" :value="e.id">{{ e.text }}</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Labor Type</label>
                        <select v-model="editForm.laborid" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option v-for="l in data.options?.labortypes" :key="l.id" :value="l.id">{{ l.text }}</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Work Shift</label>
                        <select v-model="editForm.wshift_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option v-for="w in data.options?.wshift" :key="w.id" :value="w.id">{{ w.text }}</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Shift Type</label>
                        <select v-model="editForm.wshifttype_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option v-for="s in data.options?.shifttype" :key="s.id" :value="s.id">{{ s.text }}</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Hire Date</label>
                        <input v-model="editForm.hire_date" type="date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Regularization Date</label>
                        <input v-model="editForm.regular_date" type="date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Section 5: Company Location -->
            <div v-show="editModalTab === 'employment'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center text-amber-600 dark:text-amber-400 text-sm font-bold shadow-sm">05</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Company Location</h4>
                </div>
                
                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Assigned Site / Location</label>
                    <select v-model="editForm.site" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all">
                        <option v-for="s in data.options?.site" :key="s.id" :value="s.id">{{ s.text }}</option>
                    </select>
                </div>
            </div>

            <!-- Section 6: Government IDs -->
            <div v-show="editModalTab === 'id'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-violet-50 dark:bg-violet-900/20 flex items-center justify-center text-violet-600 dark:text-violet-400 text-sm font-bold shadow-sm">06</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Statutory IDs & Memberships</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    <!-- TIN -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">TIN Number</label>
                            <input v-model="editForm.tin_no" type="text" placeholder="000-000-000-000" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">TIN Date</label>
                            <input v-model="editForm.tin_date" type="date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                    </div>
                    <!-- SSS -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">SSS Number</label>
                            <input v-model="editForm.sss_no" type="text" placeholder="00-0000000-0" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">SSS Date</label>
                            <input v-model="editForm.sss_date" type="date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                    </div>
                    <!-- PhilHealth -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">PhilHealth ID</label>
                            <input v-model="editForm.philhealth_no" type="text" placeholder="00-000000000-0" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">PhilHealth Date</label>
                            <input v-model="editForm.philhealth_date" type="date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                    </div>
                    <!-- Pag-IBIG -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Pag-IBIG MID</label>
                            <input v-model="editForm.hdmf_no" type="text" placeholder="0000-000000-00" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Pag-IBIG Date</label>
                            <input v-model="editForm.pag_ibig_date" type="date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 7: Professional IDs -->
            <div v-show="editModalTab === 'id'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-900/20 flex items-center justify-center text-cyan-600 dark:text-cyan-400 text-sm font-bold shadow-sm">07</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Other Identification</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">PRC License No.</label>
                        <input v-model="editForm.prc_licence" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Driver's License</label>
                        <input v-model="editForm.driver_licence" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Passport Number</label>
                        <input v-model="editForm.passport" type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                </div>
            </div>
        </div>

        <div class="shrink-0 px-4 md:px-8 py-4 md:py-5 border-t border-slate-100 dark:border-slate-800 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 sm:gap-4 bg-slate-50/50 dark:bg-slate-800/50 z-20 backdrop-blur-md">
            <button type="button" @click="isEditProfileModalVisible = false" class="w-full sm:w-auto px-6 py-2.5 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-white dark:hover:bg-slate-800 hover:shadow-sm border border-transparent hover:border-slate-200 dark:hover:border-slate-700 transition-all text-center">Cancel</button>
            <button type="button" @click="saveProfileUpdate" :disabled="isUpdatingProfile" class="w-full sm:w-auto justify-center px-8 py-2.5 rounded-xl text-sm font-bold text-white bg-cyan-600 hover:bg-cyan-700 shadow-lg shadow-cyan-600/30 transition-all flex items-center gap-2 active:scale-95 disabled:opacity-70 disabled:cursor-wait font-mono tracking-tighter">
                <i v-if="isUpdatingProfile" class="fa fa-spinner animate-spin"></i>
                {{ isUpdatingProfile ? 'Processing...' : 'Save All Changes' }}
            </button>
        </div>
    </Modal>
</template>

<script setup>
import { ref, watch } from 'vue';
import Modal from "@/src/components/Modal.vue";
import InputNumber from 'primevue/inputnumber';
import { useApiRequest } from "../../../script/useApiRequest";
import Swal from 'sweetalert2';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    data: {
        type: Object,
        default: () => ({})
    }
});

const emit = defineEmits(['update:show', 'success']);

const apiRequest = useApiRequest();
const isEditProfileModalVisible = ref(false);
const editModalTab = ref('personal');
const editForm = ref({});
const isUpdatingProfile = ref(false);

// Sync internal visibility with prop
watch(() => props.show, (newVal) => {
    isEditProfileModalVisible.value = newVal;
    if (newVal) {
        initForm();
    }
});

// Sync prop with internal visibility
watch(isEditProfileModalVisible, (newVal) => {
    emit('update:show', newVal);
});

const initForm = () => {
    const emp = props.data.employee || {};
    editForm.value = {
        id: emp.id,
        empid: emp.empid,
        salutation: emp.salutation,
        fname: emp.fname,
        mname: emp.mname,
        lname: emp.lname,
        nickname: emp.nickname,
        gender: emp.gender,
        bdate: emp.bdate,
        civil_status: emp.civil_status,
        nationality: emp.nationality,
        religion: emp.religion,
        bloodtype: emp.bloodtype,
        height_ft: emp.height_ft,
        weight: emp.weight,
        birth_place: emp.birth_place,
        email: emp.email,
        contact_number: emp.contact_number,
        address: emp.address,
        emergency_name: emp.emergency_name,
        emergency_number: emp.emergency_number,
        emergencyRelation: emp.emergencyRelation || emp.emergency_relationship,
        emptype_id: emp.emptype_id,
        pos_id: emp.pos_id,
        unit_id: emp.unit_id,
        idlvl: emp.idlvl,
        wshift_id: emp.wshift_id,
        wshifttype_id: emp.wshifttype_id,
        laborid: emp.laborid,
        hire_date: emp.hire_date,
        regular_date: emp.regular_date,
        site: emp.site,
        tin_no: emp.tin_no,
        tin_date: emp.tin_date,
        sss_no: emp.sss_no,
        sss_date: emp.sss_date,
        philhealth_no: emp.philhealth_no,
        philhealth_date: emp.philhealth_date,
        hdmf_no: emp.hdmf_no,
        pag_ibig_date: emp.pag_ibig_date,
        prc_licence: emp.prc_licence,
        driver_licence: emp.driver_licence,
        passport: emp.passport,
    };
    editModalTab.value = 'personal';
};

const saveProfileUpdate = async () => {
    const result = await Swal.fire({
        title: "Confirm Update",
        text: "Are you sure you want to update the employee profile?",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#0891b2",
        cancelButtonColor: "#64748b",
        confirmButtonText: "Yes, Update Profile"
    });

    if (result.isConfirmed) {
        isUpdatingProfile.value = true;
        try {
            const [resPersonal, resAssignment] = await Promise.all([
                apiRequest.updateEmployeeDetails({ ...editForm.value, type: 'personal' }),
                apiRequest.updateEmployeeDetails({ ...editForm.value, type: 'assignment' })
            ]);

            if (resPersonal.status === 200 || resAssignment.status === 200) {
                Swal.fire("Updated!", "Profile has been successfully updated.", "success");
                isEditProfileModalVisible.value = false;
                emit('success');
            } else {
                Swal.fire("Error", "Failed to update profile details.", "error");
            }
        } catch (error) {
            console.error("Profile update error:", error);
            Swal.fire("Error", "An unexpected error occurred while saving.", "error");
        } finally {
            isUpdatingProfile.value = false;
        }
    }
};
</script>