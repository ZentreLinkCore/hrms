/**
 * Markdown & Mention Utilities for Web Messaging.
 * Matches mobile app capabilities: rich text formatting, multi-line code blocks,
 * copy-to-clipboard, dual-color mentions, lists, and quotes.
 */

export interface MentionItem {
  id: number | string;
  type: 'user' | 'position' | 'department' | 'all' | 'here' | 'channel' | 'custom';
  name: string;
  display_name: string;
  nickname?: string;
  position?: string;
  department?: string;
  unit?: string;
  avatar?: string;
  description?: string;
  isSelf?: boolean;
}

/**
 * Escapes HTML characters to prevent XSS.
 */
export function escapeHtml(str: string): string {
  return str
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

/**
 * Renders formatted message HTML supporting:
 * - Code blocks: ```lang\ncode\n```
 * - Inline code: `code`
 * - Blockquotes: > quote
 * - Bold: **text**
 * - Italic: _text_ or *text*
 * - Strikethrough: ~~text~~
 * - Underline: <u>text</u>
 * - Links: [title](url) and raw URLs
 * - Dual-color mentions: @current_user (golden amber) vs @other (sky blue)
 */
export function renderFormattedMessageHtml(
  rawText: string,
  currentUserName: string = '',
  currentUserId: number | string | null = null
): string {
  if (!rawText || !rawText.trim()) return '';

  const codeBlocks: Array<{ lang: string; code: string }> = [];

  // 1. Extract multi-line code blocks before HTML escaping or tokenizing
  let text = rawText.replace(/```([a-zA-Z0-9_\-\+\#]*)\r?\n([\s\S]*?)```/g, (_, lang, code) => {
    const idx = codeBlocks.length;
    codeBlocks.push({ lang: (lang || '').trim(), code });
    return `__CODE_BLOCK_SLOT_${idx}__`;
  });

  // Also catch code blocks without newline immediately after backticks
  text = text.replace(/```([\s\S]*?)```/g, (_, code) => {
    const idx = codeBlocks.length;
    codeBlocks.push({ lang: '', code });
    return `__CODE_BLOCK_SLOT_${idx}__`;
  });

  // 2. Escape HTML for safe rendering
  text = escapeHtml(text);

  // 3. Process Blockquotes (> line)
  const lines = text.split('\n');
  const processedLines: string[] = [];
  let inQuote = false;
  let quoteBuffer: string[] = [];

  for (const line of lines) {
    if (line.startsWith('&gt; ') || line === '&gt;') {
      inQuote = true;
      quoteBuffer.push(line.replace(/^&gt;\s?/, ''));
    } else {
      if (inQuote) {
        processedLines.push(
          `<div class="border-l-2 border-teal-500 pl-2.5 my-1 text-slate-500 dark:text-slate-400 italic">${quoteBuffer.join('<br>')}</div>`
        );
        inQuote = false;
        quoteBuffer = [];
      }
      processedLines.push(line);
    }
  }
  if (inQuote) {
    processedLines.push(
      `<div class="border-l-2 border-teal-500 pl-2.5 my-1 text-slate-500 dark:text-slate-400 italic">${quoteBuffer.join('<br>')}</div>`
    );
  }
  text = processedLines.join('\n');

  // 4. Inline code: `code`
  text = text.replace(/`([^`\n]+)`/g, (_, code) => {
    return `<code class="px-1.5 py-0.5 rounded font-mono text-[11px] bg-slate-100 dark:bg-slate-800 text-teal-600 dark:text-teal-400 border border-slate-200/80 dark:border-slate-700/80 font-semibold">${code}</code>`;
  });

  // 5. Underline: &lt;u&gt;text&lt;/u&gt;
  text = text.replace(/&lt;u&gt;([\s\S]*?)&lt;\/u&gt;/g, '<span class="underline">$1</span>');

  // 6. Bold: **text**
  text = text.replace(/\*\*([^*\n]+)\*\*/g, '<strong class="font-bold text-slate-900 dark:text-slate-100">$1</strong>');

  // 7. Strikethrough: ~~text~~
  text = text.replace(/~~([^~\n]+)~~/g, '<del class="line-through opacity-75">$1</del>');

  // 8. Italic: _text_ or *text* (word boundary aware)
  text = text.replace(/(?<!\w)_([^_\n]+)_(?!\w)/g, '<em class="italic">$1</em>');
  text = text.replace(/(?<!\w)\*([^*\n]+)\*(?!\w)/g, '<em class="italic">$1</em>');

  // 9. Markdown links: [title](url)
  text = text.replace(/\[([^\]\n]+)\]\((https?:\/\/[^\s\)]+)\)/g, (match, title, url) => {
    return `<a href="${url}" target="_blank" rel="noopener noreferrer" class="text-teal-600 dark:text-teal-400 underline hover:text-teal-700 dark:hover:text-teal-300 font-medium inline-flex items-center gap-0.5">${title}</a>`;
  });

  // 10. Auto-link raw URLs that are not part of an existing anchor
  const urlRegex = /(?<!href=")(https?:\/\/[^\s<]+)/g;
  text = text.replace(urlRegex, (url) => {
    return `<a href="${url}" target="_blank" rel="noopener noreferrer" class="text-teal-600 dark:text-teal-400 underline hover:text-teal-700 dark:hover:text-teal-300 break-all">${url}</a>`;
  });

  // 11. Dual-color Mentions: @Word or @"Name With Space"
  const mentionRegex = /@([a-zA-Z0-9_\.\-]+)/g;
  const currentNameLower = (currentUserName || '').toLowerCase().trim();

  text = text.replace(mentionRegex, (match, username) => {
    const uLower = username.toLowerCase();
    const isSelf =
      uLower === 'you' ||
      (currentNameLower.length > 0 && (uLower === currentNameLower || currentNameLower.includes(uLower)));

    if (isSelf) {
      return `<span class="inline-flex items-center px-1.5 py-0.2 rounded-md font-semibold text-[11px] bg-amber-100 text-amber-900 dark:bg-amber-950/70 dark:text-amber-300 border border-amber-300/80 dark:border-amber-800/80 shadow-xs">@${username}</span>`;
    }
    return `<span class="inline-flex items-center px-1.5 py-0.2 rounded-md font-semibold text-[11px] bg-sky-50 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300 border border-sky-200/80 dark:border-sky-800/80">@${username}</span>`;
  });

  // 12. Re-inject Code Blocks
  codeBlocks.forEach((cb, idx) => {
    const rawClean = cb.code.replace(/^[\r\n]+|[\r\n]+$/g, '');
    const escapedCode = escapeHtml(rawClean);
    const encodedForCopy = encodeURIComponent(rawClean);
    const langDisplay = cb.lang || 'code';

    const codeBlockHtml = `
<div class="my-2 rounded-xl border border-slate-300 dark:border-slate-700/80 bg-slate-100 dark:bg-[#141E30] text-slate-800 dark:text-slate-100 overflow-hidden text-xs shadow-xs">
  <div class="flex items-center justify-between px-3 py-1.5 bg-slate-200/70 dark:bg-slate-800/80 border-b border-slate-300/80 dark:border-slate-700/70 text-[11px] text-slate-500 dark:text-slate-400 font-mono select-none">
    <span class="flex items-center gap-1.5 font-semibold text-slate-600 dark:text-slate-300">
      <svg class="w-3.5 h-3.5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
      </svg>
      ${langDisplay}
    </span>
    <button
      type="button"
      class="copy-code-btn inline-flex items-center gap-1 text-[10.5px] text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white px-2 py-0.5 rounded hover:bg-slate-300/60 dark:hover:bg-slate-700 transition-colors cursor-pointer"
      data-code="${encodedForCopy}"
      title="Copy code"
    >
      <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
      </svg>
      <span>Copy</span>
    </button>
  </div>
  <pre class="p-3 overflow-x-auto font-mono text-[12px] leading-relaxed text-slate-800 dark:text-slate-200 select-all"><code>${escapedCode}</code></pre>
</div>`.trim();

    text = text.replace(`__CODE_BLOCK_SLOT_${idx}__`, codeBlockHtml);
  });

  return text;
}

/**
 * Applies markdown format to a textarea selection.
 */
export function applyMarkdownFormat(
  textarea: HTMLTextAreaElement,
  format: 'bold' | 'italic' | 'strike' | 'underline' | 'link' | 'orderedList' | 'bulletList' | 'quote' | 'code' | 'codeBlock'
): { nextText: string; nextCursor: number } {
  const start = textarea.selectionStart || 0;
  const end = textarea.selectionEnd || 0;
  const text = textarea.value;
  const selected = text.slice(start, end);

  let prefix = '';
  let suffix = '';
  let placeholder = '';

  switch (format) {
    case 'bold':
      prefix = '**';
      suffix = '**';
      placeholder = 'bold text';
      break;
    case 'italic':
      prefix = '_';
      suffix = '_';
      placeholder = 'italic text';
      break;
    case 'strike':
      prefix = '~~';
      suffix = '~~';
      placeholder = 'strikethrough';
      break;
    case 'underline':
      prefix = '<u>';
      suffix = '</u>';
      placeholder = 'underlined';
      break;
    case 'code':
      prefix = '`';
      suffix = '`';
      placeholder = 'inline code';
      break;
    case 'codeBlock':
      prefix = '```\n';
      suffix = '\n```';
      placeholder = '// your code here';
      break;
    case 'link':
      prefix = '[';
      suffix = selected ? '](url)' : 'link](https://)';
      placeholder = 'link';
      break;
    case 'orderedList':
      prefix = '\n1. ';
      break;
    case 'bulletList':
      prefix = '\n• ';
      break;
    case 'quote':
      prefix = '\n> ';
      break;
  }

  const content = selected || placeholder;
  const inserted = `${prefix}${content}${suffix}`;
  const nextText = `${text.slice(0, start)}${inserted}${text.slice(end)}`;
  const nextCursor = selected ? start + inserted.length : start + prefix.length + content.length;

  return { nextText, nextCursor };
}
