/**
 * Markdown & Mention Utilities for Web Messaging.
 * Matches mobile app capabilities: rich text formatting, multi-line code blocks,
 * copy-to-clipboard, dual-color mentions, lists, and quotes.
 */
import { splitKnownMentions } from './composer.utils';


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
  /** The line under the name in the mention picker ("Engineer • IT"). */
  subtitle?: string;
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
/** A mention as the server sends it with a message (and as the composer builds it when one is picked). */
export interface RenderMention {
  type?: string;
  mention_text?: string;
  display_name?: string;
  user_ids?: Array<number | string>;
  is_targeted?: boolean;
}

/**
 * Whether a mention addresses the viewer: their id is among `user_ids`, otherwise the server's flag (a broadcast such as
 * @all is always targeted). A live payload's flag is computed for the sender, which is why the ids come first.
 */
export function mentionTargetsViewer(mention: RenderMention, currentUserId: number | string | null): boolean {
  const ids = Array.isArray(mention.user_ids) ? mention.user_ids.map(Number) : [];
  if (currentUserId !== null && currentUserId !== undefined && ids.length > 0) return ids.includes(Number(currentUserId));
  return Boolean(mention.is_targeted);
}

export function renderFormattedMessageHtml(
  rawText: string,
  currentUserName: string = '',
  currentUserId: number | string | null = null,
  mentions: RenderMention[] = []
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

  // 1b. Picked @mentions (the structured list sent with the message) are lifted out whole, so a name of several words
  // such as "@Software Developer" is one highlight instead of only "@Software". They come back after the markdown pass.
  const mentionSlots: Array<{ text: string; isSelf: boolean }> = [];
  const knownMentions = (Array.isArray(mentions) ? mentions : [])
    .filter((m): m is RenderMention => Boolean(m) && typeof m === 'object')
    .map((m) => {
      const name = String(m?.display_name || '').trim();
      const written = String(m?.mention_text || '').trim() || (name ? `@${name}` : '');
      return { mention_text: written.startsWith('@') ? written : `@${written}`, isSelf: mentionTargetsViewer(m, currentUserId) };
    })
    .filter((m) => m.mention_text.length > 1);
  if (knownMentions.length > 0) {
    text = splitKnownMentions(text, knownMentions)
      .map((run) => {
        if (!run.mention) return run.text;
        return `__MENTION_SLOT_${mentionSlots.push({ text: run.text, isSelf: run.mention.isSelf }) - 1}__`;
      })
      .join('');
  }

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
    return `<code class="px-1.5 py-0.5 rounded font-mono text-[12px] bg-black/[0.08] dark:bg-white/[0.12] text-teal-700 dark:text-teal-300 font-semibold">${code}</code>`;
  });

  // 5. Underline: &lt;u&gt;text&lt;/u&gt;
  text = text.replace(/&lt;u&gt;([\s\S]*?)&lt;\/u&gt;/g, '<span class="underline">$1</span>');

  // 6. Bold: **text**
  text = text.replace(/\*\*([^*\n]+)\*\*/g, '<strong class="font-bold">$1</strong>');

  // 7. Strikethrough: ~~text~~
  text = text.replace(/~~([^~\n]+)~~/g, '<del class="line-through opacity-75">$1</del>');

  // 8. Italic: _text_ or *text* (word boundary aware)
  text = text.replace(/(?<!\w)_([^_\n]+)_(?!\w)/g, '<em class="italic">$1</em>');
  text = text.replace(/(?<!\w)\*([^*\n]+)\*(?!\w)/g, '<em class="italic">$1</em>');

  // 9. Markdown links: [title](url)
  text = text.replace(/\[([^\]\n]+)\]\((https?:\/\/[^\s\)]+)\)/g, (match, title, url) => {
    return `<a href="${url}" target="_blank" rel="noopener noreferrer" class="text-teal-600 dark:text-teal-400 underline font-medium">${title}</a>`;
  });

  // 10. Auto-link raw URLs that are not part of an existing anchor
  const urlRegex = /(?<!href=")(https?:\/\/[^\s<]+)/g;
  text = text.replace(urlRegex, (url) => {
    return `<a href="${url}" target="_blank" rel="noopener noreferrer" class="text-teal-600 dark:text-teal-400 underline font-medium break-all">${url}</a>`;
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
      return `<span class="font-bold text-amber-600 dark:text-amber-400">@${username}</span>`;
    }
    return `<span class="font-bold text-sky-700 dark:text-sky-400">@${username}</span>`;
  });

  // 11b. Re-inject the picked mentions (bold coloured text: yours amber, anyone else's sky)
  mentionSlots.forEach((slot, idx) => {
    const colour = slot.isSelf ? 'text-amber-600 dark:text-amber-400' : 'text-sky-700 dark:text-sky-400';
    const html = `<span class="font-bold ${colour}">${escapeHtml(slot.text)}</span>`;
    text = text.replace(`__MENTION_SLOT_${idx}__`, () => html);
  });

  // 12. Re-inject Code Blocks
  codeBlocks.forEach((cb, idx) => {
    const rawClean = cb.code.replace(/^[\r\n]+|[\r\n]+$/g, '');
    const escapedCode = escapeHtml(rawClean);
    const encodedForCopy = encodeURIComponent(rawClean);
    const langDisplay = cb.lang || 'code';

    const codeBlockHtml = `
<div class="relative group/code my-1.5 rounded-md border border-[#CBD5E1] dark:border-[#334155] bg-slate-100 dark:bg-[#141E30] text-[#0F172A] dark:text-[#E2E8F0] px-3 py-2 font-mono text-[13px] leading-5 overflow-x-auto">
  <button
    type="button"
    class="copy-code-btn opacity-0 group-hover/code:opacity-100 transition-opacity absolute top-1.5 right-1.5 px-2 py-0.5 text-[10px] font-sans font-medium text-slate-600 dark:text-slate-300 bg-white/90 dark:bg-slate-800/90 rounded border border-slate-300 dark:border-slate-600 hover:bg-slate-50 dark:hover:bg-slate-700 shadow-xs cursor-pointer flex items-center gap-1 select-none"
    data-code="${encodedForCopy}"
    title="Copy code"
  >
    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
    </svg>
    <span>Copy</span>
  </button>
  <pre class="m-0 p-0 font-mono text-[13px] leading-5 overflow-x-auto select-all whitespace-pre bg-transparent"><code class="bg-transparent p-0 text-inherit font-inherit border-0">${escapedCode}</code></pre>
</div>`.trim();

    text = text.replace(`__CODE_BLOCK_SLOT_${idx}__`, () => codeBlockHtml);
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
  // List and quote markers start a new line only when the caret is not already at one
  const lineBreak = start === 0 || text[start - 1] === '\n' ? '' : '\n';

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
      placeholder = '';
      break;
    case 'link':
      prefix = '[';
      suffix = selected ? '](url)' : 'link](https://)';
      placeholder = 'link';
      break;
    case 'orderedList':
      prefix = `${lineBreak}1. `;
      break;
    case 'bulletList':
      prefix = `${lineBreak}• `;
      break;
    case 'quote':
      prefix = `${lineBreak}> `;
      break;
  }

  const content = selected || placeholder;
  const inserted = `${prefix}${content}${suffix}`;
  const nextText = `${text.slice(0, start)}${inserted}${text.slice(end)}`;
  const nextCursor = selected ? start + inserted.length : start + prefix.length + content.length;

  return { nextText, nextCursor };
}
