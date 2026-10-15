/**
 * Block model behind the web message composer.
 *
 * A port of the mobapp MessageInputBar block operations (code block toggle,
 * split, merge, Enter and Backspace rules) so both clients edit a message the
 * same way: the composer is an ordered list of text and code blocks, a code
 * block toggle acts on the caret's line, and a message can hold several code
 * blocks with text between them.
 *
 * Every operation is pure: it returns the next blocks and where the caret
 * lands, and the component moves focus.
 */

export interface ComposerBlock {
  id: string;
  type: 'text' | 'code';
  text: string;
}

/**
 * A mention picked from the picker. Web textareas cannot hold chips, so the
 * '@name' stays plain text in its block (as mobapp does inside code blocks) and
 * this records who it targets and whether it is the current user.
 */
export interface ComposerMention {
  type: string;
  target_id: number | string | null;
  display_name: string;
  mention_text: string;
  isSelf?: boolean;
}

/** The next blocks after an edit, and the block and caret offset that get focus. */
export interface BlockEdit {
  blocks: ComposerBlock[];
  focusId: string;
  caret: number;
}

export interface MentionRun<M> {
  text: string;
  mention?: M;
}

/** SendMessageHandler::MAX_TEXT_LENGTH rejects a longer message. */
export const MAX_MESSAGE_LENGTH = 4000;

const EDGE_NEWLINES = /^[\r\n]+|[\r\n]+$/g;
const MENTION_WORD_CHAR = /[\wÀ-ɏ]/;
// ```lang\ncode``` or ```code``` — the language tag is dropped, as the bubble renderer does
const CODE_FENCE = /```(?:[a-zA-Z0-9_+#-]*\r?\n)?([\s\S]*?)```/g;

let blockSequence = 0;

export function createBlockId(): string {
  blockSequence += 1;
  return `b-${Date.now().toString(36)}-${blockSequence}`;
}

export function createTextBlock(text = '', id: string = createBlockId()): ComposerBlock {
  return { id, type: 'text', text };
}

export function blocksHaveContent(blocks: ComposerBlock[]): boolean {
  return blocks.some((block) => block.text.trim().length > 0);
}

/** Message text as it is sent: text blocks as written, each code block fenced. Empty blocks are skipped. */
export function serializeBlocksToMarkdown(blocks: ComposerBlock[]): string {
  const parts: string[] = [];
  for (const block of blocks) {
    if (!block.text.trim()) continue;
    const content = block.text.replace(EDGE_NEWLINES, '');
    parts.push(block.type === 'code' ? `\`\`\`\n${content}\n\`\`\`` : content);
  }
  return parts.join('\n').trim();
}

/** Length the server counts (code points, like PHP mb_strlen). */
export function messageLength(markdown: string): number {
  return Array.from(markdown).length;
}

/** Splits message text into blocks: each fenced code block becomes a code block. */
export function parseMarkdownToBlocks(text: string): ComposerBlock[] {
  const blocks: ComposerBlock[] = [];
  const fence = new RegExp(CODE_FENCE.source, 'g');
  let lastIndex = 0;
  let match: RegExpExecArray | null;

  const pushText = (segment: string) => {
    const clean = segment.replace(EDGE_NEWLINES, '');
    if (clean.trim()) blocks.push(createTextBlock(clean));
  };

  while ((match = fence.exec(text)) !== null) {
    pushText(text.slice(lastIndex, match.index));
    blocks.push({ id: createBlockId(), type: 'code', text: match[1].replace(EDGE_NEWLINES, '') });
    lastIndex = match.index + match[0].length;
  }

  if (blocks.length === 0) return [createTextBlock(text)];
  pushText(text.slice(lastIndex));
  return blocks;
}

function locateLine(text: string, caret: number) {
  const lines = text.split('\n');
  const cursor = Math.max(0, Math.min(caret, text.length));
  let lineStart = 0;
  let index = 0;
  for (let l = 0; l < lines.length; l++) {
    if (cursor >= lineStart && cursor <= lineStart + lines[l].length) {
      index = l;
      break;
    }
    lineStart += lines[l].length + 1;
  }
  return { lines, index, column: Math.min(cursor - lineStart, lines[index].length) };
}

