<script setup>
const currentYear = new Date().getFullYear()

const footerLinks = [
  { label: 'Privacy Policy', href: '#' },
  { label: 'Terms of Service', href: '#' },
  { label: 'Contact Support', href: '#' },
  { label: 'Documentation', href: '#' },
]
</script>

<template>
  <footer class="bg-white dark:bg-slate-800 border-t border-slate-200/80 dark:border-slate-700/80 mt-auto">
    <div class="px-4 md:px-6 lg:px-8 py-4">
      <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Copyright -->
        <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
          <span>© {{ currentYear }}</span>
          <span class="font-medium text-slate-700 dark:text-slate-300">ZentreLinkCore</span>
          <span>·</span>
          <span>All rights reserved</span>
        </div>

        <!-- Links -->
        <nav class="flex items-center flex-wrap justify-center gap-1 sm:gap-4">
          <a 
            v-for="link in footerLinks" 
            :key="link.label"
            :href="link.href"
            class="px-2 py-1 text-sm text-slate-500 dark:text-slate-400 hover:text-teal-600 transition-colors"
          >
            {{ link.label }}
          </a>
        </nav>

        <!-- Version -->
        <div class="flex items-center gap-2">
          <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400">
            v2.4.1
          </span>
          <div class="flex items-center gap-1 text-xs text-slate-400 dark:text-slate-500">
            <span class="w-2 h-2 rounded-full bg-emerald-400" />
            <span>All systems operational</span>
          </div>
        </div>
      </div>
    </div>
  </footer>
</template>