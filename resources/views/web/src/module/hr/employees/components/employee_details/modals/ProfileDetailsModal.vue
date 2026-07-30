<template>
    <Modal v-model:show="isEditProfileModalVisible"
        dialogClass="max-w-6xl transition-all duration-300 ease-in-out flex flex-col max-h-[calc(100vh-2rem)] md:max-h-[calc(100vh-4rem)]">
        <div
            class="shrink-0 px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50 z-20 backdrop-blur-md">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                    <i class="fa fa-pencil-alt text-cyan-600 dark:text-cyan-400"></i>
                </div>
                Edit Details
            </h3>
            <button type="button" @click="isEditProfileModalVisible = false"
                class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <!-- Tab Navigation -->
        <div
            class="shrink-0 px-4 md:px-8 border-b border-slate-100 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 backdrop-blur-sm z-20">
            <div class="flex items-center gap-4 md:gap-8 overflow-x-auto hide-scrollbar">
                <button v-for="tab in [
                    { id: 'personal', label: 'Personal', icon: 'fa-user' },
                    { id: 'contact', label: 'Contact', icon: 'fa-phone' },
                    { id: 'employment', label: 'Employment', icon: 'fa-briefcase' },
                    { id: 'id', label: 'Identification', icon: 'fa-id-card' }
                ]" :key="tab.id" @click="editModalTab = tab.id" :class="[
                    'py-4 text-xs font-bold uppercase tracking-widest border-b-2 transition-all flex items-center gap-2 whitespace-nowrap shrink-0 relative',
                    editModalTab === tab.id
                        ? 'text-cyan-600 border-cyan-600'
                        : 'text-slate-400 border-transparent hover:text-slate-600 hover:border-slate-200'
                ]">
                    <i :class="['fa', tab.icon, 'text-lg']"></i>
                    {{ tab.label }}
                    <!-- Error Indicator Dot -->
                    <span v-if="getTabErrorCount(tab.id) > 0"
                        class="absolute top-2 -right-1 w-2 h-2 rounded-full bg-rose-500 border-2 border-white dark:border-slate-900 animate-pulse"></span>
                </button>
            </div>
        </div>

        <div
            class="flex-1 min-h-0 px-4 md:px-8 py-6 md:py-8 overflow-y-auto space-y-8 md:space-y-10 custom-scrollbar scroll-smooth">
            <!-- Section 1: Personal Details -->
            <div v-show="editModalTab === 'personal'" class="space-y-6 m-0">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span
                        class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-900/20 flex items-center justify-center text-cyan-600 dark:text-cyan-400 text-sm font-bold shadow-sm">01</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Personal
                        Information</h4>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Salutation</label>
                        <c-select v-model="editForm.salutation"
                            :options="['Mr.', 'Ms.', 'Dr.', 'Engr.', 'Atty.', 'Hon.', 'Sec.']" clearable
                            placeholder="Select" @change="clearError('salutation')" />
                        <span v-if="errors.salutation" class="text-[10px] font-bold text-rose-500 ml-1 block mt-1">{{
                            errors.salutation }}</span>
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Gender</label>
                        <c-select v-model="editForm.gender" :options="['Male', 'Female']" clearable placeholder="Gender"
                            @change="clearError('gender')" />
                        <span v-if="errors.gender" class="text-[10px] font-bold text-rose-500 ml-1 block mt-1">{{
                            errors.gender }}</span>
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nickname</label>
                        <input v-model="editForm.nickname" type="text" placeholder="Enter Nickname"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">First
                            Name</label>
                        <input v-model="editForm.fname" type="text"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all"
                            @input="clearError('fname')">
                        <span v-if="errors.fname" class="text-[10px] font-bold text-rose-500 ml-1">{{ errors.fname
                            }}</span>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Middle
                            Name</label>
                        <input v-model="editForm.mname" type="text"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Last
                            Name</label>
                        <input v-model="editForm.lname" type="text"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all"
                            @input="clearError('lname')">
                        <span v-if="errors.lname" class="text-[10px] font-bold text-rose-500 ml-1">{{ errors.lname
                            }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Birth
                            Date</label>
                        <v-date-picker v-model:value="editForm.bdate" format="YYYY-MM-DD" valueType="format"
                            placeholder="Select Birth Date" style="width: 100% !important;" class="v-datepicker"
                            :inputClass="'w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-allw-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all'"
                            @change="clearError('bdate')" />
                        <span v-if="errors.bdate" class="text-[10px] font-bold text-rose-500 ml-1">{{ errors.bdate
                            }}</span>
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Age</label>
                        <input :value="computedAge" type="text" disabled placeholder="Age"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 text-xs font-bold text-slate-500 dark:text-slate-400 outline-none cursor-not-allowed">
                    </div>
                    <div class="md:col-span-2 space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Place
                            of Birth</label>
                        <input v-model="editForm.birth_place" type="text" placeholder="Enter Birth Place"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Civil
                            Status</label>
                        <c-select v-model="editForm.civil_status"
                            :options="['Single', 'Married', 'Divorced', 'Separated', 'Widowed', 'Annulled']" clearable
                            placeholder="Select Status" @change="clearError('civil_status')" />
                        <span v-if="errors.civil_status" class="text-[10px] font-bold text-rose-500 ml-1">{{
                            errors.civil_status }}</span>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Spouse
                            Name</label>
                        <input v-model="editForm.spouse" type="text" placeholder="Enter Spouse Name"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">No. of
                            Dependents</label>
                        <c-select v-model="editForm.dependents" :options="[
                            { label: 'None', value: 0 },
                            { label: 'One', value: 1 },
                            { label: 'Two', value: 2 },
                            { label: 'Three', value: 3 },
                            { label: 'Four', value: 4 },
                            { label: 'Five', value: 5 },
                            { label: 'Six', value: 6 },
                            { label: 'Seven', value: 7 },
                            { label: 'Eight', value: 8 },
                            { label: 'Nine', value: 9 },
                            { label: 'Ten', value: 10 }
                        ]" clearable placeholder="Select Dependents" />
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nationality</label>
                        <c-select v-model="editForm.nationality" :options="data.options?.nationality" clearable
                            placeholder="Nationality" />
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Religion</label>
                        <input v-model="editForm.religion" type="text" placeholder="Religion"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Blood
                            Type</label>
                        <c-select v-model="editForm.bloodtype"
                            :options="['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']" clearable
                            placeholder="Blood Type" />
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Height
                            (cm)</label>
                        <InputNumber v-model="editForm.height" :unstyled="true"
                            inputClass="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all" />
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Weight
                            (kg)</label>
                        <InputNumber v-model="editForm.weight" :unstyled="true"
                            inputClass="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all" />
                    </div>
                </div>
            </div>

            <!-- Section 2: Contact Details -->
            <div v-show="editModalTab === 'contact'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span
                        class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400 text-sm font-bold shadow-sm">02</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Contact
                        Information</h4>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Email
                            Address</label>
                        <div class="relative">
                            <i class="fa fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input v-model="editForm.email" type="email"
                                class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                                @input="clearError('email')">
                        </div>
                        <span v-if="errors.email" class="text-[10px] font-bold text-rose-500 ml-1">{{ errors.email
                            }}</span>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Mobile
                            Number</label>
                        <div class="relative">
                            <i class="fa fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input v-model="editForm.contact_number" type="tel"
                                class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                                @input="clearError('contact_number')">
                        </div>
                        <span v-if="errors.contact_number" class="text-[10px] font-bold text-rose-500 ml-1">{{
                            errors.contact_number }}</span>
                    </div>
                </div>

                <div class="space-y-6">
                    <!-- Current Address Section -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <label
                                class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Current
                                Address</label>
                            <div
                                class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700">
                                <input type="checkbox" id="addr_flag" v-model="editForm.addr_flag" :true-value="1"
                                    :false-value="0" @change="togglePermanentAddress(editForm.addr_flag)"
                                    class="w-3.5 h-3.5 rounded border-slate-300 text-cyan-600 focus:ring-cyan-500">
                                <label for="addr_flag"
                                    class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-tighter cursor-pointer">Same
                                    with Permanent</label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div v-for="field in current_address" :key="field.model" :class="field.class"
                                class="space-y-1.5">
                                <label :for="field.model"
                                    class="block text-[9px] font-bold text-slate-400 uppercase tracking-wider ml-1">{{
                                    field.label }}</label>
                                <div class="relative group">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 flex items-center justify-center pointer-events-none transition-transform group-focus-within:scale-110">
                                        <i
                                            :class="['fa', field.icon, 'text-xs text-slate-400 group-focus-within:text-emerald-500 transition-colors']"></i>
                                    </div>
                                    <input v-model="editForm[field.model]" :id="field.model" type="text"
                                        :placeholder="field.placeholder"
                                        class="w-full pl-11 pr-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all shadow-sm shadow-slate-100/50 dark:shadow-none"
                                        @input="clearError(field.model)">
                                </div>
                                <div v-if="errors[field.model]" class="text-[9px] font-bold text-rose-500 ml-1">{{
                                    errors[field.model] }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Permanent Address Section -->
                    <transition enter-active-class="transition duration-300 ease-out"
                        enter-from-class="transform -translate-y-4 opacity-0"
                        enter-to-class="transform translate-y-0 opacity-100"
                        leave-active-class="transition duration-200 ease-in"
                        leave-from-class="transform translate-y-0 opacity-100"
                        leave-to-class="transform -translate-y-4 opacity-0">
                        <div v-if="!editForm.addr_flag"
                            class="space-y-4 pt-4 border-t border-slate-100 dark:border-slate-800">
                            <label
                                class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Permanent
                                Address</label>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div v-for="field in permanent_address" :key="field.model" :class="field.class"
                                    class="space-y-1.5">
                                    <label :for="field.model"
                                        class="block text-[9px] font-bold text-slate-400 uppercase tracking-wider ml-1">{{
                                        field.label }}</label>
                                    <div class="relative group">
                                        <div
                                            class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 flex items-center justify-center pointer-events-none transition-transform group-focus-within:scale-110">
                                            <i
                                                :class="['fa', field.icon, 'text-xs text-slate-400 group-focus-within:text-rose-500 transition-colors']"></i>
                                        </div>
                                        <input v-model="editForm[field.model]" :id="field.model" type="text"
                                            :placeholder="field.placeholder"
                                            class="w-full pl-11 pr-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all shadow-sm shadow-slate-100/50 dark:shadow-none"
                                            @input="clearError(field.model)">
                                    </div>
                                    <div v-if="errors[field.model]" class="text-[9px] font-bold text-rose-500 ml-1">{{
                                        errors[field.model] }}</div>
                                </div>
                            </div>
                        </div>
                    </transition>
                </div>
            </div>

            <!-- Section 3: Emergency Contact -->
            <div v-show="editModalTab === 'contact'" class="space-y-6 m-0">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span
                        class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-900/20 flex items-center justify-center text-rose-600 dark:text-rose-400 text-sm font-bold shadow-sm">03</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Emergency
                        Contact</h4>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Contact
                            Name</label>
                        <input v-model="editForm.emergency_name" type="text"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Relationship</label>
                        <input v-model="editForm.relationship" type="text"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Contact
                            Number</label>
                        <input v-model="editForm.emergency_number" type="tel"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Section 4: Employment Information -->
            <div v-show="editModalTab === 'employment'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span
                        class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center text-indigo-600 dark:text-indigo-400 text-sm font-bold shadow-sm">04</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Employment
                        Details</h4>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Employee
                            ID</label>
                        <input v-model="editForm.empid" type="text"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all font-mono">
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Position</label>
                        <c-select v-model="editForm.pos_id" :options="data.options?.position" clearable
                            placeholder="Position" @change="clearError('pos_id')" />
                        <span v-if="errors.pos_id" class="text-[10px] font-bold text-rose-500 ml-1">{{ errors.pos_id
                            }}</span>
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Department</label>
                        <c-select v-model="editForm.unit_id" :options="data.options?.classification" clearable
                            placeholder="Department" @change="handleChangeRequest(editForm.unit_id, 'unit_id')" />
                        <span v-if="errors.unit_id" class="text-[10px] font-bold text-rose-500 ml-1">{{ errors.unit_id
                            }}</span>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Reports
                            To / Head</label>
                        <input v-model="editForm.head" type="text" disabled placeholder="Reports To"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 text-xs font-bold text-slate-500 dark:text-slate-400 outline-none cursor-not-allowed">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Job
                            Level</label>
                        <c-select v-model="editForm.idlvl" :options="data.options?.joblvl" clearable
                            placeholder="Job Level" @change="clearError('idlvl')" />
                        <span v-if="errors.idlvl" class="text-[10px] font-bold text-rose-500 ml-1">{{ errors.idlvl
                            }}</span>
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Employment
                            Type</label>
                        <c-select v-model="editForm.emptype_id" :options="data.options?.empstat" clearable
                            placeholder="Employment Type" @change="clearError('emptype_id')" />
                        <span v-if="errors.emptype_id" class="text-[10px] font-bold text-rose-500 ml-1">{{
                            errors.emptype_id }}</span>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Labor
                            Type</label>
                        <c-select v-model="editForm.laborid" :options="data.options?.labortypes" clearable
                            placeholder="Labor Type" />
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Work
                            Shift</label>
                        <c-select v-model="editForm.wshift_id" :options="data.options?.wshift" clearable
                            placeholder="Work Shift" />
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Shift
                            Type</label>
                        <c-select v-model="editForm.wshifttype_id" :options="data.options?.shifttype" clearable
                            placeholder="Shift Type" />
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Hire
                            Date</label>
                        <v-date-picker v-model:value="editForm.hire_date" format="YYYY-MM-DD" valueType="format"
                            placeholder="Select Hire Date" style="width: 100% !important;" class="v-datepicker"
                            :inputClass="'w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all'" />
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Regularization
                            Date</label>
                        <v-date-picker v-model:value="editForm.regular_date" format="YYYY-MM-DD" valueType="format"
                            placeholder="Select Regularization Date" style="width: 100% !important;"
                            class="v-datepicker"
                            :inputClass="'w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all'" />
                    </div>
                </div>
            </div>

            <!-- Section 5: Company Location -->
            <div v-show="editModalTab === 'employment'"
                class="space-y-6 m-0 pt-4 border-t border-slate-100 dark:border-slate-800">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span
                        class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center text-amber-600 dark:text-amber-400 text-sm font-bold shadow-sm">05</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Company
                        Location</h4>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Assigned
                            Site / Location</label>
                        <c-select v-model="editForm.site" :options="data.options?.site" clearable
                            placeholder="Assigned Site / Location"
                            @change="handleChangeRequest(editForm.site, 'site')" />
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Region</label>
                        <div class="relative group">
                            <i
                                class="fa fa-map-marked-alt absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 dark:text-slate-600"></i>
                            <input v-model="editForm.site_info.regDesc" type="text" disabled placeholder="Region"
                                class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 text-xs font-bold text-slate-500 dark:text-slate-400 outline-none cursor-not-allowed">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Province</label>
                        <div class="relative group">
                            <i
                                class="fa fa-map-pin absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 dark:text-slate-600"></i>
                            <input v-model="editForm.site_info.provDesc" type="text" disabled placeholder="Province"
                                class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 text-xs font-bold text-slate-500 dark:text-slate-400 outline-none cursor-not-allowed">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">City/Municipality</label>
                        <div class="relative group">
                            <i
                                class="fa fa-city absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 dark:text-slate-600"></i>
                            <input v-model="editForm.site_info.citymunDesc" type="text" disabled
                                placeholder="City/Municipality"
                                class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 text-xs font-bold text-slate-500 dark:text-slate-400 outline-none cursor-not-allowed">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 6: Government IDs -->
            <div v-show="editModalTab === 'id'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span
                        class="w-8 h-8 rounded-lg bg-violet-50 dark:bg-violet-900/20 flex items-center justify-center text-violet-600 dark:text-violet-400 text-sm font-bold shadow-sm">06</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Statutory
                        IDs & Memberships</h4>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    <!-- TIN -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">TIN
                                Number</label>
                            <InputMask v-model="editForm.tin_no" mask="999-999-999" placeholder="000-000-000" unstyled
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all shadow-sm"
                                @complete="clearError('tin_no')" />
                            <span v-if="errors.tin_no" class="text-[10px] font-bold text-rose-500 ml-1">{{ errors.tin_no
                                }}</span>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">TIN
                                Date</label>
                            <v-date-picker v-model:value="editForm.tin_date" format="YYYY-MM-DD" valueType="format"
                                placeholder="Select TIN Date" style="width: 100% !important;" class="v-datepicker"
                                :inputClass="'w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all'" />
                        </div>
                    </div>
                    <!-- SSS -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">SSS
                                Number</label>
                            <InputMask v-model="editForm.sss_no" mask="99-9999999-9" placeholder="00-0000000-0" unstyled
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all shadow-sm"
                                @complete="clearError('sss_no')" />
                            <span v-if="errors.sss_no" class="text-[10px] font-bold text-rose-500 ml-1">{{ errors.sss_no
                                }}</span>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">SSS
                                Date</label>
                            <v-date-picker v-model:value="editForm.sss_date" format="YYYY-MM-DD" valueType="format"
                                placeholder="Select SSS Date" style="width: 100% !important;" class="v-datepicker"
                                :inputClass="'w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all'" />
                        </div>
                    </div>
                    <!-- PhilHealth -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label
                                class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">PhilHealth
                                ID</label>
                            <InputMask v-model="editForm.philhealth_no" mask="9999-9999-9999"
                                placeholder="0000-0000-0000" unstyled
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all shadow-sm"
                                @complete="clearError('philhealth_no')" />
                            <span v-if="errors.philhealth_no" class="text-[10px] font-bold text-rose-500 ml-1">{{
                                errors.philhealth_no }}</span>
                        </div>
                        <div class="space-y-2">
                            <label
                                class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">PhilHealth
                                Date</label>
                            <v-date-picker v-model:value="editForm.philhealth_date" format="YYYY-MM-DD"
                                valueType="format" placeholder="Select PhilHealth Date" style="width: 100% !important;"
                                class="v-datepicker"
                                :inputClass="'w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all'" />
                        </div>
                    </div>
                    <!-- Pag-IBIG -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label
                                class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Pag-IBIG
                                MID</label>
                            <InputMask v-model="editForm.hdmf_no" mask="9999-9999-9999" placeholder="0000-0000-0000"
                                unstyled
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all shadow-sm"
                                @complete="clearError('hdmf_no')" />
                            <span v-if="errors.hdmf_no" class="text-[10px] font-bold text-rose-500 ml-1">{{
                                errors.hdmf_no }}</span>
                        </div>
                        <div class="space-y-2">
                            <label
                                class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Pag-IBIG
                                Date</label>
                            <v-date-picker v-model:value="editForm.pag_ibig_date" format="YYYY-MM-DD" valueType="format"
                                placeholder="Select Pag-IBIG Date" style="width: 100% !important;" class="v-datepicker"
                                :inputClass="'w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all'" />
                        </div>
                    </div>

                </div>
            </div>

            <!-- Section 7: Professional IDs -->
            <div v-show="editModalTab === 'id'" class="space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span
                        class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-900/20 flex items-center justify-center text-cyan-600 dark:text-cyan-400 text-sm font-bold shadow-sm">07</span>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em]">Other
                        Identification</h4>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">PRC
                            License No.</label>
                        <InputMask v-model="editForm.prc_licence" mask="9999999" placeholder="0000000" unstyled
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all shadow-sm" />
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Driver's
                            License</label>
                        <InputMask v-model="editForm.driver_licence" mask="aaaa-9999999" placeholder="AABB-0000000"
                            unstyled
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all shadow-sm" />
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Passport
                            Number</label>
                        <InputMask v-model="editForm.passport" mask="a99999999" placeholder="L00000000" unstyled
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all shadow-sm" />
                    </div>
                </div>
            </div>
        </div>

        <div
            class="shrink-0 px-4 md:px-8 py-4 md:py-5 border-t border-slate-100 dark:border-slate-800 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 sm:gap-4 bg-slate-50/50 dark:bg-slate-800/50 z-20 backdrop-blur-md">
            <button type="button" @click="isEditProfileModalVisible = false"
                class="w-full sm:w-auto px-6 py-2.5 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-white dark:hover:bg-slate-800 hover:shadow-sm border border-transparent hover:border-slate-200 dark:hover:border-slate-700 transition-all text-center">Cancel</button>
            <button type="button" @click="saveProfileUpdate" :disabled="isUpdatingProfile"
                class="w-full sm:w-auto justify-center px-8 py-2.5 rounded-xl text-sm font-bold text-white bg-cyan-600 hover:bg-cyan-700 shadow-lg shadow-cyan-600/30 transition-all flex items-center gap-2 active:scale-95 disabled:opacity-70 disabled:cursor-wait font-mono tracking-tighter">
                <i v-if="isUpdatingProfile" class="fa fa-spinner animate-spin"></i>
                {{ isUpdatingProfile ? 'Processing...' : 'Save All Changes' }}
            </button>
        </div>
    </Modal>
</template>

<script setup>
import { ref, watch, computed } from 'vue';
import Modal from "@/src/components/Modal.vue";
import CSelect from "@/src/components/select/CSelect.vue";
import InputNumber from 'primevue/inputnumber';
import InputMask from 'primevue/inputmask';
import { useEmployeesDetails } from "../../../composables/useEmployeesDetails";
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

const { handleUpdateDetails } = useEmployeesDetails();

const isEditProfileModalVisible = ref(false);
const editModalTab = ref('personal');
const editForm = ref({});
const errors = ref({});
const isUpdatingProfile = ref(false);

const current_address = [
    { class: 'md:col-span-2', name: 'Street', model: 'addr_street', label: 'Street', placeholder: 'Enter Street', icon: 'fa-road' },
    { class: 'md:col-span-2', name: 'Area', model: 'addr_area', label: 'Area', placeholder: 'Enter Area', icon: 'fa-map' },
    { class: 'md:col-span-2', name: 'City', model: 'addr_city', label: 'City', placeholder: 'Enter City', icon: 'fa-city' },
    { class: 'md:col-span-1', name: 'Province', model: 'addr_prov', label: 'Province', placeholder: 'Enter Province', icon: 'fa-globe-asia' },
    { class: 'md:col-span-1', name: 'Postal Code', model: 'addr_code', label: 'Postal Code', placeholder: 'Enter Postal Code', icon: 'fa-mail-bulk' },
];

const permanent_address = [
    { class: 'md:col-span-2', name: 'Street', model: 'per_street', label: 'Street', placeholder: 'Enter Street', icon: 'fa-road' },
    { class: 'md:col-span-2', name: 'Area', model: 'per_area', label: 'Area', placeholder: 'Enter Area', icon: 'fa-map' },
    { class: 'md:col-span-2', name: 'City', model: 'per_city', label: 'City', placeholder: 'Enter City', icon: 'fa-city' },
    { class: 'md:col-span-1', name: 'Province', model: 'per_prov', label: 'Province', placeholder: 'Enter Province', icon: 'fa-globe-asia' },
    { class: 'md:col-span-1', name: 'Postal Code', model: 'per_code', label: 'Postal Code', placeholder: 'Enter Postal Code', icon: 'fa-mail-bulk' },
];

const validationSchema = {
    personal: {
        salutation: 'Salutation',
        fname: 'First Name',
        lname: 'Last Name',
        gender: 'Gender',
        bdate: 'Birth Date',
        civil_status: 'Civil Status'
    },
    contact: {
        email: 'Email Address',
        contact_number: 'Mobile Number',
        addr_street: 'Street',
        addr_area: 'Area',
        addr_city: 'City',
        addr_prov: 'Province',
        addr_code: 'Postal Code'
    },
    employment: {
        pos_id: 'Position',
        unit_id: 'Department',
        emptype_id: 'Employment Type',
        idlvl: 'Job Level'
    },
    id: {
        tin_no: 'TIN Number',
        sss_no: 'SSS Number',
        philhealth_no: 'PhilHealth ID',
        hdmf_no: 'Pag-IBIG MID'
    }
};

const validateForm = () => {
    errors.value = {};
    let firstErrorTab = null;

    for (const [tab, fields] of Object.entries(validationSchema)) {
        for (const [field, label] of Object.entries(fields)) {
            if (!editForm.value[field]) {
                errors.value[field] = `${label} is required`;
                if (!firstErrorTab) firstErrorTab = tab;
            }
        }
    }

    if (!editForm.value.addr_flag) {
        for (const field of permanent_address) {
            if (!editForm.value[field.model]) {
                errors.value[field.model] = `${field.label} is required`;
                if (!firstErrorTab) firstErrorTab = 'contact';
            }
        }
    }

    if (editForm.value.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(editForm.value.email)) {
        errors.value.email = 'Invalid email format';
        if (!firstErrorTab) firstErrorTab = 'contact';
    }

    if (firstErrorTab) {
        editModalTab.value = firstErrorTab;
        setTimeout(() => {
            Swal.fire({
                icon: 'warning',
                title: 'Incomplete Information',
                text: 'Please review and fill in all the required fields in the highlighted tab.',
                background: '#0F1B2E',
                color: '#fff',
                confirmButtonColor: '#00E5FF'
            });
        }, 50);
        return false;
    }
    return true;
};

const clearError = (field) => {
    if (errors.value[field]) delete errors.value[field];
};

const getTabErrorCount = (tabId) => {
    const fields = validationSchema[tabId];
    if (!fields) return 0;
    return Object.keys(fields).filter(field => !!errors.value[field]).length;
};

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

const computedAge = computed(() => {
    if (!editForm.value.bdate) return 'N/A';
    const today = new Date();
    const birthDate = new Date(editForm.value.bdate);
    let age = today.getFullYear() - birthDate.getFullYear();
    const m = today.getMonth() - birthDate.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    return age;
});

const initForm = () => {
    errors.value = {}; // Reset errors on open
    editForm.value = props.data.employee || {};
    editModalTab.value = 'personal';
};

const togglePermanentAddress = (isChecked) => {
    if (isChecked) {
        ['per_street', 'per_area', 'per_city', 'per_code', 'per_prov'].forEach(f => {
            clearError(f);
            editForm.value[f] = '';
        });
    }
};

const handleChangeRequest = (id, type) => {
    clearError(type);
    const params = { id: id };

    if (type === 'unit_id') {
        apiRequest.changeRequest(params, 'getHead').then((res) => {
            editForm.value.head = res.head;
        });
    }

    if (type === 'site') {
        apiRequest.changeRequest(params, 'site').then((res) => {
            editForm.value.site_info = res;
        });
    }
};

const saveProfileUpdate = async () => {
    if (!validateForm()) return;

    const formData = { ...editForm.value, type: 'both' };

    // Convert cm height to feet for backend compatibility
    if (formData.height) {
        const totalCm = parseFloat(formData.height);
        const totalInches = totalCm / 2.54;
        formData.height_ft = Math.floor(totalInches / 12);
        formData.height_inch = Math.round(totalInches % 12);
    }

    // Remove the original height field as backend expects height_ft and height_inch
    delete formData.height;

    const result = await Swal.fire({
        title: "Update Details",
        text: "Are you sure you want to update the employee details?",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#00E5FF",
        cancelButtonColor: "#64748b",
        confirmButtonText: "Yes, Update Details",
        background: '#0F1B2E',
        color: '#fff'
    });

    if (result.isConfirmed) {
        isUpdatingProfile.value = true;
        try {
            await handleUpdateDetails(formData, {
                successMessage: 'Profile Details has been successfully updated.',
                errorMessage: 'Failed to update Profile Details',
                onSuccess: () => {
                    isEditProfileModalVisible.value = false;
                    emit('success');
                }
            });
        } catch (error) {
            Swal.fire({
                icon: "error",
                title: "Save Failed",
                text: error?.message || "An unexpected error occurred while saving.",
                background: '#0F1B2E',
                color: '#fff',
                confirmButtonColor: '#00E5FF'
            });
        } finally {
            isUpdatingProfile.value = false;
        }
    }
};
</script>