function joinLines(first: string, second: string): string {
  if (!first) return second;
  return second ? `${first}\n${second}` : first;
}

/** Caret offset in joinLines(first, second) for a caret at `column` of `second`. */
function caretAfterJoin(first: string, second: string, column: number): number {
  if (!first) return column;
  return second ? first.length + 1 + column : first.length;
}

/**
 * The code block button. On a text block the caret's line becomes code, joining
 * an adjacent code block when the line touches one. On a code block the caret's
 * line goes back to text and the lines around it stay code.
 */
export function toggleCodeBlock(blocks: ComposerBlock[], focusId: string, caret: number): BlockEdit {
  let index = blocks.findIndex((block) => block.id === focusId);
  if (index === -1) index = blocks.length - 1;
  const current = blocks[index];
  const { lines, index: lineIndex, column } = locateLine(current.text, caret);
  const beforeLines = lines.slice(0, lineIndex);
  const line = lines[lineIndex];
  const afterLines = lines.slice(lineIndex + 1);
  const updated = [...blocks];

  if (current.type === 'code') {
    // The whole block is one line: it becomes text and joins the text around it
    if (lines.length <= 1) {
      updated[index] = { ...current, type: 'text' };
      let focusIndex = index;
      let focusBlockId = current.id;
      let focusCaret = column;

      const previous = updated[index - 1];
      if (previous?.type === 'text') {
        focusCaret = caretAfterJoin(previous.text, current.text, column);
        updated[index - 1] = { ...previous, text: joinLines(previous.text, current.text) };
        updated.splice(index, 1);
        focusIndex = index - 1;
        focusBlockId = previous.id;
      }

      const next = updated[focusIndex + 1];
      if (next?.type === 'text') {
        updated[focusIndex] = { ...updated[focusIndex], text: joinLines(updated[focusIndex].text, next.text) };
        updated.splice(focusIndex + 1, 1);
      }
      return { blocks: updated, focusId: focusBlockId, caret: focusCaret };
    }

    // First line leaves: it joins the text block above, or becomes one
    if (beforeLines.length === 0) {
      updated[index] = { ...current, text: afterLines.join('\n') };
      const previous = updated[index - 1];
      if (previous?.type === 'text') {
        updated[index - 1] = { ...previous, text: joinLines(previous.text, line) };
        return { blocks: updated, focusId: previous.id, caret: caretAfterJoin(previous.text, line, column) };
      }
      const textBlock = createTextBlock(line);
      updated.splice(index, 0, textBlock);
      return { blocks: updated, focusId: textBlock.id, caret: column };
    }

    // Last line leaves: it joins the text block below, or becomes one
    if (afterLines.length === 0) {
      updated[index] = { ...current, text: beforeLines.join('\n') };
      const next = updated[index + 1];
      if (next?.type === 'text') {
        updated[index + 1] = { ...next, text: joinLines(line, next.text) };
        return { blocks: updated, focusId: next.id, caret: column };
      }
      const textBlock = createTextBlock(line);
      updated.splice(index + 1, 0, textBlock);
      return { blocks: updated, focusId: textBlock.id, caret: column };
    }

    // Middle line leaves: code above, the line as text, code below
    const textBlock = createTextBlock(line);
    updated[index] = { ...current, text: beforeLines.join('\n') };
    updated.splice(index + 1, 0, textBlock, { id: createBlockId(), type: 'code', text: afterLines.join('\n') });
    return { blocks: updated, focusId: textBlock.id, caret: column };
  }

  const previousCode = beforeLines.length === 0 && blocks[index - 1]?.type === 'code' ? blocks[index - 1] : null;
  const nextCode = afterLines.length === 0 && blocks[index + 1]?.type === 'code' ? blocks[index + 1] : null;

  // The line bridges two code blocks: all three become one
  if (previousCode && nextCode) {
    updated[index - 1] = { ...previousCode, text: joinLines(joinLines(previousCode.text, line), nextCode.text) };
    updated.splice(index, 2);
    return { blocks: updated, focusId: previousCode.id, caret: caretAfterJoin(previousCode.text, line, column) };
  }

  if (previousCode) {
    updated[index - 1] = { ...previousCode, text: joinLines(previousCode.text, line) };
    if (afterLines.length > 0) {
      updated[index] = { ...current, text: afterLines.join('\n') };
    } else {
      updated.splice(index, 1);
    }
    return { blocks: updated, focusId: previousCode.id, caret: caretAfterJoin(previousCode.text, line, column) };
  }

  if (nextCode) {
    updated[index + 1] = { ...nextCode, text: joinLines(line, nextCode.text) };
    if (beforeLines.length > 0) {
      updated[index] = { ...current, text: beforeLines.join('\n') };
    } else {
      updated.splice(index, 1);
    }
    return { blocks: updated, focusId: nextCode.id, caret: column };
  }

  // No code next to the line: the line alone becomes a new code block
  if (beforeLines.length === 0 && afterLines.length === 0) {
    updated[index] = { ...current, type: 'code', text: line };
    return { blocks: updated, focusId: current.id, caret: column };
  }

  const codeBlock: ComposerBlock = { id: createBlockId(), type: 'code', text: line };
  const replacements: ComposerBlock[] = [];
  if (beforeLines.length > 0) replacements.push({ ...current, text: beforeLines.join('\n') });
  replacements.push(codeBlock);
  if (afterLines.length > 0) {
    replacements.push(
      beforeLines.length > 0 ? createTextBlock(afterLines.join('\n')) : { ...current, text: afterLines.join('\n') }
    );
  }
  updated.splice(index, 1, ...replacements);
  return { blocks: updated, focusId: codeBlock.id, caret: column };
}

/**
 * Leaves a code block at a line break: the code before stays, an empty text
 * line opens for typing, and the code after (if any) becomes its own block.
 */
export function splitCodeBlock(
  blocks: ComposerBlock[],
  blockId: string,
  beforeCode: string,
  afterCode: string
): BlockEdit | null {
  const index = blocks.findIndex((block) => block.id === blockId);
  if (index === -1) return null;
  const block = blocks[index];
  const before = beforeCode.replace(/[\r\n]+$/, '');
  const after = afterCode.replace(EDGE_NEWLINES, '');
  const updated = [...blocks];

  // Broken at the very top: an empty text line above, the code continues below
  if (!before && after) {
    updated.splice(index, 1, createTextBlock('', block.id), { id: createBlockId(), type: 'code', text: after });
    return { blocks: updated, focusId: block.id, caret: 0 };
  }

  updated[index] = { ...block, text: before };

  // Broken at the very end: continue in the text block below, or open one
  if (!after) {
    const next = updated[index + 1];
    if (next?.type === 'text') return { blocks: updated, focusId: next.id, caret: 0 };
    const textBlock = createTextBlock();
    updated.splice(index + 1, 0, textBlock);
    return { blocks: updated, focusId: textBlock.id, caret: 0 };
  }

  const textBlock = createTextBlock();
  updated.splice(index + 1, 0, textBlock, { id: createBlockId(), type: 'code', text: after });
  return { blocks: updated, focusId: textBlock.id, caret: 0 };
}

/**
 * Enter inside a code block. Enter in an empty code block, or on an empty line,
 * leaves the code (so pressing Enter twice at the end of code exits it). Any
 * other Enter is a plain line break: returns null and the newline is typed.
 */
export function handleCodeEnter(blocks: ComposerBlock[], blockId: string, caret: number): BlockEdit | null {
  const block = blocks.find((b) => b.id === blockId);
  if (!block || block.type !== 'code') return null;
  if (block.text.trim() === '') return splitCodeBlock(blocks, blockId, '', '');

  const { lines, index } = locateLine(block.text, caret);
  if (lines[index].trim() !== '') return null;
  return splitCodeBlock(blocks, blockId, lines.slice(0, index).join('\n'), lines.slice(index + 1).join('\n'));
}

/**
 * Backspace with the caret at the very start of a block. Removes an empty
 * block, rejoins two code blocks split by an empty line, or merges two text
 * blocks. Returns null when the key should do nothing special.
 */
export function handleBackspaceAtStart(blocks: ComposerBlock[], blockId: string): BlockEdit | null {
  const index = blocks.findIndex((block) => block.id === blockId);
  if (index === -1) return null;
  const current = blocks[index];
  const previous = blocks[index - 1];

  if (current.text === '') {
    if (current.type === 'code') {
      // The only block: back to an empty text line
      if (blocks.length === 1) return { blocks: [createTextBlock('', current.id)], focusId: current.id, caret: 0 };
      if (previous) {
        return { blocks: blocks.filter((_, i) => i !== index), focusId: previous.id, caret: previous.text.length };
      }
    }

    // An empty line between two code blocks: they become one
    const next = blocks[index + 1];
    if (current.type === 'text' && previous?.type === 'code' && next?.type === 'code') {
      const updated = [...blocks];
      updated[index - 1] = { ...previous, text: joinLines(previous.text, next.text) };
      updated.splice(index, 2);
      return { blocks: updated, focusId: previous.id, caret: previous.text.length };
    }

    if (current.type === 'text' && previous) {
      return { blocks: blocks.filter((_, i) => i !== index), focusId: previous.id, caret: previous.text.length };
    }
  }

  if (!previous) return null;

  // Code right below an empty line that follows code: the two code blocks join
  const twoAbove = blocks[index - 2];
  if (current.type === 'code' && previous.type === 'text' && previous.text === '' && twoAbove?.type === 'code') {
    const updated = [...blocks];
    updated[index - 2] = { ...twoAbove, text: joinLines(twoAbove.text, current.text) };
    updated.splice(index - 1, 2);
    return { blocks: updated, focusId: twoAbove.id, caret: twoAbove.text.length };
  }

  if (previous.type === 'text' && previous.text === '') {
    return { blocks: blocks.filter((_, i) => i !== index - 1), focusId: current.id, caret: 0 };
  }

  if (current.type === 'text' && previous.type === 'text') {
    const updated = [...blocks];
    updated[index - 1] = { ...previous, text: previous.text + current.text };
    updated.splice(index, 1);
    return { blocks: updated, focusId: previous.id, caret: previous.text.length };
  }

  return null;
}

/**
 * Typing or pasting ``` in a text block opens a code block there (web
 * shortcut). A complete fenced block becomes code as written; a lone opening
 * fence keeps the text before it and turns the rest into code.
 */
export function convertTypedFence(blocks: ComposerBlock[], blockId: string): BlockEdit | null {
  const index = blocks.findIndex((block) => block.id === blockId);
  const block = blocks[index];
  if (!block || block.type !== 'text' || !block.text.includes('```')) return null;
  const updated = [...blocks];

  const parsed = parseMarkdownToBlocks(block.text);
  if (parsed.some((b) => b.type === 'code')) {
    parsed[0] = { ...parsed[0], id: block.id };
    updated.splice(index, 1, ...parsed);
    const last = parsed[parsed.length - 1];
    return { blocks: updated, focusId: last.id, caret: last.text.length };
  }

  const fenceAt = block.text.indexOf('```');
  const before = block.text.slice(0, fenceAt).replace(/[\r\n]+$/, '');
  const after = block.text.slice(fenceAt + 3).replace(/^[\r\n]+/, '');
  const codeBlock: ComposerBlock = { id: before ? createBlockId() : block.id, type: 'code', text: after };
  updated.splice(index, 1, ...(before ? [{ ...block, text: before }, codeBlock] : [codeBlock]));
  return { blocks: updated, focusId: codeBlock.id, caret: after.length };
}

/** The @query the caret is in ('' right after '@'), or null. The '@' must start a word. */
export function getMentionQuery(text: string, caret: number): { query: string; start: number } | null {
  const before = text.slice(0, caret);
  const match = /(?:^|\s)@([^\s@]{0,25})$/.exec(before);
  if (!match) return null;
  return { query: match[1], start: before.length - match[1].length - 1 };
}

/** Replaces the @query between `start` and `caret` with the picked '@name' and a trailing space. */
export function insertMentionText(
  text: string,
  start: number,
  caret: number,
  mentionText: string
): { text: string; caret: number } {
  const before = text.slice(0, start);
  const after = text.slice(caret);
  const spacer = /^\s/.test(after) ? '' : ' ';
  return {
    text: `${before}${mentionText}${spacer}${after}`,
    caret: before.length + mentionText.length + spacer.length,
  };
}

/** Splits text into plain runs and runs that are one of the picked '@name' mentions. */
export function splitKnownMentions<M extends { mention_text: string }>(text: string, mentions: M[]): MentionRun<M>[] {
  if (!text) return [];
  const candidates = mentions
    .filter((m) => m.mention_text.startsWith('@') && m.mention_text.length > 1)
    .sort((a, b) => b.mention_text.length - a.mention_text.length);
  if (candidates.length === 0) return [{ text }];

  const lowerText = text.toLowerCase();
  const runs: MentionRun<M>[] = [];
  let plainStart = 0;
  let cursor = 0;

  while (cursor < text.length) {
    const found =
      text[cursor] === '@' && !MENTION_WORD_CHAR.test(text.charAt(cursor - 1))
        ? candidates.find(
            (m) =>
              lowerText.startsWith(m.mention_text.toLowerCase(), cursor) &&
              !MENTION_WORD_CHAR.test(text.charAt(cursor + m.mention_text.length))
          )
        : undefined;

    if (!found) {
      cursor++;
      continue;
    }

    if (cursor > plainStart) runs.push({ text: text.slice(plainStart, cursor) });
    runs.push({ text: text.slice(cursor, cursor + found.mention_text.length), mention: found });
    cursor += found.mention_text.length;
    plainStart = cursor;
  }

  if (plainStart < text.length) runs.push({ text: text.slice(plainStart) });
  return runs;
}

/**
 * When one character was deleted from inside a picked '@name', the whole name
 * goes and the '@' stays — the way backspacing into a mobapp mention chip works.
 */
export function collapseDeletedMention<M extends { mention_text: string }>(
  prevText: string,
  nextText: string,
  mentions: M[]
): { text: string; caret: number } | null {
  if (mentions.length === 0 || nextText.length !== prevText.length - 1) return null;

  let removedAt = 0;
  while (removedAt < nextText.length && prevText[removedAt] === nextText[removedAt]) removedAt++;
  if (prevText.slice(removedAt + 1) !== nextText.slice(removedAt)) return null;

  let runStart = 0;
  for (const run of splitKnownMentions(prevText, mentions)) {
    const runEnd = runStart + run.text.length;
    if (run.mention && removedAt > runStart && removedAt < runEnd) {
      return { text: prevText.slice(0, runStart + 1) + prevText.slice(runEnd), caret: runStart + 1 };
    }
    runStart = runEnd;
  }
  return null;
}

/** Adds a picked mention, replacing an earlier pick with the same '@name'. */
export function mergeMentions(existing: ComposerMention[], picked: ComposerMention): ComposerMention[] {
  const key = picked.mention_text.toLowerCase();
  return [...existing.filter((m) => m.mention_text.toLowerCase() !== key), picked];
}

/** The mention tokens to send: only picks whose '@name' is still in the message. */
export function extractMentions(blocks: ComposerBlock[], mentions: ComposerMention[]) {
  if (mentions.length === 0) return [];
  const allText = blocks.map((block) => block.text).join('\n');
  const present = new Set(splitKnownMentions(allText, mentions).map((run) => run.mention));
  return mentions
    .filter((mention) => present.has(mention))
    .map(({ type, target_id, display_name, mention_text }) => ({ type, target_id, display_name, mention_text }));
}
